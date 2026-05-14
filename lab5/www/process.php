<?php
require 'db.php';
require 'Registration.php';
$reg = new Registration($pdo);
$name = htmlspecialchars($_POST['name']);
$age = intval($_POST['age']);
$course = htmlspecialchars($_POST['course']);
$cert = isset($_POST['certificate']) ? 1 : 0;
$payment = $_POST['payment'] ?? 'card';
$reg->add($name, $age, $course, $cert, $payment);
header("Location: index.php");
exit();