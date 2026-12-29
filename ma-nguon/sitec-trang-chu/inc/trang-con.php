<?php
defined('ABSPATH') || exit;

/** Bốn trang trong menu chính: Về Sitec, Lịch khai giảng, Tuyển dụng, Liên hệ. Chữ sửa trong "Trang chủ Sitec". */
class STC_Con {
	const TRANG=['ve-sitec'=>['ve_sitec','Về Sitec'],'lich-khai-giang'=>['khai_giang','Lịch khai giảng'],'tuyen-dung'=>['tuyen_dung','Tuyển dụng'],'lien-he'=>['lien_he','Liên hệ']];
	/** Mỗi trang là một trang thật trong mục "Trang" của WordPress: [đường dẫn gốc => ID]. */
	const O='stc_trang_con';
	public static function ds_id(){ $x=get_option(self::O); return is_array($x)?$x:[]; }
	public static function id($s){ return (int)(self::ds_id()[$s]??0); }
	/** Trang bị chuyển về nháp hoặc bỏ thùng rác thì không hiện trong menu. */
	public static function hien($s){ $id=self::id($s); return !$id||get_post_status($id)==='publish'; }
	/** ID trang trong WordPress ra tên phần; không phải trang của mình thì ra chuỗi trống. */
	public static function cua($id){ $s=array_search((int)$id,array_map('intval',self::ds_id()),true); return $id&&$s!==false&&isset(self::TRANG[$s])?$s:''; }
	public static function dang(){
		$s=(string)get_query_var('stc_con'); if($s!=='') return isset(self::TRANG[$s])?$s:'';
		return is_page()&&!isset($_GET['sitec_page'])&&!post_password_required()?self::cua(get_queried_object_id()):'';
	}
	public static function link($s){ $id=self::id($s);
		if($id&&get_post_status($id)==='publish') return (string)get_permalink($id);
		return get_option('permalink_structure')?home_url('/'.$s.'/'):add_query_arg('stc_con',$s,home_url('/')); }
	/** Tên trang: đổi tên trong mục Trang thì menu đổi theo. */
	public static function ten($s){ $id=self::id($s); $t=$id?trim(wp_strip_all_tags(get_the_title($id))):''; return $t!==''?html_entity_decode($t,ENT_QUOTES,'UTF-8'):self::TRANG[$s][1]; }
	/** Tạo các trang còn thiếu, mỗi trang một lần. Trang anh quản trị đã xoá thì chỉ tạo lại khi bật lại plugin. */
	public static function tao($lai=false){
		$x=self::ds_id(); $d=STC_Noi_Dung::doc();
		foreach(self::TRANG as $s=>$t){
			if(isset($x[$s])&&(!$lai||get_post_status($x[$s]))) continue;
			if(get_page_by_path($s)) continue; // đã có trang khác dùng đường dẫn này
			$id=wp_insert_post(['post_title'=>$t[1],'post_name'=>$s,'post_type'=>'page','post_status'=>'publish','post_content'=>'','comment_status'=>'closed','ping_status'=>'closed']);
			if(!$id||is_wp_error($id)) continue;
			update_post_meta($id,'rank_math_title',$t[1].' | Sitec Tiếng Anh Dẫn Tour'); update_post_meta($id,'rank_math_description',$d[$t[0]]['mo_ta']); update_post_meta($id,'rank_math_rich_snippet','off');
			$x[$s]=(int)$id; update_option(self::O,$x);
		}
	}

