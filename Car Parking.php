<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visual Car Parking System</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
    background-color: rgba(255, 255, 255, 0.8); /* Semi-transparent white */
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    padding: 20px;
    max-width: 800px;
    width: 100%;
}

        h1 {
            text-align: center;
            color: #333;
        }

        form {
            display: flex;
            flex-direction: column;
            margin-bottom: 20px;
        }

        label {
            margin-top: 10px;
            color: #666;
        }

        input {
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
        }

        button:hover {
            background-color: #45a049;
        }

        #confirmationMessage {
            text-align: center;
            margin-top: 20px;
            color: green;
        }

        .parking-lot {
            display: grid;
            grid-template-columns: repeat(10, 1fr);
            gap: 10px;
            margin-top: 20px;
        }

        .parking-spot {
            width: 100%;
            height: 50px;
            border-radius: 5px;
            background-color: #e9e9e9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #333;
            text-align: center;
        }

        .available {
            background-color: #d4edda;
        }

        .booked {
            background-color: #f8d7da;
            cursor: not-allowed;
        }
    </style>
</head>
<body style="background: url('img/luismi-sanchez-x562OjO6p3s-unsplash.jpg') no-repeat center center fixed; background-size: cover;">
    <div class="container">
        <h1>The Gallery Café Car Parking</h1>
        <form id="bookingForm">
            <label for="license">License Plate:</label>
            <input type="text" id="license" name="license" required>

            <label for="spot">Parking Spot:</label>
            <input type="number" id="spot" name="spot" min="1" max="20" required>

            <label for="date">Reservation Date:</label>
    <input type="date" id="date" name="date" required>

            <button type="submit">Book Now</button>
            <button type="button" onclick="history.back();">Back</button>
        </form>
        <div id="confirmationMessage"></div>
        <div class="parking-lot" id="parkingLot">
            <!-- Parking spots will be dynamically generated here -->
        </div>
    </div>

    <script>
       document.addEventListener('DOMContentLoaded', function() {
    // Function to fetch and display the parking spots
    function fetchParkingSpots() {
        fetch('get_parking_spots.php')
            .then(response => response.json())
            .then(spots => {
                const parkingLot = document.getElementById('parkingLot');
                parkingLot.innerHTML = '';
                spots.forEach(spot => {
                    const spotElement = document.createElement('div');
                    spotElement.classList.add('parking-spot');
                    spotElement.classList.add(spot.booked ? 'booked' : 'available');
                    spotElement.textContent = spot.booked ? `Spot ${spot.id}\n${spot.license}` : 'Available';
                    spotElement.dataset.spotId = spot.id;
                    parkingLot.appendChild(spotElement);
                });
            });
    }

    // Event listener for form submission to book a parking spot
    document.getElementById('bookingForm').addEventListener('submit', function(event) {
        event.preventDefault();

        const license = document.getElementById('license').value;
        const spotNumber = parseInt(document.getElementById('spot').value, 10);
        const reservationDate = document.getElementById('date').value;

        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'book_parking.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onload = function() {
            const response = JSON.parse(xhr.responseText);
            document.getElementById('confirmationMessage').innerText = response.message;
            fetchParkingSpots();
            document.getElementById('bookingForm').reset();
        };
        xhr.send(`license=${encodeURIComponent(license)}&spot=${spotNumber}&date=${reservationDate}`);
    });

    // Initialize the parking lot on page load
    fetchParkingSpots();
});

    </script>
</body>
</html>
