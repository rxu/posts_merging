/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

(function() {
	'use strict';

	var palette = [
		['ef4444', 'f97316', 'f59e0b', '84cc16', '22c55e', '14b8a6', '06b6d4', '3b82f6', '8b5cf6', 'ec4899'],
		['dc2626', 'ea580c', 'd97706', '65a30d', '16a34a', '0d9488', '0891b2', '2563eb', '7c3aed', 'db2777'],
		['b91c1c', 'c2410c', 'b45309', '4d7c0f', '15803d', '0f766e', '0e7490', '1d4ed8', '6d28d9', 'be185d'],
		['991b1b', '9a3412', '92400e', '3f6212', '166534', '115e59', '155e75', '1e40af', '5b21b6', '9d174d'],
		['ffffff', 'd1d5db', '6b7280', '374151', '111827']
	];

	var form = document.getElementById('config_posts_merging_separator');
	var textarea = document.getElementById('postsmerging_separator_text');
	var modeSelect = form.querySelector('select[name="separator_mode"]');
	var toggle = document.getElementById('postsmerging_color_toggle');
	var popover = document.getElementById('postsmerging_color_popover');
	var container = document.getElementById('postsmerging_color_palette');
	var customInput = document.getElementById('postsmerging_color_custom');
	var control = document.getElementById('postsmerging_color_control');
	var formatButtons = document.getElementById('format-buttons');
	var initialValue = textarea.value;
	var initialMode = modeSelect ? modeSelect.value : 'custom';

	formatButtons.insertBefore(control, formatButtons.querySelector('select[name="addbbcode20"]'));

	function setMode(value) {
		if (modeSelect) {
			modeSelect.value = value;
		}
	}

	if (modeSelect) {
		modeSelect.addEventListener('change', function() {
			initialMode = this.value;
		});
	}

	textarea.addEventListener('input', function() {
		if (textarea.value === initialValue) {
			if (initialMode !== 'custom') {
				setMode(initialMode);
			}
			return;
		}

		setMode('custom');
	});

	function markCustom(event) {
		if (event.target.closest('#postsmerging_color_control')) {
			return;
		}
		setMode('custom');
	}

	formatButtons.addEventListener('click', markCustom);
	formatButtons.addEventListener('change', markCustom);

	function setOpen(open) {
		popover.hidden = !open;
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
	}

	function insertColor(color) {
		bbfontstyle('[color=#' + color + ']', '[/color]');
		textarea.dispatchEvent(new Event('input', { bubbles: true }));
		setOpen(false);
	}

	function createSwatch(color) {
		var swatch = document.createElement('button');

		swatch.type = 'button';
		swatch.className = 'postsmerging-color-swatch';
		swatch.title = '#' + color;
		swatch.setAttribute('aria-label', '#' + color);
		swatch.style.backgroundColor = '#' + color;
		swatch.addEventListener('click', function() {
			insertColor(color);
		});

		return swatch;
	}

	palette.forEach(function(row) {
		var fragment = document.createDocumentFragment();

		row.forEach(function(color) {
			fragment.appendChild(createSwatch(color));
		});

		container.appendChild(fragment);
	});

	customInput.addEventListener('change', function() {
		insertColor(customInput.value.replace('#', '').toLowerCase());
	});

	toggle.addEventListener('click', function() {
		setOpen(popover.hidden);
	});

	document.addEventListener('click', function(event) {
		if (!popover.hidden && event.target !== toggle && !popover.contains(event.target)) {
			setOpen(false);
		}
	});

	document.addEventListener('keydown', function(event) {
		if (event.key === 'Escape' && !popover.hidden) {
			setOpen(false);
			toggle.focus();
		}
	});
})();
