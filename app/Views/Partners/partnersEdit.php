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
                 <?= $this->include('partials/director_nav') ?>
                  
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
                          <select class="form-control" data-choices name="dm_id" id="dm_id">
                                  <option value="">Select Nick Name</option>
                                   <?php foreach ($directorData as $director) : ?>
                                   <option value="<?= $director['dm_id']; ?>"
                                   <?= ($partnerData['dm_id'] == $director['dm_id']) ? 'selected' : '' ?>
                                   data-nick-name="<?= htmlspecialchars($director['dm_nick_name']); ?>"
                                   data-father="<?= htmlspecialchars($director['dm_father_name']); ?>">
                                   <?= htmlspecialchars($director['dm_name']); ?>
                                   </option>
                                   <?php endforeach; ?>
                                   </select>
                          </div>
                           <div class="col-sm-1">
                            <button class="btn btn-primary"><a href="<?= base_url('/directorAdd'); ?>">Add</a></button>
                          </div>
                           <div class="col-md-2">
                            <label class="form-label"><strong>Nick Name</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="text" class="input_color form-control" id="nick_name" name="nick_name" placeholder="Enter Nick Name"  value="<?= htmlspecialchars($partnerData['dm_nick_name'] ?? '') ?>">
                          </div>
                          
                        </div>
                         <div class="row align-items-center">
                          <div class="col-md-2">
                            <label for="" class="form-label"><strong>Father</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="text" class="input_color form-control" id="father_name" name="father_name"
                            value="<?= htmlspecialchars($partnerData['dm_father_name'] ?? '') ?>" placeholder="Enter Father Name">
                          </div>
                          <div class="col-md-2">
                            <label class="form-label"><strong>Folio No.</strong></label>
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
                            <label class="form-label"><strong>Amt of Contribution</strong></label>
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
                        <button type="button" onclick="updatePartners()" class="btn btn-primary">Update</button>
                        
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
    $(document).ready(function () {
    function setDirectorDetails() {
        const selectedOption = $('#dm_id').find(':selected');

        const father = selectedOption.data('father') || '';
        const nickName = selectedOption.data('nick-name') || '';

        $('#father_name').val(father);
        $('#nick_name').val(nickName);
    }

    $('#dm_id').change(setDirectorDetails);
    if ($('#dm_id').val()) {
        setDirectorDetails();
    }
});



 function updatePartners() {
  const dmId = $('#dm_id').val();
  const paId = $('#paId').val();
  const folioNo = $('#folio_no').val();
  const contribution = $('#contribution').val();
  const amtOfContribution = $('#amt_of_contribution').val();
  const profit = $('#profit').val();
  const dateSince = $('#date_since').val();

  $.ajax({
    url: "<?= site_url('/updatePartners') ?>", 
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
          window.location.href = "<?= base_url('/partners') ?>";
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
