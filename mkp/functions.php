<?php
if (!defined('ABSPATH')) {
    exit;
}

function mkp_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', array('search-form', 'gallery', 'caption'));

    // Register navigation menu
    register_nav_menus(array(
        'main-menu' => __('Main Menu', 'mkp'),
    ));
}
add_action('after_setup_theme', 'mkp_setup');

function mkp_enqueue_assets()
{
    wp_enqueue_style( 'flaticon', 'https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css');
    
    // Add FontAwesome
    wp_enqueue_style('fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', array(), '6.5.1');

    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js', array(), null, true);
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css');    
    
    wp_enqueue_script( 'jquery', 'https://code.jquery.com/jquery-3.6.4.min.js', array(), null, true );
    wp_enqueue_script('tailwindcss', 'https://cdn.tailwindcss.com', array(), '3.4.1');
    wp_add_inline_script('tailwindcss', "
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'custom-white': '#ffffff',
                        'custom-blue': '#6A00F4',
                        'custom-purple': '#D700FF',
                        'custom-red': '#E94565',
                        'custom-blue2': '#55B5F0',
                        'yamahaBlue': '#00204A',
                        'yamahaBlue2': '#0060AC',
                        'yamahaRed': '#E60012'
                    }
                }
            }
        }
    ");

    wp_enqueue_style('theme-style', get_stylesheet_uri(), array(), wp_get_theme()->get('Version'));
    wp_enqueue_script('circlr-js', get_template_directory_uri() . '/js/circlr.min.js', array('jquery'), null, true);
    wp_enqueue_script('mkp-circlr-init', get_template_directory_uri() . '/js/mkp-circlr-init-enhanced.js', array('jquery', 'circlr-js'), null, true);

    // Merged from enqueue_custom_scripts
    if (is_archive() || is_home() || is_search()) {
        wp_enqueue_script('mkp-infinite-scroll', get_template_directory_uri() . '/js/infinite-scroll.js', array('jquery'), null, true);
    }
    wp_enqueue_script('whatsapp-script', get_template_directory_uri() . '/js/whatsapp.js', array(), null, true);
    wp_enqueue_script('mkp-main-script', get_template_directory_uri() . '/js/script.js', array('jquery'), null, true);
}
add_action('wp_enqueue_scripts', 'mkp_enqueue_assets');

function mkp_register_post_types()
{
    register_post_type('about', array(
        'labels' => array(
            'name' => __('About', 'mkp'),
            'singular_name' => __('About', 'mkp'),
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'about'),
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
    ));

    register_post_type('motor', array(
        'labels' => array(
            'name' => __('Motor', 'mkp'),
            'singular_name' => __('Motor', 'mkp'),
            'add_new_item' => __('Add New Motor', 'mkp'),
            'edit_item' => __('Edit Motor', 'mkp'),
            'new_item' => __('New Motor', 'mkp'),
            'view_item' => __('View Motor', 'mkp'),
            'search_items' => __('Search Motor', 'mkp'),
            'not_found' => __('No motors found', 'mkp'),
            'not_found_in_trash' => __('No motors found in Trash', 'mkp'),
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'motor'),
        'supports' => array('title', 'editor', 'thumbnail'),
        'menu_icon' => 'dashicons-motorcycle',
    ));

    register_post_type('accessories', array(
        'labels' => array(
            'name' => __('accessories', 'mkp'),
            'singular_name' => __('accessories', 'mkp'),
            'add_new_item' => __('Add New accessories', 'mkp'),
            'edit_item' => __('Edit accessories', 'mkp'),
            'new_item' => __('New accessories', 'mkp'),
            'view_item' => __('View accessories', 'mkp'),
            'search_items' => __('Search accessories', 'mkp'),
            'not_found' => __('No accessories found', 'mkp'),
            'not_found_in_trash' => __('No accessories found in Trash', 'mkp'),
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'accessories'),
        'supports' => array('title', 'editor', 'thumbnail'),
        'menu_icon' => 'dashicons-cart',
    ));

    // Merged from register_booking_post_type
    register_post_type('booking', array(
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => array('slug' => 'booking'),
        'supports'           => array('title', 'editor', 'custom-fields'),
        'menu_icon'          => 'dashicons-calendar-alt',
    ));

    // Merged from create_news_post_type
    register_post_type('news', array(
        'labels'             => array(
            'name'                  => _x('News', 'Post type general name', 'textdomain'),
            'singular_name'         => _x('News Item', 'Post type singular name', 'textdomain'),
            'menu_name'             => _x('News', 'Admin Menu text', 'textdomain'),
            'name_admin_bar'        => _x('News Item', 'Add New on Toolbar', 'textdomain'),
            'add_new'               => __('Add New', 'textdomain'),
            'add_new_item'          => __('Add New News Item', 'textdomain'),
            'new_item'              => __('New News Item', 'textdomain'),
            'edit_item'             => __('Edit News Item', 'textdomain'),
            'view_item'             => __('View News Item', 'textdomain'),
            'all_items'             => __('All News', 'textdomain'),
            'search_items'          => __('Search News', 'textdomain'),
            'not_found'             => __('No news found.', 'textdomain'),
            'not_found_in_trash'    => __('No news found in Trash.', 'textdomain'),
        ),
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'news'),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-media-document',
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt', 'author', 'custom-fields'),
    ));
}
add_action('init', 'mkp_register_post_types');

