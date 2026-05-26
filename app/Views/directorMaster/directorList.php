<?= $this->extend('partials/main') ?>

<?= $this->section('content') ?>
<style>
  .reduceGap {
    margin-bottom: 9px !important;
    margin-top: 0;
  }

  .reduceGap {
    margin-bottom: 9px !important;
    margin-top: 0;
  }

  #directorOffcanvas {
    width: 1100px;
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
                <h6><a style="color: #303651;" href="<?= base_url("/clientMaster") ?>">Quick Client</a> / Director </h6>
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
              <div class="card">
                <div class="card-body mt-3">
                  <form id="yourFormId" enctype="multipart/form-data" method="post">

                    <div class="row">
                      <div class="col-md-6 reduceGap">
                        <div class="row align-items-center"> <!-- Added align-items-center here -->
                          <div class="col-md-4">
                            <label for="" class="form-label">Name</label>
                          </div>
                          <div class="col-md-4">
                            <select class="form-control extra_class_2" data-choices id="dm_id" style="width:100%">
                              <option value="0">Select Name</option>
                              <?php foreach ($directorData as $director) : ?>
                                <option value="<?= $director['dm_id']; ?>"
                                  data-name="<?= htmlspecialchars($director['dm_name']); ?>"
                                  data-nickname="<?= htmlspecialchars($director['dm_nick_name']); ?>"
                                  data-father="<?= htmlspecialchars($director['dm_father_name']); ?>"
                                  data-din="<?= htmlspecialchars($director['dm_din']); ?>"
                                  data-app="<?= htmlspecialchars($director['dm_dt_app']); ?>">
                                  <?= htmlspecialchars($director['dm_name']); ?>
                                </option>
                              <?php endforeach; ?>
                            </select>
                          </div>
                          <div class="col-md-4 d-flex gap-2">
                            <a href="<?= base_url('/directorAdd'); ?>" target="_blank" class="btn btn-primary" style="width: 100%; font-size: 0.8rem">Add Director</a>
                            <button type="button" class="btn btn-light btn-sm" onclick="location.reload();"><i class="ri-refresh-line"></i></button>


                          </div>
                        </div>
                      </div>

                      <div class="col-md-6 reduceGap">
                        <div class="row">
                          <div class="col-md-4">
                            <label for="" class="form-label">Nick Name</label>
                          </div>
                          <div class="col-md-8">
                            <input type="text" class="form-control input_color" placeholder="Name" id="name">
                          </div>
                        </div>
                      </div>
                    </div>


                    <div class="row">
                      <!-- Father -->
                      <div class="col-md-6 reduceGap">
                        <div class="row align-items-center">
                          <div class="col-md-4">
                            <label for="" class="form-label">Father</label>
                          </div>
                          <div class="col-md-8">
                            <input type="text" class="form-control input_color" placeholder="Father" id="father">
                          </div>
                        </div>
                      </div>

                      <!-- DIN -->
                      <div class="col-md-6 reduceGap">
                        <div class="row align-items-center">
                          <div class="col-md-4">
                            <label for="" class="form-label">DIN</label>
                          </div>
                          <div class="col-md-8">
                            <input type="text" class="form-control input_color" placeholder="11111111" name="din" id="din" maxlength="8" oninput="validateAllFormats()">
                            <p id="din-error" style="color: red; margin-top: 5px; margin-bottom: 0;"></p>
                          </div>
                        </div>
                      </div>

                      <!-- Date of Appointment -->
                      <div class="col-md-6 reduceGap">
                        <div class="row align-items-center">
                          <div class="col-md-4">
                            <label for="" class="form-label">Date of Appointment</label>
                          </div>
                          <div class="col-md-8">
                            <input type="date" class="form-control input_color" placeholder="" id="dm_app_date">
                          </div>
                        </div>
                      </div>

                       <!-- Folio Number -->
                       <div class="col-md-6 reduceGap">
                        <div class="row align-items-center">
                          <div class="col-md-4">
                            <label for="dm_folio_no" class="form-label">Folio Number</label>
                          </div>
                          <div class="col-md-8">
                            <div class="input-group">
                              <input type="text" class="form-control input_color" placeholder="Prefix" id="dm_folio_prefix" name="dm_folio_prefix" style="max-width: 150px;" value="">
                              <input type="number" class="form-control input_color" placeholder="Enter Number" id="dm_folio_no" name="dm_folio_no">
                            </div>
                          </div>
                        </div>
                      </div>

                      <!-- Designation -->
                      <div class="col-md-6 reduceGap">
                        <div class="row align-items-center">
                          <div class="col-md-4">
                            <label for="emailidInput" class="form-label">Designation</label>
                          </div>
                          <div class="col-md-8">
                            <select class="form-select input_color" data-choices name="choices-single-default" id="dm_des_id">
                              <option selected value="">Choose Designation</option>
                              <option value="1">Director</option>
                              <option value="2">Additional Director</option>
                              <option value="3">Managing Director</option>
                              <option value="4">Whole Time Director</option>
                              <option value="5">Alternate</option>
                              <option value="6">Director appointed in casual Vacancy</option>
                              <option value="7">Nonimee Director</option>
                              <option value="8">Company Secretary</option>
                              <option value="9">Chief Financial Officer</option>
                              <option value="10">Chief Executive Officer</option>
                              <option value="11">Manager</option>
                            </select>
                          </div>
                        </div>
                      </div>

                      <!-- Category -->
                      <div class="col-md-6 reduceGap">
                        <div class="row align-items-center">
                          <div class="col-md-4">
                            <label for="address1ControlTextarea" class="form-label">Category</label>
                          </div>
                          <div class="col-md-8">
                            <select class="form-select input_color" data-choices name="choices-single-default" id="dm_cat_id">
                              <option selected value="0">Choose Category</option>
                              <option value="1">Promoter</option>
                              <option value="2">Professional</option>
                              <option value="3">Independent</option>
                              <option value="4">Small Shareholders Director</option>
                            </select>
                          </div>
                        </div>
                      </div>

                      <!-- Capacity -->
                      <div class="col-md-6 reduceGap">
                        <div class="row align-items-center">
                          <div class="col-md-4">
                            <label for="inputState" class="form-label">Capacity</label>
                          </div>
                          <div class="col-md-8">
                            <select class="form-select input_color" data-choices name="choices-single-default" id="dm_Capacity">
                              <option selected value="">Choose Capacity</option>
                              <option value="Executive">Executive</option>
                              <option value="Non-Executive">Non-Executive</option>
                            </select>
                          </div>
                        </div>
                      </div>

                      <!-- Whether Chairman -->
                      <div class="col-md-6 reduceGap">
                        <div class="row align-items-center">
                          <div class="col-md-4">
                            <label for="inputState" class="form-label">Whether Chairman</label>
                          </div>
                          <div class="col-md-8">
                            <select class="form-select input_color" data-choices name="choices-single-default" id="dm_chairman">
                              <option selected value="">Choose...</option>
                              <option value="Yes">Yes</option>
                              <option value="No">No</option>
                            </select>
                          </div>
                        </div>
                      </div>

                      <!-- Period -->
                      <div class="col-md-6 reduceGap">
                        <div class="row align-items-center">
                          <div class="col-md-4">
                            <label for="ForminputState" class="form-label">Period</label>
                          </div>
                          <div class="col-md-8">
                            <input type="number" class="form-control input_color" placeholder="Period" id="dm_Period" name="dm_Period">
                          </div>
                        </div>
                      </div>

                      <!-- Copy of Doc -->
                      <div class="col-md-6 reduceGap">
                        <div class="row align-items-center">
                          <div class="col-md-4">
                            <label for="ForminputState" class="form-label">Copy of Doc</label>
                          </div>
                          <div class="col-md-4">
                            <button type="button" class="btn btn-primary w-100" onclick="handleUploadButtonClick('copy_of_doc')"><img width="20px" src="<?= base_url(); ?>assets/images/up.png" alt=""></button><?= $this->include('partials/upload_file_director') ?>
                          </div>
                        </div>
                      </div>

                      <div class="col-md-6 reduceGap">
                        <div class="row align-items-center">
                          <div class="col-md-4">
                            <label for="ForminputState" class="form-label">Whether KMP</label>
                          </div>
                          <div class="col-md-4">
                            <input type="checkbox" name="dm_whether_kmp" id="dm_whether_kmp" value="1">
                          </div>
                        </div>
                      </div>

                      <!-- Error Alert -->
                      <div class="col-md-12 mb-2">
                        <div id="errorAlert" class="alert alert-danger d-none"></div>
                      </div>
                    </div>


                    <div class="mb-5">
                      <div class="float-end">
                        <!-- <button type="button" class="btn btn-primary" data-bs-toggle="offcanvas" data-bs-target="#directorOffcanvas">
                           Director Particulars
                        </button> -->
                         <button type="button"  class="btn btn-primary" id="openDirector">
                           Director Particulars
                        </button>
                      </div>
                    </div>

                    <div class="card-footer">
                      <div class="text-center">
                        <button type="button" class="btn btn-primary" id="saveDTransaction">Save</button>
                        <!--   <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button> -->
                      </div>
                    </div>
                </div>
                </form>
              </div><!-- end card -->

              <!-- end col -->
            </div>





            <div class="row">
              <div class="col-lg-12">
                <div class="card">
                  <div class="card-header">
                    <label for="">List of Director :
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

                      <div class="row">
                        <div class="col-12">
                          <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                          <?php elseif (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                          <?php endif; ?>
                        </div>
                      </div>

                      <div class="table-responsive table-card mt-3 mb-1">

                        <table class="table align-middle account-table table-nowrap" id="directorTxnTable">
                          <thead class="table-light">
                            <tr>
                              <th>##</th>
                              <th>DIN</th>
                              <th>Director Name</th>
                              <th>Appointed Date</th>
                              <th>Category</th>
                              <th>Capacity</th>
                              <th>Chairman</th>
                              <th>Event Type</th>
                              <th>Period</th>
                              <th>Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                            $designationLabels = [
                              1 => 'Director',
                              2 => 'Additional Director',
                              3 => 'Managing Director',
                              4 => 'Whole Time Director',
                              5 => 'Alternate',
                              6 => 'Director appointed in casual Vacancy',
                              7 => 'Nominee Director'
                            ];

                            foreach ($directorTransactionData as $index => $txn): ?>
                              <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= esc($txn['dm_din']) ?></td>
                                <td><?= esc($txn['dm_name']) ?></td>
                                <td><?= date('d/m/Y', strtotime($txn['dm_app_date'])) ?></td>
                                <td><?= esc($designationLabels[$txn['dm_des_id']] ?? 'N/A') ?></td>
                                <td><?= esc($txn['dm_Capacity']) ?></td>
                                <td><?= esc($txn['dm_chairman']) ?></td>
                                <td><?= esc($txn['dm_type_of_event']) ?></td>
                                <td><?= esc($txn['dm_Period']) ?></td>
                                <td>
                                  <div class="dropdown">
                                    <a href="#" role="button" data-bs-toggle="dropdown">
                                      <img width="30px" src="<?= base_url('assets/images/menu.png') ?>" alt="">
                                    </a>
                                    <ul class="dropdown-menu">

                                      <li><a class="dropdown-item" href="<?= base_url('/editDirectorTransactions/' . $txn['ekm_d_txn_id']) ?>">Edit</a>
                                      </li>
                                      <li>
                                        <a class="dropdown-item delete-transaction" href="<?= base_url('/deleteDirectorTransaction/' . $txn['ekm_d_txn_id']) ?>">
                                          Delete
                                        </a>
                                      </li>

                                    </ul>
                                  </div>
                                </td>
                              </tr>
                            <?php endforeach; ?>
                          </tbody>
                        </table>


                        <div class="noresult" style="display: none">
                          <div class="text-center">
                            <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop" colors="primary:#121331,secondary:#08a88a" style="width:75px;height:75px"></lord-icon>
                            <h5 class="mt-2">Sorry! No Result Found</h5>
                            <p class="text-muted mb-0">We've searched more than 150+ Orders We did not find any orders for you search.</p>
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
    <!-- container-fluid -->
  </div>
  <!-- End Page-content -->


  <div class="offcanvas offcanvas-end" tabindex="-1" id="directorOffcanvas" aria-labelledby="directorOffcanvasLabel">
    <div class="offcanvas-header" style="margin-top: 60px;">
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div class="card">
        <div class="card-header align-items-center d-flex">
          <div class="flex-grow-1 oveflow-hidden">
            <h5>Update Director</h5>
          </div>
          <div class="flex-shrink-0 ms-2">
            <ul class="nav justify-content-end nav-tabs-custom rounded card-header-tabs border-bottom-0"
              role="tablist">
              <li class="nav-item">
                <a class="nav-link active " data-bs-toggle="tab" href="#Particulars"
                  role="tab">
                  <i class=" ri-chat-check-line stepsvalidation2"></i>Particulars
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link " data-bs-toggle="tab" href="#Address"
                  role="tab">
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
                <form id="directorForm">
                  <div class="row">
                    <!-- Nick Name -->
                    <div class="col-md-6 reduceGap">
                      <div class="row align-items-center">
                        <div class="col-md-4">
                          <label for="nickName" class="form-label">Nick
                            Names</label>
                        </div>
                        <div class="col-md-8">
                          <input type="text" name="dm_nick_name"
                            class="form-control input_color"
                            placeholder="Nick Name" id="dm_nick_name"
                            oninput="checkNickNameIsExist()">
                          <div class="invalid-feedback"></div>
                          <p id="nickName-error"
                            style="color: red; margin-top: 5px; margin-bottom: 0;">
                          </p>
                        </div>
                      </div>
                    </div>

                    <!-- Name -->
                    <div class="col-md-6 reduceGap">
                      <div class="row align-items-center">
                        <div class="col-md-4">
                          <label for="dm_name"
                            class="form-label">Name*</label>
                        </div>
                        <div class="col-md-8">
                          <input type="text" name="dm_name"
                            class="form-control input_color"
                            placeholder="Name" id="dm_name">
                          <div class="invalid-feedback"
                            style="display: none;"></div>
                        </div>
                      </div>
                    </div>

                    <!-- DIN -->
                    <div class="col-md-6 reduceGap">
                      <div class="row align-items-center">
                        <div class="col-md-4">
                          <label for="din" class="form-label">DIN</label>
                        </div>
                        <div class="col-md-4">
                          <input type="text" name="dm_din"
                            class="form-control input_color"
                            placeholder="11111111" id="dm_din"
                            minlength="8" maxlength="8"
                            oninput="validateAllFormats()"
                            title="DIN must be exactly 8 digits">
                          <div class="invalid-feedback"></div>
                          <p id="din-error"
                            style="color: red; margin-top: 5px; margin-bottom: 0;">
                          </p>
                        </div>
                        <div class="col-md-2">
                          <button type="button" id="prefill_id" class="btn btn-primary" onclick="fetchCompanyDetailsByCIN()">Prefill</button>
                        </div>
                        <div class="col-md-2">
                          <button type="button" class="btn btn-primary w-100" onclick="handleUploadButtonClick('din_doc')"><img width="20px" src="<?= base_url(); ?>assets/images/up.png" alt=""></button><?= $this->include('partials/upload_file_director') ?>
                        </div>
                      </div>
                    </div>


                    <!-- Date of Birth -->
                    <div class="col-md-6 reduceGap">
                      <div class="row align-items-center">
                        <div class="col-md-4">
                          <label for="dob" class="form-label">Date of
                            Birth</label>
                        </div>
                        <div class="col-md-8">
                          <input type="date" name="dm_dob"
                            class="form-control input_color" id="dm_dob">
                          <div class="invalid-feedback"></div>
                        </div>
                      </div>
                    </div>

                    <!-- PAN -->
                    <div class="col-md-6 reduceGap">
                      <div class="row align-items-center">
                        <div class="col-md-4">
                          <label for="pan" class="form-label">PAN</label>
                        </div>
                        <div class="col-md-4">
                          <input type="text" name="dm_pan"
                            class="form-control input_color"
                            placeholder="AAAAA9999A" id="dm_pan"
                            minlength="10" maxlength="10"
                            pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}"
                            oninput="validateAllFormats()"
                            title="PAN must be 10 characters: 5 letters, 4 digits, 1 letter (e.g., ABCDE1234F)">
                          <div class="invalid-feedback"></div>
                          <p id="pan-error"
                            style="color: red; margin-top: 5px; margin-bottom: 0;">
                          </p>
                        </div>
                        <div class="col-md-4">
                          <button type="button" class="btn btn-primary w-100" onclick="handleUploadButtonClick('pan_doc')"><img width="20px" src="<?= base_url(); ?>assets/images/up.png" alt=""></button><?= $this->include('partials/upload_file_director') ?>
                        </div>
                      </div>
                    </div>

                    <!-- Mobile -->
                     <div class="col-md-6 reduceGap">
                                              <div class="row align-items-center">
                                                <div class="col-md-4">
                                                  <label for="mobile" class="form-label">Mobile</label>
                                                </div>
                                                <div class="col-md-8">
                                                  <div class="input-group">
                                                     <select name="dm_country_code" id="dm_country_code" class="form-select input_color <?= session('errors.dm_country_code') ? 'is-invalid' : '' ?>" style="max-width: 120px;">
                                                        <?php foreach ($countries as $country): ?><option value="<?= $country['phonecode'] ?>" <?= ($country['phonecode'] == '91' && $country['iso'] == 'IN') ? 'selected' : '' ?>><?= $country['phonecode'] ?> (<?= $country['iso'] ?>)</option><?php endforeach; ?></select>

                                                    <input type="number" name="dm_contact_no"class="form-control input_color "placeholder="Mobile Number" id="dm_contact_no"
                                                    minlength="10" maxlength="10"
                                                    oninput="validateAllFormats();">
                                                                        </div>
                                                    <div class="invalid-feedback"></div>
                                                    <p id="mobile-error" style="color: red; margin-top: 5px; margin-bottom: 0;">
                                                    </p>
                                                                    </div>
                                                                </div>
                                                            </div>

                    <!-- Email -->
                    <div class="col-md-6 reduceGap">
                      <div class="row align-items-center">
                        <div class="col-md-4">
                          <label for="email"
                            class="form-label">Email</label>
                        </div>
                        <div class="col-md-8">
                          <input type="email" name="dm_email"
                            class="form-control input_color "
                            placeholder="Email" id="dm_email"
                            oninput="validateAllFormats()">
                          <div class="invalid-feedback"></div>
                          <p id="email-error"
                            style="color: red; margin-top: 5px; margin-bottom: 0;">
                          </p>
                        </div>
                      </div>
                    </div>

                    <!-- Aadhar -->
                    <div class="col-md-6 reduceGap">
                      <div class="row align-items-center">
                        <div class="col-md-4">
                          <label for="aadhar"
                            class="form-label">Aadhar</label>
                        </div>
                        <div class="col-md-4">
                          <input type="text" name="dm_aadhar_card"
                            class="form-control input_color"
                            placeholder="XXXXXXXXXXXX" id="dm_aadhar_card"
                            minlength="12" maxlength="12"
                            pattern="\d{12}"
                            oninput="validateAllFormats()"
                            title="Aadhar number must be exactly 12 digits">
                          <div class="invalid-feedback"></div>
                          <p id="aadhar-error"
                            style="color: red; margin-top: 5px; margin-bottom: 0;">
                          </p>
                        </div>
                        <div class="col-md-4">
                          <button type="button" class="btn btn-primary w-100" onclick="handleUploadButtonClick('aadhar_doc')"><img width="20px" src="<?= base_url(); ?>assets/images/up.png" alt=""></button><?= $this->include('partials/upload_file_director') ?>
                        </div>
                      </div>
                    </div>

                    <div class="col-md-6 reduceGap">
                      <div class="row align-items-center">
                        <div class="col-md-4">
                          <label for="dl" class="form-label">Drivin
                            Licence</label>
                        </div>
                        <div class="col-md-4">
                          <input type="text"
                            class="form-control input_color"
                            placeholder="Drivin Licence" id="dm_dl" name="dm_dl">
                        </div>
                        <div class="col-md-4">
                          <button type="button" class="btn btn-primary w-100" onclick="handleUploadButtonClick('dl_doc')"><img width="20px" src="<?= base_url(); ?>assets/images/up.png" alt=""></button><?= $this->include('partials/upload_file_director') ?>
                        </div>
                      </div>
                    </div>

                    <div class="col-md-6 reduceGap">
                      <div class="row align-items-center">
                        <div class="col-md-4">
                          <label for="voter" class="form-label">Voter
                            Card</label>
                        </div>
                        <div class="col-md-4">
                          <input type="text" name="dm_voter_card"
                            class="form-control input_color"
                            placeholder="Voter Card" id="dm_voter_card">
                        </div>
                        <div class="col-md-4">
                          <button type="button" class="btn btn-primary w-100" onclick="handleUploadButtonClick('voter_doc')"><img width="20px" src="<?= base_url(); ?>assets/images/up.png" alt=""></button><?= $this->include('partials/upload_file_director') ?>
                        </div>
                      </div>
                    </div>

                    <!-- Passport -->
                    <div class="col-md-6 reduceGap">
                      <div class="row align-items-center">
                        <div class="col-md-4">
                          <label for="passport"
                            class="form-label">Passport</label>
                        </div>
                        <div class="col-md-4">
                          <input type="text" name="dm_passport_no"
                            class="form-control input_color"
                            placeholder="A1234567" id="dm_passport_no"
                            minlength="8" maxlength="8"
                            pattern="[A-Z]{1}[0-9]{7}"
                            oninput="validateAllFormats()"
                            title="Passport number must be 1 uppercase letter followed">
                          <div class="invalid-feedback"></div>
                          <p id="passport-error"
                            style="color: red; margin-top: 5px; margin-bottom: 0;">
                          </p>
                        </div>
                        <div class="col-md-4">
                          <button type="button" class="btn btn-primary w-100" onclick="handleUploadButtonClick('passport_doc')"><img width="20px" src="<?= base_url(); ?>assets/images/up.png" alt=""></button><?= $this->include('partials/upload_file_director') ?>
                        </div>
                      </div>
                    </div>

                    <!-- Residential Status -->
                    <div class="col-md-6 reduceGap">
                      <div class="row align-items-center">
                        <div class="col-md-4">
                          <label for="residential"
                            class="form-label">Residential
                            Status</label>
                        </div>
                        <div class="col-md-8">
                          <div class="col-md-8">
                            <select name="dm_resedential_status" class="form-select input_color" id="dm_resedential_status">
                              <option value="">Select Status</option>
                              <option value="Resident in India">
                                Resident in India
                              </option>
                              <option value="Non-Resident in India">
                                Non-Resident in India
                              </option>
                              <option value="Foreigner">
                                Foreigner
                              </option>
                            </select>
                          </div>

                          <div class="invalid-feedback"></div>
                        </div>
                      </div>
                    </div>

                    <!-- Nationality -->
                   <div class="col-md-6 reduceGap">
                                                                <div class="row align-items-center">
                                                                    <div class="col-md-4">
                                                                        <label for="nationality"
                                                                            class="form-label">Nationality</label>
                                                                    </div>
                                                                    <div class="col-md-8">
                      <?php
