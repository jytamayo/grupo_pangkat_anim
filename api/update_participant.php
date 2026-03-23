<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, PUT");

include_once '../Database.php';
include_once '../models/Participant.php';

$database = new Database();
$db = $database->getConnection();
$participant = new Participant($db);

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id)) {
    $participant->id = $data->id;
    $participant->full_name = $data->full_name;
    $participant->email = $data->email;

    if($participant->update()) {
        echo json_encode(array("message" => "Participant updated."));
    } else {
        echo json_encode(array("message" => "Unable to update participant."));
    }
}
?>