<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

// Register Service Category taxonomy for Services CPT.
add_action( 'init', function() {
    $labels = array(
        'name'              => _x( 'Service Categories', 'taxonomy general name', 'at-your-service' ),
        'singular_name'     => _x( 'Service Category', 'taxonomy singular name', 'at-your-service' ),
        'search_items'      => __( 'Search Service Categories', 'at-your-service' ),
        'all_items'         => __( 'All Service Categories', 'at-your-service' ),
        'parent_item'       => __( 'Parent Service Category', 'at-your-service' ),
        'parent_item_colon' => __( 'Parent Service Category:', 'at-your-service' ),
        'edit_item'         => __( 'Edit Service Category', 'at-your-service' ),
        'update_item'       => __( 'Update Service Category', 'at-your-service' ),
        'add_new_item'      => __( 'Add New Service Category', 'at-your-service' ),
        'new_item_name'     => __( 'New Service Category Name', 'at-your-service' ),
        'menu_name'         => __( 'Service Categories', 'at-your-service' ),
    );

    register_taxonomy( 'service_category', array( 'services' ), array(
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'service-category' ),
        'show_in_rest'      => true,
    ) );
} );

// Meta boxes for Services (simplified: no testimonial or repeater fields).
add_action( 'add_meta_boxes', function() {
    add_meta_box( 'service_seo_fields', __( 'Foundational SEO Fields', 'at-your-service' ), 'atys_render_service_seo_box', 'services', 'normal', 'high' );
    add_meta_box( 'service_content_fields', __( 'Content Settings', 'at-your-service' ), 'atys_render_service_content_box', 'services', 'normal', 'default' );
    add_meta_box( 'service_branding_fields', __( 'Branding & Visual Fields', 'at-your-service' ), 'atys_render_service_branding_box', 'services', 'normal', 'default' );
    add_meta_box( 'service_cta_fields', __( 'Call To Action', 'at-your-service' ), 'atys_render_service_cta_box', 'services', 'side', 'default' );
    add_meta_box( 'service_contact_fields', __( 'Contact', 'at-your-service' ), 'atys_render_service_contact_box', 'services', 'side', 'default' );
} );

// Media for image fields.
add_action( 'admin_enqueue_scripts', function() {
    $screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
    if ( $screen && 'services' === $screen->post_type ) {
        wp_enqueue_media();
    }
} );

function atys_render_service_seo_box( $post ) {
    wp_nonce_field( 'atys_service_fields_save', 'atys_service_fields_nonce' );
    $seo_title      = get_post_meta( $post->ID, '_seo_title', true );
    $meta_desc      = get_post_meta( $post->ID, '_meta_description', true );
    $target_keyword = get_post_meta( $post->ID, '_target_keyword', true );
    $canonical_url  = get_post_meta( $post->ID, '_canonical_url', true );
    echo '<p><label for="_seo_title"><strong>' . esc_html__( 'SEO Title / Meta Title', 'at-your-service' ) . '</strong></label><br />';
    echo '<input type="text" id="_seo_title" name="_seo_title" value="' . esc_attr( $seo_title ) . '" class="widefat" maxlength="70" /></p>';
    echo '<p><label for="_meta_description"><strong>' . esc_html__( 'Meta Description', 'at-your-service' ) . '</strong></label><br />';
    echo '<textarea id="_meta_description" name="_meta_description" rows="3" class="widefat" maxlength="160">' . esc_textarea( $meta_desc ) . '</textarea></p>';
    echo '<p><label for="_target_keyword"><strong>' . esc_html__( 'Target Keyword/Phrase', 'at-your-service' ) . '</strong></label><br />';
    echo '<input type="text" id="_target_keyword" name="_target_keyword" value="' . esc_attr( $target_keyword ) . '" class="widefat" /></p>';
    echo '<p><label for="_canonical_url"><strong>' . esc_html__( 'Canonical URL', 'at-your-service' ) . '</strong></label><br />';
    echo '<input type="url" id="_canonical_url" name="_canonical_url" value="' . esc_attr( $canonical_url ) . '" class="widefat" placeholder="https://example.com/" /></p>';
}

