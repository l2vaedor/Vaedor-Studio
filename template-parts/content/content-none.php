<?php
/**
 * Empty result.
 *
 * @package Vaedor_Base
 */

?>
<div class="entry entry--none">
	<h2 class="entry__title"><?php esc_html_e( 'Nothing found', 'vaedor-theme' ); ?></h2>
	<p><?php esc_html_e( 'Try another search or return to the home page.', 'vaedor-theme' ); ?></p>
	<?php
	// The search page already shows the form under its title.
	if ( ! is_search() ) {
		get_search_form();
	}
	?>
</div>
