<?php
$zoneId = $zoneData['id'];
$title = $zoneData['title'];
?>

<?= $this->extend('partials/main') ?>
<?= $this->section('content') ?>

<div class="main_background_color extra_margin_main_content_show_all_client">
    <div class="page-content">
        <div class="container-fluid">

            <div class="card" style="margin-top: -1.5rem;">


                <div class="card-header d-flex justify-content-between align-items-center">

                    <h4 class="card-title"><?= $title; ?></h4>
                    <button type="button" class="btn btn-info btn-sm " data-bs-toggle="modal" data-bs-target="#shortCode">Copy Short Code</button>
                    
                </div>

                <div class="card-body">

                    <div class="row">
                        <div class="col-12">
                            <form>
                                <div class="row align-items-end">
                                    <div class="col-8">
                                        <div class="mb-3">
                                            <label for="title" class="form-label">Define the contents of Heading</label>
                                            <input type="text" class="form-control" id="content" placeholder="Contents of Heading">
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="mb-3">
                                            <label class="form-label d-block" style="visibility: hidden;">Hidden label</label>
                                            <button type="button" class="btn btn-primary w-50" id="saveContent">Save</button>
                                        </div>
                                    </div>

                                    <div class="col-12 mt-2 d-none" id="errorAlert"></div>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>

            <div class="card">
            
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">List : <?= $title; ?></h4>
                </div>

                <div class="card-body">



                    <div class="row">
                        <div class="col-12">
                                <table class="table align-middle table-nowrap" id="PaidCapitalTable">
                                                    <thead class="table-light">
                                        <tr>
                                            <th scope="col">ID</th>
                                            <th scope="col">Content</th>
                                            <th width="10%">Created At</th>
                                            <th width="10%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($zoneHeadingData as $content) : ?>
                                            <tr>
                                                <td><?= $content['zh_id']; ?></td>
                                                <td><?= $content['zh_content']; ?></td>
                                                <td><?= $content['created_at']; ?></td>
                                                <td>
                                                    <button type="button" class="btn btn-info btn-sm" id="editContent" data-id="<?= $content['zh_id']; ?>">Edit</button>
                                                    <button type="button" class="btn btn-danger btn-sm" id="deleteContent" data-id="<?= $content['zh_id']; ?>">Delete</button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                        </div>
                    </div>

                </div>

            </div>
            <!-- end card -->

        </div>
        <!-- End container-fluid -->
    </div>
</div>


<script>
$(document).ready(function() {
    $('#saveContent').click(function() {
        var content = $('#content').val();
        var zoneId = "<?= $zoneId ?>";
        
        $.ajax({
            url: '<?= site_url('saveMinutesHeadingZone'); ?>',
            method: 'POST',
            dataType: 'json',
            data: {
                content: content,
                zoneId: zoneId
            },
            success: function(response) {
                if (response.success) {
                
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message || 'Content saved successfully!',
                        timer: 1000,
                        showConfirmButton: false
                    }).then(() => {
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    });
                } else {
                    
                    var errorHtml = '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
                    if (response.errors) {
                        $.each(response.errors, function(key, value) {
                            errorHtml += '<p>' + value + '</p>';
                        });
                    } else {
                        errorHtml += '<p>' + (response.message || 'Error saving content') + '</p>';
                    }
                    errorHtml += '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
                    
                    $('#errorAlert').html(errorHtml).removeClass('d-none');
                }
            },
            error: function(xhr) {
                // Handle AJAX errors
                var errorMessage = 'An error occurred while saving';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                $('#errorAlert').html(
                    '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                    errorMessage +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                ).removeClass('d-none');
            }
        });
    });

    $(document).on('click', '#editContent', function() {
        const contentId = $(this).data('id');
        const currentContent = $(this).closest('tr').find('td:eq(1)').text();
        
        Swal.fire({
            title: 'Edit Content',
            input: 'textarea',
            inputValue: currentContent,
            inputAttributes: {
                required: true
            },
            showCancelButton: true,
            confirmButtonText: 'Update',
            cancelButtonText: 'Cancel',
            inputValidator: (value) => {
                if (!value) {
                    return 'Content cannot be empty!';
                }
                if (value.length > 5000) {
                    return 'Content cannot exceed 5000 characters!';
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?= site_url('updateZoneHeadingContent') ?>',
                    method: 'POST',
                    dataType: 'json',
                    data: {
                        id: contentId,
                        content: result.value,
                        <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message,
                                timer: 1000,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error!', response.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Failed to update content', 'error');
                    }
                });
            }
        });
    });

    $(document).on('click', '#deleteContent', function() {
        const contentId = $(this).data('id');
        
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
                    url: '<?= site_url('deleteZoneHeadingContent') ?>',
                    method: 'POST',
                    dataType: 'json',
                    data: {
                        id: contentId,
                        <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message,
                                timer: 1000,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error!', response.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Failed to delete content', 'error');
                    }
                });
            }
        });
    });

});



    document.addEventListener('DOMContentLoaded', function() {
        // Initialize tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        

        // Copy functionality
        const copyButtons = document.querySelectorAll('.copy-btn');
        const copyToast = new bootstrap.Toast(document.getElementById('copyToast'));

        copyButtons.forEach(button => {
            button.addEventListener('click', async function() {
                const code = this.getAttribute('data-code');

                try {
                    // Modern clipboard API
                    await navigator.clipboard.writeText(code);

                    // Show success feedback
                    copyToast.show();

                    // Visual feedback on button
                    const icon = this.querySelector('i');
                    icon.classList.remove('fa-copy');
                    icon.classList.add('fa-check');

                    setTimeout(() => {
                        icon.classList.remove('fa-check');
                        icon.classList.add('fa-copy');
                    }, 2000);
                    

                } catch (err) {
                    console.error('Failed to copy:', err);

                    // Fallback for older browsers
                    const textarea = document.createElement('textarea');
                    textarea.value = code;
                    textarea.style.position = 'fixed';
                    document.body.appendChild(textarea);
                    textarea.select();

                    try {
                        document.execCommand('copy');
                        copyToast.show();
                    } catch (err) {
                        alert('Failed to copy short code. Please copy manually.');
                    }

                    document.body.removeChild(textarea);
                }
            });
        });
    });
</script>

<!-- Short Code Modals -->

<div id="shortCode" class="modal fade" tabindex="-1" aria-labelledby="shortCodeLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg modal-dialog-centered  modal-dialog-scrollable zoomIn">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title mb-0" id="shortCodeLabel">Short Codes</h5>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">

                <table class="table table-bordered table-striped dt-responsive nowrap w-100">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Description</th>
                            <th>Methodology</th>
                            <th>Remark</th>
                            <th width="12%">Copy</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($shortCodeData as $code) { ?>
                            <tr>
                                <td class="short-code"><?= esc($code['sc_code']) ?></td>
                                <td><?= esc($code['sc_caption']) ?></td>
                                <td><?= esc($code['sc_methodology']) ?></td>
                                <td><?= esc($code['sc_remark']) ?></td>
                                <td>
                                    <button class="btn btn-success btn-sm copy-btn"
                                        data-code="<?= esc($code['sc_code'], 'attr') ?>"
                                        data-bs-toggle="tooltip"
                                        title="Click to copy">
                                        <i class="fas fa-copy"></i> Copy
                                    </button>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>

                <!-- Toast notification for copy feedback -->
                <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
                    <div id="copyToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="toast-body bg-success text-white">
                            Short code copied to clipboard!
                        </div>
                    </div>
                </div>


            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
            </div>

        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->


<?= $this->endSection() ?>