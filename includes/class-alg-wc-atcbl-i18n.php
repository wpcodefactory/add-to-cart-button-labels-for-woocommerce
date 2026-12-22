<?php
/**
 * Add to Cart Button Labels for WooCommerce - Languages
 *
 * Labels in more than one language, with WPML or Polylang:
 * - the plugin keeps its own translations (option `alg_wc_atcbl_translations`: language => original => translation),
 *   edited on the Languages tab and filled by "Translate with AI";
 * - every label is also registered with Polylang (strings) and WPML (`wpml-config.xml` admin texts), so stores that
 *   translate there keep doing so;
 * - the `[alg_wc_atcbl_translate]` shortcode keeps working.
 *
 * @version 3.0.0
 * @since   3.0.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Add_To_Cart_Button_Labels
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_ATCBL_I18n' ) ) :

	/**
	 * Alg_WC_ATCBL_I18n class.
	 *
	 * @version 3.0.0
	 * @since   3.0.0
	 */
	class Alg_WC_ATCBL_I18n {

		/**
		 * Option with the plugin's own translations.
		 */
		const OPTION = 'alg_wc_atcbl_translations';

		/**
		 * Translations cache.
		 *
		 * @var null|array
		 */
		protected static $translations = null;

		/**
		 * Hooks.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public static function init() {
			add_action( 'admin_init', array( __CLASS__, 'register_polylang_strings' ) );
		}

		/**
		 * Which multilingual plugin runs: 'wpml', 'polylang' or ''.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return string
		 */
		public static function engine() {
			if ( function_exists( 'pll_languages_list' ) ) {
				return 'polylang';
			}
			if ( defined( 'ICL_SITEPRESS_VERSION' ) || has_filter( 'wpml_active_languages' ) ) {
				return 'wpml';
			}
			return '';
		}

		/**
		 * Active languages: code => name. Empty without a multilingual plugin.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return array
		 */
		public static function languages() {
			$out = array();
			if ( 'polylang' === self::engine() ) {
				$slugs = pll_languages_list( array( 'fields' => 'slug' ) );
				$names = pll_languages_list( array( 'fields' => 'name' ) );
				foreach ( (array) $slugs as $i => $slug ) {
					$out[ $slug ] = ( $names[ $i ] ?? $slug );
				}
			} elseif ( 'wpml' === self::engine() ) {
				foreach ( (array) apply_filters( 'wpml_active_languages', null, array( 'skip_missing' => 0 ) ) as $code => $lang ) { // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WPML filter.
					$out[ $code ] = ( $lang['translated_name'] ?? ( $lang['native_name'] ?? $code ) );
				}
			}
			return (array) apply_filters( 'alg_wc_atcbl_languages', $out );
		}

		/**
		 * Default (source) language code, '' without a multilingual plugin.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return string
		 */
		public static function default_language() {
			$code = '';
			if ( 'polylang' === self::engine() && function_exists( 'pll_default_language' ) ) {
				$code = (string) pll_default_language();
			} elseif ( 'wpml' === self::engine() ) {
				$code = (string) apply_filters( 'wpml_default_language', null ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WPML filter.
			}
			return (string) apply_filters( 'alg_wc_atcbl_default_language', $code );
		}

		/**
		 * The visitor's language code, '' without a multilingual plugin.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return string
		 */
		public static function current_language() {
			$code = '';
			if ( 'polylang' === self::engine() && function_exists( 'pll_current_language' ) ) {
				$code = (string) pll_current_language();
			} elseif ( 'wpml' === self::engine() ) {
				$code = (string) apply_filters( 'wpml_current_language', null ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WPML filter.
			} elseif ( defined( 'ICL_LANGUAGE_CODE' ) ) {
				$code = (string) ICL_LANGUAGE_CODE;
			}
			return (string) apply_filters( 'alg_wc_atcbl_current_language', $code );
		}

		/**
		 * Saved translations.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return array
		 */
		public static function translations() {
			if ( null === self::$translations ) {
				self::$translations = (array) get_option( self::OPTION, array() );
			}
			return self::$translations;
		}

		/**
		 * Save translations for one language (original => translation; empty translations are removed).
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $lang  Language code.
		 * @param array  $pairs Original => translation.
		 */
		public static function save_language( $lang, $pairs ) {
			$all  = self::translations();
			$keep = array();
			foreach ( (array) $pairs as $original => $translation ) {
				$translation = trim( wp_kses_post( (string) $translation ) );
				if ( '' !== $translation ) {
					$keep[ (string) $original ] = $translation;
				}
			}
			$all[ $lang ] = $keep;
			if ( empty( $keep ) ) {
				unset( $all[ $lang ] );
			}
			update_option( self::OPTION, $all, false );
			self::$translations = $all;
		}

		/**
		 * Translate a label into the visitor's language.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $label Label as saved.
		 *
		 * @return string
		 */
		public static function translate( $label ) {
			$lang = self::current_language();
			if ( '' === $lang ) {
				return $label;
			}
			$all = self::translations();
			if ( isset( $all[ $lang ][ $label ] ) && '' !== $all[ $lang ][ $label ] ) {
				return $all[ $lang ][ $label ];
			}
			if ( function_exists( 'pll__' ) ) {
				return pll__( $label );
			}
			return $label;
		}

		/**
		 * Every label saved in the label types (not per product ones, which are translated with the product).
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return array Unique label texts.
		 */
		public static function all_labels() {
			global $wpdb;
			$labels = array();
			$rows   = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- One read of the plugin's own option names.
				"SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE 'alg\\_wc\\_add\\_to\\_cart\\_p\\_prod\\_type\\_on\\_%'
				OR option_name LIKE 'alg\\_wc\\_add\\_to\\_cart\\_per\\_category\\_text\\_%'
				OR option_name IN ( 'alg_wc_add_to_cart_button_labels_all_products_single', 'alg_wc_add_to_cart_button_labels_all_products_archive' )
				OR option_name LIKE 'alg\\_wc\\_atcbl\\_per\\_%\\_group\\_label\\_%'"
			);
			foreach ( $rows as $row ) {
				$value = maybe_unserialize( $row->option_value );
				foreach ( (array) $value as $v ) {
					if ( is_string( $v ) && '' !== trim( $v ) ) {
						$labels[] = $v;
					}
				}
			}
			$labels = array_merge( $labels, (array) apply_filters( 'alg_wc_atcbl_extra_labels', array() ) );
			$labels = array_values( array_unique( $labels ) );
			sort( $labels );
			return $labels;
		}

		/**
		 * Polylang: list every label in Languages > Translations.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public static function register_polylang_strings() {
			if ( ! function_exists( 'pll_register_string' ) ) {
				return;
			}
			foreach ( self::all_labels() as $label ) {
				pll_register_string( 'add-to-cart-label', $label, 'Add to Cart Button Labels' );
			}
		}
	}

endif;
