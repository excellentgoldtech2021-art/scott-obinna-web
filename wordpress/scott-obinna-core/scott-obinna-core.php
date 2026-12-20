<?php
/**
 * Plugin Name: Scott Obinna Core & SMTP Mailer
 * Plugin URI:  https://github.com/excellentgoldtech2021-art/scott-obinna-web
 * Description: Configures SMTP mail delivery, handles Booking & Quote forms via AJAX, stores customer inquiries in WordPress Admin, and sends branded HTML emails to both the visitor and the business owner.
 * Version:     1.0.0
 * Author:      Scott Obinna Architectural Metal Works
 * License:     GPL-2.0-or-later
 * Text Domain: scott-obinna-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SO_CORE_VERSION', '1.0.0' );
define( 'SO_CORE_OPTION_KEY', 'scott_obinna_smtp_settings' );

/**
 * Default SMTP & notification settings.
 */
function so_core_default_settings() {
	return array(
		'smtp_enabled'    => '1',
		'smtp_host'       => 'smtp.gmail.com',
		'smtp_port'       => '587',
		'smtp_encryption' => 'tls',
		'smtp_auth'       => '1',
		'smtp_username'   => '',
		'smtp_password'   => '',
		'from_name'       => 'Scott Obinna Architectural Metal Works',
		'from_email'      => get_option( 'admin_email' ),
		'owner_email'     => get_option( 'admin_email' ),
	);
}