	/** Đọc ngày dạng 05/01/2027 thành 2027-01-05, viết kiểu khác thì trả chuỗi trống. */
	public static function ngay($v){ return preg_match('~^(\d{1,2})/(\d{1,2})/(\d{4})$~',trim($v),$m)&&checkdate((int)$m[2],(int)$m[1],(int)$m[3])?sprintf('%04d-%02d-%02d',$m[3],$m[2],$m[1]):''; }
	/** Ghép tên khoá trong hệ thống quản lý với một trong ba khoá trên web. Không chắc thì để 0. */
	private static function khop($d,$ten){
		$t=sanitize_title($ten); if($t==='') return 0;
		foreach($d['khoa']['ds'] as $i=>$k) foreach(['ten_menu','ten_ngan'] as $o) if(sanitize_title($k[$o])===$t) return $i+1;
		return strpos($t,'guide')!==false?3:(preg_match('~dan-tour|(^|-)tg(-|$)|20-tour~',$t)?2:(preg_match('~co-ban|mat-goc~',$t)?1:0));
	}
	/** Chỉ nhận địa chỉ thật (có số nhà và tên đường); "P.202" hay "Phòng A" thì khách bên ngoài không hiểu. */
	private static function dia_chi($v){ $v=trim((string)$v); return mb_strlen($v)>=9&&preg_match('~\d+[A-Za-z]?(/\d+)*\s+\p{L}{2,}~u',$v)?$v:''; }
	/** Hình thức học. */
	const HT=['lop'=>'Học tại lớp','on'=>'Học online','mix'=>'Kết hợp tại lớp và online'];
	/** Nơi học của lớp: địa chỉ riêng của buổi đầu, nơi đặt phòng, hoặc ô phòng nếu ghi địa chỉ. Không có thì trống, trang sẽ lấy địa chỉ trung tâm. */
	private static function noi_hoc($c){
		if(($c['mode']??'')==='on') return '';
		$st=(array)($c['stimes']??[]); $x=(array)($st[0]??($st['0']??[])); $n=self::dia_chi($x['place']??'');
		if($n===''){ $b=Sitec_Store::get('roombook',$c['id'].'_0'); $r=is_array($b)&&!empty($b['room'])?Sitec_Store::get('rooms',(string)$b['room']):null; if(is_array($r)&&($r['kind']??'')!=='zoom') $n=self::dia_chi($r['place']??''); }
		return $n!==''?$n:self::dia_chi($c['room']??'');
	}
	/** Lớp đã khai giảng và còn buổi học tới hôm nay. Hàm của hệ thống quản lý chỉ trả lớp mới mở trong 7 ngày nên phải tự tìm thêm. */
	private static function dang_hoc(){
		if(!function_exists('sitec_sessions')) return []; $nay=wp_date('Y-m-d'); $t=['T2','T3','T4','T5','T6','T7','CN']; $ra=[];
		foreach((array)Sitec_Store::all('classes') as $c){
			if(!is_array($c)||in_array($c['status']??'',['cancel','closed','done'],true)) continue;
			$b=array_values((array)sitec_sessions($c)); if(!$b||min($b)>=$nay||max($b)<$nay) continue;
			$n=function_exists('sitec_ccat_for_class')?sitec_ccat_for_class($c):null;
			$ra[]=['id'=>$c['id'],'code'=>$c['code']??'','start'=>$b[0],'sched'=>implode('-',array_map(function($x) use($t){ return $t[(int)$x]??''; },(array)($c['days']??[]))).' '.($c['time']??''),'left'=>0,'course'=>$n['name']??($c['course']??''),'hoc'=>1];
		}
		return $ra;
	}
	/** Lớp đang tuyển và lớp đang học trong hệ thống quản lý. Chỉ đọc mã lớp, tên khoá, ngày, giờ, số buổi, nơi học, còn chỗ hay không; không đụng học viên hay học phí. */
	private static function he_thong($d){
		if(!function_exists('sitec99_classes_open')) return [];
		$ds=get_transient('stc_lich3');
		if(!is_array($ds)){ $ds=[];
			try{ $nay=wp_date('Y-m-d'); $mo=array_filter((array)sitec99_classes_open(),function($c) use($nay){ return (string)$c['start']>=$nay; }); foreach(array_merge($mo,self::dang_hoc()) as $c){ $l=Sitec_Store::get('classes',(string)$c['id']); $l=is_array($l)?['id'=>$c['id']]+$l:['id'=>$c['id']]; $ds[]=['buoi'=>max(0,(int)($l['count']??8)),'noi'=>self::noi_hoc($l),'ht'=>isset(self::HT[$l['mode']??''])?$l['mode']:'lop','ma'=>(string)$c['code'],'ten'=>(string)$c['course'],'iso'=>(string)$c['start'],'gio'=>trim((string)$c['sched']),'cho'=>!empty($c['hoc'])?'hoc':($c['left']<1?'du':($c['left']<=5?'sap':'nhan'))]; } }
			catch(\Throwable $e){ error_log('Sitec lich: '.$e->getMessage()); $ds=[]; }
			set_transient('stc_lich3',$ds,MINUTE_IN_SECONDS);
		}
		$an=array_map('strtoupper',$d['khai_giang']['an_lop']); $ra=[];
		foreach($ds as $x){
			if(in_array(strtoupper($x['ma']),$an,true)) continue; $k=self::khop($d,$x['ten']);
			$gio=preg_replace_callback('~^(?:(?:T[2-7]|CN)(?:-|\s+|$))+~',function($m){ preg_match_all('~T([2-7])|CN~',$m[0],$t); $so=array_filter($t[1],'strlen'); return implode(', ',array_filter([$so?'Thứ '.implode(', ',$so):'',in_array('CN',$t[0],true)?'Chủ nhật':''])).' · '; },$x['gio']);
			$ra[]=['iso'=>$x['iso'],'ngay'=>date('d/m/Y',strtotime($x['iso'])),'k'=>$k,'ten'=>$k?$d['khoa']['ds'][$k-1]['ten_menu']:($x['ten']!==''?$x['ten']:'Lớp mới'),'gio'=>rtrim($gio,' ·'),'buoi'=>self::so_buoi($x['buoi'],$k,$d),'noi'=>$x['noi'],'ht'=>$x['ht'],'cho'=>$x['cho']];
		}
		return $ra;
	}
	/** Khoá dẫn tour 8 buổi là phần lý thuyết, ghi rõ kèm số buổi tour để khách khỏi hiểu nhầm. */
	private static function so_buoi($n,$k,$d){ return $n<1?'':($k===2&&$n===8?'8 buổi lý thuyết + '.(int)$d['lich']['so_buoi'].' buổi tour':$n.' buổi'); }
	/** Các đợt khai giảng sắp mở, gần nhất đứng trước; lớp đang học xếp bên dưới, mới mở đứng trước, học xong buổi cuối mới tự ẩn. */
	public static function lich($d){
		$nay=wp_date('Y-m-d'); $kg=$d['khai_giang']; $ra=$kg['nguon']==='tay'?[]:self::he_thong($d);
		foreach($kg['ds'] as $x) if($x['ngay']!=='') $ra[]=['iso'=>self::ngay($x['ngay']),'ngay'=>$x['ngay'],'k'=>(int)$x['khoa'],'ten'=>$d['khoa']['ds'][(int)$x['khoa']-1]['ten_menu'],'gio'=>$x['gio'],'buoi'=>ctype_digit($x['buoi'])?self::so_buoi((int)$x['buoi'],(int)$x['khoa'],$d):$x['buoi'],'noi'=>$x['noi'],'ht'=>$x['hinh_thuc'],'cho'=>$x['cho']];
		$tt=implode(', ',array_filter([$d['chung']['dia_chi'],$d['chung']['thanh_pho']],'strlen'));
		foreach($ra as $i=>$x) $ra[$i]['noi']=$x['ht']==='on'?'':($x['noi']!==''?$x['noi']:$tt);
		$ra=array_values(array_filter($ra,function($x) use($nay){ return $x['iso']===''||$x['iso']>=$nay||$x['cho']==='hoc'; }));
		usort($ra,function($a,$b){ $h=$a['cho']==='hoc'; $c=strcmp($a['iso']?:'9999',$b['iso']?:'9999'); return ($h<=>($b['cho']==='hoc'))?:($h?-$c:$c); });
		return $ra;
	}
	/** Trang chưa có nội dung: hiện "đang cập nhật" và xin Google khoan đưa lên tìm kiếm. */
	public static function trong($d,$s){ return $s==='ve-sitec'?$d['ve_sitec']['trang_thai']!=='hien':($s==='lich-khai-giang'?!self::lich($d):($s==='tuyen-dung'&&!$d['tuyen_dung']['ds'])); }
	public static function thong_tin($f,$s){ $k=self::TRANG[$s][0]; return ['ten'=>self::ten($s),'tua'=>self::ten($s).' | Sitec Tiếng Anh Dẫn Tour','mo_ta'=>$f->d[$k]['mo_ta'],'link'=>self::link($s)]; }
}

