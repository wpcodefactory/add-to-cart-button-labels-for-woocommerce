<?php
/**
 * Add to Cart Button Labels for WooCommerce - Admin: menu, requests, assets
 *
 * One screen under WPFactory > Add to Cart Labels. It reads and writes the same option keys as 2.x, so nothing is
 * migrated. The 2.x screen (WooCommerce settings tab) redirects here.
 *
 * @version 3.0.0
 * @since   3.0.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Add_To_Cart_Button_Labels\Admin
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_ATCBL_Admin' ) ) :

	/**
	 * Alg_WC_ATCBL_Admin class.
	 *
	 * @version 3.0.0
	 * @since   3.0.0
	 */
	class Alg_WC_ATCBL_Admin {

		/**
		 * Page slug.
		 */
		const PAGE = 'alg-wc-add-to-cart-labels';

		/**
		 * Pro page.
		 */
		const PRO_URL = 'https://wpfactory.com/item/add-to-cart-button-labels-woocommerce/';

		/**
		 * Screens.
		 *
		 * @var Alg_WC_ATCBL_Screens
		 */
		public $screens;

		/**
		 * Constructor.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function __construct() {
			require_once __DIR__ . '/class-alg-wc-atcbl-screens.php';
			$this->screens = new Alg_WC_ATCBL_Screens( $this );

			add_action( 'admin_menu', array( $this, 'menu' ), 20 );
			add_action( 'admin_init', array( $this, 'redirect_old_screens' ) );
			add_filter( 'admin_body_class', array( $this, 'body_class' ) );
			add_action( 'admin_head', array( $this, 'quiet_notices' ), 1 );
			add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
			add_action( 'admin_notices', array( $this, 'moved_notice' ) );

			add_action( 'admin_post_alg_wc_atcbl_save', array( $this, 'handle_save' ) );
			add_action( 'admin_post_alg_wc_atcbl_reset', array( $this, 'handle_reset' ) );
			add_action( 'admin_post_alg_wc_atcbl_translations', array( $this, 'handle_translations' ) );
			add_action( 'admin_post_alg_wc_atcbl_plugin_off', array( $this, 'handle_plugin_off' ) );
		}

		/**
		 * Capability to change labels.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return string
		 */
		public static function cap() {
			return (string) apply_filters( 'alg_wc_atcbl_capability', 'manage_woocommerce' );
		}

		/**
		 * Screen URL.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param array $args Query args.
		 *
		 * @return string
		 */
		public static function url( $args = array() ) {
			return add_query_arg( array_merge( array( 'page' => self::PAGE ), $args ), admin_url( 'admin.php' ) );
		}

		/**
		 * Is this one of the free plugin's builds (not Pro)?
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return bool
		 */
		public static function is_free() {
			return ( 'add-to-cart-button-labels-for-woocommerce.php' === basename( ALG_WC_ADD_TO_CART_BUTTON_LABELS_FILE ) );
		}

		/**
		 * Pro options are locked in free: custom attributes for a Pro field (Pro returns an empty array).
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return array
		 */
		public static function pro_attributes() {
			return (array) apply_filters( 'alg_wc_atcbl_settings', array( 'disabled' => 'disabled' ) );
		}

		/**
		 * Whether Pro options are unlocked.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return bool
		 */
		public static function pro_on() {
			return empty( self::pro_attributes() );
		}

		/**
		 * Menu: WPFactory > Add to Cart Labels (WooCommerce menu when the WPFactory menu library is missing).
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function menu() {
			$title = __( 'Add to Cart Labels', 'add-to-cart-button-labels-for-woocommerce' );
			$page  = __( 'Add to Cart Button Text', 'add-to-cart-button-labels-for-woocommerce' );
			if ( class_exists( '\WPFactory\WPFactory_Admin_Menu\WPFactory_Admin_Menu' ) ) {
				$menu = \WPFactory\WPFactory_Admin_Menu\WPFactory_Admin_Menu::get_instance();
				if ( method_exists( $menu, 'add_submenu_page' ) ) {
					$menu->add_submenu_page( $page, $title, self::cap(), self::PAGE, array( $this->screens, 'render' ) );
					return;
				}
			}
			add_submenu_page( 'woocommerce', $page, $title, self::cap(), self::PAGE, array( $this->screens, 'render' ) );
		}

		/**
		 * Is this our screen?
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return bool
		 */
		public function is_screen() {
			return ( isset( $_GET['page'] ) && self::PAGE === $_GET['page'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Screen check only.
		}

		/**
		 * Body class.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $c Classes.
		 *
		 * @return string
		 */
		public function body_class( $c ) {
			return ( $this->is_screen() ? $c . ' wpf-atc-screen' : $c );
		}

		/**
		 * Only our notices on our screen.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function quiet_notices() {
			if ( $this->is_screen() ) {
				remove_all_actions( 'admin_notices' );
				remove_all_actions( 'all_admin_notices' );
			}
		}

		/**
		 * Assets: our screen and the product screens.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $hook Hook suffix.
		 */
		public function assets( $hook ) {
			$is_product = ( in_array( $hook, array( 'post.php', 'post-new.php', 'edit.php' ), true ) && 'product' === ( get_current_screen() ? get_current_screen()->post_type : '' ) );
			if ( ! $this->is_screen() && ! $is_product ) {
				return;
			}
			$dir  = alg_wc_atcbl()->plugin_path() . '/assets/';
			$base = alg_wc_atcbl()->plugin_url() . '/assets/';
			$ver  = function ( $f ) use ( $dir ) {
				return ALG_WC_ADD_TO_CART_BUTTON_LABELS_VERSION . '.' . ( file_exists( $dir . $f ) ? filemtime( $dir . $f ) : 0 );
			};
			wp_enqueue_style( 'alg-wc-atcbl-admin', $base . 'admin.css', array(), $ver( 'admin.css' ) );
			wp_enqueue_script( 'alg-wc-atcbl-admin', $base . 'admin.js', array( 'jquery' ), $ver( 'admin.js' ), true );
			if ( $this->is_screen() && wp_script_is( 'wc-enhanced-select', 'registered' ) ) {
				wp_enqueue_script( 'wc-enhanced-select' );
				wp_enqueue_style( 'woocommerce_admin_styles' );
			}
		}

		/**
		 * The 2.x screens (WooCommerce settings tab and its sections) open the new screen.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function redirect_old_screens() {
			// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only redirect of an old screen address.
			if ( ! isset( $_GET['page'], $_GET['tab'] ) || 'wc-settings' !== $_GET['page'] || 'alg_wc_add_to_cart_button_labels' !== $_GET['tab'] || wp_doing_ajax() ) {
				return;
			}
			$section = isset( $_GET['section'] ) ? sanitize_key( wp_unslash( $_GET['section'] ) ) : '';
			// phpcs:enable WordPress.Security.NonceVerification.Recommended
			$map = array(
				'all_products'     => 'labels',
				'per_product_type' => 'types',
				'per_category'     => 'categories',
				'per_tag'          => 'tags',
				'per_product'      => 'products',
				'per_user_role'    => 'roles',
				'per_user'         => 'customers',
			);
			wp_safe_redirect( self::url( array( 'tab' => ( $map[ $section ] ?? 'labels' ) ) ) );
			exit;
		}

		/**
		 * One-time notice after the update from 2.x: where the settings moved.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function moved_notice() {
			if ( ! current_user_can( self::cap() ) || get_user_meta( get_current_user_id(), 'alg_wc_atcbl_moved_seen', true ) ) {
				return;
			}
			$from = get_option( 'alg_wc_atcbl_upgraded_from', '' );
			if ( '' === $from || version_compare( $from, '3.0.0', '>=' ) ) {
				return;
			}
			$screen = get_current_screen();
			if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'plugins', 'edit-product' ), true ) ) {
				return;
			}
			update_user_meta( get_current_user_id(), 'alg_wc_atcbl_moved_seen', 1 );
			echo '<div class="notice notice-info is-dismissible"><p>' . wp_kses_post(
				sprintf(
					/* translators: %s: link to the Add to Cart Labels screen. */
					__( 'Add to Cart button labels have a new screen with a preview, labels per language and out of stock labels: %s', 'add-to-cart-button-labels-for-woocommerce' ),
					'<a href="' . esc_url( self::url() ) . '">' . esc_html__( 'WPFactory > Add to Cart Labels', 'add-to-cart-button-labels-for-woocommerce' ) . '</a>'
				)
			) . '</p></div>';
		}

		/*
		 * Requests.
		 */

		/**
		 * Check nonce and capability of an admin-post request.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $action Action without prefix.
		 */
		protected function guard( $action ) {
			if ( ! current_user_can( self::cap() ) ) {
				wp_die( esc_html__( 'You cannot change button labels.', 'add-to-cart-button-labels-for-woocommerce' ), 403 );
			}
			check_admin_referer( 'alg_wc_atcbl_' . $action );
		}

		/**
		 * Flash message for the next screen.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $type ok, warn or bad.
		 * @param string $text Message.
		 */
		public static function flash( $type, $text ) {
			set_transient(
				'alg_wc_atcbl_flash_' . get_current_user_id(),
				array(
					'type' => $type,
					'text' => $text,
				),
				60
			);
		}

		/**
		 * Read and clear the flash message.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return array|false
		 */
		public static function take_flash() {
			$key = 'alg_wc_atcbl_flash_' . get_current_user_id();
			$f   = get_transient( $key );
			delete_transient( $key );
			return $f;
		}

		/**
		 * Redirect back to a tab.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $tab  Tab.
		 * @param string $type Flash type.
		 * @param string $text Flash text.
		 * @param array  $args Extra query args.
		 */
		protected function back( $tab, $type = '', $text = '', $args = array() ) {
			if ( $text ) {
				self::flash( $type, $text );
			}
			wp_safe_redirect( self::url( array_merge( array( 'tab' => $tab ), $args ) ) );
			exit;
		}

		/**
		 * A posted label: trimmed, safe HTML kept as in 2.x.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param mixed $value Raw value.
		 *
		 * @return string
		 */
		public static function clean_label( $value ) {
			return wp_kses_post( trim( (string) wp_unslash( $value ) ) );
		}

		/**
		 * Switch value of a posted checkbox.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param array  $post Posted data.
		 * @param string $key  Field.
		 *
		 * @return string yes|no
		 */
		protected static function yes_no( $post, $key ) {
			return ( ! empty( $post[ $key ] ) ? 'yes' : 'no' );
		}

		/**
		 * Grouped label types: settings shape.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return array tab => config.
		 */
		public static function grouped_types() {
			return array(
				'categories' => array(
					'section' => 'per_category',
					'flat'    => true,
					'total'   => 'alg_wc_add_to_cart_button_labels_per_category_total_number',
				),
				'tags'       => array(
					'section' => 'per_tag',
					'prefix'  => 'alg_wc_atcbl_per_tag',
					'ids'     => 'ids',
					'total'   => 'alg_wc_atcbl_per_tag_total_number',
				),
				'roles'      => array(
					'section' => 'per_user_role',
					'prefix'  => 'alg_wc_atcbl_per_user_role',
					'ids'     => 'roles',
					'total'   => 'alg_wc_atcbl_per_user_role_total_number',
				),
				'customers'  => array(
					'section' => 'per_user',
					'prefix'  => 'alg_wc_atcbl_per_user',
					'ids'     => 'users',
					'total'   => 'alg_wc_atcbl_per_user_total_number',
				),
			);
		}

		/**
		 * Read groups of a grouped label type as a list of array( enabled, ids, single, archive ).
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $tab Tab key.
		 *
		 * @return array 1-based.
		 */
		public static function read_groups( $tab ) {
			$c     = self::grouped_types()[ $tab ];
			$total = max( 1, (int) get_option( $c['total'], 1 ) );
			$out   = array();
			if ( ! empty( $c['flat'] ) ) {
				for ( $i = 1; $i <= $total; $i++ ) {
					$out[ $i ] = array(
						'enabled' => get_option( 'alg_wc_add_to_cart_per_category_enabled_group_' . $i, 'yes' ),
						'ids'     => (array) get_option( 'alg_wc_add_to_cart_per_category_ids_group_' . $i, array() ),
						'single'  => (string) get_option( 'alg_wc_add_to_cart_per_category_text_single_group_' . $i, '' ),
						'archive' => (string) get_option( 'alg_wc_add_to_cart_per_category_text_archive_group_' . $i, '' ),
					);
				}
				return $out;
			}
			$enabled = (array) get_option( $c['prefix'] . '_group_enabled', array() );
			$ids     = (array) get_option( $c['prefix'] . '_group_' . $c['ids'], array() );
			$single  = (array) get_option( $c['prefix'] . '_group_label_single', array() );
			$archive = (array) get_option( $c['prefix'] . '_group_label_archive', array() );
			for ( $i = 1; $i <= $total; $i++ ) {
				$out[ $i ] = array(
					'enabled' => ( $enabled[ $i ] ?? 'yes' ),
					'ids'     => (array) ( $ids[ $i ] ?? array() ),
					'single'  => (string) ( $single[ $i ] ?? '' ),
					'archive' => (string) ( $archive[ $i ] ?? '' ),
				);
			}
			return $out;
		}

		/**
		 * Write groups of a grouped label type (1-based list), with the same keys as 2.x.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $tab    Tab key.
		 * @param array  $groups Groups.
		 */
		public static function write_groups( $tab, $groups ) {
			$c      = self::grouped_types()[ $tab ];
			$groups = array_values( $groups );
			$old    = max( 1, (int) get_option( $c['total'], 1 ) );
			$total  = max( 1, count( $groups ) );
			update_option( $c['total'], $total );
			if ( ! empty( $c['flat'] ) ) {
				foreach ( $groups as $n => $g ) {
					$i = $n + 1;
					update_option( 'alg_wc_add_to_cart_per_category_enabled_group_' . $i, $g['enabled'] );
					update_option( 'alg_wc_add_to_cart_per_category_ids_group_' . $i, array_values( array_map( 'strval', $g['ids'] ) ) );
					update_option( 'alg_wc_add_to_cart_per_category_text_single_group_' . $i, $g['single'] );
					update_option( 'alg_wc_add_to_cart_per_category_text_archive_group_' . $i, $g['archive'] );
				}
				for ( $i = $total + 1; $i <= $old; $i++ ) {
					foreach ( array( 'enabled_group_', 'ids_group_', 'text_single_group_', 'text_archive_group_' ) as $k ) {
						delete_option( 'alg_wc_add_to_cart_per_category_' . $k . $i );
					}
				}
				return;
			}
			$enabled = array();
			$ids     = array();
			$single  = array();
			$archive = array();
			foreach ( $groups as $n => $g ) {
				$i             = $n + 1;
				$enabled[ $i ] = $g['enabled'];
				$ids[ $i ]     = array_values( array_map( 'strval', $g['ids'] ) );
				$single[ $i ]  = $g['single'];
				$archive[ $i ] = $g['archive'];
			}
			update_option( $c['prefix'] . '_group_enabled', $enabled );
			update_option( $c['prefix'] . '_group_' . $c['ids'], $ids );
			update_option( $c['prefix'] . '_group_label_single', $single );
			update_option( $c['prefix'] . '_group_label_archive', $archive );
		}

		/**
		 * Save one tab.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function handle_save() {
			$this->guard( 'save' );
			// phpcs:disable WordPress.Security.NonceVerification.Missing -- Nonce and capability checked in guard().
			$post = $_POST; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Each field is sanitized below.
			$tab  = isset( $post['tab'] ) ? sanitize_key( $post['tab'] ) : 'labels';
			$pre  = 'alg_wc_add_to_cart_button_labels_';
			$args = array();
			$msg  = __( 'Labels saved.', 'add-to-cart-button-labels-for-woocommerce' );

			if ( 'labels' === $tab ) {
				update_option( $pre . 'all_products_enabled', self::yes_no( $post, 'enabled' ) );
				update_option( $pre . 'all_products_single', self::clean_label( $post['single'] ?? '' ) );
				update_option( $pre . 'all_products_archive', self::clean_label( $post['archive'] ?? '' ) );
			} elseif ( 'types' === $tab ) {
				update_option( $pre . 'per_product_type_enabled', self::yes_no( $post, 'enabled' ) );
				$section = alg_wc_atcbl()->section( 'per_product_type' );
				foreach ( array_keys( $section->types() ) as $type ) {
					foreach ( array_keys( $section->conditions() ) as $cond ) {
						foreach ( array( 'single', 'archives' ) as $view ) {
							if ( ! $section->has_field( $type, $cond, $view ) ) {
								continue;
							}
							$key = Alg_WC_ATCBL_Per_Product_Type::option_key( $view, $type, $cond );
							if ( isset( $post['l'][ $key ] ) ) {
								$value = self::clean_label( $post['l'][ $key ] );
								if ( '' === $value ) {
									delete_option( $key );
								} else {
									update_option( $key, $value );
								}
							}
						}
					}
				}
			} elseif ( isset( self::grouped_types()[ $tab ] ) ) {
				$c = self::grouped_types()[ $tab ];
				update_option( $pre . $c['section'] . '_enabled', self::yes_no( $post, 'enabled' ) );
				$groups = array();
				foreach ( (array) ( $post['g'] ?? array() ) as $n => $g ) {
					if ( isset( $post['remove_group'] ) && (string) $n === (string) $post['remove_group'] ) {
						continue;
					}
					$ids = array_map( 'sanitize_text_field', array_map( 'wp_unslash', (array) ( $g['ids'] ?? array() ) ) );
					if ( 'customers' === $tab ) {
						$ids = array_map( 'strval', array_filter( array_map( 'absint', $ids ) ) );
						if ( ! empty( $g['guest'] ) ) {
							$ids[] = 'guest';
						}
					}
					$groups[] = array(
						'enabled' => self::yes_no( $g, 'enabled' ),
						'ids'     => $ids,
						'single'  => self::clean_label( $g['single'] ?? '' ),
						'archive' => self::clean_label( $g['archive'] ?? '' ),
					);
				}
				if ( isset( $post['add_group'] ) ) {
					$groups[] = array(
						'enabled' => 'yes',
						'ids'     => array(),
						'single'  => '',
						'archive' => '',
					);
					$args['added'] = count( $groups );
					$msg           = __( 'Group added. Choose who or what it is for, and its labels.', 'add-to-cart-button-labels-for-woocommerce' );
				}
				if ( isset( $post['remove_group'] ) ) {
					$msg = __( 'Group removed.', 'add-to-cart-button-labels-for-woocommerce' );
				}
				if ( empty( $groups ) ) {
					$groups[] = array(
						'enabled' => 'yes',
						'ids'     => array(),
						'single'  => '',
						'archive' => '',
					);
				}
				self::write_groups( $tab, $groups );
			} elseif ( 'products' === $tab ) {
				update_option( $pre . 'per_product_enabled', self::yes_no( $post, 'enabled' ) );
			} else {
				/**
				 * Save a tab added by Pro.
				 *
				 * @since 3.0.0
				 */
				do_action( 'alg_wc_atcbl_save_tab', $tab, $post );
			}
			$this->back( $tab, 'ok', $msg, $args );
		}

		/**
		 * Reset the labels of one label type.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function handle_reset() {
			$this->guard( 'reset' );
			// phpcs:disable WordPress.Security.NonceVerification.Missing -- Nonce and capability checked in guard().
			global $wpdb;
			$what = isset( $_POST['what'] ) ? sanitize_key( wp_unslash( $_POST['what'] ) ) : '';
			if ( empty( $_POST['confirm'] ) ) {
				$this->back( 'tools', 'warn', __( 'Tick "Yes, delete these labels" to reset.', 'add-to-cart-button-labels-for-woocommerce' ) );
			}
			$like = array(
				'all_products'     => array( 'alg_wc_add_to_cart_button_labels_all_products_%' ),
				'per_product_type' => array( 'alg_wc_add_to_cart_p_prod_type_on_%', 'alg_wc_add_to_cart_button_labels_per_product_type_enabled' ),
				'per_category'     => array( 'alg_wc_add_to_cart_per_category_%', 'alg_wc_add_to_cart_button_labels_per_category_%' ),
				'per_tag'          => array( 'alg_wc_atcbl_per_tag_%', 'alg_wc_add_to_cart_button_labels_per_tag_enabled' ),
				'per_user_role'    => array( 'alg_wc_atcbl_per_user_role_%', 'alg_wc_add_to_cart_button_labels_per_user_role_enabled' ),
				'per_user'         => array( 'alg_wc_atcbl_per_user\\_%', 'alg_wc_add_to_cart_button_labels_per_user_enabled' ),
			);
			$like = (array) apply_filters( 'alg_wc_atcbl_reset_patterns', $like );
			if ( ! isset( $like[ $what ] ) ) {
				$this->back( 'tools', 'warn', __( 'Choose the labels to delete.', 'add-to-cart-button-labels-for-woocommerce' ) );
			}
			foreach ( $like[ $what ] as $pattern ) {
				$names = $wpdb->get_col( $wpdb->prepare( "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s", $pattern ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- The plugin's own options.
				foreach ( $names as $name ) {
					if ( 'per_user_role' !== $what && 0 === strpos( $name, 'alg_wc_atcbl_per_user_role_' ) ) {
						continue;
					}
					delete_option( $name );
				}
			}
			$this->back( 'tools', 'ok', __( 'Those labels were deleted. WooCommerce\'s own words show again.', 'add-to-cart-button-labels-for-woocommerce' ) );
		}

		/**
		 * Save the translations of one language.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function handle_translations() {
			$this->guard( 'translations' );
			// phpcs:disable WordPress.Security.NonceVerification.Missing -- Nonce and capability checked in guard().
			$lang  = isset( $_POST['lang'] ) ? sanitize_key( wp_unslash( $_POST['lang'] ) ) : '';
			$pairs = array();
			$orig  = isset( $_POST['o'] ) ? (array) wp_unslash( $_POST['o'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Labels are compared with saved labels, then sanitized on save.
			$tr    = isset( $_POST['t'] ) ? (array) wp_unslash( $_POST['t'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized in save_language().
			// Saved labels can hold "&amp;", while the browser sends "&": match both, keep the saved spelling.
			$known = array();
			foreach ( Alg_WC_ATCBL_I18n::all_labels() as $label ) {
				$known[ html_entity_decode( $label, ENT_QUOTES, 'UTF-8' ) ] = $label;
				$known[ $label ]                                           = $label;
			}
			foreach ( $orig as $i => $o ) {
				$o = (string) $o;
				if ( isset( $known[ $o ] ) ) {
					$pairs[ $known[ $o ] ] = (string) ( $tr[ $i ] ?? '' );
				}
			}
			if ( isset( Alg_WC_ATCBL_I18n::languages()[ $lang ] ) ) {
				Alg_WC_ATCBL_I18n::save_language( $lang, $pairs );
				delete_transient( 'alg_wc_atcbl_ai_tr_' . get_current_user_id() . '_' . $lang );
			}
			$this->back( 'languages', 'ok', __( 'Translations saved.', 'add-to-cart-button-labels-for-woocommerce' ), array( 'lang' => $lang ) );
		}

		/**
		 * Turn back on the label types that 3.0.0 switched off for stores that had switched the plugin off.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function handle_plugin_off() {
			$this->guard( 'plugin_off' );
			// phpcs:disable WordPress.Security.NonceVerification.Missing -- Nonce and capability checked in guard().
			$m = (array) get_option( 'alg_wc_atcbl_plugin_off_migrated', array() );
			if ( ! empty( $_POST['restore'] ) ) {
				foreach ( (array) ( $m['sections'] ?? array() ) as $id ) {
					update_option( 'alg_wc_add_to_cart_button_labels_' . sanitize_key( $id ) . '_enabled', 'yes' );
				}
				self::flash( 'ok', __( 'Your labels are on again.', 'add-to-cart-button-labels-for-woocommerce' ) );
			}
			$m['notice'] = false;
			update_option( 'alg_wc_atcbl_plugin_off_migrated', $m, false );
			wp_safe_redirect( self::url() );
			exit;
		}

		/*
		 * Helpers used by screens.
		 */

		/**
		 * Names of terms, comma separated.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param array  $ids      Term ids.
		 * @param string $taxonomy Taxonomy.
		 *
		 * @return string
		 */
		public static function term_names( $ids, $taxonomy ) {
			$names = array();
			foreach ( (array) $ids as $id ) {
				$t = get_term( (int) $id, $taxonomy );
				if ( $t && ! is_wp_error( $t ) ) {
					$names[] = $t->name;
				}
			}
			return implode( ', ', $names );
		}

		/**
		 * Preview: the labels a product shows, for a visitor, and which label types set them.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param WC_Product $product Product.
		 * @param string     $visitor `guest`, `role:<role>` or `user:<id>`.
		 * @param bool       $in_cart Treat as already in the cart.
		 *
		 * @return array array( 'single' => array( label, trace ), 'shop' => array( label, trace ) ).
		 */
		public static function preview( $product, $visitor, $in_cart ) {
			$main = alg_wc_atcbl();
			$main->init_shortcodes_and_sections();
			if ( 0 === strpos( $visitor, 'role:' ) ) {
				$main->preview_visitor = array(
					'id'    => 0,
					'roles' => array( substr( $visitor, 5 ) ),
				);
				if ( 'role:guest' !== $visitor ) {
					$main->preview_visitor['id'] = -1; // A logged-in visitor with this role but no chosen account.
				}
			} elseif ( 0 === strpos( $visitor, 'user:' ) && get_userdata( (int) substr( $visitor, 5 ) ) ) {
				$user                  = get_userdata( (int) substr( $visitor, 5 ) );
				$main->preview_visitor = array(
					'id'    => (int) $user->ID,
					'roles' => ( ! empty( $user->roles ) ? array_values( $user->roles ) : array( 'guest' ) ),
				);
			} else {
				$main->preview_visitor = array(
					'id'    => 0,
					'roles' => array( 'guest' ),
				);
			}
			$main->preview_in_cart = (bool) $in_cart;
			$out                   = array();
			foreach ( array(
				'single' => 'single_add_to_cart_text',
				'shop'   => 'add_to_cart_text',
			) as $key => $method ) {
				Alg_WC_ATCBL_Handler::$trace = array();
				$label                       = $product->$method();
				$out[ $key ]                 = array( $label, Alg_WC_ATCBL_Handler::$trace );
			}
			Alg_WC_ATCBL_Handler::$trace = null;
			$main->preview_visitor       = null;
			$main->preview_in_cart       = null;
			return $out;
		}
	}

endif;
