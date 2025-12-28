<?php
  $page_title = 'Admin Home Page';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(1);

   $msg = $session->msg();
?>
<?php
// CHANGE 1: Updated for new pharmacy database structure
$c_categorie     = count_by_id('categories');
$c_product       = count_by_id('product');
$c_sale          = count_by_id('sales');
$c_user          = count_by_id('users');
$c_supplier      = count_by_id('supplier_info');
$c_purchase_order = count_by_id('purchase_order');

// Get recent products from new structure
$recent_products_query = "SELECT p.p_id, p.product_name, p.selling_price, p.category_name, p.recorded_date 
                         FROM product p 
                         ORDER BY p.recorded_date DESC 
                         LIMIT 5";
$recent_products = find_by_sql($recent_products_query);

// Get recent sales from new structure  
$recent_sales_query = "SELECT s.sales_id, s.sale_product_id, p.product_name, s.total, s.created_at 
                      FROM sales s 
                      JOIN product p ON s.sale_product_id = p.p_id 
                      ORDER BY s.created_at DESC 
                      LIMIT 5";
$recent_sales = find_by_sql($recent_sales_query);

// Get top selling products
$top_products_query = "SELECT p.product_name, SUM(s.quantity) as total_sold, p.selling_price 
                      FROM sales s 
                      JOIN product p ON s.sale_product_id = p.p_id 
                      GROUP BY p.p_id, p.product_name, p.selling_price 
                      ORDER BY total_sold DESC 
                      LIMIT 5";
$products_sold = find_by_sql($top_products_query);

// Get expired products
$expired_products_query = "SELECT p.product_name, p.expire_date, p.quantity, s.s_name as supplier_name 
                          FROM product p 
                          JOIN supplier_info s ON p.s_id = s.s_id 
                          WHERE p.expire_date < CURDATE() 
                          ORDER BY p.expire_date ASC";
$expired_products = find_by_sql($expired_products_query);

// Get low stock products
$low_stock_query = "SELECT p.product_name, p.quantity, p.selling_price, s.s_name as supplier_name 
                   FROM product p 
                   JOIN supplier_info s ON p.s_id = s.s_id 
                   WHERE p.quantity < 50 
                   ORDER BY p.quantity ASC 
                   LIMIT 10";
$low_stock_products = find_by_sql($low_stock_query);
?>
<?php include_once('layouts/header.php'); ?>
<!-- CHANGE 2: Added styled dashboard with welcome section -->
<div class="admin-dashboard">
  <div class="row">
    <div class="col-md-12">
      <div class="dashboard-header">
        <div class="header-content">
          <h1><i class="glyphicon glyphicon-dashboard"></i> HealStock Warehouse Management System</h1>
          <p>Welcome to HealStock's all-in-one inventory management system.</p>
          <div class="header-stats">
            <div class="stat-item">
              <span class="stat-number"><?php echo $c_product['total']; ?></span>
              <span class="stat-label">Products</span>
            </div>
            <div class="stat-item">
              <span class="stat-number"><?php echo $c_sale['total']; ?></span>
              <span class="stat-label">Total Sales</span>
            </div>
            <div class="stat-item">
              <span class="stat-number"><?php echo $c_supplier['total']; ?></span>
              <span class="stat-label">Suppliers</span>
            </div>
            <div class="stat-item">
              <span class="stat-number"><?php echo $c_user['total']; ?></span>
              <span class="stat-label">Users</span>
            </div>
          </div>
        </div>
        <div class="header-decoration">
          <div class="floating-icon icon-1">📦</div>
          <div class="floating-icon icon-2">💊</div>
          <div class="floating-icon icon-3">📊</div>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-12">
      <?php echo display_msg($msg); ?>
    </div>
  </div>

  <!-- Quick Actions Section -->
  <div class="row">
    <div class="col-md-12">
      <div class="quick-actions-section">
        <h3><i class="glyphicon glyphicon-flash"></i> Quick Actions</h3>
        <div class="actions-grid">
          <a href="add_product.php" class="action-card action-primary">
            <i class="glyphicon glyphicon-plus"></i>
            <span>Add Product</span>
          </a>
          <a href="add_sales.php" class="action-card action-success">
            <i class="glyphicon glyphicon-shopping-cart"></i>
            <span>New Sale</span>
          </a>
          <a href="add_supplier.php" class="action-card action-info">
            <i class="glyphicon glyphicon-briefcase"></i>
            <span>Add Supplier</span>
          </a>
          <a href="order.php" class="action-card action-warning">
            <i class="glyphicon glyphicon-list-alt"></i>
            <span>Purchase Order</span>
          </a>
        </div>
      </div>
    </div>
  </div>
