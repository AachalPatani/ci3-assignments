/**
 * Client-side jQuery Validation for the Registration form (#registerForm).
 * Provides instant feedback in the browser before the form submits to the server.
 */
$(document).ready(function () {
    /**
     * Custom validation rule to allow only valid "@gmail.com" email addresses.
     *
     * @param {string} value Current input value entered by the user.
     * @param {HTMLElement} element DOM element being validated.
     * @return {boolean} True if empty (handled by required) or matches @gmail.com.
     */
    $.validator.addMethod('gmailRegex', function (value, element) {
        return this.optional(element) || /^[a-zA-Z0-9._%+-]+@gmail\.com$/i.test(value);
    }, 'Please enter a valid @gmail.com email address.');

    // Initialize validation rules and Bootstrap 4 error styling on #registerForm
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

        /**
         * Inserts the generated error message directly after the invalid input field.
         *
         * @param {jQuery} error Error message element created by jQuery Validation.
         * @param {jQuery} element Form input element that failed validation.
         * @return {void}
         */
        errorPlacement: function (error, element) {
            error.insertAfter(element);
        },

        /**
         * Applies Bootstrap invalid border styling when a field fails validation.
         *
         * @param {HTMLElement} element Form input element that failed validation.
         * @return {void}
         */
        highlight: function (element) {
            $(element).addClass('is-invalid').removeClass('is-valid');
        },

        /**
         * Applies Bootstrap valid border styling when a field passes validation.
         *
         * @param {HTMLElement} element Form input element that passed validation.
         * @return {void}
         */
        unhighlight: function (element) {
            $(element).removeClass('is-invalid').addClass('is-valid');
        }
    });
});
