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
                                    <div class="col-12">
                                        <div class="">
                                            <label for="title" class="form-label">Content</label>
                                            <textarea class="form-control" id="content" name="content" placeholder="Content" rows="8"></textarea>
                                        </div>
                                    </div>

                                    <div class="col-2">
                                        <div class="mb-3">
                                            <label class="form-label d-block" style="visibility: hidden;">Hidden label</label>
                                            <button type="button" class="btn btn-primary w-50" id="saveContent">Save</button>
                                            <button type="button" class="btn btn-warning w-50 d-none" id="updateContent">Update</button>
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
   <table class="table align-middle table-nowrap" id="PaidCapitalTable" style="table-layout: fixed; width: 100%;">
    <thead class="table-light">
        <tr>
            <th style="width: 7%;">#</th>
            <th style="width: 70%;">Content</th>
            <th style="width: 13%;">Created At</th>
            <th style="width: 10%;">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($zoneConcludingRemarksData as $index => $content) : ?>
            <tr>
                <td><?= $index + 1; ?></td>
                <!-- Store the raw HTML in a data attribute and display the rendered HTML -->
                <td style="word-wrap: break-word;" data-html-content="<?= htmlspecialchars($content['zcr_content']); ?>">
                    <?= $content['zcr_content']; ?>
                </td>
                <td><?= $content['created_at']; ?></td>
                <td>
                    <button type="button" class="btn btn-info btn-sm editContent" data-id="<?= $content['zcr_id']; ?>">Edit</button>
                    <button type="button" class="btn btn-danger btn-sm deleteContent" data-id="<?= $content['zcr_id']; ?>">Delete</button>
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
    let editor;
    document.addEventListener('DOMContentLoaded', function() {
    
    ClassicEditor
        .create(document.querySelector('#content'), {
            // Toolbar configuration
            toolbar: {
                items: [
                    'heading', '|',
                    'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|',
                    'blockQuote', 'undo', 'redo'
                ]
            }
        })
        .then(editorInstance => {
            // Store the editor instance in our variable
            editor = editorInstance;
            //console.log('Editor was initialized', editor);
        })
        .catch(error => {
            // console.error('There was a problem initializing the editor.', error);
        });

        });
    
    
    $(document).ready(function() {
        
        
        $('#saveContent').click(function() {
        // Make sure the editor is initialized
        if (editor) {
            var content = editor.getData();
            
            $.ajax({
                url: '<?= site_url('saveMinutesZoneConcludingRemarks'); ?>',
                method: 'POST',
                dataType: 'json',
                data: {
                    content: content
                },
                success: function(response) {
                    if (response.success) {
                        // Success handling with SweetAlert
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message || 'Content saved successfully!',
                            timer: 1500,
                            timerProgressBar: true,
                            showConfirmButton: false,
                            willClose: () => {
                                location.reload();
                            }
                        });
                    } else {
                        const errorAlert = $('#errorAlert');

                        errorAlert.empty().removeClass('d-none');

                        const alertDiv = $('<div>')
                            .addClass('alert alert-danger alert-dismissible fade show')
                            .attr('role', 'alert');

                        $('<button>')
                            .attr({
                                type: 'button',
                                class: 'btn-close',
                                'data-bs-dismiss': 'alert',
                                'aria-label': 'Close'
                            })
                            .appendTo(alertDiv);

                        const errorContent = $('<div>').addClass('error-content');

                        if (response.errors) {
                            $('<p>').text('Please fix the following issues:').appendTo(errorContent);

                            const errorList = $('<ul>').addClass('mb-0');
                            $.each(response.errors, function(key, value) {
                                $('<li>').text(value).appendTo(errorList);
                            });
                            errorList.appendTo(errorContent);
                        } else {
                            $('<p>').text(response.message || 'Error saving content').appendTo(errorContent);
                        }

                        errorContent.appendTo(alertDiv);
                        alertDiv.appendTo(errorAlert);

                        setTimeout(() => {
                            errorAlert.addClass('d-none');
                        }, 5000);

                        // Optional: Scroll to error message
                        $('html, body').animate({
                            scrollTop: errorAlert.offset().top - 100
                        }, 500);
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
        } else {
            alert('Editor is not initialized properly');
        }
    });




    $(document).on('click', '.editContent', function() {
        const contentId = $(this).data('id');
        // Get the HTML content from the data attribute
        const htmlContent = $(this).closest('tr').find('td:eq(1)').attr('data-html-content');
        
        // Set the content in the editor
        if (editor) {
            editor.setData(htmlContent);
        }
        
        // Hide save button, show update button
        $('#saveContent').addClass('d-none');
        $('#updateContent').removeClass('d-none');
        
        // Store content ID on the update button
        $('#updateContent').data('id', contentId);
        
        // Scroll to editor
        $('html, body').animate({
            scrollTop: $('#content').offset().top - 100
        }, 500);
    });


        $(document).on('click', '#updateContent', function() {

            if (editor) {
            const contentId = $(this).data('id');
            const updatedContent = editor.getData();

            if (!updatedContent) {
                Swal.fire('Error!', 'Content cannot be empty!', 'error');
                return;
            }

            if (updatedContent.length > 5000) {
                Swal.fire('Error!', 'Content cannot exceed 5000 characters!', 'error');
                return;
            }

            $.ajax({
                url: '<?= site_url('updateZoneConcludingRemarksContent') ?>',
                method: 'POST',
                dataType: 'json',
                data: {
                    id: contentId,
                    content: updatedContent,
                    <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message,
                            timer: 1500,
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

        $(document).on('click', '.deleteContent', function() {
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
                        url: '<?= site_url('deleteZoneConcludingRemarksContent') ?>',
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
                                    timer: 1500,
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


    function setMethodology(selectElement) {
        var selectedOption = selectElement.options[selectElement.selectedIndex];
        var methodology = selectedOption.getAttribute('data-method');
        var code = selectedOption.getAttribute('data-code');
        document.getElementById('methodology').value = methodology;
        document.getElementById('code').value = code;
    }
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



<style>
    #PaidCapitalTable td:nth-child(2) {
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    #PaidCapitalTable td:nth-child(2):hover {
        white-space: normal;
        overflow: visible;
        position: relative;
        z-index: 1;
        background: white;
    }
</style>


<?= $this->endSection() ?>