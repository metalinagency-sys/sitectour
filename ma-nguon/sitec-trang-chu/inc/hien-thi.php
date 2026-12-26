<?php
defined('ABSPATH') || exit;

/** Bộ hàm dùng trong khung-trang.php và phần gắn trang vào WordPress. */
class STC_Hien_Thi {
	public $d;
	public function __construct($d){ $this->d=$d; }

	public static function kich_thuoc(){
		static $k; if(!$k) $k=json_decode(file_get_contents(STC_THU_MUC.'inc/kich-thuoc-anh.json'),true);
		return $k;
	}
	public static function goc_anh(){ return STC_URL.'assets/anh/'; }

	public static function src($v,$co='large'){
		if(is_int($v)||ctype_digit((string)$v)) return esc_url((string)wp_get_attachment_image_url((int)$v,$co));
		return $v===''?'':esc_url(self::goc_anh().$v);
	}
	/** src, alt, width, height cho ảnh giữ nguyên tỉ lệ. */
	public function anh($v,$alt=''){
		$w=$h=0;
		if(is_int($v)||ctype_digit((string)$v)){ if($a=wp_get_attachment_image_src((int)$v,'large')) list(,$w,$h)=$a; }
		else list($w,$h)=self::kich_thuoc()[$v]??[0,0];
		return 'src="'.self::src($v).'" alt="'.esc_attr($alt).'"'.($w?' width="'.(int)$w.'" height="'.(int)$h.'"':'');
	}
	/** *chữ* thành chữ có nền màu, xuống dòng thành <br>. */
	public function tieu_de($v,$kieu=''){
		$v=preg_replace('/\*([^*]+)\*/u','<span class="hl"'.($kieu?' style="'.esc_attr($kieu).'"':'').'>$1</span>',esc_html($v));
		return preg_replace('/\R/u',' <br>',$v);
	}
	public function dong($v){ return preg_replace('/\R/u','<br>',esc_html($v)); }
	public function ds_dong($v){ return array_values(array_filter(array_map('trim',preg_split('/\R/u',$v)),'strlen')); }
	public function chu_tron($v){ return trim(preg_replace('/[\s\x{00A0}]+/u',' ',str_replace('*','',$v))); }
	public function la_tieng_anh($v){ return !preg_match('/[ăâđêôơưàáảãạằắẳẵặầấẩẫậèéẻẽẹềếểễệìíỉĩịòóỏõọồốổỗộờớởỡợùúủũụừứửữựỳýỷỹỵ]/iu',$v); }
	public function tel(){ return '+84'.ltrim(preg_replace('/^84/','',preg_replace('/\D/','',$this->d['chung']['dien_thoai'])),'0'); }

	/** Dữ liệu cho trang.js */
	public function cho_js(){
		$d=$this->d; $dt=$d['chung']['dien_thoai'];
		return ['goc'=>self::goc_anh(),'diem'=>$d['mo_dau']['diem'],'khoa'=>array_column($d['khoa']['ds'],'ten_ngan'),
			'khung'=>array_map([__CLASS__,'src'],$d['video']['khung']),
			'tuong'=>array_values(array_filter(array_map(function($x){return ['anh'=>self::src($x['anh']),'nhan'=>$x['nhan']];},$d['doi_ngu']['tuong']),function($x){return $x['anh']!=='';})),
			'so_buoi'=>(int)$d['lich']['so_buoi'],'mo_ta_dk'=>$d['dang_ky']['mo_ta'],'mo_ta_khach'=>$d['dang_ky']['mo_ta_khach'],
			'dia_chi'=>$d['chung']['dia_chi'],'dt'=>$dt,'dt_qt'=>preg_replace('/^0/','+84 ',$dt),'zalo'=>$d['chung']['zalo_link']];
	}
	/** Dữ liệu cấu trúc cho Google, luôn khớp với chữ đang hiện trên trang. */
	public function schema(){
		$d=$this->d; $c=$d['chung']; $u=home_url('/'); $org=['@id'=>$u.'#sitec'];
		$g=[['@type'=>['EducationalOrganization','LocalBusiness'],'@id'=>$u.'#sitec','name'=>'Sitec Tiếng Anh Dẫn Tour','alternateName'=>'Sitec','url'=>$u,'telephone'=>$this->tel(),
			'address'=>['@type'=>'PostalAddress','streetAddress'=>$c['dia_chi'],'addressLocality'=>$c['thanh_pho']==='TP. HCM'?'Thành phố Hồ Chí Minh':$c['thanh_pho'],'addressCountry'=>'VN'],'hasMap'=>$c['ban_do'],'sameAs'=>array_values(array_filter([$c['facebook']]))]];
		foreach($d['khoa']['ds'] as $k) $g[]=['@type'=>'Course','name'=>$this->chu_tron($k['ten']),'description'=>$k['mo_ta_google'],'inLanguage'=>'vi','provider'=>$org];
		if(!in_array('hoi_dap',$d['an'],true)) $g[]=['@type'=>'FAQPage','mainEntity'=>array_map(function($x){return ['@type'=>'Question','name'=>$x['hoi'],'acceptedAnswer'=>['@type'=>'Answer','text'=>$x['dap']]];},$d['hoi_dap']['ds'])];
		return ['@context'=>'https://schema.org','@graph'=>$g];
	}

