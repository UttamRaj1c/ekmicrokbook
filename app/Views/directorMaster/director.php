<?= $this->extend('partials/main') ?>

<?= $this->section('content') ?>

     <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main_background_color extra_margin_main_content_show_all_client">

      <div class="page-content">
          <div class="container-fluid">

            <div class="row mb-3 pb-1">
              <div class="col-12">
                  <nav class="navbar3">
                      <ul>
          
                        <li class="nav-item">
                          <a class="nav-link menu-link" href="#" role="button">
                            <i class="ri-id-card-line"></i> <span>About Us</span>
                          </a>
                        </li>
          
                        <li class="nav-item">
                          <a class="nav-link menu-link" href="#" role="button">
                            <i class="ri-id-card-line"></i> <span>Our Team</span>
                          </a>
                        </li>
          
                        <li class="nav-item">
                          <a class="nav-link menu-link" href="#" role="button">
                            <i class="ri-id-card-line"></i> <span>Services</span>
                          </a>
                        </li>
          
                        <li class="nav-item">
                          <a class="nav-link menu-link" href="#" role="button">
                            <i class="ri-id-card-line"></i> <span>Knowledge</span>
                          </a>
                        </li>
          
                        <li class="nav-item">
                          <a class="nav-link menu-link" href="#" role="button">
                            <i class="ri-id-card-line"></i> <span>Check List</span>
                          </a>
                        </li>
          
                        <li class="nav-item">
                          <a class="nav-link menu-link" href="#" role="button">
                            <i class="ri-id-card-line"></i> <span>Updates</span>
                          </a>
                        </li>
          
                        <li class="nav-item">
                          <a class="nav-link menu-link" href="#" role="button">
                            <i class="ri-id-card-line"></i> <span>Procedures</span>
                          </a>
                        </li>
          
                        <li class="nav-item">
                          <a class="nav-link menu-link" href="#" role="button">
                            <i class="ri-id-card-line"></i> <span>Formats</span>
                          </a>
                        </li>
          
                        <li class="nav-item">
                          <a class="nav-link menu-link" href="#" role="button">
                            <i class="ri-id-card-line"></i> <span>Career</span>
                          </a>
                        </li>
          
                        <li class="nav-item">
                          <a class="nav-link menu-link" href="#" role="button">
                            <i class="ri-id-card-line"></i> <span>Contact Us</span>
                          </a>
                        </li>
          
                        <li class="nav-item">
                          <a class="nav-link menu-link" href="#" role="button">
                            <i class="ri-id-card-line"></i> <span>Open Query</span>
                          </a>
                        </li>
          
                      </ul>
                    </nav> 
                  <div class=" align-items-lg-center flex-lg-row flex-column">
                      <div class="flex-grow-1">
                          <!-- <h4 class="fs-16 mb-1">Good Morning, Anna!</h4> -->
                          <!-- <p class="text-muted mb-0">Here's what's happening with your store today.</p> -->
                      </div>
                      <div class="mt-3 mt-lg-0">
                          <form action="javascript:void(0);">
                              <div class="mt-3 row g-3 mb-0 ">
                                  <div class="col-auto">
                                      <button type="button"
                                          class="btn btn-soft-success Add-Client-backgroundcolor"><i
                                              class="ri-add-circle-line align-middle me-1"></i> <a
                                              href="<?= base_url('/clientMasterList'); ?>">Particulars of Client

                                          </a></button>
                                  </div>

                                  <div class="col-auto ">
                                      <button type="button"
                                          class="btn btn-soft-success Add-Client-backgroundcolor"><i
                                              class="ri-add-circle-line align-middle me-1"></i> <a
                                              href="">Directors

                                          </a></button>
                                  </div>

                                  <div class="col-auto ">
                                      <button type="button"
                                          class="btn btn-soft-success Add-Client-backgroundcolor"><i
                                              class="ri-add-circle-line align-middle me-1"></i> <a
                                              href="">Shareholders

                                          </a></button>
                                  </div>
                                  <div class="col-auto ">
                                      <button type="button"
                                          class="btn btn-soft-success Add-Client-backgroundcolor"><i
                                              class="ri-add-circle-line align-middle me-1"></i> <a
                                              href="">Capital

                                          </a></button>
                                  </div>
                                  <div class="col-auto ">
                                      <button type="button"
                                          class="btn btn-soft-success Add-Client-backgroundcolor"><i
                                              class="ri-add-circle-line align-middle me-1"></i> <a
                                              href="">Auditors

                                          </a></button>
                                  </div>
                                  <div class="col-auto ">
                                      <button type="button"
                                          class="btn btn-soft-success Add-Client-backgroundcolor"><i
                                              class="ri-add-circle-line align-middle me-1"></i> <a
                                              href="">Charges
                                          </a></button>
                                  </div>
                                  <div class="col-auto ">
                                      <button type="button"
                                          class="btn btn-soft-success Add-Client-backgroundcolor"><i
                                              class="ri-add-circle-line align-middle me-1"></i> <a
                                              href="">Documents
                                          </a></button>
                                  </div>

                                  <!--end col-->
                                  <div class="col-auto">
                                  </div>
                                  <!--end col-->
                              </div>
                              <!--end row-->
                          </form>
                      </div>
                  </div><!-- end card header -->
              </div>
              <!--end col-->
          </div>


            

            <div class="col-xxl-12">
              <!-- <h5 class="mb-3">Card Header Tabs</h5> -->
              <div class="card">
                <div class="card-header align-items-center d-flex">
                  <div class="flex-grow-1 oveflow-hidden">
                    <p class="text-muted text-truncates mb-0">Create New Director</p>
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
                      <li class="nav-item ">
                        <a class="nav-link " data-bs-toggle="tab" href="#Assign_Company" role="tab">
                          <i class=" ri-chat-check-line stepsvalidation2"></i>Assign Company
                        </a>
                      </li>
                    </ul>
                  </div>
                </div>
                <div class="card-body">
                  <!-- Tab panes -->
                  <form method="post" action="<?= base_url('/directorSave') ?>" enctype="multipart/form-data">
    <div class="tab-content text-muted">
        <div class="tab-pane active" id="Particulars" role="tabpanel">
            <div class="live-preview">
                <div class="row">
                    <!-- Name -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name*</label>
                            <input type="text" class="input_color form-control" placeholder="Enter Name" name="name" id="name">
                        </div>
                    </div>

                    <!-- Nick Name -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nickName" class="form-label">Nick Name*</label>
                            <input type="text" class="input_color form-control" placeholder="Enter Nick Name" name="nickName" id="nickName">
                        </div>
                    </div>

                    <!-- DIN -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="din" class="form-label">DIN</label>
                            <input type="text" class="input_color form-control" placeholder="Enter DIN" name="din" id="din">
                        </div>
                    </div>

                    <!-- Date of Birth -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="dob" class="form-label">Date of Birth</label>
                            <input type="date" class="input_color form-control" name="dob" id="dob">
                        </div>
                    </div>

                    <!-- PAN -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="pan" class="form-label">PAN</label>
                            <input type="text" class="input_color form-control" placeholder="Enter PAN" name="pan" id="pan">
                        </div>
                    </div>

                    <!-- Mobile -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="mobile" class="form-label">Mobile</label>
                            <input type="text" class="input_color form-control" placeholder="Enter Mobile" name="mobile" id="mobile">
                        </div>
                    </div>

                    <!-- Bank Email -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="bankEmail" class="form-label">Bank Email</label>
                            <input type="email" class="input_color form-control" placeholder="Enter Bank Email" name="bankEmail" id="bankEmail">
                        </div>
                    </div>

                    <!-- Aadhar -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="aadhar" class="form-label">Aadhar No</label>
                            <input type="text" class="input_color form-control" placeholder="Enter Aadhar" name="aadhar" id="aadhar">
                        </div>
                    </div>

                    <!-- Passport -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="passport" class="form-label">Passport</label>
                            <input type="text" class="input_color form-control" placeholder="Enter Passport" name="passport" id="passport">
                        </div>
                    </div>

                    <!-- Residential Status -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="residential" class="form-label">Residential Status</label>
                            <input type="text" class="input_color form-control" placeholder="Enter Residential Status" name="residential" id="residential">
                        </div>
                    </div>

                    <!-- Nationality -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nationality" class="form-label">Nationality</label>
                            <input type="text" class="input_color form-control" placeholder="Enter Nationality" name="nationality" id="nationality">
                        </div>
                    </div>

                    <!-- POI -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="poi" class="form-label">POI</label>
                            <input type="text" class="input_color form-control" placeholder="Enter POI" name="poi" id="poi">
                        </div>
                    </div>

                    <!-- Languages Known -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="languages" class="form-label">Languages Known</label>
                            <input type="text" class="input_color form-control" placeholder="Enter Languages Known" name="languages" id="languages">
                        </div>
                    </div>

                    <!-- Highest Education -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="highestEducation" class="form-label">Highest Education</label>
                            <input type="text" class="input_color form-control" placeholder="Enter Highest Education" name="highestEducation" id="highestEducation">
                        </div>
                    </div>

                    <!-- Occupation -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="occupation" class="form-label">Occupation</label>
                            <input type="text" class="input_color form-control" placeholder="Enter Occupation" name="occupation" id="occupation">
                        </div>
                    </div>

                    <!-- Father Name -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="fatherName" class="form-label">Father Name</label>
                            <input type="text" class="input_color form-control" placeholder="Enter Father Name" name="fatherName" id="fatherName">
                        </div>
                    </div>

                    <!-- Mother Name -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="motherName" class="form-label">Mother Name</label>
                            <input type="text" class="input_color form-control" placeholder="Enter Mother Name" name="motherName" id="motherName">
                        </div>
                    </div>

                    <!-- Spouse -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="spouse" class="form-label">Spouse</label>
                            <input type="text" class="input_color form-control" placeholder="Enter Spouse Name" name="spouse" id="spouse">
                        </div>
                    </div>

                    <!-- Place of Birth -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="placeOfBirth" class="form-label">Place of Birth</label>
                            <input type="text" class="input_color form-control" placeholder="Enter Place of Birth" name="placeOfBirth" id="placeOfBirth">
                        </div>
                    </div>

                    <!-- Photo Upload -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="photo" class="form-label">Upload Photo</label>
                            <input type="file" class="input_color form-control" name="photo" id="photo" >
                        </div>
                    </div>

                    <!-- Submit Button -->
                    

                            <!--end col-->
                         <!--  <div class="col-lg-12">
                              <div class="text-end">
                                   <button type="submit" class="btn btn-primary">Submit</button> 
                              </div>
                          </div> -->
                          <!--end col-->
                      </div>

                      </div>
                    </div>
                    
                    <div class="tab-pane" id="Address" role="tabpanel">
                      <div class="table-responsive table-card mb-1">
                        <button type="button" class="btn btn-primary float-end mx-4 my-3" data-bs-toggle="modal" data-bs-target="#addModal"><i data-feather="plus-circle" class="icon-xs me-1 icon-dual-light"></i>Add</button>
                    </div>

                        <div class="row">
                        <table class="table table-bordered" id="customerTable">
                            <thead class="table-white">
                                <tr>
                                  <th>Address-1</th>
                                  <th>Address-2</th>
                                  <th>Address-3</th>
                                  <th>State</th>
                                  <th>Pin Code</th>
                              </tr>

                            </thead>
                            <tbody id="addList">
                                
                        </tbody>
                      </table>
                    </div>
                    </div>

                    <div class="tab-pane" id="Assign_Company" role="tabpanel">
                      <div class="table-responsive table-card mb-1">
                        <tr>
                          <button type="button" class="btn btn-primary float-end mx-4 my-3" data-bs-toggle="modal" data-bs-target="#addCompany"><i data-feather="plus-circle" class="icon-xs me-1 icon-dual-light"></i>Add</button>
                      </tr>
                    </div>
                    <div class="row">
                        <table class="table table-bordered">
                          <thead>
                              <tr>
                                  <th>Company Name/Client Name</th>
                                  <th>CIN</th>
                                  
                              </tr>
                          </thead>
                          <tbody id="clientList">
                              

                          </tbody>
                      </table>                        
                    </div>
                    </div>
                  </div>
                
                  
                </div><!-- end card-body -->
              </div><!-- end card -->
            </div>

            <!--end row-->
          </div>
          <!--end row-->
          <div class="row">
            <div class="col-12 px-5">
              <div class="page-title-box ">
                <div class="text-center p-2">
                  <button type="submit" class="btn btn-primary">Save</button>
                  <button class="btn btn-primary">Cancel</button>
                </div>
              </div>
            </div>
          </div>
        
      </div>
