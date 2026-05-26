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
                  <h6><a style="color: #303651;" href="">Data Center</a> / Employees Add </h6>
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
                      <p class="text-muted text-truncates mb-0">Create New My Employees</p>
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
                                      id="emp_name"></div>
                                </div>
                              </div>

                              <!-- Nick Name* -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Nick Name*</label></div>
                                  <div class="col-md-8"><input type="text" class="form-control input_color" name="emp_nick_name"
                                      id="emp_nick_name"></div>
                                </div>
                              </div>

                              <!-- PAN -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">PAN</label></div>
                                  <div class="col-md-8"><input type="text" class="form-control input_color" name="emp_pan"
                                      id="emp_pan" oninput="validateAllFormats()">
                                        <p id="pan-error" class="text-danger"></p>
                                    </div>
                                </div>
                              </div>

                              <!-- Aadhar -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Aadhar</label></div>
                                  <div class="col-md-8"><input type="text" class="form-control input_color" name="emp_aadhar"
                                      id="emp_aadhar"></div>
                                </div>
                              </div>

                              <!-- Photo -->
                              <div class="col-md-6 gap-3">

                                <div class="row">
                                  <div class="col-md-4">
                                      <label class="form-label">Photos</label>
                                  </div>
                                  <div class="col-md-8">
                                     <button type="button" class="btn btn-primary w-100" onclick="handleUploadButtonClick('photo')"><img width="20px" src="<?= base_url(); ?>assets/images/up.png" alt=""></button><?= $this->include('partials/upload_file_director') ?>
                                  </div>
                                </div>
                              
                              </div>

                              <!-- Date of Birth -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Date of Birth</label></div>
                                  <div class="col-md-8"><input type="date" class="form-control input_color" name="emp_dob"
                                      id="emp_dob"></div>
                                </div>
                              </div>

                              <!-- Gender -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Gender</label></div>
                                  <div class="col-md-8">
                                    <select class="form-select input_color" name="emp_gender" id="emp_gender">
                                      <option value="selected" disabled>Select</option>
                                      <option value="Male">Male</option>
                                      <option value="Female">Female</option>
                                      <option value="Transegender">Transegender</option>
                                    </select>
                                  </div>
                                </div>
                              </div>

                              <!-- Father -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Father</label></div>
                                  <div class="col-md-8"><input type="text" class="form-control input_color" name="emp_father"
                                      id="emp_father"></div>
                                </div>
                              </div>

                              <!-- Spouse -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Spouse</label></div>
                                  <div class="col-md-8"><input type="text" class="form-control input_color" name="emp_spouse"
                                      id="emp_spouse"></div>
                                </div>
                              </div>

                              <!-- Qualification -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Qualification</label></div>
                                  <div class="col-md-8"><input type="text" class="form-control input_color" name="emp_qualification"
                                      id="emp_qualification"></div>
                                </div>
                              </div>

                              <!-- Computer Literacy -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Computer Literacy</label></div>
                                  <div class="col-md-8"><input type="text" class="form-control input_color" name="emp_computer_literacy"
                                      id="emp_computer_literacy"></div>
                                </div>
                              </div>

                              <!-- Address -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Address</label></div>
                                  <div class="col-md-8"><textarea rows="1" class="form-control input_color" name="emp_address"
                                      id="emp_address"></textarea></div>
                                </div>
                              </div>

                              <!-- Marital Status -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Marital Status</label></div>
                                  <div class="col-md-8">
                                    <select class="form-select input_color" name="emp_marital_status" id="emp_marital_status">
                                      <option value="selected" disabled>Select</option>
                                      <option value="Marriade">Marriade</option>
                                      <option value="Unmarried">Unmarried</option>
                                    </select>
                                  </div>
                                </div>
                              </div>

                              <!-- Date of Marriage -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4"><label class="form-label">Date of Marriage</label></div>
                                  <div class="col-md-8"><input type="date" class="form-control input_color" name="emp_marriage_date"
                                      id="emp_marriage_date"></div>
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
                                <button type="submit" id="saveBtn" class="btn btn-primary">Save</button>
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

function toggleSelectAllFiles(source) {
  document.querySelectorAll('.file-select-checkbox').forEach(cb => cb.checked = source.checked);
}

function handleUploadButtonClick(docType) {
  currentUploadType = docType;
  document.getElementById('docUploadName').innerText = {
    'photo': 'Photos',
   
  }[docType] || 'Document Upload';

  const din = $('#dm_din').val();
  loadFileList(din, docType);
  const uploadModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('uploadModal'));
  uploadModal.show();
}

function uploadDoc() {
  const din = $('#dm_din').val();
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
    success: function (response) {
      if (response.success) {
        Swal.fire('Uploaded', 'Files uploaded successfully.', 'success');
        resetUploadModal();
        $('#uploadLoader').hide();
        loadFileList($('#dm_din').val(), currentUploadType);
      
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
                  data-file-din="${din}">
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
    error: function (xhr, status, error) {
      console.error("Failed to load files:", error, xhr.responseText);
      fileListContainer.innerHTML = '<div class="text-danger">Failed to load uploaded files.</div>';
      uploadBtn.textContent = 'Upload Files';
    }
  });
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
          din: din,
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
        'fileIds[]': fileIds,  // 👈 ensures proper array send without overwriting keys
        din: din,
        docType: docType
      },
      traditional: true,  // 👈 required to send arrays properly in jQuery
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
    url: '/createZipFromFilesDirector',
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

  zip.generateAsync({ type: "blob" })
    .then(function (content) {
      const zipFileName = `files_${Date.now()}.zip`;
      const link = document.createElement("a");
      link.href = URL.createObjectURL(content);
      link.download = zipFileName;
      link.click();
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
















</script>



<?= $this->endSection() ?>