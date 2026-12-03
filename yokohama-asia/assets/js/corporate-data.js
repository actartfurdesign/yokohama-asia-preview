(() => {
	'use strict';

	const pdfSample = 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf';

	window.yokohamaCorporate = {
		hero: {
			mode: 'image',
			image:
				'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=2000&q=80',
			video:
				'https://www.youtube.com/embed/CR_29vaUyPE?modestbranding=1&fs=0&autoplay=1&controls=0&mute=1&rel=0&iv_load_policy=3&playsinline=1',
		},
		philosophy: [
			{
				id: 'mission',
				image:
					'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1000&q=80',
				i18n: {
					th: {
						title: 'Mission',
						text: 'ส่งมอบยางที่สร้างความมั่นใจในทุกเส้นทาง ด้วยสมรรถนะ ความปลอดภัย และความรับผิดชอบต่อสังคม',
					},
					en: {
						title: 'Mission',
						text: 'Deliver tyres that inspire confidence on every road through performance, safety and social responsibility.',
					},
					vn: {
						title: 'Mission',
						text: 'Mang đến lốp tạo sự tự tin trên mọi cung đường nhờ hiệu suất, an toàn và trách nhiệm xã hội.',
					},
				},
			},
			{
				id: 'vision',
				image:
					'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1000&q=80',
				i18n: {
					th: {
						title: 'Vision',
						text: 'เป็นแบรนด์ยางที่ผู้ขับในเอเชียไว้วางใจในระยะยาว ทั้งประสบการณ์บนท้องถนนและมาตรฐานองค์กร',
					},
					en: {
						title: 'Vision',
						text: 'Be the tyre brand Asia’s drivers trust for the long run — on the road and as a company.',
					},
					vn: {
						title: 'Vision',
						text: 'Trở thành thương hiệu lốp được người lái châu Á tin tưởng lâu dài — trên đường và trong chuẩn mực doanh nghiệp.',
					},
				},
			},
			{
				id: 'values',
				image:
					'https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&w=1000&q=80',
				i18n: {
					th: {
						title: 'Values',
						text: 'นวัตกรรม ความซื่อสัตย์ และการร่วมมือกับพันธมิตร เพื่อยกระดับคุณภาพชีวิตการเดินทาง',
					},
					en: {
						title: 'Values',
						text: 'Innovation, integrity and partnership — raising the quality of every journey.',
					},
					vn: {
						title: 'Values',
						text: 'Đổi mới, chính trực và hợp tác — nâng chất lượng mỗi hành trình.',
					},
				},
			},
		],
		catalogues: [
			{
				id: 'cat-2024',
				year: 2024,
				file: pdfSample,
				cover:
					'https://images.unsplash.com/photo-1586281380349-632531db7ed4?auto=format&fit=crop&w=700&q=80',
				i18n: {
					th: { title: 'Product Catalogue 2024', text: 'สรุปลายน์อัปและข้อมูลผลิตภัณฑ์ประจำปี' },
					en: { title: 'Product Catalogue 2024', text: 'Annual lineup overview and product information' },
					vn: { title: 'Product Catalogue 2024', text: 'Tổng quan dòng sản phẩm và thông tin năm' },
				},
			},
			{
				id: 'cat-2023',
				year: 2023,
				file: pdfSample,
				cover:
					'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=700&q=80',
				i18n: {
					th: { title: 'Product Catalogue 2023', text: 'แคตตาล็อกผลิตภัณฑ์ฉบับปีก่อน' },
					en: { title: 'Product Catalogue 2023', text: 'Previous-year product catalogue' },
					vn: { title: 'Product Catalogue 2023', text: 'Catalogue sản phẩm năm trước' },
				},
			},
			{
				id: 'cat-2022',
				year: 2022,
				file: pdfSample,
				cover:
					'https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=700&q=80',
				i18n: {
					th: { title: 'Corporate Profile 2022', text: 'ข้อมูลองค์กรและกลุ่มผลิตภัณฑ์' },
					en: { title: 'Corporate Profile 2022', text: 'Company profile and product groups' },
					vn: { title: 'Corporate Profile 2022', text: 'Hồ sơ công ty và nhóm sản phẩm' },
				},
			},
			{
				id: 'cat-2021',
				year: 2021,
				file: pdfSample,
				cover:
					'https://images.unsplash.com/photo-1520607162513-77705c0f0d4a?auto=format&fit=crop&w=700&q=80',
				i18n: {
					th: { title: 'Asia Market Catalogue 2021', text: 'แคตตาล็อกสำหรับตลาดเอเชีย' },
					en: { title: 'Asia Market Catalogue 2021', text: 'Catalogue tailored for Asia markets' },
					vn: { title: 'Asia Market Catalogue 2021', text: 'Catalogue dành cho thị trường châu Á' },
				},
			},
		],
		partners: [
			{ name: 'Toyota', logo: 'https://cdn.simpleicons.org/toyota/111111' },
			{ name: 'Honda', logo: 'https://cdn.simpleicons.org/honda/111111' },
			{ name: 'Nissan', logo: 'https://cdn.simpleicons.org/nissan/111111' },
			{ name: 'Mazda', logo: 'https://cdn.simpleicons.org/mazda/111111' },
			{ name: 'Ford', logo: 'https://cdn.simpleicons.org/ford/111111' },
			{ name: 'Mitsubishi', logo: 'https://cdn.simpleicons.org/mitsubishi/111111' },
			{ name: 'BMW', logo: 'https://cdn.simpleicons.org/bmw/111111' },
			{ name: 'Mercedes', logo: 'https://cdn.simpleicons.org/mercedes/111111' },
		],
		insights: [
			{
				id: 'ins-2024',
				file: pdfSample,
				i18n: {
					th: { title: 'Company Insight 2024', text: 'ภาพรวมธุรกิจและทิศทางองค์กร' },
					en: { title: 'Company Insight 2024', text: 'Business overview and corporate direction' },
					vn: { title: 'Company Insight 2024', text: 'Tổng quan kinh doanh và định hướng' },
				},
			},
			{
				id: 'ins-esg',
				file: pdfSample,
				i18n: {
					th: { title: 'ESG Snapshot', text: 'สรุปประเด็นสิ่งแวดล้อม สังคม และธรรมาภิบาล' },
					en: { title: 'ESG Snapshot', text: 'Environment, social and governance highlights' },
					vn: { title: 'ESG Snapshot', text: 'Điểm nhấn môi trường, xã hội và quản trị' },
				},
			},
			{
				id: 'ins-rd',
				file: pdfSample,
				i18n: {
					th: { title: 'R&D Highlights', text: 'ความคืบหน้าด้านวิจัยและพัฒนา' },
					en: { title: 'R&D Highlights', text: 'Research and development progress notes' },
					vn: { title: 'R&D Highlights', text: 'Tiến độ nghiên cứu và phát triển' },
				},
			},
		],
		articles: [
			{
				id: 'corp-innovation',
				date: '2024-11-12',
				image:
					'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=1000&q=80',
				i18n: {
					th: {
						title: 'นวัตกรรมที่ยึดผู้ขับเป็นศูนย์กลาง',
						excerpt: 'มุมมององค์กรต่อการพัฒนาผลิตภัณฑ์เพื่อความมั่นใจบนท้องถนน',
						body: 'โยโกฮาม่าให้ความสำคัญกับการพัฒนาที่เริ่มจากพฤติกรรมผู้ขับจริง ทั้งในเมือง ทริปทางไกล และสภาพอากาศที่ท้าทาย ทีมวิจัยทำงานร่วมกับพันธมิตรเพื่อทดสอบสมรรถนะอย่างต่อเนื่อง ก่อนส่งต่อสู่ผลิตภัณฑ์ในตลาดเอเชีย\n\nแนวคิดนี้สะท้อนผ่านตระกูล ADVAN, GEOLANDAR และ BLUEARTH ที่ตอบโจทย์การใช้งานแตกต่างกัน แต่ยังคงมาตรฐานความปลอดภัยเดียวกัน',
					},
					en: {
						title: 'Innovation centred on the driver',
						excerpt: 'How the company approaches product development for on-road confidence.',
						body: 'Yokohama prioritises development that starts from real driving behaviour — city use, long trips and challenging weather. Research teams collaborate with partners to validate performance before products reach Asia markets.\n\nThis approach shows across ADVAN, GEOLANDAR and BLUEARTH: different use cases, the same safety standard.',
					},
					vn: {
						title: 'Đổi mới lấy người lái làm trung tâm',
						excerpt: 'Cách công ty tiếp cận phát triển sản phẩm để tạo sự tự tin trên đường.',
						body: 'Yokohama ưu tiên phát triển từ hành vi lái thực tế — trong phố, hành trình dài và thời tiết khó. Đội ngũ nghiên cứu hợp tác với đối tác để kiểm chứng hiệu suất trước khi sản phẩm tới thị trường châu Á.\n\nĐiều này thể hiện qua ADVAN, GEOLANDAR và BLUEARTH: nhu cầu khác nhau, chuẩn an toàn như nhau.',
					},
				},
			},
			{
				id: 'corp-asia',
				date: '2024-08-03',
				image:
					'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1000&q=80',
				i18n: {
					th: {
						title: 'เครือข่ายเอเชียที่ใกล้ชิดตลาด',
						excerpt: 'โครงสร้าง Country Site และการทำงานร่วมกับตัวแทนจำหน่ายในภูมิภาค',
						body: 'การขยายเครือข่ายในไทย เวียดนาม ฟิลิปปินส์ และมาเลเซีย มุ่งให้ลูกค้าเข้าถึงข้อมูลผลิตภัณฑ์และบริการได้ในภาษาและบริบทท้องถิ่น\n\nควบคู่กับการพัฒนา Dealer Locator และช่องทางดิจิทัล เพื่อเชื่อมต่อผู้ขับกับศูนย์บริการที่ไว้ใจได้',
					},
					en: {
						title: 'An Asia network close to each market',
						excerpt: 'Country Sites and collaboration with regional dealers.',
						body: 'Expanding across Thailand, Vietnam, the Philippines and Malaysia helps customers access product and service information in local language and context.\n\nAlongside this, digital tools like the Dealer Locator connect drivers with trusted service points.',
					},
					vn: {
						title: 'Mạng lưới châu Á gần từng thị trường',
						excerpt: 'Country Site và hợp tác với đại lý khu vực.',
						body: 'Mở rộng tại Thái Lan, Việt Nam, Philippines và Malaysia giúp khách hàng tiếp cận thông tin sản phẩm và dịch vụ theo ngôn ngữ, ngữ cảnh địa phương.\n\nSong song, công cụ số như Dealer Locator kết nối người lái với điểm dịch vụ tin cậy.',
					},
				},
			},
			{
				id: 'corp-people',
				date: '2024-04-18',
				image:
					'https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1000&q=80',
				i18n: {
					th: {
						title: 'คนและวัฒนธรรมองค์กร',
						excerpt: 'รากฐานของการทำงานระยะยาวในทุกตลาด',
						body: 'วัฒนธรรมองค์กรของโยโกฮาม่าเน้นความรับผิดชอบ ความละเอียดรอบคอบ และการเรียนรู้ร่วมกัน ระหว่างทีมผลิตภัณฑ์ วิศวกรรม และการตลาด\n\nเมื่อผู้คนทำงานบนมาตรฐานเดียวกัน คุณภาพที่ส่งถึงลูกค้าจึงสม่ำเสมอในทุก Country Site',
					},
					en: {
						title: 'People and corporate culture',
						excerpt: 'The foundation for long-term work across markets.',
						body: 'Yokohama’s culture emphasises responsibility, craftsmanship and shared learning across product, engineering and marketing teams.\n\nWhen people work to the same standard, the quality customers feel stays consistent across every Country Site.',
					},
					vn: {
						title: 'Con người và văn hóa doanh nghiệp',
						excerpt: 'Nền tảng làm việc dài hạn trên mọi thị trường.',
						body: 'Văn hóa Yokohama đề cao trách nhiệm, sự tỉ mỉ và học hỏi chung giữa đội ngũ sản phẩm, kỹ thuật và marketing.\n\nKhi mọi người làm việc theo cùng chuẩn, chất lượng khách hàng cảm nhận sẽ nhất quán trên mọi Country Site.',
					},
				},
			},
		],
	};
})();
