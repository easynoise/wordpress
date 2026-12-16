<?php
/**
 * Title: Call to Action
 * Slug: klarsicht/call-to-action
 * Categories: call-to-action
 * Description: Farbiger Bereich mit Aufforderung und Kontakt-Button.
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"accent","textColor":"base","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"4rem","bottom":"4rem"}}}} -->
<div class="wp-block-group alignfull has-base-color has-accent-background-color has-text-color has-background" style="padding-top:4rem;padding-bottom:4rem">
<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'Bereit für den nächsten Schritt?', 'klarsicht' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons">
<!-- wp:button {"backgroundColor":"base","textColor":"accent"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-accent-color has-base-background-color has-text-color has-background wp-element-button" href="mailto:name@example.com"><?php echo esc_html__( 'Kontakt aufnehmen', 'klarsicht' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
