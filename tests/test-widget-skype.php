<?php

class WidgetSkypeTest extends WP_UnitTestCase {

	function render_skype( $username ) {
		ob_start();
		( new PW_Skype() )->widget( array( 'before_widget' => '', 'after_widget' => '' ), array( 'title' => 'Call', 'skype_username' => $username ) );
		return ob_get_clean();
	}

	function test_saving_keeps_call_links_and_drops_other_schemes() {
		foreach ( array( 'skype:echo123?call', 'tel:+1 (555) 123-4567', 'callto:echo123', '' ) as $username ) {
			$saved = ( new PW_Skype() )->update( array( 'title' => 'Call', 'skype_username' => $username ), array() );
			$this->assertSame( $username, $saved['skype_username'] );
		}
		$saved = ( new PW_Skype() )->update( array( 'title' => 'Call', 'skype_username' => 'javascript:alert(1)' ), array() );
		$this->assertSame( '', $saved['skype_username'] );
	}

	function test_rendering_keeps_call_links_and_drops_other_schemes() {
		$this->assertStringContainsString( 'href="skype:echo123?call"', $this->render_skype( 'skype:echo123?call' ) );
		$this->assertStringContainsString( 'fa-skype', $this->render_skype( 'skype:echo123?call' ) );
		$this->assertStringContainsString( 'href="tel:+15551234567"', $this->render_skype( 'tel:+15551234567' ) );
		$this->assertStringContainsString( 'href=""', $this->render_skype( 'javascript:alert(1)' ) );
	}

	function test_wpml_translates_the_title_and_keeps_its_html() {
		$translate = function ( $title, $domain, $name ) {
			return 'Widgets' === $domain && 'widget title - ' . md5( 'Call' ) === $name ? '<strong>Llamar</strong>' : $title;
		};
		$this->assertStringContainsString( '>Call</p>', $this->render_skype( 'skype:echo123?call' ) );
		add_filter( 'wpml_translate_single_string', $translate, 10, 3 );
		try {
			$this->assertStringContainsString( '<strong>Llamar</strong>', $this->render_skype( 'skype:echo123?call' ) );
		}
		finally {
			remove_filter( 'wpml_translate_single_string', $translate, 10 );
		}
	}
}
