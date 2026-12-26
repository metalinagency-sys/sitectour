<?php /** Đầu trang dùng chung cho danh sách bài và trang đọc bài. Cần $b (bài đang đọc hoặc null). */
defined('ABSPATH') || exit;
$con=$con??''; $f=STC_Hien_Thi::tao(STC_Noi_Dung::doc()); $d=$f->d; $g=esc_url(STC_Hien_Thi::goc_anh()); $h=esc_url(home_url('/')); $co=STC_Hien_Thi::co($d);
add_action('wp_head',function() use($f,$b,$con){ STC_Bai::dau_trang($f,$b,$con); },1);
if(!STC_Hien_Thi::co_plugin_seo()) foreach(['_wp_render_title_tag','_block_template_render_title_tag'] as $x) remove_action('wp_head',$x,1);
?><!DOCTYPE html>
<html <?php language_attributes() ?>>
<head>
<meta charset="<?php bloginfo('charset') ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php if(!has_site_icon()): ?><link rel="icon" type="image/svg+xml" href="<?= $g ?>logo-sitec.svg"><?php endif ?>

<?php foreach(['phudu-la','phudu-vi'] as $x): ?><link rel="preload" as="font" type="font/woff2" href="<?= esc_url(STC_URL.'assets/chu/'.$x.'.woff2') ?>" crossorigin><?php endforeach ?>

<?php wp_head() ?>
</head>
<body <?php body_class('sitec-bai') ?>>
<?php wp_body_open() ?>
<?php require STC_THU_MUC.'inc/dau.php' ?>
<main id="noi-dung">
