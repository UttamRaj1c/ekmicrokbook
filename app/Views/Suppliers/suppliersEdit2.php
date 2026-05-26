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
            	 		<h6><a style="color: #303651;" href="">Data Center</a> / Suppliers </h6>
            	 	</div>
            	 	<div class="col-md-2">
            	 		
            	 	</div>
            	 	</div>


              <div class="col-xxl-12">
                <!-- <h5 class="reduceGap">Card Header Tabs</h5> -->
                <div class="card">
                  <div class="card-header align-items-center d-flex">
                    <div class="flex-grow-1 oveflow-hidden">
                      <p class="text-muted text-truncates mb-0">Update Suppliers</p>
                    </div>
                    <div class="flex-shrink-0 ms-2">
                      <ul class="nav justify-content-end nav-tabs-custom rounded card-header-tabs border-bottom-0"
                        role="tablist">
                        <li class="nav-item">
                          <a class="nav-link active " data-bs-toggle="tab" href="#Particulars" role="tab">
                            <i class=" ri-chat-check-line stepsvalidation2"></i>Particulars
                          </a>
                        </li>
                      </ul>
                    </div>
                  </div>
                  <div class="card-body">
                    <!-- Tab panes -->
                    <form id="supplierForm">
                    <div class="tab-content text-muted">
                      <div class="tab-pane active" id="Particulars" role="tabpanel">
                        <div class="live-preview">
                            <div class="row">
                              <!-- Name of Firm -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label class="form-label">Name of Firm</label>
                                  </div>
                                  <div class="col-md-8">
                                    <input type="hidden" name="sm_id" id="sm_id" value="<?= esc($supplier['sm_id'])?>">
                                    <input type="text" class="form-control input_color" name="sm_firm_name" id="sm_firm_name" placeholder="Enter Firm Name.." value="<?= esc($supplier['sm_firm_name'])?>">
                                  </div>
                                </div>
                              </div>

                              <!-- Nick Name* -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label class="form-label">Nick Name*</label>
                                  </div>
                                  <div class="col-md-8">
                                    <input type="text" class="form-control input_color" name="sm_nick_name" id="sm_nick_name" placeholder="Enter Nick Name..." value="<?= esc($supplier['sm_nick_name'])?>">
                                  </div>
                                </div>
                              </div>

                              <!-- Constitution -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label class="form-label">Constitution</label>
                                  </div>
                                  <div class="col-md-8">
                                    <input type="text" class="form-control input_color" name="sm_cons" id="sm_cons" placeholder="Enter Constitution.." value="<?= esc($supplier['sm_cons'])?>">
                                  </div>
                                </div>
                              </div>

                              <!-- PAN -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label class="form-label">PAN</label>
                                  </div>
                                  <div class="col-md-8">
                                    <input type="text" class="form-control input_color" name="sm_pan" id="sm_pan" placeholder="Enter PAN No.." oninput="validateAllFormats()" value="<?= esc($supplier['sm_pan'])?>">
                                    <p id="pan-error" class="text-danger"></p>
                                  </div>
                                  
                                </div>
                              </div>

                              <!-- TAN -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label class="form-label">TAN</label>
                                  </div>
                                  <div class="col-md-8">
                                    <input type="text" class="form-control input_color" name="sm_tan" id="sm_tan" placeholder="Enter TAN No..." oninput="validateAllFormats()" value="<?= esc($supplier['sm_tan'])?>">
                                     <p id="tan-error" class="text-danger"></p>
                                  </div>
                                 
                                </div>
                              </div>

                              <!-- Mobile No. -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label class="form-label">Mobile No.</label>
                                  </div>
                                  <div class="col-md-8">
                                    <input type="text" class="form-control input_color" name="sm_mobile_no" id="sm_mobile_no" placeholder="Enter Mobile No..." oninput="validateAllFormats()" value="<?= esc($supplier['sm_mobile_no'])?>">
                                    <p id="mobile-error" class="text-danger"></p>
                                    
                                  </div>
                                </div>
                              </div>

                              <!-- Email -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label class="form-label">Email</label>
                                  </div>
                                  <div class="col-md-8">
                                    <input type="email" class="form-control input_color" name="sm_mail" id="sm_mail" placeholder="Enter Mail..." oninput="validateAllFormats()" value="<?= esc($supplier['sm_mail'])?>">
                                    <p id="email-error" class="text-danger"></p>
                                  </div>
                                </div>
                              </div>

                              <!-- Address -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label class="form-label">Address</label>
                                  </div>
                                  <div class="col-md-8">
                                    <input type="text" class="form-control input_color" name="sm_address" id="sm_address" placeholder="Enter Address..." value="<?= esc($supplier['sm_address'])?>">
                                  </div>
                                </div>
                              </div>

                              <!-- GSTIN -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label class="form-label">GSTIN</label>
                                  </div>
                                  <div class="col-md-8">
                                    <input type="text" class="form-control input_color" name="sm_gstin" id="sm_gstin" placeholder="Enter GSTIN No..." oninput="validateAllFormats()" value="<?= esc($supplier['sm_gstin'])?>">
                                    <p id="gstin-error" class="text-danger"></p>
                                  </div>
                                </div>
                              </div>

                              <!-- IEC Code -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label class="form-label">IEC Code</label>
                                  </div>
                                  <div class="col-md-8">
                                    <input type="text" class="form-control input_color" name="sm_iec_code" id="sm_iec_code" placeholder="Enter IEC Code..." value="<?= esc($supplier['sm_iec_code'])?>">
                                  </div>
                                </div>
                              </div>

                              <!-- Country -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label class="form-label">Country</label>
                                  </div>
                                  <div class="col-md-8">
                                    <input type="text" class="form-control input_color" name="sm_country" id="sm_country" placeholder="Enter Country Name..." value="<?= esc($supplier['sm_country'])?>">
                                  </div>
                                </div>
                              </div>

                              <!-- SEZ ? -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label class="form-label">SEZ ?</label>
                                  </div>
                                  <div class="col-md-8">
                                   <select class="form-select input_color" name="sm_sez" id="sm_sez">
  <option value="">Select</option>
  <option value="Yes" <?= ($supplier['sm_sez'] === 'Yes') ? 'selected' : '' ?>>Yes</option>
  <option value="No" <?= ($supplier['sm_sez'] === 'No') ? 'selected' : '' ?>>No</option>
