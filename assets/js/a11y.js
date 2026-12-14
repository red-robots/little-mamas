/**
 * Accessibility behaviour for the header and links.
 *
 * Loaded after custom.js (see inc/scripts.php). Plain ES5 + jQuery, no build step.
 *
 * 1. Desktop sub-menus use the disclosure pattern: a toggle button with
 *    aria-expanded next to each parent link. Closed sub-menus are hidden from
 *    screen readers and the tab order by CSS (assets/css/a11y.css).
 *    The mobile MENU button keeps aria-expanded in sync and handles focus.
 * 2. Links that open a new tab get "(opens in a new tab)" for screen readers
 *    (templates add it server-side where they can; this covers editor content
 *    and links that WP External Links opens in a new tab).
 * 3. Order is a disclosure button for its option list; Reservations opens a
 *    modal dialog (footer.php) with the OpenTable widget.
 */
(function ($) {
	'use strict';

	var NEW_TAB_TEXT = ' (opens in a new tab)';
	var DESKTOP_MQ = '(min-width: 820px)'; // matches the theme's nav breakpoint

	function isEsc(e) { return e.key === 'Escape' || e.key === 'Esc' || e.which === 27; }
	function isTab(e) { return e.key === 'Tab' || e.which === 9; }
	function focusNoScroll(el) {
		if (!el) { return; }
		try { el.focus({ preventScroll: true }); } catch (err) { el.focus(); }
	}

	// Visible link text without any screen-reader-only notes we added.
	function linkLabel($a) {
		var $clone = $a.clone();
		$clone.find('.new-tab-note').remove();
		return $.trim($clone.text()) || $.trim($a.attr('aria-label') || '');
	}

	/* ------------------------------------------------------------------
	 * 2. New-tab notice
	 * ------------------------------------------------------------------ */
	function markNewTabLinks(root) {
		$(root || document).find('a[target="_blank"]').each(function () {
			var $a = $(this);
			var aria = $a.attr('aria-label');
			if ($a.find('.new-tab-note').length || /new (tab|window)/i.test(aria || '') ||
				/new (tab|window)/i.test($a.text())) { return; }
			if (aria) {
				// aria-label overrides content, so the note has to go in the label.
				$a.attr('aria-label', aria + NEW_TAB_TEXT);
			} else {
				$a.append('<span class="sr new-tab-note">' + NEW_TAB_TEXT + '</span>');
			}
			var rel = $a.attr('rel') || '';
			if (!/\bnoopener\b/.test(rel)) { $a.attr('rel', $.trim(rel + ' noopener')); }
		});
	}

	/* ------------------------------------------------------------------
	 * 1a. Desktop sub-menus (disclosure buttons)
	 * ------------------------------------------------------------------ */
	function initSubmenus() {
		var $items = $('#primary-menu > li.menu-item-has-children');

		function close($li, returnFocus) {
			$li.removeClass('submenu-open');
			var $btn = $li.children('.submenu-toggle').attr('aria-expanded', 'false');
			if (returnFocus) { $btn.trigger('focus'); }
		}

		$items.each(function (i) {
			var $li = $(this);
			var $link = $li.children('a').first();
			var $sub = $li.children('ul.sub-menu').first();
			if (!$sub.length || $li.children('.submenu-toggle').length) { return; }

			var id = $sub.attr('id') || ('primary-submenu-' + (i + 1));
			$sub.attr('id', id);

			var $btn = $('<button type="button" class="submenu-toggle" aria-expanded="false"></button>')
				.attr('aria-controls', id)
				.append($('<span class="sr"></span>').text(linkLabel($link) + ' submenu'));
			$link.after($btn);

			$btn.on('click', function () {
				var open = !$li.hasClass('submenu-open');
				$items.not($li).each(function () { close($(this), false); });
				$li.toggleClass('submenu-open', open);
				$btn.attr('aria-expanded', open ? 'true' : 'false');
			});

			// Mouse hover also shows the sub-menu (CSS :hover), so the toggle has
			// to say it is expanded whenever the sub-menu is actually showing.
			var syncHover = function () {
				var sub = $li.children('ul')[0];
				var cs = sub && window.getComputedStyle(sub);
				var shown = !!cs && $li.is(':hover') && cs.display !== 'none' && cs.visibility !== 'hidden';
				$btn.attr('aria-expanded', (shown || $li.hasClass('submenu-open')) ? 'true' : 'false');
			};
			$li.on('mouseenter', function () { setTimeout(syncHover, 50); setTimeout(syncHover, 400); });
			$li.on('mouseleave', function () { setTimeout(syncHover, 0); });

			// Esc closes and returns focus to the toggle.
			$li.on('keydown', function (e) {
				if (isEsc(e) && $li.hasClass('submenu-open')) {
					e.preventDefault();
					close($li, true);
				}
			});

			// Close when focus leaves the menu item.
			$li.on('focusout', function (e) {
				var next = e.relatedTarget;
				if (next && !$.contains(this, next)) { close($li, false); }
			});
		});

		// Click outside closes any open sub-menu.
		$(document).on('click', function (e) {
			$items.filter('.submenu-open').each(function () {
				if (!$.contains(this, e.target)) { close($(this), false); }
			});
		});
	}

	/* ------------------------------------------------------------------
	 * 1b. Mobile MENU button
	 * custom.js toggles .open on the button and slideToggles the nav
	 * (display:none when closed, so the closed menu is neither read nor
	 * focusable). This keeps aria-expanded in sync, moves focus into the
	 * menu, keeps Tab inside it while open and closes it on Esc.
	 * ------------------------------------------------------------------ */
	function initMobileMenu() {
		var $toggle = $('#toggleMenu');
		var $nav = $('#site-navigation');
		if (!$toggle.length || !$nav.length) { return; }

		function isOpen() { return $toggle.is(':visible') && $toggle.hasClass('open'); }

		// Delegated like custom.js's handler and bound after it, so it runs second.
		$(document).on('click', '#toggleMenu', function () {
			var open = $toggle.hasClass('open');
			$toggle.attr('aria-expanded', open ? 'true' : 'false');
			if (open) {
				setTimeout(function () { focusNoScroll($nav.find('a')[0]); }, 30);
			}
		});

		$(document).on('keydown', function (e) {
			if (!isOpen()) { return; }
			if (isEsc(e)) {
				e.preventDefault();
				$toggle.trigger('click');
				$toggle.trigger('focus');
				return;
			}
			if (isTab(e)) {
				var $links = $nav.find('a:visible');
				var first = $toggle[0];
				var last = $links.last()[0];
				var active = document.activeElement;
				if (e.shiftKey && active === first) {
					e.preventDefault(); focusNoScroll(last);
				} else if (!e.shiftKey && active === last) {
					e.preventDefault(); focusNoScroll(first);
				} else if (active !== first && !$.contains($nav[0], active)) {
					e.preventDefault(); focusNoScroll(first);
				}
			}
		});
	}

	/* ------------------------------------------------------------------
	 * 3a. Order (disclosure)
	 * ------------------------------------------------------------------ */
	function initOrder() {
		var $btn = $('#orderOption');
		var $panel = $('#' + $btn.attr('aria-controls'));
		if (!$btn.length || !$panel.length) { return; }

		function isOpen() { return $btn.attr('aria-expanded') === 'true'; }
		function open() {
			$btn.attr('aria-expanded', 'true');
			$panel.stop(true, true).slideDown(300);
		}
		function close(returnFocus) {
			if (!isOpen()) { return; }
			$btn.attr('aria-expanded', 'false');
			$panel.stop(true, true).slideUp(300);
			if (returnFocus) { $btn.trigger('focus'); }
		}

		$btn.on('click', function (e) {
			e.preventDefault();
			if (isOpen()) { close(false); } else { open(); }
		});
		$panel.on('click', '#close-order', function (e) {
			e.preventDefault();
			close(true);
		});
		$btn.add($panel).on('keydown', function (e) {
			if (isEsc(e) && isOpen()) {
				e.preventDefault();
				close(true);
			}
		});
		// Close when keyboard focus moves somewhere other than the button or its list.
		$btn.add($panel).on('focusout', function (e) {
			var next = e.relatedTarget;
			if (next && next !== $btn[0] && !$.contains($panel[0], next)) { close(false); }
		});
	}

	/* ------------------------------------------------------------------
	 * 3b. Reservations (modal dialog)
	 * The OpenTable widget is a cross-origin iframe, so keys pressed inside
	 * it never reach this page. The two .focus-guard elements catch Tab
	 * leaving either end of the dialog (including out of the iframe) and
	 * send focus back in; #page is made inert while the dialog is open.
	 * ------------------------------------------------------------------ */
	function initReservations() {
		var $btn = $('#reservationsBtn');
		var $dlg = $('#' + $btn.attr('aria-controls'));
		if (!$btn.length) { return; }
		if (!$dlg.length) { return; }

		var $close = $dlg.find('.popupClose');
		var $page = $('#page');
		var trigger = null;

		function isOpen() { return $dlg.is(':visible'); }

		function focusables() {
			return $dlg.find('a[href], button, iframe, input, select, textarea, [tabindex]')
				.not('.focus-guard, [tabindex="-1"], [disabled]').filter(':visible');
		}

		function open(from) {
			trigger = from || $btn[0];
			$dlg.show().addClass('fadeIn');
			$page.attr('inert', '').attr('aria-hidden', 'true');
			focusNoScroll($close[0]);
		}

		function close() {
			if (!isOpen()) { return; }
			$dlg.hide().removeClass('fadeIn');
			$page.removeAttr('inert').removeAttr('aria-hidden');
			focusNoScroll(trigger || $btn[0]);
		}

		$btn.on('click', function (e) {
			e.preventDefault();
			open(this);
		});
		$close.on('click', function (e) {
			e.preventDefault();
			close();
		});

		// Tab past either end wraps around inside the dialog.
		$dlg.find('.focus-guard').first().on('focus', function () {
			focusNoScroll(focusables().last()[0] || $close[0]);
		});
		$dlg.find('.focus-guard').last().on('focus', function () {
			focusNoScroll(focusables().first()[0] || $close[0]);
		});

		$(document).on('keydown', function (e) {
			if (isOpen() && isEsc(e)) {
				e.preventDefault();
				close();
			}
		});

		// Anything that still manages to focus outside the dialog comes back in.
		$(document).on('focusin', function (e) {
			if (isOpen() && !$.contains($dlg[0], e.target) && e.target !== $dlg[0]) {
				focusNoScroll($close[0]);
			}
		});
	}

	/* ------------------------------------------------------------------
	 * Marqii menu embed: its section titles are <h3> straight after the
	 * page <h1>. Shift its headings up one level for screen readers
	 * (aria-level only, so nothing changes visually). The embed renders
	 * and re-renders itself, so watch for new headings.
	 * ------------------------------------------------------------------ */
	function fixMarqiiHeadings() {
		if (!window.MutationObserver) { return; }
		function apply() {
			var hs = document.querySelectorAll('.marqii-menus h3:not([aria-level]), .marqii-menus h4:not([aria-level]), .marqii-menus h5:not([aria-level])');
			for (var i = 0; i < hs.length; i++) {
				hs[i].setAttribute('aria-level', String(parseInt(hs[i].tagName.charAt(1), 10) - 1));
			}
		}
		var pending = false;
		var obs = new MutationObserver(function () {
			if (pending) { return; }
			pending = true;
			setTimeout(function () { pending = false; apply(); }, 50);
		});
		obs.observe(document.body, { childList: true, subtree: true });
		apply();
	}

	$(function () {
		fixMarqiiHeadings();
		markNewTabLinks(document);
		initSubmenus();
		initMobileMenu();
		initOrder();
		initReservations();
		// WP External Links and late embeds can add target="_blank" after load.
		$(window).on('load', function () { markNewTabLinks(document); });
	});

	// Expose for content injected later.
	window.littleMamasMarkNewTabLinks = markNewTabLinks;
})(jQuery);