<!-- 
  <div class="row">
    <div class="col-md-12">
      <div class="welcome-section">
        <h3><i class="glyphicon glyphicon-home"></i> HealStock Management Hub</h3>
        <p>Monitor your warehouse inventory, track sales, manage suppliers, and ensure optimal stock levels for HealStock operations</p>
      </div>
    </div>
  </div> -->
<!-- CHANGE 3: Updated dashboard cards for new database structure -->
  <div class="row">
    <a href="users.php" style="color:black;">
		<div class="col-md-3">
       <div class="panel panel-box clearfix">
         <div class="panel-icon pull-left bg-secondary1">
          <i class="glyphicon glyphicon-user"></i>
        </div>
        <div class="panel-value pull-right">
          <h2 class="margin-top"> <?php  echo $c_user['total']; ?> </h2>
          <p class="text-muted">Users</p>
        </div>
       </div>
    </div>
	</a>
	
	<a href="categorie.php" style="color:black;">
    <div class="col-md-3">
       <div class="panel panel-box clearfix">
         <div class="panel-icon pull-left bg-red">
          <i class="glyphicon glyphicon-th-large"></i>
        </div>
        <div class="panel-value pull-right">
          <h2 class="margin-top"> <?php  echo $c_categorie['total']; ?> </h2>
          <p class="text-muted">Categories</p>
        </div>
       </div>
    </div>
	</a>
	
	<a href="product.php" style="color:black;">
    <div class="col-md-3">
       <div class="panel panel-box clearfix">
         <div class="panel-icon pull-left bg-blue2">
          <i class="glyphicon glyphicon-shopping-cart"></i>
        </div>
        <div class="panel-value pull-right">
          <h2 class="margin-top"> <?php  echo $c_product['total']; ?> </h2>
          <p class="text-muted">Products</p>
        </div>
       </div>
    </div>
	</a>
	
	<a href="invoice_list.php" style="color:black;">
    <div class="col-md-3">
       <div class="panel panel-box clearfix">
         <div class="panel-icon pull-left bg-green">
          <i class="glyphicon glyphicon-usd"></i>
        </div>
        <div class="panel-value pull-right">
          <h2 class="margin-top"> <?php  echo $c_sale['total']; ?></h2>
          <p class="text-muted">Sales</p>
        </div>
       </div>
    </div>
	</a>
</div>

<div class="row">
	<a href="returns.php" style="color:black;">
    <div class="col-md-3">
       <div class="panel panel-box clearfix">
         <div class="panel-icon pull-left bg-orange">
          <i class="glyphicon glyphicon-arrow-left"></i>
        </div>
        <div class="panel-value pull-right">
          <h2 class="margin-top"><?php echo count_by_id('return_details')['total']; ?></h2>
          <p class="text-muted">Returns</p>
        </div>
       </div>
    </div>
	</a>
	
	<a href="add_supplier.php" style="color:black;">
    <div class="col-md-3">
       <div class="panel panel-box clearfix">
         <div class="panel-icon pull-left bg-info">
          <i class="glyphicon glyphicon-briefcase"></i>
        </div>
        <div class="panel-value pull-right">
          <h2 class="margin-top"> <?php  echo $c_supplier['total']; ?> </h2>
          <p class="text-muted">Suppliers</p>
        </div>
       </div>
    </div>
	</a>
	
	<a href="order.php" style="color:black;">
    <div class="col-md-3">
       <div class="panel panel-box clearfix">
         <div class="panel-icon pull-left bg-warning">
          <i class="glyphicon glyphicon-list-alt"></i>
        </div>
        <div class="panel-value pull-right">
          <h2 class="margin-top"> <?php  echo $c_purchase_order['total']; ?> </h2>
          <p class="text-muted">Purchase Orders</p>
        </div>
       </div>
    </div>
	</a>
	
	<a href="database_backup.php" style="color:black;">
    <div class="col-md-3">
       <div class="panel panel-box clearfix">
         <div class="panel-icon pull-left bg-purple">
          <i class="glyphicon glyphicon-download-alt"></i>
        </div>
        <div class="panel-value pull-right">
          <h2 class="margin-top">Backup</h2>
          <p class="text-muted">Database Backup</p>
        </div>
       </div>
    </div>
	</a>
