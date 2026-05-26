<?= $this->extend('partials/main') ?>
<?= $this->section('content') ?>
<style>
    .reduceGap {
        margin-bottom: 9px !important;
        margin-top: 0;
    }
</style>
<div class="main_background_color extra_margin_main_content_show_all_client">

    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col">

                    <div class="h-100">

                         <div class="col-md-12 d-flex bg-white mb-3 align-items-center px-4">

                            <div class="col-md-4">
                                <h6><a style="color: #303651;" href="<?= base_url("/#") ?>">Quick Client</a> / Documen List </h6>
                            </div>

                            <div class="col-md-2">
                            </div>

                            <div style="margin-left: 60px;" class="d-flex float-end col-md-6 align-items-cente justify-content-center pb-2">
                                <?= $this->include('partials/director_nav') ?>
                            </div>

                        </div>

                        <?= $this->include('partials/director_nav2') ?>


                        <div class="row reduceGap pb-1">
                            <div class="col-12">
                                <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                                    <div class="flex-grow-1">
                                        <!-- <h4 class="fs-16 mb-1">Good Morning, Anna!</h4> -->
                                        <!-- <p class="text-muted mb-0">Here's what's happening with your store today.</p> -->
                                    </div>
                                </div><!-- end card header -->
                            </div>
                            <!--end col-->
                        </div>
                        <!--end row-->


                        <div class="row">
                            <div class="col-12">
                                <div class="card">

                                    <div class="card-header align-items-center d-flex">
                                        <div class="flex-grow-1 oveflow-hidden">
                                            <p class="text-muted text-truncates mb-0">Particulars Of Documents</p>
                                        </div>
                                    </div>


                                    <div class="card-body">
                                        <div class="row">
                                            <!-- Date Field -->
                                            <div class="col-md-6 reduceGap">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <label for="document_date" class="form-label">Date</label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="date" class="form-control" id="document_date" name="document_date" required>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Department Field -->
                                            <div class="col-md-6 reduceGap">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <label for="department" class="form-label">Department</label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <select class="form-select" id="department" name="department" required>
                                                            <option value="">Select Department</option>
                                                            <option value="Finance">Finance</option>
                                                            <option value="Legal">Legal</option>
                                                            <option value="Operations">Operations</option>
                                                            <option value="HR">Human Resources</option>
                                                            <!-- Add more departments as needed -->
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <!-- Section Field -->
                                            <div class="col-md-6 reduceGap">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <label for="section" class="form-label">Section</label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <select class="form-select" id="section" name="section" required>
                                                            <option value="">Select Section</option>
                                                            <option value="Creation">Creation</option>
                                                            <option value="Modification">Modification</option>
                                                            <option value="Satisfaction">Satisfaction</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Name of Document Field -->
                                            <div class="col-md-6 reduceGap">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <label for="document_name" class="form-label">Name of Document</label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="text" class="form-control" id="document_name" name="document_name" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <!-- Comments Field -->
                                            <div class="col-md-6 reduceGap">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <label for="comments" class="form-label">Comments</label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <textarea class="form-control" id="comments" name="comments" rows="3"></textarea>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Documents Upload Field -->
                                            <div class="col-md-6 reduceGap">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <label for="document_file" class="form-label">Documents</label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <button type="button" class="btn btn-primary" onclick="openDocumentUploadModal('inserted_id','files_documents_doc');">Upload / View Doc</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12 reduceGap d-none" id="errorAlert">
                                                <!-- Error messages will appear here -->
                                            </div>
                                        </div>

                                        <div class="row mt-4">
                                            <div class="col-md-12 text-end">
                                                <input type="hidden" name="inserted_id" id="inserted_id">
                                                <button type="button" class="btn btn-primary" id="saveBtn1">Save Document</button>
                                                <button type="reset" class="btn btn-secondary ms-2">Reset</button>
                                            </div>
                                        </div>
                                    </div>

                                </div><!-- end card-body -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end col -->

            <!-- section-3 -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-body">
                                <!-- Tab panes -->
                                <div class="row">
                                    <table class="table align-middle table-nowrap" id="subscribedCapitalTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Date</th>
                                                <th>Department</th>
                                                <th>Section</th>
                                                <th>Document Name</th>
                                                <th>Comments</th>
                                                <th>Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($docData as $doc): ?>
                                                <tr>
                                                    <td><?= esc($doc['document_date']) ?></td>
                                                    <td><?= esc($doc['department']) ?></td>
                                                    <td><?= esc($doc['section']) ?></td>
                                                    <td><?= esc($doc['document_name']) ?></td>
                                                    <td><?= esc($doc['comments']) ?></td>
                                                    <td><?= esc($doc['created_at']) ?></td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown" aria-expanded="false">
                                                                <img width="30px" src="assets/images/menu.png" alt="">
                                                            </a>
                                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                                                <li><a class="dropdown-item delete-doc" href="#" data-id="<?= $doc['id'] ?>">Delete</a></li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div><!-- end card-body -->
                    </div>
                </div><!-- end card -->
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
    $(document).ready(function() {

        $('#saveBtn1').click(function(event) {
            event.preventDefault();

            let formData = new FormData();
            // Add CSRF token for security
            formData.append('csrf_test_name', $('input[name=csrf_test_name]').val());

            // Add form fields
            formData.append("document_date", $('#document_date').val());
            formData.append("department", $('#department').val());
            formData.append("section", $('#section').val());
            formData.append("document_name", $('#document_name').val());
            formData.append("comments", $('#comments').val());
            formData.append("client_nick_id", $('#clientNickOption').val());
            alert($('#department').val());
            $.ajax({
                url: "<?= base_url('/documentsSave') ?>",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                dataType: "json",
                beforeSend: function() {
                    $('#saveBtn1').prop('disabled', true);
                    $('#errorAlert').addClass('d-none').html("");
                },
                success: function(response) {
                    if (response.status === 'error') {
                        showError(response.errors || response.message);
                        $('#saveBtn1').prop('disabled', false);

                    } else if (response.status === 'success') {

                        $('#inserted_id').val(response.insert_id);
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: "Document Data Saved. Now You Can Upload Documents Files",
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr) {
                    showError(xhr.responseJSON?.message || 'Server error occurred');
                },
                complete: function() {
                    //$('#saveBtn1').prop('disabled', false);
                }
            });
        });

    });

    function showError(message) {
        let errorHtml;

        if (typeof message === 'object') {
            // Handle validation error object
            errorHtml = '<div class="alert alert-danger"><ul>';
            for (const [field, error] of Object.entries(message)) {
                errorHtml += `<li>${error}</li>`;
            }
            errorHtml += '</ul></div>';
        } else {
            // Handle string message
            errorHtml = `<div class="alert alert-danger">${message}</div>`;
        }

        $('#errorAlert').html(errorHtml).removeClass('d-none');
        $('html, body').animate({
            scrollTop: $('#errorAlert').offset().top - 100
        }, 500);
    }




    $(document).on('click', '.delete-doc', function(e) {
        e.preventDefault();
        const recordId = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?= base_url('deletedocuments') ?>',
                    type: 'POST',
                    data: {
                        id: recordId
                    },
                    dataType: 'json',
                    beforeSend: function() {
                        console.log('Sending ID:', recordId); // Debug
                    },
                    success: function(response) {
                        console.log('Response:', response); // Debug
                        if (response.status === 'success') {
                            Swal.fire('Deleted!', response.message, 'success')
                                .then(() => location.reload());
                        } else {
                            Swal.fire('Error!', response.message, 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log('xhr.statusText'); // Debug
                        Swal.fire(
                            'Error!',
                            'Server responded with: ' + (xhr.responseJSON?.message || xhr.statusText),
                            'error'
                        );
                    }
                });
            }
        });
    });
</script>


<?= $this->endSection() ?>