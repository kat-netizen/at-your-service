<?php
/**
 * At Your Service functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_Five
 * @since At Your Service 1.0
 */

// Adds theme support for post formats.
if ( ! function_exists( 'at_your_service_post_format_setup' ) ) :
	/**
	 * Adds theme support for post formats.
	 *
	 * @since At Your Service 1.0
	 *
	 * @return void
	 */
	function at_your_service_post_format_setup() {
		add_theme_support( 'post-formats', array( 'aside', 'audio', 'chat', 'gallery', 'image', 'link', 'quote', 'status', 'video' ) );
	}
endif;
add_action( 'after_setup_theme', 'at_your_service_post_format_setup' );

// Enqueues editor-style.css in the editors.
if ( ! function_exists( 'at_your_service_editor_style' ) ) :
	/**
	 * Enqueues editor-style.css in the editors.
	 *
	 * @since At Your Service 1.0
	 *
	 * @return void
	 */
	function at_your_service_editor_style() {
		add_editor_style( 'assets/css/editor-style.css' );
	}
endif;
add_action( 'after_setup_theme', 'at_your_service_editor_style' );

// Enqueues style.css on the front.
if ( ! function_exists( 'at_your_service_enqueue_styles' ) ) :
	/**
	 * Enqueues style.css on the front.
	 *
	 * @since At Your Service 1.0
	 *
	 * @return void
	 */
	function at_your_service_enqueue_styles() {
		wp_enqueue_style(
			'at-your-service-style',
			get_parent_theme_file_uri( 'style.css' ),
			array(),
			wp_get_theme()->get( 'Version' )
		);
	}
endif;
add_action( 'wp_enqueue_scripts', 'at_your_service_enqueue_styles' );

// Registers custom block styles.
if ( ! function_exists( 'at_your_service_block_styles' ) ) :
	/**
	 * Registers custom block styles.
	 *
	 * @since At Your Service 1.0
	 *
	 * @return void
	 */
	function at_your_service_block_styles() {
		register_block_style(
			'core/list',
			array(
				'name'         => 'checkmark-list',
				'label'        => __( 'Checkmark', 'at-your-service' ),
				'inline_style' => '
				ul.is-style-checkmark-list {
					list-style-type: "\2713";
				}

				ul.is-style-checkmark-list li {
					padding-inline-start: 1ch;
				}',
			)
		);
	}
endif;
add_action( 'init', 'at_your_service_block_styles' );

// Registers pattern categories.
if ( ! function_exists( 'at_your_service_pattern_categories' ) ) :
	/**
	 * Registers pattern categories.
	 *
	 * @since At Your Service 1.0
	 *
	 * @return void
	 */
	function at_your_service_pattern_categories() {

		register_block_pattern_category(
			'at_your_service_page',
			array(
				'label'       => __( 'Pages', 'at-your-service' ),
				'description' => __( 'A collection of full page layouts.', 'at-your-service' ),
			)
		);

		register_block_pattern_category(
			'at_your_service_post-format',
			array(
				'label'       => __( 'Post formats', 'at-your-service' ),
				'description' => __( 'A collection of post format patterns.', 'at-your-service' ),
			)
		);
	}
endif;
add_action( 'init', 'at_your_service_pattern_categories' );

// Registers block binding sources.
if ( ! function_exists( 'at_your_service_register_block_bindings' ) ) :
	/**
	 * Registers the post format block binding source.
	 *
	 * @since At Your Service 1.0
	 *
	 * @return void
	 */
	function at_your_service_register_block_bindings() {
		register_block_bindings_source(
			'at-your-service/format',
			array(
				'label'              => _x( 'Post format name', 'Label for the block binding placeholder in the editor', 'at-your-service' ),
				'get_value_callback' => 'at_your_service_format_binding',
			)
		);
	}
endif;
add_action( 'init', 'at_your_service_register_block_bindings' );

