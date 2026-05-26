<?= $this->extend('partials/main') ?>

<?= $this->section('content') ?>

 
   <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main_background_color extra_margin_main_content_show_all_client">

      <div class="page-content">
          <div class="container-fluid">

           

           <div class="row mb-4">
  <div class="col-lg-12">
    <nav class="navbar3 text-center">
      <ul>
        <li class="nav-item">
          <a class="nav-link menu-link" href="#" role="button">
            <i class="ri-id-card-line"></i> <span>About Us</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link menu-link" href="#" role="button">
            <i class="ri-id-card-line"></i> <span>Our Team</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link menu-link" href="#" role="button">
            <i class="ri-id-card-line"></i> <span>Services</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link menu-link" href="#" role="button">
            <i class="ri-id-card-line"></i> <span>Knowledge</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link menu-link" href="#" role="button">
            <i class="ri-id-card-line"></i> <span>Check List</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link menu-link" href="#" role="button">
            <i class="ri-id-card-line"></i> <span>Updates</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link menu-link" href="#" role="button">
            <i class="ri-id-card-line"></i> <span>Procedures</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link menu-link" href="#" role="button">
            <i class="ri-id-card-line"></i> <span>Formats</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link menu-link" href="#" role="button">
            <i class="ri-id-card-line"></i> <span>Career</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link menu-link" href="#" role="button">
            <i class="ri-id-card-line"></i> <span>Contact Us</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link menu-link" href="#" role="button">
            <i class="ri-id-card-line"></i> <span>Open Query</span>
          </a>
        </li>

      </ul>
    </nav>
  </div>
</div>
 
            <!--start row-->
            <div class="row mt-4">
            <div class="col-lg-12">
              <div class="card">
                <div class="card-header align-items-center ">
                  <div class="flex-grow-1 ">
                    <h5>Create Compliance Creation</h5>
                  </div>
                </div>
                <div class="card-body">
                  <!-- Tab panes -->
                  <div class="tab-content text-muted">
                      <div class="live-preview">
                          <!-- Single Row Format: Label + Input -->
                          <div class="row align-items-center mb-3">
                            <div class="col-md-2">
                              <label class="form-label mb-0"><strong>Compliance Name</strong></label>
                            </div>
                            <div class="col-md-4">
                              <input type="text" id="comp_name" id="comp_name" class="input_color form-control" placeholder="Enter Compliance Name">
                            </div>
                             <div class="col-md-2">
                              <label class="form-label mb-0"><strong>Category</strong></label>
                            </div>
                            <div class="col-md-4">
                             <select id="category" data-choices class="form-select input_color" name="category">
                             <option value="" selected disabled>Select Category</option>
                               <?php if (!empty($compData)): ?>
                               <?php foreach ($compData as $value): ?>
                               <option value="<?= esc($value['cl_comp_m_id']) ?>">
                               <?= esc($value['cl_comp_name']) ?>
                               </option>
                               <?php endforeach; ?>
                               <?php endif; ?>
                               </select>

                            </div>
                          </div>
                    
                          <div class="row align-items-center mb-3">
                            <div class="col-md-2">
                              <label class="form-label mb-0"><strong>Filling Date</strong></label>
                            </div>
                            <div class="col-md-2">
                              <select id="dayInput" data-choices name="dayInput" class="input_color form-select">
                                <option selected disabled>Select Date</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                                <option value="6">6</option>
                                 <option value="7">7</option>
                            <option value="8">8</option>
                            <option value="9">9</option>
                            <option value="10">10</option>
                            <option value="11">11</option>
                            <option value="12">12</option>
                            <option value="13">13</option>
                            <option value="14">14</option>
                            <option value="15">15</option>
                            <option value="16">16</option>
                            <option value="17">17</option>
                            <option value="18">18</option>
                            <option value="19">19</option>
                            <option value="20">20</option>
                            <option value="21">21</option>
                            <option value="22">22</option>
                            <option value="23">23</option>
                            <option value="24">24</option>
                            <option value="25">25</option>
                            <option value="26">26</option>
                            <option value="27">27</option>
                            <option value="28">28</option>
                            <option value="29">29</option>
                            <option value="30">30</option>
                            <option value="31">31</option>
                          </select>
                            </div>
                            <div class="col-md-2">
                              <select id="month" data-choices name="month" class="input_color form-select">
                            <option selected disabled>Select Month</option>
                            <option value="1">January</option>
                            <option value="2">February</option>
                            <option value="3">March</option>
                            <option value="4">April</option>
                            <option value="5">May</option>
                            <option value="6">June</option>
                            <option value="7">July</option>
                            <option value="8">August</option>
                            <option value="9">September</option>
                            <option value="10">October</option>
                            <option value="11">November</option>
                            <option value="12">December</option>
                          </select>
                            </div>

                           
                          </div>    
                      </div>
                  </div>
                </div><!-- end card-body -->
                <div class="card-footer">
                   <div class="text-center">
                    <button type="button" onclick="saveComplianceCreation()" class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-light">Cancel</button>
                  </div>
                </div>
              </div><!-- end card -->
            </div>
          </div>
            <!--end row-->


            <div class="row">
              <div class="col-lg-12">
                  <div class="card">
                      <div class="card-header">
                          <h5>List of Compliance</h5>
                      </div>
                      <div class="card-body">
                          <!-- <div class="listjs-table" id="customerList"> -->

                              <div class="table-responsive table-card mt-3 mb-1">
                                  <table class="table align-middle table-nowrap" id="customerTable">
                                      <thead class="table-light">
                                          <tr>
                                              <th scope="col" style="width: 50px;">
                                                  <div class="form-check">
                                                      <input class="form-check-input" type="checkbox"
                                                          id="checkAll" value="option">
                                                  </div>
                                              </th>
                                              <th>Compliance Name</th>
                                              
                                              <th>Filling Date</th>
                                              <th>Compliance Category</th>
                                              <th>Action</th>
                                          </tr>
                                      </thead>
                                      <tbody class="list form-check-all">
                                   
                                     

