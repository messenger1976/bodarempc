<?php
$cooperative_officers = isset($cooperative_officers) && is_array($cooperative_officers) ? $cooperative_officers : array();
$departments = isset($departments) && is_array($departments) ? $departments : array();
$department_filter = isset($department_filter) ? $department_filter : '';
$total_officers = isset($total_officers) ? (int) $total_officers : count($cooperative_officers);
$pagination = isset($pagination) ? $pagination : '';
$public_officers_url = base_url('home/cooperative_officers');
?>
<div class="content allcooperative_officers">
    <div class="container-fluid">

        <section class="wco-hero">
            <div class="wco-hero__copy">
                <p class="wco-hero__eyebrow">People</p>
                <h2><?php echo $this->lang->line('dash_menu_allcooperative_officers'); ?></h2>
                <p>Manage cooperative officers shown on the public website leadership pages.
                    <?php if ($department_filter !== '') { ?>
                        Filtered by <strong><?php echo htmlspecialchars($department_filter, ENT_QUOTES, 'UTF-8'); ?></strong>.
                    <?php } ?>
                </p>
            </div>
            <div class="wco-hero__actions">
                <a href="<?php echo $public_officers_url; ?>" target="_blank" rel="noopener" class="btn btn-outline-light btn-sm">
                    <i class="material-icons">open_in_new</i> View on Website
                </a>
                <a href="<?php echo base_url('dashboard/cooperative_officers/addcooperative_officers'); ?>" class="btn btn-light btn-sm">
                    <i class="material-icons">person_add</i> <?php echo $this->lang->line('dash_menu_addcooperative_officers'); ?>
                </a>
            </div>
        </section>

        <section class="wco-toolbar wco-officers-toolbar">
            <div class="wco-toolbar__meta">
                <span class="wco-toolbar__count"><?php echo $total_officers; ?></span>
                <span class="wco-toolbar__label">officer<?php echo $total_officers === 1 ? '' : 's'; ?></span>
            </div>
            <form method="GET" action="<?php echo base_url('dashboard/cooperative_officers/allCooperative_officers'); ?>" class="wco-toolbar__filter">
                <label for="departmentFilter" class="wco-toolbar__filter-label">Filter by Department</label>
                <select id="departmentFilter" name="department" class="form-control" onchange="this.form.submit();">
                    <option value="">All Departments</option>
                    <?php foreach ($departments as $dept) {
                        $selected = ($department_filter == $dept->departmentname) ? 'selected' : '';
                    ?>
                        <option value="<?php echo htmlspecialchars($dept->departmentname, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $selected; ?>>
                            <?php echo htmlspecialchars($dept->departmentname, ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php } ?>
                </select>
            </form>
        </section>

        <?php if (empty($cooperative_officers)) { ?>
            <section class="wco-panel">
                <div class="wco-empty">
                    No officers found<?php echo $department_filter !== '' ? ' for this department' : ''; ?>.
                    <a href="<?php echo base_url('dashboard/cooperative_officers/addcooperative_officers'); ?>">Add an officer</a>
                </div>
            </section>
        <?php } else { ?>
            <section class="wco-officer-grid" aria-label="Cooperative officers">
                <?php foreach ($cooperative_officers as $row) {
                    $full_name = trim($row->fname . ' ' . $row->lname);
                    $photo = !empty($row->profileimage)
                        ? base_url('images/cooperative_officers/profile/' . $row->profileimage)
                        : base_url('images/avatar.png');
                    $department = !empty($row->department) ? $row->department : 'N/A';
                    $speech = word_limiter(strip_tags($row->speech), 20);
                ?>
                <article class="wco-officer-card">
                    <div class="wco-officer-card__media">
                        <img src="<?php echo htmlspecialchars($photo, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="wco-officer-card__body">
                        <span class="wco-officer-card__role"><?php echo htmlspecialchars($row->position, ENT_QUOTES, 'UTF-8'); ?></span>
                        <h3 class="wco-officer-card__name"><?php echo htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8'); ?></h3>
                        <span class="wco-officer-card__dept">
                            <i class="material-icons">apartment</i>
                            <?php echo htmlspecialchars($department, ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                        <?php if (!empty($speech)) { ?>
                            <p class="wco-officer-card__speech"><?php echo $speech; ?></p>
                        <?php } ?>
                        <div class="wco-officer-card__actions">
                            <a href="<?php echo base_url('dashboard/cooperative_officers/view/' . $row->cooperative_officersid); ?>" class="btn btn-primary btn-sm">
                                <i class="material-icons">visibility</i> <?php echo $this->lang->line('dash_gpanel_view'); ?>
                            </a>
                            <a href="<?php echo base_url('dashboard/cooperative_officers/edit/' . $row->cooperative_officersid); ?>" class="btn btn-warning btn-sm">
                                <i class="material-icons">edit</i> <?php echo $this->lang->line('dash_gpanel_edit'); ?>
                            </a>
                            <a href="<?php echo base_url('dashboard/cooperative_officers/delete/' . $row->cooperative_officersid); ?>" class="btn btn-danger btn-sm delete">
                                <i class="material-icons">delete</i> <?php echo $this->lang->line('dash_gpanel_delete'); ?>
                            </a>
                        </div>
                    </div>
                </article>
                <?php } ?>
            </section>
        <?php } ?>

        <?php if (!empty($pagination)) { ?>
            <nav class="wco-pagination" aria-label="Officers pagination">
                <?php echo $pagination; ?>
            </nav>
        <?php } ?>

    </div>
</div>
