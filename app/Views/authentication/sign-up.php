

<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">

<head>

  <meta charset="utf-8" />
  <title>Sign Up | EKmicrobook - Admin & Dashboard </title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
  <meta content="Themesbrand" name="author" />
  <!-- App favicon -->
  <link rel="shortcut icon" href="assets/images/favicon.ico">

  <!-- Layout config Js -->
  <script src="assets/js/layout.js"></script>
  <!-- Bootstrap Css -->
  <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
  <!-- Icons Css -->
  <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
  <!-- App Css-->
  <link href="assets/css/app.min.css" rel="stylesheet" type="text/css" />
  <!-- custom Css-->
  <link href="assets/css/custom.min.css" rel="stylesheet" type="text/css" />

<link href="<?= base_url('assets/css/aditional.css')?>" rel="stylesheet" type="text/css" />



<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style type="text/css">

  .password_check{
      display: none;
     }
   .password_check ul{
    padding: 0px;
    margin: 0 0 15px;
    list-style: none;
   }
   .password_check ul li{
    margin-bottom: 8px;
    color: red;
    
   }
   .password_check ul li span::before{
    content: "❌";
   }
   .password_check ul li.active span::before{
    content: "✅";
   }
   .password_check ul li.active{
    color: #00d26a;

   }
</style>


</head>

