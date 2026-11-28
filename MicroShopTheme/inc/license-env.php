<?php
/**
 * Checks whether ionCube-encoded files can run on this server. THIS FILE MUST NOT BE PROTECTED:
 * it runs before any encoded file is loaded.
 *
 * Loading an encoded file on a server that cannot run it (ionCube Loader missing, or a PHP version
 * the encoder did not target) prints an error and stops the whole request. For a theme that means
 * a dead site that cannot even be deactivated from the dashboard, so the loader asks first.
 *
 * @package MicroShop
 */

defined( 'ABSPATH' ) || exit;

/**
 * Result of the last environment check (set by functions.php).
 *
 * @param array<string,mixed>|null $set Store a result.
 * @return array<string,mixed>
 */
function microshop_license_state( $set = null ) {
	static $state = array(
		'code'    => '',
		'targets' => array(),
		'current' => '',
	);
	if ( is_array( $set ) ) {
		$state = $set;
	}
	return $state;
}

/**
 * PHP versions an ionCube-encoded file targets, read from its header
 * (e.g. "<?php //ICB0 74:0 81:98f0 82:12595" gives array( "7.4", "8.1", "8.2" )).
 * Empty when the file is not encoded or the header is not recognised.
 *
 * @param string $file Path.
 * @return string[]
 */
function microshop_encoded_targets( $file ) {
	$fh = @fopen( $file, 'rb' ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged, WordPress.WP.AlternativeFunctions.file_system_operations_fopen
	if ( ! $fh ) {
		return array();
	}
	$head = (string) fread( $fh, 200 ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fread
	fclose( $fh ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
	if ( ! preg_match( '/^<\?php\s*\/\/ICB\d+\s+((?:\d{2,3}:[0-9a-f]+\s*)+)/i', $head, $m ) ) {
		return array();
	}
	$targets = array();
	foreach ( preg_split( '/\s+/', trim( $m[1] ) ) as $token ) {
		$code      = explode( ':', $token )[0];
		$targets[] = substr( $code, 0, 1 ) . '.' . substr( $code, 1 );
	}
	return array_values( array_unique( $targets ) );
}

/**
 * Check whether the encoded files can be loaded. Does not translate (safe before "init").
 *
 * @param string[]  $files          Paths of files that may be encoded.
 * @param bool|null $ioncube_loaded Override for tests; null = detect.
 * @param string    $php_version    Override for tests; '' = current PHP.
 * @return array{code:string,targets:string[],current:string} code: '' (ok), 'no_ioncube' or 'php_version'.
 */
function microshop_license_check( array $files, $ioncube_loaded = null, $php_version = '' ) {
	$ioncube_loaded = null === $ioncube_loaded ? extension_loaded( 'ionCube Loader' ) : (bool) $ioncube_loaded;
	$version        = '' !== $php_version ? $php_version : PHP_VERSION;
	$parts          = explode( '.', $version );
	$current        = (int) $parts[0] . '.' . (int) ( $parts[1] ?? 0 );
	$result         = array(
		'code'    => '',
		'targets' => array(),
		'current' => $current,
	);
	$encoded        = array();
	foreach ( $files as $file ) {
		$targets = is_file( $file ) ? microshop_encoded_targets( $file ) : array();
		if ( ! empty( $targets ) ) {
			$encoded[ $file ] = $targets;
		}
	}
	if ( empty( $encoded ) ) {
		return $result; // Nothing encoded (development copy): nothing to guard against.
	}
	if ( ! $ioncube_loaded ) {
		$result['code'] = 'no_ioncube';
		return $result;
	}
	foreach ( $encoded as $targets ) {
		if ( ! in_array( $current, $targets, true ) ) {
			$result['code']    = 'php_version';
			$result['targets'] = $targets;
			return $result;
		}
	}
	return $result;
}

/**
 * Translated admin message for the current license state ('' when everything is fine).
 */
function microshop_license_message() {
	$state = microshop_license_state();
	if ( 'no_ioncube' === $state['code'] ) {
		return __( 'برای فعال‌سازی لایسنس، قالب میکرو شاپ به افزونه ionCube Loader در PHP نیاز دارد. از پشتیبانی هاست بخواهید آن را فعال کند. تا آن زمان قالب در حالت پایه کار می‌کند.', 'micro-shop' );
	}
	if ( 'php_version' === $state['code'] ) {
		return sprintf(
			/* translators: 1: supported PHP versions, 2: current PHP version */
			__( 'فایل‌های محافظت‌شده قالب میکرو شاپ فقط روی PHP %1$s اجرا می‌شوند، ولی سایت شما از PHP %2$s استفاده می‌کند. نسخه PHP را (مثلاً از cPanel ← Select PHP Version) تغییر دهید. تا آن زمان قالب در حالت پایه کار می‌کند.', 'micro-shop' ),
			implode( '، ', $state['targets'] ),
			$state['current']
		);
	}
	if ( function_exists( 'microshop_pro_active' ) && ! microshop_pro_active() ) {
		return __( 'لایسنس قالب میکرو شاپ فعال نیست؛ قالب در حالت پایه کار می‌کند. لایسنس را از حساب کاربری خود در راست‌چین فعال کنید.', 'micro-shop' );
	}
	return '';
}

/**
 * Show the license state to administrators.
 */
function microshop_license_notice() {
	if ( ! current_user_can( 'switch_themes' ) ) {
		return;
	}
	$message = microshop_license_message();
	if ( '' === $message ) {
		return;
	}
	echo '<div class="notice notice-warning"><p><strong>' . esc_html__( 'میکرو شاپ', 'micro-shop' ) . ':</strong> ' . esc_html( $message ) . '</p></div>';
}
add_action( 'admin_notices', 'microshop_license_notice' );
