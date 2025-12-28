<?php
$page_title = 'Sale Report';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(3);
?>
<?php include_once('layouts/header.php'); ?>
<style>
.page-header-enhanced {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  padding: 20px;
  border-radius: 10px;
  margin-bottom: 18px;
  box-shadow: 0 8px 30px rgba(102,126,234,0.12);
}
.page-header-enhanced h2 { margin:0; font-size:20px; font-weight:700 }
.page-header-enhanced p { margin:6px 0 0; opacity:.95 }

.panel { border:none; border-radius:12px; overflow:hidden; box-shadow:0 6px 24px rgba(16,24,40,0.04) }
.panel-heading { background:linear-gradient(135deg, #667eea 0%, #764ba2 100%); color:#fff; padding:16px 20px; font-weight:600 }
.panel-body { padding:18px; background:#fff }

.form-group label { font-weight:700; color:#2c3e50; margin-bottom:8px }
.form-control { border-radius:6px; border:1px solid #ddd; padding:10px 12px; transition:all .2s ease }
.form-control:focus { border-color:#667eea; box-shadow:0 0 0 3px rgba(102,126,234,0.1) }

.btn-info { background:linear-gradient(135deg, #4ecdc4 0%, #44a08d 100%); border:none; color:#fff; font-weight:600 }
.btn-info:hover { transform:translateY(-2px); box-shadow:0 6px 15px rgba(78,205,196,0.3) }
</style>

<!-- Page Header -->
<div class="page-header-enhanced">
  <h2><i class="glyphicon glyphicon-list"></i> Sale Management</h2>
  <p>View sales reports by date range. Select dates to filter and generate reports.</p>
</div>

<div class="row">
  <div class="col-md-6">
    <?php echo display_msg($msg); ?>
  </div>
</div>
<div class="row">
  <div class="col-md-6">
    <div class="panel">
      <div class="panel-heading">

      </div>
      <div class="panel-body">
          <form class="clearfix" method="post" action="sale_report_process.php">
            <div class="form-group">
              <label class="form-label">Date Range</label>
                <div class="input-group">
                  <input type="text" class="datepicker form-control" name="start-date" placeholder="From">
                  <span class="input-group-addon"><i class="glyphicon glyphicon-menu-right"></i></span>
                  <input type="text" class="datepicker form-control" name="end-date" placeholder="To">
                </div>
            </div>
            <div class="form-group">
                 <!-- <button type="submit" name="submit" class="btn btn-primary">Generate Report</button> -->
                 <a href="invoice_list.php" class="btn btn-info">
                   <span class="glyphicon glyphicon-file"></span> View Invoices
                 </a>
            </div>
          </form>
      </div>

    </div>
  </div>

</div>
<?php include_once('layouts/footer.php'); ?>
