<?php
session_start();
include_once 'dbconn.php';

// Check if the user is logged in
if (!isset($_SESSION['uname'])) {
    echo 'Not logged in';
    exit();
}

$uname = $_SESSION['uname'];

// Prepare the statement to get cart details
$query = "SELECT * FROM cart WHERE username = ?";
$stmt = $conn->prepare($query);

if (!$stmt) {
    echo 'Database prepare error';
    exit();
}

$stmt->bind_param('s', $uname);
if (!$stmt->execute()) {
    echo 'Database execute error';
    exit();
}

$result = $stmt->get_result();
$cartItems = [];
while ($row = $result->fetch_assoc()) {
    $cartItems[] = $row;
}

if (empty($cartItems)) {
    echo 'Your cart is empty.';
    exit();
}

$totalAmount = 0;
foreach ($cartItems as $item) {
    $totalAmount += $item['price'] * $item['quantity'];
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    background-image: url('img/staf.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    margin: 0;
    padding: 0;
}
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .card-container {
            display: flex;
            justify-content: space-between;
            gap: 20px;
        }
        .left, .right {
            flex: 1;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .left {
            background-color: #f9f9f9;
        }
        .right {
            background-color: #2e367b;
            color: #fff;
        }
        .left h1, .right h1 {
            font-size: 24px;
            margin-bottom: 10px;
        }
        .left span, .right span {
            display: block;
            width: 100%;
            height: 2px;
            background-color: #ccc;
            margin: 10px 0;
        }
        .order-items {
            border-bottom: 1px solid #ccc;
            padding: 10px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .item {
            color: #333;
        }
        .item-price {
            font-size: 20px;
            color: #2e367b;
            font-weight: bold;
        }
        .total {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        .total h2 {
            font-size: 20px;
            color: #666;
        }
        .total .price {
            font-size: 24px;
            font-weight: bold;
            color: #2e367b;
        }
        .form-container {
            margin-top: 20px;
        }
        .input-items {
            margin-bottom: 15px;
        }
        .input-items label {
            display: block;
            margin-bottom: 5px;
            color: #333;
        }
        .input-items label1 {
            display: block;
            margin-bottom: 5px;
            color: #FFFFFF;
        }
        .input-items input, .payment-section select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            outline: none;
        }
        .payment-section select {
            background-color: #fff;
        }
        .submit button {
            background-color: #f79e24;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .submit button:hover {
            background-color: #e68a1f;
        }
        .marginright {
            margin-right: 10px;
        }
        .flex {
            display: flex;
            align-items: center;
        }
        .flex input {
            margin-right: 10px;
        }
    </style>
</head>
<body>
<div class="container">
    <form action="process_payment.php" method="post">
        <div class="card-container">
            <div class="left">
                <h1>Cart Items</h1>
                <span></span>
                <?php foreach ($cartItems as $item): ?>
                    <div class="order-items">
                        <div class="item">
                            Product Name: <?php echo htmlspecialchars($item['productName']); ?> <br>
                            Quantity: <?php echo htmlspecialchars($item['quantity']); ?> <br>
                            LKR. <?php echo htmlspecialchars($item['price']); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div class="total">
                    <h2>Total</h2>
                    <div class="price">LKR. <?php echo number_format($totalAmount, 2, '.', ''); ?></div>
                    <input type="hidden" name="totalAmount" id="totalAmount" value="<?php echo number_format($totalAmount, 2, '.', ''); ?>">
                </div>
                <div class="form-container">
                    <div class="input-items">
                        <label for="UserName">User Name</label>
                        <input type="text" name="UserName" id="UserName" value="<?php echo htmlspecialchars($uname); ?>" required readonly>
                    </div>
                    <div class="input-items">
                        <label for="email">Email Address</label>
                        <input type="email" name="email" id="email" required>
                    </div>
                    <div class="input-items">
                        <label for="address">Address</label>
                        <input type="text" name="address" id="address" required>
                    </div>
                </div>
            </div>
            <div class="right">
                <h1>Payment</h1>
                <span></span>
                <div class="form-container">
                    <div class="payment-section">
                        <label for="payment">Payment Method</label>
                        <select name="payment" id="payment" required>
                            <option value="credit">Credit Card</option>
                            <option value="debit">Debit Card</option>
                        </select>
                    </div>
                    <div class="input-items">
                        <label1 for="cardNumber">Card Number</label1>
                        <input type="text" name="cardNumber" id="cardNumber" required>
                    </div>
                    <div class="input-items flex">
                        <div>
                            <label1 for="expirationDate">Expiration Date</label1>
                            <div class="flex">
                                <input type="text" name="expirationMonth" id="expirationMonth" placeholder="MM" required class="marginright">
                                <input type="text" name="expirationYear" id="expirationYear" placeholder="YYYY" required>
                            </div>
                        </div>
                        <div>
                            <label1 for="cvv">CVV</label1>
                            <input type="text" name="cvv" id="cvv" required>
                        </div>
                    </div>
                    <div class="submit">
                        <button type="submit">Submit Payment</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
</body>
</html>