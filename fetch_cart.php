<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart Details</title>
    <style>
        table {
            width: 100%;
            margin-top: 20px;
        }
        th, td {
            text-align: center;
        }
        .total-price {
            font-weight: bold;
        }
        #buyAllBtn {
            display: inline-block;
            padding: 10px 20px;
            font-size: 16px;
            color: #fff;
            background: linear-gradient(90deg, #4caf50, #388e3c);
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
            margin-top: 20px;
            text-transform: uppercase;
        }
        #buyAllBtn:hover {
            background: linear-gradient(90deg, #388e3c, #4caf50);
            transform: scale(1.05);
        }
        #buyAllBtn:focus {
            outline: none;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="mt-4">Cart Details</h1>
        <table class="table table-bordered" id="cartTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- Data will be inserted here by JavaScript -->
            </tbody>
        </table>
        
        <button id="buyAllBtn" class="btn btn-primary">Buy All</button>
    </div>

    <script>
      document.addEventListener('DOMContentLoaded', function() {
        // Fetch cart items
        fetch('fetch_cart_item.php')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                const tableBody = document.querySelector('#cartTable tbody');
                tableBody.innerHTML = '';

                if (data.length === 0) {
                    tableBody.innerHTML = '<tr><td colspan="6">No items in cart</td></tr>';
                } else {
                    data.forEach(item => {
                        const totalPrice = (item.price * item.quantity).toFixed(2);
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${item.id}</td>
                            <td>${item.productName}</td>
                            <td>${parseFloat(item.price).toFixed(2)}</td>
                            <td>
                                <input type="number" class="form-control quantity-input" data-id="${item.id}" value="${item.quantity}" min="1">
                            </td>
                            <td class="total-price" data-id="${item.id}">${totalPrice}</td>
                            <td>
                                <button class="btn btn-danger remove-button" data-id="${item.id}">Remove</button>
                            </td>
                        `;
                        tableBody.appendChild(row);
                    });

                    // Event listener for remove buttons
                    document.querySelectorAll('.remove-button').forEach(button => {
                        button.addEventListener('click', function() {
                            const id = this.getAttribute('data-id');

                            // Call remove_cart_item.php to handle the removal
                            fetch('remove_cart_item.php', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/x-www-form-urlencoded',
                                },
                                body: `id=${id}`
                            })
                                .then(response => {
                                    if (!response.ok) {
                                        throw new Error('Network response was not ok');
                                    }
                                    return response.text();
                                })
                                .then(result => {
                                    console.log(result);
                                    // Remove the row from the table
                                    this.closest('tr').remove();
                                })
                                .catch(error => console.error('Error removing item:', error));
                        });
                    });

                    // Update total price dynamically
                    document.querySelectorAll('.quantity-input').forEach(input => {
                        input.addEventListener('input', function() {
                            const row = this.closest('tr'); // Get the closest row
                            const price = parseFloat(row.querySelector('td:nth-child(3)').innerText); // Get price from the same row
                            const quantity = this.value;
                            const totalPrice = (price * quantity).toFixed(2);
                            row.querySelector('.total-price').innerText = totalPrice;
                        });
                    });
                }
            })
            .catch(error => console.error('Error fetching data:', error));

        // Event listener for Buy All button
        document.getElementById('buyAllBtn').addEventListener('click', function() {
            const items = [];
            document.querySelectorAll('#cartTable tbody tr').forEach(row => {
                const id = row.querySelector('td:nth-child(1)').innerText;
                const quantity = row.querySelector('.quantity-input').value;
                if (quantity > 0) {
                    items.push({ id, quantity });
                }
            });

            if (items.length > 0) {
                // Update quantities and then redirect to payment
                fetch('update_cart_quantity.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: items.map(item => `id[]=${item.id}&quantity[]=${item.quantity}`).join('&')
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.text();
                })
                .then(result => {
                    console.log(result); // Optionally log result from the server
                    alert('Cart updated successfully.');

                    // Redirect to payment page with updated items
                    const itemsForPayment = items.map(item => `id[]=${item.id}&quantity[]=${item.quantity}`).join('&');
                    window.location.href = `payment.php?${itemsForPayment}`;
                })
                .catch(error => console.error('Error updating cart:', error));
            } else {
                alert('No items to buy.');
            }
        });
    });
    </script>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
