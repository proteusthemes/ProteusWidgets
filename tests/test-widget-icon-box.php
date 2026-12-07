<?php

class WidgetIconBoxTest extends WP_UnitTestCase {

	function render_icon_box() {
		ob_start();
		( new PW_Icon_Box() )->widget( array( 'before_widget' => '', 'after_widget' => '' ), array( 'title' => 'Free Delivery', 'text' => 'On every order', 'icon' => 'fa-truck' ) );
		return ob_get_clean();
	}

	function test_wpml_translates_the_title_and_keeps_its_html() {
		$translate = function ( $title, $domain, $name ) {
			return 'Widgets' === $domain && 'widget title - ' . md5( 'Free Delivery' ) === $name ? '<strong>Envío gratis</strong>' : $title;
		};
		$this->assertStringContainsString( '>Free Delivery</h4>', $this->render_icon_box() );
		add_filter( 'wpml_translate_single_string', $translate, 10, 3 );
		try {
			$this->assertStringContainsString( '<strong>Envío gratis</strong>', $this->render_icon_box() );
		}
		finally {
			remove_filter( 'wpml_translate_single_string', $translate, 10 );
		}
	}
}
