(() => {
	'use strict';

	const toggle = document.querySelector('[data-js="mobile-menu-toggle"]');
	const menu = document.querySelector('[data-js="mobile-menu"]');
	if (!toggle || !menu) return;
	const desktop = window.matchMedia('(min-width: 64rem)');

	// Submenus: a button after each parent link opens its submenu (touch, keyboard,
	// screen readers). Without JS, submenus open on hover/focus (desktop) or are
	// always shown (mobile).
	const list = menu.querySelector('.menu--primary');
	const label = menu.dataset.submenuLabel || '%s';
	const items = [...menu.querySelectorAll('.menu-item-has-children')];

	const buttonOf = (item) => item.querySelector(':scope > .menu__toggle');
	const setOpen = (item, open) => {
		item.classList.toggle('is-open', open);
		buttonOf(item)?.setAttribute('aria-expanded', String(open));
		if (!open) item.querySelectorAll('.is-open').forEach((child) => setOpen(child, false));
	};
	const closeSubmenus = (except = null) => {
		items.forEach((item) => {
			if (item.classList.contains('is-open') && !item.contains(except)) setOpen(item, false);
		});
	};

	items.forEach((item, index) => {
		const link = item.querySelector(':scope > a');
		const submenu = item.querySelector(':scope > .sub-menu');
		if (!link || !submenu) return;
		submenu.id ||= `primary-submenu-${index + 1}`;

		const button = document.createElement('button');
		button.type = 'button';
		button.className = 'menu__toggle';
		button.setAttribute('aria-expanded', 'false');
		button.setAttribute('aria-controls', submenu.id);
		button.setAttribute('aria-label', label.replace('%s', link.textContent.trim()));
		link.after(button);

		button.addEventListener('click', () => {
			const open = !item.classList.contains('is-open');
			// One open branch at a time: close the others, keep this item's ancestors.
			if (open) closeSubmenus(item);
			setOpen(item, open);
		});
	});
	if (items.length) list?.classList.add('has-submenu-toggles');

	// Mobile menu.
	const close = (restoreFocus = false) => {
		toggle.setAttribute('aria-expanded', 'false');
		menu.hidden = !desktop.matches;
		closeSubmenus();
		if (restoreFocus) toggle.focus();
	};
	const sync = () => {
		const focusInMenu = menu.contains(document.activeElement);
		toggle.hidden = desktop.matches;
		close(!desktop.matches && focusInMenu);
		// A focused toggle becomes hidden at desktop width.
		if (desktop.matches && document.activeElement === toggle) menu.querySelector('a')?.focus();
	};
	toggle.addEventListener('click', (event) => {
		const open = toggle.getAttribute('aria-expanded') !== 'true';
		toggle.setAttribute('aria-expanded', String(open));
		menu.hidden = !open;
		// The menu is before the button in the page: from the keyboard (detail 0) go to its first link.
		if (open && event.detail === 0) menu.querySelector('a')?.focus();
	});

	document.addEventListener('keydown', (event) => {
		if (event.key !== 'Escape') return;
		// Innermost open submenu first, then the mobile menu.
		const openItem = document.activeElement?.closest('.menu-item-has-children.is-open')
			|| items.filter((item) => item.classList.contains('is-open')).pop();
		if (openItem) {
			setOpen(openItem, false);
			buttonOf(openItem)?.focus();
		} else if (toggle.getAttribute('aria-expanded') === 'true') {
			close(true);
		}
	});
	document.addEventListener('click', (event) => {
		if (!menu.contains(event.target)) closeSubmenus();
		if (!desktop.matches && !menu.contains(event.target) && !toggle.contains(event.target)) {
			close(menu.contains(document.activeElement));
		}
	});
	// Desktop: tabbing out of an open submenu closes it.
	menu.addEventListener('focusout', (event) => {
		if (desktop.matches && !menu.contains(event.relatedTarget)) closeSubmenus();
	});
	desktop.addEventListener('change', sync);
	sync();
})();
