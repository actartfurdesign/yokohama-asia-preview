(() => {
	'use strict';

	const root = document.querySelector('[data-career-page]');
	if (!root) return;

	const site = window.yokohamaSite || { contentLang: 'th' };
	const contentLang = site.contentLang || 'th';
	const data = window.yokohamaCareer || {};
	const localeCopy = (item) => (item && item.i18n && (item.i18n[contentLang] || item.i18n.en || item.i18n.th)) || {};
	const localeMap = (map) => (map && (map[contentLang] || map.en || map.th)) || '';
	const perPage = Number(data.perPage) || 12;
	const boot = window.yokohamaAsia || {};
	const pdpaUrl = boot.pdpaUrl || root.getAttribute('data-pdpa-url') || 'preview-pdpa';
	const ajaxUrl = boot.ajaxUrl || '';
	const nonce = boot.careerNonce || '';
	const recaptchaSiteKey = boot.recaptchaSiteKey || '6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI';

	const copies = {
		th: {
			pageTitle: 'ร่วมงานกับเรา — โยโกฮาม่า เอเชีย',
			home: 'หน้าแรก',
			about: 'เกี่ยวกับเรา',
			navCareers: 'ร่วมงานกับเรา',
			heroEyebrow: 'Careers',
			heroTitle: 'ร่วมสร้างประสบการณ์การขับขี่ที่ดีขึ้น',
			heroLead: 'สำรวจวัฒนธรรมการทำงานและตำแหน่งที่เปิดรับ',
			jobsEyebrow: 'Open roles',
			jobsTitle: 'ตำแหน่งงานที่เปิดรับ',
			jobsLead: 'คลิกเพื่อดูรายละเอียดงาน — แสดง 12 ตำแหน่งต่อหน้า',
			posted: 'วันที่ประกาศ',
			location: 'สถานที่',
			type: 'ประเภท',
			responsibilities: 'หน้าที่ความรับผิดชอบ',
			requirements: 'คุณสมบัติ',
			benefits: 'สวัสดิการ',
			apply: 'สมัครงาน',
			empty: 'ยังไม่มีตำแหน่งเปิดรับ',
			prev: 'ก่อนหน้า',
			next: 'ถัดไป',
			pageOf: 'หน้า %1 จาก %2',
			formTitle: 'แบบฟอร์มสมัครงาน',
			formClose: 'ปิด',
			position: 'ตำแหน่งงานที่สมัคร',
			name: 'ชื่อ-นามสกุล',
			phone: 'เบอร์ติดต่อ',
			email: 'อีเมล',
			cv: 'แนบไฟล์ CV (.pdf)',
			cvHint: 'อัปโหลดได้ 1 ไฟล์ เฉพาะ PDF',
			message: 'รายละเอียดเพิ่มเติม',
			pdpaLabel: 'ข้าพเจ้ายินยอมตามนโยบายคุ้มครองข้อมูลส่วนบุคคล (PDPA)',
			pdpaRead: 'อ่านรายละเอียดเพิ่มเติม',
			submit: 'สมัครงาน',
			sending: 'กำลังส่ง...',
			success: 'ส่งใบสมัครเรียบร้อย ระบบได้บันทึกและจะส่งอีเมลยืนยันให้ผู้สมัครกับผู้ดูแลระบบ',
			errorRequired: 'กรุณากรอกข้อมูลที่จำเป็นให้ครบ',
			errorPdf: 'กรุณาแนบไฟล์ CV รูปแบบ PDF เท่านั้น',
			errorPdpa: 'กรุณายอมรับ PDPA ก่อนสมัคร',
			errorCaptcha: 'กรุณายืนยัน reCAPTCHA',
			errorGeneric: 'ส่งใบสมัครไม่สำเร็จ กรุณาลองใหม่',
			demoNote: 'โหมด preview: ตรวจฟอร์มฝั่งหน้าเว็บแล้ว — อีเมล/หลังบ้านทำงานเมื่อติดตั้งบน WordPress',
		},
		en: {
			pageTitle: 'Careers — Yokohama Asia',
			home: 'Home',
			about: 'About us',
			navCareers: 'Careers',
			heroEyebrow: 'Careers',
			heroTitle: 'Help build better driving experiences',
			heroLead: 'Explore our work culture and open roles',
			jobsEyebrow: 'Open roles',
			jobsTitle: 'Open positions',
			jobsLead: 'Click to expand job details — 12 roles per page',
			posted: 'Posted',
			location: 'Location',
			type: 'Type',
			responsibilities: 'Responsibilities',
			requirements: 'Requirements',
			benefits: 'Benefits',
			apply: 'Apply',
			empty: 'No open roles right now',
			prev: 'Previous',
			next: 'Next',
			pageOf: 'Page %1 of %2',
			formTitle: 'Job application form',
			formClose: 'Close',
			position: 'Position applying for',
			name: 'Full name',
			phone: 'Phone',
			email: 'Email',
			cv: 'Attach CV (.pdf)',
			cvHint: 'One PDF file only',
			message: 'Additional details',
			pdpaLabel: 'I agree to the Personal Data Protection policy (PDPA)',
			pdpaRead: 'Read more details',
			submit: 'Apply now',
			sending: 'Submitting...',
			success: 'Application submitted. Confirmation emails will go to the applicant and admin, and the record is saved in the backend.',
			errorRequired: 'Please fill in all required fields',
			errorPdf: 'Please attach a PDF CV only',
			errorPdpa: 'Please accept the PDPA before applying',
			errorCaptcha: 'Please complete reCAPTCHA',
			errorGeneric: 'Could not submit. Please try again',
			demoNote: 'Preview mode: front-end validation only — email/backend run on WordPress',
		},
		vn: {
			pageTitle: 'Tuyển dụng — Yokohama Asia',
			home: 'Trang chủ',
			about: 'Về chúng tôi',
			navCareers: 'Tuyển dụng',
			heroEyebrow: 'Careers',
			heroTitle: 'Cùng tạo trải nghiệm lái tốt hơn',
			heroLead: 'Khám phá văn hóa làm việc và vị trí đang tuyển',
			jobsEyebrow: 'Open roles',
			jobsTitle: 'Vị trí đang tuyển',
			jobsLead: 'Nhấn để xem chi tiết — 12 vị trí mỗi trang',
			posted: 'Ngày đăng',
			location: 'Địa điểm',
			type: 'Loại hình',
			responsibilities: 'Trách nhiệm',
			requirements: 'Yêu cầu',
			benefits: 'Phúc lợi',
			apply: 'Ứng tuyển',
			empty: 'Hiện chưa có vị trí mở',
			prev: 'Trước',
			next: 'Sau',
			pageOf: 'Trang %1 / %2',
			formTitle: 'Form ứng tuyển',
			formClose: 'Đóng',
			position: 'Vị trí ứng tuyển',
			name: 'Họ và tên',
			phone: 'Số điện thoại',
			email: 'Email',
			cv: 'Đính kèm CV (.pdf)',
			cvHint: 'Chỉ 1 file PDF',
			message: 'Chi tiết thêm',
			pdpaLabel: 'Tôi đồng ý với chính sách bảo vệ dữ liệu cá nhân (PDPA)',
			pdpaRead: 'Đọc chi tiết thêm',
			submit: 'Ứng tuyển',
			sending: 'Đang gửi...',
			success: 'Đã gửi hồ sơ. Email xác nhận sẽ gửi tới ứng viên và quản trị, đồng thời lưu vào hệ thống.',
			errorRequired: 'Vui lòng điền đủ thông tin bắt buộc',
			errorPdf: 'Vui lòng đính kèm CV định dạng PDF',
			errorPdpa: 'Vui lòng chấp nhận PDPA trước khi ứng tuyển',
			errorCaptcha: 'Vui lòng xác nhận reCAPTCHA',
			errorGeneric: 'Gửi không thành công, vui lòng thử lại',
			demoNote: 'Chế độ preview: chỉ kiểm tra form — email/backend chạy trên WordPress',
		},
	};
	const copy = copies[contentLang] || copies.en;

	const escapeHtml = (value) =>
		String(value || '')
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;');

	const nl2br = (value) =>
		escapeHtml(value)
			.split(/\n+/)
			.map((line) => `<p>${line}</p>`)
			.join('');

	document.title = copy.pageTitle;
	root.querySelectorAll('[data-i18n]').forEach((el) => {
		const key = el.getAttribute('data-i18n');
		if (key && typeof copy[key] === 'string') el.textContent = copy[key];
	});

	const hero = root.querySelector('[data-career-hero]');
	const heroMedia = root.querySelector('[data-career-hero-media]');
	if (hero && heroMedia && data.hero) {
		const mode = data.hero.mode === 'video' ? 'video' : 'image';
		hero.dataset.mode = mode;
		if (mode === 'video') {
			heroMedia.innerHTML = `<iframe src="${escapeHtml(data.hero.video)}" title="Yokohama Careers" loading="eager" allow="autoplay; encrypted-media; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin" tabindex="-1"></iframe>`;
		} else {
			heroMedia.style.backgroundImage = `url('${data.hero.image}')`;
		}
	}

	const about = data.about || {};
	const aboutText = localeCopy(about);
	const aboutTitle = root.querySelector('[data-career-about-title]');
	const aboutBody = root.querySelector('[data-career-about-text]');
	const aboutEyebrow = root.querySelector('[data-i18n="aboutEyebrow"]');
	if (aboutEyebrow && aboutText.eyebrow) aboutEyebrow.textContent = aboutText.eyebrow;
	if (aboutTitle) aboutTitle.textContent = aboutText.title || '';
	if (aboutBody) aboutBody.textContent = aboutText.text || '';
	const pointsMount = root.querySelector('[data-career-points]');
	if (pointsMount && Array.isArray(about.points)) {
		pointsMount.innerHTML = about.points
			.map((item) => {
				const text = localeCopy(item);
				return `<article class="career-point">
					<h3 class="career-point__title">${escapeHtml(text.title)}</h3>
					<p class="career-point__text">${escapeHtml(text.text)}</p>
				</article>`;
			})
			.join('');
	}

	const jobs = (Array.isArray(data.jobs) ? data.jobs.slice() : []).sort((a, b) =>
		String(b.postedAt || '').localeCompare(String(a.postedAt || ''))
	);
	let page = 1;
	const listMount = root.querySelector('[data-career-jobs]');
	const pagerMount = root.querySelector('[data-career-pager]');
	const totalPages = Math.max(1, Math.ceil(jobs.length / perPage));

	const renderJobs = () => {
		if (!listMount) return;
		if (!jobs.length) {
			listMount.innerHTML = `<p class="career-empty">${escapeHtml(copy.empty)}</p>`;
			if (pagerMount) pagerMount.innerHTML = '';
			return;
		}
		const start = (page - 1) * perPage;
		const slice = jobs.slice(start, start + perPage);
		listMount.innerHTML = slice
			.map((job) => {
				const text = localeCopy(job);
				return `<article class="career-job" data-job-id="${escapeHtml(job.id)}">
					<button type="button" class="career-job__toggle" data-job-toggle aria-expanded="false">
						<span class="career-job__main">
							<span class="career-job__title">${escapeHtml(text.title)}</span>
							<span class="career-job__meta">
								<span><strong>${escapeHtml(copy.posted)}:</strong> ${escapeHtml(job.postedAt)}</span>
								<span><strong>${escapeHtml(copy.location)}:</strong> ${escapeHtml(localeMap(job.location))}</span>
							</span>
						</span>
						<span class="career-job__chevron" aria-hidden="true"></span>
					</button>
					<div class="career-job__panel" hidden>
						<p class="career-job__excerpt">${escapeHtml(text.excerpt)}</p>
						<p class="career-job__type"><strong>${escapeHtml(copy.type)}:</strong> ${escapeHtml(localeMap(job.type))}</p>
						<div class="career-job__block">
							<h3>${escapeHtml(copy.responsibilities)}</h3>
							${nl2br(text.responsibilities)}
						</div>
						<div class="career-job__block">
							<h3>${escapeHtml(copy.requirements)}</h3>
							${nl2br(text.requirements)}
						</div>
						<div class="career-job__block">
							<h3>${escapeHtml(copy.benefits)}</h3>
							${nl2br(text.benefits)}
						</div>
						<button type="button" class="btn btn--primary" data-job-apply data-job-id="${escapeHtml(job.id)}">${escapeHtml(copy.apply)}</button>
					</div>
				</article>`;
			})
			.join('');

		if (pagerMount) {
			pagerMount.hidden = totalPages <= 1;
			pagerMount.innerHTML = `
				<button type="button" class="btn btn--light btn--small" data-page-prev ${page <= 1 ? 'disabled' : ''}>${escapeHtml(copy.prev)}</button>
				<span class="career-pager__status">${escapeHtml(copy.pageOf.replace('%1', String(page)).replace('%2', String(totalPages)))}</span>
				<button type="button" class="btn btn--light btn--small" data-page-next ${page >= totalPages ? 'disabled' : ''}>${escapeHtml(copy.next)}</button>`;
		}
	};

	listMount?.addEventListener('click', (event) => {
		const toggle = event.target.closest('[data-job-toggle]');
		if (toggle) {
			const job = toggle.closest('.career-job');
			const panel = job?.querySelector('.career-job__panel');
			const open = toggle.getAttribute('aria-expanded') === 'true';
			toggle.setAttribute('aria-expanded', open ? 'false' : 'true');
			if (panel) panel.hidden = open;
			job?.classList.toggle('is-open', !open);
			return;
		}
		const applyBtn = event.target.closest('[data-job-apply]');
		if (applyBtn) {
			openForm(applyBtn.getAttribute('data-job-id') || '');
		}
	});

	pagerMount?.addEventListener('click', (event) => {
		if (event.target.closest('[data-page-prev]') && page > 1) {
			page -= 1;
			renderJobs();
			listMount?.scrollIntoView({ behavior: 'smooth', block: 'start' });
		}
		if (event.target.closest('[data-page-next]') && page < totalPages) {
			page += 1;
			renderJobs();
			listMount?.scrollIntoView({ behavior: 'smooth', block: 'start' });
		}
	});

	renderJobs();

	const modal = root.querySelector('[data-career-modal]');
	const form = root.querySelector('[data-career-form]');
	const positionInput = root.querySelector('[data-career-position]');
	const positionIdInput = root.querySelector('[data-career-position-id]');
	const fileInput = root.querySelector('[data-career-cv]');
	const fileName = root.querySelector('[data-career-cv-name]');
	const errorBox = root.querySelector('[data-career-form-error]');
	const successBox = root.querySelector('[data-career-form-success]');
	const submitBtn = root.querySelector('[data-career-submit]');
	const captchaMount = root.querySelector('[data-career-recaptcha]');
	let captchaWidgetId = null;
	let captchaReady = false;

	const setFormMessage = (type, message) => {
		if (errorBox) {
			errorBox.hidden = type !== 'error';
			if (type === 'error') errorBox.textContent = message;
		}
		if (successBox) {
			successBox.hidden = type !== 'success';
			if (type === 'success') successBox.textContent = message;
		}
	};

	const loadRecaptcha = () =>
		new Promise((resolve) => {
			if (window.grecaptcha && captchaMount) {
				resolve();
				return;
			}
			const existing = document.querySelector('script[data-career-recaptcha]');
			if (existing) {
				existing.addEventListener('load', () => resolve());
				return;
			}
			const script = document.createElement('script');
			script.src = 'https://www.google.com/recaptcha/api.js?render=explicit';
			script.async = true;
			script.defer = true;
			script.dataset.careerRecaptcha = '1';
			script.onload = () => resolve();
			script.onerror = () => resolve();
			document.head.appendChild(script);
		});

	const renderCaptcha = async () => {
		await loadRecaptcha();
		if (!captchaMount || !window.grecaptcha) return;
		window.grecaptcha.ready(() => {
			if (captchaWidgetId !== null) {
				window.grecaptcha.reset(captchaWidgetId);
				return;
			}
			captchaWidgetId = window.grecaptcha.render(captchaMount, {
				sitekey: recaptchaSiteKey,
			});
			captchaReady = true;
		});
	};

	const openForm = (jobId) => {
		const job = jobs.find((item) => item.id === jobId) || jobs[0];
		if (!job || !modal || !form) return;
		const text = localeCopy(job);
		if (positionInput) positionInput.value = text.title || '';
		if (positionIdInput) positionIdInput.value = job.id || '';
		form.reset();
		if (positionInput) positionInput.value = text.title || '';
		if (positionIdInput) positionIdInput.value = job.id || '';
		if (fileName) fileName.textContent = '';
		setFormMessage('', '');
		modal.hidden = false;
		document.body.classList.add('is-locked');
		renderCaptcha();
	};

	const closeForm = () => {
		if (!modal) return;
		modal.hidden = true;
		document.body.classList.remove('is-locked');
	};

	root.querySelectorAll('[data-career-modal-close]').forEach((el) => {
		el.addEventListener('click', closeForm);
	});

	fileInput?.addEventListener('change', () => {
		const file = fileInput.files && fileInput.files[0];
		if (fileName) fileName.textContent = file ? file.name : '';
	});

	const pdpaLink = root.querySelector('[data-career-pdpa-link]');
	if (pdpaLink) {
		pdpaLink.setAttribute('href', pdpaUrl);
		pdpaLink.setAttribute('target', '_blank');
		pdpaLink.setAttribute('rel', 'noopener noreferrer');
	}

	form?.addEventListener('submit', async (event) => {
		event.preventDefault();
		setFormMessage('', '');

		const formData = new FormData(form);
		const name = String(formData.get('name') || '').trim();
		const phone = String(formData.get('phone') || '').trim();
		const email = String(formData.get('email') || '').trim();
		const message = String(formData.get('message') || '').trim();
		const position = String(formData.get('position') || '').trim();
		const positionId = String(formData.get('position_id') || '').trim();
		const pdpa = form.querySelector('[name="pdpa"]');
		const file = fileInput?.files && fileInput.files[0];

		if (!name || !phone || !email || !position) {
			setFormMessage('error', copy.errorRequired);
			return;
		}
		if (!file || file.type !== 'application/pdf') {
			setFormMessage('error', copy.errorPdf);
			return;
		}
		if (!pdpa?.checked) {
			setFormMessage('error', copy.errorPdpa);
			return;
		}

		let captchaToken = '';
		if (window.grecaptcha && captchaWidgetId !== null) {
			captchaToken = window.grecaptcha.getResponse(captchaWidgetId) || '';
		}
		if (captchaReady && !captchaToken) {
			setFormMessage('error', copy.errorCaptcha);
			return;
		}

		if (submitBtn) {
			submitBtn.disabled = true;
			submitBtn.textContent = copy.sending;
		}

		formData.set('action', 'yokohama_asia_career_apply');
		formData.set('nonce', nonce);
		formData.set('position', position);
		formData.set('position_id', positionId);
		formData.set('name', name);
		formData.set('phone', phone);
		formData.set('email', email);
		formData.set('message', message);
		formData.set('g-recaptcha-response', captchaToken);

		try {
			if (!ajaxUrl) {
				await new Promise((resolve) => setTimeout(resolve, 500));
				setFormMessage('success', `${copy.success} (${copy.demoNote})`);
				form.reset();
				if (positionInput) positionInput.value = position;
				if (positionIdInput) positionIdInput.value = positionId;
				if (fileName) fileName.textContent = '';
				if (window.grecaptcha && captchaWidgetId !== null) window.grecaptcha.reset(captchaWidgetId);
			} else {
				const response = await fetch(ajaxUrl, { method: 'POST', body: formData, credentials: 'same-origin' });
				const json = await response.json();
				if (!json || !json.success) {
					throw new Error((json && json.data && json.data.message) || copy.errorGeneric);
				}
				setFormMessage('success', copy.success);
				form.reset();
				if (positionInput) positionInput.value = position;
				if (positionIdInput) positionIdInput.value = positionId;
				if (fileName) fileName.textContent = '';
				if (window.grecaptcha && captchaWidgetId !== null) window.grecaptcha.reset(captchaWidgetId);
			}
		} catch (error) {
			setFormMessage('error', error.message || copy.errorGeneric);
		} finally {
			if (submitBtn) {
				submitBtn.disabled = false;
				submitBtn.textContent = copy.submit;
			}
		}
	});
})();
