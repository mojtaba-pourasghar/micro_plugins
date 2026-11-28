<?php
/**
 * Checks whether ionCube-encoded files can run on this server.
 *
 * This file must NOT be protected: it runs before any encoded file is loaded.
 *
 * @package MicroStudio\MicroSyncPro
 */

namespace MicroStudio\MicroSyncPro;

defined( 'ABSPATH' ) || exit;

/**
 * Loading an ionCube-encoded file on a server that cannot run it does not throw an error that can
 * be caught: the loader prints a message and stops the whole request, which breaks plugin
 * activation and every page. This class detects the two common causes up front (loader missing,
 * PHP version not targeted by the encoder) so the plugin can stay inactive and explain the
 * problem instead of taking the site down.
 */
final class LicenseEnvironment {

	/**
	 * Check whether the encoded files can be loaded. Does not translate (safe before "init").
	 *
	 * @param string[]  $files          Paths of files that may be encoded.
	 * @param bool|null $ioncube_loaded Override for tests; null = detect.
	 * @param string    $php_version    Override for tests; '' = current PHP.
	 * @return array{code:string,targets:string[],current:string} code: '' (ok), 'no_ioncube' or 'php_version'.
	 */
	public static function check( array $files, ?bool $ioncube_loaded = null, string $php_version = '' ): array {
		$ioncube_loaded = null === $ioncube_loaded ? extension_loaded( 'ionCube Loader' ) : $ioncube_loaded;
		$current        = self::major_minor( '' !== $php_version ? $php_version : PHP_VERSION );
		$result         = array(
			'code'    => '',
			'targets' => array(),
			'current' => $current,
		);
		$encoded        = array();
		foreach ( $files as $file ) {
			$targets = is_file( $file ) ? self::encoded_targets( $file ) : array();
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
	 * Translated message for a failed check ('' when OK).
	 *
	 * @param array{code:string,targets:string[],current:string} $result Result of check().
	 */
	public static function message( array $result ): string {
		if ( 'no_ioncube' === $result['code'] ) {
			return __( 'Micro Sync Pro needs the ionCube Loader PHP extension to verify its license. Ask your host to enable ionCube Loader for your PHP version. The plugin is inactive until then.', 'micro-sync-pro' );
		}
		if ( 'php_version' === $result['code'] ) {
			return sprintf(
				/* translators: 1: supported PHP versions, e.g. "7.4, 8.1, 8.2", 2: current PHP version. */
				__( 'The protected files of Micro Sync Pro run only on PHP %1$s, but this site uses PHP %2$s. Change the PHP version of the site (for example in cPanel → Select PHP Version) to one of the supported versions. The plugin is inactive until then.', 'micro-sync-pro' ),
				implode( ', ', $result['targets'] ),
				$result['current']
			);
		}
		return '';
	}

	/**
	 * PHP versions an ionCube-encoded file targets, read from its header
	 * (e.g. "<?php //ICB0 74:0 81:98f0 82:12595" gives array( "7.4", "8.1", "8.2" )).
	 * Empty when the file is not encoded or the header is not recognised.
	 *
	 * @param string $file Path.
	 * @return string[]
	 */
	public static function encoded_targets( string $file ): array {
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
	 * "8.2.27" gives "8.2".
	 *
	 * @param string $version Version.
	 */
	private static function major_minor( string $version ): string {
		$parts = explode( '.', $version );
		return (int) ( $parts[0] ?? 0 ) . '.' . (int) ( $parts[1] ?? 0 );
	}
}
