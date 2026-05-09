<?php
require_once '../includes/Auth.php';
Auth::logout();
header('Location: ../index_hospital.php');
exit;
