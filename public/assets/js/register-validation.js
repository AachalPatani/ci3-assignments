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

    /**
     * Custom validation rule to allow letters only (matches CI3 'alpha' rule).
     *
     * @param {string} value Current input value entered by the user.
     * @param {HTMLElement} element DOM element being validated.
     * @return {boolean} True if empty (handled by required) or contains letters only.
     */
    $.validator.addMethod('lettersOnly', function (value, element) {
        return this.optional(element) || /^[a-zA-Z]+$/.test(value);
    }, 'Please enter letters only.');

    // Initialize validation rules and Bootstrap 4 error styling on #registerForm
    $('#registerForm').validate({
        rules: {
            first_name: {
                required: true,
                lettersOnly: true,
                minlength: 3,
                maxlength: 15
            },
            last_name: {
                required: true,
                lettersOnly: true,
                minlength: 3,
                maxlength: 15
            },
            email: {
                required: true,
                email: true,
                gmailRegex: true
            },
            password: {
                required: true,
                minlength: 6,
                maxlength: 12
            },
            confirm_password: {
                required: true,
                equalTo: '#password'
            }
        },
        messages: {
            first_name: {
                required: 'Please enter your first name.',
                lettersOnly: 'First name must contain only letters (no numbers or spaces).',
                minlength: 'First name must be at least 3 letters long.',
                maxlength: 'First name cannot exceed 15 letters.'
            },
            last_name: {
                required: 'Please enter your last name.',
                lettersOnly: 'Last name must contain only letters (no numbers or spaces).',
                minlength: 'Last name must be at least 3 letters long.',
                maxlength: 'Last name cannot exceed 15 letters.'
            },
            email: {
                required: 'Please enter your email address.',
                email: 'Please enter a valid email address.',
                gmailRegex: 'Please enter a complete Gmail address ending with @gmail.com.'
            },
            password: {
                required: 'Please enter a password.',
                minlength: 'Password must be at least 6 characters long.',
                maxlength: 'Password cannot exceed 12 characters.'
            },
            confirm_password: {
                required: 'Please confirm your password.',
                equalTo: 'Password and Confirm Password do not match.'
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
