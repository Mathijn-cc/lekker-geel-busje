/**
 * Gedrag van de website: menu, hero, offerte, voordelen, beweging en cursor.
 */
( function () {
	'use strict';

	var inst = window.themaInstellingen || {};
	var html = document.documentElement;
	var rustig = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var beweging = !! inst.animaties && ! rustig;
	var gsap = window.gsap;
	var ST = window.ScrollTrigger;
	var lenis = null;

	function alle( sel, root ) {
		return Array.prototype.slice.call( ( root || document ).querySelectorAll( sel ) );
	}

	/* ------------------------------------------------------------ Koppen en elementen in beeld */

	if ( window.themaAnimaties ) {
		window.themaAnimaties.start( document );
	}

	/* ------------------------------------------------------------ Navigatie */

	var navhouder = document.querySelector( '[data-navhouder]' );
	var gescrold = null;
	function bijScroll() {
		/* Alleen de class wisselen als de toestand verandert, niet bij elk scroll-event. */
		var nu = window.scrollY > 40;
		if ( navhouder && nu !== gescrold ) {
			gescrold = nu;
			navhouder.classList.toggle( 'is-gescrold', nu );
		}
	}
	window.addEventListener( 'scroll', bijScroll, { passive: true } );
	bijScroll();

	/* ------------------------------------------------------------ Menu */

	var menulaag = document.querySelector( '[data-menulaag]' );
	var menuknoppen = alle( '[data-menuknop]' );

	/* De inhoud van het menu staat in het midden tussen de menubalk en de onderkant. */
	function meetMenubalk() {
		var balk = document.querySelector( '[data-navhouder] .nav-pil, [data-navhouder] .nav-binnen' );
		if ( ! balk || ! menulaag ) {
			return;
		}
		var onder = balk.getBoundingClientRect().bottom - menulaag.getBoundingClientRect().top;
		menulaag.style.setProperty( '--menubalk-onder', Math.max( 0, Math.round( onder ) ) + 'px' );
	}
	window.addEventListener( 'resize', meetMenubalk, { passive: true } );

	function zetMenu( open ) {
		if ( open ) {
			meetMenubalk();
		}
		html.classList.toggle( 'menu-open', open );
		menuknoppen.forEach( function ( k ) {
			k.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			k.setAttribute( 'aria-label', open ? 'Menu sluiten' : 'Menu openen' );
		} );
		if ( menulaag ) {
			menulaag.setAttribute( 'aria-hidden', open ? 'false' : 'true' );
		}
		if ( lenis ) {
			open ? lenis.stop() : lenis.start();
		}
		if ( open && menulaag ) {
			var eerste = menulaag.querySelector( 'a' );
			if ( eerste ) {
				setTimeout( function () {
					eerste.focus( { preventScroll: true } );
				}, 500 );
			}
		}
	}
	menuknoppen.forEach( function ( k ) {
		k.addEventListener( 'click', function () {
			zetMenu( ! html.classList.contains( 'menu-open' ) );
		} );
	} );
	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'Escape' && html.classList.contains( 'menu-open' ) ) {
			zetMenu( false );
			if ( menuknoppen[ 0 ] ) {
				menuknoppen[ 0 ].focus();
			}
		}
	} );
	if ( menulaag ) {
		menulaag.addEventListener( 'click', function ( e ) {
			var link = e.target.closest( 'a' );
			if ( ! link ) {
				return;
			}
			var url = new URL( link.href, location.href );
			if ( url.pathname === location.pathname && url.hash ) {
				e.preventDefault();
				zetMenu( false );
				setTimeout( function () {
					naarAnker( url.hash );
				}, 650 );
			} else {
				zetMenu( false );
			}
		} );
	}

	/* ------------------------------------------------------------ Ankers */

	function naarAnker( hash ) {
		var doel = hash && document.getElementById( decodeURIComponent( hash.slice( 1 ) ) );
		if ( ! doel ) {
			return;
		}
		if ( hash === '#offerte' ) {
			openOfferte( doel.querySelector( '[data-offerte]' ) );
		}
		if ( lenis ) {
			lenis.scrollTo( doel, { offset: -90 } );
		} else {
			doel.scrollIntoView( { behavior: rustig ? 'auto' : 'smooth' } );
		}
		history.replaceState( null, '', hash );
	}
	document.addEventListener( 'click', function ( e ) {
		var link = e.target.closest( 'a[href*="#"]' );
		if ( ! link || link.closest( '[data-menulaag]' ) ) {
			return;
		}
		var url = new URL( link.href, location.href );
		if ( url.pathname === location.pathname && url.hash.length > 1 && document.getElementById( decodeURIComponent( url.hash.slice( 1 ) ) ) ) {
			e.preventDefault();
			naarAnker( url.hash );
		}
	} );

	/* ------------------------------------------------------------ Hero: wisselende plaats */

	alle( '[data-plaatsen]' ).forEach( function ( kop ) {
		var plaatsen;
		try {
			plaatsen = JSON.parse( kop.getAttribute( 'data-plaatsen' ) );
		} catch ( err ) {
			plaatsen = [];
		}
		var vak = kop.querySelector( '[data-plaats]' );
		if ( ! vak || plaatsen.length < 2 ) {
			return;
		}
		var nu = 0;
		setInterval( function () {
			if ( document.hidden ) {
				return;
			}
			var volgende = nu;
			while ( volgende === nu ) {
				volgende = Math.floor( Math.random() * plaatsen.length );
			}
			nu = volgende;
			vak.textContent = plaatsen[ nu ] + '?';
			if ( beweging ) {
				vak.classList.remove( 'is-wissel' );
				void vak.offsetWidth;
				vak.classList.add( 'is-wissel' );
			}
		}, inst.plaatsInterval || 2400 );
	} );

	/* ------------------------------------------------------------ Uitgestelde foto's (wisselfoto's in de hero) */

	function laadUitgesteld( img ) {
		if ( ! img || ! img.hasAttribute( 'data-uitgesteld' ) ) {
			return;
		}
		img.removeAttribute( 'data-uitgesteld' );
		[ 'sizes', 'srcset', 'src' ].forEach( function ( a ) {
			var w = img.getAttribute( 'data-' + a );
			if ( w ) {
				img.setAttribute( a, w );
				img.removeAttribute( 'data-' + a );
			}
		} );
	}
	/* Na het laden van de pagina, zodat de eerste foto en de rest van de pagina voorgaan. */
	function laadAlleUitgesteld() {
		setTimeout( function () {
			alle( 'img[data-uitgesteld]' ).forEach( laadUitgesteld );
		}, 1200 );
	}
	if ( 'complete' === document.readyState ) {
		laadAlleUitgesteld();
	} else {
		window.addEventListener( 'load', laadAlleUitgesteld, { once: true } );
	}

	/* ------------------------------------------------------------ Hero: wisselende foto's */

	alle( '[data-hero-slider]' ).forEach( function ( hero ) {
		var fotos = alle( '[data-slide]', hero );
		if ( fotos.length < 2 ) {
			return;
		}
		var stippen = alle( '[data-naar]', hero );
		var teller = hero.querySelector( '[data-teller]' );
		var balk = hero.querySelector( '[data-voortgang]' );
		var duur = inst.heroInterval || 6000;
		var nu = 0;
		var klok = null;
		var totaal = ( fotos.length < 10 ? '0' : '' ) + fotos.length;

		function loopBalk() {
			if ( ! balk || ! balk.animate ) {
				return;
			}
			balk.getAnimations().forEach( function ( a ) {
				a.cancel();
			} );
			balk.animate( [ { transform: 'scaleX(0)' }, { transform: 'scaleX(1)' } ], { duration: duur, easing: 'linear', fill: 'forwards' } );
		}
		function toon( i ) {
			nu = ( i + fotos.length ) % fotos.length;
			fotos.forEach( function ( f, j ) {
				f.classList.toggle( 'is-actief', j === nu );
				if ( j === nu ) {
					laadUitgesteld( f );
					if ( f.loading === 'lazy' ) {
						f.loading = 'eager';
					}
				}
			} );
			stippen.forEach( function ( s, j ) {
				s.classList.toggle( 'is-actief', j === nu );
				s.setAttribute( 'aria-pressed', j === nu ? 'true' : 'false' );
			} );
			if ( teller ) {
				teller.textContent = ( nu < 9 ? '0' : '' ) + ( nu + 1 ) + ' / ' + totaal;
			}
			loopBalk();
			clearTimeout( klok );
			klok = setTimeout( function () {
				toon( nu + 1 );
			}, duur );
		}
		stippen.forEach( function ( s ) {
			s.addEventListener( 'click', function () {
				toon( parseInt( s.getAttribute( 'data-naar' ), 10 ) );
			} );
		} );
		toon( 0 );
	} );

	/* ------------------------------------------------------------ Offerte */

	/* Het formulier zelf is niet aria-hidden: met Tab erin springen opent het (focusin), en schermlezers lezen het direct. */
	function openOfferte( vak ) {
		if ( ! vak || vak.classList.contains( 'is-open' ) ) {
			return;
		}
		vak.classList.add( 'is-open' );
		vak.querySelector( '[data-offerte-laag]' ).setAttribute( 'aria-hidden', 'true' );
		setTimeout( function () {
			var veld = vak.querySelector( 'input,select' );
			if ( veld ) {
				veld.focus( { preventScroll: true } );
			}
			if ( ST ) {
				ST.refresh();
			}
		}, 450 );
	}
	function sluitOfferte( vak ) {
		vak.classList.remove( 'is-open' );
		vak.querySelector( '[data-offerte-laag]' ).setAttribute( 'aria-hidden', 'false' );
		var knop = vak.querySelector( '[data-offerte-open]' );
		if ( knop ) {
			knop.focus( { preventScroll: true } );
		}
		setTimeout( function () {
			if ( ST ) {
				ST.refresh();
			}
		}, 850 );
	}
	alle( '[data-offerte]' ).forEach( function ( vak ) {
		var open = vak.querySelector( '[data-offerte-open]' );
		var dicht = vak.querySelector( '[data-offerte-sluit]' );
		if ( open ) {
			open.addEventListener( 'click', function () {
				openOfferte( vak );
			} );
		}
		if ( dicht ) {
			dicht.addEventListener( 'click', function () {
				sluitOfferte( vak );
			} );
		}
		vak.addEventListener( 'focusin', function ( e ) {
			if ( e.target.closest( 'form' ) ) {
				openOfferte( vak );
			}
		} );
	} );
	if ( location.hash === '#offerte' ) {
		openOfferte( document.querySelector( '#offerte [data-offerte]' ) );
	}

	/* ------------------------------------------------------------ Voordelen */

	var smal = window.matchMedia( '(max-width: 999px)' );

	alle( '[data-voordelen]' ).forEach( function ( podium ) {
		var knoppen = alle( '.voordeelknop', podium );
		var fotos = alle( '[data-foto]', podium );
		var label = podium.querySelector( '[data-voordeel-label]' );
		var looptijd = 6000;
		var nu = 0;
		var klok = null;
		var stappen = [ 'actief', 'volgende', 'derde' ];

		function kies( i ) {
			nu = ( i + knoppen.length ) % knoppen.length;
			knoppen.forEach( function ( k, j ) {
				var actief = j === nu;
				k.classList.toggle( 'is-actief', actief );
				k.classList.remove( 'is-lopend' );
				k.setAttribute( 'aria-selected', actief ? 'true' : 'false' );
				var verschil = j - nu;
				k.setAttribute( 'data-stap', verschil < 0 ? 'voorbij' : ( stappen[ verschil ] || 'komend' ) );
			} );
			fotos.forEach( function ( f, j ) {
				f.classList.toggle( 'is-actief', j === nu );
				if ( j === nu && f.loading === 'lazy' ) {
					f.loading = 'eager';
				}
			} );
			if ( label ) {
				label.textContent = knoppen[ nu ].getAttribute( 'data-titel' );
			}
			plan();
		}
		/* In beeld: het podium valt over het midden van het scherm, zoals in het ontwerp. */
		function inBeeld() {
			var b = podium.getBoundingClientRect();
			var h = window.innerHeight;
			return b.bottom > h * .25 && b.top < h * .75;
		}
		function plan() {
			clearTimeout( klok );
			knoppen[ nu ].classList.remove( 'is-lopend' );
			if ( smal.matches ) {
				return;
			}
			if ( document.hidden || ! inBeeld() ) {
				klok = setTimeout( plan, 300 );
				return;
			}
			var knop = knoppen[ nu ];
			knop.style.setProperty( '--looptijd', looptijd + 'ms' );
			void knop.offsetWidth;
			knop.classList.add( 'is-lopend' );
			klok = setTimeout( function () {
				if ( document.hidden || ! inBeeld() ) {
					plan();
					return;
				}
				kies( nu + 1 );
			}, looptijd );
		}

		knoppen.forEach( function ( k, i ) {
			k.addEventListener( 'click', function () {
				if ( smal.matches ) {
					return;
				}
				kies( i );
			} );
			k.addEventListener( 'keydown', function ( e ) {
				if ( e.key === 'ArrowDown' || e.key === 'ArrowRight' || e.key === 'ArrowUp' || e.key === 'ArrowLeft' ) {
					e.preventDefault();
					var r = ( e.key === 'ArrowDown' || e.key === 'ArrowRight' ) ? 1 : -1;
					kies( nu + r );
					knoppen[ nu ].focus();
				}
			} );
		} );
		smal.addEventListener( 'change', plan );

		/*
		 * Mobiel: gestapelde kaarten met position: sticky. Je scrolt in je eigen tempo,
		 * elke kaart schuift over de vorige. De bovenste kaart bepaalt de foto.
		 */
		var wachtrij = false;
		function bovensteKaart() {
			wachtrij = false;
			if ( ! smal.matches ) {
				return;
			}
			var actief = 0;
			knoppen.forEach( function ( k, i ) {
				var plak = parseFloat( window.getComputedStyle( k ).top ) || 0;
				if ( k.getBoundingClientRect().top <= plak + 2 ) {
					actief = i;
				}
			} );
			if ( actief !== nu ) {
				kies( actief );
			}
		}
		window.addEventListener( 'scroll', function () {
			if ( ! wachtrij ) {
				wachtrij = true;
				window.requestAnimationFrame( bovensteKaart );
			}
		}, { passive: true } );

		kies( 0 );
	} );

	/* ------------------------------------------------------------ Gelegenheidskaarten springen in beeld */

	alle( '[data-gel-spoor]' ).forEach( function ( spoor ) {
		if ( ! beweging || ! ( 'IntersectionObserver' in window ) ) {
			return;
		}
		alle( '[data-inspring]', spoor ).forEach( function ( kaart, i ) {
			kaart.style.setProperty( '--i', i );
		} );
		spoor.classList.add( 'wacht-op-inspringen' );
		var io = new IntersectionObserver( function ( items ) {
			if ( items[ 0 ].isIntersecting ) {
				spoor.classList.add( 'is-ingesprongen' );
				io.disconnect();
				/* Na afloop de animatie weghalen: ScrollTrigger verplaatst de sectie bij het vastzetten en dan zou hij opnieuw spelen. */
				var kaarten = alle( '[data-inspring]', spoor );
				var laatste = kaarten[ kaarten.length - 1 ];
				var klaar = function () {
					spoor.classList.add( 'is-uitgesprongen' );
				};
				if ( laatste ) {
					laatste.addEventListener( 'animationend', klaar, { once: true } );
				}
				setTimeout( klaar, 1000 + kaarten.length * 90 + 200 );
			}
		}, { rootMargin: '0px 0px -20% 0px' } );
		io.observe( spoor );
	} );

	/* ------------------------------------------------------------ Route: de bus rijdt mee met het scrollen */

	alle( '[data-route]' ).forEach( function ( weg ) {
		var stappen = alle( '[data-route-stap]', weg );
		var n = stappen.length;
		var zet = function ( v ) {
			weg.style.setProperty( '--voortgang', v.toFixed( 4 ) );
			stappen.forEach( function ( stap, i ) {
				stap.classList.toggle( 'is-bereikt', n < 2 || v >= i / ( n - 1 ) - 0.001 );
			} );
		};
		if ( ! beweging ) {
			zet( 1 );
			return;
		}
		/* De bus blijft even staan bij elk bolletje: per stuk weg staat hij aan
		   beide kanten een deel van het scrollen stil, daartussen rijdt hij
		   zacht op en af. Het scrollen van de pagina zelf blijft gewoon. */
		var vast = 0.28;
		var plak = function ( v ) {
			if ( n < 2 ) {
				return v;
			}
			var stukken = n - 1;
			var x = v * stukken;
			var i = Math.min( stukken - 1, Math.floor( x ) );
			var t = Math.min( 1, Math.max( 0, ( x - i - vast ) / ( 1 - 2 * vast ) ) );
			t = t * t * ( 3 - 2 * t );
			return ( i + t ) / stukken;
		};
		var bezig = false;
		var meet = function () {
			bezig = false;
			var r = weg.getBoundingClientRect();
			var vh = window.innerHeight;
			var v = ( vh * 0.62 - r.top ) / Math.max( r.height, 1 );
			zet( plak( Math.min( 1, Math.max( 0, v ) ) ) );
		};
		var vraag = function () {
			if ( ! bezig ) {
				bezig = true;
				window.requestAnimationFrame( meet );
			}
		};
		window.addEventListener( 'scroll', vraag, { passive: true } );
		window.addEventListener( 'resize', vraag );
		meet();
	} );

	/* ------------------------------------------------------------ Kaart van Nederland */

	alle( 'svg.nlkaart' ).forEach( function ( kaart ) {
		if ( ! beweging || ! ( 'IntersectionObserver' in window ) ) {
			kaart.classList.add( 'actief' );
			return;
		}
		var io = new IntersectionObserver( function ( items ) {
			if ( items[ 0 ].isIntersecting ) {
				kaart.classList.add( 'actief' );
				io.disconnect();
			}
		}, { rootMargin: '0px 0px -20% 0px' } );
		io.observe( kaart );
	} );

	/* ------------------------------------------------------------ Video */

	alle( '[data-video-speel]' ).forEach( function ( knop ) {
		knop.addEventListener( 'click', function () {
			var vlak = knop.closest( '.video-vlak' );
			var video = vlak.querySelector( '[data-video]' );
			var embed = vlak.querySelector( '[data-video-embed]' );
			if ( video ) {
				video.controls = true;
				video.play();
			} else if ( embed ) {
				var houder = document.createElement( 'div' );
				houder.innerHTML = embed.innerHTML;
				var iframe = houder.querySelector( 'iframe' );
				if ( iframe ) {
					iframe.src += ( iframe.src.indexOf( '?' ) > -1 ? '&' : '?' ) + 'autoplay=1';
					iframe.setAttribute( 'allow', 'autoplay; fullscreen; picture-in-picture' );
					vlak.appendChild( iframe );
				}
			}
			vlak.classList.add( 'is-spelend' );
		} );
	} );

	/* ------------------------------------------------------------ Video: automatisch afspelen pas in beeld */

	( function () {
		var autos = alle( '[data-video-auto]' );
		if ( ! autos.length ) {
			return;
		}
		function plaatsEmbed( tpl ) {
			var houder = document.createElement( 'div' );
			houder.innerHTML = tpl.innerHTML;
			var iframe = houder.querySelector( 'iframe' );
			if ( iframe ) {
				tpl.parentNode.insertBefore( iframe, tpl );
			}
			tpl.remove();
		}
		if ( ! ( 'IntersectionObserver' in window ) ) {
			autos.forEach( function ( el ) {
				if ( 'TEMPLATE' === el.tagName ) {
					plaatsEmbed( el );
				} else if ( ! rustig ) {
					el.play();
				}
			} );
			return;
		}
		var io = new IntersectionObserver( function ( items ) {
			items.forEach( function ( item ) {
				var el = item.target;
				/* Eigen mp4: afspelen in beeld, pauzeren erbuiten. Bij minder beweging blijft de poster staan. */
				if ( item.isIntersecting && ! rustig ) {
					var spelen = el.play();
					if ( spelen && spelen.catch ) {
						spelen.catch( function () {} );
					}
				} else if ( ! el.paused ) {
					el.pause();
				}
			} );
		}, { rootMargin: '400px 0px' } );
		/* Een template heeft geen eigen afmetingen: observeer het videovlak eromheen. */
		autos.forEach( function ( el ) {
			if ( 'TEMPLATE' === el.tagName ) {
				var vlak = el.closest( '.video-vlak' ) || el.parentNode;
				var waker = new IntersectionObserver( function ( items ) {
					if ( items[ 0 ].isIntersecting ) {
						waker.disconnect();
						plaatsEmbed( el );
					}
				}, { rootMargin: '400px 0px' } );
				waker.observe( vlak );
			} else {
				io.observe( el );
			}
		} );
	}() );

	/* ------------------------------------------------------------ Trustindex pas laden als hij bijna in beeld is */

	( function () {
		var houders = alle( '[data-trustindex]' );
		if ( ! houders.length ) {
			return;
		}
		function laad( houder ) {
			if ( houder.hasAttribute( 'data-geladen' ) ) {
				return;
			}
			houder.setAttribute( 'data-geladen', '' );
			var script = document.createElement( 'script' );
			script.src = 'https://cdn.trustindex.io/loader.js?' + houder.getAttribute( 'data-trustindex' );
			script.defer = true;
			script.async = true;
			/* Trustindex tekent pas na een "eerste activiteit" (touch, muis, toets). Op mobiel is de
			   laatste touch al voorbij als het script hier laadt, dus geven we hem zelf een seintje. */
			script.addEventListener( 'load', wekTrustindex );
			houder.appendChild( script );
		}
		var wekker = null;
		function wekTrustindex() {
			if ( wekker ) {
				return;
			}
			var keer = 0;
			wekker = setInterval( function () {
				keer++;
				window.dispatchEvent( new Event( 'touchstart' ) );
				var klaar = houders.every( function ( h ) {
					return h.hasAttribute( 'data-geladen' ) && h.querySelector( '.ti-widget' );
				} );
				if ( keer >= 20 || ( klaar && keer >= 3 ) ) {
					clearInterval( wekker );
					wekker = null;
				}
			}, 250 );
		}
		if ( ! ( 'IntersectionObserver' in window ) ) {
			houders.forEach( laad );
			return;
		}
		var io = new IntersectionObserver( function ( items ) {
			items.forEach( function ( item ) {
				if ( item.isIntersecting ) {
					laad( item.target );
					io.unobserve( item.target );
				}
			} );
		}, { rootMargin: '600px 0px' } );
		houders.forEach( function ( h ) {
			io.observe( h );
		} );
	}() );

	/* ------------------------------------------------------------ Trustindex-score in onze eigen pil */

	( function () {
		function vul( pil ) {
			var sterk = pil.querySelectorAll( '.trustindex-bron strong' );
			if ( ! sterk.length ) {
				return false;
			}
			/* Trustindex zet score en aantal in één <strong>, gescheiden door een lege span.ti-separator ("4.9" + "67 recensies"). */
			var score = '';
			var aantal = '';
			Array.prototype.forEach.call( sterk, function ( el ) {
				var kopie = el.cloneNode( true );
				Array.prototype.forEach.call( kopie.querySelectorAll( '.ti-separator' ), function ( sep ) {
					sep.replaceWith( '|' );
				} );
				kopie.textContent.split( '|' ).forEach( function ( deel ) {
					var t = deel.trim();
					if ( /^\d[.,]\d$/.test( t ) ) {
						score = t.replace( '.', ',' );
					} else if ( /\d/.test( t ) ) {
						aantal = t;
					}
				} );
			} );
			/* Alleen het cijfer vervangen, zodat cijfer en label apart opgemaakt kunnen worden. */
			var getal = pil.querySelector( '[data-rating-getal]' );
			if ( score && getal ) {
				getal.textContent = score;
			} else if ( score ) {
				pil.querySelector( '[data-rating-tekst]' ).textContent = score + ' ' + ( pil.getAttribute( 'data-label' ) || '' );
			}
			if ( aantal ) {
				pil.querySelector( '[data-rating-aantal]' ).textContent = aantal;
			}
			pil.classList.add( 'is-live' );
			return true;
		}
		alle( '[data-rating]' ).forEach( function ( pil ) {
			if ( vul( pil ) || ! window.MutationObserver ) {
				return;
			}
			var waker = new MutationObserver( function () {
				if ( vul( pil ) ) {
					waker.disconnect();
				}
			} );
			waker.observe( pil, { childList: true, subtree: true } );
		} );
	}() );

	/* ------------------------------------------------------------ Trustindex-reviews in onze eigen lopende band */

	( function () {
		var kantels = [ '-4deg', '3.5deg', '-2.5deg', '4deg', '-3deg' ];
		var ys      = [ '14px', '-14px', '20px', '-10px', '12px' ];

		function tekst( el ) {
			return el ? el.textContent.replace( /\s+/g, ' ' ).trim() : '';
		}

		function kaart( item, i, verborgen ) {
			var naam   = tekst( item.querySelector( '.ti-name' ) );
			var inhoud = tekst( item.querySelector( '.ti-review-content' ) );
			var foto   = item.querySelector( '.ti-profile-img img' );
			var aantal = item.querySelectorAll( '.ti-stars .ti-star.f' ).length || 5;
			var fig    = document.createElement( 'figure' );
			fig.className = 'review';
			fig.style.setProperty( '--kantel', kantels[ i % 5 ] );
			fig.style.setProperty( '--y', ys[ i % 5 ] );
			if ( verborgen ) {
				fig.setAttribute( 'aria-hidden', 'true' );
			}
			var kop    = document.createElement( 'div' );
			kop.className = 'review-kop';
			var letter = document.createElement( 'span' );
			letter.className = 'review-letter';
			letter.setAttribute( 'aria-hidden', 'true' );
			if ( foto && foto.getAttribute( 'src' ) ) {
				var img = document.createElement( 'img' );
				img.src = foto.getAttribute( 'src' );
				img.alt = '';
				img.loading = 'lazy';
				letter.appendChild( img );
			} else {
				letter.textContent = ( naam.charAt( 0 ) || '?' ).toUpperCase();
			}
			var sterren = document.createElement( 'span' );
			sterren.className = 'sterren';
			sterren.setAttribute( 'aria-label', aantal + ' sterren' );
			sterren.textContent = '★★★★★'.slice( 0, aantal );
			kop.appendChild( letter );
			kop.appendChild( sterren );
			var quote = document.createElement( 'blockquote' );
			quote.className = 'review-tekst';
			quote.textContent = inhoud;
			var cap = document.createElement( 'figcaption' );
			cap.className = 'review-naam';
			cap.textContent = naam;
			fig.appendChild( kop );
			fig.appendChild( quote );
			fig.appendChild( cap );
			return fig;
		}

		function zetOm( houder ) {
			var items = Array.prototype.filter.call( houder.querySelectorAll( '.ti-review-item' ), function ( item ) {
				return tekst( item.querySelector( '.ti-review-content' ) ) !== '';
			} );
			if ( ! items.length || houder.classList.contains( 'is-omgezet' ) ) {
				return false;
			}
			var band = document.createElement( 'div' );
			band.className = 'reviews-band';
			band.setAttribute( 'data-marquee', '' );
			band.setAttribute( 'data-speed', String( Math.max( 40, items.length * 9 ) ) );
			for ( var k = 0; k < 2; k++ ) {
				items.forEach( function ( item, i ) {
					band.appendChild( kaart( item, i + k * items.length, k > 0 ) );
				} );
			}
			var bandHouder = document.createElement( 'div' );
			bandHouder.className = 'reviews-band-houder';
			bandHouder.appendChild( band );
			houder.appendChild( bandHouder );
			houder.classList.add( 'is-omgezet' );
			if ( window.gsap ) {
				startBand( band );
			}
			return true;
		}

		alle( '[data-reviews-omzetten]' ).forEach( function ( houder ) {
			if ( zetOm( houder ) || ! window.MutationObserver ) {
				return;
			}
			var waker = new MutationObserver( function () {
				if ( zetOm( houder ) ) {
					waker.disconnect();
				}
			} );
			waker.observe( houder, { childList: true, subtree: true } );
		} );
	}() );

	/* ------------------------------------------------------------ Fotoslider */

	alle( '[data-fotoslider]' ).forEach( function ( slider ) {
		var spoor  = slider.querySelector( '.fotoslider-spoor' );
		var dias   = alle( '.fotoslider-dia', slider );
		var huidig = slider.querySelector( '[data-huidig]' );
		var nu     = 0;
		var timer  = null;
		var pauze  = false;
		var inBeeld = true;
		var interval = parseInt( slider.getAttribute( 'data-interval' ), 10 ) || 0;
		if ( dias.length < 2 ) {
			return;
		}

		function laad( i ) {
			var img = dias[ ( i + dias.length ) % dias.length ].querySelector( 'img' );
			if ( img && 'lazy' === img.getAttribute( 'loading' ) ) {
				img.setAttribute( 'loading', 'eager' );
			}
		}

		function ga( i ) {
			nu = ( i + dias.length ) % dias.length;
			spoor.style.transform = 'translateX(' + ( -100 * nu ) + '%)';
			dias.forEach( function ( dia, j ) {
				dia.classList.toggle( 'is-actief', j === nu );
				if ( j === nu ) {
					dia.removeAttribute( 'aria-hidden' );
				} else {
					dia.setAttribute( 'aria-hidden', 'true' );
				}
			} );
			if ( huidig ) {
				huidig.textContent = String( nu + 1 ).padStart( 2, '0' );
			}
			laad( nu + 1 );
			herstart();
		}

		function herstart() {
			clearTimeout( timer );
			if ( interval && ! rustig && ! pauze && inBeeld ) {
				timer = setTimeout( function () {
					ga( nu + 1 );
				}, interval );
			}
		}

		slider.querySelector( '[data-vorige]' ).addEventListener( 'click', function () {
			ga( nu - 1 );
		} );
		slider.querySelector( '[data-volgende]' ).addEventListener( 'click', function () {
			ga( nu + 1 );
		} );
		slider.addEventListener( 'keydown', function ( e ) {
			if ( 'ArrowLeft' === e.key ) {
				ga( nu - 1 );
			} else if ( 'ArrowRight' === e.key ) {
				ga( nu + 1 );
			}
		} );
		slider.addEventListener( 'mouseenter', function () {
			pauze = true;
			herstart();
		} );
		slider.addEventListener( 'mouseleave', function () {
			pauze = false;
			herstart();
		} );
		slider.addEventListener( 'focusin', function () {
			pauze = true;
			herstart();
		} );
		slider.addEventListener( 'focusout', function () {
			pauze = false;
			herstart();
		} );

		/* Vegen op telefoon en slepen met de muis. */
		var vlak   = slider.querySelector( '.fotoslider-vlak' );
		var startX = null;
		var dx     = 0;
		vlak.addEventListener( 'pointerdown', function ( e ) {
			startX = e.clientX;
			dx     = 0;
			slider.classList.add( 'is-slepen' );
		} );
		window.addEventListener( 'pointermove', function ( e ) {
			if ( null === startX ) {
				return;
			}
			dx = e.clientX - startX;
			spoor.style.transform = 'translateX(calc(' + ( -100 * nu ) + '% + ' + dx + 'px))';
		} );
		function los() {
			if ( null === startX ) {
				return;
			}
			startX = null;
			slider.classList.remove( 'is-slepen' );
			if ( Math.abs( dx ) > Math.min( 80, vlak.offsetWidth * .15 ) ) {
				ga( dx < 0 ? nu + 1 : nu - 1 );
			} else {
				ga( nu );
			}
		}
		window.addEventListener( 'pointerup', los );
		window.addEventListener( 'pointercancel', los );
		vlak.addEventListener( 'dragstart', function ( e ) {
			e.preventDefault();
		} );

		if ( 'IntersectionObserver' in window ) {
			new IntersectionObserver( function ( items ) {
				inBeeld = items[ 0 ].isIntersecting;
				herstart();
			}, { threshold: .3 } ).observe( slider );
		}
		laad( 1 );
		herstart();
	} );

	/* ------------------------------------------------------------ Beweging met GSAP */

	function lopendeBanden() {
		alle( '[data-marquee]' ).forEach( startBand );
	}

	function startBand( el ) {
		if ( el.hasAttribute( 'data-loopt' ) ) {
			return;
		}
		el.setAttribute( 'data-loopt', '' );
		( function () {
			var terug = '-1' === el.getAttribute( 'data-richting' );
			var duur  = parseFloat( el.getAttribute( 'data-speed' ) ) || 34;
			/* Snelheid uit de thema-instellingen: 100 is standaard, 200 is twee keer zo snel. */
			var factor = el.closest( '.sectie-reviews' ) ? inst.reviewSnelheid : inst.bandSnelheid;
			if ( factor > 0 ) {
				duur = duur * 100 / factor;
			}

			/* Met scrollen: de band schuift mee zolang de sectie in beeld is. */
			if ( el.hasAttribute( 'data-scroll' ) ) {
				/* De snelheid bepaalt hoe ver de band schuift over de hele scroll, voor beide richtingen gelijk. */
				var afstand = Math.min( 40, 7 * ( factor > 0 ? factor / 100 : 1 ) );
				var begin   = -4;
				var eind    = begin - afstand;
				gsap.fromTo( el, { xPercent: terug ? eind : begin }, {
					xPercent:      terug ? begin : eind,
					ease:          'none',
					scrollTrigger: { trigger: el.closest( 'section' ) || el, start: 'top bottom', end: 'bottom top', scrub: .6 },
				} );
				return;
			}
			var band = terug
				? gsap.fromTo( el, { xPercent: -50 }, { xPercent: 0, repeat: -1, ease: 'none', duration: duur } )
				: gsap.to( el, { xPercent: -50, repeat: -1, ease: 'none', duration: duur } );
			alleenInBeeld( el.closest( 'section' ) || el, band );
		}() );
	}

	/**
	 * Een doorlopende animatie alleen laten lopen als hij (bijna) in beeld is.
	 * Anders blijft de GSAP-ticker de hele tijd 60 keer per seconde werken, ook als niemand de band ziet.
	 */
	function alleenInBeeld( vak, tween ) {
		if ( ! ( 'IntersectionObserver' in window ) ) {
			return;
		}
		tween.pause();
		new IntersectionObserver( function ( items ) {
			items.forEach( function ( item ) {
				if ( item.isIntersecting ) {
					tween.resume();
				} else {
					tween.pause();
				}
			} );
		}, { rootMargin: '200px 0px' } ).observe( vak );
	}

	function beweeg() {
		gsap.registerPlugin( ST );
		/* Geen herberekening als de adresbalk op mobiel in- of uitschuift. */
		ST.config( { ignoreMobileResize: true } );
		lopendeBanden();

		/* Intro van de hero. */
		/* fromTo: de beginstand staat al via html.intro-wacht, dus de intro begint zonder flits. */
		gsap.fromTo( '[data-word]', { yPercent: 110, opacity: 1 }, { yPercent: 0, duration: 1.1, ease: 'expo.out', stagger: .09, delay: .1 } );
		gsap.fromTo( '[data-pop-word]', { scale: .3, rotation: -12, opacity: 0 }, { scale: 1, rotation: 0, opacity: 1, duration: .9, ease: 'back.out(2)', delay: .45 } );
		gsap.fromTo( '[data-hero-fade]', { opacity: 0, y: 24 }, { opacity: 1, y: 0, duration: .9, ease: 'power3.out', stagger: .08, delay: .65 } );
		var heroBeeld = document.querySelector( '[data-hero-img]' );
		if ( heroBeeld ) {
			gsap.fromTo( heroBeeld, { clipPath: 'inset(100% 0% 0% 0% round 32px)' }, { clipPath: 'inset(0% 0% 0% 0% round 32px)', duration: 1.3, ease: 'expo.inOut', delay: .3 } );
		}
		html.classList.remove( 'intro-wacht' );
		var hero = document.querySelector( '.sectie-hero' );
		alle( '[data-spin]' ).forEach( function ( el ) {
			gsap.fromTo( el, { scale: 0, rotation: -120, opacity: 1 }, { scale: 1, rotation: 0, duration: 1.1, ease: 'back.out(1.8)', delay: 1 } );
			if ( hero ) {
				gsap.to( el, { rotation: 360, ease: 'none', scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: true } } );
			}
		} );
		alle( '[data-float]' ).forEach( function ( el, i ) {
			gsap.from( el, { y: 120, opacity: 0, duration: 1.2, ease: 'back.out(1.4)', delay: .3 + i * .12 } );
			alleenInBeeld( el, gsap.to( el, { y: i % 2 ? 14 : -14, duration: 2.6 + i * .35, ease: 'sine.inOut', yoyo: true, repeat: -1, delay: 1.5 } ) );
		} );

		/* Klassieke hero: de fotokaarten komen vanuit het midden binnen en waaieren bij het scrollen iets verder uit. */
		alle( '[data-waaier]' ).forEach( function ( waaier ) {
			var kaarten = alle( '[data-waaierkaart]', waaier ).sort( function ( a, b ) {
				return Math.abs( parseFloat( a.getAttribute( 'data-plek' ) ) ) - Math.abs( parseFloat( b.getAttribute( 'data-plek' ) ) );
			} );
			var score = waaier.querySelector( '[data-waaier-score]' );
			gsap.fromTo( kaarten, { y: 240, opacity: 1 }, { y: 0, duration: 1.2, ease: 'expo.out', stagger: .09, delay: .35 } );
			if ( score ) {
				gsap.fromTo( score, { scale: 0, opacity: 1 }, { scale: 1, duration: .9, ease: 'back.out(1.8)', delay: 1 } );
			}
			if ( ! inst.scrollEffecten ) {
				return;
			}
			var sectie = waaier.closest( 'section' ) || waaier;
			kaarten.forEach( function ( kaart ) {
				var plek = parseFloat( kaart.getAttribute( 'data-plek' ) ) || 0;
				gsap.to( kaart, {
					x:             plek * 46,
					rotation:      plek * 3,
					ease:          'none',
					scrollTrigger: { trigger: sectie, start: 'top top', end: 'bottom top', scrub: .6 },
				} );
			} );
		} );

		if ( ! inst.scrollEffecten ) {
			return;
		}

		var klein = window.innerWidth < 700;

		alle( '[data-zoom]' ).forEach( function ( el ) {
			gsap.fromTo( el, { scale: 1.12 }, { scale: 1, ease: 'none', scrollTrigger: { trigger: el, start: 'top bottom', end: 'bottom top', scrub: true } } );
		} );



		alle( '[data-wide]' ).forEach( function ( el ) {
			var r = klein ? '28px' : '40px';
			var tl = gsap.timeline( { scrollTrigger: { trigger: el, start: klein ? 'top bottom' : 'top 95%', end: klein ? 'center 30%' : 'top 8%', scrub: 1.4, refreshPriority: -1, invalidateOnRefresh: true } } );
			tl.fromTo( el, { clipPath: klein ? 'inset(12% 16% 12% 16% round ' + r + ')' : 'inset(9% 12% 9% 12% round ' + r + ')' }, { clipPath: 'inset(0% 0% 0% 0% round ' + r + ')', ease: 'back.out(1.6)', duration: 1 }, 0 )
				.fromTo( el, { scale: klein ? .9 : .94, y: 40 }, { scale: 1, y: 0, ease: 'elastic.out(1, 0.55)', duration: 1 }, 0 );
			var beeld = el.querySelector( 'img, video' );
			if ( beeld ) {
				var direct = ! beeld.parentElement.hasAttribute( 'data-zoom' );
				gsap.fromTo( beeld, { yPercent: -6, scale: direct ? 1.14 : 1 }, { yPercent: 6, scale: direct ? 1.14 : 1, ease: 'none', scrollTrigger: { trigger: el, start: 'top bottom', end: 'bottom top', scrub: true, refreshPriority: -1, invalidateOnRefresh: true } } );
			}
		} );

		if ( window.innerWidth >= 1000 ) {
			alle( '[data-parallax]' ).forEach( function ( el ) {
				var v = parseFloat( el.getAttribute( 'data-parallax' ) ) || 0;
				gsap.fromTo( el, { y: v }, { y: -v, ease: 'none', scrollTrigger: { trigger: el, start: 'top bottom', end: 'bottom top', scrub: true } } );
			} );
		}

		alle( '[data-schuif]' ).forEach( function ( el ) {
			var rust = Number( gsap.getProperty( el, 'rotation' ) ) || 0;
			var draai = parseFloat( el.getAttribute( 'data-schuif' ) ) || 0;
			gsap.fromTo( el, { y: 48, opacity: 0, rotation: rust + draai }, { y: 0, opacity: 1, rotation: rust, duration: 1.1, ease: 'power3.out', scrollTrigger: { trigger: el, start: 'top 92%' } } );
		} );

		alle( '[data-slot-cta]' ).forEach( function ( slot ) {
			var tl = gsap.timeline( { scrollTrigger: { trigger: slot, start: 'top bottom', end: 'center 55%', scrub: .8 } } );
			tl.fromTo( slot, { clipPath: 'circle(4% at 50% 60%)', rotation: -5, scale: .88 }, { clipPath: 'circle(75% at 50% 50%)', rotation: 0, scale: 1, ease: 'power3.inOut', duration: 1 } );
			if ( slot.querySelector( '[data-slot-woord]' ) ) {
				tl.from( slot.querySelectorAll( '[data-slot-woord]' ), { yPercent: 120, rotation: 5, ease: 'back.out(1.6)', duration: .45 }, .55 );
			}
			if ( slot.querySelector( '[data-slot-pil]' ) ) {
				tl.from( slot.querySelectorAll( '[data-slot-pil]' ), { scale: 0, rotation: -25, ease: 'back.out(2.4)', duration: .45 }, .7 );
			}
			if ( slot.querySelector( '[data-slot-in]' ) ) {
				tl.from( slot.querySelectorAll( '[data-slot-in]' ), { y: 28, opacity: 0, ease: 'power2.out', duration: .35 }, .85 );
			}
			tl.from( slot.querySelectorAll( '[data-slot-knop]' ), { scale: 0, rotation: -18, ease: 'back.out(2.2)', duration: .4 }, .95 );
		} );

		/* Footer: op desktop vervagen de rijen onder de oproep subtiel naar binnen. Op mobiel staan ze direct. */
		if ( window.innerWidth >= 1000 ) {
			alle( 'footer.voet' ).forEach( function ( voet ) {
				var cta = voet.querySelector( '.voet-cta' );
				var rijen = alle( '.voetraster, .voet-onder', voet );
				if ( ! cta || ! rijen.length ) {
					return;
				}
				gsap.fromTo( rijen, { y: -16, opacity: 0 }, {
					y: 0,
					opacity: 1,
					ease: 'power2.out',
					duration: .8,
					stagger: .12,
					scrollTrigger: {
						trigger: cta,
						/* Altijd binnen het scrollbereik, ook als de footer onderaan de pagina staat. */
						start: function () {
							var natuurlijk = cta.getBoundingClientRect().bottom + window.scrollY - window.innerHeight * .9;
							return Math.max( 0, Math.min( natuurlijk, ST.maxScroll( window ) - 40 ) );
						},
						once: true
					}
				} );
			} );
		}

		/* Gelegenheden schuiven horizontaal mee terwijl de sectie vaststaat. */
		alle( '[data-gel-sectie]' ).forEach( function ( sec ) {
			var spoor = sec.querySelector( '[data-gel-spoor]' );
			if ( ! spoor ) {
				return;
			}
			var afstand = function () {
				return Math.max( 1, Math.ceil( spoor.getBoundingClientRect().width - sec.clientWidth ) );
			};
			gsap.to( spoor, {
				x: function () {
					return -afstand();
				},
				ease: 'none',
				scrollTrigger: {
					trigger: sec,
					start: function () {
						return sec.offsetHeight > window.innerHeight - 80 ? 'bottom bottom' : 'center center';
					},
					end: function () {
						return '+=' + afstand();
					},
					pin: true,
					pinSpacing: true,
					scrub: .6,
					anticipatePin: 1,
					invalidateOnRefresh: true
				}
			} );
		} );

		var herbereken = function () {
			clearTimeout( herbereken.t );
			herbereken.t = setTimeout( function () {
				ST.refresh();
			}, 150 );
		};
		alle( 'img' ).forEach( function ( img ) {
			if ( ! img.complete ) {
				img.addEventListener( 'load', herbereken, { once: true } );
			}
		} );
		if ( document.fonts && document.fonts.ready ) {
			document.fonts.ready.then( herbereken );
		}
		ST.sort();
		ST.refresh();
	}

	/* Geen beweging: de hero-intro meteen tonen. */
	if ( ! ( gsap && ST && beweging ) ) {
		html.classList.remove( 'intro-wacht' );
	}
	if ( gsap && ST && beweging ) {
		if ( inst.vloeiend && window.Lenis ) {
			lenis = new window.Lenis( { lerp: .12 } );
			lenis.on( 'scroll', ST.update );
			gsap.ticker.add( function ( t ) {
				lenis.raf( t * 1000 );
			} );
			gsap.ticker.lagSmoothing( 0 );
		}
		beweeg();
	}

	/* ------------------------------------------------------------ Cursor */

	( function () {
		var modus = inst.cursor;
		if ( ! beweging || ! modus || modus === 'uit' || ! window.matchMedia( '(pointer: fine)' ).matches ) {
			return;
		}
		var ring = document.querySelector( '[data-cursor-ring]' );
		var label = document.querySelector( '[data-cursor-label]' );
		var stip = document.querySelector( '[data-cursor-stip]' );
		var ster = document.querySelector( '[data-cursor-ster]' );
		var vorm = document.querySelector( '[data-cursor-ster-vorm]' );
		var sterLabel = document.querySelector( '[data-cursor-ster-label]' );
		if ( ! ring || ! stip || ! ster || ! vorm ) {
			return;
		}
		var isSter = modus === 'ster';
		var x = -100, y = -100, rx = -100, ry = -100;
		var zichtbaar = false, verborgen = false, heeftLabel = false;
		var hoek = 0, draai = .6, schaal = 1, klik = 1, klikDoel = 1;

		function toon() {
			var o = zichtbaar && ! verborgen ? '1' : '0';
			if ( isSter ) {
				ster.style.opacity = o;
			} else {
				ring.style.opacity = o;
				stip.style.opacity = heeftLabel ? '0' : o;
			}
		}
		function ringMaat( px, bg, rand, tekst ) {
			ring.style.width = px + 'px';
			ring.style.height = px + 'px';
			ring.style.margin = ( -px / 2 ) + 'px 0 0 ' + ( -px / 2 ) + 'px';
			ring.style.background = bg;
			ring.style.borderColor = rand;
			heeftLabel = !! tekst;
			if ( label ) {
				label.textContent = tekst || '';
			}
		}
		function sterStand( sc, sp, tekst ) {
			schaal = sc;
			draai = sp;
			vorm.style.scale = String( sc );
			if ( sterLabel ) {
				sterLabel.textContent = tekst || '';
				sterLabel.style.opacity = tekst ? '1' : '0';
				sterLabel.style.transform = tekst ? 'scale(1)' : 'scale(.5)';
			}
		}
		var loopt = false;
		function wek() {
			if ( ! loopt ) {
				loopt = true;
				requestAnimationFrame( loop );
			}
		}
		document.addEventListener( 'mousemove', function ( e ) {
			x = e.clientX;
			y = e.clientY;
			if ( ! zichtbaar ) {
				zichtbaar = true;
				rx = x;
				ry = y;
			}
			toon();
			wek();
		}, { passive: true } );
		document.addEventListener( 'mouseover', function ( e ) {
			var el = e.target.closest ? e.target.closest( 'input,select,textarea,[data-cursor],a,button' ) : null;
			verborgen = !! ( el && /^(INPUT|SELECT|TEXTAREA)$/.test( el.tagName ) && ! /^(radio|checkbox|submit|button|range)$/.test( el.type ) );
			if ( ! verborgen ) {
				if ( isSter ) {
					if ( ! el ) {
						sterStand( 1, .6, '' );
					} else if ( el.hasAttribute( 'data-cursor' ) ) {
						sterStand( 1.5, 3, el.getAttribute( 'data-cursor' ) );
					} else {
						sterStand( 1.6, 4, '' );
					}
				} else {
					var donker = !! ( e.target.closest && e.target.closest( '[data-donker], .menulaag' ) ) && ! ( e.target.closest( '.menulaag-kaart, .pagineervlak' ) );
					stip.style.background = donker ? '#faf5ee' : '#38065e';
					if ( ! el ) {
						ringMaat( 32, 'transparent', donker ? 'rgba(250,245,238,.7)' : 'rgba(56,6,94,.45)', '' );
					} else if ( el.hasAttribute( 'data-cursor' ) ) {
						ringMaat( 84, '#ffaf00', '#ffaf00', el.getAttribute( 'data-cursor' ) );
					} else {
						ringMaat( 52, 'rgba(255,175,0,.16)', 'rgba(255,175,0,.85)', '' );
					}
				}
			}
			toon();
		}, { passive: true } );
		document.addEventListener( 'mouseout', function ( e ) {
			if ( ! e.relatedTarget ) {
				zichtbaar = false;
				toon();
			}
		}, { passive: true } );
		document.addEventListener( 'mousedown', function () {
			if ( isSter ) {
				vorm.style.scale = String( schaal * .75 );
			} else {
				klikDoel = .7;
			}
			wek();
		} );
		document.addEventListener( 'mouseup', function () {
			if ( isSter ) {
				vorm.style.scale = String( schaal );
			} else {
				klikDoel = 1;
			}
			wek();
		} );
		if ( isSter ) {
			sterStand( 1, .6, '' );
		} else {
			ringMaat( 32, 'transparent', 'rgba(56,6,94,.45)', '' );
		}
		/* De loop stopt zodra de cursor stilstaat en is uitgelopen, en start weer bij de volgende muisbeweging.
		   De ster draait door zolang hij zichtbaar is, want die draait ook in rust. */
		function loop() {
			if ( isSter ) {
				rx += ( x - rx ) * .32;
				ry += ( y - ry ) * .32;
				hoek = ( hoek + draai ) % 360;
				ster.style.transform = 'translate(' + rx + 'px,' + ry + 'px)';
				vorm.style.rotate = hoek + 'deg';
			} else {
				rx += ( x - rx ) * .18;
				ry += ( y - ry ) * .18;
				stip.style.transform = 'translate(' + x + 'px,' + y + 'px)';
				klik += ( klikDoel - klik ) * .3;
				ring.style.transform = 'translate(' + rx + 'px,' + ry + 'px) scale(' + klik.toFixed( 3 ) + ')';
			}
			var rust = Math.abs( x - rx ) < .1 && Math.abs( y - ry ) < .1 && Math.abs( klikDoel - klik ) < .001;
			if ( ( isSter && zichtbaar && ! verborgen && ! document.hidden ) || ! rust ) {
				requestAnimationFrame( loop );
			} else {
				loopt = false;
			}
		}
	}() );
	/* ------------------------------------------------------------ Klassieke hero: foto's vloeien in elkaar over */

	alle( '[data-wissel]' ).forEach( function ( vak ) {
		var fotos = alle( 'img', vak );
		if ( fotos.length < 2 || rustig ) {
			return;
		}
		var nu = 0;
		var duur = Math.max( 3000, inst.heroInterval || 6000 );
		setInterval( function () {
			if ( document.hidden ) {
				return;
			}
			var huidige = fotos[ nu ];
			var volgende = fotos[ ( nu + 1 ) % fotos.length ];
			/* Pas wisselen als de volgende foto geladen is, anders vloeit hij naar een leeg vlak. */
			if ( ! volgende.complete || ! volgende.naturalWidth ) {
				volgende.loading = 'eager';
				return;
			}
			huidige.classList.remove( 'is-actief' );
			volgende.classList.add( 'is-actief' );
			nu = ( nu + 1 ) % fotos.length;
		}, duur );
	} );

	/* ------------------------------------------------------------ Confetti in de hero Fotorol */

	/* Klik op een fotokaart: een glinsterende confettiregen in de merkkleuren vanaf het klikpunt. */
	( function () {
		var kaarten = alle( '[data-waaier] [data-waaierkaart]' );
		if ( ! kaarten.length || rustig ) {
			return;
		}
		var doek = null, ctx = null, deeltjes = [], loopt = false, dpr = 1;
		var stijl = getComputedStyle( html );
		/* Geen geel: dat valt weg tegen de gele hero. Paars en roze dubbel voor meer kleur. */
		var kleuren = [ '--kleur-paars', '--kleur-paars', '--kleur-roze', '--kleur-roze', '--kleur-creme' ].map( function ( v ) {
			return stijl.getPropertyValue( v ).trim();
		} ).filter( Boolean ).concat( [ '#ffffff' ] );

		function maakDoek() {
			doek = document.createElement( 'canvas' );
			doek.className = 'confetti-doek';
			doek.setAttribute( 'aria-hidden', 'true' );
			document.body.appendChild( doek );
			ctx = doek.getContext( '2d' );
			meet();
			window.addEventListener( 'resize', meet, { passive: true } );
		}
		function meet() {
			dpr = Math.min( 2, window.devicePixelRatio || 1 );
			doek.width = window.innerWidth * dpr;
			doek.height = window.innerHeight * dpr;
		}

		function strooi( x, y ) {
			for ( var i = 0; i < 170; i++ ) {
				var hoek = -Math.PI / 2 + ( Math.random() - .5 ) * Math.PI * .9;
				var kracht = 11 + Math.random() * 15;
				deeltjes.push( {
					x: x, y: y,
					vx: Math.cos( hoek ) * kracht,
					vy: Math.sin( hoek ) * kracht,
					maat: 8 + Math.random() * 9,
					kleur: kleuren[ ( Math.random() * kleuren.length ) | 0 ],
					vorm: Math.random() < .18 ? 'ster' : ( Math.random() < .55 ? 'strook' : 'rond' ),
					draai: Math.random() * Math.PI * 2,
					draaiSnelheid: ( Math.random() - .5 ) * .35,
					fase: Math.random() * Math.PI * 2,
					faseSnelheid: .12 + Math.random() * .22,
					leven: 0,
					duur: 170 + Math.random() * 90
				} );
			}
			if ( ! loopt ) {
				loopt = true;
				requestAnimationFrame( teken );
			}
		}

		function ster( r ) {
			ctx.beginPath();
			for ( var i = 0; i < 8; i++ ) {
				var straal = i % 2 ? r * .38 : r;
				var a = i * Math.PI / 4;
				ctx.lineTo( Math.cos( a ) * straal, Math.sin( a ) * straal );
			}
			ctx.closePath();
			ctx.fill();
		}

		function teken() {
			ctx.setTransform( 1, 0, 0, 1, 0, 0 );
			ctx.clearRect( 0, 0, doek.width, doek.height );
			ctx.scale( dpr, dpr );
			deeltjes = deeltjes.filter( function ( d ) {
				return d.leven < d.duur && d.y < window.innerHeight + 40;
			} );
			deeltjes.forEach( function ( d ) {
				d.leven++;
				d.vx *= .975;
				d.vy = d.vy * .975 + .26;
				d.x += d.vx + Math.sin( d.fase ) * .6;
				d.y += d.vy;
				d.draai += d.draaiSnelheid;
				d.fase += d.faseSnelheid;
				/* Glinsteren: het deeltje kantelt en licht op als het naar je toe draait. */
				var kant = Math.cos( d.fase );
				var uit = Math.min( 1, ( d.duur - d.leven ) / 30 );
				ctx.save();
				ctx.translate( d.x, d.y );
				ctx.rotate( d.draai );
				ctx.globalAlpha = uit * ( .55 + .45 * Math.abs( kant ) );
				ctx.fillStyle = Math.abs( kant ) > .92 ? '#ffffff' : d.kleur;
				if ( 'ster' === d.vorm ) {
					ctx.scale( .6 + .4 * Math.abs( kant ), .6 + .4 * Math.abs( kant ) );
					ster( d.maat * .9 );
				} else if ( 'strook' === d.vorm ) {
					ctx.scale( 1, kant );
					ctx.fillRect( -d.maat / 2, -d.maat / 4, d.maat, d.maat / 2 );
				} else {
					ctx.scale( kant, 1 );
					ctx.beginPath();
					ctx.arc( 0, 0, d.maat / 2.4, 0, Math.PI * 2 );
					ctx.fill();
				}
				ctx.restore();
			} );
			if ( deeltjes.length ) {
				requestAnimationFrame( teken );
			} else {
				loopt = false;
				ctx.clearRect( 0, 0, doek.width, doek.height );
			}
		}

		kaarten.forEach( function ( kaart ) {
			kaart.addEventListener( 'click', function ( e ) {
				if ( ! doek ) {
					maakDoek();
				}
				strooi( e.clientX, e.clientY );
				if ( gsap ) {
					gsap.fromTo( kaart, { scale: .93 }, { scale: 1, duration: .6, ease: 'back.out(3)', overwrite: 'auto' } );
				}
			} );
		} );

		/* Bedankpagina: bij het laden twee keer confetti uit de waaier, links en rechts. */
		if ( document.body.classList.contains( 'is-bedankt' ) ) {
			var schiet = function ( deel ) {
				var waaier = document.querySelector( '[data-waaier]' );
				if ( ! waaier ) {
					return;
				}
				var vak = waaier.getBoundingClientRect();
				if ( vak.bottom < 0 || vak.top > window.innerHeight ) {
					return;
				}
				if ( ! doek ) {
					maakDoek();
				}
				strooi( vak.left + vak.width * deel, vak.top + vak.height * .45 );
			};
			var start = function () {
				setTimeout( function () { schiet( .3 ); }, 500 );
				setTimeout( function () { schiet( .7 ); }, 1300 );
			};
			if ( 'complete' === document.readyState ) {
				start();
			} else {
				window.addEventListener( 'load', start, { once: true } );
			}
		}
	}() );
	/* ------------------------------------------------------------ Checklist: afvinken, bewaard op het eigen apparaat */

	alle( '[data-checklist]' ).forEach( function ( lijst ) {
		var sleutel = 'lgb-' + lijst.getAttribute( 'data-checklist' );
		var vinken = alle( '[data-checklist-vink]', lijst );
		var sectie = lijst.closest( 'section' );
		var teller = sectie ? sectie.querySelector( '[data-checklist-gedaan]' ) : null;
		var bewaard = [];
		try {
			bewaard = JSON.parse( window.localStorage.getItem( sleutel ) || '[]' ) || [];
		} catch ( e ) {
			bewaard = [];
		}
		function tel() {
			var gedaan = vinken.filter( function ( v ) {
				return v.checked;
			} ).length;
			if ( teller ) {
				teller.textContent = gedaan;
			}
			if ( sectie ) {
				sectie.classList.toggle( 'is-klaar', gedaan === vinken.length );
			}
		}
		vinken.forEach( function ( vink, i ) {
			vink.checked = bewaard.indexOf( i ) > -1;
			vink.addEventListener( 'change', function () {
				var lijstje = [];
				vinken.forEach( function ( v, j ) {
					if ( v.checked ) {
						lijstje.push( j );
					}
				} );
				try {
					window.localStorage.setItem( sleutel, JSON.stringify( lijstje ) );
				} catch ( e ) {}
				tel();
			} );
		} );
		tel();
	} );

	/* ------------------------------------------------------------ Onderbalk op mobiel: in beeld na de hero, weg bij de offerte en de voet */

	( function () {
		var balk = document.querySelector( '[data-onderbalk]' );
		if ( ! balk || ! ( 'IntersectionObserver' in window ) ) {
			return;
		}
		var hero = document.querySelector( 'section.sectie-hero, section.sectie-gel-hero, header.sectie-artikelkop' );
		var doelen = alle( 'section.sectie-offerte, footer.voet' );
		var voorbij = ! hero;
		var inBeeld = 0;
		function zet() {
			balk.classList.toggle( 'is-zichtbaar', voorbij && 0 === inBeeld );
		}
		if ( hero ) {
			new IntersectionObserver( function ( items ) {
				voorbij = ! items[ 0 ].isIntersecting;
				zet();
			} ).observe( hero );
		}
		var zichtbaar = new Set();
		var io = new IntersectionObserver( function ( items ) {
			items.forEach( function ( item ) {
				if ( item.isIntersecting ) {
					zichtbaar.add( item.target );
				} else {
					zichtbaar.delete( item.target );
				}
			} );
			inBeeld = zichtbaar.size;
			zet();
		} );
		doelen.forEach( function ( d ) {
			io.observe( d );
		} );
		zet();
	}() );

	/* ------------------------------------------------------------ Naar boven */

	( function () {
		var knop = document.querySelector( '[data-naar-boven]' );
		if ( ! knop ) {
			return;
		}
		var zichtbaar = false;
		function zet() {
			var nu = window.scrollY > window.innerHeight * 1.2;
			if ( nu !== zichtbaar ) {
				zichtbaar = nu;
				knop.classList.toggle( 'is-zichtbaar', nu );
			}
		}
		window.addEventListener( 'scroll', zet, { passive: true } );
		zet();
		knop.addEventListener( 'click', function ( e ) {
			e.preventDefault();
			if ( lenis ) {
				lenis.scrollTo( 0 );
			} else {
				window.scrollTo( { top: 0, behavior: rustig ? 'auto' : 'smooth' } );
			}
			knop.blur();
		} );
	}() );
}() );
