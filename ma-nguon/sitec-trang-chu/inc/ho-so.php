<?php
defined('ABSPATH') || exit;

/**
 * Trang tác giả: mỗi người trong "Thành viên tại Sitec" có một trang thật trong mục Trang, nằm dưới /tac-gia/.
 * Không tạo tài khoản đăng nhập nào. Tên, chức vụ, ảnh, mạng xã hội lấy từ "Trang chủ Sitec"; phần giới thiệu gõ trong khung soạn thảo của trang.
 */
class STC_Ho_So {
	const O='stc_ho_so'; // ['goc'=>ID trang danh sách, 'nguoi'=>[mã tên => ID trang]]
	const MXH=['facebook'=>'Facebook','instagram'=>'Instagram','x'=>'X','linkedin'=>'LinkedIn','tiktok'=>'TikTok'];

	private static function so(){ $x=get_option(self::O); return (is_array($x)?$x:[])+['goc'=>0,'nguoi'=>[]]; }
	/** Tên mẫu hoặc trống thì chưa phải người thật. */
	public static function ma($ten){ $ten=trim((string)$ten); return $ten===''||strpos($ten,'Tên nhân sự')===0?'':sanitize_title($ten); }
	public static function goc(){ return (int)self::so()['goc']; }
	public static function id($ten){ $m=self::ma($ten); return $m===''?0:(int)(self::so()['nguoi'][$m]??0); }
	public static function link($ten){ $i=self::id($ten); return $i&&get_post_status($i)==='publish'?(string)get_permalink($i):''; }
	/** Trang này của ai; không phải trang hồ sơ thì null. */
	public static function nguoi($id,$d=null){
		$m=array_search((int)$id,array_map('intval',self::so()['nguoi']),true); if(!$id||$m===false) return null;
		$d=$d?:STC_Noi_Dung::doc(); foreach($d['nguoi_day']['ds'] as $x) if(self::ma($x['ten'])===(string)$m) return $x;
		return null;
	}
	public static function la($id){ return $id&&((int)$id===self::goc()||in_array((int)$id,array_map('intval',self::so()['nguoi']),true)); }
	public static function dang(){ return is_page()&&!isset($_GET['sitec_page'])&&!post_password_required()&&self::la(get_queried_object_id())?get_queried_object_id():0; }
	/** Chưa viết phần giới thiệu thì trang ghi "đang cập nhật" và xin Google khoan đưa lên tìm kiếm. */
	public static function trong($id){ return (int)$id===self::goc()?!STC_Noi_Dung::doc()['nguoi_day']['ds']:trim(wp_strip_all_tags((string)get_post_field('post_content',$id)))===''; }
	public static function mxh($x){ return array_filter(array_intersect_key($x,self::MXH),'strlen'); }
	public static function mo_ta($x){
		$v=$x['vai']===''?'':mb_strtolower(mb_substr($x['vai'],0,1)).mb_substr($x['vai'],1);
		return $x['ten'].', '.(stripos($v,'sitec')!==false?$v.'. Trung tâm ':($v!==''?$v.' tại ':'')).'Sitec Tiếng Anh Dẫn Tour.'.($x['gioi_thieu']!==''?' '.trim(preg_replace('/\s+/u',' ',$x['gioi_thieu'])):'');
	}
	public static function anh($x){ return $x['anh']===''?'':STC_Hien_Thi::src($x['anh']); }
	public static function thong_tin($id){
		if(!$id) return null; $x=self::nguoi($id); $t=html_entity_decode(wp_strip_all_tags(get_the_title($id)),ENT_QUOTES,'UTF-8');
		return ['ten'=>$t,'tua'=>$t.($x&&$x['vai']!==''?', '.$x['vai']:'').' | Sitec Tiếng Anh Dẫn Tour','mo_ta'=>$x?self::mo_ta($x):'Giáo viên, người phụ trách đào tạo và đội hỗ trợ của Sitec Tiếng Anh Dẫn Tour.','link'=>(string)get_permalink($id),'anh'=>$x?self::anh($x):''];
	}
	/** Thông tin một người cho Google. Cùng một @id ở mọi trang để Google hiểu là một người. */
	public static function person($x){
		$u=self::link($x['ten']); if($u==='') return [];
		return array_filter(['@type'=>'Person','@id'=>$u.'#nguoi','name'=>$x['ten'],'url'=>$u,'jobTitle'=>$x['vai'],'description'=>$x['gioi_thieu'],'image'=>self::anh($x),'worksFor'=>['@id'=>home_url('/').'#sitec'],'sameAs'=>array_values(self::mxh($x))]);
	}
	public static function bai($id,$n=6){ return get_posts(['post_type'=>'post','post_status'=>'publish','has_password'=>false,'numberposts'=>$n,'meta_key'=>'_stc_tac_gia','meta_value'=>(int)$id]); }
	/** Tác giả đã chọn cho bài viết. */
	public static function cua_bai($b){ $i=(int)get_post_meta($b->ID,'_stc_tac_gia',true); return $i&&get_post_status($i)==='publish'?self::nguoi($i):null; }