function mkp_register_taxonomies() {
    $kategori_labels = array(
        'name' => _x('Kategori Produk', 'taxonomy general name', 'mkp'),
        'singular_name' => _x('Kategori Produk', 'taxonomy singular name', 'mkp'),
        'search_items' => __('Search Kategori', 'mkp'),
        'all_items' => __('All Kategori', 'mkp'),
        'parent_item' => __('Parent Kategori', 'mkp'),
        'parent_item_colon' => __('Parent Kategori:', 'mkp'),
        'edit_item' => __('Edit Kategori', 'mkp'),
        'update_item' => __('Update Kategori', 'mkp'),
        'add_new_item' => __('Add New Kategori', 'mkp'),
        'new_item_name' => __('New Kategori Name', 'mkp'),
        'menu_name' => __('Kategori Produk', 'mkp'),
    );

    register_taxonomy('kategori_produk', array('motor'), array(
        'hierarchical' => true,
        'labels' => $kategori_labels,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'kategori-produk'),
    ));

    $subkategori_labels = array(
        'name' => _x('Subkategori Produk', 'taxonomy general name', 'mkp'),
        'singular_name' => _x('Subkategori Produk', 'taxonomy singular name', 'mkp'),
        'search_items' => __('Search Subkategori', 'mkp'),
        'all_items' => __('All Subkategori', 'mkp'),
        'parent_item' => __('Parent Subkategori', 'mkp'),
        'parent_item_colon' => __('Parent Subkategori:', 'mkp'),
        'edit_item' => __('Edit Subkategori', 'mkp'),
        'update_item' => __('Update Subkategori', 'mkp'),
        'add_new_item' => __('Add New Subkategori', 'mkp'),
        'new_item_name' => __('New Subkategori Name', 'mkp'),
        'menu_name' => __('Subkategori Produk', 'mkp'),
    );

    register_taxonomy('subkategori_produk', array('motor'), array(
        'hierarchical' => true,
        'labels' => $subkategori_labels,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'subkategori-produk'),
    ));

    $kategori_accessories_labels = array(
        'name' => _x('Kategori accessories', 'taxonomy general name', 'mkp'),
        'singular_name' => _x('Kategori accessories', 'taxonomy singular name', 'mkp'),
        'search_items' => __('Search Kategori accessories', 'mkp'),
        'all_items' => __('All Kategori accessories', 'mkp'),
        'parent_item' => __('Parent Kategori accessories', 'mkp'),
        'parent_item_colon' => __('Parent Kategori accessories:', 'mkp'),
        'edit_item' => __('Edit Kategori accessories', 'mkp'),
        'update_item' => __('Update Kategori accessories', 'mkp'),
        'add_new_item' => __('Add New Kategori accessories', 'mkp'),
        'new_item_name' => __('New Kategori accessories Name', 'mkp'),
        'menu_name' => __('Kategori accessories', 'mkp'),
    );

    register_taxonomy('kategori_accessories', array('accessories'), array(
        'hierarchical' => true,
        'labels' => $kategori_accessories_labels,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'kategori-accessories'),
    ));

    $subkategori_accessories_labels = array(
        'name' => _x('Subkategori accessories', 'taxonomy general name', 'mkp'),
        'singular_name' => _x('Subkategori accessories', 'taxonomy singular name', 'mkp'),
        'search_items' => __('Search Subkategori accessories', 'mkp'),
        'all_items' => __('All Subkategori accessories', 'mkp'),
        'parent_item' => __('Parent Subkategori accessories', 'mkp'),
        'parent_item_colon' => __('Parent Subkategori accessories:', 'mkp'),
        'edit_item' => __('Edit Subkategori accessories', 'mkp'),
        'update_item' => __('Update Subkategori accessories', 'mkp'),
        'add_new_item' => __('Add New Subkategori accessories', 'mkp'),
        'new_item_name' => __('New Subkategori accessories Name', 'mkp'),
        'menu_name' => __('Subkategori accessories', 'mkp'),
    );

    register_taxonomy('subkategori_accessories', array('accessories'), array(
        'hierarchical' => true,
        'labels' => $subkategori_accessories_labels,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'subkategori-accessories'),
    ));
}
add_action('init', 'mkp_register_taxonomies', 0);

