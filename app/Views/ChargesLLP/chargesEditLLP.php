 <?= $this->extend('partials/main') ?>

<?= $this->section('content') ?>

 <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main-content extra_margin_main_content_show_all_client">

      <div class="main_background_color">
        <div class="container-fluid">
          <div class="row ">
            <div class="col">
              <div class="h-100">

               <div class="col-md-12 d-flex bg-white mb-3 align-items-center px-4">

               <div class="col-md-4">
                 <h6><a style="color: #303651;" href="<?= base_url("/clientMasterLLP") ?>">Quick Client</a> / Charges</h6>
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
                        <h5>Update Charges</h5>
                      </div>
                      <div class="card-body">

                        <div class="row align-items-center">
                          <div class="col-md-2">
                            <label for="" class="form-label"><strong>Charge ID</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="hidden" id="char_id" name="char_id" value="<?= esc($charData['llp_char_id'] ?? '') ?>">
                           <input type="text" class="input_color form-control" id="charge_id" name="charge_id" value="<?= esc($charData['llp_charge_id'] ?? '') ?>" placeholder="Enter Charge ID">
                          </div>
                          <div class="col-md-2">
                            <label class="form-label"><strong>Last Action</strong></label>
                          </div>
                          <div class="col-md-4">
                           <input type="text" class="input_color form-control" id="last_action" name="last_action" value="<?= esc($charData['llp_last_action'] ?? '') ?>" placeholder="Enter Last Action">
                          </div>
                        </div>

                        <div class="row align-items-center">
                          <div class="col-md-2">
                            <label class="form-label mb-0"><strong>Bank</strong></label>
                          </div>
                          <div class="col-md-4">
                           <select class="form-control" data-choices name="bank_name" id="bank_name">
  <option value="">Select Bank</option>
  <?php
  $banks = [
      "Allahabad Bank", "Andhra Bank", "Axis Bank", "Bandhan Bank", "Bank of Baroda", "Bank of India", "Bank of Maharashtra",
      "Canara Bank", "Central Bank of India", "City Union Bank", "Corporation Bank", "DCB Bank", "Dena Bank", "Deutsche Bank",
      "Dhanlaxmi Bank", "Federal Bank", "HDFC Bank", "HSBC", "ICICI Bank", "IDBI Bank", "IDFC FIRST Bank", "Indian Bank",
      "Indian Overseas Bank", "IndusInd Bank", "Jammu & Kashmir Bank", "Karnataka Bank", "Karur Vysya Bank", "Kotak Mahindra Bank",
      "Lakshmi Vilas Bank", "Punjab & Sind Bank", "Punjab National Bank", "RBL Bank", "South Indian Bank", "State Bank of India",
      "Syndicate Bank", "Tamilnad Mercantile Bank", "UCO Bank", "Union Bank of India", "United Bank of India", "Yes Bank"
  ];
  foreach ($banks as $bank) {
      $selected = ($charData['llp_bank_name'] ?? '') === $bank ? 'selected' : '';
      echo "<option value=\"$bank\" $selected>$bank</option>";
  }
  ?>
</select>
                          </div>
                          <div class="col-md-2">
                            <label for="" class="form-label"><strong>Amount</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="number" class="input_color form-control" id="amount" name="amount" value="<?= esc($charData['llp_amount'] ?? '') ?>" placeholder="Enter Amount">
                          </div>
                        </div>

                        <div class="row align-items-center">
                          <div class="col-md-2">
                            <label class="form-label mb-0"><strong>Dt of Creation</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="date" class="input_color form-control" id="dt_of_creation" name="dt_of_creation" value="<?= esc($charData['llp_dt_of_creation'] ?? '') ?>">
                          </div>
                          <div class="col-md-2">
                            <label class="form-label mb-0"><strong>Dt of Satisfaction</strong></label>
                          </div>
                          <div class="col-md-4">
                           <input type="date" class="input_color form-control" id="dt_of_satisfaction" name="dt_of_satisfaction" value="<?= esc($charData['llp_dt_of_satisfaction'] ?? '') ?>">
                          </div>
                        </div>

                        <div class="row align-items-center">
                          <div class="col-md-2">
                            <label class="form-label mb-0"><strong>Security</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="text" class="input_color form-control" id="security" name="security" value="<?= esc($charData['llp_security'] ?? '') ?>" placeholder="Enter Security">
                          </div>
                          <div class="col-md-2">
                            <label class="form-label mb-0"><strong>Comments</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="text" class="input_color form-control" id="comments" name="comments" value="<?= esc($charData['llp_comments'] ?? '') ?>" placeholder="Enter Comments">
                          </div>
                        </div>

                      </div>
                      <div class="card-footer">
                        <div class="text-center">
                          <button type="button" onclick="updateCharges()" class="btn btn-primary">Update</button>
                         <!--  <button type="button" class="btn btn-ghost-danger" data-bs-dismiss="modal">Cancel</button> -->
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
  <!-- END layout-wrapper -->

  <script type="text/javascript">


function updateCharges() 
 {
  const charId = $('#char_id').val();
  const chargesId = $('#charge_id').val();
  const lastAction = $('#last_action').val();
  const bankName = $('#bank_name').val();
  const amount = $('#amount').val();
  const dtOfCreation = $('#dt_of_creation').val();
  const dtOfSatisfation = $('#dt_of_satisfaction').val();
  const security = $('#security').val();
  const comments = $('#comments').val();

  $.ajax({
    url: "<?= site_url('/updateCharges') ?>", 
    type: "POST",
    data: {
      charId: charId,
      chargesId: chargesId,
      lastAction: lastAction,
      bankName: bankName,
      amount: amount,
      dtOfCreation: dtOfCreation,
      dtOfSatisfation: dtOfSatisfation,
      security: security,
      comments: comments
    },
    success: function(response) {
      if (response.success) {
        Swal.fire({
          icon: 'success',
          title: 'updated!',
          text: response.message || 'Charges LLP updated successfully.',
          timer: 1500,
          showConfirmButton: false
        });
        setTimeout(() => {
          window.location.href = "<?= base_url('/chargesLLP') ?>";
        }, 1600);
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Error!',
          text: response.message || 'Failed to update Charges LLP.',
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