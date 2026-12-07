<?php

class WidgetTestimonialsTest extends WP_UnitTestCase {

	function render_testimonials() {
		$print_title_with_html = function ( $fields ) {
			$fields['title_filter'] = false;
			return $fields;
		};
		add_filter( 'pw/testimonial_widget', $print_title_with_html );
		try {
			$widget = new PW_Testimonials();
		}
		finally {
			remove_filter( 'pw/testimonial_widget', $print_title_with_html );
		}

		ob_start();
		$widget->widget(
			array( 'before_widget' => '', 'after_widget' => '', 'before_title' => '<h3 class="widget-title">', 'after_title' => '</h3>', 'widget_id' => 'testimonials-2' ),
			array(
				'title'        => 'What Our Members <span class="light">Say About Training Here</span>',
				'testimonials' => array(
					array( 'id' => 1, 'quote' => 'Lost twelve kilos in a season and gained a whole crew of friends.', 'author' => 'Alex Ironvale', 'rating' => 5 ),
					array( 'id' => 2, 'quote' => 'Great coaches.', 'author' => 'Sam Lee', 'rating' => 4 ),
				),
			)
		);
		return ob_get_clean();
	}

	function test_wpml_translates_the_unfiltered_title_and_keeps_its_html() {
		$original  = 'What Our Members <span class="light">Say About Training Here</span>';
		$translate = function ( $title, $domain, $name ) use ( $original ) {
			return 'Widgets' === $domain && 'widget title - ' . md5( $original ) === $name ? 'Lo que dicen <span class="light">nuestros socios</span>' : $title;
		};
		$this->assertStringContainsString( '<h3 class="widget-title">' . $original . '</h3>', $this->render_testimonials() );
		add_filter( 'wpml_translate_single_string', $translate, 10, 3 );
		try {
			$this->assertStringContainsString( '<h3 class="widget-title">Lo que dicen <span class="light">nuestros socios</span></h3>', $this->render_testimonials() );
		}
		finally {
			remove_filter( 'wpml_translate_single_string', $translate, 10 );
		}
	}
}
