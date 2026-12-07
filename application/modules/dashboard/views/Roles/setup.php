<?php
$roleClassMap = array(
    'Super Admin' => 'role-level-super-admin',
    'Admin' => 'role-level-admin',
    'Manager' => 'role-level-manager',
    'Staff' => 'role-level-staff',
    'Viewer' => 'role-level-viewer',
);
$roleSummaryMap = array(
    'Super Admin' => 'Full access: users, roles, backups, website, reports',
    'Admin' => 'Admin access: users, backups, website, reports',
    'Manager' => 'Operations access: finance, members, events, reports',
    'Staff' => 'Execution access: members, events, notices, reports',
    'Viewer' => 'Read-only access: reports and dashboard overview',
);
?>

<div class="content">
    <div class="container-fluid">

        <?php if ($this->session->flashdata('success')) { ?>
            <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
        <?php } ?>

        <?php if ($this->session->flashdata('error')) { ?>
            <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
        <?php } ?>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" data-background-color="purple">
                        <h4 class="title"><i class="material-icons">admin_panel_settings</i> Users and Roles Setup</h4>
                        <p class="category">Simple role model: Super Admin, Admin, Manager, Staff, Viewer</p>
                    </div>
                    <div class="card-content table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Role</th>
                                    <th>Total Users</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($roleStats as $item) { ?>
                                    <tr>
                                        <td>
                                            <span class="role-chip-badge role-matrix-badge <?php echo isset($roleClassMap[$item->position]) ? $roleClassMap[$item->position] : 'role-level-viewer'; ?>">
                                                <?php echo $item->position; ?>
                                            </span>
                                        </td>
                                        <td><?php echo (int) $item->total; ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" data-background-color="purple">
                        <h4 class="title"><i class="material-icons">groups</i> Assign Roles</h4>
                    </div>
                    <div class="card-content table-responsive">
                        <div class="role-legend-wrap">
                            <span class="role-legend-label">Role Color Legend:</span>
                            <span class="role-chip-badge role-matrix-badge role-level-super-admin">Super Admin</span>
                            <span class="role-chip-badge role-matrix-badge role-level-admin">Admin</span>
                            <span class="role-chip-badge role-matrix-badge role-level-manager">Manager</span>
                            <span class="role-chip-badge role-matrix-badge role-level-staff">Staff</span>
                            <span class="role-chip-badge role-matrix-badge role-level-viewer">Viewer</span>
                        </div>

                        <form method="get" action="<?php echo base_url('dashboard/rolesetup'); ?>" class="role-filter-bar">
                            <div class="role-filter-field">
                                <label>Name</label>
                                <input type="text" name="q" class="form-control" placeholder="Search name" value="<?php echo htmlspecialchars($filters['q'], ENT_QUOTES); ?>">
                            </div>
                            <div class="role-filter-field">
                                <label>Email</label>
                                <input type="text" name="email" class="form-control" placeholder="Search email" value="<?php echo htmlspecialchars($filters['email'], ENT_QUOTES); ?>">
                            </div>
                            <div class="role-filter-field">
                                <label>Role</label>
                                <select name="role" class="form-control">
                                    <option value="">All Roles</option>
                                    <?php foreach ($roles as $role) { ?>
                                        <option value="<?php echo $role; ?>" <?php echo ($filters['role'] === $role) ? 'selected' : ''; ?>><?php echo $role; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="role-filter-actions">
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="material-icons">search</i> Filter
                                </button>
                                <a href="<?php echo base_url('dashboard/rolesetup'); ?>" class="btn btn-default btn-sm">
                                    <i class="material-icons">clear</i> Clear
                                </a>
                            </div>
                        </form>

                        <p class="role-result-count">
                            <?php if ($totalUsers > 0) { ?>
                                Showing <?php echo (int) $showingFrom; ?>&ndash;<?php echo (int) $showingTo; ?> of <?php echo (int) $totalUsers; ?> users
                            <?php } else { ?>
                                No users match the current filters.
                            <?php } ?>
                        </p>

                        <div class="role-assign-list">
                            <?php
                            $legacyRoleMap = array(
                                'Contributor' => 'Staff',
                                'Contibutor' => 'Staff',
                                'Subscriber' => 'Viewer',
                            );
                            foreach ($users as $user) {
                                $lastChange = isset($roleChanges[(int) $user->userid]) ? $roleChanges[(int) $user->userid] : null;
                                $selectedRole = isset($legacyRoleMap[$user->position])
                                    ? $legacyRoleMap[$user->position]
                                    : $user->position;
                                if (!in_array($selectedRole, $roles, true)) {
                                    $selectedRole = 'Viewer';
                                }
                                $helpRole = isset($roleSummaryMap[$selectedRole]) ? $selectedRole : 'Viewer';
                            ?>
                                <div class="role-assign-item">
                                    <div class="role-assign-identity">
                                        <div class="role-assign-name"><?php echo htmlspecialchars($user->fname . ' ' . $user->lname, ENT_QUOTES, 'UTF-8'); ?></div>
                                        <div class="role-assign-email"><?php echo htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8'); ?></div>
                                        <div class="role-assign-meta">
                                            <span class="role-chip-badge role-matrix-badge <?php echo isset($roleClassMap[$selectedRole]) ? $roleClassMap[$selectedRole] : 'role-level-viewer'; ?>">
                                                <?php echo htmlspecialchars($user->position, ENT_QUOTES, 'UTF-8'); ?>
                                            </span>
                                            <?php if ($selectedRole !== $user->position) { ?>
                                                <span class="role-legacy-hint">Maps to <?php echo htmlspecialchars($selectedRole, ENT_QUOTES, 'UTF-8'); ?></span>
                                            <?php } ?>
                                            <span class="role-assign-audit">
                                                <?php if ($lastChange && $lastChange['changed_by'] !== '') { ?>
                                                    Last changed by <?php echo htmlspecialchars($lastChange['changed_by'], ENT_QUOTES); ?>
                                                    <?php if (!empty($lastChange['changed_at'])) { ?>
                                                        on <?php echo htmlspecialchars($lastChange['changed_at'], ENT_QUOTES); ?>
                                                    <?php } ?>
                                                <?php } else { ?>
                                                    Never changed
                                                <?php } ?>
                                            </span>
                                        </div>
                                    </div>
                                    <form method="post" action="<?php echo base_url('dashboard/rolesetup/update'); ?>" class="role-change-form">
                                        <input type="hidden" name="userid" value="<?php echo (int) $user->userid; ?>">
                                        <input type="hidden" name="return_filters[q]" value="<?php echo htmlspecialchars($filters['q'], ENT_QUOTES); ?>">
                                        <input type="hidden" name="return_filters[email]" value="<?php echo htmlspecialchars($filters['email'], ENT_QUOTES); ?>">
                                        <input type="hidden" name="return_filters[role]" value="<?php echo htmlspecialchars($filters['role'], ENT_QUOTES); ?>">
                                        <label class="role-change-label">Change Role</label>
                                        <div class="role-change-controls">
                                            <select name="position" class="form-control role-select" data-original-role="<?php echo htmlspecialchars($user->position, ENT_QUOTES, 'UTF-8'); ?>" required>
                                                <?php foreach ($roles as $role) { ?>
                                                    <option value="<?php echo htmlspecialchars($role, ENT_QUOTES, 'UTF-8'); ?>" <?php echo ($role === $selectedRole) ? 'selected' : ''; ?>><?php echo htmlspecialchars($role, ENT_QUOTES, 'UTF-8'); ?></option>
                                                <?php } ?>
                                            </select>
                                            <button type="submit" class="btn btn-primary btn-sm role-change-save">
                                                <i class="material-icons">save</i> Save
                                            </button>
                                        </div>
                                        <span class="role-help-text"><?php echo $roleSummaryMap[$helpRole]; ?></span>
                                    </form>
                                </div>
                            <?php } ?>
                            <?php if (empty($users)) { ?>
                                <div class="role-assign-empty role-audit-empty">No users found.</div>
                            <?php } ?>
                        </div>

                        <?php if (!empty($pagination)) { ?>
                            <div class="role-pagination-wrap"><?php echo $pagination; ?></div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card wco-perm-card">
                    <div class="card-header" data-background-color="purple">
                        <h4 class="title"><i class="material-icons">rule</i> Module Access by Role</h4>
                        <p class="category">Check modules each role can open in the sidebar and via direct URL. Super Admin always has full access. Admin always keeps Users + Roles Setup.</p>
                    </div>
                    <div class="card-content">
                        <?php
                        $modules = isset($modules) && is_array($modules) ? $modules : array();
                        $permissionMatrix = isset($permissionMatrix) && is_array($permissionMatrix) ? $permissionMatrix : array();
                        $matrixRoles = array('Super Admin', 'Admin', 'Manager', 'Staff', 'Viewer');
                        ?>
                        <form method="post" action="<?php echo base_url('dashboard/rolesetup/savepermissions'); ?>" class="wco-perm-form">
                            <div class="table-responsive">
                                <table class="table table-hover wco-perm-table">
                                    <thead>
                                        <tr>
                                            <th>Module / Sidebar Menu</th>
                                            <?php foreach ($matrixRoles as $role) { ?>
                                                <th class="text-center">
                                                    <span class="role-chip-badge role-matrix-badge <?php echo isset($roleClassMap[$role]) ? $roleClassMap[$role] : 'role-level-viewer'; ?>">
                                                        <?php echo htmlspecialchars($role, ENT_QUOTES, 'UTF-8'); ?>
                                                    </span>
                                                </th>
                                            <?php } ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($modules as $moduleKey => $moduleLabel) { ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($moduleLabel, ENT_QUOTES, 'UTF-8'); ?></strong>
                                                    <div class="wco-perm-key"><?php echo htmlspecialchars($moduleKey, ENT_QUOTES, 'UTF-8'); ?></div>
                                                </td>
                                                <?php foreach ($matrixRoles as $role) {
                                                    $checked = !empty($permissionMatrix[$role][$moduleKey]);
                                                    $locked = ($role === 'Super Admin')
                                                        || ($role === 'Admin' && in_array($moduleKey, array('users', 'rolesetup'), true));
                                                ?>
                                                    <td class="text-center">
                                                        <label class="wco-perm-check">
                                                            <input
                                                                type="checkbox"
                                                                name="permissions[<?php echo htmlspecialchars($role, ENT_QUOTES, 'UTF-8'); ?>][<?php echo htmlspecialchars($moduleKey, ENT_QUOTES, 'UTF-8'); ?>]"
                                                                value="1"
                                                                <?php echo $checked ? 'checked' : ''; ?>
                                                                <?php echo $locked ? 'disabled' : ''; ?>
                                                            >
                                                            <?php if ($locked) { ?>
                                                                <input type="hidden" name="permissions[<?php echo htmlspecialchars($role, ENT_QUOTES, 'UTF-8'); ?>][<?php echo htmlspecialchars($moduleKey, ENT_QUOTES, 'UTF-8'); ?>]" value="1">
                                                            <?php } ?>
                                                        </label>
                                                    </td>
                                                <?php } ?>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="wco-form-actions wco-perm-actions">
                                <button type="submit" formaction="<?php echo base_url('dashboard/rolesetup/resetpermissions'); ?>" class="btn btn-default" onclick="return confirm('Reset all module permissions to defaults?');">
                                    <i class="material-icons">restart_alt</i> Reset Defaults
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="material-icons">save</i> Save Module Permissions
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        var roleSummaryMap = {
            "Super Admin": "Full access: users, roles, backups, website, reports",
            "Admin": "Admin access: users, backups, website, reports",
            "Manager": "Operations access: finance, members, events, reports",
            "Staff": "Execution access: members, events, notices, reports",
            "Viewer": "Read-only access: reports and dashboard overview"
        };

        var selects = document.querySelectorAll('.role-select');
        if (!selects.length) {
            return;
        }

        for (var i = 0; i < selects.length; i++) {
            (function (selectEl) {
                var form = selectEl.closest('form');
                var helpText = form ? form.querySelector('.role-help-text') : null;
                var originalRole = selectEl.getAttribute('data-original-role') || selectEl.value;

                var renderPreview = function () {
                    var selectedRole = selectEl.value;
                    if (helpText) {
                        helpText.textContent = roleSummaryMap[selectedRole] || roleSummaryMap['Viewer'];
                    }
                    if (selectedRole !== originalRole) {
                        selectEl.classList.add('role-pending-change');
                    } else {
                        selectEl.classList.remove('role-pending-change');
                    }
                };

                renderPreview();
                selectEl.addEventListener('change', renderPreview);

                if (form) {
                    form.addEventListener('submit', function (event) {
                        if (selectEl.value === originalRole) {
                            event.preventDefault();
                            alert('No role change detected for this user.');
                            return false;
                        }
                        return true;
                    });
                }
            })(selects[i]);
        }
    })();
</script>
