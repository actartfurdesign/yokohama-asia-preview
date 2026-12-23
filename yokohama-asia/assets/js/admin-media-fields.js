(() => {
	'use strict';

	const libraryFilter = (libraryType) => {
		if (libraryType === 'video') return 'video';
		if (libraryType === 'pdf' || libraryType === 'application') return 'application';
		if (libraryType === 'any' || libraryType === '') return '';
		return 'image';
	};

	const syncListPreview = (listEl, urls) => {
		if (!listEl) return;
		listEl.innerHTML = urls
			.filter(Boolean)
			.map(
				(url) => `
			<span class="ya-media-list__item" data-url="${url}" style="display:inline-block;position:relative;margin:0 8px 8px 0;vertical-align:top">
				<img src="${url}" alt="" style="width:88px;height:66px;object-fit:cover;display:block;border:1px solid #c3c4c7;border-radius:2px">
				<button type="button" class="button-link ya-media-list-remove" data-url="${url}" style="position:absolute;top:2px;right:2px;background:#fff;border-radius:2px;line-height:1;padding:0 4px" aria-label="Remove">&times;</button>
			</span>`
			)
			.join('');
	};

	const readLines = (value) =>
		String(value || '')
			.split(/\r?\n/)
			.map((line) => line.trim())
			.filter(Boolean);

	const writeLines = (input, lines) => {
		input.value = [...new Set(lines)].join('\n');
		input.dispatchEvent(new Event('change', { bubbles: true }));
	};

	const bindPicker = (button) => {
		if (!button || button.dataset.yaBound) return;
		button.dataset.yaBound = '1';

		button.addEventListener('click', (event) => {
			event.preventDefault();
			const targetId = button.getAttribute('data-target');
			const previewId = button.getAttribute('data-preview');
			const listId = button.getAttribute('data-list');
			const libraryType = button.getAttribute('data-library') || 'image';
			const multiple = button.getAttribute('data-multiple') === '1';
			const mode = button.getAttribute('data-mode') || 'replace';
			const format = button.getAttribute('data-format') || 'url';
			const input = targetId ? document.getElementById(targetId) : null;
			if (!input || typeof wp === 'undefined' || !wp.media) return;

			const type = libraryFilter(libraryType);
			const frame = wp.media({
				title: button.getAttribute('data-title') || 'Select file',
				button: { text: button.getAttribute('data-button') || 'Use this file' },
				library: type ? { type } : {},
				multiple,
			});

			frame.on('select', () => {
				const selection = frame.state().get('selection').toJSON();
				if (!selection.length) return;

				if (mode === 'append' || multiple) {
					const current = readLines(input.value);
					const next = [...current];
					selection.forEach((attachment) => {
						const url = attachment.url || '';
						if (!url) return;
						if (format === 'image_caption') {
							const caption = attachment.title || attachment.filename || '';
							next.push(`${url}|${caption}`);
						} else if (format === 'download_pdf') {
							const label = attachment.title || attachment.filename || 'PDF';
							next.push(`${label}|${label}|${url}|pdf`);
						} else {
							next.push(url);
						}
					});
					writeLines(input, next);
					const listEl = listId ? document.getElementById(listId) : null;
					if (listEl) {
						syncListPreview(
							listEl,
							next
								.map((line) => line.split('|')[0])
								.filter((url) => /^https?:\/\//i.test(url) || url.startsWith('/'))
						);
					}
					return;
				}

				const attachment = selection[0];
				input.value = attachment.url || '';
				const preview = previewId ? document.getElementById(previewId) : null;
				if (preview) {
					if (libraryType === 'video') {
						preview.innerHTML = attachment.url
							? `<video src="${attachment.url}" controls muted playsinline style="max-width:280px;max-height:160px"></video>`
							: '';
					} else if (libraryType === 'pdf' || libraryType === 'application') {
						preview.innerHTML = attachment.url
							? `<a href="${attachment.url}" target="_blank" rel="noopener noreferrer">${attachment.filename || attachment.title || 'PDF'}</a>`
							: '';
					} else {
						preview.innerHTML = attachment.url
							? `<img src="${attachment.url}" alt="" style="max-width:280px;height:auto;display:block">`
							: '';
					}
				}
			});

			frame.open();
		});
	};

	const bindClear = (button) => {
		if (!button || button.dataset.yaBound) return;
		button.dataset.yaBound = '1';
		button.addEventListener('click', (event) => {
			event.preventDefault();
			const targetId = button.getAttribute('data-target');
			const previewId = button.getAttribute('data-preview');
			const listId = button.getAttribute('data-list');
			const input = targetId ? document.getElementById(targetId) : null;
			if (input) input.value = '';
			const preview = previewId ? document.getElementById(previewId) : null;
			if (preview) preview.innerHTML = '';
			const listEl = listId ? document.getElementById(listId) : null;
			if (listEl) listEl.innerHTML = '';
		});
	};

	const bindListRemove = (root) => {
		root.addEventListener('click', (event) => {
			const btn = event.target.closest('.ya-media-list-remove');
			if (!btn) return;
			event.preventDefault();
			const listEl = btn.closest('.ya-media-list');
			const field = listEl && listEl.closest('.ya-media-gallery');
			const targetId = field && field.getAttribute('data-target');
			const input = targetId ? document.getElementById(targetId) : null;
			const url = btn.getAttribute('data-url') || '';
			if (!input || !url) return;
			const next = readLines(input.value).filter((line) => {
				const first = line.split('|')[0].trim();
				return first !== url;
			});
			writeLines(input, next);
			syncListPreview(
				listEl,
				next.map((line) => line.split('|')[0]).filter((item) => /^https?:\/\//i.test(item) || item.startsWith('/'))
			);
		});
	};

	const init = () => {
		document.querySelectorAll('.ya-media-select').forEach(bindPicker);
		document.querySelectorAll('.ya-media-clear').forEach(bindClear);
		document.querySelectorAll('.ya-media-gallery').forEach((field) => {
			const targetId = field.getAttribute('data-target');
			const listId = field.getAttribute('data-list');
			const input = targetId ? document.getElementById(targetId) : null;
			const listEl = listId ? document.getElementById(listId) : null;
			if (input && listEl) {
				syncListPreview(
					listEl,
					readLines(input.value)
						.map((line) => line.split('|')[0])
						.filter((url) => /^https?:\/\//i.test(url) || url.startsWith('/'))
				);
			}
		});
		bindListRemove(document);
	};

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