</form>
          <!--Address popup -->
    <div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
          <div class="modal-content">
              <div class="modal-header p-3 bg-light">
                  <h5 class="modal-title" id="composemodalTitle">New Message</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                  <div>
                      <div class="mb-3 position-relative">
                        <label for="">Address-1</label>
                          <input type="text" class="input_color form-control" id="add1" placeholder="Enter Address-1">
                      </div>

                      <div class="mb-3 position-relative">
                        <label for="">Address-2</label>
                          <input type="text" class="input_color form-control" id="add2" placeholder="Enter Address-2">
                      </div>

                      <div class="mb-3 position-relative">
                        <label for="">Address-3</label>
                          <input type="text" class="input_color form-control" id="add3" placeholder="Enter Address-3">
                      </div>

                      <div class="mb-3 position-relative">
                        <label for="">state</label>
                          <input type="text" class="input_color form-control" id="state" placeholder="Enter state">
                      </div>

                      <div class="mb-3 position-relative">
                        <label for="">Pin Code</label>
                          <input type="text" class="input_color form-control" id="pin_code" placeholder="Enter Pin Code">
                      </div>

                  </div>
              </div>
              <div class="modal-footer">
                  <div class="btn-group">
                      <button type="button" id="saveAddress" class="btn btn-success">Save</button>
                      <button type="button" class="btn btn-ghost-danger" data-bs-dismiss="modal">Cancel</button>

                  </div>
              </div>
          </div>
      </div>
  </div>


    <!--Assign Company popup -->
    <div class="modal fade" id="addCompany" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
          <div class="modal-content">
              <div class="modal-header p-3 bg-light">
                  <h5 class="modal-title" id="composemodalTitle">New Message</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                 <div>
    <div class="mb-3 position-relative">
        <label for="cmList">Client Name</label>
        <select id="cmList" name="cmList" class="form-control select2">
            <option selected disabled>Choose...</option>
            <?php foreach ($clientData as $data): ?>
                <option value="<?= esc($data['cm_id']) ?>" data-cin="<?= esc($data['cm_cin']) ?>">
                    <?= esc($data['cm_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3 position-relative">
        <label for="cin">CIN</label>
        <input type="text" class="input_color form-control" id="cin" placeholder="CIN will appear here" readonly>
    </div>
</div>


              </div>
              <div class="modal-footer">
                  <div class="btn-group">
                      <button type="button" id="saveCompany" class="btn btn-success">Save</button>
                      <button type="button" class="btn btn-ghost-danger" data-bs-dismiss="modal">Cancel</button>
  
                  </div>
              </div>
          </div>
      </div>
  </div>
      <!-- End Page-content -->

      <script type="text/javascript">
        
   document.addEventListener("DOMContentLoaded", function() {
    const saveButton = document.getElementById("saveAddress");
    const listAddress = document.getElementById("addList");
    const modalElement = document.getElementById("addModal"); 

    saveButton.addEventListener("click", function() {
        const address1 = document.getElementById("add1").value.trim();
        const address2 = document.getElementById("add2").value.trim();
        const address3 = document.getElementById("add3").value.trim();
        const state = document.getElementById("state").value.trim();
        const pinCode = document.getElementById("pin_code").value.trim();

        if (!address1 || !address2 || !address3 || !state || !pinCode) {
            alert("Please fill in all fields.");
            return;
        }

        
        const newRow = document.createElement("tr");

        newRow.innerHTML = `
            <td><input type="text" name="add1[]" value="${address1}" class="form-control"/></td>
            <td><input type="text" name="add2[]" value="${address2}" class="form-control"/></td>
            <td><input type="text" name="add3[]" value="${address3}" class="form-control"/></td>
            <td><input type="text" name="state[]" value="${state}" class="form-control"/></td>
            <td><input type="text" name="pin_code[]" value="${pinCode}" class="form-control"/></td>
            <td>
                <button class="btn btn-danger btn-sm delete-btn">Delete</button>
            </td>
        `;

        listAddress.appendChild(newRow);

        
        document.getElementById("add1").value = "";
        document.getElementById("add2").value = "";
        document.getElementById("add3").value = "";
        document.getElementById("state").value = "";
        document.getElementById("pin_code").value = "";

        
        const modalInstance = new bootstrap.Modal(modalElement);
        modalInstance.hide();

        
        newRow.querySelector(".delete-btn").addEventListener("click", function() {
            newRow.remove();
        });
    });
});

// Client List Add 

   document.addEventListener("DOMContentLoaded", function() {
    const saveButton = document.getElementById("saveCompany");
    const listAddress = document.getElementById("clientList");
    const modalElement = document.getElementById("addCompany"); 

    saveButton.addEventListener("click", function() {
        const client = document.getElementById("cm_name").value.trim();
        const cin = document.getElementById("cin").value.trim();

        if (!client || !cin) {
            alert("Please fill in all fields.");
            return;
        }

        
        const newRow = document.createElement("tr");

        newRow.innerHTML = `
            <td><input type="text" name="client[]" value="${client}" class="form-control"/></td>
            <td><input type="text" name="cin[]" value="${cin}" class="form-control"/></td>
            <td>
                <button class="btn btn-danger btn-sm delete-btn">Delete</button>
            </td>
        `;

        listAddress.appendChild(newRow);

        
        document.getElementById("cm_name").value = "";
        document.getElementById("cin").value = "";

        
        const modalInstance = new bootstrap.Modal(modalElement);
        modalInstance.hide();

        
        newRow.querySelector(".delete-btn").addEventListener("click", function() {
            newRow.remove();
        });
    });
});



      </script>
      <script>
    $(document).ready(function () {
        // Initialize Select2
        $('#cmList').select2({
            placeholder: "Select a Client",
            allowClear: true
        });

        // Ensure event fires on selection
        $('#cmList').on('change', function () {
            var selectedOption = $(this).find(':selected');
            var selectedCIN = selectedOption.attr('data-cin'); // Get CIN from selected option

            if (selectedCIN) {
                $('#cin').val(selectedCIN); // Set CIN value in input field
            } else {
                $('#cin').val(''); // Clear input if no CIN is found
            }
        });
    });
</script>


       <!-- Add jQuery (required for Select2) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet">

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

<?= $this->endSection() ?>
