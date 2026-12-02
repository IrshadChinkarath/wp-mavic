<?php
/**
 * Plugin Name: Maviq Form Submissions Logger
 * Description: Logs all Contact Form 7 submissions to database and file so no inquiry is ever lost.
 */

add_action('wpcf7_before_send_mail', function($contact_form, &$abort, $submission) {
    $data = $submission->get_posted_data();
    $log_entry = [
        'date' => current_time('mysql'),
        'name' => $data['your-name'] ?? '',
        'email' => $data['your-email'] ?? '',
        'phone' => $data['your-phone'] ?? '',
        'service' => $data['service'] ?? '',
        'message' => $data['your-message'] ?? ''
    ];
    
    // Save to options table as leads list
    $leads = get_option('maviq_leads', []);
    array_unshift($leads, $log_entry);
    update_option('maviq_leads', array_slice($leads, 0, 100));
    
    // Also append to log file
    $log_file = WP_CONTENT_DIR . '/uploads/maviq_leads.log';
    $log_text = sprintf(
        "[%s] Name: %s | Email: %s | Phone: %s | Service: %s | Message: %s\n",
        $log_entry['date'],
        $log_entry['name'],
        $log_entry['email'],
        $log_entry['phone'],
        $log_entry['service'],
        str_replace(["\r", "\n"], " ", $log_entry['message'])
    );
    file_put_contents($log_file, $log_text, FILE_APPEND);
}, 10, 3);
