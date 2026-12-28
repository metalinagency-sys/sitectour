<?php
defined('ABSPATH') || exit;

/** Đọc, lọc và lưu nội dung trang chủ. */
class STC_Noi_Dung {
	const O='stc_noi_dung';
	const LS='stc_lich_su';
	const GIU=15;

	public static function goc(){
		static $g; if(!$g) $g=json_decode(file_get_contents(STC_THU_MUC.'inc/noi-dung-goc.json'),true);
		return $g;
	}
	public static function muc(){ static $m; if(!$m) $m=require STC_THU_MUC.'inc/truong.php'; return $m; }

	/** Nội dung đang dùng. Mục nào chưa từng lưu thì lấy nội dung gốc. */
	public static function doc(){
		$l=get_option(self::O); 
		return self::loc(self::doi_chu(self::nang($l)));
	}
	const THU_TU=4;
	/**
	 * Khoá dẫn tour đứng trước khoá tour guide. Bản lưu cũ (hoặc lưu từ trang sửa mở sẵn trước lúc đổi) còn thứ tự ngược:
	 * nhìn tên khoá rồi đổi chỗ khi đọc, chữ và ảnh giữ nguyên.
	 */
	public static function nang($l){
		$d=is_array($l)&&isset($l['d'])&&is_array($l['d'])?$l['d']:[];
		return (int)($l['thu_tu']??0)<self::THU_TU?self::an_moi(self::xep($d,empty($l['thu_tu']))):$d;
	}
	/**
	 * Bản 1.6 đổi câu hook và tên phần Thành viên. Bản lưu cũ còn giữ đúng câu cũ thì thay bằng câu mới đã duyệt;
	 * câu nào người quản trị đã tự viết khác đi thì giữ nguyên.
	 */
	private static function doi_chu($d){
		$g=self::goc();
		$cu=['mo_dau'=>['tieu_de'=>['Chở khách Tây một vòng Sài Gòn, nói tiếng Anh từ câu đầu tiên','Chở Anh Tây một vòng Sài Gòn, kể mấy câu chuyện thường ngày bằng tiếng Anh từ câu đầu tiên']],
			'nguoi_day'=>['tieu_de'=>['Ai đứng lớp, *ai đi cùng bạn*'],'mo_ta'=>['Người thật, việc thật. Đây là những người sẽ sửa từng câu cho bạn.']]];
		foreach($cu as $k=>$o) foreach($o as $n=>$ds) if(isset($d[$k][$n])&&in_array(trim((string)$d[$k][$n]),$ds,true)) $d[$k][$n]=$g[$k][$n];
		// Từ khi có trang Tuyển dụng nhân sự nội bộ, câu "không tuyển dụng" gây hiểu nhầm nên đổi đúng cụm chữ đó.
		if(isset($d['noi_truoc']['khong_y'])&&is_array($d['noi_truoc']['khong_y'])) $d['noi_truoc']['khong_y']=str_replace('Không tuyển dụng, không hứa việc làm','Không hứa việc làm sau khoá học',$d['noi_truoc']['khong_y']);
		if(isset($d['hoi_dap']['ds'])&&is_array($d['hoi_dap']['ds'])) foreach($d['hoi_dap']['ds'] as $i=>$x) if(isset($x['dap'])) $d['hoi_dap']['ds'][$i]['dap']=str_replace('không tuyển dụng và không cấp bằng','không hứa việc làm và không cấp bằng',$x['dap']);
		// Ô "Link hồ sơ" cũ chuyển qua đúng ô mạng xã hội.
		if(isset($d['nguoi_day']['ds'])&&is_array($d['nguoi_day']['ds'])) foreach($d['nguoi_day']['ds'] as $i=>$x) if(!empty($x['link'])&&is_string($x['link'])&&preg_match('~//(?:[\w-]+\.)*(facebook|fb|instagram|linkedin|tiktok|x|twitter)\.com~i',$x['link'],$m)){ $k=['fb'=>'facebook','twitter'=>'x'][strtolower($m[1])]??strtolower($m[1]); if(empty($x[$k])) $d['nguoi_day']['ds'][$i][$k]=$x['link']; }
		return $d;
	}
	private static function xep($d,$cu=false){
		if(!isset($d['khoa']['ds'][1],$d['khoa']['ds'][2])) return $d;
		$g=[]; foreach([1,2] as $i){ $k=$d['khoa']['ds'][$i]; $g[$i]=false!==mb_stripos(($k['ten']??'').' '.($k['ten_ngan']??'').' '.($k['ten_menu']??''),'tour guide'); }
		if($g[1]!==$g[2]?$g[1]:$cu) $d['khoa']['ds']=[1=>$d['khoa']['ds'][2],2=>$d['khoa']['ds'][1]]+$d['khoa']['ds'];
		ksort($d['khoa']['ds']); return $d;
	}
	/** Dấu để biết trang sửa đang mở theo thứ tự nào. */
	public static function dau($d){ return $d+['_tt'=>self::THU_TU]; }
	/** Dữ liệu trang sửa gửi lên. */
	public static function nhan($v){ return (int)($v['_tt']??0)<self::THU_TU?self::an_moi(self::xep($v)):$v; }
	/** Bản 1.6 ẩn phần Một buổi tour và Sổ tay. Chỉ làm với bản lưu cũ, sau đó bật lại trong trang sửa thì vẫn giữ. */
	private static function an_moi($d){ $d['an']=array_values(array_unique(array_merge(is_array($d['an']??null)?$d['an']:[],['buoi_tour','so_tay']))); return $d; }
	public static function ban(){ $l=get_option(self::O); return is_array($l)?(int)($l['ban']??0):0; }
	public static function id_trang(){ $id=(int)get_option('stc_trang'); return $id && get_post_status($id) && get_post_status($id)!=='trash' ? $id : 0; }

