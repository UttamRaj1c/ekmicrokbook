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
                  <!--end col-->

                   <div class="row">
                  <div class="col-lg-12">
                    <div class="card">
  <div class="card-header">
    <h5>Update Designated Partners</h5>
  </div>
  <div class="card-body">
    <div class="row align-items-center">
        <div class="col-sm-2">
                <label for="dm_id" class="form-label">Name</label>
              </div>
              <div class="col-sm-3">
                <select class="form-control" data-choices name="dm_id" id="dm_id">
                  <option value="">Select Nick Name</option>
                  <?php foreach ($directorData as $director) : ?>
                    <option 
                      value="<?= $director['dm_id']; ?>"
                      <?= ($dpData['dm_id'] == $director['dm_id']) ? 'selected' : '' ?>
                      data-nick-name="<?= htmlspecialchars($director['dm_nick_name']); ?>"
                      data-din="<?= htmlspecialchars($director['dm_din']); ?>"
                      data-father="<?= htmlspecialchars($director['dm_father_name']); ?>">
                      <?= htmlspecialchars($director['dm_name']); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            <div class="col-sm-1">
            <a href="<?= base_url('/directorAdd'); ?>" class="btn btn-secondary">Add</a>
          </div>

      <div class="col-md-2">
        <label class="form-label mb-0"><strong>Nick Name</strong></label>
      </div>
      <div class="col-md-4">
        <input type="hidden" id="dpId" name="dpId"
          value="<?= htmlspecialchars($dpData['llp_dp_id'] ?? '') ?>">
        <input type="text" class="input_color form-control" id="nick_name" name="nick_name"
          value="<?= htmlspecialchars($dpData['dm_nick_name'] ?? '') ?>" placeholder="Enter Nick Name">
      </div>
    </div>

    <div class="row align-items-center">
      <div class="col-md-2">
        <label class="form-label"><strong>Father</strong></label>
      </div>
      <div class="col-md-4">
        <input type="text" class="input_color form-control" id="father_name" name="father_name"
          value="<?= htmlspecialchars($dpData['dm_father_name'] ?? '') ?>" placeholder="Enter Father Name">
      </div>
       <div class="col-md-2">
        <label class="form-label"><strong>Date of Appointment</strong></label>
      </div>
      <div class="col-md-4">
        <input type="date" class="input_color form-control" id="date_of_app" name="date_of_app"
          value="<?= htmlspecialchars($dpData['llp_date_of_app'] ?? '') ?>">
      </div>
     
    </div>

   
  </div>

  <div class="card-footer mt-5">
    <div class="text-center">
      <button type="button" onclick="updateDesignated()" class="btn btn-primary">Update</button>
    </div>
  </div>
</div>

                   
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
<script src="<?= base_url('assets/libs/choices.js/public/assets/scripts/choices.min.js') ?>"></script>

      <script type="text/javascript">
         $(document).ready(function () {
  $('#dm_id').change(function () {
    const selected = $(this).find(':selected');
    $('#nick_name').val(selected.data('nick-name') || '');
    $('#father_name').val(selected.data('father') || '');
    $('#din').val(selected.data('din') || '');
  });

  // Trigger change on load if a name is already selected
  $('#dm_id').trigger('change');
});


 function updateDesignated() {
  const dmId = $('#dm_id').val();
  const dateOfApp = $('#date_of_app').val();
  const dpId = $('#dpId').val(); // Make sure this input exists

  $.ajax({
    url: "<?= site_url('/updateDesignated') ?>", 
    type: "POST",
    data: {
      dpId: dpId,
      dmId: dmId,
      dateOfApp: dateOfApp
    },
    success: function(response) {
      if (response.success) {
        Swal.fire({
          icon: 'success',
          title: 'Saved!',
          text: response.message || 'Designated Partner updated successfully.',
          timer: 1500,
          showConfirmButton: false
        });
        setTimeout(() => {
          window.location.href = "<?= base_url('/designatedPartners') ?>";
        }, 1600);
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Error!',
          text: response.message || 'Failed to update designated partner.',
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
