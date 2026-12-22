<?php
/**
 * Add to Cart Button Labels for WooCommerce - Handler Class
 *
 * Base class of every label type. Each label type hooks the two WooCommerce button text filters at PHP_INT_MAX
 * when it is on; the load order decides which type wins (the last one that changes the text).
 *
 * @version 3.0.0
 * @since   2.0.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Add_To_Cart_Button_Labels\Sections
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_ATCBL_Handler' ) ) :

	/**
	 * Alg_WC_ATCBL_Handler class.
	 *
	 * @version 3.0.0
	 * @since   2.0.0
	 */
	class Alg_WC_ATCBL_Handler {

		/**
		 * ID.
		 *
		 * @var string
		 */
		public $id;

		/**
		 * Description.
		 *
		 * @var string
		 */
		public $desc;

		/**
		 * Title.
		 *
		 * @var string
		 */
		public $title;

		/**
		 * Options.
		 *
		 * @var array
		 */
		public $options;

		/**
		 * Labels.
		 *
		 * @var array
		 */
		public $labels;

		/**
		 * When an array, every label type that changes the text records itself here (used by Preview).
		 *
		 * @var null|array
		 */
		public static $trace = null;

		/**
		 * Constructor.
		 *
		 * @version 3.0.0
		 * @since   2.0.0
		 */
		public function __construct() {
			if ( $this->is_enabled() ) {
				add_filter( 'woocommerce_product_single_add_to_cart_text', array( $this, 'button_text_single' ), PHP_INT_MAX, 2 );
				add_filter( 'woocommerce_product_add_to_cart_text', array( $this, 'button_text_archive' ), PHP_INT_MAX, 2 );
			}
		}

		/**
		 * Is enabled.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 */
		public function is_enabled() {
			return ( 'yes' === get_option( 'alg_wc_add_to_cart_button_labels_' . $this->id . '_enabled', 'no' ) );
		}

		/**
		 * Button text single.
		 *
		 * @version 3.0.0
		 * @since   2.0.0
		 *
		 * @param string          $text    The current button text.
		 * @param null|WC_Product $product The product WooCommerce asks the text for.
		 */
		public function button_text_single( $text, $product = null ) {
			return $this->filter( $text, $product, 'single' );
		}

		/**
		 * Button text archive.
		 *
		 * @version 3.0.0
		 * @since   2.0.0
		 *
		 * @param string          $text    The current button text.
		 * @param null|WC_Product $product The product WooCommerce asks the text for.
		 */
		public function button_text_archive( $text, $product = null ) {
			return $this->filter( $text, $product, ( 'per_product_type' === $this->id ? 'archives' : 'archive' ) );
		}

		/**
		 * Run this label type for one button.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string          $text    The current button text.
		 * @param null|WC_Product $product The product WooCommerce passed, if any.
		 * @param string          $view    `single`, `archive` or `archives`.
		 *
		 * @return string
		 */
		public function filter( $text, $product, $view ) {
			$product = self::resolve_product( $product );
			$main    = alg_wc_atcbl();
			$before  = $main->current_product;

			$main->current_product = $product;
			$label                 = (string) $this->button_text( $text, $view, $product );
			if ( $label !== (string) $text ) {
				$label = $main->translate_label( $label );
				if ( null !== self::$trace ) {
					self::$trace[] = array(
						'id'    => $this->id,
						'title' => $this->title,
						'label' => $label,
					);
				}
			}
			if ( false !== strpos( $label, '[' ) ) {
				$label = do_shortcode( $label );
			}
			$main->current_product = $before;

			return $label;
		}

		/**
		 * The product to label: the one WooCommerce passed, else the global product.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param mixed $product The product WooCommerce passed.
		 *
		 * @return null|WC_Product
		 */
		public static function resolve_product( $product ) {
			if ( $product instanceof WC_Product ) {
				return $product;
			}
			return ( isset( $GLOBALS['product'] ) && $GLOBALS['product'] instanceof WC_Product ? $GLOBALS['product'] : null );
		}

		/**
		 * Button text.
		 *
		 * This should be overridden in child classes.
		 *
		 * @version 3.0.0
		 * @since   2.0.0
		 *
		 * @param string          $text              The current button text.
		 * @param string          $single_or_archive Whether the button is on a single product page or an archive page.
		 * @param null|WC_Product $product           The product.
		 *
		 * @return string The modified button text.
		 */
		public function button_text( $text, $single_or_archive, $product = null ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed -- Overridden in child classes.
			return $text;
		}

		/**
		 * Get product or variation parent ID.
		 *
		 * @version 3.0.0
		 * @since   1.1.0
		 *
		 * @param WC_Product $product The product object.
		 *
		 * @return int
		 */
		public function get_product_or_variation_parent_id( $product ) {
			return ( $product->is_type( 'variation' ) ? $product->get_parent_id() : $product->get_id() );
		}

		/**
		 * Term IDs of a product (the parent's for a variation).
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param null|WC_Product $product  The product.
		 * @param string          $taxonomy Taxonomy.
		 *
		 * @return array
		 */
		public function get_term_ids( $product, $taxonomy ) {
			if ( ! $product ) {
				return array();
			}
			$terms = get_the_terms( $this->get_product_or_variation_parent_id( $product ), $taxonomy );
			return ( empty( $terms ) || is_wp_error( $terms ) ? array() : wp_list_pluck( $terms, 'term_id' ) );
		}

		/**
		 * Do array intersect.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @param array $a1 The first array.
		 * @param array $a2 The second array.
		 *
		 * @return bool True if there is an intersection, false otherwise.
		 */
		public function do_array_intersect( $a1, $a2 ) {
			$intersect = array_intersect( (array) $a1, (array) $a2 );
			return ( ! empty( $intersect ) );
		}

		/**
		 * First matching group's label for this view; groups with an empty label for this view are skipped.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string   $text    The current button text.
		 * @param int      $total   Number of groups.
		 * @param callable $enabled fn( $i ): bool.
		 * @param callable $matches fn( $i ): bool.
		 * @param callable $label   fn( $i ): string.
		 *
		 * @return string
		 */
		public function first_group_label( $text, $total, $enabled, $matches, $label ) {
			for ( $i = 1; $i <= (int) $total; $i++ ) {
				if ( $enabled( $i ) && $matches( $i ) ) {
					$value = (string) $label( $i );
					if ( '' !== $value ) {
						return $value;
					}
				}
			}
			return $text;
		}
	}

endif;
