(() => {
	'use strict';

	window.yokohamaSustainability = {
		hero: {
			mode: 'image', // image | video
			image:
				'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&w=2000&q=80',
			video:
				'https://www.youtube.com/embed/CR_29vaUyPE?modestbranding=1&fs=0&autoplay=1&controls=0&mute=1&rel=0&iv_load_policy=3&playsinline=1',
		},
		pillars: [
			{
				id: 'materials',
				image:
					'https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=1000&q=80',
				i18n: {
					th: {
						title: 'วัสดุที่ยั่งยืนขึ้น',
						text: 'เพิ่มสัดส่วนวัสดุรีไซเคิลและวัตถุดิบจากธรรมชาติในคอมปาวน์ยาง โดยไม่ลดทอนสมรรถนะบนท้องถนน',
					},
					en: {
						title: 'More sustainable materials',
						text: 'Increasing recycled and naturally derived materials in tyre compounds without compromising on-road performance.',
					},
					vn: {
						title: 'Vật liệu bền vững hơn',
						text: 'Tăng tỉ lệ vật liệu tái chế và nguồn gốc tự nhiên trong hợp chất lốp mà không giảm hiệu suất.',
					},
				},
			},
			{
				id: 'manufacturing',
				image:
					'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1000&q=80',
				i18n: {
					th: {
						title: 'กระบวนการผลิตที่รับผิดชอบ',
						text: 'ลดการใช้พลังงานและของเสียในโรงงาน พร้อมยกระดับมาตรฐานความปลอดภัยของบุคลากร',
					},
					en: {
						title: 'Responsible manufacturing',
						text: 'Reducing energy use and waste in plants while raising safety standards for people on the floor.',
					},
					vn: {
						title: 'Sản xuất có trách nhiệm',
						text: 'Giảm năng lượng và chất thải tại nhà máy, đồng thời nâng tiêu chuẩn an toàn cho nhân sự.',
					},
				},
			},
			{
				id: 'mobility',
				image:
					'https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&w=1000&q=80',
				i18n: {
					th: {
						title: 'การขับขี่ที่เป็นมิตรกว่า',
						text: 'ออกแบบยางให้ประหยัดพลังงานและทนทานขึ้น เพื่อลดผลกระทบตลอดอายุการใช้งาน',
					},
					en: {
						title: 'Cleaner mobility',
						text: 'Designing tyres for efficiency and longevity to lower impact across the product life cycle.',
					},
					vn: {
						title: 'Di chuyển sạch hơn',
						text: 'Thiết kế lốp tiết kiệm và bền hơn để giảm tác động trong suốt vòng đời sản phẩm.',
					},
				},
			},
		],
		milestones: [
			{
				id: 'm2015',
				year: 2015,
				image:
					'https://images.unsplash.com/photo-1500534314209-a25ddb2bd429?auto=format&fit=crop&w=900&q=80',
				i18n: {
					th: {
						title: 'เริ่มกรอบ Sustainability ระยะยาว',
						text: 'กำหนดเป้าหมายด้านสิ่งแวดล้อมและสังคมระดับองค์กร พร้อมติดตามผลอย่างต่อเนื่อง',
					},
					en: {
						title: 'Long-term sustainability framework',
						text: 'Set corporate environmental and social targets with ongoing progress tracking.',
					},
					vn: {
						title: 'Khung Sustainability dài hạn',
						text: 'Đặt mục tiêu môi trường và xã hội cấp tập đoàn kèm theo dõi tiến độ.',
					},
				},
			},
			{
				id: 'm2018',
				year: 2018,
				image:
					'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=900&q=80',
				i18n: {
					th: {
						title: 'ขยายการใช้วัสดุรีไซเคิล',
						text: 'เพิ่มส่วนผสมรีไซเคิลในผลิตภัณฑ์คัดสรร และทดสอบสมรรถนะในสภาพจริง',
					},
					en: {
						title: 'Expanded recycled materials',
						text: 'Increased recycled content in selected products and validated real-world performance.',
					},
					vn: {
						title: 'Mở rộng vật liệu tái chế',
						text: 'Tăng hàm lượng tái chế trong sản phẩm chọn lọc và kiểm chứng hiệu suất thực tế.',
					},
				},
			},
			{
				id: 'm2021',
				year: 2021,
				image:
					'https://images.unsplash.com/photo-1502082553048-f009c37129b9?auto=format&fit=crop&w=900&q=80',
				i18n: {
					th: {
						title: 'โรงงานลดคาร์บอนเข้มข้นขึ้น',
						text: 'ปรับปรุงประสิทธิภาพพลังงานและลดการปล่อยก๊าซในสายการผลิตหลัก',
					},
					en: {
						title: 'Lower-carbon manufacturing push',
						text: 'Improved energy efficiency and reduced emissions across key production lines.',
					},
					vn: {
						title: 'Đẩy mạnh sản xuất ít carbon',
						text: 'Cải thiện hiệu suất năng lượng và giảm phát thải trên các dây chuyền chính.',
					},
				},
			},
			{
				id: 'm2024',
				year: 2024,
				image:
					'https://images.unsplash.com/photo-1472214103451-9374bd1c798e?auto=format&fit=crop&w=900&q=80',
				i18n: {
					th: {
						title: 'สื่อสารความยั่งยืนสู่ลูกค้าเอเชีย',
						text: 'เปิดประสบการณ์ดิจิทัลที่เชื่อมโยงผลิตภัณฑ์กับการใช้งานอย่างรับผิดชอบในแต่ละ Country Site',
					},
					en: {
						title: 'Sustainability for Asia customers',
						text: 'Launched digital experiences that connect products with responsible use across Country Sites.',
					},
					vn: {
						title: 'Đưa Sustainability tới khách hàng châu Á',
						text: 'Triển khai trải nghiệm số kết nối sản phẩm với việc sử dụng có trách nhiệm trên từng Country Site.',
					},
				},
			},
		],
	};
})();