</div>

  <!-- Recent Activity & Analytics Section -->
  <div class="row">
    <!-- Recent Sales -->
    <div class="col-md-6">
      <div class="panel content-panel">
        <div class="panel-header">
          <h3><i class="glyphicon glyphicon-credit"></i> Recent Sales</h3>
          <a href="invoice_list.php" class="view-all">View All →</a>
        </div>
        <div class="panel-body activity-list">
          <?php if(!empty($recent_sales)): ?>
            <?php foreach($recent_sales as $sale): ?>
              <div class="activity-item">
                <div class="activity-icon sales">💰</div>
                <div class="activity-content">
                  <p class="activity-title"><?php echo isset($sale['product_name']) ? $sale['product_name'] : 'Sale'; ?></p>
                  <p class="activity-amount">$<?php echo isset($sale['total']) ? number_format($sale['total'], 2) : '0.00'; ?></p>
                  <span class="activity-time"><?php echo isset($sale['created_at']) ? date('M d, H:i', strtotime($sale['created_at'])) : 'N/A'; ?></span>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p class="text-center text-muted">No recent sales</p>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Top Selling Products -->
    <div class="col-md-6">
      <div class="panel content-panel">
        <div class="panel-header">
          <h3><i class="glyphicon glyphicon-star"></i> Top Selling Products</h3>
          <a href="sales_report.php" class="view-all">View Report →</a>
        </div>
        <div class="panel-body activity-list">
          <?php if(!empty($products_sold)): ?>
            <?php foreach($products_sold as $product): ?>
              <div class="activity-item">
                <div class="activity-icon product">📦</div>
                <div class="activity-content">
                  <p class="activity-title"><?php echo isset($product['product_name']) ? $product['product_name'] : 'Product'; ?></p>
                  <p class="activity-amount"><?php echo isset($product['total_sold']) ? $product['total_sold'] : '0'; ?> units sold</p>
                  <span class="activity-time">Price: $<?php echo isset($product['selling_price']) ? number_format($product['selling_price'], 2) : '0.00'; ?></span>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p class="text-center text-muted">No sales data yet</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Alerts Section -->
  <div class="row">
    <!-- Low Stock Alert -->
    <div class="col-md-6">
      <div class="panel alert-panel alert-warning-panel">
        <div class="panel-header alert-header">
          <h3><i class="glyphicon glyphicon-warning-sign"></i> Low Stock Alert</h3>
          <span class="badge badge-warning"><?php echo count($low_stock_products); ?></span>
        </div>
        <div class="panel-body alert-content">
          <?php if(!empty($low_stock_products)): ?>
            <?php foreach(array_slice($low_stock_products, 0, 3) as $product): ?>
              <div class="alert-item">
                <span class="product-name"><?php echo isset($product['product_name']) ? $product['product_name'] : 'Product'; ?></span>
                <span class="product-qty"><?php echo isset($product['quantity']) ? $product['quantity'] : '0'; ?> left</span>
              </div>
            <?php endforeach; ?>
            <?php if(count($low_stock_products) > 3): ?>
              <a href="product.php" class="view-more">View all low stock items →</a>
            <?php endif; ?>
          <?php else: ?>
            <p class="text-center text-success"><i class="glyphicon glyphicon-ok-circle"></i> All products well stocked!</p>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Expired Products Alert -->
    <div class="col-md-6">
      <div class="panel alert-panel alert-danger-panel">
        <div class="panel-header alert-header">
          <h3><i class="glyphicon glyphicon-time"></i> Expired Products</h3>
          <span class="badge badge-danger"><?php echo count($expired_products); ?></span>
        </div>
        <div class="panel-body alert-content">
          <?php if(!empty($expired_products)): ?>
            <?php foreach(array_slice($expired_products, 0, 3) as $product): ?>
              <div class="alert-item expired">
                <span class="product-name"><?php echo isset($product['product_name']) ? $product['product_name'] : 'Product'; ?></span>
                <span class="product-date"><?php echo isset($product['expire_date']) ? date('M d, Y', strtotime($product['expire_date'])) : 'N/A'; ?></span>
              </div>
            <?php endforeach; ?>
            <?php if(count($expired_products) > 3): ?>
              <a href="returns.php" class="view-more">View all expired items →</a>
            <?php endif; ?>
          <?php else: ?>
            <p class="text-center text-success"><i class="glyphicon glyphicon-ok-circle"></i> No expired products!</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

