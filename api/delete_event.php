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

if(!empty($data->id)) {
    $event->id = $data->id;

    if($event->delete()) {
        http_response_code(200);
        echo json_encode(array("message" => "Event was deleted."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to delete event."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Unable to delete event. ID is required."));
}
?>