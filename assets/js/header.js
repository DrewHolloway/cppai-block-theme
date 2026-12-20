/**
 * Adds "is-scrolled" to <html> once the page is scrolled, so the header can slim
 * down (and, on the front page, turn from transparent to dark).
 */
( function () {
	var root = document.documentElement;
	var ticking = false;

	function update() {
		root.classList.toggle( 'is-scrolled', window.scrollY > 40 );
		ticking = false;
	}

	window.addEventListener(
		'scroll',
		function () {
			if ( ! ticking ) {
				ticking = true;
				window.requestAnimationFrame( update );
			}
		},
		{ passive: true }
	);

	update();
} )();