<body>

  
  <div class="auth-page-wrapper pt-5">
    <!-- auth page bg -->
    <div class="auth-one-bg-position auth-one-bg" id="auth-particles">
      <div class="bg-overlay"></div>

      <div class="shape">
        <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 1440 120">
          <path d="M 0,36 C 144,53.6 432,123.2 720,124 C 1008,124.8 1296,56.8 1440,40L1440 140L0 140z"></path>
        </svg>
      </div>
    </div>

    <!-- auth page content -->
    <div class="auth-page-content">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="text-center mt-sm-5 mb-4 text-white-50">
              <div>
                <a href="index.html" class="d-inline-block auth-logo">
                  <img src="assets/images/logo-light.png" alt="" height="50">
                </a>
              </div>
              <p class="mt-3 fs-15 fw-medium">Premium Admin & Dashboard Template</p>
            </div>
          </div>
        </div>
        <!-- end row -->

        <div class="row justify-content-center">
          <div class="col-md-8 col-lg-6 col-xl-12">
            <div class="card mt-4">

              <div class="card-body p-4">
                <div class="p-2 mt-4">
                  <div class="card-body p-4">
                    <div class="text-center mt-2">
                      <h5 class="text-primary">Create New Account</h5>
                      <p class="text-muted">Step <span id="step-number">1</span> of 3</p>
                    </div>
                    <div class="p-2 mt-4">
                      <form id="multiStepForm" method="post" action="<?= base_url('saveData') ?>">
                        <!-- Step 1 -->
                        <div class="step" id="step-1">
                          <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" id="email" placeholder="Abn@gmail.com" class="form-control input_color" required>
                            <p class="message text-danger mt-1" id="message"></p> 
                              

                          </div>
                          
                         <div class="mb-3 position-relative">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control input_color" id="password_validation2" name="password" placeholder="Enter Password">
                            <span id="passwordFeedback" style="margin-top: 5px;"></span>
                          
                          </div>
                          <div class="password_check">
                            <ul>
                              <li class="uppercase" ><span></span>One Uppercase letter</li>
                              <li class="lowercase" ><span></span>One Lowercase letter</li>
                              <li class="digit" ><span></span>One Digit</li>
                              <li class="special_character" ><span></span>One special character</li>
                              <li class="pass_length" ><span></span>At Lest 8 characters</li>
                            </ul>
                          </div>
                          <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input data-match="#password" type="password" placeholder="********" class="form-control input_color" required>
                            <span id="password_error" class="text-danger"></span>
                          </div>
                        </div>
                        <!-- Step 2 -->
                        <div class="step" id="step-2">
                          <div class="row">
                            <div class="col-lg-4">
                              <div class="mb-3">
                               <label class="form-label">Company Name</label>
                               <input type="text" name="company_name" placeholder="Company Name" class="form-control input_color" required>

                              </div>
                            </div>
                             <div class="col-lg-4">
                              <div class="mb-3">
                              <label>Date of Foundation</label>
                              <input type="date" class="form-control input_color" name="dof" placeholder="">

                              </div>
                            </div>
                             <div class="col-lg-4">
                              <div class="mb-3">
                               <label>GST No</label>
                               <input type="text" class="form-control input_color" id="gst_no" name="gst_no" placeholder="GST No" oninput="validateAllFormats()"  maxlength="15">
                               <p id="gstin-error" style="color: red;"></p>
                               
                              </div>
                             </div>
                             <div class="col-lg-4">
                              <div class="mb-3">
                               <label>PAN No</label>
                               <input type="text" class="form-control input_color" id="pan_no" name="pan_no" placeholder="PAN No" oninput="validateAllFormats()" maxlength="10">
                               <p id="panFeedback" style="color: red;"></p>
                               
                              </div>
                              
                             </div>
                             <div class="col-lg-4">
                              <div class="mb-3">
                               <label>TAN No</label>
                                <input type="text" class="form-control input_color" id="tan_no" name="tan_no" placeholder="TAN No" oninput="validateAllFormats()" maxlength="10">
                                <p id="tanFeedback" style="color: red;"></p>
                                
                                
                              </div>
                             </div>
                             <div class="col-lg-4">
                              <div class="mb-3">
                               <label> ESIC No</label>
                              <input type="text" class="form-control input_color" id="esic" name="esic" placeholder="ESIC No" maxlength="17">
                              </div>
                             </div>
                             <div class="col-lg-4">
                              <div class="mb-3">
                               <label>EPF No</label>
                               <input type="text" class="form-control input_color" id="epf" name="epf" placeholder="EPF No" maxlength="22">
                              </div>
                             </div>
                             <div class="col-lg-4">
                              <div class="mb-3">
                               <label>Types of User</label>
                               <select class="form-control input_color" name="type_of_user" id="type_of_user">
                                 <option selected disabled>Select User</option>
                                 <option value="Company Secretary">Company Secretary</option>
                                 <option value="Chartered Accountant">Chartered Accountant</option>
                                 <option value="Cost & Management Accountant">Cost & Management Accountant</option>
                                 <option value="Advocate">Advocate</option>
                                 <option value="Company">Company</option>
                                 <option value="Others">Others</option>
                               </select>
                              </div>
                             </div>
                              <div class="col-lg-4">
                              <div class="mb-3">
                               <label>Name of Services</label>
                               <select class="form-control input_color" name="name_of_service" id="name_of_service">
                                 <option selected disabled>Select Services</option>
                                 <option value="Company">Company </option>
                                 <option value="Law">Law </option>
                                 <option value="Income Tax">Income Tax</option>
                                 <option value="Goods & Services Tax">Goods & Services Tax</option>
                                 <option value="Accounting">Accounting</option>
                                 <option value="Book Keeping">Book Keeping</option>
                                 <option value="Statutory Audit">Statutory Audit</option>
                                 <option value="Tax Audit">Tax Audit</option>
                                 <option value="Internal Audit">Internal Audit</option>
                                 <option value="Secretarial Audit">Secretarial Audit</option>
                                 <option value="Trade Marks and Others IPRs">Trade Marks and Others IPRs</option>
                               </select>
                              </div>
                             </div>
                             <div class="col-lg-4">
                              <div class="mb-3">
                               <label>Address 1</label>
                               <input type="text" class="form-control input_color" id="address1" name="address1" placeholder="Address 1">
                              </div>
                             </div>
                             <div class="col-lg-4">
                              <div class="mb-3">
                              <label>Address 2 (optional)</label>
                               <input type="text" class="form-control input_color" id="address2" name="address2" placeholder="Address 2 (optional)">
                              </div>
                             </div>
                             <div class="col-lg-4">
                              <div class="mb-3">
                               <label>Address 3 (optional)</label>
                               <input type="text" class="form-control input_color" id="address3" name="address3" placeholder="Address  (optional)">
                              
                              </div>
                             </div>
                            <div class="col-lg-4">
  <div class="mb-3">
    <label>Pin Code</label>
    <input type="text" id="pin_code" name="pin_code" class="form-control input_color"
      placeholder="Enter Pin Code" maxlength="6" pattern="\d{6}" inputmode="numeric"
      oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);"
      onblur="getDetailsByPin(this.value)">
  </div>
</div>

<div class="col-lg-4">
  <div class="mb-3">
    <label>State</label>
    <select id="state" name="state" class="form-control input_color" onchange="getDistrictsByState(this.value)">
      <option value="">Select State</option>
    </select>
  </div>
