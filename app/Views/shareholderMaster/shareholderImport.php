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
                                <h6><a style="color: #303651;" href="<?= base_url("/clientMaster") ?>">Data Center</a> / Shareholders Add </h6>
                            </div>

                            <div class="col-md-2">
                            </div>

                        </div>
              <div class="col-xxl-12">
                <!-- <h5 class="reduceGap">Card Header Tabs</h5> -->
                <div class="card">
                  <div class="card-header align-items-center d-flex">
                    <div class="flex-grow-1 oveflow-hidden">
                      <p class="text-muted text-truncates mb-0">Add Shareholder</p>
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
                          <a class="nav-link " data-bs-toggle="tab" href="#Address" role="tab">
                            <i class=" ri-chat-delete-line stepsvalidation"></i>Address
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




                          <form id="shareholderForm" method="post" enctype="multipart/form-data" action="">
                            <div class="row">
                              <div class="alert alert-danger d-none" id="alert-div"></div>

                              <!-- Nick Name -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label for="shm_nick_name" class="form-label">Nick Name</label>
                                  </div>
                                 <div class="col-md-8">
                                 <input type="text" name="shm_nick_name" placeholder="Nick Name" class="form-control input_color" id="shm_nick_name" value="<?= esc($shareholderData['dm_nick_name'])?>"  oninput="checkNickNameIsExist()">
                                  <p id="nickName-error" style="color: red; margin-top: 5px; margin-bottom: 0;"></p>
                                  </div>
                                  <div class="invalid-feedback"></div>
                                </div>
                              </div>

                              <!-- Name -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label for="shm_name" class="form-label">Name*</label>
                                  </div>
                                  <div class="col-md-8">
                                    <input type="text" name="shm_name" placeholder="Name"
                                      class="form-control input_color" value="<?= esc($shareholderData['dm_name'])?>" id="shm_name">
                                  </div>
                                </div>
                              </div>

                              <!-- Father's Name -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label for="shm_father_name" class="form-label">Father's Name</label>
                                  </div>
                                  <div class="col-md-8">
                                    <input type="text" name="shm_father_name" placeholder="Father's Name" class="form-control input_color" id="shm_father_name" value="<?= esc($shareholderData['dm_father_name'])?>">
                                  </div>
                                </div>
                              </div>

                              <!-- Mother's Name -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label for="shm_mother_name" class="form-label">Mother's Name</label>
                                  </div>
                                  <div class="col-md-8">
                                    <input type="text" name="shm_mother_name" placeholder="Mother's Name" class="form-control input_color" id="shm_mother_name" value="<?= esc($shareholderData['dm_mother_name'])?>">
                                  </div>
                                </div>
                              </div>

                              <!-- Spouse Name -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label for="shm_spouse_name" class="form-label">Spouse Name</label>
                                  </div>
                                  <div class="col-md-8">
                                    <input type="text" name="shm_spouse_name" placeholder="Spouse Name" class="form-control input_color" id="shm_spouse_name" value="<?= esc($shareholderData['dm_spouse_name'])?>">
                                  </div>
                                </div>
                              </div>

                              <!-- PAN -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label for="shm_pan" class="form-label">PAN</label>
                                  </div>
                                  <div class="col-md-4">
                                   <input type="text" name="shm_pan" class="form-control input_color" placeholder="AAAAA9999A" id="shm_pan" oninput="validateAllFormats()" maxlength="10" value="<?= esc($shareholderData['dm_pan'])?>">
                                   <p id="pan-error" style="color: red; margin-top: 5px; margin-bottom: 0;"></p>
                                  </div>
                                  <div class="col-md-4">
                                  <button type="button" class="btn btn-primary w-100" onclick="handleUploadButtonClick('pan_doc')"><img width="20px" src="<?= base_url(); ?>assets/images/up.png" alt=""></button><?= $this->include('partials/upload_file_director') ?></div>
                                </div>
                              </div>

                              <!-- Date of Birth -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label for="shm_dob" class="form-label">Date of Birth</label>
                                  </div>
                                   <div class="col-md-8">
                                   <input type="date" name="shm_dob" class="form-control input_color" id="shm_dob" onchange="setGuardianName();" value="<?= esc($shareholderData['dm_dob'])?>">
                                  </div>
                                </div>
                              </div>


                              <!-- guardian name -->
                              <div class="col-md-6 d-none">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label for="shm_guardian" class="form-label">Guardian Name</label>
                                  </div>
                                  <div class="col-md-8">
                                    <input type="text" name="shm_guardian" class="form-control input_color" id="shm_guardian" value="">
                                  </div>
                                </div>
                              </div>

                              <!-- guardian relationship -->
                              <div class="col-md-6 d-none">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label for="shm_relationship" class="form-label">Relationship with Guardian</label>
                                  </div>
                                  <div class="col-md-8">
                                    <input type="text" name="shm_relationship" class="form-control input_color" id="shm_relationship" value="">
                                  </div>
                                </div>
                              </div>

                              <!-- Passport No -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label for="shm_passport_no" class="form-label">Passport No</label>
                                  </div>
                                 <div class="col-md-4">
                                  <input type="text" name="shm_passport_no" placeholder="A1234567" class="form-control input_color" id="shm_passport_no" maxlength="10"  minlength="8" maxlength="8" pattern="[A-Z]{1}[0-9]{7}" oninput="validateAllFormats()" title="Passport number must be 1 uppercase letter followed" value="<?= esc($shareholderData['dm_passport_no'])?>"><p id="passport-error" style="color: red; margin-top: 5px; margin-bottom: 0;"></p></div>
                                  <div class="col-md-4">
                                   <button type="button" class="btn btn-primary w-100" onclick="handleUploadButtonClick('passport_doc')"><img width="20px" src="<?= base_url(); ?>assets/images/up.png" alt=""></button><?= $this->include('partials/upload_file_director') ?></div>
                                </div>
                              </div>

                              <!-- Contact No -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label for="mobile" class="form-label">Contact No</label>
                                  </div>
                                  <div class="col-md-8">
                                    <div class="input-group">
                                     <?php 
$selectedPhoneCode = isset($shareholderData['dm_country_code']) ? $shareholderData['dm_country_code'] : '91';
?>
<select name="shm_country_code" id="shm_country_code" class="form-select input_color" style="max-width: 120px;">
    <?php foreach ($countries as $country): ?>
        <option value="<?= $country['phonecode'] ?>" 
            <?= ($selectedPhoneCode == $country['phonecode']) ? 'selected' : '91' ?>>
            <?= $country['phonecode'] ?> (<?= $country['iso'] ?>)
        </option>
    <?php endforeach; ?>
