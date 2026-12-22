<?php
/**
 * Add to Cart Button Labels for WooCommerce - All Products Class
 *
 * @version 3.0.0
 * @since   2.0.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Add_To_Cart_Button_Labels\Sections
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_ATCBL_All_Products' ) ) :

	/**
	 * Alg_WC_ATCBL_All_Products class.
	 *
	 * @version 3.0.0
	 * @since   2.0.0
	 */
	class Alg_WC_ATCBL_All_Products extends Alg_WC_ATCBL_Handler {

		/**
		 * Constructor.
		 *
		 * @version 3.0.0
		 * @since   2.0.0
		 */
		public function __construct() {
			$this->id    = 'all_products';
			$this->title = __( 'All products', 'add-to-cart-button-labels-for-woocommerce' );
			$this->desc  = __( 'One label for every product in the shop.', 'add-to-cart-button-labels-for-woocommerce' );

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
			$label = get_option( 'alg_wc_add_to_cart_button_labels_all_products_' . $single_or_archive, '' );
			return ( '' !== (string) $label ? $label : $text );
		}
	}

endif;

return new Alg_WC_ATCBL_All_Products();