</div>
                            <div class="col-lg-4">
                              <div class="mb-3">
                               <label>Owner Name</label>
                               <input type="text" class="form-control input_color" id="name_owner" name="name_owner" placeholder="Owner Name">
                              </div>
                             </div>


                              <div class="col-lg-4">
                              <div class="mb-3">
                               <label>Owner Mobile No</label>
                                <div class="input-group">
                                <select name="country_code" id="country_code" class="form-select input_color" style="max-width: 120px;">
                                <?php foreach ($countries as $country): ?>
                                <option value="<?= $country['phonecode'] ?>" <?= ($country['phonecode'] == '91' && $country['iso'] == 'IN') ? 'selected' : '' ?>>
                                <?= $country['phonecode'] ?> (<?= $country['iso'] ?>)
                                </option>
                              <?php endforeach; ?>
                            </select>
                            <input type="number" name="contact_owner"class="form-control input_color "placeholder="Mobile Number" id="contact_owner" minlength="10" maxlength="10">
                                        </div>
                              </div>
                             </div>
                             <div class="col-lg-4">
                              <div class="mb-3">
                               <label>Owner Email Id</label>
                               <input type="text" class="form-control input_color" name="email_owner" id="email_owner" placeholder="Owner Email Id" required>
                              </div>
                             </div>

                             
                             <div class="col-lg-4">
                              <div class="mb-3">
                               <label>Contact Name</label>
                               <input type="text" class="form-control input_color" name="contact_name" placeholder="Contact Name" required>
                              </div>
                             </div>
                             <div class="col-lg-4">
                              <div class="mb-3">
                                  <label>Contact Mobile No</label>
                                <div class="input-group">
                                <select name="country_code" id="country_code" class="form-select input_color" style="max-width: 120px;">
                                <?php foreach ($countries as $country): ?>
                                <option value="<?= $country['phonecode'] ?>" <?= ($country['phonecode'] == '91' && $country['iso'] == 'IN') ? 'selected' : '' ?>>
                                <?= $country['phonecode'] ?> (<?= $country['iso'] ?>)
                                </option>
                              <?php endforeach; ?>
                            </select>
                            <input type="number" name="contact_no"class="form-control input_color "placeholder="Mobile Number" id="contact_no" minlength="10" maxlength="10">
                                        </div>
                              </div>
                             </div>



                          </div>
                          <!-- Add more fields as required for Step 2 -->
                        </div>
                        <!-- Step 3 (Review) -->
                        <div class="step d-none" id="step-3">
                            <h5 class="text-center">Review Your Information Before Submitting.</h5>
                            <table class="table align-middle account-table table-nowrap">
                              <tbody id="reviewContent">
                                
                              </tbody>
                            </table>
                         
                        </div>
                        <!-- Navigation Buttons -->
                        <div class="d-flex justify-content-between mt-4">
                          <button type="button" class="btn btn-secondary d-none" id="prevBtn">Previous</button>
                          <button type="button" class="btn btn-success" id="nextBtn">Next</button>
                        </div>
                      </form>

                    </div>
                  </div>

                </div>
              </div>
              <!-- end card body -->
            </div>
            <!-- end card -->

            <div class="mt-4 text-center">
              <p class="mb-0">Already have an account ? <a href="<?= base_url('/')?>" class="fw-semibold text-primary text-decoration-underline"> Signin </a> </p>
            </div>

          </div>
        </div>
        <!-- end row -->
      </div>
      <!-- end container -->
    </div>
    <!-- end auth page content -->

    <!-- footer -->
    <footer class="footer">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="text-center">
              <p class="mb-0 text-muted">&copy;
                <script>
                  document.write(new Date().getFullYear())
                </script> Ekmicrobool. Crafted with <i class="mdi mdi-heart text-danger"></i> by Bitloom
              </p>
            </div>
          </div>
        </div>
      </div>
    </footer>
    <!-- end Footer -->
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
      $('#state').html('<option>Loading...</option>');
    },
    success: function (res) {
      if (res.success) {
        // Populate state
        $('#state').html(`<option value="${res.data.state}">${res.data.state}</option>`)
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
  $('#state').html('<option value="">Select State</option>');
  $('#city').html('<option value="">Select City</option>');
}


















  // Password Check 

  $(document).ready(function () {
    $('#password_validation2').on('focus', function () {
      $('.password_check').slideDown();
    });

    $('#password_validation2').on('blur', function () {
      $('.password_check').slideUp();
    });

    $('#password_validation2').on('keyup', function () {

      const passValue = $(this).val();

      const hasUppercase = /[A-Z]/.test(passValue);
      const hasLowercase = /[a-z]/.test(passValue);
      const hasDigit = /[0-9]/.test(passValue);
      const hasSpecialChar = /[!@#$%^&*]/.test(passValue);
      const hasMinLength = passValue.length >= 8;

      $('.uppercase').toggleClass('active', hasUppercase);
      $('.lowercase').toggleClass('active', hasLowercase);
      $('.digit').toggleClass('active', hasDigit);
      $('.special_character').toggleClass('active', hasSpecialChar);
      $('.pass_length').toggleClass('active', hasMinLength);

      if (hasUppercase && hasLowercase && hasDigit && hasSpecialChar && hasMinLength) {
        $('#passwordFeedback').text(" ").css('color', 'green');
        $('#nextBtn').prop('disabled', false);
      } else {
        $('#passwordFeedback').text("Password does not meet all requirements").css('color', 'red');
        $('#nextBtn').prop('disabled', true);
      }
    });
  });



 
</script>
<script type="text/javascript">

// VALIDATION GST PAN TAN

function validateAllFormats() {
  const gstinInput = document.getElementById('gst_no');
  const panInput = document.getElementById('pan_no');
  const tanInput = document.getElementById('tan_no');

  const gstinError = document.getElementById('gstin-error');
  const panFeedback = document.getElementById('panFeedback');
  const tanFeedback = document.getElementById('tanFeedback');

  const submitBtn = document.getElementById('nextBtn');

  let isValid = true;

  // ================= GSTIN VALIDATION =================
  const gstin = gstinInput.value.toUpperCase().trim();
  gstinInput.value = gstin;
  gstinError.textContent = "";

  if (gstin !== "") {
    if (gstin.length !== 15) {
      gstinError.style.color = 'red';
      gstinError.textContent = "GSTIN must be 15 characters";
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
        gstinError.textContent = "First 2 characters must be digits (state code)";
        isValid = false;
      } else if (!/^[A-Z]{5}$/.test(panAlpha)) {
        gstinError.textContent = "Characters 3 to 7 must be uppercase letters";
        isValid = false;
      } else if (!/^[0-9]{4}$/.test(panDigits)) {
        gstinError.textContent = "Characters 8 to 11 must be digits";
        isValid = false;
      } else if (!/^[A-Z]$/.test(panLastAlpha)) {
        gstinError.textContent = "12th character must be an uppercase letter";
        isValid = false;
      } else if (!/^[1-9A-Z]$/.test(entityCode)) {
        gstinError.textContent = "13th character must be a digit (1-9) or uppercase letter";
        isValid = false;
      } else if (zChar !== 'Z') {
        gstinError.textContent = "14th character must be 'Z'";
        isValid = false;
      } else if (!/^[0-9A-Z]$/.test(checkDigit)) {
        gstinError.textContent = "15th character must be a digit or uppercase letter";
        isValid = false;
      } else {
        gstinError.style.color = 'green';
        gstinError.textContent = "";
      }
    }
  }

  // ================= PAN VALIDATION =================
  const pan = panInput.value.toUpperCase().trim();
  panInput.value = pan;
  panFeedback.textContent = "";

  if (pan !== "") {
    const panPattern = /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/;

    if (!panPattern.test(pan)) {
      panFeedback.style.color = 'red';
      panFeedback.textContent = "Invalid PAN format. Use: AAAAA9999A";
      isValid = false;
    } else {
      panFeedback.style.color = 'green';
      panFeedback.textContent = "";
    }
  }

  // ================= TAN VALIDATION =================
  const tan = tanInput.value.toUpperCase().trim();
  tanInput.value = tan;
  tanFeedback.textContent = "";

  if (tan !== "") {
    const tanPattern = /^[A-Z]{4}[0-9]{5}[A-Z]{1}$/;

    if (!tanPattern.test(tan)) {
      tanFeedback.style.color = 'red';
      tanFeedback.textContent = "Invalid TAN format. Use: AAAA99999A";
      isValid = false;
    } else {
      tanFeedback.style.color = 'green';
      tanFeedback.textContent = "";
    }
  }

  // ================= SUBMIT BUTTON =================
  submitBtn.disabled = !isValid;
}

</script>


<script>

   // error hide 

    document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("multiStepForm");
    const inputs = form.querySelectorAll("input[required]");
    const nextBtn = document.getElementById("nextBtn");

    // Hide error messages on input
    inputs.forEach(input => {
        input.addEventListener("input", function () {
            const errorMessage = this.nextElementSibling;
            if (errorMessage && errorMessage.classList.contains("error-message")) {
                if (this.value.trim() !== "") {
                    errorMessage.textContent = "";
                }
            }
        });
    });

    
    nextBtn.addEventListener("click", function (event) {
        let hasError = false;

        inputs.forEach(input => {
            const errorMessage = input.nextElementSibling;
            if (errorMessage && errorMessage.classList.contains("error-message")) {
                if (input.value.trim() === "") {
                    errorMessage.textContent = "This field is required.";
                    hasError = true;
                } else {
                    errorMessage.textContent = "";
                }
            }
        });

        if (hasError) {
            event.preventDefault(); 
        }
    });
});




