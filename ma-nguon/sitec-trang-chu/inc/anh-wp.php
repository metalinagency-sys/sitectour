<?php
defined('ABSPATH') || exit;

/**
 * Đưa ảnh có sẵn của trang vào Thư viện WordPress: tên tệp tiếng Việt không dấu, có mô tả ảnh, để Google Ảnh đọc được.
 * Mỗi ảnh chỉ đưa vào đúng một lần. Ảnh trong thư viện bị xoá thì trang tự dùng lại ảnh gốc của plugin.
 */
class STC_Anh {
	const O='stc_anh_wp';
	public static function ds(){ static $d; return $d??$d=json_decode(file_get_contents(STC_THU_MUC.'inc/anh-wp.json'),true); }
	private static function tat_ca(){ $r=[]; foreach(self::ds()['chia_se'] as $x) $r[$x['tep']]=$x; return $r+self::ds()['anh']; }
	/** ID trong thư viện của một ảnh có sẵn, 0 nếu chưa có. */
	public static function id($tep){
		static $m,$c=[]; if($m===null) $m=(array)get_option(self::O,[]);
		if(empty($m[$tep])) return 0;
		return $c[$tep]??$c[$tep]=(get_post_type((int)$m[$tep])==='attachment'&&wp_attachment_is_image((int)$m[$tep])?(int)$m[$tep]:0);
	}
	public static function con_thieu(){ $m=(array)get_option(self::O,[]); return array_diff_key(self::tat_ca(),$m); }
	/** Đưa vào thư viện một nhóm ảnh, trả về số ảnh còn lại. */
	public static function nhap($n=4){
		if(get_transient('stc_anh_dang')) return -1;
		$con=self::con_thieu(); if(!$con){ self::dai_dien(); return 0; }
		set_transient('stc_anh_dang',1,120);
		require_once ABSPATH.'wp-admin/includes/image.php'; require_once ABSPATH.'wp-admin/includes/file.php'; require_once ABSPATH.'wp-admin/includes/media.php';
		foreach(array_slice($con,0,$n,true) as $tep=>$x){
			$m=(array)get_option(self::O,[]); $m[$tep]=0; update_option(self::O,$m,false); // ghi trước, ảnh lỗi không làm kẹt cả loạt
			$goc=STC_THU_MUC.'assets/anh/'.$tep; if(!is_readable($goc)) continue;
			$u=wp_upload_bits($x['ten'].'.'.pathinfo($tep,PATHINFO_EXTENSION),null,file_get_contents($goc)); if(!empty($u['error'])) continue;
			$loai=wp_check_filetype($u['file']); if(!$loai['type']){ wp_delete_file($u['file']); continue; }
			$id=wp_insert_attachment(['post_mime_type'=>$loai['type'],'post_title'=>$x['alt'],'post_excerpt'=>'','post_content'=>$x['alt'],'post_status'=>'inherit'],$u['file'],0,true);
			if(is_wp_error($id)){ wp_delete_file($u['file']); continue; }
			update_post_meta($id,'_wp_attachment_image_alt',$x['alt']);
			wp_update_attachment_metadata($id,wp_generate_attachment_metadata($id,$u['file']));
			$m[$tep]=$id; update_option(self::O,$m,false);
		}
		delete_transient('stc_anh_dang');
		$c=count(self::con_thieu()); if(!$c) self::dai_dien();
		return $c;
	}
	/** Trang và bài chưa có Ảnh đại diện thì gắn ảnh tương ứng. Đã có thì giữ nguyên. */
	private static function dai_dien(){
		if(get_option('stc_anh_dai_dien')) return; update_option('stc_anh_dai_dien',1,false);
		$m=(array)get_option(self::O,[]);
		$gan=function($id,$a){ if($id&&$a&&!get_post_meta($id,'_thumbnail_id',true)) update_post_meta($id,'_thumbnail_id',(int)$a); };
		foreach(self::ds()['chia_se'] as $k=>$x) $gan($k==='chu'?STC_Noi_Dung::id_trang():(isset(STC_Con::TRANG[$k])?STC_Con::id($k):0),$m[$x['tep']]??0);
		foreach(get_posts(['post_type'=>'post','post_status'=>'any','numberposts'=>20,'meta_key'=>'_stc_anh']) as $b) $gan($b->ID,$m[(string)get_post_meta($b->ID,'_stc_anh',true)]??0);
		do_action('litespeed_purge_all');
	}
	/** Ảnh hiện khi gửi link trang này qua Zalo, Facebook: địa chỉ, mô tả. */
	public static function chia_se(){
		$k=STC_Con::dang()?:(get_query_var('stc_bai')?'bai-viet':'chu'); $x=self::ds()['chia_se'][$k]??self::ds()['chia_se']['chu'];
		$i=self::id($x['tep']); return [$i?wp_get_attachment_url($i):STC_URL.'assets/anh/'.$x['tep'],$x['alt']];
	}
	public static function the_og($bai=''){ list($u,$a)=self::chia_se(); $co=$bai===''?'<meta property="og:image:width" content="1200"><meta property="og:image:height" content="630"><meta property="og:image:alt" content="'.esc_attr($a).'">':''; return '<meta property="og:image" content="'.esc_url($bai?:$u).'">'.$co.'<meta name="twitter:card" content="summary_large_image">'; }
}

