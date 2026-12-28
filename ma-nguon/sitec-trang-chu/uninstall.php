<?php
defined('WP_UNINSTALL_PLUGIN') || exit;
foreach(['stc_noi_dung','stc_lich_su','stc_trang','stc_bai_mau','stc_mat_ban3','stc_ho_so','stc_ho_so_ban','stc_anh_wp','stc_anh_dai_dien'] as $o) delete_option($o);
