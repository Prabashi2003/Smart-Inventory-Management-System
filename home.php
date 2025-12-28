<?php
  $page_title = 'Home Page';
  require_once('includes/load.php');
  $msg = $session->msg();
  if (!$session->isUserLoggedIn(true)) { redirect('index.php', false);}
  
  // Get dashboard statistics
  $c_product = count_by_id('product');
  $c_sale = count_by_id('sales');
  $c_user = count_by_id('users');
  $c_supplier = count_by_id('supplier_info');
?>
<?php include_once('layouts/header.php'); ?>

<style>
.home-container {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 15%, #f093fb 85%, #4dd0e1 100%);
  background-attachment: fixed;
  min-height: 100vh;
  padding: 40px 20px;
}

.home-hero {
  background: linear-gradient(135deg, rgba(102, 126, 234, 0.95) 0%, rgba(118, 75, 162, 0.95) 100%);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: 25px;
  padding: 60px 40px;
  text-align: center;
  color: white;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
  margin-bottom: 40px;
  position: relative;
  overflow: hidden;
}

.home-hero::before {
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

.home-hero-content {
  position: relative;
  z-index: 2;
}

.home-logo {
  animation: slideDown 0.8s ease-out;
  filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.2));
}

@keyframes slideDown {
  from {
    opacity: 0;
    transform: translateY(-30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.home-hero h1 {
  font-size: 3em;
  margin: 20px 0;
  font-weight: 700;
  text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
  letter-spacing: -0.5px;
}

.home-hero p {
  font-size: 1.3em;
  opacity: 0.95;
  font-weight: 300;
  margin: 10px 0 0 0;
}

.quick-stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
  margin-top: 40px;
}

.stat-card {
  background: rgba(255, 255, 255, 0.15);
  backdrop-filter: blur(10px);
  padding: 25px;
  border-radius: 15px;
  border: 1px solid rgba(255, 255, 255, 0.2);
  text-align: center;
  transition: all 0.3s ease;
}

.stat-card:hover {
  background: rgba(255, 255, 255, 0.25);
  transform: translateY(-8px);
}

.stat-icon {
  font-size: 2.5em;
  margin-bottom: 15px;
}

.stat-number {
  font-size: 2.5em;
  font-weight: 700;
  margin: 10px 0;
}

.stat-label {
  font-size: 1em;
  opacity: 0.9;
  font-weight: 500;
}

/* Quick Navigation */
.quick-nav-section {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 15px;
  margin-top: 40px;
}

.nav-card {
  background: white;
  padding: 30px;
  border-radius: 15px;
  text-align: center;
  text-decoration: none;
  color: #333;
  transition: all 0.3s ease;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  border: 2px solid transparent;
}

.nav-card i {
  font-size: 2.5em;
  margin-bottom: 10px;
}

.nav-card span {
  display: block;
  font-weight: 600;
  font-size: 1.05em;
}

.nav-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
}

.nav-card.products {
  color: #667eea;
  border-color: #667eea;
}

.nav-card.products:hover {
  background: #667eea;
  color: white;
}

.nav-card.sales {
  color: #4caf50;
  border-color: #4caf50;
}

.nav-card.sales:hover {
  background: #4caf50;
  color: white;
}

.nav-card.users {
  color: #2196f3;
  border-color: #2196f3;
}

.nav-card.users:hover {
  background: #2196f3;
  color: white;
}

.nav-card.suppliers {
  color: #ff9800;
  border-color: #ff9800;
}

.nav-card.suppliers:hover {
  background: #ff9800;
  color: white;
}

.nav-card.returns {
  color: #e91e63;
  border-color: #e91e63;
}

.nav-card.returns:hover {
  background: #e91e63;
  color: white;
}

.nav-card.reports {
  color: #9c27b0;
  border-color: #9c27b0;
}

.nav-card.reports:hover {
  background: #9c27b0;
  color: white;
}

.page-row {
  margin-bottom: 30px;
}

@media (max-width: 768px) {
  .home-hero {
    padding: 40px 20px;
  }

  .home-hero h1 {
    font-size: 2em;
  }

  .home-hero p {
    font-size: 1.1em;
  }

  .quick-stats, .quick-nav-section {
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 15px;
  }
}

@media (max-width: 480px) {
  .home-hero {
    padding: 30px 15px;
  }

  .home-hero h1 {
    font-size: 1.5em;
  }

  .quick-stats, .quick-nav-section {
    grid-template-columns: 1fr;
  }
}
</style>

<div class="home-container">
  <div class="row page-row">
    <div class="col-md-12">
      <?php echo display_msg($msg); ?>
    </div>
  </div>

  <div class="row page-row">
    <div class="col-md-12">
      <div class="home-hero">
        <div class="home-hero-content">
          <img src="assets/images/logo.png" alt="HealStock Logo" class="home-logo" style="max-height:200px; width:auto; max-width:100%; display:block; margin-left:auto; margin-right:auto;" />
          <h1>HealStock Inventory System</h1>
          <p>Welcome to your all-in-one warehouse management solution</p>
          
          <div class="quick-stats">
            <div class="stat-card">
              <div class="stat-icon">📦</div>
              <div class="stat-number"><?php echo $c_product['total']; ?></div>
              <div class="stat-label">Products</div>
            </div>
            <div class="stat-card">
              <div class="stat-icon">💰</div>
              <div class="stat-number"><?php echo $c_sale['total']; ?></div>
              <div class="stat-label">Sales</div>
            </div>
            <div class="stat-card">
              <div class="stat-icon">👥</div>
              <div class="stat-number"><?php echo $c_user['total']; ?></div>
              <div class="stat-label">Users</div>
            </div>
            <div class="stat-card">
              <div class="stat-icon">🏢</div>
              <div class="stat-number"><?php echo $c_supplier['total']; ?></div>
              <div class="stat-label">Suppliers</div>
            </div>
          </div>

          <div class="quick-nav-section">
            <a href="product.php" class="nav-card products">
              <i class="glyphicon glyphicon-list"></i>
              <span>Products</span>
            </a>
            <a href="invoice_list.php" class="nav-card sales">
              <i class="glyphicon glyphicon-shopping-cart"></i>
              <span>Sales</span>
            </a>
            <a href="users.php" class="nav-card users">
              <i class="glyphicon glyphicon-user"></i>
              <span>Users</span>
            </a>
            <a href="add_supplier.php" class="nav-card suppliers">
              <i class="glyphicon glyphicon-briefcase"></i>
              <span>Suppliers</span>
            </a>
            <a href="returns.php" class="nav-card returns">
              <i class="glyphicon glyphicon-arrow-left"></i>
              <span>Returns</span>
            </a>
            <a href="reportdashboard.php" class="nav-card reports">
              <i class="glyphicon glyphicon-stats"></i>
              <span>Reports</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>
