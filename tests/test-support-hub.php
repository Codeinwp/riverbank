<?php
/**
 * Support Hub metadata test.
 *
 * @package riverbank
 */

class Test_Support_Hub extends WP_UnitTestCase {
	/**
	 * The Support Hub opt-in wires riverbank_support_hub_metadata and returns a
	 * complete payload: is_pro and the Help-form links.
	 */
	public function test_support_hub_metadata_is_registered_and_complete() {
		new \Riverbank\Admin(); // Registers the filter in its constructor.

		$meta = apply_filters( 'riverbank_support_hub_metadata', array() );

		$this->assertIsArray( $meta );
		$this->assertFalse( $meta['is_pro'], 'Riverbank is a free theme with no Pro tier.' );
		$this->assertSame(
			array(
				'https://docs.themeisle.com/fse-themes/riverbank-fse-theme',
				'https://wordpress.org/support/theme/riverbank/',
			),
			array_column( $meta['links'], 'url' )
		);

		foreach ( $meta['links'] as $link ) {
			$this->assertNotEmpty( $link['icon'] );
			$this->assertNotEmpty( $link['text'] );
		}
	}
}
