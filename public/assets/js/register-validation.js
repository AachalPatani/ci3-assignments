$(document).ready(function () {
    // Custom regex method: allows only valid @gmail.com email addresses
    $.validator.addMethod('gmailRegex', function (value, element) {
        return this.optional(element) || /^[a-zA-Z0-9._%+-]+@gmail\.com$/i.test(value);
    }, 'Please enter a valid @gmail.com email address.');

    $('#registerForm').validate({
        rules: {
            first_name: {
                required: true,
                minlength: 2
            },
            last_name: {
                required: true,
                minlength: 2
            },
            email: {
                required: true,
                email: true,
                gmailRegex: true
            },
            password: {
                required: true,
                minlength: 6
            },
            confirm_password: {
                required: true,
                equalTo: '#password'
            }
        },
        messages: {
            first_name: {
                required: 'Please enter your first name.',
                minlength: 'First name must be at least 2 characters.'
            },
            last_name: {
                required: 'Please enter your last name.',
                minlength: 'Last name must be at least 2 characters.'
            },
            email: {
                required: 'Please enter your email address.',
                email: 'Please enter a valid email address.',
                gmailRegex: 'Please enter a complete Gmail address ending with @gmail.com.'
            },
            password: {
                required: 'Please enter a password.',
                minlength: 'Password must be at least 6 characters.'
            },
            confirm_password: {
                required: 'Please confirm your password.',
                equalTo: 'Passwords do not match.'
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