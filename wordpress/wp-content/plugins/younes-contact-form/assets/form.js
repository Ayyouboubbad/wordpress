/**
 * Contact form JavaScript
 */

jQuery(document).ready(function ($) {
    const form = $('#younes-contact-form');
    const messageBox = $('#younes-form-message');

    form.on('submit', function (e) {
        e.preventDefault();

        // Get form data
        const formData = {
            action: 'younes_cf_submit',
            nonce: $('input[name="younes_cf_nonce"]').val(),
            name: $('#cf_name').val(),
            email: $('#cf_email').val(),
            phone: $('#cf_phone').val(),
            company: $('#cf_company').val(),
            service_interest: $('#cf_service').val(),
            subject: $('#cf_subject').val(),
            message: $('#cf_message').val()
        };

        // Validate required fields
        if (!formData.name.trim() || !formData.email.trim() || !formData.subject.trim() || !formData.message.trim()) {
            showMessage('Please fill in all required fields.', 'error');
            return false;
        }

        // Validate email
        if (!isValidEmail(formData.email)) {
            showMessage('Please enter a valid email address.', 'error');
            return false;
        }

        // Disable submit button
        const submitBtn = form.find('button[type="submit"]');
        const originalText = submitBtn.text();
        submitBtn.prop('disabled', true).text('Sending...');

        // Send AJAX request
        $.ajax({
            type: 'POST',
            url: younes_cf_ajax.ajaxurl,
            data: formData,
            success: function (response) {
                if (response.success) {
                    showMessage(response.data.message, 'success');
                    form[0].reset();
                } else {
                    showMessage(response.data.message, 'error');
                }
            },
            error: function () {
                showMessage('An error occurred. Please try again later.', 'error');
            },
            complete: function () {
                submitBtn.prop('disabled', false).text(originalText);
            }
        });

        return false;
    });

    function showMessage(message, type) {
        messageBox
            .removeClass('success error')
            .addClass(type)
            .html(message)
            .fadeIn();

        // Hide message after 5 seconds
        setTimeout(function () {
            messageBox.fadeOut();
        }, 5000);
    }

    function isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
});