	/** Chỉ giữ các ô có khai báo trong truong.php, ô nào cũng được làm sạch. */
	public static function loc($v){
		$ra=['an'=>[]]; $g=self::goc();
		foreach(self::muc() as $k=>$m){
			$ra[$k]=[];
			foreach($m['o'] as $o=>$c){
				$co=isset($v[$k])&&is_array($v[$k])&&array_key_exists($o,$v[$k]);
				$ra[$k][$o]=self::loc_o($co?$v[$k][$o]:$g[$k][$o],$c,$g[$k][$o]);
			}
			if(!empty($m['an'])&&!empty($v['an'])&&is_array($v['an'])&&in_array($k,$v['an'],true)) $ra['an'][]=$k;
		}
		return $ra;
	}
	private static function loc_o($x,$c,$g=null){
		switch($c[0]){
			case 'ds':
				$x=is_array($x)?array_values($x):[]; $ra=[];
				if(isset($c['dung'])) for($i=0;$i<$c['dung'];$i++) $x[$i]=$x[$i]??($g[$i]??[]);
				foreach(array_slice($x,0,$c['dung']??60) as $i=>$h){
					if(!is_array($h)) continue; $d=[];
					foreach($c['o'] as $k=>$cc) $d[$k]=self::loc_o($h[$k]??(isset($c['dung'])?($g[$i][$k]??''):''),$cc,$g[$i][$k]??null); // danh sách cố định: ô mới thêm lấy nội dung gốc
					$ra[]=$d;
				}
				return !$ra && !empty($c['it_nhat']) ? (array)$g : $ra;
			case 'dong': // mỗi dòng một ý
				if(!is_array($x)) $x=preg_split('/\R/u',(string)$x);
				return array_values(array_filter(array_map('sanitize_text_field',array_filter($x,'is_scalar')),'strlen'));
			case 'nhieu_anh':
				return array_values(array_filter(array_map([__CLASS__,'loc_anh'],is_array($x)?$x:[]),function($a){return $a!=='';}));
			case 'anh': return self::loc_anh($x);
			case 'link': return is_scalar($x)?esc_url_raw(trim($x),['http','https']):'';
			case 'chon': return isset($c['co'][(string)(is_scalar($x)?$x:'')])?(string)$x:(string)array_key_first($c['co']);
			case 'so': return (string)max($c['tu'],min($c['den'],(int)(is_scalar($x)?$x:0)));
			case 'doan': case 'tieu_de': return is_scalar($x)?sanitize_textarea_field($x):'';
		}
		return is_scalar($x)?sanitize_text_field($x):'';
	}
	/** Ảnh là số ID trong thư viện, hoặc tên một ảnh có sẵn trong plugin. */
	private static function loc_anh($x){
		if(!is_scalar($x)) return '';
		if(ctype_digit((string)$x)) return wp_attachment_is_image((int)$x)?(int)$x:'';
		return isset(STC_Hien_Thi::kich_thuoc()[$x])?(string)$x:'';
	}

	public static function luu($v){
		$truoc=self::doc()['nguoi_day']['ds']; $cu=get_option(self::O); $ls=get_option(self::LS,[]);
		if(is_array($cu)&&isset($cu['d'])) array_unshift($ls,$cu);
		update_option(self::LS,array_slice($ls,0,self::GIU),false);
		$moi=['ban'=>self::ban()+1,'thu_tu'=>self::THU_TU,'luc'=>time(),'ai'=>wp_get_current_user()->display_name,'d'=>self::loc($v)];
		update_option(self::O,$moi,false);
		do_action('stc_da_luu',$truoc);
		self::xoa_cache();
		return $moi;
	}
	/** Dọn bộ nhớ đệm của các plugin hay gặp để khách thấy nội dung mới ngay. */
	private static function xoa_cache(){
		if($id=self::id_trang()) clean_post_cache($id);
		do_action('litespeed_purge_all');
		if(function_exists('rocket_clean_domain')) rocket_clean_domain();
		if(function_exists('w3tc_flush_all')) w3tc_flush_all();
		if(function_exists('wp_cache_clear_cache')) wp_cache_clear_cache();
		if(function_exists('wpfc_clear_all_cache')) wpfc_clear_all_cache(true);
		if(function_exists('sg_cachepress_purge_cache')) sg_cachepress_purge_cache();
	}
}

/* Bốn nhân sự đầu tiên, thêm đúng một lần. Đã có một người do người quản trị tự nhập (Kim Khánh) thì giữ nguyên và thêm ba người còn lại. */
add_action('admin_init',function(){
	if((int)get_option('stc_nhan_su_mau')>=2||wp_doing_ajax()||!current_user_can('manage_options')) return;
	update_option('stc_nhan_su_mau',2,false);
	$d=STC_Noi_Dung::doc(); $n=count($d['nguoi_day']['ds']); if($n>1) return;
	for($i=1;$i<=4-$n;$i++) $d['nguoi_day']['ds'][]=['ten'=>'Tên nhân sự '.($n+$i),'vai'=>'Hỗ trợ học viên','anh'=>"thanh-vien-$i.webp",'gioi_thieu'=>''];
	STC_Noi_Dung::luu($d);
});
