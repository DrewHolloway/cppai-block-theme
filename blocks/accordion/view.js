/**
 * CPP.AI Accordion: "one open at a time" for browsers that don't yet support
 * the <details name> attribute. Opening and closing itself needs no script.
 */
( function () {
	if ( 'name' in document.createElement( 'details' ) ) return;
	document.querySelectorAll( '.wp-block-cppai-accordion[data-single]' ).forEach( function ( root ) {
		var items = root.querySelectorAll( ':scope > details' );
		items.forEach( function ( item ) {
			item.addEventListener( 'toggle', function () {
				if ( ! item.open ) return;
				items.forEach( function ( other ) {
					if ( other !== item ) other.open = false;
				} );
			} );
		} );
	} );
} )();
