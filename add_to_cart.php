<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
}

.container {
    width: 80%;
    margin: auto;
    overflow: hidden;
}

.product-details {
    background: #fff;
    padding: 20px;
    margin: 20px 0;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

.product-details h2 {
    font-size: 24px;
    color: #333;
}

.product-details p {
    font-size: 18px;
    color: #555;
}

#add-to-cart-btn {
    background-color: #007bff;
    color: #fff;
    border: none;
    padding: 10px 20px;
    font-size: 16px;
    border-radius: 5px;
    cursor: pointer;
}

#add-to-cart-btn:hover {
    background-color: #0056b3;
}

    </style>
</head>
<body>
    <div class="container">
        <div class="product-details">
            <h2 id="product-name">Product Name</h2>
            <p id="product-price">Price: LKR 0.00</p>
            <p id="product-details">Details:</p>
            <button id="add-to-cart-btn">Add to Cart</button>
        </div>
    </div>
    <script src="script.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
    // Example product data - replace with dynamic data if needed
    const product = {
        id: 1,
        name: 'Sample Product',
        price: 100.00,
        details: 'This is a detailed description of the sample product.'
    };

    // Set product details on the page
    document.getElementById('product-name').textContent = product.name;
    document.getElementById('product-price').textContent = `Price: LKR ${product.price.toFixed(2)}`;
    document.getElementById('product-details').textContent = `Details: ${product.details}`;

    // Handle Add to Cart button click
    document.getElementById('add-to-cart-btn').addEventListener('click', () => {
        // Simulate adding to cart
        addToCart(product.id);
    });
});

function addToCart(productId) {
    // Simulate adding to cart (this could be an API call or local storage update)
    console.log(`Product ID ${productId} added to cart`);
    
    // For demo purposes, you could show an alert or update a cart UI
    alert('Product added to cart!');
}

    </script>
</body>
</html>
