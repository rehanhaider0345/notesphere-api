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

$title   = (string)($data["title"] ?? "");
$content = (string)($data["content"] ?? "");
$color   = (string)($data["color"] ?? "");

$stmt = $conn->prepare("UPDATE Note SET title = ?, content = ?, color = ?, updated_at = NOW() WHERE note_id = ?");
$stmt->bind_param("sssi", $title, $content, $color, $note_id);

if (!$stmt->execute())
{
    echo json_encode(["status" => "error", "message" => "Note update failed"]);
    exit();
}

/* ================= TAGS (only when the client sends them) ================= */

if (isset($data["tags"]) && is_array($data["tags"]))
{
    $del = $conn->prepare("DELETE FROM Note_Tag WHERE note_id = ?");
    $del->bind_param("i", $note_id);
    $del->execute();

    $find   = $conn->prepare("SELECT tag_id FROM Tag WHERE tag_name = ?");
    $create = $conn->prepare("INSERT INTO Tag (tag_name) VALUES (?)");
    $link   = $conn->prepare("INSERT IGNORE INTO Note_Tag (note_id, tag_id) VALUES (?, ?)");

    foreach (array_unique($data["tags"]) as $tag_name)
    {
        $tag_name = trim((string)$tag_name);
        if ($tag_name === "") continue;

        $find->bind_param("s", $tag_name);
        $find->execute();
        $row = $find->get_result()->fetch_assoc();

        if ($row)
        {
            $tag_id = $row["tag_id"];
        }
        else
        {
            $create->bind_param("s", $tag_name);
            $create->execute();
            $tag_id = $conn->insert_id;
        }

        $link->bind_param("ii", $note_id, $tag_id);
        $link->execute();
    }
}

echo json_encode(["status" => "success"]);
?>
