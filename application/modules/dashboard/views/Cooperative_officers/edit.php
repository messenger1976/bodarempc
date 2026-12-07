<?php
$individual = isset($individual) && is_array($individual) ? $individual : array();
$family = isset($family) && is_array($family) ? $family : array();
$department_list = isset($department) && is_array($department) ? $department : array();
?>
<div class="content">
    <div class="container-fluid">

        <?php foreach ($individual as $row):
            $full_name = trim($row->fname . ' ' . $row->lname);
            $current_photo = !empty($row->profileimage)
                ? base_url('images/cooperative_officers/profile/' . $row->profileimage)
                : base_url('images/upload.png');
            $update_title = $this->lang->line('dash_updatecooperative_officers_panel_title');
            if (!$update_title) {
                $update_title = 'Update Officer';
            }
        ?>

        <section class="wco-hero">
            <div class="wco-hero__copy">
                <p class="wco-hero__eyebrow">People</p>
                <h2><?php echo htmlspecialchars($update_title, ENT_QUOTES, 'UTF-8'); ?></h2>
                <p>Update profile details for <strong><?php echo htmlspecialchars($full_name !== '' ? $full_name : 'this officer', ENT_QUOTES, 'UTF-8'); ?></strong>.
                    (*) <?php echo $this->lang->line('dash_gpanel_mfar'); ?></p>
            </div>
            <div class="wco-hero__actions">
                <a href="<?php echo base_url('dashboard/cooperative_officers/view/' . (int) $row->cooperative_officersid); ?>" class="btn btn-outline-light btn-sm">
                    <i class="material-icons">visibility</i> <?php echo $this->lang->line('dash_gpanel_view'); ?>
                </a>
                <a href="<?php echo base_url('dashboard/cooperative_officers/allCooperative_officers'); ?>" class="btn btn-light btn-sm">
                    <i class="material-icons">arrow_back</i> <?php echo $this->lang->line('dash_menu_allcooperative_officers'); ?>
                </a>
            </div>
        </section>

        <form id="updateCooperative_officersForm" class="form-horizontal wco-basic-form wco-officer-form" action="<?php echo base_url(); ?>dashboard/cooperative_officers/update" method="post" enctype="multipart/form-data">
            <input type="hidden" id="cooperative_officersid" name="cooperative_officersid" value="<?php echo (int) $row->cooperative_officersid; ?>">

            <section class="wco-panel wco-basic-panel">
                <div class="wco-panel__head">
                    <h3>Profile Photo</h3>
                    <p>Photo shown on the public Cooperative Officers page</p>
                </div>
                <div class="row">
                    <div class="col-md-offset-3 col-md-6">
                        <div class="wco-photo-current">
                            <img src="<?php echo htmlspecialchars($current_photo, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8'); ?>">
                            <span>Current photo</span>
                        </div>
                        <div class="imageWrapper" style="background-image: url(<?php echo base_url(); ?>images/upload.png);">
                            <img id="image" src="">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group label-floating">
                            <p class="image_select_text"><i class="material-icons">add_a_photo</i> <?php echo $this->lang->line('dash_gpanel_spp'); ?></p>
                            <input type="file" onchange="previewFile()" name="profileimage" id="profileimage" accept="image/*">
                            <input type="hidden" name="x" id="x">
                            <input type="hidden" name="y" id="y">
                            <input type="hidden" name="width" id="width">
                            <input type="hidden" name="height" id="height">
                        </div>
                    </div>
                </div>
            </section>

            <section class="wco-panel wco-basic-panel">
                <div class="wco-panel__head">
                    <h3>Basic Details</h3>
                    <p>Name, contact, position, and department</p>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="fname"><?php echo $this->lang->line('dash_gpanel_fname'); ?> (*)</label>
                            <input type="text" id="fname" name="fname" class="form-control" value="<?php echo htmlspecialchars($row->fname, ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="lname"><?php echo $this->lang->line('dash_gpanel_lname'); ?></label>
                            <input type="text" id="lname" name="lname" class="form-control" value="<?php echo htmlspecialchars($row->lname, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="phone"><?php echo $this->lang->line('dash_gpanel_phone'); ?> (*)</label>
                            <input type="text" id="phone" name="phone" class="form-control" value="<?php echo htmlspecialchars($row->phone, ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="email"><?php echo $this->lang->line('dash_gpanel_email'); ?></label>
                            <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($row->email, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="position"><?php echo $this->lang->line('dash_gpanel_position'); ?> (*)</label>
                            <input type="text" id="position" name="position" class="form-control" value="<?php echo htmlspecialchars($row->position, ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group label-floating">
                            <label class="control-label" for="department"><?php echo $this->lang->line('dash_gpanel_department'); ?></label>
                            <select id="department" name="department" class="select form-control">
                                <option value="">Select Department</option>
                                <?php foreach ($department_list as $dept) { ?>
                                    <option value="<?php echo htmlspecialchars($dept->departmentname, ENT_QUOTES, 'UTF-8'); ?>" <?php echo ($row->department == $dept->departmentname) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($dept->departmentname, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4" style="display: none;">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label"><?php echo $this->lang->line('dash_gpanel_bpdate'); ?></label>
                            <input type="text" id="bpdate" name="bpdate" class="datepicker form-control" value="<?php echo htmlspecialchars($row->bpdate, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-4" style="display: none;">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label"><?php echo $this->lang->line('dash_gpanel_marriagedate'); ?></label>
                            <input type="text" name="marriagedate" class="datepicker form-control" value="<?php echo htmlspecialchars($row->marriagedate, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-6" style="display: none;">
                        <div class="form-group label-floating">
                            <label class="control-label"><?php echo $this->lang->line('dash_gpanel_family'); ?></label>
                            <select id="family" name="family" class="select form-control">
                                <option value="">Select Family</option>
                                <?php foreach ($family as $fam) { ?>
                                    <option value="<?php echo htmlspecialchars($fam->familyname, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($fam->familyname, ENT_QUOTES, 'UTF-8'); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="socialstatus"><?php echo $this->lang->line('dash_gpanel_socialstatus'); ?></label>
                            <input type="text" id="socialstatus" name="socialstatus" class="form-control" value="<?php echo htmlspecialchars($row->socialstatus, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="job"><?php echo $this->lang->line('dash_gpanel_job'); ?></label>
                            <input type="text" id="job" name="job" class="form-control" value="<?php echo htmlspecialchars($row->job, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="dob"><?php echo $this->lang->line('dash_gpanel_dob'); ?></label>
                            <input type="text" id="dob" name="dob" class="datepicker form-control" value="<?php echo htmlspecialchars($row->dob, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="nationality"><?php echo $this->lang->line('dash_gpanel_nationality'); ?></label>
                            <input type="text" id="nationality" name="nationality" class="form-control" value="<?php echo htmlspecialchars($row->nationality, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                </div>
            </section>

            <section class="wco-panel wco-basic-panel">
                <div class="wco-panel__head">
                    <h3>Profile Content</h3>
                    <p>Bio/speech and address shown on the officer profile</p>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="speech"><?php echo $this->lang->line('dash_gpanel_speech'); ?></label>
                            <textarea id="speech" name="speech" class="form-control"><?php echo $row->speech; ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="address"><?php echo $this->lang->line('dash_gpanel_address'); ?></label>
                            <textarea id="address" name="address" class="form-control"><?php echo $row->address; ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="city"><?php echo $this->lang->line('dash_gpanel_city'); ?></label>
                            <input type="text" id="city" name="city" class="form-control" value="<?php echo htmlspecialchars($row->city, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="country"><?php echo $this->lang->line('dash_gpanel_country'); ?></label>
                            <input type="text" id="country" name="country" class="form-control" value="<?php echo htmlspecialchars($row->country, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="postal"><?php echo $this->lang->line('dash_gpanel_zone'); ?></label>
                            <input type="text" id="postal" name="postal" class="form-control" value="<?php echo htmlspecialchars($row->postal, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                </div>
            </section>

            <section class="wco-panel wco-basic-panel">
                <div class="wco-panel__head">
                    <h3>Social Links</h3>
                    <p>Optional profile social links</p>
                </div>
                <div class="row">
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="facebook"><?php echo $this->lang->line('dash_gpanel_facebook'); ?></label>
                            <input type="text" id="facebook" name="facebook" class="form-control" value="<?php echo htmlspecialchars($row->facebook, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="twitter"><?php echo $this->lang->line('dash_gpanel_twitter'); ?></label>
                            <input type="text" id="twitter" name="twitter" class="form-control" value="<?php echo htmlspecialchars($row->twitter, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="googleplus"><?php echo $this->lang->line('dash_gpanel_googleplus'); ?></label>
                            <input type="text" id="googleplus" name="googleplus" class="form-control" value="<?php echo htmlspecialchars($row->googleplus, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="linkedin"><?php echo $this->lang->line('dash_gpanel_linkedin'); ?></label>
                            <input type="text" id="linkedin" name="linkedin" class="form-control" value="<?php echo htmlspecialchars($row->linkedin, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="youtube"><?php echo $this->lang->line('dash_gpanel_youtube'); ?></label>
                            <input type="text" id="youtube" name="youtube" class="form-control" value="<?php echo htmlspecialchars($row->youtube, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="pinterest"><?php echo $this->lang->line('dash_gpanel_pinterest'); ?></label>
                            <input type="text" id="pinterest" name="pinterest" class="form-control" value="<?php echo htmlspecialchars($row->pinterest, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="instagram"><?php echo $this->lang->line('dash_gpanel_instagram'); ?></label>
                            <input type="text" id="instagram" name="instagram" class="form-control" value="<?php echo htmlspecialchars($row->instagram, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="whatsapp"><?php echo $this->lang->line('dash_gpanel_whatsapp'); ?></label>
                            <input type="text" id="whatsapp" name="whatsapp" class="form-control" value="<?php echo htmlspecialchars($row->whatsapp, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                </div>
            </section>

            <div class="wco-form-actions">
                <a href="<?php echo base_url('dashboard/cooperative_officers/allCooperative_officers'); ?>" class="btn btn-default">
                    <i class="material-icons">close</i> Cancel
                </a>
                <button id="updateCooperative_officersSubmit" type="submit" class="btn btn-primary">
                    <i class="material-icons">save</i> <?php echo htmlspecialchars($update_title, ENT_QUOTES, 'UTF-8'); ?>
                </button>
            </div>
        </form>

        <?php endforeach; ?>

    </div>
</div>