// Custom fields for 360 images on subkategori_produk taxonomy
function mkp_add_360_images_field_to_subkategori_produk() {
    ?>
    <div class="form-field term-360-images-wrap">
        <label for="term_meta_360_images"><?php _e('360 Product Images', 'mkp'); ?></label>
        <div id="mkp_360_images_container">
            <ul class="mkp_360_images_list">
                <?php
                ?>
            </ul>
            <input type="hidden" id="term_meta_360_images" name="term_meta[360_images]" value="">
            <button type="button" class="button mkp_add_360_images_button"><?php _e('Add/Edit 360 Images', 'mkp'); ?></button>
        </div>
        <p class="description"><?php _e('Unggah 36 foto produk dari berbagai sudut untuk membuat preview 360 derajat.', 'mkp'); ?></p>
    </div>
    <?php
}
add_action('subkategori_produk_add_form_fields', 'mkp_add_360_images_field_to_subkategori_produk', 10, 2);

function mkp_edit_360_images_field_to_subkategori_produk($term) {
    $image_ids = get_term_meta($term->term_id, '360_images', true);
    $image_ids_array = !empty($image_ids) ? explode(',', $image_ids) : array();
    ?>
    <tr class="form-field term-360-images-wrap">
        <th scope="row"><label for="term_meta_360_images"><?php _e('360 Product Images', 'mkp'); ?></label></th>
        <td>
            <div id="mkp_360_images_container">
                <ul class="mkp_360_images_list">
                    <?php
                    if (!empty($image_ids_array)) {
                        foreach ($image_ids_array as $image_id) {
                            echo '<li>' . wp_get_attachment_image($image_id, 'thumbnail') . '<a href="#" class="mkp_remove_360_image">x</a></li>';
                        }
                    }
                    ?>
                </ul>
                <input type="hidden" id="term_meta_360_images" name="term_meta[360_images]" value="<?php echo esc_attr($image_ids); ?>">
                <button type="button" class="button mkp_add_360_images_button"><?php _e('Add/Edit 360 Images', 'mkp'); ?></button>
            </div>
            <p class="description"><?php _e('Unggah 36 foto produk dari berbagai sudut untuk membuat preview 360 derajat.', 'mkp'); ?></p>
        </td>
    </tr>
    <?php
}
add_action('subkategori_produk_edit_form_fields', 'mkp_edit_360_images_field_to_subkategori_produk', 10, 2);

function mkp_save_360_images_meta_subkategori_produk($term_id) {
    if (isset($_POST['term_meta']['360_images'])) {
        $image_ids = sanitize_text_field($_POST['term_meta']['360_images']);
        update_term_meta($term_id, '360_images', $image_ids);
    }
}
add_action('edited_subkategori_produk', 'mkp_save_360_images_meta_subkategori_produk', 10, 2);
add_action('created_subkategori_produk', 'mkp_save_360_images_meta_subkategori_produk', 10, 2);

function mkp_enqueue_360_images_scripts() {
    // Only load on taxonomy edit/add screens for subkategori_produk
    $screen = get_current_screen();
    if (is_object($screen) && ($screen->taxonomy === 'subkategori_produk')) {
        wp_enqueue_media(); // Enqueue WordPress media uploader scripts
        wp_enqueue_script(
            'mkp-360-images-uploader',
            get_template_directory_uri() . '/js/360-images-uploader.js', // We will create this file
            array('jquery', 'media-upload', 'thickbox'),
            null,
            true
        );
        wp_enqueue_style('thickbox'); // For the media uploader modal
    }
}
add_action('admin_enqueue_scripts', 'mkp_enqueue_360_images_scripts');

function mkp_get_360_images_for_subkategori($term_id) {
    $image_ids_string = get_term_meta($term_id, '360_images', true);
    $image_ids = !empty($image_ids_string) ? explode(',', $image_ids_string) : array();
    $image_urls = array();

    foreach ($image_ids as $image_id) {
        $image_url = wp_get_attachment_url($image_id);
        if ($image_url) {
            $image_urls[] = $image_url;
        }
    }
    return $image_urls;
}
function custom_contact_route() {
    add_rewrite_rule('^contact/?$', 'index.php?custom_contact=1', 'top');
}
add_action('init', 'custom_contact_route');

function add_custom_contact_query_var($vars) {
    $vars[] = 'custom_contact';
    return $vars;
}
add_filter('query_vars', 'add_custom_contact_query_var');