// Registers block binding callback function for the post format name.
if ( ! function_exists( 'at_your_service_format_binding' ) ) :
    /**
     * Callback function for the post format name block binding source.
     *
     * @since At Your Service 1.0
     *
     * @return string|void Post format name, or nothing if the format is 'standard'.
     */
    function at_your_service_format_binding() {
        $post_format_slug = get_post_format();

        if ( $post_format_slug && 'standard' !== $post_format_slug ) {
            return get_post_format_string( $post_format_slug );
        }
    }
endif;

// Registers the "services" custom post type.
if ( ! function_exists( 'at_your_service_register_services_cpt' ) ) :
    /**
     * Register a custom post type for Services to create SEO-friendly service pages.
     *
     * @since At Your Service 1.0
     *
     * @return void
     */
    function at_your_service_register_services_cpt() {
        $labels = array(
            'name'                     => _x( 'Services', 'Post type general name', 'at-your-service' ),
            'singular_name'            => _x( 'Service', 'Post type singular name', 'at-your-service' ),
            'menu_name'                => _x( 'Services', 'Admin Menu text', 'at-your-service' ),
            'name_admin_bar'           => _x( 'Service', 'Add New on Toolbar', 'at-your-service' ),
            'add_new'                  => __( 'Add New', 'at-your-service' ),
            'add_new_item'             => __( 'Add New Service', 'at-your-service' ),
            'new_item'                 => __( 'New Service', 'at-your-service' ),
            'edit_item'                => __( 'Edit Service', 'at-your-service' ),
            'view_item'                => __( 'View Service', 'at-your-service' ),
            'all_items'                => __( 'All Services', 'at-your-service' ),
            'search_items'             => __( 'Search Services', 'at-your-service' ),
            'parent_item_colon'        => __( 'Parent Service:', 'at-your-service' ),
            'not_found'                => __( 'No services found.', 'at-your-service' ),
            'not_found_in_trash'       => __( 'No services found in Trash.', 'at-your-service' ),
            'archives'                 => __( 'Service Archives', 'at-your-service' ),
            'insert_into_item'         => __( 'Insert into service', 'at-your-service' ),
            'uploaded_to_this_item'    => __( 'Uploaded to this service', 'at-your-service' ),
            'filter_items_list'        => __( 'Filter services list', 'at-your-service' ),
            'items_list_navigation'    => __( 'Services list navigation', 'at-your-service' ),
            'items_list'               => __( 'Services list', 'at-your-service' ),
            'item_published'           => __( 'Service published.', 'at-your-service' ),
            'item_published_privately' => __( 'Service published privately.', 'at-your-service' ),
            'item_reverted_to_draft'   => __( 'Service reverted to draft.', 'at-your-service' ),
            'item_scheduled'           => __( 'Service scheduled.', 'at-your-service' ),
            'item_updated'             => __( 'Service updated.', 'at-your-service' ),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'hierarchical'       => true, // Allow parent/child services for flexible URLs.
            'show_in_menu'       => true,
            'show_in_rest'       => true, // Gutenberg + REST.
            'menu_position'      => 20,
            'menu_icon'          => 'dashicons-hammer',
            'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'page-attributes' ),
            'taxonomies'         => array( 'category', 'post_tag' ),
            'has_archive'        => 'services',
            'rewrite'            => array( 'slug' => 'services', 'with_front' => false, 'hierarchical' => true ),
            'publicly_queryable' => true,
            'exclude_from_search'=> false,
            'show_in_nav_menus'  => true,
            'capability_type'    => 'page',
            'map_meta_cap'       => true,
            // Provide a sensible default block template for service pages.
            'template'           => array(
                array( 'core/cover', array( 'useFeaturedImage' => true, 'dimRatio' => 30, 'minHeight' => 320 ), array(
                    array( 'core/heading', array( 'level' => 1, 'placeholder' => __( 'Service Title', 'at-your-service' ) ) ),
                ) ),
                array( 'core/paragraph', array( 'placeholder' => __( 'Brief introduction describing this service…', 'at-your-service' ) ) ),
                array( 'core/separator', array() ),
                array( 'core/heading', array( 'level' => 2, 'content' => __( 'Overview', 'at-your-service' ) ) ),
                array( 'core/paragraph', array( 'placeholder' => __( 'Add details, benefits, and unique value.', 'at-your-service' ) ) ),
            ),
            'template_lock'      => 'all',
        );

        register_post_type( 'services', $args );
    }
