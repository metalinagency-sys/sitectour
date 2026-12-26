<?php defined('ABSPATH') || exit;
the_post(); $b=get_post(); $tg=STC_Bai::tac_gia($b); require STC_THU_MUC.'inc/dau-bai.php';
list($than,$ml)=STC_Bai::muc_luc(apply_filters('the_content',get_the_content())); $dang=get_the_date('Y-m-d'); $sua=get_the_modified_date('Y-m-d'); ?>
<article class="bai"><header class="bdau"><div class="in"><p class="dd"><a href="<?= $h ?>">Trang chủ</a> / <a href="<?= esc_url(STC_Bai::link()) ?>">Bài viết</a></p><h1><?php the_title() ?></h1><p class="tt"><span><?= esc_html($tg['ten']) ?></span><span>Đăng <time datetime="<?= $dang ?>"><?= get_the_date('d/m/Y') ?></time></span><?php if($sua>$dang): ?><span>Cập nhật <time datetime="<?= $sua ?>"><?= get_the_modified_date('d/m/Y') ?></time></span><?php endif ?><span>Đọc <?= STC_Bai::phut($b) ?> phút</span></p></div></header>
<div class="in bg"><?php if(!post_password_required()&&count($ml)>2): ?><nav class="ml" aria-label="Mục lục"><b>Trong bài này</b><ol><?php foreach($ml as $x): ?><li><a href="#<?= esc_attr($x[0]) ?>"><?= esc_html($x[1]) ?></a></li><?php endforeach ?></ol></nav><?php endif ?>
<div class="bn"><figure class="bh"><?= STC_Bai::anh($b,'(max-width:900px) 92vw,760px','fetchpriority="high"') ?></figure><?= $than // phpcs:ignore -- nội dung bài do WordPress lọc ?>
<?php if($tg['gioi_thieu']!==''): ?><aside class="tg"><b><?= esc_html($tg['ten']) ?></b><p><?= esc_html($tg['gioi_thieu']) ?></p></aside><?php endif ?></div></div></article>
<?php if($lq=STC_Bai::lien_quan($b)): ?><section class="bds"><div class="in"><h2>Đọc tiếp</h2><div class="bv lq2"><?php foreach($lq as $x) STC_Bai::the($x) ?></div></div></section><?php endif ?>
<?php require STC_THU_MUC.'inc/cuoi-bai.php';
