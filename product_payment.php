<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
      * {
        margin: 0;
        border: 0;
        padding: 0;
        box-sizing: border-box;
      }
      body {
        font-family: "Segoe UI", "Ubuntu", "Roboto", "Open Sans", "Helvetica Neue", sans-serif;
      }
      .container {
    background-image: url('img/staf.jpg');
    background-size: cover; /* Scale the image to cover the container */
    background-position: center; /* Center the image */
    background-repeat: no-repeat; /* Prevent repeating the image */
    width: 100%;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

      .card-container {
        box-shadow: 2px 2px 7px 2px #737373;
        width: 650px;
        height: 422px;
        display: flex;
      }
      .left,
      .right {
        padding: 20px;
        flex: 1;
        height: 500px;
      }
      .left {
        background-color: #fff;
      }
      .right {
        background-color: #2e367b;
        color: #fff;
      }
      .left > h1 {
        text-align: center;
        color: #828282;
        font-weight: lighter;
      }
      .left > span {
        display: block;
        width: 80px;
        height: 2px;
        background-color: #d3d3d3;
        margin: 10px auto;
      }
      .order-items {
        height: 80px;
        border-bottom: 1px solid #d3d3d3;
        padding: 4px 0;
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        align-items: center;
      }
      .order-items img {
        width: 90px;
        height: 60px;
      }
      .order-items .item {
        display: flex;
        flex-direction: column;
        color: #81838a;
        width: 50%;
      }
      .item-price {
        font-size: 25px;
        color: #2e367b;
        font-weight: 400;
      }
      .total {
        display: flex;
        justify-content: space-between;
      }
      .total .price {
        font-size: 30px;
        font-weight: bold;
        color: #2e367b;
      }
      .total > h2 {
        font-size: 28px;
        font-weight: lighter;
        color: #828282;
      }
      .right > h1 {
        text-align: center;
        font-weight: lighter;
      }
      .right > span {
        display: block;
        width: 80px;
        height: 2px;
        background-color: #ffffffd9;
        margin: 10px auto;
      }
      .form-container {
        display: flex;
        justify-content: center;
        flex-direction: column;
        margin-top: 10px;
      }
      .form-container input {
        width: 100%;
        padding: 10px;
        background-color: #f3f3f3;
        outline: none;
        border-radius: 2px;
        margin: 9px 0;
      }
      .payment-section {
        margin-bottom: 20px;
      }
      .payment-section label {
        font-size: 18px;
        color: #2e367b;
        margin-bottom: 8px;
        display: block;
      }
      .payment-section select {
        width: 100%;
        padding: 12px;
        background-color: #f3f3f3;
        border: 1px solid #ccc;
        border-radius: 4px;
        outline: none;
        font-size: 16px;
      }
      .payment-section select:focus {
        border-color: #2e367b;
      }
      .input-items {
        margin-bottom: 15px;
      }
      .flex {
        display: flex;
      }
      .marginright {
        margin-right: 15px;
      }
      .submit {
        display: flex;
        justify-content: flex-end;
        margin-top: 10px;
      }
      .submit button {
        background-color: #f79e24;
        color: #fff;
        padding: 10px;
        width: 100px;
        border-radius: 2px;
        font-size: 16px;
        font-weight: lighter;
        cursor: pointer;
      }
      .submit button:hover {
        opacity: 0.8;
      }
    </style>
</head>
<body>
<div class="container">
    <form action="save _product_oder.php" method="post">
        <div class="card-container">
            <div class="left">
                <h1>Product</h1>
                <span></span>
                <div class="order-items">
                <?php
                include_once 'dbconn.php';

                if (isset($_GET['id'])) {
                    $productId = intval($_GET['id']);
                    $sql = "SELECT * FROM products WHERE id = $productId";
                    $result = mysqli_query($conn, $sql);

                    if (mysqli_num_rows($result) > 0) {
                        $row = mysqli_fetch_assoc($result);
                        $productName = htmlspecialchars($row['productName']);
                        $productPrice = htmlspecialchars($row['price']);
                        $productImage = htmlspecialchars($row['image']);

                        echo '<div class="product-img">';
                        if ($row['image']) {
                            $imagePath = 'uploads/' . $productImage;
                            echo '<img class="img-fluid w-100" src="' . $imagePath . '" alt="Product Image">';
                        } else {
                            echo '<p>No image available</p>';
                        }
                        echo '</div>';
                        echo '<input type="hidden" name="product_id" value="' . $productId . '">';
                        echo '<input type="hidden" name="product_name" value="' . $productName . '">';
                        echo '<input type="hidden" name="product_price" value="' . $productPrice . '">';
                        echo '<input type="hidden" name="product_image" value="' . $productImage . '">';
                    } else {
                        echo 'Product not found.';
                    }
                } else {
                    echo 'No product ID provided.';
                }
                ?>
                    <div class="item">
                        <span><?php echo $productName; ?></span>
                        <span></span>
                    </div>
                </div>
                <div class="total">
                    <h2>Total</h2>
                    <span class="price">LKR. <?php echo $productPrice; ?></span>
                </div>
                <div class="form-container">
                    <div class="input-items">
                        <label for="UserName">User Name</label>
                        <input type="text" name="UserName" id="UserName" required>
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
                        <label for="cardNumber">Card Number</label>
                        <input type="text" name="cardNumber" id="cardNumber" required />
                    </div>
                    <div class="input-items flex">
                        <div>
                            <label for="expirationDate">Expiration Date</label>
                            <div class="flex marginright">
                                <span class="marginright">
                                    <input type="text" name="expirationMonth" id="expirationMonth" placeholder="MM" required />
                                </span>
                                <input type="text" name="expirationYear" id="expirationYear" placeholder="YYYY" required />
                            </div>
                        </div>
                        <div>
                            <label for="cvv">CVV</label>
                            <input type="text" name="cvv" id="cvv" required />
                        </div>
                    </div>
                    <div class="submit">
                        <button type="submit">Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
</body>
</html>