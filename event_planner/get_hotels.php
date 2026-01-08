<?php
include "db.php";
header("Content-Type: application/json");
error_reporting(0);

$data = json_decode(file_get_contents("php://input"), true);
$eventLocation = $data["eventLocation"] ?? "";

if ($eventLocation == "") {
    echo json_encode(["error" => "Missing location field"]);
    exit;
}

$query = "SELECT hotel_id, hotel_name, rating, price_per_night, location, description FROM hotels WHERE location LIKE ? LIMIT 10";
$stmt = $conn->prepare($query);

if(!$stmt){
    echo json_encode(["error" => "Query prepare failed"]);
    exit;
}

$searchLocation = "%" . $eventLocation . "%";
$stmt->bind_param("s", $searchLocation);
$stmt->execute();
$result = $stmt->get_result();

$hotels = [];
while($row = $result->fetch_assoc()){
    $hotels[] = [
        "id" => $row["hotel_id"],
        "name" => $row["hotel_name"],
        "rating" => $row["rating"],
        "price" => $row["price_per_night"],
        "location" => $row["location"],
        "description" => $row["description"]
    ];
}

if (count($hotels) > 0) {
    echo json_encode(["hotels" => $hotels]);
} else {
    echo json_encode([
        "hotels" => [
            ["id" => 1, "name" => "Taj Hotel " . $eventLocation, "rating" => "5 Star", "price" => "15000", "location" => $eventLocation, "description" => "Luxury 5-star hotel"],
            ["id" => 2, "name" => "Grand Plaza " . $eventLocation, "rating" => "4 Star", "price" => "8000", "location" => $eventLocation, "description" => "4-star hotel"],
            ["id" => 3, "name" => "Resort " . $eventLocation, "rating" => "4 Star", "price" => "7000", "location" => $eventLocation, "description" => "Scenic resort"]
        ]
    ]);
}
?>
<script>
document.addEventListener("DOMContentLoaded", function() {
  // Elements
  const generateBtn = document.getElementById("generatePlan");
  const eventTypeInput = document.getElementById("eventType");
  const eventLocationInput = document.getElementById("venueLocation");
  const resultDiv = document.getElementById("planOutput");
  const modeToggle = document.getElementById("modeToggle");
  const waBtn = document.getElementById("shareWhatsapp");
  const downloadBtn = document.getElementById("downloadPdf");

  if (!generateBtn || !eventTypeInput || !eventLocationInput || !resultDiv || !modeToggle || !waBtn || !downloadBtn) {
    console.error("One or more elements not found");
    return;
  }

  // Generate Plan
  generateBtn.addEventListener("click", function() {
    const eventType = eventTypeInput.value.trim();
    const eventLocation = eventLocationInput.value.trim();
    if (!eventType || !eventLocation) {
      alert("Please fill both Event Type and Venue Location!");
      return;
    }
    resultDiv.innerHTML = "<p>Loading plan...</p>";
    fetch("plan_event.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify({ eventType, eventLocation })
    })
    .then(response => response.json())
    .then(data => {
      resultDiv.innerHTML = `
        <h3>📍 Venue Suggestions</h3>
        <p>${data.venue_suggestions}</p>
        <h3>🛍 Vendor Recommendations</h3>
        <p>${data.vendor_recommendations}</p>
        <h3>🎨 Activity Ideas</h3>
        <p>${data.activity_ideas}</p>
      `;
    })
    .catch(err => {
      console.error(err);
      resultDiv.innerHTML = "<p style='color:red'>Error loading plan</p>";
    });
  });

  // Dark Mode Toggle
  modeToggle.addEventListener("change", function() {
    document.body.classList.toggle("dark");
  });

  // WhatsApp Share
  waBtn.addEventListener("click", function() {
    const text = resultDiv.innerText;
    if (!text.trim()) {
      alert("Generate plan first!");
      return;
    }
    window.open(`https://wa.me/?text=${encodeURIComponent(text)}`);
  });

  // Download Plan
  downloadBtn.addEventListener("click", function() {
    const text = resultDiv.innerText;
    if (!text.trim()) {
      alert("Generate plan first!");
      return;
    }
    const blob = new Blob([text], { type: "text/plain" });
    const link = document.createElement("a");
    link.href = URL.createObjectURL(blob);
    link.download = "AI_Event_Plan.txt";
    link.click();
  });

  // NOTE: Removed auto-call so hotels generate only when button is clicked
  // generateHotels();
});

