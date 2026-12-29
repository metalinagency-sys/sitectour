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
		if($v!==''&&($i=STC_Anh::id($v))) return esc_url((string)wp_get_attachment_image_url($i,'full'));
		return $v===''?'':esc_url(self::goc_anh().$v);
	}
	/** src kèm bản ảnh nhỏ, trình duyệt tự chọn cỡ vừa với chỗ hiện. */
	public static function bo($v,$co='(max-width:900px) 80vw,420px'){
		static $nho; if($nho===null) $nho=json_decode(file_get_contents(STC_THU_MUC.'inc/anh-nho.json'),true)?:[];
		$s='src="'.self::src($v).'"'; if(!is_int($v)&&!ctype_digit((string)$v)&&$v!==''&&($i=STC_Anh::id($v))) $v=$i;
		if(is_int($v)||ctype_digit((string)$v)) $r=(string)wp_get_attachment_image_srcset((int)$v,'large');
		else { $w=self::kich_thuoc()[$v][0]??(preg_match('/^t[123]\\.webp$/',$v)?1500:0); $r=isset($nho[$v])&&$w?self::goc_anh().'nho/'.$v.' '.$nho[$v].'w, '.self::goc_anh().$v.' '.$w.'w':''; }
		return $s.($r!==''?' srcset="'.esc_attr($r).'" sizes="'.esc_attr($co).'"':'');
	}
	/** src, alt, width, height cho ảnh giữ nguyên tỉ lệ. */
	public function anh($v,$alt=''){
		$w=$h=0;
		if(is_int($v)||ctype_digit((string)$v)){ if($a=wp_get_attachment_image_src((int)$v,'large')) list(,$w,$h)=$a; }
		else list($w,$h)=self::kich_thuoc()[$v]??[0,0];
		return self::bo($v,'(max-width:900px) 92vw,700px').' alt="'.esc_attr($alt).'"'.($w?' width="'.(int)$w.'" height="'.(int)$h.'"':'');
	}
	/** *chữ* thành chữ có nền màu, xuống dòng thành <br>. */
	public function tieu_de($v,$kieu=''){
		$v=preg_replace('/\*([^*]+)\*/u','<span class="hl"'.($kieu?' style="'.esc_attr($kieu).'"':'').'>$1</span>',esc_html($v));
		$v=preg_replace('/ (?=\d+[?!.,:]*(?:\s|$))/u',"\u{00A0}",$v); /* số không rớt xuống dòng một mình */
		return preg_replace('/\R/u',' <br>',$v);
	}
	/** Ảnh chân dung: khuôn mặt mọi người cùng cỡ, cùng chỗ. Chưa có ảnh thì hiện chữ cái đầu của tên. */
	public function chan_dung($x,$t){
		$v=$x['anh']; $m=$v===''?null:STC_Mat::cua($v);
		if(!$m){ $n=preg_split('/\s+/u',trim($x['ten'])); $c=mb_substr((string)$n[0],0,1).(count($n)>1?mb_substr((string)end($n),0,1):''); return '<div class="mtg mt0" aria-hidden="true"><b>'.esc_html(mb_strtoupper($c)).'</b></div>'; }
		$ms=$m['mat'][2]??0; $gan=$ms*max(1,$m['tl'])>.6; $alt=esc_attr($x['ten'].', '.$x['vai']);
		return '<div class="mtg'.($gan?' gan':'').'" style="'.STC_Mat::kieu($v).';--T:'.$t.'"><img class="ng" '.self::bo($v,(int)ceil(310*max(1,$ms?$t/$ms:1)).'px').' alt="'.$alt.'" loading="lazy"></div>';
	}
	/** Thẻ một thành viên: ảnh, chức vụ, tên dẫn về trang tác giả, mô tả ngắn, mạng xã hội. */
	public function the_nguoi($x,$t,$de='h3'){
		$u=STC_Ho_So::link($x['ten']); $n=esc_html($x['ten']);
		return '<article>'.$this->chan_dung($x,$t).'<'.$de.'>'.($u!==''?'<a class="tn" href="'.esc_url($u).'">'.$n.'</a>':$n).'</'.$de.'><p class="vt">'.esc_html($x['vai']).'</p>'.($x['gioi_thieu']!==''?'<p>'.$this->dong($x['gioi_thieu']).'</p>':'').STC_Ho_So::hang($x).'</article>';
	}
	/** Thumbnail khoá học: bảng nỗi lo, trình độ đầu vào, ba việc làm được. Ba khoá chung một bố cục. */
	public function thumb($k,$i){
		$t=preg_split('/\R/u',trim($k['insight']),2); $h='<div class="tm tm'.($i+1).'"><i class="tia"></i><p class="ti">';
		foreach($t as $x) $h.='<span'.(strpos($x,'*')!==false?' class="to"':'').'>'.esc_html(str_replace('*','',$x)).' </span>'; $h.='</p>';
		if($k['anh_thumb']!=='') $h.='<img class="ng" '.$this->anh($k['anh_thumb'],$k['mo_ta_anh']).' loading="lazy">';
		if($k['trinh_do']!=='') $h.='<p class="td0"><small>Trình độ</small><b>'.preg_replace(['/\s*(đến|trở lên|từ)\s*/ui','/([+–-])/u'],['<i>$1</i>','<s>$1</s>'],esc_html($k['trinh_do'])).'</b></p>';
		$q=''; foreach($k['ket_qua'] as $x) if($x['chu']!=='') $q.='<li>'.($x['anh']!==''?'<img '.self::bo($x['anh'],'160px').' alt="" loading="lazy">':'').'<b>'.esc_html($x['chu']).'</b></li>';
		return $h.($q!==''?'<div class="tk"><p>Học xong làm được</p><ul>'.$q.'</ul></div>':'').'</div>';
	}
	public function dong($v){ return preg_replace('/\R/u','<br>',esc_html($v)); }
	public function ds_dong($v){ return array_values(array_filter(array_map('trim',preg_split('/\R/u',$v)),'strlen')); }
	public function chu_tron($v){ return trim(preg_replace('/[\s\x{00A0}]+/u',' ',str_replace('*','',$v))); }
	public function la_tieng_anh($v){ return !preg_match('/[ăâđêôơưàáảãạằắẳẵặầấẩẫậèéẻẽẹềếểễệìíỉĩịòóỏõọồốổỗộờớởỡợùúủũụừứửữựỳýỷỹỵ]/iu',$v); }
	public function tel(){ return '+84'.ltrim(preg_replace('/^84/','',preg_replace('/\D/','',$this->d['chung']['dien_thoai'])),'0'); }

	/** Phần nào đang có mặt trên trang, để menu không trỏ vào chỗ trống. */
	public static function co($d){
		return function($k) use($d){
			if(in_array($k,$d['an'],true)) return false;
			if($k==='bai_viet') return STC_Bai::co_bai();
			$t=STC_Noi_Dung::muc()[$k]['trang']??''; if($t!=='') return STC_Con::hien($t);
			return !in_array($k,['nguoi_day','doi_tac'],true)||$d[$k]['ds'];
		};
	}
	/** Dữ liệu cho js/trang-chu.js */
	public function cho_js(){
		$d=$this->d; $dt=$d['chung']['dien_thoai'];
		return ['goc'=>self::goc_anh(),'diem'=>$d['mo_dau']['diem'],'khoa'=>array_column($d['khoa']['ds'],'ten_ngan'),
			'khung'=>array_map([__CLASS__,'src'],$d['video']['khung']),
			'tuong'=>array_values(array_filter(array_map(function($x){return ['anh'=>self::src($x['anh']),'nhan'=>$x['nhan']];},$d['doi_ngu']['tuong']),function($x){return $x['anh']!=='';})),
			'so_buoi'=>(int)$d['lich']['so_buoi'],'mo_ta_dk'=>$d['dang_ky']['mo_ta'],'mo_ta_khach'=>$d['dang_ky']['mo_ta_khach'],
			'dia_chi'=>$d['chung']['dia_chi'],'dt'=>$dt,'dt_qt'=>preg_replace('/^0/','+84 ',$dt),'zalo'=>$d['chung']['zalo_link'],'phieu'=>rest_url('stc/v1/phieu')];
	}
	/** Ngày sửa nội dung gần nhất, lấy từ lần bấm Lưu thật. */
	public static function ngay_sua(){ $l=get_option(STC_Noi_Dung::O); return is_array($l)&&!empty($l['luc'])?(int)$l['luc']:0; }
	/** Dòng thông tin minh bạch dưới chân trang: ô nào trống thì bỏ qua. */
	public function phap_ly(){
		$p=$this->d['phap_ly']; $r=[];
		foreach(['ten_day_du'=>'','ma_so_thue'=>'Mã số thuế: ','giay_phep'=>'Giấy phép: ','dai_dien'=>'Người chịu trách nhiệm: ','nam'=>'Thành lập năm ','gio'=>'Giờ làm việc: '] as $k=>$n) if($p[$k]!=='') $r[]='<span>'.$n.esc_html($p[$k]).'</span>';
		if(is_email($p['email'])) $r[]='<a href="mailto:'.esc_attr($p['email']).'">'.esc_html($p['email']).'</a>';
		$bm=$p['bao_mat']!==''?$p['bao_mat']:get_privacy_policy_url(); if($bm) $r[]='<a href="'.esc_url($bm).'">Chính sách bảo mật</a>';
		if($n=self::ngay_sua()) $r[]='<span>Cập nhật nội dung: <time datetime="'.wp_date('Y-m-d',$n).'">'.wp_date('d/m/Y',$n).'</time></span>';
		return $r?'<div class="pl">'.implode('',$r).'</div>':'';
	}
	/** Dữ liệu cấu trúc cho Google, luôn khớp với chữ đang hiện trên trang. Không khai điểm đánh giá: Google không cho tự chấm sao cho chính mình. */
	public function schema(){
		$d=$this->d; $c=$d['chung']; $p=$d['phap_ly']; $u=home_url('/'); $id=function($x) use($u){ return ['@id'=>$u.'#'.$x]; }; $an=$d['an'];
		$to=['@type'=>['EducationalOrganization','LocalBusiness'],'@id'=>$u.'#sitec','name'=>'Sitec Tiếng Anh Dẫn Tour','alternateName'=>'Sitec','url'=>$u,'description'=>$d['chan_trang']['mo_ta'],'telephone'=>$this->tel(),
			'logo'=>has_site_icon()?get_site_icon_url(512):self::goc_anh().'logo-sitec.svg','image'=>self::goc_anh().'chia-se-sitec.jpg',
			'address'=>['@type'=>'PostalAddress','streetAddress'=>$c['dia_chi'],'addressLocality'=>$c['thanh_pho']==='TP. HCM'?'Thành phố Hồ Chí Minh':$c['thanh_pho'],'addressCountry'=>'VN'],'hasMap'=>$c['ban_do'],'knowsLanguage'=>['vi','en'],
			'contactPoint'=>['@type'=>'ContactPoint','telephone'=>$this->tel(),'contactType'=>'customer service','availableLanguage'=>['vi','en']],
			'sameAs'=>array_values(array_filter(array_merge(array_map(fn($k)=>$c[$k]??'',array_keys(STC_Ho_So::KENH)),[$c['ban_do']])))];
		if($p['ten_day_du']!=='') $to['legalName']=$p['ten_day_du'];
		if($p['ma_so_thue']!=='') $to['taxID']=$p['ma_so_thue'];
		if(preg_match('/^\d{4}$/',$p['nam'])) $to['foundingDate']=$p['nam'];
		if(is_email($p['email'])) $to['email']=$p['email'];
		$g=[]; $nd=in_array('nguoi_day',$an,true)?[]:$d['nguoi_day']['ds'];
		foreach($nd as $i=>$x){ if($x['ten']===''||0===strpos($x['ten'],'Tên nhân sự')) continue; // tên mẫu thì không khai với Google
			$n=['@type'=>'Person','@id'=>$u.'#nguoi-day-'.($i+1),'name'=>$x['ten'],'jobTitle'=>$x['vai'],'description'=>$x['gioi_thieu'],'worksFor'=>$id('sitec')];
			if($p2=STC_Ho_So::person($x)){ $g[]=$p2; $to['employee'][]=['@id'=>$p2['@id']]; continue; }
			if($x['anh']!=='') $n['image']=self::src($x['anh']); if($s=STC_Ho_So::mxh($x)) $n['sameAs']=array_values($s);
			$g[]=array_filter($n); $to['employee'][]=$id('nguoi-day-'.($i+1)); }
		array_unshift($g,$to);
		$t=['@type'=>'WebPage','@id'=>$u.'#trang','url'=>$u,'name'=>$d['seo']['tieu_de'],'description'=>$d['seo']['mo_ta'],'inLanguage'=>'vi','about'=>$id('sitec'),'publisher'=>$id('sitec'),'isPartOf'=>['@type'=>'WebSite','@id'=>$u.'#web','url'=>$u,'name'=>'Sitec Tiếng Anh Dẫn Tour','inLanguage'=>'vi','publisher'=>$id('sitec')],'primaryImageOfPage'=>['@type'=>'ImageObject','url'=>self::goc_anh().'chia-se-sitec.jpg','width'=>1200,'height'=>630]];
		if($n=self::ngay_sua()) $t['dateModified']=wp_date('c',$n);
		$g[]=$t; $ds=[];
		foreach($d['khoa']['ds'] as $i=>$k) $ds[]=['@type'=>'ListItem','position'=>$i+1,'item'=>['@type'=>'Course','@id'=>$u.'#k'.($i+1),'url'=>$u.'#k'.($i+1),'name'=>$this->chu_tron($k['ten']),'description'=>$k['mo_ta_google'],'image'=>self::src($k['anh']),'inLanguage'=>'vi','teaches'=>implode('; ',$k['y']),'audience'=>['@type'=>'EducationalAudience','educationalRole'=>'student','audienceType'=>$k['doi_tuong']],'provider'=>$id('sitec')]];
		$g[]=['@type'=>'ItemList','@id'=>$u.'#khoa','name'=>$this->chu_tron($d['khoa']['tieu_de']),'itemListElement'=>$ds];
		if(!in_array('hoi_dap',$an,true)) $g[]=['@type'=>'FAQPage','@id'=>$u.'#hoi','mainEntity'=>array_map(function($x){return ['@type'=>'Question','name'=>$x['hoi'],'acceptedAnswer'=>['@type'=>'Answer','text'=>$x['dap']]];},$d['hoi_dap']['ds'])];
		return ['@context'=>'https://schema.org','@graph'=>$g];
	}

	public static function tao($d){ $d['chung']['zalo_link']='https://zalo.me/'.preg_replace('/\D/','',$d['chung']['zalo']); return new self($d); }
	/** Trang nào nạp tệp CSS nào trong assets/css, theo thứ tự. Thêm trang mới thì thêm một dòng ở đây. */
	const CSS=[
		'trang-chu'=>['chung','khoi/the-bai-viet','khoi/doi-tac','trang-chu','khoi/doi-ngu'],
		'lich-khai-giang'=>['chung','trang-con','lich-khai-giang'],
		'trang-con'=>['chung','trang-con','khoi/doi-tac'],
		'tac-gia'=>['chung','trang-con','khoi/the-bai-viet','tac-gia','khoi/doi-ngu'],
		'bai-viet'=>['chung','trang-con','khoi/the-bai-viet','bai-viet','khoi/doi-ngu'],
	];
	/** Khách đang ở nhóm trang nào. */
	public static function nhom(){ return self::la_trang()?'trang-chu':(STC_Ho_So::dang()?'tac-gia':(($c=STC_Con::dang())===''?'bai-viet':($c==='lich-khai-giang'?$c:'trang-con'))); }
	/** CSS của riêng trang đang mở, nằm thẳng trong trang để chữ và màu hiện ngay. */
	public static function css(){
		$o=''; foreach(self::CSS[self::nhom()] as $x) $o.=file_get_contents(STC_THU_MUC.'assets/css/'.$x.'.css');
		return '<style id="stc-trang">'.preg_replace('~url\((["\']?)(?:\.\./)+(anh|chu)/~','url($1'.esc_url(STC_URL.'assets/').'$2/',$o)."</style>\n";
	}
	/** Đoạn JS ngắn trong assets/js, in thẳng vào trang khỏi tốn thêm lượt tải. */
	public static function js($x){ return '<script>'.trim(file_get_contents(STC_THU_MUC.'assets/js/'.$x.'.js'))."</script>\n"; }
	public static function in(){
		$d=self::doc();
		$f=self::tao($d); $d=$f->d; $g=esc_url(self::goc_anh());
		add_action('wp_head',function() use($f){ $f->dau_trang(); },1);
		add_action('wp_footer',function() use($f){ echo '<script>window.SITEC='.wp_json_encode($f->cho_js(),JSON_HEX_TAG|JSON_HEX_AMP|JSON_UNESCAPED_UNICODE)."</script>\n"; },5);
		if(!self::co_plugin_seo()) foreach(['_wp_render_title_tag','_block_template_render_title_tag'] as $x) remove_action('wp_head',$x,1);
		ob_start(); require STC_THU_MUC.'inc/khung-trang.php'; $h=ob_get_clean();
		// Phần bị ẩn: giấu cả mục lẫn các liên kết trong menu trỏ tới mục đó.
		foreach($d['an'] as $k){
			if(!empty(STC_Noi_Dung::muc()[$k]['trang'])) continue; // trang riêng, không nằm trong trang chủ
			$neo=STC_Noi_Dung::muc()[$k]['neo'];
			$h=preg_replace('/ id="'.preg_quote($neo,'/').'"/','$0 hidden',$h,1);
			$h=preg_replace('/<a href="#'.preg_quote($neo,'/').'">[^<]*<\/a>/','',$h);
		}
		echo $h; // phpcs:ignore -- mọi giá trị đã được làm sạch trong khung-trang.php
	}
	public function dau_trang(){
		$s=$this->d['seo'];
		echo self::css();
		if(!self::co_plugin_seo()){
			echo '<title>'.esc_html($s['tieu_de'])."</title>\n".'<meta name="description" content="'.esc_attr($s['mo_ta']).'">'."\n";
			echo '<meta property="og:type" content="website"><meta property="og:title" content="'.esc_attr($s['tieu_de']).'"><meta property="og:description" content="'.esc_attr($s['mo_ta']).'">'.STC_Anh::the_og().''."\n";
		}
		echo '<script type="application/ld+json">'.wp_json_encode($this->schema(),JSON_HEX_TAG|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)."</script>\n";
	}
	public static function co_plugin_seo(){ return defined('WPSEO_VERSION')||class_exists('RankMath')||defined('AIOSEO_VERSION')||defined('SEOPRESS_VERSION'); }
	/** Nội dung để hiện: bản đang xem trước nếu có, không thì bản đã lưu. */
	public static function doc(){ return self::xem_truoc()&&is_array($t=get_transient('stc_xem_'.get_current_user_id()))?STC_Noi_Dung::loc($t):STC_Noi_Dung::doc(); }
	public static function xem_truoc(){ return isset($_GET['stc_xem_truoc'])&&current_user_can('edit_pages'); }

	/** Trang hiện tại có dùng mẫu này không. Địa chỉ ?sitec_page=… (đăng nhập học viên) luôn để nguyên cho hệ thống cũ. */
	public static function cua_minh(){ return self::la_trang()||STC_Con::dang()!==''||STC_Ho_So::dang()||STC_Bai::la_bai()||STC_Bai::la_ds(); }
	public static function la_trang(){
		return is_page()&&!isset($_GET['sitec_page'])&&!post_password_required()&&get_page_template_slug(get_queried_object_id())===STC_MAU;
	}
}

