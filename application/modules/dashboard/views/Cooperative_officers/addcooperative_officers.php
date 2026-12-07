<?php
$department_list = isset($department) && is_array($department) ? $department : array();
$default_photo = base_url('images/avatar.png');
$add_title = $this->lang->line('dash_addcooperative_officers_panel_title');
if (!$add_title) {
    $add_title = 'Add Officer';
}
?>
<div class="content">
    <div class="container-fluid">

        <section class="wco-hero">
            <div class="wco-hero__copy">
                <p class="wco-hero__eyebrow">People</p>
                <h2><?php echo htmlspecialchars($add_title, ENT_QUOTES, 'UTF-8'); ?></h2>
                <p>Create a new cooperative officer profile for the public website.
                    (*) <?php echo $this->lang->line('dash_gpanel_mfar'); ?></p>
            </div>
            <div class="wco-hero__actions">
                <a href="<?php echo base_url('dashboard/cooperative_officers/allCooperative_officers'); ?>" class="btn btn-light btn-sm">
                    <i class="material-icons">arrow_back</i> <?php echo $this->lang->line('dash_menu_allcooperative_officers'); ?>
                </a>
            </div>
        </section>

        <form id="addCooperative_officersForm" class="form-horizontal wco-basic-form wco-officer-form" action="<?php echo base_url(); ?>dashboard/cooperative_officers/addnewcooperative_officers" method="post" enctype="multipart/form-data">

            <section class="wco-panel wco-basic-panel">
                <div class="wco-panel__head">
                    <h3>Profile Photo</h3>
                    <p>Photo shown on the public Cooperative Officers page</p>
                </div>

                <div class="wco-photo-uploader wco-photo-uploader--modal">
                    <div class="wco-photo-uploader__current">
                        <img
                            id="wcoCurrentPhoto"
                            src="<?php echo htmlspecialchars($default_photo, ENT_QUOTES, 'UTF-8'); ?>"
                            alt="Officer photo preview"
                            data-original-src="<?php echo htmlspecialchars($default_photo, ENT_QUOTES, 'UTF-8'); ?>"
                        >
                        <span id="wcoPhotoStatus">No photo yet</span>
                    </div>

                    <div class="wco-photo-uploader__panel">
                        <div class="wco-photo-uploader__actions">
                            <label for="profileimage" class="btn btn-primary btn-sm wco-photo-uploader__browse">
                                <i class="material-icons">add_a_photo</i>
                                <?php echo $this->lang->line('dash_gpanel_spp'); ?>
                            </label>
                            <button type="button" id="wcoClearPhoto" class="btn btn-default btn-sm wco-photo-uploader__clear is-hidden" hidden>
                                <i class="material-icons">close</i> Remove photo
                            </button>
                        </div>
                        <p class="wco-photo-uploader__hint">Select a photo to open the crop window. You can also save without a photo.</p>

                        <input type="file" name="profileimage" id="profileimage" class="wco-photo-uploader__input" accept="image/*">
                        <input type="hidden" name="x" id="x">
                        <input type="hidden" name="y" id="y">
                        <input type="hidden" name="width" id="width">
                        <input type="hidden" name="height" id="height">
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
                            <input type="text" id="fname" name="fname" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="lname"><?php echo $this->lang->line('dash_gpanel_lname'); ?></label>
                            <input type="text" id="lname" name="lname" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="phone"><?php echo $this->lang->line('dash_gpanel_phone'); ?> (*)</label>
                            <input type="text" id="phone" name="phone" class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="email"><?php echo $this->lang->line('dash_gpanel_email'); ?></label>
                            <input type="email" id="email" name="email" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="position"><?php echo $this->lang->line('dash_gpanel_position'); ?> (*)</label>
                            <input type="text" id="position" name="position" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group label-floating">
                            <label class="control-label" for="department"><?php echo $this->lang->line('dash_gpanel_department'); ?></label>
                            <select id="department" name="department" class="select form-control">
                                <option value="">Select Department</option>
                                <?php foreach ($department_list as $dept) { ?>
                                    <option value="<?php echo htmlspecialchars($dept->departmentname, ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo htmlspecialchars($dept->departmentname, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                </div>

                <input type="hidden" id="bpdate" name="bpdate" value="">
                <input type="hidden" name="marriagedate" value="">
                <input type="hidden" id="family" name="family" value="">

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="socialstatus"><?php echo $this->lang->line('dash_gpanel_socialstatus'); ?></label>
                            <input type="text" id="socialstatus" name="socialstatus" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="job"><?php echo $this->lang->line('dash_gpanel_job'); ?></label>
                            <input type="text" id="job" name="job" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="dob"><?php echo $this->lang->line('dash_gpanel_dob'); ?></label>
                            <input type="text" id="dob" name="dob" class="datepicker form-control">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="nationality"><?php echo $this->lang->line('dash_gpanel_nationality'); ?></label>
                            <input type="text" id="nationality" name="nationality" class="form-control">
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
                            <textarea id="speech" name="speech" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="address"><?php echo $this->lang->line('dash_gpanel_address'); ?></label>
                            <textarea id="address" name="address" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="city"><?php echo $this->lang->line('dash_gpanel_city'); ?></label>
                            <input type="text" id="city" name="city" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="country"><?php echo $this->lang->line('dash_gpanel_country'); ?></label>
                            <input type="text" id="country" name="country" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="postal"><?php echo $this->lang->line('dash_gpanel_zone'); ?></label>
                            <input type="text" id="postal" name="postal" class="form-control">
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
                            <input type="text" id="facebook" name="facebook" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="twitter"><?php echo $this->lang->line('dash_gpanel_twitter'); ?></label>
                            <input type="text" id="twitter" name="twitter" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="googleplus"><?php echo $this->lang->line('dash_gpanel_googleplus'); ?></label>
                            <input type="text" id="googleplus" name="googleplus" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="linkedin"><?php echo $this->lang->line('dash_gpanel_linkedin'); ?></label>
                            <input type="text" id="linkedin" name="linkedin" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="youtube"><?php echo $this->lang->line('dash_gpanel_youtube'); ?></label>
                            <input type="text" id="youtube" name="youtube" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="pinterest"><?php echo $this->lang->line('dash_gpanel_pinterest'); ?></label>
                            <input type="text" id="pinterest" name="pinterest" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="instagram"><?php echo $this->lang->line('dash_gpanel_instagram'); ?></label>
                            <input type="text" id="instagram" name="instagram" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group label-floating is-empty">
                            <label class="control-label" for="whatsapp"><?php echo $this->lang->line('dash_gpanel_whatsapp'); ?></label>
                            <input type="text" id="whatsapp" name="whatsapp" class="form-control">
                        </div>
                    </div>
                </div>
            </section>

            <div class="wco-form-actions">
                <a href="<?php echo base_url('dashboard/cooperative_officers/allCooperative_officers'); ?>" class="btn btn-default">
                    <i class="material-icons">close</i> Cancel
                </a>
                <button id="addCooperative_officersSubmit" type="submit" class="btn btn-primary">
                    <i class="material-icons">person_add</i> <?php echo htmlspecialchars($add_title, ENT_QUOTES, 'UTF-8'); ?>
                </button>
            </div>
        </form>

    </div>
</div>

<div class="modal fade" id="wcoPhotoCropModal" tabindex="-1" role="dialog" aria-labelledby="wcoPhotoCropModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content wco-photo-modal">
            <div class="modal-header">
                <h5 class="modal-title" id="wcoPhotoCropModalTitle">Crop Profile Photo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="wco-photo-modal__help">Drag to reposition. Use the box edges to adjust the square crop.</p>
                <div class="wco-photo-modal__stage imageWrapper">
                    <img id="image" src="" alt="Crop preview">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" id="wcoPhotoCropCancel" data-bs-dismiss="modal" data-dismiss="modal">
                    <i class="material-icons">close</i> Cancel
                </button>
                <button type="button" class="btn btn-primary" id="wcoPhotoCropApply">
                    <i class="material-icons">check</i> Use Photo
                </button>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var input = document.getElementById('profileimage');
    var clearBtn = document.getElementById('wcoClearPhoto');
    var currentPhoto = document.getElementById('wcoCurrentPhoto');
    var statusEl = document.getElementById('wcoPhotoStatus');
    var modalEl = document.getElementById('wcoPhotoCropModal');
    var applyBtn = document.getElementById('wcoPhotoCropApply');
    var cropImg = document.getElementById('image');
    var applied = false;
    var opening = false;

    if (!input || !clearBtn || !modalEl || !cropImg) {
        return;
    }

    function setClearVisible(show) {
        clearBtn.hidden = !show;
        clearBtn.classList.toggle('is-hidden', !show);
    }

    function clearCropFields() {
        ['x', 'y', 'width', 'height'].forEach(function (id) {
            var field = document.getElementById(id);
            if (field) {
                field.value = '';
            }
        });
    }

    function destroyCropper() {
        if (window.jQuery && jQuery.fn.cropper) {
            jQuery('#image').cropper('destroy');
        }
    }

    function showModal() {
        if (window.bootstrap && bootstrap.Modal) {
            var instance = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
            instance.show();
            return;
        }
        if (window.jQuery && jQuery.fn.modal) {
            jQuery(modalEl).modal('show');
        }
    }

    function hideModal() {
        if (window.bootstrap && bootstrap.Modal) {
            var instance = bootstrap.Modal.getInstance(modalEl);
            if (instance) {
                instance.hide();
            }
            return;
        }
        if (window.jQuery && jQuery.fn.modal) {
            jQuery(modalEl).modal('hide');
        }
    }

    function initCropper(dataUrl) {
        destroyCropper();
        cropImg.src = dataUrl;

        if (!(window.jQuery && jQuery.fn.cropper)) {
            return;
        }

        jQuery('#image').cropper({
            aspectRatio: 1,
            viewMode: 1,
            dragMode: 'move',
            autoCropArea: 1,
            responsive: true,
            restore: false,
            guides: true,
            center: true,
            highlight: false,
            cropBoxMovable: true,
            cropBoxResizable: true,
            toggleDragModeOnDblclick: false,
            ready: function () {
                var data = jQuery('#image').cropper('getData', true);
                if (data) {
                    jQuery('input#x').val(data.x);
                    jQuery('input#y').val(data.y);
                    jQuery('input#width').val(data.width);
                    jQuery('input#height').val(data.height);
                }
            },
            crop: function (e) {
                jQuery('input#x').val(e.x);
                jQuery('input#y').val(e.y);
                jQuery('input#width').val(e.width);
                jQuery('input#height').val(e.height);
            }
        });
    }

    function resetToOriginal() {
        applied = false;
        input.value = '';
        destroyCropper();
        cropImg.removeAttribute('src');
        cropImg.src = '';
        clearCropFields();
        setClearVisible(false);
        if (currentPhoto) {
            currentPhoto.src = currentPhoto.getAttribute('data-original-src') || currentPhoto.src;
        }
        if (statusEl) {
            statusEl.textContent = 'No photo yet';
        }
    }

    input.addEventListener('change', function () {
        var file = input.files && input.files[0];
        if (!file) {
            return;
        }

        if (!/^image\//.test(file.type)) {
            alert('Please choose an image file.');
            resetToOriginal();
            return;
        }

        opening = true;
        applied = false;
        var reader = new FileReader();
        reader.onload = function () {
            showModal();
            setTimeout(function () {
                initCropper(reader.result);
                opening = false;
            }, 250);
        };
        reader.readAsDataURL(file);
    });

    applyBtn.addEventListener('click', function () {
        if (!(window.jQuery && jQuery.fn.cropper)) {
            hideModal();
            return;
        }

        var $img = jQuery('#image');
        var data = $img.cropper('getData', true);
        if (data) {
            jQuery('input#x').val(data.x);
            jQuery('input#y').val(data.y);
            jQuery('input#width').val(data.width);
            jQuery('input#height').val(data.height);
        }

        var canvas = $img.cropper('getCroppedCanvas', {
            width: 250,
            height: 250,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high'
        });

        if (canvas && currentPhoto) {
            currentPhoto.src = canvas.toDataURL('image/jpeg', 0.92);
        }

        applied = true;
        setClearVisible(true);
        if (statusEl) {
            statusEl.textContent = 'New photo ready — save to create';
        }
        hideModal();
    });

    function onModalHidden() {
        destroyCropper();
        if (!applied && !opening) {
            input.value = '';
            cropImg.removeAttribute('src');
            cropImg.src = '';
            clearCropFields();
            setClearVisible(false);
            if (currentPhoto) {
                currentPhoto.src = currentPhoto.getAttribute('data-original-src') || currentPhoto.src;
            }
            if (statusEl) {
                statusEl.textContent = 'No photo yet';
            }
        }
    }

    modalEl.addEventListener('hidden.bs.modal', onModalHidden);
    if (window.jQuery) {
        jQuery(modalEl).on('hidden.bs.modal', onModalHidden);
    }

    clearBtn.addEventListener('click', function () {
        resetToOriginal();
    });
})();
</script>
