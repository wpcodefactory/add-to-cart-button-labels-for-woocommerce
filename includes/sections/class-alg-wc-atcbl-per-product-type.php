<?php
/**
 * Add to Cart Button Labels for WooCommerce - Per Product Type Class
 *
 * @version 3.0.0
 * @since   2.0.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Add_To_Cart_Button_Labels\Sections
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_ATCBL_Per_Product_Type' ) ) :

	/**
	 * Alg_WC_ATCBL_Per_Product_Type class.
	 *
	 * @version 3.0.0
	 * @since   2.0.0
	 */
	class Alg_WC_ATCBL_Per_Product_Type extends Alg_WC_ATCBL_Handler {

		/**
		 * Default values.
		 *
		 * @var array
		 */
		public $default_values;

		/**
		 * Types added in 3.0.0. An empty label falls back to the "Other products" label, as in 2.x.
		 *
		 * @var array
		 */
		public $extra_types = array( 'booking', 'subscription', 'variable-subscription', 'bundle', 'composite' );

		/**
		 * Constructor.
		 *
		 * @version 3.0.0
		 * @since   2.0.0
		 */
		public function __construct() {
			$this->id    = 'per_product_type';
			$this->title = __( 'Product types', 'add-to-cart-button-labels-for-woocommerce' );
			$this->desc  = __( 'Labels by product type, and for products on sale, free, without a price, out of stock or already in the cart.', 'add-to-cart-button-labels-for-woocommerce' );

			parent::__construct();
		}

		/**
		 * Button text.
		 *
		 * Checked in this order: already in cart, out of stock, on backorder, empty price, free, on sale, any.
		 *
		 * @version 3.0.0
		 * @since   2.0.0
		 *
		 * @param string          $text               The current button text.
		 * @param string          $single_or_archives `single` or `archives`.
		 * @param null|WC_Product $product            The product.
		 *
		 * @return string
		 */
		public function button_text( $text, $single_or_archives, $product = null ) {
			if ( ! $product ) {
				return $text;
			}

			$product_type = $this->get_type_key( $product );

			// Already in cart.
			$label = $this->get_custom_label_value( $single_or_archives, $product_type, '_in_cart' );
			if ( '' !== (string) $label && $this->is_in_cart( $product ) ) {
				return $label;
			}

			// Out of stock, on backorder (3.0.0).
			$label = $this->get_custom_label_value( $single_or_archives, $product_type, '_out_of_stock' );
			if ( '' !== (string) $label && 'outofstock' === $product->get_stock_status() ) {
				return $label;
			}
			$label = $this->get_custom_label_value( $single_or_archives, $product_type, '_backorder' );
			if ( '' !== (string) $label && 'onbackorder' === $product->get_stock_status() ) {
				return $label;
			}

			// Empty price.
			$label = $this->get_custom_label_value( $single_or_archives, $product_type, '_no_price' );
			if ( '' !== (string) $label && '' === $product->get_price() ) {
				return $label;
			}

			// Zero price.
			$label = $this->get_custom_label_value( $single_or_archives, $product_type, '_zero_price' );
			$price = (string) $product->get_price();
			if ( '' !== (string) $label && '' !== $price && is_numeric( $price ) && 0.0 === (float) $price ) { // "0", "0.00" and "0.0" are all free.
				return $label;
			}

			// On sale.
			$label = $this->get_custom_label_value( $single_or_archives, $product_type, '_on_sale' );
			if ( '' !== (string) $label && $product->is_on_sale() ) {
				return $label;
			}

			// Normal price.
			$label = $this->get_custom_label_value( $single_or_archives, $product_type, '' );
			return ( '' !== (string) $label ? $label : $text );
		}

		/**
		 * Whether this product (or its parent) is in the cart.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param WC_Product $product The product.
		 *
		 * @return bool
		 */
		public function is_in_cart( $product ) {
			$main = alg_wc_atcbl();
			if ( null !== $main->preview_in_cart ) {
				return (bool) $main->preview_in_cart;
			}
			if ( ! function_exists( 'WC' ) || ! isset( WC()->cart ) ) {
				return false;
			}
			$id = $this->get_product_or_variation_parent_id( $product );
			foreach ( WC()->cart->get_cart() as $values ) {
				if ( isset( $values['data'] ) && $values['data'] instanceof WC_Product && $id === (int) $this->get_product_or_variation_parent_id( $values['data'] ) ) {
					return true;
				}
			}
			return false;
		}

		/**
		 * Option key part for a product: simple, variable, external, grouped, one of the 3.0.0 types, or other.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param WC_Product $product The product.
		 *
		 * @return string
		 */
		public function get_type_key( $product ) {
			$type = $product->get_type();
			if ( in_array( $type, array( 'external', 'grouped', 'simple', 'variable' ), true ) ) {
				return $type;
			}
			return ( in_array( $type, $this->extra_types, true ) ? $type : 'other' );
		}

		/**
		 * Get custom label value. The 3.0.0 types fall back to "Other products".
		 *
		 * @version 3.0.0
		 * @since   2.0.0
		 *
		 * @param string $single_or_archives `single` or `archives`.
		 * @param string $product_type       Type key.
		 * @param string $condition          '', '_on_sale', '_zero_price', '_no_price', '_in_cart', '_out_of_stock', '_backorder'.
		 *
		 * @return string
		 */
		public function get_custom_label_value( $single_or_archives, $product_type, $condition ) {
			$value = get_option( self::option_key( $single_or_archives, $product_type, $condition ), '' );
			if ( '' === (string) $value && in_array( $product_type, $this->extra_types, true ) ) {
				$value = get_option( self::option_key( $single_or_archives, 'other', $condition ), '' );
			}
			return $value;
		}

		/**
		 * Option key of one label.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $view      `single` or `archives`.
		 * @param string $type      Type key.
		 * @param string $condition Condition suffix.
		 *
		 * @return string
		 */
		public static function option_key( $view, $type, $condition ) {
			return 'alg_wc_add_to_cart_p_prod_type_on_' . $view . $condition . '_' . $type;
		}

		/**
		 * Product types shown on the settings screen.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return array
		 */
		public function types() {
			$types = array(
				'simple'   => __( 'Simple products', 'add-to-cart-button-labels-for-woocommerce' ),
				'variable' => __( 'Variable products', 'add-to-cart-button-labels-for-woocommerce' ),
				'external' => __( 'External and affiliate products', 'add-to-cart-button-labels-for-woocommerce' ),
				'grouped'  => __( 'Grouped products', 'add-to-cart-button-labels-for-woocommerce' ),
			);
			$extra = array(
				'booking'               => __( 'Bookable products', 'add-to-cart-button-labels-for-woocommerce' ),
				'subscription'          => __( 'Subscriptions', 'add-to-cart-button-labels-for-woocommerce' ),
				'variable-subscription' => __( 'Variable subscriptions', 'add-to-cart-button-labels-for-woocommerce' ),
				'bundle'                => __( 'Product bundles', 'add-to-cart-button-labels-for-woocommerce' ),
				'composite'             => __( 'Composite products', 'add-to-cart-button-labels-for-woocommerce' ),
			);
			$types_in_store = function_exists( 'wc_get_product_types' ) ? array_keys( wc_get_product_types() ) : array();
			foreach ( $extra as $key => $title ) {
				if ( in_array( $key, $types_in_store, true ) ) {
					$types[ $key ] = $title;
				}
			}
			$types['other'] = __( 'Other products', 'add-to-cart-button-labels-for-woocommerce' );
			return $types;
		}

		/**
		 * Conditions shown on the settings screen, in the order they are checked.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return array
		 */
		public function conditions() {
			return array(
				''              => __( 'Any', 'add-to-cart-button-labels-for-woocommerce' ),
				'_on_sale'      => __( 'On sale', 'add-to-cart-button-labels-for-woocommerce' ),
				'_zero_price'   => __( 'Free (price 0)', 'add-to-cart-button-labels-for-woocommerce' ),
				'_no_price'     => __( 'No price', 'add-to-cart-button-labels-for-woocommerce' ),
				'_out_of_stock' => __( 'Out of stock', 'add-to-cart-button-labels-for-woocommerce' ),
				'_backorder'    => __( 'On backorder', 'add-to-cart-button-labels-for-woocommerce' ),
				'_in_cart'      => __( 'Already in the cart', 'add-to-cart-button-labels-for-woocommerce' ),
			);
		}

		/**
		 * Which conditions exist for a type and page (as in 2.x, plus the 3.0.0 stock conditions everywhere they apply).
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $type      Type key.
		 * @param string $condition Condition suffix.
		 * @param string $view      `single` or `archives`.
		 *
		 * @return bool
		 */
		public function has_field( $type, $condition, $view ) {
			if ( 'grouped' === $type ) {
				return ( '' === $condition );
			}
			if ( '_no_price' === $condition ) {
				return ( 'archives' === $view || 'external' === $type );
			}
			if ( '_in_cart' === $condition ) {
				return ( 'external' !== $type );
			}
			if ( in_array( $condition, array( '_out_of_stock', '_backorder' ), true ) ) {
				return ( 'external' !== $type );
			}
			return true;
		}

		/**
		 * WooCommerce's own words, shown as placeholders.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $type Type key.
		 * @param string $view `single` or `archives`.
		 *
		 * @return string
		 */
		public function placeholder( $type, $view ) {
			$map = array(
				'variable' => array( __( 'Add to cart', 'add-to-cart-button-labels-for-woocommerce' ), __( 'Select options', 'add-to-cart-button-labels-for-woocommerce' ) ),
				'external' => array( __( 'Buy product', 'add-to-cart-button-labels-for-woocommerce' ), __( 'Buy product', 'add-to-cart-button-labels-for-woocommerce' ) ),
				'grouped'  => array( __( 'Add to cart', 'add-to-cart-button-labels-for-woocommerce' ), __( 'View products', 'add-to-cart-button-labels-for-woocommerce' ) ),
			);
			$pair = $map[ $type ] ?? array( __( 'Add to cart', 'add-to-cart-button-labels-for-woocommerce' ), __( 'Add to cart', 'add-to-cart-button-labels-for-woocommerce' ) );
			return ( 'single' === $view ? $pair[0] : $pair[1] );
		}
	}

endif;

return new Alg_WC_ATCBL_Per_Product_Type();
