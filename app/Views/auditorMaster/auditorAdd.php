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
                                <?php if (session()->has('selected_client_id')): ?>
                                <h6><a style="color: #303651;" href="<?= base_url("/clientMaster") ?>">Quick Client</a> / Auditors Add </h6><?php else: ?>
                                <h6><a style="color: #303651;" href="<?= base_url("/auditorSearch") ?>">Data Center</a> / Auditors Add </h6><?php endif; ?>

                            </div>

                            <div class="col-md-2">
                            </div>

                             <?php if (session()->has('selected_client_id')): ?>
                           <div style="margin-left: 60px;" class="d-flex float-end col-md-6 align-items-cente justify-content-center pb-2">
                            <?= $this->include('partials/director_nav') ?>
                            </div>
                        <?php endif; ?>

                        </div>

                         <?php if (session()->has('selected_client_id')): ?>
                        <?= $this->include('partials/director_nav2') ?>
                        <?php endif; ?>

                        <div class="col-xxl-12">
                            <!-- <h5 class="reduceGap">Card Header Tabs</h5> -->
                            <div class="card">
                                <div class="card-header align-items-center d-flex">
                                    <div class="flex-grow-1 oveflow-hidden">
                                        <p class="text-muted text-truncates mb-0">Create New Auditor</p>
                                    </div>
                                    <div class="flex-shrink-0 ms-2">
                                        <ul class="nav justify-content-end nav-tabs-custom rounded card-header-tabs border-bottom-0"
                                            role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active " data-bs-toggle="tab" href="#Particulars" role="tab">
                                                    <i class=" ri-chat-check-line stepsvalidation2"></i>Particulars
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link " data-bs-toggle="tab" href="#Partner_Proprietor" role="tab">
                                                    <i class=" ri-chat-delete-line stepsvalidation"></i>Partner/Proprietor
                                                </a>
                                            </li>
                                            <li class="nav-item ">
                                                <a class="nav-link " data-bs-toggle="tab" href="#Auditor_Detail" role="tab">
                                                    <i class=" ri-chat-check-line stepsvalidation2"></i>Auditor Detail
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <!-- Tab panes -->
                                    <div class="tab-content text-muted">
                                        <div class="tab-pane active" id="Particulars" role="tabpanel">
                                            <div class="live-preview">


                                                <div class="row">
                                                    <!-- Name of Auditors -->
                                                    <div class="col-md-6 reduceGap">
                                                        <div class="row align-items-center">
                                                            <div class="col-md-4">
                                                                <label for="aud_name" class="form-label">Name of Auditors</label>
                                                            </div>
                                                            <div class="col-md-8">
                                                                <input type="text" class="input_color form-control" placeholder="Name" id="aud_name" name="aud_name">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--end col-->

                                                    <!-- CA/CS -->
                                                    <div class="col-md-6 reduceGap">
                                                        <div class="row align-items-center">
                                                            <div class="col-md-4">
                                                                <label for="aud_type" class="form-label">CA/CS</label>
                                                            </div>
                                                            <div class="col-md-8">
                                                                <select id="aud_type" class="input_color form-select" name="aud_type" data-choices data-choices-sorting="true">
                                                                    <option selected disabled>Select One Option</option>
                                                                    <option value="CA">CA</option>
                                                                    <option value="CS">CS</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--end col-->

                                                    <!-- Type -->
                                                    <div class="col-md-6 reduceGap">
                                                        <div class="row align-items-center">
                                                            <div class="col-md-4">
                                                                <label for="aud_cs_cs" class="form-label">Type</label>
                                                            </div>
                                                            <div class="col-md-8">
                                                                <select id="aud_cs_cs" class="input_color form-control" name="aud_cs_cs" data-choices data-choices-sorting="true">
                                                                    <option selected disabled>Select One Type</option>
                                                                    <option value="PT">Partnership</option>
                                                                    <option value="IN">Individual</option>
                                                                    <option value="LP">LLP</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--end col-->

                                                    <!-- FRN -->
                                                    <div class="col-md-6 reduceGap">
                                                        <div class="row align-items-center">
                                                            <div class="col-md-4">
                                                                <label for="aud_fm" class="form-label">FRN</label>
                                                            </div>
                                                            <div class="col-md-8">
                                                                <input type="text" class="input_color form-control" placeholder="FRN" id="aud_fm" name="aud_fm">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--end col-->

                                                    <!-- PAN -->
                                                    <div class="col-md-6 reduceGap">
                                                        <div class="row align-items-center">
                                                            <div class="col-md-4">
                                                                <label for="aud_pan" class="form-label">PAN</label>
                                                            </div>
                                                            <div class="col-md-8">
                                                                <input type="text" class="input_color form-control" placeholder="AAAAA9999A" id="aud_pan" name="aud_pan" oninput="validateAllFormats()" maxlength="10">
                                                                <p id="pan-error" class="mt-1 mb-0" style="color: red;"></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--end col-->

                                                    <!-- Email -->
                                                    <div class="col-md-6 reduceGap">
                                                        <div class="row align-items-center">
                                                            <div class="col-md-4">
                                                                <label for="aud_mail" class="form-label">Email</label>
                                                            </div>
                                                            <div class="col-md-8">
                                                                <input type="text" class="input_color form-control" placeholder="Email" id="aud_mail" name="aud_mail" oninput="validateAllFormats()">
                                                                <p id="email-error" class="mt-1 mb-0" style="color: red;"></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--end col-->

                                                    <!-- Contact -->
                                                    <div class="col-md-6 reduceGap">
                                                        <div class="row align-items-center">
                                                            <div class="col-md-4">
                                                                <label for="aud_contact" class="form-label">Contact</label>
                                                            </div>
                                                            <div class="col-md-8">
                                                                <input type="number" class="input_color form-control" placeholder="Contact" id="aud_contact" name="aud_contact" maxlength="11" oninput="validateAllFormats()">
                                                                <p id="mobile-error" class="mt-1 mb-0" style="color: red;"></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--end col-->

                                                    <!-- Address -->
                                                    <div class="col-md-6 reduceGap">
                                                        <div class="row align-items-center">
                                                            <div class="col-md-4">
                                                                <label for="aud_address" class="form-label">Address</label>
                                                            </div>
                                                            <div class="col-md-8">
                                                                <input type="text" class="input_color form-control" placeholder="Address" id="aud_address" name="aud_address">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--end col-->

                                                    <!-- Error alert div -->
                                                    <div id="errorAuditorAlert" class="alert alert-danger d-none mt-3 col-md-12"></div>

                                                    <!-- Buttons -->
                                                    <div class="col-12 mt-3">
                                                        <div class="text-center">
                                                            <button class="btn btn-primary" id="saveAuditor">Save</button>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>




                                            <br>
                                            <hr>
                                            <label for="">List of Auditors For :
                                                <?php if (session()->has('selected_company_name')): ?>
                                                    <span id="companyNameDisplay"><?= session()->get('selected_company_name'); ?></span>
                                                <?php else: ?>
                                                    <span id="companyNameDisplay"></span>
                                                <?php endif; ?>
                                            </label>

                                            <div class="row">
                                                <table class="table align-middle table-nowrap" id="customerTable">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th class="sticky-col">Action</th> <!-- Action first and sticky -->
                                                            <th class="sort" data-sort="customer_name">Name</th>
                                                            <th class="sort" data-sort="type">Type (CA/CS)</th>
                                                            <th class="sort" data-sort="business_type">Business Type</th>
                                                            <th class="sort" data-sort="pan">PAN</th>
                                                            <th class="sort" data-sort="frn">FRN</th>
                                                            <th class="sort" data-sort="email">Email</th>
                                                            <th class="sort" data-sort="contact">Contact</th>
                                                            <th class="sort" data-sort="address">Address</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="list form-check-all">
                                                        <?php foreach ($auditorData as $index => $auditor): ?>
                                                            <tr class="<?= ($index % 2 == 0) ? 'whitw_row' : 'gray_row' ?>">
                                                                <!-- Action column first -->
                                                                <td class="sticky-col">
                                    <button type="button" class="btn btn-sm btn-success editBtn editBtnRow"
                                    onclick="window.location.href='<?= base_url('/auditorEdit/' . $auditor['am_id']) ?>'"
                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Record">
                                    <i class="ri-edit-line table_action_icon"></i>
                                  </button>
                                                                        
                                <button type="button" class="btn btn-sm btn-danger deleteBtnRow delete-auditor" data-id="<?= $auditor['am_id'] ?>"data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Record">
                                    <i class="ri-delete-bin-3-line table_action_icon"></i></button>
                                </td>
                                                                

                                                                <td class="Name"><?= htmlspecialchars($auditor['aud_name']) ?></td>
                                                                <td class="type"><?= htmlspecialchars($auditor['aud_cs_cs'] ?? 'N/A') ?></td>
                                                                <td class="business-type"><?= htmlspecialchars($auditor['aud_type'] ?? 'N/A') ?></td>
                                                                <td class="pan"><?= htmlspecialchars($auditor['aud_pan'] ?? 'N/A') ?></td>
                                                                <td class="frn"><?= htmlspecialchars($auditor['aud_fm'] ?? 'N/A') ?></td>
                                                                <td class="email"><?= htmlspecialchars($auditor['aud_mail']) ?></td>
                                                                <td class="contact"><?= htmlspecialchars($auditor['aud_contact'] ?? 'N/A') ?></td>
                                                                <td class="address"><?= htmlspecialchars($auditor['aud_address'] ?? 'N/A') ?></td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>

                                            </div>


                                        </div>
                                         <div class="tab-pane" id="Partner_Proprietor" role="tabpanel">
                                            <div class="table-responsive table-card mb-1">
                                            <button type="button" class="btn btn-primary float-end mx-4 my-3" data-bs-toggle="modal" data-bs-target="#composemodal"><i data-feather="plus-circle" class="icon-xs me-1 icon-dual-light"></i>Add</button>
                                            </div>

                                            <div class="row">
                                                <table class="table align-middle table-nowrap" id="customerTable">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th data-sort="action">Action</th>
                                                            <th data-sort="email">Name of Owner</th>
                                                            <th data-sort="phone">Contact</th>
                                                            <th data-sort="date">Email</th>
                                                            
                                                        </tr>
                                                    </thead>
                                                    <tbody id="partner_proprietor_list">
                                                     <?php foreach ($partnerData as $partner): ?>
                                                            <tr class="white_row" data-id="<?= $partner['am_px_id'] ?>">
                                                                <td class="sticky-col">
                                                                    <button
                                                                        type="button"
                                                                        class="btn btn-success btn-sm editPartnerBtn"
                                                                        data-id="<?= $partner['am_px_id'] ?>"
                                                                        data-name="<?= esc($partner['aud_own_name']) ?>"
                                                                        data-contact="<?= esc($partner['aud_own_contact']) ?>"
                                                                        data-email="<?= esc($partner['aud_own_email']) ?>">
                                                                        Edit
                                                                    </button>
                                                                    <button
                                                                        type="button"
                                                                        class="btn btn-danger btn-sm deletePartnerBtn"
                                                                        data-id="<?= $partner['am_px_id'] ?>">
                                                                        Delete
                                                                    </button>
                                                                </td>
                                                                <td><?= esc($partner['aud_own_name']) ?></td>
                                                                <td><?= esc($partner['aud_own_contact']) ?></td>
                                                                <td><?= esc($partner['aud_own_email']) ?></td>
                                                            </tr>
                                                        <?php endforeach; ?> 
                                                    </tbody>

                                                </table>

                                            </div>
                                        </div>

                                        <div class="tab-pane" id="Auditor_Detail" role="tabpanel">
                                            <div class="table-responsive table-card mb-1">
                                                <tr>
                                                    <button type="button" class="btn btn-primary float-end mx-4 my-3" data-bs-toggle="modal"
                                                        data-bs-target="#addAuditorModal"><i data-feather="plus-circle"
                                                            class="icon-xs me-1 icon-dual-light"></i>Add</button>
                                                </tr>
                                            </div>
                                            <div class="row">
                                                <table class="table align-middle table-nowrap" id="customerTable">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>Action</th>
                                                            <th>Name</th>
                                                            <th>Pan</th>
                                                            <th>Email</th>
                                                            
                                                        </tr>
                                                    </thead>
                                                <tbody class="auditor_details_list"> 

                                                <?php foreach ($selectData as $partner): ?>
                                                            <tr class="white_row">
                                                                <td class="sticky-col">
                                                                    <button
                                                                        type="button"
                                                                        class="btn btn-success btn-sm editAuditorDetailsBtn"
                                                                        data-id="<?= $partner['apm_id'] ?>"
                                                                        data-name="<?= esc($partner['am_px_id']) ?>"
                                                                        data-pan="<?= esc($partner['apm_pan']) ?>"
                                                                        data-email="<?= esc($partner['apm_email']) ?>">
                                                                        Edit
                                                                    </button>
                                                                    <button
                                                                        type="button"
                                                                        class="btn btn-danger btn-sm deleteAuditorDetailsBtn"
                                                                        data-id="<?= $partner['apm_id'] ?>">
                                                                        Delete
                                                                    </button>
                                                                </td>
                                                                <td><?= esc($partner['aud_own_name']) ?></td>
                                                                <td><?= esc($partner['apm_pan']) ?></td>
                                                                <td><?= esc($partner['apm_email']) ?></td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- end card-body -->
                            </div><!-- end card -->
                        </div>




                    </div> <!-- end .h-100-->
                </div> <!-- end col -->
            </div>
        </div>
        <!-- container-fluid -->
    </div>
    <!-- End Page-content -->




   <div class="modal fade" id="composemodal" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header p-3 bg-light">
                    <h5 class="modal-title" id="composemodalTitle">Add Partner/Propreitor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Owner Name -->
                        <div class="col-md-6 reduceGap">
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <label for="aud_own_name" class="form-label">Owner Name</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" class="input_color form-control" name="aud_own_name" id="aud_own_name" placeholder="Enter Owner Name">
                                </div>
                            </div>
                        </div>

                        <!-- Contact -->
                        <div class="col-md-6 reduceGap">
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <label for="aud_own_contact" class="form-label">Contact Number</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="nmber" class="input_color form-control" name="aud_own_contact" id="aud_own_contact" placeholder="Enter Contact">
                                </div>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="col-md-6 reduceGap">
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <label for="aud_own_email" class="form-label">Email</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="email" class="input_color form-control" name="aud_own_email" id="aud_own_email" placeholder="Enter Email">
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <div class="btn-group gap-2">
                        <button type="button" class="btn btn-success" id="saveAuditorPartner">Save</button>

                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>


   <div class="modal fade" id="editPartnerModal" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header p-3 bg-light">
                    <h5 class="modal-title" id="composemodalTitle">Update Partner/Propreitor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Owner Name -->
                        <div class="col-md-6 reduceGap">
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <label for="aud_own_name" class="form-label">Owner Name</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="hidden" class="input_color form-control" name="am_id" id="am_id">
                                    <input type="text" class="input_color form-control" name="aud_own_name1" id="aud_own_name1" placeholder="Enter Owner Name">
                                </div>
                            </div>
                        </div>

                        <!-- Contact -->
                        <div class="col-md-6 reduceGap">
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <label for="aud_own_contact" class="form-label">Contact Number</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="nmber" class="input_color form-control" name="aud_own_contact1" id="aud_own_contact1" placeholder="Enter Contact">
                                </div>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="col-md-6 reduceGap">
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <label for="aud_own_email" class="form-label">Email</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="email" class="input_color form-control" name="aud_own_email1" id="aud_own_email1" placeholder="Enter Email">
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <div class="btn-group gap-2">
                        <button type="button" class="btn btn-success" id="updateAuditorPartner">Update</button>

                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>


 <div class="modal fade mt-5" id="addAuditorModal" tabindex="-1" role="dialog" aria-labelledby="addAuditorModalTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header p-3 bg-light">
                    <h5 class="modal-title" id="addAuditorModalTitle">Add Auditor Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Name of Auditor -->
                        <div class="col-12 reduceGap">
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <label for="aud_edit_own_name" class="form-label">Name of Partners</label>
                                </div>
                                <div class="col-md-8">
                                    <select class="form-control" name="aud_edit_own_name" id="aud_edit_own_name">
                                        <option value="">Select Partners</option>
                                       <?php foreach ($auditorDataDetails as $data): ?>
                                       <option value="<?= esc($data['am_px_id']) ?>"><?= esc($data['aud_own_name'],) ?></option>
                                   <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>



                        <!-- Contact -->
                        <div class="col-12 reduceGap">
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <label for="aud_edit_pan" class="form-label">PAN of Auditor</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" class="input_color form-control" name="aud_edit_pan" id="aud_edit_pan" placeholder="AAAAA9999A" oninput="validateAllFormats()" maxlength="10">
                                    <p id="aud-edit-pan-error" class="mt-1 mb-0" style="color: red;"></p>
                                </div>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="col-12 reduceGap">
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <label for="aud_edit_email" class="form-label">Email of Auditor</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="email" class="input_color form-control" name="aud_edit_email" id="aud_edit_email" placeholder="Email of Auditor">
                                </div>
                            </div>
                        </div>
                    </div>

                   


                </div>
                <div class="modal-footer">
                    <div class="btn-group gap-2">
                        <button type="button" class="btn btn-success saveAuditorDetails" id="saveAuditorDetails">Save</button>
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade mt-5" id="editAuditorModal" tabindex="-1" role="dialog" aria-labelledby="addAuditorModalTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header p-3 bg-light">
                    <h5 class="modal-title" id="addAuditorModalTitle">Edit Auditor Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Name of Auditor -->
                        <div class="col-12 reduceGap">
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <label for="aud_edit_own_name" class="form-label">Name of Partners</label>
                                </div>
                                <div class="col-md-8">
                                    <select class="form-control" name="aud_edit_own_name" id="aud_edit_own_name1">
                                        <option value="">Select Partners</option>
                                       <?php foreach ($auditorDataDetails as $data): ?>
                                       <option value="<?= esc($data['am_px_id']) ?>"><?= esc($data['aud_own_name'],) ?></option>
                                   <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>



                        <!-- Contact -->
                        <div class="col-12 reduceGap">
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <label for="aud_edit_pan" class="form-label">PAN of Auditor</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" class="input_color form-control" name="aud_edit_pan" id="aud_edit_pan1" placeholder="AAAAA9999A" oninput="validateAllFormats()" maxlength="10">
                                    <p id="aud-edit-pan-error" class="mt-1 mb-0" style="color: red;"></p>
                                </div>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="col-12 reduceGap">
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <label for="aud_edit_email" class="form-label">Email of Auditor</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="email" class="input_color form-control" name="aud_edit_email" id="aud_edit_email1" placeholder="Email of Auditor">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="errorAuditorDetailsAlert" class="alert alert-danger d-none mt-3"></div>


                </div>
                <div class="modal-footer">
                    <div class="btn-group gap-2">
                        <input type="hidden" name="auddd_id" id="auddd_id">
                        <button type="button" class="btn btn-success " id="updateAuditorDetails">Update</button>
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    

    <script>
       const baseUrl = "<?= base_url() ?>";

  $('#saveAuditor').click(function (event) {
        event.preventDefault();

        let formData = new FormData();
        formData.append("aud_name", $('#aud_name').val());
        formData.append("aud_type", $('#aud_type').val());
        formData.append("aud_cs_cs", $('#aud_cs_cs').val());
        formData.append("aud_fm", $('#aud_fm').val());
        formData.append("aud_pan", $('#aud_pan').val());
        formData.append("aud_mail", $('#aud_mail').val());
        formData.append("aud_contact", $('#aud_contact').val());
        formData.append("aud_address", $('#aud_address').val());
       

        $.ajax({
            url: "<?= base_url('/auditorSave') ?>",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            dataType: "json",
            beforeSend: function () {
                $('#errorAuditorAlert').addClass('d-none').html("");
            },
            success: function (response) {
                console.log('Server response:', response);
                if (response.status === 'error') {
                    let errors = response.errors;
                    let errorMessage = '<ul>';

                    $.each(errors, function (key, value) {
                        errorMessage += `<li>${value}</li>`;
                    });

                    errorMessage += '</ul>';
                    $('#errorAuditorAlert').removeClass('d-none').html(errorMessage);

                } else if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = `${baseUrl}auditorAdd`;
                    });
                }
            },
            error: function (xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Something went wrong. Please try again.',
                    confirmButtonText: 'OK'
                });
            }
        });
    });





  $(document).on('click', '.delete-auditor', function(e) {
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
                    url: '<?= base_url('deleteAuditor') ?>',
                    type: 'POST',
                    data: { id: recordId },
                    dataType: 'json',
                    beforeSend: function() {
// Show loading indicator
                        $('.deleteAuditorpartner').html('<span class="spinner-border spinner-border-sm" role="status"></span>');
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


     $('#saveAuditorPartner').click(function () {
        let formData = new FormData();

        formData.append('aud_own_name', $('#aud_own_name').val());
        formData.append('aud_own_contact', $('#aud_own_contact').val());
        formData.append('aud_own_email', $('#aud_own_email').val());
        formData.append('aud_id', $('#aud_id').val());

        $.ajax({
            url: "<?= base_url('/saveAuditorPartner') ?>",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                console.log(response);

                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        confirmButtonText: 'OK'
                    }).then(() => {
                            location.reload();
                    });
                } else {
                    let errors = response.errors || { message: response.message };
                    let errorMessage = '<ul>';

                    $.each(errors, function (key, value) {
                        errorMessage += `<li>${value}</li>`;
                    });

                    errorMessage += '</ul>';
                    $('#errorAuditorPartnerAlert').removeClass('d-none').html(errorMessage);
                }
            },
            error: function (xhr) {
                Swal.fire('Error', 'Something went wrong', 'error');
            }
        });
    });




