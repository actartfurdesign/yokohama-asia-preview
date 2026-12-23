(() => {
	const bindRepeater = (key) => {
		const tableBody = document.querySelector(`[data-ya-footer-rows="${key}"]`);
		const addBtn = document.querySelector(`[data-ya-footer-add="${key}"]`);
		const template = document.getElementById(`ya-footer-template-${key}`);

		if (!tableBody || !addBtn || !template) {
			return;
		}

		const ensureOneRow = () => {
			if (tableBody.querySelectorAll('[data-ya-footer-row]').length === 0) {
				tableBody.appendChild(template.content.cloneNode(true));
			}
		};

		addBtn.addEventListener('click', () => {
			tableBody.appendChild(template.content.cloneNode(true));
			const input = tableBody.querySelector('[data-ya-footer-row]:last-child input, [data-ya-footer-row]:last-child select');
			if (input) {
				input.focus();
			}
		});

		tableBody.addEventListener('click', (event) => {
			const target = event.target;
			if (!(target instanceof Element)) {
				return;
			}
			const removeBtn = target.closest('[data-ya-footer-remove]');
			if (!removeBtn) {
				return;
			}
			const row = removeBtn.closest('[data-ya-footer-row]');
			if (row) {
				row.remove();
			}
			ensureOneRow();
		});
	};

	['tyres_for', 'families', 'company', 'social'].forEach(bindRepeater);
})();