</select>

                                  </div>
                                </div>
                              </div>

                              <!-- RCM Applicable ? -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label class="form-label">RCM Applicable ?</label>
                                  </div>
                                  <div class="col-md-8">
                                   <select class="form-select input_color" name="sm_rcm_app" id="sm_rcm_app">
  <option value="">Select</option>
  <option value="Yes" <?= ($supplier['sm_rcm_app'] === 'Yes') ? 'selected' : '' ?>>Yes</option>
  <option value="No" <?= ($supplier['sm_rcm_app'] === 'No') ? 'selected' : '' ?>>No</option>
</select>

                                  </div>
                                </div>
                              </div>

                              <!-- Contact Name -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label class="form-label">Contact Name</label>
                                  </div>
                                  <div class="col-md-8">
                                    <input type="text" class="form-control input_color" name="sm_contact_name" id="sm_contact_name" placeholder="Enter Contact Name..." value="<?= esc($supplier['sm_contact_name'])?>">
                                  </div>
                                </div>
                              </div>

                              <!-- Contact Mail Id -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label class="form-label">Contact Mail Id</label>
                                  </div>
                                  <div class="col-md-8">
                                    <input type="email" class="form-control input_color" name="sm_contact_mail" id="sm_contact_mail" placeholder="Enter Contact Mail.." oninput="validateAllFormats()" value="<?= esc($supplier['sm_contact_mail'])?>">
                                    <p id="contact-email-error" class="text-danger"></p>
                                  </div>
                                </div>
                              </div>

                              <!-- Credit Period -->
                              <div class="col-md-6">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label class="form-label">Credit Period</label>
                                  </div>
                                  <div class="col-md-8">
                                    <input type="text" class="form-control input_color" name="sm_credit_period" id="sm_credit_period" placeholder="Enter Credit Period..." value="<?= esc($supplier['sm_credit_period'])?>">
                                  </div>
                                </div>
                              </div>

                              <!-- Remarks -->
                              <div class="col-md-6 mb-3">
                                <div class="row align-items-center">
                                  <div class="col-md-4">
                                    <label class="form-label">Remarks</label>
                                  </div>
                                  <div class="col-md-8">
                                    <input type="text" class="form-control input_color" name="sm_remarks" id="sm_remarks" placeholder="Enter Remarks" value="<?= esc($supplier['sm_remark'])?>">
                                  </div>
                                </div>
                              </div>
                              <!-- Submit Buttons -->
                               <hr>
                              <div class="col-lg-12 text-center mt-3">
                  		          <button type="button" id="submitBtn" class="btn btn-primary">Update</button>
                  	              </div>
                            </div>
                        </div>
                      </div>
                    </div>
                    </form>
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

  const panInput = document.getElementById('sm_pan');
  const panError = document.getElementById('pan-error');

  const gstinInput = document.getElementById('sm_gstin');
  const gstinError = document.getElementById('gstin-error');

  const tanInput = document.getElementById('sm_tan');
  const tanError = document.getElementById('tan-error');

  const emailInput = document.getElementById('sm_mail');
  const emailError = document.getElementById('email-error');

  const emailContactInput = document.getElementById('sm_contact_mail');
  const emailContactError = document.getElementById('contact-email-error');

  const mobileInput = document.getElementById('sm_mobile_no');
  const mobileError = document.getElementById('mobile-error');

  const contactInput = document.getElementById('sm_contact_no');
  const contactError = document.getElementById('contact-error');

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

  // ================= EMAIL VALIDATION =================
  const email = emailInput.value.trim();
  emailError.textContent = "";

  if (email !== "") {
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
      emailError.textContent = "Invalid email format.";
      emailError.style.color = 'red';
      isValid = false;
    } else {
      emailError.textContent = "";
    }
  }

  // ================= CONTACT EMAIL VALIDATION =================
  const contactEmail = emailContactInput.value.trim();
  emailContactError.textContent = "";

  if (contactEmail !== "") {
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(contactEmail)) {
      emailContactError.textContent = "Invalid contact email format.";
      emailContactError.style.color = 'red';
      isValid = false;
    } else {
      emailContactError.textContent = "";
    }
  }

  // ================= MOBILE NUMBER VALIDATION =================
  const mobile = mobileInput.value.trim();
  mobileError.textContent = "";

  if (mobile !== "") {
    const mobilePattern = /^[6-9][0-9]{9}$/;
    if (!mobilePattern.test(mobile)) {
      mobileError.textContent = "Enter a valid 10-digit mobile number.";
      mobileError.style.color = 'red';
      isValid = false;
    } else {
      mobileError.textContent = "";
    }
  }

  // ================= CONTACT NUMBER VALIDATION =================
  const contact = contactInput.value.trim();
  contactError.textContent = "";

  if (contact !== "") {
    const contactPattern = /^[0-9]{10}$/;
    if (!contactPattern.test(contact)) {
      contactError.textContent = "Contact number must be 10 digits.";
      contactError.style.color = 'red';
      isValid = false;
    } else {
      contactError.textContent = "";
    }
  }

  // ================= FINAL SUBMIT BUTTON =================
  submitBtn.disabled = !isValid;
}


const BASE_URL = window.BASE_URL || '/';

$('#submitBtn').on('click', function (e) {
  e.preventDefault();

  const form = document.getElementById('supplierForm');
  const formData = new FormData(form);
  const $btn = $(this);
  $btn.prop('disabled', true);

  $.ajax({
    url: "<?= base_url('/suppliersUpdate') ?>",
    type: "POST",
    data: formData,
    contentType: false,
    processData: false,
    dataType: 'json',
    success: function (response) {
      $btn.prop('disabled', false);

      if (response.success && response.smId) {
        Swal.fire({
          icon: 'success',
          title: 'Success!',
          text: response.message || 'Supplier updated successfully!',
        }).then(() => {
          window.location.href = BASE_URL + 'suppliersSearch';
        });
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Oops!',
          text: response.message || 'Something went wrong.',
        });
      }
    },
    error: function (xhr) {
      $btn.prop('disabled', false);
      Swal.fire({
        icon: 'error',
        title: 'Error!',
        html: xhr.responseText || 'Unexpected error occurred.',
      });
    }
  });
});





</script>







<?= $this->endSection() ?>