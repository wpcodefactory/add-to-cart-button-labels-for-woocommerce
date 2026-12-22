<?php
/**
 * Add to Cart Button Labels for WooCommerce - Per Category Class
 *
 * @version 3.0.0
 * @since   2.0.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Add_To_Cart_Button_Labels\Sections
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_ATCBL_Per_Category' ) ) :

	/**
	 * Alg_WC_ATCBL_Per_Category class.
	 *
	 * @version 3.0.0
	 * @since   2.0.0
	 */
	class Alg_WC_ATCBL_Per_Category extends Alg_WC_ATCBL_Handler {

		/**
		 * Constructor.
		 *
		 * @version 3.0.0
		 * @since   2.0.0
		 */
		public function __construct() {
			$this->id    = 'per_category';
			$this->title = __( 'Categories', 'add-to-cart-button-labels-for-woocommerce' );
			$this->desc  = __( 'A label for every product in the chosen categories.', 'add-to-cart-button-labels-for-woocommerce' );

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
			return max( 1, (int) get_option( 'alg_wc_add_to_cart_button_labels_per_category_total_number', 1 ) );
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
			$product_cats = $this->get_term_ids( $product, 'product_cat' );
			if ( empty( $product_cats ) ) {
				return $text;
			}
			return $this->first_group_label(
				$text,
				$this->total(),
				function ( $i ) {
					return ( 'yes' === get_option( 'alg_wc_add_to_cart_per_category_enabled_group_' . $i, 'yes' ) );
				},
				function ( $i ) use ( $product_cats ) {
					$cats = get_option( 'alg_wc_add_to_cart_per_category_ids_group_' . $i, array() );
					return ( ! empty( $cats ) && $this->do_array_intersect( $product_cats, $cats ) );
				},
				function ( $i ) use ( $single_or_archive ) {
					return get_option( 'alg_wc_add_to_cart_per_category_text_' . $single_or_archive . '_group_' . $i, '' );
				}
			);
		}
	}

endif;

return new Alg_WC_ATCBL_Per_Category();
