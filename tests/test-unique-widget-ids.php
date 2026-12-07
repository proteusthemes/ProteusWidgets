<?php

class UniqueWidgetIdsTest extends WP_UnitTestCase {

	function set_up() {
		parent::set_up();
		new ProteusWidgets();
	}

	function save( $layout ) {
		return apply_filters( 'siteorigin_panels_data_pre_save', $layout, null, 0 );
	}

	function widget( $class, $widget_id, $fields, $index = 0 ) {
		$panels_info = array( 'class' => $class, 'raw' => false, 'grid' => 0, 'cell' => 0, 'id' => $index );
		if ( null !== $widget_id ) {
			$panels_info['widget_id'] = $widget_id;
		}
		$panels_info['style'] = array( 'background_display' => 'tile' );

		return array_merge( $fields, array( 'panels_info' => $panels_info ) );
	}

	function layout( $widgets ) {
		return array(
			'widgets'    => $widgets,
			'grids'      => array( array( 'cells' => count( $widgets ), 'style' => array() ) ),
			'grid_cells' => array( array( 'grid' => 0, 'index' => 0, 'weight' => 1, 'style' => array() ) ),
		);
	}

	function widget_id( $widget ) {
		return $widget['panels_info']['widget_id'];
	}

	function test_widgets_sharing_an_id_get_their_own_and_keep_everything_else() {
		$shared = '5d8b2c1e-1f4a-4c3b-9e7d-0a6f2b9c8e14';
		$layout = $this->layout( array(
			$this->widget( 'PW_Icon_Box', $shared, array( 'title' => 'Round-the-Clock Emergency Plumbing Across the Greater Metro Area', 'text' => 'We answer at 3 a.m.', 'icon' => 'fa-wrench' ), 0 ),
			$this->widget( 'PW_Icon_Box', $shared, array( 'title' => 'Fixed Prices', 'text' => '', 'icon' => 'fa-tag' ), 1 ),
			$this->widget( 'WP_Widget_Text', $shared, array( 'title' => 'Why us?', 'text' => '<p>Licensed, insured and <strong>local</strong> since 1987.</p>', 'filter' => true ), 2 ),
		) );

		$saved = $this->save( $layout );
		$ids   = array_map( array( $this, 'widget_id' ), $saved['widgets'] );

		$this->assertSame( $shared, $ids[0] );
		$this->assertNotEmpty( $ids[1] );
		$this->assertNotEmpty( $ids[2] );
		$this->assertCount( 3, array_unique( $ids ) );

		$saved['widgets'][1]['panels_info']['widget_id'] = $shared;
		$saved['widgets'][2]['panels_info']['widget_id'] = $shared;
		$this->assertSame( $layout, $saved );
	}

	function test_widgets_without_an_id_get_one() {
		$layout = $this->layout( array(
			$this->widget( 'SiteOrigin_Widget_Editor_Widget', '', array( 'title' => 'Opening Hours for the Riverside Showroom and Workshop', 'text' => 'Mon–Fri 8–6' ), 0 ),
			$this->widget( 'PW_Skype', null, array( 'title' => 'Call us', 'skype_username' => 'matavispas.support' ), 1 ),
		) );

		$saved = $this->save( $layout );

		$this->assertNotEmpty( $this->widget_id( $saved['widgets'][0] ) );
		$this->assertNotEmpty( $this->widget_id( $saved['widgets'][1] ) );
		$this->assertNotSame( $this->widget_id( $saved['widgets'][0] ), $this->widget_id( $saved['widgets'][1] ) );
	}

	function test_widgets_in_nested_layouts_that_repeat_an_outer_id_get_their_own() {
		$shared = 'b71e0c94-3a2d-4f6e-8c15-d24a9e7f3b60';
		$layout = $this->layout( array(
			$this->widget( 'PW_Featured_Page', $shared, array( 'page_id' => 42, 'layout' => 'block', 'read_more_text' => 'Read more about our seasonal maintenance plans' ), 0 ),
			$this->widget( 'SiteOrigin_Panels_Widgets_Layout', 'f3c9a2e1-6b4d-4e8a-a1f7-5c0d93b2e468', array(
				'panels_data' => $this->layout( array(
					$this->widget( 'PW_Icon_Box', $shared, array( 'title' => 'Same-day service', 'text' => 'Book before noon.', 'icon' => 'fa-clock-o' ) ),
				) ),
				'builder_id'  => '6578a1b2c3d4e',
			), 1 ),
			$this->widget( 'PT_Tabs', '0e4f7a2b-9c1d-4b3e-b8a6-71f2d5c0e9a3', array(
				'items' => array(
					array(
						'title'           => 'Residential',
						'builder_content' => $this->layout( array(
							$this->widget( 'WP_Widget_Text', $shared, array( 'title' => 'Homes and apartments of every size, from studio flats to farmhouses', 'text' => 'Ask about our family plan.' ) ),
						) ),
					),
				),
			), 2 ),
		) );

		$saved      = $this->save( $layout );
		$layout_ids = array(
			$this->widget_id( $saved['widgets'][0] ),
			$this->widget_id( $saved['widgets'][1]['panels_data']['widgets'][0] ),
			$this->widget_id( $saved['widgets'][2]['items'][0]['builder_content']['widgets'][0] ),
		);

		$this->assertSame( $shared, $layout_ids[0] );
		$this->assertNotEmpty( $layout_ids[1] );
		$this->assertNotEmpty( $layout_ids[2] );
		$this->assertCount( 3, array_unique( $layout_ids ) );
		$this->assertSame( 'Same-day service', $saved['widgets'][1]['panels_data']['widgets'][0]['title'] );
	}

	function test_a_layout_with_unique_ids_is_unchanged() {
		$layout = $this->layout( array(
			$this->widget( 'PW_Testimonials', '2c6e9f1a-7d3b-4a5c-9e2f-8b1d0a4c7e35', array( 'title' => 'What Our Customers Across Three Counties Say', 'autocycle' => 'yes', 'interval' => 5000 ), 0 ),
			$this->widget( 'SiteOrigin_Panels_Widgets_Layout', '9a4d1e7c-2f6b-4c8e-a3d5-0b7e6f2c1a98', array(
				'panels_data' => $this->layout( array(
					$this->widget( 'PW_Icon_Box', '4e7b2d9f-1c5a-4f3e-8d6b-a2c0e9f1b734', array( 'title' => 'Eco', 'text' => 'Low-tox treatments.', 'icon' => 'fa-leaf' ) ),
				) ),
			), 1 ),
		) );

		$this->assertSame( $layout, $this->save( $layout ) );
	}
}
