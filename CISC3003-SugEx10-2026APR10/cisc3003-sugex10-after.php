<?php
include 'includes/book-utilities.inc.php';

// 读取所有客户
$customers = readCustomers('data/customers.txt');

// 检查是否有客户ID参数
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
    <!-- ✅ 第一处修改：你的学号和姓名 -->
    <title>dc229841 jiaozinan</title>
    
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='http://fonts.googleapis.com/css?family=Roboto' rel='stylesheet' type='text/css'>

    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="https://code.getmdl.io/1.1.3/material.blue_grey-orange.min.css">
    <link rel="stylesheet" href="css/styles.css">
    
    <!-- 使用CDN，不需要本地js文件 -->
    <script src="https://code.jquery.com/jquery-1.7.2.min.js"></script>
    <script src="https://code.getmdl.io/1.1.3/material.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-sparklines/2.1.2/jquery.sparkline.min.js"></script>
    
    <script>
    $(function() {
        // 初始化sparkline图表
        $('.inlinesparkline').sparkline('html', {
            type: 'bar',
            barColor: '#FF9800',
            height: '20px',
            width: '60px'
        });
    });
    </script>
</head>

<body>
    
<div class="mdl-layout mdl-js-layout mdl-layout--fixed-drawer mdl-layout--fixed-header">
            
    <?php include 'includes/header.inc.php'; ?>
    <?php include 'includes/left-nav.inc.php'; ?>
    
    <main class="mdl-layout__content mdl-color--grey-50">
        <section class="page-content">

            <div class="mdl-grid">

              <!-- 客户列表表格 -->
              <div class="mdl-cell mdl-cell--7-col card-lesson mdl-card mdl-shadow--2dp">
                <div class="mdl-card__title mdl-color--orange">
                  <h2 class="mdl-card__title-text">Customers</h2>
                </div>
                <div class="mdl-card__supporting-text">
                    <table class="mdl-data-table mdl-shadow--2dp">
                      <thead>
                        <tr>
                          <th class="mdl-data-table__cell--non-numeric">Name</th>
                          <th class="mdl-data-table__cell--non-numeric">University</th>
                          <th class="mdl-data-table__cell--non-numeric">City</th>
                          <th>Sales</th>
                        </tr>
                      </thead>
                      <tbody>
                        <!-- PHP循环显示所有客户 -->
                        <?php foreach ($customers as $customer): ?>
                        <tr>
                          <td class="mdl-data-table__cell--non-numeric">
                            <!-- 客户名是链接，点击后显示详情 -->
                            <a href="?customer_id=<?php echo htmlspecialchars($customer['customer_id']); ?>">
                              <?php echo htmlspecialchars($customer['first_name'] . ' ' . $customer['last_name']); ?>
                            </a>
                          </td>
                          <td class="mdl-data-table__cell--non-numeric">
                            <?php echo htmlspecialchars($customer['university']); ?>
                          </td>
                          <td class="mdl-data-table__cell--non-numeric">
                            <?php echo htmlspecialchars($customer['city']); ?>
                          </td>
                          <td>
                            <!-- sparkline图表，sales是逗号分隔的数字 -->
                            <span class="inlinesparkline">
                              <?php echo htmlspecialchars($customer['sales']); ?>
                            </span>
                          </td>
                        </tr>
                        <?php endforeach; ?>
                      </tbody>
                    </table>
                </div>
              </div>  <!-- / 客户列表 -->
              
              
            <div class="mdl-grid mdl-cell--5-col">
    
                  <!-- 客户详情面板 -->
                  <div class="mdl-cell mdl-cell--12-col card-lesson mdl-card mdl-shadow--2dp">
                    <div class="mdl-card__title mdl-color--deep-purple mdl-color-text--white">
                      <h2 class="mdl-card__title-text">Customer Details</h2>
                    </div>
                    <div class="mdl-card__supporting-text">
                        <?php if ($selected_customer): ?>
                          <!-- 显示选中客户的详细信息 -->
                          <h4><?php echo htmlspecialchars($selected_customer['first_name'] . ' ' . $selected_customer['last_name']); ?></h4>
                          <p><strong>Customer ID:</strong> <?php echo htmlspecialchars($selected_customer['customer_id']); ?></p>
                          <p><strong>Email:</strong> <?php echo htmlspecialchars($selected_customer['email']); ?></p>
                          <p><strong>University:</strong> <?php echo htmlspecialchars($selected_customer['university']); ?></p>
                          <p><strong>Address:</strong> <?php echo htmlspecialchars($selected_customer['address']); ?></p>
                          <p><strong>City:</strong> <?php echo htmlspecialchars($selected_customer['city']); ?></p>
                          <p><strong>State:</strong> <?php echo htmlspecialchars($selected_customer['state']); ?></p>
                          <p><strong>Country:</strong> <?php echo htmlspecialchars($selected_customer['country']); ?></p>
                          <p><strong>Zip/Postal:</strong> <?php echo htmlspecialchars($selected_customer['zip']); ?></p>
                          <p><strong>Phone:</strong> <?php echo htmlspecialchars($selected_customer['phone']); ?></p>
                        <?php else: ?>
                          <!-- 没有选择客户时显示提示 -->
                          <h4>Select a customer to view details</h4>
                        <?php endif; ?>
                    </div>    
                  </div>  <!-- / 客户详情 -->   

                  <!-- 订单详情面板 -->
                  <div class="mdl-cell mdl-cell--12-col card-lesson mdl-card mdl-shadow--2dp">
                    <div class="mdl-card__title mdl-color--deep-purple mdl-color-text--white">
                      <h2 class="mdl-card__title-text">Order Details</h2>
                    </div>
                    <div class="mdl-card__supporting-text">       
                      <?php if ($selected_customer): ?>
                        <?php if (count($orders) > 0): ?>
                          <!-- 有订单时显示表格 -->
                          <table class="mdl-data-table mdl-shadow--2dp">
                            <thead>
                              <tr>
                                <th class="mdl-data-table__cell--non-numeric">Order ID</th>
                                <th class="mdl-data-table__cell--non-numeric">ISBN</th>
                                <th class="mdl-data-table__cell--non-numeric">Title</th>
                              </tr>
                            </thead>
                            <tbody>
                              <?php foreach ($orders as $order): ?>
                              <tr>
                                <td class="mdl-data-table__cell--non-numeric">
                                  <?php echo htmlspecialchars($order['order_id']); ?>
                                </td>
                                <td class="mdl-data-table__cell--non-numeric">
                                  <?php echo htmlspecialchars($order['book_isbn']); ?>
                                </td>
                                <td class="mdl-data-table__cell--non-numeric">
                                  <?php echo htmlspecialchars($order['book_title']); ?>
                                </td>
                              </tr>
                              <?php endforeach; ?>
                            </tbody>
                          </table>
                        <?php else: ?>
                          <!-- 没有订单时显示消息 -->
                          <p>No orders found for this customer.</p>
                        <?php endif; ?>
                      <?php else: ?>
                        <p>Select a customer to view orders.</p>
                      <?php endif; ?>
                    </div>    
                  </div>  <!-- / 订单详情 -->             

               </div>   
           
            </div>  <!-- / mdl-grid -->    

        </section>
    </main>    
</div>    <!-- / mdl-layout --> 

<!-- ✅ 第二处修改：添加footer，显示学号和姓名 -->
<footer style="text-align: center; padding: 20px; background-color: #f5f5f5; margin-top: 20px; color: #666;">
    CISC3003 Web Programming: dc229841 jiaozinan 2026
</footer>
          
</body>
</html>