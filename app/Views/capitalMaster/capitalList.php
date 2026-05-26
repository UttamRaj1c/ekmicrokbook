<?= $this->extend('partials/main') ?>
<?= $this->section('content') ?>
<style>
    .reduceGap {
        margin-bottom: 9px !important;
        margin-top: 0;
    }
</style>
<?php
function formatIndianCurrency($amount) {
    $amount = round($amount); // remove decimals
    $amount = (string)$amount;
    $lastThree = substr($amount, -3);
    $restUnits = substr($amount, 0, -3);
    if ($restUnits != '') {
        $lastThree = ',' . $lastThree;
    }
    $formatted = preg_replace("/\B(?=(\d{2})+(?!\d))/", ",", $restUnits) . $lastThree;
    return $formatted;
}


 ?>
<div class="main_background_color extra_margin_main_content_show_all_client">

    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col">

                    <div class="h-100">

                        <div class="col-md-12 d-flex bg-white mb-3 align-items-center px-4">

                            <div class="col-md-4">
                                <h6><a style="color: #303651;" href="<?= base_url("/clientMaster") ?>">Quick Client</a> / Capital </h6>
                            </div>

                            <div class="col-md-2">
                            </div>

                            <div style="margin-left: 60px;" class="d-flex float-end col-md-6 align-items-cente justify-content-center pb-2">
                                <?= $this->include('partials/director_nav') ?>
                            </div>

                        </div>

                        <?= $this->include('partials/director_nav2') ?>


                        <div class="row mb-3 pb-1">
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
                            <div class="card">
                                <div class="card-header align-items-center d-flex">
                                    <div class="flex-grow-1 oveflow-hidden">
                                        <p class="text-muted text-truncates mb-0">Capital</p>
                                    </div>
                                    <div class=" flex-shrink-0 ms-2">
                                        <ul class="nav justify-content-end nav-tabs-custom rounded card-header-tabs border-bottom-0"
                                            role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active " data-bs-toggle="tab" href="#Create_Types_of_Capital" role="tab">
                                                    <i class=" ri-chat-check-line stepsvalidation2"></i>Create Types of Capital
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link " data-bs-toggle="tab" href="#Authorized_Share_Capital" role="tab">
                                                    <i class=" ri-chat-delete-line stepsvalidation"></i>Authorized Share Capital
                                                </a>
                                            </li>
                                            <li class="nav-item d-none">
                                                <a class="nav-link " data-bs-toggle="tab" href="#Capital_issues" role="tab">
                                                    <i class=" ri-chat-delete-line stepsvalidation"></i>Capital Issues
                                                </a>
                                            </li>
                                            <li class="nav-item d-none">
                                                <a class="nav-link " data-bs-toggle="tab" href="#Capital_subscribed" role="tab">
                                                    <i class=" ri-chat-delete-line stepsvalidation"></i>Capital Subscribed
                                                </a>
                                            </li>
                                            <li class="nav-item d-none">
                                                <a class="nav-link " data-bs-toggle="tab" href="#Capital_allotted" role="tab">
                                                    <i class=" ri-chat-delete-line stepsvalidation"></i>Capital Allotted
                                                </a>
                                            </li>
                                            <li class="nav-item ">
                                                <a class="nav-link " data-bs-toggle="tab" href="#Paid_Up_Share_Capital" role="tab">
                                                    <i class=" ri-chat-check-line stepsvalidation2"></i>Paid-Up Share Capital
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <script>
                                    // Initialize on page load - hide all class options initially
                                    document.addEventListener('DOMContentLoaded', function() {
                                        const capClassSelect = document.getElementById('cp_cap_class');
                                        const authCapClassSelect = document.getElementById('auth_cap_class');
                                        const issuedCapClassSelect = document.getElementById('issued_cap_class');
                                        const subscribedCapClassSelect = document.getElementById('subscribed_cap_class');
                                        const allottedCapClassSelect = document.getElementById('allotted_cap_class');
                                        const paidCapClassSelect = document.getElementById('paid_cap_class');

                                        // Hide all class options except the default "Select Class"
                                        for (let i = 1; i < capClassSelect.options.length; i++) {
                                            capClassSelect.options[i].hidden = true;
                                        }

                                        for (let i = 1; i < authCapClassSelect.options.length; i++) {
                                            authCapClassSelect.options[i].hidden = true;
                                        }

                                        for (let i = 1; i < issuedCapClassSelect.options.length; i++) {
                                            issuedCapClassSelect.options[i].hidden = true;
                                        }

                                        for (let i = 1; i < subscribedCapClassSelect.options.length; i++) {
                                            subscribedCapClassSelect.options[i].hidden = true;
                                        }

                                        for (let i = 1; i < allottedCapClassSelect.options.length; i++) {
                                            allottedCapClassSelect.options[i].hidden = true;
                                        }

                                        for (let i = 1; i < paidCapClassSelect.options.length; i++) {
                                            paidCapClassSelect.options[i].hidden = true;
                                        }
                                    });

                                    function removeCapitalClass(selectedType) {
                                        const capClassSelect = document.getElementById('cp_cap_class');
                                        const options = capClassSelect.options;

                                        // Reset selection to default
                                        capClassSelect.selectedIndex = 0;

                                        // Show/hide logic:
                                        for (let i = 1; i < options.length; i++) {
                                            const option = options[i];

                                            if (selectedType === "") {
                                                // Hide all options if no type is selected
                                                option.hidden = true;
                                            } else {
                                                // Show only options that match the selected type
                                                option.hidden = (option.dataset.cp_id !== selectedType);
                                            }
                                        }
                                    }
                                </script>
                                <div class="card-body">
                                    <!-- Tab panes -->
                                    <div class="tab-content text-muted">
                                        <div class="tab-pane active" id="Create_Types_of_Capital" role="tabpanel">
                                            <div class="live-preview">
                                                <div class="row">
                                                    <!-- Type of Capital with Add Button -->
                                                    <div class="col-md-6 reduceGap">
                                                        <div class="row align-items-center">
                                                            <div class="col-md-4">
                                                                <label for="cp_id" class="form-label">Type of Capital</label>
                                                            </div>
                                                            <div class="col-md-8">
                                                                <select class="form-select" name="cp_id" id="cp_id" onchange="removeCapitalClass(this.value);">
                                                                    <option value="">Select Type of Capital</option>
                                                                    <?php foreach ($capitalData as $capital) : ?>
                                                                        <option
                                                                            value="<?= $capital['cp_id']; ?>"
                                                                            data-name="<?= htmlspecialchars($capital['cp_name']); ?>">
                                                                            <?= htmlspecialchars($capital['cp_name']); ?>
                                                                        </option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-2 d-none">
                                                                <button type="button" id="addCapitalBtn" class="btn btn-info">
                                                                    <i class="ri-add-circle-line align-middle me-1"></i>Add
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Class of Capital -->
                                                    <div class="col-md-6 reduceGap">
                                                        <div class="row align-items-center">
                                                            <div class="col-md-4">
                                                                <label for="cp_cap_class" class="form-label">Class of Capital</label>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <select class="form-select" name="cp_cap_class" id="cp_cap_class" onchange="setUpdateSaveOption_1(this.value);">
                                                                    <option value="">Select Class</option>
                                                                    <?php foreach ($capitalClassData as $capital) : ?>
                                                                        <option
                                                                            value="<?= $capital['cp_cl_id']; ?>"
                                                                            data-cp_id="<?= $capital['cp_id']; ?>"
                                                                            data-class_name="<?= $capital['cp_cl_name']; ?>"
                                                                            data-cm_id="<?= $capital['cm_id']; ?>"
                                                                            data-created_by="<?= $capital['created_by']; ?>">
                                                                            <?= htmlspecialchars($capital['cp_cl_name']); ?>
                                                                        </option>
                                                                    <?php endforeach; ?>

                                                                    <?php
                                                                    // Check if session values exist
                                                                    $session = session();
                                                                    if (
                                                                        $session->has('session_class_client_id') &&
                                                                        $session->has('session_class_client_name') &&
                                                                        $session->has('session_class_type_id')
                                                                    ) :
                                                                    ?>
                                                                        <option
                                                                            value="99999"
                                                                            data-cp_id="<?= $session->get('session_class_type_id'); ?>"
                                                                            data-class_name="<?= $session->get('session_class_name'); ?>"
                                                                            data-cm_id="<?= $session->get('session_class_type_id'); ?>"
                                                                            selected="selected">
                                                                            <?= htmlspecialchars($session->get('session_class_client_name')); ?>
                                                                        </option>
                                                                    <?php endif; ?>
                                                                </select>
                                                            </div>


                                                            <div class="col-md-2 reduceGap">
                                                                <button type="button" id="updateCapitalClassBtn" class="btn btn-warning d-none">
                                                                    <i class="ri-add-circle-line align-middle me-1"></i>Update
                                                                </button>
                                                                <button type="button" id="addCapitalClassBtnXX" class="btn btn-info d-none">
                                                                    <i class="ri-add-circle-line align-middle me-1"></i>Add
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Capital Rate -->
                                                    <div class="col-md-6 reduceGap">
                                                        <div class="row align-items-center">
                                                            <div class="col-md-4">
                                                                <label for="cp_cap_rate" class="form-label">Nominal Value</label>
                                                            </div>
                                                            <div class="col-md-8">
                                                                <input type="number" step="0.01" class="form-control input_color" id="cp_cap_rate" name="cp_cap_rate" placeholder="Enter Nominal Value">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6" style="margin-top: 0; margin-bottom: 0;">
                                                        <div class="row align-items-center">
                                                            <div class="col-md-4" style="margin-top: 0; margin-bottom: 0;"></div>
                                                            <div class="col-md-8" style="margin-top: 0; margin-bottom: 0;">
                                                                <p class="text-muted" id="addCapitalClassBtn" style="cursor: pointer; margin-top: 0; margin-bottom: 0;">
                                                                    <small>
                                                                        <i class="ri-information-line"></i> Add more classes of capital click here
                                                                    </small>
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>

                                                <input type="hidden" id="existCapClassId" name="existCapClassId" value="0">

                                                <div class="col-md-12 reduceGap">
                                                    <!--  <div id="errorAlert" class="alert alert-danger d-none"></div> -->
                                                </div>

                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-12">
                                                    <div class="text-center p-2">
                                                        <button class="btn btn-success d-none" id="updateBtn1">Update Type of Capital</button>
                                                        <button class="btn btn-primary" id="saveBtnMore">Save and Create More Types</button>
                                                        <button class="btn btn-primary" id="saveBtn1">Save and  Move Next</button>
                                                        <!--  <button class="btn btn-danger">Cancel</button> -->
                                                    </div>
                                                </div>
                                            </div>





                                            <hr>
                                            <div class="row">
                                                <label for="">List of Capital For :
                                                    <?php if (session()->has('selected_company_name')): ?>
                                                        <span id="companyNameDisplay"><?= session()->get('selected_company_name'); ?></span>
                                                    <?php else: ?>
                                                        <span id="companyNameDisplay"></span>
                                                    <?php endif; ?>
                                                </label>
                                            </div>

                                            <div class="table-responsive table-card mt-1">
                                                <table class="table align-middle table-nowrap" id="customerTable">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>Type of Capital</th>
                                                            <th>Class of Capital</th>
                                                            <th>Nominal Value</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="list form-check-all">
                                                        <?php foreach ($clientCapitalData as $capital): ?>
                                                            <tr>
                                                                <!-- Type of Capital (from capital_master) -->
                                                                <td><?= $capital['cp_name'] ?></td>
                                                                <td><?= $capital['cp_cl_name'] ?></td>
                                                                <td><?= $capital['cp_cap_rate'] ?></td>
                                                                <!-- Action -->
                                                                <td>
                                                                    <div class="dropdown">
                                                                        <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown" aria-expanded="false">
                                                                            <img width="30px" src="assets/images/menu.png" alt="">
                                                                        </a>
                                                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                                                            <li>
                                                                                <a class="dropdown-item edit-capital" href="#"
                                                                                    data-id="<?= $capital['cp_dt_id'] ?>"
                                                                                    data-cp-id="<?= $capital['cp_id'] ?>"
                                                                                    data-cp-class="<?= $capital['cp_cap_class'] ?>"
                                                                                    data-cap-rate="<?= $capital['cp_cap_rate'] ?>"
                                                                                    data-dt-id="<?= $capital['cp_dt_id'] ?>">
                                                                                    Edit
                                                                                </a>
                                                                            </li>
                                                                            <li><a class="dropdown-item delete-capital" href="#" data-id="<?= $capital['cp_dt_id'] ?>">Delete</a></li>
                                                                        </ul>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>

                                                        <?php if (empty($clientCapitalData)): ?>
                                                            <tr>
                                                                <td colspan="7" class="text-center">No capital records found</td>
                                                            </tr>
                                                        <?php endif; ?>
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>







                                        <script>
                                            document.addEventListener("DOMContentLoaded", function() {
                                                const select = document.getElementById("cp_id");
                                                select.focus();

                                                // Attempt to simulate dropdown opening (mostly works in Chrome)
                                                const event = new KeyboardEvent('keydown', {
                                                    key: 'ArrowDown',
                                                    code: 'ArrowDown',
                                                    keyCode: 40,
                                                    which: 40,
                                                    bubbles: true
                                                });
                                                select.dispatchEvent(event);
                                            });


                                            document.addEventListener("DOMContentLoaded", function() {
                                                const authCapTypeSelect = document.getElementById("auth_cap_type");

                                                if (authCapTypeSelect.value) {
                                                    removeClassData(authCapTypeSelect.value);
                                                }
                                            });

                                            function removeClassData(selectedType) {
                                                const authCapClassSelect = document.getElementById('auth_cap_class');
                                                const options = authCapClassSelect.options;
                                                let visibleOptions = [];

                                                for (let i = 1; i < options.length; i++) {
                                                    const option = options[i];
                                                    const cpId = option.getAttribute('data-cp_id');

                                                    if (!selectedType) {
                                                        option.hidden = false;
                                                        visibleOptions.push(option);
                                                    } else {
                                                        const shouldShow = cpId === selectedType;
                                                        option.hidden = !shouldShow;
                                                        if (shouldShow) {
                                                            visibleOptions.push(option);
                                                        }
                                                    }
                                                }

                                                // Auto-select if only one visible option
                                                if (visibleOptions.length === 1) {
                                                    visibleOptions[0].selected = true;
                                                    authCapClassSelect.dispatchEvent(new Event('change')); // trigger change handler
                                                } else {
                                                    authCapClassSelect.selectedIndex = 0; // default option
                                                }
                                            }


                                            function removeIssuedClassData(selectedType) {
                                                const issuedCapClassSelect = document.getElementById('issued_cap_class');
                                                const options = issuedCapClassSelect.options;

                                                // Show/hide logic:
                                                for (let i = 1; i < options.length; i++) {
                                                    const option = options[i];
                                                    // If "Select Capital Type" (empty) is chosen, show ALL options
                                                    if (selectedType === "") {
                                                        option.hidden = false;
                                                    }
                                                    // Otherwise, show only matching options
                                                    else {
                                                        option.hidden = (option.dataset.cp_id !== selectedType);
                                                    }
                                                }

                                                // Reset selection to default
                                                issuedCapClassSelect.selectedIndex = 0;
                                            }

                                            function removeSubscribedClassData(selectedType) {
                                                const subscribedCapClassSelect = document.getElementById('subscribed_cap_class');
                                                const options = subscribedCapClassSelect.options;

                                                // Show/hide logic:
                                                for (let i = 1; i < options.length; i++) {
                                                    const option = options[i];
                                                    // If "Select Capital Type" (empty) is chosen, show ALL options
                                                    if (selectedType === "") {
                                                        option.hidden = false;
                                                    }
                                                    // Otherwise, show only matching options
                                                    else {
                                                        option.hidden = (option.dataset.cp_id !== selectedType);
                                                    }
                                                }

                                                // Reset selection to default
                                                subscribedCapClassSelect.selectedIndex = 0;
                                            }

                                            function removeAllottedCapitalClass(selectedType) {
                                                const allottedCapClassSelect = document.getElementById('allotted_cap_class');
                                                const options = allottedCapClassSelect.options;

                                                // Show/hide logic:
                                                for (let i = 1; i < options.length; i++) {
                                                    const option = options[i];
                                                    // If "Select Capital Type" (empty) is chosen, show ALL options
                                                    if (selectedType === "") {
                                                        option.hidden = false;
                                                    }
                                                    // Otherwise, show only matching options
                                                    else {
                                                        option.hidden = (option.dataset.cp_id !== selectedType);
                                                    }
                                                }

                                                // Reset selection to default
                                                allottedCapClassSelect.selectedIndex = 0;
                                            }








                                            document.addEventListener("DOMContentLoaded", function() {
                                                const authCapTypeSelect = document.getElementById("paid_cap_type");

                                                if (authCapTypeSelect.value) {
                                                    removePaidCapitalClass(authCapTypeSelect.value);
                                                }
                                            });

                                            function removePaidCapitalClass(selectedType) {
                                                const paidCapClassSelect = document.getElementById('paid_cap_class');
                                                const options = paidCapClassSelect.options;
                                                let visibleOptions = [];

                                                for (let i = 1; i < options.length; i++) {
                                                    const option = options[i];
                                                    const cpId = option.getAttribute('data-cp_id');

                                                    if (selectedType === "") {
                                                        option.hidden = false;
                                                        visibleOptions.push(option);
                                                    } else {
                                                        const shouldShow = cpId === selectedType;
                                                        option.hidden = !shouldShow;

                                                        if (shouldShow) {
                                                            visibleOptions.push(option);
                                                        }
                                                    }
                                                }

                                                // Auto-select logic
                                                if (visibleOptions.length === 1) {
                                                    visibleOptions[0].selected = true;
                                                    paidCapClassSelect.dispatchEvent(new Event('change')); // trigger onchange logic if any
                                                } else {
                                                    paidCapClassSelect.selectedIndex = 0; // Reset to default ("Select Capital Class")
                                                }
                                            }

