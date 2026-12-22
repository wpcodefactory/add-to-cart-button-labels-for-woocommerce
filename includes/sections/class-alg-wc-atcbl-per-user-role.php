<?php
/**
 * Add to Cart Button Labels for WooCommerce - Roles Class
 *
 * @version 3.0.0
 * @since   2.0.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Add_To_Cart_Button_Labels\Sections
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_ATCBL_Per_User_Role' ) ) :

	/**
	 * Alg_WC_ATCBL_Per_User_Role class.
	 *
	 * @version 3.0.0
	 * @since   2.0.0
	 */
	class Alg_WC_ATCBL_Per_User_Role extends Alg_WC_ATCBL_Handler {

		/**
		 * Constructor.
		 *
		 * @version 3.0.0
		 * @since   2.0.0
		 */
		public function __construct() {
			$this->id    = 'per_user_role';
			$this->title = __( 'Roles', 'add-to-cart-button-labels-for-woocommerce' );
			$this->desc  = __( 'A label for visitors with the chosen roles, or for visitors who are not logged in.', 'add-to-cart-button-labels-for-woocommerce' );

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
			return max( 1, (int) get_option( 'alg_wc_atcbl_per_user_role_total_number', 1 ) );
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
			$mine = array_map( 'strval', alg_wc_atcbl()->visitor()['roles'] );
			$enabled = (array) get_option( 'alg_wc_atcbl_per_user_role_group_enabled', array() );
			$ids     = (array) get_option( 'alg_wc_atcbl_per_user_role_group_roles', array() );
			$labels  = (array) get_option( 'alg_wc_atcbl_per_user_role_group_label_' . $single_or_archive, array() );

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

return new Alg_WC_ATCBL_Per_User_Role();
