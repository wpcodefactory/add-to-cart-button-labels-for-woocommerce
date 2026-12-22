<?php
/**
 * Add to Cart Button Labels for WooCommerce - Main Class
 *
 * @version 3.0.0
 * @since   1.0.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Add_To_Cart_Button_Labels
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_ATCBL' ) ) :

	/**
	 * Main Alg_WC_ATCBL class.
	 *
	 * @version 3.0.0
	 * @since   1.0.0
	 */
	final class Alg_WC_ATCBL {

		/**
		 * Plugin version.
		 *
		 * @var string
		 */
		public $version = ALG_WC_ADD_TO_CART_BUTTON_LABELS_VERSION;

		/**
		 * Shortcodes.
		 *
		 * @var Alg_WC_ATCBL_Shortcodes
		 */
		public $shortcodes;

		/**
		 * Label types, in the order they run (the last one that changes the text wins).
		 *
		 * @var false|array
		 */
		public $sections = false;

		/**
		 * Admin screens.
		 *
		 * @var Alg_WC_ATCBL_Admin
		 */
		public $admin;

		/**
		 * The product being labelled right now (set by the label types while they run).
		 *
		 * @var null|WC_Product
		 */
		public $current_product = null;

		/**
		 * Preview: visitor to act as, array( 'id' => int, 'roles' => array ), or null for the real visitor.
		 *
		 * @var null|array
		 */
		public $preview_visitor = null;

		/**
		 * Preview: treat the product as in the cart (true/false), or null for the real cart.
		 *
		 * @var null|bool
		 */
		public $preview_in_cart = null;

		/**
		 * The single instance of the class.
		 *
		 * @var Alg_WC_ATCBL
		 */
		protected static $instance = null;

		/**
		 * Main Alg_WC_ATCBL Instance.
		 *
		 * @version 2.3.0
		 * @since   1.0.0
		 *
		 * @return Alg_WC_ATCBL
		 */
		public static function instance() {
			if ( is_null( self::$instance ) ) {
				self::$instance = new self();
			}
			return self::$instance;
		}

		/**
		 * Alg_WC_ATCBL Constructor.
		 *
		 * @version 3.0.0
		 * @since   1.0.0
		 */
		public function __construct() {
			// Check for active WooCommerce plugin.
			if ( ! function_exists( 'WC' ) ) {
				return;
			}

			// Libraries (the AI library answers its public site check on any request).
			require_once plugin_dir_path( ALG_WC_ADD_TO_CART_BUTTON_LABELS_FILE ) . 'vendor/autoload.php';

			// Declare compatibility with custom order tables for WooCommerce.
			add_action( 'before_woocommerce_init', array( $this, 'wc_declare_compatibility' ) );

			// Pro.
			if ( 'add-to-cart-button-labels-for-woocommerce-pro.php' === basename( ALG_WC_ADD_TO_CART_BUTTON_LABELS_FILE ) ) {
				require_once plugin_dir_path( __FILE__ ) . 'pro/class-alg-wc-atcbl-pro.php';
			}

			// Languages (WPML, Polylang) and AI.
			require_once plugin_dir_path( __FILE__ ) . 'class-alg-wc-atcbl-i18n.php';
			Alg_WC_ATCBL_I18n::init();
			require_once plugin_dir_path( __FILE__ ) . 'class-alg-wc-atcbl-ai.php';
			Alg_WC_ATCBL_AI::init();

			// Init shortcodes and sections.
			add_action( 'init', array( $this, 'init_shortcodes_and_sections' ) );

			// Product fields (edit screen, quick edit, CSV).
			require_once plugin_dir_path( __FILE__ ) . 'admin/class-alg-wc-atcbl-product-fields.php';

			// Admin.
			if ( is_admin() ) {
				$this->admin();
			}
		}

		/**
		 * WC declare compatibility.
		 *
		 * @version 2.1.0
		 * @since   2.0.3
		 *
		 * @see https://developer.woocommerce.com/docs/features/high-performance-order-storage/recipe-book/
		 */
		public function wc_declare_compatibility() {
			if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
				$files = (
					defined( 'ALG_WC_ADD_TO_CART_BUTTON_LABELS_FILE_FREE' ) ?
					array( ALG_WC_ADD_TO_CART_BUTTON_LABELS_FILE, ALG_WC_ADD_TO_CART_BUTTON_LABELS_FILE_FREE ) :
					array( ALG_WC_ADD_TO_CART_BUTTON_LABELS_FILE )
				);
				foreach ( $files as $file ) {
					\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
						'custom_order_tables',
						$file,
						true
					);
				}
			}
		}

		/**
		 * Init shortcodes and sections.
		 *
		 * @version 3.0.0
		 * @since   1.0.0
		 */
		public function init_shortcodes_and_sections() {
			if ( false !== $this->sections ) {
				return;
			}

			$this->maybe_migrate_plugin_off();

			$this->shortcodes = require_once plugin_dir_path( __FILE__ ) . 'class-alg-wc-atcbl-shortcodes.php';

			require_once plugin_dir_path( __FILE__ ) . 'sections/class-alg-wc-atcbl-handler.php';
			$this->sections   = array();
			$this->sections[] = require_once plugin_dir_path( __FILE__ ) . 'sections/class-alg-wc-atcbl-all-products.php';
			$this->sections[] = require_once plugin_dir_path( __FILE__ ) . 'sections/class-alg-wc-atcbl-per-product-type.php';
			$this->sections[] = require_once plugin_dir_path( __FILE__ ) . 'sections/class-alg-wc-atcbl-per-category.php';
			$this->sections[] = require_once plugin_dir_path( __FILE__ ) . 'sections/class-alg-wc-atcbl-per-tag.php';
			$this->sections[] = require_once plugin_dir_path( __FILE__ ) . 'sections/class-alg-wc-atcbl-per-product.php';
			$this->sections[] = require_once plugin_dir_path( __FILE__ ) . 'sections/class-alg-wc-atcbl-per-user-role.php';
			$this->sections[] = require_once plugin_dir_path( __FILE__ ) . 'sections/class-alg-wc-atcbl-per-user.php';

			/**
			 * Label types are loaded; Pro adds its rules here (they run after all of these, so they win).
			 *
			 * @since 3.0.0
			 */
			do_action( 'alg_wc_atcbl_sections_loaded', $this );
		}

		/**
		 * One label type by id.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $id Section id.
		 *
		 * @return null|Alg_WC_ATCBL_Handler
		 */
		public function section( $id ) {
			$this->init_shortcodes_and_sections();
			foreach ( $this->sections as $section ) {
				if ( $id === $section->id ) {
					return $section;
				}
			}
			return null;
		}

		/**
		 * The visitor the labels are for: array( 'id' => int (0 for guests), 'roles' => array ).
		 * Logged-in users without a role count as "guest" for roles, as in 2.x.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return array
		 */
		public function visitor() {
			if ( null !== $this->preview_visitor ) {
				return $this->preview_visitor;
			}
			$user = wp_get_current_user();
			$id   = ( $user && $user->exists() ? (int) $user->ID : 0 );
			return array(
				'id'    => $id,
				'roles' => ( $id && ! empty( $user->roles ) ? array_values( (array) $user->roles ) : array( 'guest' ) ),
			);
		}

		/**
		 * Translate a saved label into the visitor's language (Polylang strings; WPML translates the options itself).
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $label Label.
		 *
		 * @return string
		 */
		public function translate_label( $label ) {
			return Alg_WC_ATCBL_I18n::translate( $label );
		}

		/**
		 * Admin.
		 *
		 * @version 3.0.0
		 * @since   1.2.0
		 */
		public function admin() {
			// Action links.
			add_filter(
				'plugin_action_links_' . plugin_basename( ALG_WC_ADD_TO_CART_BUTTON_LABELS_FILE ),
				array( $this, 'action_links' )
			);

			// "Recommendations" page.
			add_action( 'init', array( $this, 'add_cross_selling_library' ) );

			// Screens.
			require_once plugin_dir_path( __FILE__ ) . 'admin/class-alg-wc-atcbl-admin.php';
			$this->admin = new Alg_WC_ATCBL_Admin();

			// Version updated.
			if ( get_option( 'alg_wc_add_to_cart_button_labels_version', '' ) !== $this->version ) {
				add_action( 'admin_init', array( $this, 'version_updated' ) );
			}
		}

		/**
		 * Show action links on the plugin screen.
		 *
		 * @version 3.0.0
		 * @since   1.0.0
		 *
		 * @param mixed $links Action links for the plugin.
		 *
		 * @return array
		 */
		public function action_links( $links ) {
			$custom_links = array();

			$custom_links[] = '<a href="' . esc_url( admin_url( 'admin.php?page=' . Alg_WC_ATCBL_Admin::PAGE ) ) . '">' .
				esc_html__( 'Labels', 'add-to-cart-button-labels-for-woocommerce' ) .
			'</a>';

			if ( 'add-to-cart-button-labels-for-woocommerce.php' === basename( ALG_WC_ADD_TO_CART_BUTTON_LABELS_FILE ) ) {
				$custom_links[] = '<a target="_blank" href="' . esc_url( Alg_WC_ATCBL_Admin::PRO_URL ) . '">' .
					esc_html__( 'Get Pro', 'add-to-cart-button-labels-for-woocommerce' ) .
				'</a>';
			}

			return array_merge( $custom_links, $links );
		}

		/**
		 * Add cross selling library.
		 *
		 * @version 2.2.0
		 * @since   2.2.0
		 */
		public function add_cross_selling_library() {
			if ( ! class_exists( '\WPFactory\WPFactory_Cross_Selling\WPFactory_Cross_Selling' ) ) {
				return;
			}

			$cross_selling = new \WPFactory\WPFactory_Cross_Selling\WPFactory_Cross_Selling();
			$cross_selling->setup( array( 'plugin_file_path' => ALG_WC_ADD_TO_CART_BUTTON_LABELS_FILE ) );
			$cross_selling->init();
		}

		/**
		 * Version updated.
		 *
		 * @version 3.0.0
		 * @since   1.2.0
		 */
		public function version_updated() {
			$this->maybe_migrate_plugin_off();
			$from = (string) get_option( 'alg_wc_add_to_cart_button_labels_version', '' );
			if ( '' !== $from ) {
				update_option( 'alg_wc_atcbl_upgraded_from', $from, false );
			}
			update_option( 'alg_wc_add_to_cart_button_labels_version', $this->version );
		}

		/**
		 * Stores that had switched the whole plugin off ("Enable plugin" = no, an option 2.3.2 dropped without a
		 * migration) get every label type switched off again, once, with a notice that can turn them back on.
		 * Runs before the label types load, on any request, so the shop is right before an admin visits.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function maybe_migrate_plugin_off() {
			if ( 'no' !== get_option( 'alg_wc_add_to_cart_button_labels_enabled', 'yes' ) || false !== get_option( 'alg_wc_atcbl_plugin_off_migrated', false ) ) {
				return;
			}
			$was_on = array();
			foreach ( array( 'all_products', 'per_product_type', 'per_category', 'per_tag', 'per_product', 'per_user_role', 'per_user' ) as $id ) {
				$key = 'alg_wc_add_to_cart_button_labels_' . $id . '_enabled';
				if ( 'yes' === get_option( $key, 'no' ) ) {
					$was_on[] = $id;
					update_option( $key, 'no' );
				}
			}
			update_option(
				'alg_wc_atcbl_plugin_off_migrated',
				array(
					'sections' => $was_on,
					'notice'   => ! empty( $was_on ),
				),
				false
			);
		}

		/**
		 * Get the plugin url.
		 *
		 * @version 2.0.0
		 * @since   1.0.0
		 *
		 * @return string
		 */
		public function plugin_url() {
			return untrailingslashit( plugin_dir_url( ALG_WC_ADD_TO_CART_BUTTON_LABELS_FILE ) );
		}

		/**
		 * Get the plugin path.
		 *
		 * @version 2.0.0
		 * @since   1.0.0
		 *
		 * @return string
		 */
		public function plugin_path() {
			return untrailingslashit( plugin_dir_path( ALG_WC_ADD_TO_CART_BUTTON_LABELS_FILE ) );
		}
	}

endif;
