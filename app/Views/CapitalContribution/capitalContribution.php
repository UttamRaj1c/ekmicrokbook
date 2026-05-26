<?= $this->extend('partials/main') ?>

<?= $this->section('content') ?>

 
    <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main_background_color extra_margin_main_content_show_all_client">

      <div class="page-content">
        <div class="container-fluid">
           <!-- start nav bar 2 -->
          <div class="row ">
            <div class="col">
              <div class="h-100">

               <div  class="col-md-12 d-flex bg-white mb-3 align-items-center px-4">

              <div class="col-md-4">
                <h6><a style="color: #303651;" href="<?= base_url("/clientMasterLLP") ?>">Quick Client</a> /  Capital Contribution</h6>
              </div>

              <div class="col-md-2">
              </div>
              
              <div style="margin-left: 60px;" class="d-flex float-end col-md-6 align-items-cente justify-content-center pb-2">
                 <?= $this->include('partials/director_nav') ?>
               </div>

            </div>

            <?= $this->include('partials/director_nav2') ?>

                <div class="row">
                  <div class="col-lg-12">
                    <div class="card">
                      <div class="card-header">
                        <h5>Capital Contribution</h5>
                      </div>
                      <div class="card-body mt-5 mb-5">
                        
                        <div class="row">
                          <div class="col-md-2">
                            <label for="amount" class="form-label"><strong>Amount</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="hidden" id="capId" name="capId">
                            <input type="number" class="input_color form-control" id="amount" name="amount" placeholder="Enter Amount">
                          </div>
                          <div class="col-md-2">
                            <label for="currentAmount" class="form-label"><strong>Current Amount</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="number" class="input_color form-control" id="currentAmount" name="currentAmount" placeholder="Enter Current Amount">
                          </div>
                        </div>
                      </div>
                     <div class="card-footer">
                      <button type="button" id="capUpdate" onclick="updateCapital()" class="btn btn-success float-end" style="display: none;">Update</button>
                        <button type="button" id="capSave" onclick="saveCapital()" class="btn btn-primary float-end">Save</button>
                      </div>

                    </div><!-- end card -->
                    <!-- end col -->
                  </div>
                  <!-- end col -->
                </div>

                <!-- section-3 -->
                <div class="row">
                  <div class="col-lg-12">
                    <div class="card">
                      <div class="card-header">
                        <h5>List of Capital Contribution</h5>
                      </div>
                        <div class="card-body">
                          
                           <div class="table-responsive table-card">
                                <table class="table align-middle table-nowrap" id="customerTable">
                                  <thead class="table-light">
                                    <tr>
                                      <th></th>
                                      <th class="" data-sort="customer_name">Amount</th>
                                      <th class="" data-sort="email">Current Amount</th>
                                      <th class="" data-sort="action">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody class="list form-check-all">
                                    <?php foreach ($capData as $value): ?>
                                    <tr class="whitw_row">

                                      <td></td>
                                      <td><?= esc($value['amount']) ?></td>
                                      <td><?= esc($value['current_amount']) ?></td>
                                      <td>
                                        <div class="dropdown">
                                          <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown"
                                            aria-expanded="false">
                                            <img width="30px" src="assets/images/menu.png" alt="">
                                          </a>

                                          <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                            <li><button type="button" onclick="editCapital(<?= esc($value['cap_con_id']) ?>, <?= esc($value['amount']) ?>, <?= esc($value['current_amount']) ?>)" class="dropdown-item">Edit</button>
                                            </li>
                                            <li><button type="button" onclick="deleteCapital(<?= esc($value['cap_con_id']) ?>)" class="dropdown-item">Delete</button></li>
                                          </ul>
                                        </div>
                                      </td>
                                    </tr>
                                  
                                   <?php endforeach; ?>
                                  </tbody>
                                </table>
                              </div>
                        </div><!-- end card-body -->
                        <div class="card-footer">
                           <div class="d-flex justify-content-end">
                                  <div class="pagination-wrap hstack gap-2">
                                      <a class="page-item pagination-prev disabled"
                                          href="javascript:void(0);">
                                          Previous
                                      </a>
                                      <ul class="pagination listjs-pagination mb-0"></ul>
                                      <a class="page-item pagination-next" href="javascript:void(0);">
                                          Next
                                      </a>
                                  </div>
                              </div>
                        </div>
                    </div><!-- end card -->
                    <!-- end col -->
                  </div>
                  <!-- end col -->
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

      <script type="text/javascript">
       function saveCapital() {
            const amount = $('#amount').val();
            const currentAmount = $('#currentAmount').val(); 
           

  $.ajax({
    url: "<?php echo site_url('/saveCapital') ?>",
    type: "POST",
    data: {
     amount: amount,
     currentAmount: currentAmount
     
    },
    success: function(response) {
      if (response.success) {
        Swal.fire({
          icon: 'success',
          title: 'Saved!',
          text: response.message || 'Capital Contribution Successfully.',
          timer: 1500,
          showConfirmButton: false
        });
        location.reload();
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Error!',
          text: response.message || 'Failed to create Capital Contribution.',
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

function deleteCapital(capId) {


    Swal.fire({
      title: 'Are you sure?',
      text: "This will Permanently Delete the Capital Contribution.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: "<?php echo site_url('/capitalDetete') ?>",
          type: "POST",
          data: {
            capId: capId
          },
          success: function(response) {
            if (response.success) {
              Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: response.message || 'Deleted successfully.',
                timer: 1500,
                showConfirmButton: false
              });
              location.reload();
            } else {
              Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: response.message || 'Failed to Delete.',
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
    });
  }


  function editCapital(capId, amount, currentAmount) {
  $('#amount').val(amount);
  $('#currentAmount').val(currentAmount);

  document.getElementById('capSave').style.display = 'none';
  document.getElementById('capUpdate').style.display = 'block';

  
  $('#capId').val(capId);
}


function updateCapital() {
  const amount = $('#amount').val();
  const currentAmount = $('#currentAmount').val();
  const capId = $('#capId').val();

  $.ajax({
    url: "<?= site_url('/updateCapital') ?>", // Works if inside PHP file
    type: "POST",
    data: {
      capId: capId,
      amount: amount,
      currentAmount: currentAmount
    },
    success: function(response) {
      if (response.success) {
        Swal.fire({
          icon: 'success',
          title: 'Update!',
          text: response.message || 'Capital Contribution Updated Successfully.',
          timer: 1500,
          showConfirmButton: false
        }).then(() => location.reload());
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Error!',
          text: response.message || 'Failed to Update Capital Contribution.'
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




     </script>


<?= $this->endSection() ?>
