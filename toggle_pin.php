<?php
require_once "db.php";
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$note_id = intval($data["note_id"] ?? 0);
$pinned  = !empty($data["pinned"]) ? 1 : 0;

if ($note_id <= 0)
{
    echo json_encode(["status" => "error", "message" => "Missing note_id"]);
    exit();
}

/* Pinning does not touch updated_at, so "last edited" sorting stays honest */
$stmt = $conn->prepare("UPDATE Note SET is_pinned = ?, updated_at = updated_at WHERE note_id = ?");
$stmt->bind_param("ii", $pinned, $note_id);

if ($stmt->execute())
{
    echo json_encode(["status" => "success", "pinned" => $pinned]);
}
else
{
    echo json_encode(["status" => "error", "message" => "Pin update failed"]);
}
?>