function load_custom_contact_template($template) {
    if (get_query_var('custom_contact') == 1) {
        return locate_template('page-contact.php');
    }
    return $template;
}
add_filter('template_include', 'load_custom_contact_template');

// disable WordPress Admin Bar on Frontend
add_filter('show_admin_bar', '__return_false');

// register Widget Area
function mkp_register_sidebar()
{
    register_sidebar(array(
        'name' => __('Sidebar', 'mkp'),
        'id' => 'sidebar-1',
        'description' => __('Add widgets here.', 'mkp'),
        'before_widget' => '<div class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));
}
add_action('widgets_init', 'mkp_register_sidebar');


// Custom Walker untuk menampilkan dropdown menu dengan Tailwind CSS 
class WP_Tailwind_Navwalker extends Walker_Nav_Menu
{
    // Start Level - untuk membuat submenu
    function start_lvl(&$output, $depth = 0, $args = null)
    {
        if (isset($args->has_children) && $args->has_children) {
            $output .= '<ul class="absolute hidden bg-gray-800 text-white shadow-md mt-1 w-48 rounded">';
        } else {
            $output .= '<ul>';
        }
    }

    function end_lvl(&$output, $depth = 0, $args = null)
    {
        $output .= '</ul>';
    }

    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
    {
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;
        if ($depth == 0 && in_array('menu-item-has-children', $classes)) {
            $classes[] = 'relative group';  
        }

        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args));
        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';

        $id = apply_filters('nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args);
        $id = $id ? ' id="' . esc_attr($id) . '"' : '';

        $attributes  = ! empty($item->attr_title)     ? ' title="'   . esc_attr($item->attr_title)     . '"' : '';
        $attributes .= ! empty($item->target)         ? ' target="'  . esc_attr($item->target)         . '"' : '';
        $attributes .= ! empty($item->xfn)            ? ' rel="'     . esc_attr($item->xfn)            . '"' : '';
        $attributes .= ! empty($item->url)            ? ' href="'    . esc_attr($item->url)            . '"' : '';

        $item_output = $args->before;
        $item_output .= '<li' . $id . $class_names . '>';
        $item_output .= '<a' . $attributes . ' class="block px-4 py-2">';
        $item_output .= $args->link_before . apply_filters('the_title', $item->title, $item->ID) . $args->link_after;
        $item_output .= '</a>';
        $item_output .= $args->after;

        $output .= $item_output;
    }
}

// Include ACF fields
require_once get_template_directory() . '/acf-fields/motor-fields.php';
require_once get_template_directory() . '/acf-fields/accessories-fields.php';

function create_booking_page() {
    $page_title = 'Booking Service';
    $page_slug  = 'booking';
    $page_check = get_page_by_path($page_slug);

    if(!$page_check){
        $page_id = wp_insert_post(array(
            'post_title'   => $page_title,
            'post_name'    => $page_slug,
            'post_status'  => 'publish',
            'post_type'    => 'page',
        ));
        update_post_meta($page_id, '_wp_page_template', 'page-booking.php');
    }
}
add_action('after_switch_theme', 'create_booking_page');

// AJAX Handler for Motor Product Filtering
function filter_motor_products() {
    if (!wp_verify_nonce($_POST['nonce'], 'filter_motor_nonce')) {
        wp_die('Security check failed');
    }
    
    $grid_id = sanitize_key($_POST['grid_id'] ?? 'product-grid');
    $kategori = sanitize_text_field($_POST['kategori_produk'] ?? '');
    $subkategori = sanitize_text_field($_POST['subkategori_produk'] ?? '');
    
    $args = [
        'post_type' => 'motor',
        'posts_per_page' => -1,
        'tax_query' => [
            'relation' => 'AND',
        ],
    ];
    
    if (!empty($kategori)) {
        $args['tax_query'][] = [
            'taxonomy' => 'kategori_produk',
            'field' => 'slug',
            'terms' => $kategori,
        ];
    }
    
    if (!empty($subkategori)) {
        $args['tax_query'][] = [
            'taxonomy' => 'subkategori_produk',
            'field' => 'slug',
            'terms' => $subkategori,
        ];
    }
    
    $query = new WP_Query($args);
    
    ob_start();

    if ($query->have_posts()) {
        $grid_class = $grid_id === 'motor-grid' ? 'motor-grid' : 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6';
        echo '<div class="' . esc_attr($grid_class) . '" id="' . esc_attr($grid_id) . '">';
        while ($query->have_posts()) {
            $query->the_post();
            render_motor_product_card_simple(); 
        }
        echo '</div>';
    } else {
        echo '<div class="col-span-full text-center py-8 px-4">';
        echo '<div class="max-w-sm mx-auto">';
        echo '<svg class="w-20 h-20 mx-auto text-gray-400 mb-4 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">';
        echo '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />';
        echo '</svg>';
        echo '<div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-4 mb-4 border border-blue-100">';
        echo '<h3 class="text-lg font-bold text-gray-800 mb-2">Motor Tidak Ditemukan</h3>';
        echo '<p class="text-gray-600 text-sm leading-relaxed">Maaf, tidak ada motor yang tersedia dalam kategori ini. Coba ubah filter atau jelajahi koleksi kami.</p>';
        echo '</div>';
        echo '<div class="flex flex-col sm:flex-row gap-2 justify-center">';
        echo '</div>';
        echo '</div>';
        echo '</div>';
    }

    // Add 360 Viewer Section AFTER grid if subcategory is selected
    if (!empty($subkategori)) {
        $subkategori_term = get_term_by('slug', $subkategori, 'subkategori_produk');
        if ($subkategori_term) {
            $image_ids_string = get_term_meta($subkategori_term->term_id, '360_images', true);
            if (!empty($image_ids_string)) {
                $image_ids = explode(',', $image_ids_string);
                if (!empty($image_ids)) {
                    ?>
                    <div class="mkp-360-container mt-12 mb-12 w-full">
                        <div class="text-center mb-6">
                            <h2 class="text-2xl font-bold text-gray-900" style="font-family: var(--font-heading);">
                                360° View: <?php echo esc_html($subkategori_term->name); ?>
                            </h2>
                            <p class="text-gray-600">Drag to rotate the view</p>
                        </div>
                        <div class="mkp-360-viewer-wrapper" style="position: relative; width: 100%; max-width: 800px; margin: 0 auto;">
                            <div class="mkp-360-viewer loading" id="mkp-360-viewer-ajax" style="position: relative; width: 100%; height: 500px; background: #f8f9fa; border-radius: 20px; overflow: hidden; border: 2px solid #e9ecef; box-shadow: var(--mk-e1);">
                                <div class="drag-instruction" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 10; background: rgba(0,0,0,0.5); color: white; padding: 10px 20px; border-radius: 30px; pointer-events: none; opacity: 0; transition: opacity 0.3s;">Drag to rotate</div>
                                <?php 
                                $image_count = 0;
                                foreach ($image_ids as $image_id) {
                                    $image_url = wp_get_attachment_url($image_id);
                                    if ($image_url) {
                                        $is_first = ($image_count === 0) ? 'active' : '';
                                        echo '<img src="' . esc_url($image_url) . '" alt="360 Image ' . ($image_count + 1) . '" class="mkp-360-image ' . $is_first . '" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: contain; display: ' . ($is_first ? 'block' : 'none') . ';">';
                                        $image_count++;
                                    }
                                } 
                                ?>
                            </div>
                        </div>
                    </div>
                    <script>
                        if (typeof initialize360Viewers === 'function') {
                            initialize360Viewers();
                        }
                    </script>
                    <?php
                }
            }
        }
    }
    
    wp_reset_postdata();
    $html = ob_get_clean();
    wp_send_json_success(['html' => $html]);
}
add_action('wp_ajax_filter_motor_products', 'filter_motor_products');
add_action('wp_ajax_nopriv_filter_motor_products', 'filter_motor_products');

// AJAX Handler for Accessories Product Filtering
function filter_accessories_products() {
    if (!wp_verify_nonce($_POST['nonce'], 'filter_accessories_nonce')) {
        wp_die('Security check failed');
    }
    
    $grid_id = sanitize_key($_POST['grid_id'] ?? 'product-grid');
    $kategori = sanitize_text_field($_POST['kategori_accessories'] ?? '');
    $subkategori = sanitize_text_field($_POST['subkategori_accessories'] ?? '');
    
    $args = [
        'post_type' => 'accessories',
        'posts_per_page' => -1,
        'tax_query' => [
            'relation' => 'AND',
        ],
    ];
    
    // Kategori saja cukup, subkategori opsional
    if (!empty($kategori)) {
        $args['tax_query'][] = [
            'taxonomy' => 'kategori_accessories',
            'field' => 'slug',
            'terms' => $kategori,
        ];
    }
    
    // Subkategori hanya jika ada (opsional)
    if (!empty($subkategori)) {
        $args['tax_query'][] = [
            'taxonomy' => 'subkategori_accessories',
            'field' => 'slug',
            'terms' => $subkategori,
        ];
    }
    
    // Jika tidak ada kategori, tidak tampilkan apa-apa
    if (empty($kategori)) {
        echo '<div class="col-span-full text-center py-12">';
        echo '<p class="text-gray-600">Silakan pilih kategori terlebih dahulu.</p>';
        echo '</div>';
        wp_die();
    }
    
    $query = new WP_Query($args);
    
    ob_start();
    
    if ($query->have_posts()) {
        echo '<section id="' . esc_attr($grid_id) . '" role="feed" aria-label="Daftar produk accessories">';
        while ($query->have_posts()) {
            $query->the_post();
            render_accessories_product_card();
        }
        echo '</section>';
    } else {
        echo '<div class="col-span-full text-center py-12">';
        echo '<p class="text-gray-600">Tidak ada aksesori tersedia dalam kategori ini.</p>';
        echo '</div>';
    }
    
    wp_reset_postdata();
    $html = ob_get_clean();
    wp_send_json_success(['html' => $html]);
}
add_action('wp_ajax_filter_accessories_products', 'filter_accessories_products');
add_action('wp_ajax_nopriv_filter_accessories_products', 'filter_accessories_products');

// AJAX Handler for Front-Page Accessories
function filter_front_page_accessories() {
    if (!wp_verify_nonce($_POST['nonce'], 'filter_accessories_nonce')) {
        wp_send_json_error('Security check failed', 403);
    }

    $kategori = sanitize_text_field($_POST['kategori_accessories'] ?? '');
    $subkategori = sanitize_text_field($_POST['subkategori_accessories'] ?? '');

    // Debug logging - remove in production
    error_log("AJAX Accessories Filter - Kategori: " . $kategori . ", Subkategori: " . $subkategori);

    if (empty($kategori)) {
        ob_start();
        echo '<div class="text-center py-12">';
        echo '<p class="text-gray-600">Silakan pilih kategori terlebih dahulu.</p>';
        echo '</div>';
        $html = ob_get_clean();
        wp_send_json_success(['html' => $html]);
        return;
    }

    $tax_query = [];

    // Add kategori filter
    $tax_query[] = [
        'taxonomy' => 'kategori_accessories',
        'field'    => 'slug',
        'terms'    => $kategori,
    ];

    // Add subkategori filter only if it's not empty and not 'all'
    if (!empty($subkategori) && $subkategori !== 'all') {
        $tax_query[] = [
            'taxonomy' => 'subkategori_accessories',
            'field'    => 'slug',
            'terms'    => $subkategori,
        ];
    }

    $args = [
        'post_type'      => 'accessories',
        'posts_per_page' => -1,
        'tax_query'      => $tax_query,
    ];

    // Debug logging - remove in production
    error_log("WP_Query args: " . print_r($args, true));

    $query = new WP_Query($args);

    // Debug logging - remove in production
    error_log("Found posts: " . $query->found_posts);

    ob_start();

    if ($query->have_posts()) {
        echo '<div id="acc-grid">';
        while ($query->have_posts()) {
            $query->the_post();
            render_accessories_product_card();
        }
        echo '</div>';
    } else {
        echo '<div class="text-center py-12">';
        echo '<p class="text-gray-600">Tidak ada accessories tersedia untuk kombinasi ini.</p>';
        echo '</div>';
    }

    wp_reset_postdata();
    $html = ob_get_clean();
    wp_send_json_success(['html' => $html]);
}
add_action('wp_ajax_filter_front_page_accessories', 'filter_front_page_accessories');
add_action('wp_ajax_nopriv_filter_front_page_accessories', 'filter_front_page_accessories');

// AJAX Handler for Subkategori Options
function get_subkategori_options() {
    if (!wp_verify_nonce($_POST['nonce'], 'filter_accessories_nonce')) {
        wp_die('Security check failed');
    }
    
    $kategori = sanitize_text_field($_POST['kategori_accessories'] ?? '');
    $current_subkategori = sanitize_text_field($_POST['current_subkategori'] ?? '');
    
    $subkategori_terms = get_terms([
        'taxonomy' => 'subkategori_accessories',
        'hide_empty' => false,
        'fields' => 'all'
    ]);
    
    $relevant_subkategories = [];
    if (!empty($kategori)) {
        foreach ($subkategori_terms as $sub) {
            $has_items = get_posts([
                'post_type' => 'accessories',
                'posts_per_page' => 1,
                'fields' => 'ids',
                'tax_query' => [
                    'relation' => 'AND',
                    ['taxonomy' => 'kategori_accessories', 'field' => 'slug', 'terms' => $kategori],
                    ['taxonomy' => 'subkategori_accessories', 'field' => 'slug', 'terms' => $sub->slug]
                ]
            ]);
            
            if ($has_items) {
                $relevant_subkategories[] = $sub;
            }
        }
    } else {
        $relevant_subkategories = $subkategori_terms;
    }
    
    if (empty($relevant_subkategories)) {
        wp_send_json_success(['html' => '<div id="acc-subkategori-container" class="acc-mk-subcats"></div>']);
        wp_die();
    }
    
    ob_start();
    ?>
    <div id="acc-subkategori-container" class="acc-mk-subcats" role="tablist" aria-label="Subkategori accessories">
        <button class="acc-mk-chip <?php echo empty($current_subkategori) ? 'is-active' : ''; ?>" 
                data-acc-subkategori="" 
                role="tab" 
                aria-selected="<?php echo empty($current_subkategori) ? 'true' : 'false'; ?>"
                tabindex="<?php echo empty($current_subkategori) ? '0' : '-1'; ?>">
            <span>Semua</span>
        </button>
        <?php foreach ($relevant_subkategories as $sub): ?>
            <button class="acc-mk-chip <?php echo $sub->slug === $current_subkategori ? 'is-active' : ''; ?>" 
                    data-acc-subkategori="<?php echo esc_attr($sub->slug); ?>" 
                    role="tab"
                    aria-selected="<?php echo $sub->slug === $current_subkategori ? 'true' : 'false'; ?>"
                    tabindex="<?php echo $sub->slug === $current_subkategori ? '0' : '-1'; ?>">
                <span><?php echo esc_html($sub->name); ?></span>
            </button>
        <?php endforeach; ?>
    </div>
    <?php
    $html = ob_get_clean();
    wp_send_json_success(['html' => $html]);
}
add_action('wp_ajax_get_subkategori_options', 'get_subkategori_options');
add_action('wp_ajax_nopriv_get_subkategori_options', 'get_subkategori_options');

// AJAX Handler for Front-Page Subkategori Options
function get_front_page_subkategori_options() {
    if (!wp_verify_nonce($_POST['nonce'], 'filter_accessories_nonce')) {
        wp_die('Security check failed');
    }
    
    $kategori = sanitize_text_field($_POST['kategori_accessories'] ?? '');
    $current_subkategori = sanitize_text_field($_POST['current_subkategori'] ?? '');
    
    $relevant_subkategories = [];
    
    if (!empty($kategori)) {
        // Optimasi: Ambil semua ID post dalam kategori ini
        $post_ids = get_posts([
            'post_type' => 'accessories',
            'posts_per_page' => -1,
            'fields' => 'ids',
            'tax_query' => [
                [
                    'taxonomy' => 'kategori_accessories',
                    'field' => 'slug',
                    'terms' => $kategori
                ]
            ]
        ]);

        if (!empty($post_ids)) {
            // Ambil subkategori yang digunakan oleh post-post tersebut
            $relevant_subkategories = get_terms([
                'taxonomy' => 'subkategori_accessories',
                'object_ids' => $post_ids,
            ]);
        }
    } else {
        $relevant_subkategories = get_terms([
            'taxonomy' => 'subkategori_accessories',
            'hide_empty' => false,
            'fields' => 'all'
        ]);
    }
    
    if (empty($relevant_subkategories)) {
        // Tetap tampilkan container kosong agar JS tidak error
        wp_send_json_success(['html' => '<div id="acc-subkategori-container" class="acc-mk-subcats"></div>']);
        wp_die();
    }
    
    ob_start();
    ?>
    <div id="acc-subkategori-container" class="acc-mk-subcats">
        <button class="acc-mk-chip <?php echo empty($current_subkategori) ? 'is-active' : ''; ?>" 
                data-acc-subkategori="" 
                role="tab" 
                aria-selected="<?php echo empty($current_subkategori) ? 'true' : 'false'; ?>"
                tabindex="<?php echo empty($current_subkategori) ? '0' : '-1'; ?>">
          <span>Semua</span>
        </button>
        <?php foreach ($relevant_subkategories as $sub): ?>
            <button type="button"
               data-acc-subkategori="<?php echo esc_attr($sub->slug); ?>"
               class="acc-mk-chip <?php echo $sub->slug === $current_subkategori ? 'is-active' : ''; ?>"
               role="tab"
               aria-selected="<?php echo $sub->slug === $current_subkategori ? 'true' : 'false'; ?>"
               tabindex="<?php echo $sub->slug === $current_subkategori ? '0' : '-1'; ?>">
                <span><?php echo esc_html($sub->name); ?></span>
            </button>
        <?php endforeach; ?>
    </div>
    <?php
    $html = ob_get_clean();
    wp_send_json_success(['html' => $html]);
}
add_action('wp_ajax_get_front_page_subkategori_options', 'get_front_page_subkategori_options');
add_action('wp_ajax_nopriv_get_front_page_subkategori_options', 'get_front_page_subkategori_options');

// Product Card Rendering Function (Standard)
if (!function_exists('render_motor_product_card')) {
    function render_motor_product_card() {
        render_motor_product_card_simple();
    }
}

// Product Card Rendering Function (Simple - No 360 viewer attached)
if (!function_exists('render_motor_product_card_simple')) {
    function render_motor_product_card_simple() {
        $harga = get_field('harga');
        $has_price = ($harga && $harga > 0);
        $varian = get_field('varian_warna') ?: '';
        ?>
        <article class="product-card group bg-white rounded-xl overflow-hidden shadow-sm border border-gray-200 transition-all duration-300 hover:shadow-md hover:-translate-y-1 flex flex-col">
            <a href="<?php the_permalink(); ?>" class="block h-full flex flex-col">

                <div class="relative h-48 overflow-hidden">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('large', [
                            'class' => 'w-full h-full object-cover transition-transform duration-300 group-hover:scale-105',
                            'loading' => 'lazy'
                        ]); ?>
                    <?php else : ?>
                        <div class="bg-gray-50 w-full h-full flex items-center justify-center">
                            <span class="text-gray-400 text-xs">No image</span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="p-5 flex flex-col flex-grow">
                    <div>
                        <h3 class="font-bold text-gray-900 text-lg mb-1" style="font-family: var(--font-heading);">
                            <?php the_title(); ?>
                        </h3>
                        <?php if (!empty($varian)) : ?>
                            <p class="text-xs text-gray-600 uppercase tracking-wide mb-2">
                                <?php echo esc_html($varian); ?>
                            </p>
                        <?php endif; ?>

                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs text-gray-600 uppercase tracking-wide mb-1">Harga OTR Jakarta</p>
                                <?php 
                                $harga_bintaro = get_field('harga_bintaro');
                                $harga_flagship = get_field('harga_flagship');
                                $harga_jakarta = max($harga_bintaro ?: 0, $harga_flagship ?: 0);
                                ?>
                                <?php if ($harga_jakarta > 0) : ?>
                                    <p class="text-xl font-bold text-blue-600">
                                        Rp <?php echo number_format($harga_jakarta, 0, ',', '.'); ?>
                                    </p>
                                <?php else : ?>
                                    <p class="text-xs font-semibold text-green-600 tracking-wide whitespace-nowrap">
                                        Tanyakan via WhatsApp
                                    </p>
                                <?php endif; ?>
                            </div>

                            <span class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-full hover:bg-blue-700 transition-colors duration-200 shadow-sm">
                                Pilih
                            </span>
                        </div>
                    </div>
                </div>

            </a>
        </article>
        <?php
    }
}

// Product Card Rendering Function for Accessories Archive (used in AJAX)
if (!function_exists('render_accessories_product_card')) {
    function render_accessories_product_card() {
        $price = get_post_meta(get_the_ID(), 'harga', true);
        $formatted_price = $price ? 'Rp ' . number_format($price, 0, ',', '.') : '';
        $is_best_seller = get_post_meta(get_the_ID(), 'best_seller', true);
        $is_new = get_post_meta(get_the_ID(), 'new_product', true);
        ?>
        <article class="product-card bg-white rounded-lg shadow-md overflow-hidden flex flex-col" role="article" aria-labelledby="product-title-<?php the_ID(); ?>">
            <a href="<?php the_permalink(); ?>" class="block w-full no-underline group">
                <div class="relative h-48">
                    <?php if (has_post_thumbnail()): ?>
                        <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'medium_large')); ?>" alt="<?php the_title_attribute(); ?>" 
                        class="w-full h-full object-cover" loading="lazy">
                    <?php else: ?>
                        <div class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-400">
                            <span>Gambar tidak tersedia</span>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Product Status Badges -->
                    <div class="product-badges">
                        <?php if ($is_best_seller): ?>
                            <span class="badge badge-best-seller">Best Seller</span>
                        <?php endif; ?>
                        
                        <?php if ($is_new): ?>
                            <span class="badge badge-new">New</span>
                        <?php endif; ?>
                    </div>
                </div>
            </a>
            <div class="p-5 flex-grow flex flex-col">
                <h3 id="product-title-<?php the_ID(); ?>" class="text-lg font-semibold text-gray-800 truncate flex-grow"><?php the_title(); ?></h3>
                <div class="mt-4">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <?php if ($formatted_price): ?>
                                <p class="text-xs text-gray-600 uppercase">Harga Mulai</p>
                                <p class="text-xl font-bold text-blue-600 whitespace-nowrap overflow-hidden text-ellipsis"><?php echo esc_html($formatted_price); ?></p>
                            <?php endif; ?>
                        </div>
                        <a href="<?php the_permalink(); ?>" class="ml-4 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-500 text-white rounded-xl hover:from-blue-700 hover:to-blue-600 transition-all duration-300 text-sm font-semibold whitespace-nowrap shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                            </svg>
                            Pilih
                        </a>
                    </div>
                </div>
            </div>
        </article>
        <?php
    }
}