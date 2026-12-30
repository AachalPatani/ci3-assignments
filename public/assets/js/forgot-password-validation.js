$(document).ready(function () {
    // Custom regex method: allows only valid @gmail.com email addresses
    $.validator.addMethod('gmailRegex', function (value, element) {
        return this.optional(element) || /^[a-zA-Z0-9._%+-]+@gmail\.com$/i.test(value);
    }, 'Please enter a valid @gmail.com email address.');

    $('#forgotPasswordForm').validate({
        rules: {
            email: {
                required: true,
                email: true,
                gmailRegex: true
            }
        },
        messages: {
            email: {
                required: 'Please enter your email address.',
                email: 'Please enter a valid email address.',
                gmailRegex: 'Please enter a complete Gmail address ending with @gmail.com.'
            }
        },
        errorElement: 'div',
        errorClass: 'invalid-feedback',
        errorPlacement: function (error, element) {
            error.insertAfter(element);
        },
        highlight: function (element) {
            $(element).addClass('is-invalid').removeClass('is-valid');
        },
        unhighlight: function (element) {
            $(element).removeClass('is-invalid').addClass('is-valid');
        }
    });
});
