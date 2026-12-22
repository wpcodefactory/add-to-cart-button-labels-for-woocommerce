<?php
/**
 * Add to Cart Button Labels for WooCommerce - Product fields: edit screen box, Quick Edit, CSV import and export
 *
 * The box keeps the 2.x field names, nonce and meta keys. 3.0.0 shows it always (2.x showed it only while
 * "Products" labels were on), with a note when they are off.
 *
 * @version 3.0.0
 * @since   1.3.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Add_To_Cart_Button_Labels\Admin
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_ATCBL_Product_Fields' ) ) :

	/**
	 * Alg_WC_ATCBL_Product_Fields class.
	 *
	 * @version 3.0.0
	 * @since   1.3.0
	 */
	class Alg_WC_ATCBL_Product_Fields {

		/**
		 * Meta keys: column => meta key.
		 */
		const META = array(
			'single'  => '_alg_wc_add_to_cart_button_labels_single',
			'archive' => '_alg_wc_add_to_cart_button_labels_archive',
		);

		/**
		 * Constructor.
		 *
		 * @version 3.0.0
		 * @since   1.3.0
		 */
		public function __construct() {
			if ( is_admin() ) {
				add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
				add_action( 'save_post_product', array( $this, 'save_meta_box' ), PHP_INT_MAX );
				add_action( 'woocommerce_product_quick_edit_end', array( $this, 'quick_edit_fields' ) );
				add_action( 'woocommerce_product_quick_edit_save', array( $this, 'quick_edit_save' ) );
				add_action( 'manage_product_posts_custom_column', array( $this, 'quick_edit_data' ), 10, 2 );
			}
			// CSV export and import (WooCommerce > Products > Export / Import).
			add_filter( 'woocommerce_product_export_column_names', array( $this, 'csv_columns' ) );
			add_filter( 'woocommerce_product_export_product_default_columns', array( $this, 'csv_columns' ) );
			add_filter( 'woocommerce_product_export_product_column_alg_atc_label_single', array( $this, 'csv_export_single' ), 10, 2 );
			add_filter( 'woocommerce_product_export_product_column_alg_atc_label_archive', array( $this, 'csv_export_archive' ), 10, 2 );
			add_filter( 'woocommerce_csv_product_import_mapping_options', array( $this, 'csv_columns' ) );
			add_filter( 'woocommerce_csv_product_import_mapping_default_columns', array( $this, 'csv_default_mapping' ) );
			add_action( 'woocommerce_product_import_inserted_product_object', array( $this, 'csv_import' ), 10, 2 );
		}

		/**
		 * Clean a label (as in 2.x).
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $value Raw.
		 *
		 * @return string
		 */
		protected static function clean( $value ) {
			return wp_kses_post( trim( sanitize_text_field( (string) $value ) ) );
		}

		/**
		 * Add the box.
		 *
		 * @version 3.0.0
		 * @since   1.0.0
		 */
		public function add_meta_box() {
			add_meta_box(
				'alg-wc-custom-add-to-cart',
				__( 'Add to cart button', 'add-to-cart-button-labels-for-woocommerce' ),
				array( $this, 'meta_box' ),
				'product',
				'normal',
				'high'
			);
		}

		/**
		 * The box.
		 *
		 * @version 3.0.0
		 * @since   1.0.0
		 *
		 * @param WP_Post $post Post.
		 */
		public function meta_box( $post ) {
			$section = alg_wc_atcbl()->section( 'per_product' );
			if ( $section && ! $section->is_enabled() && current_user_can( Alg_WC_ATCBL_Admin::cap() ) ) {
				echo '<p class="wpf-atc-box-note">' . wp_kses_post(
					sprintf(
						/* translators: %s: link to the Products tab. */
						__( 'Product labels are off, so these fields are not shown in the shop. %s', 'add-to-cart-button-labels-for-woocommerce' ),
						'<a href="' . esc_url( Alg_WC_ATCBL_Admin::url( array( 'tab' => 'products' ) ) ) . '">' . esc_html__( 'Turn them on', 'add-to-cart-button-labels-for-woocommerce' ) . '</a>'
					)
				) . '</p>';
			}
			$fields = array(
				'single'  => __( 'Product page', 'add-to-cart-button-labels-for-woocommerce' ),
				'archive' => __( 'Shop and category pages', 'add-to-cart-button-labels-for-woocommerce' ),
			);
			echo '<div class="wpf-atc-box">';
			foreach ( $fields as $key => $title ) {
				$id = 'alg_wc_add_to_cart_button_labels_' . $key;
				echo '<p><label for="' . esc_attr( $id ) . '"><strong>' . esc_html( $title ) . '</strong></label><br>';
				echo '<input type="text" class="widefat" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '" value="' . esc_attr( (string) get_post_meta( $post->ID, self::META[ $key ], true ) ) . '" placeholder="' . esc_attr__( 'Leave empty to use your other labels', 'add-to-cart-button-labels-for-woocommerce' ) . '"></p>';
			}
			echo '</div>';
			echo '<input type="hidden" name="alg_wc_custom_add_to_cart_save_post" value="alg_wc_custom_add_to_cart_save_post" />';
			wp_nonce_field( 'alg_wc_atcbl_save_product', 'alg_wc_atcbl_save_product_nonce' );
		}

		/**
		 * Save the box.
		 *
		 * @version 3.0.0
		 * @since   1.0.0
		 *
		 * @param int $post_id Post id.
		 */
		public function save_meta_box( $post_id ) {
			if (
				! isset( $_POST['alg_wc_atcbl_save_product_nonce'] ) ||
				! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['alg_wc_atcbl_save_product_nonce'] ) ), 'alg_wc_atcbl_save_product' )
			) {
				return;
			}
			if ( ! current_user_can( 'edit_post', $post_id ) || wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) {
				return;
			}
			if ( ! isset( $_POST['alg_wc_custom_add_to_cart_save_post'], $_POST['alg_wc_add_to_cart_button_labels_single'], $_POST['alg_wc_add_to_cart_button_labels_archive'] ) ) {
				return;
			}
			update_post_meta( $post_id, self::META['single'], self::clean( wp_unslash( $_POST['alg_wc_add_to_cart_button_labels_single'] ) ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized in clean().
			update_post_meta( $post_id, self::META['archive'], self::clean( wp_unslash( $_POST['alg_wc_add_to_cart_button_labels_archive'] ) ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized in clean().
		}

		/**
		 * Quick Edit fields.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function quick_edit_fields() {
			echo '<br class="clear"><div class="inline-edit-group wpf-atc-quick"><span class="title">' . esc_html__( 'Button label', 'add-to-cart-button-labels-for-woocommerce' ) . '</span></div>';
			foreach ( array(
				'single'  => __( 'Product page', 'add-to-cart-button-labels-for-woocommerce' ),
				'archive' => __( 'Shop pages', 'add-to-cart-button-labels-for-woocommerce' ),
			) as $key => $title ) {
				echo '<label><span class="title">' . esc_html( $title ) . '</span><span class="input-text-wrap"><input type="text" name="alg_wc_atcbl_quick_' . esc_attr( $key ) . '" class="text" value=""></span></label>';
			}
			wp_nonce_field( 'alg_wc_atcbl_quick_edit', 'alg_wc_atcbl_quick_nonce' );
		}

		/**
		 * Hidden values Quick Edit reads (in the Name column).
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $column  Column.
		 * @param int    $post_id Post id.
		 */
		public function quick_edit_data( $column, $post_id ) {
			if ( 'name' !== $column ) {
				return;
			}
			echo '<div class="hidden alg-wc-atcbl-quick-data" data-single="' . esc_attr( (string) get_post_meta( $post_id, self::META['single'], true ) ) . '" data-archive="' . esc_attr( (string) get_post_meta( $post_id, self::META['archive'], true ) ) . '"></div>';
		}

		/**
		 * Save Quick Edit.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param WC_Product $product Product.
		 */
		public function quick_edit_save( $product ) {
			if ( ! isset( $_POST['alg_wc_atcbl_quick_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['alg_wc_atcbl_quick_nonce'] ) ), 'alg_wc_atcbl_quick_edit' ) ) {
				return;
			}
			if ( ! current_user_can( 'edit_post', $product->get_id() ) ) {
				return;
			}
			foreach ( array( 'single', 'archive' ) as $key ) {
				if ( isset( $_POST[ 'alg_wc_atcbl_quick_' . $key ] ) ) {
					update_post_meta( $product->get_id(), self::META[ $key ], self::clean( wp_unslash( $_POST[ 'alg_wc_atcbl_quick_' . $key ] ) ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized in clean().
				}
			}
		}

		/**
		 * CSV columns.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param array $columns Columns.
		 *
		 * @return array
		 */
		public function csv_columns( $columns ) {
			$columns['alg_atc_label_single']  = __( 'Button label (product page)', 'add-to-cart-button-labels-for-woocommerce' );
			$columns['alg_atc_label_archive'] = __( 'Button label (shop pages)', 'add-to-cart-button-labels-for-woocommerce' );
			return $columns;
		}

		/**
		 * CSV import: map our column titles.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param array $columns Title => key.
		 *
		 * @return array
		 */
		public function csv_default_mapping( $columns ) {
			foreach ( $this->csv_columns( array() ) as $key => $title ) {
				$columns[ $title ] = $key;
			}
			return $columns;
		}

		/**
		 * CSV export: product page label.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param mixed      $value   Value.
		 * @param WC_Product $product Product.
		 *
		 * @return string
		 */
		public function csv_export_single( $value, $product ) {
			return (string) get_post_meta( $product->get_id(), self::META['single'], true );
		}

		/**
		 * CSV export: shop pages label.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param mixed      $value   Value.
		 * @param WC_Product $product Product.
		 *
		 * @return string
		 */
		public function csv_export_archive( $value, $product ) {
			return (string) get_post_meta( $product->get_id(), self::META['archive'], true );
		}

		/**
		 * CSV import: save our columns when they are mapped.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param WC_Product $product Product.
		 * @param array      $data    Row.
		 */
		public function csv_import( $product, $data ) {
			foreach ( array( 'single', 'archive' ) as $key ) {
				if ( array_key_exists( 'alg_atc_label_' . $key, $data ) ) {
					update_post_meta( $product->get_id(), self::META[ $key ], self::clean( $data[ 'alg_atc_label_' . $key ] ) );
				}
			}
		}
	}

endif;

return new Alg_WC_ATCBL_Product_Fields();
