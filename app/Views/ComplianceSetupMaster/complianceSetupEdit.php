<?= $this->extend('partials/main') ?>

<?= $this->section('content') ?>

 
   <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main_background_color extra_margin_main_content_show_all_client">

      <div class="page-content">
        <div class="container-fluid">

          <div class="row">
            <div class="col">

              <div class="h-100">
                
                <!--end row-->
               
                <!--end row-->
                  <div class="row">
                    <div class="col-lg-12">
                      <div class="card">
                        <div class="card-header">
                          <h5>Update Compliance Master</h5>
                        </div>
                        <div class="card-body">

                          <div class="row align-items-center mb-3">
                            <div class="col-md-3">
                              <label class="form-label mb-0"><strong>Name of Compliance</strong></label>
                            </div>
                            <div class="col-md-3">
                              <input type="hidden" name="comp_name_id" id="comp_name_id" value="<?= esc($complianceData['csm_m_id']) ?>">
                              <input type="text" class="input_color form-control" placeholder="Name of Compliance" name="comp_name" id="comp_name" value="<?= esc($complianceData['csm_m_name']) ?>">

                            </div>
                            <div class="col-md-3">
                              <label class="form-label mb-0"><strong>Refer Event for Filing</strong></label>
                            </div>
                            <div class="col-md-3">
                              <input type="text" class="input_color form-control" placeholder="Refer Event for Filing" name="refer_e_f_filling" id="refer_e_f_filling" value="<?= esc($complianceData['csm_m_r_f_filling']) ?>">
                            </div>
                          </div>

                          <div class="row align-items-center mb-3">
                            <div class="col-md-3">
                              <label class="form-label mb-0"><strong>Purpose</strong></label>
                            </div>
                            <div class="col-md-3">
                              <input type="text" class="input_color form-control" placeholder="Purpose" name="purpose" id="purpose" value="<?= esc($complianceData['csm_m_purpose']) ?>">
                            </div>
                            <div class="col-md-3">
                              <label class="form-label mb-0"><strong>Time Line</strong></label>
                            </div>
                            <div class="col-md-3">
                              <input type="text" class="input_color form-control" placeholder="Time Line" name="timeline" id="timeline" value="<?= esc($complianceData['csm_m_timeline']) ?>">
                            </div>
                          </div>

                          <div class="row">
                            <div class="col-md-3">
                              <label class="form-label mb-0"><strong>Category</strong></label>
                            </div>
                            <div class="col-md-3">
                               <select id="category" class="form-select input_color" name="category">
                             <option value="" selected disabled>Select Category</option>
                              <?php if (!empty($compData)): ?>
                               <?php foreach ($compData as $value): ?>
                                <option value="<?= esc($value['cl_comp_m_id']) ?>" 
                                  <?= isset($complianceData['pt_gr_id']) && $complianceData['pt_gr_id'] == $value['cl_comp_m_id'] ? 'selected' : '' ?>>
                                    <?= esc($value['cl_comp_name']) ?>
                                   </option>
                                   <?php endforeach; ?>
                                   <?php endif; ?>

                               </select>
                            </div>
                            <div class="col-md-3">
                              <label class="form-label mb-0"><strong>Applicable for</strong></label>
                            </div>
                           <div class="col-md-3">
  <ul>
    <li>  
      <input type="checkbox" id="private_limited" name="csm_m_private_limited" <?= !empty($complianceData['csm_m_private_limited']) ? 'checked' : '' ?>>
      <label for="private_limited">Private Limited</label>
    </li>
    <li>
      <input type="checkbox" id="public_limited" name="csm_m_public_limited" <?= !empty($complianceData['csm_m_public_limited']) ? 'checked' : '' ?>>
      <label for="public_limited">Public Limited</label>
    </li>
    <li>
      <input type="checkbox" id="opc" name="csm_m_opc" <?= !empty($complianceData['csm_m_opc']) ? 'checked' : '' ?>>
      <label for="opc">OPC</label>
    </li>
    <li>
      <input type="checkbox" id="small_company" name="csm_m_small_compnay" <?= !empty($complianceData['csm_m_small_compnay']) ? 'checked' : '' ?>>
      <label for="small_company">Small Company</label>
    </li>
    <li>
      <input type="checkbox" id="listed" name="csm_m_listed" <?= !empty($complianceData['csm_m_listed']) ? 'checked' : '' ?>>
      <label for="listed">Listed</label>
    </li>
    <li>
      <input type="checkbox" id="nidhi" name="csm_m_nidhi" <?= !empty($complianceData['csm_m_nidhi']) ? 'checked' : '' ?>>
      <label for="nidhi">Nidhi</label>
    </li>
    <li>
      <input type="checkbox" id="nbfc" name="csm_m_nbfc" <?= !empty($complianceData['csm_m_nbfc']) ? 'checked' : '' ?>>
      <label for="nbfc">NBFC</label>
    </li>
    <li>
      <input type="checkbox" id="llp" name="csm_m_llp" <?= !empty($complianceData['csm_m_llp']) ? 'checked' : '' ?>>
      <label for="llp">LLP</label>
    </li>
  </ul>
</div>

                          </div>


                  
                        </div>
                        <div class="card-footer text-center">
                            <button type="button" onclick="updateCompliance()" class="btn btn-primary">Update</button>
                          </div>
                      </div><!-- end card -->
                      <!-- end col -->
                    </div>
                    <!-- end col -->
                  </div>
              </div> <!-- end col -->
            </div>

          </div>
          <!-- container-fluid -->
        </div>
        <!-- End Page-content -->

       
      </div>
      <!-- end main content-->
    </div>
    <!-- END layout-wrapper -->


    <script type="text/javascript">
      
 function updateCompliance() {
  const formData = {
    csm_m_id: $('#comp_name_id').val(),
    csm_m_name: $('#comp_name').val(),
    csm_m_r_f_filling: $('#refer_e_f_filling').val(),
    csm_m_purpose: $('#purpose').val(),
    csm_m_timeline: $('#timeline').val(),
    pt_gr_id: $('#category').val(),
    csm_m_private_limited: $('#private_limited').is(':checked') ? 1 : 0,
    csm_m_public_limited: $('#public_limited').is(':checked') ? 1 : 0,
    csm_m_opc: $('#opc').is(':checked') ? 1 : 0,
    csm_m_small_compnay: $('#small_company').is(':checked') ? 1 : 0,
    csm_m_listed: $('#listed').is(':checked') ? 1 : 0,
    csm_m_nidhi: $('#nidhi').is(':checked') ? 1 : 0,
    csm_m_nbfc: $('#nbfc').is(':checked') ? 1 : 0,
    csm_m_llp: $('#llp').is(':checked') ? 1 : 0
  };

  $.ajax({
    url: "<?= site_url('/updateComplianceSetup') ?>",
    type: "POST",
    data: formData,
    success: function(response) {
      if (response.success) {
        Swal.fire({
          icon: 'success',
          title: 'Updated!',
          text: response.message || 'Compliance Master updated successfully.',
          timer: 1500,
          showConfirmButton: false
        });

        setTimeout(() => {
          window.location.href = "<?= base_url('/complianceSetup') ?>";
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
