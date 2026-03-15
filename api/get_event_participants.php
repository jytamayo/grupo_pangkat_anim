<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../Database.php';
include_once '../models/Registration.php';

$database = new Database();
$db = $database->getConnection();
$registration = new Registration($db);

$event_id = isset($_GET['event_id']) ? $_GET['event_id'] : die();

$stmt = $registration->getParticipantsByEvent($event_id);
$num = $stmt->rowCount();

if($num > 0){
    $participants_arr = array();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        array_push($participants_arr, $row);
    }
    http_response_code(200);
    echo json_encode($participants_arr);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "No participants found for this event."));
}
?>