$(document).on('click', '.editPartnerBtn', function () {
    const id = $(this).data('id');
    const name = $(this).data('name');
    const contact = $(this).data('contact');
    const email = $(this).data('email');

    $('#editPartnerModal').modal('show');
    $('#am_id').val(id);
    $('#aud_own_name1').val(name);
    $('#aud_own_contact1').val(contact);
    $('#aud_own_email1').val(email);
});

let currentAudId = null;


 $('#updateAuditorPartner').click(function () {
        let formData = new FormData();

        formData.append('aud_own_name', $('#aud_own_name1').val());
        formData.append('aud_own_contact', $('#aud_own_contact1').val());
        formData.append('aud_own_email', $('#aud_own_email1').val());
        formData.append('am_id', $('#am_id').val());

        $.ajax({
            url: "<?= base_url('/updateAuditorPartner') ?>",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                console.log(response);

                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        confirmButtonText: 'OK'
                    })
                    $('#editPartnerModal').modal('hide');
                  /*showPartner(response.insert_id);*/
                    location.reload();

                } else {
                    let errors = response.errors || { message: response.message };
                    let errorMessage = '<ul>';

                    $.each(errors, function (key, value) {
                        errorMessage += `<li>${value}</li>`;
                    });

                    errorMessage += '</ul>';
                    $('#errorAuditorPartnerAlert').removeClass('d-none').html(errorMessage);
                }
            },
            error: function (xhr) {
                Swal.fire('Error', 'Something went wrong', 'error');
            }
        });
    });

    function showPartner(audId) {

        currentAudId = audId;
    $.ajax({
      url: "<?php echo site_url('/showPartner') ?>",
      type: "POST",
      data: {
        audId: audId,
      },
      success: function(response) {

        const list = document.getElementById("partner_proprietor_list");
        list.innerHTML = '';

        if (response.success && Array.isArray(response.data) && response.data.length > 0) {
          response.data.forEach(function(item, index) {
           const row = `
<tr>
    <td>${item.aud_own_name || ''}</td>
    <td>${item.aud_own_contact || ''}</td>
    <td>${item.aud_own_email || ''}</td>
    <td>
        <div class="addList">
            <button type="button" class="btn btn-sm btn-success editPartnerBtn"
                data-id="${item.am_px_id || ''}"
                data-name="${item.aud_own_name || ''}"
                data-contact="${item.aud_own_contact || ''}"
                data-email="${item.aud_own_email || ''}">
                Edit
            </button>
            <button type="button" class="btn btn-sm btn-danger deletePartnerBtn" data-id="${item.am_px_id || ''}">
                Delete
            </button>
        </div>
    </td>
</tr>
`;

            list.insertAdjacentHTML('beforeend', row);
          });
        } else {
          list.innerHTML = `<tr><td colspan="11" class="text-center">No address data found.</td></tr>`;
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



$(document).on('click', '.deletePartnerBtn', function () {
    const id = $(this).data('id');

    Swal.fire({
        title: 'Are you sure?',
        text: 'This will permanently delete the record!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!',
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?= base_url("deleteAuditorPartner") ?>',
                type: 'POST',
                data: { id: id },
                success: function (response) {
                    if (response.success) {
                        Swal.fire('Deleted!', response.message, 'success');
                        //showPartner(audId); // ✅ dynamically refresh the list
                        location.reload();
                    } else {
                        Swal.fire('Error!', response.message, 'error');
                    }
                },
                error: function () {
                    Swal.fire('Error!', 'Something went wrong.', 'error');
                }
            });
        }
    });
});
















 $('#saveAuditorDetails').click(function () {
    let formData = new FormData();

    formData.append('aud_name', $('#aud_edit_own_name').val());
    formData.append('aud_pan', $('#aud_edit_pan').val());
    formData.append('aud_email', $('#aud_edit_email').val());
    // You can add audId or other necessary fields if needed

    $.ajax({
        url: "<?= base_url('/saveAuditorDetails') ?>",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
            if (response.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: response.message,
                    confirmButtonText: 'OK'
                }).then(() => {
                    $('#addAuditorModal').modal('hide'); 
                   location.reload(); 
                });
            } else {
                let errors = response.errors || { message: response.message };
                let errorMessage = '<ul>';
                $.each(errors, function (key, value) {
                    errorMessage += `<li>${value}</li>`;
                });
                errorMessage += '</ul>';
                $('#errorAuditorDetailsAlert').removeClass('d-none').html(errorMessage);
            }
        },
        error: function (xhr) {
            Swal.fire('Error', 'Something went wrong', 'error');
        }
    });
});


 function showAuditor(audId) {

    $.ajax({
      url: "<?php echo site_url('/showAuditor') ?>",
      type: "POST",
      data: {
        audId: audId,
      },
      success: function(response) {

        const list = document.getElementById("auditor_details_list");
        list.innerHTML = '';

        if (response.success && Array.isArray(response.data) && response.data.length > 0) {
          response.data.forEach(function(item, index) {
           

            list.insertAdjacentHTML('beforeend', row);
          });
        } else {
          list.innerHTML = `<tr><td colspan="11" class="text-center">No address data found.</td></tr>`;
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




$(document).on('click', '.editAuditorDetailsBtn', function () {
    const id = $(this).data('id');
    const name = $(this).data('name');
    const pan = $(this).data('pan');
    const email = $(this).data('email');

    $('#editAuditorModal').modal('show');
    $('#auddd_id').val(id);
    $('#aud_edit_own_name1').val(name);
    $('#aud_edit_pan1').val(pan);
    $('#aud_edit_email1').val(email);
});



$('#updateAuditorDetails').click(function () {
    let formData = new FormData();

    formData.append('aud_name', $('#aud_edit_own_name1').val());
    formData.append('aud_pan', $('#aud_edit_pan1').val());
    formData.append('aud_email', $('#aud_edit_email1').val());
    formData.append('aud_id', $('#auddd_id').val());
    // You can add audId or other necessary fields if needed

    $.ajax({
        url: "<?= base_url('/updateAuditorDetails') ?>",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
            if (response.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: response.message,
                    confirmButtonText: 'OK'
                }).then(() => {
                    $('#editAuditorModal').modal('hide'); 
                   // showAuditor(response.aud_id); 
                    location.reload();
                });
            } else {
                let errors = response.errors || { message: response.message };
                let errorMessage = '<ul>';
                $.each(errors, function (key, value) {
                    errorMessage += `<li>${value}</li>`;
                });
                errorMessage += '</ul>';
                $('#errorAuditorDetailsAlert').removeClass('d-none').html(errorMessage);
            }
        },
        error: function (xhr) {
            Swal.fire('Error', 'Something went wrong', 'error');
        }
    });
});



$(document).on('click', '.deleteAuditorDetailsBtn', function () {
    const id = $(this).data('id');

    Swal.fire({
        title: 'Are you sure?',
        text: 'This will permanently delete the record!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!',
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?= base_url("deleteAuditorDetails") ?>',
                type: 'POST',
                data: { id: id },
                success: function (response) {
                    if (response.success) {
                        Swal.fire('Deleted!', response.message, 'success');
                       
                    } else {
                        Swal.fire('Error!', response.message, 'error');
                    }
                  location.reload();
                },
                error: function () {
                    Swal.fire('Error!', 'Something went wrong.', 'error');
                }
            });
        }
    });
});



        function validateAllFormats() {
            const panInput = document.getElementById('aud_pan');
            const panError = document.getElementById('pan-error');

            const panInput2 = document.getElementById('aud_edit_pan');
            const panError2 = document.getElementById('aud-edit-pan-error');

            const emailInput = document.getElementById('aud_mail');
            const emailError = document.getElementById('email-error');

            const mobileInput = document.getElementById('aud_contact');
            const mobileError = document.getElementById('mobile-error');

            const submitBtn = document.getElementById('saveAuditor');

            let isValid = true;

            // ================= PAN VALIDATION =================
            const pan = panInput.value.toUpperCase().trim();
            panInput.value = pan;
            panError.textContent = "";

            if (pan !== "") {
                const panPattern = /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/;
                if (!panPattern.test(pan)) {
                    panError.style.color = 'red';
                    panError.textContent = "Invalid PAN format. Use: AAAAA9999A";
                    isValid = false;
                } else {
                    panError.style.color = 'green';
                    panError.textContent = "";
                }
            }


            // ================= EDIT PAN VALIDATION =================
            const pan2 = panInput2.value.toUpperCase().trim();
            panInput2.value = pan2;
            panError2.textContent = "";

            if (pan2 !== "") {
                const panPattern = /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/;
                if (!panPattern.test(pan2)) {
                    panError2.style.color = 'red';
                    panError2.textContent = "Invalid PAN format. Use: AAAAA9999A";
                    isValid = false;
                } else {
                    panError2.style.color = 'green';
                    panError2.textContent = "";
                }
            }


            // ================= EMAIL VALIDATION =================
            const email = emailInput.value.trim();
            emailError.textContent = "";

            if (email !== "") {
                const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailPattern.test(email)) {
                    emailError.textContent = "Invalid email format. Please enter a valid email.";
                    isValid = false;
                }
            }

            // ================= MOBILE NUMBER VALIDATION =================
            const mobile = mobileInput.value.trim();
            mobileError.textContent = "";

            if (mobile !== "") {
                const mobilePattern = /^[0-9]{10}$/;
                if (!mobilePattern.test(mobile)) {
                    mobileError.textContent = "Mobile number must be exactly 10 digits and contain only numbers.";
                    isValid = false;
                }
            }

            // ================= SUBMIT BUTTON =================
            submitBtn.disabled = !isValid;
        }
    </script>

    <?= $this->endSection() ?>