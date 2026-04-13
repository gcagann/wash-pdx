<?php
/**
 * Quote Request Form Handler
 * No plugin dependency — validates server-side, stores as Lead CPT, sends email.
 *
 * @package wash-pdx
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ── AJAX handler (logged-in and non-logged-in users) ──────────────────────────
add_action( 'wp_ajax_washpdx_quote',        'washpdx_handle_quote_form' );
add_action( 'wp_ajax_nopriv_washpdx_quote', 'washpdx_handle_quote_form' );

function washpdx_handle_quote_form() {
    // Verify nonce
    if ( ! check_ajax_referer( 'washpdx_form_nonce', 'nonce', false ) ) {
        wp_send_json_error( [ 'message' => 'Security check failed. Please refresh the page and try again.' ] );
    }

    // Sanitize & validate
    $name     = sanitize_text_field( $_POST['name']    ?? '' );
    $phone    = sanitize_text_field( $_POST['phone']   ?? '' );
    $email    = sanitize_email(      $_POST['email']   ?? '' );
    $address  = sanitize_text_field( $_POST['address'] ?? '' );
    $message  = sanitize_textarea_field( $_POST['message'] ?? '' );
    $ptype    = sanitize_text_field( $_POST['property_type'] ?? 'Residential' );

    // Services is an array
    $raw_services = $_POST['services'] ?? [];
    if ( ! is_array( $raw_services ) ) $raw_services = [ $raw_services ];
    $services = array_map( 'sanitize_text_field', $raw_services );

    $errors = [];
    if ( strlen( $name ) < 2 )   $errors[] = 'Please enter your name.';
    if ( empty( $phone ) && ! is_email( $email ) ) $errors[] = 'Please provide a phone number or valid email address.';
    if ( empty( $services ) )    $errors[] = 'Please select at least one service.';

    // Basic honeypot check
    if ( ! empty( $_POST['website_url'] ) ) {
        wp_send_json_success( [ 'message' => 'Thank you! We\'ll be in touch soon.' ] ); // silent fail for bots
    }

    if ( ! empty( $errors ) ) {
        wp_send_json_error( [ 'message' => implode( ' ', $errors ) ] );
    }

    // Store as Lead CPT
    $post_title = $name . ' — ' . implode( ', ', $services );
    $lead_id = wp_insert_post( [
        'post_type'   => 'lead',
        'post_title'  => wp_slash( $post_title ),
        'post_status' => 'publish',
        'meta_input'  => [
            '_name'          => $name,
            '_phone'         => $phone,
            '_email'         => $email,
            '_address'       => $address,
            '_message'       => $message,
            '_property_type' => $ptype,
            '_services'      => $services,
            '_source_url'    => sanitize_url( $_POST['source_url'] ?? '' ),
            '_ip'            => $_SERVER['REMOTE_ADDR'] ?? '',
        ],
    ] );

    if ( is_wp_error( $lead_id ) ) {
        wp_send_json_error( [ 'message' => 'Sorry, there was a problem submitting your request. Please call us directly.' ] );
    }

    // Send notification email
    $co      = washpdx_company();
    $to      = $co['email'];
    $subject = '🚿 New Quote Request: ' . $post_title;
    $body    = washpdx_build_notification_email( $name, $phone, $email, $address, $services, $ptype, $message );
    $headers = [
        'Content-Type: text/html; charset=UTF-8',
        'From: Wash PDX Website <' . $co['email'] . '>',
    ];
    if ( $email ) {
        $headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
    }
    wp_mail( $to, $subject, $body, $headers );

    // Auto-reply to customer
    if ( $email ) {
        $customer_subject = 'We received your quote request — Wash PDX';
        $customer_body    = washpdx_build_customer_autoresponse( $name, $co );
        wp_mail( $email, $customer_subject, $customer_body, [
            'Content-Type: text/html; charset=UTF-8',
            'From: Wash PDX <' . $co['email'] . '>',
        ] );
    }

    wp_send_json_success( [ 'message' => 'Thanks, ' . esc_html( $name ) . '! We\'ll be in touch within 1 business day.' ] );
}

// ── Email builders ────────────────────────────────────────────────────────────
function washpdx_build_notification_email( $name, $phone, $email, $address, $services, $ptype, $message ) {
    $s_list = implode( ', ', $services );
    return "
    <html><body style='font-family:Arial,sans-serif;color:#333;max-width:600px'>
    <h2 style='color:#0EA5E9'>New Quote Request — Wash PDX</h2>
    <table cellpadding='8' style='width:100%;border-collapse:collapse'>
        <tr><td style='background:#f5f5f5;font-weight:bold'>Name</td><td>" . esc_html( $name ) . "</td></tr>
        <tr><td style='background:#f5f5f5;font-weight:bold'>Phone</td><td>" . esc_html( $phone ) . "</td></tr>
        <tr><td style='background:#f5f5f5;font-weight:bold'>Email</td><td>" . esc_html( $email ) . "</td></tr>
        <tr><td style='background:#f5f5f5;font-weight:bold'>Address</td><td>" . esc_html( $address ) . "</td></tr>
        <tr><td style='background:#f5f5f5;font-weight:bold'>Services</td><td>" . esc_html( $s_list ) . "</td></tr>
        <tr><td style='background:#f5f5f5;font-weight:bold'>Property Type</td><td>" . esc_html( $ptype ) . "</td></tr>
        <tr><td style='background:#f5f5f5;font-weight:bold;vertical-align:top'>Message</td><td>" . nl2br( esc_html( $message ) ) . "</td></tr>
    </table>
    <p style='margin-top:20px'><a href='" . esc_url( admin_url( 'edit.php?post_type=lead' ) ) . "' style='background:#0EA5E9;color:#fff;padding:10px 20px;text-decoration:none;border-radius:4px'>View in Admin</a></p>
    </body></html>";
}

function washpdx_build_customer_autoresponse( $name, $co ) {
    return "
    <html><body style='font-family:Arial,sans-serif;color:#333;max-width:600px'>
    <div style='background:#0A1628;padding:30px;text-align:center'>
        <h1 style='color:#fff;margin:0'>Wash PDX</h1>
        <p style='color:#0EA5E9;margin:5px 0'>Portland's #1 Pressure Washing Company</p>
    </div>
    <div style='padding:30px'>
        <h2>Hi " . esc_html( $name ) . ", we received your request!</h2>
        <p>Thanks for reaching out to Wash PDX. Our team will review your quote request and get back to you within <strong>1 business day</strong> — usually much sooner.</p>
        <p>In the meantime, if you need to reach us directly:</p>
        <ul>
            <li><strong>Phone:</strong> " . esc_html( $co['phone'] ) . "</li>
            <li><strong>Email:</strong> " . esc_html( $co['email'] ) . "</li>
            <li><strong>Hours:</strong> " . esc_html( $co['hours'] ) . "</li>
        </ul>
        <p style='margin-top:30px;color:#666;font-size:14px'>Wash PDX &mdash; " . esc_html( $co['address'] ) . "</p>
    </div>
    </body></html>";
}

// ── Render the quote form HTML ─────────────────────────────────────────────────
function washpdx_quote_form( $variant = 'default' ) {
    $co       = washpdx_company();
    $services = washpdx_services();
    $compact  = ( 'compact' === $variant );
    ?>
    <form
        class="quote-form quote-form--<?php echo esc_attr( $variant ); ?>"
        id="quoteForm<?php echo $compact ? 'Compact' : ''; ?>"
        novalidate
        aria-label="Get a free quote"
    >
        <?php wp_nonce_field( 'washpdx_form_nonce', '_wpnonce', false ); ?>
        <!-- Honeypot -->
        <div style="display:none" aria-hidden="true">
            <input type="text" name="website_url" tabindex="-1" autocomplete="off">
        </div>

        <div class="form-row <?php echo $compact ? 'form-row--2' : 'form-row--2'; ?>">
            <div class="form-group">
                <label for="<?php echo $compact ? 'c' : ''; ?>quoteNameField">Your Name *</label>
                <input type="text" id="<?php echo $compact ? 'c' : ''; ?>quoteNameField" name="name" required autocomplete="name" placeholder="Jane Smith">
            </div>
            <div class="form-group">
                <label for="<?php echo $compact ? 'c' : ''; ?>quotePhoneField">Phone Number</label>
                <input type="tel" id="<?php echo $compact ? 'c' : ''; ?>quotePhoneField" name="phone" autocomplete="tel" placeholder="(503) 555-0100">
            </div>
        </div>

        <div class="form-row form-row--2">
            <div class="form-group">
                <label for="<?php echo $compact ? 'c' : ''; ?>quoteEmailField">Email Address</label>
                <input type="email" id="<?php echo $compact ? 'c' : ''; ?>quoteEmailField" name="email" autocomplete="email" placeholder="you@example.com">
            </div>
            <div class="form-group">
                <label for="<?php echo $compact ? 'c' : ''; ?>quotePropertyField">Property Type</label>
                <select id="<?php echo $compact ? 'c' : ''; ?>quotePropertyField" name="property_type">
                    <option value="Residential">Residential</option>
                    <option value="Commercial">Commercial</option>
                    <option value="HOA / Property Management">HOA / Property Management</option>
                </select>
            </div>
        </div>

        <?php if ( ! $compact ) : ?>
        <div class="form-group">
            <label>Services Needed *</label>
            <div class="checkbox-grid">
                <?php foreach ( $services as $svc ) : ?>
                    <label class="checkbox-item">
                        <input type="checkbox" name="services[]" value="<?php echo esc_attr( $svc['name'] ); ?>">
                        <span><?php echo esc_html( $svc['name'] ); ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="form-group">
            <label for="quoteAddressField">Property Address (for estimate)</label>
            <input type="text" id="quoteAddressField" name="address" autocomplete="street-address" placeholder="123 Main St, Portland, OR">
        </div>
        <div class="form-group">
            <label for="quoteMessageField">Anything else we should know?</label>
            <textarea id="quoteMessageField" name="message" rows="4" placeholder="Last cleaned 2 years ago, heavy moss on north side..."></textarea>
        </div>
        <?php else : ?>
        <div class="form-group">
            <label for="cquoteServiceField">Service Needed *</label>
            <select id="cquoteServiceField" name="services[]" required>
                <option value="">Select a service…</option>
                <?php foreach ( $services as $svc ) : ?>
                    <option value="<?php echo esc_attr( $svc['name'] ); ?>"><?php echo esc_html( $svc['name'] ); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php endif; ?>

        <div class="form-submit">
            <button type="submit" class="btn btn--primary btn--lg btn--full">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.8a19.79 19.79 0 01-3.07-8.63A2 2 0 012 .18h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                Get My Free Quote
            </button>
            <p class="form-note">No obligation. Usually responds within 1 business day.</p>
        </div>

        <div class="form-message" id="<?php echo $compact ? 'c' : ''; ?>formMessage" role="alert" aria-live="polite"></div>
    </form>
    <?php
}