// Gst no fill after required fileds

document.addEventListener("DOMContentLoaded", function () {
    const gstInput = document.getElementById("gst_no");
    const addressInput = document.getElementById("address1");
    const stateInput = document.querySelector("input[name='state']");
    const pinCodeInput = document.querySelector("input[name='pin_code']");
    const pan = document.querySelector("input[name='pan_no']");
    const tan = document.querySelector("input[name='tan_no']");
    const form = document.getElementById("multiStepForm");

    const errorMessages = {
        gst: document.getElementById("gst-error"),
        address: document.getElementById("address-error"),
        state: document.getElementById("state-error"),
        pinCode: document.getElementById("pincode-error"),
        pan: document.getElementById("pan-error"),
        tan: document.getElementById("tan-error")
    };

    const inputs = [
        { field: addressInput, error: errorMessages.address },
        { field: stateInput, error: errorMessages.state },
        { field: pinCodeInput, error: errorMessages.pinCode },
        { field: pan, error: errorMessages.pan },
        { field: tan, error: errorMessages.tan }
    ];

    // Real-time validation: hide error on valid input
    inputs.forEach(({ field, error }) => {
        if (field) {
            field.addEventListener("input", function () {
                if (field.checkValidity() && error) {
                    error.style.display = "none";
                }
            });
        }
    });

    function toggleRequiredFields() {
        const gstFilled = gstInput.value.trim() !== "";

        inputs.forEach(({ field, error }) => {
            if (!field) return;

            if (gstFilled) {
                field.setAttribute("required", "required");
            } else {
                field.removeAttribute("required");
                if (error) error.style.display = "none";
            }
        });
    }

    gstInput.addEventListener("input", toggleRequiredFields);

    form.addEventListener("submit", function (event) {
        toggleRequiredFields();

        if (!form.checkValidity()) {
            event.preventDefault();

            // Show error messages for invalid fields
            inputs.forEach(({ field, error }) => {
                if (field && !field.checkValidity() && error) {
                    error.style.display = "block";
                }
            });
        }
    });

    toggleRequiredFields(); // Initialize on page load
});



