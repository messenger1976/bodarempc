<?php
$this->load->library('coop_access');
$user_position = $this->coop_access->getCurrentRole();
$role_label = $user_position;

$kpi_events = isset($kpi_events) ? (int) $kpi_events : 0;
$kpi_events_upcoming = isset($kpi_events_upcoming) ? (int) $kpi_events_upcoming : 0;
$kpi_gallery = isset($kpi_gallery) ? (int) $kpi_gallery : 0;
$kpi_slider = isset($kpi_slider) ? (int) $kpi_slider : 0;
$kpi_pages = isset($kpi_pages) ? (int) $kpi_pages : 0;
$kpi_officers = isset($kpi_officers) ? (int) $kpi_officers : 0;
$kpi_inquiries = isset($kpi_inquiries) ? (int) $kpi_inquiries : 0;
$kpi_inquiries_unread = isset($kpi_inquiries_unread) ? (int) $kpi_inquiries_unread : 0;
$recent_inquiries = isset($recent_inquiries) && is_array($recent_inquiries) ? $recent_inquiries : array();
$upcoming_events = isset($upcoming_events) && is_array($upcoming_events) ? $upcoming_events : array();

$can_manage_website = $this->coop_access->canAccess('website');
$can_manage_content = $this->coop_access->canAccessAny(array('events', 'notices', 'website', 'speech'));
$can_manage_people = $this->coop_access->canAccessAny(array('members', 'department', 'committee', 'board_of_directors', 'cooperative_officers', 'staff'));

$inquiry_status_label = function ($status) {
    $map = array(
        'new' => 'New',
        'guest_replied' => 'Guest Replied',
        'read' => 'Read',
        'replied' => 'Replied',
        'closed' => 'Closed',
    );
    return isset($map[$status]) ? $map[$status] : ucfirst((string) $status);
};

$format_relative_time = function ($datetime) {
    if (empty($datetime)) {
        return '';
    }
    $ts = strtotime($datetime);
    if (!$ts) {
        return '';
    }
    $diff = time() - $ts;
    if ($diff < 60) {
        return 'Just now';
    }
    if ($diff < 3600) {
        return floor($diff / 60) . 'm ago';
    }
    if ($diff < 86400) {
        return floor($diff / 3600) . 'h ago';
    }
    if ($diff < 604800) {
        return floor($diff / 86400) . 'd ago';
    }
    return date('M j, Y', $ts);
};

