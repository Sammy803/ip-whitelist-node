<?php
// Unique ID for search form fields
$qodef_unique_id = 'qodef-search-form-' . wp_unique_id();
?>
<form role="search" method="get" class="searchform qodef-search-form" id="searchform" action="<?php echo esc_url(home_url('/')); ?>">
    <label for="<?php echo esc_attr( $qodef_unique_id ); ?>" class="screen-reader-text"><?php esc_html_e('Search for:', 'fluid'); ?></label>
    <div class="qodef-search-form-inner input-holder clearfix">
        <input type="search" id="<?php echo esc_attr( $qodef_unique_id ); ?>" class="search-field" placeholder="<?php esc_attr_e('Search...', 'fluid'); ?>" value="" name="s" title="<?php esc_attr_e('Search for:', 'fluid'); ?>"/>
        <button type="submit" class="qodef-search-form-button qodef--button-inside" id="searchsubmit"><?php esc_html_e('Go', 'fluid'); ?></button>
    </div>
</form>
