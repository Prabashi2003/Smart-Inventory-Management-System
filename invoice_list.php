<?php
  $page_title = 'Invoice List';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(3);
  //extra add prabashi 
  $msg = $session->msg();

  // Handle bulk delete by date range (POST)
  if (isset($_POST['delete_range'])) {
      // sanitize inputs (assumes $db->escape exists)
      $from_date = !empty($_POST['from_date']) ? $db->escape($_POST['from_date']) : '';
      $to_date   = !empty($_POST['to_date']) ? $db->escape($_POST['to_date']) : '';

      if ($from_date && $to_date) {
          $from_dt = $from_date . ' 00:00:00';
          $to_dt   = $to_date . ' 23:59:59';

          $delete_sql = "DELETE FROM sales WHERE created_at BETWEEN '{$from_dt}' AND '{$to_dt}'";
          $delete_res = $db->query($delete_sql);

          if ($delete_res) {
              $session->msg('s', "Invoices between {$from_date} and {$to_date} deleted successfully.");
          } else {
              $session->msg('d', 'Failed to delete invoices for the given range.');
          }
      } else {
          $session->msg('d', 'Please provide both From and To dates to delete.');
      }
      redirect('invoice_list.php', false);
  }

  // Prepare filters (GET)
  $search   = isset($_GET['search']) ? $db->escape(trim($_GET['search'])) : '';
  $from_ft  = isset($_GET['from_date']) ? $db->escape($_GET['from_date']) : '';
  $to_ft    = isset($_GET['to_date']) ? $db->escape($_GET['to_date']) : '';
?>
<?php include_once('layouts/header.php'); ?>

