<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, PUT"); 

include_once '../Database.php';
include_once '../models/Event.php';

$database = new Database();
$db = $database->getConnection();
$event = new Event($db);

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id)) {
    $event->id = $data->id;
    $event->title = $data->title;
    $event->event_date = $data->event_date;
    $event->location = $data->location;

    if($event->update()) {
        http_response_code(200);
        echo json_encode(array("message" => "Event was updated successfully via PUT."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to update event."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "ID is required for PUT updates."));
}
?>