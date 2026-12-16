<?php
/**
 * Title: Preistabelle mit drei Stufen
 * Slug: klarsicht/pricing
 * Categories: featured
 * Description: Drei Preispakete nebeneinander.
 */
?>
<!-- wp:group {"align":"wide","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide">
<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'Preise', 'klarsicht' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide">
<!-- wp:column {"backgroundColor":"muted","style":{"spacing":{"padding":{"top":"2rem","right":"2rem","bottom":"2rem","left":"2rem"}},"border":{"radius":"8px"}}} -->
<div class="wp-block-column has-muted-background-color has-background" style="border-radius:8px;padding:2rem">
<!-- wp:heading {"level":3} --><h3 class="wp-block-heading"><?php echo esc_html__( 'Basis', 'klarsicht' ); ?></h3><!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"x-large"} --><p class="has-x-large-font-size">0 €</p><!-- /wp:paragraph -->
<!-- wp:list --><ul class="wp-block-list"><!-- wp:list-item --><li><?php echo esc_html__( 'Leistung A', 'klarsicht' ); ?></li><!-- /wp:list-item --><!-- wp:list-item --><li><?php echo esc_html__( 'Leistung B', 'klarsicht' ); ?></li><!-- /wp:list-item --></ul><!-- /wp:list -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Auswählen', 'klarsicht' ); ?></a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div>
<!-- /wp:column -->
<!-- wp:column {"backgroundColor":"muted","style":{"spacing":{"padding":{"top":"2rem","right":"2rem","bottom":"2rem","left":"2rem"}},"border":{"radius":"8px","width":"2px"}},"borderColor":"accent"} -->
<div class="wp-block-column has-border-color has-accent-border-color has-muted-background-color has-background" style="border-width:2px;border-radius:8px;padding:2rem">
<!-- wp:heading {"level":3} --><h3 class="wp-block-heading"><?php echo esc_html__( 'Pro', 'klarsicht' ); ?></h3><!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"x-large"} --><p class="has-x-large-font-size">19 €</p><!-- /wp:paragraph -->
<!-- wp:list --><ul class="wp-block-list"><!-- wp:list-item --><li><?php echo esc_html__( 'Alles aus Basis', 'klarsicht' ); ?></li><!-- /wp:list-item --><!-- wp:list-item --><li><?php echo esc_html__( 'Leistung C', 'klarsicht' ); ?></li><!-- /wp:list-item --></ul><!-- /wp:list -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Auswählen', 'klarsicht' ); ?></a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div>
<!-- /wp:column -->
<!-- wp:column {"backgroundColor":"muted","style":{"spacing":{"padding":{"top":"2rem","right":"2rem","bottom":"2rem","left":"2rem"}},"border":{"radius":"8px"}}} -->
<div class="wp-block-column has-muted-background-color has-background" style="border-radius:8px;padding:2rem">
<!-- wp:heading {"level":3} --><h3 class="wp-block-heading"><?php echo esc_html__( 'Team', 'klarsicht' ); ?></h3><!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"x-large"} --><p class="has-x-large-font-size">49 €</p><!-- /wp:paragraph -->
<!-- wp:list --><ul class="wp-block-list"><!-- wp:list-item --><li><?php echo esc_html__( 'Alles aus Pro', 'klarsicht' ); ?></li><!-- /wp:list-item --><!-- wp:list-item --><li><?php echo esc_html__( 'Leistung D', 'klarsicht' ); ?></li><!-- /wp:list-item --></ul><!-- /wp:list -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Auswählen', 'klarsicht' ); ?></a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
