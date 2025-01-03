<?php
namespace EdgeCore\CPT\Shortcodes\SocialShare;

use EdgeCore\Lib;

class SocialShare implements Lib\ShortcodeInterface {
    private $base;
    private $socialNetworks;

    function __construct() {
        $this->base = 'edgtf_social_share';
        $this->socialNetworks = array(
            'facebook',
            'twitter',
            'linkedin',
            'tumblr',
            'pinterest',
            'vk',
        );
        add_action('vc_before_init', array($this, 'vcMap'));
    }

    /**
     * Returns base for shortcode
     * @return string
     */
    public function getBase() {
        return $this->base;
    }

    public function getSocialNetworks() {
        return $this->socialNetworks;
    }

    /**
     * Maps shortcode to Visual Composer. Hooked on vc_before_init
     */
    public function vcMap() {
	    if(function_exists( 'vc_map' )) {
		    vc_map(
		    	array(
				    'name'                      => esc_html__( 'Edge Social Share', 'edgtf-core' ),
				    'base'                      => $this->getBase(),
				    'icon'                      => 'icon-wpb-social-share extended-custom-icon',
				    'category'                  => esc_html__( 'by EDGE', 'edgtf-core' ),
				    'allowed_container_element' => 'vc_row',
				    'params'                    => array(
					    array(
						    'type'       => 'dropdown',
						    'param_name' => 'type',
						    'heading'    => esc_html__( 'Type', 'edgtf-core' ),
						    'value'      => array(
							    esc_html__( 'List', 'edgtf-core' )     => 'list',
							    esc_html__( 'Dropdown', 'edgtf-core' ) => 'dropdown'
						    )
					    ),
					    array(
						    'type'       => 'dropdown',
						    'param_name' => 'icon_type',
						    'heading'    => esc_html__( 'Icons Type', 'edgtf-core' ),
						    'value'      => array(
							    esc_html__( 'Font Awesome', 'edgtf-core' ) => 'font-awesome',
							    esc_html__( 'Font Elegant', 'edgtf-core' ) => 'font-elegant'
						    )
					    ),
					    array(
						    'type'       => 'textfield',
						    'param_name' => 'title',
						    'heading'    => esc_html__( 'Social Share Title', 'edgtf-core' ),
						    'dependency' => array( 'element' => 'type', 'value' => array( 'list' ) )
					    )
				    )
			    )
		    );
	    }
    }

    /**
     * Renders shortcodes HTML
     *
     * @param $atts array of shortcode params
     * @param $content string shortcode content
     * @return string
     */
    public function render($atts, $content = null) {
        $args = array(
            'type' => 'list',
            'icon_type' => 'font-awesome',
            'title' => ''
        );

        //Shortcode Parameters
        $params = shortcode_atts($args, $atts);

        //Is social share enabled
        $params['enable_social_share'] = (fluid_edge_options()->getOptionValue('enable_social_share') == 'yes') ? true : false;

        //Is social share enabled for post type
        $post_type = get_post_type();
        $params['enabled'] = (fluid_edge_options()->getOptionValue('enable_social_share_on_' . $post_type) == 'yes') ? true : false;

        //Social Networks Data
        $params['networks'] = $this->getSocialNetworksParams($params);

        $html = '';

        if ($params['enable_social_share']) {
            if ($params['enabled']) {
                $html .= edgtf_core_get_shortcode_module_template_part('templates/' . $params['type'], 'social-share', '', $params);
            }
        }

        return $html;
    }

    /**
     * Get Social Networks data to display
     * @return array
     */
    private function getSocialNetworksParams($params) {
        $networks = array();
        $icons_type = $params['icon_type'];

        foreach ($this->socialNetworks as $net) {

            $html = '';
            if (fluid_edge_options()->getOptionValue('enable_' . $net . '_share') == 'yes') {

                $image = wp_get_attachment_image_src(get_post_thumbnail_id(), 'full');
                $params = array(
                    'name' => $net
                );
                $params['link'] = $this->getSocialNetworkShareLink($net, $image);
                $params['icon'] = $this->getSocialNetworkIcon($net, $icons_type);
                $params['custom_icon'] = (fluid_edge_options()->getOptionValue($net . '_icon')) ? fluid_edge_options()->getOptionValue($net . '_icon') : '';
                $html = edgtf_core_get_shortcode_module_template_part('templates/parts/network', 'social-share', '', $params);
            }

            $networks[$net] = $html;
        }

        return $networks;
    }

