<?php
defined('ABSPATH') || exit;

/** Trang danh sách bài (/bai-viet/) và trang đọc bài, cùng giao diện với trang chủ. Bài soạn trong mục Bài viết của WordPress. */
class STC_Bai {
	const DUONG='bai-viet';
	const MOI_TRANG=9;
	/** Ảnh dùng khi bài chưa có ảnh đại diện. */
	const ANH=['f1.webp','g3.webp','khoa2-noi-chuyen-voi-khach-o-cho.webp','w3.webp','khoa2-dan-khach-xem-chung-cu.webp','f2.webp'];

	/** Trang chọn làm "Trang bài viết" trong Cài đặt > Đọc thì dùng trang đó, chưa chọn thì dùng /bai-viet/. */
	public static function link($n=1){
		$p=(int)get_option('page_for_posts'); $u=$p?get_permalink($p):(get_option('permalink_structure')?home_url('/'.self::DUONG.'/'):add_query_arg('stc_bai',1,home_url('/')));
		return $n<2?$u:(get_option('permalink_structure')?trailingslashit($u).user_trailingslashit('page/'.$n):add_query_arg('paged',$n,$u));
	}
	public static function la_ds(){ return !get_query_var('stc_con')&&(get_query_var('stc_bai')||(is_home()&&!is_front_page())); }
	public static function la_bai(){ return is_singular('post')&&!isset($_GET['sitec_page']); }
	/** Bài "Hello world!" WordPress tự tạo thì không đưa ra cho khách. */
	private static function bo(){ static $i; if($i===null){ $h=get_page_by_path('hello-world',OBJECT,'post'); $i=$h?[(int)$h->ID]:[]; } return $i; }
	public static function moi($n,$tru=[],$them=[]){
		return get_posts($them+['numberposts'=>$n,'post_status'=>'publish','has_password'=>false,'post__not_in'=>array_merge(self::bo(),$tru)]);
	}
	public static function co_bai(){ static $c; return $c??$c=(bool)self::moi(1); }
	public static function lien_quan($b,$n=3){
		$r=self::moi($n,[$b->ID],['category__in'=>wp_get_post_categories($b->ID)]);
		return count($r)<$n?array_merge($r,self::moi($n-count($r),array_merge([$b->ID],wp_list_pluck($r,'ID')))):$r;
	}
	public static function anh($b,$co,$them=''){
		if($i=get_post_thumbnail_id($b)) return wp_get_attachment_image($i,'large',false,['sizes'=>$co,'alt'=>trim((string)get_post_meta($i,'_wp_attachment_image_alt',true))?:get_the_title($b)]+($them?['fetchpriority'=>'high','loading'=>'eager']:['loading'=>'lazy']));
		$a=(string)get_post_meta($b->ID,'_stc_anh',true); if(!isset(STC_Hien_Thi::kich_thuoc()[$a])) $a=self::ANH[$b->ID%count(self::ANH)];
		list($w,$h)=STC_Hien_Thi::kich_thuoc()[$a];
		return '<img '.STC_Hien_Thi::bo($a,$co).' alt="'.esc_attr(get_the_title($b)).'" width="'.(int)$w.'" height="'.(int)$h.'" '.($them?:'loading="lazy"').'>';
	}
	public static function url_anh($b){ if($u=get_the_post_thumbnail_url($b,'large')) return $u; $a=(string)get_post_meta($b->ID,'_stc_anh',true); return STC_Hien_Thi::src(isset(STC_Hien_Thi::kich_thuoc()[$a])?$a:self::ANH[$b->ID%count(self::ANH)]); }
	public static function phut($b){ return max(1,(int)round(count(preg_split('/\s+/u',trim(wp_strip_all_tags($b->post_content))))/220)); }
	public static function tom_tat($b,$n=26){ return wp_trim_words(has_excerpt($b)?$b->post_excerpt:wp_strip_all_tags(strip_shortcodes($b->post_content)),$n,'…'); }
	/** Tên hiện dưới bài. Tài khoản còn để tên máy như "admin" thì ghi tên Sitec thay vì lộ tên đăng nhập. */
	public static function tac_gia($b){
		if($x=STC_Ho_So::cua_bai($b)) return ['ten'=>$x['ten'],'gioi_thieu'=>$x['gioi_thieu'],'nguoi'=>true,'x'=>$x,'link'=>STC_Ho_So::link($x['ten'])];
		$u=get_userdata($b->post_author); $t=$u?trim($u->display_name):'';
		$may=$t===''||strcasecmp($t,$u->user_login)===0||in_array(strtolower($t),['admin','administrator','sitec'],true);
		return $may?['ten'=>'Sitec Tiếng Anh Dẫn Tour','gioi_thieu'=>'','nguoi'=>false]:['ten'=>$t,'gioi_thieu'=>trim((string)$u->description),'nguoi'=>true];
	}
	public static function the($b,$to=false){
		echo '<article class="bx'.($to?' to':'').'"><a href="'.esc_url(get_permalink($b)).'"><span class="ba">'.self::anh($b,$to?'(max-width:900px) 92vw,640px':'(max-width:900px) 92vw,400px').'</span><span class="bc"><b class="bt">'.esc_html(get_the_title($b)).'</b><span>'.esc_html(self::tom_tat($b,$to?34:20)).'</span><small><time datetime="'.get_the_date('Y-m-d',$b).'">'.get_the_date('d/m/Y',$b).'</time>, đọc '.self::phut($b).' phút</small></span></a></article>';
	}
	/** Gắn id cho các đề mục và lập mục lục. */
	public static function muc_luc($h){
		$ml=[]; $co=[];
		$h=preg_replace_callback('/<h2([^>]*)>(.*?)<\/h2>/isu',function($m) use(&$ml,&$co){
			$t=trim(wp_strip_all_tags($m[2])); if(preg_match('/\sid="([^"]+)"/',$m[1],$i)) $id=$i[1];
			else { $id=$g=sanitize_title($t)?:'muc'; for($k=2;isset($co[$id]);$k++) $id=$g.'-'.$k; $m[1].=' id="'.esc_attr($id).'"'; }
			$co[$id]=1; $ml[]=[$id,$t]; return '<h2'.$m[1].'>'.$m[2].'</h2>'; },$h);
		return [$h,$ml];
	}
	public static function dau_trang($f,$b=null,$con=''){
		$hs=STC_Ho_So::dang(); $tc=$con?STC_Con::thong_tin($f,$con):STC_Ho_So::thong_tin($hs);
		echo STC_Hien_Thi::css();
		if(!STC_Hien_Thi::co_plugin_seo()){
			$t=$tc?$tc['tua']:($b?get_the_title($b).' | Sitec':'Bài viết tiếng Anh dẫn tour | Sitec'); $m=$tc?$tc['mo_ta']:($b?self::tom_tat($b,28):$f->d['bai_viet']['mo_ta']);
			echo '<title>'.esc_html($t).'</title><meta name="description" content="'.esc_attr($m).'"><meta property="og:type" content="'.($b?'article':'website').'"><meta property="og:title" content="'.esc_attr($t).'"><meta property="og:description" content="'.esc_attr($m).'">'.STC_Anh::the_og($b?self::url_anh($b):($hs?$tc['anh']:'')).''."\n";
			if(!$b) echo '<link rel="canonical" href="'.esc_url($tc?$tc['link']:self::link(max(1,(int)get_query_var('paged')))).'">'."\n";
		}
		$u=home_url('/'); $o=['@type'=>'EducationalOrganization','@id'=>$u.'#sitec','name'=>'Sitec Tiếng Anh Dẫn Tour','url'=>$u,'logo'=>['@type'=>'ImageObject','url'=>has_site_icon()?get_site_icon_url(512):STC_Hien_Thi::goc_anh().'logo-sitec.svg']];
		$ds=[['Trang chủ',$u],$tc?[$tc['ten'],$tc['link']]:['Bài viết',self::link()]]; if($b) $ds[]=[get_the_title($b),get_permalink($b)];
		if($hs&&$hs!==($gc=STC_Ho_So::goc())) array_splice($ds,1,0,[[get_the_title($gc),get_permalink($gc)]]);
		$g=[['@type'=>'BreadcrumbList','itemListElement'=>array_map(function($x,$i){ return ['@type'=>'ListItem','position'=>$i+1,'name'=>$x[0],'item'=>$x[1]]; },$ds,array_keys($ds))]];
		if($b){ $a=self::tac_gia($b);
			$g[]=['@type'=>'BlogPosting','@id'=>get_permalink($b).'#bai','headline'=>get_the_title($b),'description'=>self::tom_tat($b,28),'image'=>self::url_anh($b),'datePublished'=>get_the_date('c',$b),'dateModified'=>get_the_modified_date('c',$b),'inLanguage'=>'vi','mainEntityOfPage'=>get_permalink($b),'author'=>!empty($a['x'])?STC_Ho_So::person($a['x']):($a['nguoi']?array_filter(['@type'=>'Person','name'=>$a['ten'],'description'=>$a['gioi_thieu'],'worksFor'=>['@id'=>$u.'#sitec']]):$o),'publisher'=>$o]; }
		// Trang tác giả: khai rõ đây là hồ sơ của ai, người đó làm ở đâu, có những kênh nào. Rank Math bản miễn phí không khai phần này.
		if($hs&&($x=STC_Ho_So::nguoi($hs,$f->d))&&($p=STC_Ho_So::person($x))) echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@graph'=>[['@type'=>'ProfilePage','@id'=>$tc['link'].'#ho-so','url'=>$tc['link'],'name'=>$tc['tua'],'inLanguage'=>'vi','dateCreated'=>get_the_date('c',$hs),'dateModified'=>get_the_modified_date('c',$hs),'mainEntity'=>['@id'=>$p['@id']]],$p,$o]],JSON_HEX_TAG|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)."</script>\n";
		// Rank Math đã tự khai bài viết và đường dẫn cho Google thì không khai lặp.
		if(!STC_Hien_Thi::co_plugin_seo()) echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@graph'=>$g],JSON_HEX_TAG|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)."</script>\n";
	}
}

