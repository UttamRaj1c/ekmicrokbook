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
        <h5>Add Group Sub Category</h5>
      </div>

      <div class="card-body">
        <div class="row">
          <div class="col-md-2">
            <label for="category"  class="form-label"><strong>Group Category</strong></label>
          </div>
          <div class="col-md-3">
            <select class="form-control select_drop"   name="category" id="category">
              <option value="">Select Group Category</option>
              <?php foreach ($groupCateData as $data): ?>
                <option value="<?= esc($data['pt_gr_id']) ?>">
                  <?= esc($data['pt_gr_cate_name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-2">
            <label for="sub_category" class="form-label"><strong>Group Sub Category</strong></label>
          </div>
          <div class="col-md-3">
            <input type="hidden" name="editId" id="editId">
            <input type="text" class="form-control" name="sub_category" id="sub_category" placeholder="Enter Group Sub Category">
          </div>
          <div class="col-md-2">
            <button type="button" onclick="savePartyGroupSub()" id="addCategoryBtn" class="btn btn-primary custom_btn_height w-100">Add Sub Category</button>
          </div>
        </div>

        <!-- Sub Category List -->
        <div class="row mt-5">
          <div class="col-lg-12">
            <h5>List Of Sub Category</h5>
            <table class="account-table table align-middle table-nowrap" id="customerTable">
              <thead class="table-light">
                <tr>
                  <th>Group Category</th>
                  <th>Sub Category</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody id="clientList">
                <?php foreach ($subGroupData as $data): ?>
                  <tr>
                    <td><?= esc($data['pt_gr_cate_name']) ?></td>
                    <td><?= esc($data['pt_gr_sub_name']) ?></td>
                    <td>
                      <button type="button"
                        onclick="editCategory(
                          <?= esc($data['pt_gr_sub_id']) ?>,
                          <?= esc($data['pt_gr_id']) ?>,
                          '<?= esc(addslashes($data['pt_gr_sub_name'])) ?>')"
                        class="btn btn-sm btn-success">
                        Edit
                      </button>
                      <button type="button"
                        onclick="deleteCategory(<?= esc($data['pt_gr_sub_id']) ?>)"
                        class="btn btn-sm btn-danger">
                        Delete
                      </button>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="card-footer text-center">
        <!-- Footer actions if needed -->
      </div>
    </div>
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
<script src="<?= base_url('assets/libs/choices.js/public/assets/scripts/choices.min.js') ?>"></script>
<script type="text/javascript">

  $(document).ready(function () {
    const selectedId = localStorage.getItem('selectedCategoryId');
    if (selectedId) {
      $('#category').val(selectedId);
      localStorage.removeItem('selectedCategoryId');
    }
  });



function savePartyGroupSub() {
  const subCateId = $('#editId').val(); 
  const category = $('#category').val(); 
  const subCategory = $('#sub_category').val();
  
  $.ajax({
    url: "<?= site_url('/savePartyGroupSub') ?>",
    type: "POST",
    data: {
      subCateId: subCateId,
      category: category,
      subCategory: subCategory
    },
    success: function(response) {
      if (response.success) {
        // Store selected category ID to persist after reload
        localStorage.setItem('selectedCategoryId', category);

        Swal.fire({
          icon: 'success',
          title: 'Saved!',
          text: response.message || 'Sub Group Category Saved Successfully.',
          timer: 1500,
          showConfirmButton: false
        }).then(() => {
          location.reload(); // reload to reflect changes
        });
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Error!',
          text: response.message || 'Failed to save.',
        });
      }
    },
    error: function(xhr) {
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


function editCategory(id, group, name) {
  $('#category').val(group);
  $('#sub_category').val(name);
  $('#editId').val(id);
  $('#addCategoryBtn')
    .text('Update Sub Category')
    .removeClass('btn-primary')
    .addClass('btn-success');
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
        url: "<?= site_url('/deleteGroupSubCate') ?>",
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