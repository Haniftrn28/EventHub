<?php
session_start();
require_once 'controllers/EventController.php';

$controller = new EventController();
$action = isset($_GET['action']) ? $_GET['action'] : 'login';
$controller->handleRequest($action);
?>