endif;
add_action( 'init', 'at_your_service_register_services_cpt' );

// Flush rewrites on theme switch to register the services URLs.
if ( ! function_exists( 'at_your_service_flush_rewrite_on_switch' ) ) :
    /**
     * Ensure pretty permalinks for Services are registered after theme activation.
     *
     * @since At Your Service 1.0
     *
     * @return void
     */
    function at_your_service_flush_rewrite_on_switch() {
        // Register CPT before flushing to make sure rules exist.
        at_your_service_register_services_cpt();
        flush_rewrite_rules();
    }
endif;
add_action( 'after_switch_theme', 'at_your_service_flush_rewrite_on_switch' );

// Include custom fields and taxonomy for Services.
require_once get_template_directory() . '/custom-fields.php';

// Register theme dynamic blocks for services.
add_action( 'init', function() {
    $base = get_template_directory() . '/blocks';
    $blocks = array(
        'service-title' => 'atys_render_service_title_block',
        'service-intro' => 'atys_render_service_intro_block',
        'service-cta'   => 'atys_render_service_cta_block',
    );
    foreach ( $blocks as $dir => $cb ) {
        $path = $base . '/' . $dir;
        if ( file_exists( $path . '/block.json' ) ) {
            if ( function_exists( 'register_block_type_from_metadata' ) ) {
                register_block_type_from_metadata( $path, array( 'render_callback' => $cb ) );
            } else {
                register_block_type( $path, array( 'render_callback' => $cb ) );
            }
        }
    }
} );

// Render: Service Title block.
function atys_render_service_title_block( $attributes = array(), $content = '', $block = null ) {
    if ( ! in_the_loop() && ! is_singular() ) { return ''; }
    $title = get_the_title();
    if ( '' === $title ) { return ''; }
    $tag = isset( $attributes['level'] ) ? 'h' . max( 1, min( 6, (int) $attributes['level'] ) ) : 'h1';
    return '<' . $tag . ' class="atys-service-title">' . esc_html( $title ) . '</' . $tag . '>';
}

// Render: Service Intro block (excerpt with fallback to trimmed content).
function atys_render_service_intro_block( $attributes = array(), $content = '', $block = null ) {
    if ( ! in_the_loop() && ! is_singular() ) { return ''; }
    $post = get_post();
    if ( ! $post ) { return ''; }
    $excerpt = has_excerpt( $post ) ? get_the_excerpt( $post ) : '';
    if ( '' === $excerpt ) {
        $excerpt = wp_trim_words( wp_strip_all_tags( $post->post_content ), 40 );
    }
    if ( '' === $excerpt ) { return ''; }
    return '<p class="atys-service-intro">' . esc_html( $excerpt ) . '</p>';
}

// Render: Service CTA block (uses meta _cta_text and _cta_url).
function atys_render_service_cta_block( $attributes = array(), $content = '', $block = null ) {
    if ( ! in_the_loop() && ! is_singular() ) { return ''; }
    $post_id = get_the_ID();
    $text = get_post_meta( $post_id, '_cta_text', true );
    $url  = get_post_meta( $post_id, '_cta_url', true );
    if ( ! $text || ! $url ) { return ''; }
    $rel  = isset( $attributes['rel'] ) ? esc_attr( $attributes['rel'] ) : '';
    $target = isset( $attributes['target'] ) ? esc_attr( $attributes['target'] ) : '';
    $attr_rel = $rel ? ' rel="' . $rel . '"' : '';
    $attr_target = $target ? ' target="' . $target . '"' : '';
    return '<div class="wp-block-buttons"><div class="wp-block-button"><a class="wp-block-button__link wp-element-button atys-service-cta" href="' . esc_url( $url ) . '"' . $attr_rel . $attr_target . '>' . esc_html( $text ) . '</a></div></div>';
}
