<?php
/*
 * Here are stored all ProteusWidgets helper functions.
 */

if ( ! class_exists( 'PW_Functions' ) ) {
	class PW_Functions {

		const CACHE_GROUP = 'proteuswidgets';

		/**
		 * Filter the array to return only the social icons links / values
		 * @return array The array of the social icons and links, or empty array when there is no options in the DB
		 */
		public static function get_social_icons_links ( $all_options = array(), $starts_with = 'pw-' ) {
			if ( ! is_array( $all_options ) ) {
				return array();
			}

			$out = array();

			foreach ( $all_options as $key => $value ) {
				if ( self::starts_with( $key, $starts_with ) && ! empty( $value ) ) {
					$out[ $key ] = $value;
				}
			}

			return $out;
		}


		// Helper functions for the get_social_icons_links function
		private static function starts_with( $str, $needle ) {
			return 0 !== strlen( $str ) && 0 === strpos( $str, $needle );
		}

		/**
		 * Get the post excerpt. If post_excerpt data is defined use that, otherwise
		 * trim down the content to the proper size.
		 *
		 * @param string $post_excerpt
		 * @param string $post_content
		 *
		 */
		public static function get_post_excerpt( $post_excerpt, $post_content ) {
			if ( ! empty( $post_excerpt ) ) {
				return $post_excerpt;
			}

			$text = strip_shortcodes( $post_content );
			$text = strip_tags( $text );
			$text = str_replace( ']]>', ']]&gt;', $text );
			$excerpt_length = apply_filters( 'excerpt_length', 55 );
			$excerpt_more = apply_filters( 'excerpt_more', ' ' . '[&hellip;]' );
			$text = wp_trim_words( $text, $excerpt_length, $excerpt_more );

			return $text;
		}

		/**
		 * Fetch recent posts data from DB (cache it on first widget instance) and then
		 * fetch the data from cache for all other widget instances.
		 *
		 * @param string $cache_name
		 * @param int $number_of_posts
		 */
		public static function get_cached_data( $cache_name, $number_of_posts, $author = '', $category = '' ) {
			// Get/set cache data just once for multiple widgets
			$cache_key         = $cache_name . ':' . get_locale();
			$salt              = wp_cache_get_last_changed( 'posts' );
			$cached            = wp_cache_get( $cache_key, self::CACHE_GROUP );
			$recent_posts_data = is_array( $cached ) && isset( $cached['salt'], $cached['data'] ) && $cached['salt'] === $salt ? $cached['data'] : false;
			if ( false === $recent_posts_data ) {
				$recent_posts_original_args = array(
					'numberposts'         => $number_of_posts,
					'orderby'             => 'post_date',
					'order'               => 'DESC',
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'author'              => $author,
					'category'            => $category,
				);

				// Check if WPML plugin is active and set the suppress_filter parameter to false,
				// this solves the issue of multiple translations of the same blog post appear on single language page.
				if ( self::is_wpml_plugin_activated() ) {
					$recent_posts_original_args['suppress_filters'] = false;
				}

				$recent_posts_original = wp_get_recent_posts( $recent_posts_original_args );

				// Prepare the data that we need for display.
				$recent_posts_data = array();
				$date_format       = apply_filters( 'pw/widget_latest_news_short_date_format', 'M j' );
				$split_format      = explode( ' ', $date_format );
				foreach ( $recent_posts_original as $key => $post ) {
					$recent_posts_data[ $key ]['id']             = $post['ID'];
					$recent_posts_data[ $key ]['date']           = get_the_date( $date_format, $post['ID'] );
					$recent_posts_data[ $key ]['day']            = get_the_date( $split_format[1], $post['ID'] );
					$recent_posts_data[ $key ]['month']          = get_the_date( $split_format[0], $post['ID'] );
					$recent_posts_data[ $key ]['full_date']      = get_the_date( get_option( 'date_format' ), $post['ID'] );
					$recent_posts_data[ $key ]['full_date_time'] = get_the_date( 'c', $post['ID'] );
					$attachment_image_id                         = get_post_thumbnail_id( $post['ID'] );
					$attachment_image_data                       = wp_get_attachment_image_src( $attachment_image_id, 'pw-latest-news' );

					// get featured image data if a featured image is set
					if ( ! empty( $attachment_image_data ) ) {
						$recent_posts_data[ $key ]['image_url']    = $attachment_image_data[0];
						$recent_posts_data[ $key ]['image_width']  = $attachment_image_data[1];
						$recent_posts_data[ $key ]['image_height'] = $attachment_image_data[2];
						$recent_posts_data[ $key ]['srcset']       = self::get_attachment_image_srcs( $attachment_image_id, array( 'pw-latest-news', 'full' ) );
					}

					$recent_posts_data[ $key ]['link']         = get_permalink( $post['ID'] );
					$recent_posts_data[ $key ]['title']        = $post['post_title'];
					$recent_posts_data[ $key ]['author']       = get_the_author_meta( 'display_name', $post['post_author'] );
					$recent_posts_data[ $key ]['excerpt']      = '' === $post['post_password'] ? self::get_post_excerpt( $post['post_excerpt'], $post['post_content'] ) : __( 'There is no excerpt because this is a protected post.' );
				}

				wp_cache_set( $cache_key, array( 'salt' => $salt, 'data' => $recent_posts_data ), self::CACHE_GROUP, HOUR_IN_SECONDS );
			}

			return $recent_posts_data;
		}

		/**
		 * URL of the page that lists the blog posts, or an empty string when the site has none.
		 */
		public static function get_posts_index_url() {
			if ( 'page' !== get_option( 'show_on_front' ) ) {
				return home_url( '/' );
			}

			$posts_page = (int) get_option( 'page_for_posts' );

			return $posts_page ? (string) get_permalink( $posts_page ) : '';
		}

		/**
		 * Bound an integer between two numbers
		 *
		 * @param int $input
		 * @param int $min
		 * @param int $max
		 */
		public static function bound( $input, $min, $max ) {
			return min( max( $input, $min ), $max );
		}

		/**
		 * Prepare the srcset attribute value.
		 * @param  int $img_id ID of the image
		 * @param  array $sizes array of the image sizes. Example: $sizes = array( 'thumbnail', 'full' );
		 * @uses http://codex.wordpress.org/Function_Reference/wp_get_attachment_image_src
		 * @return string
		 */
		public static function get_attachment_image_srcs( $img_id, $sizes ) {
			$srcset = array();

			foreach ( $sizes as $size ) {
				$img = wp_get_attachment_image_src( $img_id, $size );
				if ( ! is_array( $img ) || ! isset( $img[0], $img[1] ) ) {
					continue;
				}

				$srcset[] = sprintf( '%s %sw', $img[0], $img[1] ); //
			}

			return implode( ', ' , $srcset );
		}

		/**
		 * Returns string of zeros
		 *
		 * @param int $length, the length of the string
		 */
		public static function leading_zeros( $length ) {
			$s = '';
			while ( strlen( $s ) < $length ){
				$s = '0' . $s;
			}
			return $s;
		}

		/**
		 * Checks if the WPML plugin is activated.
		 *
		 * Note: Used WPML_Config class, because it was the best I could find in the plugin (with a quick search).
		 */
		public static function is_wpml_plugin_activated() {
			return class_exists( 'WPML_Config' );
		}

		/**
		 * Get the correct Font Awesome 5 class string.
		 *
		 * @param string $class_string The string to filter through.
		 *
		 * @return string
		 */
		public static function get_full_fa_class( $class_string ) {
			$allowed_prefix = [ 'fas', 'far', 'fab' ];
			$class_words    = explode( ' ', $class_string );

			// Remove 'fa' class from the string ('fa' is no longer used in FAv5).
			if ( in_array( 'fa', $class_words, true ) ) {
				$class_words  = array_diff( $class_words, [ 'fa' ] );
				$class_string = implode( ' ', $class_words );
			}

			if ( 0 < count( array_intersect( $allowed_prefix, $class_words ) ) ) {
				return $class_string;
			}

			return 'fas ' . $class_string;
		}

		public static function get_social_network_name( $icon_class, $link ) {
			$name = '';

			foreach ( preg_split( '/\s+/', (string) $icon_class, -1, PREG_SPLIT_NO_EMPTY ) as $class_name ) {
				if ( 0 === strpos( $class_name, 'fa-' ) && ! preg_match( '/^fa-(xs|sm|lg|([1-9]|10)x|fw|spin|pulse|border|inverse|li|ul|pull-(left|right|start|end)|rotate-(90|180|270|by)|flip-(horizontal|vertical|both)|stack(-[12]x)?|solid|regular|brands|light|thin|duotone|sharp)$/', $class_name ) ) {
					$name = substr( $class_name, 3 );
				}
			}

			$name = ucwords( str_replace( '-', ' ', preg_replace( '/-(square|official|circle|alt|f|o)$/', '', $name ) ) );

			if ( '' === trim( $name ) ) {
				$name = (string) wp_parse_url( (string) $link, PHP_URL_HOST );
			}

			return $name;
		}
	}
}
