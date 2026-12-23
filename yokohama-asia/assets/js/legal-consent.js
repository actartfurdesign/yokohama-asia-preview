(() => {
	'use strict';

	const STORAGE_KEY = 'ya_legal_consent_v1';
	const LOCK_CLASS = 'ya-consent-locked';

	const readConsent = () => {
		try {
			return window.localStorage.getItem(STORAGE_KEY) === '1';
		} catch (err) {
			return false;
		}
	};

	const writeConsent = () => {
		try {
			window.localStorage.setItem(STORAGE_KEY, '1');
		} catch (err) {
			/* ignore quota / private mode */
		}
	};

	const setInteractionLocked = (locked) => {
		document.documentElement.classList.toggle(LOCK_CLASS, locked);
	};

	/* Mark homepage as interaction-locked early (scroll stays enabled). */
	if (!readConsent()) {
		setInteractionLocked(true);
	}

	const boot = () => {
		const root = document.querySelector('[data-ya-consent]');
		if (!root) {
			setInteractionLocked(false);
			return;
		}

		const dialog = root.querySelector('[data-ya-consent-dialog]');
		const acceptBtn = root.querySelector('[data-ya-consent-accept]');
		const closeEls = root.querySelectorAll('[data-ya-consent-close]');
		const siteRoot = document.querySelector('.site');
		let closing = false;

		const focusableSelector = [
			'a[href]',
			'button:not([disabled])',
			'textarea:not([disabled])',
			'input:not([disabled])',
			'select:not([disabled])',
			'[tabindex]:not([tabindex="-1"])',
		].join(',');

		const getFocusable = () =>
			Array.from(dialog?.querySelectorAll(focusableSelector) || []).filter(
				(el) => !el.hasAttribute('disabled') && el.getAttribute('aria-hidden') !== 'true'
			);

		const setSiblingInert = (locked) => {
			if (!siteRoot) return;
			Array.from(siteRoot.children).forEach((child) => {
				if (child === root || child.hasAttribute('data-ya-consent')) return;
				if (locked) {
					child.setAttribute('inert', '');
					child.setAttribute('aria-hidden', 'true');
				} else {
					child.removeAttribute('inert');
					child.removeAttribute('aria-hidden');
				}
			});
		};

		const unlockPage = () => {
			setInteractionLocked(false);
			setSiblingInert(false);
		};

		const openBanner = () => {
			closing = false;
			setInteractionLocked(true);
			setSiblingInert(true);
			root.hidden = false;
			window.requestAnimationFrame(() => {
				root.classList.add('is-open');
				(acceptBtn || dialog)?.focus({ preventScroll: true });
			});
		};

		const finishClose = () => {
			root.hidden = true;
			root.classList.remove('is-closing');
			closing = false;
			unlockPage();
		};

		const closeBanner = ({ persist } = { persist: false }) => {
			if (root.hidden || closing) return;
			if (persist) writeConsent();

			closing = true;
			root.classList.remove('is-open');
			root.classList.add('is-closing');
			setSiblingInert(false);

			const onEnd = (event) => {
				if (event.target !== root && event.target !== dialog) return;
				root.removeEventListener('transitionend', onEnd);
				finishClose();
			};

			root.addEventListener('transitionend', onEnd);
			window.setTimeout(() => {
				root.removeEventListener('transitionend', onEnd);
				if (closing) finishClose();
			}, 420);
		};

		if (readConsent()) {
			root.hidden = true;
			root.classList.remove('is-open');
			unlockPage();
			return;
		}

		openBanner();

		acceptBtn?.addEventListener('click', () => {
			closeBanner({ persist: true });
		});

		closeEls.forEach((el) => {
			el.addEventListener('click', () => {
				closeBanner({ persist: false });
			});
		});

		document.addEventListener(
			'focusin',
			(event) => {
				if (root.hidden || closing || !dialog) return;
				if (dialog.contains(event.target)) return;
				event.preventDefault();
				(acceptBtn || dialog).focus({ preventScroll: true });
			},
			true
		);

		document.addEventListener(
			'keydown',
			(event) => {
				if (root.hidden || closing) return;

				if (event.key === 'Escape') {
					event.preventDefault();
					event.stopPropagation();
					closeBanner({ persist: false });
					return;
				}

				if (event.key !== 'Tab' || !dialog) return;

				const focusable = getFocusable();
				if (!focusable.length) {
					event.preventDefault();
					dialog.focus({ preventScroll: true });
					return;
				}

				const first = focusable[0];
				const last = focusable[focusable.length - 1];
				const active = document.activeElement;

				if (!dialog.contains(active)) {
					event.preventDefault();
					first.focus({ preventScroll: true });
					return;
				}

				if (event.shiftKey && active === first) {
					event.preventDefault();
					last.focus({ preventScroll: true });
				} else if (!event.shiftKey && active === last) {
					event.preventDefault();
					first.focus({ preventScroll: true });
				}
			},
			true
		);
	};

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
})();
