<?php
$individual = isset($individual) && is_array($individual) ? $individual : array();
$events = isset($events) && is_array($events) ? $events : array();

$this->load->library('coop_access');
$can_view_attendance = $this->coop_access->canAccess('attendance');
$can_edit = $this->coop_access->canAccess('cooperative_officers');

$fmt = function ($value) {
    $value = trim(strip_tags((string) $value));
    return $value !== '' ? $value : '—';
};
?>
<div class="content wco-officer-view">
    <div class="container-fluid">

        <?php if (empty($individual)) { ?>
            <section class="wco-panel">
                <div class="wco-empty">Officer not found. <a href="<?php echo base_url('dashboard/cooperative_officers/allCooperative_officers'); ?>">Back to All Officers</a></div>
            </section>
        <?php } ?>

        <?php foreach ($individual as $row):
            $full_name = trim($row->fname . ' ' . $row->lname);
            $photo = !empty($row->profileimage)
                ? base_url('images/cooperative_officers/profile/' . $row->profileimage)
                : base_url('images/avatar.png');
            $officer_id = (int) $row->cooperative_officersid;
            $speech = trim(strip_tags((string) $row->speech));

            $info_fields = array(
                array('icon' => 'phone', 'label' => $this->lang->line('dash_gpanel_phone'), 'value' => $fmt($row->phone)),
                array('icon' => 'email', 'label' => $this->lang->line('dash_gpanel_email'), 'value' => $fmt($row->email)),
                array('icon' => 'bookmark', 'label' => $this->lang->line('dash_gpanel_position'), 'value' => $fmt($row->position)),
                array('icon' => 'cake', 'label' => $this->lang->line('dash_gpanel_dob'), 'value' => $fmt($row->dob)),
                array('icon' => 'book', 'label' => $this->lang->line('dash_gpanel_socialstatus'), 'value' => $fmt($row->socialstatus)),
                array('icon' => 'work', 'label' => $this->lang->line('dash_gpanel_job'), 'value' => $fmt($row->job)),
                array('icon' => 'apartment', 'label' => $this->lang->line('dash_gpanel_department'), 'value' => $fmt($row->department)),
                array('icon' => 'map', 'label' => $this->lang->line('dash_gpanel_address'), 'value' => $fmt($row->address)),
                array('icon' => 'public', 'label' => $this->lang->line('dash_gpanel_country'), 'value' => $fmt($row->country)),
                array('icon' => 'location_city', 'label' => $this->lang->line('dash_gpanel_city'), 'value' => $fmt($row->city)),
                array('icon' => 'place', 'label' => $this->lang->line('dash_gpanel_zone'), 'value' => $fmt($row->postal)),
            );
        ?>

        <section class="wco-hero">
            <div class="wco-hero__copy">
                <p class="wco-hero__eyebrow">People</p>
                <h2><?php echo htmlspecialchars($full_name !== '' ? $full_name : 'Officer Profile', ENT_QUOTES, 'UTF-8'); ?></h2>
                <p>Officer profile details shown on the public Cooperative Officers page.</p>
            </div>
            <div class="wco-hero__actions">
                <a href="<?php echo base_url('dashboard/cooperative_officers/allCooperative_officers'); ?>" class="btn btn-outline-light btn-sm">
                    <i class="material-icons">arrow_back</i> <?php echo $this->lang->line('dash_menu_allcooperative_officers'); ?>
                </a>
                <?php if ($can_edit) { ?>
                <a href="<?php echo base_url('dashboard/cooperative_officers/edit/' . $officer_id); ?>" class="btn btn-light btn-sm">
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
                    <span class="wco-officer-profile__role"><?php echo htmlspecialchars($fmt($row->position), ENT_QUOTES, 'UTF-8'); ?></span>
                    <h3 class="wco-officer-profile__name"><?php echo htmlspecialchars($full_name !== '' ? $full_name : 'Unnamed Officer', ENT_QUOTES, 'UTF-8'); ?></h3>
                    <?php if ($speech !== '') { ?>
                        <p class="wco-officer-profile__speech"><?php echo htmlspecialchars($speech, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php } ?>
                </div>
            </div>

            <div class="wco-officer-profile__grid" aria-label="Officer details">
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
                <a href="<?php echo base_url('dashboard/cooperative_officers/edit/' . $officer_id); ?>" class="btn btn-primary btn-sm">
                    <i class="material-icons">edit</i> <?php echo $this->lang->line('dash_gpanel_edit'); ?>
                </a>
                <a href="<?php echo base_url('dashboard/cooperative_officers/delete/' . $officer_id); ?>" class="btn btn-danger btn-sm delete">
                    <i class="material-icons">delete</i> <?php echo $this->lang->line('dash_gpanel_delete'); ?>
                </a>
            </div>
            <?php } ?>
        </section>

        <?php if ($can_view_attendance) { ?>
        <section class="wco-panel wco-officer-attendance">
            <div class="wco-panel__head">
                <h3>Attendance Statistics</h3>
                <p>Attendance records linked to this officer</p>
            </div>
            <div class="wco-officer-attendance__calendar">
                <div id="calendar"></div>
            </div>
            <script>
                $(document).ready(function () {
                    if (typeof $.fn.fullCalendar !== 'function') {
                        return;
                    }
                    $("#calendar").fullCalendar({
                        header: {
                            left: 'prev,next today',
                            center: 'title',
                            right: 'month,agendaWeek,agendaDay,listWeek'
                        },
                        defaultDate: new Date(),
                        height: window.innerWidth < 768 ? 420 : 500,
                        displayEventTime: false,
                        events: [
                            <?php
                            $i = 0;
                            $totalevents = count($events);
                            foreach ($events as $eventRow) {
                                $i++;
                                $title = addslashes($eventRow->type . ' | ' . $eventRow->status);
                                $edate = $eventRow->time;
                                $start = date('Y-m-d', strtotime(str_replace('/', '-', $edate)));
                            ?>
                            {
                                title: '<?php echo $title; ?>',
                                start: '<?php echo $start; ?>'
                            }<?php echo ($i < $totalevents) ? ',' : ''; ?>
                            <?php } ?>
                        ]
                    });
                });
            </script>
        </section>
        <?php } ?>

        <?php endforeach; ?>
    </div>
</div>
