/* ZORIKO.IN — front-end behaviour. No dependencies. */
( function () {
	'use strict';

	function ready( fn ) {
		if ( document.readyState !== 'loading' ) {
			fn();
		} else {
			document.addEventListener( 'DOMContentLoaded', fn );
		}
	}

	ready( function () {
		var header = document.getElementById( 'site-header' );
		var navToggle = document.querySelector( '.nav-toggle' );
		var nav = document.getElementById( 'site-nav' );

		/* Logo intro overlay: plays once per session (template-parts/intro.php).
		   Click or Escape skips; ?zk-intro=1 forces a replay. */
		(function () {
			var intro = document.querySelector( '.zk-intro' );
			if ( ! intro ) {
				return;
			}
			var drop = function () {
				if ( intro.parentNode ) {
					intro.parentNode.removeChild( intro );
				}
			};
			if ( document.documentElement.classList.contains( 'zk-seen' ) || window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
				drop();
				return;
			}
			var hide = function () {
				intro.classList.add( 'zk-done' );
				try {
					sessionStorage.setItem( 'zk_intro', '1' );
				} catch ( e ) {}
				setTimeout( drop, 350 );
			};
			setTimeout( hide, 2700 );
			intro.addEventListener( 'click', hide );
			document.addEventListener( 'keydown', function ( e ) {
				if ( e.key === 'Escape' ) {
					hide();
				}
			} );
		})();

		/* Sticky header shadow */
		if ( header ) {
			var onScroll = function () {
				header.classList.toggle( 'is-scrolled', window.scrollY > 8 );
			};
			window.addEventListener( 'scroll', onScroll, { passive: true } );
			onScroll();
		}

		/* Mobile navigation */
		if ( navToggle && nav ) {
			navToggle.addEventListener( 'click', function () {
				var open = nav.classList.toggle( 'is-open' );
				navToggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
				navToggle.setAttribute( 'aria-label', open ? 'Close menu' : 'Open menu' );
			} );

			document.addEventListener( 'click', function ( event ) {
				if ( ! nav.classList.contains( 'is-open' ) ) {
					return;
				}
				if ( nav.contains( event.target ) || navToggle.contains( event.target ) ) {
					return;
				}
				nav.classList.remove( 'is-open' );
				navToggle.setAttribute( 'aria-expanded', 'false' );
			} );
		}

		/* More dropdown + overflow fit */
		(function(){var m=nav&&nav.querySelector('[data-nav-more]'),b=m&&m.querySelector('[data-nav-more-toggle]'),p=m&&m.querySelector('[data-nav-more-panel]'),u=nav&&nav.querySelector('.menu');if(!m)return;var M=function(){return innerWidth<=1180},O=function(v){if(M())v=0;m.classList.toggle('is-open',!!v);b.setAttribute('aria-expanded',v?'true':'false')};
		b.onclick=function(e){e.preventDefault();O(!m.className.includes('is-open'))};document.addEventListener('click',function(e){if(m.className.includes('is-open')&&!m.contains(e.target))O(0)});addEventListener('keydown',function(e){if(e.key=='Escape'&&m.className.includes('is-open')){O(0);b.focus()}});p.onclick=function(e){if(e.target.closest('a'))O(0)};
		var R=function(){[].slice.call(p.children).forEach(function(li){li.className=li.className.replace(' nav-more-item','');u.insertBefore(li,m)});m.style.display='';b.classList.remove('is-current');O(0)},F=function(){R();if(M()){m.style.display='none';return}for(var g=20;g--&&(u.scrollWidth>u.clientWidth+2||(u.firstElementChild&&u.firstElementChild.getBoundingClientRect().left<u.getBoundingClientRect().left-2));){var l=[].filter.call(u.children,function(x){return x.className.indexOf('nav-more')<0}).pop();if(!l)break;p.insertBefore(l,p.firstChild);l.className+=' nav-more-item'}m.style.display=p.children.length?'':'none';b.classList.toggle('is-current',!!p.querySelector('.current-menu-item,.current_page_item,.current-menu-ancestor'))},t,d=function(){clearTimeout(t);t=setTimeout(F,60)};addEventListener('resize',d);window.ResizeObserver&&new ResizeObserver(d).observe(u);F();addEventListener('load',F);if(document.fonts&&document.fonts.ready){document.fonts.ready.then(function(){F()})}})();
		/* Catalogue filters drawer */
		var filters = document.getElementById( 'catalogue-filters' );
		var filtersToggle = document.querySelector( '[data-filters-toggle]' );
		var filtersClose = document.querySelector( '[data-filters-close]' );

		function setFilters( open ) {
			if ( ! filters ) {
				return;
			}
			filters.classList.toggle( 'is-open', open );
			document.body.classList.toggle( 'filters-open', open );
			if ( filtersToggle ) {
				filtersToggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			}
			if ( open && filtersClose ) {
				filtersClose.focus();
			}
		}

		if ( filters && filtersToggle ) {
			filtersToggle.addEventListener( 'click', function () {
				setFilters( ! filters.classList.contains( 'is-open' ) );
			} );
		}
		if ( filtersClose ) {
			filtersClose.addEventListener( 'click', function () {
				setFilters( false );
			} );
		}

		/* Enquiry slide-in panel */
		var panel = document.getElementById( 'contact-panel' );
		var panelButtons = document.querySelectorAll( '[data-open-enquiry]' );
		var panelClose = document.querySelectorAll( '[data-close-enquiry]' );
		var lastFocus = null;

		function setPanel( open ) {
			if ( ! panel ) {
				return;
			}
			panel.classList.toggle( 'is-open', open );
			panel.setAttribute( 'aria-hidden', open ? 'false' : 'true' );
			document.body.classList.toggle( 'panel-open', open );
			panelButtons.forEach( function ( button ) {
				if ( button.classList.contains( 'contact-tab' ) ) {
					button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
				}
			} );

			if ( open ) {
				lastFocus = document.activeElement;
				var field = panel.querySelector( 'input[name="name"]' ) || panel.querySelector( 'textarea' );
				window.setTimeout( function () {
					if ( field ) {
						field.focus( { preventScroll: true } );
					}
				}, 180 );
			} else if ( lastFocus && lastFocus.focus ) {
				lastFocus.focus( { preventScroll: true } );
			}
		}

		panelButtons.forEach( function ( button ) {
			button.addEventListener( 'click', function ( event ) {
				event.preventDefault();
				setPanel( true );
			} );
		} );

		panelClose.forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				setPanel( false );
			} );
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'Escape' ) {
				setPanel( false );
				setFilters( false );
			}
		} );

		/* Scroll reveal (transform/opacity only, removed after playing) */
		var revealEls = document.querySelectorAll( '[data-reveal]' );
		if ( window.IntersectionObserver && revealEls.length ) {
			document.documentElement.classList.add( 'reveal-ready' );
			var revealIO = new IntersectionObserver( function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( ! entry.isIntersecting ) {
						return;
					}
					var el = entry.target;
					var delay = 0;
					if ( el.parentNode ) {
						var sibs = Array.prototype.filter.call( el.parentNode.children, function ( n ) {
							return n.hasAttribute( 'data-reveal' );
						} );
						delay = Math.min( sibs.indexOf( el ), 5 ) * 70;
					}
					el.style.transitionDelay = delay + 'ms';
					el.classList.add( 'is-visible' );
					revealIO.unobserve( el );
					window.setTimeout( function () {
						el.removeAttribute( 'data-reveal' );
					}, 750 + delay );
				} );
			}, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' } );
			revealEls.forEach( function ( el ) {
				revealIO.observe( el );
			} );
		}

		/* Product gallery thumbnails */
		var gallery = document.querySelector( '[data-b2b-gallery-main]' );
		if ( gallery ) {
			var mainPicture = gallery.querySelector( 'picture, .b2b-img-placeholder' );
			var thumbs = gallery.querySelectorAll( '[data-gallery-thumb]' );

			thumbs.forEach( function ( thumb ) {
				thumb.addEventListener( 'click', function () {
					if ( ! mainPicture || mainPicture.classList.contains( 'b2b-img-placeholder' ) ) {
						return;
					}
					var src = thumb.getAttribute( 'data-src' );
					var srcset = thumb.getAttribute( 'data-srcset' );
					var webp = thumb.getAttribute( 'data-webp-src' );
					var webpSrcset = thumb.getAttribute( 'data-webp-srcset' );
					var width = thumb.getAttribute( 'data-width' );
					var height = thumb.getAttribute( 'data-height' );
					var alt = thumb.getAttribute( 'data-alt' ) || '';

					if ( mainPicture.tagName !== 'PICTURE' ) {
						return;
					}

					var source = mainPicture.querySelector( 'source[type="image/webp"]' );
					var img = mainPicture.querySelector( 'img' );

					if ( source ) {
						if ( webpSrcset ) {
							source.setAttribute( 'srcset', webpSrcset );
						}
						if ( webp ) {
							source.setAttribute( 'src', webp );
						}
					}
					if ( img ) {
						if ( src ) {
							img.setAttribute( 'src', src );
						}
						if ( srcset ) {
							img.setAttribute( 'srcset', srcset );
						} else {
							img.removeAttribute( 'srcset' );
						}
						if ( width ) {
							img.setAttribute( 'width', width );
						}
						if ( height ) {
							img.setAttribute( 'height', height );
						}
						img.setAttribute( 'alt', alt );
					}

					thumbs.forEach( function ( other ) {
						other.classList.remove( 'is-active' );
						other.setAttribute( 'aria-pressed', 'false' );
					} );
					thumb.classList.add( 'is-active' );
					thumb.setAttribute( 'aria-pressed', 'true' );
				} );
			} );
		}

		/* AJAX enquiry form */
		var forms = document.querySelectorAll( '[data-b2b-enquiry]' );
		forms.forEach( function ( form ) {
			var status = form.querySelector( '[data-b2b-status]' );
			var button = form.querySelector( 'button[type="submit"]' );
			var originalLabel = button ? button.innerHTML : '';

			function setStatus( message, state ) {
				if ( ! status ) {
					return;
				}
				status.textContent = message;
				status.className = 'form-status' + ( state ? ' is-' + state : '' );
			}

			form.addEventListener( 'submit', function ( event ) {
				if ( ! window.fetch || ! window.FormData ) {
					return;
				}
				event.preventDefault();

				if ( form.classList.contains( 'is-sending' ) ) {
					return;
				}
				form.classList.add( 'is-sending' );
				if ( button ) {
					button.disabled = true;
					button.textContent = 'Sending…';
				}
				setStatus( 'Sending your enquiry…', 'loading' );

				var data = new FormData( form );
				data.append( 'b2b_ajax', '1' );

				fetch( form.getAttribute( 'action' ), {
					method: 'POST',
					body: data,
					credentials: 'same-origin',
					headers: {
						'Accept': 'application/json',
						'X-Requested-With': 'XMLHttpRequest'
					}
				} )
					.then( function ( response ) {
						return response.json().catch( function () {
							return { success: false, data: { message: 'Unexpected response. Please call us instead.' } };
						} );
					} )
					.then( function ( payload ) {
						var message = payload && payload.data && payload.data.message ? payload.data.message : '';
						if ( payload && payload.success ) {
							form.classList.add( 'is-sent' );
							form.classList.remove( 'is-sending' );
							setStatus( message || 'Thank you! Your enquiry has been received.', 'success' );
							var block = form.closest( '.enquiry-block' );
							if ( block ) {
								var notice = document.createElement( 'div' );
								notice.className = 'notice notice-success enquiry-notice';
								notice.setAttribute( 'role', 'status' );
								notice.innerHTML = '<div><strong>Enquiry sent successfully.</strong><p>' + ( message || 'Our sales team will contact you within one business day.' ) + '</p></div>';
								block.insertBefore( notice, block.firstChild );
								block.scrollIntoView( { behavior: 'smooth', block: 'center' } );
							}
						} else {
							form.classList.remove( 'is-sending' );
							setStatus( message || 'We could not send your enquiry. Please check the form and try again.', 'error' );
							if ( button ) {
								button.disabled = false;
								button.innerHTML = originalLabel;
							}
						}
					} )
					.catch( function () {
						form.classList.remove( 'is-sending' );
						setStatus( 'Unable to reach the server. Please check your connection or call us.', 'error' );
						if ( button ) {
							button.disabled = false;
							button.innerHTML = originalLabel;
						}
					} );
			} );
		} );
	} );
}() );
