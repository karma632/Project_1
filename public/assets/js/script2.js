$(document).ready(function () {
    $('.show-icon').click(function (e) {
        e.preventDefault();

        $check = $(this).hasClass('fa-eye');

        if($check == true) {
            $(this).removeClass('fa-eye');
            $(this).addClass('fa-eye-slash');
            $('.amt-text').hide();
            $(this).before('<p class="fw-bold asterick">*******</p>');
        } else {
            $(this).removeClass('fa-eye-slash');
            $(this).addClass('fa-eye');
            $('.amt-text').show();
            $('.asterick').remove();
        }
    });

    $('.sec-show').click(function (e) {
        e.preventDefault();

        $check = $(this).hasClass('fa-eye');

        if($check == true) {
            $(this).removeClass('fa-eye');
            $(this).addClass('fa-eye-slash');
            $('.t-baln').hide();
            $(this).before('<p class="fw-bold asterick">************</p>');
        } else {
            $(this).removeClass('fa-eye-slash');
            $(this).addClass('fa-eye');
            $('.t-baln').show();
            $('.asterick').remove();
        }
    });
});


// script for removing the error or success messages after 2 secs
setTimeout(function() {
    var successMessage = document.getElementById("AllMessage");
    if (successMessage) {
        successMessage.style.display = "none";
    }
}, 3000);



