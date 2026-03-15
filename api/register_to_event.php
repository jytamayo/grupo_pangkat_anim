<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once '../Database.php';
include_once '../models/Registration.php';

$database = new Database();
$db = $database->getConnection();
$registration = new Registration($db);

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->event_id) && !empty($data->participant_id)){
    
    $registration->event_id = $data->event_id;
    $registration->participant_id = $data->participant_id;

    if($registration->create()){
        http_response_code(201);
        echo json_encode(array("message" => "Participant successfully registered for the event."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to complete registration."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Incomplete data. Both event_id and participant_id are required."));
}
?>
