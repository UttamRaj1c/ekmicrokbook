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
            <div class="row mt-5">
            <div class="col-lg-12 mt-5">
              <div class="card">
                <div class="card-header align-items-center ">
                  <div class="flex-grow-1 ">
                    <h5>Update Compliance Creation</h5>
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
                               <input type="hidden" id="comp_id" id="comp_id" value="<?= esc($data['cc_comp_id']) ?>">
                              <input type="text" id="comp_name" id="comp_name" class="input_color form-control" value="<?= esc($data['cc_comp_name']) ?>" placeholder="Enter Compliance Name">
                            </div>
                             <div class="col-md-2">
                              <label class="form-label mb-0"><strong>Category</strong></label>
                            </div>
                            <div class="col-md-4">
                             <select id="category"  class="form-select input_color" name="category">
                             <option value="" disabled <?= empty($data['cl_comp_m_id']) ? 'selected' : '' ?>>Select Category</option>
                               <?php if (!empty($compData)): ?>
                               <?php foreach ($compData as $value): ?>
                                 <option value="<?= esc($value['cl_comp_m_id']) ?>" 
                                  <?= ($value['cl_comp_m_id'] == ($data['cl_comp_m_id'] ?? '')) ? 'selected' : '' ?>>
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
                              <select id="dayInput"  name="day" class="input_color form-select">
                              <option disabled <?= !isset($data['cc_filling_day']) ? 'selected' : '' ?>>Select Date</option>
                                <?php
                                 for ($i = 1; $i <= 31; $i++) {
                                 $selected = ($data['cc_filling_day'] ?? '') == $i ? 'selected' : '';
                                 echo "<option value=\"$i\" $selected>$i</option>";
                                 }
                                 ?>
                            </select>
                            </div>
                            <div class="col-md-2">
                              <select id="month"  name="month" class="input_color form-select">
                              <option disabled <?= !isset($data['cc_filling_month']) ? 'selected' : '' ?>>Select Month</option>
                                <?php
                                $months = [
                                1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                                5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                                9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
                                  ];
                                  foreach ($months as $key => $label) {
                                   $selected = ($data['cc_filling_month'] ?? '') == $key ? 'selected' : '';
                                    echo "<option value=\"$key\" $selected>$label</option>";
                                   }
                                ?>
                               </select>
                            </div>

                           
                          </div>    
                      </div>
                  </div>
                </div><!-- end card-body -->
                <div class="card-footer">
                   <div class="text-center">
                    <button type="button" onclick="updateComplianceCreation()" class="btn btn-primary">Update</button>
                    <button type="button" class="btn btn-light">Cancel</button>
                  </div>
                </div>
              </div><!-- end card -->
            </div>
          </div>
            <!--end row-->


           
            </div>
      <!-- End Page-content -->
    </div>
    <!-- end main content-->
    <script src="<?= base_url('assets/libs/choices.js/public/assets/scripts/choices.min.js') ?>"></script>
     <script type="text/javascript">


  function updateComplianceCreation() {
  const compId = $('#comp_id').val();
  const name = $('#comp_name').val();
  const category = $('#category').val(); 
  const day = $('#dayInput').val();
  const month = $('#month').val();

  $.ajax({
    url: "<?php echo site_url('/updateComplianceCreation') ?>",
    type: "POST",
    data: {
      compId: compId,
      name: name,
      category: category, 
      day: day,
      month: month,
    },
    success: function(response) {
      if (response.success) {
        Swal.fire({
          icon: 'success',
          title: 'Updated!',
          text: response.message || 'Compliance Creation updated successfully.',
          timer: 1500,
          showConfirmButton: false
        });

        setTimeout(() => {
          window.location.href = "<?= base_url('/complianceCreation') ?>";
        }, 1600); 
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Error!',
          text: response.message || 'Failed to update compliance.',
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
