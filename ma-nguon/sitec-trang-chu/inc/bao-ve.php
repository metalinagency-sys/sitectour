<?php
defined('ABSPATH') || exit;

/** Các lớp khoá cơ bản cho cả website. Không đụng tới dữ liệu học viên hay tài chính. */

/* 1. Không cho người lạ xem danh sách tài khoản. */
add_filter('rest_endpoints',function($e){
	if(!is_user_logged_in()) foreach(array_keys($e) as $k) if(preg_match('~^/wp/v2/users(/|$)~',$k)) unset($e[$k]);
	return $e;
});
add_filter('wp_sitemaps_add_provider',function($p,$n){ return $n==='users'?false:$p; },10,2);
add_filter('oembed_response_data',function($d){ unset($d['author_url'],$d['author_name']); return $d; });
add_action('parse_request',function($w){
	if(is_admin()||is_user_logged_in()) return;
	if(isset($_GET['author'])||!empty($w->query_vars['author'])||!empty($w->query_vars['author_name'])) $w->query_vars=['error'=>'404'];
});
add_filter('login_errors',function(){ return 'Thông tin đăng nhập chưa đúng, hoặc bạn đã thử quá nhiều lần. Đợi 15 phút rồi thử lại, hay bấm quên mật khẩu.'; });

/* 2. Sai mật khẩu 8 lần trong 15 phút thì khoá đúng cặp "tên đăng nhập + mạng" đó 15 phút.
   Đếm theo từng tên để cả lớp dùng chung wifi không bị khoá lây. */
function stc_khoa_ma($ten){ return 'stc_sai_'.md5(strtolower(trim((string)$ten)).'|'.($_SERVER['REMOTE_ADDR']??'')); }
add_filter('authenticate',function($u,$ten){
	return $ten!==''&&(int)get_transient(stc_khoa_ma($ten))>=8?new WP_Error('stc_khoa','Bạn nhập sai nhiều lần quá. Đợi 15 phút rồi thử lại nha.'):$u;
},99,2);
add_action('wp_login_failed',function($ten,$loi=null){
	if(is_wp_error($loi)&&$loi->get_error_code()==='stc_khoa') return;
	$k=stc_khoa_ma($ten); set_transient($k,(int)get_transient($k)+1,15*MINUTE_IN_SECONDS);
},10,2);
add_action('wp_login',function($ten){ delete_transient(stc_khoa_ma($ten)); });

/* 3. Tắt cổng XML-RPC cũ, chỗ hay bị dò mật khẩu hàng loạt. */
add_filter('xmlrpc_enabled','__return_false');
add_filter('xmlrpc_methods',function($m){ unset($m['pingback.ping'],$m['pingback.extensions.getPingbacks'],$m['system.multicall']); return $m; });
add_action('send_headers',function(){ header_remove('X-Powered-By'); });
add_filter('wp_headers',function($h){ unset($h['X-Pingback']); return $h+['X-Content-Type-Options'=>'nosniff','X-Frame-Options'=>'SAMEORIGIN','Referrer-Policy'=>'strict-origin-when-cross-origin']; });

/* 4. Giấu số bản WordPress và các dòng thừa trong mã trang. */
remove_action('wp_head','wp_generator'); add_filter('the_generator','__return_empty_string');
foreach(['rsd_link','wlwmanifest_link','wp_shortlink_wp_head'] as $x) remove_action('wp_head',$x);

/* 5. Tắt ô sửa code theme, plugin trong trang quản trị: lỡ lộ tài khoản thì kẻ xấu cũng không chèn mã qua đường này. */
if(!defined('DISALLOW_FILE_EDIT')) define('DISALLOW_FILE_EDIT',true);
