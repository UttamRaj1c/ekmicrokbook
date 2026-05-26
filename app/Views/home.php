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
                                            <form id="multiStepForm">
                                              <!-- step-1 -->
                                                <div class="step" id="step-1">
                                                    <div class="mb-3">
                                                        <label class="form-label">Email</label>
                                                        <input type="email" class="form-control" required>
                                                    </div>
                                                    <div class="mb-3">
                                                      <label class="form-label">Password</label>
                                                      <input type="password" class="form-control" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Conform Password</label>
                                                        <input data-match="#password" type="password" class="form-control" required>
                                                    </div>
                                                </div>
                                              <!-- step-2 -->
                                              <div class="step">
                                                  <div class="row align-items-end">
                          
                                        <div class="col-lg-4 col-md-12 mb-3">
                                          <label>Company Name</label>
                                          <div class="input-group">
                                            <!-- <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-building"></i></span></div> -->
                                            <input type="text" class="form-control" placeholder="Company" minlength="5" required>
                                          </div>
                                          <div class="help-block with-errors"></div>
                                        </div>
                            
                                        <div class="col-lg-4 col-md-12 mb-3">
                                          <label>Date of Foundation</label>
                                          <div class="input-group">
                                            <!-- <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-calendar"></i></span></div> -->
                                            <input type="text" class="form-control" placeholder="Dof" minlength="5" required>
                                          </div>
                                          <div class="help-block with-errors"></div>
                                        </div>
                            
                                        <div class="col-lg-4 col-md-12 mb-3">
                                          <label>Gst Number</label>
                                          <div class="input-group">
                                            <!-- <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-file"></i></span></div> -->
                                            <input type="text" class="form-control" placeholder="Gst Number" minlength="5" required>
                                          </div>
                                          <div class="help-block with-errors"></div>
                                        </div>
                            
                                        <div class="col-lg-4 col-md-12 mb-3">
                                          <label>Pan Number</label>
                                          <div class="input-group">
                                            <!-- <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-file"></i></span></div> -->
                                            <input type="text" class="form-control" placeholder="Pan Number" minlength="5" required>
                                          </div>
                                          <div class="help-block with-errors"></div>
                                        </div>
                            
                                        <div class="col-lg-4 col-md-12 mb-3">
                                          <label>tan Number</label>
                                          <div class="input-group">
                                            <!-- <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-file"></i></span></div> -->
                                            <input type="text" class="form-control" placeholder="tan Number" minlength="5" required>
                                          </div>
                                          <div class="help-block with-errors"></div>
                                        </div>
                            
                                        <div class="col-lg-4 col-md-12 mb-3">
                                          <label>esic</label>
                                          <div class="input-group">
                                            <!-- <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-file"></i></span></div> -->
                                            <input type="text" class="form-control" placeholder="esic" minlength="5" required>
                                          </div>
                                          <div class="help-block with-errors"></div>
                                        </div>
                            
                                        <div class="col-lg-4 col-md-12 mb-3">
                                          <label>epf</label>
                                          <div class="input-group">
                                            <!-- <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-file"></i></span></div> -->
                                            <input type="text" class="form-control" placeholder="epf" minlength="5" required>
                                          </div>
                                          <div class="help-block with-errors"></div>
                                        </div>
                            
                                        <div class="col-lg-4 col-md-12 mb-3">
                                          <label>Address 1</label>
                                          <div class="input-group">
                                            <!-- <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-map-marker"></i></span></div> -->
                                            <input type="text" class="form-control" placeholder="Address 1" minlength="5" required>
                                          </div>
                                          <div class="help-block with-errors"></div>
                                        </div>
                            
                                        <div class="col-lg-4 col-md-12 mb-3">
                                          <label>Address 2 (optional)</label>
                                          <div class="input-group">
                                            <!-- <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-map-marker"></i></span></div> -->
                                            <input type="text" class="form-control" placeholder="Address 2 (optional)" minlength="5" >
                                          </div>
                                          <div class="help-block with-errors"></div>
                                        </div>
                            
                                        <div class="col-lg-4 col-md-12 mb-3">
                                          <label>Address 3 (optional)</label>
                                          <div class="input-group">
                                            <!-- <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-map-marker"></i></span></div> -->
                                            <input type="text" class="form-control" placeholder="Address  (optional)" minlength="5" >
                                          </div>
                                          <div class="help-block with-errors"></div>
                                        </div>
                            
                                        <div class="col-lg-4 col-md-12 mb-3">
                                          <label>State</label>
                                          <div class="input-group">
                                            <!-- <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-location-arrow"></i></span></div> -->
                                            <input type="text" class="form-control" placeholder="State" minlength="5" required>
                                          </div>
                                          <div class="help-block with-errors"></div>
                                        </div>
                            
                                        <div class="col-lg-4 col-md-12 mb-3">
                                          <label>Pin Code</label>
                                          <div class="input-group">
                                            <!-- <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-file"></i></span></div> -->
                                            <input type="text" class="form-control" placeholder="Pin Code" minlength="5" required>
                                          </div>
                                          <div class="help-block with-errors"></div>
                                        </div>
                            
                                        <div class="col-lg-4 col-md-12 mb-3">
                                          <label>Contact Name</label>
                                          <div class="input-group">
                                            <!-- <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-user"></i></span></div> -->
                                            <input type="text" class="form-control" placeholder="Contact Name" minlength="5" required>
                                          </div>
                                          <div class="help-block with-errors"></div>
                                        </div>
                            
                                        <div class="col-lg-4 col-md-12 mb-3">
                                          <label>Contact Number</label>
                                          <div class="input-group">
                                            <!-- <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-mobile"></i></span></div> -->
                                            <input type="text" class="form-control" placeholder="Contact Number" minlength="5" required>
                                          </div>
                                          <div class="help-block with-errors"></div>
                                        </div>
                                      </div>
                          
                          
                                                      <!-- <h3>Step 3: Confirmation</h3>
                                                      <p>Review your details and submit.</p> -->
                                                  </div>
                                              <!-- step-3 -->
                                                <div class="step d-none" id="step-3">
                                                    <p class="text-muted">Review your information before submitting.</p>
                                                </div>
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
                            <p class="mb-0">Already have an account ? <a href="auth-signin-basic.html" class="fw-semibold text-primary text-decoration-underline"> Signin </a> </p>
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
                                <script>document.write(new Date().getFullYear())</script> Ekmicrobool. Crafted with <i class="mdi mdi-heart text-danger"></i> by Bitloom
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
        
        nextBtn.addEventListener("click", () => {
            if (currentStep < steps.length) {
                currentStep++;
                showStep(currentStep);
            } else {
                document.getElementById("multiStepForm").submit();
            }
        });
        
        prevBtn.addEventListener("click", () => {
            if (currentStep > 1) {
                currentStep--;
                showStep(currentStep);
            }
        });
  
        showStep(currentStep);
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