<?php
/**
 * Tests for the ionCube environment guard.
 *
 * @package MicroStudio\MicroSyncPro\Tests
 */

namespace MicroStudio\MicroSyncPro\Tests\Unit;

use MicroStudio\MicroSyncPro\LicenseEnvironment;
use MicroStudio\MicroSyncPro\Tests\TestCase;

/**
 * @covers \MicroStudio\MicroSyncPro\LicenseEnvironment
 */
class LicenseEnvironmentTest extends TestCase {

	private function license_file(): string {
		return dirname( __DIR__, 2 ) . '/RTL_License_4b8bfd99e03b418c.php';
	}

	public function test_reads_php_targets_from_the_real_license_file(): void {
		$this->assertSame( array( '7.4', '8.1', '8.2' ), LicenseEnvironment::encoded_targets( $this->license_file() ) );
	}

	public function test_plain_php_has_no_targets(): void {
		$this->assertSame( array(), LicenseEnvironment::encoded_targets( dirname( __DIR__, 2 ) . '/micro-sync-pro.php' ) );
		$this->assertSame( array(), LicenseEnvironment::encoded_targets( '/nonexistent.php' ) );
	}

	/**
	 * @dataProvider versions
	 */
	public function test_guard_for_each_php_version( string $php, bool $ioncube, string $expected ): void {
		$this->assertSame( $expected, LicenseEnvironment::check( array( $this->license_file() ), $ioncube, $php )['code'] );
	}

	public function versions(): array {
		return array(
			'7.4 ok'            => array( '7.4.33', true, '' ),
			'8.0 unsupported'   => array( '8.0.30', true, 'php_version' ),
			'8.1 ok'            => array( '8.1.31', true, '' ),
			'8.2 ok'            => array( '8.2.27', true, '' ),
			'8.3 unsupported'   => array( '8.3.6', true, 'php_version' ),
			'no ioncube'        => array( '8.2.27', false, 'no_ioncube' ),
		);
	}

	public function test_development_copy_without_encoded_files_is_never_blocked(): void {
		$this->assertSame( '', LicenseEnvironment::check( array( dirname( __DIR__, 2 ) . '/micro-sync-pro.php', '/missing.php' ), false, '8.3.6' )['code'] );
	}

	public function test_messages_name_the_versions(): void {
		$msg = LicenseEnvironment::message( LicenseEnvironment::check( array( $this->license_file() ), true, '8.3.6' ) );
		$this->assertStringContainsString( '7.4, 8.1, 8.2', $msg );
		$this->assertStringContainsString( '8.3', $msg );
		$this->assertStringContainsString( 'ionCube', LicenseEnvironment::message( array( 'code' => 'no_ioncube', 'targets' => array(), 'current' => '8.2' ) ) );
		$this->assertSame( '', LicenseEnvironment::message( array( 'code' => '', 'targets' => array(), 'current' => '8.2' ) ) );
	}

	public function test_plugin_stays_locked_until_unlocked_with_the_right_key(): void {
		$plugin = \MicroStudio\MicroSyncPro\Plugin::instance();
		$this->assertTrue( $plugin->is_licensed(), 'The suite unlocks the plugin in bootstrap.' );
		$fresh = ( new \ReflectionClass( $plugin ) )->newInstanceWithoutConstructor();
		$this->assertFalse( $fresh->is_licensed() );
		$fresh->unlock( 'wrong-key' );
		$this->assertFalse( $fresh->is_licensed(), 'A wrong key must not unlock the plugin.' );
		$fresh->unlock( \MicroStudio\MicroSyncPro\Plugin::UNLOCK_KEY );
		$this->assertTrue( $fresh->is_licensed() );
	}
}