function atys_render_service_content_box( $post ) {
    $h1_subtitle = get_post_meta( $post->ID, '_h1_subtitle', true );
    echo '<p><label for="_h1_subtitle"><strong>' . esc_html__( 'Main Service Value Proposition / H1 Subtitle', 'at-your-service' ) . '</strong></label><br />';
    echo '<input type="text" id="_h1_subtitle" name="_h1_subtitle" value="' . esc_attr( $h1_subtitle ) . '" class="widefat" /></p>';
}

function atys_render_service_branding_box( $post ) {
    $hero_image_id   = (int) get_post_meta( $post->ID, '_hero_image_id', true );
    $hero_video_url  = get_post_meta( $post->ID, '_hero_video_oembed', true );
    $thumb = $hero_image_id ? wp_get_attachment_image( $hero_image_id, array( 150, 150 ) ) : '';
    echo '<p><label for="_hero_image_id"><strong>' . esc_html__( 'Primary Hero Image', 'at-your-service' ) . '</strong></label><br />';
    echo '<input type="hidden" id="_hero_image_id" name="_hero_image_id" value="' . esc_attr( $hero_image_id ) . '" />';
    echo '<button type="button" class="button atys-image-select" data-target="_hero_image_id">' . esc_html__( 'Select Image', 'at-your-service' ) . '</button> ';
    echo '<button type="button" class="button atys-image-clear" data-target="_hero_image_id">' . esc_html__( 'Clear', 'at-your-service' ) . '</button>';
    echo '<div class="atys-image-preview">' . ( $thumb ? $thumb : '' ) . '</div></p>';
    echo '<p><label for="_hero_video_oembed"><strong>' . esc_html__( 'Primary Hero Video (oEmbed URL)', 'at-your-service' ) . '</strong></label><br />';
    echo '<input type="url" id="_hero_video_oembed" name="_hero_video_oembed" value="' . esc_attr( $hero_video_url ) . '" class="widefat" placeholder="https://youtu.be/..." /></p>';
}

function atys_render_service_cta_box( $post ) {
    $cta_text = get_post_meta( $post->ID, '_cta_text', true );
    $cta_url  = get_post_meta( $post->ID, '_cta_url', true );
    echo '<p><label for="_cta_text"><strong>' . esc_html__( 'CTA Button Text', 'at-your-service' ) . '</strong></label><br />';
    echo '<input type="text" id="_cta_text" name="_cta_text" value="' . esc_attr( $cta_text ) . '" class="widefat" /></p>';
    echo '<p><label for="_cta_url"><strong>' . esc_html__( 'CTA URL', 'at-your-service' ) . '</strong></label><br />';
    echo '<input type="url" id="_cta_url" name="_cta_url" value="' . esc_attr( $cta_url ) . '" class="widefat" placeholder="https://..." /></p>';
}

function atys_render_service_contact_box( $post ) {
    $contact_email   = get_post_meta( $post->ID, '_contact_email', true );
    $contact_form_id = get_post_meta( $post->ID, '_contact_form_id', true );
    echo '<p><label for="_contact_email"><strong>' . esc_html__( 'Primary Contact Email', 'at-your-service' ) . '</strong></label><br />';
    echo '<input type="email" id="_contact_email" name="_contact_email" value="' . esc_attr( $contact_email ) . '" class="widefat" placeholder="name@example.com" /></p>';
    echo '<p><label for="_contact_form_id"><strong>' . esc_html__( 'Form ID (if using a form plugin)', 'at-your-service' ) . '</strong></label><br />';
    echo '<input type="text" id="_contact_form_id" name="_contact_form_id" value="' . esc_attr( $contact_form_id ) . '" class="widefat" placeholder="e.g. 123 or form-key" /></p>';
}