add_filter('query_vars',function($v){ $v[]='stc_con'; return $v; });
add_filter('request',function($v){
	if(is_admin()||!get_option('permalink_structure')) return $v;
	$d=trim((string)wp_parse_url((string)($_SERVER['REQUEST_URI']??''),PHP_URL_PATH),'/'); $g=trim((string)wp_parse_url(home_url(),PHP_URL_PATH),'/');
	if($g!==''&&strpos($d,$g.'/')===0) $d=substr($d,strlen($g)+1);
	// Đã có trang WordPress cùng đường dẫn thì nhường cho trang đó.
	return isset(STC_Con::TRANG[$d])&&!STC_Con::id($d)&&!get_page_by_path($d)?['stc_con'=>$d]:$v;
},11);
add_action('pre_get_posts',function($q){
	if(is_admin()||!$q->is_main_query()||!$q->get('stc_con')) return;
	$q->is_home=true; $q->is_404=$q->is_page=$q->is_singular=false; $q->set('page_id',0); $q->set('posts_per_page',1); $q->set('no_found_rows',true);
},9);
add_action('wp',function(){
	$v=(string)get_query_var('stc_con'); $s=STC_Con::dang(); if($s===''&&$v==='') return; global $wp_query;
	if($s===''||(in_array(STC_Con::TRANG[$s][0],STC_Noi_Dung::doc()['an'],true)&&!is_preview())){ $wp_query->set_404(); status_header(404); nocache_headers(); return; }
	if($v!=='') status_header(200);
	// Lịch đổi theo hệ thống quản lý nên trang này không lưu đệm, khách luôn thấy lịch mới.
	if($s==='lich-khai-giang'){ do_action('litespeed_control_set_nocache','lich khai giang'); if(!headers_sent()) nocache_headers(); }
});
// Đổi đường dẫn của trang thì địa chỉ cũ tự chuyển qua địa chỉ mới.
add_action('template_redirect',function(){
	if(!is_404()) return; $d=trim((string)wp_parse_url((string)($_SERVER['REQUEST_URI']??''),PHP_URL_PATH),'/'); $g=trim((string)wp_parse_url(home_url(),PHP_URL_PATH),'/');
	if($g!==''&&strpos($d,$g.'/')===0) $d=substr($d,strlen($g)+1);
	if(isset(STC_Con::TRANG[$d])&&($id=STC_Con::id($d))&&get_post_status($id)==='publish'&&get_post_field('post_name',$id)!==$d){ wp_safe_redirect(get_permalink($id),301); exit; }
},1);
add_filter('rank_math/sitemap/entry',function($u,$loai,$b){ $s=$loai==='post'&&is_object($b)&&isset($b->ID)?STC_Con::cua($b->ID):''; if($s==='') return $u; $d=STC_Noi_Dung::doc(); return STC_Con::trong($d,$s)||in_array(STC_Con::TRANG[$s][0],$d['an'],true)?false:$u; },10,3);
add_filter('redirect_canonical',function($u){ return get_query_var('stc_con')?false:$u; });
add_filter('template_include',function($t){ return STC_Con::dang()&&!is_404()?STC_THU_MUC.'inc/mau-trang-con.php':$t; },100);
add_filter('body_class',function($c){ return STC_Con::dang()?array_diff($c,['home','blog']):$c; });
$stc_rm=function($o){ return function($x) use($o){ $s=get_query_var('stc_con')?STC_Con::dang():''; return $s&&!is_404()?STC_Con::thong_tin(new STC_Hien_Thi(STC_Noi_Dung::doc()),$s)[$o]:$x; }; };
add_filter('rank_math/frontend/title',$stc_rm('tua')); add_filter('rank_math/frontend/description',$stc_rm('mo_ta'));
foreach(['rank_math/frontend/canonical','rank_math/opengraph/url'] as $k) add_filter($k,$stc_rm('link'));
add_filter('rank_math/frontend/robots',function($r){ if(($s=STC_Con::dang())&&STC_Con::trong(STC_Noi_Dung::doc(),$s)) $r['index']='noindex'; return $r; });
add_filter('wp_robots',function($r){ if(($s=STC_Con::dang())&&STC_Con::trong(STC_Noi_Dung::doc(),$s)) $r['noindex']=true; return $r; });

