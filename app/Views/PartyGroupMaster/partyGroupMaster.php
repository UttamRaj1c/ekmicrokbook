 <?= $this->extend('partials/main') ?>

<?= $this->section('content') ?>


 <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main_background_color extra_margin_main_content_show_all_client">

      <div class="page-content">
        <div class="container-fluid">

          <div class="row ">
            <div class="col">
              <div class="h-100">

<div class="row">
<div class="col-lg-12">
<div class="card">
<div class="card-header">
<h5>Group Category</h5>
</div>
<div class="card-body">
  <div class="row">
    <div class="col-md-3">
      <label>Group Category</label>
    </div>
    <div class="col-md-4">
      <input type="hidden" name="editId" id="editId">
      <input type="text" class="form-control" name="groupCate" id="groupCate" placeholder="Enter Group Category...">
    </div>
    <div class="col-md-5">
      <button type="button" class="btn btn-success" onclick="savePartyGroup()" id="addCategoryBtn">Update Category</button>
    </div>
  </div>

  <div class="row mt-5">
    <div class="col-lg-12">
      <h5>List Of Category</h5>
      
        
          <table class="account-table table align-middle table-nowrap" id="customerTable">
        <thead class="table-white">
          <tr>
            <th><strong>Name</strong></th>
            <th><strong>Action</strong></th>
          </tr>
        </thead>
        <tbody id="clientList"></tbody>
        <?php foreach ($groupData as $data): ?>
    <tr>
        <td><?= esc($data['pt_gr_cate_name']) ?></td>           
        <td>
            <button 
                type="button" 
                onclick="editCategory(<?= esc($data['pt_gr_id']) ?>, '<?= esc(addslashes($data['pt_gr_cate_name'])) ?>')" 
                class="btn btn-sm btn-success edit-btn ">
                Edit
            </button>
            <!-- <button 
                type="button" 
                onclick="deleteCategory(<?= esc($data['pt_gr_id']) ?>)" 
                class="btn btn-sm btn-danger delete-btn">
                Delete
            </button> -->
        </td>
    </tr>
<?php endforeach; ?>

      </table>
      
    
    </div>
  </div>
</div>
<div class="card-footer text-center">
  
</div>
</div>
</div>
</div> <!-- end .h-100-->
</div> <!-- end col -->
</div>

</div>
        <!-- container-fluid -->
</div>
      <!-- End Page-content -->
</div>
    <!-- end main content-->
</div>

<input type="hidden" id="editRowId" value="">



<script type="text/javascript">
  

function savePartyGroup() {
  const cateId = $('#editId').val(); 
  const categoryName = $('#groupCate').val(); 

  $.ajax({
    url: "<?= site_url('/partyGroupSave') ?>",
    type: "POST",
    data: {
      cateId: cateId,
      categoryName: categoryName
    },
    success: function (response) {
      if (response.success) {
        Swal.fire({
          icon: 'success',
          title: 'Saved!',
          text: response.message || 'Group Category Saved Successfully.',
          timer: 1500,
          showConfirmButton: false
        }).then(() => {
          location.reload();
           
        });
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Error!',
          text: response.message || 'Failed to save.',
        });
      }
    },
    error: function (xhr) {
      let message = 'An unexpected error occurred.';
      if (xhr.responseJSON && xhr.responseJSON.message) {
        message = xhr.responseJSON.message;
      } else if (xhr.responseText) {
        message = xhr.responseText;
      }
      Swal.fire({
        icon: 'error',
        title: 'Error!',
        html: message,
        confirmButtonText: 'OK'
      });
    }
  });
}




function editCategory(id, name) {
  $('#groupCate').val(name);
  $('#editId').val(id);
  $('#addCategoryBtn').text('Update Category').removeClass('btn-primary').addClass('btn-success');
}

function deleteCategory(id) {
  Swal.fire({
    title: 'Are you sure?',
    text: "This category will be deleted.",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes, delete it!'
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: "<?= site_url('/deleteGroupCate') ?>",
        type: "POST",
        data: { id: id },
        success: function(response) {
          if (response.success) {
            Swal.fire('Deleted!', response.message, 'success');
            location.reload();
          } else {
            Swal.fire('Error!', response.message, 'error');
          }
        },
        error: function() {
          Swal.fire('Error!', 'Failed to delete.', 'error');
        }
      });
    }
  });
}




</script>
   
 <?= $this->endSection() ?>