$selectedNationality = old('dm_nationality') ?? ($editData['dm_nationality'] ?? 99);
?>

<select name="dm_nationality" class="form-control input_color" id="dm_nationality">
  <option value="">Select Nationality</option>
  <?php foreach ($countries as $country): ?>
    <option value="<?= $country['id'] ?>" <?= ($country['id'] == $selectedNationality) ? 'selected' : '' ?>>
      <?= $country['name'] ?>
    </option>
  <?php endforeach; ?>
</select>


                                                                        <div class="invalid-feedback"></div>
                                                                    </div>
                                                                </div>
                                                            </div>

                    <!-- POI -->
                    <div class="col-md-6 reduceGap">
                      <div class="row align-items-center">
                        <div class="col-md-4">
                          <label for="poi" class="form-label">POI</label>
                        </div>
                        <div class="col-md-4">
                          <input type="text" name="dm_POI"
                            class="form-control input_color"
                            placeholder="POI" id="dm_POI">
                          <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-4">
                          <button type="button" class="btn btn-primary w-100" onclick="handleUploadButtonClick('poi_doc')"><img width="20px" src="<?= base_url(); ?>assets/images/up.png" alt=""></button><?= $this->include('partials/upload_file_director') ?>
                        </div>
                      </div>
                    </div>

                    <!-- Languages Known -->
                    <div class="col-md-6 reduceGap">
                      <div class="row align-items-center">
                        <div class="col-md-4">
                          <label for="language"
                            class="form-label">Languages Known</label>
                        </div>
                        <div class="col-md-8">
                          <input type="text" name="dm_language"
                            class="form-control input_color "
                            placeholder="Languages" id="dm_language">
                          <div class="invalid-feedback"></div>
                        </div>
                      </div>
                    </div>

                    <!-- Highest Education -->
                    <div class="col-md-6 reduceGap">
                      <div class="row align-items-center">
                        <div class="col-md-4">
                          <label for="education"
                            class="form-label">Highest Education</label>
                        </div>
                        <div class="col-md-8">
                          <input type="text" name="dm_hy_edu"
                            class="form-control input_color"
                            placeholder="Education" id="dm_hy_edu">
                          <div class="invalid-feedback"></div>
                        </div>
                      </div>
                    </div>

                    <!-- Occupation -->
                    <div class="col-md-6 reduceGap">
                      <div class="row align-items-center">
                        <div class="col-md-4">
                          <label for="dm_occu"
                            class="form-label">Occupation</label>
                        </div>
                        <div class="col-md-8">
                          <input type="text" name="dm_occu"
                            class="form-control input_color"
                            placeholder="Occupation" id="dm_occu">
                          <div class="invalid-feedback"></div>
                        </div>
                      </div>
                    </div>

                    <!-- Father -->
                    <div class="col-md-6 reduceGap">
                      <div class="row align-items-center">
                        <div class="col-md-4">
                          <label for="dm_father_name"
                            class="form-label">Father</label>
                        </div>
                        <div class="col-md-8">
                          <input type="text" name="dm_father_name"
                            class="form-control input_color"
                            placeholder="Father's Name"
                            id="dm_father_name">
                          <div class="invalid-feedback"></div>
                        </div>
                      </div>
                    </div>

                    <!-- Mother -->
                    <div class="col-md-6 reduceGap">
                      <div class="row align-items-center">
                        <div class="col-md-4">
                          <label for="dm_mother_name"
                            class="form-label">Mother</label>
                        </div>
                        <div class="col-md-8">
                          <input type="text" name="dm_mother_name"
                            class="form-control input_color"
                            placeholder="Mother's Name"
                            id="dm_mother_name">
                          <div class="invalid-feedback"></div>
                        </div>
                      </div>
                    </div>

                    <!-- Spouse -->
                    <div class="col-md-6 reduceGap">
                      <div class="row align-items-center">
                        <div class="col-md-4">
                          <label for="dm_spouse_name"
                            class="form-label">Spouse</label>
                        </div>
                        <div class="col-md-8">
                          <input type="text" name="dm_spouse_name"
                            class="form-control input_color"
                            placeholder="Spouse's Name"
                            id="dm_spouse_name">
                          <div class="invalid-feedback"></div>
                        </div>
                      </div>
                    </div>

                    <!-- Place of Birth -->
                    <div class="col-md-6 reduceGap">
                      <div class="row align-items-center">
                        <div class="col-md-4">
                          <label for="dm_plc_of_birth"
                            class="form-label">Place of Birth</label>
                        </div>
                        <div class="col-md-8">
                          <input type="text" name="dm_plc_of_birth"
                            class="form-control input_color"
                            placeholder="Place of Birth"
                            id="dm_plc_of_birth">
                          <div class="invalid-feedback"></div>
                        </div>
                      </div>
                    </div>


                    <!-- Boardering Country -->
                    <div class="col-md-6 reduceGap">
                      <div class="row align-items-center">
                        <div class="col-md-4">
                          <label for="boardng"
                            class="form-label">Boardering
                            Country</label>
                        </div>
                        <div class="col-md-8">
                          <input type="text" name="dm_boarding"
                            class="form-control input_color"
                            placeholder="Boardering Country"
                            id="dm_boarding">
                          <div class="invalid-feedback"></div>
                        </div>
                      </div>
                    </div>


                    <!-- KYCstatus current yr -->
                    <div class="col-md-6 reduceGap">
                      <div class="row align-items-center">
                        <div class="col-md-4">
                          <label for="dm_kyc" class="form-label">KYCstatus
                            current yr</label>
                        </div>
                        <div class="col-md-8">
                          <input type="text" name="dm_kyc"
                            class="form-control input_color"
                            placeholder="KYCstatus current yr"
                            id="dm_kyc">
                          <div class="invalid-feedback"></div>
                        </div>
                      </div>
                    </div>

                    <div class="col-md-6">
                                                               <div class="row">
                                                                <div class="col-md-4">
                                                                  <label for="dm_status_dsc" class="form-label">Status of DSC</label>

                                                                </div>
                                                                 <div class="col-md-8">

                                                                 <select name="dm_status_dsc" class="form-select input_color" id="dm_status_dsc">
                                                                 <option value="">Select Status</option>
                                                                 <option value="Yes">Yes</option>
                                                                 <option value="No">No</option>
                                                                 </select>

                                                                  <div class="invalid-feedback"></div></div>
                                                                  </div>
                                                             </div>

                    <div class="col-md-6">
                      <div class="row">
                        <div class="col-md-4">
                          <label for="dm_gender" class="form-label">Gender</label>

                        </div>
                        <div class="col-md-8">

                          <select name="dm_gender" class="form-select input_color" id="dm_gender">
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Others">Others</option>
                          </select>

                          <div class="invalid-feedback"></div>
                        </div>
                      </div>
                    </div>

                    <!-- Copy of Photo -->
                    <div class="col-md-6 reduceGap mb-4">
                      <div class="row align-items-center">
                        <div class="col-md-4">
                          <label for="photo" class="form-label">Copy of
                            Photo</label>
                        </div>
                        <div class="col-md-4">
                          <button type="button" class="btn btn-primary w-100" onclick="handleUploadButtonClick('photo_doc')"><img width="20px" src="<?= base_url(); ?>assets/images/up.png" alt=""></button><?= $this->include('partials/upload_file_director') ?>
                        </div>
                      </div>
                    </div>

                    <input type="hidden" name="dm_address_present" id="dm_address_present">
                    <input type="hidden" name="dm_address_permanent" id="dm_address_permanent">

                    <!-- Submit Buttons -->
                    <hr>
                    <div class="col-lg-12 mt-3 mb-3">
                      <div class="text-center">
                        <input type="hidden" name="dm_id1" id="dm_id1">
                        
                        <button type="submit" id="saveBtnDirector" class="btn btn-primary ">Update</button>

                      </div>
                    </div>
                  </div>
                </form>


              </div>
            </div>
            <div class="tab-pane" id="Address" role="tabpanel">
              <div class="table-responsive table-card mb-1">
                <button type="button" class="btn btn-primary float-end mx-4 my-3"
                  data-bs-toggle="modal" data-bs-target="#composemodal"><i
                    data-feather="plus-circle"
                    class="icon-xs me-1 icon-dual-light"></i>Add</button>
              </div>



              <div class="row">
                <table class="account-table table table-bordered"
                  id="customerTable">
                  <thead class="table-white">
                    <tr>
                      <th>Address-1</th>
                      <th>Address-2</th>
                      <th>Address-3</th>
                      <th>State</th>
                      <th>Pin Code</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody class="addressList">

                  </tbody>

                </table>
              </div>


            </div>
          </div>


        </div>
      </div><!-- end card-body -->

    </div>
  </div>



   <!--Address popup -->
    <div class="modal fade mt-5" id="composemodal" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header p-3 bg-light">
            <h5 class="modal-title" id="composemodalTitle">New Message</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form id="addressForm">
              

              <div class="row">
                <div class="col-md-4 reduceGap position-relative">
                  <label for="address_type">Address Type</label>
                   <select name="address_type" id="address_type" class="form-select" id="address_type" required>
            <option value="">Select Address Type</option>
            <?php foreach ($addressTypes as $type): ?>
                <option value="<?= $type['type_id'] ?>" <?= old('address_type') == $type['type_id'] ? 'selected' : '' ?>>
                    <?= $type['type_name'] ?>
                </option>
            <?php endforeach; ?>
        </select>
                </div>

                <div class="col-md-4 reduceGap position-relative">
                  <label for="da_add_1">Address-1</label>
                  <input type="text" class="form-control" id="da_add_1" name="da_add_1" placeholder="Address-1">
                </div>

                <div class="col-md-4 reduceGap position-relative">
                  <label for="da_add_2">Address-2</label>
                  <input type="text" class="form-control" id="da_add_2" name="da_add_2" placeholder="Address-2">
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 reduceGap position-relative">
                  <label for="da_add_3">Address-3</label>
                  <input type="text" class="form-control" id="da_add_3" name="da_add_3" placeholder="Address-3">
                </div>

                
                <div class="col-lg-6 reduceGap position-relative">
                    <label>Pin Code</label>
                    <input type="text" id="da_pin_code" name="da_pin_code" class="form-control input_color"
                    placeholder="Enter Pin Code" maxlength="6" pattern="\d{6}" inputmode="numeric"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);"
                    onblur="getDetailsByPin(this.value)">
                </div>
              </div>

              <div class="row">
                <div class="col-lg-4">
                    <label>State</label>
                     <select id="da_state" name="da_state" class="form-control input_color" onchange="getDistrictsByState(this.value)">
                     <option value="">Select State</option>
                </select>
                </div>

                <div class="col-md-4 reduceGap position-relative">
                  <label for="da_active_date">Active Date</label>
                  <input type="date" class="form-control" id="da_active_date" name="da_active_date">
                </div>

                <div class="col-md-4 reduceGap position-relative">
                  <label for="da_set_add_type">Address Type</label>
                  <select class="form-control" id="da_set_add_type" name="da_set_add_type">
                    <option value="home">Home</option>
                    <option value="office">Office</option>
                    <option value="other">Other</option>
                  </select>
                </div>
              </div>


              <div class="row">
                <div class="col-md-12 reduceGap position-relative">
                  <div id="errorAddressAlert" class="alert alert-danger d-none"></div>
                </div>
              </div>
              <input type="hidden" name="da_id" id="da_id">

              <button type="submit" class="btn btn-success" id="saveAddress">Save Address</button>
              <button type="button" class="btn btn-ghost-danger" data-bs-dismiss="modal">Cancel</button>
            </form>


          </div>
        </div>
      </div>
    </div>








  <script>



