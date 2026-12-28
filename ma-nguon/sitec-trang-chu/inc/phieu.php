<?php
defined('ABSPATH') || exit;

/**
 * Nhận phiếu đăng ký trên trang chủ và ghi vào "Data khách hàng" của hệ thống quản lý (plugin Sitec Manager).
 * Chỉ dùng cửa nhận khách có sẵn sitec_lead_ingest(): không tự viết vào dữ liệu, không đọc hay sửa học viên, học phí.
 * Hệ thống quản lý tắt hoặc lỗi thì trả lỗi, trang chủ sẽ mời khách gửi qua Zalo như cũ nên không mất khách.
 */
add_action('rest_api_init',function(){
	register_rest_route('stc/v1','/phieu',['methods'=>'POST','permission_callback'=>'__return_true','callback'=>'stc_nhan_phieu']);
});

function stc_phieu_loi($ma,$so){ return new WP_Error('stc_'.$ma,'Chưa gửi được phiếu.',['status'=>$so]); }

/** Đếm số lần trong một khoảng thời gian; quá mức thì trả false. */
function stc_phieu_dem($khoa,$toi_da,$giay){
	$k='stc_ph_'.md5($khoa); $x=get_transient($k); if(!is_array($x)||$x[1]<=time()) $x=[0,time()+$giay];
	if($x[0]>=$toi_da) return false;
	$x[0]++; set_transient($k,$x,max(1,$x[1]-time())); return true;
}

function stc_nhan_phieu(WP_REST_Request $r){
	if(!function_exists('sitec_lead_ingest')||!class_exists('Sitec_Store')) return stc_phieu_loi('chua_noi',503);
	$chu=function($k,$dai) use($r){ $v=$r->get_param($k); return is_scalar($v)?mb_substr(trim(preg_replace('/\s+/u',' ',sanitize_text_field((string)$v))),0,$dai):''; };

	// Chống máy gửi rác: ô ẩn phải trống, gửi từ chính trang này, không bấm nhanh hơn 3 giây.
	$tu=(string)$r->get_header('origin');
	if($tu!==''&&strcasecmp((string)wp_parse_url($tu,PHP_URL_HOST),(string)wp_parse_url(home_url(),PHP_URL_HOST))!==0) return stc_phieu_loi('nguon',403);
	if($chu('web',50)!==''||(int)$r->get_param('giay')<3) return stc_phieu_loi('nghi_may',400);

	$khach=$chu('loai',10)==='khach'; $ten=$chu('ten',80); $lien=$chu('lien_he',80); $so=''; $mail='';
	if(mb_strlen($ten)<2) return stc_phieu_loi('ten',400);
	if($khach&&strpos($lien,'@')!==false){ $mail=sanitize_email($lien); if(!is_email($mail)) return stc_phieu_loi('lien_he',400); }
	else{ $so=preg_replace('/[\s.()\-]/','',$lien); if(!preg_match($khach?'/^\+?\d{8,15}$/':'/^(\+?84|0)\d{9}$/',$so)) return stc_phieu_loi('lien_he',400);
		if(!$khach) $so='0'.substr($so,-9); }

	$ip=class_exists('Sitec_Auth')&&method_exists('Sitec_Auth','ip')?(string)Sitec_Auth::ip():(string)($_SERVER['REMOTE_ADDR']??'');
	if(!stc_phieu_dem('ip|'.$ip,6,10*MINUTE_IN_SECONDS)||!stc_phieu_dem('tong',80,HOUR_IN_SECONDS)) return stc_phieu_loi('nhanh_qua',429);

	$khoa=$chu('khoa',120); $ghi=[];
	if($khach) foreach(['tour'=>'Muốn đi','ngay'=>'Ngày ở Sài Gòn','ghi_chu'=>'Khách ghi'] as $k=>$n){ if(($v=$chu($k,200))!=='') $ghi[]=$n.': '.$v; }
	else foreach(['dot'=>'Chọn đợt','noi_test'=>'Muốn test','gio'=>'Giờ rảnh'] as $k=>$n){ if(($v=$chu($k,120))!=='') $ghi[]=$n.': '.$v; }
	$ke='Điền phiếu trên trang chủ'.($khach?' (khách nước ngoài muốn đi tour)':($khoa!==''?' · quan tâm '.$khoa:''));

	try{
		// Cùng số gửi lại trong 24 giờ: ghi thêm vào đúng khách vừa tạo, không đẻ thêm dòng.
		$nho='stc_phl_'.md5($so!==''?$so:strtolower($mail)); $cu=(string)get_transient($nho); $l=$cu!==''?Sitec_Store::get('leads',$cu):null;
		if(is_array($l)&&empty($l['trashAt'])){
			unset($l['id']); $l['hist']=array_slice(array_merge((array)($l['hist']??[]),[['at'=>current_time('c'),'act'=>'web','txt'=>'Gửi lại phiếu trên trang chủ'.($khoa!==''&&!$khach?' · quan tâm '.$khoa:'').($ghi?' · '.implode(' · ',$ghi):'')]]),-60);
			$l['_uat']=current_time('c'); $l['_uby']=0; Sitec_Store::put('leads',$cu,$l);
			if(function_exists('sitec_sync_bump')) sitec_sync_bump('sale');
			return new WP_REST_Response(['ok'=>true],200);
		}
		$id=sitec_lead_ingest(['name'=>$ten,'phone'=>$so,'email'=>$mail,'source'=>'Google / Website','goal'=>$khach?'':$khoa,'note'=>implode("\n",$ghi),'owner'=>0],
			$ke,$khach?'du khách':'web trang chủ',['unverified'=>true]);
		$l=$id?Sitec_Store::get('leads',(string)$id):null; if(!is_array($l)) return stc_phieu_loi('ghi',500);
		set_transient($nho,(string)$id,DAY_IN_SECONDS);
		// Số trùng khách cũ thì hệ thống quản lý đã tự giao cho người phụ trách cũ và báo chuông.
		if(empty($l['dupOf'])&&empty($l['dupSid'])){
			if(function_exists('sitec_sync_bump')) sitec_sync_bump('sale');
			if(function_exists('sitec_notify')&&function_exists('sitec_uids_can')) sitec_notify(sitec_uids_can('leads','edit'),['title'=>($khach?'Du khách để lại thông tin: ':'Khách mới từ trang chủ: ').$ten,'body'=>mb_substr(implode(' · ',array_filter([$khach?'':$khoa,...$ghi])),0,200),'href'=>'#leads','kind'=>'KH','need'=>true]);
		}
	}catch(\Throwable $e){ error_log('Sitec phieu: '.$e->getMessage()); return stc_phieu_loi('ghi',500); }
	return new WP_REST_Response(['ok'=>true],200);
}
