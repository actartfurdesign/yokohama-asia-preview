(() => {
	'use strict';

	const root = document.querySelector('[data-content-hub]');
	if (!root) return;

	const hubKey = root.getAttribute('data-content-hub') || '';
	const site = window.yokohamaSite || { contentLang: 'th' };
	const contentLang = site.contentLang || 'th';
	const pack = (window.yokohamaContent && window.yokohamaContent.hubs && window.yokohamaContent.hubs[hubKey]) || null;
	if (!pack) return;

	const pageCopy = (pack.page && (pack.page[contentLang] || pack.page.en || pack.page.th)) || {};
	const localeItem = (item) => (item && item.i18n && (item.i18n[contentLang] || item.i18n.en || item.i18n.th)) || {};
	const localeMap = (map) => (map && (map[contentLang] || map.en || map.th)) || '';

	const articleBase =
		(window.yokohamaAsia && window.yokohamaAsia.contentArticleUrl) ||
		root.getAttribute('data-article-url') ||
		'preview-content-article';

	const articleHref = (id) => {
		const base = String(articleBase);
		const join = base.includes('?') ? '&' : '?';
		return `${base}${join}type=${encodeURIComponent(hubKey)}&id=${encodeURIComponent(id)}`;
	};

	const uiCopy = ((window.yokohamaContent && window.yokohamaContent.ui) || {})[contentLang] || {};
	const applyI18n = () => {
		root.querySelectorAll('[data-i18n]').forEach((el) => {
			const key = el.getAttribute('data-i18n');
			if (key === 'home' && typeof uiCopy.home === 'string') {
				el.textContent = uiCopy.home;
				return;
			}
			if (key && typeof pageCopy[key] === 'string') el.textContent = pageCopy[key];
		});
	};

	const heroMedia = root.querySelector('[data-content-hero-media]');
	if (heroMedia && pack.heroImage) {
		heroMedia.style.backgroundImage = `url("${pack.heroImage}")`;
	}

	const listMount = root.querySelector('[data-content-list]');
	if (listMount) {
		const items = pack.items || [];
		if (!items.length) {
			listMount.innerHTML = `<p class="cp-empty">${pageCopy.empty || ''}</p>`;
		} else if (hubKey === 'career') {
			listMount.innerHTML = items
				.map((item) => {
					const text = localeItem(item);
					return `<article class="cp-job">
						<div>
							<h3 class="cp-job__title">${text.title || ''}</h3>
							<p class="cp-job__meta">${localeMap(item.location)} · ${localeMap(item.type)}</p>
							<p class="cp-card__excerpt">${text.excerpt || ''}</p>
						</div>
						<a class="btn btn--primary btn--small" href="${item.applyUrl || '#'}">${pageCopy.apply || 'Apply'}</a>
					</article>`;
				})
				.join('');
		} else {
			listMount.innerHTML = `<div class="cp-grid">${items
				.map((item) => {
					const text = localeItem(item);
					const href = articleHref(item.id);
					return `<article class="cp-card">
						<a class="cp-card__media" href="${href}" tabindex="-1" aria-hidden="true">
							<img src="${item.image || ''}" alt="" width="640" height="400" loading="lazy" decoding="async">
						</a>
						<div class="cp-card__body">
							<p class="cp-card__meta"><time datetime="${item.date || ''}">${item.date || ''}</time><span aria-hidden="true">·</span><span>${localeMap(item.category)}</span></p>
							<h3 class="cp-card__title"><a href="${href}">${text.title || ''}</a></h3>
							<p class="cp-card__excerpt">${text.excerpt || ''}</p>
							<a class="text-link text-link--red cp-card__cta" href="${href}">${pageCopy.readMore || 'Read more'}</a>
						</div>
					</article>`;
				})
				.join('')}</div>`;
		}
	}

	const assetsMount = root.querySelector('[data-content-assets]');
	if (assetsMount && Array.isArray(pack.assets)) {
		assetsMount.innerHTML = `<div class="cp-grid">${pack.assets
			.map((asset) => {
				const text = localeItem(asset);
				return `<article class="cp-media-asset">
					<h3 class="cp-media-asset__title">${text.title || ''}</h3>
					<p class="cp-media-asset__text">${text.text || ''}</p>
					<a class="btn btn--light btn--small" href="${asset.fileUrl || '#'}" target="_blank" rel="noopener noreferrer">${pageCopy.download || 'Download'}</a>
				</article>`;
			})
			.join('')}</div>`;
	}

	applyI18n();
	document.title = `${pageCopy.title || hubKey} — Yokohama Asia`;
})();
