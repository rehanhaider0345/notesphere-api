<?php
require_once "db.php";
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);
$note_id = intval($data["note_id"] ?? 0);

if ($note_id <= 0)
{
    echo json_encode(["status" => "error", "message" => "Missing note_id"]);
    exit();
}

$stmt = $conn->prepare("DELETE FROM Note WHERE note_id = ?");
$stmt->bind_param("i", $note_id);

if ($stmt->execute())
{
    echo json_encode(["status" => "deleted_permanently"]);
}
else
{
    echo json_encode(["status" => "error", "message" => "Delete failed"]);
}
?>
