<?php
include 'db.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$eventType = $data['eventType'] ?? '';
$eventLocation = $data['eventLocation'] ?? '';

// Query database (events table)
$query = "SELECT venue_suggestions, vendor_recommendations, activity_ideas 
          FROM events 
          WHERE event_type = ? AND event_location = ? LIMIT 1";

$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $eventType, $eventLocation);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

// Return JSON (basic fallback if not found)
if ($row) {
    echo json_encode($row);
} else {
    echo json_encode([
        "venue_suggestions" => "No venue suggestions found",
        "vendor_recommendations" => "No vendor recommendations found",
        "activity_ideas" => "No activity ideas found"
    ]);
}
?>