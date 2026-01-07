
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Event Planner</title>
  <style>
    body {
      font-family: Arial, sans-serif;
    }
    .container {
      max-width: 800px;
      margin: 40px auto;
      padding: 20px;
      background-color: #f9f9f9;
      border: 1px solid #ddd;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
    .form-group {
      margin-bottom: 20px;
    }
    label {
      display: block;
      margin-bottom: 10px;
    }
    select, input[type="text"] {
      width: 100%;
      height: 40px;
      padding: 10px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
    }
    button {
      width: 100%;
      height: 40px;
      background-color: #4CAF50;
      color: #fff;
      padding: 10px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    button:hover {
      background-color: #3e8e41;
    }
    .result {
      margin-top: 20px;
      padding: 20px;
      background-color: #f9f9f9;
      border: 1px solid #ddd;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Event Planner</h1>
    <form id="event-form">
      <div class="form-group">
        <label for="event-type">Event Type:</label>
        <select id="event-type" name="event-type">
          <option value="wedding">Wedding</option>
          <option value="conference">Conference</option>
          <option value="party">Party</option>
        </select>
      </div>
      <div class="form-group">
        <label for="event-location">Event Location:</label>
        <input type="text" id="event-location" name="event-location">
      </div>
      <button id="plan-event">Plan Event</button>
    </form>
    <div class="result" id="result">
      <h2>Event Plan:</h2>
      <p id="venue-suggestions"></p>
      <p id="vendor-recommendations"></p>
      <p id="activity-ideas"></p>
    </div>
  </div>

  <script>
    document.getElementById('plan-event').addEventListener('click', function(event) {
      event.preventDefault();
      const eventType = document.getElementById('event-type').value;
      const eventLocation = document.getElementById('event-location').value;

      fetch('plan_event.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({
          eventType: eventType,
          eventLocation: eventLocation
        })
      })
      .then(response => response.json())
      .then(data => {
        document.getElementById('venue-suggestions').innerText = 'Venue Suggestions: ' + data.venueSuggestions;
        document.getElementById('vendor-recommendations').innerText = 'Vendor Recommendations: ' + data.vendorRecommendations;
        document.getElementById('activity-ideas').innerText = 'Activity Ideas: ' + data.activityIdeas;
      })
      .catch(error => console.error(error));
    });
  </script>
</body>
</html>
