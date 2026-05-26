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
                          <h5>Add Compliance Master</h5>
                        </div>
                        <div class="card-body">

                          <div class="row align-items-center mb-3">
                            <div class="col-md-3">
                              <label class="form-label mb-0"><strong>Name of Compliance</strong></label>
                            </div>
                            <div class="col-md-3">
                              <input type="text" class="input_color form-control" placeholder="Name of Compliance" name="comp_name" id="comp_name">
                            </div>
                            <div class="col-md-3">
                              <label class="form-label mb-0"><strong>Refer Event for Filing</strong></label>
                            </div>
                            <div class="col-md-3">
                              <input type="text" class="input_color form-control" placeholder="Refer Event for Filing" name="refer_e_f_filling" id="refer_e_f_filling">
                            </div>
                          </div>

                          <div class="row align-items-center mb-3">
                            <div class="col-md-3">
                              <label class="form-label mb-0"><strong>Purpose</strong></label>
                            </div>
                            <div class="col-md-3">
                              <input type="text" class="input_color form-control" placeholder="Purpose" name="purpose" id="purpose">
                            </div>
                            <div class="col-md-3">
                              <label class="form-label mb-0"><strong>Time Line</strong></label>
                            </div>
                            <div class="col-md-3">
                              <input type="number" class="input_color form-control" placeholder="Time Line" name="timeline" id="timeline">
                            </div>
                          </div>

                          <div class="row">
                            <div class="col-md-3">
                              <label class="form-label mb-0"><strong>Category</strong></label>
                            </div>
                            <div class="col-md-3">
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
                            <div class="col-md-3">
                              <label class="form-label mb-0"><strong>Applicable for</strong></label>
                            </div>
                            <div class="col-md-3">
                              <ul>
                                <li>  
                                 <input type="checkbox" id="private_limited" name="csm_m_private_limited">
                                  <label for="checkbox1">Private Limited</label>
                                </li>
                                <li>
                                  <input type="checkbox" id="public_limited" name="csm_m_public_limited">
                                  <label for="checkbox2">Public Limited</label>
                                </li>
                                <li>
                                 <input type="checkbox" id="opc" name="csm_m_opc">
                                  <label for="checkbox3">OPC</label>
                                </li>
                                <li>
                                 <input type="checkbox" id="small_company" name="csm_m_small_compnay">
                                  <label for="checkbox4">Small Company</label>
                                </li>
                                <li>
                                 <input type="checkbox" id="listed" name="csm_m_listed">
                                  <label for="checkbox5">Listed</label>
                                </li>
                                <li>
                                  <input type="checkbox" id="nidhi" name="csm_m_nidhi">
                                  <label for="checkbox6">Nidhi</label>
                                </li>
                                <li>
                                 <input type="checkbox" id="nbfc" name="csm_m_nbfc">
                                  <label for="checkbox7">NBFC</label>
                                </li>
                                <li>
                                  <input type="checkbox" id="llp" name="csm_m_llp">
                                  <label for="checkbox8">LLP</label>
                                </li>
                              </ul>
                            </div>
                          </div>


                  
                        </div>
                        <div class="card-footer text-center">
                            <button type="button" onclick="saveCompliance()" class="btn btn-primary">Save</button>
                          </div>
                      </div><!-- end card -->
                      <!-- end col -->
                    </div>
                    <!-- end col -->
                  </div>
                   <div class="row">
                    <div class="col-lg-12">
                      <div class="card">
                         <div class="card-header">
                          <h5>List of Compliance Master</h5>
                        </div>
                        <div class="card-body" style="overflow: scroll !important;">
                          <table class="table align-middle table-nowrap" id="customerTable" >
                              <thead class="table-light">

                                      <tr>
                                        <th >Name of Compliance</th>
                                        <th >Refer Event for Filing</th>
                                        <th >Purpose</th>
                                        <th >Time Line</th>
                                        <th >Category</th>
                                         <th >Private Limited</th>
                                        <th >Public Limited</th>
                                        <th >OPC</th>
                                        <th >Small Company</th>
                                        <th >Listed</th>
                                        <th >Nidhi</th>
                                        <th >NBFC</th>
                                        <th >LLP</th>
                                        <th >Action</th>
                                      </tr>


                                    </thead>
                                    <tbody class="list form-check-all">
                                   <?php foreach ($complianceData as $value): ?>
<tr class="whitw_row">
  <td><?= esc($value['csm_m_name']) ?></td>
  <td><?= esc($value['csm_m_r_f_filling']) ?></td>
  <td><?= esc($value['csm_m_purpose']) ?></td>
  <td><?= esc($value['csm_m_timeline']) ?>Days</td>
  <td><?= esc($value['cl_comp_name']) ?></td>
  
  <!-- Show True/False instead of 1/0 -->
  <td><?= $value['csm_m_private_limited'] ? 'Checked' : 'Unchecked' ?></td>
  <td><?= $value['csm_m_public_limited'] ?  'Checked' : 'Unchecked' ?></td>
  <td><?= $value['csm_m_opc'] ?  'Checked' : 'Unchecked' ?></td>
  <td><?= $value['csm_m_small_compnay'] ?  'Checked' : 'Unchecked' ?></td>
  <td><?= $value['csm_m_listed'] ?  'Checked' : 'Unchecked' ?></td>
  <td><?= $value['csm_m_nidhi'] ?  'Checked' : 'Unchecked' ?></td>
  <td><?= $value['csm_m_nbfc'] ?  'Checked' : 'Unchecked' ?></td>
  <td><?= $value['csm_m_llp'] ?  'Checked' : 'Unchecked' ?></td>

  <td>
    <div class="dropdown">
      <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown" aria-expanded="false">
        <img width="30px" src="assets/images/menu.png" alt="">
      </a>
      <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
        <li><a class="dropdown-item" href="<?= base_url('editComplianceSetup/'.$value['csm_m_id']) ?>">Edit</a></li>
        <li><button type="button" onclick="deleteComplianceSetup(<?= esc($value['csm_m_id']) ?>)" class="dropdown-item" >Delete</button></li>
      </ul>
    </div>
  </td>
</tr>
<?php endforeach; ?>

                                    </tbody>
                                  </table>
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
      
 function saveCompliance() {
  const formData = {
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
    url: "<?= base_url('saveComplianceSetup') ?>",
    type: "POST",
    data: formData,
    dataType: 'json',
    success: function(response) {
      if (response.status === 'success') {
        Swal.fire({
          icon: 'success',
          title: 'Saved!',
          text: response.message || 'Compliance saved successfully.',
          timer: 1500,
          showConfirmButton: false
        });

        // Reload after slight delay
        setTimeout(() => {
          location.reload();
        }, 1600);

      } else {
        Swal.fire('Error!', response.message || 'Something went wrong.', 'error');
      }
    },
    error: function(xhr) {
      Swal.fire('Error!', xhr.responseText || 'AJAX request failed.', 'error');
    }
  });
}


function deleteComplianceSetup(compId) {


    Swal.fire({
      title: 'Are you sure?',
      text: "This will permanently delete the Compliance Master.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: "<?php echo site_url('/deleteComplianceSetup') ?>",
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

              
              showGstDetails(response.clientId);
              
            } else {
              Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: response.message || 'Failed to delete.',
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
