<?php
/**
 * Add to Cart Button Labels for WooCommerce - Admin screens
 *
 * @version 3.0.0
 * @since   3.0.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Add_To_Cart_Button_Labels\Admin
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_ATCBL_Screens' ) ) :

	/**
	 * Alg_WC_ATCBL_Screens class.
	 *
	 * @version 3.0.0
	 * @since   3.0.0
	 */
	class Alg_WC_ATCBL_Screens {

		/**
		 * Admin.
		 *
		 * @var Alg_WC_ATCBL_Admin
		 */
		public $admin;

		/**
		 * Constructor.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param Alg_WC_ATCBL_Admin $admin Admin.
		 */
		public function __construct( $admin ) {
			$this->admin = $admin;
		}

		/**
		 * A GET value.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $key     Key.
		 * @param string $default Default.
		 *
		 * @return string
		 */
		public static function get( $key, $default = '' ) {
			return isset( $_GET[ $key ] ) ? sanitize_text_field( wp_unslash( $_GET[ $key ] ) ) : $default; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only screen state.
		}

		/**
		 * Tabs.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return array
		 */
		public function tabs() {
			return (array) apply_filters(
				'alg_wc_atcbl_tabs',
				array(
					'labels'     => __( 'Labels', 'add-to-cart-button-labels-for-woocommerce' ),
					'types'      => __( 'Product types', 'add-to-cart-button-labels-for-woocommerce' ),
					'categories' => __( 'Categories', 'add-to-cart-button-labels-for-woocommerce' ),
					'tags'       => __( 'Tags', 'add-to-cart-button-labels-for-woocommerce' ),
					'products'   => __( 'Products', 'add-to-cart-button-labels-for-woocommerce' ),
					'roles'      => __( 'Roles', 'add-to-cart-button-labels-for-woocommerce' ),
					'customers'  => __( 'Customers', 'add-to-cart-button-labels-for-woocommerce' ),
					'rules'      => __( 'Rules', 'add-to-cart-button-labels-for-woocommerce' ),
					'preview'    => __( 'Preview', 'add-to-cart-button-labels-for-woocommerce' ),
					'languages'  => __( 'Languages', 'add-to-cart-button-labels-for-woocommerce' ),
					'tools'      => __( 'Tools', 'add-to-cart-button-labels-for-woocommerce' ),
				)
			);
		}

		/**
		 * Current tab.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return string
		 */
		public function tab() {
			$tab = sanitize_key( self::get( 'tab', 'labels' ) );
			return ( isset( $this->tabs()[ $tab ] ) ? $tab : 'labels' );
		}

		/**
		 * Render the screen.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function render() {
			if ( ! current_user_can( Alg_WC_ATCBL_Admin::cap() ) ) {
				wp_die( esc_html__( 'You cannot change button labels.', 'add-to-cart-button-labels-for-woocommerce' ) );
			}
			alg_wc_atcbl()->init_shortcodes_and_sections();
			$tab = $this->tab();
			$this->header( $tab );
			$free = Alg_WC_ATCBL_Admin::is_free();
			echo '<div class="wrap wpf-atc' . ( $free ? ' has-pro-box' : '' ) . '"><hr class="wp-header-end">';
			echo '<div class="wpf-atc-layout"><div class="wpf-atc-main">';
			$flash = Alg_WC_ATCBL_Admin::take_flash();
			if ( $flash ) {
				$this->banner( $flash['type'], esc_html( $flash['text'] ) );
			}
			echo '<main>';
			$method = 'view_' . $tab;
			if ( has_action( 'alg_wc_atcbl_tab_' . $tab ) ) {
				/**
				 * Render a tab (Pro replaces the Rules tab here).
				 *
				 * @since 3.0.0
				 */
				do_action( 'alg_wc_atcbl_tab_' . $tab, $this );
			} elseif ( method_exists( $this, $method ) ) {
				$this->$method();
			}
			echo '</main></div>';
			if ( $free ) {
				$this->pro_box();
			}
			echo '</div></div>';
		}

		/**
		 * Tab groups for the header: group => [ label, tabs ]. Tabs added by the alg_wc_atcbl_tabs filter get a group of their own.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return array
		 */
		public function tab_groups() {
			$tabs   = $this->tabs();
			$groups = array(
				'labels'    => array( __( 'Labels', 'add-to-cart-button-labels-for-woocommerce' ), array( 'labels' ) ),
				'product'   => array( __( 'By product', 'add-to-cart-button-labels-for-woocommerce' ), array( 'types', 'categories', 'tags', 'products' ) ),
				'customer'  => array( __( 'By customer', 'add-to-cart-button-labels-for-woocommerce' ), array( 'roles', 'customers' ) ),
				'rules'     => array( __( 'Rules', 'add-to-cart-button-labels-for-woocommerce' ), array( 'rules' ) ),
				'preview'   => array( __( 'Preview', 'add-to-cart-button-labels-for-woocommerce' ), array( 'preview' ) ),
				'languages' => array( __( 'Languages', 'add-to-cart-button-labels-for-woocommerce' ), array( 'languages' ) ),
				'tools'     => array( __( 'Tools', 'add-to-cart-button-labels-for-woocommerce' ), array( 'tools' ) ),
			);
			$known = array();
			foreach ( $groups as $g => $group ) {
				$groups[ $g ][1] = array_values( array_intersect( $group[1], array_keys( $tabs ) ) );
				$known           = array_merge( $known, $group[1] );
				if ( empty( $groups[ $g ][1] ) ) {
					unset( $groups[ $g ] );
				}
			}
			foreach ( array_diff( array_keys( $tabs ), $known ) as $key ) {
				$groups[ $key ] = array( $tabs[ $key ], array( $key ) );
			}
			return $groups;
		}

		/**
		 * White header bar: logo, name, version, links, and the tabs.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $tab Current tab.
		 */
		public function header( $tab ) {
			$free   = Alg_WC_ATCBL_Admin::is_free();
			$tabs   = $this->tabs();
			$groups = $this->tab_groups();
			$open   = '';
			foreach ( $groups as $g => $group ) {
				if ( in_array( $tab, $group[1], true ) ) {
					$open = $g;
				}
			}
			$pro = ' <span class="wpf-atc-badge">' . esc_html__( 'Pro', 'add-to-cart-button-labels-for-woocommerce' ) . '</span>';
			echo '<div class="wpf-atc-header wpfam-woocommerce-layout__header"><div class="wpf-atc-header__bar">';
			echo '<div class="wpf-atc-header__brand"><img src="' . esc_url( alg_wc_atcbl()->plugin_url() . '/assets/icon.svg' ) . '" width="40" height="40" alt="">';
			echo '<div><strong>' . esc_html( $free ? __( 'Add to Cart Button Text', 'add-to-cart-button-labels-for-woocommerce' ) : __( 'Add to Cart Button Text Pro', 'add-to-cart-button-labels-for-woocommerce' ) ) . '</strong>';
			/* translators: %s: plugin version. */
			echo '<span>' . esc_html( sprintf( __( 'Version %s', 'add-to-cart-button-labels-for-woocommerce' ), ALG_WC_ADD_TO_CART_BUTTON_LABELS_VERSION ) ) . '</span></div></div>';
			echo '<div class="wpf-atc-header__links">' . Alg_WC_ATCBL_AI::pill(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in pill().
			echo '<a href="https://wpfactory.com/docs/add-to-cart-button-text-changer/" target="_blank" rel="noopener">' . esc_html__( 'Documentation', 'add-to-cart-button-labels-for-woocommerce' ) . '</a>';
			echo '<a href="https://wpfactory.com/contact-us/" target="_blank" rel="noopener">' . esc_html__( 'Support', 'add-to-cart-button-labels-for-woocommerce' ) . '</a></div></div>';
			echo '<nav class="wpf-atc-header__tabs" aria-label="' . esc_attr__( 'Add to Cart Labels sections', 'add-to-cart-button-labels-for-woocommerce' ) . '">';
			foreach ( $groups as $g => $group ) {
				printf(
					'<a href="%s" class="%s"%s>%s%s</a>',
					esc_url( Alg_WC_ATCBL_Admin::url( array( 'tab' => $group[1][0] ) ) ),
					esc_attr( $g === $open ? 'current' : '' ),
					( $g === $open && 1 === count( $group[1] ) ? ' aria-current="page"' : '' ),
					esc_html( $group[0] ),
					( $free && 'rules' === $g ? $pro : '' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
				);
			}
			echo '</nav>';
			if ( $open && count( $groups[ $open ][1] ) > 1 ) {
				echo '<nav class="wpf-atc-header__subtabs" aria-label="' . esc_attr( $groups[ $open ][0] ) . '">';
				foreach ( $groups[ $open ][1] as $key ) {
					printf(
						'<a href="%s" class="%s"%s>%s</a>',
						esc_url( Alg_WC_ATCBL_Admin::url( array( 'tab' => $key ) ) ),
						esc_attr( $key === $tab ? 'current' : '' ),
						( $key === $tab ? ' aria-current="page"' : '' ),
						esc_html( $tabs[ $key ] )
					);
				}
				echo '</nav>';
			}
			echo '</div>';
		}

		/**
		 * "Do more with Pro" box (free only).
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function pro_box() {
			echo '<aside class="wpf-atc-pro-box"><h2>' . esc_html__( 'Do more with Pro', 'add-to-cart-button-labels-for-woocommerce' ) . '</h2><ul>';
			foreach ( array(
				__( 'Labels that start and end on a date, or show on chosen days and hours', 'add-to-cart-button-labels-for-woocommerce' ),
				__( 'Labels by the visitor\'s country', 'add-to-cart-button-labels-for-woocommerce' ),
				__( 'Labels by cart total or number of items', 'add-to-cart-button-labels-for-woocommerce' ),
				__( 'A button that opens a link or asks for a quote', 'add-to-cart-button-labels-for-woocommerce' ),
				__( 'Button colour, an icon and an A/B test of two labels', 'add-to-cart-button-labels-for-woocommerce' ),
				__( 'Export and import of all labels and rules', 'add-to-cart-button-labels-for-woocommerce' ),
			) as $item ) {
				echo '<li>' . esc_html( $item ) . '</li>';
			}
			echo '</ul><a class="button button-primary" target="_blank" rel="noopener" href="' . esc_url( Alg_WC_ATCBL_Admin::PRO_URL ) . '">' . esc_html__( 'Get Pro', 'add-to-cart-button-labels-for-woocommerce' ) . '</a></aside>';
		}

		/**
		 * Title row of a section that is all Pro (free): Pro badge and "Unlock with Pro".
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $title Section title.
		 * @param string $lead  Text under the title.
		 * @return string
		 */
		public static function pro_head( $title, $lead = '' ) {
			return '<div class="wpf-atc-card-head"><div><h2>' . esc_html( $title ) . ' <a class="wpf-atc-badge" target="_blank" rel="noopener" href="' . esc_url( Alg_WC_ATCBL_Admin::PRO_URL ) . '">' . esc_html__( 'Pro', 'add-to-cart-button-labels-for-woocommerce' ) . '</a></h2>' .
				( $lead ? '<p>' . esc_html( $lead ) . '</p>' : '' ) . '</div><a class="button" target="_blank" rel="noopener" href="' . esc_url( Alg_WC_ATCBL_Admin::PRO_URL ) . '">' . esc_html__( 'Unlock with Pro', 'add-to-cart-button-labels-for-woocommerce' ) . '</a></div>';
		}

		/**
		 * Banner.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $type ok, info, warn or bad.
		 * @param string $html HTML.
		 */
		public function banner( $type, $html ) {
			echo '<div class="wpf-atc-banner ' . esc_attr( $type ) . '" role="' . ( 'bad' === $type ? 'alert' : 'status' ) . '">' . wp_kses_post( $html ) . '</div>';
		}

		/**
		 * Page head.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $title Title.
		 * @param string $lead  Lead (HTML allowed).
		 */
		public function head( $title, $lead = '' ) {
			echo '<div class="wpf-atc-head"><h1>' . esc_html( $title ) . '</h1>';
			if ( $lead ) {
				echo '<p>' . wp_kses_post( $lead ) . '</p>';
			}
			echo '</div>';
		}

		/**
		 * Start a save form.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $tab Tab.
		 */
		public function form_open( $tab ) {
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="wpf-atc-form">';
			echo '<input type="hidden" name="action" value="alg_wc_atcbl_save"><input type="hidden" name="tab" value="' . esc_attr( $tab ) . '">';
			wp_nonce_field( 'alg_wc_atcbl_save' );
			// Enter in a field saves: the first submit button of a form is the one Enter uses, so it must not be "Remove group".
			echo '<button type="submit" class="wpf-atc-enter" tabindex="-1" aria-hidden="true">' . esc_html__( 'Save labels', 'add-to-cart-button-labels-for-woocommerce' ) . '</button>';
		}

		/**
		 * Switch.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $name  Field name.
		 * @param bool   $on    State.
		 * @param string $label Accessible label.
		 * @param array  $attrs Extra attributes (Pro lock).
		 *
		 * @return string
		 */
		public static function switch_html( $name, $on, $label, $attrs = array() ) {
			$extra = '';
			foreach ( $attrs as $k => $v ) {
				$extra .= ' ' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
			}
			return '<label class="wpf-atc-switch"><input type="checkbox" name="' . esc_attr( $name ) . '" value="yes"' . checked( $on, true, false ) . $extra . ' aria-label="' . esc_attr( $label ) . '"><span class="track"></span><span class="state" data-on="' . esc_attr__( 'On', 'add-to-cart-button-labels-for-woocommerce' ) . '" data-off="' . esc_attr__( 'Off', 'add-to-cart-button-labels-for-woocommerce' ) . '">' .
				esc_html( $on ? __( 'On', 'add-to-cart-button-labels-for-woocommerce' ) : __( 'Off', 'add-to-cart-button-labels-for-woocommerce' ) ) . '</span></label>';
		}

		/**
		 * Card head with the label type's switch.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $section_id Section id.
		 */
		protected function type_switch_card( $section_id ) {
			$s  = alg_wc_atcbl()->section( $section_id );
			$on = $s->is_enabled();
			echo '<section class="wpf-atc-card"><div class="wpf-atc-row"><div class="wpf-atc-label"><strong>' . esc_html(
				sprintf(
					/* translators: %s: label type, e.g. "Categories". */
					__( 'Use %s labels', 'add-to-cart-button-labels-for-woocommerce' ),
					Alg_WC_ATCBL_AI::lower( $s->title )
				)
			) . '</strong><span>' . esc_html( $s->desc ) . '</span></div><div class="wpf-atc-control">' . self::switch_html( 'enabled', $on, $s->title ) . '</div></div></section>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- switch_html() escapes.
		}

		/**
		 * Two label fields (single product page, shop pages).
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $single_name    Field name.
		 * @param string $single_value   Value.
		 * @param string $archive_name   Field name.
		 * @param string $archive_value  Value.
		 * @param string $ph_single      Placeholder.
		 * @param string $ph_archive     Placeholder.
		 */
		public function label_pair( $single_name, $single_value, $archive_name, $archive_value, $ph_single = '', $ph_archive = '' ) {
			$ph_single  = ( '' !== $ph_single ? $ph_single : __( 'Add to cart', 'add-to-cart-button-labels-for-woocommerce' ) );
			$ph_archive = ( '' !== $ph_archive ? $ph_archive : __( 'Add to cart', 'add-to-cart-button-labels-for-woocommerce' ) );
			$id         = 'f' . substr( md5( $single_name ), 0, 8 );
			echo '<div class="wpf-atc-pair">';
			echo '<label for="' . esc_attr( $id ) . 's"><span>' . esc_html__( 'Product page', 'add-to-cart-button-labels-for-woocommerce' ) . '</span>';
			echo '<input type="text" class="wpf-atc-label-input" id="' . esc_attr( $id ) . 's" name="' . esc_attr( $single_name ) . '" value="' . esc_attr( $single_value ) . '" placeholder="' . esc_attr( $ph_single ) . '"></label>';
			echo '<label for="' . esc_attr( $id ) . 'a"><span>' . esc_html__( 'Shop and category pages', 'add-to-cart-button-labels-for-woocommerce' ) . '</span>';
			echo '<input type="text" class="wpf-atc-label-input" id="' . esc_attr( $id ) . 'a" name="' . esc_attr( $archive_name ) . '" value="' . esc_attr( $archive_value ) . '" placeholder="' . esc_attr( $ph_archive ) . '"></label>';
			echo '</div>';
		}

		/**
		 * Chips that insert a product detail into the label field last used.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function chips() {
			$chips = array(
				'[alg_wc_atcbl_product_price]'                     => __( 'Price', 'add-to-cart-button-labels-for-woocommerce' ),
				'[alg_wc_atcbl_product_regular_price]'             => __( 'Regular price', 'add-to-cart-button-labels-for-woocommerce' ),
				'[alg_wc_atcbl_product_saving format="percent"]'   => __( 'Saving %', 'add-to-cart-button-labels-for-woocommerce' ),
				'[alg_wc_atcbl_product_func function="get_name"]'  => __( 'Product name', 'add-to-cart-button-labels-for-woocommerce' ),
				'[alg_wc_atcbl_product_func function="get_stock_quantity"]' => __( 'Stock left', 'add-to-cart-button-labels-for-woocommerce' ),
				'[alg_wc_atcbl_user_name]'                         => __( 'Customer first name', 'add-to-cart-button-labels-for-woocommerce' ),
			);
			echo '<div class="wpf-atc-chips" role="group" aria-label="' . esc_attr__( 'Insert into the label', 'add-to-cart-button-labels-for-woocommerce' ) . '"><span>' . esc_html__( 'Insert:', 'add-to-cart-button-labels-for-woocommerce' ) . '</span>';
			foreach ( $chips as $code => $label ) {
				echo '<button type="button" class="wpf-atc-chip" data-insert="' . esc_attr( $code ) . '">' . esc_html( $label ) . '</button>';
			}
			echo '</div>';
		}

		/**
		 * Save bar.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $extra Extra HTML (escaped by the caller).
		 */
		public function save_bar( $extra = '' ) {
			echo '<div class="wpf-atc-actions"><button type="submit" class="button button-primary">' . esc_html__( 'Save labels', 'add-to-cart-button-labels-for-woocommerce' ) . '</button>' . $extra . '</div></form>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by the caller.
		}

		/*
		 * Labels (landing).
		 */

		/**
		 * Labels: All products, then every label type with its state, in the order they apply.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		protected function view_labels() {
			$m = (array) get_option( 'alg_wc_atcbl_plugin_off_migrated', array() );
			if ( ! empty( $m['notice'] ) ) {
				echo '<div class="wpf-atc-banner warn" role="status"><p>' . esc_html__( 'Your labels were switched off before this update (the old "Enable plugin" setting was off), so they stay off. WooCommerce\'s own button words show in your shop.', 'add-to-cart-button-labels-for-woocommerce' ) . '</p>';
				echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="wpf-atc-inline">';
				wp_nonce_field( 'alg_wc_atcbl_plugin_off' );
				echo '<input type="hidden" name="action" value="alg_wc_atcbl_plugin_off">';
				echo '<button class="button button-primary" name="restore" value="1">' . esc_html__( 'Turn my labels back on', 'add-to-cart-button-labels-for-woocommerce' ) . '</button>';
				echo '<button class="button" name="keep" value="1">' . esc_html__( 'Keep them off', 'add-to-cart-button-labels-for-woocommerce' ) . '</button></form></div>';
			}

			$this->head(
				__( 'Button labels', 'add-to-cart-button-labels-for-woocommerce' ),
				__( 'Change the words on the "Add to cart" button. Start with one label for every product, then add labels for some products or some customers.', 'add-to-cart-button-labels-for-woocommerce' )
			);

			$pre = 'alg_wc_add_to_cart_button_labels_all_products_';
			$this->form_open( 'labels' );
			echo '<section class="wpf-atc-card"><div class="wpf-atc-card-head"><div><h2>' . esc_html__( 'All products', 'add-to-cart-button-labels-for-woocommerce' ) . '</h2><p>' . esc_html__( 'One label for every product in the shop. Leave a field empty to keep WooCommerce\'s own words.', 'add-to-cart-button-labels-for-woocommerce' ) . '</p></div>';
			echo self::switch_html( 'enabled', 'yes' === get_option( $pre . 'enabled', 'no' ), __( 'All products', 'add-to-cart-button-labels-for-woocommerce' ) ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- switch_html() escapes.
			echo '<div class="wpf-atc-card-body">';
			$this->label_pair( 'single', (string) get_option( $pre . 'single', '' ), 'archive', (string) get_option( $pre . 'archive', '' ) );
			$this->chips();
			echo '</div></section>';
			$this->save_bar();

			$this->ai_card( 'labels' );

			// Order.
			echo '<section class="wpf-atc-card"><div class="wpf-atc-card-head"><div><h2>' . esc_html__( 'Which label wins', 'add-to-cart-button-labels-for-woocommerce' ) . '</h2><p>' . esc_html__( 'When a product matches more than one label, the one lower in this list is shown. Use Preview to see the label any product gets.', 'add-to-cart-button-labels-for-woocommerce' ) . '</p></div>';
			echo '<a class="button" href="' . esc_url( Alg_WC_ATCBL_Admin::url( array( 'tab' => 'preview' ) ) ) . '">' . esc_html__( 'Open Preview', 'add-to-cart-button-labels-for-woocommerce' ) . '</a></div>';
			echo '<ol class="wpf-atc-order">';
			$tabs = array(
				'all_products'     => 'labels',
				'per_product_type' => 'types',
				'per_category'     => 'categories',
				'per_tag'          => 'tags',
				'per_product'      => 'products',
				'per_user_role'    => 'roles',
				'per_user'         => 'customers',
			);
			foreach ( alg_wc_atcbl()->sections as $s ) {
				if ( ! isset( $tabs[ $s->id ] ) ) {
					continue;
				}
				$on = $s->is_enabled();
				echo '<li><a href="' . esc_url( Alg_WC_ATCBL_Admin::url( array( 'tab' => $tabs[ $s->id ] ) ) ) . '"><strong>' . esc_html( $s->title ) . '</strong><span>' . esc_html( $s->desc ) . '</span></a>';
				echo '<span class="wpf-atc-state ' . ( $on ? 'on' : 'off' ) . '">' . esc_html( $on ? __( 'On', 'add-to-cart-button-labels-for-woocommerce' ) : __( 'Off', 'add-to-cart-button-labels-for-woocommerce' ) ) . '</span></li>';
			}
			echo '<li><a href="' . esc_url( Alg_WC_ATCBL_Admin::url( array( 'tab' => 'rules' ) ) ) . '"><strong>' . esc_html__( 'Rules', 'add-to-cart-button-labels-for-woocommerce' ) . '</strong><span>' . esc_html__( 'Labels by date and time, country, cart total, with a link, colour or A/B test. Rules win over everything above.', 'add-to-cart-button-labels-for-woocommerce' ) . '</span></a>';
			$rules = (array) apply_filters( 'alg_wc_atcbl_rules_count', null );
			if ( Alg_WC_ATCBL_Admin::pro_on() ) {
				$n = (int) ( $rules[0] ?? 0 );
				/* translators: %d: number of rules. */
				echo '<span class="wpf-atc-state ' . ( $n ? 'on' : 'off' ) . '">' . esc_html( sprintf( _n( '%d rule', '%d rules', $n, 'add-to-cart-button-labels-for-woocommerce' ), $n ) ) . '</span></li>';
			} else {
				echo '<a class="wpf-atc-badge" target="_blank" rel="noopener" href="' . esc_url( Alg_WC_ATCBL_Admin::PRO_URL ) . '">' . esc_html__( 'Pro', 'add-to-cart-button-labels-for-woocommerce' ) . '</a></li>';
			}
			echo '</ol></section>';
		}

		/**
		 * "Suggest labels with AI" card, with the last suggestions.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $tab Tab to come back to.
		 */
		public function ai_card( $tab ) {
			$back  = Alg_WC_ATCBL_Admin::url( array( 'tab' => $tab ) );
			$saved = Alg_WC_ATCBL_AI::saved_suggestions();
			echo '<section class="wpf-atc-card wpf-atc-ai-card"><div class="wpf-atc-card-head"><div><h2>' . esc_html__( 'Suggest labels with AI', 'add-to-cart-button-labels-for-woocommerce' ) . '</h2><p>' . esc_html__( 'Get five short labels written from your product names, prices and stock. Nothing changes until you click Use. No customer data is sent.', 'add-to-cart-button-labels-for-woocommerce' ) . '</p></div></div>';
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="wpf-atc-card-body wpf-atc-ai-form">';
			wp_nonce_field( 'alg_wc_atcbl_ai_suggest' );
			echo '<input type="hidden" name="action" value="alg_wc_atcbl_ai_suggest"><input type="hidden" name="back" value="' . esc_attr( $back ) . '">';
			echo '<label><span>' . esc_html__( 'Labels for', 'add-to-cart-button-labels-for-woocommerce' ) . '</span><select name="target">';
			foreach ( Alg_WC_ATCBL_AI::targets() as $key => $title ) {
				echo '<option value="' . esc_attr( $key ) . '"' . selected( $saved['target'] ?? '', $key, false ) . '>' . esc_html( $title ) . '</option>';
			}
			echo '</select></label>';
			echo '<label><span>' . esc_html__( 'Tone (optional)', 'add-to-cart-button-labels-for-woocommerce' ) . '</span><input type="text" name="tone" maxlength="60" placeholder="' . esc_attr__( 'Friendly, short, luxury...', 'add-to-cart-button-labels-for-woocommerce' ) . '"></label>';
			Alg_WC_ATCBL_AI::button( __( 'Suggest labels', 'add-to-cart-button-labels-for-woocommerce' ), 1 );
			echo '</form>';
			if ( $saved && ! empty( $saved['list'] ) ) {
				$targets = Alg_WC_ATCBL_AI::targets();
				echo '<div class="wpf-atc-card-body"><p class="wpf-atc-mute">' . esc_html(
					sprintf(
						/* translators: %s: where the labels go, e.g. "All products". */
						__( 'Suggestions for: %s', 'add-to-cart-button-labels-for-woocommerce' ),
						( $targets[ $saved['target'] ] ?? $saved['target'] )
					)
				) . '</p><ul class="wpf-atc-suggest">';
				foreach ( $saved['list'] as $i => $s ) {
					echo '<li><div><strong>' . esc_html( $s['single'] ) . '</strong>';
					if ( $s['shop'] && $s['shop'] !== $s['single'] ) {
						/* translators: %s: label on shop pages. */
						echo '<span class="wpf-atc-sub">' . esc_html( sprintf( __( 'Shop pages: %s', 'add-to-cart-button-labels-for-woocommerce' ), $s['shop'] ) ) . '</span>';
					}
					if ( $s['why'] ) {
						echo '<span class="wpf-atc-sub">' . esc_html( $s['why'] ) . '</span>';
					}
					echo '</div><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
					wp_nonce_field( 'alg_wc_atcbl_ai_use' );
					echo '<input type="hidden" name="action" value="alg_wc_atcbl_ai_use"><input type="hidden" name="i" value="' . esc_attr( $i ) . '"><input type="hidden" name="back" value="' . esc_attr( $back ) . '">';
					echo '<button class="button button-small">' . esc_html__( 'Use', 'add-to-cart-button-labels-for-woocommerce' ) . '</button></form></li>';
				}
				echo '</ul></div>';
			}
			echo '</section>';
		}

		/*
		 * Product types.
		 */

		/**
		 * Product types: one row per type, a column per condition.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		protected function view_types() {
			$section = alg_wc_atcbl()->section( 'per_product_type' );
			$this->head(
				__( 'Product types', 'add-to-cart-button-labels-for-woocommerce' ),
				__( 'Labels for each kind of product, and for products on sale, free, without a price, out of stock, on backorder or already in the cart. The more specific label wins: "Already in the cart" first, then out of stock, backorder, no price, free, on sale, then "Any".', 'add-to-cart-button-labels-for-woocommerce' )
			);
			$this->form_open( 'types' );
			$this->type_switch_card( 'per_product_type' );
			$this->chips();
			foreach ( $section->types() as $type => $type_title ) {
				echo '<section class="wpf-atc-card"><details' . ( in_array( $type, array( 'simple', 'variable' ), true ) || $this->type_has_labels( $section, $type ) ? ' open' : '' ) . '><summary><h2>' . esc_html( $type_title ) . '</h2>';
				$count = $this->type_has_labels( $section, $type );
				if ( $count ) {
					/* translators: %d: number of labels. */
					echo '<span class="wpf-atc-state on">' . esc_html( sprintf( _n( '%d label', '%d labels', $count, 'add-to-cart-button-labels-for-woocommerce' ), $count ) ) . '</span>';
				}
				echo '</summary><div class="wpf-atc-table-wrap"><table class="wpf-atc-table wpf-atc-type-table"><thead><tr><th scope="col">' . esc_html__( 'When the product is', 'add-to-cart-button-labels-for-woocommerce' ) . '</th><th scope="col">' . esc_html__( 'Product page', 'add-to-cart-button-labels-for-woocommerce' ) . '</th><th scope="col">' . esc_html__( 'Shop and category pages', 'add-to-cart-button-labels-for-woocommerce' ) . '</th></tr></thead><tbody>';
				foreach ( $section->conditions() as $cond => $cond_title ) {
					$has_s = $section->has_field( $type, $cond, 'single' );
					$has_a = $section->has_field( $type, $cond, 'archives' );
					if ( ! $has_s && ! $has_a ) {
						continue;
					}
					echo '<tr><th scope="row">' . esc_html( $cond_title ) . '</th>';
					foreach ( array( 'single', 'archives' ) as $view ) {
						echo '<td><span class="wpf-atc-m" aria-hidden="true">' . esc_html( 'single' === $view ? __( 'Product page', 'add-to-cart-button-labels-for-woocommerce' ) : __( 'Shop and category pages', 'add-to-cart-button-labels-for-woocommerce' ) ) . '</span>';
						if ( $section->has_field( $type, $cond, $view ) ) {
							$key = Alg_WC_ATCBL_Per_Product_Type::option_key( $view, $type, $cond );
							echo '<input type="text" class="wpf-atc-label-input" name="l[' . esc_attr( $key ) . ']" value="' . esc_attr( (string) get_option( $key, '' ) ) . '" placeholder="' . esc_attr( '' === $cond ? $section->placeholder( $type, $view ) : __( 'Same as "Any"', 'add-to-cart-button-labels-for-woocommerce' ) ) . '" aria-label="' . esc_attr( $type_title . ', ' . $cond_title . ', ' . ( 'single' === $view ? __( 'Product page', 'add-to-cart-button-labels-for-woocommerce' ) : __( 'Shop and category pages', 'add-to-cart-button-labels-for-woocommerce' ) ) ) . '">';
						} else {
							echo '<span class="wpf-atc-mute" title="' . esc_attr__( 'WooCommerce shows no button here.', 'add-to-cart-button-labels-for-woocommerce' ) . '">-</span>';
						}
						echo '</td>';
					}
					echo '</tr>';
				}
				echo '</tbody></table></div></details></section>';
			}
			$this->save_bar();
		}

		/**
		 * Number of labels saved for a product type.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param Alg_WC_ATCBL_Per_Product_Type $section Section.
		 * @param string                        $type    Type.
		 *
		 * @return int
		 */
		protected function type_has_labels( $section, $type ) {
			$n = 0;
			foreach ( array_keys( $section->conditions() ) as $cond ) {
				foreach ( array( 'single', 'archives' ) as $view ) {
					if ( $section->has_field( $type, $cond, $view ) && '' !== (string) get_option( Alg_WC_ATCBL_Per_Product_Type::option_key( $view, $type, $cond ), '' ) ) {
						++$n;
					}
				}
			}
			return $n;
		}

		/*
		 * Grouped label types.
		 */

		/**
		 * Choices for a grouped tab's picker.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $tab Tab.
		 *
		 * @return array value => name.
		 */
		protected function choices( $tab ) {
			if ( 'categories' === $tab || 'tags' === $tab ) {
				$terms = get_terms(
					array(
						'taxonomy'   => ( 'categories' === $tab ? 'product_cat' : 'product_tag' ),
						'hide_empty' => false,
						'orderby'    => 'name',
					)
				);
				$out   = array();
				foreach ( ( is_wp_error( $terms ) ? array() : $terms ) as $t ) {
					$out[ (string) $t->term_id ] = $t->name;
				}
				return $out;
			}
			if ( 'roles' === $tab ) {
				global $wp_roles;
				$out = array( 'guest' => __( 'Not logged in (guests)', 'add-to-cart-button-labels-for-woocommerce' ) );
				foreach ( apply_filters( 'editable_roles', $wp_roles->roles ) as $key => $role ) { // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WordPress core filter.
					$out[ $key ] = translate_user_role( $role['name'] );
				}
				return $out;
			}
			return array();
		}

		/**
		 * Categories, tags, roles and customers: groups added in place.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $tab Tab.
		 */
		protected function view_groups( $tab ) {
			$c       = Alg_WC_ATCBL_Admin::grouped_types()[ $tab ];
			$section = alg_wc_atcbl()->section( $c['section'] );
			$leads   = array(
				'categories' => __( 'A label for every product in the chosen categories. A product in two categories gets the label of the first group that matches.', 'add-to-cart-button-labels-for-woocommerce' ),
				'tags'       => __( 'A label for every product with the chosen tags. A product with two tags gets the label of the first group that matches.', 'add-to-cart-button-labels-for-woocommerce' ),
				'roles'      => __( 'A label for visitors with the chosen roles, for example wholesale customers, or for visitors who are not logged in.', 'add-to-cart-button-labels-for-woocommerce' ),
				'customers'  => __( 'A label for chosen customers, or for visitors who are not logged in.', 'add-to-cart-button-labels-for-woocommerce' ),
			);
			$pick    = array(
				'categories' => __( 'Categories', 'add-to-cart-button-labels-for-woocommerce' ),
				'tags'       => __( 'Tags', 'add-to-cart-button-labels-for-woocommerce' ),
				'roles'      => __( 'Roles', 'add-to-cart-button-labels-for-woocommerce' ),
				'customers'  => __( 'Customers', 'add-to-cart-button-labels-for-woocommerce' ),
			);
			$this->head( $section->title, $leads[ $tab ] );
			$this->form_open( $tab );
			$this->type_switch_card( $c['section'] );
			$this->chips();
			$choices = $this->choices( $tab );
			$added   = (int) self::get( 'added', '0' );
			foreach ( Alg_WC_ATCBL_Admin::read_groups( $tab ) as $i => $g ) {
				$names = $this->group_names( $tab, $g['ids'], $choices );
				echo '<section class="wpf-atc-card wpf-atc-group" id="group-' . esc_attr( $i ) . '"><details' . ( ( $added === $i || empty( $g['ids'] ) || count( Alg_WC_ATCBL_Admin::read_groups( $tab ) ) <= 3 ) ? ' open' : '' ) . '><summary>';
				/* translators: %d: group number. */
				echo '<h2>' . esc_html( sprintf( __( 'Group %d', 'add-to-cart-button-labels-for-woocommerce' ), $i ) ) . '</h2>';
				echo '<span class="wpf-atc-sub">' . esc_html( $names ? $names : __( 'Nothing chosen yet', 'add-to-cart-button-labels-for-woocommerce' ) ) . '</span>';
				if ( 'no' === $g['enabled'] ) {
					echo '<span class="wpf-atc-state off">' . esc_html__( 'Off', 'add-to-cart-button-labels-for-woocommerce' ) . '</span>';
				}
				echo '</summary><div class="wpf-atc-card-body">';
				echo '<div class="wpf-atc-row"><div class="wpf-atc-label"><label>' . esc_html__( 'This group is on', 'add-to-cart-button-labels-for-woocommerce' ) . '</label></div><div class="wpf-atc-control">' . self::switch_html( 'g[' . $i . '][enabled]', 'no' !== $g['enabled'], __( 'This group is on', 'add-to-cart-button-labels-for-woocommerce' ) ) . '</div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- switch_html() escapes.
				echo '<label class="wpf-atc-field"><span>' . esc_html( $pick[ $tab ] ) . '</span>';
				if ( 'customers' === $tab ) {
					echo '<select class="wc-customer-search" multiple="multiple" style="width:100%" name="g[' . esc_attr( $i ) . '][ids][]" data-placeholder="' . esc_attr__( 'Search customers by name or email', 'add-to-cart-button-labels-for-woocommerce' ) . '" data-allow_clear="true">';
					foreach ( $g['ids'] as $uid ) {
						$user = ( 'guest' !== $uid ? get_userdata( (int) $uid ) : false );
						if ( $user ) {
							echo '<option value="' . esc_attr( $user->ID ) . '" selected>' . esc_html( $user->display_name . ' (' . $user->user_email . ')' ) . '</option>';
						}
					}
					echo '</select></label>';
					echo '<label class="wpf-atc-check"><input type="checkbox" name="g[' . esc_attr( $i ) . '][guest]" value="1"' . checked( in_array( 'guest', $g['ids'], true ), true, false ) . '> ' . esc_html__( 'Also visitors who are not logged in', 'add-to-cart-button-labels-for-woocommerce' ) . '</label>';
				} else {
					echo '<select class="wc-enhanced-select" multiple="multiple" style="width:100%" name="g[' . esc_attr( $i ) . '][ids][]" data-placeholder="' . esc_attr__( 'Choose...', 'add-to-cart-button-labels-for-woocommerce' ) . '">';
					foreach ( $choices as $v => $name ) {
						echo '<option value="' . esc_attr( $v ) . '"' . selected( in_array( (string) $v, array_map( 'strval', $g['ids'] ), true ), true, false ) . '>' . esc_html( $name ) . '</option>';
					}
					echo '</select></label>';
				}
				$this->label_pair( 'g[' . $i . '][single]', $g['single'], 'g[' . $i . '][archive]', $g['archive'] );
				echo '<p class="wpf-atc-mute">' . esc_html__( 'Leave a label empty to let the next group or label type decide.', 'add-to-cart-button-labels-for-woocommerce' ) . '</p>';
				echo '<div class="wpf-atc-row-actions"><button type="submit" class="button-link wpf-atc-danger" name="remove_group" value="' . esc_attr( $i ) . '" data-confirm="' . esc_attr__( 'Remove this group and its labels?', 'add-to-cart-button-labels-for-woocommerce' ) . '">' . esc_html__( 'Remove group', 'add-to-cart-button-labels-for-woocommerce' ) . '</button></div>';
				echo '</div></details></section>';
			}
			$this->save_bar( '<button type="submit" class="button" name="add_group" value="1">' . esc_html__( 'Add group', 'add-to-cart-button-labels-for-woocommerce' ) . '</button>' );
		}

		/**
		 * Names of a group's choices.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $tab     Tab.
		 * @param array  $ids     Ids.
		 * @param array  $choices Choices.
		 *
		 * @return string
		 */
		protected function group_names( $tab, $ids, $choices ) {
			$names = array();
			foreach ( $ids as $id ) {
				if ( 'customers' === $tab ) {
					if ( 'guest' === $id ) {
						$names[] = __( 'Guests', 'add-to-cart-button-labels-for-woocommerce' );
					} else {
						$u = get_userdata( (int) $id );
						if ( $u ) {
							$names[] = $u->display_name;
						}
					}
				} elseif ( isset( $choices[ (string) $id ] ) ) {
					$names[] = $choices[ (string) $id ];
				}
			}
			$more = count( $names ) - 4;
			$text = implode( ', ', array_slice( $names, 0, 4 ) );
			if ( $more > 0 ) {
				/* translators: %d: number of more items. */
				$text .= ' ' . sprintf( _n( 'and %d more', 'and %d more', $more, 'add-to-cart-button-labels-for-woocommerce' ), $more );
			}
			return $text;
		}

		/**
		 * Categories.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		protected function view_categories() {
			$this->view_groups( 'categories' );
		}

		/**
		 * Tags.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		protected function view_tags() {
			$this->view_groups( 'tags' );
		}

		/**
		 * Roles.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		protected function view_roles() {
			$this->view_groups( 'roles' );
		}

		/**
		 * Customers.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		protected function view_customers() {
			$this->view_groups( 'customers' );
		}

		/*
		 * Products.
		 */

		/**
		 * Products with their own label.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		protected function view_products() {
			$this->head(
				__( 'Products', 'add-to-cart-button-labels-for-woocommerce' ),
				__( 'A label for one product. Set it in the "Add to cart button" box on the product\'s edit screen, in Quick Edit on the Products list, or with the CSV importer.', 'add-to-cart-button-labels-for-woocommerce' )
			);
			$this->form_open( 'products' );
			$this->type_switch_card( 'per_product' );
			$this->save_bar();
			$page = max( 1, (int) self::get( 'paged', '1' ) );
			$q    = new WP_Query(
				array(
					'post_type'      => 'product',
					'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
					'posts_per_page' => 20,
					'paged'          => $page,
					'orderby'        => 'title',
					'order'          => 'ASC',
					'no_found_rows'  => false,
					'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Admin list of products with a label.
						'relation' => 'OR',
						array(
							'key'     => '_alg_wc_add_to_cart_button_labels_single',
							'value'   => '',
							'compare' => '!=',
						),
						array(
							'key'     => '_alg_wc_add_to_cart_button_labels_archive',
							'value'   => '',
							'compare' => '!=',
						),
					),
				)
			);
			echo '<section class="wpf-atc-card"><div class="wpf-atc-card-head"><div><h2>' . esc_html(
				sprintf(
					/* translators: %d: number of products. */
					_n( '%d product has its own label', '%d products have their own label', (int) $q->found_posts, 'add-to-cart-button-labels-for-woocommerce' ),
					(int) $q->found_posts
				)
			) . '</h2></div><a class="button" href="' . esc_url( admin_url( 'edit.php?post_type=product' ) ) . '">' . esc_html__( 'Go to Products', 'add-to-cart-button-labels-for-woocommerce' ) . '</a></div>';
			if ( ! $q->have_posts() ) {
				echo '<div class="wpf-atc-empty"><p>' . esc_html__( 'No product has its own label yet. Open a product and fill in the "Add to cart button" box.', 'add-to-cart-button-labels-for-woocommerce' ) . '</p></div>';
			} else {
				echo '<div class="wpf-atc-table-wrap"><table class="wpf-atc-table"><thead><tr><th scope="col">' . esc_html__( 'Product', 'add-to-cart-button-labels-for-woocommerce' ) . '</th><th scope="col">' . esc_html__( 'Product page', 'add-to-cart-button-labels-for-woocommerce' ) . '</th><th scope="col">' . esc_html__( 'Shop and category pages', 'add-to-cart-button-labels-for-woocommerce' ) . '</th></tr></thead><tbody>';
				foreach ( $q->posts as $p ) {
					echo '<tr><td><a href="' . esc_url( (string) get_edit_post_link( $p->ID ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></td>';
					echo '<td>' . esc_html( (string) get_post_meta( $p->ID, '_alg_wc_add_to_cart_button_labels_single', true ) ) . '</td>';
					echo '<td>' . esc_html( (string) get_post_meta( $p->ID, '_alg_wc_add_to_cart_button_labels_archive', true ) ) . '</td></tr>';
				}
				echo '</tbody></table></div>';
				if ( $q->max_num_pages > 1 ) {
					echo '<nav class="wpf-atc-pages">';
					for ( $n = 1; $n <= $q->max_num_pages; $n++ ) {
						echo ( $n === $page ? '<span aria-current="page">' . esc_html( $n ) . '</span>' : '<a href="' . esc_url( Alg_WC_ATCBL_Admin::url( array( 'tab' => 'products', 'paged' => $n ) ) ) . '">' . esc_html( $n ) . '</a>' ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound -- Short args.
					}
					echo '</nav>';
				}
			}
			echo '</section>';
		}

		/*
		 * Rules (Pro).
		 */

		/**
		 * Rules, shown locked when Pro is not active (Pro renders this tab itself).
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		protected function view_rules() {
			$this->head(
				__( 'Rules', 'add-to-cart-button-labels-for-woocommerce' ),
				__( 'Rules set a label for the products and visitors you choose, and win over every other label.', 'add-to-cart-button-labels-for-woocommerce' )
			);
			$attrs = Alg_WC_ATCBL_Admin::pro_attributes();
			$dis   = '';
			foreach ( $attrs as $k => $v ) {
				$dis .= ' ' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
			}
			echo '<section class="wpf-atc-card wpf-atc-locked">' . self::pro_head( __( 'Example rule: Black Friday', 'add-to-cart-button-labels-for-woocommerce' ), __( 'Rules come with Pro.', 'add-to-cart-button-labels-for-woocommerce' ) ) . '<div class="wpf-atc-card-body">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in pro_head().
			$rows = array(
				__( 'Label', 'add-to-cart-button-labels-for-woocommerce' )            => __( 'Grab the deal: [alg_wc_atcbl_product_saving format="percent"] off', 'add-to-cart-button-labels-for-woocommerce' ),
				__( 'From', 'add-to-cart-button-labels-for-woocommerce' )             => '2027-11-26 00:00',
				__( 'Until', 'add-to-cart-button-labels-for-woocommerce' )            => '2027-11-29 23:59',
				__( 'Countries', 'add-to-cart-button-labels-for-woocommerce' )        => __( 'United States, Canada', 'add-to-cart-button-labels-for-woocommerce' ),
				__( 'Cart total at least', 'add-to-cart-button-labels-for-woocommerce' ) => '50',
				__( 'Button goes to', 'add-to-cart-button-labels-for-woocommerce' )   => __( 'Add to cart (WooCommerce default)', 'add-to-cart-button-labels-for-woocommerce' ),
				__( 'Button colour', 'add-to-cart-button-labels-for-woocommerce' )    => '#B3261E',
				__( 'A/B test label', 'add-to-cart-button-labels-for-woocommerce' )   => __( 'Shop the sale', 'add-to-cart-button-labels-for-woocommerce' ),
			);
			echo '<div class="wpf-atc-fields">';
			foreach ( $rows as $label => $value ) {
				echo '<label class="wpf-atc-field"><span>' . esc_html( $label ) . '</span><input type="text" value="' . esc_attr( $value ) . '"' . $dis . '></label>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $dis is escaped above.
			}
			echo '</div></div></section>';
			echo '<section class="wpf-atc-card"><div class="wpf-atc-card-head"><div><h2>' . esc_html__( 'What rules add', 'add-to-cart-button-labels-for-woocommerce' ) . '</h2></div></div><ul class="wpf-atc-list">';
			foreach ( array(
				__( 'Labels that start and end on a date and time, or show on chosen days and hours.', 'add-to-cart-button-labels-for-woocommerce' ),
				__( 'Labels by the visitor\'s country.', 'add-to-cart-button-labels-for-woocommerce' ),
				__( 'Labels by cart total or number of items in the cart.', 'add-to-cart-button-labels-for-woocommerce' ),
				__( 'A button that opens a link, in the same or a new tab, or asks for a quote by email.', 'add-to-cart-button-labels-for-woocommerce' ),
				__( 'Button colour and an icon.', 'add-to-cart-button-labels-for-woocommerce' ),
				__( 'A/B test of two labels, with adds to cart counted in your store (no outside service).', 'add-to-cart-button-labels-for-woocommerce' ),
				__( 'Export and import all labels and rules as a file, to copy them to another store.', 'add-to-cart-button-labels-for-woocommerce' ),
			) as $item ) {
				echo '<li>' . esc_html( $item ) . '</li>';
			}
			echo '</ul></section>';
		}

		/*
		 * Preview.
		 */

		/**
		 * Preview: the label a product gets, for a visitor, and what set it.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		protected function view_preview() {
			$this->head(
				__( 'Preview', 'add-to-cart-button-labels-for-woocommerce' ),
				__( 'Pick a product and a visitor to see the button label they get, and which setting decided it.', 'add-to-cart-button-labels-for-woocommerce' )
			);
			$pid     = absint( self::get( 'product', '0' ) );
			$visitor = sanitize_text_field( self::get( 'visitor', 'role:guest' ) );
			$in_cart = ( '1' === self::get( 'in_cart', '0' ) );
			$product = ( $pid ? wc_get_product( $pid ) : false );

			echo '<form method="get" action="' . esc_url( admin_url( 'admin.php' ) ) . '" class="wpf-atc-card wpf-atc-preview-form"><input type="hidden" name="page" value="' . esc_attr( Alg_WC_ATCBL_Admin::PAGE ) . '"><input type="hidden" name="tab" value="preview">';
			echo '<label class="wpf-atc-field"><span>' . esc_html__( 'Product', 'add-to-cart-button-labels-for-woocommerce' ) . '</span><select class="wc-product-search" style="width:100%" name="product" data-placeholder="' . esc_attr__( 'Search for a product', 'add-to-cart-button-labels-for-woocommerce' ) . '" data-action="woocommerce_json_search_products_and_variations">';
			if ( $product ) {
				echo '<option value="' . esc_attr( $pid ) . '" selected>' . esc_html( wp_strip_all_tags( $product->get_formatted_name() ) ) . '</option>';
			}
			echo '</select></label>';
			echo '<label class="wpf-atc-field"><span>' . esc_html__( 'Visitor', 'add-to-cart-button-labels-for-woocommerce' ) . '</span><select name="visitor">';
			foreach ( $this->choices( 'roles' ) as $role => $name ) {
				/* translators: %s: role name. */
				$text = ( 'guest' === $role ? $name : sprintf( __( 'Logged in as %s', 'add-to-cart-button-labels-for-woocommerce' ), $name ) );
				echo '<option value="' . esc_attr( 'role:' . $role ) . '"' . selected( $visitor, 'role:' . $role, false ) . '>' . esc_html( $text ) . '</option>';
			}
			foreach ( Alg_WC_ATCBL_Admin::read_groups( 'customers' ) as $g ) {
				foreach ( $g['ids'] as $uid ) {
					$u = ( 'guest' !== $uid ? get_userdata( (int) $uid ) : false );
					if ( $u ) {
						/* translators: %s: customer name. */
						echo '<option value="' . esc_attr( 'user:' . $u->ID ) . '"' . selected( $visitor, 'user:' . $u->ID, false ) . '>' . esc_html( sprintf( __( 'Customer: %s', 'add-to-cart-button-labels-for-woocommerce' ), $u->display_name ) ) . '</option>';
					}
				}
			}
			echo '</select></label>';
			echo '<label class="wpf-atc-check"><input type="checkbox" name="in_cart" value="1"' . checked( $in_cart, true, false ) . '> ' . esc_html__( 'The product is already in the cart', 'add-to-cart-button-labels-for-woocommerce' ) . '</label>';
			echo '<div class="wpf-atc-actions"><button class="button button-primary">' . esc_html__( 'Show label', 'add-to-cart-button-labels-for-woocommerce' ) . '</button></div></form>';

			if ( ! $product ) {
				return;
			}
			$result = Alg_WC_ATCBL_Admin::preview( $product, $visitor, $in_cart );
			echo '<section class="wpf-atc-card"><div class="wpf-atc-tiles">';
			foreach ( array(
				'single' => __( 'Product page', 'add-to-cart-button-labels-for-woocommerce' ),
				'shop'   => __( 'Shop and category pages', 'add-to-cart-button-labels-for-woocommerce' ),
			) as $key => $title ) {
				list( $label, $trace ) = $result[ $key ];
				echo '<div class="wpf-atc-tile"><span class="wpf-atc-mute">' . esc_html( $title ) . '</span><span class="wpf-atc-fake-btn">' . wp_kses_post( $label ) . '</span>';
				if ( empty( $trace ) ) {
					echo '<span class="wpf-atc-sub">' . esc_html__( 'WooCommerce\'s own words: no label matched.', 'add-to-cart-button-labels-for-woocommerce' ) . '</span>';
				} else {
					$last = end( $trace );
					/* translators: %s: label type, e.g. "Categories". */
					echo '<span class="wpf-atc-sub"><strong>' . esc_html( sprintf( __( 'Set by: %s', 'add-to-cart-button-labels-for-woocommerce' ), $last['title'] ) ) . '</strong></span>';
					if ( count( $trace ) > 1 ) {
						$under = array();
						foreach ( array_slice( $trace, 0, -1 ) as $t ) {
							$under[] = $t['title'] . ': "' . wp_strip_all_tags( $t['label'] ) . '"';
						}
						/* translators: %s: list of label types and labels. */
						echo '<span class="wpf-atc-sub">' . esc_html( sprintf( __( 'Also matched, but lower in the order: %s', 'add-to-cart-button-labels-for-woocommerce' ), implode( '; ', $under ) ) ) . '</span>';
					}
				}
				echo '</div>';
			}
			echo '</div></section>';
		}

		/*
		 * Languages.
		 */

		/**
		 * Languages: translations of every label, by hand or with AI.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		protected function view_languages() {
			$this->head(
				__( 'Languages', 'add-to-cart-button-labels-for-woocommerce' ),
				__( 'Show your labels in each visitor\'s language. Works with WPML and Polylang.', 'add-to-cart-button-labels-for-woocommerce' )
			);
			$langs = Alg_WC_ATCBL_I18n::languages();
			if ( empty( $langs ) ) {
				echo '<section class="wpf-atc-card"><div class="wpf-atc-empty"><h2>' . esc_html__( 'No language plugin found', 'add-to-cart-button-labels-for-woocommerce' ) . '</h2><p>' . esc_html__( 'Install WPML or Polylang to translate labels here. Without one, you can still write a label in two languages with the language shortcode:', 'add-to-cart-button-labels-for-woocommerce' ) . '</p>';
				echo '<p><code>[alg_wc_atcbl_translate lang="de"]In den Warenkorb[/alg_wc_atcbl_translate][alg_wc_atcbl_translate not_lang="de"]Add to cart[/alg_wc_atcbl_translate]</code></p></div></section>';
				return;
			}
			$default = Alg_WC_ATCBL_I18n::default_language();
			$lang    = sanitize_key( self::get( 'lang', '' ) );
			if ( ! isset( $langs[ $lang ] ) || $lang === $default ) {
				$others = array_diff( array_keys( $langs ), array( $default ) );
				$lang   = (string) reset( $others );
			}
			$labels = Alg_WC_ATCBL_I18n::all_labels();
			echo '<nav class="wpf-atc-seg" aria-label="' . esc_attr__( 'Language', 'add-to-cart-button-labels-for-woocommerce' ) . '">';
			foreach ( $langs as $code => $name ) {
				if ( $code === $default ) {
					continue;
				}
				echo '<a class="' . ( $code === $lang ? 'on' : '' ) . '"' . ( $code === $lang ? ' aria-current="page"' : '' ) . ' href="' . esc_url( Alg_WC_ATCBL_Admin::url( array( 'tab' => 'languages', 'lang' => $code ) ) ) . '">' . esc_html( $name ) . '</a>'; // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound -- Short args.
			}
			echo '</nav>';
			if ( '' === $lang ) {
				return;
			}
			if ( empty( $labels ) ) {
				echo '<section class="wpf-atc-card"><div class="wpf-atc-empty"><p>' . esc_html__( 'No labels to translate yet. Add labels first.', 'add-to-cart-button-labels-for-woocommerce' ) . '</p></div></section>';
				return;
			}
			$saved = Alg_WC_ATCBL_I18n::translations()[ $lang ] ?? array();
			$draft = Alg_WC_ATCBL_AI::draft_translations( $lang );
			echo '<section class="wpf-atc-card wpf-atc-ai-card"><div class="wpf-atc-card-head"><div><h2>' . esc_html(
				sprintf(
					/* translators: %s: language name. */
					__( 'Translate into %s', 'add-to-cart-button-labels-for-woocommerce' ),
					$langs[ $lang ]
				)
			) . '</h2><p>' . esc_html__( 'Empty fields show the label as written. Product labels are translated with each product in your language plugin.', 'add-to-cart-button-labels-for-woocommerce' ) . '</p></div>';
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
			wp_nonce_field( 'alg_wc_atcbl_ai_translate' );
			echo '<input type="hidden" name="action" value="alg_wc_atcbl_ai_translate"><input type="hidden" name="lang" value="' . esc_attr( $lang ) . '">';
			$todo = count( array_filter( $labels, function ( $l ) use ( $saved ) { // phpcs:ignore Generic.WhiteSpace.ScopeIndent.Incorrect -- Inline closure.
				return empty( $saved[ $l ] );
			} ) );
			Alg_WC_ATCBL_AI::button( __( 'Fill empty fields with AI', 'add-to-cart-button-labels-for-woocommerce' ), max( 1, (int) ceil( min( 80, $todo ) / 40 ) ) );
			echo '</form></div>';
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
			wp_nonce_field( 'alg_wc_atcbl_translations' );
			echo '<input type="hidden" name="action" value="alg_wc_atcbl_translations"><input type="hidden" name="lang" value="' . esc_attr( $lang ) . '">';
			echo '<div class="wpf-atc-table-wrap"><table class="wpf-atc-table"><thead><tr><th scope="col">' . esc_html__( 'Label', 'add-to-cart-button-labels-for-woocommerce' ) . '</th><th scope="col">' . esc_html( $langs[ $lang ] ) . '</th></tr></thead><tbody>';
			foreach ( $labels as $i => $label ) {
				$value = ( $saved[ $label ] ?? ( $draft[ $label ] ?? '' ) );
				$is_ai = ( empty( $saved[ $label ] ) && ! empty( $draft[ $label ] ) );
				echo '<tr><td>' . esc_html( $label ) . '<input type="hidden" name="o[' . esc_attr( $i ) . ']" value="' . esc_attr( $label ) . '"></td>';
				echo '<td><input type="text" class="wpf-atc-label-input' . ( $is_ai ? ' is-ai' : '' ) . '" name="t[' . esc_attr( $i ) . ']" value="' . esc_attr( $value ) . '" aria-label="' . esc_attr( $label ) . '">';
				if ( $is_ai ) {
					echo '<span class="wpf-atc-sub">' . esc_html__( 'Written by AI, not saved yet', 'add-to-cart-button-labels-for-woocommerce' ) . '</span>';
				}
				echo '</td></tr>';
			}
			echo '</tbody></table></div>';
			echo '<div class="wpf-atc-actions"><button class="button button-primary">' . esc_html__( 'Save translations', 'add-to-cart-button-labels-for-woocommerce' ) . '</button></div></form></section>';
		}

		/*
		 * Tools.
		 */

		/**
		 * Tools: reset, and Pro export/import.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		protected function view_tools() {
			$this->head( __( 'Tools', 'add-to-cart-button-labels-for-woocommerce' ) );
			/**
			 * Tools cards added by Pro (export and import).
			 *
			 * @since 3.0.0
			 */
			if ( has_action( 'alg_wc_atcbl_tools' ) ) {
				do_action( 'alg_wc_atcbl_tools', $this );
			} else {
				echo '<section class="wpf-atc-card wpf-atc-locked">' . self::pro_head( __( 'Export and import labels', 'add-to-cart-button-labels-for-woocommerce' ), __( 'Save all labels and rules to a file, and load them in another store.', 'add-to-cart-button-labels-for-woocommerce' ) ) . '</section>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in pro_head().
			}
			echo '<section class="wpf-atc-card"><div class="wpf-atc-card-head"><div><h2>' . esc_html__( 'Reset labels', 'add-to-cart-button-labels-for-woocommerce' ) . '</h2><p>' . esc_html__( 'Delete every label of one type. WooCommerce\'s own words show again. Product labels are kept.', 'add-to-cart-button-labels-for-woocommerce' ) . '</p></div></div>';
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="wpf-atc-card-body wpf-atc-inline">';
			wp_nonce_field( 'alg_wc_atcbl_reset' );
			echo '<input type="hidden" name="action" value="alg_wc_atcbl_reset"><label><span class="screen-reader-text">' . esc_html__( 'Labels to delete', 'add-to-cart-button-labels-for-woocommerce' ) . '</span><select name="what">';
			foreach ( alg_wc_atcbl()->sections as $s ) {
				if ( 'per_product' !== $s->id ) {
					echo '<option value="' . esc_attr( $s->id ) . '">' . esc_html( $s->title ) . '</option>';
				}
			}
			echo '</select></label><label class="wpf-atc-check"><input type="checkbox" name="confirm" value="1" required> ' . esc_html__( 'Yes, delete these labels', 'add-to-cart-button-labels-for-woocommerce' ) . '</label>';
			echo '<button class="button wpf-atc-danger">' . esc_html__( 'Delete labels', 'add-to-cart-button-labels-for-woocommerce' ) . '</button></form></section>';
		}
	}

endif;
