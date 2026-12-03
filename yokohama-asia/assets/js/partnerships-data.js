(() => {
	'use strict';

	window.yokohamaPartnerships = {
		hero: {
			mode: 'image', // image | video
			image:
				'https://images.unsplash.com/photo-1517649763962-0c623066027b?auto=format&fit=crop&w=1800&q=80',
			video: 'https://www.youtube.com/embed/aqz-KE-bpKQ?autoplay=1&mute=1&controls=0&loop=1&playlist=aqz-KE-bpKQ',
		},
		overview: {
			i18n: {
				th: {
					eyebrow: 'Partnerships',
					title: 'พันธมิตรที่ขับเคลื่อนสมรรถนะไปด้วยกัน',
					text: 'โยโกฮาม่าร่วมงานกับพันธมิตรด้านมอเตอร์สปอร์ต กีฬา และแบรนด์ระดับโลก เพื่อถ่ายทอดเทคโนโลยี ความเชื่อมั่น และประสบการณ์การขับขี่สู่ผู้ใช้ในเอเชีย',
				},
				en: {
					eyebrow: 'Partnerships',
					title: 'Partners who move performance forward together',
					text: 'Yokohama collaborates with motorsport, sports and global brands to transfer technology, trust and driving experience to audiences across Asia.',
				},
				vn: {
					eyebrow: 'Partnerships',
					title: 'Đối tác cùng thúc đẩy hiệu suất',
					text: 'Yokohama hợp tác với motorsport, thể thao và thương hiệu toàn cầu để chuyển giao công nghệ, niềm tin và trải nghiệm lái tới người dùng châu Á.',
				},
			},
			highlights: [
				{
					i18n: {
						th: { title: 'Motorsports', text: 'ทดสอบและพิสูจน์สมรรถนะบนสนามแข่ง' },
						en: { title: 'Motorsports', text: 'Proven performance developed on the track' },
						vn: { title: 'Motorsports', text: 'Hiệu suất được chứng minh trên đường đua' },
					},
				},
				{
					i18n: {
						th: { title: 'ATP Tour', text: 'เชื่อมโยงความแม่นยำและการควบคุมในระดับโลก' },
						en: { title: 'ATP Tour', text: 'Connecting precision and control at world level' },
						vn: { title: 'ATP Tour', text: 'Kết nối độ chính xác và kiểm soát đẳng cấp thế giới' },
					},
				},
				{
					i18n: {
						th: { title: 'Global brands', text: 'ขยายเครือข่ายพันธมิตรในหลายอุตสาหกรรม' },
						en: { title: 'Global brands', text: 'Growing partner networks across industries' },
						vn: { title: 'Global brands', text: 'Mở rộng mạng lưới đối tác đa ngành' },
					},
				},
			],
		},
		categories: [
			{ id: 'motorsports', i18n: { th: 'Motorsports', en: 'Motorsports', vn: 'Motorsports' } },
			{ id: 'atp-tour', i18n: { th: 'ATP Tour', en: 'ATP Tour', vn: 'ATP Tour' } },
		],
		articles: [
			{
				id: 'ps-super-gt',
				category: 'motorsports',
				date: '2026-09-18',
				image:
					'https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b5?auto=format&fit=crop&w=1200&q=80',
				i18n: {
					th: {
						title: 'SUPER GT กับยางแข่งที่ส่งต่อสู่ท้องถนน',
						excerpt: 'บทเรียนจากสนามช่วยพัฒนาสมรรถนะยางสำหรับผู้ขับทั่วไป',
						body: 'ความร่วมมือด้าน SUPER GT เป็นเวทีสำคัญในการทดสอบยางภายใต้แรงกดดันสูง\n\nข้อมูลจากการแข่งขันถูกนำมาใช้พัฒนาผลิตภัณฑ์ที่ผู้ขับใช้งานจริงในชีวิตประจำวัน',
					},
					en: {
						title: 'SUPER GT and race rubber that reaches the road',
						excerpt: 'Track lessons help shape tyres for everyday drivers',
						body: 'SUPER GT collaboration is a key arena for testing tyres under extreme pressure.\n\nRace data feeds product development for real-world driving.',
					},
					vn: {
						title: 'SUPER GT và lốp đua lan tỏa ra đường phố',
						excerpt: 'Bài học đường đua hỗ trợ phát triển lốp cho người lái thường ngày',
						body: 'Hợp tác SUPER GT là sân chơi quan trọng để thử nghiệm lốp dưới áp lực cao.\n\nDữ liệu đường đua hỗ trợ phát triển sản phẩm cho việc lái thực tế.',
					},
				},
			},
			{
				id: 'ps-endurance',
				category: 'motorsports',
				date: '2026-06-02',
				image:
					'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1200&q=80',
				i18n: {
					th: {
						title: 'ความทนทานระยะยาวในรายการเอ็นดูแรนซ์',
						excerpt: 'โฟกัสทั้งสมรรถนะต่อเนื่องและความสม่ำเสมอ',
						body: 'การแข่งขันระยะยาวทดสอบทั้งความร้อน การสึกหรอ และการควบคุมที่ยั่งยืน\n\nทีมงานโยโกฮาม่าใช้ข้อมูลนี้เพื่อยกระดับความมั่นใจในทุกสภาพถนน',
					},
					en: {
						title: 'Long-distance durability in endurance racing',
						excerpt: 'Focused on sustained performance and consistency',
						body: 'Endurance racing tests heat, wear and lasting control.\n\nYokohama teams use that data to strengthen confidence in every road condition.',
					},
					vn: {
						title: 'Độ bền dài hạn trong đua endurance',
						excerpt: 'Tập trung hiệu suất duy trì và sự ổn định',
						body: 'Đua endurance kiểm tra nhiệt, độ mòn và khả năng kiểm soát bền bỉ.\n\nĐội ngũ Yokohama dùng dữ liệu này để nâng độ tự tin trên mọi mặt đường.',
					},
				},
			},
			{
				id: 'ps-atp-platform',
				category: 'atp-tour',
				date: '2026-10-09',
				image:
					'https://images.unsplash.com/photo-1554068865-24cecd4e34b8?auto=format&fit=crop&w=1200&q=80',
				i18n: {
					th: {
						title: 'แพลตฟอร์ม ATP Tour ขยายในเอเชีย',
						excerpt: 'เชื่อมภาพลักษณ์ความแม่นยำเข้ากับแบรนด์โยโกฮาม่า',
						body: 'ความร่วมมือกับ ATP Tour สะท้อนค่านิยมด้านความแม่นยำ การควบคุม และการเล่นที่มุ่งผลลัพธ์\n\nกิจกรรมในเอเชียช่วยให้แบรนด์ใกล้ชิดผู้ชมและพันธมิตรในภูมิภาคมากขึ้น',
					},
					en: {
						title: 'ATP Tour platform expands across Asia',
						excerpt: 'Linking precision storytelling with the Yokohama brand',
						body: 'The ATP Tour partnership reflects values of precision, control and performance focus.\n\nAsia activations bring the brand closer to regional audiences and partners.',
					},
					vn: {
						title: 'Nền tảng ATP Tour mở rộng tại châu Á',
						excerpt: 'Kết nối câu chuyện độ chính xác với thương hiệu Yokohama',
						body: 'Hợp tác ATP Tour phản ánh giá trị về độ chính xác, kiểm soát và tập trung hiệu suất.\n\nHoạt động tại châu Á giúp thương hiệu gần hơn với khán giả và đối tác khu vực.',
					},
				},
			},
			{
				id: 'ps-atp-control',
				category: 'atp-tour',
				date: '2026-04-21',
				image:
					'https://images.unsplash.com/photo-1622163642992-28595738d0ad?auto=format&fit=crop&w=1200&q=80',
				i18n: {
					th: {
						title: 'จากคอร์ทสู่ท้องถนน — การควบคุมที่สัมผัสได้',
						excerpt: 'แนวคิดการยึดเกาะและการตอบสนองที่สื่อสารผ่านกีฬา',
						body: 'เทนนิสระดับโลกเน้นการตัดสินใจเร็วและการควบคุมที่แม่นยำ ซึ่งสอดคล้องกับประสบการณ์การขับขี่ที่โยโกฮาม่าต้องการส่งมอบ\n\nแคมเปญร่วมกันจึงเล่าเรื่องสมรรถนะผ่านภาษาที่เข้าใจง่าย',
					},
					en: {
						title: 'From court to road — control you can feel',
						excerpt: 'Grip and response storytelling through sport',
						body: 'World-class tennis demands fast decisions and precise control — values that echo the driving experience Yokohama aims to deliver.\n\nJoint campaigns tell that performance story in an accessible way.',
					},
					vn: {
						title: 'Từ sân tennis đến đường phố — kiểm soát cảm nhận được',
						excerpt: 'Kể chuyện độ bám và phản hồi qua thể thao',
						body: 'Tennis đẳng cấp thế giới đòi hỏi quyết định nhanh và kiểm soát chính xác — giá trị đồng điệu với trải nghiệm lái Yokohama muốn mang lại.\n\nChiến dịch chung kể câu chuyện hiệu suất theo cách dễ hiểu.',
					},
				},
			},
		],
		globalPartners: [
			{
				id: 'partner-atp',
				logo: 'https://cdn.simpleicons.org/espn/111111',
				name: 'ATP Tour',
				i18n: {
					th: { text: 'พันธมิตรด้านเทนนิสระดับโลก สื่อสารความแม่นยำและการควบคุม' },
					en: { text: 'Global tennis partnership communicating precision and control' },
					vn: { text: 'Đối tác tennis toàn cầu truyền tải độ chính xác và kiểm soát' },
				},
			},
			{
				id: 'partner-motorsport',
				logo: 'https://cdn.simpleicons.org/formula1/111111',
				name: 'Motorsport Series',
				i18n: {
					th: { text: 'เวทีทดสอบสมรรถนะสูงเพื่อพัฒนาเทคโนโลยีสู่ท้องถนน' },
					en: { text: 'High-performance proving ground that feeds road technology' },
					vn: { text: 'Sân chơi hiệu suất cao hỗ trợ công nghệ cho đường phố' },
				},
			},
			{
				id: 'partner-toyota',
				logo: 'https://cdn.simpleicons.org/toyota/111111',
				name: 'Toyota',
				i18n: {
					th: { text: 'ความร่วมมือด้านยานยนต์และมาตรฐานคุณภาพระดับโลก' },
					en: { text: 'Automotive collaboration with global quality standards' },
					vn: { text: 'Hợp tác ô tô với tiêu chuẩn chất lượng toàn cầu' },
				},
			},
			{
				id: 'partner-honda',
				logo: 'https://cdn.simpleicons.org/honda/111111',
				name: 'Honda',
				i18n: {
					th: { text: 'พันธมิตรที่เชื่อมโยงวิศวกรรมและความน่าเชื่อถือ' },
					en: { text: 'A partner connecting engineering and reliability' },
					vn: { text: 'Đối tác kết nối kỹ thuật và độ tin cậy' },
				},
			},
			{
				id: 'partner-bmw',
				logo: 'https://cdn.simpleicons.org/bmw/111111',
				name: 'BMW',
				i18n: {
					th: { text: 'ร่วมส่งมอบประสบการณ์การขับขี่สมรรถนะสูง' },
					en: { text: 'Delivering high-performance driving experiences together' },
					vn: { text: 'Cùng mang trải nghiệm lái hiệu suất cao' },
				},
			},
			{
				id: 'partner-nissan',
				logo: 'https://cdn.simpleicons.org/nissan/111111',
				name: 'Nissan',
				i18n: {
					th: { text: 'ขยายเครือข่ายผลิตภัณฑ์และการทดสอบในภูมิภาค' },
					en: { text: 'Expanding product and testing networks in the region' },
					vn: { text: 'Mở rộng mạng lưới sản phẩm và thử nghiệm khu vực' },
				},
			},
		],
		moments: [
			{
				id: 'ig1',
				image:
					'https://images.unsplash.com/photo-1493238792000-8113da705763?auto=format&fit=crop&w=800&q=80',
				handle: '@drivewithan',
				url: 'https://www.instagram.com/',
				i18n: {
					th: { caption: 'ค่ำคืนบนทางด่วนกับ ADVAN' },
					en: { caption: 'Night drive with ADVAN' },
					vn: { caption: 'Đêm trên cao tốc cùng ADVAN' },
				},
			},
			{
				id: 'ig2',
				image:
					'https://images.unsplash.com/photo-1502877338535-766e1452684a?auto=format&fit=crop&w=800&q=80',
				handle: '@weekendwheels',
				url: 'https://www.instagram.com/',
				i18n: {
					th: { caption: 'ทริปเขาด้วย GEOLANDAR' },
					en: { caption: 'Mountain weekend on GEOLANDAR' },
					vn: { caption: 'Cuối tuần trên núi với GEOLANDAR' },
				},
			},
			{
				id: 'ig3',
				image:
					'https://images.unsplash.com/photo-1542362567-b07e54358753?auto=format&fit=crop&w=800&q=80',
				handle: '@citycruise.th',
				url: 'https://www.instagram.com/',
				i18n: {
					th: { caption: 'BLUEARTH ในเมืองทุกวัน' },
					en: { caption: 'Everyday city miles on BLUEARTH' },
					vn: { caption: 'Mỗi ngày trong phố với BLUEARTH' },
				},
			},
			{
				id: 'ig4',
				image:
					'https://images.unsplash.com/photo-1511919884226-fd3cad34687c?auto=format&fit=crop&w=800&q=80',
				handle: '@trackday.asia',
				url: 'https://www.instagram.com/',
				i18n: {
					th: { caption: 'วันทดสอบบนสนาม' },
					en: { caption: 'Track-day confidence' },
					vn: { caption: 'Tự tin trên đường đua' },
				},
			},
			{
				id: 'ig5',
				image:
					'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=800&q=80',
				handle: '@roadtrip.vn',
				url: 'https://www.instagram.com/',
				i18n: {
					th: { caption: 'โรดทริปยาวอย่างมั่นใจ' },
					en: { caption: 'Long road trips with confidence' },
					vn: { caption: 'Road trip dài đầy tự tin' },
				},
			},
			{
				id: 'ig6',
				image:
					'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=800&q=80',
				handle: '@garage.notes',
				url: 'https://www.instagram.com/',
				i18n: {
					th: { caption: 'เซ็ตอัพล้อใหม่พร้อมลงถนน' },
					en: { caption: 'Fresh setup ready for the road' },
					vn: { caption: 'Setup mới sẵn sàng xuống đường' },
				},
			},
		],
	};
})();
