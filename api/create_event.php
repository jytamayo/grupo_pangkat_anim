<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once '../Database.php';
include_once '../models/Event.php';

$database = new Database();
$db = $database->getConnection();

$event = new Event($db);

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->title) && !empty($data->event_date) && !empty($data->location)){

    $event->title = $data->title;
    $event->event_date = $data->event_date;
    $event->location = $data->location;

    if($event->create()){
        http_response_code(201); 
        echo json_encode(array("message" => "Event was created."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to create event."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Unable to create event. Data is incomplete."));
}
?>