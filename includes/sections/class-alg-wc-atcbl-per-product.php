<?php
/**
 * Add to Cart Button Labels for WooCommerce - Per Product Class
 *
 * @version 3.0.0
 * @since   2.0.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Add_To_Cart_Button_Labels\Sections
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_ATCBL_Per_Product' ) ) :

	/**
	 * Alg_WC_ATCBL_Per_Product class.
	 *
	 * @version 3.0.0
	 * @since   2.0.0
	 */
	class Alg_WC_ATCBL_Per_Product extends Alg_WC_ATCBL_Handler {

		/**
		 * Constructor.
		 *
		 * @version 3.0.0
		 * @since   2.0.0
		 */
		public function __construct() {
			$this->id    = 'per_product';
			$this->title = __( 'Products', 'add-to-cart-button-labels-for-woocommerce' );
			$this->desc  = __( 'A label for one product, set on its edit screen or in Quick Edit.', 'add-to-cart-button-labels-for-woocommerce' );

			parent::__construct();
		}

		/**
		 * Button text.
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
			if ( ! $product ) {
				return $text;
			}
			$label = get_post_meta(
				$this->get_product_or_variation_parent_id( $product ),
				'_alg_wc_add_to_cart_button_labels_' . $single_or_archive,
				true
			);
			return ( '' !== (string) $label ? $label : $text );
		}
	}

endif;

return new Alg_WC_ATCBL_Per_Product();