/* Trong quản trị: tạo trang, và chỉ rõ chỗ sửa phần nội dung có sẵn. */
add_action('admin_init',function(){
	if((int)get_option('stc_trang_con_ban')>=1||wp_doing_ajax()||!current_user_can('manage_options')||!add_option('stc_trang_con_ban',1)) return;
	STC_Con::tao();
});
function stc_con_sua($s){ return admin_url('admin.php?page=sitec-trang-chu#'.STC_Con::TRANG[$s][0]); }
add_filter('page_row_actions',function($a,$b){ $s=STC_Con::cua($b->ID); return $s&&current_user_can('edit_pages')?['stc'=>'<a href="'.esc_url(stc_con_sua($s)).'">Sửa nội dung Sitec</a>']+$a:$a; },10,2);
add_filter('display_post_states',function($t,$b){ $s=STC_Con::cua($b->ID); if($s){ $d=STC_Noi_Dung::doc(); if(in_array(STC_Con::TRANG[$s][0],$d['an'],true)) $t['stc']='Đang ẩn trong Trang chủ Sitec'; elseif(STC_Con::trong($d,$s)) $t['stc']=$s==='lich-khai-giang'?'Chưa có đợt khai giảng':'Đang cập nhật'; } return $t; },10,2);
add_action('admin_notices',function(){
	$m=get_current_screen(); if(!$m||$m->base!=='post'||$m->post_type!=='page') return; $s=STC_Con::cua((int)($_GET['post']??0)); if($s==='') return;
	echo '<div class="notice notice-info"><p>Tên trang, đường dẫn và SEO sửa ở đây. Nội dung gõ trong khung soạn thảo sẽ hiện thêm ở cuối trang. Phần có sẵn thì <a href="'.esc_url(stc_con_sua($s)).'"><b>sửa trong Trang chủ Sitec</b></a>.</p></div>';
});
