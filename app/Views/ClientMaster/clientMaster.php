<?= $this->extend('partials/main') ?>

<?= $this->section('content') ?>
<script type="text/javascript">
  function selectedSegmentDropdown(ids) {
    const selectedIds = (ids || '').split(',');
    $('#seqmentId2').val(selectedIds).trigger('change');
}

</script>

<style>
  .required_field_class {
    padding-bottom: 50px;
  }

  .error-text_error {
    font-size: 13px;
    margin-top: 4px;
    text-shadow: 0px;
  }

  .email_msg_space {
    margin-bottom: 20px;
  }

  /* Change the appearance of selected options */
  .select2-selection__choice {
    background-color: #405189 !important;
    /* green background */
    border: 1px solid #405189 !important;
    /* darker green border */
    color: white !important;
    /* white text */
    /* font-weight: bold; */
  }


  .select2-selection {
    /* background-color: red !important; */
    height: 45px;
  }
</style>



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
                <h6><a style="color: #303651;" href="<?= base_url("/clientMaster") ?>">Quick Client</a> / Particulars of Clients</h6>
              </div>

              <div class="col-md-2"></div>



              <div style="margin-left: 60px;" class="d-flex float-end col-md-6 align-items-cente justify-content-center pb-2">
                <?= $this->include('partials/director_nav') ?>
              </div>

            </div>

            <?= $this->include('partials/director_nav2') ?>




            <form id="clientForm">
              <div class="col-xxl-12">
                <div class="card">
                  <div class="card-header align-items-center">
                    <div class="flex-grow-1 oveflow-hidden">
                      <strong class="text-truncates mb-0" id="formTitle">Quick Client Creation</strong>
                    </div>
                    <div class="flex-shrink-0 ms-2 tab_heading_css">
                      <?php
                      $tabs = [
                        ['id' => 'Address', 'label' => 'Address'],
                        ['id' => 'party_Grouping', 'label' => 'Party Grouping'],
                        ['id' => 'select', 'label' => 'Type of Client'],
                        ['id' => 'gst', 'label' => 'GST'],
                        ['id' => 'Compliance', 'label' => 'Compliance'],
                        ['id' => 'Bank_Details', 'label' => 'Bank Details'],
                      ];
                      ?>

                      <ul class="nav justify-content-end nav-tabs-custom rounded card-header-tabs border-bottom-0" role="tablist">
                        <li class="nav-item">
                          <a class="nav-link active" data-bs-toggle="tab" href="#particulars" role="tab">
                            <i class="ri-chat-check-line stepsvalidation2"></i> Details
                          </a>
                        </li>

                        <?php foreach ($tabs as $tab): ?>
                          <li class="nav-item">
                            <a class="nav-link client-tab-link disabled-tab"
                              href="javascript:void(0);"
                              data-tab-id="<?= $tab['id'] ?>"
                              role="tab"
                              style="color: black; font-weight:510">
                              <i class="ri-chat-check-line stepsvalidation"></i> <?= $tab['label'] ?>
                            </a>
                          </li>
                        <?php endforeach; ?>
                      </ul>

                    </div>
                  </div>
                  <div class="card-body">


                    <!-- Tab panes -->
                    <div class="tab-content text-muted">
                      <div class="tab-pane active" id="particulars" role="tabpanel">
                        <div class="live-preview">
                          <div class="row">
                            <div class="col-md-6 mb-3">
                              <div class="row">
                                <?php if (!empty($error)) : ?>
                                  <div class="alert alert-danger">
                                    <?= esc($error) ?>
                                  </div>
                                <?php endif; ?>
                                <div class="col-md-4 input_height">
                                  <label for="cin" class="form-label"><strong>CIN</strong></label>
                                </div>
                                <div id="cin_error_id" class="col-md-4 input_height">
                                  <input type="text" class="form-control input_color"
                                    placeholder="U12345MH2000PTC123456"
                                    id="cin"
                                    name="cin"
                                    maxlength="21"
                                    oninput="validateCIN(this)"
                                    required>
                                </div>
                                <div class="col-md-2 input_height mt-2">
                                  <button type="button" id="prefill_id" class="btn btn-primary" onclick="fetchCompanyDetailsByCIN()">Prefill</button>
                                </div>

                                <div class="col-md-2 mt-2 input_height">
                                  <button
                                    type="button"
                                    class="btn btn-primary w-100"
                                    onclick="handleUploadButtonClick('cin')">
                                    <img width="20px" src="assets/images/up.png" alt="">
                                  </button>

                                  <?= $this->include('partials/upload_file') ?>
                                </div>
                                <span id="cin-error" class="text-danger" style="display:none; margin-top:20px; margin-left:180px;">Invalid CIN Format Use U12345MH2000PTC123456</span>

                              </div>
                            </div>


                            <div class="col-md-6 mb-3">
                              <div class="row">
                                <div class="col-md-4 input_height">
                                  <label for="name" class="form-label"><strong>Company Name</strong></label>
                                </div>
                                <div id="name_error_id" class="col-md-8 input_height">

                                  <input type="hidden" class="form-control input_color" placeholder="Enter Name" name="clientId" id="clientId">

                                  <input type="hidden" class="form-control input_color" name="api_address" id="api_address">

                                  <input type="hidden" class="form-control input_color" name="paid_capital" id="paid_capital">

                                  <input type="hidden" class="form-control input_color" name="auth_capital" id="auth_capital">

                                  <input type="text" class="form-control input_color" placeholder="Enter Name" name="name" id="name" required>
                                </div>
                              </div>
                              <small class="error-message"></small>
                            </div>



                            <div class="col-md-6 mb-3">
                              <div class="row">
                                <div class="col-md-4 input_height">
                                  <label for="date" class="form-label"><strong>Date of Incorporation</strong></label>
                                </div>
                                <div class="col-md-8 input_height">
                                  <input type="date" class="form-control input_color" placeholder="DD/MM/YYYY" id="dateOfIncorporation" name="dateOfIncorporation">

                                </div>
                              </div>
                            </div>
                            <!--end col-->

                            <div class="col-md-6 mb-3">
                              <div class="row">
                                <div class="col-md-4 input_height">
                                  <label for="roc" class="form-label"><strong>ROC</strong></label>
                                </div>
                                <div class="col-md-8 input_height">
                                  <input type="text" class="form-control input_color" placeholder="Enter ROC" name="clientRoc" id="clientRoc">

                                </div>
                              </div>


                            </div>
                            <!--end col-->


                            <!--end col-->
                            <div class="col-md-6 mb-3">
                              <div class="row">
                                <div class="col-md-4 input_height">
                                  <label for="pan" class="form-label"><strong>PAN</strong></label>
                                </div>
                                <div class="col-md-4 input_height">
                                  <div class="input-group">
                                    <input type="text" class="form-control input_color" placeholder="AAAAA9999A" id="pan" name="pan" oninput="validateAllFormats()" maxlength="10">
                                  </div>
                                  <div class="error-message" style="color: red;"></div>


                                </div>
                                <div class="col-md-4 input_height">

                                  <button
                                    type="button"
                                    class="btn btn-primary custom_btn_height w-100"
                                    onclick="handleUploadButtonClick('pan')">
                                    <img width="20px" src="assets/images/up.png" alt="">
                                  </button>

                                  <?= $this->include('partials/upload_file') ?>
                                </div>
                                <div id="panFeedback" class="text-danger"></div>
                              </div>
                            </div>

                            <!--end col-->
                            <div class="col-md-6 mb-3">
                              <div class="row">
                                <div class="col-md-4 input_height">
                                  <label for="tan" class="form-label"><strong>TAN</strong></label>
                                </div>
                                <div class="col-md-4 input_height">
                                  <div class="input-group">
                                    <input type="text" class="form-control input_color" placeholder="AAAA99999A" id="tan" name="tan" oninput="validateAllFormats()" maxlength="10">
                                  </div>
                                  <div class="error-message" style="color: red;"></div>

                                </div>
                                <div class="col-md-4 input_height">
                                  <button
                                    type="button"
                                    class="btn btn-primary custom_btn_height w-100"
                                    onclick="handleUploadButtonClick('tan')">
                                    <img width="20px" src="assets/images/up.png" alt="">
                                  </button>

                                  <?= $this->include('partials/upload_file') ?>
                                </div>
                                <div id="tanFeedback" class="text-danger"></div>

                              </div>
                            </div>

                            <!--end col-->

                            <!-- <div class="col-md-6 mb-3">
                              <div class="row">
                                <div class="col-md-4 input_height">
                                  <label for="mobile" class="form-label"><strong> Company Contact No</strong></label>
                                </div>
                                <div class="col-md-8 input_height">
                                  <input type="text" class="form-control input_color" placeholder="Enter Contact No" id="mobile" name="mobile" maxlength="10" pattern="\d{10}" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);">

                                </div>

                              </div>
                            </div> -->
                            <!-- Landline Section -->
                            <div class="col-md-6 mb-3">
                              <div class="row ">
                                <div class="col-md-4 input_height">
                                  <label class="form-label">Company Contact No</label>
                                </div>
                                <div class="col-md-8 input_height">
                                  <div class="input-group">
                                    <input type="text" name="std_code" id="std_code" class="form-control input_color" placeholder="STD Code" style="max-width: 120px;" pattern="^0\d{2,4}$">
                                    <input type="text" name="contactNo" id="contactNo" class="form-control input_color" placeholder="Contact Number" pattern="^\d{5,8}$" oninput="validateAllFormats()">
                                  </div>
                                  <div class="contactNo-error"></div>
                                </div>
                              </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6 mb-3">
                              <div class="row">
                                <div class="col-md-4 input_height">
                                  <label for="email" class="form-label"><strong>Company Mail Id</strong></label>
                                </div>
                                <div id="email_msg_div" class="col-md-8 input_height">
                                  <input type="email" class="form-control input_color" placeholder="Enter Mail Id" id="email" name="email">
                                  <div class="error-message" style="color: red;"></div>
                                  <div id="email_msg"></div>
                                </div>
                              </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6 mb-3">
                              <div class="row">
                                <div class="col-md-4 input_height">
                                  <label for="contactName" class="form-label"><strong>Contact Person</strong></label>
                                </div>
                                <div class="col-md-8 input_height">
                                  <input type="text" class="form-control input_color" placeholder="Enter Contact Name" id="contactName" name="contactName" maxlength="35">
                                  <div class="error-message" style="color: red;"></div>
                                </div>
                              </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6 mb-3">
                              <div class="row">
                                <div class="col-md-4 input_height">
                                  <label for="designation" class="form-label"><strong>Contact Designation</strong></label>
                                </div>
                                <div class="col-md-8 input_height">
                                  <input type="text" class="form-control input_color" placeholder="Enter Designation" id="designation" name="designation" maxlength="35">
                                  <div class="error-message" style="color: red;"></div>
                                </div>
                              </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6 mb-3">
                              <div class="row">
                                <div class="col-md-4 input_height">
                                  <label for="contactNo" class="form-label"><strong>Contact Mobile No</strong></label>
                                </div>
                                <div class="col-md-8">
                                  <div class="input-group">
                                    <select name="country_code" id="country_code" class="form-select input_color" style="max-width: 120px;">
                                      <?php foreach ($countries as $country): ?>
                                        <option value="<?= $country['phonecode'] ?>" <?= ($country['phonecode'] == '91' && $country['iso'] == 'IN') ? 'selected' : '' ?>>
                                          <?= $country['phonecode'] ?> (<?= $country['iso'] ?>)
                                        </option>
                                      <?php endforeach; ?>
                                    </select>

                                    <input type="number" name="mobile" class="form-control input_color " placeholder="Mobile Number" id="mobile" minlength="10" maxlength="10">
                                  </div>
                                  <div class="invalid-feedback"></div>
                                  <p id="mobile-error" style="color: red; margin-top: 5px; margin-bottom: 0;"></p>
                                </div>
                              </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6 mb-3">
                              <div class="row">
                                <div class="col-md-4 input_height">
                                  <label for="contactEmail" class="form-label"><strong>Contact Email Id</strong></label>
                                </div>
                                <div id="contact_email_msg_div" class="col-md-8 input_height">
                                  <input type="email" class="form-control input_color" placeholder="Enter Contact Email" id="contactEmail" name="contactEmail">
                                  <div class="error-message" style="color: red;"></div>
                                  <div id="contact_email_msg"></div>
                                </div>
                              </div>
                            </div>

                            <div class="col-md-6 mb-3">
                              <div class="row">
                                <div class="col-md-4 input_height">
                                  <label for="disposalRemarks" class="form-label"><strong>Disposal Remarks</strong></label>
                                </div>
                                <div class="col-md-8 input_height">
                                  <input type="text" class="form-control input_color" placeholder="Enter Disposal Remarks" id="disposalRemarks" name="disposalRemarks">

                                </div>
                              </div>
                            </div>
                            <div class="col-md-6 mb-3">
                              <div class="row">
                                <div class="col-md-4 input_height">
                                  <label for="creditPeriods" class="form-label"><strong>Credit Period</strong></label>
                                </div>
                                <div class="col-md-8 input_height">
                                  <input type="text" class="form-control input_color" placeholder="Enter Credit Period" id="creditPeriods" name="creditPeriods" maxlength="3" pattern="\d{3}" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 3);">

                                </div>
                              </div>
                            </div>

                            <!--end col-->
                          </div>
                          <!--end row-->
                        </div>

                      </div>

                      <div class="tab-pane fade" id="gst" role="tabpanel">
                        <div class="card-body">
                          <div class="table-responsive table-card mt-3 mb-1">
                            <button type="button" class="btn btn-primary float-end mx-4 my-3" data-bs-toggle="modal"
                              data-bs-target="#gstmodal"><i data-feather="plus-circle"
                                class="icon-xs me-1 icon-dual-light"></i>Add GST Details </button>
                            <table class="account-table table align-middle table-nowrap" id="customerTable">
                              <thead class="table-white">
                                <tr>
                                  <th class="sticky-col"><strong>Actions</strong></th> <!-- Moved Actions first with sticky class -->
                                  <th><strong>State</strong></th>
                                  <th><strong>GSTIN</strong></th>
                                  <th><strong>Type of GSTIN</strong></th>
                                  <th><strong>Address of Premises</strong></th>
                                  <th><strong>Authorised Person</strong></th>
                                  <th><strong>Authorised Mobile No</strong></th>
                                </tr>
                              </thead>
                              <tbody id="listGst">
                              </tbody>
                            </table>


                          </div>

                        </div>
                      </div>



                      <div class="tab-pane fade" id="party_Grouping" role="tabpanel">
                        <div class="live-preview">

                          <form action="">
                            <div class="row mt-3 mb-3">
                              <div class="col-md-12 d-none">
                                <button type="button" class="btn btn-primary float-end mx-4 my-3" data-bs-toggle="modal" data-bs-target="#subGroupModel">
                                  <i data-feather="plus-circle" class="icon-xs me-1 icon-dual-light"></i>Add Sub Category
                                </button>
                              </div>
                              <div class="col-md-6">
                                <div class="mb-3">
                                  <label for="Category-3" class="form-label"><strong>Group Category</strong></label>
                                  <select class="form-control input_color" name="group_category" id="group_category">
                                    <option value="">Select Group Category</option>
                                    <?php foreach ($groupCateData as $data): ?>
                                      <option value="<?= esc($data['pt_gr_id']) ?>">
                                        <?= esc($data['pt_gr_cate_name']) ?>
                                      </option>
                                    <?php endforeach; ?>
                                  </select>
                                  <h6 class="mt-2" style="color: #0598df;"> <a style="color: #0598df;" href="<?= base_url("/partyGroupAdd") ?>"> To Modify Group Click Here </a> </h6>
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="mb-3">
                                  <label for="Category" class="form-label"><strong>Sub Category</strong></label>
                                  <select name="sub_category" id="sub_category" class="form-control input_color">

                                  </select>
                                  <h6 class="mt-2" style="color: #0598df;"> <a style="color: #0598df;" href="" data-bs-toggle="modal" data-bs-target="#subGroupModel"> To Create Sub Category Click Here </a> </h6>
                                </div>
                              </div>
                              <div class="col-md-12 text-center">
                                <input type="hidden" id="party_Grouping_id" name="party_Grouping_id">
                                <button type="button" id="savePartyGroupId" onclick="savePartyGroup()" class="btn btn-primary">Save</button>
                              </div>

                            </div>
                          </form>

                          <hr>

                          <div class="row mt-2">
                            <h5>Group Category List</h5>
                            <table class="account-table table align-middle table-nowrap mt-3" id="customerTable">
                              <thead class="table-white">
                                <tr>
                                  <th class="sticky-col"><strong>Action</strong></th> <!-- Action first -->
                                  <th><strong>Group Category</strong></th>
                                  <th><strong>Sub Category</strong></th>
                                </tr>
                              </thead>
                              <tbody id="partyList">
                                <?php foreach ($partyGroupData as $data): ?>
                                  <tr>
                                    <!-- Action column first -->
                                    <td class="sticky-col">
                                      <button type="button"
                                        onclick="setPartyGroup('<?= esc(addslashes($data['pt_gr_cate_name'])) ?>', '<?= esc(addslashes($data['pt_gr_sub_name'])) ?>','<?= esc(addslashes($data['pt_gr_id'])) ?>')"
                                        class="btn btn-success btn-sm">Edit</button>
                                         <button type="button"
                                        onclick="deletePartyGroup('<?= esc(addslashes($data['gp_id'])) ?>')"
                                        class="btn btn-danger btn-sm">Delete</button>
                                    </td>

                                    <td><?= esc($data['pt_gr_cate_name']) ?></td>
                                    <td><?= esc($data['pt_gr_sub_name']) ?></td>
                                  </tr>
                                <?php endforeach; ?>
                              </tbody>
                            </table>

                          </div>
                        </div>
                      </div>





                      <div class="tab-pane fade" id="select" role="tabpanel">
                        <div class="live-preview">

                          <div class="mb-3">
                            <label for="seqment" class="form-label"><strong>Seqment Of Client</strong></label>
                           <select id="seqmentId2" class="seqment-select input_color" name="seqment_type[]" multiple>
  <?php foreach ($clientSeqmentData as $data): ?>
    <option value="<?= esc($data['csm_id']) ?>"><?= esc($data['csm_name']) ?></option>
  <?php endforeach; ?>