<link rel="stylesheet" href="assets/css/professional-styles.css">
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

  .btn-primary, .btn-info, .btn-default, .btn-warning, .btn-danger {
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

  .btn-warning {
    background: linear-gradient(135deg, #ffc107 0%, #ffb300 100%);
    color: #333;
  }

  .btn-warning:hover {
    background: linear-gradient(135deg, #ffb300 0%, #ffa000 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(255, 193, 7, 0.3);
  }

  .btn-danger {
    background: linear-gradient(135deg, #f44336 0%, #e53935 100%);
    color: white;
  }

  .btn-danger:hover {
    background: linear-gradient(135deg, #f44336 0%, #d32f2f 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(244, 67, 54, 0.3);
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

  .filter-section {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
    border: 1px solid #e8e8f0;
    border-radius: 8px;
    padding: 16px;
    margin-bottom: 20px;
  }

  .filter-section h4 {
    color: #667eea;
    font-weight: 600;
    margin-top: 0;
    margin-bottom: 12px;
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

    .btn-primary, .btn-info, .btn-default, .btn-warning, .btn-danger {
      padding: 6px 12px;
      font-size: 12px;
    }
  }
</style>

<!-- Page Header -->
<div class="page-header-enhanced">
  <h2>
    <span class="glyphicon glyphicon-list-alt"></span>
    Invoice List
  </h2>
</div>

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
    <div class="panel panel-default">
      <div class="panel-heading clearfix">
        <strong>
          <span class="glyphicon glyphicon-search"></span>
          <span>Search & Filter Invoices</span>
        </strong>
        <div class="pull-right">
          <a href="add_sales.php" class="btn btn-primary">
            <span class="glyphicon glyphicon-plus"></span> Add New Sale
          </a>
        </div>
      </div>
      <div class="panel-body">

        <!-- Filters / Search -->
        <div class="filter-section">
          <h4><span class="glyphicon glyphicon-filter"></span> Search & Filter</h4>
          <form class="form-inline" method="get">
            <div class="form-group">
              <label for="search">Search:</label>
              <input type="text" name="search" class="form-control" placeholder="Invoice # or Customer Name" value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="form-group">
              <label for="from_date">From Date:</label>
              <input type="date" id="from_date" name="from_date" class="form-control" value="<?php echo htmlspecialchars($from_ft); ?>">
            </div>
            <div class="form-group">
              <label for="to_date">To Date:</label>
              <input type="date" id="to_date" name="to_date" class="form-control" value="<?php echo htmlspecialchars($to_ft); ?>">
            </div>
            <div class="form-group" >
              <div class = "buttonGroup">
                  <button type="submit" class="btn btn-info">
                    <span class="glyphicon glyphicon-search"></span> Filter
                  </button>
                  <a href="invoice_list.php" class="btn btn-warning">
                    <span class="glyphicon glyphicon-refresh"></span> Clear
                  </a>
                </div>
            </div>
          </form>
           <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th class="text-center" style="width: 50px;">#</th>
              <th>Invoice Number</th>
              <th>Customer Name</th>
              <th>Phone Number</th>
              <th>Total Amount</th>
              <th>Date</th>
              <th style="width: 180px;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php
            // Build invoice query with optional filters
            $where_clauses = [];

            if (!empty($search)) {
                $like = $db->escape('%' . $search . '%');
                $where_clauses[] = "(s.invoice_number LIKE '{$like}' OR s.name LIKE '{$like}')";
            }

            if (!empty($from_ft) && !empty($to_ft)) {
                $from_dt = $from_ft . ' 00:00:00';
                $to_dt   = $to_ft . ' 23:59:59';
                $where_clauses[] = "(s.created_at BETWEEN '{$from_dt}' AND '{$to_dt}')";
            }

            $where_sql = '';
            if (!empty($where_clauses)) {
                $where_sql = 'WHERE ' . implode(' AND ', $where_clauses);
            }

            // Get all unique invoices with their details (with filters applied)
            $invoice_sql = "SELECT DISTINCT s.invoice_number, s.name, s.pNumber, s.created_at, 
                           SUM(s.total) as total_amount
                           FROM sales s
                           {$where_sql}
                           GROUP BY s.invoice_number, s.name, s.pNumber, s.created_at
                           ORDER BY s.created_at DESC";

            $invoice_result = $db->query($invoice_sql);
            $counter = 1;

            if ($invoice_result && $db->num_rows($invoice_result) > 0) {
                while ($invoice = $db->fetch_assoc($invoice_result)) {
                    echo "<tr>";
                    echo "<td class='text-center'>" . $counter . "</td>";
                    echo "<td>" . htmlspecialchars($invoice['invoice_number']) . "</td>";
                    echo "<td>" . htmlspecialchars($invoice['name']) . "</td>";
                    echo "<td>" . htmlspecialchars($invoice['pNumber']) . "</td>";
                    echo "<td>LKR " . number_format($invoice['total_amount'], 2) . "</td>";
                    echo "<td>" . date('Y-m-d H:i', strtotime($invoice['created_at'])) . "</td>";
                    echo "<td>";
                    echo "<div class='action-buttons'>";

                    // View/download invoice
                    echo "<a href='generate_invoice.php?invoice_number=" . urlencode($invoice['invoice_number']) . "' class='btn btn-info btn-xs' title='View/Download Invoice'>";
                    echo "<span class='glyphicon glyphicon-eye-open'></span> View";
                    echo "</a>";

                    // Edit invoice - points to edit_invoice.php (implement that file to allow editing)
                    echo "<a href='edit_invoice.php?invoice_number=" . urlencode($invoice['invoice_number']) . "' class='btn btn-warning btn-xs' title='Edit Invoice'>";
                    echo "<span class='glyphicon glyphicon-edit'></span> Edit";
                    echo "</a>";

                    // Delete single invoice (with confirmation)
                    echo "<a href='delete_invoice.php?invoice_number=" . urlencode($invoice['invoice_number']) . "' class='btn btn-danger btn-xs' title='Delete Invoice' onclick=\"return confirm('Delete invoice " . htmlspecialchars($invoice['invoice_number']) . "? This cannot be undone.');\">";
                    echo "<span class='glyphicon glyphicon-trash'></span> Delete";
                    echo "</a>";

                    echo "</div>";
                    echo "</td>";
                    echo "</tr>";
                    $counter++;
                }
            } else {
                echo "<tr><td colspan='7' class='text-center'>No invoices found</td></tr>";
            }
            ?>
          </tbody>
        </table>
        </div>

       
        
        <!-- Bulk delete form (by date range) -->
        <div class="bulk-delete-section">
          <div class="">
            <span class="glyphicon glyphicon-warning-sign"></span> Bulk Delete Operations
          </div>
          <form method="post" id="deleteRangeForm" onsubmit="return confirmDeleteRange();">
            <input type="hidden" name="from_date" value="<?php echo htmlspecialchars($from_ft); ?>">
            <input type="hidden" name="to_date" value="<?php echo htmlspecialchars($to_ft); ?>">
            <button type="submit" name="delete_range" class="btn btn-danger" <?php echo ($from_ft && $to_ft) ? '' : 'disabled'; ?>>
              <span class="glyphicon glyphicon-trash"></span> Delete Invoices in Date Range
            </button>
            <small class="help-block">Deletes all invoices where invoice date is between the selected From and To dates. This action cannot be undone.</small>
          </form>
        </div>

      </div>
    </div>
  </div>
</div>

<script>
// confirm bulk delete
function confirmDeleteRange() {
    var from = "<?php echo htmlspecialchars($from_ft); ?>";
    var to   = "<?php echo htmlspecialchars($to_ft); ?>";
    if (!from || !to) {
        alert('Please set both From and To dates before deleting.');
        return false;
    }
    return confirm('Are you sure you want to delete all invoices from ' + from + ' to ' + to + '? This action cannot be undone.');
}
</script>

<?php include_once('layouts/footer.php'); ?>
