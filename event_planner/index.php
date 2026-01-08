<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>AI Event Planner</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
  <style>
    /* DECREASE GENERATED PLAN BOX HEIGHT */
    #planOutput {
      max-height: 300px;
      overflow-y: auto;
    }
  </style>
</head>

<body>
  <div class="background-overlay"></div>

  <nav class="topbar">
    <h2>🤖 Eventify</h2>

    <div class="right-controls">

      <!-- FEATURES LINK -->
      <a href="features.php" class="nav-link">
        <i class="fas fa-star"></i> Features
      </a>

      <!-- SIGN IN BUTTON -->
      <a href="login.php" class="nav-btn">
        <i class="fas fa-user"></i> Sign In
      </a>

      <!-- DARK LIGHT -->
      <span class="mode-text">Dark / Light</span>
      <label class="switch">
        <input type="checkbox" id="modeToggle">
        <span class="slider"></span>
      </label>

    </div>
  </nav>

  <section class="hero">
    <h1>Create Smart Event Plans</h1>
    <p>AI powered tool to generate complete event plan in seconds</p>
  </section>

  <main class="grid">
    <!-- LEFT PANEL -->
    <section class="glass-card">
      <h2><i class="fas fa-edit"></i> Fill Event Details</h2>

      <form id="eventForm">

        <div class="input-group">
          <label>Event Name</label>
          <input type="text" id="eventName" placeholder="Birthday Party">
        </div>

        <div class="input-group">
          <label>Event Type</label>
          <input type="text" id="eventType" placeholder="Wedding / Seminar / Farewell">
        </div>

        <div class="row">
          <div class="input-group">
            <label>Date</label>
            <input type="date" id="eventDate">
          </div>

          <div class="input-group">
            <label>Time</label>
            <input type="time" id="eventTime">
          </div>
        </div>

        <div class="input-group">
          <label>No. of Guests</label>
          <input type="number" id="guests" placeholder="150">
        </div>

        <div class="input-group">
          <label>Venue Name</label>
          <input type="text" id="venueName" placeholder="Grand Hall">
        </div>

        <div class="input-group">
          <label>Venue Location</label>
          <input type="text" id="venueLocation" placeholder="City / Hotel Name">
        </div>

        <div class="input-group">
          <label>Upload Venue Image</label>
          <input type="file" id="venueImage" accept="image/*">
        </div>

        <!-- BUDGET OPTIMIZATION -->
        <h3>💰 Budget Optimization</h3>

        <div class="input-group">
          <label>Total Budget (₹)</label>
          <input type="number" id="totalBudget" placeholder="100000">
        </div>

        <button type="button" class="primary-btn" onclick="optimizeBudget()">
          <i class="fas fa-chart-pie"></i> Optimize Budget
        </button>

        <div id="budgetResult" class="output-box"></div>

        <button type="button" id="generatePlan" class="primary-btn">
          <i class="fas fa-magic"></i> Generate AI Plan
        </button>

        <button type="reset" class="secondary-btn">
          <i class="fas fa-undo"></i> Reset
        </button>

      </form>
    </section>

    <!-- RIGHT PANEL -->
    <section class="glass-card output">
      <h2><i class="fas fa-lightbulb"></i> Generated Plan</h2>

      <!-- HOTEL DETAILS MODAL -->
      <div id="hotelModal" class="modal">
        <div class="modal-content">
          <span class="close" onclick="closeHotel()">&times;</span>
          <div id="hotelDetails"></div>
        </div>
      </div>

      <div id="planOutput" class="output-box">
        <p>Fill the form and click "Generate AI Plan"</p>
      </div>

      <div class="action-row">
        <button id="shareWhatsapp" class="wa-btn">
          <i class="fab fa-whatsapp"></i> Share on WhatsApp
        </button>

        <button id="downloadPdf" class="pdf-btn">
          <i class="fas fa-file-pdf"></i> Download Plan
        </button>
      </div>

    </section>

    <!-- AI HOTEL SUGGESTIONS -->
    <section class="glass-card" style="grid-column: 2;">
      <h2><i class="fas fa-hotel"></i> Suggestions </h2>

      <button class="primary-btn" onclick="generateHotels()">
        <i class="fas fa-magic"></i> Generate AI Hotels
      </button>

      <div id="hotelList" class="hotel-grid"></div>
    </section>
  </main>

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

</body>
</html>