	/** Khớp các trang với danh sách thành viên: người mới thì tạo trang, đổi tên thì trang đổi tên theo, bỏ khỏi danh sách thì trang về nháp (không xoá). */
	public static function khop($cu=null){
		$so=self::so(); $ds=STC_Noi_Dung::doc()['nguoi_day']['ds']; $ten=[]; foreach($ds as $x) if(($m=self::ma($x['ten']))!=='') $ten[$m]=trim($x['ten']);
		$meta=['post_type'=>'page','post_status'=>'publish','post_content'=>'','comment_status'=>'closed','ping_status'=>'closed'];
		if($ten&&(!$so['goc']||!get_post_status($so['goc']))){
			$p=get_page_by_path('tac-gia'); $i=$p?0:wp_insert_post($meta+['post_title'=>'Đội ngũ Sitec','post_name'=>'tac-gia']);
			if(!$i||is_wp_error($i)) return; self::seo($i); $so['goc']=(int)$i; update_option(self::O,$so,false);
		}
		// Tên cũ mất đi mà tên mới cùng ảnh, hoặc tên này nằm trong tên kia (Xuân Hào, Nguyễn Xuân Hào), thì coi là đổi tên và giữ đường dẫn. Còn lại là người khác.
		if(is_array($cu)) foreach($ds as $x){
			$b=self::ma($x['ten']); if($b===''||isset($so['nguoi'][$b])) continue;
			foreach($cu as $y){ $a=self::ma($y['ten']??''); if($a===''||isset($ten[$a])||!isset($so['nguoi'][$a])) continue;
				$p=explode('-',$a); $q=explode('-',$b);
				if(($x['anh']!==''&&$x['anh']===($y['anh']??''))||!array_diff($p,$q)||!array_diff($q,$p)){ $so['nguoi'][$b]=$so['nguoi'][$a]; unset($so['nguoi'][$a]); break; } }
		}
		foreach($ten as $m=>$t){
			$i=(int)($so['nguoi'][$m]??0); $s=$i?get_post_status($i):false;
			if(!$s){ if($i&&$cu===null) continue; $i=wp_insert_post(wp_slash($meta+['post_title'=>$t,'post_name'=>$m,'post_parent'=>$so['goc']])); if(!$i||is_wp_error($i)) continue; $so['nguoi'][$m]=(int)$i; update_option(self::O,$so,false); self::seo($i); continue; }
			$sua=[]; if(get_post_field('post_title',$i,'raw')!==$t) $sua['post_title']=wp_slash($t);
			if($s==='draft'&&get_post_meta($i,'_stc_tu_nhap',true)){ $sua['post_status']='publish'; delete_post_meta($i,'_stc_tu_nhap'); }
			if($sua) wp_update_post(['ID'=>$i]+$sua);
		}
		foreach($so['nguoi'] as $m=>$i) if(!isset($ten[$m])&&get_post_status($i)==='publish'){ update_post_meta($i,'_stc_tu_nhap',1); wp_update_post(['ID'=>$i,'post_status'=>'draft']); }
		update_option(self::O,$so,false);
	}
	/** Phần này tự khai dữ liệu cho Google nên tắt loại "Article" mặc định của Rank Math. */
	private static function seo($i){ update_post_meta($i,'rank_math_rich_snippet','off'); }

