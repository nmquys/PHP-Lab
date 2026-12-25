<?php
require __DIR__ . '/lib/bootstrap.php';
require_post();
verify_csrf();

logout_user();
session_start();
session_regenerate_id(true);
flash('success', 'Bạn đã đăng xuất.');
redirect_to('login.php');
