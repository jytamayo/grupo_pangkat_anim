<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once '../Database.php';
include_once '../models/Participant.php';

$database = new Database();
$db = $database->getConnection();
$participant = new Participant($db);

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->full_name) && !empty($data->email)){
    $participant->full_name = $data->full_name;
    $participant->email = $data->email;

    if($participant->create()){
        http_response_code(201);
        echo json_encode(array("message" => "Participant was created."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to create participant."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Data is incomplete."));
}
?>