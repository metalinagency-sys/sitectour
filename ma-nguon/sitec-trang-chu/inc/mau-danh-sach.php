<?php defined('ABSPATH') || exit;
$b=null; require STC_THU_MUC.'inc/dau-bai.php'; global $wp_query; $tr=max(1,(int)get_query_var('paged')); $n=(int)$wp_query->max_num_pages; ?>
<header class="bdau"><div class="in"><p class="dd"><a href="<?= $h ?>">Trang chủ</a> / Bài viết</p><h1><?= $f->tieu_de($d['bai_viet']['tieu_de']) ?></h1><p class="lead"><?= esc_html($d['bai_viet']['mo_ta']) ?></p></div></header>
<div class="bds"><div class="in"><?php if($wp_query->posts): ?><div class="bv"><?php foreach($wp_query->posts as $i=>$x) STC_Bai::the($x,$i===0&&$tr===1) ?></div>
<?php if($n>1): ?><p class="tr"><?php if($tr>1): ?><a class="btn b2" href="<?= esc_url(STC_Bai::link($tr-1)) ?>" rel="prev">Bài mới hơn</a><?php endif ?><span>Trang <?= $tr ?> trên <?= $n ?></span><?php if($tr<$n): ?><a class="btn b2" href="<?= esc_url(STC_Bai::link($tr+1)) ?>" rel="next">Bài cũ hơn</a><?php endif ?></p><?php endif ?>
<?php else: ?><p class="lead">Chưa có bài nào. Ghé lại sau nha.</p><?php endif ?></div></div>
<?php require STC_THU_MUC.'inc/cuoi-bai.php';