/* /bai-viet/ và /bai-viet/page/2/ : tự nhận đường dẫn, không cần lưu lại Cài đặt > Đường dẫn tĩnh. */
add_filter('query_vars',function($v){ $v[]='stc_bai'; return $v; });
add_filter('request',function($v){
	if(is_admin()) return $v;
	if(!get_option('page_for_posts')&&get_option('permalink_structure')){
		$d=trim((string)wp_parse_url((string)($_SERVER['REQUEST_URI']??''),PHP_URL_PATH),'/'); $g=trim((string)wp_parse_url(home_url(),PHP_URL_PATH),'/');
		if($g!==''&&strpos($d,$g.'/')===0) $d=substr($d,strlen($g)+1);
		if(preg_match('~^'.STC_Bai::DUONG.'(?:/page/(\d+))?$~',$d,$m)) $v=['stc_bai'=>1,'paged'=>max(1,(int)($m[1]??1))];
	}
	return $v;
});
add_action('pre_get_posts',function($q){
	if(is_admin()||!$q->is_main_query()||$q->get('stc_con')||!($q->get('stc_bai')||($q->is_home()&&!$q->is_front_page()))) return;
	if($q->get('stc_bai')){ $q->is_home=true; $q->is_404=false; $q->is_page=false; $q->is_singular=false; $q->set('page_id',0); }
	$q->set('post_type','post'); $q->set('posts_per_page',STC_Bai::MOI_TRANG); $q->set('ignore_sticky_posts',true);
	if($h=get_page_by_path('hello-world',OBJECT,'post')) $q->set('post__not_in',[(int)$h->ID]);
});
// Số trang vượt quá số bài thì báo 404, khỏi để Google đọc trang trống.
add_action('wp',function(){ global $wp_query; if(get_query_var('stc_bai')&&get_query_var('paged')>1&&!$wp_query->posts){ $wp_query->set_404(); status_header(404); nocache_headers(); } });
add_filter('redirect_canonical',function($u){ return get_query_var('stc_bai')?false:$u; });
add_filter('template_include',function($t){
	if(STC_Bai::la_ds()&&!is_404()) return STC_THU_MUC.'inc/mau-danh-sach.php';
	return STC_Bai::la_bai()?STC_THU_MUC.'inc/mau-bai.php':$t;
},99);
add_filter('body_class',function($c){ if(STC_Bai::la_ds()) $c=array_diff($c,['home']); return $c; });
// Rank Math coi /bai-viet/ là trang chủ nếu không được chỉ, nên khai rõ tên, mô tả và địa chỉ.
add_filter('rank_math/frontend/title',function($x){ return get_query_var('stc_bai')?'Bài viết tiếng Anh dẫn tour'.(get_query_var('paged')>1?', trang '.(int)get_query_var('paged'):'').' | Sitec':$x; });
add_filter('rank_math/frontend/description',function($x){ return get_query_var('stc_bai')?STC_Noi_Dung::doc()['bai_viet']['mo_ta']:$x; });
foreach(['rank_math/frontend/canonical','rank_math/opengraph/url'] as $k) add_filter($k,function($x){ return get_query_var('stc_bai')?STC_Bai::link(max(1,(int)get_query_var('paged'))):$x; });

/* Ba bài soạn sẵn: tạo một lần ở dạng NHÁP, người quản trị đọc rồi tự bấm Đăng. */
add_action('admin_init',function(){
	if(get_option('stc_bai_mau')||wp_doing_ajax()||!current_user_can('publish_posts')||!current_user_can('manage_options')) return;
	update_option('stc_bai_mau',1,false);
	foreach(require STC_THU_MUC.'inc/bai-mau.php' as $x) if(!get_page_by_path($x['duong'],OBJECT,'post')){
		$id=wp_insert_post(['post_title'=>$x['ten'],'post_name'=>$x['duong'],'post_excerpt'=>$x['tom_tat'],'post_content'=>$x['than'],'post_status'=>'draft','post_type'=>'post']);
		if($id&&!is_wp_error($id)){ update_post_meta($id,'_stc_anh',$x['anh']); update_post_meta($id,'rank_math_description',$x['tom_tat']); }
	}
});
