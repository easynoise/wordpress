<?php
/**
 * Title: Hero mit Button
 * Slug: klarsicht/hero
 * Categories: featured
 * Description: Grosser Einstiegsbereich mit Titel, Text und Button.
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"muted","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"6rem","bottom":"6rem"}}}} -->
<div class="wp-block-group alignfull has-muted-background-color has-background" style="padding-top:6rem;padding-bottom:6rem">
<!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'Klar. Schnell. Einfach.', 'klarsicht' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
<p class="has-text-align-center has-large-font-size"><?php echo esc_html__( 'Eine kurze Aussage, die zeigt, worum es auf dieser Website geht.', 'klarsicht' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Jetzt starten', 'klarsicht' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
