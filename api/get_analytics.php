<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../Database.php';
include_once '../models/Registration.php';

$database = new Database();
$db = $database->getConnection();
$registration = new Registration($db);

$stmt = $registration->getMostPopularEvent();
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if($row){
    http_response_code(200);
    echo json_encode(array(
        "summary" => "Most Popular Event Analytics",
        "data" => $row
    ));
} else {
    http_response_code(404);
    echo json_encode(array("message" => "No data found."));
}
?>