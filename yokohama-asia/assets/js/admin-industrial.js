(() => {
	const tableBody = document.querySelector('[data-ya-industrial-rows="links"]');
	const addBtn = document.querySelector('[data-ya-industrial-add="links"]');
	const template = document.getElementById('ya-industrial-template-links');

	if (!tableBody || !addBtn || !template) {
		return;
	}

	const ensureOneRow = () => {
		if (tableBody.querySelectorAll('[data-ya-industrial-row]').length === 0) {
			tableBody.appendChild(template.content.cloneNode(true));
		}
	};

	addBtn.addEventListener('click', () => {
		tableBody.appendChild(template.content.cloneNode(true));
		const input = tableBody.querySelector('[data-ya-industrial-row]:last-child input');
		if (input) {
			input.focus();
		}
	});

	tableBody.addEventListener('click', (event) => {
		const target = event.target;
		if (!(target instanceof Element)) {
			return;
		}
		const removeBtn = target.closest('[data-ya-industrial-remove]');
		if (!removeBtn) {
			return;
		}
		const row = removeBtn.closest('[data-ya-industrial-row]');
		if (row) {
			row.remove();
		}
		ensureOneRow();
	});
})();
