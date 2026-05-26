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

                 <div class="col-md-12 d-flex bg-white mb-3 align-items-center px-4">

              <div class="col-md-4">
                <h6><a style="color: #303651;" href="<?= base_url("/clientMastersPartnership") ?>">Quick Client</a> / Partners </h6>
              </div>

              <div class="col-md-2">
              </div>

              <div style="margin-left: 60px;" class="d-flex float-end col-md-6 align-items-cente justify-content-center pb-2">
                <?= $this->include('partials/director_nav') ?>
              </div>

            </div>

            <div class="col-md-12 d-flex bg-white mb-3 align-items-center px-4">

              <div class="col-md-4">
                <h6><a style="color: #303651;" href="<?= base_url("/clientMastersPartnership") ?>">Quick Client</a> / Partners Edit </h6>
              </div>

              <div class="col-md-2">
              </div>

              <div style="margin-left: 60px;" class="d-flex float-end col-md-6 align-items-cente justify-content-center pb-2">
                <?= $this->include('partials/director_nav') ?>
              </div>

            </div>

            <?= $this->include('partials/director_nav2') ?>

                  <!--end col-->

                   <div class="row">
                  <div class="col-lg-12">
                    <div class="card">
                      <div class="card-header">
                        <h5>Update Partners</h5>
                      </div>
                      <div class="card-body">
                        <div class="row align-items-center">
                             <div class="col-sm-2">
                                  <label for="" class="form-label"> Name</label>
                                </div>
                                <div class="col-sm-3">

                                  <select class="form-control extra_class_2" data-choices name="shm_id" id="shm_id">
                                                        <option value="">Select Name</option>
                                                        <?php foreach ($shareholderData as $shareholder) : ?>
                                                            <option value="<?= $shareholder['shm_id']; ?>"
                                                                <?= ($partnerData['shm_id'] == $shareholder['shm_id']) ? 'selected' : '' ?>
                                                                data-name="<?= htmlspecialchars($shareholder['shm_name']); ?>"
                                                                data-nickname="<?= htmlspecialchars($shareholder['shm_nick_name']); ?>"
                                                                data-father="<?= htmlspecialchars($shareholder['shm_father_name']); ?>"
                                                                data-pan="<?= htmlspecialchars($shareholder['shm_pan']); ?>">
                                                                <?= htmlspecialchars($shareholder['shm_name']); ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                </div>
                                 <div class="col-sm-1">
                            <button class="btn btn-primary"><a href="<?= base_url('/shareholderAdd'); ?>">Add</a></button>
                        </div>
                          
                          <div class="col-md-2">
                            <label class="form-label mb-0"><strong>Nick Name</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="hidden" id="paId" name="paId" value="<?= htmlspecialchars($partnerData['llp_p_id'] ?? '') ?>">
                            <input type="text" class="input_color form-control" id="nick_name" name="nick_name"
                            value="<?= htmlspecialchars($partnerData['shm_nick_name'] ?? '') ?>" placeholder="Enter Nick Name">
                          </div>
                        </div>

                         <div class="row align-items-center">
                          <div class="col-md-2">
                            <label for="" class="form-label"><strong>Father</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="text" class="input_color form-control" id="father_name" name="father_name"
                            value="<?= htmlspecialchars($partnerData['shm_father_name'] ?? '') ?>" placeholder="Enter Father Name">
                          </div>
                          <div class="col-md-2">
                            <label class="form-label mb-0"><strong>Folio No.</strong></label>
                          </div>
                          <div class="col-md-4">
                           <input type="number" class="input_color form-control" id="folio_no" name="folio_no"
                           value="<?= htmlspecialchars($partnerData['llp_folio_no']) ?>" placeholder="Enter Folio No.">
                          </div>
                        </div>

                        <div class="row align-items-center">
                          <div class="col-md-2">
                            <label for="" class="form-label"><strong>% of Contribution</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="number" class="input_color form-control" id="contribution" name="contribution"
                            value="<?= htmlspecialchars($partnerData['llp_contribution']) ?>" placeholder="Enter % of Contribution">
                          </div>
                          <div class="col-md-2">
                            <label class="form-label mb-0"><strong>Amt of Contribution</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="text" class="input_color form-control" id="amt_of_contribution" name="amt_of_contribution"
                           value="<?= htmlspecialchars($partnerData['llp_amt_of_contribution']) ?>" placeholder="Enter Amt of Contribution">
                          </div>
                        </div>

                        <div class="row align-items-center">
                          <div class="col-md-2">
                            <label for="" class="form-label"><strong>% of Profit</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="number" class="input_color form-control" id="profit" name="profit"
                            value="<?= htmlspecialchars($partnerData['llp_profit']) ?>" placeholder="Enter % of Profit">
                          </div>
                          <div class="col-md-2">
                            <label class="form-label mb-0"><strong>Date Since</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="date" class="input_color form-control" id="date_since" name="date_since"
                           value="<?= htmlspecialchars($partnerData['llp_date_since']) ?>" placeholder="Enter Date Since">
                          </div>
                        </div>
                      </div>
                       <div class="card-footer mt-5">
                      <div class="text-center">
                        <button type="button" onclick="updatePartner()" class="btn btn-primary">Update</button>
                        
                      </div>
                    </div>
                    </div><!-- end card -->
                   
                    <!-- end col -->
                  </div>
                  <!-- end col -->
                </div>

                
               
                </div>
                <!--end row-->
              </div> <!-- end .h-100-->
            </div> <!-- end col -->
          </div>

        </div>
        <!-- container-fluid -->
      </div>
      <!-- End Page-content -->


      <script type="text/javascript">
       $(document).ready(function() {
    // On change of shm_id dropdown
    $('#shm_id').change(function() {
        setShareholderDetails();
    });

    // On page load (edit mode), set values based on the selected shm_id
    setShareholderDetails();

    function setShareholderDetails() {
        let selectedOption = $('#shm_id').find(':selected');

        let nickName = selectedOption.data('nickname') || '';
        let fatherName = selectedOption.data('father') || '';

        $('#nick_name').val(nickName);
        $('#father_name').val(fatherName);
    }
});




 function updatePartner() {
  const dmId = $('#shm_id').val();
  const paId = $('#paId').val();
  const folioNo = $('#folio_no').val();
  const contribution = $('#contribution').val();
  const amtOfContribution = $('#amt_of_contribution').val();
  const profit = $('#profit').val();
  const dateSince = $('#date_since').val();

  $.ajax({
    url: "<?= site_url('/updatePartner') ?>", 
    type: "POST",
    data: {
      paId: paId,
      dm_id: dmId,
      folio_no: folioNo,
      contribution: contribution,
      amt_of_contribution: amtOfContribution,
      profit: profit,
      date_since: dateSince
    },
    success: function(response) {
      if (response.success) {
        Swal.fire({
          icon: 'success',
          title: 'Updated!',
          text: response.message || 'Partner updated successfully.',
          timer: 1500,
          showConfirmButton: false
        });

        setTimeout(() => {
          window.location.href = "<?= base_url('/partner') ?>";
        }, 1600);
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Error!',
          text: response.message || 'Failed to update partner.',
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