// Hotel functions
function generateHotels() {
  const hotels = [
    {
      name: "Grand Royal Hotel",
      rating: "⭐ 4.6",
      price: "₹4,500 / night",
      location: "Delhi",
      img: "https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=900&q=60"
    },
    {
      name: "The Urban Palace",
      rating: "⭐ 4.4",
      price: "₹3,200 / night",
      location: "Gurgaon",
      img: "https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=900&q=60"
    },
    {
      name: "Lake View Residency",
      rating: "⭐ 4.7",
      price: "₹5,100 / night",
      location: "Chandigarh",
      img: "https://images.unsplash.com/photo-1551887373-6a129a55f3f3?auto=format&fit=crop&w=900&q=60"
    }
  ];

  const list = document.getElementById("hotelList");
  if (!list) {
    console.error("hotelList element not found");
    return;
  }

  list.innerHTML = "";
  hotels.forEach((hotel, index) => {
    list.innerHTML += `
      <div class="hotel-card" onclick="openHotelByIndex(${index})">
        <img src="${hotel.img}">
        <div class="info">
          <h4>${hotel.name}</h4>
          <p>${hotel.rating}</p>
          <p>${hotel.price}</p>
        </div>
      </div>
    `;
  });

  // store globally for modal open
  window.__HOTELS__ = hotels;
}

function openHotelByIndex(index) {
  if (!window.__HOTELS__ || !window.__HOTELS__[index]) return;
  openHotel(window.__HOTELS__[index]);
}

function openHotel(hotel) {
  const hotelModal = document.getElementById("hotelModal");
  const hotelDetails = document.getElementById("hotelDetails");
  if (!hotelModal || !hotelDetails) {
    console.error("hotelModal or hotelDetails element not found");
    return;
  }
  hotelModal.style.display = "flex";
  hotelDetails.innerHTML = `
    <img src="${hotel.img}">
    <h3>${hotel.name}</h3>
    <p><b>Rating:</b> ${hotel.rating}</p>
    <p><b>Price:</b> ${hotel.price}</p>
    <iframe src="https://www.google.com/maps?q=${encodeURIComponent(hotel.location)}&output=embed">
    </iframe>
    <a target="_blank" href="https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(hotel.location)}">
      📍 View on Google Maps
    </a>
  `;
}

function closeHotel() {
  const hotelModal = document.getElementById("hotelModal");
  if (!hotelModal) {
    console.error("hotelModal element not found");
    return;
  }
  hotelModal.style.display = "none";
}

// Optimize Budget
function optimizeBudget() {
  const totalBudgetInput = document.getElementById("totalBudget");
  const budgetResult = document.getElementById("budgetResult");

  if (!totalBudgetInput || !budgetResult) {
    console.error("totalBudget or budgetResult element not found");
    return;
  }

  const total = parseFloat(totalBudgetInput.value);
  if (!total || total <= 0) {
    alert("Please enter a valid Total Budget!");
    return;
  }

  const venue = Math.round(total * 0.30);
  const catering = Math.round(total * 0.25);
  const decoration = Math.round(total * 0.15);
  const entertainment = Math.round(total * 0.12);
  const photography = Math.round(total * 0.10);
  const misc = total - (venue + catering + decoration + entertainment + photography);

  budgetResult.innerHTML = `
    <h3>✅ Optimized Budget Breakdown</h3>
    <p>🏛 Venue: ₹${venue}</p>
    <p>🍽 Catering: ₹${catering}</p>
    <p>✨ Decoration: ₹${decoration}</p>
    <p>🎵 Entertainment: ₹${entertainment}</p>
    <p>📸 Photography: ₹${photography}</p>
    <p>📦 Miscellaneous: ₹${misc}</p>
    <p><b>Total:</b> ₹${total}</p>
  `;
}
</script>
