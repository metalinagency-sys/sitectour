<?php defined('ABSPATH') || exit;
$b=null; $con=''; $hid=STC_Ho_So::dang(); $tin=STC_Ho_So::thong_tin($hid); require STC_THU_MUC.'inc/dau-bai.php';
$x=STC_Ho_So::nguoi($hid,$d); $gv=$d['nguoi_day']['ds']; $co_mat=STC_Mat::co_chung(array_column($gv,'anh')); $goc=STC_Ho_So::goc(); $cho=STC_Ho_So::trong($hid); $bt=get_post($hid); ?>
<?php if($hid===$goc): ?>
<header class="bdau"><div class="in"><p class="dd"><a href="<?= $h ?>">Trang chủ</a> / <?= esc_html($tin['ten']) ?></p><h1><?= esc_html($tin['ten']) ?></h1><p class="lead"><?= esc_html($d['nguoi_day']['mo_ta']) ?></p></div></header>
<section class="vs"><div class="in"><div class="ts-d"><?php foreach($gv as $y) echo $f->the_nguoi($y,$co_mat,'h2'); // phpcs:ignore -- đã làm sạch trong the_nguoi ?></div></div></section>
<?php else: ?>
<header class="bdau"><div class="in"><p class="dd"><a href="<?= $h ?>">Trang chủ</a> / <a href="<?= esc_url(get_permalink($goc)) ?>"><?= esc_html(get_the_title($goc)) ?></a> / <?= esc_html($tin['ten']) ?></p></div></header>
<section class="vs"><div class="in ts-x"><div class="ts-a"><?= $x?$f->chan_dung($x,$co_mat):'' ?></div>
<div class="ts-c"><h1><?= esc_html($tin['ten']) ?></h1><?php if($x): ?><?php if($x['vai']!==''): ?><p class="vt"><?= esc_html($x['vai']) ?></p><?php endif ?><?php if($x['gioi_thieu']!==''): ?><p class="lead"><?= $f->dong($x['gioi_thieu']) ?></p><?php endif ?><?= STC_Ho_So::hang($x) ?><?php endif ?>
<div class="ts-g"><h2>Giới thiệu</h2><?php if($cho): ?><p class="ts-m">Đang cập nhật thông tin.</p><?php else: setup_postdata($bt); ?><div class="bn"><?= apply_filters('the_content',$bt->post_content) // phpcs:ignore -- nội dung do WordPress lọc ?></div><?php wp_reset_postdata(); endif ?></div></div></div></section>
<?php if($bv=STC_Ho_So::bai($hid)): ?><section class="bds"><div class="in"><h2>Bài viết của <?= esc_html($tin['ten']) ?></h2><div class="bv lq2"><?php foreach($bv as $y) STC_Bai::the($y) ?></div></div></section><?php endif ?>
<?php endif ?>
<?php require STC_THU_MUC.'inc/cuoi-bai.php';