<!-- CHANGE 4: Removed chatbot panel - now using floating icon widget on all pages -->

</div> <!-- End admin-dashboard -->

<!-- CHANGE 5: Enhanced dashboard styling for rich visual experience -->
<style>
/* Admin Dashboard Styling - Enhanced */
.admin-dashboard {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 15%, #f093fb 85%, #4dd0e1 100%);
  background-attachment: fixed;
  min-height: 100vh;
  padding: 20px;
}

.dashboard-header {
  background: linear-gradient(135deg, rgba(102, 126, 234, 0.95) 0%, rgba(118, 75, 162, 0.95) 100%);
  backdrop-filter: blur(10px);
  color: white;
  padding: 50px;
  border-radius: 20px;
  margin-bottom: 40px;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
  border: 1px solid rgba(255, 255, 255, 0.2);
  position: relative;
  overflow: hidden;
}

.dashboard-header::before {
  content: '';
  position: absolute;
  top: -50%;
  right: -10%;
  width: 300px;
  height: 300px;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 50%;
  animation: floatingBlob 6s ease-in-out infinite;
}

@keyframes floatingBlob {
  0%, 100% { transform: translateY(0px); }
  50% { transform: translateY(30px); }
}

.header-content {
  position: relative;
  z-index: 2;
}

.dashboard-header h1 {
  margin: 0 0 10px 0;
  font-size: 2.8em;
  font-weight: 700;
  text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
  letter-spacing: -0.5px;
}

.dashboard-header p {
  margin: 0 0 30px 0;
  font-size: 1.2em;
  opacity: 0.95;
  font-weight: 300;
}

.header-stats {
  display: flex;
  gap: 30px;
  flex-wrap: wrap;
  margin-top: 25px;
}

.stat-item {
  background: rgba(255, 255, 255, 0.15);
  backdrop-filter: blur(10px);
  padding: 20px 30px;
  border-radius: 15px;
  border: 1px solid rgba(255, 255, 255, 0.2);
  flex: 1;
  min-width: 150px;
  text-align: center;
  transition: all 0.3s ease;
}

.stat-item:hover {
  background: rgba(255, 255, 255, 0.25);
  transform: translateY(-5px);
}

.stat-number {
  display: block;
  font-size: 2.5em;
  font-weight: 700;
  margin-bottom: 8px;
}

.stat-label {
  display: block;
  font-size: 0.95em;
  opacity: 0.9;
  font-weight: 500;
}

.header-decoration {
  position: absolute;
  top: 20px;
  right: 40px;
  display: flex;
  gap: 15px;
  z-index: 1;
}

.floating-icon {
  font-size: 3em;
  opacity: 0.15;
  animation: float-up 3s ease-in-out infinite;
}

.icon-1 { animation-delay: 0s; }
.icon-2 { animation-delay: 0.5s; }
.icon-3 { animation-delay: 1s; }