</select>

                          </div>


                        </div>
                        <div class="live-preview">
                          <div class="mb-3">
                            <label for="havingShare" name="havingShare" class="form-label"><strong>Having Share Capital</strong></label>
                            <select id="havingShare" name="havingShare" class="form-control input_color">
                              <option selected disabled>Choose...</option>
                              <option value="0">Yes</option>
                              <option value="1">No</option>
                            </select>
                          </div>
                        </div>

                        <div class="live-preview">
                          <div class="mb-3">
                            <label for="typeofCompany" class="form-label"><strong>Type of Comapny</strong></label>
                            <select id="typeofCompany" name="typeofCompany" class="form-control input_color">
                              <option selected disabled>Choose...</option>
                              <option value="1">Listed SME</option>
                              <option value="2">Listed</option>
                              <option value="3">Section 8</option>
                              <option value="4">Small Comapny</option>
                              <option value="5">Large Comapny</option>
                            </select>
                          </div>
                        </div>


                        <div class="live-preview">
                          <div class="mb-3">
                            <label for="classofCompany" class="form-label"><strong>Class of Company</strong></label>
                            <select id="classofCompany12" name="classofCompany12" class="form-control input_color">
                              <option selected disabled>Choose...</option>
                              <?php foreach ($classOfCompanyData as $data): ?>
                                <option value="<?= esc($data['coc_id']) ?>"><?= esc($data['coc_name']) ?></option>

                              <?php endforeach; ?>
                            </select>
                          </div>
                        </div>

                        <div class="live-preview">
                          <div class="mb-3">
                            <label for="cateofCompany" class="form-label"><strong>Catagory of Company</strong></label>
                            <select id="cateofCompany" name="cateofCompany" class="form-control input_color">
                              <option selected disabled>Choose...</option>
                              <?php foreach ($categoryOfCompanyData as $data): ?>
                                <option value="<?= esc($data['cc_id']) ?>"><?= esc($data['cc_name']) ?></option>

                              <?php endforeach; ?>
                            </select>
                          </div>
                        </div>

                        <div class="live-preview">
                          <div class="mb-3">
                            <label for="subCategory" class="form-label"><strong>Sub-Category of Company</strong></label>
                            <select id="subCategory" name="subCategory" class="form-control input_color">
                              <option selected disabled>Choose...</option>
                              <?php foreach ($subCategoryOfCompanyData as $data): ?>
                                <option value="<?= esc($data['scc_id']) ?>"><?= esc($data['scc_name']) ?></option>

                              <?php endforeach; ?>
                            </select>
                          </div>
                        </div>

                        <div class="live-preview">
                          <div class="mb-3">
                            <label for="typeofIndustry" class="form-label"><strong>Type of Industry</strong></label>
                            <select id="typeofIndustry" name="typeofIndustry" class="form-control input_color">

                              <?php foreach ($typeOfIndustryData as $data): ?>
                                <?php
                                $label = html_entity_decode($data['toi_name']);
                                print_r($label);
                                ?>
                                <option value="<?= esc($data['toi_id']) ?>"><?= $data['toi_name'] ?></option>



                              <?php endforeach; ?>
                            </select>
                          </div>
                        </div>


                      </div>






                      <div class="tab-pane fade" id="Address" role="tabpanel">
                        <div class="card-body">
                          <div class="table-responsive table-card mt-3 mb-1">
                            <button type="button" class="btn btn-primary float-end mx-4 my-3" data-bs-toggle="modal" data-bs-target="#composemodal">
                              <i data-feather="plus-circle" class="icon-xs me-1 icon-dual-light"></i>Add Address
                            </button>
                            <table class="account-table table align-middle table-nowrap" id="customerTable">
                              <thead class="table-white">
                                <tr>
                                  <!-- ACTION COLUMN FIRST -->
                                  <th class="sticky-col"><strong>Actions</strong></th>
                                  <th><strong>Effective Date</strong></th>
                                  <th><strong>Heading of Address</strong></th>
                                  <th><strong>Address Line-1</strong></th>
                                  <th><strong>Address Line-2</strong></th>
                                  <th><strong>City</strong></th>
                                  <th><strong>District</strong></th>
                                  <th><strong>State</strong></th>
                                  <th><strong>Country</strong></th>
                                  <th><strong>Pin Code</strong></th>
                                  <th><strong>Registered</strong></th>
                                </tr>
                              </thead>
                              <tbody id="listAddress">
                                <!-- Data rows inserted here dynamically -->
                              </tbody>
                            </table>
                          </div>
                        </div>
                      </div>






                      <div class="tab-pane fade" id="Compliance" role="tabpanel">
                        <div class="card-body">
                          <div class="row">

                            <?php foreach ($compData as $key => $data): ?>
                              <div class="col-md-6">
                                <div class="table-responsive table-card mt-3 mb-1">
                                  <table class="table align-middle table-nowrap table-striped-columns mb-0">
                                    <thead class="table-light">
                                      <tr>
                                        <th scope="col" style="width: 46px;">
                                          <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" id="cardtableCheck">
                                            <label class="form-check-label" for="cardtableCheck"></label>
                                          </div>
                                        </th>
                                        <th scope="col">Complaince Name</th>
                                      </tr>
                                    </thead>
                                    <tbody>

                                      <tr>
                                        <td>
                                          <div class="form-check">
                                            <input class="form-check-input compliance-checkbox" type="checkbox" value="<?= esc($data['cl_comp_m_id']) ?>" id="compCheck<?= $key ?>" <?= in_array($data['cl_comp_m_id'], $selectedComplianceIds ?? []) ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="compCheck<?= $key ?>"></label>
                                          </div>
                                        </td>
                                        <td>
                                          <?= esc($data['cl_comp_name']) ?>

                                        </td>
                                      </tr>

                                    </tbody>
                                  </table>
                                </div>
                              </div>
                            <?php endforeach; ?>
                          </div>
                        </div>
                      </div>
                      <div class="tab-pane fade" id="Bank_Details" role="tabpanel">
                        <div class="card-body">
                          <div class="table-responsive table-card mt-3 mb-1">
                            <button type="button" class="btn btn-primary float-end mx-4 my-3" data-bs-toggle="modal" data-bs-target="#bankModal">
                              <i data-feather="plus-circle" class="icon-xs me-1 icon-dual-light"></i>Add Bank Details
                            </button>
                            <table class="account-table table align-middle table-nowrap" id="customerTable">
                              <thead class="table-white">
                                <tr>
                                  <!-- ACTION COLUMN FIRST -->
                                  <th class="sticky-col"><strong>Actions</strong></th>
                                  <th><strong>Bank Holder Name</strong></th>
                                  <th><strong>Bank Account No</strong></th>
                                  <th><strong>Bank IFSC Code</strong></th>
                                  <th><strong>Bank Name</strong></th>
                                  <th><strong>Bank Address</strong></th>
                                  <th><strong>Type of A/c</strong></th>
                                  <th><strong>Opening Date</strong></th>
                                  <th><strong>Closing Date</strong></th>
                                </tr>
                              </thead>
                              <tbody id="bankList">
                                <!-- Data rows inserted here dynamically -->
                              </tbody>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>

                  </div><!-- end card-body -->
                  <div class="card-footer">
                    <div class="text-center p-2" id="hideEditButton">
                      <button type="button" id="btnEdit" class="btn btnEdit2 btn-success" style="display: none;">Edit</button>
                      <button type="button" id="submitBtn" class="btn btn-primary">Save</button>

                    </div>
                  </div>
                </div><!-- end card -->
              </div>
            </form>
            <!--end row-->

            <div class="card">
              <div class="card-header mt-3">
                <h5>Last 10 Save Company</h5>
              </div>
              <div class="card-body mt-2">
                <table class="account-table table align-middle table-nowrap" id="customerTable">
                  <thead class="table-white">
                    <tr>
                      <!-- ACTION COLUMN FIRST -->
                      <th class="sticky-col"><strong>Action</strong></th>
                      <th><strong>Name of Company</strong></th>
                      <th><strong>CIN</strong></th>
                      <th><strong>Date of Incorporation</strong></th>
                      <th><strong>PAN</strong></th>
                    </tr>
                  </thead>
                  <tbody id="clientList">

                    <?php foreach ($clientList as $data): ?>
                      <tr onclick="editClient(<?= esc($data['cm_id']) ?>,'<?= esc($data['cm_name']) ?>')" style="cursor:pointer;">
                        <!-- ACTION COLUMN FIRST -->
                        <td class="sticky-col">
                          <div class="dropdown">
                            <a href="#" role="button" data-bs-toggle="dropdown">
                              <img width="30px" src="<?= base_url('assets/images/menu.png') ?>" alt="">
                            </a>
                            <ul class="dropdown-menu">
                              <li>
                                <a class="dropdown-item" href="#" onclick="editClient(<?= esc($data['cm_id']) ?>,'<?= esc($data['cm_name']) ?>')" style="cursor:pointer;">Edit</a>
                              </li>
                              <li>
                                <a class="dropdown-item delete-transaction" href="#" onclick="deleteClientData('<?= esc($data['cm_id']) ?>')">Delete</a>
                              </li>
                            </ul>
                          </div>
                        </td>

                        <!-- OTHER COLUMNS -->
                        <td><?= esc($data['cm_name']) ?></td>
                        <td><?= esc($data['cm_cin']) ?></td>
                        <td><?= (!empty($data['cm_date_of_incorporation']) && $data['cm_date_of_incorporation'] !== '0000-00-00') ? date('d/m/Y', strtotime($data['cm_date_of_incorporation'])) : '' ?></td>
                        <td><?= esc($data['cm_pan']) ?></td>
                      </tr>
                    <?php endforeach; ?>

                  </tbody>
                </table>
              </div>
            </div>

          </div>


          <div class="modal fade mt-5 mb-5" id="subGroupModel" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
              <div class="modal-content">
                <div class="modal-header p-3 bg-light">
                  <h5 class="modal-title" id="composemodalTitle">Add New Sub Group Category</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="row">
                    <div class="col-md-4 mb-2">
                      <label for="category" class="form-label"><strong>Group Category</strong></label>
                    </div>
                    <div class="col-md-8 mb-2">
                      <select class="form-control select_drop  input_color selectpicker" data-live-search="true" name="category" id="category" style="padding:0px !important; margin: 0px !important; height: 30px !important;">
                        <option value="">Select Group Category</option>
                        <?php foreach ($groupCateData as $data): ?>
                          <option value="<?= esc($data['pt_gr_id']) ?>">
                            <?= esc($data['pt_gr_cate_name']) ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <div class="col-md-4 mb-2">
                      <label for="sub_category" class="form-label"><strong>Group Sub Category</strong></label>
                    </div>
                    <div class="col-md-8 mb-2">
                      <input type="hidden" name="editId" id="editId">
                      <input type="text" class="form-control input_color" name="editcateId" id="editcateId" placeholder="Enter Group Sub Category">
                    </div>

                  </div>

                </div>
                <div class="modal-footer">
                  <button type="button" onclick="savePartyGroupSub()" id="addCategoryBtn" class="btn btn-success">Save and Exit</button>
                  <button type="button" onclick="saveMorePartyGroupSub()" id="addCategoryBtn" class="btn btn-success">Save and More</button>
                  <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                </div>
              </div>
            </div>
          </div>

          <!--end row-->

          <!--gst popup -->
          <div class="modal fade mt-5 mb-5" id="gstmodal" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle"
            aria-hidden="true">
            <form id="gstForm">

              <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <form action="">
                  <div class="modal-content">
                    <div class="modal-header p-3 bg-light">
                      <h5 class="modal-title" id="composemodalTitle">Add GST</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      <div>
                        <div class="row mb-2 position-relative">
                          <div class="col-4">
                            <label for="gstState">State</label>
                          </div>
                          <div class="col-8">
                            <select id="gstState" name="gstState" class="form-control input_color selectpicker" data-live-search="true">
                              <option value="" selected disabled>Choose...</option>
                              <option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
                              <option value="Andhra Pradesh">Andhra Pradesh</option>
                              <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                              <option value="Assam">Assam</option>
                              <option value="Bihar">Bihar</option>
                              <option value="Chandigarh">Chandigarh</option>
                              <option value="Chhattisgarh">Chhattisgarh</option>
                              <option value="Dadra and Nagar Haveli and Daman and Diu">Dadra and Nagar Haveli and Daman and Diu</option>
                              <option value="Delhi">Delhi</option>
                              <option value="Goa">Goa</option>
                              <option value="Gujarat">Gujarat</option>
                              <option value="Haryana">Haryana</option>
                              <option value="Himachal Pradesh">Himachal Pradesh</option>
                              <option value="Jammu and Kashmir">Jammu and Kashmir</option>
                              <option value="Jharkhand">Jharkhand</option>
                              <option value="Karnataka">Karnataka</option>
                              <option value="Kerala">Kerala</option>
                              <option value="Ladakh">Ladakh</option>
                              <option value="Lakshadweep">Lakshadweep</option>
                              <option value="Madhya Pradesh">Madhya Pradesh</option>
                              <option value="Maharashtra">Maharashtra</option>
                              <option value="Manipur">Manipur</option>
                              <option value="Meghalaya">Meghalaya</option>
                              <option value="Mizoram">Mizoram</option>
                              <option value="Nagaland">Nagaland</option>
                              <option value="Odisha">Odisha</option>
                              <option value="Puducherry">Puducherry</option>
                              <option value="Punjab">Punjab</option>
                              <option value="Rajasthan">Rajasthan</option>
                              <option value="Sikkim">Sikkim</option>
                              <option value="Tamil Nadu">Tamil Nadu</option>
                              <option value="Telangana">Telangana</option>
                              <option value="Tripura">Tripura</option>
                              <option value="Uttar Pradesh">Uttar Pradesh</option>
                              <option value="Uttarakhand">Uttarakhand</option>
                              <option value="West Bengal">West Bengal</option>
                            </select>

                          </div>
                        </div>

                        <div class="row mb-2 position-relative">
                          <div class="col-4">
                            <label for="gstNo">GSTIN</label>
                          </div>
                          <div class="col-8">
                            <input type="text" class="form-control input_color" placeholder="11AAAAA9999A1Z1" id="gstin" name="gstin" maxlength="15" oninput="validateAllFormats()">

                            <p id="gstin-error" class="text-danger"></p>
                          </div>
                        </div>

                        <div class="row mb-2 position-relative">
                          <div class="col-4">
                            <label for="gstTypes">Typof GSTIN </label>
                          </div>
                          <div class="col-8">
                            <select id="gstTypes" name="gstTypes" class="form-control input_color  selectpicker" data-live-search="true">
                              <option value="" selected disabled>Choose...</option>
                              <option value="regular">Regular</option>
                              <option value="composition">Composition</option>
                            </select>
                          </div>
                        </div>
                        <div class="row mb-2 position-relative">
                          <div class="col-4">
                            <label for="registeredMobileNo">Registered Mobile No</label>
                          </div>

                          <div class="col-md-8">
                            <div class="input-group">
                              <select name="gstCountryCode" id="gstCountryCode" class="form-select input_color" style="max-width: 120px;">
                                <?php foreach ($countries as $country): ?>
                                  <option value="<?= $country['phonecode'] ?>" <?= ($country['phonecode'] == '91' && $country['iso'] == 'IN') ? 'selected' : '' ?>>
                                    <?= $country['phonecode'] ?> (<?= $country['iso'] ?>)
                                  </option>
                                <?php endforeach; ?>
                              </select>
                              <input type="number" name="registeredMobileNo" class="form-control input_color " placeholder="Enter Registered Mobile No" id="registeredMobileNo" minlength="10" maxlength="10">
                            </div>
                            <div class="invalid-feedback"></div>
                            <p id="mobile-error" style="color: red; margin-top: 5px; margin-bottom: 0;">
                            </p>
                          </div>
                        </div>

                        <div class="row mb-2 position-relative">
                          <div class="col-4">
                            <label for="registeredMail">Registered Mail Id</label>
                          </div>
                          <div class="col-8">
                            <input type="email" class="input_color form-control" id="registeredMail" name="registeredMail" placeholder="Enter Registered Mail">
                          </div>
                        </div>
                        <div class="row mb-2 position-relative">
                          <div class="col-4">
                            <label for="registeredAddress">Registered Address</label>
                          </div>
                          <div class="col-8">
                            <select id="registeredAddress" name="registeredAddress" class="form-control input_color  selectpicker" data-live-search="true">
                              <option value="" selected disabled>Choose...</option>
                              <option value="1">Yes</option>
                              <option value="2">No</option>
                            </select>
                          </div>
                        </div>

                        <div class="custom-add d-none">
                          <div>
                            <div class="row mb-2 position-relative">
                              <div class="col-md-4">
                                <label for="date_of_creation">Effective Date</label>
                              </div>
                              <div class="col-md-8">
                                <input type="date" class="form-control input_color" id="date_of_creation11" name="date_of_creation">

                              </div>
                            </div>
                            <div class="row mb-2 position-relative">
                              <div class="col-4">
                                <label for="state">Heading of Address</label>
                              </div>
                              <div class="col-8">
                                <input type="text" class="input_color form-control" id="heading_of_address11" name="heading_of_address" placeholder="Enter Heading of Address">
                              </div>
                            </div>

                            <div class="row mb-2 position-relative">

                              <div class="col-md-4">
                                <label for="address1">Address Line-1</label>
                              </div>
                              <div class="col-md-8">
                                <input type="text" id="address111" class="form-control input_color" placeholder="Enter Address-1">
                              </div>
                            </div>

                            <div class="row mb-2 position-relative">
                              <div class="col-md-4">
                                <label for="address2">Address Line-2</label>
                              </div>
                              <div class="col-md-8">
                                <input type="text" id="address211" class="form-control input_color" placeholder="Enter Address-2">
                              </div>
                            </div>


                            <div class="row mb-2">
                              <div class="col-md-4">
                                <label for="pin_code">Pin Code</label>
                              </div>
                              <div class="col-md-8">
                                <input type="text" id="pin_code11" name="pin_code" class="form-control input_color"
                                  placeholder="Enter Pin Code" maxlength="6"
                                  pattern="\d{6}" inputmode="numeric"
                                  oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);" required>
                              </div>
                            </div>

                            <div class="row mb-2">
                              <div class="col-md-4">
                                <label>Country</label>
                              </div>
                              <div class="col-md-8">
                                <input type="text" id="country11" name="country" class="form-control input_color" readonly>
                              </div>
                            </div>

                            <div class="row mb-2">
                              <div class="col-md-4">
                                <label>State</label>
                              </div>
                              <div class="col-md-8">
                                <input type="text" id="state11" name="state" class="form-control input_color" readonly>
                              </div>
                            </div>

                            <div class="row mb-2">
                              <div class="col-md-4">
                                <label>District</label>
                              </div>
                              <div class="col-md-8">
                                <input type="text" id="district11" name="district" class="form-control input_color" readonly>
                              </div>
                            </div>

                            <div class="row mb-2">
                              <div class="col-md-4">
                                <label>City</label>
                              </div>
                              <div class="col-md-8">
                                <input type="text" class="form-control input_color" name="city" id="city11">
                              </div>
                            </div>



                            <!--  <div class="row mb-2 position-relative">
                        <div class="col-md-4">
                          <label for="registered">Registered Office</label>
                        </div>
                        <div class="col-md-8">
                          <input type="checkbox" id="registered" value="1" name="registered">&nbsp; Yes

                        </div>
                      </div> -->



                          </div>
                        </div>

                        <div class="row mb-2 position-relative">
                          <div class="col-4">
                            <label for="gstAddressOfPremises">Address of Premises </label>
                          </div>
                          <div class="col-8">
                            <input type="text" class="input_color form-control" name="gstAddressOfPremises" id="gstAddressOfPremises" placeholder="Enter Address of Premises">
                          </div>
                        </div>
                        <div class="row mb-2 position-relative">
                          <div class="col-4">
                            <label for="gstTypes">Authorised Person</label>
                          </div>
                          <div class="col-8">
                            <input type="text" class="input_color form-control" id="gstAuthPerson" name="gstAuthPerson" placeholder="Enter Authorised Person">
                          </div>
                        </div>
                        <div class="row mb-2 position-relative">
                          <div class="col-4">
                            <label for="gstTypes">Authorised Mobile No</label>
                          </div>

                          <div class="col-md-8">
                            <div class="input-group">
                              <select name="gstCountryCode" id="gstCountryCode" class="form-select input_color" style="max-width: 120px;">
                                <?php foreach ($countries as $country): ?>
                                  <option value="<?= $country['phonecode'] ?>" <?= ($country['phonecode'] == '91' && $country['iso'] == 'IN') ? 'selected' : '' ?>>
                                    <?= $country['phonecode'] ?> (<?= $country['iso'] ?>)
                                  </option>
                                <?php endforeach; ?>
                              </select>
                              <input type="number" name="gstAuthMobile" class="form-control input_color " placeholder="Enter Authorised Mobile No" id="gstAuthMobile" minlength="10" maxlength="10">
                            </div>
                            <div class="invalid-feedback"></div>
                            <p id="mobile-error" style="color: red; margin-top: 5px; margin-bottom: 0;">
                            </p>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <div class="btn-group">
                        <button type="button" onclick="saveGstDetails()" class="btn btn-success">Add GST</button>
                        <button type="button" class="btn btn-ghost-danger" data-bs-dismiss="modal">Cancel</button>

                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </form>
          </div>


          <div class="modal fade mt-5 mb-5" id="editGstModal" tabindex="-1" aria-labelledby="secondModalLabel" aria-hidden="true" data-bs-backdrop="static">
            <!-- <div class="modal fade" id="secondModal" tabindex="-1" aria-labelledby="secondModalLabel" aria-hidden="true" data-bs-backdrop="static">   -->
            <form>
              <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                  <div class="modal-header p-3 bg-light">
                    <h5 class="modal-title" id="composemodalTitle">Update GST</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <div>
                      <div class="row mb-2 position-relative">
                        <div class="col-4">
                          <label for="gstState">State</label>
                        </div>
                        <div class="col-8">
                          <input type="hidden" name="gst_id" id="gst_id">
                          <select id="gstState11" name="gstState11" class="form-control input_color">
                            <option value="" selected disabled>Choose...</option>
                            <option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
                            <option value="Andhra Pradesh">Andhra Pradesh</option>
                            <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                            <option value="Assam">Assam</option>
                            <option value="Bihar">Bihar</option>
                            <option value="Chandigarh">Chandigarh</option>
                            <option value="Chhattisgarh">Chhattisgarh</option>
                            <option value="Dadra and Nagar Haveli and Daman and Diu">Dadra and Nagar Haveli and Daman and Diu</option>
                            <option value="Delhi">Delhi</option>
                            <option value="Goa">Goa</option>
                            <option value="Gujarat">Gujarat</option>
                            <option value="Haryana">Haryana</option>
                            <option value="Himachal Pradesh">Himachal Pradesh</option>
                            <option value="Jammu and Kashmir">Jammu and Kashmir</option>
                            <option value="Jharkhand">Jharkhand</option>
                            <option value="Karnataka">Karnataka</option>
                            <option value="Kerala">Kerala</option>
                            <option value="Ladakh">Ladakh</option>
                            <option value="Lakshadweep">Lakshadweep</option>
                            <option value="Madhya Pradesh">Madhya Pradesh</option>
                            <option value="Maharashtra">Maharashtra</option>
                            <option value="Manipur">Manipur</option>
                            <option value="Meghalaya">Meghalaya</option>
                            <option value="Mizoram">Mizoram</option>
                            <option value="Nagaland">Nagaland</option>
                            <option value="Odisha">Odisha</option>
                            <option value="Puducherry">Puducherry</option>
                            <option value="Punjab">Punjab</option>
                            <option value="Rajasthan">Rajasthan</option>
                            <option value="Sikkim">Sikkim</option>
                            <option value="Tamil Nadu">Tamil Nadu</option>
                            <option value="Telangana">Telangana</option>
                            <option value="Tripura">Tripura</option>
                            <option value="Uttar Pradesh">Uttar Pradesh</option>
                            <option value="Uttarakhand">Uttarakhand</option>
                            <option value="West Bengal">West Bengal</option>
                          </select>

                        </div>
                      </div>

                      <div class="row mb-2 position-relative">
                        <div class="col-4">
                          <label for="gstNo">GSTIN</label>
                        </div>
                        <div class="col-8">
                          <div class="input-group">
                            <input type="text" class="form-control input_color" placeholder="11AAAAA9999A1Z1" id="gstin11" name="gstin11" maxlength="15" oninput="validateAllFormats()">
                          </div>
                          <div class="error-message" style="color: red;"></div>
                          <p id="gstin-error" class="text-danger"></p>
                        </div>
                      </div>

                      <div class="row mb-2 position-relative">
                        <div class="col-4">
                          <label for="gstTypes">Typof GSTIN </label>
                        </div>
                        <div class="col-8">
                          <select id="gstTypes11" name="gstTypes11" class="form-control input_color">
                            <option disabled value="">Choose...</option>
                            <option value="regular">Regular</option>
                            <option value="composition">Composition</option>
                          </select>
                        </div>
                      </div>
                      <div class="row mb-2 position-relative">
                        <div class="col-4">
                          <label for="registeredMobileNo">Registered Mobile No</label>
                        </div>

                        <div class="col-md-8">
                          <div class="input-group">
                            <select name="gstCountryCode" id="gstCountryCode" class="form-select input_color" style="max-width: 120px;">
                              <?php foreach ($countries as $country): ?>
                                <option value="<?= $country['phonecode'] ?>" <?= ($country['phonecode'] == '91' && $country['iso'] == 'IN') ? 'selected' : '' ?>>
                                  <?= $country['phonecode'] ?> (<?= $country['iso'] ?>)
                                </option>
                              <?php endforeach; ?>
                            </select>
                            <input type="number" name="registeredMobileNo" class="form-control input_color " placeholder="Enter Registered Mobile No" id="registeredMobileNo11" minlength="10" maxlength="10">
                          </div>
                          <div class="invalid-feedback"></div>
                          <p id="mobile-error" style="color: red; margin-top: 5px; margin-bottom: 0;">
                          </p>
                        </div>
                      </div>

                      <div class="row mb-2 position-relative">
                        <div class="col-4">
                          <label for="registeredMail">Registered Mail Id</label>
                        </div>
                        <div class="col-8">
                          <input type="email" class="input_color form-control" id="registeredMail11" name="registeredMail" placeholder="Enter Registered Mail">
                        </div>
                      </div>
                      <div class="row mb-2 position-relative">
                        <div class="col-4">
                          <label for="registeredAddress">Registered Address</label>
                        </div>
                        <div class="col-8">
                          <select id="registeredAddress11" name="registeredAddress11" class="form-control input_color">
                            <option value="">Choose...</option>
                            <option value="1">Yes</option>
                            <option value="2">No</option>
                          </select>
                        </div>
                      </div>

                      <div class="custom-add d-none">
                        <div>
                          <div class="row mb-2 position-relative">
                            <div class="col-md-4">
                              <label for="date_of_creation">Effective Date</label>
                            </div>
                            <div class="col-md-8">
                              <input type="date" class="form-control input_color" id="date_of_creation111" name="date_of_creation">

                            </div>
                          </div>
                          <div class="row mb-2 position-relative">
                            <div class="col-4">
                              <label for="state">Heading of Address</label>
                            </div>
                            <div class="col-8">
                              <input type="text" class="input_color form-control" id="heading_of_address111" name="heading_of_address" placeholder="Enter Heading of Address">
                            </div>
                          </div>

                          <div class="row mb-2 position-relative">

                            <div class="col-md-4">
                              <label for="address1">Address Line-1</label>
                            </div>
                            <div class="col-md-8">
                              <input type="text" id="address1111" class="form-control input_color" placeholder="Enter Address-1">
                            </div>
                          </div>

                          <div class="row mb-2 position-relative">
                            <div class="col-md-4">
                              <label for="address2">Address Line-2</label>
                            </div>
                            <div class="col-md-8">
                              <input type="text" id="address2111" class="form-control input_color" placeholder="Enter Address-2">
                            </div>
                          </div>


                          <div class="row mb-2">
                            <div class="col-md-4">
                              <label for="pin_code">Pin Code</label>
                            </div>
                            <div class="col-md-8">
                              <input type="text" id="pin_code111" name="pin_code" class="form-control input_color"
                                placeholder="Enter Pin Code" maxlength="6"
                                pattern="\d{6}" inputmode="numeric"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);" required>
                            </div>
                          </div>

                          <div class="row mb-2">
                            <div class="col-md-4">
                              <label>Country</label>
                            </div>
                            <div class="col-md-8">
                              <input type="text" id="country111" name="country" class="form-control input_color" readonly>
                            </div>
                          </div>

                          <div class="row mb-2">
                            <div class="col-md-4">
                              <label>State</label>
                            </div>
                            <div class="col-md-8">
                              <input type="text" id="state111" name="state" class="form-control input_color" readonly>
                            </div>
                          </div>

                          <div class="row mb-2">
                            <div class="col-md-4">
                              <label>District</label>
                            </div>
                            <div class="col-md-8">
                              <input type="text" id="district111" name="district" class="form-control input_color" readonly>
                            </div>
                          </div>

                          <div class="row mb-2">
                            <div class="col-md-4">
                              <label>City</label>
                            </div>
                            <div class="col-md-8">
                              <input type="text" class="form-control input_color" name="city" id="city111">
                            </div>
                          </div>



                          <!--  <div class="row mb-2 position-relative">
                        <div class="col-md-4">
                          <label for="registered">Registered Office</label>
                        </div>
                        <div class="col-md-8">
                          <input type="checkbox" id="registered" value="1" name="registered">&nbsp; Yes

                        </div>
                      </div> -->



                        </div>
                      </div>
                      <div class="row mb-2 position-relative">
                        <div class="col-4">
                          <label for="gstAddressOfPremises">Address of Premises </label>
                        </div>
                        <div class="col-8">
                          <input type="text" class="input_color form-control" name="gstAddressOfPremises11" id="gstAddressOfPremises11" placeholder="Enter Address of Premises">
                        </div>
                      </div>
                      <div class="row mb-2 position-relative">
                        <div class="col-4">
                          <label for="gstTypes">Authorised Person</label>
                        </div>
                        <div class="col-8">
                          <input type="text" class="input_color form-control" id="gstAuthPerson11" name="gstAuthPerson11" placeholder="Enter Authorised Person">
                        </div>
                      </div>
                      <div class="row mb-2 position-relative">
                        <div class="col-4">
                          <label for="gstTypes">Authorised Mobile No</label>
                        </div>

                        <div class="col-md-8">
                          <div class="input-group">
                            <select name="gstCountryCode11" id="gstCountryCode11" class="form-select input_color" style="max-width: 120px;">
                              <?php foreach ($countries as $country): ?>
                                <option value="<?= $country['phonecode'] ?>" <?= ($country['phonecode'] == '91' && $country['iso'] == 'IN') ? 'selected' : '' ?>>
                                  <?= $country['phonecode'] ?> (<?= $country['iso'] ?>)
                                </option>
                              <?php endforeach; ?>
                            </select>
                            <input type="number" name="gstAuthMobile11" class="form-control input_color " placeholder="Enter Authorised Mobile No" id="gstAuthMobile11" minlength="10" maxlength="10">
                          </div>
                          <div class="invalid-feedback"></div>
                          <p id="mobile-error" style="color: red; margin-top: 5px; margin-bottom: 0;">
                          </p>
                        </div>
                      </div>

                      <div class="row mb-2 position-relative">
                        <div class="col-4">
                          <label for="gstDoc">Copy of doc. </label>
                        </div>
                        <div class="col-8">
                          <button type="button" class="btn btn-primary custom_btn_height" id="open3"> <img width="20px" src="assets/images/up.png" alt=""></button>




                          <!-- Second Modal -->
                          <div class="modal fade mt-5 mb-5" id="Modal3" tabindex="-1" aria-labelledby="secondModalLabel" aria-hidden="true" data-bs-backdrop="static">
                            <div class="modal-dialog modal-lg"> <!-- Change to modal-xl for extra large -->
                              <div class="modal-content">

                                <div class="modal-header">
                                  <h5 class="modal-title" id="uploadModalLabel"><span id="docUploadName"></span> Upload Doc For <?= session()->get('selected_company_name'); ?></h5>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="modal-body">
                                  <div id="showModal">

                                  </div>
                                  <div id="uploadFile">

                                    <!-- Full Upload Area -->
                                    <div id="full-upload-section" class="row">
                                      <!-- File List Section -->
                                      <div class="col-md-6 p-2">
                                        <p id="uploadedFile" class="text-muted">Already Uploaded File</p><br>
                                        <br>

                                        <div class="table-responsive table-card  try" id="fileListUpload1">
                                        </div>
                                        <div id="showOldButton1" class="d-flex mt-4 mb-2 float-end gap-2 d-none">
                                          <button type="button" id="delete-selected-btn11" class="btn btn-danger" title="Delete">Delete Selected</button>
                                          <button type="button" class="btn btn-success" onclick="downloadSelectedFiles()">Download Selected</button>
                                        </div><br><br>

                                        <p class="text-muted mt-4">Upload New File</p><br>

                                        <div class="table-responsive table-card  try" id="fileList1">

                                        </div>
                                        <div id="showNewButtonss" class="d-flex float-end mt-3 gap-2 d-none">
                                          <button type="button" id="delete-selected-btn22" class="btn btn-danger d-none" title="Delete">Delete Selected</button>
                                          <button type="button" class="btn btn-success d-none" onclick="downloadSelectedNewFiles()">Download Selected </button>

                                        </div>

                                      </div>
                                      <br>
                                      <div class="col-md-1 d-flex justify-content-center">
                                        <div style="width:1px; background-color:#dee2e6; height:100%;"></div>
                                      </div>
                                      <!-- Upload Box Section -->
                                      <div class="col-md-5 d-flex align-items-center">
                                        <div class="upload-section w-100 row">
                                          <div class="col-md-12">
                                            <i class="bi bi-cloud-arrow-up" style="font-size: 40px; color: #0d6efd;"></i>
                                          </div><br>
                                          <div class="col-md-12">
                                            <p class="mt-3 mb-2">Drag-drop / Paste Image from web (Ctrl+V)<br>or Upload File / Files from your computer</p>
                                            <input type="file" id="fileUpload" multiple class="form-control d-none" />
                                          </div><br>
                                          <div class="col-md-12">
                                            <button type="button" id="fileSecond1" class="btn btn-primary upload-button" onclick="document.getElementById('fileUpload').click()">Attach Now</button>
                                          </div>

                                          <div id="uploadLoader1" class="mt-3" style="display: none;">
                                            <div class="spinner-border text-primary" role="status"></div>
                                          </div>
                                        </div>
                                      </div>

                                    </div>

                                  </div>
                                </div>

                                <div class="modal-footer">
                                  <button type="button" id="attachFile" class="btn btn-success" onclick="uploadDoc()">Save</button>
                                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                </div>

                              </div>
                            </div>
                          </div>

                          <script>
                            document.getElementById('open3').addEventListener('click', function() {
                              handleUploadButtonClick('gst');

                              const secondModal = new bootstrap.Modal(document.getElementById('Modal3'), {
                                backdrop: 'static',
                                keyboard: false
                              });
                              secondModal.show();

                            });
                            $(document).ready(function() {
                              $("#delete-selected-btn22").on("click", deleteSelectedFiles);
                            });
                            $(document).ready(function() {
                              $("#delete-selected-btn11").on("click", deleteSelectedFiles1);
                            });
                          </script>

                        </div>
                      </div>


                    </div>
                  </div>
                  <div class="modal-footer">
                    <div class="btn-group">
                      <button type="button" id="gstDetailsUpdate" onclick="updateGstDetails()" class="btn btn-success">Update</button>
                      <button type="button" class="btn btn-ghost-danger" data-bs-dismiss="modal">Cancel</button>

                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>



          



          <div class="modal fade mt-5 mb-5" id="composemodal" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
              <form action="" class="address_popup_extra_class">
                <div class="modal-content">
                  <div class="modal-header p-3 bg-light">
                    <h5 class="modal-title" id="composemodalTitle">New Address</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <div>
                      <div class="row mb-2 position-relative">
                        <div class="col-md-3">
                          <label for="date_of_creation">Effective Date</label>
                        </div>
                        <div class="col-md-9">
                          <input type="date" class="form-control input_color" id="date_of_creation" name="date_of_creation">

                        </div>
                      </div>
                      <div class="row mb-2 position-relative">
                        <div class="col-3">
                          <label for="state">Heading of Address</label>
                        </div>
                        <div class="col-9">
                          <input type="text" class="input_color form-control" id="heading_of_address" name="heading_of_address" placeholder="Enter Heading of Address">
                        </div>
                      </div>

                      <div class="row mb-2 position-relative">

                        <div class="col-md-3">
                          <label for="address1">Address Line-1</label>
                        </div>
                        <div class="col-md-9">
                          <input type="text" id="address1" class="form-control input_color" placeholder="Enter Address-1">
                        </div>
                      </div>

                      <div class="row mb-2 position-relative">
                        <div class="col-md-3">
                          <label for="address2">Address Line-2</label>
                        </div>
                        <div class="col-md-9">
                          <input type="text" id="address2" class="form-control input_color" placeholder="Enter Address-2">
                        </div>
                      </div>


                      <div class="row mb-2">
                        <div class="col-md-3">
                          <label for="pin_code">Pin Code</label>
                        </div>
                        <div class="col-md-9">
                          <input type="text" id="pin_code" name="pin_code" class="form-control input_color"
                            placeholder="Enter Pin Code" maxlength="6"
                            pattern="\d{6}" inputmode="numeric"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);"
                            onblur="getDetailsByPin(this.value)" required>
                        </div>
                      </div>

                      <div class="row mb-2">
                        <div class="col-md-3">
                          <label>Country</label>
                        </div>
                        <div class="col-md-9">
                          <input type="text" id="country" name="country" class="form-control input_color" readonly>
                        </div>
                      </div>

                      <div class="row mb-2">
                        <div class="col-md-3">
                          <label>State</label>
                        </div>
                        <div class="col-md-9">
                          <select id="state" name="state" class="form-control input_color" onchange="getDistrictsByState(this.value)">
                            <option value="">Select State</option>
                          </select>
                        </div>
                      </div>

                      <div class="row mb-2">
                        <div class="col-md-3">
                          <label>District</label>
                        </div>
                        <div class="col-md-9">
                          <select id="district" name="district" class="form-control input_color" onchange="getCitiesByDistrict(this.value)">
                            <option value="">Select District</option>
                          </select>
                        </div>
                      </div>

                      <div class="row mb-2">
                        <div class="col-md-3">
                          <label>City</label>
                        </div>
                        <div class="col-md-9">
                          <input type="text" class="form-control input_color" name="city" id="city">
                        </div>
                      </div>

                      <div class="row mb-2 position-relative d-none">
                        <div class="col-md-3">
                          <label for="date_of_creation">Date of Creation</label>
                        </div>
                        <div class="col-md-9">
                          <input type="date" class="form-control input_color" id="date_of_creation" name="date_of_creation">

                        </div>
                      </div>



                      <div class="row mb-2 position-relative">
                        <div class="col-md-3">
                          <label for="registered">Registered Office</label>
                        </div>
                        <div class="col-md-9">
                          <input type="checkbox" id="registered" value="1" name="registered">&nbsp; Yes

                        </div>
                      </div>



                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" onclick="saveAddDetails()" class="btn btn-success">Add Address</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                  </div>
                </div>
              </form>
            </div>
          </div>

          <div class="modal fade mt-5 mb-5" id="editcomposemodal" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
            <form>
              <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                  <div class="modal-header p-3 bg-light">
                    <h5 class="modal-title" id="composemodalTitle">Edit Address</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <!-- Hidden input for the address ID -->
                    <input type="hidden" id="edit_id" name="clAddId">
                    <div class="row mb-2 position-relative">
                      <div class="col-md-3">
                        <label for="date_of_creation1">Effective Date</label>
                      </div>
                      <div class="col-md-9">
                        <input type="date" class="form-control input_color" id="date_of_creation1" name="date_of_creation1">

                      </div>
                    </div>
                    <div class="row mb-2 position-relative">
                      <div class="col-3">
                        <label for="state">Heading of Address</label>
                      </div>
                      <div class="col-9">
                        <input type="text" class="input_color form-control" id="heading_of_address1" name="heading_of_address1" placeholder="Enter Heading of Address">
                      </div>
                    </div>

                    <div class="row mb-2 position-relative">
                      <div class="col-md-3">
                        <label for="address1">Address Line-1</label>
                      </div>
                      <div class="col-md-9">
                        <input type="text" id="addr1" class="form-control input_color" placeholder="Enter Address-1" name="clAdd1">
                      </div>
                    </div>

                    <div class="row mb-2 position-relative">
                      <div class="col-md-3">
                        <label for="address2">Address Line-2</label>
                      </div>
                      <div class="col-md-9">
                        <input type="text" id="addr2" class="form-control input_color" placeholder="Enter Address-2" name="clAdd2">
                      </div>
                    </div>

                    <div class="row mb-2">
                      <div class="col-md-3">
                        <label for="pin_code">Pin Code</label>
                      </div>
                      <div class="col-md-9">
                        <input type="text" id="pin_codes" name="pin_codes" class="form-control input_color"
                          placeholder="Enter Pin Code" maxlength="6"
                          pattern="\d{6}" inputmode="numeric"
                          oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);"
                          onblur="getDetailsByPin(this.value)" required>
                      </div>
                    </div>

                    <div class="row mb-2">
                      <div class="col-md-3">
                        <label>Country</label>
                      </div>
                      <div class="col-md-9">
                        <input type="text" id="country1" name="country1" class="form-control input_color" readonly>
                      </div>
                    </div>

                    <div class="row mb-2">
                      <div class="col-md-3">
                        <label>State</label>
                      </div>
                      <div class="col-md-9">
                        <select id="states" name="states" class="form-control input_color" onchange="getDistrictsByState(this.value)">
                          <option value="">Select State</option>
                        </select>
                      </div>
                    </div>

                    <div class="row mb-2">
                      <div class="col-md-3">
                        <label>District</label>
                      </div>
                      <div class="col-md-9">
                        <select id="district1" name="district1" class="form-control input_color" onchange="getCitiesByDistrict(this.value)">
                          <option value="">Select District</option>
                        </select>
                      </div>
                    </div>

                    <div class="row mb-2">
                      <div class="col-md-3">
                        <label>City</label>
                      </div>
                      <div class="col-md-9">
                        <input type="text" class="form-control input_color" name="city1" id="city1">
                      </div>
                    </div>


                    <div class="row mb-2 position-relative">
                      <div class="col-md-3">
                        <label for="pin_code">Registered Office</label>
                      </div>
                      <div class="col-md-9">
                        <input type="checkbox" id="registered1" name="registered1" value="1">&nbsp; Yes

                      </div>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" id="editAddress" class="btn btn-success" onclick="updateAddDetails()">Update</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                  </div>
                </div>
              </div>
            </form>
          </div>




          

          <div class="modal fade mt-5 mb-5" id="bankModal" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
              <div class="modal-content">
                <div class="modal-header p-3 bg-light">
                  <h5 class="modal-title" id="composemodalTitle">New Bank Details</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <form id="bankDetailsForm" novalidate>
                    <div>
                      <div class="row mb-2 position-relative">
                        <div class="col-md-4">
                          <label for="bank1">Bank Account Holder Name</label>
                        </div>
                        <div class="col-md-8">
                          <input type="text" id="bank_h_name" name="bank_h_name" class="form-control input_color" placeholder="Enter Bank Account Holder Name">
                        </div>
                      </div>

                      <div class="row mb-2 position-relative">
                        <div class="col-md-4">
                          <label for="bank2">Bank Account No</label>
                        </div>
                        <div class="col-md-8">
                          <input type="text" id="bank_account_no" name="bank_account_no" class="form-control input_color" placeholder="Enter Bank Account No" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 20);">
                        </div>
                      </div>

                      <div class="row mb-2 position-relative">
                        <div class="col-md-4">
                          <label for="bank3">Bank IFSC Code</label>
                        </div>
                        <div class="col-md-8">
                          <input type="text" id="bank_ifsc_code" name="bank_ifsc_code" class="form-control input_color" placeholder="Enter Bank IFSC Code" maxlength="11">
                        </div>
                      </div>

                      <div class="row mb-2 position-relative">
                        <div class="col-md-4">
                          <label for="bank4">Bank Name</label>
                        </div>
                        <div class="col-md-8">
                          <input type="text" id="bank_name" name="bank_name" class="form-control input_color" placeholder="Enter Bank Name">
                        </div>
                      </div>

                      <div class="row mb-2 position-relative">
                        <div class="col-md-4">
                          <label for="bank5">Bank Address</label>
                        </div>
                        <div class="col-md-8">
                          <input type="text" id="bank_address" name="bank_address" class="form-control input_color" placeholder="Enter Bank Address">
                        </div>
                      </div>
                      <div class="row mb-2 position-relative">
                        <div class="col-4">
                          <label for="">Type of A/c</label>
                        </div>
                        <div class="col-8">
                          <select id="type_of_ac1" name="type_of_ac1" class="form-control  selectpicker" data-live-search="true">
                            <option selected disabled>Choose...</option>
                            <option>Current</option>
                            <option>Saving</option>
                            <option>Over Draft/CC</option>
                          </select>
                        </div>
                      </div>

                      <div class="row mb-2 position-relative">
                        <div class="col-4">
                          <label for="opening_date">Date Opening</label>
                        </div>
                        <div class="col-8">
                          <input type="date" class="input_color form-control" id="opening_date1" name="opening_date1">
                        </div>
                      </div>

                      <div class="row mb-2 position-relative">
                        <div class="col-4">
                          <label for="chosing_date">Date Closing</label>
                        </div>
                        <div class="col-8">
                          <input type="date" class="input_color form-control" id="chosing_date1" name="chosing_date1">
                        </div>
                      </div>
                    </div>

                </div>
                <div class="modal-footer">
                  <button type="button" onclick="saveBankDetails()" class="btn btn-success">Add Bank Details</button>
                  <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                </div>
                </form>
              </div>
            </div>
          </div>

          


          <div class="modal fade mt-5 mb-5" id="editbankModal" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
            <form>
              <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                  <div class="modal-header p-3 bg-light">
                    <h5 class="modal-title" id="composemodalTitle">Update Bank Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <div class="row mb-2 position-relative">
                      <!-- Hidden field to hold the bank ID -->
                      <input type="hidden" id="bankId" name="bankId11">
                      <div class="col-md-4">
                        <label for="bank1">Bank Account Holder Name</label>
                      </div>
                      <div class="col-md-8">
                        <input type="text" id="bank_h_name1" name="bank_h_name1" class="form-control input_color" placeholder="Enter Bank Account Holder Name">
                      </div>
                    </div>

                    <div class="row mb-2 position-relative">
                      <div class="col-md-4">
                        <label for="bank2">Bank Account No</label>
                      </div>
                      <div class="col-md-8">
                        <input type="text" id="bank_account_no1" name="bank_account_no1" class="form-control input_color" placeholder="Enter Bank Account No"
                          oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 20);">
                      </div>
                    </div>

                    <div class="row mb-2 position-relative">
                      <div class="col-md-4">
                        <label for="bank3">Bank IFSC Code</label>
                      </div>
                      <div class="col-md-8">
                        <input type="text" id="bank_ifsc_code1" name="bank_ifsc_code1" class="form-control input_color" placeholder="Enter Bank IFSC Code" maxlength="11">
                      </div>
                    </div>

                    <div class="row mb-2 position-relative">
                      <div class="col-md-4">
                        <label for="bank4">Bank Name</label>
                      </div>
                      <div class="col-md-8">
                        <input type="text" id="bank_name1" name="bank_name1" class="form-control input_color" placeholder="Enter Bank Name">
                      </div>
                    </div>

                    <div class="row mb-2 position-relative">
                      <div class="col-md-4">
                        <label for="bank5">Bank Address</label>
                      </div>
                      <div class="col-md-8">
                        <input type="text" id="bank_address1" name="bank_address1" class="form-control input_color" placeholder="Enter Bank Address">
                      </div>


                    </div>
                    <div class="row mb-2 position-relative">
                      <div class="col-4">
                        <label for="">Type of A/c</label>
                      </div>
                      <div class="col-8">
                        <select id="type_of_ac" class="form-control input_color">
                          <option selected disabled>Choose...</option>
                          <option value="Current">Current</option>
                          <option value="Saving">Saving</option>
                          <option value="Over Draft/CC">Over Draft/CC</option>
                        </select>
                      </div>
                    </div>

                    <div class="row mb-2 position-relative">
                      <div class="col-4">
                        <label for="opening_date">Date Opening</label>
                      </div>
                      <div class="col-8">
                        <input type="date" class="input_color form-control" name="opening_date" id="opening_date">
                      </div>
                    </div>

                    <div class="row mb-2 position-relative">
                      <div class="col-4">
                        <label for="chosing_date">Date Closing</label>
                      </div>
                      <div class="col-8">
                        <input type="date" class="input_color form-control" name="chosing_date" id="chosing_date">
                      </div>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" id="bankAddress1" class="btn btn-success" onclick="updateBankDetails()">Update</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
