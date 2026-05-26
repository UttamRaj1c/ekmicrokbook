

<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">

<head>

    <meta charset="utf-8" />
    <title>Sign in | Ekmicrobook - Admin & Dashboard</title>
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

       <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

       <link href="assets/css/aditional.css" rel="stylesheet" type="text/css" />

       <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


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
                            <p class="mt-3 fs-15 fw-medium">Login to Ekmicrobook</p>
                        </div>
                    </div>
                </div>
                <!-- end row -->

                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        <div class="card mt-4">

                            <div class="card-body p-4">
                                <div class="p-2 mt-4">

                                    <div class="card-body p-4">
                                        <div class="text-center mt-2">
                                            <h5 class="text-primary">Login</h5>
                                            <p class="text-muted">Step <span id="step-number">1</span> of 2</p>
                                        </div>
                                        <div class="p-2 mt-4">
                                            <form id="multiStepForm" method="post" action="<?= base_url('loginUser')?>">
                                              <!-- step-1 -->
                                                <div class="step" id="step-1">
                                                    <div class="mb-3">
                                                        <label class="form-label">Login Email</label>
                                                        <input type="email" name="email" class="form-control" required  value="<?= esc($_GET['email'] ?? '') ?>">
                                                        
                                                    </div>
                                                    
                                                </div>
                                              <!-- step-2 -->
                                              <div class="step">
                                                  <div class="row align-items-end">
                                                    <div class="mb-3 position-relative">
                                                    <label for="password" class="form-label">Password</label>
                                                    <input type="password" name="password" id="password" class="form-control" required>

                                                   <span class="toggle-password" onclick="togglePassword()" style="position: absolute; top: 40px; right: 20px; cursor: pointer;">
                                                     <i id="toggleIcon" class="fa fa-eye"></i>
                                                     </span>
                                                     </div>
                                                 </div>      
                                                </div>
                                                <div class="d-flex justify-content-between mt-4">
                                                    <button type="button" class="btn btn-secondary d-none" id="prevBtn">Previous</button>
                                                    <button type="button" class="btn btn-success" id="nextBtn">Next</button>
                                                </div>
                                            </form>

                                        </div>
                                             <?php if (session()->getFlashdata('error')) : ?>
                                              <div class="text-center text-danger alert-danger error-message">
                                              <?= session()->getFlashdata('error'); ?>
                                               </div>
                                               <?php endif; ?>

                                               <?php if (session()->getFlashdata('success')) : ?>
                                               <div class="text-center text-success alert-success success-message">
                                                <?= session()->getFlashdata('success'); ?>
                                                 </div>
                                                  <?php endif; ?>
                                           

                                    </div>
                                
                                </div>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->

                        <div class="mt-4 text-center">
                            <p class="mb-0">Don't have an account ? <a href="<?= base_url('/sign-up') ?>" class="fw-semibold text-primary text-decoration-underline"> Signup </a> </p>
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
                                <script>document.write(new Date().getFullYear())</script> Ekmicrobook. Crafted with <i class="mdi mdi-heart text-danger"></i> by Bitloom
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- end Footer -->
    </div>
    <!-- end auth-page-wrapper -->
<script>
        document.addEventListener("DOMContentLoaded", function () {
        const inputs = document.querySelectorAll("input");
        const errorMessage = document.querySelector(".error-message");
        const successMessage = document.querySelector(".success-message");

        inputs.forEach(input => {
            input.addEventListener("input", function () {
                if (errorMessage) errorMessage.style.display = "none";
                if (successMessage) successMessage.style.display = "none";
            });
        });
    });
    </script>
   <script>
 document.addEventListener("DOMContentLoaded", function () {
    let currentStep = 1;
    const steps = document.querySelectorAll(".step");
    const nextBtn = document.getElementById("nextBtn");
    const prevBtn = document.getElementById("prevBtn");
    const stepNumber = document.getElementById("step-number"); // Optional
    const form = document.getElementById("multiStepForm");

    function showStep(step) {
        steps.forEach((s, index) => {
            s.classList.toggle("d-none", index + 1 !== step);
        });

        prevBtn.classList.toggle("d-none", step === 1);
        nextBtn.textContent = step === steps.length ? "Submit" : "Next";
        if (stepNumber) stepNumber.textContent = step;

        // Focus the first input of the current step
        const firstInput = steps[step - 1].querySelector("input");
        if (firstInput) {
            setTimeout(() => firstInput.focus(), 100);
        }
    }

    function validateStep(step) {
        let valid = true;
        const inputs = steps[step - 1].querySelectorAll("input");

        inputs.forEach(input => {
            let errorMessage = input.parentNode.querySelector(".error-message");

            if (!errorMessage) {
                errorMessage = document.createElement("div");
                errorMessage.classList.add("error-message", "text-danger");
                input.parentNode.appendChild(errorMessage);
            }

            const value = input.value.trim();
            let error = "";

            if (!value) {
                error = `${input.placeholder || "This field"} is required`;
            } else if (input.type === "email" && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                error = "Please enter a valid email address";
            } else if (input.type === "password" && value.length < 6) {
                error = "Password must be at least 6 characters long";
            }

            if (error) {
                input.classList.add("is-invalid");
                errorMessage.textContent = error;
                valid = false;
            } else {
                input.classList.remove("is-invalid");
                errorMessage.textContent = "";
            }

            input.addEventListener("input", () => {
                if (input.value.trim() !== "") {
                    input.classList.remove("is-invalid");
                    if (errorMessage) errorMessage.textContent = "";
                }
            });
        });

        return valid;
    }

    nextBtn.addEventListener("click", () => {
        if (validateStep(currentStep)) {
            if (currentStep < steps.length) {
                currentStep++;
                showStep(currentStep);
            } else {
                form.submit(); // Submit on final step
            }
        }
    });

    prevBtn.addEventListener("click", () => {
        if (currentStep > 1) {
            currentStep--;
            showStep(currentStep);
        }
    });

    // Handle Enter key navigation
    form.addEventListener("keydown", function (e) {
        if (e.key === "Enter") {
            e.preventDefault();
            nextBtn.click();
        }
    });

    // Initial display
    showStep(currentStep);
});

function togglePassword() {
    const passwordField = document.getElementById("password");
    const toggleIcon = document.getElementById("toggleIcon");

    if (passwordField.type === "password") {
        passwordField.type = "text";
        toggleIcon.classList.remove("fa-eye");
        toggleIcon.classList.add("fa-eye-slash");
    } else {
        passwordField.type = "password";
        toggleIcon.classList.remove("fa-eye-slash");
        toggleIcon.classList.add("fa-eye");
    }
}

</script>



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
    <script src="assets/js/pages/passowrd-create.init.js"></script>
</body>

</html>