<?php
defined('ABSPATH') || exit;

/** Bốn trang trong menu chính: Về Sitec, Lịch khai giảng, Tuyển dụng, Liên hệ. Chữ sửa trong "Trang chủ Sitec". */
class STC_Con {
	const TRANG=['ve-sitec'=>['ve_sitec','Về Sitec'],'lich-khai-giang'=>['khai_giang','Lịch khai giảng'],'tuyen-dung'=>['tuyen_dung','Tuyển dụng'],'lien-he'=>['lien_he','Liên hệ']];
	public static function dang(){ $s=(string)get_query_var('stc_con'); return isset(self::TRANG[$s])?$s:''; }
	public static function link($s){ return get_option('permalink_structure')?home_url('/'.$s.'/'):add_query_arg('stc_con',$s,home_url('/')); }
	/** Các đợt khai giảng còn hiệu lực. Ngày viết dạng 05/01/2027 mà đã qua thì tự ẩn. */
	public static function lich($d){
		$nay=wp_date('Y-m-d');
		return array_values(array_filter($d['khai_giang']['ds'],function($x) use($nay){ return $x['ngay']!==''&&!(preg_match('~^(\d{1,2})/(\d{1,2})/(\d{4})$~',$x['ngay'],$m)&&sprintf('%04d-%02d-%02d',$m[3],$m[2],$m[1])<$nay); }));
	}
	/** Trang chưa có nội dung: hiện "đang cập nhật" và xin Google khoan đưa lên tìm kiếm. */
	public static function trong($d,$s){ return $s==='ve-sitec'?$d['ve_sitec']['trang_thai']!=='hien':($s==='lich-khai-giang'?!self::lich($d):($s==='tuyen-dung'&&!$d['tuyen_dung']['ds'])); }
	public static function thong_tin($f,$s){ $k=self::TRANG[$s][0]; return ['ten'=>self::TRANG[$s][1],'tua'=>self::TRANG[$s][1].' | Sitec Tiếng Anh Dẫn Tour','mo_ta'=>$f->d[$k]['mo_ta'],'link'=>self::link($s)]; }
}

add_filter('query_vars',function($v){ $v[]='stc_con'; return $v; });
add_filter('request',function($v){
	if(is_admin()||!get_option('permalink_structure')) return $v;
	$d=trim((string)wp_parse_url((string)($_SERVER['REQUEST_URI']??''),PHP_URL_PATH),'/'); $g=trim((string)wp_parse_url(home_url(),PHP_URL_PATH),'/');
	if($g!==''&&strpos($d,$g.'/')===0) $d=substr($d,strlen($g)+1);
	// Đã có trang WordPress cùng đường dẫn thì nhường cho trang đó.
	return isset(STC_Con::TRANG[$d])&&!get_page_by_path($d)?['stc_con'=>$d]:$v;
},11);
add_action('pre_get_posts',function($q){
	if(is_admin()||!$q->is_main_query()||!$q->get('stc_con')) return;
	$q->is_home=true; $q->is_404=$q->is_page=$q->is_singular=false; $q->set('page_id',0); $q->set('posts_per_page',1); $q->set('no_found_rows',true);
},9);
add_action('wp',function(){
	$s=(string)get_query_var('stc_con'); if($s==='') return; global $wp_query;
	if(!STC_Con::dang()||in_array(STC_Con::TRANG[$s][0],STC_Noi_Dung::doc()['an'],true)){ $wp_query->set_404(); status_header(404); nocache_headers(); }
	else status_header(200);
});
add_filter('redirect_canonical',function($u){ return get_query_var('stc_con')?false:$u; });
add_filter('template_include',function($t){ return STC_Con::dang()&&!is_404()?STC_THU_MUC.'inc/mau-trang-con.php':$t; },100);
add_filter('body_class',function($c){ return STC_Con::dang()?array_diff($c,['home','blog']):$c; });
$stc_rm=function($o){ return function($x) use($o){ $s=STC_Con::dang(); return $s&&!is_404()?STC_Con::thong_tin(new STC_Hien_Thi(STC_Noi_Dung::doc()),$s)[$o]:$x; }; };
add_filter('rank_math/frontend/title',$stc_rm('tua')); add_filter('rank_math/frontend/description',$stc_rm('mo_ta'));
foreach(['rank_math/frontend/canonical','rank_math/opengraph/url'] as $k) add_filter($k,$stc_rm('link'));
add_filter('rank_math/frontend/robots',function($r){ if(($s=STC_Con::dang())&&STC_Con::trong(STC_Noi_Dung::doc(),$s)) $r['index']='noindex'; return $r; });
add_filter('wp_robots',function($r){ if(($s=STC_Con::dang())&&STC_Con::trong(STC_Noi_Dung::doc(),$s)) $r['noindex']=true; return $r; });
