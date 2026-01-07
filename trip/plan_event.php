
<?php
include 'db.php';

$data = json_decode(file_get_contents('php://input'), true);
$eventType = $data['eventType'];
$eventLocation = $data['eventLocation'];

// Generate event plan
$venueSuggestions = generate_venue_suggestions($eventType, $eventLocation);
$vendorRecommendations = generate_vendor_recommendations($eventType, $eventLocation);
$activityIdeas = generate_activity_ideas($eventType, $eventLocation);

// Return event plan
$eventPlan = array(
  'venueSuggestions' => $venueSuggestions,
  'vendorRecommendations' => $vendorRecommendations,
  'activityIdeas' => $activityIdeas
);

echo json_encode($eventPlan);

function generate_venue_suggestions($eventType, $eventLocation) {
  global $conn;
  $query = "SELECT * FROM venues WHERE location = ? AND event_type = ?";
  $stmt = $conn->prepare($query);
  $stmt->bind_param("ss", $eventLocation, $eventType);
  $stmt->execute();
  $venues = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
  $venueSuggestions = array();
  foreach ($venues as $venue) {
    $venueSuggestions[] = $venue['name'];
  }
  return implode(', ', $venueSuggestions);
}

function generate_vendor_recommendations($eventType, $eventLocation) {
  global $conn;
  $query = "SELECT * FROM vendors WHERE vendor_location = ? AND vendor_type IN (SELECT vendor_type FROM vendors WHERE vendor_name IN (SELECT vendor_name FROM events WHERE event_type = ?))";
  $stmt = $conn->prepare($query);
  $stmt->bind_param("ss", $eventLocation, $eventType);
  $stmt->execute();
  $vendors = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
  $vendorRecommendations = array();
  foreach ($vendors as $vendor) {
    $vendorRecommendations[] = $vendor['vendor_name'];
  }
  return implode(', ', $vendorRecommendations);
}

function generate_activity_ideas($eventType, $eventLocation) {
  global $conn;
  $query = "SELECT * FROM activities WHERE activity_location = ? AND activity_type IN (SELECT activity_type FROM activities WHERE activity_name IN (SELECT activity_name FROM events WHERE event_type = ?))";
  $stmt = $conn->prepare($query);
  $stmt->bind_param("ss", $eventLocation, $eventType);
  $stmt->execute();
  $activities = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
  $activityIdeas = array();
  foreach ($activities as $activity) {
    $activityIdeas[] = $activity['activity_name'];
  }
  return implode(', ', $activityIdeas);
}
?>
