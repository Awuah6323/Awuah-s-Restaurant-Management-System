<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place Order</title>
    <link rel="icon" type="image/x-icon" href="images/logo.jpg">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .container {
            flex: 1;
        }
        .footer {
            background-color: #f8f9fa;
            border-top: 1px solid #eaeaea;
        }
        .btn-back {
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <a class="navbar-brand" href="#">Place Order</a>
        <div class="navbar-nav">
            <a class="nav-link" href="logout.php">Logout</a>
        </div>
    </nav>

    <div class="container mt-5">
        <h2>Place Your Order</h2>
        <form id="order-form" action="process_order.php" method="post">
            <!-- Category Selection -->
            <div class="form-group">
                <label for="category">Category</label>
                <select id="category" name="category" class="form-control" required>
                    <option value="">Select a category</option>
                    <option value="breakfast">Breakfast</option>
                    <option value="lunch">Lunch</option>
                    <option value="dinner">Dinner</option>
                </select>
            </div>

            <!-- Meal Selection (dynamically populated based on category) -->
            <div class="form-group">
                <label for="meal">Meal</label>
                <select id="meal" name="meal" class="form-control" required>
                    <option value="">Select a meal</option>
                </select>
            </div>

            <!-- Input field for Price -->
            <div class="form-group">
                <label for="meal_price">Price ($)</label>
                <input type="number" id="meal_price" name="meal_price" class="form-control" step="0.01" placeholder="Meal price" readonly>
            </div>

            <!-- Input field for Description -->
            <div class="form-group">
                <label for="meal_description">Meal Description</label>
                <textarea id="meal_description" name="meal_description" class="form-control" rows="3" placeholder="Meal description" readonly></textarea>
            </div>

            <!-- Input field for Delivery Address -->
            <div class="form-group">
                <label for="delivery_address">Delivery Address</label>
                <input type="text" id="delivery_address" name="delivery_address" class="form-control" required>
            </div>

            <button type="submit" name="place_order" class="btn btn-primary">Place Order</button>
        </form>
        <a href="welcome.html" class="btn btn-secondary btn-back">Back to Welcome Page</a>
    </div>

    <footer class="footer mt-auto py-3">
        <div class="container text-center">
            <span class="text-muted"><strong>Restaurant Management &copy; <?php echo date("Y"); ?></strong></span>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        $(document).ready(function() {
            // When the category changes, fetch the meals for that category
            $('#category').change(function() {
                var category = $(this).val();
                if (category) {
                    $.ajax({
                        url: 'fetch_menu_items.php',
                        type: 'GET',
                        data: { category: category },
                        success: function(data) {
                            var items = JSON.parse(data);
                            var html = '<option value="">Select a meal</option>';
                            items.forEach(function(item) {
                                html += `<option value="${item.id}" data-price="${item.price}" data-description="${item.description}">${item.name}</option>`;
                            });
                            $('#meal').html(html);
                        }
                    });
                } else {
                    $('#meal').html('<option value="">Select a meal</option>');
                }
            });

            // When the meal is selected, populate price and description
            $('#meal').change(function() {
                var selectedOption = $(this).find('option:selected');
                var price = selectedOption.data('price');
                var description = selectedOption.data('description');

                $('#meal_price').val(price);
                $('#meal_description').val(description);
            });
        });
    </script>
</body>
</html>
