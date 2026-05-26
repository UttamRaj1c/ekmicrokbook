<?= $this->extend('partials/main') ?>

<?= $this->section('content') ?>

<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<div class="main_background_color extra_margin_main_content_show_all_client">

    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col">

                    <div class="h-100">

                        <div class="col-md-12 d-flex bg-white mb-3 align-items-center px-4">

                            <div class="col-md-4">
                                <h6><a style="color: #303651;" href="<?= base_url("/clientMaster") ?>">Quick Client</a> / Shareholders </h6>
                            </div>

                            <div class="col-md-2">
                            </div>

                            <div style="margin-left: 60px;" class="d-flex float-end col-md-6 align-items-cente justify-content-center pb-2">
                                <?= $this->include('partials/director_nav') ?>
                            </div>


                        </div>

                        <?= $this->include('partials/director_nav2') ?>

                        <!-- section-2 -->
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">

                                        <form action="">

                                            <div class="row">
                                                <!-- Type of Capital with Add Button -->
                                                <div class="col-md-6 reduceGap">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="capital_type" class="form-label">Type of Capital</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <select class="form-select" name="capital_type" id="capital_type">
                                                                <option value="">Select Type of Capital</option>
                                                                <?php $isSingleOption = count($capitaldataMaster) === 1;
                                                                foreach ($capitaldataMaster as $capital): ?>
                                                                    <option value="<?= $capital['cp_id']; ?>" data-name="<?= htmlspecialchars($capital['cp_name']); ?>"
                                                                        <?= $isSingleOption ? 'selected' : '' ?>>
                                                                        <?= htmlspecialchars($capital['cp_name']); ?>

                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>

                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Class of Capital -->
                                                <div class="col-md-6 reduceGap">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="capital_class" class="form-label">Class of Capital</label>
                                                        </div>
                                                        <div class="col-md-8">


                                                            <select class="form-select" name="capital_class" id="capital_class">
                                                                <option value="">Select Class</option>
                                                                <?php foreach ($capitaldataMaster as $capital): ?>
                                                                    <option
                                                                        value="<?= $capital['cp_cl_id']; ?>"
                                                                        data-parent-id="<?= $capital['cp_id']; ?>"
                                                                        data-name="<?= htmlspecialchars($capital['cp_cl_name']); ?>">
                                                                        <?= htmlspecialchars($capital['cp_cl_name']); ?>

                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>

                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Name Selector with Add Button -->
                                                <div class="col-md-6 reduceGap">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="shm_id" class="form-label">Name</label>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <select class="form-control extra_class_2" name="shm_id" id="shm_id">
                                                                <option value="0">Select Name</option>
                                                                <?php
                                                                foreach ($shareholderData as $shareholder) : ?>
                                                                    <option value="<?= $shareholder['shm_id']; ?>"
                                                                        data-name="<?= htmlspecialchars($shareholder['shm_name']); ?>"
                                                                        data-nickname="<?= htmlspecialchars($shareholder['shm_nick_name']); ?>"
                                                                        data-father="<?= htmlspecialchars($shareholder['shm_father_name']); ?>"
                                                                        data-pan="<?= htmlspecialchars($shareholder['shm_pan']); ?>">
                                                                        <?= htmlspecialchars($shareholder['shm_name']); ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-4 d-flex gap-1">
                                                            <a href="<?= base_url('/shareholderAdd'); ?>" class="btn btn-primary" target="_blank" style="width:100%; font-size: 0.8rem">Add Shareholder</a>
                                                            <button type="button" class="btn btn-light btn-sm" onclick="location.reload();"><i class="ri-refresh-line"></i></button>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Nick Name -->
                                                <div class="col-md-6 reduceGap">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="name" class="form-label">Nick Name</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <input type="text" class="form-control input_color" placeholder="Enter Name" id="name">
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Father -->
                                                <div class="col-md-6 reduceGap">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="father" class="form-label">Father</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <input type="text" class="form-control input_color" placeholder="Enter Father" id="father">
                                                        </div>
                                                    </div>
                                                </div>


                                                <div class="col-md-6 reduceGap">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="shm_joint_holder" class="form-label">Joint Holder Name, if any</label>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <select class="form-select" name="shm_joint_holder" id="shm_joint_holder">
                                                                <option value="">Select Joint Holder</option>

                                                            </select>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <button type="button" id="addJointHolderBtn" class="btn btn-primary" style="width:100%; font-size: 0.8rem" onclick="addJointHolder();">
                                                                Add Joint Holder
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Folio Number -->
                                                <div class="col-md-6 reduceGap">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="ekm_sh_folio_no" class="form-label">Folio Number</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="input-group">
                                                                <input type="text" class="form-control input_color" placeholder="Prefix" id="ekm_sh_folio_prefix" name="ekm_sh_folio_prefix" style="max-width: 150px;" value="">
                                                                <input type="number" class="form-control input_color" placeholder="Enter Number" id="ekm_sh_folio_no" name="ekm_sh_folio_no" value="">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                 <div class="col-md-6 reduceGap">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <label for="shm_promoter" class="form-label">Whether Promoter or Other</label>
                </div>
                <div class="col-md-8">
                    <select name="shm_promoter" class="form-select input_color" id="shm_promoter">
                        <option value="">Select Status</option>
                        <option value="Promoter">Promoter</option>
                        <option value="Other">Other than Promoter</option>
                    </select>
                </div>
            </div>
        </div>

                                                <!-- Nominee -->
                                                <div class="col-md-6 reduceGap">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="name_of_nominee" class="form-label">Nominee Details</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <button type="button" class="btn btn-primary float-end mx-4 my-3" data-bs-toggle="modal" data-bs-target="#nomineeModal">
                                                                Add Nominee Details</button>
                                                        </div>
                                                    </div>
                                                </div>



                                                <!-- Divident Mandate -->
                                                <div class="col-md-6">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="amt" class="form-label">Divident Mandate</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <input type="text" class="form-control input_color" placeholder="Enter Divident Mandate" id="divident_mandate" name="divident_mandate">
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Shareholding -->
                                                <div class="col-md-6">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="shareholding" class="form-label">Shareholding</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <input type="text" class="form-control input_color" placeholder="Enter Shareholding" id="shareholding" name="shareholding" oninput="updateBalance()">
                                                        </div>
                                                    </div>
                                                </div>

                                                <input type="hidden" name="certificates" id="certificates_hidden_input">


                                                <fieldset style="border:1px solid #ccc; padding:10px; margin-top: 30px;">

                                                    <div class="row align-items-center justify-content-center d-flex">

                                                        <div class="col-md-3">
                                                            <label for="paid-up-share" class="form-label">Total No of Paid-Up Shares:- <span id="totalShares"><?= esc($totalShares) ?></span></label>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label for="allocated" class="form-label">Total No of Allocated Shares:- <span id="allocatedShares"><?= esc($totalTxnShares) ?></span></label>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label class="form-label">Balance Shares:- <span id="balanceShares">0</span></label>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <button type="button" class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#certificatesModal">
                                                                View All Certificates</button>
                                                        </div>



                                                    </div>
                                                </fieldset>

                                                <div class="col-md-12">
                                                    <h4 class="mt-2 mb-2">Enter the Certificate wise Details of Shareholding</h4>
                                                </div>




                                                <script>
                                                    let iniallocatedShares = parseInt(document.getElementById('allocatedShares').innerText) || 0;

                                                    function updateBalance() {
                                                        const totalShares = parseInt(document.getElementById('totalShares').innerText) || 0;
                                                        const shareholding = parseInt(document.getElementById('shareholding').value) || 0;

                                                        const allocatedSharesField = document.getElementById('allocatedShares');
                                                        let allocatedShares = 0;

                                                        // Get current allocatedShares based on element type
                                                        if (allocatedSharesField.tagName === 'INPUT') {
                                                            allocatedShares = parseInt(allocatedSharesField.value) || 0;
                                                        } else {
                                                            allocatedShares = parseInt(allocatedSharesField.innerText) || 0;
                                                        }

                                                        const TotalallocatedShares = iniallocatedShares + shareholding;
                                                        const balance = totalShares - TotalallocatedShares;

                                                        // Set updated allocated shares
                                                        if (allocatedSharesField.tagName === 'INPUT') {
                                                            allocatedSharesField.value = TotalallocatedShares;
                                                        } else {
                                                            allocatedSharesField.innerText = TotalallocatedShares;
                                                        }

                                                        // Set balance
                                                        const balanceSpan = document.getElementById('balanceShares');
                                                        balanceSpan.textContent = balance;

                                                        // Highlight red if balance is negative
                                                        balanceSpan.style.color = balance < 0 ? 'red' : 'black';
                                                    }

                                                    // Call once on page load (for pre-filled values)
                                                    window.addEventListener('DOMContentLoaded', updateBalance);



                                                    let certificateRows = [];

                                                    $(document).ready(function() {

                                                        function calculateToField() {
                                                            const shares = parseInt($('#no_of_shares').val());
                                                            const totalGetShares = parseInt("<?= esc($totalShares) ?>"); // convert PHP value to JS number
                                                            const totalAllocateShares = parseInt("<?= esc($totalShares) ?>");

                                                            if (isNaN(shares)) {
                                                                $('#to').val('');
                                                                return;
                                                            }

                                                            // Calculate total shares already assigned
                                                            let assignedShares = 0;
                                                            certificateRows.forEach(row => {
                                                                assignedShares += parseInt(row.no_of_shares || 0);
                                                            });

                                                            const totalAfterThisEntry = assignedShares + shares;

                                                            // ✅ Check if input exceeds allowed total shares
                                                            if (totalAfterThisEntry > totalGetShares) {
                                                                Swal.fire({
                                                                    icon: 'warning',
                                                                    title: 'Exceeded Total Shares',
                                                                    text: `You cannot assign more than ${totalGetShares} shares. Already assigned: ${assignedShares}.`,
                                                                    confirmButtonText: 'OK'
                                                                });

                                                                $('#to').val('');
                                                                return;
                                                            }

                                                            // Proceed with assignment if valid
                                                            if (certificateRows.length > 0) {
                                                                const lastRow = certificateRows[certificateRows.length - 1];
                                                                const from = lastRow.share_to + 1;
                                                                const to = from + shares - 1;

                                                                $('#from').val(from);
                                                                $('#to').val(to);
                                                            } else {
                                                                // If no local rows, check server data
                                                                getCertificateValue(shares, totalAfterThisEntry);
                                                            }
                                                        }


                                                        $('#no_of_shares').on('input', calculateToField);




                                                        function getCertificateValue(shares, totalAfterThisEntry) {
                                                            const totalGetShares = parseInt("<?= esc($totalShares) ?>");
                                                            const clientId = "<?= session()->get('selected_client_id'); ?>";

                                                            $.ajax({
                                                                url: "<?php echo site_url('/getCertificateValue') ?>",
                                                                type: "POST",
                                                                data: {
                                                                    cm_id: clientId
                                                                },
                                                                dataType: 'json',
                                                                success: function(response) {
                                                                    let lastTo = 0;

                                                                    if (response.success && response.data.length > 0) {
                                                                        const toValues = response.data.map(item => parseInt(item.shares_to || 0));
                                                                        lastTo = Math.max(...toValues);
                                                                    }

                                                                    // Check again on backend-fetched value + new shares
                                                                    if (totalAfterThisEntry > totalGetShares) {
                                                                        Swal.fire({
                                                                            icon: 'warning',
                                                                            title: 'Exceeded Total Shares',
                                                                            text: `You cannot assign more than ${totalGetShares} shares.`,
                                                                            confirmButtonText: 'OK'
                                                                        });

                                                                        $('#to').val('');
                                                                        return;
                                                                    }

                                                                    const from = lastTo + 1;
                                                                    const to = from + shares - 1;



                                                                    $('#from').val(String(from).padStart(6, '0'));
                                                                    $('#to').val(String(to).padStart(6, '0'));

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



                                                        $('#addCertificate').click(function() {
                                                            const no_of_shares = parseInt($('#no_of_shares').val());
                                                            const from = parseInt($('#from').val());
                                                            const to = parseInt($('#to').val());
                                                            const certificate_no = $('#certificate').val().trim();


                                                            if (isNaN(no_of_shares) || isNaN(from) || isNaN(to) || !certificate_no) {
                                                                Swal.fire("Missing Data", "Please fill all fields before adding.", "warning");
                                                                return;
                                                            }


                                                            const certExists = certificateRows.some(row => row.certificate_no === certificate_no);
                                                            if (certExists) {
                                                                Swal.fire("Duplicate Certificate", `Certificate No "${certificate_no}" already exists.`, "error");
                                                                return;
                                                            }


                                                            const isOverlapping = certificateRows.some(row => {
                                                                return !(to < row.share_from || from > row.share_to);
                                                            });

                                                            if (isOverlapping) {
                                                                Swal.fire("Share Overlap", `The share range ${from} - ${to} overlaps with an existing range.`, "error");
                                                                return;
                                                            }


                                                            certificateRows.push({
                                                                no_of_shares: no_of_shares,
                                                                share_from: from,
                                                                share_to: to,
                                                                certificate_no: certificate_no
                                                            });

                                                            renderCertificateTable();
                                                            clearCertificateInputs();
                                                        });


                                                        function renderCertificateTable() {
                                                            const tbody = $('#certificateTable tbody');
                                                            tbody.empty();

                                                            let totalShares = 0;

                                                            if (certificateRows.length === 0) {
                                                                tbody.append('<tr><td colspan="5" class="text-center">No certificates found.</td></tr>');
                                                                updateShareSummary(0);
                                                                return;
                                                            }

                                                            certificateRows.forEach((row, index) => {
                                                                totalShares += parseInt(row.no_of_shares) || 0;

                                                                const tr = `
                                                                            <tr>
                                                                                <td>${row.no_of_shares}</td>
                                                                                <td>${row.share_from}</td>
                                                                                <td>${row.share_to}</td>
                                                                                <td>${row.certificate_no}</td>
                                                                                <td>
                                                                                    <button class="btn btn-danger btn-sm delete-cert" data-index="${index}">Delete</button>
                                                                                </td>
                                                                            </tr>
                                                                        `;
                                                                tbody.append(tr);
                                                            });

                                                            updateShareSummary(totalShares);
                                                        }

                                                        function updateShareSummary(totalShares) {
                                                            const shareholding = parseFloat($('#shareholding').val()) || 0;
                                                            const remainingShares = shareholding - totalShares;

                                                            const summaryHtml = `
        <tr class="text-bg-success p-3">
            <th>${shareholding}</th>
            <th>${totalShares}</th>
            <th>${remainingShares}</th>
            <th></th>
            <th></th>
        </tr>
    `;

                                                            $('.total_shares').html(summaryHtml);
                                                        }



                                                        function clearCertificateInputs() {
                                                            $('#no_of_shares').val('');
                                                            $('#from').val('');
                                                            $('#to').val('');
                                                            $('#certificate').val('');
                                                        }


                                                        $('#certificateTable').on('click', '.delete-cert', function() {
                                                            const index = $(this).data('index');
                                                            certificateRows.splice(index, 1);
                                                            renderCertificateTable();
                                                        });


                                                        $('#shareholderForm').submit(function(e) {
                                                            e.preventDefault();


                                                            $('#certificates_hidden_input').val(JSON.stringify(certificateRows));


                                                            const formData = $(this).serialize();

                                                            $.post('<?= base_url('shareholding/saveShareholderTransactionData') ?>', formData, function(response) {
                                                                if (response.status === 'success') {
                                                                    Swal.fire("Success", response.message, "success");
                                                                    certificateRows = [];
                                                                    renderCertificateTable();
                                                                    $('#shareholderForm')[0].reset();
                                                                } else {
                                                                    Swal.fire("Error", response.message, "error");
                                                                }
                                                            }).fail(function() {
                                                                Swal.fire("Error", "Failed to save shareholder transaction.", "error");
                                                            });
                                                        });
                                                    });


                                                    function changeCalculate() {
                                                        let from = parseInt(document.getElementById('from').value);
                                                        let noOfShares = parseInt(document.getElementById('no_of_shares').value);

                                                        let to = noOfShares + from;

                                                        document.getElementById('to').value = to;
                                                    }
                                                </script>





                                                <div class="row">
                                                    <div class="col-md-2">
                                                        <label>No of shares</label>
                                                        <input type="number" class="form-control input_color" placeholder="Enter No of Shares" id="no_of_shares" name="no_of_shares">
                                                    </div>

                                                    <div class="col-md-2">
                                                        <label>From</label>
                                                        <input type="number" class="form-control input_color" placeholder="Enter From" id="from" name="from" oninput="changeCalculate()">
                                                    </div>

                                                    <div class="col-md-2">
                                                        <label>To</label>
                                                        <input type="number" class="form-control input_color" placeholder="Enter To" id="to" name="to" readonly>
                                                    </div>

                                                    <div class="col-md-2">
                                                        <label>Certificate No.</label>
                                                        <input type="text" class="form-control input_color" placeholder="Certificate No." id="certificate" name="certificate">
                                                    </div>

                                                    <div class="col-md-3 mt-4">
                                                        <button type="button" class="btn btn-primary mt-1" id="addCertificate">Add Certificate details</button>
                                                    </div>

                                                    <div class="col-md-10">
                                                        <div class="table-responsive mt-3">
                                                            <table class="table align-middle account-table table-nowrap" id="certificateTable">
                                                                <thead>
                                                                    <tr>
                                                                        <th>No of Shares</th>
                                                                        <th>From</th>
                                                                        <th>To</th>
                                                                        <th>Certificate No</th>
                                                                        <th>Delete</th>
                                                                    </tr>

                                                                </thead>
                                                                <tbody>
                                                                    <tr>
                                                                        <td colspan="5" class="text-center">No certificates found.</td>
                                                                    </tr>
                                                                </tbody>
                                                                <thead>
                                                                    <tr class="text-bg-success p-3">
                                                                        <th>No of Shareholding</th>
                                                                        <th>Total No of Shares</th>
                                                                        <th>Total Balance </th>
                                                                        <th></th>
                                                                        <th></th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="total_shares">
                                                                    <tr class="text-bg-success p-3">

                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>

                                                    </div>

                                                </div>




                                            </div>


                                            <div class="card-footer mt-5">
                                                <div class="text-center">
                                                    <button type="submit" class="btn btn-primary w-25" id="saveShareholderTransaction">Save</button>
                                                    <!-- <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button> -->
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div><!-- end card -->

                                <!-- end col -->
                            </div>
                        </div>





                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-header">
                                        <label for="">List of Shareholders For :
                                            <?php if (session()->has('selected_company_name')): ?>
                                                <span id="companyNameDisplay"><?= session()->get('selected_company_name'); ?></span>
                                            <?php else: ?>
                                                <span id="companyNameDisplay"></span>
                                            <?php endif; ?>
                                        </label>
                                    </div><!-- end card header -->

                                    <div class="card-body">
                                        <div class="listjs-table" id="customerList">
                                            <div class="row g-4 reduceGap">
                                                <div class="col-sm">
                                                    <div class="d-flex justify-content-sm-end">
                                                        <div class="search-box ms-2">
                                                            <input type="text" class="form-control input_color search" placeholder="Search...">
                                                            <i class="ri-search-line search-icon"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="table-responsive table-card mt-3 mb-1">
                                                <table class="table align-middle account-table table-nowrap" id="customerTable">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th class="sticky-col">Action</th>
                                                            <th class="sort" data-sort="company_name">Type Of Capital</th>
                                                            <th class="sort" data-sort="company_name">Class Of Capital</th>
                                                            <th class="sort" data-sort="company_name">Name Of Shareholder</th>
                                                            <th class="sort" data-sort="company_name">Father's Name</th>
                                                            <th class="sort" data-sort="company_name">Folio</th>
                                                            <th class="sort" data-sort="company_name">No Of Shares</th>
                                                            <th class="sort" data-sort="company_name">Certificates No</th>
                                                            <th class="sort" data-sort="action">Created</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $groupedData = [];
                                                        foreach ($allFetchData as $data) {
                                                            $key = $data['cp_name'] . '|' . $data['cp_cl_name'] . '|' . $data['shm_name'] . '|' . $data['shm_father_name'];
                                                            if (!isset($groupedData[$key])) {
                                                                $groupedData[$key] = [
                                                                    'cp_name' => $data['cp_name'],
                                                                    'cp_cl_name' => $data['cp_cl_name'],
                                                                    'shm_name' => $data['shm_name'],
                                                                    'shm_father_name' => $data['shm_father_name'],
                                                                    'ekm_sh_folio_no' => $data['ekm_sh_folio_no'],
                                                                    'no_of_shares' => (int)$data['no_of_shares'],
                                                                    'certificate_no' => [$data['certificate_no']],
                                                                    'created_at' => $data['created_at'],
                                                                    'txn_ids' => [$data['txn_id_main']],
                                                                ];
                                                            } else {
                                                                $groupedData[$key]['no_of_shares'] += (int)$data['no_of_shares'];
                                                                $groupedData[$key]['certificate_no'][] = $data['certificate_no'];
                                                                $groupedData[$key]['txn_ids'][] = $data['txn_id_main'];
                                                                if (strtotime($data['created_at']) < strtotime($groupedData[$key]['created_at'])) {
                                                                    $groupedData[$key]['created_at'] = $data['created_at'];
                                                                }
                                                            }
                                                        }
                                                        ?>
                                                        <?php foreach ($groupedData as $group): ?>
                                                            <tr>
                                                                <td class="sticky-col">
                                                                    <button type="button" class="btn btn-sm btn-success editBtn editBtnRow"
                                                                        onclick="window.location.href='<?= base_url('editShareholderTxn/' . $group['txn_ids'][0]) ?>'"
                                                                        data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Record">
                                                                        <i class="ri-edit-line table_action_icon"></i>
                                                                    </button>

                                                                    <button type="button" class="btn btn-sm btn-danger deleteBtnRow"
                                                                        onclick="deleteTransaction(<?= $group['txn_ids'][0] ?>)"
                                                                        data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Record">
                                                                        <i class="ri-delete-bin-3-line table_action_icon"></i>
                                                                    </button>
                                                                </td>

                                                                <td><?= esc($group['cp_name']) ?></td>
                                                                <td><?= esc($group['cp_cl_name']) ?></td>
                                                                <td><?= esc($group['shm_name']) ?></td>
                                                                <td><?= esc($group['shm_father_name']) ?></td>
                                                                <td><?= esc($group['ekm_sh_folio_no']) ?></td>
                                                                <td><?= esc($group['no_of_shares']) ?></td>
                                                                <td><?= esc(implode(', ', $group['certificate_no'])) ?></td>
                                                                <td><?= date('d/m/Y', strtotime($group['created_at'])) ?></td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>


                                                <div class="noresult" style="display: none">
                                                    <div class="text-center">
                                                        <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop" colors="primary:#121331,secondary:#08a88a" style="width:75px;height:75px"></lord-icon>
                                                        <h5 class="mt-2">Sorry! No Result Found</h5>
                                                        <p class="text-muted mb-0">We've searched more than 150+ Orders but couldn’t find any records for your search.</p>
                                                    </div>
                                                </div>
                                            </div>


                                            <div class="d-flex justify-content-end">
                                                <div class="pagination-wrap hstack gap-2">
                                                    <a class="page-item pagination-prev disabled" href="javascript:void(0);">
                                                        Previous
                                                    </a>
                                                    <ul class="pagination listjs-pagination mb-0"></ul>
                                                    <a class="page-item pagination-next" href="javascript:void(0);">
                                                        Next
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!-- end card -->
                                </div>
                                <!-- end col -->
                            </div>
                            <!-- end col -->
                        </div>





                    </div> <!-- end .h-100-->

                </div> <!-- end col -->


            </div>

        </div>
        <!-- container-fluid-->
    </div>
    <!-- End Page-content -->
    <div class="modal fade mt-5 mb-5" id="nomineeModal" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header p-3 bg-light">
                    <h5 class="modal-title" id="composemodalTitle">Nominee Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="nomineeDetailsForm" novalidate>
                        <div>
                            <div class="row mb-2 position-relative">
                                <div class="col-md-4">
                                    <label for="nominee">Name of Nominee</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" id="nominee_name" name="nominee_name" class="form-control input_color" placeholder="Enter Nominee Name">
                                </div>
                            </div>

                            <div class="row mb-2 position-relative">
                                <div class="col-md-4">
                                    <label for="relation">Relation of Nominee</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" id="relation" name="relation" class="form-control input_color" placeholder="Enter Relation of Nominee">
                                </div>
                            </div>

                            <div class="row mb-2 position-relative">
                                <div class="col-md-4">
                                    <label for="percentage">Percentage of Nominee</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" id="percentage" name="percentage" class="form-control input_color" placeholder="Enter Percentage of Nominee" maxlength="11">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="text-center mt-3 mb-3">
                    <button type="button" id="addNominee" class="btn btn-success">Add Nominee</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                </div>
                <div class="modal-footer">
                    <table class="account-table table align-middle table-nowrap" id="customerTable">
                        <thead class="table-white">
                            <tr>
                                <th><strong>Nominee Name</strong></th>
                                <th><strong>Relation</strong></th>
                                <th><strong>Percentage</strong></th>
                                <th><strong>Actions</strong></th>
                            </tr>
                        </thead>
                        <tbody id="nomineeList" class="nominee_list_body">

                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
    <div class="modal fade mt-5 mb-5" id="certificatesModal" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header p-3 bg-light">
                    <h6 class="modal-title" id="composemodalTitle">View All Certificates</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="account-table table align-middle table-nowrap" id="customerTable">
                        <thead class="table-white">
                            <tr>
                                <th><strong>Name of Shareholder</strong></th>
                                <th><strong>Fathers Name</strong></th>
                                <th><strong>No of Shares</strong></th>
                                <th><strong>From - To</strong></th>
                            </tr>
                        </thead>
                        <tbody id="certificatesList" class="certificates_list_body">
                            <?php foreach ($certificatesData as $data): ?>
                                <tr>
                                    <td><?= esc($data['shm_name']) ?></td>
                                    <td><?= esc($data['shm_father_name']) ?></td>
                                    <td><?= esc($data['no_of_shares']) ?></td>
                                    <td><?= esc($data['shares_from']) ?> - <?= esc($data['shares_to']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">

                </div>
            </div>
        </div>
    </div>


    <script>
        let nomineeList = [];

        $(document).ready(function() {
            $('#addNominee').on('click', function() {
                const nomineeName = $('#nominee_name').val().trim();
                const relation = $('#relation').val().trim();
                const percentage = $('#percentage').val().trim();

                // Basic validation
                if (!nomineeName || !relation || !percentage) {
                    Swal.fire("All fields are required", "", "warning");
                    return;
                }

                // Add to local list
                nomineeList.push({
                    name: nomineeName,
                    relation: relation,
                    percentage: percentage,
                });

                // Update UI
                renderNomineeList();

                // Clear form
                $('#nomineeDetailsForm')[0].reset();

                // Close modal
                //$('#nomineeModal').modal('hide');
            });
        });


        function renderNomineeList() {
            const tbody = $('.nominee_list_body');
            tbody.empty();

            nomineeList.forEach((item, index) => {
                const row = `
      <tr data-index="${index}">
        <td>${index + 1}</td>
        <td>${item.name}</td>
        <td>${item.relation}</td>
        <td>${item.percentage}</td>
        <td><button type="button" class="btn btn-danger btn-sm removeNominee">Delete</button></td>
      </tr>
    `;
                tbody.append(row);
            });
        }


        $(document).on('click', '.removeNominee', function() {
            const index = $(this).closest('tr').data('index');
            nomineeList.splice(index, 1);
            renderNomineeList();
        });




        $(document).ready(function() {
            $('#no_of_shares').on('focus', function() {
                const shareholding = $('#shareholding').val().trim();

                if (shareholding === '' || isNaN(shareholding) || parseFloat(shareholding) <= 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Missing Shareholding',
                        text: 'Please enter a valid Shareholding value before proceeding.',
                        confirmButtonColor: '#3085d6'
                    }).then(() => {
                        $('#shareholding').focus();
                    });

                    $(this).val('');
                }
            });

            $('#shareholding').on('input', function() {
                const val = $(this).val();
                if (val !== '' && !/^\d*\.?\d*$/.test(val)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid Input',
                        text: 'Only numeric values are allowed in Shareholding.',
                        confirmButtonColor: '#d33'
                    });
                    $(this).val('');
                }
            });
        });












        $(document).ready(function() {
            // Auto-fill shareholder details on selection
            $('#shm_id').change(function() {
                const selectedOption = $(this).find(':selected');
                const name = selectedOption.data('name') || '';
                const father = selectedOption.data('father') || '';
                const pan = selectedOption.data('pan') || '';
                const nickName = selectedOption.data('nickname') || '';

                $('#name').val(nickName); // assuming this is the "nickname" field
                $('#father').val(father);
                $('#pan').val(pan); // optional: fill pan if field exists
            });

            // Save button click
            $('#saveShareholderTransaction').click(function(event) {
                event.preventDefault();

                const selectedOption = $('#shm_id option:selected');
                const shmName = selectedOption.data('name') || '';

                // Validate shm_id selected
                if (!$('#shm_id').val()) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Validation Error',
                        text: 'Please select a shareholder first.',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                const formData = new FormData();
                formData.append("shm_id", $('#shm_id').val());
                formData.append("shm_name", shmName);
                formData.append("shm_nick_name", $('#name').val());
                formData.append("shm_father_name", $('#father').val());
                formData.append("ekm_sh_folio_prefix", $('#ekm_sh_folio_prefix').val() || '-');
                formData.append("ekm_sh_folio_no", $('#ekm_sh_folio_no').val());
                formData.append("capital_type", $('#capital_type').val());
                formData.append("capital_class", $('#capital_class').val());
                formData.append("shareholding_no", $('#shareholding').val());
                formData.append("shm_joint_holder", $('#shm_joint_holder').val());
                formData.append("divident_mandate", $('#divident_mandate').val());
                formData.append("clientNickOption", $('#clientNickOption').val());

                try {
                    formData.append("nominees", JSON.stringify(nomineeList || []));
                    formData.append("certificates", JSON.stringify(certificateRows || []));
                } catch (e) {
                    console.error("Error stringifying JSON:", e);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Invalid nominee or certificate data.',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                // AJAX submit
                $.ajax({
                    url: "<?= base_url('/saveShareholderTransactionData') ?>",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    beforeSend: function() {
                        $('#saveShareholderTransaction')
                            .prop('disabled', true)
                            .html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...');
                    },
                    success: function(response) {
                        if (response.status === 'error') {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message || 'An unknown error occurred.',
                                confirmButtonText: 'OK'
                            });

                        } else if (response.status === 'not_found') {
                            Swal.fire({
                                icon: 'error',
                                title: 'Not Found',
                                text: response.message || 'The selected shareholder does not exist.',
                                confirmButtonText: 'OK'
                            });

                        } else if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message,
                                confirmButtonText: 'OK'
                            }).then(() => {
                                window.location.reload();
                            });
                        }
                    },
                    error: function(xhr) {
                        let errorMsg = 'Something went wrong. Please try again.';
                        if (xhr.responseJSON?.message) {
                            errorMsg = xhr.responseJSON.message;
                        } else if (xhr.statusText) {
                            errorMsg = xhr.statusText;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: errorMsg,
                            confirmButtonText: 'OK'
                        });
                    },
                    complete: function() {
                        $('#saveShareholderTransaction')
                            .prop('disabled', false)
                            .html('Save');
                    }
                });
            });
        });





        function deleteTransaction(recordId) {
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
                        url: '/deleteShareholderTransaction',
                        type: 'POST',
                        data: {
                            id: recordId
                        },
                        dataType: 'json',
                        beforeSend: function() {
                            // Show loadin
                        },
                        success: function(response) {
                            if (response.status === 'success') {
                                Swal.fire(
                                    'Deleted!',
                                    response.message,
                                    'success'
                                ).then(() => {
                                    // Refresh the table or remove the row
                                    location.reload(); // Simple reload
                                    // OR for better UX:
                                    // $('#authCapitalTable').DataTable().ajax.reload();
                                });
                            } else {
                                Swal.fire(
                                    'Error!',
                                    response.message || 'Failed to delete record',
                                    'error'
                                );
                            }
                        },
                        error: function(xhr) {
                            Swal.fire(
                                'Error!',
                                'Something went wrong. Please try again.',
                                'error'
                            );
                        }
                    });
                }
            });
        }









        async function addJointHolder() {
            let swalInstance;

            try {
                const {
                    value: formValues
                } = await Swal.fire({
                    title: 'Add Joint Shareholder',
                    html: `<div class="row g-3">
                    <div class="col-md-6">
                        <label for="swal-joint-name" class="form-label">Name of Joint Shareholder*</label>
                        <input id="swal-joint-name" class="form-control" placeholder="Enter full name">
                        <div id="joint-name-error" class="text-danger small mt-1"></div>
                    </div>
                    <div class="col-md-6">
                        <label for="swal-father-name" class="form-label">Father's Name*</label>
                        <input id="swal-father-name" class="form-control" placeholder="Enter father's name">
                        <div id="father-name-error" class="text-danger small mt-1"></div>
                    </div>
                    <div class="col-md-6">
                        <label for="swal-spouse-name" class="form-label">Spouse Name</label>
                        <input id="swal-spouse-name" class="form-control" placeholder="Enter spouse name">
                        <div id="spouse-name-error" class="text-danger small mt-1"></div>
                    </div>
                    <div class="col-md-6">
                        <label for="swal-nominee-name" class="form-label">Nominee Name*</label>
                        <input id="swal-nominee-name" class="form-control" placeholder="Enter nominee name">
                        <div id="nominee-name-error" class="text-danger small mt-1"></div>
                    </div>
                    <div class="col-md-6">
                        <label for="swal-relationship" class="form-label">Relationship with Nominee*</label>
                        <select id="swal-relationship" class="form-select">
                            <option value="">Select Relationship</option>
                            <option value="Spouse">Spouse</option>
                            <option value="Son">Son</option>
                            <option value="Daughter">Daughter</option>
                            <option value="Father">Father</option>
                            <option value="Mother">Mother</option>
                            <option value="Brother">Brother</option>
                            <option value="Sister">Sister</option>
                            <option value="Other">Other</option>
                        </select>
                        <div id="relationship-error" class="text-danger small mt-1"></div>
                    </div>
                    <div class="col-md-6">
                        <label for="swal-percentage" class="form-label">Percentage*</label>
                        <div class="input-group">
                            <input type="number" id="swal-percentage" class="form-control" placeholder="0-100" min="0" max="100">
                            <span class="input-group-text">%</span>
                        </div>
                        <div id="percentage-error" class="text-danger small mt-1"></div>
                    </div>
                </div>
                <div id="general-error" class="alert alert-danger d-none mt-3"></div>`,
                    width: '800px',
                    focusConfirm: false,
                    showCancelButton: true,
                    confirmButtonText: 'Save',
                    cancelButtonText: 'Cancel',
                    didOpen: () => {
                        swalInstance = Swal.getPopup();
                    },
                    preConfirm: () => {
                        // Clear previous errors
                        document.querySelectorAll('.text-danger').forEach(el => el.textContent = '');
                        document.getElementById('general-error').classList.add('d-none');

                        const jointName = document.getElementById('swal-joint-name').value.trim();
                        const fatherName = document.getElementById('swal-father-name').value.trim();
                        const spouseName = document.getElementById('swal-spouse-name').value.trim();
                        const nomineeName = document.getElementById('swal-nominee-name').value.trim();
                        const relationship = document.getElementById('swal-relationship').value;
                        const percentage = document.getElementById('swal-percentage').value;

                        // Validate inputs
                        let isValid = true;

                        if (!jointName) {
                            document.getElementById('joint-name-error').textContent = 'Joint holder name is required';
                            isValid = false;
                        }

                        if (!fatherName) {
                            document.getElementById('father-name-error').textContent = 'Father\'s name is required';
                            isValid = false;
                        }

                        if (!nomineeName) {
                            document.getElementById('nominee-name-error').textContent = 'Nominee name is required';
                            isValid = false;
                        }

                        if (!relationship) {
                            document.getElementById('relationship-error').textContent = 'Relationship is required';
                            isValid = false;
                        }

                        if (!percentage || isNaN(percentage) || percentage < 0 || percentage > 100) {
                            document.getElementById('percentage-error').textContent = 'Valid percentage (0-100) is required';
                            isValid = false;
                        }

                        return isValid ? {
                            joint_name: jointName,
                            father_name: fatherName,
                            spouse_name: spouseName,
                            nominee_name: nomineeName,
                            relationship: relationship,
                            percentage: percentage
                        } : false;
                    }
                });

                if (formValues) {
                    // Show loading state
                    swalInstance.querySelector('.swal2-confirm').disabled = true;
                    Swal.showLoading();

                    // Save via AJAX
                    const response = await fetch('/saveJointHolder', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify(formValues)
                    });

                    const result = await response.json();

                    if (response.ok && result.success) {
                        Swal.close();
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: result.message || 'Joint holder added successfully',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        location.reload();
                    } else {
                        Swal.fire(
                            'Error!',
                            result.message,
                            'error'
                        );
                        // Re-enable button and hide loading
                        swalInstance.querySelector('.swal2-confirm').disabled = false;
                        Swal.hideLoading();

                        // Display errors
                        const generalError = document.getElementById('general-error');
                        generalError.textContent = result.message || 'Failed to save joint holder';
                        generalError.classList.remove('d-none');

                        // Show field-specific errors
                        if (result.errors) {
                            for (const [field, message] of Object.entries(result.errors)) {
                                const errorElement = document.getElementById(`${field}-error`);
                                if (errorElement) {
                                    errorElement.textContent = message;
                                }
                            }
                        }

                        // Keep the modal open
                        return false;
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                if (swalInstance) {
                    swalInstance.querySelector('.swal2-confirm').disabled = false;
                    Swal.hideLoading();
                    document.getElementById('general-error').textContent = error.message || 'An error occurred while saving';
                    document.getElementById('general-error').classList.remove('d-none');
                    return false;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: error.message || 'An error occurred while saving'
                });
            }
        }





        document.addEventListener("DOMContentLoaded", function() {
            const capitalTypeSelect = document.getElementById("capital_type");
            const capitalClassSelect = document.getElementById("capital_class");

            // Store all class options except default
            const allClassOptions = Array.from(capitalClassSelect.options).slice(1);

            function updateCapitalClassOptions() {
                const selectedCapitalId = capitalTypeSelect.value;

                // Reset class select
                capitalClassSelect.innerHTML = '<option value="">Select Class</option>';

                if (!selectedCapitalId) return;

                // Filter matching options
                const matchingOptions = allClassOptions.filter(opt => opt.dataset.parentId === selectedCapitalId);

                matchingOptions.forEach(opt => {
                    capitalClassSelect.appendChild(opt.cloneNode(true));
                });

                // Auto-select if only one match
                if (matchingOptions.length === 1) {
                    capitalClassSelect.value = matchingOptions[0].value;
                }
            }

            // On capital type change
            capitalTypeSelect.addEventListener("change", updateCapitalClassOptions);

            // Auto-trigger if one capital type is selected on load
            if (capitalTypeSelect.value) {
                updateCapitalClassOptions();
            }
        });
    </script>




    <?= $this->endSection() ?>