add_filter('theme_page_templates',function($m){ $m[STC_MAU]='Trang chủ Sitec'; return $m; });
add_filter('template_include',function($t){ return STC_Hien_Thi::la_trang()?STC_THU_MUC.'inc/mau.php':$t; },99);
// Theme bảo trì trả mã 503 cho mọi trang. Trang chủ mới là trang thật nên trả lại mã 200 để Google đọc được.
add_action('template_redirect',function(){
	if(!STC_Hien_Thi::cua_minh()||is_404()||http_response_code()!==503) return;
	status_header(200); if(!headers_sent()){ header_remove('Retry-After'); if(!is_preview()) foreach(['Cache-Control','Expires','Pragma'] as $h) header_remove($h); }
},100);
add_filter('show_admin_bar',function($x){ return did_action('wp')&&STC_Hien_Thi::cua_minh()?false:$x; });

add_action('wp_enqueue_scripts',function(){
	if(!STC_Hien_Thi::cua_minh()) return;
	// CSS/JS của theme không dùng cho trang này nên gỡ ra, khỏi đè giao diện và nặng trang.
	$bo=[get_template_directory_uri(),get_stylesheet_directory_uri()];
	foreach([wp_styles(),wp_scripts()] as $k) foreach($k->queue as $q){
		$s=isset($k->registered[$q])?(string)$k->registered[$q]->src:'';
		foreach($bo as $b) if($s&&strpos($s,$b)===0) $k->dequeue($q);
	}
	// Kiểu chữ, màu của theme đè lên giao diện Sitec nên gỡ ở mọi trang của plugin; trang bài giữ kiểu của khối soạn thảo.
	foreach(array_merge(['global-styles','classic-theme-styles'],STC_Bai::la_bai()||STC_Con::dang()!==''||STC_Ho_So::dang()?[]:['wp-block-library']) as $q) wp_dequeue_style($q);
	$v=function($f){ return STC_BAN.'.'.filemtime(STC_THU_MUC.'assets/'.$f); };
	// Bộ biểu tượng của trang quản trị, khách không dùng tới mà chặn trang hiện.
	if(!is_user_logged_in()) wp_dequeue_style('dashicons');
	if(!STC_Hien_Thi::la_trang()) return;
	$sau=['strategy'=>'defer','in_footer'=>true];
	wp_enqueue_script('stc-gsap',STC_URL.'assets/js/thu-vien/gsap.min.js',[],'3.13.0',$sau);
	wp_enqueue_script('stc-cuon',STC_URL.'assets/js/thu-vien/ScrollTrigger.min.js',['stc-gsap'],'3.13.0',$sau);
	wp_enqueue_script('stc-trang',STC_URL.'assets/js/trang-chu.js',['stc-cuon'],$v('js/trang-chu.js'),$sau);
},999);
add_action('wp',function(){ if(STC_Hien_Thi::cua_minh()){ remove_action('wp_enqueue_scripts','wp_enqueue_global_styles'); remove_action('wp_footer','wp_enqueue_global_styles',1); remove_action('wp_head','wp_print_font_faces',50); remove_action('wp_enqueue_scripts','wp_enqueue_global_styles_custom_css'); remove_action('wp_head','print_emoji_detection_script',7); remove_action('wp_print_styles','print_emoji_styles'); } });
add_action('wp_footer',function(){
	if(STC_Hien_Thi::la_trang()&&current_user_can('edit_pages')) echo '<a class="sua-trang" href="'.esc_url(admin_url('admin.php?page=sitec-trang-chu')).'">'.(STC_Hien_Thi::xem_truoc()?'Đang xem trước, chưa lưu':'Sửa nội dung').'</a>';
});
