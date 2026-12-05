/**
 * Defter: menu, search panel, light/dark switch, reading line. No dependencies.
 */
(function () {
	'use strict';
	var root = document.documentElement;
	var text = window.defterText || {};

	var menuButton = document.querySelector('.menu-toggle');
	var menu = document.getElementById('site-navigation');
	var searchButton = document.querySelector('.search-toggle');
	var search = document.getElementById('defter-search');

	function isOpen(target) {
		if (!target) {
			return false;
		}
		return target.id === 'defter-search' ? !target.hidden : target.classList.contains('is-open');
	}

	function setOpen(button, target, open, openLabel, closeLabel) {
		if (!button || !target) {
			return;
		}
		button.setAttribute('aria-expanded', String(open));
		if (openLabel) {
			button.setAttribute('aria-label', open ? closeLabel : openLabel);
		}
		if (target.id === 'defter-search') {
			target.hidden = !open;
		} else {
			target.classList.toggle('is-open', open);
		}
	}

	function setMenu(open) {
		setOpen(menuButton, menu, open, text.menuOpen, text.menuClose);
	}

	function setSearch(open) {
		setOpen(searchButton, search, open);
	}

	if (menuButton && menu) {
		menuButton.addEventListener('click', function () {
			var open = !isOpen(menu);
			if (open) {
				setSearch(false);
			}
			setMenu(open);
			// Focus the first menu link, not the search field: on phones that would pop up the keyboard.
			if (open) {
				var link = menu.querySelector('.menu a, ul a');
				if (link) {
					link.focus();
				}
			}
		});
	}

	if (searchButton && search) {
		searchButton.addEventListener('click', function () {
			var open = !isOpen(search);
			if (open) {
				setMenu(false);
			}
			setSearch(open);
			if (open) {
				var field = search.querySelector('input[type="search"]');
				if (field) {
					field.focus();
				}
			}
		});
	}

	document.addEventListener('keydown', function (e) {
		if (e.key !== 'Escape') {
			return;
		}
		if (isOpen(search)) {
			setSearch(false);
			searchButton.focus();
		} else if (isOpen(menu) && menuButton) {
			setMenu(false);
			menuButton.focus();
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
