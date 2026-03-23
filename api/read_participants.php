<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../Database.php';
include_once '../models/Participant.php';

$database = new Database();
$db = $database->getConnection();
$participant = new Participant($db);

$stmt = $participant->read();
$num = $stmt->rowCount();

if($num > 0) {
    $participants_arr = array();
    $participants_arr["records"] = array();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        extract($row);

        $participant_item = array(
            "id" => $id,
            "full_name" => $full_name,
            "email" => $email,
            "created_at" => $created_at
        );

        array_push($participants_arr["records"], $participant_item);
    }

    http_response_code(200);
    echo json_encode($participants_arr);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "No participants found."));
}
?>