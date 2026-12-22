<?php
/**
 * Add to Cart Button Labels for WooCommerce - Customers Class
 *
 * @version 3.0.0
 * @since   2.0.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Add_To_Cart_Button_Labels\Sections
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_ATCBL_Per_User' ) ) :

	/**
	 * Alg_WC_ATCBL_Per_User class.
	 *
	 * @version 3.0.0
	 * @since   2.0.0
	 */
	class Alg_WC_ATCBL_Per_User extends Alg_WC_ATCBL_Handler {

		/**
		 * Constructor.
		 *
		 * @version 3.0.0
		 * @since   2.0.0
		 */
		public function __construct() {
			$this->id    = 'per_user';
			$this->title = __( 'Customers', 'add-to-cart-button-labels-for-woocommerce' );
			$this->desc  = __( 'A label for chosen customers, or for visitors who are not logged in.', 'add-to-cart-button-labels-for-woocommerce' );

			parent::__construct();
		}

		/**
		 * Number of groups.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return int
		 */
		public function total() {
			return max( 1, (int) get_option( 'alg_wc_atcbl_per_user_total_number', 1 ) );
		}

		/**
		 * Button text. A matching group with an empty label for this page is skipped (2.x blanked the button).
		 *
		 * @version 3.0.0
		 * @since   2.0.0
		 *
		 * @param string          $text              The current button text.
		 * @param string          $single_or_archive `single` or `archive`.
		 * @param null|WC_Product $product           The product.
		 *
		 * @return string
		 */
		public function button_text( $text, $single_or_archive, $product = null ) {
			$visitor = alg_wc_atcbl()->visitor();
			$mine    = ( $visitor['id'] ? array( (string) $visitor['id'] ) : array( 'guest', '0' ) );
			$enabled = (array) get_option( 'alg_wc_atcbl_per_user_group_enabled', array() );
			$ids     = (array) get_option( 'alg_wc_atcbl_per_user_group_users', array() );
			$labels  = (array) get_option( 'alg_wc_atcbl_per_user_group_label_' . $single_or_archive, array() );

			return $this->first_group_label(
				$text,
				$this->total(),
				function ( $i ) use ( $enabled ) {
					return ( ! isset( $enabled[ $i ] ) || 'yes' === $enabled[ $i ] );
				},
				function ( $i ) use ( $ids, $mine ) {
					return ( ! empty( $ids[ $i ] ) && $this->do_array_intersect( $mine, array_map( 'strval', (array) $ids[ $i ] ) ) );
				},
				function ( $i ) use ( $labels ) {
					return ( $labels[ $i ] ?? '' );
				}
			);
		}
	}

endif;

return new Alg_WC_ATCBL_Per_User();
