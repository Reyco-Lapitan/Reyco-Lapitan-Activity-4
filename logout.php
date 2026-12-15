<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    unset($_SESSION['user']);
    session_regenerate_id(true);
    flash('Naka-logout ka na.', 'info');
}
header('Location: index.php');