$parse_event_parts = function ($eventdate) {
    $parts = array('day' => '--', 'mon' => '---');
    if (empty($eventdate)) {
        return $parts;
    }
    $ts = strtotime(str_replace('/', '-', $eventdate));
    if (!$ts && preg_match('/^(\d{1,2})-(\d{1,2})-(\d{4})$/', $eventdate, $m)) {
        $ts = strtotime($m[3] . '-' . $m[2] . '-' . $m[1]);
    }
    if ($ts) {
        $parts['day'] = date('d', $ts);
        $parts['mon'] = strtoupper(date('M', $ts));
    }
    return $parts;
};
?>
<div class="content">
    <div class="container-fluid">

        <section class="wco-hero">
            <div class="wco-hero__copy">
                <p class="wco-hero__eyebrow">Website Content Operations</p>
                <h2>Website Operations Dashboard</h2>
                <p>Manage content that appears on bodare.com. Signed in as <strong><?php echo htmlspecialchars($role_label, ENT_QUOTES, 'UTF-8'); ?></strong>.</p>
            </div>
            <div class="wco-hero__actions">
                <a href="<?php echo base_url(); ?>" target="_blank" rel="noopener" class="btn btn-outline-light btn-sm">
                    <i class="material-icons">open_in_new</i> View Website
                </a>
                <?php if ($can_manage_content) { ?>
                <a href="<?php echo base_url('dashboard/inquiry/allinquiries'); ?>" class="btn btn-light btn-sm">
                    <i class="material-icons">mail</i> Inquiries
                    <?php if ($kpi_inquiries_unread > 0) { ?>
                        <span class="wco-badge-count"><?php echo $kpi_inquiries_unread; ?></span>
                    <?php } ?>
                </a>
                <?php } ?>
            </div>
        </section>

        <section class="wco-kpi-grid" aria-label="Website content overview">
            <?php
            $kpi_cards = array(
                array(
                    'href' => $can_manage_content ? base_url('dashboard/event/allevents') : '',
                    'icon' => 'event',
                    'label' => 'Published Events',
                    'value' => $kpi_events,
                    'hint' => $kpi_events_upcoming . ' upcoming',
                ),
                array(
                    'href' => $can_manage_website ? base_url('dashboard/website/gallery') : '',
                    'icon' => 'photo_library',
                    'label' => 'Gallery Items',
                    'value' => $kpi_gallery,
                    'hint' => $kpi_slider . ' slider slides',
                ),
                array(
                    'href' => $can_manage_content ? base_url('dashboard/inquiry/allinquiries') : '',
                    'icon' => 'mark_email_unread',
                    'label' => 'Unread Inquiries',
                    'value' => $kpi_inquiries_unread,
                    'hint' => $kpi_inquiries . ' total',
                ),
                array(
                    'href' => $can_manage_people ? base_url('dashboard/cooperative_officers/allCooperative_officers') : '',
                    'icon' => 'badge',
                    'label' => 'Active Officers',
                    'value' => $kpi_officers,
                    'hint' => 'Shown on website',
                ),
            );
            foreach ($kpi_cards as $card) {
                $tag = $card['href'] !== '' ? 'a' : 'div';
                $href_attr = $card['href'] !== '' ? ' href="' . htmlspecialchars($card['href'], ENT_QUOTES, 'UTF-8') . '"' : '';
            ?>
            <<?php echo $tag; ?> class="wco-kpi"<?php echo $href_attr; ?>>
                <span class="wco-kpi__icon"><i class="material-icons"><?php echo htmlspecialchars($card['icon'], ENT_QUOTES, 'UTF-8'); ?></i></span>
                <span class="wco-kpi__meta">
                    <span class="wco-kpi__label"><?php echo htmlspecialchars($card['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                    <span class="wco-kpi__value"><?php echo (int) $card['value']; ?></span>
                    <span class="wco-kpi__hint"><?php echo htmlspecialchars($card['hint'], ENT_QUOTES, 'UTF-8'); ?></span>
                </span>
            </<?php echo $tag; ?>>
            <?php } ?>
        </section>

        <?php if ($can_manage_website || $can_manage_content) { ?>
        <section class="wco-quick-scroll" aria-label="Quick actions">
            <?php if ($can_manage_website) { ?>
            <a class="wco-chip" href="<?php echo base_url('dashboard/website/slider'); ?>"><i class="material-icons">view_carousel</i> Slider</a>
            <a class="wco-chip" href="<?php echo base_url('dashboard/website/gallery'); ?>"><i class="material-icons">collections</i> Gallery</a>
            <a class="wco-chip" href="<?php echo base_url('dashboard/website/header'); ?>"><i class="material-icons">settings</i> Basic Info</a>
            <a class="wco-chip" href="<?php echo base_url('dashboard/page'); ?>"><i class="material-icons">article</i> Pages</a>
            <?php } ?>
            <?php if ($can_manage_content) { ?>
            <a class="wco-chip" href="<?php echo base_url('dashboard/event/allevents'); ?>"><i class="material-icons">event</i> Events</a>
            <a class="wco-chip" href="<?php echo base_url('dashboard/inquiry/allinquiries'); ?>"><i class="material-icons">mail</i> Inquiries</a>
            <?php } ?>
            <?php if ($can_manage_people) { ?>
            <a class="wco-chip" href="<?php echo base_url('dashboard/cooperative_officers/allCooperative_officers'); ?>"><i class="material-icons">groups</i> Officers</a>
            <?php } ?>
        </section>
        <?php } ?>

        <div class="wco-main-grid">
            <section class="wco-panel">
                <div class="wco-panel__head">
                    <h3>Website Content Shortcuts</h3>
                    <p>Jump to modules that power public pages</p>
                </div>
                <div class="wco-shortcut-grid">
                    <?php if ($can_manage_website) { ?>
                    <a class="wco-shortcut" href="<?php echo base_url('dashboard/website/slider'); ?>">
                        <span class="wco-shortcut__icon"><i class="material-icons">view_carousel</i></span>
                        <span class="wco-shortcut__text">
                            <strong>Slider</strong>
                            <span>Homepage hero slides</span>
                        </span>
                    </a>
                    <a class="wco-shortcut" href="<?php echo base_url('dashboard/website/gallery'); ?>">
                        <span class="wco-shortcut__icon"><i class="material-icons">photo_library</i></span>
                        <span class="wco-shortcut__text">
                            <strong>Gallery</strong>
                            <span>Photo gallery page</span>
                        </span>
                    </a>
                    <a class="wco-shortcut" href="<?php echo base_url('dashboard/page'); ?>">
                        <span class="wco-shortcut__icon"><i class="material-icons">description</i></span>
                        <span class="wco-shortcut__text">
                            <strong>Pages</strong>
                            <span><?php echo $kpi_pages; ?> CMS pages</span>
                        </span>
                    </a>
                    <a class="wco-shortcut" href="<?php echo base_url('dashboard/menu'); ?>">
                        <span class="wco-shortcut__icon"><i class="material-icons">menu</i></span>
                        <span class="wco-shortcut__text">
                            <strong>Menus</strong>
                            <span>Navbar &amp; footer links</span>
                        </span>
                    </a>
                    <?php } ?>
                    <?php if ($can_manage_content) { ?>
                    <a class="wco-shortcut" href="<?php echo base_url('dashboard/event/allevents'); ?>">
                        <span class="wco-shortcut__icon"><i class="material-icons">event</i></span>
                        <span class="wco-shortcut__text">
                            <strong>Events</strong>
                            <span>Public events listing</span>
                        </span>
                    </a>
                    <a class="wco-shortcut" href="<?php echo base_url('dashboard/inquiry/allinquiries'); ?>">
                        <span class="wco-shortcut__icon"><i class="material-icons">contact_mail</i></span>
                        <span class="wco-shortcut__text">
                            <strong>Contact Inquiries</strong>
                            <span>Website contact form</span>
                        </span>
                    </a>
                    <a class="wco-shortcut" href="<?php echo base_url('dashboard/notice/allnotices'); ?>">
                        <span class="wco-shortcut__icon"><i class="material-icons">campaign</i></span>
                        <span class="wco-shortcut__text">
                            <strong>Notices</strong>
                            <span>Announcements</span>
                        </span>
                    </a>
                    <?php } ?>
                    <?php if ($can_manage_people) { ?>
                    <a class="wco-shortcut" href="<?php echo base_url('dashboard/cooperative_officers/allCooperative_officers'); ?>">
                        <span class="wco-shortcut__icon"><i class="material-icons">badge</i></span>
                        <span class="wco-shortcut__text">
                            <strong>Officers</strong>
                            <span>Leadership profiles</span>
                        </span>
                    </a>
                    <a class="wco-shortcut" href="<?php echo base_url('dashboard/board_of_directors/allBoard_of_directors'); ?>">
                        <span class="wco-shortcut__icon"><i class="material-icons">account_balance</i></span>
                        <span class="wco-shortcut__text">
                            <strong>Board of Directors</strong>
                            <span>Board profiles</span>
                        </span>
                    </a>
                    <?php } ?>
                    <?php if ($user_position === 'Viewer' || (!$can_manage_website && !$can_manage_content && !$can_manage_people)) { ?>
                    <a class="wco-shortcut" href="<?php echo base_url('dashboard/dashboard/reports'); ?>">
                        <span class="wco-shortcut__icon"><i class="material-icons">assessment</i></span>
                        <span class="wco-shortcut__text">
                            <strong>Analytics Reports</strong>
                            <span>Read-only summaries</span>
                        </span>
                    </a>
                    <?php } ?>
                </div>
            </section>

            <section class="wco-panel">
                <div class="wco-panel__head wco-panel__head--row">
                    <div>
                        <h3>Recent Inquiries</h3>
                        <p>Latest website contact messages</p>
                    </div>
                    <?php if ($can_manage_content) { ?>
                    <a class="wco-link" href="<?php echo base_url('dashboard/inquiry/allinquiries'); ?>">View all</a>
                    <?php } ?>
                </div>
                <div class="wco-inquiry-list">
                    <?php if (empty($recent_inquiries)) { ?>
                        <div class="wco-empty">No inquiries yet.</div>
                    <?php } else { ?>
                        <?php foreach ($recent_inquiries as $inquiry) {
                            $status = isset($inquiry->status) ? $inquiry->status : '';
                            $status_class = 'is-' . preg_replace('/[^a-z_]/', '', strtolower($status));
                            $preview = isset($inquiry->message) ? strip_tags($inquiry->message) : '';
                            if (function_exists('mb_substr')) {
                                $preview = mb_substr($preview, 0, 90);
                            } else {
                                $preview = substr($preview, 0, 90);
                            }
                            $when = !empty($inquiry->created_at) ? $inquiry->created_at : (isset($inquiry->cdate) ? $inquiry->cdate : '');
                            $href = $can_manage_content
                                ? base_url('dashboard/inquiry/view/' . (int) $inquiry->inquiryid)
                                : '#';
                        ?>
                        <a class="wco-inquiry <?php echo htmlspecialchars($status_class, ENT_QUOTES, 'UTF-8'); ?>" href="<?php echo $href; ?>">
                            <span class="wco-inquiry__icon"><i class="material-icons">mail_outline</i></span>
                            <span class="wco-inquiry__body">
                                <span class="wco-inquiry__top">
                                    <strong><?php echo htmlspecialchars(isset($inquiry->name) ? $inquiry->name : 'Guest', ENT_QUOTES, 'UTF-8'); ?></strong>
                                    <span class="wco-status"><?php echo htmlspecialchars($inquiry_status_label($status), ENT_QUOTES, 'UTF-8'); ?></span>
                                </span>
                                <span class="wco-inquiry__subject"><?php echo htmlspecialchars(isset($inquiry->subject) ? $inquiry->subject : '', ENT_QUOTES, 'UTF-8'); ?></span>
                                <span class="wco-inquiry__preview"><?php echo htmlspecialchars($preview, ENT_QUOTES, 'UTF-8'); ?></span>
                            </span>
                            <span class="wco-inquiry__meta">
                                <span><?php echo htmlspecialchars($format_relative_time($when), ENT_QUOTES, 'UTF-8'); ?></span>
                                <i class="material-icons">chevron_right</i>
                            </span>
                        </a>
                        <?php } ?>
                    <?php } ?>
                </div>
            </section>
        </div>

        <section class="wco-panel wco-panel--events">
            <div class="wco-panel__head wco-panel__head--row">
                <div>
                    <h3>Upcoming Events</h3>
                    <p>Published events for the public Events page</p>
                </div>
                <?php if ($can_manage_content) { ?>
                <a class="wco-link" href="<?php echo base_url('dashboard/event/allevents'); ?>">Manage events</a>
                <?php } ?>
            </div>
            <div class="wco-event-list">
                <?php if (empty($upcoming_events)) { ?>
                    <div class="wco-empty">No published events yet.
                        <?php if ($can_manage_content) { ?>
                            <a href="<?php echo base_url('dashboard/event/addevent'); ?>">Add an event</a>
                        <?php } ?>
                    </div>
                <?php } else { ?>
                    <?php foreach ($upcoming_events as $event) {
                        $dateParts = $parse_event_parts(isset($event->eventdate) ? $event->eventdate : '');
                        $is_upcoming = false;
                        $ts = strtotime(str_replace('/', '-', isset($event->eventdate) ? $event->eventdate : ''));
                        if (!$ts && preg_match('/^(\d{1,2})-(\d{1,2})-(\d{4})$/', isset($event->eventdate) ? $event->eventdate : '', $m)) {
                            $ts = strtotime($m[3] . '-' . $m[2] . '-' . $m[1]);
                        }
                        if ($ts && $ts >= strtotime('today')) {
                            $is_upcoming = true;
                        }
                        $event_href = $can_manage_content
                            ? base_url('dashboard/event/view/' . (int) $event->eventid)
                            : base_url('home/event');
                    ?>
                    <a class="wco-event" href="<?php echo $event_href; ?>">
                        <span class="wco-event__date">
                            <span class="wco-event__mon"><?php echo htmlspecialchars($dateParts['mon'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <span class="wco-event__day"><?php echo htmlspecialchars($dateParts['day'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </span>
                        <span class="wco-event__body">
                            <strong><?php echo htmlspecialchars(isset($event->eventtitle) ? $event->eventtitle : 'Event', ENT_QUOTES, 'UTF-8'); ?></strong>
                            <span class="wco-event__loc">
                                <i class="material-icons">place</i>
                                <?php echo htmlspecialchars(isset($event->eventlocation) ? $event->eventlocation : 'Location TBA', ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </span>
                        <span class="wco-event__badge <?php echo $is_upcoming ? 'is-upcoming' : 'is-published'; ?>">
                            <?php echo $is_upcoming ? 'Upcoming' : 'Published'; ?>
                        </span>
                    </a>
                    <?php } ?>
                <?php } ?>
            </div>
        </section>

        <?php if ($this->coop_access->hasMinimumRole('Admin')) { ?>
        <section class="wco-admin-actions">
            <a href="<?php echo base_url('dashboard/user/allusers'); ?>" class="btn btn-primary btn-sm"><i class="material-icons">people</i> Manage Users</a>
            <a href="<?php echo base_url('dashboard/rolesetup'); ?>" class="btn btn-primary btn-sm"><i class="material-icons">admin_panel_settings</i> Roles Setup</a>
            <a href="<?php echo base_url('dashboard/setting/backup'); ?>" class="btn btn-primary btn-sm"><i class="material-icons">backup</i> Backup Settings</a>
            <a href="<?php echo base_url('dashboard/dashboard/reports'); ?>" class="btn btn-default btn-sm"><i class="material-icons">assessment</i> Analytics Reports</a>
        </section>
        <?php } elseif ($user_position === 'Manager') { ?>
        <section class="wco-admin-actions">
            <a href="<?php echo base_url('dashboard/member/allmembers'); ?>" class="btn btn-primary btn-sm"><i class="material-icons">groups</i> Members</a>
            <a href="<?php echo base_url('dashboard/event/allevents'); ?>" class="btn btn-primary btn-sm"><i class="material-icons">event</i> Events</a>
            <a href="<?php echo base_url('dashboard/notice/allnotices'); ?>" class="btn btn-primary btn-sm"><i class="material-icons">campaign</i> Notices</a>
            <a href="<?php echo base_url('dashboard/dashboard/reports'); ?>" class="btn btn-default btn-sm"><i class="material-icons">assessment</i> Reports</a>
        </section>
        <?php } elseif ($user_position === 'Staff') { ?>
        <section class="wco-admin-actions">
            <a href="<?php echo base_url('dashboard/member/addmember'); ?>" class="btn btn-primary btn-sm"><i class="material-icons">person_add</i> Add Member</a>
            <a href="<?php echo base_url('dashboard/event/addevent'); ?>" class="btn btn-primary btn-sm"><i class="material-icons">event</i> Add Event</a>
            <a href="<?php echo base_url('dashboard/notice/addnotice'); ?>" class="btn btn-primary btn-sm"><i class="material-icons">campaign</i> Add Notice</a>
            <a href="<?php echo base_url('dashboard/dashboard/reports'); ?>" class="btn btn-default btn-sm"><i class="material-icons">assessment</i> Reports</a>
        </section>
        <?php } else { ?>
        <section class="wco-admin-actions">
            <p class="wco-viewer-note">You have read-only access. Open Analytics Reports for cooperative summaries.</p>
            <a href="<?php echo base_url('dashboard/dashboard/reports'); ?>" class="btn btn-primary btn-sm"><i class="material-icons">assessment</i> Open Reports</a>
        </section>
        <?php } ?>

    </div>
</div>