// Email Check DB


 $(document).ready(function() 
  {
    $("#email").keyup(function() 
    {
        var email = $(this).val();

        if (email.length > 3) 
        {
            $.ajax({
                url: "<?= base_url('/check-email') ?>",
                type: "POST",
                data: { email: email },
                dataType: "json",
                success: function(response) 
                {
                    $("#message").html(response.message);

                     if (response.status === "success") 
                     {
                        $("#nextBtn").prop("disabled", true); // Disable button
                    } else 
                    {
                        $("#nextBtn").prop("disabled", false); // Enable button
                    }
                },
                error: function(xhr, status, error) 
                {
                    console.log("AJAX Error: ", xhr.responseText);

                    $("#message").html("Server error. Please try again.");

                     $("#nextBtn").prop("disabled", true);
                }
            });
        } else 
        {
            $("#message").html("");
            
             $("#nextBtn").prop("disabled", true);
        }
    });
});

 // Next Type


 document.addEventListener("DOMContentLoaded", function () {
    let currentStep = 1;
    const steps = document.querySelectorAll(".step");
    const nextBtn = document.getElementById("nextBtn");
    const prevBtn = document.getElementById("prevBtn");
    const stepNumber = document.getElementById("step-number");

    function showStep(step) {
        steps.forEach((s, index) => {
            s.classList.toggle("d-none", index + 1 !== step);
        });

        prevBtn.classList.toggle("d-none", step === 1);
        nextBtn.textContent = step === steps.length ? "Submit" : "Next";
        stepNumber.textContent = step;
    }

   function validateStep(step) {
    let isValid = true;
    let stepFields = document.querySelectorAll(`#step-${step} input[required]`);

    stepFields.forEach(input => {
        let errorField = input.nextElementSibling;

        // Create error message element if not present
        if (!errorField || !errorField.classList.contains("error-message")) {
            errorField = document.createElement("p");
            errorField.classList.add("error-message", "text-danger", "mt-1");
            input.parentNode.appendChild(errorField);
        }

        // Real-time correction logic: hide error when user fixes input
        input.addEventListener("input", function () {
            if (input.type === "email") {
                if (/^\S+@\S+\.\S+$/.test(input.value)) {
                    errorField.textContent = "";
                    input.classList.remove("bg-danger-subtle", "rounded-2", "p-2");
                }
            } else if (input.value.trim() !== "") {
                errorField.textContent = "";
                input.classList.remove("bg-danger-subtle", "rounded-2", "p-2");
            }

            // Extra: Handle password confirmation live
            if (input.getAttribute("data-match") === "#password") {
                const password = document.querySelector('input[name="password"]').value;
                if (input.value === password) {
                    errorField.textContent = "";
                    input.classList.remove("bg-danger-subtle", "text-white", "rounded-2", "p-2");
                }
            }
        });

        // Validation checks
        if (input.value.trim() === "") {
            errorField.textContent = "This field is required.";
            input.classList.add("bg-danger-subtle", "rounded-2", "p-2");
            isValid = false;
        } else if (input.type === "email" && !/^\S+@\S+\.\S+$/.test(input.value)) {
            errorField.textContent = "Enter a valid email address.";
            input.classList.add("bg-danger-subtle", "rounded-2", "p-2");
            isValid = false;
        } else if (input.name === "password" || input.getAttribute("data-match") === "#password") {
            let password = document.querySelector('input[name="password"]')?.value || "";
            let confirmPassword = document.querySelector('input[data-match="#password"]')?.value || "";
            if (password !== confirmPassword) {
                errorField.textContent = "Passwords do not match.";
                input.classList.add("bg-danger-subtle", "text-white", "rounded-2", "p-2");
                isValid = false;
            }
        } else {
            errorField.textContent = "";
            input.classList.remove("bg-danger-subtle", "rounded-2", "p-2");
        }
    });

    return isValid;
}


    

  function previewData() {
    const reviewSection = document.getElementById("reviewContent");
    const form = document.getElementById("multiStepForm");
    const formData = new FormData(form);

    let previewHTML = "";

    for (let [name, value] of formData.entries()) {
        if (value.trim() !== "") {
            
            if (name.toLowerCase().includes("password")) {
                value = "********";
            }

            
            let label = name.replace(/_/g, ' ').replace(/\b\w/g, char => char.toUpperCase());

            
            previewHTML += `
                <tr>
                    <td style="width: 25%;"><strong>${label}</strong></td>
                    <td style="width: 75%;">${value}</td>
                </tr>
            `;
        }
    }

    reviewSection.innerHTML = previewHTML;
}


    nextBtn.addEventListener("click", () => {
        if (validateStep(currentStep)) {
            if (currentStep < steps.length) {
                if (currentStep === steps.length - 1) {
                    previewData();
                }
                currentStep++;
                showStep(currentStep);
            } else {
                document.getElementById("multiStepForm").submit();
            }
        }
    });

    prevBtn.addEventListener("click", () => {
        if (currentStep > 1) {
            currentStep--;
            showStep(currentStep);
        }
    });

    showStep(currentStep);

    
});




</script>

  <!-- end auth-page-wrapper -->

  <!-- JAVASCRIPT -->
  <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/libs/simplebar/simplebar.min.js"></script>
  <script src="assets/libs/node-waves/waves.min.js"></script>
  <script src="assets/libs/feather-icons/feather.min.js"></script>
  <script src="assets/js/pages/plugins/lord-icon-2.1.0.js"></script>
  <script src="assets/js/plugins.js"></script>

  <!-- particles js -->
  <script src="assets/libs/particles.js/particles.js"></script>
  <!-- particles app js -->
  <script src="assets/js/pages/particles.app.js"></script>
  <!-- validation init -->
  <script src="assets/js/pages/form-validation.init.js"></script>
  <!-- password create init -->
  
</body>

</html>