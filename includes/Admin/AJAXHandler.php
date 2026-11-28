<?php
namespace SIFlashProducts\Admin;

defined( 'ABSPATH' ) || exit;

/**
 * AJAX Handler Class
 */
class AJAXHandler {

    /**
     * Instance
     * @var AJAXHandler
     */
    protected static $_instance = null;

    /**
     * Instance
     */
    public static function instance() {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    /**
     * Constructor
     */
    public function __construct() {
        // Search
        add_action( 'wp_ajax_sifp_search_products', array( $this, 'search_products' ) );
        
        // Import
        add_action( 'wp_ajax_sifp_import_product', array( $this, 'import_product' ) );
        
        // AI Generation
        add_action( 'wp_ajax_sifp_ai_generate_product', array( $this, 'ai_generate_product' ) );
        
        // AI Test Connection (live, uses current form values)
        add_action( 'wp_ajax_sifp_test_ai_connection', array( $this, 'test_ai_connection' ) );

        // Refresh models for a provider
        add_action( 'wp_ajax_sifp_refresh_models', array( $this, 'refresh_models' ) );
        
        // Settings/DB
        add_action( 'wp_ajax_sifp_sync_db', array( $this, 'sync_db' ) );
        add_action( 'wp_ajax_sifp_clear_logs', array( $this, 'clear_logs' ) );
        // Lead capture
        add_action( 'wp_ajax_sifp_lead_submit', array( $this, 'lead_submit' ) );
    }

    /**
     * Clear Error Logs
     */
    public function clear_logs() {
        check_ajax_referer( 'sifp_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( __( 'Unauthorized', 'si-fast-product-importer' ) );
        }

        delete_option( 'sifp_error_logs' );
        wp_send_json_success( __( 'Logs cleared successfully!', 'si-fast-product-importer' ) );
    }

    /**
     * Search Products
     */
    public function search_products() {
        check_ajax_referer( 'sifp_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( __( 'Unauthorized', 'si-fast-product-importer' ) );
        }

        $args = array(
            's'          => sanitize_text_field( wp_unslash( $_GET['s'] ?? '' ) ),
            'languages'  => sanitize_text_field( wp_unslash( $_GET['languages'] ?? '' ) ),
            'categories' => sanitize_text_field( wp_unslash( $_GET['categories'] ?? '' ) ),
            'limit'      => intval( wp_unslash( $_GET['limit'] ?? 100 ) ),
            'offset'     => intval( wp_unslash( $_GET['offset'] ?? 0 ) ),
            'orderby'    => sanitize_text_field( wp_unslash( $_GET['orderby'] ?? 'title' ) ),
            'source'     => sanitize_key( wp_unslash( $_GET['source'] ?? 'all' ) ),
        );

        $all_results = array( 'result' => array(), 'total_results' => 0 );

        // 1. Get Remote Results
        if ( $args['source'] === 'all' || $args['source'] === 'remote' ) {
            $remote_links = sifp_get_setting('sifp_remote_db_links');
            $urls = array('https://flashproducts.studioimmens.com/wp-json/flash_products/v1/products');
            
            if ( ! empty( $remote_links ) ) {
                $extra_links = explode( "\n", str_replace( "\r", "", $remote_links ) );
                foreach ( $extra_links as $link ) {
                    $link = trim($link);
                    if ( ! empty( $link ) && filter_var($link, FILTER_VALIDATE_URL) ) {
                        $urls[] = $link;
                    }
                }
            }

            // Create a unique cache key based on search parameters
            $cache_key = 'sifp_remote_search_' . md5( wp_json_encode( $args ) . implode('_', $urls) );
            $cached_results = get_transient( $cache_key );
            
            if ( false !== $cached_results ) {
                $all_results['result'] = array_merge($all_results['result'], $cached_results['result']);
                $all_results['total_results'] += intval($cached_results['total_results'] ?? 0);
            } else {
                $remote_fetched = array( 'result' => array(), 'total_results' => 0 );
                
                // Fetch from remote if not cached
                foreach ( $urls as $base_url ) {
                    $url = add_query_arg( array(
                        'languages'  => $args['languages'],
                        'categories' => $args['categories'],
                        'orderby'    => $args['orderby'],
                        'limit'      => $args['limit'],
                        'offset'     => $args['offset'],
                        's'          => $args['s'],
                    ), $base_url );
    
                    $response = wp_safe_remote_get( $url, array('timeout' => 15) );
    
                    if ( ! is_wp_error( $response ) ) {
                        $data = json_decode( wp_remote_retrieve_body( $response ), true );
                        if ( isset($data['result']) && is_array($data['result']) ) {
                            $remote_fetched['result'] = array_merge($remote_fetched['result'], $data['result']);
                            $remote_fetched['total_results'] += intval($data['total_results'] ?? 0);
                        }
                    } else if ( function_exists( 'sifp_log' ) ) {
                         sifp_log( 'Remote fetch error for ' . $url . ': ' . $response->get_error_message(), 'ajax_search', 'error' );
                    }
                }
                
                // Cache the fetched remotes for 1 hour
                set_transient( $cache_key, $remote_fetched, HOUR_IN_SECONDS );
                
                $all_results['result'] = array_merge($all_results['result'], $remote_fetched['result']);
                $all_results['total_results'] += intval($remote_fetched['total_results'] ?? 0);
            }
        }

        // 2. Get Local Results (from DB)
        if ( $args['source'] === 'all' || $args['source'] === 'local' ) {
            // When language filter is active, restrict to that language's categories
            if ( ! empty( $args['languages'] ) && empty( $args['categories'] ) ) {
                $lang_cats = $this->get_categories_for_language( $args['languages'] );
                $args['categories'] = implode( ',', $lang_cats );
            }

            $db = \SIFlashProducts\Core\Database::instance();
            $local_results = $db->search( $args );
            
            $all_results['result'] = array_merge( $all_results['result'], $local_results['result'] );
            $all_results['total_results'] += intval( $local_results['total_results'] );
        }

        // Post-filter merged results by language (when language filter is active)
        if ( ! empty( $args['languages'] ) ) {
            $valid_cats = $this->get_categories_for_language( $args['languages'] );
            $filtered = array();
            foreach ( $all_results['result'] as $product ) {
                $cat = $product['sifp_categories'] ?? '';
                foreach ( $valid_cats as $vc ) {
                    if ( strcasecmp( $cat, $vc ) === 0 ) {
                        $filtered[] = $product;
                        break;
                    }
                }
            }
            $all_results['result']      = $filtered;
            $all_results['total_results'] = count( $filtered );
        }

        wp_send_json_success( $all_results );
    }

    /**
     * Import Product
     */
    public function import_product() {
        check_ajax_referer( 'sifp_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( __( 'Unauthorized', 'si-fast-product-importer' ) );
        }

        $product_data = isset( $_POST['product'] ) ? wp_unslash( $_POST['product'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
        
        // Sanitize product data
        $product_data = $this->sanitize_product_data( $product_data );

        $importer = new \SIFlashProducts\Core\Importer();
        $result = $importer->create_woo_product( $product_data );

        if ( is_wp_error( $result ) ) {
            wp_send_json_error( $result->get_error_message() );
        }

        update_option( 'sifp_review_triggered', true );

        wp_send_json_success( array(
            'id'  => $result,
            'url' => get_edit_post_link( $result, 'url' )
        ) );
    }

    /**
     * AI Generate Product
     */
    public function ai_generate_product() {
        check_ajax_referer( 'sifp_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( __( 'Unauthorized', 'si-fast-product-importer' ) );
        }

        $input_data = isset( $_POST['data'] ) ? wp_unslash( $_POST['data'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
        
        $generator = new \SIFlashProducts\Core\AIGenerator();
        $result = $generator->generate( $input_data );

        if ( is_wp_error( $result ) ) {
            wp_send_json_error( $result->get_error_message() );
        }

        wp_send_json_success( $result );
    }

    /**
     * Test AI Connection (live, uses posted form values without saving)
     */
    public function test_ai_connection() {
        check_ajax_referer( 'sifp_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( __( 'Unauthorized', 'si-fast-product-importer' ) );
        }

        $provider_id = sanitize_key( $_POST['provider'] ?? '' );
        $model       = sanitize_text_field( wp_unslash( $_POST['model'] ?? '' ) );
        $api_key     = sanitize_text_field( wp_unslash( $_POST['api_key'] ?? '' ) );

        if ( ! $provider_id || ! $model ) {
            wp_send_json_error( __( 'Provider and model are required.', 'si-fast-product-importer' ) );
        }

        $manager = \SIFlashProducts\Core\AIProviderManager::instance();
        $provider = $manager->get_provider( $provider_id );

        if ( ! $provider ) {
            wp_send_json_error( __( 'Provider not found.', 'si-fast-product-importer' ) );
        }

        // Temporarily override options for this test
        $original_key = get_option( $provider->get_api_key_option_name() );
        $original_model = get_option( $provider->get_model_option_name() );

        // For providers that encrypt (OpenAI, Claude, OpenRouter), store raw
        if ( in_array( $provider_id, array( 'openai', 'claude', 'openrouter' ), true ) ) {
            if ( ! empty( $api_key ) ) {
                $encrypted = \SIFlashProducts\Helpers\Encryption::encrypt( $api_key );
                update_option( $provider->get_api_key_option_name(), $encrypted );
            }
        } else {
            update_option( $provider->get_api_key_option_name(), $api_key );
        }
        update_option( $provider->get_model_option_name(), $model );

        $test_prompt = __( 'Reply with ONLY the word: OK. No punctuation, no extra text, just OK.', 'si-fast-product-importer' );
        $result = $provider->call_ai( $test_prompt, false, 50 );

        // Restore original settings
        update_option( $provider->get_api_key_option_name(), $original_key );
        update_option( $provider->get_model_option_name(), $original_model );

        if ( $result['success'] && trim( strtoupper( $result['text'] ) ) === 'OK' ) {
            wp_send_json_success( __( 'Connection successful!', 'si-fast-product-importer' ) );
        } else {
            wp_send_json_error( $result['error'] ?? __( 'Connection failed. Check your API key and model.', 'si-fast-product-importer' ) );
        }
    }

    /**
     * Refresh AI models for a provider
     */
    public function refresh_models() {
        check_ajax_referer( 'sifp_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( __( 'Unauthorized', 'si-fast-product-importer' ) );
        }

        $provider_id = sanitize_key( $_POST['provider'] ?? '' );

        $cache_key = 'sifp_models_v' . \SIFlashProducts\Core\ModelRegistry::CACHE_VERSION . '_' . $provider_id;
        delete_transient( $cache_key );

        wp_send_json_success( __( 'Models refreshed.', 'si-fast-product-importer' ) );
    }

    /**
     * Sync DB
     */
    public function sync_db() {
        check_ajax_referer( 'sifp_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( __( 'Unauthorized', 'si-fast-product-importer' ) );
        }

        $upload_dir = wp_upload_dir();
        $json_file = $upload_dir['basedir'] . '/si-fast-product-importer/local_products.json';

        $db = \SIFlashProducts\Core\Database::instance();
        $success = $db->sync_json_to_db( $json_file );

        if ( $success ) {
            wp_send_json_success( __( 'Database synced successfully!', 'si-fast-product-importer' ) );
        } else {
            wp_send_json_error( __( 'Failed to sync database. Ensure the JSON file exists.', 'si-fast-product-importer' ) );
        }
    }

    /**
     * Lead submit via AJAX
     */
    public function lead_submit() {
        check_ajax_referer( 'sifp_lead_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'Unauthorized', 403 );
        }
        $email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
        $name  = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
        if ( empty( $email ) ) {
            wp_send_json_error( 'Email is required.', 400 );
        }
        $leads = get_option( 'sifp_leads', array() );
        $leads[] = array(
            'name'        => $name,
            'email'       => $email,
            'source'      => 'si-fast-product-importer',
            'lead_magnet' => 'Launch a WooCommerce Store with 1000+ Products in 48h',
            'timestamp'   => current_time( 'mysql' ),
        );
        update_option( 'sifp_leads', $leads );
        $webhook_url = get_option( 'sifp_lead_webhook_url', '' );
        if ( ! empty( $webhook_url ) ) {
            wp_safe_remote_post( $webhook_url, array(
                'body'    => array(
                    'name'        => $name,
                    'email'       => $email,
                    'source'      => 'si-fast-product-importer',
                    'lead_magnet' => 'Launch a WooCommerce Store with 1000+ Products in 48h',
                ),
                'timeout' => 10,
            ) );
        }
        wp_send_json_success( array( 'message' => 'Thank you! Check your email for the free guide.' ) );
    }

    /**
     * Sanitize product data
     */
    private function sanitize_product_data( $data ) {
        if ( ! is_array( $data ) ) {
            return sanitize_text_field( $data );
        }

        $sanitized = array();
        foreach ( $data as $key => $value ) {
            if ( is_array( $value ) ) {
                $sanitized[$key] = $this->sanitize_product_data( $value );
            } else {
                switch ( $key ) {
                    case 'post_content':
                        $sanitized[$key] = wp_kses_post( $value );
                        break;
                    case 'regular_price':
                    case 'sale_price':
                        // Strip everything except numbers and dots
                        $sanitized[$key] = preg_replace( '/[^0-9.]/', '', str_replace( ',', '.', $value ) );
                        break;
                    case 'sku':
                        $sanitized[$key] = sanitize_text_field( strtoupper( $value ) );
                        break;
                    default:
                        $sanitized[$key] = sanitize_text_field( $value );
                        break;
                }
            }
        }
        return $sanitized;
    }

    /**
     * Map language code to category names for local DB filtering
     */
    private function get_categories_for_language( $lang ) {
        if ( 'it' === $lang ) {
            return array( 'Elettronica', 'Casa', 'Abbigliamento', 'Bellezza', 'Sport' );
        }
        return array( 'Electronics', 'Home', 'Clothing', 'Beauty', 'Sports' );
    }
}
