(() => {
	'use strict';

	const MARKETS = {
		th: { code: 'th', label: 'Thailand', flagIso: 'th', contentLang: 'th' },
		vn: { code: 'vn', label: 'Vietnam', flagIso: 'vn', contentLang: 'vn' },
		ph: { code: 'ph', label: 'Philippines', flagIso: 'ph', contentLang: 'en' },
		my: { code: 'my', label: 'Malaysia', flagIso: 'my', contentLang: 'en' },
	};

	const boot = window.yokohamaSiteBoot || {};
	const params = new URLSearchParams(window.location.search);
	const path = (window.location.pathname || '/').toLowerCase();

	const fromQuery = (params.get('market') || params.get('lang') || '').toLowerCase();
	const fromPath = Object.keys(MARKETS).find(
		(code) => path.includes(`/${code}/`) || path.endsWith(`/${code}`) || path.includes(`/preview-${code}`)
	);
	const fromHtml = (document.documentElement.getAttribute('data-market') || '').toLowerCase();
	const fromBoot = (boot.market || '').toLowerCase();
	let fromStore = '';
	try {
		fromStore = (localStorage.getItem('yaMarket') || '').toLowerCase();
	} catch (error) {
		fromStore = '';
	}

	const marketCode =
		(MARKETS[fromQuery] && fromQuery) ||
		(MARKETS[fromPath] && fromPath) ||
		(MARKETS[fromHtml] && fromHtml) ||
		(MARKETS[fromBoot] && fromBoot) ||
		(MARKETS[fromStore] && fromStore) ||
		'th';

	const market = MARKETS[marketCode];
	window.yokohamaSite = {
		market: market.code,
		label: market.label,
		flagIso: market.flagIso,
		lang: market.code,
		contentLang: market.contentLang,
		markets: MARKETS,
	};

	document.documentElement.setAttribute('data-market', market.code);
	document.documentElement.setAttribute('data-lang', market.code);
	document.documentElement.setAttribute('lang', market.contentLang === 'en' ? 'en' : market.contentLang);

	try {
		localStorage.setItem('yaMarket', market.code);
	} catch (error) {
		/* ignore */
	}

	try {
		const maxAge = 60 * 60 * 24 * 365;
		document.cookie = `yaMarket=${encodeURIComponent(market.code)};path=/;max-age=${maxAge};SameSite=Lax`;
	} catch (error) {
		/* ignore */
	}

	window.yokohamaProductHref = (id) => {
		const code = String(id || '').trim();
		if (!code) return 'preview-products';
		const template = window.yokohamaAsia && window.yokohamaAsia.productUrlTemplate;
		if (template) return String(template).replace('%id%', encodeURIComponent(code));
		return `preview-product?id=${encodeURIComponent(code)}`;
	};
})();
