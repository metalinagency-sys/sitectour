<?php
defined('WP_UNINSTALL_PLUGIN') || exit;
foreach(['stc_noi_dung','stc_lich_su','stc_trang','stc_bai_mau'] as $o) delete_option($o);