	/** Hàng biểu tượng mạng xã hội, luôn hiện đủ. Mạng chưa có link thì chỉ là hình, bấm vào thẻ vẫn qua trang tác giả. */
	public static function hang($x,$ds=self::MXH){
		$h=''; foreach($ds as $k=>$t){ $s='<svg viewBox="0 0 24 24" aria-hidden="true"><path d="'.self::HINH[$k].'"/></svg>'; $u=$x[$k]??'';
			$h.=$u!==''?'<a href="'.esc_url($u).'" target="_blank" rel="me noopener" aria-label="'.esc_attr($t.' của '.$x['ten']).'">'.$s.'</a>':'<span aria-hidden="true">'.$s.'</span>'; }
		return '<div class="mxh">'.$h.'</div>';
	}
	/** Các kênh của trung tâm, link sửa ở mục Liên hệ chung. */
	const KENH=['facebook'=>'Facebook','tiktok'=>'TikTok','youtube'=>'YouTube','instagram'=>'Instagram','x'=>'X','linkedin'=>'LinkedIn'];
	const HINH=['youtube'=>'M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z','facebook'=>'M9.101 23.691v-7.98H6.627v-3.667h2.474v-1.58c0-4.085 1.848-5.978 5.858-5.978.401 0 .955.042 1.468.103a8.68 8.68 0 0 1 1.141.195v3.325a8.623 8.623 0 0 0-.653-.036 26.805 26.805 0 0 0-.733-.009c-.707 0-1.259.096-1.675.309a1.686 1.686 0 0 0-.679.622c-.258.42-.374.995-.374 1.752v1.297h3.919l-.386 2.103-.287 1.564h-3.246v8.245C19.396 23.238 24 18.179 24 12.044c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.628 3.874 10.35 9.101 11.647Z','instagram'=>'M7.0301.084c-1.2768.0602-2.1487.264-2.911.5634-.7888.3075-1.4575.72-2.1228 1.3877-.6652.6677-1.075 1.3368-1.3802 2.127-.2954.7638-.4956 1.6365-.552 2.914-.0564 1.2775-.0689 1.6882-.0626 4.947.0062 3.2586.0206 3.6671.0825 4.9473.061 1.2765.264 2.1482.5635 2.9107.308.7889.72 1.4573 1.388 2.1228.6679.6655 1.3365 1.0743 2.1285 1.38.7632.295 1.6361.4961 2.9134.552 1.2773.056 1.6884.069 4.9462.0627 3.2578-.0062 3.668-.0207 4.9478-.0814 1.28-.0607 2.147-.2652 2.9098-.5633.7889-.3086 1.4578-.72 2.1228-1.3881.665-.6682 1.0745-1.3378 1.3795-2.1284.2957-.7632.4966-1.636.552-2.9124.056-1.2809.0692-1.6898.063-4.948-.0063-3.2583-.021-3.6668-.0817-4.9465-.0607-1.2797-.264-2.1487-.5633-2.9117-.3084-.7889-.72-1.4568-1.3876-2.1228C21.2982 1.33 20.628.9208 19.8378.6165 19.074.321 18.2017.1197 16.9244.0645 15.6471.0093 15.236-.005 11.977.0014 8.718.0076 8.31.0215 7.0301.0839m.1402 21.6932c-1.17-.0509-1.8053-.2453-2.2287-.408-.5606-.216-.96-.4771-1.3819-.895-.422-.4178-.6811-.8186-.9-1.378-.1644-.4234-.3624-1.058-.4171-2.228-.0595-1.2645-.072-1.6442-.079-4.848-.007-3.2037.0053-3.583.0607-4.848.05-1.169.2456-1.805.408-2.2282.216-.5613.4762-.96.895-1.3816.4188-.4217.8184-.6814 1.3783-.9003.423-.1651 1.0575-.3614 2.227-.4171 1.2655-.06 1.6447-.072 4.848-.079 3.2033-.007 3.5835.005 4.8495.0608 1.169.0508 1.8053.2445 2.228.408.5608.216.96.4754 1.3816.895.4217.4194.6816.8176.9005 1.3787.1653.4217.3617 1.056.4169 2.2263.0602 1.2655.0739 1.645.0796 4.848.0058 3.203-.0055 3.5834-.061 4.848-.051 1.17-.245 1.8055-.408 2.2294-.216.5604-.4763.96-.8954 1.3814-.419.4215-.8181.6811-1.3783.9-.4224.1649-1.0577.3617-2.2262.4174-1.2656.0595-1.6448.072-4.8493.079-3.2045.007-3.5825-.006-4.848-.0608M16.953 5.5864A1.44 1.44 0 1 0 18.39 4.144a1.44 1.44 0 0 0-1.437 1.4424M5.8385 12.012c.0067 3.4032 2.7706 6.1557 6.173 6.1493 3.4026-.0065 6.157-2.7701 6.1506-6.1733-.0065-3.4032-2.771-6.1565-6.174-6.1498-3.403.0067-6.156 2.771-6.1496 6.1738M8 12.0077a4 4 0 1 1 4.008 3.9921A3.9996 3.9996 0 0 1 8 12.0077','x'=>'M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z','linkedin'=>'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z','tiktok'=>'M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z'];
}

