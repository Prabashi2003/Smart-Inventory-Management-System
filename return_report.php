<?php
  $page_title = 'Purchase Return Report';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(2);

?>
<?php
  if(!isset($msg)) $msg = $session->msg();
  $start_date = isset($_GET['start_date']) ? $_GET['start_date'] : null;
  $end_date = isset($_GET['end_date']) ? $_GET['end_date'] : null;
  
  // Handle year/month filtering
  if(isset($_GET['year']) && !empty($_GET['year']) && isset($_GET['month']) && !empty($_GET['month'])){
    $start_date = $_GET['year'] . '-' . $_GET['month'] . '-01';
    $end_date = date('Y-m-t', strtotime($start_date)); // Last day of the month
  }
  
  $returns = find_all_return_details($start_date, $end_date);
  
  // Calculate totals
  $total_amount = 0;
  $total_quantity = 0;
  foreach($returns as $return){
    $total_amount += isset($return['total_return_amount']) ? $return['total_return_amount'] : ($return['buying_price'] * $return['return_quantity']);
    $total_quantity += $return['return_quantity'];
  }
?>
<?php include_once('layouts/header.php'); ?>
<link rel="stylesheet" href="libs/css/return_report.css">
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

  .btn-primary, .btn-info, .btn-default {
    font-weight: 600;
    border: none;
    border-radius: 6px;
    padding: 8px 16px;
    transition: all 0.3s ease;
  }

  .btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
  }

  .btn-primary:hover {
    background: linear-gradient(135deg, #5568d3 0%, #6a3d8f 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(102, 126, 234, 0.3);
  }

  .btn-info {
    background: linear-gradient(135deg, #00bcd4 0%, #0097a7 100%);
    color: white;
  }

  .btn-info:hover {
    background: linear-gradient(135deg, #00acc1 0%, #008899 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0, 188, 212, 0.3);
  }

  .btn-default {
    background: linear-gradient(135deg, #f5f5f5 0%, #eeeeee 100%);
    color: #333;
  }

  .btn-default:hover {
    background: linear-gradient(135deg, #eeeeee 0%, #e0e0e0 100%);
    transform: translateY(-2px);
  }

  .form-control {
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 8px 12px;
    font-size: 13px;
    transition: all 0.3s ease;
  }

  .form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    outline: none;
  }

  .alert-info {
    background: linear-gradient(135deg, rgba(0, 188, 212, 0.1) 0%, rgba(0, 150, 167, 0.1) 100%);
    border: 1px solid #00bcd4;
    color: #006064;
    border-radius: 8px;
    padding: 16px;
    margin-bottom: 20px;
  }

  .alert-info p {
    margin: 0;
  }

  @media (max-width: 768px) {
    .page-header-enhanced {
      flex-direction: column;
      align-items: flex-start;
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

    .btn-primary, .btn-info, .btn-default {
      padding: 6px 12px;
      font-size: 12px;
    }

    .form-inline .form-group {
      margin-right: 8px;
    }
  }
</style>
<div class="page-header-enhanced">
  <h2>
    <span class="glyphicon glyphicon-arrow-left"></span>
    Purchase Return Report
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
          <span class="glyphicon glyphicon-filter"></span>
          <span>Filters & Options</span>
        </strong>
        <div class="pull-right">
          <form method="get" action="return_report.php" class="form-inline">
            <div class="form-group">
              <select name="year" class="form-control" style="width: 100px;">
                <option value="">Select Year</option>
                <?php 
                  $current_year = date('Y');
                  for($i = $current_year; $i >= $current_year - 5; $i--): 
                    $selected = (isset($_GET['year']) && $_GET['year'] == $i) ? 'selected' : '';
                ?>
                  <option value="<?php echo $i; ?>" <?php echo $selected; ?>><?php echo $i; ?></option>
                <?php endfor; ?>
              </select>
            </div>
            <div class="form-group">
              <select name="month" class="form-control" style="width: 120px;">
                <option value="">Select Month</option>
                <?php 
                  $months = ['01' => 'January', '02' => 'February', '03' => 'March', '04' => 'April', 
                            '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', 
                            '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December'];
                  foreach($months as $num => $name): 
                    $selected = (isset($_GET['month']) && $_GET['month'] == $num) ? 'selected' : '';
                ?>
                  <option value="<?php echo $num; ?>" <?php echo $selected; ?>><?php echo $name; ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="return_report.php" class="btn btn-default">Reset</a>
          </form>
          <button type="button" class="btn btn-info" onclick="window.print()" style="margin-left: 10px;">
            <span class="glyphicon glyphicon-print"></span> Print
          </button>
        </div>
      </div>
      <div class="panel-body">
        <?php if(empty($returns)): ?>
          <div class="alert alert-info">
            <p>No return records found<?php if(isset($_GET['year']) && isset($_GET['month']) && $_GET['year'] !== '' && $_GET['month'] !== ''): ?> for the selected month<?php endif; ?>.</p>
          </div>
        <?php else: ?>
          <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th class="text-center" style="width: 50px;">#</th>
              <th>Return ID</th>
              <th>Product ID</th>
              <th>Product Name</th>
              <th>Supplier</th>
              <th class="text-center" style="width: 10%;">Quantity</th>
              <th class="text-center" style="width: 10%;">Buying Price</th>
              <th class="text-center" style="width: 10%;">Total Amount</th>
              <th class="text-center" style="width: 15%;">Return Date</th>
            </tr>
          </thead>
          <tbody>
            <?php $count = 1; ?>
            <?php foreach ($returns as $return):?>
            <tr>
              <td class="text-center"><?php echo $count++; ?></td>
              <td><?php echo remove_junk($return['return_id']); ?></td>
              <td><?php echo remove_junk($return['p_id']); ?></td>
              <td><?php echo remove_junk($return['product_name']); ?></td>
              <td><?php echo remove_junk($return['supplier_name']); ?> (<?php echo remove_junk($return['s_id']); ?>)</td>
              <td class="text-center"><?php echo (int)$return['return_quantity']; ?></td>
              <td class="text-center">Rs. <?php echo number_format($return['buying_price'], 2); ?></td>
              <td class="text-center">Rs. <?php echo number_format(isset($return['total_return_amount']) ? $return['total_return_amount'] : ($return['buying_price'] * $return['return_quantity']), 2); ?></td>
              <td class="text-center"><?php echo date("Y-m-d H:i", strtotime($return['return_date'])); ?></td>
            </tr>
            <?php endforeach;?>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="5" class="text-right"><strong>Total:</strong></td>
              <td class="text-center"><strong><?php echo $total_quantity; ?></strong></td>
              <td></td>
              <td class="text-center"><strong>Rs. <?php echo number_format($total_amount, 2); ?></strong></td>
              <td></td>
            </tr>
          </tfoot>
        </table>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>

