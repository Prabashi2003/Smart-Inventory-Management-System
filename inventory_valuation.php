<?php
  $page_title = 'Inventory Valuation Report';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(1);
?>
<?php
  if(!isset($msg)) $msg = $session->msg();
  $products = find_inventory_valuation();
  
  // Calculate totals
  $total_stock_value = 0;
  $total_sales_value = 0;
  $total_potential_profit = 0;
  foreach($products as $product){
    $total_stock_value += $product['stock_value'];
    $total_sales_value += $product['potential_sales_value'];
    $total_potential_profit += $product['potential_profit'];
  }
?>
<?php include_once('layouts/header.php'); ?>
<link rel="stylesheet" href="libs/css/inventory_valuation.css">
<style>
  .page-header-enhanced {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 8px 16px rgba(102, 126, 234, 0.3), 0 4px 8px rgba(0, 0, 0, 0.1);
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .page-header-enhanced h2 {
    margin: 0;
    font-size: 24px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .page-header-enhanced .glyphicon {
    font-size: 28px;
  }

  .stats-box {
    background: white;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    border-left: 4px solid #667eea;
    transition: all 0.3s ease;
  }

  .stats-box:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.15);
  }

  .stats-box h4 {
    margin: 0 0 10px 0;
    font-size: 14px;
    font-weight: 600;
    color: #666;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .stats-box h2 {
    margin: 0;
    font-size: 32px;
    font-weight: 700;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }

  .stats-box small {
    display: block;
    color: #999;
    font-size: 12px;
    margin-top: 8px;
  }

  .panel {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08), 0 2px 4px rgba(0, 0, 0, 0.04);
    margin-bottom: 30px;
  }

  .panel-heading {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 12px 12px 0 0;
    padding: 16px 20px;
    font-weight: 600;
    font-size: 16px;
  }

  .panel-body {
    padding: 20px;
    background: white;
    border-radius: 0 0 12px 12px;
  }

  .table {
    margin-bottom: 0;
  }

  .table thead tr {
    background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-weight: 700;
  }

  .table thead th {
    color: white;
    border: none;
    padding: 14px 10px;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 12px;
    letter-spacing: 0.5px;
  }

  .table tbody tr {
    transition: all 0.3s ease;
    border-bottom: 1px solid #f0f0f0;
  }

  .table tbody tr:hover {
    background-color: #fbfcff;
    transform: translateX(2px);
  }

  .table tbody td {
    padding: 12px 10px;
    vertical-align: middle;
  }

  .table tfoot tr {
    background-color: #f8f9fa;
    font-weight: 600;
    border-top: 2px solid #667eea;
  }

  .table tfoot td {
    padding: 14px 10px;
    color: #333;
  }

  .btn-info {
    background: linear-gradient(135deg, #00bcd4 0%, #0097a7 100%);
    color: white;
    font-weight: 600;
    border: none;
    border-radius: 6px;
    padding: 8px 16px;
    transition: all 0.3s ease;
  }

  .btn-info:hover {
    background: linear-gradient(135deg, #00acc1 0%, #008899 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0, 188, 212, 0.3);
  }

  .alert-info {
    background: linear-gradient(135deg, rgba(0, 188, 212, 0.1) 0%, rgba(0, 150, 167, 0.1) 100%);
    border: 1px solid #00bcd4;
    color: #006064;
    border-radius: 8px;
    padding: 16px;
  }

  @media (max-width: 768px) {
    .page-header-enhanced {
      flex-direction: column;
      align-items: flex-start;
    }

    .stats-box h2 {
      font-size: 24px;
    }

    .table {
      font-size: 12px;
    }

    .table thead th {
      padding: 10px 6px;
    }

    .table tbody td {
      padding: 8px 6px;
    }
  }
</style>

<div class="page-header-enhanced">
  <h2>
    <span class="glyphicon glyphicon-usd"></span>
    Inventory Valuation Report
  </h2>
</div>

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>
<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-heading clearfix">
        <strong>
          <span class="glyphicon glyphicon-calculator"></span>
          <span>Inventory Metrics</span>
        </strong>
        <div class="pull-right">
          <button type="button" class="btn btn-info" onclick="window.print()">
            <span class="glyphicon glyphicon-print"></span> Print
          </button>
        </div>
      </div>
      <div class="panel-body">
        <!-- Statistics Boxes -->
        <div class="row">
          <div class="col-md-4">
            <div class="panel panel-primary">
              <div class="panel-body">
                <h4>Total Stock Value</h4>
                <h2>Rs. <?php echo number_format($total_stock_value, 2); ?></h2>
                <small>(Based on Buying Price)</small>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="panel panel-success">
              <div class="panel-body">
                <h4>Potential Sales Value</h4>
                <h2>Rs. <?php echo number_format($total_sales_value, 2); ?></h2>
                <small>(Based on Selling Price)</small>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="panel panel-info">
              <div class="panel-body">
                <h4>Potential Profit</h4>
                <h2>Rs. <?php echo number_format($total_potential_profit, 2); ?></h2>
                <small>(If all items sold)</small>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Inventory Details Table -->
        <?php if(empty($products)): ?>
          <div class="alert alert-info">
            <p>No products found in inventory.</p>
          </div>
        <?php else: ?>
          <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th class="text-center" style="width: 50px;">#</th>
              <th>Product ID</th>
              <th>Product Name</th>
              <th>Category</th>
              <th>Supplier</th>
              <th class="text-center" style="width: 8%;">Quantity</th>
              <th class="text-center" style="width: 10%;">Buying Price</th>
              <th class="text-center" style="width: 10%;">Selling Price</th>
              <th class="text-center" style="width: 12%;">Stock Value</th>
              <th class="text-center" style="width: 12%;">Sales Value</th>
              <th class="text-center" style="width: 12%;">Potential Profit</th>
            </tr>
          </thead>
          <tbody>
            <?php $count = 1; ?>
            <?php foreach ($products as $product):?>
            <tr>
              <td class="text-center"><?php echo $count++; ?></td>
              <td><?php echo remove_junk($product['p_id']); ?></td>
              <td><?php echo remove_junk($product['product_name']); ?></td>
              <td><?php echo remove_junk($product['category_name']); ?></td>
              <td><?php echo remove_junk($product['supplier_name']); ?></td>
              <td class="text-center"><?php echo (int)$product['quantity']; ?></td>
              <td class="text-center">Rs. <?php echo number_format($product['buying_price'], 2); ?></td>
              <td class="text-center">Rs. <?php echo number_format($product['selling_price'], 2); ?></td>
              <td class="text-center">Rs. <?php echo number_format($product['stock_value'], 2); ?></td>
              <td class="text-center">Rs. <?php echo number_format($product['potential_sales_value'], 2); ?></td>
              <td class="text-center text-success"><strong>Rs. <?php echo number_format($product['potential_profit'], 2); ?></strong></td>
            </tr>
            <?php endforeach;?>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="8" class="text-right"><strong>Total:</strong></td>
              <td class="text-center"><strong>Rs. <?php echo number_format($total_stock_value, 2); ?></strong></td>
              <td class="text-center"><strong>Rs. <?php echo number_format($total_sales_value, 2); ?></strong></td>
              <td class="text-center"><strong class="text-success">Rs. <?php echo number_format($total_potential_profit, 2); ?></strong></td>
            </tr>
          </tfoot>
        </table>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>

