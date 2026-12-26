<?php
/**
 * Khai báo các ô nhập trong phần quản trị.
 * Loại ô: chu, doan, tieu_de (*chữ* là tô vàng), anh, nhieu_anh, link, so, chon, dong (mỗi dòng một ý), ds (danh sách).
 * 'dung' = số mục cố định, 'an' = cho phép ẩn cả phần, 'neo' = vị trí trên trang.
 */
defined('ABSPATH') || exit;
$td=['tieu_de','Tiêu đề','Bọc chữ trong dấu *sao* để tô nền màu. Xuống dòng thì trang cũng xuống dòng.'];
$mt=['doan','Đoạn giới thiệu'];
$ma=['chu','Mô tả ảnh','Tả ngắn trong ảnh có gì, giúp Google hiểu ảnh.'];
return [
'chung'=>['ten'=>'Liên hệ chung','ghi'=>'Đổi ở đây là đổi ở mọi chỗ trên trang.','neo'=>'dang-ky','o'=>[
	'dien_thoai'=>['chu','Số điện thoại hiển thị'],
	'zalo'=>['chu','Số Zalo','Chỉ gõ số, ví dụ 0346644908.'],
	'dia_chi'=>['chu','Địa chỉ'],'thanh_pho'=>['chu','Thành phố'],
	'ban_do'=>['link','Link Google Maps'],'facebook'=>['link','Link fanpage'],'reels'=>['link','Link trang video'],
	'dang_nhap'=>['link','Link đăng nhập học viên'],'test_online'=>['link','Link test online']]],
'mo_dau'=>['ten'=>'Mở đầu','ghi'=>'Phố Sài Gòn có xe máy chạy qua năm điểm.','neo'=>'thu','o'=>[
	'tieu_de'=>['tieu_de','Câu hook lớn','Câu đầu tiên khách đọc, nên dưới 12 chữ. Bọc *sao* cụm cần tô vàng.'],'mo_ta'=>$mt,
	'diem'=>['ds','Năm điểm dừng','Hình phố vẽ sẵn cho năm điểm này, nên số điểm cố định.','dung'=>5,'nhan'=>'ten','o'=>[
		'gio'=>['chu','Giờ'],'ten'=>['chu','Tên điểm'],'hoi'=>['chu','Khách hỏi (tiếng Anh)'],'nghia'=>['chu','Nghĩa tiếng Việt'],
		'dap'=>['ds','Ba câu trả lời','dung'=>3,'nhan'=>'cau','o'=>['cau'=>['chu','Câu trả lời'],'gop_y'=>['doan','Leader góp ý']]],
		'dung'=>['chon','Câu hay nhất','co'=>['1'=>'Câu 1','2'=>'Câu 2','3'=>'Câu 3']]]],
	'so'=>['ds','Con số dưới phần mở đầu','Con số đánh giá Google sửa ở phần Đánh giá.','dung'=>2,'nhan'=>'so','o'=>['so'=>['chu','Con số'],'chu'=>['doan','Chú thích, tối đa 2 dòng']]]]],
'nan'=>['ten'=>'5 điểm khiến học mãi vẫn nản','an'=>1,'neo'=>'vi-sao-nan','ghi'=>'Con đường vòng tròn có năm ổ gà. Khách kéo trang thì xe chạy, tới ổ nào tựa đề ổ đó bật lên. Tựa đề và câu trả lời nên giữ ngắn để nằm gọn trong vòng.','o'=>['tieu_de'=>$td,'mo_ta'=>$mt,
	'nhan_go'=>['chu','Chữ đứng trước phần gỡ'],
	'ds'=>['ds','Năm điểm','Con đường vẽ sẵn cho năm điểm, nên số điểm cố định.','dung'=>5,'nhan'=>'ten','o'=>['ten'=>['chu','Điểm gây nản'],'noi'=>['doan','Chuyện hay gặp'],'go'=>['doan','Sitec gỡ bằng cách nào']]]]],
'dai_anh'=>['ten'=>'Dải ảnh lớp học','an'=>1,'neo'=>'cung','o'=>['tieu_de'=>$td,'mo_ta'=>$mt,
	'anh'=>['ds','Ảnh chạy ngang','Nên để từ 5 ảnh, ảnh ngang tỉ lệ 4:3.','nhan'=>'ten','it_nhat'=>1,'o'=>['anh'=>['anh','Ảnh'],'ten'=>['chu','Tên địa điểm'],'chu'=>['chu','Luyện được gì']]]]],
'buoi_tour'=>['ten'=>'Một buổi tour','an'=>1,'neo'=>'buoi-tour','o'=>['tieu_de'=>$td,'mo_ta'=>$mt,
	'buoc'=>['ds','Bốn bước','dung'=>4,'nhan'=>'ten','o'=>['anh'=>['anh','Ảnh vuông'],'mo_ta_anh'=>$ma,'ten'=>['chu','Tên bước'],'chu'=>['doan','Mô tả']]]]],
'cau'=>['ten'=>'Sách và ngoài phố','an'=>1,'neo'=>'cau','o'=>['tieu_de'=>$td,'mo_ta'=>$mt,
	'ds'=>['ds','Thẻ câu nói','Nên để số chẵn.','nhan'=>'luc','it_nhat'=>1,'o'=>['luc'=>['chu','Tình huống'],'sach'=>['chu','Câu trong sách'],'pho'=>['chu','Câu ngoài phố']]]]],
'so_tay'=>['ten'=>'Sổ tay mẫu câu','an'=>1,'neo'=>'so-tay','o'=>['tieu_de'=>$td,'mo_ta'=>$mt,
	'noi'=>['ds','Địa điểm','nhan'=>'ten','it_nhat'=>1,'o'=>['ten'=>['chu','Tên trên nút'],'chu'=>['chu','Tên trên ảnh'],'anh'=>['anh','Ảnh'],
		'cau'=>['ds','Câu mẫu','nhan'=>'anh_ngu','o'=>['anh_ngu'=>['chu','Câu tiếng Anh'],'nghia'=>['chu','Nghĩa tiếng Việt']]]]]]],
'chot'=>['ten'=>'Dải mời test','neo'=>'khoa','ghi'=>'Hai dải mời khách đăng ký, nằm sau phần câu mẫu và sau phần đối tác. Xoá trống câu mời thì dải đó ẩn.','o'=>['ds'=>['ds','Hai dải','dung'=>2,'nhan'=>'chu','o'=>['so'=>['chu','Chữ lớn'],'chu'=>['doan','Câu mời'],'nut'=>['chu','Chữ trên nút']]]]],
'khoa'=>['ten'=>'Khoá học','neo'=>'khoa','o'=>['tieu_de'=>$td,
	'ds'=>['ds','Ba khoá học','Mỗi khoá có một kiểu trình bày riêng, nên số khoá cố định là ba.','dung'=>3,'nhan'=>'ten_menu','o'=>[
		'ten'=>$td,'doi_tuong'=>['chu','Dành cho ai'],'y'=>['dong','Học được gì','Mỗi dòng một ý.'],
		'anh'=>['anh','Ảnh','Đẹp nhất là ảnh PNG hoặc WebP đã tách nền.'],'mo_ta_anh'=>$ma,
		'khach'=>['chu','Bong bóng: khách nói'],'hoc_vien'=>['chu','Bong bóng: học viên nói'],
		'ten_ngan'=>['chu','Tên trong phiếu đăng ký'],'ten_menu'=>['chu','Tên trong menu'],'mo_ta_menu'=>['chu','Dòng nhỏ trong menu'],
		'mo_ta_google'=>['doan','Mô tả khoá cho Google','Không hiện trên trang.'],
		'slide_tieu_de'=>['tieu_de','Tựa đề dải slide','Đứng yên khi slide chạy ngang. Bọc *sao* cụm cần tô màu.'],
		'slide'=>['ds','Slide điểm nhấn của khoá','Chạy ngang khi khách kéo trang. Nên để 3 đến 5 slide.','nhan'=>'ten','it_nhat'=>1,'o'=>['anh'=>['anh','Ảnh vuông'],'mo_ta_anh'=>$ma,'ten'=>['chu','Điểm nhấn'],'chu'=>['doan','Một câu mô tả']]]]],
	'chu_thich'=>['chu','Chú thích ảnh khoá đầu']]],
'so_khong'=>['ten'=>'Bắt đầu từ số 0','an'=>1,'neo'=>'tu-so-0','ghi'=>'Dành cho người mất gốc. Số chấm trên đường chạy theo ô Số ngày.','o'=>['tieu_de'=>$td,'mo_ta'=>$mt,'so_ngay'=>['so','Số ngày của lộ trình','','tu'=>7,'den'=>60],'y'=>['dong','Các ý chính','Mỗi dòng một ý.'],'loi_keu'=>['doan','Lời nhắn cạnh nút'],'nut'=>['chu','Chữ trên nút','Bấm vào mở Zalo.']]],
'quy_trinh'=>['ten'=>'Quy trình đăng ký lớp','an'=>1,'neo'=>'quy-trinh','ghi'=>'Trên điện thoại các bước chạy ngang.','o'=>['tieu_de'=>$td,'mo_ta'=>$mt,'buoc'=>['ds','Các bước','it_nhat'=>1,'nhan'=>'ten','o'=>['ten'=>['chu','Tên bước'],'chu'=>['doan','Nói rõ hơn']]],'nut'=>['chu','Chữ trên nút cuối']]],
'ra_pho'=>['ten'=>'Ra phố (ảnh xoè)','an'=>1,'neo'=>'loi','o'=>['chu'=>['doan','Ba dòng chữ lớn','Mỗi dòng hiện thành một dòng trên ảnh.'],
	'anh_giua'=>['anh','Ảnh chính'],'mo_ta_giua'=>$ma,'anh_trai'=>['anh','Ảnh xoè bên trái'],'mo_ta_trai'=>$ma,'anh_phai'=>['anh','Ảnh xoè bên phải'],'mo_ta_phai'=>$ma]],
'tang_ga'=>['ten'=>'Tăng ga (xe chạy)','an'=>1,'neo'=>'bay','o'=>['cau'=>['tieu_de','Câu khẩu hiệu','Mỗi dòng là một dòng trên trang. Bọc *sao* nguyên dòng cần tô màu.']]],
'video'=>['ten'=>'Video','an'=>1,'neo'=>'video','o'=>['tieu_de'=>$td,'mo_ta'=>$mt,
	'chinh_ten'=>['chu','Video chính: tên'],'chinh_link'=>['link','Video chính: link'],'chinh_mo_ta'=>$ma,
	'khung'=>['nhieu_anh','Video chính: các ảnh chạy nối nhau','Ảnh đứng, chụp từ video.'],
	'ds'=>['ds','Các video khác','Ba video đầu nằm nổi cạnh video chính, tất cả đều chạy trong dải bên dưới.','nhan'=>'ten','it_nhat'=>1,'o'=>['anh'=>['anh','Ảnh bìa (đứng)'],'ten'=>['chu','Tên video'],'link'=>['link','Link video'],'khung'=>['nhieu_anh','Ảnh thay nhau cho sinh động','Để trống cũng được.']]]]],
'luyen_noi'=>['ten'=>'Luyện nói AI','an'=>1,'neo'=>'tu-hoc','o'=>['tieu_de'=>$td,'mo_ta'=>$mt,
	'buoc'=>['ds','Bốn màn hình','dung'=>4,'nhan'=>'ten','o'=>['anh'=>['anh','Ảnh màn hình'],'mo_ta_anh'=>$ma,'ten'=>['chu','Tên bước'],'chu'=>['doan','Mô tả']]]]],
'doi_ngu'=>['ten'=>'Đội ngũ','an'=>1,'neo'=>'doi-ngu','o'=>['tieu_de'=>$td,'mo_ta'=>$mt,
	'vai'=>['ds','Các vai trong nhóm','nhan'=>'ten','o'=>['ten'=>['chu','Ai'],'chu'=>['chu','Làm gì']]],
	'tuong'=>['ds','Tường ảnh phía sau','Nên để từ 20 ảnh, chia đều năm cột.','nhan'=>'nhan','o'=>['anh'=>['anh','Ảnh'],'nhan'=>['chu','Nhãn vàng','Để trống nếu không cần.']]]]],
'nguoi_day'=>['ten'=>'Thành viên tại Sitec','an'=>1,'neo'=>'thanh-vien','ghi'=>'Giáo viên, leader, người quản lý. Google coi trọng việc trang nói rõ ai là người dạy. Mục này chỉ hiện trên trang khi có ít nhất một người. Chỉ ghi thông tin thật.','o'=>['tieu_de'=>$td,'mo_ta'=>$mt,
	'ds'=>['ds','Danh sách','nhan'=>'ten','o'=>['ten'=>['chu','Họ tên'],'vai'=>['chu','Vai trò','Ví dụ: Giáo viên phát âm.'],'anh'=>['anh','Ảnh vuông'],'gioi_thieu'=>['doan','Kinh nghiệm, bằng cấp','Vài câu ngắn: dạy bao lâu, dẫn tour bao lâu, chứng chỉ gì.'],'link'=>['link','Link hồ sơ','Facebook hoặc LinkedIn, có thể để trống.']]]]],
'danh_gia'=>['ten'=>'Đánh giá Google','an'=>1,'neo'=>'danh-gia','ghi'=>'Trang không tự lấy số từ Google. Khi số đổi, vào đây cập nhật.','o'=>['tieu_de'=>$td,
	'diem'=>['chu','Điểm trung bình'],'tong'=>['chu','Tổng số đánh giá'],'nam_sao'=>['chu','Số đánh giá 5 sao'],'ngay'=>['chu','Ngày lấy số liệu'],
	'loi'=>['ds','Lời đánh giá','Chỉ dùng lời thật trên Google Maps.','nhan'=>'ten','it_nhat'=>1,'o'=>['cau'=>['doan','Lời đánh giá'],'ten'=>['chu','Người viết']]],
	'nhac'=>['ds','Khách hay nhắc tới','dung'=>4,'nhan'=>'chu','o'=>['so'=>['chu','Số lần'],'chu'=>['chu','Nhắc tới gì']]]]],
'doi_tac'=>['ten'=>'Đối tác chiến lược','an'=>1,'neo'=>'doi-tac','ghi'=>'Chỉ hiện khi có ít nhất một đối tác. Chỉ đưa đối tác thật, đã đồng ý cho dùng tên và logo.','o'=>['tieu_de'=>$td,'mo_ta'=>$mt,'nut'=>['chu','Nút mời hợp tác','Bấm vào mở Zalo.'],
	'ds'=>['ds','Danh sách','nhan'=>'ten','o'=>['ten'=>['chu','Tên đối tác'],'logo'=>['anh','Logo','Ảnh PNG hoặc WebP nền trong suốt là đẹp nhất.'],'viec'=>['chu','Cùng làm gì','Ví dụ: Đưa khách tham gia city tour.'],'link'=>['link','Trang web','Có thể để trống.']]]]],
'lich'=>['ten'=>'Tính lịch học','an'=>1,'neo'=>'lich','o'=>['tieu_de'=>$td,'mo_ta'=>$mt,'so_buoi'=>['so','Tổng số buổi tour','Máy tính trên trang chia theo số này. Nhớ sửa cả câu giới thiệu và ghi chú.','tu'=>1,'den'=>60],'ghi_chu'=>['doan','Ghi chú']]],
'con_so'=>['ten'=>'Con số khoá học','an'=>1,'neo'=>'so-khoa','o'=>['ds'=>['ds','Năm con số','dung'=>5,'nhan'=>'chu','o'=>['so'=>['chu','Con số'],'don_vi'=>['chu','Đơn vị nhỏ phía sau'],'chu'=>['chu','Chú thích']]]]],
'bam_nghe'=>['ten'=>'Bấm một câu, nghe liền','an'=>1,'neo'=>'bam-nghe','o'=>['tieu_de'=>['chu','Dòng dẫn'],'cau'=>['dong','Các câu tiếng Anh','Mỗi dòng một câu. Trang tự chia thành hai hàng chạy.']]],
'noi_truoc'=>['ten'=>'Nói trước cho khỏi lỡ','an'=>1,'neo'=>'noi-thang','o'=>['tieu_de'=>$td,'mo_ta'=>$mt,
	'co_ten'=>['chu','Vé trái: tên'],'co_chu'=>['chu','Vé trái: dòng nhỏ'],'co_y'=>['dong','Vé trái: các ý','Mỗi dòng một ý.'],
	'khong_ten'=>['chu','Vé phải: tên'],'khong_chu'=>['chu','Vé phải: dòng nhỏ'],'khong_y'=>['dong','Vé phải: các ý','Mỗi dòng một ý.']]],
'bai_viet'=>['ten'=>'Bài viết','an'=>1,'neo'=>'bai-viet','ghi'=>'Trang chủ tự hiện 3 bài mới nhất đã đăng ở mục Bài viết của WordPress. Chưa có bài nào thì phần này tự ẩn.','o'=>['tieu_de'=>$td,'mo_ta'=>$mt,'nut'=>['chu','Nút xem tất cả'],'goi_tieu_de'=>['tieu_de','Tựa lời mời cuối bài','Bọc *sao* cụm cần tô màu.'],'goi_mo_ta'=>['doan','Lời mời cuối mỗi bài']]],
'hoi_dap'=>['ten'=>'Hỏi đáp','an'=>1,'neo'=>'hoi','o'=>['tieu_de'=>$td,'mo_ta'=>$mt,
	'ds'=>['ds','Câu hỏi','Câu đầu tiên mở sẵn. Phần này cũng tự gửi cho Google dưới dạng dữ liệu cấu trúc.','nhan'=>'hoi','it_nhat'=>1,'o'=>['hoi'=>['chu','Câu hỏi'],'dap'=>['doan','Trả lời']]]]],
'goi'=>['ten'=>'Gọi ngay','an'=>1,'neo'=>'goi','o'=>['tieu_de'=>$td,'mo_ta'=>$mt,'bien_so'=>['chu','Dòng chữ trên bảng số xe (nằm trên số điện thoại)'],'anh'=>['anh','Ảnh nhóm (tách nền)'],'mo_ta_anh'=>$ma]],
'dang_ky'=>['ten'=>'Đăng ký test','neo'=>'dang-ky','o'=>['tieu_de'=>$td,'mo_ta'=>$mt,'mo_ta_khach'=>['doan','Đoạn giới thiệu cho khách nước ngoài (tiếng Anh)'],'ghi_chu'=>['chu','Ghi chú dưới địa chỉ'],'anh'=>['anh','Ảnh nhóm (tách nền)'],'mo_ta_anh'=>$ma]],
'nut'=>['ten'=>'Chữ trên nút','neo'=>'thu','o'=>[
	'test'=>['chu','Nút vàng trên đầu trang'],'test_menu'=>['chu','Nút trong menu điện thoại'],'chon_khoa'=>['chu','Nút chọn khoá'],'xem_video'=>['chu','Nút xem video'],
	'dang_nhap'=>['chu','Nút đăng nhập hệ thống'],'danh_gia'=>['chu','Nút đánh giá Google'],'hoi_zalo'=>['chu','Nút hỏi qua Zalo'],'dat_lich'=>['chu','Nút đặt lịch'],
	'nhan_zalo'=>['chu','Nút nhắn Zalo'],'test_online'=>['chu','Nút test online'],'chi_duong'=>['chu','Nút chỉ đường']]],
'chan_trang'=>['ten'=>'Chân trang','neo'=>'dang-ky','o'=>['mo_ta'=>['doan','Câu giới thiệu']]],
'phap_ly'=>['ten'=>'Thông tin minh bạch','neo'=>'dang-ky','ghi'=>'Hiện dưới chân trang và gửi cho Google. Ô nào để trống thì không hiện.','o'=>[
	'ten_day_du'=>['chu','Tên pháp lý','Đúng như trên giấy đăng ký kinh doanh.'],'ma_so_thue'=>['chu','Mã số thuế'],'giay_phep'=>['chu','Giấy phép hoạt động','Số giấy phép, nơi cấp.'],
	'dai_dien'=>['chu','Người chịu trách nhiệm'],'nam'=>['chu','Năm thành lập'],'email'=>['chu','Email liên hệ'],'gio'=>['chu','Giờ làm việc'],'bao_mat'=>['link','Link chính sách bảo mật']]],
'seo'=>['ten'=>'Google và chia sẻ','neo'=>'thu','ghi'=>'Nếu web đang dùng Yoast, Rank Math hoặc AIOSEO thì sửa tiêu đề và mô tả trong plugin đó, hai ô này sẽ tự nhường.','o'=>['tieu_de'=>['chu','Tiêu đề trên Google','Nên dưới 60 ký tự.'],'mo_ta'=>['doan','Mô tả trên Google','Nên dưới 155 ký tự.']]],
];
