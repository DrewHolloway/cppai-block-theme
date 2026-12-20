/**
 * Scroll reveal. Fades in top-level groups/button rows in page content, plus
 * anything given the "reveal" class in the editor (Advanced > Additional CSS class).
 * Header and footer are never hidden. Skipped entirely under prefers-reduced-motion
 * (the <head> flag is not set, so CSS never hides anything).
 */
( function () {
	var root = document.documentElement;
	if ( ! root.classList.contains( 'js-reveal' ) ) {
		return;
	}

	var targets = document.querySelectorAll(
		'.wp-block-post-content > .wp-block-group, .wp-block-post-content > .wp-block-buttons, .reveal'
	);

	var observer = new IntersectionObserver(
		function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					entry.target.classList.add( 'in-view' );
					observer.unobserve( entry.target );
				}
			} );
		},
		{ rootMargin: '0px 0px -60px 0px' }
	);

	targets.forEach( function ( el ) {
		observer.observe( el );
	} );
} )();
