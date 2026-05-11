<?php
/*
        _               _                  _____        _     _ _     _   _   _                         
       (_)             | |                | ____|      | |   (_) |   | | | | | |                        
  _ __  _  ___ ___  ___| |_ _ __ __ _ _ __| |__     ___| |__  _| | __| | | |_| |__   ___ _ __ ___   ___ 
 | '_ \| |/ __/ _ \/ __| __| '__/ _` | '_ \___ \   / __| '_ \| | |/ _` | | __| '_ \ / _ \ '_ ` _ \ / _ \
 | |_) | | (_| (_) \__ \ |_| | | (_| | |_) |__) | | (__| | | | | | (_| | | |_| | | |  __/ | | | | |  __/
 | .__/|_|\___\___/|___/\__|_|  \__,_| .__/____/   \___|_| |_|_|_|\__,_|  \__|_| |_|\___|_| |_| |_|\___|
 | |                                 | |                                                                
 |_|                                 |_|                                                                

                                                       
*************************************** WELCOME TO PICOSTRAP ***************************************

********************* THE BEST WAY TO EXPERIENCE SASS, BOOTSTRAP AND WORDPRESS *********************

    PLEASE WATCH THE VIDEOS FOR BEST RESULTS:
    https://www.youtube.com/playlist?list=PLtyHhWhkgYU8i11wu-5KJDBfA9C-D4Bfl

*/

//LOAD LC CONFIG TO DEFINE FRAMEWORK
require_once ("livecanvas/configuration.php");

// DE-ENQUEUE PARENT THEME BOOTSTRAP JS BUNDLE
add_action( 'wp_print_scripts', function(){
    wp_dequeue_script( 'bootstrap5' );
    //wp_dequeue_script( 'dark-mode-switch' );  //optionally
}, 100 );

// ENQUEUE THE BOOTSTRAP JS BUNDLE (AND EVENTUALLY MORE LIBS) FROM THE CHILD THEME DIRECTORY
add_action( 'wp_enqueue_scripts', function() {
    //enqueue js in footer, defer
    wp_enqueue_script( 'bootstrap5-childtheme', get_stylesheet_directory_uri() . "/js/bootstrap.bundle.min.js", array(), null, array('strategy' => 'defer', 'in_footer' => true)  );
    
    //optional: example of how to globally lazyload js files eg lottie player, using defer
    //wp_enqueue_script( 'lottie-player', 'https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js', array(), null, array('strategy' => 'defer', 'in_footer' => true)  );
}, 101);

// HACK HERE: ENQUEUE YOUR CUSTOM JS FILES, IF NEEDED
add_action( 'wp_enqueue_scripts', function() {	   
    
    //UNCOMMENT next row to include the js/custom.js file globally
    //wp_enqueue_script('custom', get_stylesheet_directory_uri() . '/js/custom.js', array(/* 'jquery' */), null, array('strategy' => 'defer', 'in_footer' => true) ); 

    //UNCOMMENT next 3 rows to load the js file only on one page
    //if (is_page('mypageslug')) {
    //    wp_enqueue_script('custom', get_stylesheet_directory_uri() . '/js/custom.js', array(/* 'jquery' */), null, array('strategy' => 'defer', 'in_footer' => true) ); 
    //}  

}, 102);


function ulster_enqueue_styles() {
    // Enqueue the custom CSS file
    wp_enqueue_style(
        'custom-style', // Unique handle for the stylesheet
        get_theme_file_uri('/css/fa.all.min.css'), // Path to the CSS file
        array(), // Dependencies (e.g., array('style') for the main theme stylesheet)
        '5.10.2', // Version number
        'all' // Media type (e.g., 'all', 'screen', 'print')
    );
}
add_action('wp_enqueue_scripts', 'ulster_enqueue_styles');

// OPTIONAL: ADD MORE NAV MENUS
//register_nav_menus( array( 'third' => __( 'Sub Menu', 'picostrap' ) ) );
// THEN USE SHORTCODE:  [lc_nav_menu theme_location="third" container_class="" container_id="" menu_class="navbar-nav"]

// OPTIONAL: FOR SECURITY: DISABLE APPLICATION PASSWORDS. Uncomment if needed
//add_filter( 'wp_is_application_passwords_available', '__return_false' );

// ADD YOUR CUSTOM PHP CODE DOWN BELOW /////////////////////////

