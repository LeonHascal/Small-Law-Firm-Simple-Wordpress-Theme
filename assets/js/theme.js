/**
 * JBCLaw Flexible Theme JavaScript
 * - Accessible Light/Dark theme toggle with localStorage persistence
 * - Responsive hamburger navigation menu with Escape & focus handling
 * - Debounced live search (AJAX endpoint with REST API fallback)
 */
(function () {
	'use strict';

	var config = window.jbclawConfig || {};
	var strings = config.strings || {};
	var announcer = document.getElementById('jbclaw-announcer');

	function announce(message) {
		if (!announcer || !message) return;
		announcer.textContent = '';
		window.setTimeout(function () {
			announcer.textContent = message;
		}, 40);
	}

	/* ------------------------------------------------------------------
	 * 1. Light / Dark Theme Toggle
	 * ------------------------------------------------------------------ */
	var toggleBtns = document.querySelectorAll('.js-theme-toggle');

	function getCurrentTheme() {
		return document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
	}

	function syncToggleButtons(theme) {
		var isDark = theme === 'dark';
		toggleBtns.forEach(function (btn) {
			btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
			btn.setAttribute(
				'aria-label',
				isDark ? (strings.switchToLight || 'Switch to light theme') : (strings.switchToDark || 'Switch to dark theme')
			);
		});
	}

	function setTheme(theme, persist) {
		document.documentElement.setAttribute('data-theme', theme);
		syncToggleButtons(theme);
		if (persist) {
			try {
				localStorage.setItem('jbclaw_theme_mode', theme);
			} catch (e) {}
			announce(theme === 'dark' ? (strings.darkModeOn || 'Dark theme enabled') : (strings.lightModeOn || 'Light theme enabled'));
		}
	}

	syncToggleButtons(getCurrentTheme());

	toggleBtns.forEach(function (btn) {
		btn.addEventListener('click', function () {
			var next = getCurrentTheme() === 'dark' ? 'light' : 'dark';
			setTheme(next, true);
		});
	});

	/* ------------------------------------------------------------------
	 * 2. Responsive Mobile Navigation Menu
	 * ------------------------------------------------------------------ */
	var menuToggle = document.querySelector('.js-menu-toggle');
	var mainNav = document.getElementById('site-navigation');

	function closeMenu(returnFocus) {
		if (!menuToggle || !mainNav) return;
		menuToggle.setAttribute('aria-expanded', 'false');
		menuToggle.setAttribute('aria-label', strings.openMenu || 'Open navigation menu');
		mainNav.classList.remove('is-open');
		if (returnFocus) {
			menuToggle.focus();
		}
	}

	if (menuToggle && mainNav) {
		menuToggle.addEventListener('click', function () {
			var expanded = menuToggle.getAttribute('aria-expanded') === 'true';
			menuToggle.setAttribute('aria-expanded', expanded ? 'false' : 'true');
			menuToggle.setAttribute(
				'aria-label',
				expanded ? (strings.openMenu || 'Open navigation menu') : (strings.closeMenu || 'Close navigation menu')
			);
			mainNav.classList.toggle('is-open', !expanded);
		});

		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && mainNav.classList.contains('is-open')) {
				closeMenu(true);
			}
		});
	}

	/* ------------------------------------------------------------------
	 * 3. Header Search Drawer Toggle
	 * ------------------------------------------------------------------ */
	var searchToggle = document.querySelector('.js-search-toggle');
	var searchPanel = document.querySelector('.js-search-panel');
	var searchClose = document.querySelector('.js-search-close');
	var headerSearchInput = document.getElementById('header-search-input');

	function closeSearchPanel(returnFocus) {
		if (!searchPanel || !searchToggle) return;
		searchPanel.hidden = true;
		searchToggle.setAttribute('aria-expanded', 'false');
		if (returnFocus) {
			searchToggle.focus();
		}
	}

	if (searchToggle && searchPanel) {
		searchToggle.addEventListener('click', function () {
			var isHidden = searchPanel.hidden;
			searchPanel.hidden = !isHidden;
			searchToggle.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
			if (isHidden && headerSearchInput) {
				window.setTimeout(function () {
					headerSearchInput.focus();
				}, 50);
			}
		});
	}

	if (searchClose) {
		searchClose.addEventListener('click', function () {
			closeSearchPanel(true);
		});
	}

	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && searchPanel && !searchPanel.hidden) {
			closeSearchPanel(true);
		}
	});

	/* ------------------------------------------------------------------
	 * 4. Debounced Live Search
	 * ------------------------------------------------------------------ */
	function escapeHtml(str) {
		var div = document.createElement('div');
		div.textContent = str == null ? '' : String(str);
		return div.innerHTML;
	}

	function renderResults(container, data, query) {
		if (!data || !data.results || data.results.length === 0) {
			container.innerHTML =
				'<div class="live-search-results__status">' +
				escapeHtml(strings.noResults || 'No matching results found.') +
				'</div>';
			container.hidden = false;
			announce(strings.noResults || 'No matching results found.');
			return;
		}

		var countText = (strings.resultsFound || '%d result(s) found.').replace('%d', String(data.total));
		var html = '<div class="live-search-results__status">' + escapeHtml(countText) + '</div>';
		html += '<ul class="live-search-results__list">';
		data.results.forEach(function (item) {
			html +=
				'<li class="live-search-results__item">' +
				'<a href="' + escapeHtml(item.url) + '">' +
				'<span class="live-search-results__title">' + escapeHtml(item.title) + '</span>' +
				'<span class="live-search-results__meta">' +
				escapeHtml(item.type || '') +
				(item.date ? ' · ' + escapeHtml(item.date) : '') +
				'</span>' +
				(item.excerpt ? '<span class="live-search-results__excerpt">' + escapeHtml(item.excerpt) + '</span>' : '') +
				'</a></li>';
		});
		html += '</ul>';

		if (data.total > data.results.length && data.moreUrl) {
			html +=
				'<a class="live-search-results__more" href="' + escapeHtml(data.moreUrl) + '">' +
				escapeHtml(strings.viewAllResults || 'View all search results') +
				' (' + escapeHtml(query) + ') &rarr;</a>';
		}

		container.innerHTML = html;
		container.hidden = false;
		announce(countText);
	}

	function initLiveSearchInput(input) {
		var controlsId = input.getAttribute('aria-controls');
		var resultsBox = controlsId ? document.getElementById(controlsId) : null;
		if (!resultsBox) return;

		var timer = null;
		var controller = null;

		input.addEventListener('input', function () {
			var q = input.value.trim();
			window.clearTimeout(timer);

			if (q.length < 2) {
				resultsBox.hidden = true;
				resultsBox.innerHTML = '';
				return;
			}

			resultsBox.hidden = false;
			resultsBox.innerHTML =
				'<div class="live-search-results__status">' +
				escapeHtml(strings.searching || 'Searching…') +
				'</div>';

			timer = window.setTimeout(function () {
				if (controller && typeof controller.abort === 'function') {
					controller.abort();
				}
				controller = typeof AbortController === 'function' ? new AbortController() : null;

				var ajaxUrl = config.ajaxUrl
					? config.ajaxUrl +
					  '?action=jbclaw_live_search&nonce=' +
					  encodeURIComponent(config.searchNonce || '') +
					  '&q=' +
					  encodeURIComponent(q)
					: '';

				if (!ajaxUrl) {
					resultsBox.hidden = true;
					return;
				}

				fetch(ajaxUrl, { signal: controller ? controller.signal : undefined })
					.then(function (res) {
						return res.json();
					})
					.then(function (payload) {
						if (payload && payload.success) {
							renderResults(resultsBox, payload.data, q);
						} else {
							renderResults(resultsBox, { results: [], total: 0 }, q);
						}
					})
					.catch(function (err) {
						if (err && err.name === 'AbortError') return;
						// Fallback to WP REST API search endpoint if AJAX fails.
						if (config.restUrl) {
							fetch(config.restUrl + '?search=' + encodeURIComponent(q) + '&per_page=8')
								.then(function (r) {
									return r.json();
								})
								.then(function (items) {
									var mapped = Array.isArray(items)
										? items.map(function (it) {
												return {
													title: it.title || '',
													url: it.url || '#',
													type: it.subtype || it.type || '',
													excerpt: '',
												};
										  })
										: [];
									renderResults(resultsBox, { results: mapped, total: mapped.length }, q);
								})
								.catch(function () {
									resultsBox.hidden = true;
								});
						}
					});
			}, 250);
		});
	}

	document.querySelectorAll('.js-live-search-input').forEach(initLiveSearchInput);
})();