function so_core_get_settings() {
	$saved = get_option( SO_CORE_OPTION_KEY, array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return wp_parse_args( $saved, so_core_default_settings() );
}

/**
 * Activation: create custom post type pages if missing and initialize options.
 */
function so_core_activate() {
	if ( false === get_option( SO_CORE_OPTION_KEY ) ) {
		add_option( SO_CORE_OPTION_KEY, so_core_default_settings() );
	}
	so_core_register_inquiry_cpt();
	so_core_maybe_create_pages();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'so_core_activate' );

/**
 * Create the 4 core pages automatically if they do not exist yet.
 */
function so_core_maybe_create_pages() {
	$pages = array(
		'home'     => array( 'title' => 'Home', 'template' => '' ),
		'services' => array( 'title' => 'Services', 'template' => 'page-services.php' ),
		'gallery'  => array( 'title' => 'Gallery', 'template' => 'page-gallery.php' ),
		'about'    => array( 'title' => 'About', 'template' => 'page-about.php' ),
		'contact'  => array( 'title' => 'Contact', 'template' => 'page-contact.php' ),
	);

	$home_id = 0;
	foreach ( $pages as $slug => $cfg ) {
		$existing = get_page_by_path( $slug );
		if ( ! $existing ) {
			$page_id = wp_insert_post(
				array(
					'post_title'   => $cfg['title'],
					'post_name'    => $slug,
					'post_status'  => 'publish',
					'post_type'    => 'page',
					'post_content' => '',
				)
			);
		} else {
			$page_id = $existing->ID;
		}

		if ( $page_id && ! is_wp_error( $page_id ) ) {
			if ( ! empty( $cfg['template'] ) ) {
				update_post_meta( $page_id, '_wp_page_template', $cfg['template'] );
			}
			if ( 'home' === $slug ) {
				$home_id = $page_id;
			}
		}
	}

	if ( $home_id && 'page' !== get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
	}
}

/**
 * Register "Inquiries & Bookings" Custom Post Type for Admin tracking.
 */
function so_core_register_inquiry_cpt() {
	register_post_type(
		'so_inquiry',
		array(
			'labels'       => array(
				'name'          => 'Inquiries & Bookings',
				'singular_name' => 'Inquiry',
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => 'scott-obinna-settings',
			'supports'     => array( 'title', 'editor' ),
			'capability_type' => 'post',
		)
	);
}
add_action( 'init', 'so_core_register_inquiry_cpt' );

/**
 * Configure WordPress PHPMailer with SMTP settings.
 */
function so_core_configure_phpmailer( $phpmailer ) {
	$settings = so_core_get_settings();
	if ( '1' !== (string) $settings['smtp_enabled'] || empty( $settings['smtp_host'] ) ) {
		return;
	}

	$phpmailer->isSMTP();
	$phpmailer->Host       = sanitize_text_field( $settings['smtp_host'] );
	$phpmailer->Port       = absint( $settings['smtp_port'] ) ?: 587;
	$phpmailer->SMTPSecure = in_array( $settings['smtp_encryption'], array( 'tls', 'ssl' ), true ) ? $settings['smtp_encryption'] : '';
	$phpmailer->SMTPAuth   = ( '1' === (string) $settings['smtp_auth'] );

	if ( $phpmailer->SMTPAuth ) {
		$phpmailer->Username = sanitize_text_field( $settings['smtp_username'] );
		$phpmailer->Password = (string) $settings['smtp_password'];
	}

	if ( ! empty( $settings['from_email'] ) && is_email( $settings['from_email'] ) ) {
		$phpmailer->setFrom(
			sanitize_email( $settings['from_email'] ),
			sanitize_text_field( $settings['from_name'] )
		);
	}
}
add_action( 'phpmailer_init', 'so_core_configure_phpmailer' );

/**
 * Admin Menu: Scott Obinna Settings & SMTP.
 */
function so_core_admin_menu() {
	add_menu_page(
		'Scott Obinna',
		'Scott Obinna',
		'manage_options',
		'scott-obinna-settings',
		'so_core_render_settings_page',
		'dashicons-hammer',
		30
	);

	add_submenu_page(
		'scott-obinna-settings',
		'SMTP & Email Settings',
		'SMTP & Email Settings',
		'manage_options',
		'scott-obinna-settings',
		'so_core_render_settings_page'
	);
}
add_action( 'admin_menu', 'so_core_admin_menu' );

/**
 * Render SMTP & Email Settings Page in WordPress Admin.
 */
function so_core_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$notice = '';
	if ( isset( $_POST['so_save_smtp'] ) && check_admin_referer( 'so_smtp_save_action', 'so_smtp_nonce' ) ) {
		$clean = array(
			'smtp_enabled'    => isset( $_POST['smtp_enabled'] ) ? '1' : '0',
			'smtp_host'       => sanitize_text_field( wp_unslash( $_POST['smtp_host'] ?? '' ) ),
			'smtp_port'       => absint( $_POST['smtp_port'] ?? 587 ),
			'smtp_encryption' => sanitize_text_field( wp_unslash( $_POST['smtp_encryption'] ?? 'tls' ) ),
			'smtp_auth'       => isset( $_POST['smtp_auth'] ) ? '1' : '0',
			'smtp_username'   => sanitize_text_field( wp_unslash( $_POST['smtp_username'] ?? '' ) ),
			'smtp_password'   => wp_unslash( $_POST['smtp_password'] ?? '' ),
			'from_name'       => sanitize_text_field( wp_unslash( $_POST['from_name'] ?? '' ) ),
			'from_email'      => sanitize_email( wp_unslash( $_POST['from_email'] ?? '' ) ),
			'owner_email'     => sanitize_email( wp_unslash( $_POST['owner_email'] ?? '' ) ),
		);
		update_option( SO_CORE_OPTION_KEY, $clean );
		$notice = '<div class="notice notice-success is-dismissible"><p>SMTP &amp; Email settings saved successfully.</p></div>';
	}

	if ( isset( $_POST['so_send_test_email'] ) && check_admin_referer( 'so_smtp_test_action', 'so_smtp_test_nonce' ) ) {
		$test_to = sanitize_email( wp_unslash( $_POST['test_email_to'] ?? '' ) );
		if ( is_email( $test_to ) ) {
			$sent = wp_mail(
				$test_to,
				'Scott Obinna SMTP Test Email',
				'<p>Your WordPress SMTP server is configured and sending emails properly for <strong>Scott Obinna Architectural Metal Works</strong>.</p>',
				array( 'Content-Type: text/html; charset=UTF-8' )
			);
			if ( $sent ) {
				$notice = '<div class="notice notice-success is-dismissible"><p>Test email sent to <strong>' . esc_html( $test_to ) . '</strong>!</p></div>';
			} else {
				$notice = '<div class="notice notice-error is-dismissible"><p>Test email failed. Please double-check your SMTP Host, Port, Username, and App Password.</p></div>';
			}
		}
	}

	$s = so_core_get_settings();
	?>
	<div class="wrap">
		<h1>Scott Obinna — SMTP Server &amp; Notification Settings</h1>
		<?php echo $notice; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<p>Configure your SMTP server so both <strong>visitors</strong> (confirmation emails) and the <strong>business owner</strong> (new booking/quote alerts) receive reliable emails.</p>

		<form method="post" action="">
			<?php wp_nonce_field( 'so_smtp_save_action', 'so_smtp_nonce' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">Enable Custom SMTP</th>
					<td><label><input type="checkbox" name="smtp_enabled" value="1" <?php checked( $s['smtp_enabled'], '1' ); ?> /> Route all WordPress emails through this SMTP server</label></td>
				</tr>
				<tr>
					<th scope="row"><label for="smtp_host">SMTP Host</label></th>
					<td><input name="smtp_host" id="smtp_host" type="text" value="<?php echo esc_attr( $s['smtp_host'] ); ?>" class="regular-text" placeholder="e.g. smtp.gmail.com" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="smtp_port">SMTP Port</label></th>
					<td><input name="smtp_port" id="smtp_port" type="number" value="<?php echo esc_attr( $s['smtp_port'] ); ?>" class="small-text" /> <span>(587 for TLS, 465 for SSL)</span></td>
				</tr>
				<tr>
					<th scope="row"><label for="smtp_encryption">Encryption</label></th>
					<td>
						<select name="smtp_encryption" id="smtp_encryption">
							<option value="tls" <?php selected( $s['smtp_encryption'], 'tls' ); ?>>TLS (Recommended)</option>
							<option value="ssl" <?php selected( $s['smtp_encryption'], 'ssl' ); ?>>SSL</option>
							<option value="none" <?php selected( $s['smtp_encryption'], 'none' ); ?>>None</option>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row">SMTP Authentication</th>
					<td><label><input type="checkbox" name="smtp_auth" value="1" <?php checked( $s['smtp_auth'], '1' ); ?> /> Use SMTP username &amp; password</label></td>
				</tr>
				<tr>
					<th scope="row"><label for="smtp_username">SMTP Username</label></th>
					<td><input name="smtp_username" id="smtp_username" type="text" value="<?php echo esc_attr( $s['smtp_username'] ); ?>" class="regular-text" autocomplete="off" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="smtp_password">SMTP Password / App Password</label></th>
					<td><input name="smtp_password" id="smtp_password" type="password" value="<?php echo esc_attr( $s['smtp_password'] ); ?>" class="regular-text" autocomplete="new-password" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="from_name">From Name</label></th>
					<td><input name="from_name" id="from_name" type="text" value="<?php echo esc_attr( $s['from_name'] ); ?>" class="regular-text" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="from_email">From Email Address</label></th>
					<td><input name="from_email" id="from_email" type="email" value="<?php echo esc_attr( $s['from_email'] ); ?>" class="regular-text" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="owner_email">Owner Notification Email</label></th>
					<td><input name="owner_email" id="owner_email" type="email" value="<?php echo esc_attr( $s['owner_email'] ); ?>" class="regular-text" /><p class="description">Where new Booking &amp; Quote alerts are delivered.</p></td>
				</tr>
			</table>
			<p class="submit"><button type="submit" name="so_save_smtp" class="button button-primary">Save SMTP Settings</button></p>
		</form>

		<hr />
		<h2>Send a Test Email</h2>
		<form method="post" action="">
			<?php wp_nonce_field( 'so_smtp_test_action', 'so_smtp_test_nonce' ); ?>
			<input type="email" name="test_email_to" value="<?php echo esc_attr( $s['owner_email'] ); ?>" class="regular-text" required />
			<button type="submit" name="so_send_test_email" class="button button-secondary">Send Test Email</button>
		</form>
	</div>
	<?php
}

/**
 * Helper: Build branded HTML email template.
 */
function so_core_build_email_html( $heading, $intro, $rows ) {
	$rows_html = '';
	foreach ( $rows as $label => $val ) {
		$rows_html .= '<tr>
			<td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;font-weight:600;color:#0f172a;width:36%;">' . esc_html( $label ) . '</td>
			<td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#334155;">' . nl2br( esc_html( $val ) ) . '</td>
		</tr>';
	}

	return '
	<div style="font-family:Arial,Helvetica,sans-serif;background:#f8fafc;padding:28px 16px;">
		<div style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e2e8f0;">
			<div style="background:#0b1117;color:#ffffff;padding:22px 24px;border-bottom:3px solid #d97706;">
				<h2 style="margin:0;font-size:20px;color:#ffffff;">SCOTT OBINNA</h2>
				<p style="margin:4px 0 0;font-size:12px;letter-spacing:1px;color:#f59e0b;text-transform:uppercase;">Architectural Metal Works</p>
			</div>
			<div style="padding:24px;">
				<h3 style="margin:0 0 10px;color:#0f172a;font-size:18px;">' . esc_html( $heading ) . '</h3>
				<p style="margin:0 0 18px;color:#475569;font-size:14px;line-height:1.6;">' . esc_html( $intro ) . '</p>
				<table style="width:100%;border-collapse:collapse;font-size:14px;background:#f8fafc;border-radius:8px;overflow:hidden;">
					' . $rows_html . '
				</table>
				<p style="margin:20px 0 0;font-size:13px;color:#64748b;">Direct Workshop Lines: <strong>0906 384 9557</strong> &middot; <strong>0913 763 2685</strong></p>
			</div>
		</div>
	</div>';
}

/**
 * AJAX Handler: Site Inspection Booking Form.
 */
function so_core_handle_booking_ajax() {
	check_ajax_referer( 'scott_obinna_form_nonce', 'nonce' );

	$name    = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
	$phone   = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$service = sanitize_text_field( wp_unslash( $_POST['service'] ?? '' ) );
	$date    = sanitize_text_field( wp_unslash( $_POST['date'] ?? '' ) );
	$address = sanitize_text_field( wp_unslash( $_POST['address'] ?? '' ) );
	$notes   = sanitize_textarea_field( wp_unslash( $_POST['notes'] ?? '' ) );

	if ( empty( $name ) || empty( $phone ) || empty( $address ) ) {
		wp_send_json_error( array( 'message' => 'Please fill in all required fields.' ), 400 );
	}

	$ref_code = 'SO-' . wp_rand( 100000, 999999 );
	$rows     = array(
		'Reference'       => $ref_code,
		'Customer Name'   => $name,
		'Phone Number'    => $phone,
		'Email Address'   => $email ?: 'Not provided',
		'Service Needed'  => $service,
		'Preferred Date'  => $date ?: 'Flexible',
		'Site Location'   => $address,
		'Project Details' => $notes ?: 'None provided',
	);

	// Save inquiry in WordPress Admin.
	wp_insert_post(
		array(
			'post_type'    => 'so_inquiry',
			'post_status'  => 'publish',
			'post_title'   => "[$ref_code] Booking: $name — $service",
			'post_content' => wp_json_encode( $rows, JSON_PRETTY_PRINT ),
		)
	);

	$settings    = so_core_get_settings();
	$owner_email = is_email( $settings['owner_email'] ) ? $settings['owner_email'] : get_option( 'admin_email' );
	$headers     = array( 'Content-Type: text/html; charset=UTF-8' );

	// 1. Send email to Business Owner.
	$owner_html = so_core_build_email_html(
		'New Site Inspection Booking (' . $ref_code . ')',
		'A visitor has booked a site measurement on your website. Details are below:',
		$rows
	);
	$owner_sent = wp_mail( $owner_email, "New Booking [$ref_code]: $service ($name)", $owner_html, $headers );

	// 2. Send confirmation email to Visitor (if email provided).
	$visitor_sent = false;
	if ( is_email( $email ) ) {
		$visitor_html = so_core_build_email_html(
			'Your Site Inspection Is Confirmed (' . $ref_code . ')',
			"Thank you, $name! We have received your site measurement request for $service. Our fabrication engineer will contact you shortly on $phone.",
			$rows
		);
		$visitor_sent = wp_mail( $email, "Booking Confirmation [$ref_code] — Scott Obinna", $visitor_html, $headers );
	}

	wp_send_json_success(
		array(
			'ref'          => $ref_code,
			'owner_sent'   => $owner_sent,
			'visitor_sent' => $visitor_sent,
		)
	);
}
add_action( 'wp_ajax_scott_obinna_submit_booking', 'so_core_handle_booking_ajax' );
add_action( 'wp_ajax_nopriv_scott_obinna_submit_booking', 'so_core_handle_booking_ajax' );

/**
 * AJAX Handler: Contact & Quote Request Form.
 */
function so_core_handle_contact_ajax() {
	check_ajax_referer( 'scott_obinna_form_nonce', 'nonce' );

	$name     = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
	$phone    = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
	$email    = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$service  = sanitize_text_field( wp_unslash( $_POST['service'] ?? '' ) );
	$location = sanitize_text_field( wp_unslash( $_POST['location'] ?? '' ) );
	$message  = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

	if ( empty( $name ) || empty( $phone ) || empty( $location ) || empty( $message ) ) {
		wp_send_json_error( array( 'message' => 'Please complete all required quote fields.' ), 400 );
	}

	$ticket = 'INQ-' . wp_rand( 10000, 99999 );
	$rows   = array(
		'Ticket ID'        => $ticket,
		'Customer Name'    => $name,
		'Phone Number'     => $phone,
		'Email Address'    => $email ?: 'Not provided',
		'Product/Service'  => $service,
		'Project Location' => $location,
		'Project Details'  => $message,
	);

	wp_insert_post(
		array(
			'post_type'    => 'so_inquiry',
			'post_status'  => 'publish',
			'post_title'   => "[$ticket] Quote: $name — $service",
			'post_content' => wp_json_encode( $rows, JSON_PRETTY_PRINT ),
		)
	);

	$settings    = so_core_get_settings();
	$owner_email = is_email( $settings['owner_email'] ) ? $settings['owner_email'] : get_option( 'admin_email' );
	$headers     = array( 'Content-Type: text/html; charset=UTF-8' );

	// 1. Email Business Owner.
	$owner_html = so_core_build_email_html(
		'New Quote Inquiry (' . $ticket . ')',
		'A customer has submitted a project quote inquiry via your Contact page.',
		$rows
	);
	$owner_sent = wp_mail( $owner_email, "New Quote Inquiry [$ticket]: $service ($name)", $owner_html, $headers );

	// 2. Email Visitor Confirmation.
	$visitor_sent = false;
	if ( is_email( $email ) ) {
		$visitor_html = so_core_build_email_html(
			'We Received Your Quote Request (' . $ticket . ')',
			"Thank you, $name! Our fabrication team is reviewing your request for $service and will contact you shortly with material options and pricing.",
			$rows
		);
		$visitor_sent = wp_mail( $email, "Quote Request Received [$ticket] — Scott Obinna", $visitor_html, $headers );
	}

	wp_send_json_success(
		array(
			'ticket'       => $ticket,
			'owner_sent'   => $owner_sent,
			'visitor_sent' => $visitor_sent,
		)
	);
}
add_action( 'wp_ajax_scott_obinna_submit_contact', 'so_core_handle_contact_ajax' );
add_action( 'wp_ajax_nopriv_scott_obinna_submit_contact', 'so_core_handle_contact_ajax' );

/**
 * Shortcodes so forms can also be embedded in any WordPress page/post.
 */
function so_core_contact_shortcode() {
	ob_start();
	?>
	<form id="contactInquiryForm" class="so-shortcode-form">
		<div class="form-grid">
			<div class="form-group">
				<label for="contactName">Full Name *</label>
				<input type="text" id="contactName" class="form-control" required />
			</div>
			<div class="form-group">
				<label for="contactPhone">Phone Number *</label>
				<input type="tel" id="contactPhone" class="form-control" required />
			</div>
			<div class="form-group">
				<label for="contactEmail">Email Address *</label>
				<input type="email" id="contactEmail" class="form-control" required />
			</div>
			<div class="form-group">
				<label for="contactService">Product / Service *</label>
				<select id="contactService" class="form-control" required>
					<option value="Stainless Steel Railings">Stainless Steel Railings</option>
					<option value="Stainless Steel Gate">Stainless Steel Gate</option>
					<option value="Iron Gate">Wrought Iron Gate</option>
					<option value="Carport">Carport (Steel &amp; Polycarbonate)</option>
					<option value="Downparlour Canopy">Downparlour Canopy / Awning</option>
					<option value="Frameless Glass">Frameless Glass Balustrade</option>
					<option value="Scaffolding">Steel Scaffolding</option>
				</select>
			</div>
			<div class="form-group full">
				<label for="contactLocation">Project Location *</label>
				<input type="text" id="contactLocation" class="form-control" required />
			</div>
			<div class="form-group full">
				<label for="contactMessage">Project Details &amp; Dimensions *</label>
				<textarea id="contactMessage" class="form-control" required></textarea>
			</div>
		</div>
		<button type="submit" class="btn btn-primary" style="width:100%;margin-top:20px;">Send Quote Request</button>
	</form>
	<div class="form-feedback" id="contactFormFeedback"></div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'scott_obinna_contact_form', 'so_core_contact_shortcode' );
