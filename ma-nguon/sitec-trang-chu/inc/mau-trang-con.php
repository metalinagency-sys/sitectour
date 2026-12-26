<?php defined('ABSPATH') || exit;
$b=null; $s=STC_Con::dang(); $con=$s; require STC_THU_MUC.'inc/dau-bai.php'; $v=$d[STC_Con::TRANG[$s][0]]; $zalo=esc_url($d['chung']['zalo_link']); ?>
<header class="bdau bc1"><div class="in"><p class="dd"><a href="<?= $h ?>">Trang chủ</a> / <?= esc_html(STC_Con::TRANG[$s][1]) ?></p><h1><?= $f->tieu_de($v['tieu_de']) ?></h1><p class="lead"><?= esc_html($v['mo_ta']) ?></p></div></header>
<?php if($s==='ve-sitec'): ?>
<?php if($v['tam_nhin']!==''): ?><section class="vs" id="tam-nhin"><div class="in v1"><?php if($v['anh']!==''): ?><img <?= $f->anh($v['anh'],$v['mo_ta_anh']) ?> fetchpriority="high"><?php endif ?><div><h2>Tầm nhìn</h2><p><?= $f->dong($v['tam_nhin']) ?></p></div></div></section><?php endif ?>
<?php if($v['lich_su']): ?><section class="vs" id="lich-su"><div class="in"><h2>Lịch sử phát triển</h2><ol class="ls"><?php foreach($v['lich_su'] as $x): ?><li><p class="cm"><small>NĂM</small><b><?= esc_html($x['nam']) ?></b></p><div><h3><?= esc_html($x['ten']) ?></h3><p><?= $f->dong($x['chu']) ?></p></div></li><?php endforeach ?></ol></div></section><?php endif ?>
<?php if($v['triet_ly']): ?><section class="vs" id="triet-ly"><div class="in"><h2>Triết lý đào tạo</h2><div class="tl"><?php foreach($v['triet_ly'] as $x): ?><article><h3><?= esc_html($x['ten']) ?></h3><p><?= $f->dong($x['chu']) ?></p></article><?php endforeach ?></div></div></section><?php endif ?>
<?php if($co('doi_tac')): require STC_THU_MUC.'inc/doi-tac.php'; endif ?>
<?php elseif($s==='lich-khai-giang'): $ds=STC_Con::lich($d); $tt=['nhan'=>'Đang nhận','sap'=>'Sắp đủ chỗ','du'=>'Đã đủ']; ?>
<section class="vs"><div class="in"><?php if($ds): ?><div class="kg"><?php foreach($ds as $x): $k=$d['khoa']['ds'][(int)$x['khoa']-1]; ?><article class="<?= esc_attr($x['cho']) ?>"><p class="kn"><small>Khai giảng</small><b><?= esc_html($x['ngay']) ?></b></p><div><h2><a href="<?= $h ?>#k<?= (int)$x['khoa'] ?>"><?= esc_html($k['ten_menu']) ?></a></h2><p><?= esc_html(implode(', ',array_filter([$x['gio'],$x['noi']],'strlen'))) ?></p></div><p class="kt1"><?= $tt[$x['cho']] ?></p><?php if($x['cho']!=='du'): ?><a class="btn" href="<?= $h ?>#dang-ky">Đăng ký</a><?php else: ?><a class="btn b2" href="<?= $zalo ?>" target="_blank" rel="noopener">Hỏi đợt sau</a><?php endif ?></article><?php endforeach ?></div><?php else: ?><div class="tg"><b><?= esc_html($v['trong']) ?></b><p><a class="btn" href="<?= $zalo ?>" target="_blank" rel="noopener"><?= esc_html($d['nut']['nhan_zalo']) ?></a></p></div><?php endif ?><?php if($v['ghi_chu']!==''): ?><p class="kc"><?= $f->dong($v['ghi_chu']) ?></p><?php endif ?></div></section>
<?php elseif($s==='tuyen-dung'): ?>
<section class="vs"><div class="in"><?php if($v['ds']): ?><div class="td"><?php foreach($v['ds'] as $i=>$x): ?><details<?= $i?'':' open' ?>><summary><h2><?= esc_html($x['ten']) ?></h2><span><?= esc_html(implode(', ',array_filter([$x['loai'],$x['han']!==''?'hạn '.$x['han']:''],'strlen'))) ?></span></summary><div><p><?= $f->dong($x['mo_ta']) ?></p><?php if($x['yeu_cau']): ?><h3>Cần có</h3><ul><?php foreach($x['yeu_cau'] as $y): ?><li><?= esc_html($y) ?></li><?php endforeach ?></ul><?php endif ?><p><a class="btn" href="<?= $zalo ?>" target="_blank" rel="noopener"><?= esc_html($v['nut']) ?></a></p></div></details><?php endforeach ?></div><?php else: ?><div class="tg"><b><?= esc_html($v['trong']) ?></b><p><a class="btn" href="<?= $zalo ?>" target="_blank" rel="noopener"><?= esc_html($v['nut']) ?></a></p></div><?php endif ?></div></section>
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
<?php require STC_THU_MUC.'inc/cuoi-bai.php';
