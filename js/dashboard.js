
//Dashboard's and Other Notification Auto Hide FlashData Notification
$("div#success_notifi").delay(5000).hide("Slow");
$("div#warning_notifi").delay(5000).hide("Slow");

$(document).ready(function () {

    // Delegated so DashLite table action dropdowns keep working after redraw
    $(document).on('click', 'a.delete', function (e) {
        e.preventDefault();
        var url = $(this).attr('href');
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then(function (result) {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    });

    $("#selectshortcode").on('change', function () {
        var selectshortcode = $("#selectshortcode").val();
        $("#shortcode").val(selectshortcode);
        console.log(selectshortcode);
    });

    // Styled upload buttons → hidden file inputs (favicon/logo and similar)
    $(document).on('click', '.image_select_btn', function (e) {
        e.preventDefault();
        var target = $(this).data('target-input');
        if (target) {
            $(target).trigger('click');
        }
    });

    // Legacy Material "Select photo" text triggers sibling/nearby file input
    $(document).on('click', '.image_select_text', function (e) {
        e.preventDefault();
        var $group = $(this).closest('.form-group');
        var $file = $group.find('input[type="file"]').first();
        if ($file.length) {
            $file.trigger('click');
        }
    });

    $(document).on('change', '.coop-file-input, .form-group input[type="file"]', function () {
        var input = this;
        var $input = $(input);
        var name = (input.files && input.files[0]) ? input.files[0].name : 'No file selected';
        var $name = $('.coop-file-name[data-for="#' + input.id + '"]');
        if ($name.length) {
            $name.text(name);
        }

        var previewSel = $input.data('preview');
        if (previewSel && input.files && input.files[0] && window.FileReader) {
            var reader = new FileReader();
            reader.onload = function (ev) {
                $(previewSel).attr('src', ev.target.result);
            };
            reader.readAsDataURL(input.files[0]);
        }
    });

    // Reset Add Slider form when modal is closed
    $('#addSliderModal').on('hidden.bs.modal', function () {
        var f = document.getElementById('website_slider_add_form');
        if (f) f.reset();
    });

    // Reset Add Menu form when modal is closed
    $('#addMenuModal').on('hidden.bs.modal', function () {
        var f = document.getElementById('menuAddForm');
        if (f) f.reset();
    });

    // Reset Add Gallery form when modal is closed
    $('#addGalleryModal').on('hidden.bs.modal', function () {
        var f = document.getElementById('website_gallery_add_form');
        if (f) f.reset();
    });

    // Reset Add Section form when modal is closed
    $('#addSectionModal').on('hidden.bs.modal', function () {
        var f = document.getElementById('addSectionForm');
        if (f) f.reset();
    });

    // Reset Add Page form when modal is closed
    $('#addPageModal').on('hidden.bs.modal', function () {
        var f = document.getElementById('webPageAddForm');
        if (f) f.reset();
    });

});

//Website Basic Info UPDATE 
$(document).ready(function () {
    $("#webBasicSubmit ").click(function (event) {
        event.preventDefault();

        var form = $('form#webBasicForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/website/updatebasic';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.logo_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.logo_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.favicon_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.favicon_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }else if (data.slider_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.slider_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});

//Website slider UPDATE 
$(document).ready(function () {
    $("#website_slider_submit").click(function (event) {
        event.preventDefault();

        var form = $('form#website_slider_form');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/website/editslider';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                    window.location.replace(baseurl + 'dashboard/website/slider');
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.logo_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.logo_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.slider_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.slider_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            error: function () {
                $("div#loading").delay(100).fadeOut("slow");
                $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : Request failed. The image may be too large or the server encountered an error.</p>");
                $("div#warning_notifi").delay(100).show();
                $("div#warning_notifi").delay(5000).hide("Slow");
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});

//Website gallery UPDATE 
$(document).ready(function () {
    $("#website_gallery_submit").click(function (event) {
        event.preventDefault();

        var form = $('form#website_gallery_form');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/website/editgallery';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                    //redirect('dashboard/website/slider', 'refresh');
                    window.location.replace(baseurl + 'dashboard/website/gallery');
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.logo_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.logo_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.slider_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.slider_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});

/********************************/
/********* Adding User **********/
/********************************/
$(document).ready(function () {
    $("#addUserFormSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#addUserForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/user/addnewuser';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").stop(true, true).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                    setTimeout(function () {
                        window.location.href = baseurl + 'dashboard/user/allusers';
                    }, 1500);
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            error: function () {
                $("div#loading").stop(true, true).fadeOut("slow");
                $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : Could not save user. Please try again.</p>");
                $("div#warning_notifi").delay(100).show();
                $("div#warning_notifi").delay(5000).hide("Slow");
            },
            complete: function () {
                $("div#loading").stop(true, true).fadeOut("slow");
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});


/********************************/
/********* Updating User **********/
/********************************/
$(document).ready(function () {
    $("#updateUserSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#updateUserForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/user/update';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").stop(true, true).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailexist) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailexist + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            error: function () {
                $("div#loading").stop(true, true).fadeOut("slow");
                $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : Could not update user. Please try again.</p>");
                $("div#warning_notifi").delay(100).show();
                $("div#warning_notifi").delay(5000).hide("Slow");
            },
            complete: function () {
                $("div#loading").stop(true, true).fadeOut("slow");
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});


/********************************/
/********* Adding Committee Member **********/
/********************************/
$(document).ready(function () {
    $("#addCommitteeSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#addCommitteeForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/committee/addnewcommittee';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});

/********************************/
/********* Update Committee Member **********/
/********************************/
$(document).ready(function () {
    $("#updateCommitteeSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#updateCommitteeForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/committee/update';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailexist) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailexist + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});



/********************************/
/********* Adding Member Of Member **********/
/********************************/
$(document).ready(function () {
    $("#addMemberSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#addMemberForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/member/addnewmember';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});

/********************************/
/********* Update Member Of Member **********/
/********************************/
$(document).ready(function () {
    $("#updateMemberSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#updateMemberForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/member/update';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailexist) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailexist + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});




/********************************/
/********* Adding Family  **********/
/********************************/
$(document).ready(function () {
    $("#addFamilySubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#addFamilyForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/family/addnewfamily';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});

/********************************/
/********* Update Family **********/
/********************************/
$(document).ready(function () {
    $("#updateFamilySubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#updateFamilyForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/family/update';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailexist) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailexist + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});




/********************************/
/********* Adding Department  **********/
/********************************/
$(document).ready(function () {
    $("#addDepartmentSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#addDepartmentForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/department/addnewdepartment';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});

/********************************/
/********* Update Family **********/
/********************************/
$(document).ready(function () {
    $("#updateDepartmentSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#updateDepartmentForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/department/update';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailexist) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailexist + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});

/********************************/
/********* Adding Pastor **********/
/********************************/
$(document).ready(function () {
    $("#addPastorSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#addPastorForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/pastor/addnewpastor';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});

/********************************/
/********* Update Pastor **********/
/********************************/
$(document).ready(function () {
    $("#updatePastorSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#updatePastorForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/pastor/update';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailexist) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailexist + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});

/********************************/
/******* Adding Board_of_directors ********/
/********************************/
$(document).ready(function () {
    $("#addBoard_of_directorsSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#addBoard_of_directorsForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/board_of_directors/addnewboard_of_directors';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                    setTimeout(function() {
                        window.location.href = baseurl + 'dashboard/board_of_directors/allBoard_of_directors';
                    }, 2000);
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});

/************************************/
/****** Update Board_of_directors *****/
/************************************/
$(document).ready(function () {
    $("#updateBoard_of_directorsSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#updateBoard_of_directorsForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/board_of_directors/update';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                    setTimeout(function() {
                        window.location.href = baseurl + 'dashboard/board_of_directors/allBoard_of_directors';
                    }, 2000);
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailexist) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailexist + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});


/************************************/
/****** Adding Cooperative_officers *****/
/************************************/
$(document).ready(function () {
    $("#addCooperative_officersSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#addCooperative_officersForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/cooperative_officers/addnewcooperative_officers';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                    setTimeout(function() {
                        window.location.href = baseurl + 'dashboard/cooperative_officers/allCooperative_officers';
                    }, 2000);
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});

/*************************************/
/****** Update Cooperative_officers *****/
/*************************************/
$(document).ready(function () {
    $("#updateCooperative_officersSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#updateCooperative_officersForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/cooperative_officers/update';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                    setTimeout(function() {
                        window.location.href = baseurl + 'dashboard/cooperative_officers/allCooperative_officers';
                    }, 2000);
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailexist) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailexist + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});


/********************************/
/********* Adding Clan **********/
/********************************/
$(document).ready(function () {
    $("#addClanSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#addClanForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/clan/addnewclan';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});

/********************************/
/********* Update Clan **********/
/********************************/
$(document).ready(function () {
    $("#updateClanSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#updateClanForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/clan/update';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailexist) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailexist + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});



/********************************/
/********* Adding Chorus **********/
/********************************/
$(document).ready(function () {
    $("#addChorusSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#addChorusForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/chorus/addnewchorus';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});

/********************************/
/********* Update Chorus **********/
/********************************/
$(document).ready(function () {
    $("#updateChorusSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#updateChorusForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/chorus/update';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailexist) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailexist + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});


/********************************/
/********* Adding Event **********/
/********************************/
$(document).ready(function () {
    $("#addEventSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#addEventForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/event/addnewevent';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});

/********************************/
/********* Update Event **********/
/********************************/
$(document).ready(function () {
    $("#updateEventSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#updateEventForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/event/update';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailexist) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailexist + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});


/********************************/
/********* Adding Event **********/
/********************************/
$(document).ready(function () {
    $("#addPrayerSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#addPrayerForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/prayer/addnewprayer';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});

/********************************/
/********* Update Event **********/
/********************************/
$(document).ready(function () {
    $("#updatePrayerSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#updatePrayerForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/prayer/update';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailexist) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailexist + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});


/********************************/
/********* Adding Event **********/
/********************************/
$(document).ready(function () {
    $("#addNoticeSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#addNoticeForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/notice/addnewnotice';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});

/********************************/
/********* Update Event **********/
/********************************/
$(document).ready(function () {
    $("#updateNoticeSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#updateNoticeForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/notice/update';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailexist) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailexist + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});



/********************************/
/********* Adding Staff **********/
/********************************/
$(document).ready(function () {
    $("#addStaffSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#addStaffForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/staff/addnewstaff';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});

/********************************/
/********* Update Staff **********/
/********************************/
$(document).ready(function () {
    $("#updateStaffSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#updateStaffForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/staff/update';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailexist) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailexist + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});


/*************************************************/
/********* Adding Sunday School Studnet **********/
/*************************************************/
$(document).ready(function () {
    $("#addStudentSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#addStudentForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/school/addnewstudent';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});

/**************************************************/
/********* Update Sunday School Student  **********/
/**************************************************/
$(document).ready(function () {
    $("#updateStudentSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#updateStudentForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/school/update';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailexist) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailexist + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});


/***********************************/
/********* Adding Seminar **********/
/***********************************/
$(document).ready(function () {
    $("#addSeminarSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#addSeminarForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/seminar/addnewseminar';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});

/************************************/
/********* Update Seminar  **********/
/************************************/
$(document).ready(function () {
    $("#updateSeminarSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#updateSeminarForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/seminar/update';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailexist) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailexist + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});


/***********************************/
/********* Adding Seminar **********/
/***********************************/
$(document).ready(function () {
    $("#addSeminarSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#addSeminarForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/seminar/addnewseminar';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});

/************************************/
/********* Update Seminar Reg *******/
/************************************/
$(document).ready(function () {
    $("#updateSeminarRegSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#updateSeminarRegForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/seminar/updateaplicant';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailexist) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailexist + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});


/***********************************/
/********* Adding Web Page **********/
/***********************************/
$(document).ready(function () {
    $("#webPageAddSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#webPageAddForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/page/add';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $('#addPageModal').modal('hide');
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                    window.location.replace(baseurl + 'dashboard/page');
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});

/************************************/
/********* Update Page **************/
/************************************/
$(document).ready(function () {
    $("#webPageUpdateSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#webPageUpdateForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/page/update';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                    window.location.replace(baseurl + 'dashboard/page');
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailexist) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailexist + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});


/***********************************/
/********* Adding Web Menu **********/
/***********************************/
$(document).ready(function () {
    $("#menuAddSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#menuAddForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/menu/add';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $('#addMenuModal').modal('hide');
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                    window.location.replace(baseurl + 'dashboard/menu');
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});

/************************************/
/********* Update Menu **************/
/************************************/
$(document).ready(function () {
    $("#menuUpdateSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#menuUpdateForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/menu/update';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailexist) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailexist + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});


/***********************************/
/********* Adding Speech **********/
/***********************************/
$(document).ready(function () {
    $("#addSpeechSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#addSpeechForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/speech/addnewspeech';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});

/***********************************/
/********* Upate Speech **********/
/***********************************/
$(document).ready(function () {
    $("#updateSpeechSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#updateSpeechForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/speech/update';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});


/***********************************/
/********* Adding Section **********/
/***********************************/
$(document).ready(function () {
    $("#addSectionSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#addSectionForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/section/addnewsection';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $('#addSectionModal').modal('hide');
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                    window.location.replace(baseurl + 'dashboard/section');
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});

/***********************************/
/********* Upate Section  **********/
/***********************************/
$(document).ready(function () {
    $("#updateSectionSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#updateSectionForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/section/update';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                    window.location.replace(baseurl + 'dashboard/section');
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});



/***********************************/
/********* Adding Sermon **********/
/***********************************/
$(document).ready(function () {
    $("#addSermonSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#addSermonForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/sermon/addnewsermon';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});

/***********************************/
/********* Upate Section  **********/
/***********************************/
$(document).ready(function () {
    $("#updateSermonSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#updateSermonForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/sermon/update';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.emailerror) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.emailerror + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.profileimage_error) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.profileimage_error + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});


/***********************************/
/********* Adding Attendance Type **/
/***********************************/
$(document).ready(function () {
    $("#attendanceTypeSubmit").click(function (event) {
        event.preventDefault();

        var form = $('form#attendanceTypeForm');
        var formData = new FormData($(form)[0]);
        var url = baseurl + 'dashboard/attendance/addnewattendancetype';

        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data: formData,
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } 
            },
            cache: false,
            contentType: false,
            processData: false
        });
    });
});


/***********************************/
/********* Attendance  *************/
/***********************************/
$(document).ready(function () {
    $(".checkbox-material .check").on('click', function () {        
        var userID = $(this).parent().parent().children('input.attendanceCheckBox').attr('data-id');
        var time = $(this).parent().parent().children('input.attendanceCheckBox').attr('data-time');
        var type = $(this).parent().parent().children('input.attendanceCheckBox').attr('data-type');
        var group = $(this).parent().parent().children('input.attendanceCheckBox').attr('data-group');
        
//        if ($(this).parent().parent().children('input.attendanceCheckBox').is(':checked')) {
//            var currentStatus = 1;
//        } else {
//            var currentStatus = 0;
//        }
        
        //alert(currentStatusValue);
        var url = baseurl + 'dashboard/attendance/update';
        
        jQuery.ajax({
            type: "POST",
            url: url,
            dataType: 'json',
            data:{"userID" : userID, "time" : time, "type" : type, "group" : group},
            async: true,
            beforeSend: function () {
                $("div#loading").delay(100).fadeIn();
            },
            success: function (data) {
                //alert(data.success);
                
                $("div#loading").delay(100).fadeOut("slow");
                if (data.success) {
                    $("div#success_notifi").html("<p><i class='material-icons'>check_box</i> Success : " + data.success + "</p>");
                    $("div#success_notifi").delay(100).show();
                    $("div#success_notifi").delay(5000).hide("Slow");
                } else if (data.errorFormValidation) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.errorFormValidation + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                } else if (data.notsuccess) {
                    $("div#warning_notifi").html("<p><i class='material-icons'>error</i> Error : " + data.notsuccess + "</p>");
                    $("div#warning_notifi").delay(100).show();
                    $("div#warning_notifi").delay(5000).hide("Slow");
                }
            }
        });
    });
});
/********************************/
/***** Admin Theme Switcher *****/
/********************************/
(function () {
    function getTheme() {
        try {
            return localStorage.getItem('coop_admin_theme') === 'light' ? 'light' : 'dark';
        } catch (e) {
            return 'dark';
        }
    }

    function applyTheme(theme) {
        var next = theme === 'light' ? 'light' : 'dark';
        document.body.classList.remove('theme-dark', 'theme-light', 'dark-mode', 'admin-modern');
        document.body.classList.add('coop-dashlite');
        if (next === 'light') {
            document.body.classList.add('theme-light');
            document.body.setAttribute('theme', 'light');
        } else {
            document.body.classList.add('theme-dark', 'dark-mode');
            document.body.setAttribute('theme', 'dark');
        }
        document.documentElement.setAttribute('data-theme', next);
        try {
            localStorage.setItem('coop_admin_theme', next);
        } catch (e) {}

        var toggles = document.querySelectorAll('.coop-theme-toggle');
        for (var i = 0; i < toggles.length; i++) {
            var icon = toggles[i].querySelector('.theme-mode-icon');
            var label = toggles[i].querySelector('.theme-mode-label');
            if (icon) {
                if (icon.classList.contains('ni')) {
                    icon.className = next === 'dark' ? 'icon ni ni-moon theme-mode-icon' : 'icon ni ni-sun theme-mode-icon';
                } else {
                    icon.textContent = next === 'dark' ? 'dark_mode' : 'light_mode';
                }
            }
            if (label) {
                label.textContent = next === 'dark' ? 'Dark Mode' : 'Light Mode';
            }
            toggles[i].setAttribute('aria-pressed', next === 'dark' ? 'true' : 'false');
        }
    }

    function bindThemeToggle() {
        applyTheme(getTheme());
        jQuery(document).on('click', '.coop-theme-toggle', function (event) {
            event.preventDefault();
            event.stopPropagation();
            var current = getTheme();
            applyTheme(current === 'dark' ? 'light' : 'dark');
            return false;
        });
    }

    if (window.jQuery) {
        jQuery(document).ready(bindThemeToggle);
    } else {
        document.addEventListener('DOMContentLoaded', bindThemeToggle);
    }
})();
