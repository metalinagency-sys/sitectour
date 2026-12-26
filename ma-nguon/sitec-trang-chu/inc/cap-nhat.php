<?php
defined('ABSPATH') || exit;

/**
 * Báo và tải bản mới từ kho GitHub ghi ở dòng "Update URI" của plugin.
 * WordPress chỉ báo có bản mới; người quản trị bấm "Cập nhật" thì mới cài.
 */
define('STC_KHO','https://raw.githubusercontent.com/metalinagency-sys/sitectour/main/');

/**
 * Lấy một file trong kho. Kho để riêng tư thì cần dòng define('STC_KHOA_KHO','…') trong wp-config.php:
 * khoá chỉ đọc, chỉ của kho này, do chủ website tự tạo và tự dán. Khoá không nằm trong plugin và không gửi đi đâu ngoài api.github.com.
 */
function stc_lay_kho($ten,$them=[]){
	$tt=$them+['timeout'=>15];
	if(!defined('STC_KHOA_KHO')||STC_KHOA_KHO==='') return wp_remote_get(add_query_arg('t',time(),STC_KHO.$ten),$tt);
	return wp_remote_get('https://api.github.com/repos/metalinagency-sys/sitectour/contents/'.rawurlencode($ten).'?ref=main',$tt+['redirection'=>0,'headers'=>['Authorization'=>'Bearer '.STC_KHOA_KHO,'Accept'=>'application/vnd.github.raw+json','User-Agent'=>'Sitec-Trang-Chu']]);
}

add_filter('update_plugins_github.com',function($cu,$tt,$tep){
	if($tep!==plugin_basename(STC_THU_MUC.'sitec-trang-chu.php')) return $cu;
	$r=stc_lay_kho('ban-moi.json',['timeout'=>8]);
	if(is_wp_error($r)||wp_remote_retrieve_response_code($r)!==200) return $cu;
	$m=json_decode(wp_remote_retrieve_body($r),true);
	if(!is_array($m)||!preg_match('/^\d+\.\d+\.\d+$/',(string)($m['version']??''))||!preg_match('/^[a-f0-9]{64}$/',(string)($m['sha256']??''))) return $cu;
	return ['slug'=>'sitec-trang-chu','version'=>$m['version'],'url'=>'https://github.com/metalinagency-sys/sitectour',
		// Chỉ nhận gói nằm trong đúng kho này. Mã sha256 đi kèm để kiểm tra lại sau khi tải.
		'package'=>STC_KHO.'sitec-trang-chu-'.$m['version'].'.zip#'.$m['sha256'],
		'requires_php'=>'7.4','tested'=>(string)($m['tested']??'')];
},10,3);

/** Tải gói về rồi đối chiếu sha256, sai thì không cài. */
add_filter('upgrader_pre_download',function($kq,$goi){
	if($kq!==false||!is_string($goi)||strpos($goi,STC_KHO)!==0||strpos($goi,'#')===false) return $kq;
	list($u,$ma)=explode('#',$goi,2);
	require_once ABSPATH.'wp-admin/includes/file.php';
	$f=wp_tempnam('sitec-trang-chu.zip'); $r=stc_lay_kho(substr($u,strlen(STC_KHO)),['timeout'=>120,'stream'=>true,'filename'=>$f]);
	if(is_wp_error($r)||wp_remote_retrieve_response_code($r)!==200){ wp_delete_file($f); return is_wp_error($r)?$r:new WP_Error('stc_khong_tai','Chưa tải được gói cập nhật từ kho.'); }
	if(!hash_equals($ma,hash_file('sha256',$f))){ wp_delete_file($f); return new WP_Error('stc_sai_goi','Gói cập nhật tải về không khớp mã kiểm tra nên chưa cài. Thử lại sau vài phút.'); }
	return $f;
},10,2);

add_filter('plugin_action_links_'.plugin_basename(STC_THU_MUC.'sitec-trang-chu.php'),function($l){
	if(current_user_can('update_plugins')) $l[]='<a href="'.esc_url(self_admin_url('update-core.php?force-check=1')).'">Kiểm tra bản mới</a>';
	return $l;
});