@keyframes float-up {
  0%, 100% { transform: translateY(0px) rotate(0deg); }
  50% { transform: translateY(-20px) rotate(5deg); }
}

/* Quick Actions Section */
.quick-actions-section {
  margin-bottom: 40px;
}

.quick-actions-section h3 {
  color: white;
  font-size: 1.5em;
  margin-bottom: 20px;
  font-weight: 600;
}

.actions-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 20px;
}

.action-card {
  background: white;
  padding: 30px;
  border-radius: 15px;
  text-align: center;
  text-decoration: none;
  color: #333;
  transition: all 0.3s ease;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 15px;
  border: 2px solid transparent;
}

.action-card i {
  font-size: 2.5em;
}

.action-card span {
  font-weight: 600;
  font-size: 1.1em;
}

.action-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
}

.action-primary {
  color: #667eea;
  border-color: #667eea;
}

.action-primary:hover {
  background: #667eea;
  color: white;
}

.action-success {
  color: #4caf50;
  border-color: #4caf50;
}

.action-success:hover {
  background: #4caf50;
  color: white;
}

.action-info {
  color: #2196f3;
  border-color: #2196f3;
}

.action-info:hover {
  background: #2196f3;
  color: white;
}

.action-warning {
  color: #ff9800;
  border-color: #ff9800;
}

.action-warning:hover {
  background: #ff9800;
  color: white;
}

/* Enhanced Panel Styling */
.panel {
  border: none;
  border-radius: 15px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
  margin-bottom: 30px;
  transition: all 0.3s ease;
  background: white;
  overflow: hidden;
}

.panel:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
}

.panel-box {
  background: white;
  border-radius: 15px;
  overflow: hidden;
  height: 120px;
  position: relative;
  transition: all 0.3s ease;
}

.panel-box:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
}

.panel-icon {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  height: 100%;
  width: 40%;
  float: left;
}

