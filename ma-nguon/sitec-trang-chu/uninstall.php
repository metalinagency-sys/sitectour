<?php
defined('WP_UNINSTALL_PLUGIN') || exit;
foreach(['stc_noi_dung','stc_lich_su','stc_trang'] as $o) delete_option($o);
