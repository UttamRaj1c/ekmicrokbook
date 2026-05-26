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
                                <h6><a style="color: #303651;" href="<?= base_url("/#") ?>">Quick Client</a> / Client Documents </h6>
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
    <form id="documentForm" enctype="multipart/form-data">
        <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
        <table class="table table-bordered text-center">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Department</th>
                    <th>Section</th>
                    <th>Name of Document</th>
                    <th>Comments</th>
                    <th>Copy of Documents</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><input type="date" class="form-control" id="documentDate" name="document_date"></td>
                    <td><input type="text" class="form-control" id="department" name="department"></td>
                    <td>
                        <select id="section" class="input_color form-select" name="section" data-choices data-choices-sorting="true">
                            <option selected disabled>Choose...</option>
                            <option value="Creation.Modification">Creation.Modification</option>
                            <option value="Satisfaction">Satisfaction</option>
                        </select>
                    </td>
                    <td><input type="text" class="form-control" id="documentName" name="document_name"></td>
                    <td><input type="text" class="form-control" id="comments" name="comments"></td>
                    <td><input type="file" class="form-control" id="documentFile" name="document_file"></td>
                </tr>
            </tbody>
        </table>
        <div class="float-end">
            <button type="submit" class="btn btn-success" id="saveDocuments">Save</button>
            <button type="button" class="btn btn-danger" id="cancelForm">Cancel</button>
        </div>
    </form>
</div>

<!-- Error Alert Container -->
<div id="errorAlert" class="alert alert-danger d-none mt-3"></div>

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
    loadSavedClientDocumentData();
$(document).ready(function() {

    // Add row functionality
    $('#addRow').on('click', function() {
        const newRow = `
            <tr>
                <td><input type="date" class="form-control" name="document_date[]"></td>
                <td><input type="text" class="form-control" name="department[]"></td>
                <td>
                    <select class="input_color form-select" name="section[]" data-choices data-choices-sorting="true">
                        <option selected disabled>Choose...</option>
                        <option value="Creation.Modification">Creation.Modification</option>
                        <option value="Satisfaction">Satisfaction</option>
                    </select>
                </td>
                <td><input type="text" class="form-control" name="document_name[]"></td>
                <td><input type="text" class="form-control" name="comments[]"></td>
                <td><input type="file" class="form-control" name="document_file[]"></td>
                <td><button type="button" class="btn btn-danger remove-row">Remove</button></td>
            </tr>
        `;
        $('tbody').append(newRow);
    });

    // Remove row functionality
    $(document).on('click', '.remove-row', function() {
        $(this).closest('tr').remove();
    });

    // Form submission
    $('#documentForm').on('submit', function(e) {
    e.preventDefault();
    
    let formData = new FormData(this);
    
    // Correct way to append CSRF token in CI4
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

    $.ajax({
        url: '/clientDocumentsSave',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        beforeSend: function() {
            $('#saveDocuments').prop('disabled', true)
                .html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...');
        },
        complete: function() {
            $('#saveDocuments').prop('disabled', false).html('Save');
        },
        success: function(response) {
            if (response.status === 'error') {
                let errorMessage = response.errors ? '<ul>' + 
                    $.map(response.errors, function(value) {
                        return `<li>${value}</li>`;
                    }).join('') + '</ul>' : response.message;
                
                $('#errorAlert').removeClass('d-none').html(errorMessage);
            } else if (response.status === 'success') {
                $('#errorAlert').addClass('d-none').html('');
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: response.message,
                    confirmButtonText: 'OK'
                }).then(() => {
                    $('#documentForm')[0].reset();
                    loadSavedClientDocumentData();
                });
            }
        },
        error: function(xhr) {
            console.error("Error:", xhr.responseText);
            let errorMsg = 'Something went wrong. Please try again.';
            try {
                const response = JSON.parse(xhr.responseText);
                errorMsg = response.message || errorMsg;
            } catch(e) {}
            Swal.fire('Server Error', errorMsg, 'error');
        }
    });
});
    // Cancel button functionality
    $('#cancelForm').on('click', function() {
        $('#documentForm')[0].reset();
        $('#errorAlert').addClass('d-none').html('');
        // Remove any additional rows except the first one
        $('tbody tr:not(:first)').remove();
    });
});


function loadSavedClientDocumentData(){
    $.ajax({
      url: "<?php echo site_url('/loadSavedClientDocumentData') ?>",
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



