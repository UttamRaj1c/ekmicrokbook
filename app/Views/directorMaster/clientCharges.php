<?= $this->extend('partials/main') ?>

<?= $this->section('content') ?>

<div class="main_background_color extra_margin_main_content_show_all_client">

    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col">

                    <div class="h-100">

                       <div class="col-md-12 d-flex bg-white mb-3 align-items-center px-4">

                            <div class="col-md-4">
                                <h6><a style="color: #303651;" href="<?= base_url("/#") ?>">Quick Client</a> / Client Charges </h6>
                            </div>

                            <div class="col-md-2">
                            </div>

                            <div style="margin-left: 60px;" class="d-flex float-end col-md-6 align-items-cente justify-content-center pb-2">
                                <?= $this->include('partials/director_nav') ?>
                            </div>

                        </div>

                        <?= $this->include('partials/director_nav2') ?>



<!-- section-1 -->
               <div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">

        <form id="chargeForm" enctype="multipart/form-data" action="" method="POST">
    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">

          <table class="table table-bordered text-center">
            <thead class="table-light">
              <tr>
                <th>Charge ID</th>
                <th>Last Action</th>
                <th>Bank</th>
                <th>Amount</th>
                <th>Dt of Creation</th>
                <th>Dt of Satisfaction</th>
                <th>Security</th>
                <th>Copy of Documents</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><input type="number" class="form-control" id="chargeId" name="charge_id"></td>
                <td>
                  <select id="lastAction" name="last_action" class="input_color form-select" data-choices data-choices-sorting="true">
                    <option selected disabled>Choose...</option>
                    <option value="Creation.Modification">Creation.Modification</option>
                    <option value="Satisfaction">Satisfaction</option>
                  </select>
                </td>
                <td><input type="text" class="form-control" id="bank" name="bank"></td>
                <td><input type="number" class="form-control" id="amount" name="amount"></td>
                <td><input type="date" class="form-control" id="date_creation" name="date_creation"></td>
                <td><input type="date" class="form-control" id="date_satisfaction" name="date_satisfaction"></td>
                <td><input type="text" class="form-control" id="security" name="security"></td>
                <td><input type="file" class="form-control" id="documentFile" name="document_file"></td>
              </tr>
            </tbody>
          </table>

          <div id="errorAlert" class="alert alert-danger d-none mt-3 mb-3"></div>

          <div class="float-end">
            <button type="submit" class="btn btn-success" id="saveCharges">Save</button>
            <button type="button" class="btn btn-danger" id="cancelChargeForm">Cancel</button>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>

                <!-- section-2 -->
                <div class="row">
                  <div class="col-lg-12">
                    <div class="card">
                      <div class="card-body">
                        <div class="card-body">
                          <!-- Tab panes -->
                          <div id="showResult"></div>
                        </div><!-- end card-body -->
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



<script>
    loadSavedClientChargesData();
$(document).ready(function() {
    const $errorDiv = $('#errorAlert');
    const $saveBtn = $('#saveCharges');
    const $formFooter = $('.float-end'); // Cache the footer container
    
    $('#chargeForm').on('submit', function(e) {
        e.preventDefault();
        
        // Clear previous errors
        $errorDiv.empty().addClass('d-none');
        
        // Create FormData object
        let formData = new FormData(this);
        
        // Show loading state on button
        $saveBtn.prop('disabled', true)
               .html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...');

        $.ajax({
            url: '/clientChargesSave',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    $errorDiv.addClass('d-none');
                    loadSavedClientChargesData();
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $('#chargeForm')[0].reset();
                    });
                } else if (response.status === 'error') {
                    // Display all errors in the error div
                    if (response.errors) {
                        let errorHtml = '<div class=""><ul>';
                        
                        $.each(response.errors, function(field, message) {
                            errorHtml += '<li>' + message + '</li>';
                        });
                        
                        errorHtml += '</ul></div>';
                        $errorDiv.html(errorHtml).removeClass('d-none');
                        
                        // Ensure form footer remains visible
                        $formFooter.css({
                            'position': 'relative',
                            'z-index': '1'
                        });
                    }
                    
                    // Scroll to form (not error div) to keep buttons visible
                    $('html, body').animate({
                        scrollTop: $('#chargeForm').offset().top - 100
                    }, 500);
                }
            },
            error: function(xhr) {
                console.error("Error:", xhr.responseText);
                let errorMsg = 'Something went wrong. Please try again.';
                
                try {
                    const response = JSON.parse(xhr.responseText);
                    errorMsg = response.message || errorMsg;
                } catch(e) {}
                
                $errorDiv.html(
                    '<div class="alert alert-danger">' + errorMsg + '</div>'
                ).removeClass('d-none');
                
                // Ensure form footer remains visible
                $formFooter.css({
                    'position': 'relative',
                    'z-index': '1'
                });
                
                // Scroll to form (not error div) to keep buttons visible
                $('html, body').animate({
                    scrollTop: $('#chargeForm').offset().top - 100
                }, 500);
            },
            complete: function() {
                // Always re-enable the button regardless of success/error
                $saveBtn.prop('disabled', false).html('Save');
            }
        });
    });

    // Cancel button handler
    $('#cancelChargeForm').on('click', function() {
        $('#chargeForm')[0].reset();
        $errorDiv.empty().addClass('d-none');
    });
});

function loadSavedClientChargesData(){
    $.ajax({
      url: "<?php echo site_url('/loadSavedClientChargesData') ?>",
      type: "GET",
      success: function(data) {
        $('#showResult').html(data);
      },
      error: function(jXHR, textStatus, errorThrown) {
        console.log(jXHR.responseText);
      }
    });
  }
</script>

<?= $this->endSection() ?>



