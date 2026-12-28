<?php
defined('ABSPATH') || exit;

/**
 * Tìm khuôn mặt trong ảnh nhân sự để các mặt hiện cùng cỡ, cùng chỗ. Chạy ngay trên máy chủ, ảnh không gửi đi đâu;
 * chỉ lưu vị trí mặt trong khung hình, không nhận dạng người. Ảnh gốc giữ nguyên.
 * Cách dò và tệp nhan-mat.bin: pico, Nenad Markus, giấy phép MIT, https://github.com/nenadmarkus/pico
 */
class STC_Mat {
	const O='stc_mat_ban3';
	private static function cay(){
		static $c; if($c) return $c;
		$b=file_get_contents(STC_THU_MUC.'inc/nhan-mat.bin'); $u=unpack('V2',substr($b,8,8)); $sau=$u[1]; $n=$u[2]; $la=1<<$sau; $p=16; $ra=[];
		for($i=0;$i<$n;$i++){ $ma=array_merge([0,0,0,0],array_values(unpack('c'.(4*$la-4),substr($b,$p,4*$la-4)))); $p+=4*$la-4; $gt=array_values(unpack('g'.$la,substr($b,$p,4*$la))); $p+=4*$la; $ra[]=[$ma,$gt,unpack('g',substr($b,$p,4))[1]]; $p+=4; }
		return $c=[$sau,$la,$ra];
	}
	private static function diem($px,$w,$r,$c,$s){
		list($sau,$la,$cay)=self::cay(); $r*=256; $c*=256; $o=0.0; $ng=0;
		foreach($cay as list($m,$g,$ng)){
			$i=1; for($j=0;$j<$sau;$j++){ $k=4*$i; $i=2*$i+($px[(($r+$m[$k]*$s)>>8)*$w+(($c+$m[$k+1]*$s)>>8)]<=$px[(($r+$m[$k+2]*$s)>>8)*$w+(($c+$m[$k+3]*$s)>>8)]?1:0); }
			$o+=$g[$i-$la]; if($o<=$ng) return -1;
		}
		return $o-$ng;
	}
	/** [tâm ngang, tâm dọc, bề rộng mặt], tính theo phần của bề ngang và bề cao ảnh. null nếu không thấy mặt. */
	public static function tim($tep){
		if(!function_exists('imagecreatefromstring')||!is_readable($tep)||filesize($tep)>12*MB_IN_BYTES) return null;
		$z=@getimagesize($tep); if(!$z||$z[0]*$z[1]>24000000) return null;
		$g=@imagecreatefromstring((string)file_get_contents($tep)); if(!$g) return null;
		$W=imagesx($g); $H=imagesy($g); $t=150/max($W,$H); $w=max(24,(int)round($W*$t)); $h=max(24,(int)round($H*$t));
		$n=imagecreatetruecolor($w,$h); imagefill($n,0,0,imagecolorallocate($n,255,255,255)); imagecopyresampled($n,$g,0,0,0,0,$w,$h,$W,$H); 
		// Đầu nghiêng thì xoay ảnh rồi dò lại.
		foreach([0,-16,16,-30,30] as $goc){ if($m=self::do_goc($n,$w,$h,$goc)) return [round($m[0]/$w,4),round($m[1]/$h,4),round($m[2]/$w,4)]; }
		return null;
	}
	private static function do_goc($n,$w0,$h0,$goc){
		if($goc){ $n=imagerotate($n,$goc,16777215); } $w=imagesx($n); $h=imagesy($n); $px=[];
		for($y=0;$y<$h;$y++) for($x=0;$x<$w;$x++){ $c=imagecolorat($n,$x,$y); $px[]=(2*(($c>>16)&255)+7*(($c>>8)&255)+($c&255))/10; }
		$thay=[]; $nho=min($w0,$h0);
		for($s=max(18,(int)($nho*.13));$s<=$nho;$s=(int)max($s+1,$s*1.1)){
			$b=max(1,(int)($s*.08)); $l=($s>>1)+1;
			for($r=$l;$r<=$h-$l;$r+=$b) for($c=$l;$c<=$w-$l;$c+=$b) if(($q=self::diem($px,$w,$r,$c,$s))>0) $thay[]=[$r,$c,$s,$q];
		}
		if(!$thay) return null;
		// Gom các ô trùng nhau, lấy nhóm có tổng điểm cao nhất.
		$tot=null; foreach($thay as $a){ $q=$r=$c=$s=0; foreach($thay as $b) if(abs($a[0]-$b[0])<$a[2]*.3&&abs($a[1]-$b[1])<$a[2]*.3&&$b[2]<$a[2]*1.5&&$b[2]>$a[2]/1.5){ $q+=$b[3]; $r+=$b[0]*$b[3]; $c+=$b[1]*$b[3]; $s+=$b[2]*$b[3]; } if(!$tot||$q>$tot[0]) $tot=[$q,$r/$q,$c/$q,$s/$q]; }
		if($tot[0]<($goc?14:8)) return null;
		$x=$tot[2]-$w/2; $y=$tot[1]-$h/2; $a=deg2rad($goc); // xoay ngược về ảnh gốc
		return [$x*cos($a)-$y*sin($a)+$w0/2,$x*sin($a)+$y*cos($a)+$h0/2,$tot[3]];
	}
	/** Màu nền ở hai góc trên của ảnh, để nới nền cho ảnh chụp quá gần. */
	private static function mau_nen($tep){
		$g=function_exists('imagecreatefromstring')?@imagecreatefromstring((string)file_get_contents($tep)):false; if(!$g) return '#d5eef2';
		$n=imagecreatetruecolor(20,20); imagecopyresampled($n,$g,0,0,0,0,20,20,imagesx($g),imagesy($g)); $t=[0,0,0];
		foreach([[0,0],[1,0],[0,1],[1,2],[18,0],[19,0],[19,1],[18,2]] as $d){ $c=imagecolorat($n,$d[0],$d[1]); $t[0]+=$c>>16&255; $t[1]+=$c>>8&255; $t[2]+=$c&255; }
		return sprintf('#%02x%02x%02x',$t[0]/8,$t[1]/8,$t[2]/8);
	}
	/** Vị trí mặt của một ảnh, dò một lần rồi nhớ. */
	public static function cua($v){
		if($v==='') return null; $k=(string)$v; $so=ctype_digit($k);
		$tep=$so?(string)get_attached_file((int)$v):STC_THU_MUC.'assets/anh/'.$v; $moc=$k.'|'.(is_readable($tep)?filesize($tep).'|'.filemtime($tep):0);
		$n=(array)get_option(self::O,[]); if(isset($n[$k])&&$n[$k][0]===$moc) return $n[$k][1];
		$z=is_readable($tep)?@getimagesize($tep):false; $m=$z?self::tim($tep):null; $kq=$z?['tl'=>round($z[0]/max(1,$z[1]),4),'mat'=>$m]+($m&&$m[2]*max(1,$z[0]/$z[1])>.6?['nen'=>self::mau_nen($tep)]:[]):null;
		$n[$k]=[$moc,$kq]; if(count($n)>80) $n=array_slice($n,-80,null,true); update_option(self::O,$n,false);
		return $kq;
	}
	/** Cỡ mặt chung cho cả nhóm: ảnh chụp gần nhất không thu nhỏ thêm được nữa thì cả nhóm theo cỡ đó. */
	public static function co_chung($ds){ $t=.4; foreach($ds as $v) if($v!==''&&($m=self::cua($v))&&$m['mat']&&($c=$m['mat'][2]*max(1,$m['tl']))<=.6) $t=max($t,$c); return round($t,3); }
	public static function kieu($v){ $m=self::cua($v); if(!$m) return ''; $f=$m['mat']?:[.5,.38,0]; return '--tl:'.$m['tl'].';--mx:'.$f[0].';--my:'.$f[1].($f[2]>0?';--ms:'.$f[2]:'').(isset($m['nen'])?';--nn:'.$m['nen']:''); }
}
