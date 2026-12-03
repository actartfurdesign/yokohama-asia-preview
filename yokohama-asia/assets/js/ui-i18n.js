(() => {
	'use strict';

	const site = window.yokohamaSite || { contentLang: 'th' };
	const contentLang = site.contentLang || 'th';

	const copies = {
		th: {
			navProducts: 'ผลิตภัณฑ์',
			navDealers: 'ตัวแทนจำหน่าย',
			navReviews: 'รีวิว',
			navNews: 'ข่าวสาร',
			navKnowledge: 'ความรู้',
			navAbout: 'เกี่ยวกับเรา',
			aboutYokohama: 'เกี่ยวกับโยโกฮาม่า',
			navSustainability: 'Sustainability',
			navCorporate: 'Corporate',
			navPartnerships: 'Partnerships',
			aboutMedia: 'สื่อ',
			aboutCareers: 'ร่วมงานกับเรา',
			aboutContact: 'ติดต่อเรา',
			familyAdvan: 'สมรรถนะสูงสำหรับการขับขี่ระดับพรีเมียม',
			familyGeolandar: 'ทนทาน มั่นใจ ทั้งในเมืองและนอกถนน',
			familyBluearth: 'นุ่มนวล ประหยัด สำหรับทุกวัน',
			familyIceguard: 'ยึดเกาะมั่นใจในสภาพหนาวและถนนลื่น',
			exploreProducts: 'สำรวจผลิตภัณฑ์',
			productLineup: 'ไลน์อัปผลิตภัณฑ์',
			productInfo: 'ข้อมูลผลิตภัณฑ์',
			navTyreRegulation: 'Tyre Regulation',
			productOem: 'ผลิตภัณฑ์ OEM',
			tyreRecommend: 'แนะนำยาง',
			findDealers: 'แผนที่ตัวแทนจำหน่าย',
			findTyres: 'ค้นหายาง',
			searchAria: 'ค้นหา',
			langPanelAria: 'เลือกภาษา',
			menuAria: 'เมนู',
			primaryNavAria: 'เมนูหลัก',
			skipLink: 'ข้ามไปยังเนื้อหา',
		},
		en: {
			navProducts: 'Products',
			navDealers: 'Dealers',
			navReviews: 'Reviews',
			navNews: 'News',
			navKnowledge: 'Knowledge',
			navAbout: 'About us',
			aboutYokohama: 'About Yokohama',
			navSustainability: 'Sustainability',
			navCorporate: 'Corporate',
			navPartnerships: 'Partnerships',
			aboutMedia: 'Media',
			aboutCareers: 'Careers',
			aboutContact: 'Contact us',
			familyAdvan: 'High performance for premium driving',
			familyGeolandar: 'Durable confidence on-road and off',
			familyBluearth: 'Smooth and efficient for everyday use',
			familyIceguard: 'Confident grip in cold and slippery conditions',
			exploreProducts: 'Explore products',
			productLineup: 'Product lineup',
			productInfo: 'Product information',
			navTyreRegulation: 'Tyre Regulation',
			productOem: 'OEM products',
			tyreRecommend: 'Tyre recommendation',
			findDealers: 'Find a dealer',
			findTyres: 'Tyre search',
			searchAria: 'Search',
			langPanelAria: 'Select language',
			menuAria: 'Menu',
			primaryNavAria: 'Primary navigation',
			skipLink: 'Skip to content',
		},
		vn: {
			navProducts: 'Sản phẩm',
			navDealers: 'Đại lý',
			navReviews: 'Đánh giá',
			navNews: 'Tin tức',
			navKnowledge: 'Kiến thức',
			navAbout: 'Về chúng tôi',
			aboutYokohama: 'Về Yokohama',
			navSustainability: 'Sustainability',
			navCorporate: 'Corporate',
			navPartnerships: 'Partnerships',
			aboutMedia: 'Truyền thông',
			aboutCareers: 'Tuyển dụng',
			aboutContact: 'Liên hệ',
			familyAdvan: 'Hiệu suất cao cho trải nghiệm lái cao cấp',
			familyGeolandar: 'Bền bỉ, tự tin trên đường và off-road',
			familyBluearth: 'Êm ái, tiết kiệm cho mọi ngày',
			familyIceguard: 'Bám đường vững chắc khi lạnh và trơn trượt',
			exploreProducts: 'Khám phá sản phẩm',
			productLineup: 'Dòng sản phẩm',
			productInfo: 'Thông tin sản phẩm',
			navTyreRegulation: 'Tyre Regulation',
			productOem: 'Sản phẩm OEM',
			tyreRecommend: 'Gợi ý lốp',
			findDealers: 'Tìm đại lý',
			findTyres: 'Tìm lốp',
			searchAria: 'Tìm kiếm',
			langPanelAria: 'Chọn ngôn ngữ',
			menuAria: 'Menu',
			primaryNavAria: 'Điều hướng chính',
			skipLink: 'Chuyển tới nội dung',
		},
	};

	const copy = copies[contentLang] || copies.en;
	window.yokohamaUiCopy = copy;

	const applyText = (root, selector, attr, setter) => {
		root.querySelectorAll(selector).forEach((el) => {
			const key = el.getAttribute(attr);
			if (key && typeof copy[key] === 'string') setter(el, copy[key]);
		});
	};

	window.yokohamaApplyHeaderI18n = (root = document) => {
		const scopes = [];
		const header = root.querySelector?.('[data-header]') || (root.matches?.('[data-header]') ? root : null);
		if (header) scopes.push(header);
		root.querySelectorAll?.('.skip-link[data-i18n], [data-lang-panel][data-i18n-aria]').forEach((el) => {
			scopes.push(el);
		});
		scopes.forEach((scope) => {
			if (scope.matches?.('[data-i18n]')) {
				const key = scope.getAttribute('data-i18n');
				if (key && typeof copy[key] === 'string') scope.textContent = copy[key];
			}
			if (scope.matches?.('[data-i18n-aria]')) {
				const key = scope.getAttribute('data-i18n-aria');
				if (key && typeof copy[key] === 'string') scope.setAttribute('aria-label', copy[key]);
			}
			applyText(scope, '[data-i18n]', 'data-i18n', (el, value) => {
				el.textContent = value;
			});
			applyText(scope, '[data-i18n-aria]', 'data-i18n-aria', (el, value) => {
				el.setAttribute('aria-label', value);
			});
		});
		return copy;
	};

	const bootApply = () => window.yokohamaApplyHeaderI18n(document);
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', bootApply, { once: true });
	} else {
		bootApply();
	}
})();
