<?php

require_once __DIR__ . '/../config/app.php';

session_unset();
session_destroy();
session_start();

set_flash('success', 'You have been logged out successfully.');
redirect('login.php');