	public static function in(){
		$d=STC_Noi_Dung::doc();
		if(self::xem_truoc()&&is_array($t=get_transient('stc_xem_'.get_current_user_id()))) $d=STC_Noi_Dung::loc($t);
		$so=preg_replace('/\D/','',$d['chung']['zalo']); $d['chung']['zalo_link']='https://zalo.me/'.$so;
		$f=new self($d); $g=esc_url(self::goc_anh());
		add_action('wp_head',function() use($f){ $f->dau_trang(); },1);
		add_action('wp_footer',function() use($f){ echo '<script>window.SITEC='.wp_json_encode($f->cho_js(),JSON_HEX_TAG|JSON_HEX_AMP|JSON_UNESCAPED_UNICODE)."</script>\n"; },5);
		if(!self::co_plugin_seo()) foreach(['_wp_render_title_tag','_block_template_render_title_tag'] as $x) remove_action('wp_head',$x,1);
		ob_start(); require STC_THU_MUC.'inc/khung-trang.php'; $h=ob_get_clean();
		// Phần bị ẩn: giấu cả mục lẫn các liên kết trong menu trỏ tới mục đó.
		foreach($d['an'] as $k){
			$neo=STC_Noi_Dung::muc()[$k]['neo'];
			$h=preg_replace('/ id="'.preg_quote($neo,'/').'"/','$0 hidden',$h,1);
			$h=preg_replace('/<a href="#'.preg_quote($neo,'/').'">[^<]*<\/a>/','',$h);
		}
		echo $h; // phpcs:ignore -- mọi giá trị đã được làm sạch trong khung-trang.php
	}
	public function dau_trang(){
		$s=$this->d['seo'];
		if(!self::co_plugin_seo()){
			echo '<title>'.esc_html($s['tieu_de'])."</title>\n".'<meta name="description" content="'.esc_attr($s['mo_ta']).'">'."\n";
			echo '<meta property="og:type" content="website"><meta property="og:title" content="'.esc_attr($s['tieu_de']).'"><meta property="og:description" content="'.esc_attr($s['mo_ta']).'"><meta property="og:image" content="'.self::src($this->d['ra_pho']['anh_giua']).'">'."\n";
		}
		echo '<script type="application/ld+json">'.wp_json_encode($this->schema(),JSON_HEX_TAG|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)."</script>\n";
	}
	public static function co_plugin_seo(){ return defined('WPSEO_VERSION')||class_exists('RankMath')||defined('AIOSEO_VERSION')||defined('SEOPRESS_VERSION'); }
	public static function xem_truoc(){ return isset($_GET['stc_xem_truoc'])&&current_user_can('edit_pages'); }

	/** Trang hiện tại có dùng mẫu này không. Địa chỉ ?sitec_page=… (đăng nhập học viên) luôn để nguyên cho hệ thống cũ. */
	public static function la_trang(){
		return is_page()&&!isset($_GET['sitec_page'])&&!post_password_required()&&get_page_template_slug(get_queried_object_id())===STC_MAU;
	}
}

add_filter('theme_page_templates',function($m){ $m[STC_MAU]='Trang chủ Sitec'; return $m; });
add_filter('template_include',function($t){ return STC_Hien_Thi::la_trang()?STC_THU_MUC.'inc/mau.php':$t; },99);
// Theme bảo trì trả mã 503 cho mọi trang. Trang chủ mới là trang thật nên trả lại mã 200 để Google đọc được.
add_action('template_redirect',function(){
	if(!STC_Hien_Thi::la_trang()||http_response_code()!==503) return;
	status_header(200); if(!headers_sent()){ header_remove('Retry-After'); if(!is_preview()) foreach(['Cache-Control','Expires','Pragma'] as $h) header_remove($h); }
},100);
add_filter('show_admin_bar',function($x){ return did_action('wp')&&STC_Hien_Thi::la_trang()?false:$x; });

add_action('wp_enqueue_scripts',function(){
	if(!STC_Hien_Thi::la_trang()) return;
	// CSS/JS của theme không dùng cho trang này nên gỡ ra, khỏi đè giao diện và nặng trang.
	$bo=[get_template_directory_uri(),get_stylesheet_directory_uri()];
	foreach([wp_styles(),wp_scripts()] as $k) foreach($k->queue as $q){
		$s=isset($k->registered[$q])?(string)$k->registered[$q]->src:'';
		foreach($bo as $b) if($s&&strpos($s,$b)===0) $k->dequeue($q);
	}
	foreach(['global-styles','classic-theme-styles','wp-block-library'] as $q) wp_dequeue_style($q);
	$v=function($f){ return STC_BAN.'.'.filemtime(STC_THU_MUC.'assets/'.$f); };
	wp_enqueue_style('stc-trang',STC_URL.'assets/trang.css',[],$v('trang.css'));
	wp_enqueue_script('stc-gsap',STC_URL.'assets/gsap.min.js',[],'3.13.0',true);
	wp_enqueue_script('stc-cuon',STC_URL.'assets/ScrollTrigger.min.js',['stc-gsap'],'3.13.0',true);
	wp_enqueue_script('stc-trang',STC_URL.'assets/trang.js',['stc-cuon'],$v('trang.js'),true);
},999);
add_action('wp',function(){ if(STC_Hien_Thi::la_trang()){ remove_action('wp_head','print_emoji_detection_script',7); remove_action('wp_print_styles','print_emoji_styles'); } });
add_action('wp_footer',function(){
	if(STC_Hien_Thi::la_trang()&&current_user_can('edit_pages')) echo '<a class="sua-trang" href="'.esc_url(admin_url('admin.php?page=sitec-trang-chu')).'">'.(STC_Hien_Thi::xem_truoc()?'Đang xem trước, chưa lưu':'Sửa nội dung').'</a>';
});
