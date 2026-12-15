// Mobile menu toggle, plus Escape to close the menu or an open dropdown.
const toggle = document.querySelector('.site-header__toggle');
const nav = document.querySelector('.site-nav');

if (toggle && nav) {
	const setOpen = (open) => {
		toggle.setAttribute('aria-expanded', String(open));
		nav.classList.toggle('is-open', open);
	};

	toggle.addEventListener('click', () => {
		setOpen(toggle.getAttribute('aria-expanded') !== 'true');
	});

	document.addEventListener('keydown', (event) => {
		if (event.key !== 'Escape') return;

		if (toggle.getAttribute('aria-expanded') === 'true') {
			setOpen(false);
			toggle.focus();
		} else if (nav.contains(document.activeElement)) {
			document.activeElement.blur();
		}
	});
}
