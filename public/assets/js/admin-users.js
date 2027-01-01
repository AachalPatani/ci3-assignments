/**
 * Admin Users Page JavaScript
 * Handles jQuery AJAX status toggle (active/inactive) and View Details modal popup.
 */
$(document).ready(function () {
    /**
     * Displays a dismissible alert banner above the users table.
     *
     * @param {string} type    Bootstrap alert type ("success" or "danger").
     * @param {string} message Text message to show (inserted safely via .text()).
     * @return {void}
     */
    function showAlert(type, message) {
        var alertBox = $('#ajaxMessage');
        alertBox
            .removeClass('d-none alert-success alert-danger')
            .addClass('alert alert-' + type + ' small')
            .text(message);
    }

    /**
     * Sends a POST AJAX request to toggle a user's status between active and inactive,
     * then updates the badge and button label without reloading the page.
     *
     * @param null
     * @return {void}
     */
    $('.btn-toggle-status').on('click', function () {
        var btn    = $(this);
        var userId = btn.data('id');
        var url    = btn.data('url');

        btn.prop('disabled', true);

        $.ajax({
            url: url,
            type: 'POST',
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    var badge    = $('#status-badge-' + userId);
                    var isActive = (response.new_status === 'active');

                    // Update status badge color and label
                    badge
                        .removeClass('badge-success badge-secondary')
                        .addClass(isActive ? 'badge-success' : 'badge-secondary')
                        .text(isActive ? 'Active' : 'Inactive');

                    // Update toggle button color and label
                    btn
                        .removeClass('btn-warning btn-success')
                        .addClass(isActive ? 'btn-warning' : 'btn-success')
                        .text(isActive ? 'Set Inactive' : 'Set Active');

                    showAlert('success', response.message);
                } else {
                    showAlert('danger', response.message || 'Unable to update status.');
                }
            },
            error: function (xhr) {
                var msg = 'Unable to update status. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                showAlert('danger', msg);
            },
            complete: function () {
                btn.prop('disabled', false);
            }
        });
    });

    /**
     * Fetches a single user's safe details via AJAX GET and opens the Bootstrap modal.
     * Uses .text() instead of .html() to prevent XSS when displaying user fields.
     *
     * @param null
     * @return {void}
     */
    $('.btn-view-user').on('click', function () {
        var url = $(this).data('url');

        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            success: function (response) {
                if (!response.success || !response.user) {
                    showAlert('danger', response.message || 'Unable to load user details.');
                    return;
                }

                var user     = response.user;
                var isActive = (user.status === 'active');

                $('#modalFirstName').text(user.first_name);
                $('#modalLastName').text(user.last_name);
                $('#modalEmail').text(user.email);
                $('#modalRole').text(user.role);
                $('#modalCreatedAt').text(user.created_at);

                $('#modalStatus')
                    .removeClass('badge-success badge-secondary')
                    .addClass(isActive ? 'badge-success' : 'badge-secondary')
                    .text(isActive ? 'Active' : 'Inactive');

                if (user.photo_url) {
                    $('#modalUserPhoto').attr('src', user.photo_url).removeClass('d-none');
                    $('#modalUserIcon').addClass('d-none');
                } else {
                    $('#modalUserPhoto').addClass('d-none').attr('src', '');
                    $('#modalUserIcon').removeClass('d-none');
                }

                $('#viewUserModal').modal('show');
            },
            error: function () {
                showAlert('danger', 'Unable to load user details. Please try again.');
            }
        });
    });
});
