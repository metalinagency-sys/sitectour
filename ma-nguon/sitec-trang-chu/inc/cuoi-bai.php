<?php /** Lời mời test và chân trang của các trang bài viết. */ defined('ABSPATH') || exit; ?>
<?php if($con!=='tuyen-dung'): ?><section class="moi"><div class="in"><div><h2><?= $f->tieu_de($con!==''?'Chưa biết vô lớp nào? *Nói thử trước nha*':$d['bai_viet']['goi_tieu_de']) ?></h2><p><?= esc_html($d['bai_viet']['goi_mo_ta']) ?></p><div class="row"><a class="btn" href="<?= $h ?>#dang-ky"><?= esc_html($d['nut']['test_menu']) ?></a><a class="btn b2" href="<?= esc_url($d['chung']['zalo_link']) ?>" target="_blank" rel="noopener"><?= esc_html($d['nut']['nhan_zalo']) ?></a></div></div><img src="<?= $g ?>bike2-480.webp" alt="" width="480" height="519" loading="lazy"></div></section><?php endif ?>
</main>
<?php require STC_THU_MUC.'inc/chan.php' ?>
<script>{const m=document.getElementById('mm');document.getElementById('mb').onclick=()=>m.showModal();m.addEventListener('click',e=>{if(e.target===m||e.target.closest('a,button'))m.close()})}</script>
<?php wp_footer() ?>
</body>
</html>
