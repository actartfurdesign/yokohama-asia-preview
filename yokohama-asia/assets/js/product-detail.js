(() => {
	'use strict';

	const root = document.querySelector('[data-product-detail]');
	if (!root) return;

	const params = new URLSearchParams(window.location.search);
	const bootId = root.getAttribute('data-product-id') || '';
	const productId = bootId || params.get('id') || 'advan-v61';
	const site = window.yokohamaSite || { market: 'th', contentLang: 'th' };
	const contentLang = site.contentLang || 'th';
	const wpBoot = window.yokohamaProductDetailBoot || null;
	const wpCatalog = Array.isArray(window.yokohamaProductsFromWp) ? window.yokohamaProductsFromWp : null;
	const catalog = (wpCatalog && wpCatalog.length ? wpCatalog : null) || window.yokohamaLineup || [];
	const detailsMap = window.yokohamaProductDetails || {};
	const productHref = window.yokohamaProductHref || ((id) => `preview-product?id=${encodeURIComponent(id)}`);
	const dealersUrl = root.getAttribute('data-dealers-url') || 'preview-dealers';
	const lineupUrl = root.getAttribute('data-lineup-url') || 'preview-products';
	const homeUrl = root.getAttribute('data-home-url') || 'preview-home';

	let product = null;
	if (wpBoot && wpBoot.id) {
		product = {
			...wpBoot,
			headline: wpBoot.headline || '',
			description: wpBoot.description || wpBoot.text || '',
			heroType: wpBoot.heroType || 'image',
			heroVideoId: wpBoot.heroVideoId || '',
			heroImage: wpBoot.heroImage || wpBoot.image || '',
			heroMp4: wpBoot.heroMp4 || '',
			gallery: wpBoot.gallery && wpBoot.gallery.length ? wpBoot.gallery : [wpBoot.image].filter(Boolean),
			specsCarousel:
				wpBoot.specsCarousel && wpBoot.specsCarousel.length
					? wpBoot.specsCarousel
					: [{ image: wpBoot.image, caption: wpBoot.model }],
			applications: wpBoot.applications || [],
			benefits: wpBoot.benefits || [],
			features: wpBoot.features || [],
			sizeTable:
				wpBoot.sizeTable && wpBoot.sizeTable.length
					? wpBoot.sizeTable
					: (wpBoot.sizes || []).map((size) => ({ size, li: '-', rim: '-', oe: '-', note: '' })),
			downloads: wpBoot.downloads || [],
			related: wpBoot.related || [],
			scores: wpBoot.scores || {},
			season: wpBoot.season || '',
		};
	} else {
		const base = catalog.find((item) => item.id === productId);
		if (!base) {
			root.innerHTML = `<div class="container"><p class="lineup-empty">ไม่พบสินค้า</p><p><a class="btn btn--dark" href="${lineupUrl}">กลับไปไลน์อัป</a></p></div>`;
			return;
		}
		const detail = detailsMap[productId] || {};
		const copy = (base.i18n && (base.i18n[contentLang] || base.i18n.en || base.i18n.th)) || {};
		product = {
			...base,
			headline: copy.headline || base.headline,
			description: copy.description || base.description,
			heroType: detail.heroType || 'image',
			heroVideoId: detail.heroVideoId || '',
			heroImage: detail.heroImage || base.image,
			gallery: detail.gallery || [base.image],
			specsCarousel: detail.specsCarousel || [{ image: base.image, caption: base.model }],
			applications: detail.applications || [],
			benefits: detail.benefits || [],
			features: detail.features || [],
			sizeTable: detail.sizeTable || (base.sizes || []).map((size) => ({ size, li: '-', rim: '-', oe: '-', note: '' })),
			downloads: detail.downloads || [],
			related: detail.related || [],
		};
	}

	if (!product) {
		root.innerHTML = `<div class="container"><p class="lineup-empty">ไม่พบสินค้า</p><p><a class="btn btn--dark" href="${lineupUrl}">กลับไปไลน์อัป</a></p></div>`;
		return;
	}

	document.title = `${product.family} ${product.model} — โยโกฮาม่า เอเชีย`;

	const scoreLabels = [
		{ key: 'handling', label: 'Handling' },
		{ key: 'silence', label: 'Silence' },
		{ key: 'comfort', label: 'Comfort' },
		{ key: 'dry', label: 'Dry' },
		{ key: 'wet', label: 'Wet' },
		{ key: 'wear', label: 'Wear' },
		{ key: 'fuel', label: 'Fuel Saving' },
	];

	const renderScores = (scores = {}) =>
		scoreLabels
			.map(({ key, label }) => {
				const value = Math.max(0, Math.min(5, Number(scores[key]) || 0));
				const segments = Array.from({ length: 5 }, (_, i) => {
					const filled = i < value ? ' is-filled' : '';
					return `<span class="lineup-card__seg${filled}"></span>`;
				}).join('');
				return `<li class="lineup-card__score"><span class="lineup-card__score-label">${label}</span><span class="lineup-card__score-bar">${segments}</span></li>`;
			})
			.join('');

	const infoCards = (items) =>
		items
			.map(
				(item) => `
			<article class="pd-info-card">
				<h3>${item.title}</h3>
				<p>${item.text}</p>
			</article>`
			)
			.join('');

	const relatedProducts = product.related
		.map((id) => catalog.find((item) => item.id === id))
		.filter(Boolean)
		.map((item) => {
			const loc = (item.i18n && (item.i18n[contentLang] || item.i18n.en || item.i18n.th)) || {};
			return {
				...item,
				headline: loc.headline || item.headline,
				description: loc.description || item.description,
			};
		});

	const heroMedia =
		product.heroType === 'video' && product.heroVideoId
			? `<div class="pd-hero__media pd-hero__media--video">
					<iframe
						src="https://www.youtube.com/embed/${product.heroVideoId}?modestbranding=1&rel=0&playsinline=1"
						title="${product.family} ${product.model}"
						allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
						allowfullscreen
					></iframe>
				</div>`
			: product.heroType === 'mp4' && product.heroMp4
				? `<div class="pd-hero__media pd-hero__media--video">
						<video src="${product.heroMp4}" autoplay muted loop playsinline controls></video>
					</div>`
				: `<div class="pd-hero__media" style="--pd-hero-image:url('${product.heroImage}')"></div>`;

	root.innerHTML = `
		<section class="pd-hero">
			${heroMedia}
			<div class="pd-hero__content container">
				<nav class="breadcrumb" aria-label="breadcrumb">
					<a href="${homeUrl}">หน้าแรก</a>
					<span aria-hidden="true">/</span>
					<a href="${lineupUrl}">ไลน์อัปผลิตภัณฑ์</a>
					<span aria-hidden="true">/</span>
					<span>${product.family} ${product.model}</span>
				</nav>
				<p class="pd-hero__eyebrow">${product.family}</p>
				<h1 class="pd-hero__title">${product.family} ${product.model}</h1>
				<p class="pd-hero__headline">${product.headline}</p>
			</div>
		</section>

		<section class="pd-section">
			<div class="container pd-overview">
				<div class="pd-gallery" data-pd-gallery>
					<button type="button" class="pd-gallery__main" data-pd-gallery-open aria-label="ดูรูปขนาดใหญ่">
						<img src="${product.gallery[0]}" alt="${product.family} ${product.model}" data-pd-gallery-main width="800" height="520" decoding="async">
						<span class="pd-gallery__zoom" aria-hidden="true">＋</span>
					</button>
					${
						product.gallery.length > 1
							? `<div class="pd-gallery__thumbs-wrap">
						<button type="button" class="pd-gallery__nav pd-gallery__nav--prev" data-pd-thumbs-prev aria-label="ภาพก่อนหน้า">‹</button>
						<div class="pd-gallery__thumbs" data-pd-thumbs>
							${product.gallery
								.map(
									(src, i) =>
										`<button type="button" class="pd-gallery__thumb${i === 0 ? ' is-active' : ''}" data-pd-gallery-thumb="${src}" data-pd-gallery-index="${i}" aria-label="ภาพที่ ${i + 1}"><img src="${src}" alt="" width="160" height="100" loading="lazy"></button>`
								)
								.join('')}
						</div>
						<button type="button" class="pd-gallery__nav pd-gallery__nav--next" data-pd-thumbs-next aria-label="ภาพถัดไป">›</button>
					</div>`
							: ''
					}
				</div>
				<div class="pd-lightbox" data-pd-lightbox hidden>
					<div class="pd-lightbox__backdrop" data-pd-lightbox-close></div>
					<div class="pd-lightbox__dialog" role="dialog" aria-modal="true" aria-label="ดูรูปขนาดใหญ่" tabindex="-1" data-pd-lightbox-dialog>
						<button type="button" class="pd-lightbox__close" data-pd-lightbox-close aria-label="ปิด">×</button>
						${
							product.gallery.length > 1
								? `<button type="button" class="pd-lightbox__nav pd-lightbox__nav--prev" data-pd-lightbox-prev aria-label="ภาพก่อนหน้า">‹</button>
						<button type="button" class="pd-lightbox__nav pd-lightbox__nav--next" data-pd-lightbox-next aria-label="ภาพถัดไป">›</button>`
								: ''
						}
						<img src="${product.gallery[0]}" alt="${product.family} ${product.model}" data-pd-lightbox-image width="1400" height="900" decoding="async">
					</div>
				</div>
				<div class="pd-summary">
					<p class="pd-summary__pattern">Pattern No. ${product.pattern}</p>
					<p class="pd-summary__text">${product.description}</p>
					<p class="pd-summary__meta">${product.vehicle} · ${product.usage}${product.season ? ` · ${product.season}` : ''}</p>
					<ul class="lineup-card__scores pd-summary__scores">${renderScores(product.scores)}</ul>
					<div class="pd-summary__actions">
						<button class="btn btn--primary" type="button" data-tyre-search-open="size">ค้นหาขนาดยาง</button>
						<a class="btn btn--outline" href="${dealersUrl}">ค้นหาตัวแทนจำหน่าย</a>
					</div>
				</div>
			</div>
		</section>

		<section class="pd-section pd-section--muted">
			<div class="container">
				<header class="section__header">
					<h2 class="section__title">ภาพ Spec / รายละเอียด</h2>
				</header>
				<div class="pd-carousel" data-pd-carousel>
					<div class="pd-carousel__viewport">
						<div class="pd-carousel__track" data-pd-carousel-track>
							${product.specsCarousel
								.map(
									(slide) => `
								<figure class="pd-carousel__slide">
									<img src="${slide.image}" alt="${slide.caption || ''}" width="960" height="540" loading="lazy" decoding="async">
									<figcaption>${slide.caption || ''}</figcaption>
								</figure>`
								)
								.join('')}
						</div>
					</div>
					<div class="pd-carousel__controls">
						<button type="button" class="featured-slider__btn" data-pd-carousel-prev aria-label="ก่อนหน้า">‹</button>
						<button type="button" class="featured-slider__btn" data-pd-carousel-next aria-label="ถัดไป">›</button>
					</div>
				</div>
			</div>
		</section>

		<section class="pd-section">
			<div class="container">
				<header class="section__header">
					<h2 class="section__title">Application / Benefits / Features</h2>
				</header>
				<div class="pd-tabs" data-pd-tabs>
					<div class="pd-tabs__nav" role="tablist">
						<button type="button" class="pd-tabs__btn is-active" role="tab" aria-selected="true" data-pd-tab="applications">Application</button>
						<button type="button" class="pd-tabs__btn" role="tab" aria-selected="false" data-pd-tab="benefits">Benefits</button>
						<button type="button" class="pd-tabs__btn" role="tab" aria-selected="false" data-pd-tab="features">Features</button>
					</div>
					<div class="pd-tabs__panel is-active" data-pd-panel="applications">
						<div class="pd-info-grid">${infoCards(product.applications)}</div>
					</div>
					<div class="pd-tabs__panel" data-pd-panel="benefits" hidden>
						<div class="pd-info-grid">${infoCards(product.benefits)}</div>
					</div>
					<div class="pd-tabs__panel" data-pd-panel="features" hidden>
						<div class="pd-info-grid">${infoCards(product.features)}</div>
					</div>
				</div>
			</div>
		</section>

		<section class="pd-section pd-section--muted">
			<div class="container">
				<header class="section__header">
					<h2 class="section__title">ตารางขนาดยาง</h2>
				</header>
				<div class="pd-table-wrap">
					<table class="pd-table">
						<thead>
							<tr>
								<th>Size</th>
								<th>LI / Speed</th>
								<th>Rim</th>
								<th>OE / Fitment</th>
								<th>Note</th>
							</tr>
						</thead>
						<tbody>
							${product.sizeTable
								.map(
									(row) => `
								<tr>
									<td>${row.size}</td>
									<td>${row.li || '-'}</td>
									<td>${row.rim || '-'}</td>
									<td>${row.oe || '-'}</td>
									<td>${row.note || '-'}</td>
								</tr>`
								)
								.join('')}
						</tbody>
					</table>
				</div>
			</div>
		</section>

		<section class="pd-section">
			<div class="container">
				<header class="section__header">
					<h2 class="section__title">ดาวน์โหลด</h2>
				</header>
				<ul class="pd-downloads">
					${product.downloads
						.map(
							(file) => `
						<li>
							<a class="pd-download" href="${file.url}" target="_blank" rel="noopener noreferrer">
								<span class="pd-download__type">PDF</span>
								<span class="pd-download__label">${file.labelTh || file.label}</span>
								<span class="pd-download__action">เปิดไฟล์</span>
							</a>
						</li>`
						)
						.join('')}
				</ul>
			</div>
		</section>

		<section class="pd-section pd-section--muted">
			<div class="container">
				<header class="section__header section__header--row">
					<div><h2 class="section__title">Related Products</h2></div>
					<a class="text-link" href="${lineupUrl}">ดูยางทั้งหมด</a>
				</header>
				<div class="featured-cards pd-related">
					${relatedProducts
						.map(
							(item) => `
						<article class="lineup-card">
							<a class="lineup-card__media" href="${productHref(item.id)}">
								<img src="${item.image}" alt="${item.family} ${item.model}" width="640" height="420" loading="lazy" decoding="async">
							</a>
							<div class="lineup-card__banner">
								<div class="lineup-card__brand">
									<span class="lineup-card__family">${item.family}</span>
									<span class="lineup-card__model">${item.model}</span>
								</div>
								<div class="lineup-card__pattern">Pattern No. ${item.pattern}</div>
							</div>
							<div class="lineup-card__body">
								<h3 class="lineup-card__headline">${item.headline}</h3>
								<p class="lineup-card__text">${item.description}</p>
								<p class="lineup-card__meta">${item.vehicle} · ${item.usage}</p>
							</div>
							<div class="lineup-card__actions">
								<a class="btn btn--outline-red" href="${productHref(item.id)}">ดูรายละเอียด</a>
							</div>
						</article>`
						)
						.join('') || '<p class="lineup-empty">ไม่มีสินค้าที่เกี่ยวข้อง</p>'}
				</div>
			</div>
		</section>
	`;

	/* Gallery thumbs + lightbox */
	const galleryImgs = Array.isArray(product.gallery) ? product.gallery.filter(Boolean) : [];
	let galleryIndex = 0;
	const mainImg = root.querySelector('[data-pd-gallery-main]');
	const lightbox = root.querySelector('[data-pd-lightbox]');
	const lightboxImg = root.querySelector('[data-pd-lightbox-image]');
	const lightboxDialog = root.querySelector('[data-pd-lightbox-dialog]');

	const setGalleryIndex = (index, { syncLightbox = false } = {}) => {
		if (!galleryImgs.length) return;
		galleryIndex = ((index % galleryImgs.length) + galleryImgs.length) % galleryImgs.length;
		const src = galleryImgs[galleryIndex];
		if (mainImg && src) mainImg.src = src;
		root.querySelectorAll('[data-pd-gallery-thumb]').forEach((el, i) => {
			el.classList.toggle('is-active', i === galleryIndex);
		});
		const activeThumb = root.querySelector('.pd-gallery__thumb.is-active');
		activeThumb?.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
		if (syncLightbox && lightboxImg && src) lightboxImg.src = src;
	};

	const openLightbox = () => {
		if (!lightbox || !galleryImgs.length) return;
		setGalleryIndex(galleryIndex, { syncLightbox: true });
		lightbox.hidden = false;
		document.body.classList.add('is-locked');
		window.requestAnimationFrame(() => lightboxDialog?.focus({ preventScroll: true }));
	};

	const closeLightbox = () => {
		if (!lightbox || lightbox.hidden) return;
		lightbox.hidden = true;
		document.body.classList.remove('is-locked');
	};

	root.querySelectorAll('[data-pd-gallery-thumb]').forEach((btn) => {
		btn.addEventListener('click', () => {
			const index = Number(btn.getAttribute('data-pd-gallery-index'));
			setGalleryIndex(Number.isFinite(index) ? index : 0);
		});
	});

	root.querySelector('[data-pd-gallery-open]')?.addEventListener('click', openLightbox);
	root.querySelectorAll('[data-pd-lightbox-close]').forEach((el) => {
		el.addEventListener('click', closeLightbox);
	});
	root.querySelector('[data-pd-lightbox-prev]')?.addEventListener('click', () => {
		setGalleryIndex(galleryIndex - 1, { syncLightbox: true });
	});
	root.querySelector('[data-pd-lightbox-next]')?.addEventListener('click', () => {
		setGalleryIndex(galleryIndex + 1, { syncLightbox: true });
	});

	root.querySelector('[data-pd-thumbs-prev]')?.addEventListener('click', () => {
		setGalleryIndex(galleryIndex - 1);
	});
	root.querySelector('[data-pd-thumbs-next]')?.addEventListener('click', () => {
		setGalleryIndex(galleryIndex + 1);
	});

	document.addEventListener('keydown', (event) => {
		if (!lightbox || lightbox.hidden) return;
		if (event.key === 'Escape') {
			event.preventDefault();
			closeLightbox();
			return;
		}
		if (event.key === 'ArrowLeft') {
			event.preventDefault();
			setGalleryIndex(galleryIndex - 1, { syncLightbox: true });
		} else if (event.key === 'ArrowRight') {
			event.preventDefault();
			setGalleryIndex(galleryIndex + 1, { syncLightbox: true });
		}
	});

	/* Specs carousel */
	const track = root.querySelector('[data-pd-carousel-track]');
	const slides = [...root.querySelectorAll('.pd-carousel__slide')];
	let carouselIndex = 0;
	const updateCarousel = () => {
		if (!track || !slides.length) return;
		track.style.transform = `translateX(-${carouselIndex * 100}%)`;
	};
	root.querySelector('[data-pd-carousel-prev]')?.addEventListener('click', () => {
		carouselIndex = (carouselIndex - 1 + slides.length) % slides.length;
		updateCarousel();
	});
	root.querySelector('[data-pd-carousel-next]')?.addEventListener('click', () => {
		carouselIndex = (carouselIndex + 1) % slides.length;
		updateCarousel();
	});
	updateCarousel();

	/* Tabs */
	const tabRoot = root.querySelector('[data-pd-tabs]');
	tabRoot?.querySelectorAll('[data-pd-tab]').forEach((btn) => {
		btn.addEventListener('click', () => {
			const key = btn.getAttribute('data-pd-tab');
			tabRoot.querySelectorAll('[data-pd-tab]').forEach((el) => {
				const active = el === btn;
				el.classList.toggle('is-active', active);
				el.setAttribute('aria-selected', active ? 'true' : 'false');
			});
			tabRoot.querySelectorAll('[data-pd-panel]').forEach((panel) => {
				const active = panel.getAttribute('data-pd-panel') === key;
				panel.classList.toggle('is-active', active);
				panel.hidden = !active;
			});
		});
	});

	document.querySelector('[data-header]')?.classList.add('is-solid');
})();
