<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../Database.php';
include_once '../models/Registration.php';

$database = new Database();
$db = $database->getConnection();
$registration = new Registration($db);

$total = $registration->getTotalCount();

echo json_encode(array("total_registrations" => $total));
?>