add_action('stc_da_luu',function($cu){ STC_Ho_So::khop($cu); });
add_action('admin_init',function(){
	if((int)get_option('stc_ho_so_ban')>=1||wp_doing_ajax()||!current_user_can('manage_options')||!add_option('stc_ho_so_ban',1)) return;
	STC_Ho_So::khop();
});
add_filter('template_include',function($t){ return STC_Ho_So::dang()&&!is_404()?STC_THU_MUC.'inc/mau-ho-so.php':$t; },100);
add_filter('rank_math/frontend/title',function($x){ $i=STC_Ho_So::dang(); return $i&&!get_post_meta($i,'rank_math_title',true)?STC_Ho_So::thong_tin($i)['tua']:$x; });
add_filter('rank_math/frontend/description',function($x){ $i=STC_Ho_So::dang(); return $i&&!get_post_meta($i,'rank_math_description',true)?STC_Ho_So::thong_tin($i)['mo_ta']:$x; });
add_filter('rank_math/frontend/robots',function($r){ if(($i=STC_Ho_So::dang())&&STC_Ho_So::trong($i)) $r['index']='noindex'; return $r; });
add_filter('wp_robots',function($r){ if(($i=STC_Ho_So::dang())&&STC_Ho_So::trong($i)) $r['noindex']=true; return $r; });
add_filter('rank_math/sitemap/entry',function($u,$loai,$b){ return $loai==='post'&&is_object($b)&&isset($b->ID)&&STC_Ho_So::la($b->ID)&&STC_Ho_So::trong($b->ID)?false:$u; },10,3);
add_filter('rank_math/sitemap/urlimages',function($ra,$id){ $x=STC_Ho_So::nguoi((int)$id); if(!$x||$x['anh']==='') return $ra; $ra=is_array($ra)?$ra:[]; $u=STC_Ho_So::anh($x); if(!in_array($u,array_column($ra,'src'),true)) $ra[]=['src'=>$u,'title'=>$x['ten'],'alt'=>$x['ten'].', '.$x['vai']]; return $ra; },10,2);
/** Bài viết đã chọn tác giả thì khai đúng người đó, trỏ về trang hồ sơ. */
add_filter('rank_math/json_ld',function($j){
	if(!is_singular('post')||!($x=STC_Ho_So::cua_bai(get_queried_object()))||!($p=STC_Ho_So::person($x))) return $j;
	foreach($j as $k=>$v) if(is_array($v)&&isset($v['@type'])&&preg_match('/Article|BlogPosting/',implode(' ',(array)$v['@type']))) $j[$k]['author']=$p;
	unset($j['ProfilePage']); return $j;
},999);

/* Trong quản trị */
add_filter('page_row_actions',function($a,$b){ return STC_Ho_So::la($b->ID)&&current_user_can('edit_pages')?['stc'=>'<a href="'.esc_url(admin_url('admin.php?page=sitec-trang-chu#nguoi_day')).'">Sửa ảnh, chức vụ, mạng xã hội</a>']+$a:$a; },10,2);
add_filter('display_post_states',function($t,$b){ if(STC_Ho_So::la($b->ID)&&STC_Ho_So::trong($b->ID)) $t['stc']='Đang cập nhật'; return $t; },10,2);
add_action('admin_notices',function(){
	$m=get_current_screen(); if(!$m||$m->base!=='post'||$m->post_type!=='page') return; $i=(int)($_GET['post']??0); if(!STC_Ho_So::la($i)||$i===STC_Ho_So::goc()) return;
	echo '<div class="notice notice-info"><p>Đây là trang tác giả. Viết phần giới thiệu vào khung soạn thảo bên dưới, viết xong thì chữ "đang cập nhật" tự mất. Tên, chức vụ, ảnh và link mạng xã hội thì <a href="'.esc_url(admin_url('admin.php?page=sitec-trang-chu#nguoi_day')).'"><b>sửa trong Trang chủ Sitec</b></a>.</p></div>';
});
add_action('add_meta_boxes_post',function(){
	add_meta_box('stc_tac_gia','Tác giả hiện trên bài',function($b){
		wp_nonce_field('stc_tac_gia','stc_tg_khoa'); $c=(int)get_post_meta($b->ID,'_stc_tac_gia',true);
		echo '<p><label for="stc_tg" class="screen-reader-text">Tác giả hiện trên bài</label><select name="stc_tg" id="stc_tg" style="width:100%"><option value="0">Sitec Tiếng Anh Dẫn Tour</option>';
		foreach(STC_Noi_Dung::doc()['nguoi_day']['ds'] as $x) if($i=STC_Ho_So::id($x['ten'])) echo '<option value="'.$i.'"'.selected($c,$i,false).'>'.esc_html($x['ten'].', '.$x['vai']).'</option>';
		echo '</select></p><p class="description">Chọn đúng người viết hoặc người duyệt nội dung. Tên sẽ dẫn về trang tác giả.</p>';
	},'post','side','high');
});
add_action('save_post_post',function($id){
	if(!isset($_POST['stc_tg'],$_POST['stc_tg_khoa'])||!wp_verify_nonce($_POST['stc_tg_khoa'],'stc_tac_gia')||wp_is_post_autosave($id)||wp_is_post_revision($id)||!current_user_can('edit_post',$id)) return;
	$i=(int)$_POST['stc_tg']; if($i&&STC_Ho_So::nguoi($i)) update_post_meta($id,'_stc_tac_gia',$i); else delete_post_meta($id,'_stc_tac_gia');
});