function getAuthCapitalDistinctFromAndToPromise() {
    return new Promise((resolve, reject) => {
        const capitalType = $('#auth_cap_type').val();
        const capitalClass = $('#auth_cap_class').val();
        const noOfShare = parseInt($('#auth_no_shares').val()) || 0;
        const client_nick_id = $('#clientNickOption').val();

        if (!capitalType || !capitalClass || !client_nick_id || noOfShare <= 0) {
            return reject("Missing required fields.");
        }

        $.ajax({
            url: "<?= site_url('/getAuthCapitalDistinctFromAndTo') ?>",
            type: "POST",
            dataType: 'json',
            data: {
                client_nick_id,
                capitalType,
                capitalClass,
                noOfShares: noOfShare
            },
            success: function (res) {
                if (res.status === 'error') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        text: res.message
                    }).then(() => {
                        location.reload(); // optional
                    });
                    $('#auth_cap_distin_from').val('');
                    $('#auth_cap_distin_to').val('');
                    reject(res.message);
                } else {
                    $('#auth_cap_distin_from').val(res.next_from);
                    $('#auth_cap_distin_to').val(res.next_to);
                    resolve(true);
                }
            },
            error: function () {
                Swal.fire("Error", "Could not calculate distinctive numbers.", "error");
                reject("AJAX Error");
            }
        });
    });
}




                                            function getIssuedCapitalDistinctFromAndTo() {
                                                var capitalType = document.getElementById('issued_cap_type').value;
                                                var capitalClass = document.getElementById('issued_cap_class').value;
                                                let noOfShare = parseInt(document.getElementById('issued_no_shares').value) || 0; // Ensure number
                                                var client_nick_id = $('#clientNickOption').val();

                                                $.ajax({
                                                    url: "<?php echo site_url('/getIssuedCapitalDistinctFromAndTo') ?>",
                                                    type: "POST",
                                                    dataType: 'json',
                                                    data: {
                                                        client_nick_id: client_nick_id,
                                                        capitalType: capitalType,
                                                        capitalClass: capitalClass
                                                    },
                                                    success: function(data) {

                                                        let nextDistinctFrom = 1; // Default starting value
                                                        let nextDistinctTo = noOfShare; // Default end value

                                                        if (data && data.length > 0) {
                                                            const lastRecord = data[data.length - 1];
                                                            nextDistinctFrom = 1;
                                                            nextDistinctTo = nextDistinctFrom + noOfShare - 1;
                                                        }

                                                        // Only update if we have valid numbers
                                                        if (!isNaN(nextDistinctFrom) && !isNaN(nextDistinctTo)) {
                                                            document.getElementById('issued_cap_distin_from').value = nextDistinctFrom;
                                                            document.getElementById('issued_cap_distin_to').value = nextDistinctTo;
                                                        } else {
                                                            console.error("Invalid calculation values");
                                                        }
                                                    },
                                                    error: function(jqXHR, textStatus, errorThrown) {
                                                        console.error("AJAX Error:", textStatus, errorThrown);
                                                        console.log("Full response:", jqXHR.responseText);
                                                        alert("Error occurred while fetching data");
                                                    }
                                                });
                                            }

                                            function getSubscribedCapitalDistinctFromAndTo() {
                                                var capitalType = document.getElementById('subscribed_cap_type').value;
                                                var capitalClass = document.getElementById('subscribed_cap_class').value;
                                                let noOfShare = parseInt(document.getElementById('subscribed_no_shares').value) || 0; // Ensure number
                                                var client_nick_id = $('#clientNickOption').val();

                                                $.ajax({
                                                    url: "<?php echo site_url('/getSubscribedCapitalDistinctFromAndTo') ?>",
                                                    type: "POST",
                                                    dataType: 'json',
                                                    data: {
                                                        client_nick_id: client_nick_id,
                                                        capitalType: capitalType,
                                                        capitalClass: capitalClass
                                                    },
                                                    success: function(data) {

                                                        let nextDistinctFrom = 1; // Default starting value
                                                        let nextDistinctTo = noOfShare; // Default end value

                                                        if (data && data.length > 0) {
                                                            const lastRecord = data[data.length - 1];
                                                            nextDistinctFrom = parseInt(lastRecord.max_distin_to) + 1;
                                                            nextDistinctTo = nextDistinctFrom + noOfShare - 1;
                                                        }

                                                        // Only update if we have valid numbers
                                                        if (!isNaN(nextDistinctFrom) && !isNaN(nextDistinctTo)) {
                                                            document.getElementById('subscribed_cap_distin_from').value = nextDistinctFrom;
                                                            document.getElementById('subscribed_cap_distin_to').value = nextDistinctTo;
                                                        } else {
                                                            console.error("Invalid calculation values");
                                                        }
                                                    },
                                                    error: function(jqXHR, textStatus, errorThrown) {
                                                        console.error("AJAX Error:", textStatus, errorThrown);
                                                        console.log("Full response:", jqXHR.responseText);
                                                        alert("Error occurred while fetching data");
                                                    }
                                                });
                                            }

                                            function getAllottedCapitalDistinctFromAndTo() {
                                                var capitalType = document.getElementById('allotted_cap_type').value;
                                                var capitalClass = document.getElementById('allotted_cap_class').value;
                                                let noOfShare = parseInt(document.getElementById('allotted_no_shares').value) || 0; // Ensure number
                                                var client_nick_id = $('#clientNickOption').val();

                                                $.ajax({
                                                    url: "<?php echo site_url('/getAllottedCapitalDistinctFromAndTo') ?>",
                                                    type: "POST",
                                                    dataType: 'json',
                                                    data: {
                                                        client_nick_id: client_nick_id,
                                                        capitalType: capitalType,
                                                        capitalClass: capitalClass
                                                    },
                                                    success: function(data) {

                                                        let nextDistinctFrom = 1; // Default starting value
                                                        let nextDistinctTo = noOfShare; // Default end value

                                                        if (data && data.length > 0) {
                                                            const lastRecord = data[data.length - 1];
                                                            nextDistinctFrom = parseInt(lastRecord.max_distin_to) + 1;
                                                            nextDistinctTo = nextDistinctFrom + noOfShare - 1;
                                                        }

                                                        // Only update if we have valid numbers
                                                        if (!isNaN(nextDistinctFrom) && !isNaN(nextDistinctTo)) {
                                                            document.getElementById('allotted_cap_distin_from').value = nextDistinctFrom;
                                                            document.getElementById('allotted_cap_distin_to').value = nextDistinctTo;
                                                        } else {
                                                            console.error("Invalid calculation values");
                                                        }
                                                    },
                                                    error: function(jqXHR, textStatus, errorThrown) {
                                                        console.error("AJAX Error:", textStatus, errorThrown);
                                                        console.log("Full response:", jqXHR.responseText);
                                                        alert("Error occurred while fetching data");
                                                    }
                                                });
                                            }

                                          function getPaidCapitalDistinctFromAndTo() {
    // Block if we're in edit mode and user hasn't changed anything
    if (typeof isEditMode !== 'undefined' && isEditMode === true && !manualInputStarted) {
        console.log("Skipped auto calculation during edit mode.");
        return;
    }

    const capitalType = document.getElementById('paid_cap_type').value;
    const capitalClass = document.getElementById('paid_cap_class').value;
    const noOfShare = parseInt(document.getElementById('paid_no_shares').value) || 0;
    const client_nick_id = $('#clientNickOption').val();

    if (!capitalType || !capitalClass || !client_nick_id || noOfShare <= 0) {
        console.warn("Required values missing for calculation.");
        return;
    }

    $.ajax({
        url: "<?= site_url('/getPaidCapitalDistinctFromAndTo') ?>",
        type: "POST",
        dataType: 'json',
        data: {
            client_nick_id: client_nick_id,
            capitalType: capitalType,
            capitalClass: capitalClass
        },
        success: function (data) {
            let nextDistinctFrom = 1;

            if (Array.isArray(data) && data.length > 0) {
                const lastRecord = data[data.length - 1];
                const lastTo = parseInt(lastRecord.max_distin_to || 0);

                if (!isNaN(lastTo)) {
                    nextDistinctFrom =  1;
                }
            }

            const nextDistinctTo = nextDistinctFrom + noOfShare - 1;

            // Pad and update only if valid
            if (!isNaN(nextDistinctFrom) && !isNaN(nextDistinctTo)) {
                $('#paid_cap_distin_from').val(String(nextDistinctFrom).padStart(6, '0'));
                $('#paid_cap_distin_to').val(String(nextDistinctTo).padStart(6, '0'));
            } else {
                console.error("Invalid calculated values", { nextDistinctFrom, nextDistinctTo });
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            console.error("AJAX Error:", textStatus, errorThrown);
            console.log("Response:", jqXHR.responseText);
            Swal.fire("Error", "Could not calculate distinctive numbers. Please try again.", "error");
        }
    });
}



function setAuthCapitalAmount() {
    if (typeof isEditMode !== 'undefined' && isEditMode === true) {
        return;
    }

    const capClassSelect = document.getElementById('auth_cap_class');
    const selectedOption = capClassSelect.options[capClassSelect.selectedIndex];
    const capRate = parseFloat(selectedOption?.dataset?.caprate) || 0;

    const noOfShares = parseFloat(document.getElementById('auth_no_shares').value) || 0;
    const totalCapital = noOfShares * capRate;

    document.getElementById('auth_capital_amount').value = formatCurrency(totalCapital);

    
}

function formatCurrency(amount) {
    return amount.toLocaleString('en-IN', {
        maximumFractionDigits: 0
    });
}



                                            function setIssuedCapitalAmount() {
                                                // Get the capital class select element
                                                const capClassSelect = document.getElementById('issued_cap_class');
                                                const selectedOption = capClassSelect.options[capClassSelect.selectedIndex];
                                                const capRate = parseFloat(selectedOption.dataset.caprate) || 0;
                                                const noOfShares = parseFloat(document.getElementById('issued_no_shares').value) || 0;

                                                // Calculate the total capital
                                                let totalCapital = noOfShares * capRate;
                                                totalCapital = totalCapital;

                                                const authCapAmountField = document.getElementById('issued_cap_amount');
                                                authCapAmountField.value = totalCapital;
                                                getIssuedCapitalDistinctFromAndTo();
                                            }

                                            function setSubscribedCapitalAmount() {
                                                // Get the capital class select element
                                                const capClassSelect = document.getElementById('subscribed_cap_class');
                                                const selectedOption = capClassSelect.options[capClassSelect.selectedIndex];
                                                const capRate = parseFloat(selectedOption.dataset.caprate) || 0;
                                                const noOfShares = parseFloat(document.getElementById('subscribed_no_shares').value) || 0;

                                                // Calculate the total capital
                                                let totalCapital = noOfShares * capRate;
                                                totalCapital = totalCapital;

                                                const authCapAmountField = document.getElementById('subscribed_cap_amount');
                                                authCapAmountField.value = totalCapital;
                                                getSubscribedCapitalDistinctFromAndTo();
                                            }

                                            function setAllottedCapitalAmount() {
                                                // Get the capital class select element
                                                const capClassSelect = document.getElementById('allotted_cap_class');
                                                const selectedOption = capClassSelect.options[capClassSelect.selectedIndex];
                                                const capRate = parseFloat(selectedOption.dataset.caprate) || 0;
                                                const noOfShares = parseFloat(document.getElementById('allotted_no_shares').value) || 0;

                                                // Calculate the total capital
                                                let totalCapital = noOfShares * capRate;
                                                totalCapital = totalCapital;

                                                const authCapAmountField = document.getElementById('allotted_cap_amount');
                                                authCapAmountField.value = totalCapital;
                                                getAllottedCapitalDistinctFromAndTo();
                                            }

function setPaidCapitalAmount() {

    if (typeof isEditMode !== 'undefined' && isEditMode === true) {
        return; 
    }

    const capClassSelect = document.getElementById('paid_cap_class');
    const selectedOption = capClassSelect.options[capClassSelect.selectedIndex];
    const capRate = parseFloat(selectedOption?.dataset?.caprate) || 0;

    const noOfShares = parseFloat(document.getElementById('paid_no_shares').value) || 0;
    const totalCapital = noOfShares * capRate;

    document.getElementById('paid_capital_amount').value = formatCurrency(totalCapital);

    if (typeof getPaidCapitalDistinctFromAndTo === 'function') {
        getPaidCapitalDistinctFromAndTo();
    }
}




                                            let maxAuthNoOfsharesToPaid = 0;

                                            function checkExistAuthCapital() {
                                                const classType = document.getElementById('paid_cap_class').value;
                                                var formData = new FormData();
                                                formData.append('classType', classType);
                                                $.ajax({
                                                    url: "<?= base_url('/getAuthCapitalSaveShare') ?>",
                                                    type: "POST",
                                                    data: formData,
                                                    processData: false,
                                                    contentType: false,
                                                    dataType: "json",
                                                    success: function(response) {
                                                        document.getElementById('paid_no_shares').value = 0; // response.auth_no_shares;

                                                        //show showNoOfSharesDiv div
                                                        document.getElementById('showNoOfSharesDivLable').style.display = 'block';
                                                        document.getElementById('showNoOfSharesDiv').style.display = 'block';
                                                        maxAuthNoOfsharesToPaid = response.auth_no_shares;
                                                        document.getElementById('showNoOfSharesDiv').innerHTML = 'Total No of Authorized Share Capital : ' + response.auth_no_shares;
                                                        document.getElementById('paid_no_shares').focus();
                                                        setPaidCapitalAmount();
                                                    },
                                                    error: function(xhr) {

                                                    }
                                                });
                                            }
                                        </script>

                                        <div class="tab-pane" id="Authorized_Share_Capital" role="tabpanel">

                                            <div class="row">
                                                <!-- Type of Share Capital -->
                                                <div class="col-md-6 reduceGap">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="auth_cap_type" class="form-label">Type of Share Capital</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <select class="form-select" name="auth_cap_type" id="auth_cap_type" required onchange="removeClassData(this.value)">
                                                                <option value="">Select Capital Type</option>
                                                                <?php
                                                                $isSingleOption = count($clientCapitalTypeGroupData) === 1;
                                                                foreach ($clientCapitalTypeGroupData as $capitalType): ?>
                                                                    <option value="<?= $capitalType['cp_id'] ?>"
                                                                        data-cp-name="<?= $capitalType['cp_name'] ?>"
                                                                        <?= $isSingleOption ? 'selected' : '' ?>>
                                                                        <?= $capitalType['cp_name'] ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>



                                                <div class="col-md-6 reduceGap">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="auth_cap_class" class="form-label">Class of Share Capital</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <select class="form-select" name="auth_cap_class" id="auth_cap_class" required onchange="setAuthCapitalAmount()">
                                                                <option value="">Select Capital Class</option>
                                                                <?php foreach ($clientCapitalData as $capital): ?>
                                                                    <option value="<?= $capital['cp_dt_id'] ?>"
                                                                        data-cp_id="<?= $capital['cp_id'] ?>"
                                                                        data-capRate="<?= $capital['cp_cap_rate'] ?>">
                                                                        <?= $capital['cp_cl_name'] ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- No. of Shares -->
                                                <div class="col-md-6 reduceGap">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="auth_no_shares" class="form-label">No. of Shares</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <input type="number" class="form-control input_color"
                                                                name="auth_no_shares" id="auth_no_shares"
                                                                placeholder="Enter No. of Shares" required oninput="setAuthCapitalAmount()">
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Amount of Authorized Capital -->
                                                <div class="col-md-6 reduceGap">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="auth_capital_amount" class="form-label">Authorized Capital</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <input type="text" class="form-control input_color"
                                                                name="auth_capital_amount" id="auth_capital_amount"
                                                                placeholder="Amount of Authorized Capital" readonly>
                                                            <?php if (!empty($authCapital)): ?>
                                                                <label for="auth_capital" class="form-label">Authorized Capital As Per ROC ₹  <?= esc(formatIndianCurrency($authCapital)) ?></label><?php endif; ?>

                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 reduceGap">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="auth_cap_distin_from" class="form-label">Distinctive No. From</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <input type="number" class="form-control input_color"
                                                                name="auth_cap_distin_from" id="auth_cap_distin_from"
                                                                placeholder="Distinctive No. From" required oninput="setAuthCapitalAmount()">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 reduceGap">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="auth_cap_distin_to" class="form-label">Distinctive No. To</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <input type="number" class="form-control input_color"
                                                                name="auth_cap_distin_to" id="auth_cap_distin_to"
                                                                placeholder="Distinctive No. To" required disabled>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Error Message -->
                                                <div class="col-md-12 mb-2">
                                                    <!--  <div id="errorAuthAlert" class="alert alert-danger d-none"></div> -->
                                                </div>
                                            </div>

                                            <div class="row mt-2">
                                                <div class="col-12">
                                                    <div class="text-center p-2">
                                                        <input type="hidden" name="auth_cap_id" id="auth_cap_id">
                                                        <button type="button" class="btn btn-primary" id="saveAuthCapitalMore">Save and Create More</button>
                                                        <button type="button" class="btn btn-primary" id="saveAuthCapital">Save and  Move Next</button>
                                                        <button type="button" class="btn btn-success d-none" id="updateBtnAuth">Update Authorized Share Capital</button>
                                                        <!-- <button type="reset" class="btn btn-secondary">Cancel</button> -->
                                                    </div>
                                                </div>
                                            </div>

                                            <hr>
                                            <div class="table-responsive table-card mt-4">
                                                <h6 class="card-title">Authorized Share Capital List :
                                                    <?php if (session()->has('selected_company_name')): ?>
                                                        <span id="companyNameDisplay"><?= session()->get('selected_company_name'); ?></span>
                                                    <?php else: ?>
                                                        <span id="companyNameDisplay"></span>
                                                    <?php endif; ?>
                                                </h6>
                                                <table class="table align-middle table-nowrap" id="authCapitalTable">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>Type of Capital</th>
                                                            <th>Class of Capital</th>
                                                            <th>No. of Shares</th>
                                                            <th>Amount of Capital</th>
                                                            <th>Distinctive From</th>
                                                            <th>Distinctive To</th>
                                                            <th>Created At</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="list form-check-all">
                                                        <?php foreach ($clientAuthCapitalData as $authCapital): ?>
                                                            <tr>
                                                                <td><?= $authCapital['cp_name'] ?></td>
                                                                <td><?= $authCapital['cp_cl_name'] ?></td>

                                                                <td><?= $authCapital['auth_no_shares'] ?></td>
                                                                <td><?= ($authCapital['auth_cap_amount'] ) ?></td>
                                                                <td><?= str_pad($authCapital['auth_cap_distin_from'], 6, '0', STR_PAD_LEFT) ?></td>
                                                                <td><?= str_pad($authCapital['auth_cap_distin_to'], 6, '0', STR_PAD_LEFT) ?></td>
                                                                <td><?= date('d/m/Y', strtotime($authCapital['created_at'])) ?></td>

                                                                <!-- Action -->
                                                                <td>
                                                                    <div class="dropdown">
                                                                        <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown" aria-expanded="false">
                                                                            <img width="30px" src="assets/images/menu.png" alt="">
                                                                        </a>
                                                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                                                            <li>
                                                                                <a href="#" class="dropdown-item edit-auth-capital"
                                                                                    data-id="<?= $authCapital['clt_auth_cap_id'] ?>"
                                                                                    data-cp-id="<?= $authCapital['auth_cap_type'] ?>"
                                                                                    data-cp-class-id="<?= $authCapital['auth_cap_class'] ?>"
                                                                                    data-shares="<?= $authCapital['auth_no_shares'] ?>"
                                                                                    data-amount="<?= $authCapital['auth_cap_amount'] ?>"
                                                                                    data-from="<?= $authCapital['auth_cap_distin_from'] ?>"
                                                                                    data-to="<?= $authCapital['auth_cap_distin_to'] ?>">Edit</a>

                                                                            </li>
                                                                            <li><a class="dropdown-item delete-auth-capital" href="#" data-id="<?= $authCapital['clt_auth_cap_id'] ?>">Delete</a></li>
                                                                        </ul>

                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>

                                                        <?php if (empty($clientAuthCapitalData)): ?>
                                                            <tr>
                                                                <td colspan="4" class="text-center">No authorized capital records found</td>
                                                            </tr>
                                                        <?php endif; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>




                                        <div class="tab-pane" id="Capital_issues" role="tabpanel">

                                            <div class="row">
                                                <!-- Type of Share Capital -->
                                                <div class="col-md-6 reduceGap">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="issued_cap_type" class="form-label">Type of Share Capital</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <select class="form-select" name="issued_cap_type" id="issued_cap_type" required onchange="removeIssuedClassData(this.value)">
                                                                <option value="">Select Capital Type</option>
                                                                <?php foreach ($clientCapitalTypeGroupData as $capitalType): ?>
                                                                    <option value="<?= $capitalType['cp_id'] ?>"
                                                                        data-cp-name="<?= $capitalType['cp_name'] ?>">
                                                                        <?= $capitalType['cp_name'] ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>


                                                <div class="col-md-6 reduceGap">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="issued_cap_class" class="form-label">Class of Share Capital</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <select class="form-select" name="issued_cap_class" id="issued_cap_class" required onchange="setIssuedCapitalAmount()">
                                                                <option value="">Select Capital Class</option>
                                                                <?php foreach ($clientCapitalData as $capital): ?>
                                                                    <option value="<?= $capital['cp_dt_id'] ?>"
                                                                        data-cp_id="<?= $capital['cp_id'] ?>"
                                                                        data-capRate="<?= $capital['cp_cap_rate'] ?>">
                                                                        <?= $capital['cp_cl_name'] ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- No. of Shares -->
                                                <div class="col-md-6 reduceGap">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="issued_no_shares" class="form-label">No. of Shares</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <input type="number" class="form-control input_color"
                                                                name="issued_no_shares" id="issued_no_shares"
                                                                placeholder="Enter No. of Shares" required oninput="setIssuedCapitalAmount()">
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Amount of Authorized Capital -->
                                                <div class="col-md-6 reduceGap">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="issued_cap_amount" class="form-label">Authorized Capital</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <input type="number" class="form-control input_color"
                                                                name="issued_cap_amount" id="issued_cap_amount"
                                                                placeholder="Amount of Authorized Capital" required disabled>

                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 reduceGap">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="issued_cap_distin_from" class="form-label">Distinctive No. From</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <input type="number" class="form-control input_color"
                                                                name="issued_cap_distin_from" id="issued_cap_distin_from"
                                                                placeholder="Distinctive No. From" required oninput="setIssuedCapitalAmount()">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 reduceGap">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="issued_cap_distin_to" class="form-label">Distinctive No. To</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <input type="number" class="form-control input_color"
                                                                name="issued_cap_distin_to" id="issued_cap_distin_to"
                                                                placeholder="Distinctive No. To" required disabled>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Error Message -->
                                                <div class="col-md-12 reduceGap">
                                                    <div id="errorIssuedAlert" class="alert alert-danger d-none"></div>
                                                </div>
                                            </div>

                                            <div class="row mt-2">
                                                <div class="col-12">
                                                    <div class="text-center p-2">
                                                        <button type="submit" class="btn btn-primary" id="saveIssuedCapital">Save Issued Share Capital</button>
                                                        <!--  <button type="reset" class="btn btn-secondary">Cancel</button> -->
                                                    </div>
                                                </div>
                                            </div>

                                            <hr>
                                            <h6 class="card-title">Details of Issued Share Capital</h6>
                                            <div class="table-responsive table-card mt-4">
                                                <table class="table align-middle table-nowrap" id="issuedCapitalTable">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>Type of Capital</th>
                                                            <th>Class of Capital</th>
                                                            <th>No. of Shares</th>
                                                            <th>Amount of Capital</th>
                                                            <th>Distinctive From</th>
                                                            <th>Distinctive To</th>
                                                            <th>Created At</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="list form-check-all">
                                                        <?php foreach ($clientIssuedCapitalData as $issuedCap): ?>
                                                            <tr>
                                                                <td><?= $issuedCap['cp_name'] ?></td>
                                                                <td><?= $issuedCap['cp_cl_name'] ?></td>

                                                                <td><?= $issuedCap['issued_no_shares'] ?></td>
                                                                <td><?= number_format($issuedCap['issued_cap_amount'] ?? 0, 2) ?></td>
                                                                <td><?= $issuedCap['issued_cap_distin_from'] ?></td>
                                                                <td><?= $issuedCap['issued_cap_distin_to'] ?></td>
                                                                <td><?= $issuedCap['created_at'] ?></td>

                                                                <!-- Action -->
                                                                <td>
                                                                    <div class="dropdown">
                                                                        <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown" aria-expanded="false">
                                                                            <img width="30px" src="assets/images/menu.png" alt="">
                                                                        </a>
                                                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                                                            <li><a class="dropdown-item edit-issued-capital" href="#" data-id="<?= $issuedCap['clt_issued_cap_id'] ?>">Edit</a></li>
                                                                            <li><a class="dropdown-item delete-issued-capital" href="#" data-id="<?= $issuedCap['clt_issued_cap_id'] ?>">Delete</a></li>
                                                                        </ul>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>

                                                        <?php if (empty($clientIssuedCapitalData)): ?>
                                                            <tr>
                                                                <td colspan="4" class="text-center">No issued capital records found</td>
                                                            </tr>
                                                        <?php endif; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>


                                        <div class="tab-pane" id="Capital_subscribed" role="tabpanel">

                                            <div class="row">
                                                <!-- Type of Share Capital -->
                                                <div class="col-md-6 mb-3">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="subscribed_cap_type" class="form-label">Type of Share Capital</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <select class="form-select" name="subscribed_cap_type" id="subscribed_cap_type" required onchange="removeSubscribedClassData(this.value)">
                                                                <option value="">Select Capital Type</option>
                                                                <?php foreach ($clientCapitalTypeGroupData as $capitalType): ?>
                                                                    <option value="<?= $capitalType['cp_id'] ?>"
                                                                        data-cp-name="<?= $capitalType['cp_name'] ?>">
                                                                        <?= $capitalType['cp_name'] ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>


                                                <div class="col-md-6 mb-3">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="subscribed_cap_class" class="form-label">Class of Share Capital</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <select class="form-select" name="subscribed_cap_class" id="subscribed_cap_class" required onchange="setSubscribedCapitalAmount()">
                                                                <option value="">Select Capital Class</option>
                                                                <?php foreach ($clientCapitalData as $capital): ?>
                                                                    <option value="<?= $capital['cp_dt_id'] ?>"
                                                                        data-cp_id="<?= $capital['cp_id'] ?>"
                                                                        data-capRate="<?= $capital['cp_cap_rate'] ?>">
                                                                        <?= $capital['cp_cl_name'] ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- No. of Shares -->
                                                <div class="col-md-6 mb-3">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="subscribed_no_shares" class="form-label">No. of Shares</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <input type="number" class="form-control input_color"
                                                                name="subscribed_no_shares" id="subscribed_no_shares"
                                                                placeholder="Enter No. of Shares" required oninput="setSubscribedCapitalAmount()">
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Amount of Authorized Capital -->
                                                <div class="col-md-6 mb-3">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="subscribed_cap_amount" class="form-label">Authorized Capital</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <input type="number" class="form-control input_color"
                                                                name="subscribed_cap_amount" id="subscribed_cap_amount"
                                                                placeholder="Amount of Authorized Capital" required disabled>

                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="subscribed_cap_distin_from" class="form-label">Distinctive No. From</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <input type="number" class="form-control input_color"
                                                                name="subscribed_cap_distin_from" id="subscribed_cap_distin_from"
                                                                placeholder="Distinctive No. From" required oninput="setSubscribedCapitalAmount()">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="subscribed_cap_distin_to" class="form-label">Distinctive No. To</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <input type="number" class="form-control input_color"
                                                                name="subscribed_cap_distin_to" id="subscribed_cap_distin_to"
                                                                placeholder="Distinctive No. To" required disabled>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Error Message -->
                                                <div class="col-md-12 mb-2">
                                                    <div id="errorSubscribedAlert" class="alert alert-danger d-none"></div>
                                                </div>
                                            </div>

                                            <div class="row mt-2">
                                                <div class="col-12">
                                                    <div class="text-center p-2">
                                                        <button type="submit" class="btn btn-primary" id="saveSubscribedCapital">Save Subscribed Share Capital</button>
                                                        <!--  <button type="reset" class="btn btn-secondary">Cancel</button> -->
                                                    </div>
                                                </div>
                                            </div>

                                            <hr>
                                            <h6 class="card-title">Details of Subscribed Share Capital</h6>
                                            <div class="table-responsive table-card mt-4">
                                                <table class="table align-middle table-nowrap" id="subscribedCapitalTable">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>Type of Capital</th>
                                                            <th>Class of Capital</th>
                                                            <th>No. of Shares</th>
                                                            <th>Amount of Capital</th>
                                                            <th>Distinctive From</th>
                                                            <th>Distinctive To</th>
                                                            <th>Created At</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="list form-check-all">
                                                        <?php foreach ($clientSubscribedCapitalData as $subscribed): ?>
                                                            <tr>
                                                                <td><?= $subscribed['cp_name'] ?></td>
                                                                <td><?= $subscribed['cp_cl_name'] ?></td>

                                                                <td><?= $subscribed['subscribed_no_shares'] ?></td>
                                                                <td><?= number_format($subscribed['subscribed_cap_amount'] ?? 0, 2) ?></td>
                                                                <td><?= $subscribed['subscribed_cap_distin_from'] ?></td>
                                                                <td><?= $subscribed['subscribed_cap_distin_to'] ?></td>
                                                                <td><?= $subscribed['created_at'] ?></td>

                                                                <!-- Action -->
                                                                <td>
                                                                    <div class="dropdown">
                                                                        <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown" aria-expanded="false">
                                                                            <img width="30px" src="assets/images/menu.png" alt="">
                                                                        </a>
                                                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                                                            <li><a class="dropdown-item delete-subscribed-capital" href="#" data-id="<?= $subscribed['clt_subscribed_cap_id'] ?>">Delete</a></li>
                                                                        </ul>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>

                                                        <?php if (empty($clientSubscribedCapitalData)): ?>
                                                            <tr>
                                                                <td colspan="4" class="text-center">No subscribed capital records found</td>
                                                            </tr>
                                                        <?php endif; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>



                                        <div class="tab-pane" id="Capital_allotted" role="tabpanel">

                                            <div class="row">
                                                <!-- Type of Share Capital -->
                                                <div class="col-md-6 mb-3">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="allotted_cap_type" class="form-label">Type of Share Capital</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <select class="form-select" name="allotted_cap_type" id="allotted_cap_type" required onchange="removeAllottedCapitalClass(this.value)">
                                                                <option value="">Select Capital Type</option>
                                                                <?php foreach ($clientCapitalTypeGroupData as $capitalType): ?>
                                                                    <option value="<?= $capitalType['cp_id'] ?>"
                                                                        data-cp-name="<?= $capitalType['cp_name'] ?>">
                                                                        <?= $capitalType['cp_name'] ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>


                                                <div class="col-md-6 mb-3">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="allotted_cap_class" class="form-label">Class of Share Capital</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <select class="form-select" name="allotted_cap_class" id="allotted_cap_class" required onchange="setAllottedCapitalAmount()">
                                                                <option value="">Select Capital Class</option>
                                                                <?php foreach ($clientCapitalData as $capital): ?>
                                                                    <option value="<?= $capital['cp_dt_id'] ?>"
                                                                        data-cp_id="<?= $capital['cp_id'] ?>"
                                                                        data-capRate="<?= $capital['cp_cap_rate'] ?>">
                                                                        <?= $capital['cp_cl_name'] ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- No. of Shares -->
                                                <div class="col-md-6 mb-3">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="allotted_no_shares" class="form-label">No. of Shares</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <input type="number" class="form-control input_color"
                                                                name="allotted_no_shares" id="allotted_no_shares"
                                                                placeholder="Enter No. of Shares" required oninput="setAllottedCapitalAmount()">
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Amount of Authorized Capital -->
                                                <div class="col-md-6 mb-3">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="allotted_cap_amount" class="form-label">Authorized Capital</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <input type="number" class="form-control input_color"
                                                                name="allotted_cap_amount" id="allotted_cap_amount"
                                                                placeholder="Amount of Authorized Capital" required disabled>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="allotted_cap_distin_from" class="form-label">Distinctive No. From</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <input type="number" class="form-control input_color"
                                                                name="allotted_cap_distin_from" id="allotted_cap_distin_from"
                                                                placeholder="Distinctive No. From" required oninput="setAllottedCapitalAmount()">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="allotted_cap_distin_to" class="form-label">Distinctive No. To</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <input type="number" class="form-control input_color"
                                                                name="allotted_cap_distin_to" id="allotted_cap_distin_to"
                                                                placeholder="Distinctive No. To" required disabled>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Error Message -->
                                                <div class="col-md-12 mb-2">
                                                    <div id="errorAllottedAlert" class="alert alert-danger d-none"></div>
                                                </div>
                                            </div>

                                            <div class="row mt-2">
                                                <div class="col-12">
                                                    <div class="text-center p-2">
                                                        <button type="submit" class="btn btn-primary" id="saveAllottedCapital">Save Allotted Share Capital</button>
                                                        <!--  <button type="reset" class="btn btn-secondary">Cancel</button> -->
                                                    </div>
                                                </div>
                                            </div>

                                            <hr>
                                            <h6 class="card-title">Details of Allotted Share Capital</h6>
                                            <div class="table-responsive table-card mt-4">
                                                <table class="table align-middle table-nowrap" id="AllottedCapitalTable">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>Type of Capital</th>
                                                            <th>Class of Capital</th>
                                                            <th>No. of Shares</th>
                                                            <th>Amount of Capital</th>
                                                            <th>Distinctive From</th>
                                                            <th>Distinctive To</th>
                                                            <th>Created At</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="list form-check-all">
                                                        <?php foreach ($clientAllottedCapitalData as $allotted): ?>
                                                            <tr>
                                                                <td><?= $allotted['cp_name'] ?></td>
                                                                <td><?= $allotted['cp_cl_name'] ?></td>

                                                                <td><?= $allotted['allotted_no_shares'] ?></td>
                                                                <td><?= number_format($allotted['allotted_cap_amount'] ?? 0, 2) ?></td>
                                                                <td><?= $allotted['allotted_cap_distin_from'] ?></td>
                                                                <td><?= $allotted['allotted_cap_distin_to'] ?></td>
                                                                <td><?= $allotted['created_at'] ?></td>

                                                                <!-- Action -->
                                                                <td>
                                                                    <div class="dropdown">
                                                                        <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown" aria-expanded="false">
                                                                            <img width="30px" src="assets/images/menu.png" alt="">
                                                                        </a>
                                                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                                                            <li><a class="dropdown-item delete-allotted-capital" href="#" data-id="<?= $allotted['clt_allotted_cap_id'] ?>">Delete</a></li>
                                                                        </ul>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>

                                                        <?php if (empty($clientAllottedCapitalData)): ?>
                                                            <tr>
                                                                <td colspan="4" class="text-center">No allotted capital records found</td>
                                                            </tr>
                                                        <?php endif; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>



                                        <div class="tab-pane" id="Paid_Up_Share_Capital" role="tabpanel">

                                            <div class="row">
                                                <!-- Type of Share Capital -->
                                                <div class="col-md-6 reduceGap">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="paid_cap_type" class="form-label">Type of Share Capital</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <select class="form-select" name="paid_cap_type" id="paid_cap_type" required onchange="removePaidCapitalClass(this.value)">
                                                                <option value="">Select Capital Type</option>
                                                                <?php
                                                                $isSingleOption = count($clientCapitalTypeGroupData) === 1;
                                                                foreach ($clientCapitalTypeGroupData as $capitalType): ?>
                                                                    <option value="<?= $capitalType['cp_id'] ?>"
                                                                        data-cp-name="<?= $capitalType['cp_name'] ?>"
                                                                        <?= $isSingleOption ? 'selected' : '' ?>>
                                                                        <?= $capitalType['cp_name'] ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>


                                                <div class="col-md-6 reduceGap">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="paid_cap_class" class="form-label">Class of Share Capital</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <select class="form-select" name="paid_cap_class" id="paid_cap_class" required onchange="checkExistAuthCapital(); setPaidCapitalAmount()">
                                                                <option value="">Select Capital Class</option>
                                                                <?php foreach ($clientCapitalData as $capital): ?>
                                                                    <option value="<?= $capital['cp_dt_id'] ?>"
                                                                        data-cp_id="<?= $capital['cp_id'] ?>"
                                                                        data-capRate="<?= $capital['cp_cap_rate'] ?>">
                                                                        <?= $capital['cp_cl_name'] ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- No. of Shares -->
                                                <div class="col-md-6 reduceGap">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="paid_no_shares" class="form-label">No. of Shares</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <input type="number" class="form-control input_color"
                                                                name="paid_no_shares" id="paid_no_shares"
                                                                placeholder="Enter No. of Shares" required oninput="setPaidCapitalAmount(); checkExistPaidCaptalValidation()">
                                                        </div>
                                                    </div>
                                                </div>


                                                <!-- Amount of Authorized Capital -->
                                                <div class="col-md-6 reduceGap">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="paid_cap_amount" class="form-label">Authorized Capital</label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <input type="text" class="form-control input_color"
                                                                name="paid_capital_amount" id="paid_capital_amount"
                                                                placeholder="Amount of Authorized Capital" required disabled>

                                                            <?php if (!empty($paidCapital)): ?>
                                                            <label for="auth_capital" class="form-label">
                                                             Paid Capital As Per ROC ₹ <?= esc(formatIndianCurrency($paidCapital)) ?>
                                                             </label>
                                                             <?php endif; ?>



                                                        </div>
                                                    </div>
                                                </div>


                                                <div class="col-md-2 reduceGap" style="display: none;" id="showNoOfSharesDivLable"></div>
                                                <div class="col-md-10 reduceGap" style="display: none;" id="showNoOfSharesDiv" style="text-align: left;color:rgb(157, 5, 5);"></div>
                                                <div class="col-md-2 d-none reduceGap" id="showNoOfSharesDiv3"></div>
                                                <div class="col-md-10 d-none reduceGap" id="showNoOfSharesDiv4" style="text-align: left;color:rgb(157, 5, 5);"></div>


                                                <div class="col-md-6 reduceGap">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="paid_cap_distin_from" class="form-label">Distinctive No. From</label>
                                                        </div>
                                                        <div class="col-md-8 reduceGap">
                                                            <input type="number" class="form-control input_color"
                                                                name="paid_cap_distin_from" id="paid_cap_distin_from"
                                                                placeholder="Distinctive No. From" required oninput="setPaidCapitalAmount()">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 reduceGap">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-4">
                                                            <label for="paid_cap_distin_to" class="form-label">Distinctive No. To</label>
                                                        </div>
                                                        <div class="col-md-8 reduceGap">
                                                            <input type="number" class="form-control input_color"
                                                                name="paid_cap_distin_to" id="paid_cap_distin_to"
                                                                placeholder="Distinctive No. To" required disabled>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Error Message -->
                                                
                                            </div>

                                            <div class="row mt-2">
                                                <div class="col-12">
                                                    <div class="text-center p-2">
                                                        <input type="hidden" name="paid_cap_id" id="paid_cap_id">
                                                        <button type="submit" class="btn btn-primary" id="savePaidCapital">Save Paid Share Capital</button>
                                                        <button class="btn btn-success d-none" id="updateBtnPaid">Update Paid Share Capital</button>
                                                        <!--  <button type="reset" class="btn btn-secondary">Cancel</button> -->
                                                    </div>
                                                </div>
                                            </div>

                                            <hr>
                                            <h6 class="card-title">Paid Share Capital List :
                                                <?php if (session()->has('selected_company_name')): ?>
                                                    <span id="companyNameDisplay"><?= session()->get('selected_company_name'); ?></span>
                                                <?php else: ?>
                                                    <span id="companyNameDisplay"></span>
                                                <?php endif; ?>
                                            </h6>
                                            <div class="table-responsive table-card mt-4">
                                                <table class="table align-middle table-nowrap" id="PaidCapitalTable">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>Type of Capital</th>
                                                            <th>Class of Capital</th>
                                                            <th>No. of Shares</th>
                                                            <th>Amount of Capital</th>
                                                            <th>Distinctive From</th>
                                                            <th>Distinctive To</th>
                                                            <th>Created At</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="list form-check-all">
                                                        <?php foreach ($clientPaidCapitalData as $paid): ?>
                                                            <tr>
                                                                <td><?= $paid['cp_name'] ?></td>
                                                                <td><?= $paid['cp_cl_name'] ?></td>

                                                                <td><?= $paid['paid_no_shares'] ?></td>
                                                                <td><?= ($paid['paid_cap_amount'] ) ?></td>
                                                                <td><?= str_pad($paid['paid_cap_distin_from'], 6, '0', STR_PAD_LEFT) ?></td>
                                                                <td><?= str_pad($paid['paid_cap_distin_to'], 6, '0', STR_PAD_LEFT) ?></td>



                                                                <td><?= date('d/m/Y', strtotime($paid['created_at'])) ?></td>

                                                                <!-- Action -->
                                                                <td>
                                                                    <div class="dropdown">
                                                                        <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown" aria-expanded="false">
                                                                            <img width="30px" src="assets/images/menu.png" alt="">
                                                                        </a>
                                                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
            <li><a class="dropdown-item edit-paid-capital" href="#" 
             data-id="<?= $paid['clt_paid_cap_id'] ?>"
             data-cp-id="<?= $paid['paid_cap_type'] ?>"
             data-cp-class-id="<?= $paid['paid_cap_class'] ?>"
             data-shares1="<?= $paid['paid_no_shares'] ?>"
             data-amount1="<?= $paid['paid_cap_amount'] ?>"
             data-from="<?= $paid['paid_cap_distin_from'] ?>"
             data-to="<?= $paid['paid_cap_distin_to'] ?>">Edit</a>
         </li>
                                                                            <li><a class="dropdown-item delete-paid-capital" href="#" data-id="<?= $paid['clt_paid_cap_id'] ?>">Delete</a></li>
                                                                        </ul>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>

                                                        <?php if (empty($clientPaidCapitalData)): ?>
                                                            <tr>
                                                                <td colspan="4" class="text-center">No paid capital records found</td>
                                                            </tr>
                                                        <?php endif; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- end card-body -->
                            </div>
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

            $('#auth_no_shares, #auth_cap_type').on('input change', function() {
                const capRate = parseFloat($('#auth_cap_type option:selected').data('cap-rate')) || 0;
                const numShares = parseFloat($('#auth_no_shares').val()) || 0;
                $('#auth_cap_amount').val((numShares * capRate));
            });

            $('#paid_no_shares, #paid_cap_type').on('input change', function() {
                const capRate = parseFloat($('#paid_cap_type option:selected').data('cap-rate')) || 0;
                const numShares = parseFloat($('#paid_no_shares').val()) || 0;
                $('#paid_cap_amount').val((numShares * capRate));
            });


            $('#dm_id').change(function() {
                let selectedOption = $(this).find(':selected');

                // Get values from the selected option
                let name = selectedOption.data('name') || '';
                let father = selectedOption.data('father') || '';
                let din = selectedOption.data('din') || '';

                // Set values to the respective input fields
                $('#name').val(name);
                $('#father').val(father);
                $('#din').val(din);
            });

             $('#saveBtnMore').click(function(event) {
                event.preventDefault(); // Prevent default form submission

                let formData = new FormData();
                formData.append("cp_id", $('#cp_id').val());
                formData.append("cp_cap_class", $('#cp_cap_class').val());
                formData.append("cp_cap_rate", $('#cp_cap_rate').val());

                formData.append("client_nick_id", $('#clientNickOption').val());

                $.ajax({
                    url: "<?= base_url('/clientCapitalSave') ?>",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    beforeSend: function() {
                        $('#errorAlert').addClass('d-none').html(""); // Hide alert before request
                    },
                    success: function(response) {
                        console.log('Server response:', response);
                        if (response.status === 'error') {
                            let errors = response.errors;
                            let errorMessage = '<ul>';

                            $.each(errors, function(key, value) {
                                errorMessage += `<li>${value}</li>`;
                            });

                            errorMessage += '</ul>';
                            // Show errors in the alert div
                            $('#errorAlert').removeClass('d-none').html(errorMessage);
                        } else if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message,
                                confirmButtonText: 'OK'
                            }).then(() => {
                                location.reload(); // Reload page after success
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Something went wrong. Please try again.',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });



            $('#saveBtn1').click(function(event) {
                event.preventDefault(); // Prevent default form submission

                let formData = new FormData();
                formData.append("cp_id", $('#cp_id').val());
                formData.append("cp_cap_class", $('#cp_cap_class').val());
                formData.append("cp_cap_rate", $('#cp_cap_rate').val());

                formData.append("client_nick_id", $('#clientNickOption').val());

                $.ajax({
                    url: "<?= base_url('/clientCapitalSave') ?>",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    beforeSend: function() {
                        $('#errorAlert').addClass('d-none').html(""); // Hide alert before request
                    },
                    success: function(response) {
                        console.log('Server response:', response);
                        if (response.status === 'error') {
                            let errors = response.errors;
                            let errorMessage = '<ul>';

                            $.each(errors, function(key, value) {
                                errorMessage += `<li>${value}</li>`;
                            });

                            errorMessage += '</ul>';
                            // Show errors in the alert div
                            $('#errorAlert').removeClass('d-none').html(errorMessage);
                        } else if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message,
                                confirmButtonText: 'OK'
                            }).then(() => {
                                const nextTab = document.querySelector('a[href="#Authorized_Share_Capital"]');
                                if (nextTab) {
                                    const navItem = nextTab.closest('.nav-item');
                                    if (navItem.classList.contains('d-none')) {
                                        navItem.classList.remove('d-none');
                                    }
                                    const bsTab = new bootstrap.Tab(nextTab);
                                    bsTab.show();
                                    setTimeout(() => {
                                        location.reload();
                                    }, 500);
                                } else {
                                    console.error('Could not find tab link for #Authorized_Share_Capital');
                                }
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Something went wrong. Please try again.',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });


            $(document).on('click', '.edit-capital', function(e) {
                e.preventDefault();

                const cpId = $(this).data('cp-id');
                const cpClass = $(this).data('cp-class');
                const cpRate = $(this).data('cap-rate');
                const cpDtId = $(this).data('dt-id');

                editCapitalType(cpId, cpClass, cpRate, cpDtId);
            });


            function editCapitalType(cpId, cpClass, cpRate, id) {
                $('#cp_id').val(cpId).trigger('change');
                $('#cp_cap_class').val(cpClass).trigger('change');
                $('#cp_cap_rate').val(cpRate);
                $('#existCapClassId').val(id); // Correct selector

                $('#updateBtn1').removeClass('d-none');
                $('#saveBtn1').addClass('d-none');
                $('#saveBtnMore').addClass('d-none');
            }










            $('#updateBtn1').click(function(event) {
                event.preventDefault(); // Prevent default form submission

                let formData = new FormData();
                formData.append("existCapClassId", $('#existCapClassId').val());
                formData.append("cp_cap_rate", $('#cp_cap_rate').val());

                $.ajax({
                    url: "<?= base_url('/capitalUpdate') ?>",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function(response) {
                        if (response.success) {
                            document.getElementById('existCapClassId').value = 0;
                            Swal.fire({
                                title: 'Success',
                                text: response.message,
                                icon: 'success',
                                confirmButtonColor: '#3085d6',
                                showConfirmButton: true
                            }).then(() => {
            
            const authTab = document.querySelector('a[href="#Authorized_Share_Capital"]');
            if (authTab) {
                const navItem = authTab.closest('.nav-item');
                if (navItem.classList.contains('d-none')) {
                    navItem.classList.remove('d-none');
                }

                const bsTab = new bootstrap.Tab(authTab);
                bsTab.show();
                location.reload();

            } else {
                console.warn("Authorized Share Capital tab not found.");
            }
        });
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }
                    },
                    error: function(xhr) {
                        console.log('AJAX Error:', xhr);
                    }
                });
            });


              $('#saveAuthCapitalMore').click(function(event) {
                event.preventDefault(); // Prevent default form submission

                let formData = new FormData();
                formData.append("auth_cap_type", $('#auth_cap_type').val());
                formData.append("auth_cap_class", $('#auth_cap_class').val());
                formData.append("auth_no_shares", $('#auth_no_shares').val());
                formData.append("auth_cap_amount", $('#auth_capital_amount').val());
                formData.append("auth_cap_distin_from", $('#auth_cap_distin_from').val());
                formData.append("auth_cap_distin_to", $('#auth_cap_distin_to').val());

                formData.append("client_nick_id", $('#clientNickOption').val());

                $.ajax({
                    url: "<?= base_url('/clientAuthCapitalSave') ?>",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    beforeSend: function() {
                        $('#errorAuthAlert').addClass('d-none').html(""); // Hide alert before request
                    },
                    success: function(response) {
                        if (response.status === 'error') {
                            let errors = response.errors;
                            let errorMessage = '<ul>';

                            $.each(errors, function(key, value) {
                                errorMessage += `<li>${value}</li>`;
                            });

                            errorMessage += '</ul>';
                            // Show errors in the alert div
                            $('#errorAuthAlert').removeClass('d-none').html(errorMessage);
                        } else if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message,
                                confirmButtonText: 'OK'
                            }).then(() => {
                                location.reload(); // Reload page after success
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Something went wrong. Please try again.',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });





            $('#saveAuthCapital').click(function(event) {
                event.preventDefault(); // Prevent default form submission

                let formData = new FormData();
                formData.append("auth_cap_type", $('#auth_cap_type').val());
                formData.append("auth_cap_class", $('#auth_cap_class').val());
                formData.append("auth_no_shares", $('#auth_no_shares').val());
                formData.append("auth_cap_amount", $('#auth_capital_amount').val());
                formData.append("auth_cap_distin_from", $('#auth_cap_distin_from').val());
                formData.append("auth_cap_distin_to", $('#auth_cap_distin_to').val());

                formData.append("client_nick_id", $('#clientNickOption').val());

                $.ajax({
                    url: "<?= base_url('/clientAuthCapitalSave') ?>",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    beforeSend: function() {
                        $('#errorAuthAlert').addClass('d-none').html(""); // Hide alert before request
                    },
                    success: function(response) {
                        if (response.status === 'error') {
                            let errors = response.errors;
                            let errorMessage = '<ul>';

                            $.each(errors, function(key, value) {
                                errorMessage += `<li>${value}</li>`;
                            });

                            errorMessage += '</ul>';
                            // Show errors in the alert div
                            $('#errorAuthAlert').removeClass('d-none').html(errorMessage);
                        } else if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message,
                                confirmButtonText: 'OK'
                            }).then(() => {
                                const nextTab = document.querySelector('a[href="#Paid_Up_Share_Capital"]');
                                if (nextTab) {
                                    const navItem = nextTab.closest('.nav-item');
                                    if (navItem.classList.contains('d-none')) {
                                        navItem.classList.remove('d-none');
                                    }
                                    const bsTab = new bootstrap.Tab(nextTab);
                                    bsTab.show();
                                    setTimeout(() => {
                                        location.reload();
                                    }, 500);
                                } else {
                                    console.error('Could not find tab link for #Authorized_Share_Capital');
                                }
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Something went wrong. Please try again.',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });

let isEditMode = false;
let manualInputStarted = false;

$(document).on('click', '.edit-auth-capital', function (e) {
    e.preventDefault();

    isEditMode = true;
    manualInputStarted = false; // reset on edit click

    // Show update, hide save buttons
    $('#updateBtnAuth').removeClass('d-none');
    $('#saveAuthCapital').addClass('d-none');
    $('#saveAuthCapitalMore').addClass('d-none');
    
    // Set initial form values
    $('#auth_cap_id').val($(this).data('id'));
    $('#auth_cap_type').val($(this).data('cp-id')).trigger('change');
    $('#auth_cap_class').val($(this).data('cp-class-id')).trigger('change');
    $('#auth_capital_amount').val($(this).data('amount'));

    // Wait for select box rendering before setting share and distinct fields
    setTimeout(() => {
        const fromVal = String($(this).data('from')).padStart(6, '0');
        const toVal = String($(this).data('to')).padStart(6, '0');

        $('#auth_no_shares').val($(this).data('shares'));
        $('#auth_cap_distin_from').val(fromVal);
        $('#auth_cap_distin_to').val(toVal);

        isEditMode = false; // allow auto-calculation if needed after manual input
    }, 1000);
});

$('#auth_no_shares').on('input', function () {
    manualInputStarted = true;
    setAuthCapitalAmount(); // triggers recalculation including distinctive no.
});


  $('#updateBtnAuth').click(function (event) {
    event.preventDefault();

    getAuthCapitalDistinctFromAndToPromise().then(() => {
        // Proceed only after successful validation
        let formData = new FormData();
        formData.append("auth_cap_id", $('#auth_cap_id').val());
        formData.append("auth_cap_type", $('#auth_cap_type').val());
        formData.append("auth_cap_class", $('#auth_cap_class').val());
        formData.append("auth_no_shares", $('#auth_no_shares').val());
        formData.append("auth_cap_amount", $('#auth_capital_amount').val());
        formData.append("auth_cap_distin_from", $('#auth_cap_distin_from').val());
        formData.append("auth_cap_distin_to", $('#auth_cap_distin_to').val());
        formData.append("client_nick_id", $('#clientNickOption').val());

        $.ajax({
            url: "<?= base_url('/clientAuthCapitalUpdate') ?>",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            dataType: "json",
            beforeSend: function () {
                $('#errorAuthAlert').addClass('d-none').html("");
            },
            success: function (response) {
                if (response.status === 'error') {
                    let errorMessage = '<ul>';
                    $.each(response.errors, function (key, value) {
                        errorMessage += `<li>${value}</li>`;
                    });
                    errorMessage += '</ul>';
                    $('#errorAuthAlert').removeClass('d-none').html(errorMessage);
                } else if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        confirmButtonText: 'OK'
                    }).then(() => {
                        const nextTab = document.querySelector('a[href="#Paid_Up_Share_Capital"]');
                        if (nextTab) {
                            const navItem = nextTab.closest('.nav-item');
                            if (navItem && navItem.classList.contains('d-none')) {
                                navItem.classList.remove('d-none');
                            }
                            const bsTab = new bootstrap.Tab(nextTab);
                            bsTab.show();
                            location.reload();
                        }
                    });
                }
            },
            error: function (xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Something went wrong. Please try again.',
                    confirmButtonText: 'OK'
                });
                console.error("AJAX Error:", status, error);
            }
        });

    }).catch((err) => {
        console.warn("Update prevented due to validation failure:", err);
    });
});























            $('#saveIssuedCapital').click(function(event) {
                event.preventDefault(); // Prevent default form submission

                const selectedOption = $('#issued_cap_class option:selected');
                const capRate = selectedOption.data('caprate') || 0;

                let formData = new FormData();
                formData.append("issued_cap_type", $('#issued_cap_type').val());
                formData.append("issued_cap_class", $('#issued_cap_class').val());
                formData.append("issued_no_shares", $('#issued_no_shares').val());
                formData.append("issued_cap_amount", $('#issued_cap_amount').val());
                formData.append("issued_cap_distin_from", $('#issued_cap_distin_from').val());
                formData.append("issued_cap_distin_to", $('#issued_cap_distin_to').val());
                formData.append("capRate", capRate);

                formData.append("client_nick_id", $('#clientNickOption').val());

                $.ajax({
                    url: "<?= base_url('/clientIssuedCapitalSave') ?>",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    beforeSend: function() {
                        $('#errorIssuedAlert').addClass('d-none').html(""); // Hide alert before request
                    },
                    success: function(response) {
                        console.log('Server response:', response);
                        if (response.status === 'error') {
                            let errors = response.errors;
                            let errorMessage = '<ul>';

                            $.each(errors, function(key, value) {
                                errorMessage += `<li>${value}</li>`;
                            });

                            errorMessage += '</ul>';
                            // Show errors in the alert div
                            $('#errorIssuedAlert').removeClass('d-none').html(errorMessage);
                        } else if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message,
                                confirmButtonText: 'OK'
                            }).then(() => {
                                location.reload(); // Reload page after success
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Something went wrong. Please try again.',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });


            $('#saveSubscribedCapital').click(function(event) {
                event.preventDefault(); // Prevent default form submission

                const selectedOption = $('#subscribed_cap_class option:selected');
                const capRate = selectedOption.data('caprate') || 0;

                let formData = new FormData();
                formData.append("subscribed_cap_type", $('#subscribed_cap_type').val());
                formData.append("subscribed_cap_class", $('#subscribed_cap_class').val());
                formData.append("subscribed_no_shares", $('#subscribed_no_shares').val());
                formData.append("subscribed_cap_amount", $('#subscribed_cap_amount').val());
                formData.append("subscribed_cap_distin_from", $('#subscribed_cap_distin_from').val());
                formData.append("subscribed_cap_distin_to", $('#subscribed_cap_distin_to').val());
                formData.append("capRate", capRate);

                formData.append("client_nick_id", $('#clientNickOption').val());

                $.ajax({
                    url: "<?= base_url('/clientSubscribedCapitalSave') ?>",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    beforeSend: function() {
                        $('#errorSubscribedAlert').addClass('d-none').html(""); // Hide alert before request
                    },
                    success: function(response) {
                        console.log('Server response:', response);
                        if (response.status === 'error') {
                            let errors = response.errors;
                            let errorMessage = '<ul>';

                            $.each(errors, function(key, value) {
                                errorMessage += `<li>${value}</li>`;
                            });

                            errorMessage += '</ul>';
                            // Show errors in the alert div
                            $('#errorSubscribedAlert').removeClass('d-none').html(errorMessage);
                        } else if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message,
                                confirmButtonText: 'OK'
                            }).then(() => {
                                location.reload(); // Reload page after success
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Something went wrong. Please try again.',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });



            $('#saveAllottedCapital').click(function(event) {
                event.preventDefault(); // Prevent default form submission

                const selectedOption = $('#allotted_cap_class option:selected');
                const capRate = selectedOption.data('caprate') || 0;

                let formData = new FormData();
                formData.append("allotted_cap_type", $('#allotted_cap_type').val());
                formData.append("allotted_cap_class", $('#allotted_cap_class').val());
                formData.append("allotted_no_shares", $('#allotted_no_shares').val());
                formData.append("allotted_cap_amount", $('#allotted_cap_amount').val());
                formData.append("allotted_cap_distin_from", $('#allotted_cap_distin_from').val());
                formData.append("allotted_cap_distin_to", $('#allotted_cap_distin_to').val());
                formData.append("capRate", capRate);

                formData.append("client_nick_id", $('#clientNickOption').val());

                $.ajax({
                    url: "<?= base_url('/clientAllottedCapitalSave') ?>",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    beforeSend: function() {
                        $('#errorAllottedAlert').addClass('d-none').html(""); // Hide alert before request
                    },
                    success: function(response) {
                        console.log('Server response:', response);
                        if (response.status === 'error') {
                            let errors = response.errors;
                            let errorMessage = '<ul>';

                            $.each(errors, function(key, value) {
                                errorMessage += `<li>${value}</li>`;
                            });

                            errorMessage += '</ul>';
                            // Show errors in the alert div
                            $('#errorAllottedAlert').removeClass('d-none').html(errorMessage);
                        } else if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message,
                                confirmButtonText: 'OK'
                            }).then(() => {
                                location.reload(); // Reload page after success
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Something went wrong. Please try again.',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });


            $('#savePaidCapital').click(function(event) {
                event.preventDefault(); // Prevent default form submission

                const selectedOption = $('#paid_cap_class option:selected');
                const capRate = selectedOption.data('caprate') || 0;

                let formData = new FormData();
                formData.append("paid_cap_type", $('#paid_cap_type').val());
                formData.append("paid_cap_class", $('#paid_cap_class').val());
                formData.append("paid_no_shares", $('#paid_no_shares').val());
                formData.append("paid_cap_amount", $('#paid_capital_amount').val());
                formData.append("paid_cap_distin_from", $('#paid_cap_distin_from').val());
                formData.append("paid_cap_distin_to", $('#paid_cap_distin_to').val());
                formData.append("capRate", capRate);

                formData.append("client_nick_id", $('#clientNickOption').val());

                $.ajax({
                    url: "<?= base_url('/clientPaidCapitalSave') ?>",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    beforeSend: function() {
                        $('#errorPaidAlert').addClass('d-none').html(""); // Hide alert before request
                    },
                    success: function(response) {
                        console.log('Server response:', response);
                        if (response.status === 'error') {
                            let errors = response.errors;
                            let errorMessage = '<ul>';

                            $.each(errors, function(key, value) {
                                errorMessage += `<li>${value}</li>`;
                            });

                            errorMessage += '</ul>';
                            // Show errors in the alert div
                            $('#errorPaidAlert').removeClass('d-none').html(errorMessage);
                        } else if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message,
                                confirmButtonText: 'OK'
                            }).then(() => {
                                location.reload(); // Reload page after success
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Something went wrong. Please try again.',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });
        });


let isEditMode = false;
let manualInputStarted = false;

$(document).on('click', '.edit-paid-capital', function (e) {
    e.preventDefault();

    isEditMode = true;
    manualInputStarted = false; // reset

    // Show update, hide save
    $('#updateBtnPaid').removeClass('d-none');
    $('#savePaidCapital').addClass('d-none');

    // Set values from data attributes
    $('#paid_cap_id').val($(this).data('id'));
    $('#paid_cap_type').val($(this).data('cp-id')).trigger('change');
    $('#paid_cap_class').val($(this).data('cp-class-id')).trigger('change');
    $('#paid_capital_amount').val($(this).data('amount1'));

    // Delay to wait for dropdowns to render selected options before setting share/distinct values
    setTimeout(() => {
    const fromVal = String($(this).data('from')).padStart(6, '0');
    const toVal = String($(this).data('to')).padStart(6, '0');

    $('#paid_no_shares').val($(this).data('shares1'));
    $('#paid_cap_distin_from').val(fromVal);
    $('#paid_cap_distin_to').val(toVal);

    isEditMode = false;
}, 5000); 
});




$('#paid_no_shares').on('input', function () {
    manualInputStarted = true;
    setPaidCapitalAmount(); // triggers recalculation including distinctive no.
});



        $('#updateBtnPaid').click(function(event) {
            event.preventDefault(); // Prevent default form submission

            const selectedOption = $('#paid_cap_class option:selected');
            const capRate = selectedOption.data('caprate') || 0;

            let formData = new FormData();
            formData.append("paid_cap_id", $('#paid_cap_id').val());
            formData.append("paid_cap_type", $('#paid_cap_type').val());
            formData.append("paid_cap_class", $('#paid_cap_class').val());
            formData.append("paid_no_shares", $('#paid_no_shares').val());
            formData.append("paid_cap_amount", $('#paid_capital_amount').val());
            formData.append("paid_cap_distin_from", $('#paid_cap_distin_from').val());
            formData.append("paid_cap_distin_to", $('#paid_cap_distin_to').val());
            formData.append("capRate", capRate);

            formData.append("client_nick_id", $('#clientNickOption').val());

            $.ajax({
                url: "<?= base_url('/clientPaidCapitalUpdate') ?>",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                dataType: "json",
                beforeSend: function() {
                    $('#errorPaidAlert').addClass('d-none').html(""); // Hide alert before request
                },
                success: function(response) {
                    console.log('Server response:', response);
                    if (response.status === 'error') {

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message,
                            confirmButtonText: 'OK'
                        }).then(() => {
                            location.reload(); // Reload page after success
                        });
                       
                    } else if (response.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            confirmButtonText: 'OK'
                        }).then(() => {
                            location.reload(); // Reload page after success
                        });
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Something went wrong. Please try again.',
                        confirmButtonText: 'OK'
                    });
                }
            });
        });























        $(document).on('click', '.delete-auth-capital', function(e) {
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
                        url: '<?= base_url('deleteAuthCapital') ?>',
                        type: 'POST',
                        data: {
                            id: recordId
                        },
                        dataType: 'json',
                        beforeSend: function() {
                            // Show loading indicator
                            $('.delete-auth-capital').html('<span class="spinner-border spinner-border-sm" role="status"></span>');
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
        });


        $(document).on('click', '.delete-issued-capital', function(e) {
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
                        url: '<?= base_url('deleteIssuedCapital') ?>',
                        type: 'POST',
                        data: {
                            id: recordId
                        },
                        dataType: 'json',
                        beforeSend: function() {
                            // Show loading indicator
                            $('.delete-issued-capital').html('<span class="spinner-border spinner-border-sm" role="status"></span>');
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
        });

        $(document).on('click', '.delete-subscribed-capital', function(e) {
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
                        url: '<?= base_url('deleteSubscribedCapital') ?>',
                        type: 'POST',
                        data: {
                            id: recordId
                        },
                        dataType: 'json',
                        success: function(response) {
                            console.log(response);
                        },
                        error: function(xhr) {
                            console.log(xhr.responseText);
                        }
                    });
                }
            });
        });

        $(document).on('click', '.delete-allotted-capital', function(e) {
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
                        url: '<?= base_url('deleteAllottedCapital') ?>',
                        type: 'POST',
                        data: {
                            id: recordId
                        },
                        dataType: 'json',
                        beforeSend: function() {
                            // Show loading indicator
                            $('.delete-allotted-capital').html('<span class="spinner-border spinner-border-sm" role="status"></span>');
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
        });


        $(document).on('click', '.delete-paid-capital', function(e) {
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
                        url: '<?= base_url('deletePaidCapital') ?>',
                        type: 'POST',
                        data: {
                            id: recordId
                        },
                        dataType: 'json',
                        beforeSend: function() {
                            // Show loading indicator
                            $('.delete-paid-capital').html('<span class="spinner-border spinner-border-sm" role="status"></span>');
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
        });









        $(document).on('click', '.delete-capital', function(e) {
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
                        url: '<?= base_url('deleteClientCapital') ?>',
                        type: 'POST',
                        data: {
                            id: recordId
                        },
                        dataType: 'json',
                        beforeSend: function() {
                            // Show loading indicator
                            $('.delete-auth-capital').html('<span class="spinner-border spinner-border-sm" role="status"></span>');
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
        });


        $('#addCapitalBtn').on('click', function() {
            Swal.fire({
                title: 'Add New Capital Type',
                input: 'text',
                inputLabel: 'Capital Type Name',
                inputPlaceholder: 'Enter new capital type',
                showCancelButton: true,
                confirmButtonText: 'Add',
                cancelButtonText: 'Cancel',
                inputValidator: (value) => {
                    if (!value) {
                        return 'Please enter a name!';
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post('<?= base_url("addCapitalType") ?>', {
                        name: result.value
                    }, function(res) {
                        Swal.fire({
                            title: 'Success',
                            text: 'Capital Type Added',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            location.reload(); // Reload the page after confirmation
                        });
                    }).fail(function(xhr) {
                        let errorMessage = 'Something went wrong while adding.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        Swal.fire('Error', errorMessage, 'error');
                    });

                }

            });
        });


        $('#addCapitalClassBtn').on('click', function() {
            let cp_id = $('#cp_id').val();
            let cp_text = $('#cp_id option:selected').text();

            if (!cp_id || cp_id <= 0) { // Fixed the validation logic
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Please select a capital type first!',
                });
                return;
            }

            Swal.fire({
                title: 'Enter Face Value for ',
                input: 'text',
                inputLabel: cp_text,
                inputPlaceholder: 'Enter Face Value For New Capital Class',
                showCancelButton: true,
                confirmButtonText: 'Add',
                cancelButtonText: 'Cancel',
                inputValidator: (value) => {
                    if (!value) {
                        return 'Please enter face value!';
                    }

                    if (isNaN(value)) {
                        return 'Please enter a valid number!';
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post('<?= base_url("addCapitalClass") ?>', {
                        name: result.value,
                        cp_text: cp_text,
                        cp_id: cp_id // Added cp_id to the POST data
                    }, function(res) {
                        Swal.fire({
                            title: 'Success',
                            text: 'Capital Class Added',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            location.reload();
                        });
                    }).fail(function(xhr) {
                        let errorMessage = 'Something went wrong while adding.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        Swal.fire('Error', errorMessage, 'error');
                    });
                }
            });
        });



        $('#updateCapitalClassBtn').on('click', function() {
            let cp_id = $('#cp_id').val();
            let cp_text = $('#cp_id option:selected').text();

            let cp_cap_class = $('#cp_cap_class').val();
            let cp_cap_class_text = $('#cp_cap_class option:selected').text();

            if (!cp_cap_class || cp_cap_class <= 0) { // Fixed the validation logic
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Please select a capital class first!',
                });
                return;
            }

            Swal.fire({
                title: 'Edit Capital Class Name for ' + cp_cap_class_text,
                input: 'text',
                inputLabel: 'Capital Class Name',
                inputPlaceholder: 'Enter new capital class name',
                showCancelButton: true,
                confirmButtonText: 'Update',
                cancelButtonText: 'Cancel',
                inputValidator: (value) => {
                    if (!value) {
                        return 'Please enter a name!';
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post('<?= base_url("editCapitalClass") ?>', {
                        name: result.value,
                        cp_id: cp_id,
                        cp_cap_class: cp_cap_class
                    }, function(res) {
                        Swal.fire({
                            title: 'Success',
                            text: 'Capital Class Updated',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            location.reload();
                        });
                    }).fail(function(xhr) {
                        let errorMessage = 'Something went wrong while updating.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        Swal.fire('Error', errorMessage, 'error');
                    });
                }
            });
        });

        function setUpdateSaveOption_1(capClass) {

            let capType = document.getElementById('cp_id').value;

            const selectedOption = $('#cp_cap_class option:selected');
            const cm_id = selectedOption.data('cm_id') || 0;
            var class_name = selectedOption.data('class_name') || '';
            const created_by = selectedOption.data('created_by') || 0;

            // Extract the number (first match of digits with optional spaces/decimals)
            var match = class_name.match(/Rs\.?\s*([\d]+)/i);
            var default_face_value = match ? match[1] : '';
            document.getElementById('cp_cap_rate').value = default_face_value;

            if (capClass > 0 && cm_id > 0 && capClass != 99999) {
                $('#updateCapitalClassBtn').removeClass('d-none');
                $('#addCapitalClassBtn').addClass('d-none');
            } else {
                $('#updateCapitalClassBtn').addClass('d-none');
                $('#addCapitalClassBtn').removeClass('d-none');
            }

            let formData = new FormData();
            formData.append("capType", capType);
            formData.append("capClass", capClass);
            formData.append("client_nick_id", $('#clientNickOption').val());

            $.ajax({
                url: "<?= base_url('/getCapitalSaveRate') ?>",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                dataType: "json",
                beforeSend: function() {
                    $('#errorIssuedAlert').addClass('d-none').html("");
                },
                success: function(response) {
                    //alert(`cp_dt_id: ${response.cp_dt_id}\ncp_cap_rate: ${response.cp_cap_rate}\ncp_cap_cm_id: ${response.cp_cap_cm_id}`);
                    document.getElementById('cp_cap_rate').value = response.cp_cap_rate;
                    document.getElementById('existCapClassId').value = response.cp_dt_id;
                    document.getElementById('cp_cap_rate').focus();

                    if (response.cp_cap_rate > 0) { //enable update btn & hide save btn
                        $('#updateBtn1').removeClass('d-none');
                        $('#saveBtn1').addClass('d-none');
                    } else {
                        document.getElementById('cp_cap_rate').value = '';
                        $('#updateBtn1').addClass('d-none');
                        $('#saveBtn1').removeClass('d-none');
                    }

                    if (response.cp_cap_cm_id == 0) {
                        $('#saveBtn1').removeClass('d-none');
                        $('#updateBtn1').addClass('d-none');
                    } else {
                        $('#saveBtn1').addClass('d-none');
                        $('#updateBtn1').removeClass('d-none');
                    }


                    const faceValue = document.getElementById('cp_cap_rate').value;
                    if (!faceValue > 0) {
                        document.getElementById('cp_cap_rate').value = default_face_value;
                    }


                },
                error: function(xhr) {

                }
            });
        }




        function checkExistPaidCaptalValidation() {
            // If edit mode is active, skip validation while setting values
            if (typeof isEditMode !== 'undefined' && isEditMode === true) return;

            const paid_no_shares = parseInt($('#paid_no_shares').val(), 10);
            const maxShares = parseInt(maxAuthNoOfsharesToPaid, 10);

            $('#errorPaidAlert').addClass('d-none text-danger').html('');
            $('#showNoOfSharesDiv3, #showNoOfSharesDiv4').addClass('d-none').html('');

            if (!isNaN(paid_no_shares) && paid_no_shares > 0) {
                const balanceShares = maxShares - paid_no_shares;

                $('#showNoOfSharesDiv4')
                    .removeClass('d-none')
                    .addClass('text-danger')
                    .html(`Balance No. of Shares : ${balanceShares}`);
                $('#showNoOfSharesDiv3').removeClass('d-none');
            }

            if (paid_no_shares > maxShares) {
                $('#errorPaidAlert')
                    .removeClass('d-none')
                    .addClass('text-danger')
                    .html(`Paid shares cannot exceed authorized shares limit (${maxShares}).`);
                return false;
            }

            return true;
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Get all tab links
            const tabLinks = document.querySelectorAll('.nav-tabs-custom a[data-bs-toggle="tab"]');

            // Load active tab from localStorage
            const savedTab = localStorage.getItem('activeCapitalTab');
            if (savedTab) {
                const someTabTriggerEl = document.querySelector(`.nav-tabs-custom a[href="${savedTab}"]`);
                if (someTabTriggerEl) {
                    const tab = new bootstrap.Tab(someTabTriggerEl);
                    tab.show();
                }
            }

            // Save active tab to localStorage on tab change
            tabLinks.forEach(tabLink => {
                tabLink.addEventListener('shown.bs.tab', function(e) {
                    localStorage.setItem('activeCapitalTab', e.target.getAttribute('href'));
                });
            });
        });
    </script>

    <?= $this->endSection() ?>