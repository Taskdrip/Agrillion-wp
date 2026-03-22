<?php defined('ABSPATH') || exit; ?>
<div id="apb-contact-result" style="display:none;" class="apb-alert"></div>
<form id="apb-contact-form" class="apb-form">
    <?php wp_nonce_field('agrillion_nonce','apb_contact_nonce'); ?>
    <div class="apb-form-row">
        <div class="apb-form-group">
            <label>Full Name *</label>
            <input type="text" name="name" class="apb-input" placeholder="John Doe" required>
        </div>
        <div class="apb-form-group">
            <label>Email Address *</label>
            <input type="email" name="email" class="apb-input" placeholder="john@company.com" required>
        </div>
    </div>
    <div class="apb-form-row">
        <div class="apb-form-group">
            <label>Company</label>
            <input type="text" name="company" class="apb-input" placeholder="Your Company Ltd">
        </div>
        <div class="apb-form-group">
            <label>Subject</label>
            <input type="text" name="subject" class="apb-input" placeholder="How can we help?">
        </div>
    </div>
    <div class="apb-form-group">
        <label>Message *</label>
        <textarea name="message" class="apb-input apb-textarea" rows="5" placeholder="Tell us about your requirements..." required></textarea>
    </div>
    <button type="submit" class="apb-btn apb-btn-primary apb-btn-lg apb-btn-full">Send Message</button>
    <p style="font-size:12px;color:var(--c-muted);text-align:center;margin-top:10px;">We respond within 24 business hours.</p>
</form>

<?php
// AJAX handler for standalone contact form (if Agrillion Core plugin is NOT active)
if (!shortcode_exists('agrillion_contact_form')) {
    add_action('wp_ajax_apb_contact',        'apb_handle_contact');
    add_action('wp_ajax_nopriv_apb_contact', 'apb_handle_contact');
}
function apb_handle_contact() {
    check_ajax_referer('agrillion_nonce','nonce');
    $name    = sanitize_text_field($_POST['name'] ?? '');
    $email   = sanitize_email($_POST['email'] ?? '');
    $message = sanitize_textarea_field($_POST['message'] ?? '');
    if (!$name || !is_email($email) || !$message) wp_send_json_error('Please fill in all required fields.');
    wp_mail(get_option('admin_email'),
        '[Agrillion] Contact: ' . sanitize_text_field($_POST['subject'] ?? 'General Enquiry'),
        "Name: $name\nEmail: $email\nCompany: " . sanitize_text_field($_POST['company'] ?? '') . "\n\nMessage:\n$message"
    );
    wp_send_json_success(['message' => 'Message sent! We\'ll get back to you within 24 business hours.']);
}