add_action('widgets_init', function () {
  register_sidebar([
    'name'          => 'Homepage Custom HTML Section',
    'id'            => 'homepage-custom-html',
    'description'   => 'HTML inserted into homepage section',
    'before_widget' => '',
    'after_widget'  => '',
  ]);
});

function is_posts_page() {
    return is_home() && ! is_front_page();
}


/* SECURITY FUNCTIONS */


// Remove version from head and feeds
remove_action('wp_head', 'wp_generator');
add_filter('the_generator', '__return_empty_string');

// Completely disable XML-RPC
add_filter('xmlrpc_enabled', '__return_false');

// Remove query string from static resources (JS/CSS)
function remove_cssjs_ver($src) {
    if ( strpos($src, '?ver=') ) {
        $src = remove_query_arg('ver', $src);
    }
    return $src;
}
add_filter('style_loader_src', 'remove_cssjs_ver', 10, 2);
add_filter('script_loader_src', 'remove_cssjs_ver', 10, 2);



/**
 * Bootstrap 5 Button Shortcode
 *
 * [bs5_button text="Click Me" link="/contact" color="primary" size="lg" target="_blank"]
 * [bs5_button text="Download" color="success" icon="download" link="https://files/abc.pdf"]
 * [bs5_button text="Delete" color="danger" size="sm" outline="true" block="true"]
 */
function bs5_button_shortcode( $atts ) {
    $atts = shortcode_atts(
        array(
            'text'     => 'Button',
            'link'     => '#',
            'color'    => 'primary',
            'outline'  => false,
            'size'     => '',           // sm, lg, ''
            'block'    => false,
            'target'   => '',
            'rel'      => '',
            'class'    => '',
            'icon'     => '',
            'icon_pos' => 'start',      // 'start' or 'end'
        ),
        $atts,
        'bs5_button'
    );

    // Prepare classes
    $color   = sanitize_key( $atts['color'] );
    $size    = in_array( $atts['size'], array( 'sm', 'lg', '' ), true ) ? $atts['size'] : '';
    $classes = array( 'btn' );

    if ( filter_var( $atts['outline'], FILTER_VALIDATE_BOOLEAN ) ) {
        $classes[] = "btn-outline-{$color}";
    } else {
        $classes[] = "btn-{$color}";
    }

    if ( $size ) {
        $classes[] = "btn-{$size}";
    }

    if ( filter_var( $atts['block'], FILTER_VALIDATE_BOOLEAN ) ) {
        $classes[] = 'd-block w-100';
    }

    if ( ! empty( $atts['class'] ) ) {
        $classes[] = trim( $atts['class'] );
    }

    // Attributes
    $href   = esc_url( $atts['link'] );
    $target = $atts['target'] ? ' target="' . esc_attr( $atts['target'] ) . '"' : '';
    $rel    = $atts['rel']    ? ' rel="'    . esc_attr( $atts['rel'] )    . '"'    : '';

    // Icon (requires Bootstrap Icons CSS loaded in your theme)
    $icon_html = '';
    if ( ! empty( $atts['icon'] ) ) {
        $icon      = sanitize_key( $atts['icon'] );
        $icon_html = '<i class="bi bi-' . esc_attr( $icon ) . '"></i>';
    }

    // Text + icon order
    $text = esc_html( $atts['text'] );
    if ( $icon_html ) {
        $pos  = strtolower( $atts['icon_pos'] ) === 'end' ? 'end' : 'start';
        $text = ( $pos === 'start' )
            ? $icon_html . ' ' . $text
            : $text . ' ' . $icon_html;
    }

    // Build the button
    return sprintf(
        '<a href="%s" class="%s"%s%s>%s</a>',
        esc_url( $href ),               // %1$s
        esc_attr( implode( ' ', $classes ) ), // %2$s
        $target,                        // %3$s
        $rel,                           // %4$s
        $text                           // %5$s
    );
}
add_shortcode( 'bs5_button', 'bs5_button_shortcode' );

/**
 * Very simple shortcode: [hello]
 * Just outputs a friendly message.
 */
function simple_hello_shortcode() {
    return '<p style="color: navy; font-weight: bold;">Hello from your custom shortcode! 🚀</p>';
}
add_shortcode( 'hello', 'simple_hello_shortcode' );

/**
 * Shortcode: File-style card link with icon
 *
 * [file_card
 * title="All Forms"
 * link="https://example.com/forms"
 * icon="file"
 * icon_style="fas"
 * icon_size="2x"
 * color="blue"
 * target="_blank"
 * title_attr="All Forms"
 * ]
 */
