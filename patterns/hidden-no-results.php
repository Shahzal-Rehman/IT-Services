<?php
/**
 * Title: Hidden No Results Content
 * Slug: it-services-management/hidden-no-results-content
 * Inserter: no
 */
?>
<!-- wp:paragraph -->
<p>
<?php echo esc_html_x( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'Message explaining that there are no results returned from a search', 'it-services-management' ); ?>
</p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_html_x( 'Search', 'label', 'it-services-management' ); ?>","placeholder":"<?php echo esc_attr_x( 'Search...', 'placeholder for search field', 'it-services-management' ); ?>","showLabel":false,"buttonText":"<?php esc_attr_e( 'Search', 'it-services-management' ); ?>","buttonUseIcon":true} /-->
