<?php
require_once 'includes/book-utilities.inc.php';

$customers = readCustomers('data/customers.txt');

$selected_customer_id = isset($_GET['customer_id']) ? $_GET['customer_id'] : null;
$selected_customer = null;
$orders = array();

if ($selected_customer_id) {
    foreach ($customers as $customer) {
        if ($customer['customer_id'] === $selected_customer_id) {
            $selected_customer = $customer;
            break;
        }
    }
    
    if ($selected_customer) {
        $orders = readOrders($selected_customer_id, 'data/orders.txt');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>dc229841 jiaozinan</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/demo-styles.css">
    <script src="js/jquery.js"></script>
    <script src="js/jquery.sparkline.js"></script>
    <script>
    $(function() {
        $('.inlinesparkline').sparkline('html', {
            type: 'bar',
            barColor: '#4CAF50',
            height: '30px',
            width: '100px'
        });
    });
    </script>
</head>
<body>
    <?php include 'includes/header.inc.php'; ?>
    <?php include 'includes/left-nav.inc.php'; ?>

    <div class="container">
        <h1>Customer Relationship Management</h1>
        
        <div class="panel">
            <div class="panel-heading">Customer List</div>
            <div class="panel-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>University</th>
                            <th>City</th>
                            <th>Sales Trend</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($customers as $customer): ?>
                        <tr>
                            <td>
                                <a href="?customer_id=<?php echo htmlspecialchars($customer['customer_id']); ?>">
                                    <?php echo htmlspecialchars($customer['first_name'] . ' ' . $customer['last_name']); ?>
                                </a>
                            </td>
                            <td><?php echo htmlspecialchars($customer['email']); ?></td>
                            <td><?php echo htmlspecialchars($customer['university']); ?></td>
                            <td><?php echo htmlspecialchars($customer['city']); ?></td>
                            <td>
                                <span class="inlinesparkline"><?php echo htmlspecialchars($customer['sales']); ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if ($selected_customer): ?>
        <div class="panel" id="customer-details">
            <div class="panel-heading">Customer Details: <?php echo htmlspecialchars($selected_customer['first_name'] . ' ' . $selected_customer['last_name']); ?></div>
            <div class="panel-body">
                <p><strong>Customer ID:</strong> <?php echo htmlspecialchars($selected_customer['customer_id']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($selected_customer['email']); ?></p>
                <p><strong>University:</strong> <?php echo htmlspecialchars($selected_customer['university']); ?></p>
                <p><strong>Address:</strong> <?php echo htmlspecialchars($selected_customer['address']); ?></p>
                <p><strong>City:</strong> <?php echo htmlspecialchars($selected_customer['city']); ?></p>
                <p><strong>State:</strong> <?php echo htmlspecialchars($selected_customer['state']); ?></p>
                <p><strong>Country:</strong> <?php echo htmlspecialchars($selected_customer['country']); ?></p>
                <p><strong>Zip/Postal:</strong> <?php echo htmlspecialchars($selected_customer['zip']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($selected_customer['phone']); ?></p>
            </div>
        </div>

        <div class="panel">
            <div class="panel-heading">Orders for <?php echo htmlspecialchars($selected_customer['first_name'] . ' ' . $selected_customer['last_name']); ?></div>
            <div class="panel-body">
                <?php if (count($orders) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Book ISBN</th>
                            <th>Book Title</th>
                            <th>Category</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                            <td><?php echo htmlspecialchars($order['book_isbn']); ?></td>
                            <td><?php echo htmlspecialchars($order['book_title']); ?></td>
                            <td><?php echo htmlspecialchars($order['book_category']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p class="text-muted">No orders found for this customer.</p>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <footer>
        CISC3003 Web Programming: dc229841 jiaozinan 2026
    </footer>
</body>
</html>