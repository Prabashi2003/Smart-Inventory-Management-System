<?php
  $page_title = 'All Group';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(1);
  $all_groups = find_all('user_groups');
  //extra add prabashi 
  $msg = $session->msg();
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

.table thead tr { background:linear-gradient(135deg, #667eea 0%, #764ba2 100%); color:#fff }
.table thead th { border:none; padding:12px 10px; font-weight:700; font-size:13px }
.table tbody tr { transition:all .15s ease }
.table tbody tr:hover { background:#fbfcff }
.table tbody td { padding:12px 10px }

.label { padding:4px 10px; border-radius:18px; font-weight:700; display:inline-block }
.label-success { background:linear-gradient(135deg, #4caf50 0%, #43a047 100%); color:#fff }
.label-danger { background:linear-gradient(135deg, #f44336 0%, #e53935 100%); color:#fff }

.btn-info { background:linear-gradient(135deg, #4ecdc4 0%, #44a08d 100%); border:none; color:#fff; font-weight:600 }
.btn-info:hover { transform:translateY(-2px); box-shadow:0 6px 15px rgba(78,205,196,0.3) }

.btn-warning { background:linear-gradient(135deg, #ffc107 0%, #ff9800 100%); color:#fff }
.btn-danger { background:linear-gradient(135deg, #f44336 0%, #e53935 100%); color:#fff }
</style>

<!-- Page Header -->
<div class="page-header-enhanced">
  <h2><i class="glyphicon glyphicon-folder-open"></i> User Groups Management</h2>
  <p>Manage user groups and their access levels.</p>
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
        <span class="glyphicon glyphicon-th"></span>
        <span>Groups</span>
     </strong>
       <a href="add_group.php" class="btn btn-info pull-right btn-sm"> Add New Group</a>
    </div>
     <div class="panel-body">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th class="text-center" style="width: 50px;">#</th>
            <th>Group Name</th>
            <th class="text-center" style="width: 20%;">Group Level</th>
            <th class="text-center" style="width: 15%;">Status</th>
            <th class="text-center" style="width: 100px;">Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach($all_groups as $a_group): ?>
          <tr>
           <td class="text-center"><?php echo count_id();?></td>
           <td><?php echo remove_junk(ucwords($a_group['group_name']))?></td>
           <td class="text-center">
             <?php echo remove_junk(ucwords($a_group['group_level']))?>
           </td>
           <td class="text-center">
           <?php if($a_group['group_status'] === '1'): ?>
            <span class="label label-success"><?php echo "Active"; ?></span>
          <?php else: ?>
            <span class="label label-danger"><?php echo "Deactive"; ?></span>
          <?php endif;?>
           </td>
           <td class="text-center">
             <div class="btn-group">
                <a href="edit_group.php?id=<?php echo (int)$a_group['id'];?>" class="btn btn-xs btn-warning" data-toggle="tooltip" title="Edit">
                  <i class="glyphicon glyphicon-pencil"></i>
               </a>
                <a href="delete_group.php?id=<?php echo (int)$a_group['id'];?>" class="btn btn-xs btn-danger" data-toggle="tooltip" title="Remove">
                  <i class="glyphicon glyphicon-remove"></i>
                </a>
                </div>
           </td>
          </tr>
        <?php endforeach;?>
       </tbody>
     </table>
     </div>
    </div>
  </div>
</div>
  <?php include_once('layouts/footer.php'); ?>