<script>
  $(document).ready(function() {
    $('.seqment-select').select2({
      placeholder: "Choose Segment(s)",
      allowClear: true
    });
  });
</script>
<script>
  $(document).ready(function() {
    $('#registeredAddress').on('change', function() {
      let value = $(this).val();

      if (value === '1') {
        $.ajax({
          url: '<?= base_url("checkRegisteredAddress") ?>',
          type: 'POST',
          dataType: 'json',
          data: {
            client_id: $('#clientId').val()
          },
          success: function(response) {
            if (response.status === 'success') {
              $('.custom-add').removeClass('d-none').addClass('d-block');

              let data = response.data;
              $('#date_of_creation11').val(data.date_of_creation);
              $('#heading_of_address11').val(data.heading_of_address);
              $('#address111').val(data.address1);
              $('#address211').val(data.address2);
              $('#pin_code11').val(data.pin_code);
              $('#country11').val(data.country);
              $('#city11').val(data.city);
              $('#state11').val(data.state_id);
              $('#district11').val(data.district_id);

            } else {
              $('.custom-add').removeClass('d-block').addClass('d-none');
              Swal.fire({
                icon: 'warning',
                title: 'Registered Address Not Found',
                confirmButtonText: 'OK'
              });
            }
          },
          error: function() {
            Swal.fire({
              icon: 'error',
              title: 'Something went wrong!',
              confirmButtonText: 'OK'
            });
          }
        });
      } else {
        $('.custom-add').removeClass('d-block').addClass('d-none');
      }
    });
  });


  $(document).ready(function() {
    $('#registeredAddress11').on('change', function() {
      let value = $(this).val();

      if (value === '1') {
        $.ajax({
          url: '<?= base_url("checkRegisteredAddress") ?>',
          type: 'POST',
          dataType: 'json',
          data: {
            client_id: $('#clientId').val()
          },
          success: function(response) {
            if (response.status === 'success') {
              $('.custom-add').removeClass('d-none').addClass('d-block');

              let data = response.data;
              $('#date_of_creation111').val(data.date_of_creation);
              $('#heading_of_address111').val(data.heading_of_address);
              $('#address1111').val(data.address1);
              $('#address2111').val(data.address2);
              $('#pin_code111').val(data.pin_code);
              $('#country111').val(data.country);
              $('#city111').val(data.city);
              $('#state111').val(data.state_id);
              $('#district111').val(data.district_id);

            } else {
              $('.custom-add').removeClass('d-block').addClass('d-none');
              Swal.fire({
                icon: 'warning',
                title: 'Registered Address Not Found',
                confirmButtonText: 'OK'
              });
            }
          },
          error: function() {
            Swal.fire({
              icon: 'error',
              title: 'Something went wrong!',
              confirmButtonText: 'OK'
            });
          }
        });
      } else {
        $('.custom-add').removeClass('d-block').addClass('d-none');
      }
    });
  });



 

  function fetchCompanyDetailsByCIN() {
    const cin = document.getElementById("cin").value.trim();
    const prefillBtn = document.getElementById("prefill_id");

    if (!cin) {
      Swal.fire({
        icon: 'warning',
        title: 'CIN Missing',
        text: 'Please enter CIN first.',
      });
      return;
    }

    
    prefillBtn.disabled = true;
    prefillBtn.innerHTML = 'Fetching...';

    $.ajax({
      url: "/save-company-by-cin",
      type: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      data: JSON.stringify({
        cin: cin
      }),
      success: function(response) {
        console.log('Fetch Data:', response);
        const company = response.data?.company_info;

        if (company) {
          document.getElementById('name').value = company.ekm_comp_name || '';
          document.getElementById('email').value = company.ekm_email || '';
          document.getElementById('clientRoc').value = company.ekm_roc_code || '';
          document.getElementById('api_address').value = company.ekm_reg_add || '';
          document.getElementById('dateOfIncorporation').value = company.ekm_date_of_inc || '';
          document.getElementById('paid_capital').value = company.ekm_paid_cap || '';
          document.getElementById('auth_capital').value = company.ekm_auth_cap || '';

          const classOfcomp = company.ekm_comp_class;
          const compCategory = company.ekm_comp_cat;
          const compSubCategory = company.ekm_comp_sub_cat;

          fetchCompCategoryApi(classOfcomp, compCategory, compSubCategory);
        }

        Swal.fire({
          icon: 'success',
          title: response.status,
          text: response.message,
        });
      },
      error: function(xhr) {
        console.error("Insert failed", xhr);
        Swal.fire({
          icon: 'error',
          title: 'Failed',
          text: 'Unable to fetch or save data.',
        });
      },
      complete: function() {
        
        prefillBtn.disabled = false;
        prefillBtn.innerHTML = 'Prefill';
      }
    });
  }




  function fetchCompCategoryApi(classOfcomp, compCategory, compSubCategory) {
    $.ajax({
      url: "/compCategoryApi",
      type: "POST",
      contentType: "application/json",
      data: JSON.stringify({
        classOfcomp: classOfcomp,
        compCategory: compCategory,
        compSubCategory: compSubCategory
      }),
      success: function(response) {
        console.log('Fetch Data:', response);

        if (response.status === 'existing' && response.data) {
          const updatedClassOfCompanyId = response.data.class?.coc_id;
          const updatedCateOfCompanyId = response.data.category?.cc_id;
          const updatedSubCateOfCompanyId = response.data.sub_cat?.scc_id;

          selectedClassOfCompany(updatedClassOfCompanyId);

          selectedCategory(updatedCateOfCompanyId);

          selectedSubCategory(updatedSubCateOfCompanyId);


        }


      },
      error: function(xhr, status, error) {
        console.error("Insert failed:", xhr.responseText || error);

        Swal.fire({
          icon: 'error',
          title: 'Request Failed',
          text: 'Unable to fetch or save data. Please try again.',
        });
      }
    });
  }



  /*  $(document).ready(function() {
      const clientId = $('#clientId').val().trim();

      if (clientId !== '') {
        $('#prefill_id').addClass('disabled').prop('disabled', true);
      } else {
        $('#prefill_id').removeClass('disabled').prop('disabled', false);
      }
    });*/





  $(document).on('click', '.client-tab-link.disabled-tab', function(e) {
    e.preventDefault();

    const clientId = $('#clientId').val();
    const clickedTab = this;

    if (!clientId) {
      Swal.fire({
        icon: 'warning',
        title: 'Client Not Saved',
        text: 'Please save the client first before accessing these tabs.',
        confirmButtonText: 'OK'
      });
      return;
    }
    enableClientTabs(clientId);
    setTimeout(() => {
      $(clickedTab).trigger('click');
    }, 10);
  });





  function enableClientTabs(clientId) {
    document.querySelectorAll('.client-tab-link.disabled-tab').forEach(link => {
      const tabId = link.getAttribute('data-tab-id');
      if (tabId) {
        link.setAttribute('href', '#' + tabId);
        link.setAttribute('data-bs-toggle', 'tab');
        link.classList.remove('disabled-tab');
      }
    });
  }


  document.querySelectorAll('.client-tab-link').forEach(tab => {
    tab.addEventListener('shown.bs.tab', function(e) {
      const activeTabId = e.target.getAttribute('data-tab-id');
      const hideEditButton = document.getElementById('hideEditButton');

      if (activeTabId === 'party_Grouping' || activeTabId === 'Address' || activeTabId === 'gst') {
        hideEditButton.classList.add('d-none');
      } else {
        hideEditButton.classList.remove('d-none');
      }
    });
  });


  $('#gstmodal').on('hidden.bs.modal', function() {
    const $modal = $(this);


    $modal.find('input[type="text"], input[type="number"], input[type="email"], input[type="tel"]').val('');


    $modal.find('select').prop('selectedIndex', 0).trigger('change');


    $modal.find('.selectpicker').selectpicker('refresh');


    $modal.find('#gstin-error').text('');
  });




  const baseUrl = "<?= base_url() ?>";

  function editClient(clientId, companyName) {
    const formData = {
      clientId: clientId,
      companyName: companyName
    };

    $.ajax({
      url: baseUrl + "/saveClientSelectionSession",
      type: "POST",
      data: formData,
      dataType: "json",
      success: function(response) {
        if (response.success && response.data && response.data.clientDetails) {
          const client = response.data.clientDetails;

          const companyTypeId = client.cm_comp_type_id;
          switch (companyTypeId) {
            case "1":
            case "2":
              window.location.href = `${baseUrl}clientMaster`;
              break;
            case "3":
              window.location.href = `${baseUrl}clientMasterLLP`;
              break;
            case "4":
              window.location.href = `${baseUrl}clientMastersPartnership`;
              break;
            case "5":
              window.location.href = `${baseUrl}clientMastersProperitorship`;
              break;
            case "6":
              window.location.href = `${baseUrl}clientMastersTrust`;
              break;
            default:
              window.location.href = `${baseUrl}clientTypeMaster`;
          }

          document.getElementById('clientId').value = client.cm_id || '';
          document.getElementById('name').value = client.cm_name || '';
          document.getElementById('nick_name').value = client.cm_nick_name || '';
          document.getElementById('pan').value = client.cm_pan || '';
          document.getElementById('tan').value = client.cm_tan || '';
          document.getElementById('cin').value = client.cm_cin || '';
          document.getElementById('mobile').value = client.cm_mobile_no || '';
          document.getElementById('email').value = client.cm_email || '';
          document.getElementById('creditPeriods').value = client.cm_credit_period || '';
          document.getElementById('contactName').value = client.cm_contact_name || '';
          document.getElementById('contactNo').value = client.cm_contact_no || '';
          document.getElementById('contactEmail').value = client.cm_email_ids || '';
          document.getElementById('designation').value = client.cm_designation || '';
          document.getElementById('cate_1').value = client.cm_cate_1 || '';
          document.getElementById('cate_2').value = client.cm_cate_2 || '';
          document.getElementById('cate_3').value = client.cm_cate_3 || '';
          document.getElementById('clientRoc').value = client.cm_roc || '';
          document.getElementById('disposalRemarks').value = client.cm_disposal_remark || '';
          document.getElementById('dateOfIncorporation').value = client.cm_date_of_incorporation || '';
          document.getElementById('std_code').value = client.cm_std_code || '';
          document.getElementById('country_code').value = client.cm_country_code || '91';

          showAddDetails(clientId);
          showBankDetails(clientId);
          showGstDetails(clientId);

          buttonChange('view');



        } else {
          
          const fieldsToReset = [
            'clientId', 'name', 'nick_name', 'gstin', 'pan', 'tan', 'cin',
            'mobile', 'email', 'creditPeriods',
            'contactName', 'contactNo', 'contactEmail', 'designation'
          ];
          fieldsToReset.forEach(id => {
            const el = document.getElementById(id);
            if (el) el.value = '';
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



  function validateCIN(input) {
    const value = input.value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 21);
    input.value = value;

    const cinPattern = /^[UL][0-9]{5}[A-Z]{2}[0-9]{4}[A-Z]{3}[0-9]{6}$/;
    const errorElement = document.getElementById('cin-error');


    input.classList.remove('input-valid', 'input-invalid');

    if (value === '') {
      errorElement.style.display = 'none';
    } else if (cinPattern.test(value)) {
      input.classList.add('input-valid');
      errorElement.style.display = 'none';
    } else {
      input.classList.add('input-invalid');
      errorElement.style.display = 'block';
    }
  }






  function savePartyGroupSub() {
    const subCateId = $('#editId').val();
    const category = $('#category').val();
    const subCategory = $('#editcateId').val();

    $.ajax({
      url: "<?= site_url('/savePartyGroupSub') ?>",
      type: "POST",
      data: {
        subCateId: subCateId,
        category: category,
        subCategory: subCategory
      },
      success: function(response) {
        if (response.success) {
          Swal.fire({
            icon: 'success',
            title: 'Saved!',
            text: response.message || 'Sub Group Category Saved Successfully.',
            timer: 1500,
            showConfirmButton: false
          }).then(() => {


            $('#editcateId').val('');


            $('#subGroupModel').modal('hide');

          });
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: response.message || 'Failed to save.',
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


  function saveMorePartyGroupSub() {
    const subCateId = $('#editId').val();
    const category = $('#category').val();
    const subCategory = $('#editcateId').val();

    $.ajax({
      url: "<?= site_url('/savePartyGroupSub') ?>",
      type: "POST",
      data: {
        subCateId: subCateId,
        category: category,
        subCategory: subCategory
      },
      success: function(response) {
        if (response.success) {
          Swal.fire({
            icon: 'success',
            title: 'Saved!',
            text: response.message || 'Sub Group Category Saved Successfully.',
            timer: 1500,
            showConfirmButton: false
          }).then(() => {


            $('#editcateId').val(''); 

          });
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: response.message || 'Failed to save.',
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








  $(document).ready(function() {
    $('#group_category').on('change', function() {
      var groupCategoryId = $(this).val();

      if (groupCategoryId && groupCategoryId !== 'disabled') {
        $.ajax({
          url: '<?= base_url("/getSubCategories") ?>',
          type: 'POST',
          data: {
            group_category_id: groupCategoryId
          },
          dataType: 'json',
          success: function(response) {
            $('#sub_category').empty().append('<option value="">Select Group Sub Category</option>');

            if (response.length > 0) {
              $.each(response, function(index, item) {
                $('#sub_category').append(
                  $('<option>', {
                    value: item.pt_gr_sub_id,
                    text: item.pt_gr_sub_name
                  })
                );
              });

              
              var preselected = $('#sub_category').data('selected-sub');
              if (preselected) {
                $('#sub_category').val(preselected);
                $('#sub_category').removeData('selected-sub'); 
              }
            } else {
              $('#sub_category').append('<option disabled>No Sub Categories Found</option>');
            }
          },
          error: function() {
            console.error("Failed to fetch sub-categories.");
          }
        });
      } else {
        $('#sub_category').empty().append('<option value="">Select Group Sub Category</option>');
      }
    });
  });





  let isFormEdited = false;

  document.addEventListener('DOMContentLoaded', function() {

    document.querySelectorAll('#clientForm input, #clientForm select, #clientForm textarea').forEach(el => {
      el.addEventListener('input', () => {
        isFormEdited = true;
      });
    });


    window.addEventListener('beforeunload', function(e) {
      if (isFormEdited) {
        e.preventDefault();
        e.returnValue = '';
      }
    });


    document.getElementById('submitBtn')?.addEventListener('click', () => {
      isFormEdited = false;
    });


    document.querySelector('.btnEdit2')?.addEventListener('click', () => {
      document.querySelectorAll('.edit11').forEach(btn => btn.disabled = false);
      isFormEdited = true;
    });


    document.querySelectorAll('.cancelBtn, #cancelBtn').forEach(btn => {
      btn.addEventListener('click', function(e) {
        e.preventDefault();

        if (isFormEdited) {
          Swal.fire({
            title: "Unsaved Changes!",
            text: "Changes You Made May Not be Saved Details.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Leave Page",
            cancelButtonText: "Stay"
          }).then(result => {
            if (result.isConfirmed) {

              const url = e.target.getAttribute('href') || e.target.dataset.url || '/';
              window.location.href = url;
            }
          });
        } else {

          const url = e.target.getAttribute('href') || e.target.dataset.url || '/';
          window.location.href = url;
        }
      });
    });
  });


  function enableSelect(mode = 'edit') {
   

    const selectIds = [
      'seqmentId',
      'havingShare',
      'classofCompany12',
      'cateofCompany',
      'subCategory',
      'typeofIndustry'
    ];

    const isEdit = mode === 'edit' || mode === 'create' || mode === 'update';
    if (!isEdit) return;

    selectIds.forEach(id => {
      const el = document.getElementById(id);
      if (!el) return;


      el.removeAttribute('disabled');


      if (el.choices instanceof Choices) {
        el.choices.enable();


        const allChoices = el.choices._store.choices.map(choice => ({
          ...choice,
          disabled: false
        }));


        el.choices.setChoices(allChoices, 'value', 'label', true);
      }
    });
  }





  function buttonChange(mode = 'view') {
    const saveBtn = document.getElementById('submitBtn');
    const editBtn = document.getElementById('btnEdit');
    const inputFields = document.querySelectorAll('#clientForm input, #clientForm , #clientForm textarea');


    const addAddressBtn = document.getElementById('addAddress');
    const addCompBtn = document.getElementById('addComp');
    const addBankBtn = document.getElementById('addBank');
    const addGstBtn = document.getElementById('addGstBtn');

    const addList = document.querySelectorAll('.addList');
    const compList = document.querySelectorAll('.compList');
    const bankList = document.querySelectorAll('.bankDetailsList');

    const allExternalInputs = document.querySelectorAll(
      '.addList input, .addList select, .addList textarea, .addList button, ' +
      '.compList input, .compList select, .compList textarea, .compList button, ' +
      '.bankDetailsList input, .bankDetailsList select, .bankDetailsList textarea, .bankDetailsList button'
    );

    const fileInputExceptions = ['fileUploadFirst', 'fileUpload'];

    function hideAddSections() {
      if (addAddressBtn) addAddressBtn.style.display = 'none';
      if (addCompBtn) addCompBtn.style.display = 'none';
      if (addBankBtn) addBankBtn.style.display = 'none';
      if (addGstBtn) addGstBtn.style.display = 'none';

      addList.forEach(el => el.style.display = 'none');
      compList.forEach(el => el.style.display = 'none');
      bankList.forEach(el => el.style.display = 'none');

      allExternalInputs.forEach(el => {
        if (!fileInputExceptions.includes(el.id)) {
          el.setAttribute('disabled', true);
        }
      });

      if (addGstBtn) addGstBtn.setAttribute('disabled', true);
    }

    function showAddSections() {
      if (addAddressBtn) addAddressBtn.style.display = 'inline-block';
      if (addCompBtn) addCompBtn.style.display = 'inline-block';
      if (addBankBtn) addBankBtn.style.display = 'inline-block';
      if (addGstBtn) {
        addGstBtn.style.display = 'inline-block';
        addGstBtn.removeAttribute('disabled');
      }

      addList.forEach(el => el.style.display = 'block');
      compList.forEach(el => el.style.display = 'block');
      bankList.forEach(el => el.style.display = 'block');

      allExternalInputs.forEach(el => el.removeAttribute('disabled'));
    }

    function setFormEditable(modeLabel = 'Update', dataMode = 'update') {
      inputFields.forEach(field => field.removeAttribute('disabled'));
      showAddSections();

      enableSelect('edit');

      if (saveBtn) {
        saveBtn.textContent = modeLabel;
        saveBtn.setAttribute('data-mode', dataMode);
        saveBtn.style.display = 'inline-block';
      }

      if (editBtn) {
        editBtn.style.display = 'none';
      }

      isFormEdited = true;
    }

    function setFormReadOnly() {
      inputFields.forEach(field => {
        const isFileException = fileInputExceptions.includes(field.id);
        if (!isFileException) {
          field.setAttribute('disabled', true);
        }
      });

      hideAddSections();

      if (saveBtn) {
        saveBtn.style.display = 'none';
      }

      if (editBtn) {
        editBtn.style.display = 'inline-block';
        editBtn.onclick = function() {
          buttonChange('edit');

        };
      }


      isFormEdited = false;
    }

    function isFormFilled() {
      return Array.from(inputFields).some(field => field.value && field.value.trim() !== '');
    }


    if (mode === 'edit') {
      setFormEditable('Update', 'update');
    } else if (mode === 'create') {
      setFormEditable('Save', 'create');
    } else if (mode === 'view') {
      if (isFormFilled()) {
        setFormReadOnly();
      } else {
        setFormEditable('Save', 'create');
      }
    }
  }



  

  function validateAllFormats() {
    const gstinInput = document.getElementById('gstin');
    const panInput = document.getElementById('pan');
    const tanInput = document.getElementById('tan');

    const gstinError = document.getElementById('gstin-error');
    const panFeedback = document.getElementById('panFeedback');
    const tanFeedback = document.getElementById('tanFeedback');

    const mobileInput = document.getElementById('mobile');
    const mobileError = document.getElementById('mobile-error');

    const stdCodeInput = document.getElementById('std_code');
    const landlineInput = document.getElementById('contactNo');
    const landlineError = document.getElementById('contactNo-error');

    const submitBtn = document.getElementById('submitBtn');

    let isValid = true;

    
    const gstin = gstinInput.value.toUpperCase().trim();
    gstinInput.value = gstin;
    gstinError.textContent = "";

    if (gstin !== "") {
      if (gstin.length !== 15) {

        gstinError.textContent = "GSTIN Must be 15 Characters";
        isValid = false;
      } else {
        const stateCode = gstin.slice(0, 2);
        const panAlpha = gstin.slice(2, 7);
        const panDigits = gstin.slice(7, 11);
        const panLastAlpha = gstin.charAt(11);
        const entityCode = gstin.charAt(12);
        const zChar = gstin.charAt(13);
        const checkDigit = gstin.charAt(14);

        if (!/^[0-9]{2}$/.test(stateCode)) {
          gstinError.textContent = "First 2 Characters Must be Digits (State Code)";
          isValid = false;
        } else if (!/^[A-Z]{5}$/.test(panAlpha)) {
          gstinError.textContent = "Characters 3 to 7 Must be Uppercase Letters";
          isValid = false;
        } else if (!/^[0-9]{4}$/.test(panDigits)) {
          gstinError.textContent = "Characters 8 to 11 Must be Digits";
          isValid = false;
        } else if (!/^[A-Z]$/.test(panLastAlpha)) {
          gstinError.textContent = "12th Character Must be an Uppercase Letter";
          isValid = false;
        } else if (!/^[1-9A-Z]$/.test(entityCode)) {
          gstinError.textContent = "13th Character Must be a Digit (1-9) or Uppercase Letter";
          isValid = false;
        } else if (zChar !== 'Z') {
          gstinError.textContent = "14th Character Must be 'Z'";
          isValid = false;
        } else if (!/^[0-9A-Z]$/.test(checkDigit)) {
          gstinError.textContent = "15th Character Must be a Digit or Uppercase Letter";
          isValid = false;
        } else {
          gstinError.style.color = 'green';
          gstinError.textContent = "";
        }
      }
    }


   
    const pan = panInput.value.toUpperCase().trim();
    panInput.value = pan;
    panFeedback.textContent = "";

    if (pan !== "") {
      const panPattern = /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/;

      if (!panPattern.test(pan)) {

        panFeedback.textContent = "Invalid PAN Format. Use: AAAAA9999A";
        panFeedback.classList.add('show_feedback');
        isValid = false;
      } else {
        panFeedback.style.color = 'green';
        panFeedback.textContent = "";
        panFeedback.classList.remove('show_feedback');
      }
    }

    
    const tan = tanInput.value.toUpperCase().trim();
    tanInput.value = tan;
    tanFeedback.textContent = "";

    if (tan !== "") {
      const tanPattern = /^[A-Z]{4}[0-9]{5}[A-Z]{1}$/;

      if (!tanPattern.test(tan)) {

        tanFeedback.textContent = "Invalid TAN Format. Use: AAAA99999A";
        tanFeedback.classList.add('show_feedback');
        isValid = false;
      } else {
        tanFeedback.style.color = 'green';
        tanFeedback.textContent = "";
        tanFeedback.classList.remove('show_feedback');
      }
    }

  
    const mobile = mobileInput.value.trim();
    mobileError.textContent = "";
    if (mobile !== "") {
      const mobilePattern = /^[0-9]{10}$/;
      if (!mobilePattern.test(mobile)) {
        mobileError.textContent = "Mobile number must be exactly 10 digits.";
        isValid = false;
      }
    }

   
    const stdCode = stdCodeInput.value.trim();
    const landline = landlineInput.value.trim();
    landlineError.textContent = "";

    const stdPattern = /^0\d{2,4}$/; 
    const landlinePattern = /^\d{5,8}$/; 

    if (stdCode !== "" || landline !== "") {
      if (!stdPattern.test(stdCode) || !landlinePattern.test(landline)) {
        landlineError.textContent = "Enter valid STD code (e.g., 022) and phone number (5-8 digits).";
        isValid = false;
      }
    }

    
    submitBtn.disabled = !isValid;


  }


  $(document).ready(function() {
    $("#submitBtn").click(function(e) {
      let isValid = true;

      const fieldsToValidate = [{
          selector: "#name",
          message: "Company Name is required.",
          errorId: "name_error_id"
        },
        {
          selector: "#cin",
          message: "CIN is required.",
          errorId: "cin_error_id"
        }
      ];

      fieldsToValidate.forEach(field => {
        const input = $(field.selector);
        const value = input.val().trim();
        let errorDiv = input.next(".error-message");

        if (errorDiv.length === 0) {
          errorDiv = $("<div>").addClass("error-message text-danger mt-1 p-2");
          input.after(errorDiv);
        }

        const errorElement = document.getElementById(field.errorId);

        if (value === "") {
          errorDiv.text(field.message);
          input.css({
            "background-color": "#ffebeb",
            "border-color": "#dc3545"
          }).addClass("is-invalid");

          if (errorElement) {
            errorElement.classList.add("required_field_class");
          }

          isValid = false;
        } else {
          errorDiv.text("");
          input.css({
            "background-color": "",
            "border-color": ""
          }).removeClass("is-invalid");

          if (errorElement) {
            errorElement.classList.remove("required_field_class");
          }
        }
      });

      if (!isValid) e.preventDefault();
    });

    $(".form-control").on("input", function() {
      const input = $(this);
      const value = input.val().trim();
      const errorDiv = input.next(".error-message");

      if (value !== "") {
        errorDiv.text("");
        input.css({
          "background-color": "",
          "border-color": ""
        }).removeClass("is-invalid");


        if (input.attr("id") === "cin") {
          const erroridget = document.getElementById("cin_error_id");
          if (erroridget) erroridget.classList.remove("required_field_class");
        }

        if (input.attr("id") === "name") {
          const erroridget1 = document.getElementById("name_error_id");
          if (erroridget1) erroridget1.classList.remove("required_field_class");
        }
      }
    });
  });


  

  $(document).ready(function() {
    function validateEmailField(inputSelector, msgSelector, divSelector) {
      $(inputSelector).on("keyup", function() {
        const email = $(this).val().trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const $msg = $(msgSelector);
        const $errorDiv = $(divSelector);

        if (email === "") {
          $msg.text("").removeClass("error-text_error text-danger");
          $errorDiv.removeClass("email_msg_space");
        } else if (!emailRegex.test(email)) {
          $msg.text("Invalid Email Format").addClass("error-text_error text-danger");
          $errorDiv.addClass("email_msg_space");
        } else {
          $msg.text("").removeClass("error-text_error text-danger");
          $errorDiv.removeClass("email_msg_space");
        }
      });
    }

    validateEmailField("#email", "#email_msg", "#email_msg_div");
    validateEmailField("#contactEmail", "#contact_email_msg", "#contact_email_msg_div");
  });






  function setupInputListeners() {
    const inputs = document.querySelectorAll("input");
    const errorMessage = document.querySelector(".error-message");
    const successMessage = document.querySelector(".success-message");

    if (!inputs.length) return;

    inputs.forEach(input => {
      input.addEventListener("input", function() {
        if (errorMessage) errorMessage.style.display = "none";
        if (successMessage) successMessage.style.display = "none";
      });
    });
  }

  document.addEventListener("DOMContentLoaded", setupInputListeners);






  

  $('#submitBtn').on('click', function(e) {
    e.preventDefault();

    const $btn = $(this);
    $btn.prop('disabled', true);

    const clientId = $('#clientId').val();
    const form = $('#clientForm')[0];
    const formData = new FormData(form);


    formData.append('registered', $('#registered').is(':checked') ? 1 : 0);

    $('.compliance-checkbox:checked').each(function() {
      formData.append('compliance_ids[]', $(this).val());
    });

    $.ajax({
      url: "<?= base_url('/clientMastersSave') ?>",
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,
      dataType: 'json',
      success: function(response) {
        $btn.prop('disabled', false);

        if (response.success && response.clientId) {
          const newClientId = response.clientId;


          $('#clientId').val(newClientId);

          
          Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: response.message || 'Client saved successfully!',
            confirmButtonText: 'OK'
          }).then(() => {

            enableClientTabs(newClientId);
            resetPartyGroup();

            if (!clientId) {
              $('#partyGroupId, #clientTypeId, #seqmentId').prop('selectedIndex', 0);
            }


            $('.is-invalid, .is-valid').removeClass('is-invalid is-valid');


            loadClientData(newClientId);
            
            if (!clientId) {
              refreshClientDropdown(newClientId);
            }


          });

        } else {
          Swal.fire({
            icon: 'error',
            title: 'Oops!',
            text: response.message || 'Something went wrong.'
          });
        }
      },
      error: function(xhr) {
        $btn.prop('disabled', false);
        Swal.fire({
          icon: 'error',
          title: 'Error!',
          html: xhr.responseText || 'Unexpected error occurred.',
          confirmButtonText: 'OK'
        });
      }
    });
  });





  

  function resetPartyGroup() {
    $('#group_category').val('').trigger('change');
    $('#sub_category').val('').trigger('change');
  }

  function setPartyGroup(category, subCategory, id) {
    $('#group_category').val(category).trigger('change');

    
    $('#sub_category').data('selected-sub', subCategory);

    $('#savePartyGroupId').text('Update');

    $('#party_Grouping_id').val(id);

  }



  

  function showClientData(clientId) {
    $.ajax({
      url: "<?= site_url('/showClientData') ?>",
      type: "POST",
      data: {
        clientId: clientId
      },
      success: function(response) {
        const list = document.getElementById("clientList");

        if (!list) {
          console.error("Element with ID 'clientList' not found in DOM.");
          return;
        }

        list.innerHTML = '';

        const clients = response.data;

        if (response.success && Array.isArray(clients) && clients.length > 0) {
          clients.forEach(function(item) {
            const row = `
           <tr onclick="editClient(${item.cm_id}, '${item.cm_name?.replace(/'/g, "\\'") || ''}')" style="cursor:pointer;">
  <!-- ACTION COLUMN FIRST -->
  <td class="sticky-col">

  <button type="button" class="btn btn-sm btn-success editBtn editBtnRow" onclick="editClient(${item.cm_id}, '${item.cm_name?.replace(/'/g, "\\'") || ''}')"><i class="ri-edit-line table_action_icon"></i></button>
  <button type="button" class="btn btn-sm btn-danger deleteBtnRow" onclick="deleteClientData('${item.cm_id}')"><i class=" ri-delete-bin-3-line" table_action_icon></i></button>


  </td>

  <!-- OTHER COLUMNS -->
  <td>${item.cm_name || ''}</td>
  <td>${item.cm_cin || ''}</td>
  <td>
    ${item.cm_date_of_incorporation && item.cm_date_of_incorporation !== '0000-00-00' 
      ? new Date(item.cm_date_of_incorporation).toLocaleDateString('en-GB') 
      : ''}
  </td>
  <td>${item.cm_pan || ''}</td>
</tr>
            `;
            list.insertAdjacentHTML('beforeend', row);
          });
        } else {
          list.innerHTML = `<tr><td colspan="5" class="text-center">No Client data found.</td></tr>`;
        }
      },
      error: function(xhr) {
        let message = 'An unexpected error occurred.';
        if (xhr.responseJSON?.message) {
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

  function deleteClientData(clientId) {
    Swal.fire({
      title: 'Confirm Deletion',
      html: `<p>This will permanently delete the client details.</p>
       <input type="password" id="deletePassword" class="form-control" placeholder="Enter your password">`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Confirm & Delete',
      preConfirm: () => {
        const password = document.getElementById('deletePassword').value;
        if (!password) {
          Swal.showValidationMessage('Password is required');
          return false;
        }
        return password;
      }
    }).then((result) => {
      if (result.isConfirmed) {
        const password = result.value;

        $.ajax({
          url: "<?php echo site_url('/deleteClientData') ?>",
          type: "POST",
          data: {
            clientId: clientId,
            password: password
          },
          success: function(response) {
            if (response.success) {
              Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: response.message || 'Client details deleted successfully.',
                timer: 1500,
                showConfirmButton: false
              });
              location.reload();
            } else {
              Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: response.message || 'Failed to delete client details.',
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
    });
  }








  function showAddDetails(clientId) {
    $.ajax({
      url: "<?php echo site_url('/showAddDetails') ?>",
      type: "POST",
      data: {
        clientId: clientId,
      },
      success: function(response) {


        const list = document.getElementById("listAddress");
        list.innerHTML = '';

        if (response.success && Array.isArray(response.data) && response.data.length > 0) {
          response.data.forEach(function(item, index) {
            const row = `
                       <tr>
  <!-- ACTION COLUMN FIRST -->
  <td class="sticky-col">
    <div class="addList">
  <button type="button" class="btn btn-sm btn-success editBtn editBtnRow"
    data-bs-toggle="modal"
    data-bs-target="#editcomposemodal"
    data-id="${item.cl_add_id || ''}"
    data-heading="${item.cl_add_heading_of_address || ''}"
    data-add1="${item.cl_add_1 || ''}"
    data-add2="${item.cl_add_2 || ''}"
    data-add3="${item.cl_add_3 || ''}"
    data-city="${item.cl_add_city || ''}"
    data-district="${item.cl_add_district || ''}"
    data-state="${item.cl_state || ''}"
    data-country="${item.cl_add_country || ''}"
    data-pin="${item.cl_pin_code || ''}"
    data-registered="${item.cl_add_registered || ''}"
    data-date="${item.cl_add_date || ''}"
    data-bs-toggle="tooltip"
    data-bs-placement="top"
    title="Edit Record">
    <i class="ri-edit-line table_action_icon"></i>
  </button>

  <button type="button" class="btn btn-sm btn-danger deleteBtnRow"
    onclick="deleteAdd(${item.cl_add_id})"
    data-bs-toggle="tooltip"
    data-bs-placement="top"
    title="Delete Record">
    <i class="ri-delete-bin-3-line table_action_icon"></i>
  </button>
</div>

  </td>

  <!-- OTHER COLUMNS -->
  <td>${item.cl_add_date && item.cl_add_date !== '0000-00-00' ? new Date(item.cl_add_date.replace(' ', 'T')).toLocaleDateString('en-GB') : ''}</td>
  <td>${item.cl_add_heading_of_address || ''}</td>
  <td>${item.cl_add_1 || ''}</td>
  <td>${item.cl_add_2 || ''}</td>
  <td>${item.cl_add_city || ''}</td>
  <td>${item.cl_add_district || ''}</td>
  <td>${item.cl_state || ''}</td>
  <td>${item.cl_add_country || ''}</td>
  <td>${item.cl_pin_code || ''}</td>
  <td>${['1', 1, true, 'true'].includes(item.cl_add_registered) ? 'Yes' : 'No'}</td>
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




  function showGstDetails(clientId) {
    $.ajax({
      url: "<?php echo site_url('/showGstDetails') ?>",
      type: "POST",
      data: {
        clientId: clientId
      },
      success: function(response) {
        const list = document.getElementById("listGst");
        list.innerHTML = '';

        if (response.success && Array.isArray(response.data) && response.data.length > 0) {
          response.data.forEach(function(item) {
            const row = `
            <tr>
  <!-- ACTION COLUMN FIRST -->
  <td class="sticky-col">
    <div class="gstList">
      <button type="button"
              class="btn btn-sm btn-success editBtn edit11"
              data-bs-toggle="modal"
              data-bs-target="#editGstModal"
              data-id="${item.gst_d_id || ''}"
              data-gststate="${item.gst_d_state || ''}"
              data-gstgstin="${item.gst_d_gstin || ''}"
              data-gsttypes="${item.gst_d_type_of_gst || ''}"
              data-gstaddress="${item.gst_d_address_of_premises || ''}"
              data-gstauthperson="${item.gst_d_auth_person || ''}"
              data-gstauthmobile="${item.gst_d_auth_mobile_no || ''}"
              data-gstregisteredmobile="${item.gst_d_registered_mobile || ''}"
              data-gstregisteredmail="${item.gst_d_registered_mail || ''}"
              data-gstregisteredaddress="${item.gst_d_registered_address || ''}"
              data-gstaddeffective="${item.gst_d_add_effective_date || ''}"
              data-gstaddheading="${item.gst_d_add_heading_of_add || ''}"
              data-gstadd1="${item.gst_d_add_1 || ''}"
              data-gstadd2="${item.gst_d_add_2 || ''}"
              data-gstaddstate="${item.gst_d_add_state || ''}"
              data-gstaddpincode="${item.gst_d_add_pin_code || ''}"
              data-gstaddcountry="${item.gst_d_add_country || ''}"
              data-gstadddistrict="${item.gst_d_add_district || ''}"
              data-gstaddcity="${item.gst_d_add_city || ''}"
              data-bs-toggle="tooltip"
                data-bs-placement="top"
                title="Edit Record">
        <i class="ri-edit-line table_action_icon"></i>
      </button>
      <button type="button"
              class="btn btn-sm btn-danger deleteBtnRow edit11"
              onclick="deleteGst(${item.gst_d_id})
              data-bs-toggle="tooltip"
                data-bs-placement="top"
                title="Delete Record">
        <i class=" ri-delete-bin-3-line" table_action_icon></i>
      </button>
    </div>
  </td>

  <!-- OTHER COLUMNS -->
  <td>${item.gst_d_state || ''}</td>
  <td>${item.gst_d_gstin || ''}</td>
  <td>${item.gst_d_type_of_gst || ''}</td>
  <td>${item.gst_d_address_of_premises || ''}</td>
  <td>${item.gst_d_auth_person || ''}</td>
  <td>${item.gst_d_auth_mobile_no || ''}</td>
</tr>
          `;
            list.insertAdjacentHTML('beforeend', row);
          });
        } else {
          list.innerHTML = `<tr><td colspan="7" class="text-center">No address data found.</td></tr>`;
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


  

  function deleteGst(gstId) {


    Swal.fire({
      title: 'Are you sure?',
      text: "This will permanently delete the Gst Details.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: "<?php echo site_url('/deleteGst') ?>",
          type: "POST",
          data: {
            gstId: gstId
          },
          success: function(response) {
            if (response.success) {
              Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: response.message || 'Deleted successfully.',
                timer: 1500,
                showConfirmButton: false
              });


              showGstDetails(response.clientId);
              loadClientData(response.clientId);

            } else {
              Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: response.message || 'Failed to delete.',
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
    });
  }


function deletePartyGroup(partyId) {


    Swal.fire({
      title: 'Are you sure?',
      text: "This will permanently delete the Party Grouping Details.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: "<?php echo site_url('/deleteParty') ?>",
          type: "POST",
          data: {
            partyId: partyId
          },
          success: function(response) {
            if (response.success) {
              Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: response.message || 'Deleted successfully.',
                timer: 1500,
                showConfirmButton: false
              });

              loadClientData(response.clientId);

            } else {
              Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: response.message || 'Failed to delete.',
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
    });
  }



 

  function showBankDetails(clientId) {
    $.ajax({
      url: "<?php echo site_url('/showBankDetails') ?>",
      type: "POST",
      data: {
        clientId: clientId,
      },
      success: function(response) {


        const list = document.getElementById("bankList");
        list.innerHTML = '';

        if (response.success && Array.isArray(response.data) && response.data.length > 0) {
          response.data.forEach(function(item, index) {
            const row = `
                        <tr>
  <!-- ACTION COLUMN FIRST -->
  <td class="sticky-col">
    <div class="bankDetailsList">
      <button type="button" class="btn btn-sm btn-success bankBtn"  
        data-bs-toggle="modal" 
        data-bs-target="#editbankModal"
        data-id="${item.clb_bnk_id || ''}"
        data-name="${item.clb_bnk_h_name || ''}"
        data-account="${item.clb_bnk_account_no || ''}"
        data-ifsc="${item.clb_bnk_ifsc_code || ''}"
        data-bank-name="${item.clb_bnk_name || ''}"
        data-branch="${item.clb_bnk_branch || ''}"
        data-type-of-ac="${item.clb_bnk_type_of_ac || ''}"
        data-opening-date="${item.clb_bnk_opening_date && item.clb_bnk_opening_date !== '0000-00-00' 
          ? new Date(item.clb_bnk_opening_date.replace(' ', 'T')).toLocaleDateString('en-GB') 
          : ''}"
        data-chosing-date="${item.clb_bnk_chosing_date && item.clb_bnk_chosing_date !== '0000-00-00' 
          ? new Date(item.clb_bnk_chosing_date.replace(' ', 'T')).toLocaleDateString('en-GB') 
          : ''}"
        disabled
        data-bs-toggle="tooltip"
data-bs-placement="top"
title="Edit Record">
        <i class="ri-edit-line table_action_icon"></i>
</button>
      <button type="button" class="btn btn-sm btn-danger" onclick="deleteBank(${item.clb_bnk_id}, ${item.clb_bnk_id})" disabled data-bs-toggle="tooltip"
data-bs-placement="top"
title="Delete Record"><i class=" ri-delete-bin-3-line" table_action_icon></i></button>
    </div>
  </td>

  <!-- OTHER COLUMNS -->
  <td>${item.clb_bnk_h_name || ''}</td>
  <td>${item.clb_bnk_account_no || ''}</td>
  <td>${item.clb_bnk_ifsc_code || ''}</td>
  <td>${item.clb_bnk_name || ''}</td>
  <td>${item.clb_bnk_branch || ''}</td>
  <td>${item.clb_bnk_type_of_ac || ''}</td>
  <td>${item.clb_bnk_opening_date && item.clb_bnk_opening_date !== '0000-00-00' 
    ? new Date(item.clb_bnk_opening_date.replace(' ', 'T')).toLocaleDateString('en-GB') 
    : ''}</td>
  <td>${item.clb_bnk_chosing_date && item.clb_bnk_chosing_date !== '0000-00-00' 
    ? new Date(item.clb_bnk_chosing_date.replace(' ', 'T')).toLocaleDateString('en-GB') 
    : ''}</td>
</tr>
                    `;
            list.insertAdjacentHTML('beforeend', row);
          });
        } else {
          list.innerHTML = `<tr><td colspan="9" class="text-center">No address data found.</td></tr>`;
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

 

  function deleteAdd(addressId) {


    Swal.fire({
      title: 'Are you sure?',
      text: "This will permanently delete the address.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: "<?php echo site_url('/deleteAdd') ?>",
          type: "POST",
          data: {
            addressId: addressId
          },
          success: function(response) {
            if (response.success) {
              Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: response.message || 'Address deleted successfully.',
                timer: 1500,
                showConfirmButton: false
              });


              showAddDetails(response.clientId);
              loadClientData(response.clientId);

            } else {
              Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: response.message || 'Failed to delete address.',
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
    });
  }


  


  function deleteBank(bankId) {


    Swal.fire({
      title: 'Are you sure?',
      text: "This will permanently delete the address.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: "<?php echo site_url('/deleteBank') ?>",
          type: "POST",
          data: {
            bankId: bankId
          },
          success: function(response) {
            if (response.success) {
              Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: response.message || 'Bank Details Deleted successfully.',
                timer: 1500,
                showConfirmButton: false
              });


              showBankDetails(response.clientId);
              loadClientData(response.clientId);
            } else {
              Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: response.message || 'Failed to Delete Bank Details.',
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
    });
  }





 

  $(document).on('click', '.editBtn', function() {
    const id = $(this).data('id');
    const add1 = $(this).data('add1');
    const add2 = $(this).data('add2');
    const add3 = $(this).data('add3');
    const state = $(this).data('state');
    const pin = $(this).data('pin');
    const headingAddress = $(this).data('heading');
    const city = $(this).data('city');
    const district = $(this).data('district');
    const country = $(this).data('country');
    const registered = $(this).data('registered');
    const date = $(this).data('date');

    $('#edit_id').val(id);
    $('#addr1').val(add1);
    $('#addr2').val(add2);
    $('#addr3').val(add3);
    $('#states').val(state);
    $('#pin_codes').val(pin);
    $('#heading_of_address1').val(headingAddress);
    $('#city1').val(city);
    $('#district1').val(district);
    $('#country1').val(country);
    $('#date_of_creation1').val(date);
    $('#registered1').prop('checked', registered == 1 || registered === true || registered === '1');

    getDetailsByPin(pin);

  });

  function getDetailsByPin(pin) {
    if (!/^\d{6}$/.test(pin)) {
      return; 
    }

    $.ajax({
      url: "/getLocationByPin",
      method: "POST",
      data: {
        pin_code: pin
      },
      beforeSend: function() {
        $('#country').val('');
        $('#state').html('<option>Loading...</option>');
        $('#district').html('<option>Loading...</option>');

      },
      success: function(res) {
        if (res.success) {
          $('#country').val(res.data.country || 'India');

          $('#country1').val(res.data.country || 'India');

         
          $('#state').html(`<option value="${res.data.state}">${res.data.state}</option>`)
            .val(res.data.state);

          $('#states').html(`<option value="${res.data.state}">${res.data.state}</option>`)
            .val(res.data.state);

        
          getDistrictsByState(res.data.state, res.data.district);
        } else {
          Swal.fire('Invalid PIN Code', res.message || 'No data found for this PIN.', 'warning');
          clearAddressDropdowns();
        }
      },
      error: function() {
        Swal.fire('Error', 'Something went wrong while fetching pin details.', 'error');
        clearAddressDropdowns();
      }
    });
  }

  function getDistrictsByState(state, selectedDistrict = null) {
    $.ajax({
      url: "/getDistrictsByState",
      method: "POST",
      data: {
        state_name: state
      },
      beforeSend: function() {
        $('#district').html('<option>Loading...</option>');
        $('#district1').html('<option>Loading...</option>');
      },
      success: function(res) {
        let options = `<option value="">Select District</option>`;
        res.data.forEach(d => {
          options += `<option value="${d}" ${d === selectedDistrict ? "selected" : ""}>${d}</option>`;
        });
        $('#district').html(options);
        $('#district1').html(options);

        if (selectedDistrict) {
          getCitiesByDistrict(selectedDistrict);
        } else {
          $('#city').html('<option value="">Select City</option>');
          $('#city1').html('<option value="">Select City</option>');
        }
      },
      error: function() {
        $('#district').html('<option value="">Select District</option>');
        $('#district1').html('<option value="">Select District</option>');
      }
    });
  }

  function getCitiesByDistrict(district) {
    $.ajax({
      url: "/getCitiesByDistrict",
      method: "POST",
      data: {
        district_name: district
      },
      beforeSend: function() {
        $('#city').html('<option>Loading...</option>');
        $('#city1').html('<option>Loading...</option>');
      },
      success: function(res) {
        let options = `<option value="">Select City</option>`;
        res.data.forEach(c => {
          options += `<option value="${c}">${c}</option>`;
        });
        $('#city').html(options);
        $('#city1').html(options);
      },
      error: function() {
        $('#city').html('<option value="">Select City</option>');
        $('#city1').html('<option value="">Select City</option>');
      }
    });
  }

  function clearAddressDropdowns() {
    $('#state').html('<option value="">Select State</option>');
    $('#district').html('<option value="">Select District</option>');
    $('#city').html('<option value="">Select City</option>');
    $('#country').val('');
  }




  function saveAddDetails() {
    const clientId = $('#clientId').val();

    const add1 = $('#address1').val();

    const add2 = $('#address2').val();

    const add3 = $('#address3').val();

    const state = $('#state').val();

    const pinCode = $('#pin_code').val();

    const headingAddress = $('#heading_of_address').val();

    const city = $('#city').val();

    const district = $('#district').val();

    const country = $('#country').val();

    const date = $('#date_of_creation').val();

    const isRegistered = $('#registered').is(':checked') ? 1 : 0;


    if (!add1 || !state || !pinCode) {
      Swal.fire({
        icon: 'warning',
        title: 'Validation Error',
        text: 'Address 1, State, and Pin Code are required fields.',
      });
      return;
    }

    $.ajax({
      url: "<?= site_url('/saveAddDetails') ?>",
      type: "POST",
      dataType: "json",
      data: {
        clientId: clientId,
        add1: add1,
        add2: add2,
        add3: add3,
        state: state,
        pinCode: pinCode,
        headingAddress: headingAddress,
        city: city,
        district: district,
        country: country,
        isRegistered: isRegistered,
        date: date
      },
      success: function(response) {
        if (response.success) {
          $('#composemodal').modal('hide');

          Swal.fire({
            icon: 'success',
            title: 'Saved!',
            text: response.message || 'Address Saved Successfully.',
            timer: 1500,
            showConfirmButton: false
          });

          if (response.clientId) {
            loadClientData(response.clientId);
            showAddDetails(response.clientId);
          }
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: response.message || 'Failed to Save Address.',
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


  

  function updateAddDetails() {

    const addId = $('#edit_id').val();
    const add1 = $('#addr1').val();
    const add2 = $('#addr2').val();
    const add3 = $('#addr3').val();
    const state = $('#states').val();
    const pinCode = $('#pin_codes').val();
    const headingAddress = $('#heading_of_address1').val();
    const city = $('#city1').val();
    const district = $('#district1').val();
    const country = $('#country1').val();
    const date = $('#date_of_creation1').val();
    const isRegistered = $('#registered1').is(':checked') ? 1 : 0;

    $.ajax({
      url: "<?php echo site_url('/updateAddDetails') ?>",
      type: "POST",
      data: {
        addId: addId,
        add1: add1,
        add2: add2,
        add3: add3,
        state: state,
        pinCode: pinCode,
        headingAddress: headingAddress,
        city: city,
        district: district,
        country: country,
        registered: isRegistered,
        date: date
      },
      success: function(response) {

        if (response.success) {
          $('#editcomposemodal').modal('hide');
          Swal.fire({
            icon: 'success',
            title: 'Updated!',
            text: response.message || 'Address Updated successfully.',
            timer: 1500,
            showConfirmButton: false
          });

          loadClientData(response.clientId);
          showAddDetails(response.clientId);

        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: response.message || 'Failed to Update address.',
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

  

  function savePartyGroup() {
    const category = $('#group_category').val();
    const subCategory = $('#sub_category').val();
    const id = $('#party_Grouping_id').val();

    $.ajax({
      url: "<?= site_url('/savePartyGroup') ?>",
      type: "POST",
      data: {
        id: id,
        category: category,
        subCategory: subCategory
      },
      success: function(response) {
        if (response.success) {
          Swal.fire({
            icon: 'success',
            title: 'Saved!',
            text: response.message,
            timer: 1500,
            showConfirmButton: false
          });
          loadClientData(response.clientId);
          showPartyGroup(response.clientId);
          $('#group_category').val('');
          $('#sub_category').val('');
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: response.message || 'Failed to save Party Grouping.',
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


  function showPartyGroup(clientId) {


    $.ajax({
      url: "<?php echo site_url('/showPartyGroup') ?>",
      type: "POST",
      data: {
        clientId: clientId,
      },
      success: function(response) {


        const list = document.getElementById("partyList");
        list.innerHTML = '';

        if (response.success && Array.isArray(response.data) && response.data.length > 0) {
          response.data.forEach(function(item, index) {
            const row = `
                        <tr>
                        <td>
                        <button type="button" onclick="setPartyGroup('${item.pt_gr_id}','${item.pt_gr_sub_id}','${item.pt_gr_id}')" class="btn btn-success btn-sm" 
                        data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Record"><i class="ri-edit-line table_action_icon"></i>
                        </button>
                        <button type="button" onclick="deletePartyGroup('${item.gp_id}')" class="btn btn-sm btn-danger deleteBtnRow" 
                        data-bs-toggle="tooltip"
data-bs-placement="top"
title="Delete Record"><i class=" ri-delete-bin-3-line" table_action_icon></i></i>
                        </button>
                        </td>
                            <td>${item.pt_gr_cate_name || ''}</td>
                            <td>${item.pt_gr_sub_name || ''}</td>
                        </tr>
                    `;
            list.insertAdjacentHTML('beforeend', row);
          });
        } else {
          list.innerHTML = `<tr><td colspan="3" class="text-center">No data found.</td></tr>`;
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





  

  function saveGstDetails() {
    const gstState = $('#gstState').val();
    const gstin = $('#gstin').val();
    const gstTypes = $('#gstTypes').val();
    const gstAddress = $('#gstAddressOfPremises').val();
    const gstAuthPerson = $('#gstAuthPerson').val();
    const gstAuthMobile = $('#gstAuthMobile').val();
    const gstCountryCode = $('#gstCountryCode').val();

    const addCity = $('#city11').val();
    const addState = $('#state11').val();
    const addPincode = $('#pin_code11').val();
    const addCountry = $('#country11').val();
    const addDistrict = $('#district11').val();
    const addAddress1 = $('#address111').val();
    const addAddress2 = $('#address211').val();
    const addEffectiveDate = $('#date_of_creation11').val();
    const addHeadingOfAddress = $('#heading_of_address11').val();
    const addRegisteredMobile = $('#registeredMobileNo').val();
    const addRegisteredMail = $('#registeredMail').val();
    const addRegisteredAddress = $('#registeredAddress').val();

    $.ajax({
      url: "<?= site_url('/saveGstDetails') ?>", 
      type: "POST",
      data: {
        gstState,
        gstin,
        gstTypes,
        gstAddress,
        gstAuthPerson,
        gstAuthMobile,
        gstCountryCode,
        addCity,
        addState,
        addPincode,
        addCountry,
        addDistrict,
        addAddress1,
        addAddress2,
        addEffectiveDate,
        addHeadingOfAddress,
        addRegisteredMobile,
        addRegisteredMail,
        addRegisteredAddress


      },
      success: function(response) {
        if (response.success) {
          $('#gstmodal').modal('hide');

          Swal.fire({
            icon: 'success',
            title: 'Saved!',
            text: response.message || 'GST Saved Successfully.',
            timer: 1500,
            showConfirmButton: false
          });

          if (response.clientId) {
            loadClientData(response.clientId);
            showGstDetails(response.clientId);
          }

        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: response.message || 'Failed to save GST.',
          });
        }
      },
      error: function(xhr) {
        let message = 'An unexpected error occurred.';

        if (xhr.responseJSON?.message) {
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





  $(document).on('click', '.editBtn', function() {
    const id = $(this).data('id') || '';
    const gstin = $(this).data('gstgstin') || '';
    const gstState = $(this).data('gststate') || '';
    const gstTypes = $(this).data('gsttypes') || '';
    const gstAddress = $(this).data('gstaddress') || '';
    const gstAuthPerson = $(this).data('gstauthperson') || '';
    const gstAuthMobile = $(this).data('gstauthmobile') || '';

    const registeredMobile = $(this).data('gstregisteredmobile') || '';
    const registeredMail = $(this).data('gstregisteredmail') || '';
    const registeredAddress = $(this).data('gstregisteredaddress') || '';

    const addEffective = $(this).data('gstaddeffective') || '';
    const addHeading = $(this).data('gstaddheading') || '';
    const addAddress1 = $(this).data('gstadd1') || '';
    const addAddress2 = $(this).data('gstadd2') || '';
    const addState = $(this).data('gstaddstate') || '';
    const addCity = $(this).data('gstaddcity') || '';
    const addCountry = $(this).data('gstaddcountry') || '';
    const addPincode = $(this).data('gstaddpincode') || '';
    const addDistrict = $(this).data('gstadddistrict') || '';

    
    $('#gst_id').val(id);
    $('#gstin11').val(gstin);
    $('#gstAddressOfPremises11').val(gstAddress);
    $('#gstAuthPerson11').val(gstAuthPerson);
    $('#gstAuthMobile11').val(gstAuthMobile);
    $('#gstTypes11').val(gstTypes);
    $('#gstState11').val(gstState);

    $('#city111').val(addCity);
    $('#state111').val(addState);
    $('#pin_code111').val(addPincode);
    $('#country111').val(addCountry);
    $('#district111').val(addDistrict);
    $('#address1111').val(addAddress1);
    $('#address2111').val(addAddress2);
    $('#date_of_creation111').val(addEffective);
    $('#heading_of_address111').val(addHeading);
    $('#registeredMobileNo11').val(registeredMobile);
    $('#registeredMail11').val(registeredMail);
    $('#registeredAddress11').val(registeredAddress);

 
    toggleCustomAddress(registeredAddress);
  });

  
  $(document).on('change', '#registeredAddress11', function() {
    const selectedValue = $(this).val(registeredAddress);
    toggleCustomAddress(selectedValue);
  });


  function toggleCustomAddress(value) {
    if (value === "1" || value === 1 || value === registeredAddress) {
      $('.custom-add').removeClass('d-none').addClass('d-block');
    } else {
      $('.custom-add').removeClass('d-block').addClass('d-none');
    }
  }



  

  function updateGstDetails() {
    const gstId = $('#gst_id').val();
    const gstState = $('#gstState11').val();
    const gstin = $('#gstin11').val();
    const gstTypes = $('#gstTypes11').val();
    const gstAddress = $('#gstAddressOfPremises11').val();
    const gstAuthPerson = $('#gstAuthPerson11').val();
    const gstAuthMobile = $('#gstAuthMobile11').val();

    const registeredMobile = $('#registeredMobileNo11').val();
    const registeredMail = $('#registeredMail11').val();
    const registeredAddress = $('#registeredAddress11').val();

    const addEffective = $('#date_of_creation111').val();
    const addHeading = $('#heading_of_address111').val();
    const addAddress1 = $('#address1111').val();
    const addAddress2 = $('#address2111').val();
    const addState = $('#state111').val();
    const addCity = $('#city111').val();
    const addCountry = $('#country111').val();
    const addPincode = $('#pin_code111').val();
    const addDistrict = $('#district111').val();

    $.ajax({
      url: "<?= site_url('/updateGstDetails') ?>",
      type: "POST",
      data: {
        gstId,
        gstState,
        gstin,
        gstTypes,
        gstAddress,
        gstAuthPerson,
        gstAuthMobile,
        registeredMobile,
        registeredMail,
        registeredAddress,
        addEffective,
        addHeading,
        addAddress1,
        addAddress2,
        addState,
        addCity,
        addCountry,
        addPincode,
        addDistrict
      },
      success: function(response) {
        if (response.success) {
          $('#editGstModal').modal('hide');

          Swal.fire({
            icon: 'success',
            title: 'Updated!',
            text: response.message || 'GST updated successfully.',
            timer: 1500,
            showConfirmButton: false
          });

          loadClientData(response.clientId);
          showGstDetails(response.clientId);

        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: response.message || 'Failed to update GST.',
          });
        }
      },
      error: function(xhr) {
        let message = 'An unexpected error occurred.';

        if (xhr.responseJSON?.message) {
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





  function saveBankDetails() {
    const bankHolderName = $('#bank_h_name').val();
    const bankAccount = $('#bank_account_no').val();
    const bankIFSC = $('#bank_ifsc_code').val();
    const bankName = $('#bank_name').val();
    const bankBranch = $('#bank_address').val();
    const bankTypeofAc = $('#type_of_ac1').val();
    const bankOpeningDate = $('#opening_date1').val();
    const bankChosingDate = $('#chosing_date1').val();

    $.ajax({
      url: "<?php echo site_url('/saveBankDetails') ?>",
      type: "POST",
      data: {
        bankHolderName: bankHolderName,
        bankAccount: bankAccount,
        bankIFSC: bankIFSC,
        bankName: bankName,
        bankBranch: bankBranch,
        bankTypeofAc: bankTypeofAc,
        bankOpeningDate: bankOpeningDate,
        bankChosingDate: bankChosingDate

      },
      success: function(response) {

        if (response.success) {
          $('#bankModal').modal('hide');
          Swal.fire({
            icon: 'success',
            title: 'Saved!',
            text: response.message || 'Bank Details Saved Successfully.',
            timer: 1500,
            showConfirmButton: false
          });

          loadClientData(response.clientId);
          showBankDetails(response.clientId);

        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: response.message || 'Failed to Update bank.',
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





  $(document).on('click', '.bankBtn', function() {
    const id = $(this).data('id');
    const bank_h_name = $(this).data('name');
    const bank_account = $(this).data('account');
    const bank_ifsc = $(this).data('ifsc');
    const bank_name = $(this).data('bank-name');
    const bank_branch = $(this).data('branch');
    const bank_type_of_ac = $(this).data('type-of-ac');
    const bank_opening_date = $(this).data('opening-date');
    const bank_chosing_date = $(this).data('chosing-date');

    $('#bankId').val(id);
    $('#bank_h_name1').val(bank_h_name);
    $('#bank_account_no1').val(bank_account);
    $('#bank_ifsc_code1').val(bank_ifsc);
    $('#bank_name1').val(bank_name);
    $('#bank_address1').val(bank_branch);
    $('#type_of_ac').val(bank_type_of_ac);
    $('#opening_date').val(bank_opening_date);
    $('#chosing_date').val(bank_chosing_date);
  });


  function updateBankDetails() {

    const bankId = $('#bankId').val();
    const bankHolderName = $('#bank_h_name1').val();
    const bankAccount = $('#bank_account_no1').val();
    const bankIFSC = $('#bank_ifsc_code1').val();
    const bankName = $('#bank_name1').val();
    const bankBranch = $('#bank_address1').val();
    const bankTypeofAc = $('#type_of_ac').val();
    const bankOpeningDate = $('#opening_date').val();
    const bankChosingDate = $('#chosing_date').val();

    $.ajax({
      url: "<?php echo site_url('/updateBankDetails') ?>",
      type: "POST",
      data: {
        bankId: bankId,
        bankHolderName: bankHolderName,
        bankAccount: bankAccount,
        bankIFSC: bankIFSC,
        bankName: bankName,
        bankBranch: bankBranch,
        bankTypeofAc: bankTypeofAc,
        bankOpeningDate: bankOpeningDate,
        bankChosingDate: bankChosingDate

      },
      success: function(response) {

        if (response.success) {
          $('#editbankModal').modal('hide');
          Swal.fire({
            icon: 'success',
            title: 'Updated!',
            text: response.message || 'Bank Details Updated successfully.',
            timer: 1500,
            showConfirmButton: false
          });

          loadClientData(response.clientId);
          showBankDetails(response.clientId);

        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: response.message || 'Failed to Update bank.',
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






  let insertClientId = "<?= session()->get('insert_client_id') ?? ''; ?>";
  let selectedClientId = "<?= session()->get('selected_client_id') ?? ''; ?>";


  let choicesInstance = null;

  function loadClientData(clientId) {
    if (!clientId) {
      clearClientForm();
      showAddDetails(null);
      showBankDetails(null);
      showGstDetails(null);
      showPartyGroup(null);

      buttonChange('view');
      return;
    }

    $.ajax({
      url: "<?= base_url('/loadClientData') ?>",
      type: "POST",
      data: {
        clientId: clientId
      },
      dataType: "json",
      success: function(response) {
        if (response.success && response.data && response.data.clientDetails) {
          const client = response.data.clientDetails;
          const loadedClientId = client.cm_id;

          insertClientId = loadedClientId;
          selectedClientId = loadedClientId;

          classId = client.coc_id;

          categoryId = client.cc_id;

          subCategoryId = client.scc_id;

          industryId = client.toi_id;

          segmentId = client.cm_csm_id;

          console.log(segmentId);

          shareHavingId = client.cm_having_share;

          typeCompanyId = client.cm_type_of_company;


          selectedClassOfCompany(classId);

          selectedCategory(categoryId);

          selectedSubCategory(subCategoryId);

          selectedIndustry(industryId);

          

          selectedShareHaving(shareHavingId);

          selectedTypeCompany(typeCompanyId);


          

          function updateSelectValue(selectId, value) {
            if (value) {
              $(`#${selectId}`).val(value);
            } else {
              $(`#${selectId}`).val('').prop('selectedIndex', 0);
            }
          }

          updateSelectValue('clientTypeId', client.ty_ct_tp_id);
          
         
          updateSelectValue('cateofCompany', client.cc_id);
          updateSelectValue('subCategory', client.scc_id);
          updateSelectValue('typeofIndustry', client.toi_id);

          if ($('#havingShare option[value="' + client.cm_having_share + '"]').length === 0 && client.cm_having_share) {
            $('#havingShare').append(new Option(client.cm_having_share, client.cm_having_share));
          }
          $('#havingShare').val(client.cm_having_share || '');

       
          $('#clientId').val(client.cm_id || '');
          $('#name').val(client.cm_name || '');
          $('#nick_name').val(client.cm_nick_name || '');
          $('#gstin').val(client.cm_gstin || '');
          $('#pan').val(client.cm_pan || '');
          $('#tan').val(client.cm_tan || '');
          $('#cin').val(client.cm_cin || '');
          $('#mobile').val(client.cm_mobile_no || '');
          $('#email').val(client.cm_email || '');
          $('#creditPeriods').val(client.cm_credit_period || '');
          $('#contactName').val(client.cm_contact_name || '');
          $('#contactNo').val(client.cm_contact_no || '');
          $('#contactEmail').val(client.cm_email_ids || '');
          $('#designation').val(client.cm_designation || '');
          $('#cate_1').val(client.cm_cate_1 || '');
          $('#cate_2').val(client.cm_cate_2 || '');
          $('#cate_3').val(client.cm_cate_3 || '');
          $('#clientRoc').val(client.cm_roc || '');
          $('#disposalRemarks').val(client.cm_disposal_remark || '');
          $('#dateOfIncorporation').val(client.cm_date_of_incorporation || '');

          $('#std_code').val(client.cm_std_code || '');
          $('#country_code').val(client.cm_country_code || '91');

          
          $('#seqmentId2').select2(); 
          selectedSegmentDropdown(segmentId);
          showAddDetails(loadedClientId);
          showBankDetails(loadedClientId);
          showGstDetails(loadedClientId);
          showPartyGroup(loadedClientId);
          showClientData(loadedClientId);
          
          enableClientTabs(loadedClientId);

          buttonChange('view');


        } else {
          handleClientDataError();
        }
      },
      error: function(xhr) {
        let message = 'An unexpected error occurred.';
        if (xhr.responseJSON?.message) {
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

        handleClientDataError();
      }
    });
  }

  function clearClientForm() {
    const fieldsToReset = [
      'clientId', 'name', 'nick_name', 'gstin', 'pan', 'tan', 'cin',
      'mobile', 'email', 'creditPeriods',
      'contactName', 'contactNo', 'contactEmail', 'designation',
      'cate_1', 'cate_2', 'cate_3', 'clientRoc', 'disposalRemarks', 'dateOfIncorporation'
    ];
    fieldsToReset.forEach(id => {
      const el = document.getElementById(id);
      if (el) el.value = '';
    });
  }

  function handleClientDataError() {
    clearClientForm();
    showAddDetails(null);
    showBankDetails(null);
    showGstDetails(null);
    showPartyGroup(null);
    showClientData(null);

    buttonChange('view');

    insertClientId = '';
    selectedClientId = '';
  }







  let allFiles = [];
  let currentUploadType = "";


  document.addEventListener("DOMContentLoaded", function() {
    const uploadModal = document.getElementById("uploadModal");
    const fileInputFirst = document.getElementById("fileUploadFirst");
    const fileInput = document.getElementById("fileUpload");
    const fileList = document.getElementById("fileList");
    const fileList1 = document.getElementById("fileList1");
    const uploadFirstScreen = document.getElementById("upload-first-screen");
    const fullUploadSection = document.getElementById("full-upload-section");
    const uploadSections = document.querySelectorAll(".upload-section");

    uploadModal.addEventListener("hidden.bs.modal", resetUploadModal);

    fileInputFirst.addEventListener("change", () => {
      addFiles(Array.from(fileInputFirst.files));
      fileInputFirst.value = "";
    });

    fileInput.addEventListener("change", () => {
      addFiles(Array.from(fileInput.files));
      fileInput.value = "";
    });

    document.addEventListener("paste", function(event) {
      const items = (event.clipboardData || window.clipboardData).items;
      const pastedFiles = [];
      for (const item of items) {
        if (item.type.indexOf("image") !== -1) {
          const file = item.getAsFile();
          if (file) pastedFiles.push(file);
        }
      }
      if (pastedFiles.length > 0) addFiles(pastedFiles);
    });

    uploadSections.forEach(section => {
      section.addEventListener("dragover", e => {
        e.preventDefault();
        section.classList.add("dragover");
      });

      section.addEventListener("dragleave", () => {
        section.classList.remove("dragover");
      });

      section.addEventListener("drop", e => {
        e.preventDefault();
        section.classList.remove("dragover");
        addFiles(Array.from(e.dataTransfer.files));
      });
    });

    function addFiles(newFiles) {
      const existingFileNames = allFiles.map(f => f.name);
      newFiles.forEach(file => {
        if (!existingFileNames.includes(file.name)) allFiles.push(file);
      });
      renderFileList();
      const clientId = $('#clientId').val();
      if (allFiles.length > 0 && !clientId) {
        uploadFirstScreen.classList.add("d-none");
        fullUploadSection.classList.remove("d-none");
      }
    }

    function renderFileList() {
      [fileList, fileList1].forEach(container => {
        container.innerHTML = "";

        if (allFiles.length > 0) {
          const selectAllHtml = `
        <div class="form-check mb-2">
          <input class="form-check-input select-all" type="checkbox" onchange="toggleSelectAllFiles(this)">
          <label class="form-check-label">Select All</label>
        </div>`;
          container.insertAdjacentHTML("beforeend", selectAllHtml);

          allFiles.forEach((file, index) => {
            const fileSize = (file.size / 1024).toFixed(0) + " KB";
            const fileIcon = getFilesIcon(file.name);
            const shortFileName = truncateFileName(file.name, 10);
            const fileURL = URL.createObjectURL(file);

            const fileHtml = `
          <div class="file-item mb-2 p-2 border rounded bg-light">
            <div class="d-flex align-items-center">
              <input type="checkbox" class="file-select-checkbox me-2"
                data-file-index="${index}"
                data-file-url="${fileURL}"
                data-file-name="${file.name}">
              <i class="${fileIcon}" style="font-size: 20px; margin-right: 10px;"></i>
              <a href="${fileURL}" target="_blank" style="color: gray;">${shortFileName}</a>
            </div>
            <div class="file-actions float-end gap-2">
              <button type="button" class="btn btn-light btn-sm" title="Preview" onclick="previewFile(${index})">
                <i class="bx bx-show icon_size"></i>
              </button>
              <a href="${fileURL}" download="${file.name}" class="btn btn-light btn-sm" title="Download">
                <i class="bx bx-download icon_size"></i>
              </a>
              <button type="button" class="btn btn-light btn-sm" title="Remove" onclick="removeNewFile(${index})">
                <i class="bx bx-trash-alt icon_size"></i>
              </button>
            </div>
          </div>`;
            container.insertAdjacentHTML("beforeend", fileHtml);
          });
        } else {
          const noFileHtml = `<div class="text-muted">No files selected.</div>`;
          container.insertAdjacentHTML("beforeend", noFileHtml);
        }
      });


      if (allFiles.length == 0) {
        $('#showNewButton').removeClass('d-block').addClass('d-none');
        $('#showNewButtonss').removeClass('d-block').addClass('d-none');

      } else {
        $('#showNewButton').removeClass('d-none').addClass('d-block');
        $('#showNewButtonss').removeClass('d-none').addClass('d-block');
      }
    }



    function truncateFileName(name, maxLength = 10) {
      if (name.length <= maxLength) return name;
      const dotIndex = name.lastIndexOf(".");
      const extension = dotIndex !== -1 ? name.slice(dotIndex) : "";
      const baseName = dotIndex !== -1 ? name.slice(0, dotIndex) : name;
      const ellipsis = "...";
      const allowedBaseLength = maxLength - extension.length - ellipsis.length;
      return allowedBaseLength > 0 ?
        baseName.slice(0, allowedBaseLength) + ellipsis + extension :
        name.slice(0, maxLength);
    }
  });

  function previewFile(index) {
    const file = allFiles[index];
    const fileURL = URL.createObjectURL(file);
    window.open(fileURL, "_blank");
  }

  function removeNewFile(index) {
    allFiles.splice(index, 1);
    const event = new Event("change");
    document.getElementById("fileUpload").dispatchEvent(event);
  }

  function resetUploadModal() {
    document.getElementById("fileUploadFirst").value = "";
    document.getElementById("fileUploadFirst1").value = "";
    document.getElementById("fileUpload").value = "";
    document.getElementById("fileList").innerHTML = "";
    document.getElementById("fileList1").innerHTML = "";
    document.getElementById("upload-first-screen").classList.remove("d-none");
    document.getElementById("full-upload-section").classList.add("d-none");
    allFiles = [];
    currentUploadType = "";
    $('#fileListUpload').empty();
    $('#fileListUpload1').empty();
  }

  function handleUploadButtonClick(docType) {
    const clientId = $('#clientId').val()?.trim();
    const fileListContainer = $('#fileListUpload');
    const gstId = $('#gst_id').val();

    currentUploadType = docType;

    document.getElementById('docUploadName').innerHTML = docType;

    fileListContainer.empty();



    $('#upload-first-screen').addClass('d-none');
    $('#full-upload-section').removeClass('d-none');
    $('#fileListUpload, #uploadedFile').show();


    loadFileList(clientId, docType, function() {
        const uploadModalEl = document.getElementById('uploadModal');
        const currentModalEl = document.querySelector('.modal.show');

        if (currentModalEl && uploadModalEl) {
          const currentModal = bootstrap.Modal.getInstance(currentModalEl);
          currentModalEl.addEventListener('hidden.bs.modal', function handler() {
            currentModalEl.removeEventListener('hidden.bs.modal', handler);
            const uploadModal = bootstrap.Modal.getOrCreateInstance(uploadModalEl);

          });

        } else if (uploadModalEl) {

          const uploadModal = bootstrap.Modal.getOrCreateInstance(uploadModalEl);
          uploadModal.show();
        }
      }

    );
  }



  function toggleSelectAllFiles(source) {
    const checkboxes = document.querySelectorAll('.file-select-checkbox');
    checkboxes.forEach(cb => cb.checked = source.checked);
  }

  function uploadDoc() {


    const $clientId = $('#clientId').val();

    if ($clientId) {
      const uploadButton = document.getElementById('attachFile');
      const gstId = $('#gst_id').val();
      const mrId = $('#mr_id').val();

      if (allFiles.length === 0) {
        Swal.fire({
          icon: 'warning',
          title: 'No file selected',
          text: 'Please select at least one file before uploading.'
        });
        return;
      }

      uploadButton.disabled = true;
      $('#uploadLoader').show();
      $('#uploadLoader1').show();

      const formData = new FormData();
      formData.append('uploadDocType', currentUploadType);
      formData.append('mr_id', mrId);

      if (currentUploadType === 'gst') {
        formData.append('gst_d_id', gstId);
      }

      allFiles.forEach(file => {
        formData.append('uploadDocFile[]', file);
      });

      $.ajax({
        url: "<?= base_url('/uploadDocFileUpdate') ?>",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
          $('#uploadLoader').hide();
          $('#uploadLoader1').hide();
          uploadButton.disabled = false;

          if (response.success) {
            Swal.fire({
              icon: 'success',
              title: 'Upload Successful',
              text: 'Your document has been uploaded.',
              timer: 1500,
              showConfirmButton: false
            }).then(() => {

              document.getElementById("fileList").innerHTML = "";
              document.getElementById("fileList1").innerHTML = "";
              allFiles = [];


              const clientId = $('#clientId').val();
              loadFileList(clientId, currentUploadType);


              const modal1 = bootstrap.Modal.getInstance(document.getElementById('Modal3'));
              const modal2 = bootstrap.Modal.getInstance(document.getElementById('uploadModal'));
              if (modal1) modal1.hide();
              if (modal2) modal2.hide();
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Upload Failed',
              text: response.message
            });
          }
        },
        error: function(xhr) {
          $('#uploadLoader').hide();
          $('#uploadLoader1').hide();
          uploadButton.disabled = false;
          Swal.fire({
            icon: 'error',
            title: 'Error!',
            html: xhr.responseJSON?.message || xhr.responseText || 'An unexpected error occurred.'
          });
        }
      });
    } else {
      const uploadButton = document.getElementById('attachFile');
      const gstId = $('#gst_id').val();
      const mrId = $('#mr_id').val();

      if (allFiles.length === 0) {
        Swal.fire({
          icon: 'warning',
          title: 'No file selected',
          text: 'Please select at least one file before uploading.'
        });
        return;
      }

      uploadButton.disabled = true;
      $('#uploadLoader').show();
      $('#uploadLoader1').show();

      const formData = new FormData();
      formData.append('uploadDocType', currentUploadType);
      formData.append('mr_id', mrId);

      if (currentUploadType === 'gst') {
        formData.append('gst_d_id', gstId);
      }

      allFiles.forEach(file => {
        formData.append('uploadDocFile[]', file);
      });

      $.ajax({
        url: "<?php echo site_url('/uploadDocFile') ?>",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
          $('#uploadLoader').hide();
          $('#uploadLoader1').hide();
          uploadButton.disabled = false;

          if (response.success) {
            Swal.fire({
              icon: 'success',
              title: 'Upload Successful',
              text: 'Your document has been uploaded.',
              timer: 1500,
              showConfirmButton: false
            }).then(() => {

              document.getElementById("fileList").innerHTML = "";
              document.getElementById("fileList1").innerHTML = "";
              allFiles = [];


              const clientId = $('#clientId').val();
              loadFileList(clientId, currentUploadType);


              const modal1 = bootstrap.Modal.getInstance(document.getElementById('Modal3'));
              const modal2 = bootstrap.Modal.getInstance(document.getElementById('uploadModal'));
              if (modal1) modal1.hide();
              if (modal2) modal2.hide();
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Upload Failed',
              text: response.message
            });
          }
        },
        error: function(xhr) {
          $('#uploadLoader').hide();
          $('#uploadLoader1').hide();
          uploadButton.disabled = false;
          Swal.fire({
            icon: 'error',
            title: 'Error!',
            html: xhr.responseJSON?.message || xhr.responseText || 'An unexpected error occurred.'
          });
        }
      });

    }


  }


  $('#uploadModal').on('shown.bs.modal', function() {

    $('#fileList').empty();
    $('#fileUpload').val('');
    $('#fileUploadFirst').val('');
    $('#upload-first-screen').show();
    $('#full-upload-section').show();
    $('#uploadLoader').hide();
  });
  $('#Modal3').on('shown.bs.modal', function() {
    $('#fileList1').empty();
    $('#fileUpload').val('');
    $('#fileUploadFirst').val('');
    $('#upload-first-screen').show();
    $('#full-upload-section').show();
    $('#uploadLoader').hide();
  });



  function loadDoc(clientId, docType) {
    if (!clientId || !docType) return;
    currentUploadType = docType;
    loadFileList(clientId, docType);
  }

  function loadFileList(clientId, docType, callback) {
    const fileListContainer = $('#fileListUpload');
    const fileListContainer1 = $('#fileListUpload1');
    const uploadBtn = $('#fileSecond');
    const uploadBtn1 = $('#fileSecond1');

    const gstId = $('#gst_id').val();

    if (!fileListContainer.length || !fileListContainer1.length) {
      console.warn('One or both file list containers not found in DOM.');
      return;
    }

    fileListContainer.empty().show();
    fileListContainer1.empty().show();

    $.ajax({
      url: "<?php echo site_url('/fetchUploadedFiles') ?>",
      type: "POST",
      dataType: "json",
      data: {
        clientId: clientId,
        docType: docType,
        gstId: gstId
      },
      success: function(response) {

        const fileList = response?.files || [];

        const hasFiles = fileList.length > 0;
        uploadBtn.text(hasFiles ? 'Attach Now' : 'Attach Now');
        uploadBtn1.text(hasFiles ? 'Attach Now' : 'Attach Now');

        if (hasFiles) {

          const selectAllHtml = `
          <div class="form-check mb-2">
            <input class="form-check-input select-all" type="checkbox" onchange="toggleSelectAllFiles1(this)">
            <label class="form-check-label">Select All</label>
          </div>`;
          fileListContainer.append(selectAllHtml);
          fileListContainer1.append(selectAllHtml);
          fileList.forEach(file => {
            const fileName = file.name || 'Unnamed';
            const fileUrl = file.url || '#';
            const fileId = file.id || '';
            const fileIcon = getFilesIcon(fileName);
            const shortFileName = truncateFileNameUpload(fileName, 10);

            const fileHtml = `
            <div class="file-item mb-2 p-2 border rounded bg-light">
              
                <div class="d-flex align-items-center">
                  <input type="checkbox" class="file-checkbox1 me-2"
                    data-file-id="${fileId}"
                    data-file-url="${fileUrl}"
                    data-file-name="${fileName}"
                    data-file-type="${docType}"
                    data-file-client="${clientId}">
                  <i class="${fileIcon}" style="font-size: 20px; margin-right: 10px;"></i>
                  <a href="${fileUrl}" target="_blank" style="color: gray;">${shortFileName}</a>
                </div>
                <div class="file-actions d-flex gap-2">
                  <button type="button" class="btn btn-light btn-sm" title="Preview" onclick="previewFileDirect('${fileUrl}')">
                    <i class="bx bx-show icon_size"></i>
                  </button>
                  <a href="${fileUrl}" download="${fileName}" class="btn btn-light btn-sm" title="Download">
                    <i class="bx bx-download icon_size"></i>
                  </a>
                  <button type="button" class="btn btn-light btn-sm" title="Delete" onclick="deleteUploadedFile('${fileId}', '${clientId}', '${docType}')">
                    <i class="bx bx-trash-alt icon_size"></i>
                  </button>
                </div>
            
            </div>
             
          `;


            fileListContainer.append(fileHtml);
            fileListContainer1.append(fileHtml);
            $('#showOldButton').removeClass('d-none').addClass('d-block');
            $('#showOldButton1').removeClass('d-none').addClass('d-block');
          });
        } else {
          const noFileHtml = '<div class="text-muted">No files uploaded.</div>';
          fileListContainer.append(noFileHtml);
          fileListContainer1.append(noFileHtml);
          $('#showOldButton').removeClass('d-block').addClass('d-none');
          $('#showOldButton1').removeClass('d-block').addClass('d-none');
        }

        if (typeof callback === 'function') {
          callback();
        }
      },
      error: function(xhr, status, error) {
        console.error("Failed to load files:", error, xhr.responseText);
        const errorHtml = '<div class="text-danger">Failed to load uploaded files.</div>';
        fileListContainer.append(errorHtml);
        fileListContainer1.append(errorHtml);
        uploadBtn.text('Upload Files');
        uploadBtn1.text('Upload Files');
      }
    });
  }



  function deleteSelectedFiles() {
    const checkboxes = document.querySelectorAll(".file-select-checkbox:checked");

    if (checkboxes.length === 0) {
      Swal.fire("Please select at least one file to delete.");
      return;
    }

    Swal.fire({
      title: "Are you sure?",
      text: "Selected files will be removed.",
      icon: "warning",
      showCancelButton: true,
      confirmButtonText: "Yes, delete!",
      cancelButtonText: "Cancel"
    }).then((result) => {
      if (result.isConfirmed) {
        const uploadedFileIdsToRemove = [];

        checkboxes.forEach((checkbox) => {
          const fileId = checkbox.getAttribute("data-file-id");
          if (fileId) {
            uploadedFileIdsToRemove.push(fileId);
          }
        });


        checkboxes.forEach((checkbox) => {
          $(checkbox).closest(".file-item").remove();
        });

        Swal.fire("Deleted!", "Selected files have been removed.", "success");
      }
    });
  }

  function deleteSelectedFiles1() {
    const checkboxes = document.querySelectorAll(".file-checkbox1:checked");
    if (checkboxes.length === 0) {
      Swal.fire("Please select at least one file to delete.");
      return;
    }

    const fileIds = [];
    let clientId = null;
    let docType = null;

    checkboxes.forEach((checkbox) => {
      fileIds.push(checkbox.getAttribute("data-file-id"));
      if (!clientId) clientId = checkbox.getAttribute("data-file-client");
      if (!docType) docType = checkbox.getAttribute("data-file-type");
    });

    deleteUploadedFile(fileIds, clientId, docType);
  }







  function toggleSelectAllFiles1(source) {
    const checkboxes = document.querySelectorAll(".file-checkbox1");
    checkboxes.forEach(checkbox => {
      checkbox.checked = source.checked;
    });
  }



  function toggleSelectAllFiles(source) {
    const container = source.closest('.file-list') || document;
    const checkboxes = container.querySelectorAll('.file-select-checkbox');
    checkboxes.forEach(cb => cb.checked = source.checked);
  }


  function truncateFileNameUpload(name, maxLength = 10) {
    if (name.length <= maxLength) return name;
    const dotIndex = name.lastIndexOf('.');
    const extension = dotIndex > -1 ? name.substring(dotIndex) : '';
    const baseName = name.substring(0, dotIndex > -1 ? dotIndex : maxLength);
    return baseName.substring(0, maxLength) + '...' + extension;
  }

  function previewFileDirect(fileUrl) {
    if (fileUrl) {
      window.open(fileUrl, '_blank');
    } else {
      Swal.fire('Error', 'File URL is not available.', 'error');
    }
  }

  function getFilesIcon(fileName) {
    const ext = fileName.split('.').pop().toLowerCase();
    switch (ext) {
      case 'pdf':
        return 'bx bxs-file-pdf';
      case 'doc':
      case 'docx':
        return 'bx bxs-file-doc';
      case 'xls':
      case 'xlsx':
        return 'bx bxs-file';
      case 'jpg':
      case 'jpeg':
      case 'png':
      case 'gif':
        return 'bx bxs-file-image';
      default:
        return 'bx bxs-file';
    }
  }

  const deleteUploadedFileUrl = "<?= base_url('/deleteUploadedFiles') ?>";



  function deleteUploadedFile(fileIds, clientId, docType) {
    if (!Array.isArray(fileIds)) {
      fileIds = [fileIds];
    }

    console.log("Sending fileIds:", fileIds);

    Swal.fire({
      title: 'Are you sure?',
      text: "You won't be able to recover this file!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: deleteUploadedFileUrl,
          type: "POST",
          data: {
            fileIds: fileIds,
            clientId: clientId,
            docType: docType
          },
          traditional: true,
          dataType: 'json',
          success: function(response) {
            if (response.success) {
              Swal.fire('Deleted!', response.message || 'File(s) deleted.', 'success').then(() => {
                loadFileList(clientId, docType);
              });
            } else {
              Swal.fire('Error!', response.message || 'Failed to delete file(s).', 'error');
            }
          },
          error: function(xhr) {
            Swal.fire({
              icon: 'error',
              title: 'Server Error',
              html: `<pre>${xhr.responseText}</pre>`,
              customClass: {
                popup: 'text-start'
              }
            });
          }
        });
      }
    });
  }



  function toggleSelectAllFiles1(checkbox) {
    const checkboxes = document.querySelectorAll('.file-checkbox1');
    checkboxes.forEach(cb => cb.checked = checkbox.checked);
  }


  function downloadSelectedFiles() {
    const selectedFiles = [];

    $('.file-checkbox1:checked').each(function() {
      selectedFiles.push({
        fileName: $(this).data('file-name'),
        filePath: $(this).data('file-url')
      });
    });

    if (selectedFiles.length === 0) {
      Swal.fire('No files selected!', 'Please select at least one file.', 'warning');
      return;
    }

    $.ajax({
      url: '/createZipFromFiles',
      method: 'POST',
      contentType: 'application/json',
      data: JSON.stringify({
        files: selectedFiles
      }),
      success: function(response) {
        if (response.success && response.file) {
          const downloadUrl = `/serveZip/${encodeURIComponent(response.file)}`;
          window.location.href = downloadUrl;
        } else {
          Swal.fire('Error', response.message || 'Failed to create ZIP.', 'error');
        }
      },
      error: function(xhr) {
        Swal.fire('Error', xhr.responseText || 'Server error.', 'error');
      }
    });
  }




  function downloadSelectedNewFiles() {
    const zip = new JSZip();
    const selectedCheckboxes = document.querySelectorAll('.file-select-checkbox:checked');

    if (selectedCheckboxes.length === 0) {
      Swal.fire('No files selected', 'Please select at least one file to download.', 'warning');
      return;
    }

    selectedCheckboxes.forEach(cb => {
      const fileIndex = parseInt(cb.getAttribute('data-file-index'));
      const file = allFiles[fileIndex];
      if (file) {
        zip.file(file.name, file);
      }
    });

    zip.generateAsync({
        type: "blob"
      })
      .then(function(content) {
        const zipFileName = `files_${Date.now()}.zip`;
        const link = document.createElement("a");
        link.href = URL.createObjectURL(content);
        link.download = zipFileName;
        link.click();
      });
  }
</script>


<script>
  let choicesInstanceCategory = null;

  let choicesInstanceClass = null;

  let choicesInstanceSubCategory = null;

  let choicesInstanceIndustry = null;

  let choicesInstanceSegment = null;

  let choicesInstanceShareHaving = null;

  let choicesInstanceTypeCompany = null;


  function selectedClassOfCompany(classId) {
    console.log('classId:', classId);
    let selectClass = document.getElementById('classofCompany12');

    if (!selectClass) {
      console.warn('Select element not found');
      return;
    }

    
    if (choicesInstanceClass instanceof Choices) {
      choicesInstanceClass.destroy();

      const parent = selectClass.parentNode;
      const newSelectClass = selectClass.cloneNode(true);
      parent.replaceChild(newSelectClass, selectClass);
      selectClass = newSelectClass;
    }

    
    choicesInstanceClass = new Choices(selectClass, {
      placeholder: true,
      shouldSort: false,
      searchEnabled: true,
    });

    
    setTimeout(() => {
      const valueToSelect = String(classId).trim();
      const optionExists = [...selectClass.options].some(opt => opt.value === valueToSelect);
      console.log('Option exists:', optionExists);

      if (optionExists) {
        choicesInstanceClass.setChoiceByValue(valueToSelect);
      } else {
        console.warn('Value not found in dropdown:', valueToSelect);
      }
    }, 50);
  }


  function selectedCategory(categoryId) {
    let selectCat = document.getElementById('cateofCompany');

    
    if (choicesInstanceCategory instanceof Choices) {
      choicesInstanceCategory.destroy();

      
      const parent = selectCat.parentNode;
      const newSelect = selectCat.cloneNode(true);
      parent.replaceChild(newSelect, selectCat);
      selectCat = newSelect;
    }

  
    choicesInstanceCategory = new Choices(selectCat, {
      placeholder: true,
      shouldSort: false,
      searchEnabled: true,
    });

    
    choicesInstanceCategory.setChoiceByValue(categoryId);

  }



  function selectedSubCategory(subCategoryId) {
    let selectSubCat = document.getElementById('subCategory');

    if (choicesInstanceSubCategory instanceof Choices) {
      choicesInstanceSubCategory.destroy();

      
      const parent = selectSubCat.parentNode;
      const newSelectSubCategory = selectSubCat.cloneNode(true);
      parent.replaceChild(newSelectSubCategory, selectSubCat);
      selectSubCat = newSelectSubCategory;
    }

   
    choicesInstanceSubCategory = new Choices(selectSubCat, {
      placeholder: true,
      shouldSort: false,
      searchEnabled: true,
    });

    choicesInstanceSubCategory.setChoiceByValue(subCategoryId);

  }

  function selectedIndustry(industryId) {
    let selectIndustry = document.getElementById('typeofIndustry');

 
    if (choicesInstanceIndustry instanceof Choices) {
      choicesInstanceIndustry.destroy();

     
      const parent = selectIndustry.parentNode;
      const newSelectIndustry = selectIndustry.cloneNode(true);
      parent.replaceChild(newSelectIndustry, selectIndustry);
      selectIndustry = newSelectIndustry;
    }

    
    choicesInstanceIndustry = new Choices(selectIndustry, {
      placeholder: true,
      shouldSort: false,
      searchEnabled: true,
    });

    
    choicesInstanceIndustry.setChoiceByValue(industryId);

  }

  function selectedSegment(segmentId) {

    let selectSegment = document.getElementById('seqmentId');


    if (choicesInstanceSegment instanceof Choices) {
      choicesInstanceSegment.destroy();

      
      const parent = selectSegment.parentNode;
      const newSelectSegment = selectSegment.cloneNode(true);
      parent.replaceChild(newSelectSegment, selectSegment);
      selectSegment = newSelectSegment;
    }

    
    choicesInstanceSegment = new Choices(selectSegment, {
      placeholder: true,
      shouldSort: false,
      searchEnabled: true,
    });

    
    choicesInstanceSegment.setChoiceByValue(segmentId);

  }


  function selectedShareHaving(shareHavingId) {

    let selectShareHaving = document.getElementById('havingShare');

   
    if (choicesInstanceShareHaving instanceof Choices) {
      choicesInstanceShareHaving.destroy();

      
      const parent = selectShareHaving.parentNode;
      const newSelectShareHaving = selectShareHaving.cloneNode(true);
      parent.replaceChild(newSelectShareHaving, selectShareHaving);
      selectShareHaving = newSelectShareHaving;
    }

   
    choicesInstanceShareHaving = new Choices(selectShareHaving, {
      placeholder: true,
      shouldSort: false,
      searchEnabled: true,
    });

    
    choicesInstanceShareHaving.setChoiceByValue(shareHavingId);
  }

  function selectedTypeCompany(typeCompanyId) {

    let selectTypeCompany = document.getElementById('typeofCompany');

    
    if (choicesInstanceTypeCompany instanceof Choices) {
      choicesInstanceTypeCompany.destroy();

    
      const parent = selectTypeCompany.parentNode;
      const newSelectTypeCompany = selectTypeCompany.cloneNode(true);
      parent.replaceChild(newSelectTypeCompany, selectTypeCompany);
      selectTypeCompany = newSelectTypeCompany;
    }

    
    choicesInstanceTypeCompany = new Choices(selectTypeCompany, {
      placeholder: true,
      shouldSort: false,
      searchEnabled: true,
    });

    
    choicesInstanceTypeCompany.setChoiceByValue(typeCompanyId);
  }

  
</script>





<?= $this->endSection() ?>