    /**
     * Get share link for networks
     *
     * @param $net
     * @param $image
     * @return string
     */
    private function getSocialNetworkShareLink($net, $image) {
	    $image = ! empty( $image ) && isset( $image[0] ) ? $image : array('');

        switch ( $net ) {
            case 'facebook':
                if (wp_is_mobile()) {
                    $link = 'window.open(\'https://m.facebook.com/sharer.php?u=' . urlencode(get_permalink()) . '\');';
                } else {
                    $link = 'window.open(\'https://www.facebook.com/sharer.php?u=' . urlencode(get_permalink()) . '\', \'sharer\', \'toolbar=0,status=0,width=620,height=280\');';
                }
                break;
            case 'twitter':
                $count_char = (isset($_SERVER['https'])) ? 23 : 22;
                $twitter_via = (fluid_edge_options()->getOptionValue('twitter_via') !== '') ? esc_attr__( ' via ', 'fluid' ) . fluid_edge_options()->getOptionValue('twitter_via') . ' ' : '';
	            $link =  'window.open(\'https://twitter.com/intent/tweet?text=' . urlencode( fluid_edge_the_excerpt_max_charlength( $count_char ) . $twitter_via ) . ' ' . get_permalink() . '\', \'popupwindow\', \'scrollbars=yes,width=800,height=400\');';
                break;
            case 'linkedin':
                $link = 'popUp=window.open(\'https://linkedin.com/shareArticle?mini=true&amp;url=' . urlencode(get_permalink()) . '&amp;title=' . urlencode(get_the_title()) . '\', \'popupwindow\', \'scrollbars=yes,width=800,height=400\');popUp.focus();return false;';
                break;
            case 'tumblr':
                $link = 'popUp=window.open(\'https://www.tumblr.com/share/link?url=' . urlencode(get_permalink()) . '&amp;name=' . urlencode(get_the_title()) . '&amp;description=' . urlencode(get_the_excerpt()) . '\', \'popupwindow\', \'scrollbars=yes,width=800,height=400\');popUp.focus();return false;';
                break;
            case 'pinterest':
				$media = ( $image ) ? '&amp;media=' . urlencode( $image[0] ) : '';
                $link = 'popUp=window.open(\'https://pinterest.com/pin/create/button/?url=' . urlencode(get_permalink()) . '&amp;description=' . sanitize_title(get_the_title()) . $media . '\', \'popupwindow\', \'scrollbars=yes,width=800,height=400\');popUp.focus();return false;';
                break;
            case 'vk':
				$media = ( $image ) ? '&amp;image=' . urlencode( $image[0] ) : '';
                $link = 'popUp=window.open(\'https://vkontakte.ru/share.php?url=' . urlencode(get_permalink()) . '&amp;title=' . urlencode(get_the_title()) . '&amp;description=' . urlencode(get_the_excerpt()) . $media . '\', \'popupwindow\', \'scrollbars=yes,width=800,height=400\');popUp.focus();return false;';
                break;
            default:
                $link = '';
        }

        return $link;
    }

    private function getSocialNetworkIcon($net, $type) {
        switch ($net) {
            case 'facebook':
                $icon = ($type == 'font-elegant') ? 'social_facebook' : 'fa fa-facebook';
                break;
            case 'twitter':
                $icon = ($type == 'font-elegant') ? 'social_twitter' : 'fa fa-twitter';
                break;
            case 'linkedin':
                $icon = ($type == 'font-elegant') ? 'social_linkedin' : 'fa fa-linkedin';
                break;
            case 'tumblr':
                $icon = ($type == 'font-elegant') ? 'social_tumblr' : 'fa fa-tumblr';
                break;
            case 'pinterest':
                $icon = ($type == 'font-elegant') ? 'social_pinterest' : 'fa fa-pinterest';
                break;
            case 'vk':
                $icon = 'fa fa-vk';
                break;
            default:
                $icon = '';
        }

        return $icon;
    }
}
