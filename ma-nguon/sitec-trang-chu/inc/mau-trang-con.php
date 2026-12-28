<?php defined('ABSPATH') || exit;
$b=null; $s=STC_Con::dang(); $con=$s; require STC_THU_MUC.'inc/dau-bai.php'; $v=$d[STC_Con::TRANG[$s][0]]; $zalo=esc_url($d['chung']['zalo_link']); ?>
<header class="bdau bc1"><div class="in"><p class="dd"><a href="<?= $h ?>">Trang chủ</a> / <?= esc_html(STC_Con::ten($s)) ?></p><h1><?= $f->tieu_de($v['tieu_de']) ?></h1><?php if(!($cho=$s!=='lich-khai-giang'&&STC_Con::trong($d,$s))): ?><p class="lead"><?= esc_html($v['mo_ta']) ?></p><?php endif ?></div></header>
<?php if($cho): ?>
<section class="vs"><div class="in"><div class="tg"><b>Nội dung đang cập nhật</b><p>Bạn cần hỏi gì thì cứ nhắn Zalo cho Sitec nha.</p><p><a class="btn" href="<?= $zalo ?>" target="_blank" rel="noopener"><?= esc_html($d['nut']['nhan_zalo']) ?></a></p></div></div></section>
<?php elseif($s==='ve-sitec'): ?>
<?php if($v['tam_nhin']!==''): ?><section class="vs" id="tam-nhin"><div class="in v1"><?php if($v['anh']!==''): ?><img <?= $f->anh($v['anh'],$v['mo_ta_anh']) ?> fetchpriority="high"><?php endif ?><div><h2>Tầm nhìn</h2><p><?= $f->dong($v['tam_nhin']) ?></p></div></div></section><?php endif ?>
<?php if($v['lich_su']): ?><section class="vs" id="lich-su"><div class="in"><h2>Lịch sử phát triển</h2><ol class="ls"><?php foreach($v['lich_su'] as $x): ?><li><p class="cm"><small>NĂM</small><b><?= esc_html($x['nam']) ?></b></p><div><h3><?= esc_html($x['ten']) ?></h3><p><?= $f->dong($x['chu']) ?></p></div></li><?php endforeach ?></ol></div></section><?php endif ?>
<?php if($v['triet_ly']): ?><section class="vs" id="triet-ly"><div class="in"><h2>Triết lý đào tạo</h2><div class="tl"><?php foreach($v['triet_ly'] as $x): ?><article><h3><?= esc_html($x['ten']) ?></h3><p><?= $f->dong($x['chu']) ?></p></article><?php endforeach ?></div></div></section><?php endif ?>
<?php if($co('doi_tac')): require STC_THU_MUC.'inc/doi-tac.php'; endif ?>
<?php elseif($s==='lich-khai-giang'): require STC_THU_MUC.'inc/lich-khai-giang.php'; ?>
<?php elseif($s==='tuyen-dung'): ?>
<section class="vs"><div class="in"><div class="td"><?php foreach($v['ds'] as $i=>$x): ?><details<?= $i?'':' open' ?>><summary><h2><?= esc_html($x['ten']) ?></h2><span><?= esc_html(implode(', ',array_filter([$x['loai'],$x['han']!==''?'hạn '.$x['han']:''],'strlen'))) ?></span></summary><div><p><?= $f->dong($x['mo_ta']) ?></p><?php if($x['yeu_cau']): ?><h3>Cần có</h3><ul><?php foreach($x['yeu_cau'] as $y): ?><li><?= esc_html($y) ?></li><?php endforeach ?></ul><?php endif ?><p><a class="btn" href="<?= $zalo ?>" target="_blank" rel="noopener"><?= esc_html($v['nut']) ?></a></p></div></details><?php endforeach ?></div></div></section>
<?php else: $p=$d['phap_ly']; ?>
<section class="vs"><div class="in lh"><div><dl>
<div><dt>Hotline</dt><dd><a href="tel:<?= $f->tel() ?>"><?= esc_html($d['chung']['dien_thoai']) ?></a></dd></div>
<div><dt>Zalo</dt><dd><a href="<?= $zalo ?>" target="_blank" rel="noopener"><?= esc_html($d['chung']['dien_thoai']) ?></a></dd></div>
<div><dt>Địa chỉ</dt><dd><?= esc_html($d['chung']['dia_chi'].', '.$d['chung']['thanh_pho']) ?></dd></div>
<?php if($p['gio']!==''): ?><div><dt>Giờ làm việc</dt><dd><?= esc_html($p['gio']) ?></dd></div><?php endif ?>
<?php if(is_email($p['email'])): ?><div><dt>Email</dt><dd><a href="mailto:<?= esc_attr($p['email']) ?>"><?= esc_html($p['email']) ?></a></dd></div><?php endif ?>
<div><dt>Fanpage</dt><dd><a href="<?= esc_url($d['chung']['facebook']) ?>" target="_blank" rel="noopener">Nhắn qua Facebook</a></dd></div></dl>
<div class="row"><a class="btn" href="<?= $h ?>#dang-ky">Để lại thông tin</a><a class="btn b2" href="<?= esc_url($d['chung']['ban_do']) ?>" target="_blank" rel="noopener"><?= esc_html($d['nut']['chi_duong']) ?></a></div></div>
<?php if($v['anh']!==''): ?><img <?= $f->anh($v['anh'],$v['mo_ta_anh']) ?> fetchpriority="high"><?php endif ?></div></section>
<?php endif ?>
<?php if(is_page()&&($bt=get_post())&&trim($bt->post_content)!==''): setup_postdata($bt); ?><section class="vs" id="them"><div class="in"><div class="bn"><?= apply_filters('the_content',$bt->post_content) // phpcs:ignore -- nội dung do WordPress lọc ?></div></div></section><?php wp_reset_postdata(); endif ?>
<?php require STC_THU_MUC.'inc/cuoi-bai.php';
