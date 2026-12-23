(() => {
	'use strict';

	const body = document.body;
	const header = document.querySelector('[data-header]');

	const lockBody = (locked) => {
		body.classList.toggle('is-locked', locked);
	};

	/* Header: solid on inner pages; home toggles on scroll over hero */
	const scrollHeader = Boolean(document.querySelector('[data-hero]'));
	const onScrollHeader = () => {
		if (!header) return;
		if (!scrollHeader) {
			header.classList.add('is-solid');
			return;
		}
		const threshold = window.innerHeight * 0.15;
		header.classList.toggle('is-solid', window.scrollY > threshold);
	};
	window.addEventListener('scroll', onScrollHeader, { passive: true });
	onScrollHeader();

	/* Go to top */
	const goTop = document.querySelector('[data-go-top]');
	const updateGoTop = () => {
		if (!goTop) return;
		const show = window.scrollY > 420;
		goTop.classList.toggle('is-visible', show);
		goTop.hidden = !show;
	};
	goTop?.addEventListener('click', () => {
		window.scrollTo({ top: 0, behavior: 'smooth' });
	});
	window.addEventListener('scroll', updateGoTop, { passive: true });
	updateGoTop();

	/* Mobile nav */
	const navToggle = document.querySelector('[data-nav-toggle]');
	const primaryNav = document.querySelector('[data-primary-nav]');
	navToggle?.addEventListener('click', () => {
		const open = !(primaryNav?.classList.contains('is-open'));
		primaryNav?.classList.toggle('is-open', open);
		navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		if (!open) {
			primaryNav?.querySelectorAll('.menu-item--mega.is-open').forEach((item) => {
				item.classList.remove('is-open');
				item.querySelector('[data-mega-trigger]')?.setAttribute('aria-expanded', 'false');
			});
		}
	});

	/* Products mega menu — click toggle on touch / narrow screens */
	const megaItems = [...document.querySelectorAll('.menu-item--mega')];
	const closeMegaMenus = (except) => {
		megaItems.forEach((item) => {
			if (item === except) return;
			item.classList.remove('is-open');
			item.querySelector('[data-mega-trigger]')?.setAttribute('aria-expanded', 'false');
		});
	};

	megaItems.forEach((item) => {
		const trigger = item.querySelector('[data-mega-trigger]');
		const mega = item.querySelector('[data-mega-menu]');
		if (!trigger || !mega) return;

		let closeTimer = 0;

		const setMegaOpen = (open) => {
			item.classList.toggle('is-open', open);
			trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
		};

		const openMega = () => {
			if (window.matchMedia('(max-width: 980px)').matches) return;
			window.clearTimeout(closeTimer);
			closeMegaMenus(item);
			setMegaOpen(true);
		};

		const scheduleCloseMega = () => {
			if (window.matchMedia('(max-width: 980px)').matches) return;
			window.clearTimeout(closeTimer);
			/* Delay so pointer can cross the gap from label → mega panel */
			closeTimer = window.setTimeout(() => setMegaOpen(false), 220);
		};

		trigger.addEventListener('mouseenter', openMega);
		trigger.addEventListener('mouseleave', scheduleCloseMega);
		mega.addEventListener('mouseenter', openMega);
		mega.addEventListener('mouseleave', scheduleCloseMega);

		trigger.addEventListener('click', (event) => {
			event.preventDefault();
			const isNarrow = window.matchMedia('(max-width: 980px)').matches;
			if (!isNarrow) return;
			window.clearTimeout(closeTimer);
			const open = !item.classList.contains('is-open');
			closeMegaMenus(item);
			setMegaOpen(open);
		});
	});

	document.addEventListener('click', (event) => {
		if (!event.target.closest('.menu-item--mega') && !event.target.closest('[data-mega-menu]')) {
			closeMegaMenus();
		}
	});

	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape') closeMegaMenus();
	});

	/* About parent: submenu only — never navigate to /about/ */
	primaryNav?.querySelectorAll('.menu-item-has-children:not(.menu-item--mega) > a').forEach((link) => {
		const href = (link.getAttribute('href') || '').replace(/\/$/, '');
		const label = link.textContent?.trim() || '';
		const isAboutParent =
			link.getAttribute('href') === '#' ||
			/\/about$/i.test(href) ||
			label === 'เกี่ยวกับเรา' ||
			/^About( Us)?$/i.test(label);
		if (!isAboutParent) return;
		link.addEventListener('click', (event) => {
			event.preventDefault();
		});
	});

	/* Language dropdown */
	const langSwitcher = document.querySelector('[data-lang-switcher]');
	const langToggle = document.querySelector('[data-lang-toggle]');
	const langPanel = document.querySelector('[data-lang-panel]');
	const langFlag = document.querySelector('[data-lang-flag]');
	const langLabel = document.querySelector('[data-lang-label]');
	const langOptions = [...document.querySelectorAll('[data-lang-option]')];

	const closeLang = () => {
		if (!langPanel) return;
		langPanel.hidden = true;
		langToggle?.setAttribute('aria-expanded', 'false');
		langSwitcher?.classList.remove('is-open');
	};

	const openLang = () => {
		if (!langPanel) return;
		langPanel.hidden = false;
		langToggle?.setAttribute('aria-expanded', 'true');
		langSwitcher?.classList.add('is-open');
	};

	const setCurrentLang = (option) => {
		const code = option.getAttribute('data-lang-code') || '';
		const iso = option.getAttribute('data-lang-iso') || code;
		const label = option.querySelector('span')?.textContent?.trim() || code.toUpperCase();

		if (langFlag) {
			langFlag.src = `https://flagcdn.com/w40/${iso}.png`;
		}
		if (langLabel) {
			langLabel.textContent = label;
		}

		langOptions.forEach((item) => {
			const current = item === option;
			item.classList.toggle('is-current', current);
			item.setAttribute('aria-selected', current ? 'true' : 'false');
		});
	};

	langToggle?.addEventListener('click', (event) => {
		event.stopPropagation();
		if (langPanel?.hidden) {
			openLang();
		} else {
			closeLang();
		}
	});

	langOptions.forEach((option) => {
		option.addEventListener('click', (event) => {
			const href = option.getAttribute('href');
			const code = (option.getAttribute('data-lang-code') || '').toLowerCase();
			const isPreviewSwap = !href || href === '#' || href.startsWith('#') || href.includes('preview-');

			try {
				localStorage.setItem('yaMarket', code || 'th');
				document.cookie = `yaMarket=${encodeURIComponent(code || 'th')};path=/;max-age=${60 * 60 * 24 * 365};SameSite=Lax`;
			} catch (error) {
				/* ignore */
			}

			if (isPreviewSwap) {
				event.preventDefault();
				setCurrentLang(option);
				closeLang();

				const next = new URL(window.location.href);
				if (!code || code === 'th') next.searchParams.delete('market');
				else next.searchParams.set('market', code);
				// Force a real reload even if the preview server strips ?market=
				next.searchParams.set('_', String(Date.now()));
				window.location.replace(next.toString());
			}
		});
	});

	const currentMarket = window.yokohamaSite?.market;
	if (currentMarket) {
		const currentOption = langOptions.find(
			(item) => (item.getAttribute('data-lang-code') || '').toLowerCase() === currentMarket
		);
		if (currentOption) setCurrentLang(currentOption);
	}

	if (typeof window.yokohamaApplyHeaderI18n === 'function') {
		window.yokohamaApplyHeaderI18n(document);
	}

	document.addEventListener('click', (event) => {
		if (!langSwitcher || langPanel?.hidden) return;
		if (!langSwitcher.contains(event.target)) {
			closeLang();
		}
	});

	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape') {
			closeLang();
		}
	});

	/* Hero slider — image slides auto every 6s; video slide waits until end */
	const hero = document.querySelector('[data-hero]');
	if (hero) {
		const slides = [...hero.querySelectorAll('[data-hero-slide]')];
		const dots = [...hero.querySelectorAll('[data-hero-dot]')];
		const IMAGE_MS = 6000;
		const VIDEO_FALLBACK_MS = 60000;
		let index = 0;
		let timer = 0;
		let paused = false;
		let userPaused = false; // visitor clicked the video to pause it
		const ytPlayers = new Map(); // slide index -> ready YT.Player

		const isVideoSlide = (i = index) =>
			Boolean(slides[i]?.classList.contains('hero__slide--video'));

		const stop = () => {
			if (timer) {
				window.clearTimeout(timer);
				timer = 0;
			}
		};

		const playVideoFromStart = () => {
			const ytPlayer = ytPlayers.get(index);
			if (!ytPlayer || typeof ytPlayer.seekTo !== 'function') return;
			try {
				ytPlayer.seekTo(0, true);
				ytPlayer.playVideo();
			} catch (error) {
				/* ignore */
			}
		};

		const pauseInactiveVideos = () => {
			ytPlayers.forEach((player, i) => {
				if (i === index || typeof player.pauseVideo !== 'function') return;
				try {
					player.pauseVideo();
				} catch (error) {
					/* ignore */
				}
			});
		};

		const ensureVideoPlaying = (fromStart) => {
			const ytPlayer = ytPlayers.get(index);
			if (!ytPlayer) return;
			try {
				if (fromStart) {
					playVideoFromStart();
					return;
				}
				const state =
					typeof ytPlayer.getPlayerState === 'function' ? ytPlayer.getPlayerState() : -1;
				const ended =
					window.YT && state === window.YT.PlayerState.ENDED;
				const unstarted = state === -1 || (window.YT && state === window.YT.PlayerState.CUED);
				if (ended || unstarted) playVideoFromStart();
				else if (window.YT && state === window.YT.PlayerState.PAUSED) ytPlayer.playVideo();
			} catch (error) {
				playVideoFromStart();
			}
		};

		const schedule = (opts = {}) => {
			stop();
			if (paused || userPaused || !slides.length) return;

			if (isVideoSlide()) {
				ensureVideoPlaying(Boolean(opts.restartVideo));
				/* Fallback if YouTube API / end event unavailable */
				timer = window.setTimeout(() => goTo(index + 1), VIDEO_FALLBACK_MS);
				return;
			}

			pauseInactiveVideos();
			timer = window.setTimeout(() => goTo(index + 1), IMAGE_MS);
		};

		/* Video slides: click anywhere to pause, click again to resume */
		const toggleLabels = {
			th: { pause: 'หยุดวิดีโอชั่วคราว', play: 'เล่นวิดีโอต่อ' },
			en: { pause: 'Pause video', play: 'Play video' },
			vn: { pause: 'Tạm dừng video', play: 'Phát tiếp video' },
		};
		const toggleCopy = toggleLabels[window.yokohamaSite?.contentLang || 'th'] || toggleLabels.en;
		const toggles = [];

		const setUserPaused = (value) => {
			userPaused = value;
			toggles.forEach((button) => {
				button.classList.toggle('is-paused', value);
				button.setAttribute('aria-label', value ? toggleCopy.play : toggleCopy.pause);
			});
		};

		const toggleVideo = () => {
			setUserPaused(!userPaused);
			const mp4 = slides[index].querySelector('video');
			const player = ytPlayers.get(index);
			if (userPaused) {
				stop();
				mp4?.pause();
				player?.pauseVideo();
			} else {
				mp4?.play().catch(() => {});
				player?.playVideo();
				schedule();
			}
		};

		slides.forEach((slide) => {
			if (!slide.querySelector('.hero__media--video')) return;
			const button = document.createElement('button');
			button.type = 'button';
			button.className = 'hero__toggle';
			button.innerHTML = '<span class="hero__toggle-icon" aria-hidden="true"></span>';
			button.addEventListener('click', toggleVideo);
			slide.appendChild(button);
			toggles.push(button);
		});
		setUserPaused(false);

		const goTo = (next) => {
			const prev = index;
			index = (next + slides.length) % slides.length;
			slides.forEach((slide, i) => slide.classList.toggle('is-active', i === index));
			dots.forEach((dot, i) => dot.classList.toggle('is-active', i === index));
			pauseInactiveVideos();
			setUserPaused(false);
			slides[index].querySelector('video')?.play().catch(() => {});
			schedule({ restartVideo: isVideoSlide() && prev !== index });
		};

		const start = () => {
			paused = false;
			schedule();
		};

		const pauseAuto = () => {
			paused = true;
			stop();
		};

		hero.querySelector('[data-hero-prev]')?.addEventListener('click', () => {
			paused = false;
			goTo(index - 1);
		});
		hero.querySelector('[data-hero-next]')?.addEventListener('click', () => {
			paused = false;
			goTo(index + 1);
		});
		dots.forEach((dot) => {
			dot.addEventListener('click', () => {
				paused = false;
				goTo(Number(dot.dataset.heroDot || 0));
			});
		});

		/* Hover pauses auto-advance for a real mouse only, not for taps */
		hero.addEventListener('pointerenter', (event) => {
			if (event.pointerType === 'mouse') pauseAuto();
		});
		hero.addEventListener('pointerleave', (event) => {
			if (event.pointerType === 'mouse') start();
		});

		const ytSlides = slides
			.map((slide, i) => ({ i, iframe: slide.querySelector('.hero__media--video iframe') }))
			.filter((item) => item.iframe);

		const bindYouTube = () => {
			if (!window.YT || typeof window.YT.Player !== 'function') return;

			ytSlides.forEach(({ i, iframe }) => {
				iframe.id = `ya-hero-yt-${i}`; // each player needs a unique id
				const player = new window.YT.Player(iframe.id, {
					events: {
						onReady: () => {
							ytPlayers.set(i, player);
							if (i !== index || userPaused) player.pauseVideo();
							else if (!paused) playVideoFromStart();
						},
						onStateChange: (event) => {
							if (i !== index) {
								if (event.data === window.YT.PlayerState.PLAYING) player.pauseVideo();
								return;
							}
							if (userPaused) {
								if (event.data === window.YT.PlayerState.PLAYING) player.pauseVideo();
								return;
							}
							if (event.data !== window.YT.PlayerState.ENDED) return;
							/* The iframe ignores clicks, so never stay on YouTube's replay screen */
							if (paused) playVideoFromStart();
							else goTo(index + 1);
						},
					},
				});
			});
		};

		if (ytSlides.length) {
			const queue = window.__yaOnYouTubeReady || (window.__yaOnYouTubeReady = []);
			queue.push(bindYouTube);

			if (window.YT && window.YT.Player) {
				bindYouTube();
			} else if (!window.__yaYouTubeApiLoading) {
				window.__yaYouTubeApiLoading = true;
				const previous = window.onYouTubeIframeAPIReady;
				window.onYouTubeIframeAPIReady = () => {
					if (typeof previous === 'function') previous();
					(window.__yaOnYouTubeReady || []).forEach((fn) => fn());
					window.__yaOnYouTubeReady = [];
				};
				const tag = document.createElement('script');
				tag.src = 'https://www.youtube.com/iframe_api';
				tag.async = true;
				document.head.appendChild(tag);
			}
		}

		start();
	}

	/* Featured products — pull from lineup catalog when not rendered by WP CPT */
	const renderFeaturedFromCatalog = (root) => {
		const track = root.querySelector('[data-featured-track]');
		if (!track) return;
		if (root.getAttribute('data-featured-from-wp') === '1' || track.querySelector('.featured-slider__slide')) {
			return;
		}

		const site = window.yokohamaSite || { market: 'th', contentLang: 'th' };
		const market = site.market || 'th';
		const contentLang = site.contentLang || 'th';
		const perPage = Math.max(1, Number(root.getAttribute('data-featured-per-page') || 4) || 4);
		const catalog = window.yokohamaLineup || [];

		const products = catalog
			.filter((item) => !item.markets || !item.markets.length || item.markets.includes(market))
			.map((item) => {
				const copy = (item.i18n && (item.i18n[contentLang] || item.i18n.en || item.i18n.th)) || {};
				return {
					...item,
					headline: copy.headline || item.headline || '',
					description: copy.description || item.description || '',
				};
			});

		if (!products.length) {
			track.innerHTML = `<div class="featured-slider__slide"><p class="lineup-empty">ไม่พบสินค้าสำหรับประเทศนี้</p></div>`;
			return;
		}

		const pages = [];
		for (let i = 0; i < products.length; i += perPage) {
			pages.push(products.slice(i, i + perPage));
		}

		track.innerHTML = pages
			.map(
				(page) => `
				<div class="featured-slider__slide">
					<div class="featured-cards">
						${page
							.map(
								(item) => `
							<article class="lineup-card">
								<a class="lineup-card__media" href="${(window.yokohamaProductHref && window.yokohamaProductHref(item.id)) || item.url || 'preview-products'}">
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
									<a class="btn btn--outline-red" href="${(window.yokohamaProductHref && window.yokohamaProductHref(item.id)) || item.url || 'preview-products'}">ดูรายละเอียด</a>
								</div>
							</article>`
							)
							.join('')}
					</div>
				</div>`
			)
			.join('');
	};

	/* Simple track sliders (news + featured) — loop enabled */
	const initTrackSlider = (root, opts) => {
		if (!root) return;
		const track = root.querySelector(opts.track);
		const slides = [...root.querySelectorAll(opts.slide)];
		const progress = root.querySelector(opts.progress);
		const prevBtn = root.querySelector(opts.prev);
		const nextBtn = root.querySelector(opts.next);
		const loop = opts.loop !== false;
		let index = 0;

		const update = () => {
			if (!track || !slides.length) return;
			track.style.transform = `translateX(-${index * 100}%)`;
			if (progress) {
				progress.style.width = `${((index + 1) / slides.length) * 100}%`;
			}
			if (!loop) {
				if (prevBtn) prevBtn.disabled = index <= 0;
				if (nextBtn) nextBtn.disabled = index >= slides.length - 1;
			} else {
				if (prevBtn) prevBtn.disabled = false;
				if (nextBtn) nextBtn.disabled = false;
			}
		};

		prevBtn?.addEventListener('click', () => {
			if (!slides.length) return;
			index = loop
				? (index - 1 + slides.length) % slides.length
				: Math.max(0, index - 1);
			update();
		});
		nextBtn?.addEventListener('click', () => {
			if (!slides.length) return;
			index = loop
				? (index + 1) % slides.length
				: Math.min(slides.length - 1, index + 1);
			update();
		});
		update();
	};

	initTrackSlider(document.querySelector('[data-news-slider]'), {
		track: '[data-news-track]',
		slide: '.news-slider__slide',
		progress: '[data-news-progress]',
		prev: '[data-news-prev]',
		next: '[data-news-next]',
	});

	const featuredSlider = document.querySelector('[data-featured-slider]');
	if (featuredSlider) {
		renderFeaturedFromCatalog(featuredSlider);
		initTrackSlider(featuredSlider, {
			track: '[data-featured-track]',
			slide: '.featured-slider__slide',
			progress: '[data-featured-progress]',
			prev: '[data-featured-prev]',
			next: '[data-featured-next]',
		});
	}

	/* Season cards — play muted video / YouTube on hover */
	document.querySelectorAll('[data-season-card]').forEach((card) => {
		const media = card.querySelector('.season-card__video');
		if (!media) return;

		const isYoutube = media.classList.contains('season-card__video--youtube');
		const youtubeId = media.getAttribute('data-youtube-id') || '';

		const playVideo = () => {
			card.classList.add('is-playing');
			if (isYoutube && youtubeId) {
				const src = `https://www.youtube.com/embed/${encodeURIComponent(youtubeId)}?autoplay=1&mute=1&controls=0&rel=0&playsinline=1&loop=1&playlist=${encodeURIComponent(youtubeId)}`;
				if (media.getAttribute('src') !== src) {
					media.setAttribute('src', src);
				}
				return;
			}
			if (typeof media.play === 'function') {
				const playPromise = media.play();
				if (playPromise && typeof playPromise.catch === 'function') {
					playPromise.catch(() => {});
				}
			}
		};

		const stopVideo = () => {
			card.classList.remove('is-playing');
			if (isYoutube) {
				media.removeAttribute('src');
				return;
			}
			if (typeof media.pause === 'function') {
				media.pause();
				media.currentTime = 0;
			}
		};

		card.addEventListener('mouseenter', playVideo);
		card.addEventListener('mouseleave', stopVideo);
		card.addEventListener('focusin', playVideo);
		card.addEventListener('focusout', (event) => {
			if (!card.contains(event.relatedTarget)) {
				stopVideo();
			}
		});
	});

	/* Fixed finder bar — hide on scroll down, show on scroll up */
	const finderBar = document.querySelector('[data-finder-bar]');
	if (finderBar) {
		let lastY = window.scrollY || 0;
		let ticking = false;
		const syncFinderBar = () => {
			const y = window.scrollY || 0;
			const delta = y - lastY;
			if (y <= 8) {
				finderBar.classList.remove('is-hidden');
			} else if (delta > 4) {
				finderBar.classList.add('is-hidden');
			} else if (delta < -4) {
				finderBar.classList.remove('is-hidden');
			}
			lastY = y;
			ticking = false;
		};
		window.addEventListener(
			'scroll',
			() => {
				if (!ticking) {
					ticking = true;
					window.requestAnimationFrame(syncFinderBar);
				}
			},
			{ passive: true }
		);
	}

	/* Tyre search step wizard (BY CAR / BY SIZE) */
	const tyreSearch = document.querySelector('[data-tyre-search]');
	const openButtons = document.querySelectorAll('[data-tyre-search-open]');
	const closeButtons = document.querySelectorAll('[data-tyre-search-close]');
	const tabs = document.querySelectorAll('[data-search-tab]');
	const instructions = document.querySelector('[data-instructions]');
	const backBtn = document.querySelector('[data-tyre-back]');
	const stepLabel = document.querySelector('[data-tyre-step-label]');
	const titleEl = document.querySelector('[data-tyre-title]');
	const helpEl = document.querySelector('[data-tyre-help]');
	const selectedEl = document.querySelector('[data-tyre-selected]');
	const filterInput = document.querySelector('[data-tyre-filter]');
	const filterLabel = document.querySelector('[data-tyre-filter-label]');
	const optionsEl = document.querySelector('[data-tyre-options]');
	const instructionsCar = document.querySelector('[data-instructions-car]');
	const instructionsSize = document.querySelector('[data-instructions-size]');

	/* Prefer WP DB trees; keep compact fallback if empty. */
	const carTree =
		window.yokohamaCarTree && Object.keys(window.yokohamaCarTree).length
			? window.yokohamaCarTree
			: {
					TOYOTA: {
						CAMRY: {
							'CAMRY 2.5 HEV': { '2024': ['215/55R17', '235/45R18'] },
						},
					},
				};

	const sizeTree =
		window.yokohamaSizeTree && Object.keys(window.yokohamaSizeTree).length
			? window.yokohamaSizeTree
			: {
					215: { 55: [17], 45: [18] },
					235: { 45: [18], 40: [18] },
				};

	const copy = {
		car: [
			{ title: 'ยี่ห้อรถ', help: 'เลือกยี่ห้อรถของคุณ', filter: 'ค้นหาตามยี่ห้อรถ' },
			{ title: 'รุ่นรถ', help: 'เลือกรุ่นรถของคุณ', filter: 'ค้นหาตามรุ่นรถ' },
			{ title: 'รุ่นย่อย', help: 'เลือกรุ่นย่อยของรถคุณ', filter: 'ค้นหาตามรุ่นย่อย' },
			{ title: 'ปีที่ผลิต', help: 'เลือกปีที่ผลิตของรถคุณ', filter: 'ค้นหาตามปีที่ผลิต' },
			{ title: 'ขนาดยาง', help: 'เลือกขนาดยางที่เหมาะสม', filter: 'ค้นหาตามขนาดยาง' },
		],
		size: [
			{ title: 'ความกว้าง', help: 'เลือกความกว้างของยาง', filter: 'ค้นหาความกว้าง' },
			{ title: 'อัตราส่วน', help: 'เลือกอัตราส่วนของยาง', filter: 'ค้นหาอัตราส่วน' },
			{ title: 'เส้นผ่านศูนย์กลาง', help: 'เลือกเส้นผ่านศูนย์กลางกระทะล้อ', filter: 'ค้นหาเส้นผ่านศูนย์กลาง' },
		],
		stepOf: (current, total) => `ขั้นตอนที่ ${current} จาก ${total}`,
		resultTitle: 'ผลลัพธ์การค้นหา',
		resultHelp: 'สรุปเงื่อนไขที่คุณเลือก',
		viewResults: 'ดูยางที่แนะนำ',
		noOptions: 'ไม่พบรายการ',
	};

	const i18n = window.yokohamaAsia?.i18n || {};
	if (typeof i18n.stepOf === 'string' && i18n.stepOf.includes('%')) {
		copy.stepOf = (current, total) => i18n.stepOf.replace('%1$s', String(current)).replace('%2$s', String(total));
	}

	const state = {
		mode: 'car',
		step: 0,
		choices: [],
		result: null,
	};

	const totalSteps = () => (state.mode === 'car' ? copy.car.length : copy.size.length);

	const currentMeta = () => {
		const list = state.mode === 'car' ? copy.car : copy.size;
		return list[Math.min(state.step, list.length - 1)];
	};

	const getCarOptions = () => {
		const [brand, model, variant, year] = state.choices;
		if (state.step === 0) return Object.keys(carTree);
		if (state.step === 1) return Object.keys(carTree[brand] || {});
		if (state.step === 2) return Object.keys(carTree[brand]?.[model] || {});
		if (state.step === 3) return Object.keys(carTree[brand]?.[model]?.[variant] || {});
		if (state.step === 4) return carTree[brand]?.[model]?.[variant]?.[year] || [];
		return [];
	};

	const getSizeOptions = () => {
		const [width, ratio] = state.choices;
		if (state.step === 0) return Object.keys(sizeTree);
		if (state.step === 1) return Object.keys(sizeTree[width] || {});
		if (state.step === 2) return (sizeTree[width]?.[ratio] || []).map(String);
		return [];
	};

	const getOptions = () => (state.mode === 'car' ? getCarOptions() : getSizeOptions());

	const finishSearch = (value) => {
		const params = new URLSearchParams();
		if (state.mode === 'car') {
			params.set('mode', 'car');
			params.set('brand', state.choices[0] || '');
			params.set('model', state.choices[1] || '');
			params.set('variant', state.choices[2] || '');
			params.set('year', state.choices[3] || '');
			params.set('size', value);
		} else {
			params.set('mode', 'size');
			params.set('width', state.choices[0] || '');
			params.set('ratio', state.choices[1] || '');
			params.set('diameter', value);
			params.set('size', `${state.choices[0]}/${state.choices[1]}R${value}`);
		}

		state.result = {
			label: state.mode === 'car' ? value : `${state.choices[0]}/${state.choices[1]}R${value}`,
			params,
		};

		const base = resultsBaseUrl();
		const query = params.toString();
		const href = `${base}${base.includes('?') ? '&' : '?'}${query}`;
		window.location.href = href;
	};

	const resultsBaseUrl = () => {
		if (window.yokohamaAsia?.resultsUrl) {
			return window.yokohamaAsia.resultsUrl;
		}
		// Avoid .html so static server redirect does not drop query params
		return 'preview-search-results';
	};

	const renderStep = () => {
		if (!tyreSearch || !optionsEl || !titleEl || !helpEl || !selectedEl || !filterInput) return;

		state.result = null;
		const meta = currentMeta();
		const total = totalSteps();
		const options = getOptions();

		backBtn.hidden = state.step === 0;
		stepLabel.textContent = copy.stepOf(state.step + 1, total);
		titleEl.textContent = meta.title;
		helpEl.innerHTML = `${meta.help} <button class="linkish" type="button" data-instructions-open>ดูคำแนะนำ</button>`;
		filterLabel && (filterLabel.textContent = meta.filter);
		filterInput.placeholder = meta.filter;
		filterInput.value = '';
		filterInput.closest('.tyre-search__filter').hidden = false;

		if (state.choices.length) {
			selectedEl.hidden = false;
			selectedEl.innerHTML = state.choices
				.map(
					(item, index) =>
						`<button type="button" class="tyre-search__chip" data-tyre-chip="${index}">${item} <span aria-hidden="true">×</span></button>`
				)
				.join('');
		} else {
			selectedEl.hidden = true;
			selectedEl.innerHTML = '';
		}

		const q = '';
		const filtered = options.filter((item) => String(item).toLowerCase().includes(q));
		optionsEl.innerHTML = filtered.length
			? filtered
					.map(
						(item) =>
							`<li><button type="button" class="tyre-search__list-item" data-tyre-option="${String(item).replace(/"/g, '&quot;')}">${item}</button></li>`
					)
					.join('')
			: `<li class="tyre-search__empty">${copy.noOptions}</li>`;

		helpEl.querySelector('[data-instructions-open]')?.addEventListener('click', openInstructions);
		syncInstructionMode();
	};

	const filterOptions = () => {
		const q = filterInput?.value.trim().toLowerCase() || '';
		const options = getOptions().filter((item) => String(item).toLowerCase().includes(q));
		if (!optionsEl) return;
		optionsEl.innerHTML = options.length
			? options
					.map(
						(item) =>
							`<li><button type="button" class="tyre-search__list-item" data-tyre-option="${String(item).replace(/"/g, '&quot;')}">${item}</button></li>`
					)
					.join('')
			: `<li class="tyre-search__empty">${copy.noOptions}</li>`;
	};

	const resetWizard = (mode) => {
		state.mode = mode === 'size' ? 'size' : 'car';
		state.step = 0;
		state.choices = [];
		state.result = null;
		tabs.forEach((tab) => {
			const active = tab.dataset.searchTab === state.mode;
			tab.classList.toggle('is-active', active);
			tab.setAttribute('aria-selected', active ? 'true' : 'false');
		});
		renderStep();
	};

	const goBack = () => {
		if (state.result) {
			state.result = null;
			renderStep();
			return;
		}
		if (state.step === 0) return;
		state.choices.pop();
		state.step -= 1;
		renderStep();
	};

	const jumpToChip = (index) => {
		state.choices = state.choices.slice(0, index);
		state.step = index;
		state.result = null;
		renderStep();
	};

	const selectOption = (value) => {
		const lastIndex = totalSteps() - 1;
		if (state.step >= lastIndex) {
			finishSearch(value);
			return;
		}
		state.choices[state.step] = value;
		state.choices = state.choices.slice(0, state.step + 1);
		state.step += 1;
		renderStep();
	};

	const syncInstructionMode = () => {
		if (instructionsCar) instructionsCar.hidden = state.mode !== 'car';
		if (instructionsSize) instructionsSize.hidden = state.mode !== 'size';
	};

	const openInstructions = () => {
		syncInstructionMode();
		instructions?.removeAttribute('hidden');
	};

	const openTyreSearch = (mode) => {
		if (!tyreSearch) return;
		closeLang();
		resetWizard(mode || 'car');
		tyreSearch.hidden = false;
		requestAnimationFrame(() => tyreSearch.classList.add('is-open'));
		lockBody(true);
	};

	const closeTyreSearch = () => {
		if (!tyreSearch) return;
		tyreSearch.classList.remove('is-open');
		lockBody(false);
		instructions?.setAttribute('hidden', '');
		window.setTimeout(() => {
			tyreSearch.hidden = true;
		}, 320);
	};

	openButtons.forEach((btn) => {
		btn.addEventListener('click', () => {
			openTyreSearch(btn.getAttribute('data-tyre-search-open') || 'car');
		});
	});
	closeButtons.forEach((btn) => btn.addEventListener('click', closeTyreSearch));
	backBtn?.addEventListener('click', goBack);

	tabs.forEach((tab) => {
		tab.addEventListener('click', () => resetWizard(tab.dataset.searchTab));
	});

	filterInput?.addEventListener('input', filterOptions);

	optionsEl?.addEventListener('click', (event) => {
		const btn = event.target.closest('[data-tyre-option]');
		if (!btn) return;
		selectOption(btn.getAttribute('data-tyre-option') || '');
	});

	selectedEl?.addEventListener('click', (event) => {
		const chip = event.target.closest('[data-tyre-chip]');
		if (!chip) return;
		jumpToChip(Number(chip.getAttribute('data-tyre-chip')));
	});

	document.querySelectorAll('[data-instructions-open]').forEach((btn) => {
		btn.addEventListener('click', openInstructions);
	});
	document.querySelector('[data-instructions-close]')?.addEventListener('click', () => {
		instructions?.setAttribute('hidden', '');
	});

	/* Site keyword search modal + redirect */
	const siteSearchModal = document.querySelector('[data-site-search-modal]');
	const siteSearchOpeners = document.querySelectorAll('[data-site-search-open]');
	const siteSearchInput = siteSearchModal?.querySelector('[data-site-search-input], [name="q"]');

	const siteSearchTarget = () => {
		if (window.yokohamaAsia && window.yokohamaAsia.siteSearchUrl) {
			return window.yokohamaAsia.siteSearchUrl;
		}
		return 'preview-search';
	};

	const setSiteSearchExpanded = (open) => {
		siteSearchOpeners.forEach((btn) => {
			btn.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	};

	const openSiteSearch = () => {
		if (!siteSearchModal) return;
		siteSearchModal.hidden = false;
		setSiteSearchExpanded(true);
		lockBody(true);
		window.setTimeout(() => siteSearchInput?.focus(), 30);
	};

	const closeSiteSearch = () => {
		if (!siteSearchModal || siteSearchModal.hidden) return;
		siteSearchModal.hidden = true;
		setSiteSearchExpanded(false);
		if (!document.querySelector('[data-tyre-search]:not([hidden])')) {
			lockBody(false);
		}
	};

	siteSearchOpeners.forEach((btn) => {
		btn.addEventListener('click', () => {
			if (siteSearchModal && !siteSearchModal.hidden) closeSiteSearch();
			else openSiteSearch();
		});
	});

	siteSearchModal?.querySelectorAll('[data-site-search-close]').forEach((el) => {
		el.addEventListener('click', closeSiteSearch);
	});

	document.querySelectorAll('[data-site-search]').forEach((form) => {
		form.addEventListener('submit', (event) => {
			event.preventDefault();
			const input = form.querySelector('[name="q"]');
			const q = String(input?.value || '').trim();
			if (!q) {
				input?.focus();
				return;
			}

			const url = new URL(siteSearchTarget(), window.location.href);
			url.searchParams.set('q', q);

			const currentMarket = new URLSearchParams(window.location.search).get('market');
			const market = currentMarket || (window.yokohamaSite && window.yokohamaSite.market);
			if (market && market !== 'th') url.searchParams.set('market', market);

			window.location.assign(url.toString());
		});
	});

	document.addEventListener('keydown', (event) => {
		if (event.key !== 'Escape') return;
		if (siteSearchModal && !siteSearchModal.hidden) {
			closeSiteSearch();
			return;
		}
		if (instructions && !instructions.hasAttribute('hidden')) {
			instructions.setAttribute('hidden', '');
			return;
		}
		closeTyreSearch();
		closeLang();
	});

	/* Re-open wizard after "Edit selection" from results page */
	const reopenMode = sessionStorage.getItem('yaOpenTyreSearch');
	if (reopenMode) {
		sessionStorage.removeItem('yaOpenTyreSearch');
		window.setTimeout(() => openTyreSearch(reopenMode), 250);
	}

	/* Families scroll reveal — enter forward; reverse out when scrolling up */
	const familyRows = [...document.querySelectorAll('.family-row')];
	if (familyRows.length) {
		const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		if (reduceMotion || !('IntersectionObserver' in window)) {
			familyRows.forEach((row) => row.classList.add('is-inview'));
		} else {
			const familyObserver = new IntersectionObserver(
				(entries) => {
					entries.forEach((entry) => {
						if (entry.isIntersecting) {
							entry.target.classList.add('is-inview');
							return;
						}
						/* Left via bottom of viewport = user scrolled up → reverse out */
						if (entry.boundingClientRect.top > 0) {
							entry.target.classList.remove('is-inview');
						}
					});
				},
				{
					threshold: 0.28,
					rootMargin: '0px 0px -10% 0px',
				}
			);
			familyRows.forEach((row) => familyObserver.observe(row));
		}
	}
})();