<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table Booking System</title>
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

        .table-lot {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 10px;
            margin-top: 20px;
        }

        .table-spot {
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
<body style="background: url('img/daniel-herron-MaqV_aWdTO0-unsplash.jpg') no-repeat center center fixed; background-size: cover;">
    <div class="container">
        <h1>The Gallery Café Table Booking</h1>
        <form id="bookingForm">
            <label for="name">Customer Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="table">Table Number:</label>
            <input type="number" id="table" name="table" min="1" max="20" required>

            <label for="date">Reservation Date:</label>
    <input type="date" id="date" name="date" required>

            <button type="submit">Book Now</button>
            <button type="button" onclick="history.back();">Back</button>
        </form>
        <div id="confirmationMessage"></div>
        <div class="table-lot" id="tableLot">
            <!-- Table spots will be dynamically generated here -->
        </div>
    </div>

    <script>
       document.addEventListener('DOMContentLoaded', function() {
    function fetchTableSpots() {
        fetch('get_table_spots.php')
            .then(response => response.json())
            .then(spots => {
                const tableLot = document.getElementById('tableLot');
                tableLot.innerHTML = '';
                spots.forEach(spot => {
                    const spotElement = document.createElement('div');
                    spotElement.classList.add('table-spot');
                    spotElement.classList.add(spot.booked ? 'booked' : 'available');
                    spotElement.textContent = spot.booked ? `Table ${spot.id}\n${spot.name}` : 'Available';
                    spotElement.dataset.spotId = spot.id;
                    tableLot.appendChild(spotElement);
                });
            });
    }

    document.getElementById('bookingForm').addEventListener('submit', function(event) {
        event.preventDefault();

        const name = document.getElementById('name').value;
        const tableNumber = parseInt(document.getElementById('table').value, 10);
        const date = document.getElementById('date').value;  // Get the reservation date

        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'book_table.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onload = function() {
            const response = JSON.parse(xhr.responseText);
            document.getElementById('confirmationMessage').innerText = response.message;
            fetchTableSpots();
            document.getElementById('bookingForm').reset();
        };
        xhr.send(`name=${encodeURIComponent(name)}&table=${tableNumber}&date=${encodeURIComponent(date)}`);
    });

    // Initialize the table lot on page load
    fetchTableSpots();
});

    </script>
</body>
</html>
