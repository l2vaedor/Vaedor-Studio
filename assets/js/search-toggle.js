/**
 * Header search: the button opens the panel under the header.
 * Closes with the button, Escape or a click outside.
 */
(() => {
	'use strict';

	const toggle = document.querySelector('[data-js="search-toggle"]');
	const panel = toggle && document.getElementById(toggle.getAttribute('aria-controls'));
	if (!panel) return;

	const input = panel.querySelector('input[type="search"]');
	const isOpen = () => toggle.getAttribute('aria-expanded') === 'true';

	const setOpen = (open, restoreFocus = false) => {
		toggle.setAttribute('aria-expanded', String(open));
		toggle.setAttribute('aria-label', open ? toggle.dataset.labelClose : toggle.dataset.labelOpen);
		panel.hidden = !open;
		if (open) input?.focus();
		else if (restoreFocus) toggle.focus();
	};

	toggle.addEventListener('click', () => setOpen(!isOpen()));

	document.addEventListener('keydown', (event) => {
		if (event.key !== 'Escape' || !isOpen()) return;
		setOpen(false, panel.contains(document.activeElement) || document.activeElement === toggle);
	});

	document.addEventListener('click', (event) => {
		if (isOpen() && !panel.contains(event.target) && !toggle.contains(event.target)) setOpen(false);
	});
})();
