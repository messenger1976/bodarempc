<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Coop_access {

    protected $CI;

    protected $roleRank = array(
        'Viewer' => 1,
        'Staff' => 2,
        'Manager' => 3,
        'Admin' => 4,
        'Super Admin' => 5,
    );

    protected $permissionCache = null;

    protected $sessionRoleSynced = false;

    protected $modules = array(
        'dashboard' => 'Dashboard',
        'website' => 'Website Content',
        'events' => 'Events',
        'notices' => 'Notices',
        'inquiries' => 'Inquiries',
        'speech' => 'Speech',
        'department' => 'Department',
        'committee' => 'Committee',
        'members' => 'Members',
        'board_of_directors' => 'Board of Directors',
        'cooperative_officers' => 'Cooperative Officers',
        'reports' => 'Analytics Reports',
        'staff' => 'Employees',
        'users' => 'Users',
        'rolesetup' => 'Roles Setup',
        'seminars' => 'Seminars',
        'attendance' => 'Attendance',
        'import' => 'Import',
        'backup' => 'Backup Settings',
    );

    public function __construct() {
        $this->CI =& get_instance();
        $this->ensureSchema();
        $this->seedDefaultsIfEmpty();
    }

    public function normalizeRole($role) {
        $role = trim((string) $role);

        if ($role === 'Contibutor' || $role === 'Contributor') {
            return 'Staff';
        }

        if ($role === 'Subscriber') {
            return 'Viewer';
        }

        if (!array_key_exists($role, $this->roleRank)) {
            return 'Viewer';
        }

        return $role;
    }

    public function getCurrentRole() {
        $this->syncSessionRoleFromDb();
        $role = $this->CI->session->userdata('user_position');
        return $this->normalizeRole($role);
    }

    public function syncSessionRoleFromDb($force = false) {
        if ($this->sessionRoleSynced && !$force) {
            return $this->normalizeRole($this->CI->session->userdata('user_position'));
        }

        $this->sessionRoleSynced = true;
        $userId = (int) $this->CI->session->userdata('user_id');
        if ($userId < 1) {
            return $this->normalizeRole($this->CI->session->userdata('user_position'));
        }

        $row = $this->CI->db->select('position')->where('userid', $userId)->get('users')->row();
        if (!$row) {
            return $this->normalizeRole($this->CI->session->userdata('user_position'));
        }

        $role = $this->normalizeRole($row->position);
        if ($this->CI->session->userdata('user_position') !== $role) {
            $this->CI->session->set_userdata('user_position', $role);
        }

        return $role;
    }

    public function getAvailableRoles() {
        return array_keys($this->roleRank);
    }

    public function getModules() {
        return $this->modules;
    }

    public function hasAnyRole($roles, $currentRole = NULL) {
        if (!is_array($roles)) {
            $roles = array($roles);
        }

        $normalizedAllowed = array();
        foreach ($roles as $role) {
            $normalizedAllowed[] = $this->normalizeRole($role);
        }

        $currentRole = $currentRole ? $this->normalizeRole($currentRole) : $this->getCurrentRole();
        return in_array($currentRole, $normalizedAllowed, true);
    }

    public function hasMinimumRole($minimumRole, $currentRole = NULL) {
        $minimumRole = $this->normalizeRole($minimumRole);
        $currentRole = $currentRole ? $this->normalizeRole($currentRole) : $this->getCurrentRole();

        return $this->roleRank[$currentRole] >= $this->roleRank[$minimumRole];
    }

    public function requireAnyRole($roles, $redirect = 'dashboard/index') {
        if (!$this->hasAnyRole($roles)) {
            redirect($redirect, 'refresh');
        }
    }

    public function canAccess($moduleKey, $role = NULL) {
        $moduleKey = trim((string) $moduleKey);
        if ($moduleKey === '' || !isset($this->modules[$moduleKey])) {
            return false;
        }

        $role = $role ? $this->normalizeRole($role) : $this->getCurrentRole();

        // Super Admin always has full module access.
        if ($role === 'Super Admin') {
            return true;
        }

        $matrix = $this->getPermissionMatrix();
        return !empty($matrix[$role][$moduleKey]);
    }

    public function requireModule($moduleKey, $redirect = 'dashboard/index') {
        if (!$this->canAccess($moduleKey)) {
            $this->CI->session->set_flashdata('error', 'You do not have permission to access that module.');
            redirect($redirect, 'refresh');
        }
    }

    public function canAccessAny($moduleKeys, $role = NULL) {
        if (!is_array($moduleKeys)) {
            $moduleKeys = array($moduleKeys);
        }

        foreach ($moduleKeys as $moduleKey) {
            if ($this->canAccess($moduleKey, $role)) {
                return true;
            }
        }

        return false;
    }

    public function requireAnyModule($moduleKeys, $redirect = 'dashboard/index') {
        if (!$this->canAccessAny($moduleKeys)) {
            $this->CI->session->set_flashdata('error', 'You do not have permission to access that module.');
            redirect($redirect, 'refresh');
        }
    }

    public function getPermissionMatrix() {
        if ($this->permissionCache !== null) {
            return $this->permissionCache;
        }

        $matrix = array();
        foreach ($this->getAvailableRoles() as $role) {
            $matrix[$role] = array();
            foreach (array_keys($this->modules) as $moduleKey) {
                $matrix[$role][$moduleKey] = ($role === 'Super Admin');
            }
        }

        if ($this->CI->db->table_exists('role_permissions')) {
            $rows = $this->CI->db->get('role_permissions')->result();
            foreach ($rows as $row) {
                $role = $this->normalizeRole($row->role);
                $moduleKey = (string) $row->module_key;
                if (!isset($this->modules[$moduleKey])) {
                    continue;
                }
                if ($role === 'Super Admin') {
                    $matrix[$role][$moduleKey] = true;
                    continue;
                }
                $matrix[$role][$moduleKey] = ((int) $row->allowed === 1);
            }
        }

        $this->permissionCache = $matrix;
        return $this->permissionCache;
    }

    public function getDefaultPermissionMatrix() {
        $allModules = array_keys($this->modules);
        $manager = array(
            'dashboard', 'events', 'notices', 'inquiries', 'speech', 'department',
            'committee', 'members', 'board_of_directors', 'cooperative_officers',
            'reports', 'staff', 'seminars', 'attendance',
        );
        $staff = array(
            'dashboard', 'events', 'notices', 'inquiries', 'speech',
            'members', 'reports', 'seminars', 'attendance',
        );
        $viewer = array('dashboard', 'reports');

        $matrix = array();
        foreach ($this->getAvailableRoles() as $role) {
            $matrix[$role] = array();
            foreach ($allModules as $moduleKey) {
                if ($role === 'Super Admin' || $role === 'Admin') {
                    $matrix[$role][$moduleKey] = true;
                } elseif ($role === 'Manager') {
                    $matrix[$role][$moduleKey] = in_array($moduleKey, $manager, true);
                } elseif ($role === 'Staff') {
                    $matrix[$role][$moduleKey] = in_array($moduleKey, $staff, true);
                } else {
                    $matrix[$role][$moduleKey] = in_array($moduleKey, $viewer, true);
                }
            }
        }

        return $matrix;
    }

    public function savePermissionMatrix($postedMatrix) {
        $this->ensureSchema();

        $defaults = $this->getDefaultPermissionMatrix();
        $roles = $this->getAvailableRoles();
        $modules = array_keys($this->modules);

        foreach ($roles as $role) {
            foreach ($modules as $moduleKey) {
                if ($role === 'Super Admin') {
                    $allowed = 1;
                } elseif ($role === 'Admin' && in_array($moduleKey, array('rolesetup', 'users'), true)) {
                    // Prevent locking Admin out of role/user management.
                    $allowed = 1;
                } else {
                    $allowed = (!empty($postedMatrix[$role][$moduleKey])) ? 1 : 0;
                }

                $existing = $this->CI->db
                    ->where('role', $role)
                    ->where('module_key', $moduleKey)
                    ->get('role_permissions')
                    ->row();

                if ($existing) {
                    $this->CI->db
                        ->where('id', (int) $existing->id)
                        ->update('role_permissions', array(
                            'allowed' => $allowed,
                            'updated_at' => date('Y-m-d H:i:s'),
                        ));
                } else {
                    $this->CI->db->insert('role_permissions', array(
                        'role' => $role,
                        'module_key' => $moduleKey,
                        'allowed' => $allowed,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ));
                }
            }
        }

        $this->permissionCache = null;
        return true;
    }

    public function resetPermissionMatrixToDefaults() {
        $this->ensureSchema();
        $this->CI->db->truncate('role_permissions');
        $this->seedDefaultsIfEmpty(true);
        $this->permissionCache = null;
        return true;
    }

    protected function ensureSchema() {
        if ($this->CI->db->table_exists('role_permissions')) {
            return;
        }

        $this->CI->db->query("
            CREATE TABLE IF NOT EXISTS `role_permissions` (
                `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                `role` VARCHAR(50) NOT NULL,
                `module_key` VARCHAR(80) NOT NULL,
                `allowed` TINYINT(1) NOT NULL DEFAULT 0,
                `created_at` DATETIME NULL,
                `updated_at` DATETIME NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `role_module_unique` (`role`, `module_key`),
                KEY `idx_role` (`role`),
                KEY `idx_module_key` (`module_key`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8
        ");
    }

    protected function seedDefaultsIfEmpty($force = false) {
        if (!$this->CI->db->table_exists('role_permissions')) {
            return;
        }

        $count = (int) $this->CI->db->count_all('role_permissions');
        if (!$force && $count > 0) {
            return;
        }

        $matrix = $this->getDefaultPermissionMatrix();
        $now = date('Y-m-d H:i:s');

        foreach ($matrix as $role => $modules) {
            foreach ($modules as $moduleKey => $allowed) {
                $this->CI->db->insert('role_permissions', array(
                    'role' => $role,
                    'module_key' => $moduleKey,
                    'allowed' => $allowed ? 1 : 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ));
            }
        }
    }
}