function file_card_shortcode( $atts ) {
    $atts = shortcode_atts(
        array(
            'title'      => 'Card Title',
            'link'       => '#',
            'icon'       => 'file',
            'icon_style' => 'fas',
            'icon_size'  => '1x',
            'color'      => 'blue',
            'target'     => '_self',
            'rel'        => 'noopener noreferrer',
            'title_attr' => '',
            'class'      => '',        // extra classes for the card
            'link_class' => '',        // extra classes for the <a> tag (new)
        ),
        $atts,
        'file_card'
    );

    // Escape / sanitize all values
    $title      = esc_html( $atts['title'] );
    $href       = esc_url( $atts['link'] );
    $title_attr = $atts['title_attr'] ? ' title="' . esc_attr( $atts['title_attr'] ) . '"' : '';
    
    $target = $atts['target'] ? ' target="' . esc_attr( $atts['target'] ) . '"' : '';
    $rel    = $atts['rel']    ? ' rel="' . esc_attr( $atts['rel'] ) . '"' : '';

    $card_class = 'card shadow-sm mb-3';
    if ( ! empty( $atts['class'] ) ) {
        $card_class .= ' ' . esc_attr( trim( $atts['class'] ) );
    }

    $link_class = 'file-card-link';
    if ( ! empty( $atts['link_class'] ) ) {
        $link_class .= ' ' . esc_attr( trim( $atts['link_class'] ) );
    }

    // Icon
    $icon_class = '';
    if ( ! empty( $atts['icon'] ) ) {
        $icon_class = sprintf(
            '<i class="%s fa-%s fa-%s %s"></i>',
            esc_attr( $atts['icon_style'] ),
            esc_attr( $atts['icon'] ),
            esc_attr( $atts['icon_size'] ),
            esc_attr( $atts['color'] )
        );
    }

    // Build the HTML
    $output = '<div class="' . $card_class . '">';
    $output .= '<a href="' . $href . '" class="' . $link_class . '"' 
               . $target . $rel . $title_attr . '>';
    $output .= '<div class="card-body">';
    $output .= $icon_class;
    $output .= ' ' . $title;
    $output .= '</div>';
    $output .= '</a>';
    $output .= '</div>';

    return $output;
}

add_shortcode( 'file_card', 'file_card_shortcode' );


/* RESULTS FIELD SHORTCODE */


function election_results_shortcode( $atts ) {
    $atts = shortcode_atts(
        array(
            'date'                  => '',                // Main date
            'link'                  => '#',               // Main card link (optional)
            'results_link'          => '',                // Link for "Results"
            'results_district_link' => '',                // Link for "Results by District"
            'icon'                  => 'calendar-check',  // Changed default to more election-friendly
            'icon_style'            => 'fas',
            'icon_size'             => '1x',
            'color'                 => 'primary',
            'target'                => '_blank',
            'rel'                   => 'noopener noreferrer',
            'title_attr'            => '',
            'class'                 => '',
            'tab'                   => '',
        ),
        $atts,
        'election_results'
    );

    // Escape / sanitize
    $date                 = esc_html( $atts['date'] );
    $href                 = esc_url( $atts['link'] );
    $results_link         = esc_url( $atts['results_link'] );
    $results_district_link= esc_url( $atts['results_district_link'] );

    $target     = $atts['target'] ? ' target="' . esc_attr( $atts['target'] ) . '"' : '';
    $rel        = $atts['rel']    ? ' rel="' . esc_attr( $atts['rel'] ) . '"' : '';
    $title_attr = $atts['title_attr'] ? ' title="' . esc_attr( $atts['title_attr'] ) . '"' : '';
    $extra_class = $atts['class'] ? ' ' . esc_attr( trim( $atts['class'] ) ) : '';

    // Icon
    $icon_class = '';
    if ( ! empty( $atts['icon'] ) ) {
        $icon_class = sprintf(
            '<i class="%s fa-%s fa-%s %s me-2"></i>',
            esc_attr( $atts['icon_style'] ),
            esc_attr( $atts['icon'] ),
            esc_attr( $atts['icon_size'] ),
            esc_attr( $atts['color'] )
        );
    }

    // Build the HTML
    $output = '<div class="card shadow-sm' . $extra_class . '">';

    // Main clickable area (if link is provided)
    $is_linked = ( ! empty( $href ) && $href !== '#' );
    if ( $is_linked ) {
        $output .= '<a class="text-decoration-none" tabindex="' . esc_attr( $atts['tab'] ) . '"' 
                . $title_attr . ' href="'. $href .'"' . $target . $rel . '>';
    }

    $output .= '<div class="card-body">';

    // Flex container: Icon + Date + Buttons (all inline)
    $output .= '<div class="d-flex flex-wrap align-items-center gap-1">';

    // Icon + Date
    $output .= '<div class="d-flex align-items-center">';
    $output .= $icon_class;
    if ( ! empty( $date ) ) {
        $output .= '<span class="fs-5">' . $date . '</span>';
    }
    $output .= '</div>';

    // Results buttons (inline with spacing control)
    if ( ! empty( $results_link ) || ! empty( $results_district_link ) ) {
        $output .= '<div class="d-flex flex-wrap gap-2 ms-auto">';   // ms-auto pushes buttons to the right
        
        
       if ( !empty($results_link) && empty($results_district_link) ) {
             $target = "_blank";
        }

        if ( ! empty( $results_link ) ) {
            $output .= '<a href="' . $results_link . '" class="btn btn-sm btn-outline-primary" target="'.$target.'" rel="noopener noreferrer">';
            $output .= 'Results';
            $output .= '</a>';
        }

        if ( ! empty( $results_district_link ) ) {
            $output .= '<a href="' . $results_district_link . '" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener noreferrer">';
            $output .= 'Results by District';
            $output .= '</a>';
        }

        $output .= '</div>';
    }

    $output .= '</div>'; // end flex container

    $output .= '</div>'; // end card-body

    if ( $is_linked ) {
        $output .= '</a>';
    }

    $output .= '</div>'; // end card

    return $output;
}

