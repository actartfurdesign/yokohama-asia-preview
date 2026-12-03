(() => {
	'use strict';

	const jobsSeed = [
		['job-mkt-th', '2026-11-28', 'Bangkok, Thailand', 'Marketing Manager', 'วางแผนแคมเปญและสื่อสารแบรนด์ในตลาดไทย'],
		['job-sales-vn', '2026-11-22', 'Ho Chi Minh City, Vietnam', 'Sales Executive', 'ดูแลความสัมพันธ์ตัวแทนจำหน่ายและเป้าหมายยอดขาย'],
		['job-cs-my', '2026-11-18', 'Kuala Lumpur, Malaysia', 'Customer Service Specialist', 'ดูแลคำถามลูกค้าและประสานงานหลังการขาย'],
		['job-prod-th', '2026-11-12', 'Bangkok, Thailand', 'Product Specialist', 'สนับสนุนข้อมูลผลิตภัณฑ์และการอบรมตัวแทน'],
		['job-hr-ph', '2026-11-05', 'Manila, Philippines', 'HR Generalist', 'สรรหาและดูแลพนักงานในตลาดฟิลิปปินส์'],
		['job-digi-th', '2026-10-29', 'Bangkok, Thailand', 'Digital Marketing Executive', 'ดูแลคอนเทนต์และแคมเปญดิจิทัล'],
		['job-log-my', '2026-10-21', 'Kuala Lumpur, Malaysia', 'Logistics Coordinator', 'ประสานงานสต็อกและการจัดส่งในภูมิภาค'],
		['job-tech-vn', '2026-10-14', 'Hanoi, Vietnam', 'Technical Support Engineer', 'ให้คำปรึกษาทางเทคนิคด้านผลิตภัณฑ์ยาง'],
		['job-brand-th', '2026-10-07', 'Bangkok, Thailand', 'Brand Designer', 'ออกแบบสื่อแบรนด์สำหรับตลาดเอเชีย'],
		['job-fin-ph', '2026-09-30', 'Manila, Philippines', 'Finance Analyst', 'วิเคราะห์ข้อมูลการเงินและการพยากรณ์'],
		['job-ops-my', '2026-09-22', 'Penang, Malaysia', 'Operations Supervisor', 'ดูแลกระบวนการปฏิบัติการในคลังและสนาม'],
		['job-pr-th', '2026-09-15', 'Bangkok, Thailand', 'PR & Communications Officer', 'สื่อสารองค์กรและกิจกรรมพันธมิตร'],
		['job-qa-vn', '2026-09-08', 'Ho Chi Minh City, Vietnam', 'Quality Assurance Officer', 'ตรวจสอบมาตรฐานคุณภาพและการรายงาน'],
		['job-it-th', '2026-08-28', 'Bangkok, Thailand', 'IT Support Specialist', 'ดูแลระบบภายในและการสนับสนุนผู้ใช้งาน'],
		['job-train-ph', '2026-08-18', 'Cebu, Philippines', 'Training Coordinator', 'จัดอบรมผลิตภัณฑ์ให้ทีมขายและดีลเลอร์'],
	];

	const jobs = jobsSeed.map(([id, date, locationEn, titleEn, excerptTh], index) => {
		const locationTh = locationEn
			.replace('Bangkok, Thailand', 'กรุงเทพฯ, ไทย')
			.replace('Ho Chi Minh City, Vietnam', 'โฮจิมินห์, เวียดนาม')
			.replace('Hanoi, Vietnam', 'ฮานอย, เวียดนาม')
			.replace('Kuala Lumpur, Malaysia', 'กัวลาลัมเปอร์, มาเลเซีย')
			.replace('Penang, Malaysia', 'ปีนัง, มาเลเซีย')
			.replace('Manila, Philippines', 'มะนิลา, ฟิลิปปินส์')
			.replace('Cebu, Philippines', 'เซบู, ฟิลิปปินส์');
		const locationVn = locationEn
			.replace('Bangkok, Thailand', 'Bangkok, Thái Lan')
			.replace('Ho Chi Minh City, Vietnam', 'TP. Hồ Chí Minh, Việt Nam')
			.replace('Hanoi, Vietnam', 'Hà Nội, Việt Nam')
			.replace('Kuala Lumpur, Malaysia', 'Kuala Lumpur, Malaysia')
			.replace('Penang, Malaysia', 'Penang, Malaysia')
			.replace('Manila, Philippines', 'Manila, Philippines')
			.replace('Cebu, Philippines', 'Cebu, Philippines');

		return {
			id,
			postedAt: date,
			type: { th: 'เต็มเวลา', en: 'Full-time', vn: 'Toàn thời gian' },
			location: { th: locationTh, en: locationEn, vn: locationVn },
			i18n: {
				th: {
					title: titleEn,
					excerpt: excerptTh,
					responsibilities:
						'• วางแผนและดำเนินงานตามเป้าหมายของทีม\n• ประสานงานกับทีมภูมิภาคและพันธมิตร\n• รายงานผลและปรับปรุงกระบวนการอย่างต่อเนื่อง',
					requirements:
						'• มีประสบการณ์ที่เกี่ยวข้องอย่างน้อย 2–5 ปี\n• สื่อสารภาษาไทย/อังกฤษได้ดี\n• มีความรับผิดชอบและทำงานเป็นทีมได้',
					benefits:
						'• แพ็กเกจค่าตอบแทนแข่งขันได้\n• สิทธิประโยชน์ตามสวัสดิการบริษัท\n• โอกาสเติบโตในเครือข่ายเอเชีย',
				},
				en: {
					title: titleEn,
					excerpt: excerptTh,
					responsibilities:
						'• Plan and execute work against team goals\n• Collaborate with regional teams and partners\n• Report outcomes and improve processes continuously',
					requirements:
						'• 2–5 years of relevant experience\n• Strong Thai/English communication\n• Ownership mindset and teamwork',
					benefits:
						'• Competitive compensation package\n• Company benefits\n• Growth opportunities across Asia',
				},
				vn: {
					title: titleEn,
					excerpt: excerptTh,
					responsibilities:
						'• Lập kế hoạch và triển khai theo mục tiêu đội ngũ\n• Phối hợp với đội khu vực và đối tác\n• Báo cáo kết quả và cải tiến quy trình liên tục',
					requirements:
						'• 2–5 năm kinh nghiệm liên quan\n• Giao tiếp Thái/Anh tốt\n• Có trách nhiệm và làm việc nhóm tốt',
					benefits:
						'• Đãi ngộ cạnh tranh\n• Phúc lợi công ty\n• Cơ hội phát triển trong mạng lưới châu Á',
				},
			},
			_sort: index,
		};
	});

	window.yokohamaCareer = {
		hero: {
			mode: 'image',
			image:
				'https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1800&q=80',
			video: 'https://www.youtube.com/embed/aqz-KE-bpKQ?autoplay=1&mute=1&controls=0&loop=1&playlist=aqz-KE-bpKQ',
		},
		perPage: 12,
		about: {
			i18n: {
				th: {
					eyebrow: 'Life at Yokohama',
					title: 'วัฒนธรรมการทำงานที่มุ่งสมรรถนะและความร่วมมือ',
					text: 'ที่โยโกฮาม่าเอเชีย เราทำงานร่วมกันข้ามประเทศเพื่อส่งมอบผลิตภัณฑ์และความเชื่อมั่นให้ผู้ขับ ทีมงานได้รับการสนับสนุนให้เรียนรู้ ทดลอง และสร้างผลลัพธ์ที่วัดได้',
				},
				en: {
					eyebrow: 'Life at Yokohama',
					title: 'A work culture built on performance and collaboration',
					text: 'At Yokohama Asia, teams collaborate across countries to deliver products and confidence to drivers. People are supported to learn, experiment and create measurable outcomes.',
				},
				vn: {
					eyebrow: 'Life at Yokohama',
					title: 'Văn hóa làm việc hướng tới hiệu suất và hợp tác',
					text: 'Tại Yokohama Asia, các đội ngũ hợp tác xuyên quốc gia để mang sản phẩm và sự tự tin tới người lái. Nhân sự được hỗ trợ học hỏi, thử nghiệm và tạo kết quả đo lường được.',
				},
			},
			points: [
				{
					i18n: {
						th: { title: 'เติบโตในภูมิภาค', text: 'โอกาสทำงานร่วมกับทีมหลายประเทศในเอเชีย' },
						en: { title: 'Grow regionally', text: 'Collaborate with teams across Asia markets' },
						vn: { title: 'Phát triển khu vực', text: 'Cơ hội làm việc với đội ngũ nhiều quốc gia châu Á' },
					},
				},
				{
					i18n: {
						th: { title: 'เรียนรู้ต่อเนื่อง', text: 'พัฒนาทักษะผ่านโปรเจกต์จริงและการอบรม' },
						en: { title: 'Keep learning', text: 'Build skills through real projects and training' },
						vn: { title: 'Học hỏi liên tục', text: 'Phát triển kỹ năng qua dự án thật và đào tạo' },
					},
				},
				{
					i18n: {
						th: { title: 'ผลกระทบที่จับต้องได้', text: 'งานของคุณเชื่อมโยงกับประสบการณ์ลูกค้าบนท้องถนน' },
						en: { title: 'Tangible impact', text: 'Your work connects to customer experience on the road' },
						vn: { title: 'Tác động rõ ràng', text: 'Công việc gắn với trải nghiệm khách hàng trên đường' },
					},
				},
			],
		},
		jobs,
		adminEmail: 'careers@yokohama.asia',
	};
})();
