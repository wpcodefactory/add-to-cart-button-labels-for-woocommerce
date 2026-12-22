<?php
/**
 * Add to Cart Button Labels for WooCommerce - AI on WPFactory AI credits (free and Pro alike)
 *
 * - "Suggest labels": five button labels for all products, a product type, a category group or one product, from
 *   names, types, prices and stock. Nothing changes until the merchant clicks "Use".
 * - "Translate with AI": fills the empty translations of one language on the Languages tab. Nothing is saved until
 *   the merchant clicks Save.
 * Nothing is sent until an administrator connects the site on WPFactory > AI Credits. No customer data is sent.
 *
 * @version 3.0.0
 * @since   3.0.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Add_To_Cart_Button_Labels
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_ATCBL_AI' ) ) :

	/**
	 * Alg_WC_ATCBL_AI class.
	 *
	 * @version 3.0.0
	 * @since   3.0.0
	 */
	class Alg_WC_ATCBL_AI {

		/**
		 * Product id on the WPFactory AI server.
		 */
		const PRODUCT = 'add-to-cart-labels';

		/**
		 * Hooks.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public static function init() {
			add_action( 'init', array( __CLASS__, 'register_product' ), 5 );
			add_action( 'admin_post_alg_wc_atcbl_ai_suggest', array( __CLASS__, 'handle_suggest' ) );
			add_action( 'admin_post_alg_wc_atcbl_ai_use', array( __CLASS__, 'handle_use' ) );
			add_action( 'admin_post_alg_wc_atcbl_ai_translate', array( __CLASS__, 'handle_translate' ) );
		}

		/**
		 * The library, when loaded.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return object|null
		 */
		public static function lib() {
			return ( function_exists( 'wpfactory_ai' ) ? wpfactory_ai() : null );
		}

		/**
		 * Show on the AI Credits screen.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public static function register_product() {
			if ( self::lib() ) {
				self::lib()->register_product( self::PRODUCT, array( 'name' => __( 'Add to Cart Button Labels', 'add-to-cart-button-labels-for-woocommerce' ) ) );
			}
		}

		/**
		 * Whether AI can answer now.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return bool
		 */
		public static function ready() {
			return ( has_filter( 'alg_wc_atcbl_ai_response' ) || ( self::lib() && self::lib()->is_connected() ) );
		}

		/**
		 * Credits pill for the header.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return string
		 */
		public static function pill() {
			return ( self::lib() && self::lib()->is_connected() ? '<div class="wpf-atc-pill">' . wp_kses_post( self::lib()->pill( self::PRODUCT ) ) . '</div>' : '' );
		}

		/**
		 * Sparkle icon.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return string
		 */
		public static function icon() {
			return '<svg class="wpf-atc-spark" width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2l1.9 5.6L19.5 9.5l-5.6 1.9L12 17l-1.9-5.6L4.5 9.5l5.6-1.9L12 2zm7 12l.9 2.6 2.6.9-2.6.9L19 21l-.9-2.6-2.6-.9 2.6-.9L19 14z"/></svg>';
		}

		/**
		 * Allowed markup of the icon.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return array
		 */
		public static function icon_html() {
			return array(
				'svg'  => array(
					'class'       => true,
					'width'       => true,
					'height'      => true,
					'viewbox'     => true,
					'aria-hidden' => true,
				),
				'path' => array(
					'fill' => true,
					'd'    => true,
				),
			);
		}

		/**
		 * AI submit button, or a "Turn on AI" link when the site is not connected.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $label   Button text.
		 * @param int    $credits Rough cost.
		 */
		public static function button( $label, $credits ) {
			if ( ! self::ready() ) {
				$url = ( self::lib() && method_exists( self::lib(), 'admin_url' ) ? self::lib()->admin_url() : admin_url( 'admin.php?page=wpfactory-ai' ) );
				echo '<a class="wpf-atc-btn secondary wpf-atc-ai" href="' . esc_url( $url ) . '">' . wp_kses( self::icon(), self::icon_html() ) . esc_html( $label ) .
					'<span class="wpf-atc-sub-inline">' . esc_html__( 'Turn on AI', 'add-to-cart-button-labels-for-woocommerce' ) . '</span></a>';
				return;
			}
			/* translators: %s: number of credits. */
			$cost = sprintf( _n( 'about %s credit', 'about %s credits', $credits, 'add-to-cart-button-labels-for-woocommerce' ), number_format_i18n( $credits ) );
			echo '<button class="wpf-atc-btn secondary wpf-atc-ai" type="submit">' . wp_kses( self::icon(), self::icon_html() ) . esc_html( $label ) .
				'<span class="wpf-atc-sub-inline">' . esc_html( $cost ) . '</span></button>';
		}

		/**
		 * Send one request and return the tool input.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $task       Task name (shows in usage).
		 * @param int    $max_tokens Max tokens.
		 * @param string $system     System prompt.
		 * @param string $user       User message.
		 * @param string $tool       Tool name.
		 * @param array  $schema     Tool input schema.
		 *
		 * @return array|WP_Error array( 'input' => array, 'request_id' => string ).
		 */
		public static function ask( $task, $max_tokens, $system, $user, $tool, $schema ) {
			$model = (string) apply_filters( 'alg_wc_atcbl_ai_model', 'claude-haiku-5-5', $task );
			$body  = array(
				'model'       => $model,
				'max_tokens'  => (int) $max_tokens,
				'system'      => $system . ' Answer only by calling the ' . $tool . ' tool, exactly once, with no other text.',
				'messages'    => array(
					array(
						'role'    => 'user',
						'content' => $user,
					),
				),
				'tools'       => array(
					array(
						'name'         => $tool,
						'description'  => 'Save the answer.',
						'input_schema' => $schema,
					),
				),
				'tool_choice' => array(
					'type' => 'tool',
					'name' => $tool,
				),
			);
			if ( false === strpos( $model, 'haiku' ) ) {
				$body['tool_choice']        = array( 'type' => 'auto' );
				$body['tools'][0]['strict'] = true;
				$body['thinking']           = array( 'type' => 'between_tools' );
			}
			$pre = apply_filters( 'alg_wc_atcbl_ai_response', null, $body, $task );
			if ( null !== $pre ) {
				if ( is_wp_error( $pre ) ) {
					return $pre;
				}
				$r = array(
					'message'    => ( $pre['message'] ?? $pre ),
					'request_id' => '',
				);
			} else {
				$ai = self::lib();
				if ( ! $ai || ! $ai->is_connected() ) {
					return new WP_Error( 'alg_wc_atcbl_ai_off', __( 'Turn on AI first: connect this site on WPFactory > AI Credits.', 'add-to-cart-button-labels-for-woocommerce' ) );
				}
				$r = $ai->call( self::PRODUCT, $body, array( 'task' => $task ) );
				if ( is_wp_error( $r ) ) {
					if ( false !== stripos( $r->get_error_message(), 'X-WPFactory-Product' ) ) {
						return new WP_Error( 'alg_wc_atcbl_ai_unknown', __( 'WPFactory AI does not run Add to Cart Button Labels tasks yet. Nothing was charged. Please try again later.', 'add-to-cart-button-labels-for-woocommerce' ) );
					}
					return $r;
				}
			}
			foreach ( (array) ( $r['message']['content'] ?? array() ) as $block ) {
				if ( isset( $block['type'], $block['name'], $block['input'] ) && 'tool_use' === $block['type'] && $tool === $block['name'] ) {
					return array(
						'input'      => (array) $block['input'],
						'request_id' => (string) $r['request_id'],
					);
				}
			}
			self::refund( (string) $r['request_id'] );
			if ( 'max_tokens' === ( $r['message']['stop_reason'] ?? '' ) ) {
				return new WP_Error( 'alg_wc_atcbl_ai_long', __( 'The AI needed more room than this request allows, so nothing was charged. Try fewer labels.', 'add-to-cart-button-labels-for-woocommerce' ) );
			}
			return new WP_Error( 'alg_wc_atcbl_ai_empty', __( 'The AI answer was empty, so nothing was charged. Try again.', 'add-to-cart-button-labels-for-woocommerce' ) );
		}

		/**
		 * Refund a request.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $request_id Request id.
		 */
		public static function refund( $request_id ) {
			if ( $request_id && self::lib() ) {
				self::lib()->refund( $request_id );
			}
		}

		/**
		 * Targets "Suggest labels" can write to: key => title.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return array
		 */
		public static function targets() {
			$out  = array( 'all' => __( 'All products', 'add-to-cart-button-labels-for-woocommerce' ) );
			$type = alg_wc_atcbl()->section( 'per_product_type' );
			if ( $type ) {
				foreach ( $type->types() as $key => $title ) {
					$out[ 'type:' . $key ] = $title;
				}
			}
			$cat = alg_wc_atcbl()->section( 'per_category' );
			if ( $cat ) {
				for ( $i = 1; $i <= $cat->total(); $i++ ) {
					$names = Alg_WC_ATCBL_Admin::term_names( (array) get_option( 'alg_wc_add_to_cart_per_category_ids_group_' . $i, array() ), 'product_cat' );
					if ( $names ) {
						/* translators: %s: category names. */
						$out[ 'cat:' . $i ] = sprintf( __( 'Categories: %s', 'add-to-cart-button-labels-for-woocommerce' ), $names );
					}
				}
			}
			return $out;
		}

		/**
		 * Lower case that also works without the mbstring extension.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $s Text.
		 * @return string
		 */
		public static function lower( $s ) {
			return function_exists( 'mb_strtolower' ) ? mb_strtolower( $s ) : strtolower( $s );
		}

		/**
		 * True when a label uses a word that only some of the listed products have in their name or category
		 * ("Get this knife" for a shop that also sells aprons).
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $label    Label text.
		 * @param array  $products Products from facts().
		 * @return bool
		 */
		public static function names_some_products( $label, $products ) {
			if ( count( $products ) < 2 ) {
				return false;
			}
			$count = array();
			foreach ( $products as $p ) {
				preg_match_all( '/[\p{L}\p{N}]{4,}/u', self::lower( $p['name'] . ' ' . $p['category'] ), $m );
				foreach ( array_unique( $m[0] ) as $w ) {
					$count[ $w ] = ( $count[ $w ] ?? 0 ) + 1;
				}
			}
			preg_match_all( '/[\p{L}\p{N}]{4,}/u', self::lower( $label ), $m );
			foreach ( $m[0] as $w ) {
				if ( isset( $count[ $w ] ) && $count[ $w ] < count( $products ) ) {
					return true;
				}
			}
			return false;
		}

		/**
		 * Facts sent for a target: names, types, prices, stock of up to 12 products. No customer data.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $target Target key, or `product:ID`.
		 *
		 * @return array
		 */
		public static function facts( $target ) {
			$args = array(
				'limit'   => 12,
				'status'  => 'publish',
				'orderby' => 'popularity',
			);
			$what = __( 'every product in the shop', 'add-to-cart-button-labels-for-woocommerce' );
			if ( 0 === strpos( $target, 'type:' ) ) {
				$args['type'] = substr( $target, 5 );
				$what         = 'products of type ' . $args['type'];
				if ( 'other' === $args['type'] ) {
					unset( $args['type'] );
				}
			} elseif ( 0 === strpos( $target, 'cat:' ) ) {
				$ids              = (array) get_option( 'alg_wc_add_to_cart_per_category_ids_group_' . (int) substr( $target, 4 ), array() );
				$args['category'] = array_filter( array_map( 'strval', wp_list_pluck( array_filter( array_map( 'get_term', array_map( 'intval', $ids ) ) ), 'slug' ) ) );
				$what             = 'products in the categories ' . Alg_WC_ATCBL_Admin::term_names( $ids, 'product_cat' );
			} elseif ( 0 === strpos( $target, 'product:' ) ) {
				$args = array( 'include' => array( (int) substr( $target, 8 ) ) );
				$what = 'one product';
			}
			$products = array();
			foreach ( wc_get_products( $args ) as $p ) {
				$products[] = array(
					'name'     => mb_substr( $p->get_name(), 0, 80 ),
					'type'     => $p->get_type(),
					'price'    => $p->get_price(),
					'on_sale'  => $p->is_on_sale(),
					'stock'    => $p->get_stock_status(),
					'category' => wp_strip_all_tags( wc_get_product_category_list( $p->get_id(), ', ' ) ),
				);
			}
			return array(
				'store'     => wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ),
				'language'  => get_locale(),
				'labels_for' => $what,
				'products'  => $products,
			);
		}

		/**
		 * Guard a handler.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $action Action.
		 */
		protected static function guard( $action ) {
			if ( ! current_user_can( Alg_WC_ATCBL_Admin::cap() ) ) {
				wp_die( esc_html__( 'You cannot change button labels.', 'add-to-cart-button-labels-for-woocommerce' ), 403 );
			}
			check_admin_referer( 'alg_wc_atcbl_ai_' . $action );
		}

		/**
		 * Suggestions kept for this user.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return array|false
		 */
		public static function saved_suggestions() {
			return get_transient( 'alg_wc_atcbl_ai_suggest_' . get_current_user_id() );
		}

		/**
		 * Handle "Suggest labels".
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public static function handle_suggest() {
			self::guard( 'suggest' );
			// phpcs:disable WordPress.Security.NonceVerification.Missing -- Nonce and capability checked in guard().
			$target = isset( $_POST['target'] ) ? sanitize_text_field( wp_unslash( $_POST['target'] ) ) : 'all';
			$tone   = isset( $_POST['tone'] ) ? sanitize_text_field( wp_unslash( $_POST['tone'] ) ) : '';
			$back   = isset( $_POST['back'] ) ? esc_url_raw( wp_unslash( $_POST['back'] ) ) : Alg_WC_ATCBL_Admin::url();
			if ( 0 !== strpos( $target, 'product:' ) && ! isset( self::targets()[ $target ] ) ) {
				$target = 'all';
			}
			$facts = self::facts( $target );
			$r     = self::ask(
				'suggest-labels',
				700,
				'You write WooCommerce "Add to cart" button labels for a shop owner. Write in the language of the given locale. ' .
				'Give exactly 5 suggestions, each clearly different from the others and from WooCommerce\'s own words ' .
				'("Add to cart", "Add to basket", "Select options", "Read more", "Buy product", "View products"). ' .
				'Use the products, their category and the tone: for example "Add to my kitchen", "Get this apron", "Grab yours". ' .
				'Each label is 1 to 4 words, at most 24 characters, an action the customer takes, and true for every listed product. ' .
				'Never invent prices, discounts, deadlines, delivery times or stock numbers. For the shop page label use words that also ' .
				'fit products that need options picked first when such products are listed. ' .
				'Never name a product or kind of product (knife, apron, shirt, book) unless every listed product is that thing: ' .
				'when the products differ, use only general words such as "it", "this", "yours" or "the range". ' .
				'"why" is one short plain sentence for the shop owner (at most 15 words) on why the label fits.',
				wp_json_encode(
					array(
						'facts' => $facts,
						'tone'  => mb_substr( $tone, 0, 60 ),
					)
				),
				'labels',
				array(
					'type'       => 'object',
					'properties' => array(
						'suggestions' => array(
							'type'     => 'array',
							'minItems' => 5,
							'maxItems' => 5,
							'items'    => array(
								'type'       => 'object',
								'properties' => array(
									'single' => array( 'type' => 'string' ),
									'shop'   => array( 'type' => 'string' ),
									'why'    => array( 'type' => 'string' ),
								),
								'required'   => array( 'single', 'shop', 'why' ),
							),
						),
					),
					'required'   => array( 'suggestions' ),
				)
			);
			if ( is_wp_error( $r ) ) {
				Alg_WC_ATCBL_Admin::flash( 'bad', $r->get_error_message() );
				wp_safe_redirect( $back );
				exit;
			}
			$list = array();
			$seen = array();
			$wc   = array( 'add to cart', 'add to basket', 'select options', 'read more', 'buy product', 'view products', 'shop' );
			foreach ( (array) ( $r['input']['suggestions'] ?? array() ) as $s ) {
				$single = mb_substr( sanitize_text_field( (string) ( $s['single'] ?? '' ) ), 0, 40 );
				$shop   = mb_substr( sanitize_text_field( (string) ( $s['shop'] ?? '' ) ), 0, 40 );
				$key    = self::lower( $single . '|' . $shop );
				if ( isset( $seen[ $key ] ) || self::names_some_products( $single . ' ' . $shop, $facts['products'] ) || ( in_array( self::lower( $single ), $wc, true ) && in_array( self::lower( $shop ), $wc, true ) ) ) {
					continue;
				}
				$seen[ $key ] = true;
				if ( count( $list ) < 5 && ( '' !== $single || '' !== $shop ) ) {
					$list[] = array(
						'single' => $single,
						'shop'   => $shop,
						'why'    => mb_substr( sanitize_text_field( (string) ( $s['why'] ?? '' ) ), 0, 140 ),
					);
				}
			}
			if ( empty( $list ) ) {
				self::refund( $r['request_id'] );
				Alg_WC_ATCBL_Admin::flash( 'bad', __( 'The AI gave no usable labels, so nothing was charged. Try again.', 'add-to-cart-button-labels-for-woocommerce' ) );
			} else {
				set_transient(
					'alg_wc_atcbl_ai_suggest_' . get_current_user_id(),
					array(
						'target' => $target,
						'list'   => $list,
					),
					HOUR_IN_SECONDS
				);
			}
			wp_safe_redirect( $back );
			exit;
		}

		/**
		 * Handle "Use" on one suggestion: write it to the target's labels (empty parts are left alone).
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public static function handle_use() {
			self::guard( 'use' );
			// phpcs:disable WordPress.Security.NonceVerification.Missing -- Nonce and capability checked in guard().
			$saved = self::saved_suggestions();
			$i     = isset( $_POST['i'] ) ? absint( $_POST['i'] ) : -1;
			$back  = isset( $_POST['back'] ) ? esc_url_raw( wp_unslash( $_POST['back'] ) ) : Alg_WC_ATCBL_Admin::url();
			if ( ! $saved || ! isset( $saved['list'][ $i ] ) ) {
				wp_safe_redirect( $back );
				exit;
			}
			$s      = $saved['list'][ $i ];
			$target = $saved['target'];
			$pairs  = array();
			if ( 'all' === $target ) {
				$pairs = array(
					'alg_wc_add_to_cart_button_labels_all_products_single'  => $s['single'],
					'alg_wc_add_to_cart_button_labels_all_products_archive' => $s['shop'],
				);
				update_option( 'alg_wc_add_to_cart_button_labels_all_products_enabled', 'yes' );
			} elseif ( 0 === strpos( $target, 'type:' ) ) {
				$type  = substr( $target, 5 );
				$pairs = array(
					Alg_WC_ATCBL_Per_Product_Type::option_key( 'single', $type, '' )   => $s['single'],
					Alg_WC_ATCBL_Per_Product_Type::option_key( 'archives', $type, '' ) => $s['shop'],
				);
				update_option( 'alg_wc_add_to_cart_button_labels_per_product_type_enabled', 'yes' );
			} elseif ( 0 === strpos( $target, 'cat:' ) ) {
				$n     = (int) substr( $target, 4 );
				$pairs = array(
					'alg_wc_add_to_cart_per_category_text_single_group_' . $n  => $s['single'],
					'alg_wc_add_to_cart_per_category_text_archive_group_' . $n => $s['shop'],
				);
				update_option( 'alg_wc_add_to_cart_button_labels_per_category_enabled', 'yes' );
			} elseif ( 0 === strpos( $target, 'product:' ) ) {
				$pid = (int) substr( $target, 8 );
				if ( current_user_can( 'edit_post', $pid ) ) {
					update_post_meta( $pid, '_alg_wc_add_to_cart_button_labels_single', $s['single'] );
					update_post_meta( $pid, '_alg_wc_add_to_cart_button_labels_archive', $s['shop'] );
					update_option( 'alg_wc_add_to_cart_button_labels_per_product_enabled', 'yes' );
				}
			}
			foreach ( $pairs as $key => $value ) {
				if ( '' !== $value ) {
					update_option( $key, $value );
				}
			}
			delete_transient( 'alg_wc_atcbl_ai_suggest_' . get_current_user_id() );
			Alg_WC_ATCBL_Admin::flash( 'ok', __( 'Label saved and switched on.', 'add-to-cart-button-labels-for-woocommerce' ) );
			wp_safe_redirect( $back );
			exit;
		}

		/**
		 * Draft translations kept for this user and language.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $lang Language code.
		 *
		 * @return array
		 */
		public static function draft_translations( $lang ) {
			return (array) get_transient( 'alg_wc_atcbl_ai_tr_' . get_current_user_id() . '_' . $lang );
		}

		/**
		 * Handle "Translate with AI" for one language: empty translations only, up to 80 labels.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public static function handle_translate() {
			self::guard( 'translate' );
			// phpcs:disable WordPress.Security.NonceVerification.Missing -- Nonce and capability checked in guard().
			$lang  = isset( $_POST['lang'] ) ? sanitize_key( wp_unslash( $_POST['lang'] ) ) : '';
			$langs = Alg_WC_ATCBL_I18n::languages();
			$back  = Alg_WC_ATCBL_Admin::url( array( 'tab' => 'languages' ) );
			if ( ! isset( $langs[ $lang ] ) ) {
				wp_safe_redirect( $back );
				exit;
			}
			$done = Alg_WC_ATCBL_I18n::translations()[ $lang ] ?? array();
			$todo = array();
			foreach ( Alg_WC_ATCBL_I18n::all_labels() as $label ) {
				if ( empty( $done[ $label ] ) ) {
					$todo[] = $label;
				}
			}
			$todo = array_slice( $todo, 0, 80 );
			if ( empty( $todo ) ) {
				Alg_WC_ATCBL_Admin::flash( 'ok', __( 'Every label already has a translation in this language.', 'add-to-cart-button-labels-for-woocommerce' ) );
				wp_safe_redirect( $back );
				exit;
			}
			$r = self::ask(
				'translate-labels',
				min( 3000, 200 + 40 * count( $todo ) ),
				'You translate WooCommerce "Add to cart" button labels for a shop. Keep each translation short enough for a button. ' .
				'Keep every [shortcode ...] exactly as it is, untranslated, including its attributes. Return one item for every label, in the same order.',
				wp_json_encode(
					array(
						'store'       => wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ),
						'translate_to' => $langs[ $lang ] . ' (' . $lang . ')',
						'labels'      => $todo,
					)
				),
				'translations',
				array(
					'type'       => 'object',
					'properties' => array(
						'items' => array(
							'type'  => 'array',
							'items' => array(
								'type'       => 'object',
								'properties' => array(
									'original'    => array( 'type' => 'string' ),
									'translation' => array( 'type' => 'string' ),
								),
								'required'   => array( 'original', 'translation' ),
							),
						),
					),
					'required'   => array( 'items' ),
				)
			);
			if ( is_wp_error( $r ) ) {
				Alg_WC_ATCBL_Admin::flash( 'bad', $r->get_error_message() );
				wp_safe_redirect( $back );
				exit;
			}
			$draft = array();
			foreach ( (array) ( $r['input']['items'] ?? array() ) as $item ) {
				$orig = (string) ( $item['original'] ?? '' );
				if ( in_array( $orig, $todo, true ) ) {
					$draft[ $orig ] = mb_substr( wp_kses_post( (string) ( $item['translation'] ?? '' ) ), 0, 200 );
				}
			}
			if ( empty( $draft ) ) {
				self::refund( $r['request_id'] );
				Alg_WC_ATCBL_Admin::flash( 'bad', __( 'The AI gave no usable translations, so nothing was charged. Try again.', 'add-to-cart-button-labels-for-woocommerce' ) );
			} else {
				set_transient( 'alg_wc_atcbl_ai_tr_' . get_current_user_id() . '_' . $lang, $draft, HOUR_IN_SECONDS );
				Alg_WC_ATCBL_Admin::flash(
					'ok',
					sprintf(
						/* translators: %d: number of labels. */
						_n( 'AI filled %d translation. Check it and click Save translations.', 'AI filled %d translations. Check them and click Save translations.', count( $draft ), 'add-to-cart-button-labels-for-woocommerce' ),
						count( $draft )
					)
				);
			}
			wp_safe_redirect( add_query_arg( 'lang', $lang, $back ) );
			exit;
		}
	}

endif;
