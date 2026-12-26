<?php
defined('ABSPATH') || exit;

add_action('admin_menu',function(){
	add_menu_page('Trang chủ Sitec','Trang chủ Sitec','edit_pages','sitec-trang-chu',function(){
		echo '<div class="wrap" id="stc"><h1>Trang chủ Sitec</h1><p>Đang mở phần quản trị…</p><noscript>Phần này cần bật JavaScript.</noscript></div>';
	},'dashicons-admin-home',3);
});
add_filter('plugin_action_links_'.plugin_basename(STC_THU_MUC.'sitec-trang-chu.php'),function($l){
	array_unshift($l,'<a href="'.esc_url(admin_url('admin.php?page=sitec-trang-chu')).'">Sửa nội dung</a>'); return $l;
});

function stc_lich_su(){
	$ra=[]; $doi=function($x,$i){ return ['i'=>$i,'luc'=>wp_date('H:i d/m/Y',$x['luc']),'ai'=>$x['ai']]; };
	foreach(get_option(STC_Noi_Dung::LS,[]) as $i=>$x) $ra[]=$doi($x,$i);
	return $ra;
}
/** URL ảnh nhỏ cho mọi ảnh trong thư viện đang được dùng. */
function stc_anh_nho($v,&$ra=[]){
	foreach($v as $x){ if(is_array($x)) stc_anh_nho($x,$ra); elseif(is_int($x)&&$x>0) $ra[$x]=(string)wp_get_attachment_image_url($x,'medium'); }
	return $ra;
}
add_action('admin_enqueue_scripts',function($h){
	if($h!=='toplevel_page_sitec-trang-chu') return;
	wp_enqueue_media();
	wp_enqueue_style('stc-qt',STC_URL.'quan-tri/quan-tri.css',[],STC_BAN);
	wp_enqueue_script('stc-qt',STC_URL.'quan-tri/quan-tri.js',[],STC_BAN,true);
	$d=STC_Noi_Dung::doc(); $id=STC_Noi_Dung::id_trang();
	wp_add_inline_script('stc-qt','window.STC='.wp_json_encode([
		'muc'=>STC_Noi_Dung::muc(),'d'=>STC_Noi_Dung::dau($d),'ban'=>STC_Noi_Dung::ban(),'goc_anh'=>STC_Hien_Thi::goc_anh(),'anh_nho'=>(object)stc_anh_nho($d),
		'trang'=>array_map(function($k){ return add_query_arg('stc_xem_truoc',1,STC_Con::link($k)); },array_combine(array_keys(STC_Con::TRANG),array_keys(STC_Con::TRANG))),'lich_su'=>stc_lich_su(),'ajax'=>admin_url('admin-ajax.php'),'khoa'=>wp_create_nonce('stc'),'xem'=>$id?get_permalink($id):'','sua_trang'=>$id?get_edit_post_link($id,'raw'):'',
		'trang_thai'=>$id?get_post_status($id):'','la_trang_chu'=>$id&&get_option('show_on_front')==='page'&&(int)get_option('page_on_front')===$id,
	],JSON_HEX_TAG|JSON_UNESCAPED_UNICODE),'before');
});

function stc_kiem(){
	if(!check_ajax_referer('stc','khoa',false)) wp_send_json_error('Phiên làm việc đã hết hạn. Mở lại trang này ở tab mới, đăng nhập rồi thử lưu lại.',403);
	if(!current_user_can('edit_pages')) wp_send_json_error('Tài khoản này không có quyền sửa trang.',403);
}
function stc_nhan(){
	$v=json_decode(wp_unslash($_POST['d']??''),true);
	if(!is_array($v)) wp_send_json_error('Dữ liệu gửi lên bị lỗi, chưa lưu gì cả.',400);
	return STC_Noi_Dung::nhan($v);
}
add_action('wp_ajax_stc_luu',function(){
	stc_kiem(); $v=stc_nhan();
	if((int)($_POST['ban']??0)!==STC_Noi_Dung::ban()) wp_send_json_error('Có người khác vừa lưu bản mới hơn. Tải lại trang này để lấy bản đó rồi sửa tiếp, kẻo đè mất phần của họ.',409);
	$m=STC_Noi_Dung::luu($v);
	wp_send_json_success(['ban'=>$m['ban'],'d'=>STC_Noi_Dung::dau($m['d']),'anh_nho'=>(object)stc_anh_nho($m['d']),'lich_su'=>stc_lich_su()]);
});
add_action('wp_ajax_stc_xem',function(){
	stc_kiem(); set_transient('stc_xem_'.get_current_user_id(),stc_nhan(),HOUR_IN_SECONDS);
	$id=STC_Noi_Dung::id_trang(); if(!$id) wp_send_json_error('Chưa có trang nào dùng mẫu Trang chủ Sitec.',404);
	wp_send_json_success(add_query_arg(['page_id'=>$id,'preview'=>'true','stc_xem_truoc'=>1],home_url('/')));
});
add_action('wp_ajax_stc_ban_cu',function(){
	stc_kiem(); $i=$_POST['i']??''; $ls=get_option(STC_Noi_Dung::LS,[]);
	if($i==='goc') $d=STC_Noi_Dung::loc([]); elseif(isset($ls[(int)$i])) $d=STC_Noi_Dung::loc(STC_Noi_Dung::nang($ls[(int)$i])); else wp_send_json_error('Không tìm thấy bản này.',404);
	wp_send_json_success(['d'=>STC_Noi_Dung::dau($d),'anh_nho'=>(object)stc_anh_nho($d)]);
});
