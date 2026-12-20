/**
 * CPP.AI Tabs: click, keyboard (arrows, Home, End), #hash deep links and
 * find-in-page. Markup comes from blocks/tabs/render.php.
 */
( function () {
	function init( root ) {
		var tabs = Array.prototype.slice.call( root.querySelectorAll( ':scope > .wp-block-cppai-tabs__nav > [role="tab"]' ) );
		var panels = tabs.map( function ( tab ) {
			return document.getElementById( tab.getAttribute( 'aria-controls' ) );
		} );
		var vertical = root.classList.contains( 'is-vertical' );

		function select( index, focus ) {
			tabs.forEach( function ( tab, i ) {
				var on = i === index;
				tab.setAttribute( 'aria-selected', on ? 'true' : 'false' );
				tab.tabIndex = on ? 0 : -1;
				if ( panels[ i ] ) {
					if ( on ) {
						panels[ i ].removeAttribute( 'hidden' );
					} else {
						panels[ i ].setAttribute( 'hidden', 'until-found' );
					}
				}
			} );
			if ( focus ) {
				tabs[ index ].focus();
			}
		}

		tabs.forEach( function ( tab, i ) {
			tab.addEventListener( 'click', function () {
				select( i, false );
			} );
			tab.addEventListener( 'keydown', function ( e ) {
				var next = null;
				var prevKey = vertical ? 'ArrowUp' : 'ArrowLeft';
				var nextKey = vertical ? 'ArrowDown' : 'ArrowRight';
				if ( e.key === nextKey ) next = ( i + 1 ) % tabs.length;
				else if ( e.key === prevKey ) next = ( i - 1 + tabs.length ) % tabs.length;
				else if ( e.key === 'Home' ) next = 0;
				else if ( e.key === 'End' ) next = tabs.length - 1;
				if ( next !== null ) {
					e.preventDefault();
					select( next, true );
				}
			} );
		} );

		// Find-in-page revealed a hidden panel: make its tab the selected one.
		panels.forEach( function ( panel, i ) {
			if ( panel ) {
				panel.addEventListener( 'beforematch', function () {
					select( i, false );
				} );
			}
		} );

		// A link to an element inside a panel (#anchor) opens that tab.
		function fromHash() {
			if ( ! location.hash ) return;
			var target;
			try {
				target = root.querySelector( decodeURIComponent( location.hash ) );
			} catch ( err ) {
				return;
			}
			if ( ! target ) return;
			panels.forEach( function ( panel, i ) {
				if ( panel && panel.contains( target ) ) select( i, false );
			} );
		}
		fromHash();
		window.addEventListener( 'hashchange', fromHash );
	}

	function boot() {
		document.querySelectorAll( '.wp-block-cppai-tabs' ).forEach( init );
	}
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}
} )();