function getDetailsByPin(pin) {
  if (!/^\d{6}$/.test(pin)) {
    return; // Exit if pin is not exactly 6 digits
  }

  $.ajax({
    url: "/getLocationByPin",
    method: "POST",
    data: {
      pin_code: pin
    },
    beforeSend: function () {
      $('#da_state').html('<option>Loading...</option>');
    },
    success: function (res) {
      if (res.success) {
        // Populate state
        $('#da_state').html(`<option value="${res.data.state}">${res.data.state}</option>`)
                   .val(res.data.state);

        // Fetch districts and pre-select one
      } else {
        Swal.fire('Invalid PIN Code', res.message || 'No data found for this PIN.', 'warning');
        clearAddressDropdowns();
      }
    },
    error: function () {
      Swal.fire('Error', 'Something went wrong while fetching pin details.', 'error');
      clearAddressDropdowns();
    }
  });
}


function clearAddressDropdowns() {
  $('#da_state').html('<option value="">Select State</option>');
  $('#city').html('<option value="">Select City</option>');
}












$(document).ready(function () {

  // === Function to fetch director details by dm_id ===
  function fetchDirectorDetails(dm_id, target = 'main') {
    if (!dm_id) return;

    $.ajax({
      url: "<?= base_url('/getDirectorById') ?>",
      type: "POST",
      data: { dm_id: dm_id },
      dataType: "json",
      success: function (response) {
        if (response.status === 'success') {
          const data = response.data;
          // === Fill director main info ===
          if (target === 'main') {
            $('#name').val(data.dm_nick_name || '');
            $('#father').val(data.dm_father_name || '');
            $('#din').val(data.dm_din || '');
            $('#dm_name').val(data.dm_name || '');
            $('#dm_nick_name').val(data.dm_nick_name || '');
            $('#dm_din').val(data.dm_din || '');
            $('#dm_app_date').val(data.dm_dt_app || '');
            $('#dm_dob').val(data.dm_dob || '');
            $('#dm_pan').val(data.dm_pan || '');
            $('#dm_country_code').val(data.dm_country_code || '');
            $('#dm_contact_no').val(data.dm_contact_no || '');
            $('#dm_email').val(data.dm_email || '');
            $('#dm_aadhar_card').val(data.dm_aadhar_card || '');
            $('#dm_dl').val(data.dm_dl || '');
            $('#dm_voter_card').val(data.dm_voter_card || '');
            $('#dm_passport_no').val(data.dm_passport_no || '');
            $('#dm_POI').val(data.dm_POI || '');
            $('#dm_language').val(data.dm_language || '');
            $('#dm_hy_edu').val(data.dm_hy_edu || '');
            $('#dm_occu').val(data.dm_occu || '');
            $('#dm_father_name').val(data.dm_father_name || '');
            $('#dm_mother_name').val(data.dm_mother_name || '');
            $('#dm_spouse_name').val(data.dm_spouse_name || '');
            $('#dm_plc_of_birth').val(data.dm_plc_of_birth || '');
            $('#dm_boarding').val(data.dm_boarding || '');
            $('#dm_kyc').val(data.dm_kyc || '');
            $('#dm_status_dsc').val(data.dm_status_dsc || '');
            $('#dm_gender').val(data.dm_gender || '');
            $('#dm_nationality').val(data.dm_nationality || '');
            $('#dm_resedential_status').val(data.dm_resedential_status || '');
          }

         const address = response.address;

if (Array.isArray(address) && address.length > 0) {
  let html = '';
  address.forEach((item) => {
    html += `
      <tr>
        <td>${item.da_add_1 || ''}</td>
        <td>${item.da_add_2 || ''}</td>
        <td>${item.da_add_3 || ''}</td>
        <td>${item.da_state || ''}</td>
        <td>${item.da_pin_code || ''}</td>
        <td><div class="addList">
        <button type="button" class="btn btn-sm btn-success  editBtn"  
        data-bs-toggle="modal" 
        data-bs-target="#composemodal"
        data-id="${item.da_id || ''}"
        data-type1="${item.da_add_type || ''}"
        data-add1="${item.da_add_1 || ''}"
        data-add2="${item.da_add_2 || ''}"
        data-add3="${item.da_add_3 || ''}"
        data-state="${item.da_state || ''}"
        data-pin="${item.da_pin_code || ''}"
        data-date="${item.da_active_date || ''}"
        data-type2="${item.da_set_add_type || ''}"
        >Edit</button>
        <button type="button" class="btn btn-sm btn-danger" onclick="deleteAdd(${item.da_id})">Delete</button></div>
        </td>
      </tr>
    `;
  });
  $('.addressList').html(html);
} else {
  $('.addressList').html('<tr><td colspan="6">No address available.</td></tr>');
}


          // === Fill modal inputs ===
          if (target === 'modal') {
            $('#dm_din1').val(data.dm_din || '');

            Object.keys(data).forEach(function (key) {
              const $input = $(`#modal_${key}`);
              if ($input.length && $input.is(':input')) {
                $input.val(data[key] || '');
              }
            });
          }
 

        } else {
          console.warn('Director not found.');
        }
      },
      error: function () {
        console.error('Failed to fetch director details.');
      }
    });
  }

  // === On page load, populate director fields if selected ===
  const initialDmId = $('#dm_id').val();
  if (initialDmId) {
    fetchDirectorDetails(initialDmId, 'main');
  }

  // === On dm_id change ===
  $('#dm_id').change(function () {
    const selectedId = $(this).val();
    fetchDirectorDetails(selectedId, 'main');
  });

  // === Open modal and populate modal fields ===
  $('#openDirector').click(function () {
    const dm_id = $('#dm_id').val().trim();

    if (dm_id && dm_id !== '0') {
      fetchDirectorDetails(dm_id, 'modal');

      const offcanvasEl = document.getElementById('directorOffcanvas');
      const offcanvas = bootstrap.Offcanvas.getOrCreateInstance(offcanvasEl);
      offcanvas.show();
    } else {
      Swal.fire({
        icon: 'warning',
        title: 'Invalid Director',
        text: 'Please Select a Director Name to Modify Details.',
        confirmButtonText: 'OK'
      });
    }
  });

  // === Submit Director Transaction (without document upload) ===
  $('#saveDTransaction').click(function (event) {
    event.preventDefault();

    const formData = new FormData();
    formData.append("dm_id", $('#dm_id').val());
    formData.append("dm_nick_name", $('#name').val());
    formData.append("dm_father_name", $('#father').val());
    formData.append("dm_app_date", $('#dm_app_date').val());
    formData.append("dm_des_id", $('#dm_des_id').val());
    formData.append("dm_cat_id", $('#dm_cat_id').val());
    formData.append("dm_Capacity", $('#dm_Capacity').val());
    formData.append("dm_chairman", $('#dm_chairman').val());
    formData.append("dm_Period", $('#dm_Period').val());
    formData.append("dm_whether_kmp", $('#dm_whether_kmp').val());
    formData.append("dm_folio_no", $('#dm_folio_no').val());
    formData.append("dm_folio_prefix", $('#dm_folio_prefix').val());
    formData.append("client_nick_id", $('#clientNickOption').val());

    $.ajax({
      url: "<?= base_url('/saveDirectorTransactionData') ?>",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      dataType: "json",
      beforeSend: function () {
        $('#errorAlert').addClass('d-none').html('');
        $('#saveDTransaction').html('<i class="fas fa-spinner fa-spin"></i> Processing...');
      },
      success: function (response) {
        if (response.status === 'error') {
          let errorMessage = '<ul>';
          $.each(response.errors, function (key, value) {
            errorMessage += `<li>${value}</li>`;
          });
          errorMessage += '</ul>';
          $('#errorAlert').removeClass('d-none').html(errorMessage);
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
      error: function (xhr) {
        $('#saveDTransaction').prop('disabled', false).html('Save');
        Swal.fire({
          icon: 'error',
          title: 'Error!',
          text: xhr.responseJSON?.message || 'Something went wrong. Please try again.',
          confirmButtonText: 'OK'
        });
      }
    });
  });

  // === Submit Director Transaction (with document upload) ===
  $('#saveDTransactionWithDoc').click(function (event) {
    event.preventDefault();

    const formData = new FormData();
    formData.append("dm_id", $('#dm_id').val());
    formData.append("dm_app_date", $('#dm_app_date').val());
    formData.append("dm_des_id", $('#dm_des_id').val());
    formData.append("dm_cat_id", $('#dm_cat_id').val());
    formData.append("dm_Capacity", $('#dm_Capacity').val());
    formData.append("dm_chairman", $('#dm_chairman').val());
    formData.append("dm_Period", $('#dm_Period').val());
    formData.append("dm_doc_path", $('#dm_doc_path')[0]?.files[0] || '');
    formData.append("client_nick_id", $('#clientNickOption').val());

    $.ajax({
      url: "<?= base_url('/saveDirectorTransactionData') ?>",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      dataType: "json",
      beforeSend: function () {
        $('#errorAlert').addClass('d-none').html('');
      },
      success: function (response) {
        if (response.status === 'error') {
          let errorMessage = '<ul>';
          $.each(response.errors, function (key, value) {
            errorMessage += `<li>${value}</li>`;
          });
          errorMessage += '</ul>';
          $('#errorAlert').removeClass('d-none').html(errorMessage);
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
      error: function () {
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





 $('#directorForm').submit(function (event) {
    event.preventDefault();

    let formData = new FormData(this);
    formData.append("client_nick_id", $('#clientNickOption').val());

    // Optional: CSRF token, if CodeIgniter CSRF protection is enabled
    formData.append("<?= csrf_token() ?>", "<?= csrf_hash() ?>");

    $.ajax({
        url: "<?= base_url('/directorUpdate3') ?>",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        dataType: "json",
        beforeSend: function () {
            $('.invalid-feedback').text('');
            $('.is-invalid').removeClass('is-invalid');
        },
        success: function (response) {
            if (response.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: "Director updated successfully.",
                    confirmButtonText: 'OK'
                }).then(() => {
                    // Close offcanvas
                    const offcanvasEl = document.getElementById('directorOffcanvas');
                    const offcanvas = bootstrap.Offcanvas.getInstance(offcanvasEl);
                    if (offcanvas) offcanvas.hide();

                    // Reset form
                   
                });

            } else if (response.status === 'error') {
                let errorMessage = 'Please fix the following errors:\n';

                if (response.errors && typeof response.errors === 'object') {
                    $.each(response.errors, function (key, value) {
                        let inputField = $('[name="' + key + '"]');
                        inputField.addClass('is-invalid');
                        inputField.siblings('.invalid-feedback').text(value);
                        errorMessage += value + '\n';
                    });
                } else {
                    errorMessage = response.message;
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: errorMessage,
                    confirmButtonText: 'OK'
                });
            }
        },
        error: function () {
            Swal.fire({
                icon: 'error',
                title: 'Something went wrong!',
                text: 'Please try again.',
                confirmButtonText: 'OK'
            });
        }
    });
});


$(document).on('click', '.editBtn', function() 
{
    const id = $(this).data('id');
    const add1 = $(this).data('add1');
    const add2 = $(this).data('add2');
    const add3 = $(this).data('add3');
    const state = $(this).data('state');
    const pin = $(this).data('pin');
    const type1 = $(this).data('type1');
    const type2 = $(this).data('type2');
    const date = $(this).data('date');

    $('#da_id').val(id);
    $('#da_add_1').val(add1);
    $('#da_add_2').val(add2);
    $('#da_add_3').val(add3);
    $('#da_pin_code').val(pin);
    $('#da_state').val(state);
    $('#da_active_date').val(date);
    $('#da_set_add_type').val(type2);
    $('#address_type').val(type1);
   

  });













$('#addressForm').submit(function (event) {
    event.preventDefault();

    const formData = {
        dm_id: $('#dm_id').val(),
        da_id: $('#da_id').val(),
        da_add_type: $('#address_type').val(),
        da_add_1: $('#da_add_1').val(),
        da_add_2: $('#da_add_2').val(),
        da_add_3: $('#da_add_3').val(),
        da_state: $('#da_state').val(),
        da_pin_code: $('#da_pin_code').val(),
        da_active_date: $('#da_active_date').val(),
        da_set_add_type: $('#da_set_add_type').val()
    };

    $.ajax({
        url: "<?= base_url('/saveDirectorAddress3') ?>",
        type: "POST",
        data: formData,
        dataType: "json",
        beforeSend: function () {
            $('#errorAddressAlert').addClass('d-none').html(""); // Hide error alert
        },
    success: function(response) {
      if (response.success) {
        $('#composemodal').modal('hide');

        Swal.fire({
          icon: 'success',
          title: 'Saved!',
          text: response.message || 'Address Saved Successfully.',
          timer: 1500,
          showConfirmButton: true
        });

        // ✅ Ensure response.daId exists before calling
        if (response.daId) {
          fetchDirectorAddress1(response.dmId);
        } else {
          console.warn("daId not returned in response.");
        }

      } else {
        Swal.fire({
          icon: 'error',
          title: 'Error!',
          text: response.message || 'Failed to Save Address.',
        });
      }
    },
        error: function (xhr, status, error) {
            console.error("AJAX Error:", status, error);
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Something went wrong. Please try again.',
                confirmButtonText: 'OK'
            });
        }
    });
});


function fetchDirectorAddress1(dmId) {
  $.ajax({
    url: "<?= site_url('/showDirectorAdd1') ?>",
    type: "POST",
    data: { dmId: dmId },
    dataType: "json",
    success: function (response) {
      $('#composemodal').modal('hide');
      
  if (response.success && Array.isArray(response.data) && response.data.length > 0) {
  let html = '';
  response.data.forEach((item) => {
    html += `
      <tr>
        <td>${item.da_add_1 || ''}</td>
        <td>${item.da_add_2 || ''}</td>
        <td>${item.da_add_3 || ''}</td>
        <td>${item.da_state || ''}</td>
        <td>${item.da_pin_code || ''}</td>
        <td>
          <div class="addList">
            <button type="button" class="btn btn-sm btn-success editBtn"  
              data-bs-toggle="modal" 
              data-bs-target="#composemodal"
              data-id="${item.da_id || ''}"
              data-type1="${item.da_add_type || ''}"
              data-add1="${item.da_add_1 || ''}"
              data-add2="${item.da_add_2 || ''}"
              data-add3="${item.da_add_3 || ''}"
              data-state="${item.da_state || ''}"
              data-pin="${item.da_pin_code || ''}"
              data-date="${item.da_active_date || ''}"
              data-type2="${item.da_set_add_type || ''}"
            >Edit</button>

            <button type="button" class="btn btn-sm btn-danger" onclick="deleteAdd(${item.da_id})">Delete</button>
          </div>
        </td>
      </tr>
    `;
  });

  // Set the entire HTML after the loop
  $('.addressList').html(html);
} else {
  $('.addressList').html('<tr><td colspan="6">No address available.</td></tr>');
}

    },
    error: function (xhr) {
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


function deleteAdd(daId) {
  Swal.fire({
    title: 'Are you sure?',
    text: "This address will be deleted permanently.",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes, delete it!',
    cancelButtonText: 'Cancel'
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: "<?= site_url('/deleteDirectorAddress1') ?>",  // 👈 Your Controller Route
        type: "POST",
        data: { daId: daId },
        dataType: "json",
        success: function (response) {
          if (response.status === 'success') {
            Swal.fire('Deleted!', response.message, 'success');
            fetchDirectorAddress1(response.dmId);  
          } else {
            Swal.fire('Error!', response.message || 'Failed to delete address.', 'error');
          }
        },
        error: function () {
          Swal.fire('Error!', 'Something went wrong. Please try again.', 'error');
        }
      });
    }
  });
}






    function validateAllFormats() {
      const dinInput = document.getElementById('din');
      const dinError = document.getElementById('din-error');

      const submitBtn = document.getElementById('saveDTransaction');

      let isValid = true;

      // ================= DIN VALIDATION =================
      const din = dinInput.value.trim();
      dinError.textContent = "";

      if (din !== "") {
        const dinPattern = /^[0-9]{8}$/;
        if (!dinPattern.test(din)) {
          dinError.textContent = "Invalid DIN format. DIN must be exactly 8 digits.";
          isValid = false;
        } else {
          dinError.textContent = "";
        }
      }

      // ================= SUBMIT BUTTON =================
      submitBtn.disabled = !isValid;
    }


    $(document).on('click', '.delete-transaction', function(e) {
      e.preventDefault(); // Prevent the default link click

      const url = $(this).attr('href');

      Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        reverseButtons: true
      }).then((result) => {
        if (result.isConfirmed) {
          // Redirect to the delete URL on confirmation
          window.location.href = url;
        }
      });
    });









    // Upload Document

    let allFiles = [];
    let currentUploadType = "";

    // --- On Page Load ---
    document.addEventListener("DOMContentLoaded", function() {
      const uploadModal = document.getElementById("uploadModal");
      const fileInput = document.getElementById("fileUpload");
      const fileList = document.getElementById("fileList");

      uploadModal.addEventListener("hidden.bs.modal", resetUploadModal);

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
        'photo_doc': 'Photo Upload',
        'signature_doc': 'Signature',
        'dl_doc': 'Driving Licence',
        'voter_doc': 'Voter Crad',
        'copy_of_doc': 'Copy of Documents'
      } [docType] || 'Document Upload';

      const din = $('#din').val();

      $('#hide_button').css('display', 'none');

      loadFileList(din, docType);
      const uploadModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('uploadModal'));
      uploadModal.show();
    }

    function uploadDoc() {
      const din = $('#din').val();

      if (din) {
        const mrId = $('#mr_id').val();
        if (!din || allFiles.length === 0) {
          Swal.fire('No files', 'Please select at least one file and ensure Director ID is filled.', 'warning');
          return;
        }

        $('#uploadLoader').show();
        const formData = new FormData();
        formData.append('uploadDocType', currentUploadType);
        formData.append('mr_id', mrId);
        formData.append('din', din);
        allFiles.forEach(file => formData.append('uploadDocFile[]', file));

        $.ajax({
          url: '/uploadDocFileUpdateDirector',
          type: 'POST',
          data: formData,
          contentType: false,
          processData: false,
          success: function(response) {
            if (response.success) {
              Swal.fire('Uploaded', 'Files uploaded successfully.', 'success');
              resetUploadModal();
              $('#uploadLoader').hide();
              loadFileList($('#din').val(), currentUploadType);

              bootstrap.Modal.getInstance(document.getElementById('uploadModal')).hide();
            } else {
              Swal.fire('Error', response.message, 'error');
            }
          },
          error: function(xhr) {
            Swal.fire('Error', xhr.responseText || 'Upload failed.', 'error');
          }
        });
      } else {
        const mrId = $('#mr_id').val();
        if (!din || allFiles.length === 0) {
          Swal.fire('No files', 'Please select at least one file and ensure Director ID is filled.', 'warning');
          return;
        }

        $('#uploadLoader').show();
        const formData = new FormData();
        formData.append('uploadDocType', currentUploadType);
        formData.append('mr_id', mrId);
        formData.append('din', din);
        allFiles.forEach(file => formData.append('uploadDocFile[]', file));

        $.ajax({
          url: '/uploadDocFileNewDirector',
          type: 'POST',
          data: formData,
          contentType: false,
          processData: false,
          success: function(response) {
            if (response.success) {
              Swal.fire('Uploaded', 'Files uploaded successfully.', 'success');
              resetUploadModal();
              $('#uploadLoader').hide();
              loadFileList($('#din').val(), currentUploadType);

              bootstrap.Modal.getInstance(document.getElementById('uploadModal')).hide();
            } else {
              Swal.fire('Error', response.message, 'error');
            }
          },
          error: function(xhr) {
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

    function loadFileList(din, docType, callback) {
      const fileListContainer = document.getElementById('fileListUpload');
      const uploadBtn = document.getElementById('fileSecond');

      if (!fileListContainer || !uploadBtn) {
        console.warn('Required elements not found in DOM.');
        return;
      }

      fileListContainer.innerHTML = "";

      $.ajax({
        url: "/fetchUploadedFilesDirector",
        type: "POST",
        dataType: "json",
        data: {
          din: din,
          docType: docType,
        },
        success: function(response) {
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
                  data-file-dm="${din}">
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
                <button type="button" class="btn btn-light btn-sm" title="Delete" onclick="deleteUploadedFile('${fileId}', '${din}', '${docType}')">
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
        error: function(xhr, status, error) {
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
      let din = null;
      let docType = null;

      checkboxes.forEach((checkbox) => {
        fileIds.push(checkbox.getAttribute("data-file-id"));
        if (!din) din = checkbox.getAttribute("data-file-din");
        if (!docType) docType = checkbox.getAttribute("data-file-type");
      });

      deleteUploadedFile(fileIds, din, docType);
    }


    function previewFileDirect(fileUrl) {
      if (fileUrl) {
        window.open(fileUrl, '_blank');
      } else {
        Swal.fire('Error', 'File URL is not available.', 'error');
      }
    }


    const deleteUploadedFileUrl = "<?= base_url('/deleteUploadedFilesDirector') ?>";



    function deleteUploadedFile(fileIds, din, docType) {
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
              dm: dm,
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
        let din = "";

        checkboxes.forEach((checkbox, index) => {
          fileIds.push(checkbox.getAttribute("data-file-id"));
          if (index === 0) {
            docType = checkbox.getAttribute("data-file-type");
            din = checkbox.getAttribute("data-file-din");
          }
        });

        if (!fileIds.length || !docType || !din) {
          Swal.fire("Error", "Missing file info. Please try again.", "error");
          return;
        }

        $.ajax({
          url: "/deleteUploadedFilesDirector",
          type: "POST",
          data: {
            'fileIds[]': fileIds,
            din: din,
            docType: docType
          },
          traditional: true,
          success: function(response) {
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
          error: function(xhr) {
            Swal.fire("Server Error", xhr.responseText || "An error occurred.", "error");
          }
        });
      });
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
        url: '/createZipFromFilesDirector',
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
  </script>




  <?= $this->endSection() ?>