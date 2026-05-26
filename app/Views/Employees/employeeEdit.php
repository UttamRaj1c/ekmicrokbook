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
                  <h6><a style="color: #303651;" href="">Data Center</a> / Employees Update </h6>
                </div>
                <div class="col-md-2">
                  
                </div>
                <div style="margin-left: 60px;" class="d-flex float-end col-md-6 align-items-cente justify-content-center pb-2">
                <?= $this->include('partials/director_nav') ?>
              </div>
                </div>
                <?= $this->include('partials/director_nav2') ?>
              <div class="col-xxl-12">
                <!-- <h5 class="reduceGap">Card Header Tabs</h5> -->
                <div class="card">
                  <div class="card-header align-items-center d-flex">
                    <div class="flex-grow-1 oveflow-hidden">
                      <p class="text-muted text-truncates mb-0">Update Employees</p>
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
                            <i class=" ri-chat-delete-line stepsvalidation"></i>Position in Company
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




                          <form id="saveEmployeeForm">
                            <div class="row">

                              <!-- Name of Employee -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Name of Employee</label></div>
                                  <div class="col-md-8"><input type="text" class="form-control input_color" name="emp_name"
                                      id="emp_name" value="<?= esc($employee['emp_name'])?>"></div>
                                </div>
                              </div>

                              <!-- Nick Name* -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Nick Name*</label></div>
                                  <div class="col-md-8"><input type="text" class="form-control input_color" name="emp_nick_name"
                                      id="emp_nick_name" value="<?= esc($employee['emp_nick_name'])?>"></div>
                                </div>
                              </div>

                              <!-- PAN -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">PAN</label></div>
                                  <div class="col-md-8"><input type="text" class="form-control input_color" name="emp_pan"
                                      id="emp_pan" oninput="validateAllFormats()" value="<?= esc($employee['emp_pan'])?>">
                                        <p id="pan-error" class="text-danger"></p>
                                    </div>
                                </div>
                              </div>

                              <!-- Aadhar -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Aadhar</label></div>
                                  <div class="col-md-8"><input type="text" class="form-control input_color" name="emp_aadhar"
                                      id="emp_aadhar" value="<?= esc($employee['emp_aadhar'])?>"></div>
                                </div>
                              </div>

                              <!-- Photo -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Photo</label></div>
                                  <div class="col-md-8"><button type="button" class="btn btn-primary">Upload / View Doc</button></div>
                                </div>
                              </div>

                              <!-- Date of Birth -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Date of Birth</label></div>
                                  <div class="col-md-8"><input type="date" class="form-control input_color" name="emp_dob"
                                      id="emp_dob" value="<?= esc($employee['emp_dob'])?>"></div>
                                </div>
                              </div>

                              <!-- Gender -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Gender</label></div>
                                  <div class="col-md-8">
                                    <select class="form-select input_color" name="emp_gender" id="emp_gender"> 
  <option value="" disabled <?= empty($employee['emp_gender']) ? 'selected' : '' ?>>Select</option>
  <option value="Male" <?= ($employee['emp_gender'] ?? '') === 'Male' ? 'selected' : '' ?>>Male</option>
  <option value="Female" <?= ($employee['emp_gender'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
  <option value="Transegender" <?= ($employee['emp_gender'] ?? '') === 'Transegender' ? 'selected' : '' ?>>Transegender</option>
</select>

                                  </div>
                                </div>
                              </div>

                              <!-- Father -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Father</label></div>
                                  <div class="col-md-8"><input type="text" class="form-control input_color" name="emp_father"
                                      id="emp_father" value="<?= esc($employee['emp_father'])?>"></div>
                                </div>
                              </div>

                              <!-- Spouse -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Spouse</label></div>
                                  <div class="col-md-8"><input type="text" class="form-control input_color" name="emp_spouse"
                                      id="emp_spouse" value="<?= esc($employee['emp_spouse'])?>"></div>
                                </div>
                              </div>

                              <!-- Qualification -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Qualification</label></div>
                                  <div class="col-md-8"><input type="text" class="form-control input_color" name="emp_qualification"
                                      id="emp_qualification" value="<?= esc($employee['emp_qualification'])?>"></div>
                                </div>
                              </div>

                              <!-- Computer Literacy -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Computer Literacy</label></div>
                                  <div class="col-md-8"><input type="text" class="form-control input_color" name="emp_computer_literacy"
                                      id="emp_computer_literacy" value="<?= esc($employee['emp_computer_literacy'])?>"></div>
                                </div>
                              </div>

                              <!-- Address -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Address</label></div>
                                  <div class="col-md-8"><textarea rows="1" class="form-control input_color" name="emp_address"
                                      id="emp_address"><?= esc($employee['emp_address'])?></textarea></div>
                                </div>
                              </div>

                              <!-- Marital Status -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Marital Status</label></div>
                                  <div class="col-md-8">
                                   <select class="form-select input_color" name="emp_marital_status" id="emp_marital_status"> 
  <option value="" disabled <?= empty($employee['emp_marital_status']) ? 'selected' : '' ?>>Select</option>
  <option value="Marriade" <?= ($employee['emp_marital_status'] ?? '') === 'Marriade' ? 'selected' : '' ?>>Marriade</option>
  <option value="Unmarried" <?= ($employee['emp_marital_status'] ?? '') === 'Unmarried' ? 'selected' : '' ?>>Unmarried</option>
</select>

                                  </div>
                                </div>
                              </div>

                              <!-- Date of Marriage -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Date of Marriage</label></div>
                                  <div class="col-md-8"><input type="date" class="form-control input_color" name="emp_marriage_date"
                                      id="emp_marriage_date" value="<?= esc($employee['emp_marriage_date'])?>"></div>
                                </div>
                              </div>

                              <!-- Hobbies -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Hobbies</label></div>
                                  <div class="col-md-8"><textarea rows="1" class="form-control input_color" name="emp_hobbies"
                                      id="emp_hobbies"></textarea></div>
                                </div>
                              </div>

                              <!-- Special Talent -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Special Talent</label></div>
                                  <div class="col-md-8"><textarea rows="1" class="form-control input_color" name="emp_special_talent"
                                      id="emp_special_talent"></textarea></div>
                                </div>
                              </div>

                              <!-- Blood Group (Self) -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Blood Group (Self)</label></div>
                                  <div class="col-md-8"><input type="text" class="form-control input_color" name="emp_blood_group_self"
                                      id="emp_blood_group_self"></div>
                                </div>
                              </div>

                              <!-- Volunteer for blood donation? -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Volunteer for blood donation?</label>
                                  </div>
                                  <div class="col-md-8">
                                    <select class="form-select input_color" name="emp_blood_donor" id="emp_blood_donor">
                                      <option value="selected" disabled>Select</option>
                                      <option value="Yes">Yes</option>
                                      <option value="No">No</option>
                                    </select>
                                  </div>
                                </div>
                              </div>

                              <!-- Blood Group (Spouse) -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Blood Group (Spouse)</label></div>
                                  <div class="col-md-8"><input type="text" class="form-control input_color" name="emp_blood_group_spouse"
                                      id="emp_blood_group_spouse"></div>
                                </div>
                              </div>

                              <!-- Nominee for Terminal Benefits -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Nominee for Terminal Benefits</label>
                                  </div>
                                  <div class="col-md-8"><input type="text" class="form-control input_color" name="emp_nominee_terminal"
                                      id="emp_nominee_terminal"></div>
                                </div>
                              </div>

                              <!-- Languages Known -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Languages Known</label></div>
                                  <div class="col-md-8"><input type="text" class="form-control input_color" name="emp_languages"
                                      id="emp_languages"></div>
                                </div>
                              </div>

                              <!-- Interested in Social Activity -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Interested in Social Activitie</label>
                                  </div>
                                  <div class="col-md-8">
                                    <select class="form-select input_color" name="emp_social_activity" id="emp_social_activity">
                                      <option value="selected" disabled>Select</option>
                                      <option value="Yes">Yes</option>
                                      <option value="No">No</option>
                                    </select>
                                    </div>
                                </div>
                              </div>

                              <!-- HandiDifferently Abled ? -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">HandiDifferently Abled?</label></div>
                                  <div class="col-md-8">
                                    <select class="form-select input_color" name="emp_handicapped" id="emp_handicapped">
                                      <option value="" selected disabled>Select</option>
                                      <option value="Yes">Yes</option>
                                      <option value="No">No</option>
                                    </select>
                                  </div>
                                </div>
                              </div>

                              <!-- If yes then details (HandiDifferently Abled) -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">If yes then details</label></div>
                                  <div class="col-md-8"><textarea rows="1" rows="1" class="form-control input_color" name="emp_handicap_detail"
                                      id="emp_handicap_detail"></textarea></div>
                                </div>
                              </div>

                              <!-- Ex-Serviceman -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Ex-Serviceman</label></div>
                                  <div class="col-md-8">
                                    <select class="form-select input_color" name="emp_ex_serviceman" id="emp_ex_serviceman">
                                      <option value="selected" disabled>Select</option>
                                      <option value="Yes">Yes</option>
                                      <option value="No">No</option>
                                    </select>
                                  </div>
                                </div>
                              </div>

                              <!-- If yes then details (Ex-Serviceman) -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">If yes then details</label></div>
                                  <div class="col-md-8"><textarea rows="1" class="form-control input_color" name="emp_ex_serviceman_detail"
                                      id="emp_ex_serviceman_detail"></textarea></div>
                                </div>
                              </div>

                              <!-- Previous Experience -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Previous Experience</label></div>
                                  <div class="col-md-8"><textarea rows="1" class="form-control input_color" name="emp_prev_experience"
                                      id="emp_prev_experience"></textarea></div>
                                </div>
                              </div>

                              <!-- Works Handelled -->
                              <div class="col-md-6 mb-3">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">emp_works_handled</label></div>
                                  <div class="col-md-8"><textarea rows="1" class="form-control input_color" name=""
                                      id=""></textarea></div>
                                </div>
                              </div>
                                <hr>
                              <!-- Submit Buttons -->
                              <div class="col-12 text-center mb-3 mt-3">
                                <button type="submit" id="saveBtn" class="btn btn-primary">Update</button>
                                <!-- <button type="reset" class="btn btn-danger">Cancel</button> -->
                              </div>

                            </div>
                          </form>



                        </div>
                      </div>
                      <div class="tab-pane" id="Address" role="tabpanel">



                        <div class="row">
                          <form method="post">
  <div class="row">

    <!-- Date -->
    <div class="col-md-6 mb-3">
      <div class="row align-items-center">
        <div class="col-md-4"><label class="form-label">Date</label></div>
        <div class="col-md-8">
          <input type="date" class="form-control input_color" name="" id="" placeholder="Select date">
        </div>
      </div>
    </div>

    <!-- Department -->
    <div class="col-md-6 mb-3">
      <div class="row align-items-center">
        <div class="col-md-4"><label class="form-label">Department</label></div>
        <div class="col-md-8">
          <select class="form-select input_color" name="" id="">
            <option value="" selected disabled>Select mode</option>
            <option value="Admin">Admin</option>
            <option value="Sales">Sales</option>
            <option value="Marketing">Marketing</option>
            <option value="Operations">Operations</option>
            <option value="Field">Field</option>
            <option value="Accounts & Finance">Accounts & Finance</option> 
            <option value="Accounts">Accounts</option>
            <option value="Finance">Finance</option>
            <option value="Creative">Creative</option>
            <option value="Design">Design</option>
            <option value="Compliance">Compliance</option>
            <option value="Legal">Legal</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Heirarchy -->
    <div class="col-md-6 mb-3">
      <div class="row align-items-center">
        <div class="col-md-4"><label class="form-label">Heirarchy</label></div>
        <div class="col-md-8">
          <input type="text" class="form-control input_color" name="" id="" placeholder="Enter hierarchy level">
        </div>
      </div>
    </div>

    <!-- Designation -->
    <div class="col-md-6 mb-3">
      <div class="row align-items-center">
        <div class="col-md-4"><label class="form-label">Designation</label></div>
        <div class="col-md-8">
          <input type="text" class="form-control input_color" name="" id="" placeholder="Enter designation">
        </div>
      </div>
    </div>

    <!-- Mode of Attendance -->
    <div class="col-md-6 mb-3">
      <div class="row align-items-center">
        <div class="col-md-4"><label class="form-label">Mode of Attendance</label></div>
        <div class="col-md-8">
          <select class="form-select input_color" name="" id="">
            <option value="" selected disabled>Select mode</option>
            <option value="Not Applicable">Not Applicable</option>
            <option value="Thumb Impression">Thumb Impression</option>
            <option value="Physical">Physical</option>
            <option value="Telephone">Telephone</option>
          </select>
        </div>
      </div>
    </div>

  </div>
</form>

                        </div>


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
<script type="text/javascript">
  function validateAllFormats() {
  let isValid = true;

  const panInput = document.getElementById('emp_pan');
  const panError = document.getElementById('pan-error');

  const tanInput = document.getElementById('emp_tan');
  const tanError = document.getElementById('tan-error');


  const submitBtn = document.getElementById('submitBtn');

  // ================= GSTIN VALIDATION =================
  const gstin = gstinInput.value.toUpperCase().trim();
  gstinInput.value = gstin;
  gstinError.textContent = "";

  if (gstin !== "") {
    if (gstin.length !== 15) {
      gstinError.textContent = "GSTIN must be 15 characters.";
      gstinError.style.color = 'red';
      isValid = false;
    } else {
      const gstPattern = /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/;
      if (!gstPattern.test(gstin)) {
        gstinError.textContent = "Invalid GSTIN format.";
        gstinError.style.color = 'red';
        isValid = false;
      } else {
        gstinError.textContent = "";
      }
    }
  }

  // ================= PAN VALIDATION =================
  const pan = panInput.value.toUpperCase().trim();
  panInput.value = pan;
  panError.textContent = "";

  if (pan !== "") {
    const panPattern = /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/;
    if (!panPattern.test(pan)) {
      panError.textContent = "Invalid PAN format. Use: AAAAA9999A";
      panError.style.color = 'red';
      isValid = false;
    } else {
      panError.textContent = "";
    }
  }

  // ================= TAN VALIDATION =================
  const tan = tanInput.value.toUpperCase().trim();
  tanInput.value = tan;
  tanError.textContent = "";

  if (tan !== "") {
    const tanPattern = /^[A-Z]{4}[0-9]{5}[A-Z]{1}$/;
    if (!tanPattern.test(tan)) {
      tanError.textContent = "Invalid TAN format. Use: AAAA99999A";
      tanError.style.color = 'red';
      isValid = false;
    } else {
      tanError.textContent = "";
    }
  }

  // ================= FINAL SUBMIT BUTTON =================
  submitBtn.disabled = !isValid;
}

  

  $('#saveEmployeeForm').on('submit', function(e) {
  e.preventDefault();

  const formData = $(this).serialize();

  $.ajax({
    type: 'POST',
    url: '<?= base_url("/employeesSave") ?>', 
    data: formData,
    dataType: 'json',
    success: function(response) {
      if (response.success) {
        Swal.fire({
          title: 'Success',
          text: response.message,
          icon: 'success',
          timer: 1500,
          showConfirmButton: false
        }).then(() => {
          window.location.href = "<?= base_url("/employeesSearch") ?>";
        });
      } else {
        Swal.fire('Error', response.message, 'error');
      }
    },
    error: function(xhr) {
      Swal.fire('Error', 'Something went wrong.', 'error');
    }
  });
});

</script>



<?= $this->endSection() ?>