<?php foreach ($data as $value): ?>
<tr class="whitw_row">
    <th scope="row">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="chk_child" value="option1">
        </div>
    </th>
    <td><?= esc($value['cc_comp_name']) ?></td>

    <td>
        <?php
            $day = str_pad($value['cc_filling_day'], 2, '0', STR_PAD_LEFT);
            $month = str_pad($value['cc_filling_month'], 2, '0', STR_PAD_LEFT);
            $year = date('Y');
            $date = DateTime::createFromFormat('d-m-Y', "$day-$month-$year");
            echo $date ? $date->format('d F Y') : '-';
        ?>
    </td>

    <td><?= esc($value['cl_comp_name'] ?? 'Unknown') ?></td>

    <td>
        <div class="dropdown">
            <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown" aria-expanded="false">
                <img width="30px" src="assets/images/menu.png" alt="">
            </a>

            <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
             
             
                <li><a class="dropdown-item" href="<?= base_url('complianceCreationEdit/'.$value['cc_comp_id']) ?>">Edit</a></li>
                <li><button type="button" class="dropdown-item" onclick="deleteCompliance(<?= esc($value['cc_comp_id']) ?>)">Delete</button></li>
            </ul>
        </div>
    </td>
</tr>
<?php endforeach; ?>
                                      </tbody>
                                  </table>
                                  <div class="noresult" style="display: none">
                                      <div class="text-center">
                                          <lord-icon src="https://cdn.lordicon.com/msoeawqm.json"
                                              trigger="loop"
                                              colors="primary:#121331,secondary:#08a88a"
                                              style="width:75px;height:75px"></lord-icon>
                                          <h5 class="mt-2">Sorry! No Result Found</h5>
                                          <p class="text-muted mb-0">We've searched more than 150+
                                              Orders We did not find any orders for you search.</p>
                                      </div>
                                  </div>
                              </div>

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
                          <!-- </div> -->
                      </div><!-- end card -->
                  </div>
                  <!-- end col -->
              </div>
              <!-- end col -->
          </div>
            
            </div>
      <!-- End Page-content -->
    </div>
    <!-- end main content-->
     <script type="text/javascript">
       function saveComplianceCreation() {
  const name = $('#comp_name').val();
  const category = $('#category').val(); 
  const day = $('#dayInput').val();
  const month = $('#month').val();

  $.ajax({
    url: "<?php echo site_url('/addComplianceCreation') ?>",
    type: "POST",
    data: {
      name: name,
      category: category, 
      day: day,
      month: month,
    },
    success: function(response) {
      if (response.success) {
        Swal.fire({
          icon: 'success',
          title: 'Saved!',
          text: response.message || 'Compliance Creation Successfully.',
          timer: 1500,
          showConfirmButton: false
        });
        location.reload();
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Error!',
          text: response.message || 'Failed to create Compliance.',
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


function deleteCompliance(compId) {


    Swal.fire({
      title: 'Are you sure?',
      text: "This will Permanently Delete the Compliance Creation.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: "<?php echo site_url('/complianceCreationDetete') ?>",
          type: "POST",
          data: {
            compId: compId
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





     </script>


<?= $this->endSection() ?>
