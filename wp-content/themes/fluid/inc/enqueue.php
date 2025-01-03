<?php 
define('ASSETS',get_template_directory_uri().'/assets');
/*
*
*/
function my_enqueue_scripts() {
     /*
    *LIBS
    */
    wp_enqueue_style( 'toastr-css', 'https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css', array(), null );
    wp_enqueue_script( 'toastr-js', 'https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js', array( 'jquery' ), null, true );
    /*
    *JS
    */
    wp_enqueue_script('custom-script',ASSETS . '/js/custom.js',array('jquery'),'1.0',true);
    wp_localize_script('custom-script','ajax_object', 
        array(
            'ajaxurl' => admin_url('admin-ajax.php'), 
            'nonce'   => wp_create_nonce('ajax_nonce')
        )
    );
    /*
    *CSS
    */
    wp_enqueue_style('custom-style',ASSETS.'/css/custom.css',array(),'1.0','all');
}
add_action('wp_enqueue_scripts', 'my_enqueue_scripts');
?>