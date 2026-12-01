<?php require 'includes/bootstrap.php'; $_SESSION = []; session_destroy(); session_start(); flash('Anda sudah logout.'); redirect('index.php');