</select>


                                     <input type="text" name="shm_contact_no" class="form-control input_color" placeholder="Mobile Number" id="shm_contact_no" minlength="10" maxlength="10" oninput="validateAllFormats();" value="<?= esc($shareholderData['dm_contact_no'])?>">
                                    </div>
                                  </div>
                                </div>
                              </div>

                              <!-- Email -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label for="shm_email" class="form-label">Email</label>
                                  </div>
                                  <div class="col-md-8">
                                    <input type="email" placeholder="Email" name="shm_email" class="form-control input_color" id="shm_email" oninput="validateAllFormats()" value="<?= esc($shareholderData['dm_email'])?>">
                                    <p id="email-error" style="color: red; margin-top: 5px; margin-bottom: 0;"></p>
                                  </div>
                                </div>
                              </div>

                              <!-- Nationality -->
<?php

?>
<div class="col-md-6"> 
    <div class="row align-items-center">
        <div class="col-md-4">
            <label for="shm_nationality" class="form-label">Nationality</label>
        </div>
        <div class="col-md-8">
            <select name="shm_nationality" class="form-control input_color" id="shm_nationality">
    <option value="">Select Nationality</option>
    <?php foreach ($countries as $country): ?>
        <option value="<?= $country['id'] ?>" <?= ($country['id'] === '99') ? 'selected' : '' ?>>
            <?= $country['name'] ?>
        </option>
    <?php endforeach; ?>
</select>
        </div>
    </div>
</div>

                              <!-- Residential Status -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label for="shm_category" class="form-label">Category</label>
                                  </div>
                                  <div class="col-md-8">
                                    <select name="shm_category" class="form-select input_color" id="shm_category"> 
                                     <option value="">Select Status</option>
                                     <option value="individual">Individual/Hindu Undivided Family</option>
                                     <option value="government">Government</option>
                                     <option value="insurance">Insurance Company</option>
                                      <option value="bank">Banks</option>
                                       <option value="financial_institution">Financial Institution</option>
                                       <option value="fii">Foreign Institutional Investor</option>
                                       <option value="mutual_fund">Mutual Fund</option>
                                       <option value="venture_capital">Venture Capital</option>
                                       <option value="body_corporate">Body Corporate (Not Mentioned Above)</option>
                                       <option value="others">Others</option>
                                      </select>

                                  </div>
                                </div>
                              </div>

                                  <!-- If Individual/HUF -->
<div id="individual_section" class="col-md-6 reduceGap" style="display: none;">
    <div class="row align-items-center">
        <div class="col-md-4">
            <label for="shm_if_individual" class="form-label">If Individual/HUF</label>
        </div>
        <div class="col-md-8">
            <select name="shm_if_individual" class="form-select input_color" id="shm_if_individual">
                <option value="">Select Status</option>
                <option value="Indian">Indian</option>
                <option value="Non-Resident">Non-Resident Indian (NRI)</option>
                <option value="Foreigner">Foreign National (Other than NRI)</option>
            </select>
        </div>
    </div>
</div>

<!-- If Government -->
<div id="government_section" class="col-md-6 reduceGap" style="display: none;">
    <div class="row align-items-center">
        <div class="col-md-4">
            <label for="shm_if_government" class="form-label">If Government</label>
        </div>
        <div class="col-md-8">
            <select name="shm_if_government" class="form-select input_color" id="shm_if_government">
                <option value="">Select Status</option>
                <option value="Central">Central Government</option>
                <option value="State">State Government</option>
                <option value="Companies">Government Companies</option>
            </select>
        </div>
    </div>