add_action('init',function(){ if(!wp_next_scheduled('stc_nhap_anh')&&!get_option('stc_anh_dai_dien')) wp_schedule_single_event(time()+20,'stc_nhap_anh'); });
add_action('stc_nhap_anh',function(){ if(STC_Anh::nhap(4)) wp_schedule_single_event(time()+30,'stc_nhap_anh'); });
// Máy chủ tắt lịch chạy nền thì mỗi lần người quản trị mở trang quản trị sẽ đưa thêm vài ảnh.
add_action('admin_init',function(){ if(!wp_doing_ajax()&&!get_option('stc_anh_dai_dien')&&current_user_can('manage_options')) STC_Anh::nhap(8); });
// Hiện ô Ảnh đại diện trong màn hình sửa trang.
add_action('init',function(){ add_post_type_support('page','thumbnail'); },20);
add_action('after_setup_theme',function(){ if(!current_theme_supports('post-thumbnails')) add_theme_support('post-thumbnails'); },99);

// Trang nào chưa có ảnh thì link gửi đi vẫn có hình.
foreach(['facebook','twitter'] as $m) add_action("rank_math/opengraph/$m/add_additional_images",function($a){
	if(is_object($a)&&method_exists($a,'has_images')&&method_exists($a,'add_image')&&!$a->has_images()) $a->add_image(is_singular('post')&&STC_Bai::la_bai()?STC_Bai::url_anh(get_post()):((STC_Ho_So::thong_tin(STC_Ho_So::dang())['anh']??'')?:STC_Anh::chia_se()[0]));
});

/** Ảnh trong trang chủ và trang lịch không nằm trong nội dung bài, nên khai thêm vào sơ đồ trang cho Google Ảnh. */
add_filter('rank_math/sitemap/urlimages',function($ra,$id){
	$la=(int)$id===STC_Noi_Dung::id_trang()?'chu':STC_Con::cua((int)$id); if($la!=='chu'&&$la!=='lich-khai-giang') return $ra;
	$ra=is_array($ra)?$ra:[]; $co=array_column($ra,'src');
	foreach(stc_anh_trang($la) as $u=>$a) if(!in_array($u,$co,true)) $ra[]=['src'=>$u,'title'=>$a,'alt'=>$a];
	return $ra;
},10,2);
function stc_anh_trang($la){
	$r=[]; $d=STC_Noi_Dung::doc();
	foreach($d['khoa']['ds'] as $k){ if($k['anh']!=='') $r[STC_Hien_Thi::src($k['anh'])]=$k['mo_ta_anh']; if($la==='chu') foreach($k['slide'] as $x) if($x['anh']!=='') $r[STC_Hien_Thi::src($x['anh'])]=$x['mo_ta_anh']; }
	if($la==='chu') foreach(STC_Anh::ds()['anh'] as $t=>$x) if(preg_match('/^f\d/',$t)) $r[STC_Hien_Thi::src($t)]=$x['alt'];
	return $r;
}
