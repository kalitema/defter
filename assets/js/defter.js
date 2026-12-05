/**
 * Defter: menu, search panel, light/dark switch, reading line. No dependencies.
 */
(function () {
	'use strict';
	var root = document.documentElement;
	var text = window.defterText || {};

	function toggle(button, target, openLabel, closeLabel) {
		if (!button || !target) {
			return;
		}
		button.addEventListener('click', function () {
			var open = button.getAttribute('aria-expanded') !== 'true';
			button.setAttribute('aria-expanded', String(open));
			if (openLabel) {
				button.setAttribute('aria-label', open ? closeLabel : openLabel);
			}
			if (target.hasAttribute('hidden') || target.id === 'defter-search') {
				target.hidden = !open;
			} else {
				target.classList.toggle('is-open', open);
			}
			if (open) {
				var field = target.querySelector('input[type="search"]');
				if (field) {
					field.focus();
				}
			}
		});
	}

	toggle(document.querySelector('.menu-toggle'), document.getElementById('site-navigation'), text.menuOpen, text.menuClose);
	toggle(document.querySelector('.search-toggle'), document.getElementById('defter-search'));

	document.addEventListener('keydown', function (e) {
		if (e.key !== 'Escape') {
			return;
		}
		var search = document.getElementById('defter-search');
		var button = document.querySelector('.search-toggle');
		if (search && !search.hidden) {
			search.hidden = true;
			button.setAttribute('aria-expanded', 'false');
			button.focus();
		}
	});

	var scheme = document.querySelector('.scheme-toggle');
	function labelScheme() {
		if (scheme) {
			scheme.setAttribute('aria-label', root.getAttribute('data-scheme') === 'dark' ? text.toLight : text.toDark);
		}
	}
	labelScheme();
	if (scheme) {
		scheme.addEventListener('click', function () {
			var next = root.getAttribute('data-scheme') === 'dark' ? 'light' : 'dark';
			root.setAttribute('data-scheme', next);
			try {
				localStorage.setItem('defter-scheme', next);
			} catch (e) {}
			labelScheme();
		});
	}

	// Reading line: share of the post text that has scrolled past the bottom of the screen.
	var content = document.querySelector('.single-post .entry-content');
	if (content && (document.querySelector('.defter-progress') || window.matchMedia('(min-width: 900px)').matches)) {
		var ticking = false;
		var update = function () {
			var box = content.getBoundingClientRect();
			var read = (window.innerHeight - box.top) / box.height;
			root.style.setProperty('--defter-read', Math.min(1, Math.max(0, read)).toFixed(3));
			ticking = false;
		};
		window.addEventListener('scroll', function () {
			if (!ticking) {
				ticking = true;
				window.requestAnimationFrame(update);
			}
		}, { passive: true });
		window.addEventListener('resize', update);
		update();
	}
})();
