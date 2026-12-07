<?php
$indiUser = isset($indiUser) && is_array($indiUser) ? $indiUser : array();

$this->load->library('coop_access');
$can_edit = $this->coop_access->canAccess('users');

$fmt = function ($value) {
    $value = trim(strip_tags((string) $value));
    return $value !== '' ? $value : '—';
};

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
<div class="content wco-officer-view wco-user-view">
    <div class="container-fluid">

        <?php if (empty($indiUser)) { ?>
            <section class="wco-panel">
                <div class="wco-empty">User not found. <a href="<?php echo base_url('dashboard/user/allusers'); ?>">Back to All Users</a></div>
            </section>
        <?php } ?>

        <?php foreach ($indiUser as $row):
            $full_name = trim($row->fname . ' ' . $row->lname);
            $photo = !empty($row->profileimage)
                ? base_url('images/users/profile/' . $row->profileimage)
                : base_url('images/avatar.png');
            $user_id = (int) $row->userid;
            $about = trim(strip_tags((string) $row->about));
            $raw_role = (string) $row->position;
            $mapped_role = isset($legacyRoleMap[$raw_role]) ? $legacyRoleMap[$raw_role] : $raw_role;
            $role_class = isset($roleClassMap[$mapped_role]) ? $roleClassMap[$mapped_role] : 'role-level-viewer';

            $info_fields = array(
                array('icon' => 'phone', 'label' => $this->lang->line('dash_gpanel_phone'), 'value' => $fmt($row->phone)),
                array('icon' => 'email', 'label' => $this->lang->line('dash_gpanel_email'), 'value' => $fmt($row->email)),
                array('icon' => 'admin_panel_settings', 'label' => $this->lang->line('dash_gpanel_position'), 'value' => $fmt($row->position)),
                array('icon' => 'cake', 'label' => $this->lang->line('dash_gpanel_dob'), 'value' => $fmt($row->dob)),
                array('icon' => 'flag', 'label' => $this->lang->line('dash_gpanel_nationality'), 'value' => $fmt(isset($row->nationality) ? $row->nationality : '')),
                array('icon' => 'map', 'label' => $this->lang->line('dash_gpanel_address'), 'value' => $fmt($row->address)),
                array('icon' => 'public', 'label' => $this->lang->line('dash_gpanel_country'), 'value' => $fmt($row->country)),
                array('icon' => 'location_city', 'label' => $this->lang->line('dash_gpanel_city'), 'value' => $fmt($row->city)),
                array('icon' => 'place', 'label' => $this->lang->line('dash_gpanel_zone'), 'value' => $fmt($row->postal)),
            );
        ?>

        <section class="wco-hero">
            <div class="wco-hero__copy">
                <p class="wco-hero__eyebrow">System</p>
                <h2><?php echo htmlspecialchars($full_name !== '' ? $full_name : 'User Profile', ENT_QUOTES, 'UTF-8'); ?></h2>
                <p>Dashboard user profile and access role details.</p>
            </div>
            <div class="wco-hero__actions">
                <a href="<?php echo base_url('dashboard/user/allusers'); ?>" class="btn btn-outline-light btn-sm">
                    <i class="material-icons">arrow_back</i> <?php echo $this->lang->line('dash_menu_allusers'); ?>
                </a>
                <?php if ($can_edit) { ?>
                <a href="<?php echo base_url('dashboard/user/edit/' . $user_id); ?>" class="btn btn-light btn-sm">
                    <i class="material-icons">edit</i> <?php echo $this->lang->line('dash_gpanel_edit'); ?>
                </a>
                <?php } ?>
            </div>
        </section>

        <section class="wco-panel wco-officer-profile">
            <div class="wco-officer-profile__head">
                <div class="wco-officer-profile__photo">
                    <img src="<?php echo htmlspecialchars($photo, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="wco-officer-profile__intro">
                    <span class="role-chip-badge role-matrix-badge <?php echo $role_class; ?>">
                        <?php echo htmlspecialchars($raw_role !== '' ? $raw_role : 'Viewer', ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                    <?php if ($mapped_role !== $raw_role && $raw_role !== '') { ?>
                        <div class="wco-user-card__hint">Maps to <?php echo htmlspecialchars($mapped_role, ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php } ?>
                    <h3 class="wco-officer-profile__name"><?php echo htmlspecialchars($full_name !== '' ? $full_name : 'Unnamed User', ENT_QUOTES, 'UTF-8'); ?></h3>
                    <?php if ($about !== '') { ?>
                        <p class="wco-officer-profile__speech"><?php echo htmlspecialchars($about, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php } ?>
                </div>
            </div>

            <div class="wco-officer-profile__grid" aria-label="User details">
                <?php foreach ($info_fields as $field) { ?>
                    <div class="wco-officer-profile__item">
                        <span class="wco-officer-profile__icon" aria-hidden="true">
                            <i class="material-icons"><?php echo htmlspecialchars($field['icon'], ENT_QUOTES, 'UTF-8'); ?></i>
                        </span>
                        <div class="wco-officer-profile__meta">
                            <span class="wco-officer-profile__label"><?php echo htmlspecialchars($field['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <span class="wco-officer-profile__value"><?php echo htmlspecialchars($field['value'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <?php if ($can_edit) { ?>
            <div class="wco-officer-profile__actions">
                <a href="<?php echo base_url('dashboard/user/edit/' . $user_id); ?>" class="btn btn-primary btn-sm">
                    <i class="material-icons">edit</i> <?php echo $this->lang->line('dash_gpanel_edit'); ?>
                </a>
                <a href="<?php echo base_url('dashboard/user/delete/' . $user_id); ?>" class="btn btn-danger btn-sm delete">
                    <i class="material-icons">delete</i> <?php echo $this->lang->line('dash_gpanel_delete'); ?>
                </a>
            </div>
            <?php } ?>
        </section>

        <?php endforeach; ?>
    </div>
</div>