// Save (no deliverables/FAQ/testimonial fields).
add_action( 'save_post_services', function( $post_id, $post, $update ) {
    if ( ! isset( $_POST['atys_service_fields_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['atys_service_fields_nonce'] ) ), 'atys_service_fields_save' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
    if ( ! current_user_can( 'edit_post', $post_id ) ) { return; }

    $map = array(
        '_seo_title'           => 'sanitize_text_field',
        '_meta_description'    => 'sanitize_textarea_field',
        '_target_keyword'      => 'sanitize_text_field',
        '_canonical_url'       => 'esc_url_raw',
        '_h1_subtitle'         => 'sanitize_text_field',
        '_hero_image_id'       => 'absint',
        '_hero_video_oembed'   => 'esc_url_raw',
        '_cta_text'            => 'sanitize_text_field',
        '_cta_url'             => 'esc_url_raw',
        '_contact_email'       => 'sanitize_email',
        '_contact_form_id'     => 'sanitize_text_field',
    );

    foreach ( $map as $key => $cb ) {
        if ( isset( $_POST[ $key ] ) ) {
            $raw = wp_unslash( $_POST[ $key ] );
            $val = is_array( $raw ) ? array() : call_user_func( $cb, $raw );
            update_post_meta( $post_id, $key, $val );
        } else {
            delete_post_meta( $post_id, $key );
        }
    }
}, 10, 3 );

// Expose meta via REST (for block bindings in Site Editor).
add_action( 'init', function() {
    $keys = array(
        '_seo_title','_meta_description','_target_keyword','_canonical_url','_h1_subtitle',
        '_hero_image_id','_hero_video_oembed','_cta_text','_cta_url','_contact_email','_contact_form_id',
    );
    foreach ( $keys as $key ) {
        register_post_meta( 'services', $key, array(
            'show_in_rest' => true,
            'single'       => true,
            'type'         => 'string',
            'auth_callback'=> function() { return current_user_can( 'edit_posts' ); },
        ) );
    }
} );

// Minimal inline JS for hero image select/clear.
add_action( 'admin_print_footer_scripts', function() {
    $screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
    if ( ! $screen || 'services' !== $screen->post_type ) { return; }
    ?>
    <style>.atys-image-preview img { display:inline-block; margin-left:8px; vertical-align:middle; }</style>
    <script>
    (function($){
        var mediaFrame;
        function openMedia(targetInput){
            if ( mediaFrame ) { mediaFrame.open(); return; }
            mediaFrame = wp.media({ title: 'Select Image', button: { text: 'Use this image' }, multiple: false });
            mediaFrame.on('select', function(){
                var attachment = mediaFrame.state().get('selection').first().toJSON();
                var $input = $(targetInput);
                $input.val(attachment.id);
                var $prev = $input.closest('p').find('.atys-image-preview');
                var url = (attachment.sizes && (attachment.sizes.thumbnail||attachment.sizes.medium)) ? (attachment.sizes.thumbnail||attachment.sizes.medium).url : attachment.url;
                $prev.html('<img src="'+url+'" width="100" height="100" />');
            });
            mediaFrame.open();
        }
        $(document).on('click', '.atys-image-select', function(){
            var target = $(this).data('target');
            var $input = $('[name="'+target.replace(/([\\[\\]])/g,'\\$1')+'"]');
            if (! $input.length) { $input = $('#'+target); }
            openMedia($input);
        });
        $(document).on('click', '.atys-image-clear', function(){
            var target = $(this).data('target');
            var $input = $('[name="'+target.replace(/([\\[\\]])/g,'\\$1')+'"]');
            if (! $input.length) { $input = $('#'+target); }
            $input.val('');
            $input.closest('p').find('.atys-image-preview').empty();
        });
    })(jQuery);
    </script>
    <?php
} );