add_shortcode( 'election_results', 'election_results_shortcode' );



/* ACCORDIAN H3 -> H2 */

add_action( 'wp', 'apply_custom_accordion_filter' );

function apply_custom_accordion_filter() {
    
    if ( is_page( array( 143, 165, 255, 185, 174 ) ) ) {
        add_filter( 'render_block', 'change_accordion_heading_to_h2', 10, 2 );
    }
}

function change_accordion_heading_to_h2( $block_content, $block ) {
    if ( ! empty( $block['blockName'] ) && $block['blockName'] === 'core/accordion-heading' ) {
        $block_content = preg_replace( '/<h3([^>]*)>/i', '<h2$1>', $block_content );
        $block_content = preg_replace( '/<\/h3>/i', '</h2>', $block_content );
    }
    return $block_content;
}


/* CHANGE COLOR PALATE IN EDITOR */

function mytheme_setup() {

    // Custom color palette
    add_theme_support('editor-color-palette', [
        [ 'name' => 'Light',     'slug' => 'light',     'color' => '#dfddda' ],
        [ 'name' => 'Dark',      'slug' => 'dark',      'color' => '#190b25' ],
        [ 'name' => 'Primary',   'slug' => 'primary',   'color' => '#003e52' ],
        [ 'name' => 'Secondary', 'slug' => 'secondary', 'color' => '#7da7ad' ],
        [ 'name' => 'Info',      'slug' => 'info',      'color' => '#d7e6e8' ],
        [ 'name' => 'Success',   'slug' => 'success',   'color' => '#FFC000' ],
        [ 'name' => 'Warning',   'slug' => 'warning',   'color' => '#C6D6EB' ],
        [ 'name' => 'Danger',    'slug' => 'danger',    'color' => '#fdd8d8' ],
    ]);

    // Optional: lock palette
    add_theme_support('disable-custom-colors');
}
add_action('after_setup_theme', 'mytheme_setup');


add_filter('render_block', function($block_content, $block) {

    if ($block['blockName'] !== 'core/button') {
        return $block_content;
    }

    $map = [
        'primary'   => 'btn-primary',
        'secondary' => 'btn-secondary',
        'info'      => 'btn-info',
        'success'   => 'btn-success',
        'warning'   => 'btn-warning',
        'danger'    => 'btn-danger',
        'light'     => 'btn-light',
        'dark'      => 'btn-dark',
    ];

    $btn_class = 'btn-success'; // default

    foreach ($map as $slug => $bs_class) {
        if (strpos($block_content, "has-{$slug}-background-color") !== false) {
            $btn_class = $bs_class;
            break;
        }
    }

    $block_content = preg_replace('/\bbtn-\w+\b/', '', $block_content);

    $block_content = preg_replace(
        '/wp-block-button__link/',
        'wp-block-button__link btn ' . $btn_class,
        $block_content
    );

    return $block_content;

}, 20, 2);


