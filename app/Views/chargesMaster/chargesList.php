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
                                <h6><a style="color: #303651;" href="<?= base_url("/clientMaster") ?>">Quick Client</a> / Charges </h6>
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
                                            <p class="text-muted text-truncates mb-0">Particulars Of Charges</p>
                                        </div>
                                    </div>


                                    <div class="card-body">
                                        <?php if (session()->getFlashdata('success')) : ?>
                                            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                                        <?php endif; ?>

                                        <?php if (session()->getFlashdata('error')) : ?>
                                            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                                        <?php endif; ?>


                                        <!-- Charge ID (You removed this but might want to keep it) -->
                                        <div class="row">

                                            <!-- Last Action -->
                                            <div class="col-md-6 reduceGap">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <label for="last_action" class="form-label">Events</label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <select class="form-select" id="last_action" name="last_action" required onchange="setLableValue();">
                                                            <option value="">Select Event</option>

                                                            <option value="Creation">Creation</option>
                                                            <option value="Modification">Modification</option>
                                                        </select> <!-- Fixed missing closing tag -->
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Charge ID -->
                                            <div class="col-md-6 reduceGap">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <label for="chargeId" class="form-label">Charge Id</label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="text" class="form-control" id="chargeId" name="chargeId">
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="row">
                                            <!-- Amount -->
                                            <div class="col-md-6 reduceGap">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <label for="amount" class="form-label">Amount</label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="number" step="0.01" class="form-control" id="amount" name="amount">
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Bank -->
                                            <div class="col-md-6 reduceGap">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <label for="bank" class="form-label">Bank</label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="text" class="form-control" id="bank" name="bank" required>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>


                                        <div class="row">
                                            <div class="col-md-6 reduceGap d-none">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <label for="dt_satisfaction" class="form-label">Date of Satisfaction</label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="date" class="form-control" id="dt_satisfaction" name="dt_satisfaction">
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Dates -->
                                            <div class="col-md-6 reduceGap">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <label for="dt_creation" class="form-label" id="date_label_creation">Date of Creation</label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="date" class="form-control" id="dt_creation" name="dt_creation">
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Security and Comments -->
                                            <div class="col-md-6 reduceGap">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <label for="security" class="form-label">Security</label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="text" class="form-control" id="security" name="security">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6 reduceGap">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <label for="comments" class="form-label">Comments</label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <textarea class="form-control" id="comments" name="comments" rows="1"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 reduceGap">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <label for="current_status" class="form-label">Current Status</label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <select class="form-select" id="current_status" name="current_status">
                                                            <option value="">Select Status</option>

                                                            <option value="Open">Open</option>
                                                            <option value="Closed">Chosed</option>
                                                        </select> <!-- Fixed missing closing tag -->
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-12 reduceGap d-none" id="errorAlert">
                                            </div>
                                        </div>

                                        <div class="row mt-4">
                                            <div class="col-md-12 text-end">
                                                <button type="button" class="btn btn-primary" id="saveBtn1">Save Changes</button>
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
                                                <th>Events</th>
                                                <th>Bank</th>
                                                <th>Amount</th>
                                                <th>Date</th>
                                                <th>Security</th>
                                                <th>Comments</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($chargesData as $charges): ?>
                                                <tr>
                                                    <td><?= esc($charges['last_action']) ?></td>
                                                    <td><?= esc($charges['bank']) ?></td>
                                                    <td><?= esc($charges['amount']) ?></td>
                                                    <td><?= date('d/m/Y', strtotime($charges['date_creation'])) ?></td>
                                                    <td><?= esc($charges['security']) ?></td>
                                                    <td><?= esc($charges['comments']) ?></td>
                                                    <td><?= esc($charges['status']) ?></td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown" aria-expanded="false">
                                                                <img width="30px" src="assets/images/menu.png" alt="">
                                                            </a>
                                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                                                <li><a class="dropdown-item delete-charges" href="#" data-id="<?= $charges['id'] ?>">Delete</a></li>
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
            // Add client-side validation
            if (!$('#last_action').val()) {
                showError('Please select a last action');
                return;
            }

            if (!$('#bank').val()) {
                showError('Bank name is required');
                return;
            }

            let formData = new FormData();
            // Add CSRF token for security
            formData.append('csrf_test_name', $('input[name=csrf_test_name]').val());
            formData.append("last_action", $('#last_action').val());
            formData.append("bank", $('#bank').val().trim());
            formData.append("amount", $('#amount').val() || 0);
            formData.append("dt_creation", $('#dt_creation').val());
            //formData.append("dt_satisfaction", $('#dt_satisfaction').val());
            formData.append("dt_satisfaction", $('#dt_creation').val());
            formData.append("security", $('#security').val().trim());
            formData.append("comments", $('#comments').val().trim());
            formData.append("charge_id", $('#charge_id').val());
            formData.append('current_status', $('#current_status').val());

            formData.append("client_nick_id", $('#clientNickOption').val());

            $.ajax({
                url: "<?= base_url('/chargesSave') ?>",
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
                    } else if (response.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            confirmButtonText: 'OK'
                        }).then(() => {
                            location.reload();
                        });
                    }
                },
                error: function(xhr) {
                    showError(xhr.responseJSON?.message || 'Server error occurred');
                },
                complete: function() {
                    $('#saveBtn1').prop('disabled', false);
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




    $(document).on('click', '.delete-charges', function(e) {
        e.preventDefault();
        const recordId = $(this).data('id');

        // Debug: Verify ID is captured
        console.log('Attempting to delete ID:', recordId);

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
                    url: '<?= base_url('deleteCharges') ?>',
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


    function setLableValue() {
        var selectedValue = document.getElementById("last_action").value;
        var newLabel = "Date of " + selectedValue;
        document.getElementById("date_label_creation").textContent = newLabel;

    }
</script>


<?= $this->endSection() ?>