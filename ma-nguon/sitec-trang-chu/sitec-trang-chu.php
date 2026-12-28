<?php
/**
 * Plugin Name: Sitec Trang Chủ
 * Description: Trang chủ Sitec Tiếng Anh Dẫn Tour, kèm phần quản trị để sửa chữ, ảnh, khoá học, video, đánh giá và hỏi đáp mà không cần đụng tới code.
 * Version: 1.9.1
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Sitec
 * Update URI: https://github.com/metalinagency-sys/sitectour
 * License: GPL-2.0-or-later
 * Text Domain: sitec-trang-chu
 */
defined('ABSPATH') || exit;

define('STC_BAN','1.9.1');
define('STC_THU_MUC',plugin_dir_path(__FILE__));
define('STC_URL',plugin_dir_url(__FILE__));
define('STC_MAU','sitec-trang-chu');

require STC_THU_MUC.'inc/noi-dung.php';
require STC_THU_MUC.'inc/hien-thi.php';
require STC_THU_MUC.'inc/bai-viet.php';
require STC_THU_MUC.'inc/trang-con.php';
require STC_THU_MUC.'inc/anh-wp.php';
require STC_THU_MUC.'inc/nhan-mat.php';
require STC_THU_MUC.'inc/ho-so.php';
require STC_THU_MUC.'inc/bao-ve.php';
require STC_THU_MUC.'inc/phieu.php';
require STC_THU_MUC.'inc/cap-nhat.php';
if(is_admin()) require STC_THU_MUC.'inc/quan-tri.php';

/** Bật plugin: tạo sẵn một trang NHÁP dùng mẫu này. Trang chủ đang chạy không bị đổi. */
register_activation_hook(__FILE__,function(){
	STC_Con::tao(true); update_option('stc_trang_con_ban',1);
	if(STC_Noi_Dung::id_trang()) return;
	$id=wp_insert_post(['post_title'=>'Trang chủ Sitec (mới)','post_name'=>'trang-chu-sitec','post_type'=>'page','post_status'=>'draft','post_content'=>'']);
	if($id && !is_wp_error($id)){ update_post_meta($id,'_wp_page_template',STC_MAU); update_option('stc_trang',$id,false);
		// Rank Math lấy tiêu đề và mô tả từ trang, nên điền sẵn cho khỏi hiện tên trang nháp trên Google.
		$s=STC_Noi_Dung::goc()['seo']; update_post_meta($id,'rank_math_title',$s['tieu_de']); update_post_meta($id,'rank_math_description',$s['mo_ta']); }
});