.panel-icon i {
  font-size: 2.5em;
  color: white;
  text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.panel-value {
  padding: 20px;
  height: 100%;
  width: 60%;
  float: right;
  display: flex;
  flex-direction: column;
  justify-content: center;
  background: white;
}

.panel-value h2 {
  margin: 0;
  font-size: 2.2em;
  font-weight: 700;
  color: #2c3e50;
}

.panel-value p {
  margin: 5px 0 0 0;
  color: #7f8c8d;
  font-size: 1em;
  font-weight: 500;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

/* Color variations for different panels */
.bg-secondary1 { background: linear-gradient(135deg, #b17897 0%, #9b6b8a 100%) !important; }
.bg-red { background: linear-gradient(135deg, #FF7857 0%, #e85a4f 100%) !important; }
.bg-blue2 { background: linear-gradient(135deg, #7a83ee 0%, #6c75d8 100%) !important; }
.bg-green { background: linear-gradient(135deg, #A3C86D 0%, #8fb85c 100%) !important; }
.bg-orange { background: linear-gradient(135deg, #FF8C42 0%, #e67e22 100%) !important; }
.bg-info { background: linear-gradient(135deg, #17a2b8 0%, #138496 100%) !important; }
.bg-warning { background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%) !important; }
.bg-purple { background: linear-gradient(135deg, #8E44AD 0%, #7d3c98 100%) !important; }

/* Content Panels */
.content-panel {
  background: white;
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

.panel-header {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 25px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.panel-header h3 {
  margin: 0;
  font-size: 1.3em;
  font-weight: 600;
}

.view-all {
  color: white;
  text-decoration: none;
  font-size: 0.9em;
  opacity: 0.9;
  transition: all 0.3s ease;
}

.view-all:hover {
  opacity: 1;
  transform: translateX(5px);
}

.activity-list {
  padding: 20px;
}

.activity-item {
  display: flex;
  gap: 15px;
  padding: 15px 0;
  border-bottom: 1px solid #f0f0f0;
  transition: all 0.3s ease;
}

.activity-item:last-child {
  border-bottom: none;
}

.activity-item:hover {
  background: #fafafa;
  padding-left: 10px;
  padding-right: 10px;
}

.activity-icon {
  font-size: 2em;
  min-width: 50px;
  height: 50px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #f5f5f5;
  border-radius: 10px;
}

.activity-content {
  flex: 1;
}

.activity-title {
  margin: 0 0 5px 0;
  font-weight: 600;
  color: #333;
}

.activity-amount {
  margin: 0;
  font-size: 1.1em;
  color: #667eea;
  font-weight: 700;
}

.activity-time {
  display: block;
  font-size: 0.85em;
  color: #999;
  margin-top: 5px;
}

/* Alert Panels */
.alert-panel {
  background: white;
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

.alert-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 20px 25px;
}

.alert-warning-panel .panel-header {
  background: linear-gradient(135deg, #ff9800 0%, #f39c12 100%);
}

.alert-danger-panel .panel-header {
  background: linear-gradient(135deg, #f44336 0%, #e91e63 100%);
}

.badge {
  display: inline-block;
  padding: 5px 12px;
  border-radius: 20px;
  font-size: 0.85em;
  font-weight: 600;
}

.badge-warning {
  background: rgba(255, 255, 255, 0.3);
  color: white;
}

.badge-danger {
  background: rgba(255, 255, 255, 0.3);
  color: white;
}

.alert-content {
  padding: 20px 25px;
}

.alert-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 0;
  border-bottom: 1px solid #f0f0f0;
}

.alert-item:last-child {
  border-bottom: none;
}

.alert-item.expired {
  opacity: 0.7;
}

.product-name {
  font-weight: 600;
  color: #333;
  flex: 1;
}

.product-qty, .product-date {
  font-size: 0.9em;
  color: #ff9800;
  font-weight: 600;
}

.alert-item.expired .product-date {
  color: #f44336;
}

.view-more {
  display: inline-block;
  margin-top: 10px;
  color: #667eea;
  text-decoration: none;
  font-weight: 600;
  font-size: 0.9em;
  transition: all 0.3s ease;
}

.view-more:hover {
  color: #764ba2;
  transform: translateX(3px);
}

.text-success {
  color: #4caf50 !important;
}

.text-muted {
  color: #999 !important;
}

.text-center {
  text-align: center;
}

/* Responsive Design */
@media (max-width: 768px) {
  .dashboard-header {
    padding: 30px 20px;
  }

  .dashboard-header h1 {
    font-size: 2em;
  }

  .dashboard-header p {
    font-size: 1em;
  }

  .header-stats {
    gap: 15px;
  }

  .stat-item {
    padding: 15px 20px;
  }

  .stat-number {
    font-size: 2em;
  }

  .panel-value h2 {
    font-size: 1.8em;
  }

  .panel-icon i {
    font-size: 2em;
  }

  .panel-box {
    height: 100px;
  }

  .actions-grid {
    grid-template-columns: repeat(2, 1fr);
  }

  .header-decoration {
    display: none;
  }
}

@media (max-width: 480px) {
  .dashboard-header {
    padding: 20px;
  }

  .dashboard-header h1 {
    font-size: 1.8em;
  }

  .header-stats {
    flex-direction: column;
    gap: 10px;
  }

  .stat-item {
    padding: 12px 15px;
  }

  .panel-icon {
    width: 35%;
  }

  .panel-value {
    width: 65%;
    padding: 15px;
  }

  .panel-value h2 {
    font-size: 1.5em;
  }

  .panel-value p {
    font-size: 0.9em;
  }

  .actions-grid {
    grid-template-columns: 1fr;
  }
}

/* Animation for cards */
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.panel-box {
  animation: fadeInUp 0.6s ease-out;
}

.panel-box:nth-child(1) { animation-delay: 0.1s; }
.panel-box:nth-child(2) { animation-delay: 0.2s; }
.panel-box:nth-child(3) { animation-delay: 0.3s; }
.panel-box:nth-child(4) { animation-delay: 0.4s; }
</style>
</style>

<!-- Chatbot JavaScript moved to floating_chatbot.php -->

<?php include_once('layouts/footer.php'); ?>