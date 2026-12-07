<?php
$users = isset($users) && is_array($users) ? $users : array();
$total_users = isset($total_users) ? (int) $total_users : count($users);
$roles = isset($roles) && is_array($roles) ? $roles : array('Super Admin', 'Admin', 'Manager', 'Staff', 'Viewer');
$role_filter = isset($role_filter) ? (string) $role_filter : '';
$newest_user_label = function_exists('getCreateDate') ? getCreateDate('userid', 'users') : '';

$roleClassMap = array(
    'Super Admin' => 'role-level-super-admin',
    'Admin' => 'role-level-admin',
    'Manager' => 'role-level-manager',
    'Staff' => 'role-level-staff',
    'Viewer' => 'role-level-viewer',
);
$legacyRoleMap = array(
    'Contributor' => 'Staff',
    'Contibutor' => 'Staff',
    'Subscriber' => 'Viewer',
);
?>
<div class="content allusers gusers">
    <div class="container-fluid">

        <section class="wco-hero">
            <div class="wco-hero__copy">
                <p class="wco-hero__eyebrow">System</p>
                <h2><?php echo $this->lang->line('dash_alluser_panel_title'); ?></h2>
                <p>Manage dashboard users and their access roles.
                    <?php if ($newest_user_label) { ?>
                        Newest user: <strong><?php echo htmlspecialchars($newest_user_label, ENT_QUOTES, 'UTF-8'); ?></strong>.
                    <?php } ?>
                </p>
            </div>
            <div class="wco-hero__actions">
                <a href="<?php echo base_url('dashboard/rolesetup'); ?>" class="btn btn-outline-light btn-sm">
                    <i class="material-icons">admin_panel_settings</i> Roles Setup
                </a>
                <a href="<?php echo base_url('dashboard/user/adduser'); ?>" class="btn btn-light btn-sm">
                    <i class="material-icons">person_add</i> <?php echo $this->lang->line('dash_menu_adduser'); ?>
                </a>
            </div>
        </section>

        <section class="wco-toolbar wco-users-toolbar">
            <div class="wco-toolbar__meta">
                <span class="wco-toolbar__count"><?php echo $total_users; ?></span>
                <span class="wco-toolbar__label">user<?php echo $total_users === 1 ? '' : 's'; ?></span>
            </div>
            <form method="GET" action="<?php echo base_url('dashboard/user/allusers'); ?>" class="wco-toolbar__filter">
                <label for="roleFilter" class="wco-toolbar__filter-label">Filter by Role</label>
                <select id="roleFilter" name="role" class="form-control" onchange="this.form.submit();">
                    <option value="">All Roles</option>
                    <?php foreach ($roles as $role) {
                        $selected = ($role_filter === $role) ? 'selected' : '';
                    ?>
                        <option value="<?php echo htmlspecialchars($role, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $selected; ?>>
                            <?php echo htmlspecialchars($role, ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php } ?>
                </select>
            </form>
        </section>

        <?php if (empty($users)) { ?>
            <section class="wco-panel">
                <div class="wco-empty">
                    No users found<?php echo $role_filter !== '' ? ' for this role' : ''; ?>.
                    <a href="<?php echo base_url('dashboard/user/adduser'); ?>">Add a user</a>
                </div>
            </section>
        <?php } else { ?>
            <section class="wco-officer-grid wco-users-grid" aria-label="Dashboard users">
                <?php foreach ($users as $row) {
                    $full_name = trim($row->fname . ' ' . $row->lname);
                    $photo = !empty($row->profileimage)
                        ? base_url('images/users/profile/' . $row->profileimage)
                        : base_url('images/avatar.png');
                    $raw_role = (string) $row->position;
                    $mapped_role = isset($legacyRoleMap[$raw_role]) ? $legacyRoleMap[$raw_role] : $raw_role;
                    $role_class = isset($roleClassMap[$mapped_role]) ? $roleClassMap[$mapped_role] : 'role-level-viewer';
                    $phone = !empty($row->phone) ? $row->phone : '—';
                    $email = !empty($row->email) ? $row->email : '—';
                    $country = !empty($row->country) ? $row->country : '—';
                ?>
                <article class="wco-officer-card wco-user-card">
                    <div class="wco-officer-card__media">
                        <img src="<?php echo htmlspecialchars($photo, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($full_name !== '' ? $full_name : 'User', ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="wco-officer-card__body">
                        <span class="role-chip-badge role-matrix-badge <?php echo $role_class; ?>">
                            <?php echo htmlspecialchars($raw_role !== '' ? $raw_role : 'Viewer', ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                        <?php if ($mapped_role !== $raw_role && $raw_role !== '') { ?>
                            <div class="wco-user-card__hint">Maps to <?php echo htmlspecialchars($mapped_role, ENT_QUOTES, 'UTF-8'); ?></div>
                        <?php } ?>
                        <h3 class="wco-officer-card__name"><?php echo htmlspecialchars($full_name !== '' ? $full_name : 'Unnamed User', ENT_QUOTES, 'UTF-8'); ?></h3>
                        <div class="wco-user-card__meta">
                            <span><i class="material-icons">email</i> <?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></span>
                            <span><i class="material-icons">phone</i> <?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?></span>
                            <span><i class="material-icons">public</i> <?php echo htmlspecialchars($country, ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                        <div class="wco-officer-card__actions">
                            <a href="<?php echo base_url('dashboard/user/view/' . (int) $row->userid); ?>" class="btn btn-primary btn-sm">
                                <i class="material-icons">visibility</i> <?php echo $this->lang->line('dash_gpanel_view'); ?>
                            </a>
                            <a href="<?php echo base_url('dashboard/user/edit/' . (int) $row->userid); ?>" class="btn btn-warning btn-sm">
                                <i class="material-icons">edit</i> <?php echo $this->lang->line('dash_gpanel_edit'); ?>
                            </a>
                            <a href="<?php echo base_url('dashboard/user/delete/' . (int) $row->userid); ?>" class="btn btn-danger btn-sm delete">
                                <i class="material-icons">delete</i> <?php echo $this->lang->line('dash_gpanel_delete'); ?>
                            </a>
                        </div>
                    </div>
                </article>
                <?php } ?>
            </section>
        <?php } ?>

    </div>
</div>