</div>



                              <!-- Residential Status -->
                              <div class="col-md-6">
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
                                 <!-- Gander -->
                             <div class="col-md-6 reduceGap mb-3">
  <div class="row align-items-center">
    <div class="col-md-4">
      <label for="residential" class="form-label">Gender</label>
    </div>
    <div class="col-md-8">
      <select name="shm_gender" class="form-select input_color">
        <option value="" disabled selected>Select Gender</option>
        <option value="Male" <?= ($shareholderData['dm_gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
        <option value="Female" <?= ($shareholderData['dm_gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
        <option value="Other" <?= ($shareholderData['dm_gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
      </select>
      <div class="invalid-feedback"></div>
    </div>
  </div>
</div>


                              <!-- Residential Status -->
                              <div class="col-md-6 reduceGap mb-3">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label for="residential" class="form-label">Residential
                                      Status</label>
                                  </div>
                                  <div class="col-md-8">
                                   <select name="dm_resedential_status" class="form-select input_color" id="shm_resedential_status"> 
  <option value="" disabled selected>Select Status</option>
  <option value="Resident in India" <?= ($shareholderData['dm_resedential_status'] == 'Resident in India') ? 'selected' : '' ?>>
    Resident in India
  </option>
  <option value="Non-Resident in India" <?= ($shareholderData['dm_resedential_status'] == 'Non-Resident in India') ? 'selected' : '' ?>>
    Non-Resident in India
  </option>
  <option value="Foreigner" <?= ($shareholderData['dm_resedential_status'] == 'Foreigner') ? 'selected' : '' ?>>
    Foreigner
  </option>
</select>
                                    <div class="invalid-feedback"></div>
                                  </div>
                                </div>
                              </div>

                              <!-- Place of Birth -->
                              <div class="col-md-6 reduceGap mb-3">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label for="shm_plc_birth" class="form-label">Place of Birth</label>
                                  </div>
                                  <div class="col-md-8">
                                    <input type="text" name="shm_plc_birth" class="form-control input_color" placeholder="Place of Birth" id="shm_plc_birth" value="<?= esc($shareholderData['dm_plc_of_birth'])?>">
                                    <div class="invalid-feedback"></div>
                                  </div>
                                </div>
                              </div>

                              <!-- Occupation -->
                              <div class="col-md-6 reduceGap mb-3">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label for="shm_occu" class="form-label">Occupation</label>
                                  </div>
                                  <div class="col-md-8">
                                    <input type="text" name="shm_occu" class="form-control input_color" placeholder="Occupation" id="shm_occu" value="<?= esc($shareholderData['dm_occu'])?>">
                                    <div class="invalid-feedback"></div>
                                  </div>
                                </div>
                              </div>

                              <!-- Boardering Country -->
                              <div class="col-md-6 reduceGap">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label for="shm_boarding" class="form-label">Boardering
                                      Country</label>
                                  </div>
                                  <div class="col-md-8">
                                    <input type="text" name="shm_boardering" class="form-control input_color" placeholder="Boardering Country" id="shm_boardering" value="<?= esc($shareholderData['dm_boarding'])?>">
                                    <div class="invalid-feedback"></div>
                                  </div>
                                </div>
                              </div>


                              <!--  Driving Licence -->
                              <div class="col-md-6 reduceGap mb-3">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label for="shm_dl" class="form-label">Driving Licence</label>
                                  </div>
                                  <div class="col-md-4">
                                    <input type="text" placeholder="Driving Licence"
                                      class="form-control input_color" name="shm_dl" id="shm_dl" value="<?= esc($shareholderData['dm_dl'])?>">
                                  </div>
                                   <div class="col-md-4">
                                  <button type="button" class="btn btn-primary w-100" onclick="handleUploadButtonClick('dl_doc')"><img width="20px" src="<?= base_url(); ?>assets/images/up.png" alt=""></button><?= $this->include('partials/upload_file_director') ?></div>
                                </div>
                              </div>

                              <!-- Voter Card -->
                              <div class="col-md-6 reduceGap mb-3">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label for="shm_voter" class="form-label">Voter Card</label>
                                  </div>
                                  <div class="col-md-4">
                                    <input type="text" placeholder="Voter Card"
                                      class="form-control input_color" name="shm_voter" id="shm_voter" value="<?= esc($shareholderData['dm_voter_card'])?>">
                                  </div>
                                   <div class="col-md-4">
                                  <button type="button" class="btn btn-primary w-100" onclick="handleUploadButtonClick('voter_doc')"><img width="20px" src="<?= base_url(); ?>assets/images/up.png" alt=""></button><?= $this->include('partials/upload_file_director') ?></div>
                                </div>
                              </div>





                              <!-- Aadhar Card -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label for="shm_aadhar_card" class="form-label">Aadhar Card</label>
                                  </div>
                                 <div class="col-md-4">
                                  <input type="text" name="shm_aadhar_card" placeholder="Aadhar Card No" class="form-control input_color" id="shm_aadhar_card" oninput="validateAllFormats()" maxlength="12" value="<?= esc($shareholderData['dm_aadhar_card'])?>">
                                   <p id="aadhar-error" style="color: red; margin-top: 5px; margin-bottom: 0;"></p>
                                   </div>
                                  <div class="col-md-4">
                                  <button type="button" class="btn btn-primary w-100" onclick="handleUploadButtonClick('aadhar_doc')"><img width="20px" src="<?= base_url(); ?>assets/images/up.png" alt=""></button><?= $this->include('partials/upload_file_director') ?></div>
                                </div>
                              </div>

                              <!-- Photo -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label for="shm_photo_path" class="form-label">Photo</label>
                                  </div>
                                  <div class="col-md-4">
                                  <button type="button" class="btn btn-primary w-100" onclick="handleUploadButtonClick('photo_doc')"><img width="20px" src="<?= base_url(); ?>assets/images/up.png" alt=""></button><?= $this->include('partials/upload_file_director') ?></div>
                                </div>
                              </div>
                              
                               <!-- Specimen Signature -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label for="shm_signature_path" class="form-label">Specimen Signature</label>
                                  </div>
                                  <div class="col-md-4">
                                  <button type="button" class="btn btn-primary w-100" onclick="handleUploadButtonClick('signature_doc')"><img width="20px" src="<?= base_url(); ?>assets/images/up.png" alt=""></button><?= $this->include('partials/upload_file_director') ?></div>
                                </div>
                              </div>
                             

                              <div class="col-md-12 mt-3 mb-3">
                                <div class="row align-items-center">
                                  <div class="col-md-2">
                                    <label for="demat_add_type" class="form-label">Details of Demat Nos.</label>
                                  </div>
                                  <div class="col-md-2">
                                    <select class="form-select input_color" id="demat_add_type" name="demat_add_type"
                                      onchange="setAddDematButtonText()">
                                      <option value="">Select Brokers Name</option>
                <?php foreach ($brokerData as $data) : ?>
                    <option value="<?= $data['broker_id']; ?>" data-name="<?= htmlspecialchars($data['broker_name']); ?>">
    <?= htmlspecialchars($data['broker_name']); ?>
</option>

                <?php endforeach; ?>
                                    </select>
                                  </div>
                                  <div class="col-md-2">
                                    <input type="text" class="form-control mt-2" id="demat_input_value"
                                      placeholder="Enter value">
                                  </div>
                                  <div class="col-md-3">
                                    <button type="button" class="btn btn-info" id="addDematBtn" onclick="addDematToSession()">Add</button>
                                  </div>
                                </div>

                              </div>


                              <div class="col-md-12">
                                <div class="row align-items-center">
                                  <div class="col-md-2"></div>
                                  <div class="col-md-5" id="dematList" class="mt-3"></div>
                                </div>
                              </div>


                              <!-- Submit Buttons -->
                              <hr>
                              <div class="col-lg-12 mt-3 mb-3">
                                <div class="text-center">
                                  <input type="hidden" name="inserted_id" id="inserted_id" value="" >
                                  <button type="submit" id="saveBtn" class="btn btn-primary">Save</button>
                                  
                                </div>
                              </div>
                            </div>
                          </form>


                        </div>
                      </div>
                      <div class="tab-pane" id="Address" role="tabpanel">
                        <div class="table-responsive table-card mb-1">
                          <button type="button" class="btn btn-primary float-end mx-4 my-3" data-bs-toggle="modal"
                            data-bs-target="#composemodal"><i data-feather="plus-circle"
                              class="icon-xs me-1 icon-dual-light"></i>Add</button>
                        </div>



                        <div class="row">
                          <table class="account-table table table-bordered" id="customerTable">
                            <thead class="table-white">
                              <tr>
                                <th data-sort="customer_name">Address-1</th>
                                <th data-sort="email">Address-2</th>
                                <th data-sort="phone">Address-3</th>
                                <th data-sort="date">State</th>
                                <th data-sort="status">Pin Code</th>
                              </tr>
                            </thead>
                            <tbody class="list_shareholder">
                              
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div><!-- end card-body -->
              </div><!-- end card -->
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
                                        
                                            <div class="row">
                                                <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php elseif (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

                                            </div>

                                            <div class="table-responsive table-card mt-3 mb-1">
    <table class="table align-middle account-table table-nowrap" id="customerTable">
        <thead class="table-light">
            <tr>
                <th scope="col" style="width: 50px;">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="checkAll" value="option">
                    </div>
                </th>
                <th class="sort" data-sort="customer_name">Nick Name</th>
                <th class="sort" data-sort="email">Name</th>
                <th class="sort" data-sort="phone">DOB</th>
                <th class="sort" data-sort="date">PAN</th>
                <th class="sort" data-sort="status">Passport</th>
                <th class="sort" data-sort="status">Mobile</th>
                <th class="sort" data-sort="status">Email</th>
                <th class="sort" data-sort="action">Action</th>
            </tr>
        </thead>
        <tbody class="mb-5">
            <?php if (!empty($shareholderDataAll)): ?>
                <?php foreach ($shareholderDataAll as $data): ?>
                    <tr>
                        <th scope="row">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="chk_child" value="option1">
                            </div>
                        </th>

                        <td><?= esc($data['shm_nick_name']) ?></td>
                        <td><?= esc($data['shm_name']) ?></td>
                        <td><?= date('d/m/Y', strtotime($data['shm_dob'])) ?></td>
                        <td><?= esc($data['shm_pan']) ?></td>
                        <td><?= esc($data['shm_passport_no']) ?></td>
                        <td><?= esc($data['shm_contact_no']) ?></td>
                        <td><?= esc($data['shm_email']) ?></td>

                        <td>
                                                                    <div class="dropdown">
                                                                        <a href="#" role="button" data-bs-toggle="dropdown">
                                                                            <img width="30px" src="<?= base_url('assets/images/menu.png') ?>" alt="">
                                                                        </a>
                                                                        <ul class="dropdown-menu mb-5" style="overflow: scroll;">
                                                                            <li><a class="dropdown-item" href="<?= base_url('/shareholderEditDetails/' . $data['shm_id']) ?>">Edit</a></li>
                                                                            <li>
                                                                                <a class="dropdown-item delete-transaction" href="<?= base_url('/deleteShareholder/' . $data['shm_id']) ?>">
                                                                                    Delete
                                                                                </a>
                                                                            </li>

                                                                        </ul>
                                                                    </div>
                                                                </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9" class="text-center">No shareholders found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="noresult" style="display: none">
        <div class="text-center">
            <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop" colors="primary:#121331,secondary:#08a88a" style="width:75px;height:75px"></lord-icon>
            <h5 class="mt-2">Sorry! No Result Found</h5>
            <p class="text-muted mb-0">We've searched more than 150+ Orders but did not find any for your search.</p>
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
            </div>
          </div> <!-- end .h-100-->
        </div> <!-- end col -->
      </div>
    </div>
    <!-- container-fluid -->
  </div>


  <!--Address popup -->
  <div class="modal fade mt-3" id="composemodal" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header p-3 bg-light">
          <h5 class="modal-title" id="composemodalTitle">New Message</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
         
            <input type="hidden" id="dm_id" name="dm_id"> <!-- Hidden input for dm_id -->

            <div class="row">
              <!-- Address Type Dropdown -->
              <div class="col-md-6 reduceGap mb-3">
                <div class="row align-items-center">
                  <div class="col-md-4">
                    <label for="address_type" class="form-label">Address Type</label>
                  </div>
                  <div class="col-md-8">
                    <select name="address_type" id="address_type" class="form-select" required>
                      <option value="">Select Address Type</option>
                        <?php foreach ($addressTypes as $type): ?>
                            <option value="<?= $type['type_id'] ?>" <?= old('address_type') == $type['type_id'] ? 'selected' : '' ?>>
                                <?= $type['type_name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                  </div>
                </div>
              </div>

              <!-- Address-1 Field -->
              <div class="col-md-6 reduceGap mb-3">
                <div class="row align-items-center">
                  <div class="col-md-4">
                    <label for="da_add_1" class="form-label">Address-1</label>
                  </div>
                  <div class="col-md-8">
                    <input type="text" class="form-control" id="da_add_1" name="da_add_1" placeholder="Enter Address-1"
                      value="">
                  </div>
                </div>
              </div>

              <!-- Address-2 Field -->
              <div class="col-md-6 reduceGap mb-3">
                <div class="row align-items-center">
                  <div class="col-md-4">
                    <label for="da_add_2" class="form-label">Address-2</label>
                  </div>
                  <div class="col-md-8">
                    <input type="text" class="form-control" id="da_add_2" name="da_add_2" placeholder="Enter Address-2"
                      value="">
                  </div>
                </div>
              </div>

              <!-- Address-3 Field -->
              <div class="col-md-6 reduceGap mb-3">
                <div class="row align-items-center">
                  <div class="col-md-4">
                    <label for="da_add_3" class="form-label">Address-3</label>
                  </div>
                  <div class="col-md-8">
                    <input type="text" class="form-control" id="da_add_3" name="da_add_3" placeholder="Enter Address-3">
                  </div>
                </div>
              </div>

              <!-- State -->
              <div class="col-md-6 reduceGap mb-3">
                <div class="row align-items-center">
                  <div class="col-md-4">
                    <label for="da_state" class="form-label">State</label>
                  </div>
                  <div class="col-md-8">
                    <input type="text" class="form-control" id="da_state" name="da_state" placeholder="Enter State">
                  </div>
                </div>
              </div>

              <!-- Pin Code -->
              <div class="col-md-6 reduceGap mb-3">
                <div class="row align-items-center">
                  <div class="col-md-4">
                    <label for="da_pin_code" class="form-label">Pin Code</label>
                  </div>
                  <div class="col-md-8">
                    <input type="text" class="form-control" id="da_pin_code" name="da_pin_code"
                      placeholder="Enter Pin Code">
                  </div>
                </div>
              </div>

              <!-- Active Date -->
              <div class="col-md-6 reduceGap mb-3">
                <div class="row align-items-center">
                  <div class="col-md-4">
                    <label for="da_active_date" class="form-label">Active Date</label>
                  </div>
                  <div class="col-md-8">
                    <input type="date" class="form-control" id="da_active_date" name="da_active_date">
                  </div>
                </div>
              </div>

              <!-- Address Type (Home/Office/Other) -->
              <div class="col-md-6 reduceGap mb-3">
                <div class="row align-items-center">
                  <div class="col-md-4">
                    <label for="da_set_add_type" class="form-label">Address Type</label>
                  </div>
                  <div class="col-md-8">
                    <select class="form-control" id="da_set_add_type" name="da_set_add_type">
                      <option value="home">Home</option>
                      <option value="office">Office</option>
                      <option value="other">Other</option>
                    </select>
                  </div>
                </div>
              </div>

              <!-- Error Message -->
              <div class="col-md-12 reduceGap">
                <div id="errorAddressAlert" class="alert alert-danger d-none"></div>
              </div>

              <!-- Buttons -->
              <div class="col-md-12 text-end">
                <button type="button" class="btn btn-success" onclick="saveAddDetails()">Save Address</button>
                <button type="button" class="btn btn-ghost-danger" data-bs-dismiss="modal">Cancel</button>
              </div>
            </div>

        </div>
      </div>
    </div>
  </div>

<script>


document.addEventListener('DOMContentLoaded', function () {
    const categorySelect = document.getElementById('shm_category');
    const individualSection = document.getElementById('individual_section');
    const governmentSection = document.getElementById('government_section');

    function toggleSections() {
        const selectedValue = categorySelect.value;

        // Hide both by default
        individualSection.style.display = 'none';
        governmentSection.style.display = 'none';

        if (selectedValue === 'individual') {
            individualSection.style.display = 'block';
        } else if (selectedValue === 'government') {
            governmentSection.style.display = 'block';
        }
    }

    categorySelect.addEventListener('change', toggleSections);

    // Initial check
    toggleSections();
});














$(document).ready(function () {

    $('#shareholderForm').submit(function (event) {
        event.preventDefault(); // Prevent default form submission

        let formData = new FormData(this); // Get form data

        $.ajax({
            url: "<?= base_url('/shareholderSave') ?>",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            dataType: "json",
            beforeSend: function () {
                // Clear previous errors
                $('.invalid-feedback').text('');
                $('.is-invalid').removeClass('is-invalid');

                // Disable submit button and show loading state
                $('#shareholderForm button[type="submit"]').prop('disabled', true).html(
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...'
                );
            },
            success: function (response) {
                if (response.status === 'error') {

                    // Show general error message if available
                    if (response.message) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message,
                            confirmButtonText: 'OK'
                        });
                    }

                    // Show field-level validation errors
                    if (response.errors) {
                        $.each(response.errors, function (field, message) {
                            const input = $('[name="' + field + '"]');
                            input.addClass('is-invalid');

                            // Try finding .invalid-feedback next to or near the input
                            let feedback = input.siblings('.invalid-feedback');
                            if (feedback.length === 0) {
                                feedback = input.closest('.form-group, .col-md-8, .col').find('.invalid-feedback');
                            }
                            feedback.text(message);
                        });
                    }

                    // Re-enable submit button
                    $('#shareholderForm button[type="submit"]').prop('disabled', false).html('Save');
                    return;
                }

                if (response.status === 'success') {
                    // Disable fields after success
                    $('#shm_nick_name').prop('disabled', true);
                    $('#shm_name').prop('disabled', true);
                    $('#inserted_id').val(response.inserted_id);

                    Swal.fire({
                        icon: 'success',
                        title: 'Shareholder added successfully!',
                        text: 'Now you can upload documents.',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "<?= base_url('/shoreholderSearch') ?>";
                        }
                    });

                    $('#shareholderForm button[type="submit"]').prop('disabled', true).html('Submit');
                }
            },
            error: function (xhr) {
                let errorMsg = 'Something went wrong! Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: errorMsg,
                    confirmButtonText: 'OK'
                });

                $('#shareholderForm button[type="submit"]').prop('disabled', false).html('Save');
            },
            complete: function () {
                // Final safety: ensure button is re-enabled
                $('#shareholderForm button[type="submit"]').prop('disabled', false).html('Save');
            }
        });
    });

    // Enable/Disable input fields based on dropdowns
    function toggleDetailsField(selectElement, inputElement) {
        if ($(selectElement).val() === '0') {
            $(inputElement).prop('disabled', true).val('');
        } else {
            $(inputElement).prop('disabled', false);
        }
    }

    // Initialize toggle on page load
    toggleDetailsField('#shm_dif_benefical_owner', '#shm_dif_benefical_details');
    toggleDetailsField('#shm_dif_mandate_owner', '#shm_dif_mandate_details');

    // Bind change events
    $('#shm_dif_benefical_owner').change(function () {
        toggleDetailsField(this, '#shm_dif_benefical_details');
    });

    $('#shm_dif_mandate_owner').change(function () {
        toggleDetailsField(this, '#shm_dif_mandate_details');
    });
});



function validateAllFormats() {

  const panInput = document.getElementById('shm_pan');
  const panError = document.getElementById('pan-error');

  const aadharInput = document.getElementById('shm_aadhar_card');
  const aadharError = document.getElementById('aadhar-error');

  const emailInput = document.getElementById('shm_email');
  const emailError = document.getElementById('email-error');

  const mobileInput = document.getElementById('shm_contact_no');
  const mobileError = document.getElementById('mobile-error');

  const passportInput = document.getElementById('shm_passport_no');
        const passportError = document.getElementById('passport-error');

  const submitBtn = document.getElementById('saveBtn');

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

  // ================= AADHAR VALIDATION =================
const aadhar = aadharInput.value.trim();
aadharError.textContent = "";

if (aadhar !== "") {
    const aadharPattern = /^[0-9]{12}$/;
    if (!aadharPattern.test(aadhar)) {
      aadharError.textContent = "Invalid Aadhar format. Aadhar must be exactly 12 digits.";
      isValid = false;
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

// ================= PASSPORT VALIDATION =================
        const passport = passportInput.value.toUpperCase().trim();
        passportInput.value = passport;
        passportError.textContent = "";

        if (passport !== "") {
            const passportPattern = /^[A-Z]{1}[0-9]{7}$/;
            if (!passportPattern.test(passport)) {
                passportError.textContent = "Invalid Passport format. Use: A1234567";
                isValid = false;
            }
        }
  // ================= SUBMIT BUTTON =================
submitBtn.disabled = !isValid;
}


function checkNickNameIsExist() {
    const nickName = document.getElementById('shm_nick_name').value.trim();
    
    $.ajax({
        url: "<?= base_url('/checkShareholderNickName') ?>",
        type: "POST",
        data: {
            dm_nick_name: nickName,
            <?= csrf_token() ?>: "<?= csrf_hash() ?>"
        },
        dataType: "json",
        beforeSend: function() {
            // Optional: Show loading indicator
        },
        success: function(response) {
            if (response.status === 'error') {
                $('#nickName-error').text(response.message);
            } else {
                $('#nickName-error').text('');
            }
        },
        error: function(xhr) {
            $('#nickName-error').text('Error checking nickname. Try again.');
        }
    });
}

function setGuardianName() {
    const dobInput = document.getElementById('shm_dob');
    const guardianField = document.getElementById('shm_guardian').closest('.col-md-6.reduceGap');
    const guardianRelationshipField = document.getElementById('shm_relationship').closest('.col-md-6.reduceGap');
    
    if (!dobInput.value) {
        guardianField.classList.add('d-none');
        return;
    }

    // Calculate age
    const dob = new Date(dobInput.value);
    const today = new Date();
    let age = today.getFullYear() - dob.getFullYear();
    const monthDiff = today.getMonth() - dob.getMonth();
    
    // Adjust age if birthday hasn't occurred yet this year
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) {
        age--;
    }

    // Show/hide guardian field based on age
    if (age < 18) {
        guardianField.classList.remove('d-none');
        guardianRelationshipField.classList.remove('d-none');
    } else {
        guardianField.classList.add('d-none');
        document.getElementById('shm_guardian').value = ''; // Clear guardian name if hidden
        guardianRelationshipField.classList.add('d-none');
        document.getElementById('shm_relationship').value = '';
    }
}


function setAddDematButtonText() {
        const selectedValue = document.getElementById('demat_add_type').value;
        const buttonText = selectedValue ? `Add ${selectedValue}` : 'Add';
        document.getElementById('addDematBtn').textContent = buttonText;
        
        // Update placeholder based on selection
        const inputField = document.getElementById('demat_input_value');
        inputField.placeholder = selectedValue === 'Broker' 
            ? 'Enter broker name...' 
            : 'Enter demat number...';
    }

   async function addDematToSession() {
        const type = document.getElementById('demat_add_type').value;
        const value = document.getElementById('demat_input_value').value.trim();
        
        // Validate inputs
        if (!type) {
            alert('Please select a type (Broker or Demat Nos.)');
            return;
        }
        
        if (!value) {
            alert(`Please enter ${type === 'Broker' ? 'broker name' : 'demat number'}`);
            return;
        }
        
        if (type === 'Demat Nos' && !/^\d+$/.test(value)) {
            alert('Demat number should contain only digits');
            return;
        }

        // Prepare data for server
        const data = {
            type: type,
            value: value
        };

        try {
            // Save to session via AJAX
            const response = await fetch('/saveDematToSession', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (response.ok && result.success) {
                // Clear input field
                document.getElementById('demat_input_value').value = '';
                
                // Refresh the displayed list
                refreshDematList();
            } else {
                throw new Error(result.message || 'Failed to save data');
            }
        } catch (error) {
            alert(error.message || 'An error occurred while saving');
            console.error('Error:', error);
        }
    }

    
    async function refreshDematList() {
    try {
        const response = await fetch('/getDematFromSession');
        const result = await response.json();
        
        console.log("API Response:", result); // Debugging line
        
        const dematList = document.getElementById('dematList');
        dematList.innerHTML = '';
        
        if (result.success && result.data && result.data.length > 0) {
            const listGroup = document.createElement('div');
            listGroup.className = 'list-group';
            
            result.data.forEach((item, index) => {
                const listItem = document.createElement('div');
                listItem.className = 'list-group-item d-flex justify-content-between align-items-center';
                listItem.innerHTML = `
                    <span>${index + 1}. ${item.type}: ${item.value}</span>
                    <button type="button" class="btn btn-sm btn-danger" 
                            onclick="removeDemat('${item.type.replace(/'/g, "\\'")}', '${item.value.replace(/'/g, "\\'")}')">
                        ×
                    </button>
                `;
                listGroup.appendChild(listItem);
            });
            
            dematList.appendChild(listGroup);
        } else {
            dematList.innerHTML = '<div class="alert alert-info">No demat entries added yet</div>';
        }
    } catch (error) {
        console.error('Error:', error);
        document.getElementById('dematList').innerHTML = `
            <div class="alert alert-danger">
                Error loading data. Please try again.
            </div>
        `;
    }
}

    async function removeDemat(type, value) {
    // Show confirmation dialog
    const confirmation = await Swal.fire({
        title: 'Are you sure?',
        text: `You are about to remove ${type}: ${value}`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, remove it!'
    });

    // If user confirmed deletion
    if (confirmation.isConfirmed) {
        try {
            // Show loading indicator
            Swal.fire({
                title: 'Processing...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Send delete request
            const response = await fetch('/removeDematFromSession', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ 
                    type: type, 
                    value: value,
                    // Add CSRF token if needed
                    // [csrfName]: [csrfToken] 
                })
            });

            const result = await response.json();

            if (response.ok && result.success) {
                // Show success message
                await Swal.fire({
                    icon: 'success',
                    title: 'Deleted!',
                    text: `${type} entry has been removed.`,
                    timer: 1500,
                    showConfirmButton: false
                });
                
                // Refresh the list
                refreshDematList();
            } else {
                throw new Error(result.message || 'Failed to remove item');
            }
        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: error.message || 'An error occurred while removing'
            });
            console.error('Error:', error);
        }
    }
}

    // Load existing demat entries when page loads
    document.addEventListener('DOMContentLoaded', refreshDematList);


function saveAddDetails() {
  let formData = {
    dm_id: $('#inserted_id').val(),
    da_add_type: $('#address_type').val(),
    da_add_1: $('#da_add_1').val(),
    da_add_2: $('#da_add_2').val(),
    da_add_3: $('#da_add_3').val(),
    da_state: $('#da_state').val(),
    da_pin_code: $('#da_pin_code').val(),
    da_active_date: $('#da_active_date').val(),
    da_set_add_type: $('#da_set_add_type').val(),
  };

  if (!formData.da_add_1 || !formData.da_state || !formData.da_pin_code) {
    Swal.fire({
      icon: 'warning',
      title: 'Validation Error',
      text: 'Address 1, State, and Pin Code are required fields.',
    });
    return;
  }

  if (!formData.dm_id) {
    Swal.fire({
      icon: 'warning',
      title: 'Validation Error',
      text: 'Please select at Shareholder After Save Address.',
    });
    return;
  }

  

  $.ajax({
    url: "<?= site_url('/addShareholderAddress') ?>",
    type: "POST",
    dataType: "json",
    data: formData,
    success: function(response) {
      if (response.status === 'success') {
        $('#composemodal').modal('hide');

        Swal.fire({
          icon: 'success',
          title: 'Saved!',
          text: response.message || 'Address Saved Successfully.',
          timer: 1500,
          showConfirmButton: false
        }).then(() => {
          // Optional: call a function to reload address list without page reload
          if (response.insert_id) {
            showShareholderAddress(response.sa_id);
          }

          // Optional: if a full reload is needed
          //location.reload();
        });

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



function showShareholderAddress(sa_id) {
  $.ajax({
    url: "<?php echo site_url('/showShareholderAddress') ?>",
    type: "POST",
    data: { sa_id: sa_id },
    dataType: "json", // Make sure JSON is expected
    success: function (response) {
      console.log("Received response:", response);

      const list = document.getElementById("addressList");
      if (!list) {
        console.error("Element with ID 'addressList' not found.");
        return;
      }

      list.innerHTML = ''; // Clear table body

      if (response.success && Array.isArray(response.data) && response.data.length > 0) {
        response.data.forEach(function (item) {
          const row = `
            <tr>
              <td>${item.da_add_1 || ''}</td>
              <td>${item.da_add_2 || ''}</td>
              <td>${item.da_add_3 || ''}</td>
              <td>${item.da_state || ''}</td>
              <td>${item.da_pin_code || ''}</td>
            </tr>
          `;
          list.insertAdjacentHTML('beforeend', row);
        });
      } else {
        list.innerHTML = `<tr><td colspan="5" class="text-center">No address data found.</td></tr>`;
      }
    },
    error: function (xhr) {
      console.error("Error response:", xhr);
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
























// Upload Document

let allFiles = [];
let currentUploadType = "";

// --- On Page Load ---
document.addEventListener("DOMContentLoaded", function () {
  const uploadModal = document.getElementById("uploadModal");
  const fileInput = document.getElementById("fileUpload");
  const fileList = document.getElementById("fileList");

  uploadModal.addEventListener("hidden.bs.modal", resetUploadModal);

  fileInput.addEventListener("change", () => {
    addFiles(Array.from(fileInput.files));
    fileInput.value = "";
  });

  document.addEventListener("paste", function (event) {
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
});

function addFiles(newFiles) {
  const existingFileNames = allFiles.map(f => f.name);
  newFiles.forEach(file => {
    if (!existingFileNames.includes(file.name)) allFiles.push(file);
  });
  renderFileList();
}

  function renderFileList() {
  const fileList = document.querySelectorAll('#fileList'); // Use '.file-list' if multiple containers

  fileList.forEach(container => {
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
        $('#hide_button').css('display', 'block');
      });

    } else {
      container.insertAdjacentHTML("beforeend", `<div class="text-muted">No files selected.</div>`);
    }
  });

  // Toggle buttons based on files
  if (allFiles.length === 0) {
    $('#showNewButton').removeClass('d-block').addClass('d-none');
    $('#showNewButtonss').removeClass('d-block').addClass('d-none');
   
  } else {
    $('#showNewButton').removeClass('d-none').addClass('d-block');
    $('#showNewButtonss').removeClass('d-none').addClass('d-block');
  }
}

function deleteNewFileAll() {
  if (allFiles.length === 0) return;

  Swal.fire({
    title: 'Are you sure?',
    text: "This will remove all selected files.",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes, delete all',
    cancelButtonText: 'Cancel'
  }).then((result) => {
    if (result.isConfirmed) {
      allFiles.length = 0;
      renderFileList();
      Swal.fire('Deleted!', 'All files have been removed.', 'success');
    }
  });
}



function truncateFileName(name, maxLength) {
  if (name.length <= maxLength) return name;
  const ext = name.split('.').pop();
  const base = name.substring(0, name.length - ext.length - 1);
  return base.substring(0, maxLength) + '...' + ext;
}

function getFilesIcon(fileName) {
  const ext = fileName.split('.').pop().toLowerCase();
  if (["jpg", "jpeg", "png", "gif"].includes(ext)) return "bx bxs-file-image";
  if (["pdf"].includes(ext)) return "bx bxs-file-pdf";
  if (["doc", "docx"].includes(ext)) return "bx bxs-file-doc";
  return "bx bxs-file";
}

function previewFile(index) {
  const file = allFiles[index];
  if (file) window.open(URL.createObjectURL(file), '_blank');
}

function removeNewFile(index) {
  allFiles.splice(index, 1);
  renderFileList();
}



function handleUploadButtonClick(docType) {
  currentUploadType = docType;
  document.getElementById('docUploadName').innerText = {
    'pan_doc': 'PAN Card',
    'aadhar_doc': 'Aadhar Card',
    'passport_doc': 'Passport',
    'photo_doc' : 'Photo Upload',
    'signature_doc' : 'Signature',
    'dl_doc'    : 'Driving Licence',
    'voter_doc' : 'Voter Crad'
  }[docType] || 'Document Upload';

  const shm = $('#inserted_id').val();

 $('#hide_button').css('display', 'none');

  loadFileList(shm, docType);
  const uploadModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('uploadModal'));
  uploadModal.show();
}

function uploadDoc() {
  const shm = $('#inserted_id').val();
  const mrId = $('#mr_id').val();



  


  if(shm){

    if (!shm || allFiles.length === 0) {
    Swal.fire('No files', 'Please select at least one file and ensure Shareholder ID is filled.', 'warning');
    return;
  }
     
 $('#uploadLoader').show();
  const formData = new FormData();
  formData.append('uploadDocType', currentUploadType);
  formData.append('mr_id', mrId);
  formData.append('shm', shm);
  allFiles.forEach(file => formData.append('uploadDocFile[]', file));

  $.ajax({
    url: '/uploadDocFileUpdateShareholder',
    type: 'POST',
    data: formData,
    contentType: false,
    processData: false,
    success: function (response) {
      if (response.success) {
        Swal.fire('Uploaded', 'Files uploaded successfully.', 'success');
        resetUploadModal();
        $('#uploadLoader').hide();
        loadFileList($('#inserted_id').val(), currentUploadType);
      
        bootstrap.Modal.getInstance(document.getElementById('uploadModal')).hide();
      } else {
        Swal.fire('Error', response.message, 'error');
      }
    },
    error: function (xhr) {
      Swal.fire('Error', xhr.responseText || 'Upload failed.', 'error');
    }
  });
  }else{

  $('#uploadLoader').show();
  const formData = new FormData();
  formData.append('uploadDocType', currentUploadType);
  formData.append('mr_id', mrId);
  formData.append('shm', shm);
  allFiles.forEach(file => formData.append('uploadDocFile[]', file));

  $.ajax({
    url: '/uploadDocFileNewShareholder',
    type: 'POST',
    data: formData,
    contentType: false,
    processData: false,
    success: function (response) {
      if (response.success) {
        Swal.fire('Uploaded', 'Files uploaded successfully.', 'success');
        resetUploadModal();
        $('#uploadLoader').hide();
        loadFileList($('#inserted_id').val(), currentUploadType);
      
        bootstrap.Modal.getInstance(document.getElementById('uploadModal')).hide();
      } else {
        Swal.fire('Error', response.message, 'error');
      }
    },
    error: function (xhr) {
      Swal.fire('Error', xhr.responseText || 'Upload failed.', 'error');
    }
  });
  }
  

}

function resetUploadModal() {
  document.getElementById("fileUpload").value = "";
  document.getElementById("fileList").innerHTML = "";
  allFiles = [];
  currentUploadType = "";
}

function loadFileList(shm, docType, callback) {
  const fileListContainer = document.getElementById('fileListUpload');
  const uploadBtn = document.getElementById('fileSecond');

  if (!fileListContainer || !uploadBtn) {
    console.warn('Required elements not found in DOM.');
    return;
  }

  fileListContainer.innerHTML = "";

  $.ajax({
    url: "/fetchUploadedFilesShareholder",
    type: "POST",
    dataType: "json",
    data: {
      shm: shm,
      docType: docType,
    },
    success: function (response) {
      const fileList = response?.files || [];
      const hasFiles = fileList.length > 0;

      uploadBtn.textContent = hasFiles ? 'Attach Now' : 'Attach Now';

      if (hasFiles) {
        const selectAllHtml = `
          <div class="form-check mb-2">
            <input class="form-check-input select-all" type="checkbox" onchange="toggleSelectAllFiles1(this)">
            <label class="form-check-label">Select All</label>
          </div>`;
        fileListContainer.insertAdjacentHTML("beforeend", selectAllHtml);

        fileList.forEach(file => {
          const fileName = file.name || 'Unnamed';
          const fileUrl = file.url || '#';
          const fileId = file.id || '';
          const fileIcon = getFilesIcon(fileName);
          const shortFileName = truncateFileName(fileName, 10);

          const fileHtml = `
            <div class="file-item mb-2 p-2 border rounded bg-light">
              <div class="d-flex align-items-center">
                <input type="checkbox" class="file-checkbox1 me-2"
                  data-file-id="${fileId}"
                  data-file-url="${fileUrl}"
                  data-file-name="${fileName}"
                  data-file-type="${docType}"
                  data-file-shm="${shm}">
                <i class="${fileIcon}" style="font-size: 20px; margin-right: 10px;"></i>
                <a href="${fileUrl}" target="_blank" style="color: gray;">${shortFileName}</a>
              </div>
              <div class="file-actions d-flex gap-2 mt-2">
                <button type="button" class="btn btn-light btn-sm" title="Preview" onclick="previewFileDirect('${fileUrl}')">
                  <i class="bx bx-show icon_size"></i>
                </button>
                <a href="${fileUrl}" download="${fileName}" class="btn btn-light btn-sm" title="Download">
                  <i class="bx bx-download icon_size"></i>
                </a>
                <button type="button" class="btn btn-light btn-sm" title="Delete" onclick="deleteUploadedFile('${fileId}', '${shm}', '${docType}')">
                  <i class="bx bx-trash-alt icon_size"></i>
                </button>
              </div>
            </div>`;

          fileListContainer.insertAdjacentHTML("beforeend", fileHtml);
        });

        document.getElementById('showOldButton').classList.remove('d-none');
        document.getElementById('showOldButton').classList.add('d-block');
      } else {
        fileListContainer.insertAdjacentHTML("beforeend", '<div class="text-muted">No files uploaded.</div>');
        document.getElementById('showOldButton').classList.remove('d-block');
        document.getElementById('showOldButton').classList.add('d-none');
      }

      if (typeof callback === 'function') {
        callback();
      }
    },
    error: function (xhr, status, error) {
      console.error("Failed to load files:", error, xhr.responseText);
      fileListContainer.innerHTML = '<div class="text-danger">Failed to load uploaded files.</div>';
      uploadBtn.textContent = 'Upload Files';
    }
  });
}

function toggleSelectAllFiles(source) {
  const container = source.closest('.file-list') || document;
  const checkboxes = container.querySelectorAll('.file-select-checkbox');
  checkboxes.forEach(cb => cb.checked = source.checked);
}


function toggleSelectAllFiles1(checkbox) {
  const checkboxes = document.querySelectorAll('.file-checkbox1');
  checkboxes.forEach(cb => cb.checked = checkbox.checked);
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


function previewFileDirect(fileUrl) {
    if (fileUrl) {
      window.open(fileUrl, '_blank');
    } else {
      Swal.fire('Error', 'File URL is not available.', 'error');
    }
  }


  const deleteUploadedFileUrl = "<?= base_url('/deleteUploadedFilesShareholder') ?>";



  function deleteUploadedFile(fileIds, shm, docType) {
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
          shm: shm,
          docType: docType
        },
        traditional: true, 
        dataType: 'json',
        success: function(response) {
          if (response.success) {
            Swal.fire('Deleted!', response.message || 'File(s) deleted.', 'success').then(() => {
              location.reload();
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



function deleteSelectedFiles() {
  const checkboxes = document.querySelectorAll(".file-checkbox1:checked");

  if (checkboxes.length === 0) {
    Swal.fire("Please select at least one file to delete.");
    return;
  }

  Swal.fire({
    title: "Are you sure?",
    text: "Selected files will be deleted permanently.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "Yes, delete!",
    cancelButtonText: "Cancel"
  }).then((result) => {
    if (!result.isConfirmed) return;

    const fileIds = [];
    let docType = "";
    let shm = "";

    checkboxes.forEach((checkbox, index) => {
      fileIds.push(checkbox.getAttribute("data-file-id"));
      if (index === 0) {
        docType = checkbox.getAttribute("data-file-type");
        shm = checkbox.getAttribute("data-file-shm");
      }
    });

    if (!fileIds.length || !docType || !shm) {
      Swal.fire("Error", "Missing file info. Please try again.", "error");
      return;
    }

    $.ajax({
      url: "/deleteUploadedFilesShareholder",
      type: "POST",
      data: {
        'fileIds[]': fileIds, 
        shm: shm,
        docType: docType
      },
      traditional: true,  
      success: function (response) {
        if (response.success) {
          checkboxes.forEach((checkbox) => {
            const fileItem = checkbox.closest(".file-item");
            if (fileItem) fileItem.remove();
          });
          Swal.fire("Deleted!", response.message, "success");
        } else {
          Swal.fire("Error", response.message, "error");
        }
      },
      error: function (xhr) {
        Swal.fire("Server Error", xhr.responseText || "An error occurred.", "error");
      }
    });
  });
}




function downloadSelectedFiles() {
  const selectedFiles = [];

  $('.file-checkbox1:checked').each(function () {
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
    url: '/createZipFromFilesShareholder',
    method: 'POST',
    contentType: 'application/json',
    data: JSON.stringify({ files: selectedFiles }),
    success: function (response) {
      if (response.success && response.file) {
        const downloadUrl = `/serveZip/${encodeURIComponent(response.file)}`;
        window.location.href = downloadUrl;
      } else {
        Swal.fire('Error', response.message || 'Failed to create ZIP.', 'error');
      }
    },
    error: function (xhr) {
      Swal.fire('Error', xhr.responseText || 'Server error.', 'error');
    }
  });
}


// === End of Module ===






























    
</script>

<script>
function deleteShareholder(shmId) {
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
            // You can make an AJAX call here or redirect to delete URL
            window.location.href = '<?= base_url("deleteShareholderTransaction") ?>/' + shmId;
        }
    })
}
</script>

<style type="text/css">
    .is-invalid {
        border-color: #dc3545;
        padding-right: calc(1.5em + 0.75rem);
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right calc(0.375em + 0.1875rem) center;
        background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    }

    .invalid-feedback {
        display: none;
        width: 100%;
        margin-top: 0.25rem;
        font-size: 0.875em;
        color: #dc3545;
    }

    input:disabled {
        background-color: #f8f9fa;
        cursor: not-allowed;
    }
</style>

<?= $this->endSection() ?>