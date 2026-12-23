(function () {
	'use strict';

	const map = window.yokohamaAsiaDealerProvinces || {};
	const labels = window.yokohamaAsiaDealerCountryLabels || {};

	function fillSelect(selectEl, codes, current, placeholder) {
		const groups = [];
		const seen = new Set();

		codes.forEach((code) => {
			const list = Array.isArray(map[code]) ? map[code] : [];
			if (!list.length) {
				return;
			}
			groups.push({
				code: code,
				label: labels[code] || code.toUpperCase(),
				items: list,
			});
			list.forEach((name) => seen.add(name));
		});

		if (current && !seen.has(current)) {
			groups.unshift({
				code: '_current',
				label: '',
				items: [current],
			});
		}

		selectEl.innerHTML = '';
		const empty = document.createElement('option');
		empty.value = '';
		empty.textContent = placeholder;
		selectEl.appendChild(empty);

		const showGroups = groups.filter((g) => g.code !== '_current').length > 1;
		groups.forEach((group) => {
			const parent =
				group.label && showGroups ? document.createElement('optgroup') : selectEl;
			if (group.label && showGroups) {
				parent.label = group.label;
				selectEl.appendChild(parent);
			}
			group.items.forEach((name) => {
				const opt = document.createElement('option');
				opt.value = name;
				opt.textContent = name;
				if (name === current) {
					opt.selected = true;
				}
				parent.appendChild(opt);
			});
		});

		if (current && selectEl.value !== current) {
			selectEl.value = current;
		}
	}

	function initEditForm() {
		const selectEl = document.getElementById('ya_province');
		const countryInputs = document.querySelectorAll('input[name="ya_countries[]"]');
		if (!selectEl || !countryInputs.length) {
			return;
		}

		const placeholder = selectEl.getAttribute('data-placeholder') || '—';
		let current = String(selectEl.getAttribute('data-current') || selectEl.value || '').trim();

		function selectedCountries() {
			return Array.from(countryInputs)
				.filter((el) => el.checked)
				.map((el) => String(el.value || '').toLowerCase());
		}

		function rebuild() {
			fillSelect(selectEl, selectedCountries(), current, placeholder);
		}

		countryInputs.forEach((el) => el.addEventListener('change', rebuild));
		selectEl.addEventListener('change', () => {
			current = String(selectEl.value || '').trim();
		});
		rebuild();
	}

	function initListFilter() {
		const countryEl = document.getElementById('ya_dealer_country_filter');
		const provinceEl = document.getElementById('ya_dealer_province_filter');
		if (!countryEl || !provinceEl) {
			return;
		}

		const placeholder = provinceEl.options[0]
			? provinceEl.options[0].textContent
			: 'All provinces';
		let current = String(provinceEl.value || '').trim();

		function rebuild() {
			const code = String(countryEl.value || '').toLowerCase();
			const codes = code
				? [code]
				: Object.keys(labels).length
					? Object.keys(labels)
					: Object.keys(map);
			fillSelect(provinceEl, codes, current, placeholder);
		}

		countryEl.addEventListener('change', () => {
			current = '';
			rebuild();
		});
		provinceEl.addEventListener('change', () => {
			current = String(provinceEl.value || '').trim();
		});
	}

	initEditForm();
	initListFilter();
})();
