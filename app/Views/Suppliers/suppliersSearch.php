<?= $this->extend('partials/main') ?>

<?= $this->section('content') ?>

  <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main_background_color extra_margin_main_content_show_all_client">

      <div class="page-content">
        <div class="container-fluid">

          <div class="row">
            <div class="col">

              <div class="h-100">
                <!-- Edit Section by sj -->
                <!-- section-1 -->
                <div class="row">
                  <!-- section-2 -->
                  <div class="row">
                    <div class="col-lg-12">
                      <div class="card">
                        <div class="card-header"><h5> Search </h5></div>
                        <div class="card-body">
                          <div class="row align-items-lg-center">
                            <div class="col-md-1"><label for="">Search by</label></div>
                            <div class="col-md-4">
                              <select class="form-control" name="selectInputFieldID"  id="selectInputFieldID"  onchange="selectInputField()" >
                                <option value="Name">Name</option>
                                <option value="PAN">PAN</option>
                                <option value="CONTACT">Contact</option>
                              </select>
                            </div>
                           
                            <div class="d-none col-md-4">
                              <div class="row">
                                <div class="col-md-6">
                                  <input type="text" class="form-control" placeholder="Enter PAN " id="pan_no">
                                </div>
                                <div class="col-md-6">
                                 <select class="form-control" id="name_filter_type_pan">
                                  <option value="anywhere">Match in Anywhere</option>
                                  <option value="exact">Exact Match</option>
                                  <option value="start">Match in Starting</option>
                                  <option value="end">Match in Ending</option>
                                   </select>
                                </div>
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="row">
                                <div class="col-md-6">
                                  <input type="text" class="form-control" placeholder="Enter Name " id="name">
                                </div>
                                 <div class="col-md-6">
                                 <select class="form-control" id="name_filter_type">
                                  <option value="anywhere">Match in Anywhere</option>
                                  <option value="exact">Exact Match</option>
                                  <option value="start">Match in Starting</option>
                                  <option value="end">Match in Ending</option>
                                   </select>

                                  
                                </div>
                              </div>
                            
                            </div>
                            <div class="d-none col-md-4">
                              <div class="row">
                                <div class="col-md-6">
                                  <input type="number" class="form-control" placeholder="Enter Contact " id="contact">
                                </div>
                                 <div class="col-md-6">
                                 <select class="form-control" id="name_filter_type_contact">
                                  <option value="anywhere">Match in Anywhere</option>
                                  <option value="exact">Exact Match</option>
                                  <option value="start">Match in Starting</option>
                                  <option value="end">Match in Ending</option>
                                  </select>
                                </div>
                              </div>
                            </div>
                            <div class="col-md-2 mt-2">
                              <button class="btn btn-primary w-100" onclick="selectedSuppliersData()">Search</button>
                              
                            </div>
                          </div>

                           <div class="row" style="margin-left: 90px;">
                              <h6 class="mt-2"><a href="<?= base_url("/suppliersAdd2") ?>" style="color: #0598df;">To Create New Suppliers Click Here</a></h6>
                            </div>
                         
                        </div>
                      </div><!-- end card -->
                      <!-- end col -->
                    </div>
                    <!-- end col -->
                  </div>
                  <!-- section-3 -->
                  <div class="row">
                    <div class="col-lg-12">
                      <div class="card">
                        <div class="card-header">
                          <div class="col-md-2" >
                            <h5>Suppliers List</h5>
                          </div>
                        </div>
                          <div class="card-body p-4">
                            <div class="table-responsive table-card">
                                  
                                  <table class="table align-middle table-nowrap" id="customerTable">
                                    <thead class="table-light">
                                      <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Contact</th>
                                        <th>PAN</th>
                                        <th>Action</th>
                                      </tr>


                                    </thead>
                                    <tbody class="list_suppliers">

                                    </tbody>
                                  </table>

                                </div>
                          </div><!-- end card-body -->
                      </div><!-- end card -->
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
      </div>
      <!-- end main content-->
    </div>
    <!-- END layout-wrapper -->
 <script>
 function selectInputField() {
  const select = document.getElementById("selectInputFieldID");
  const selectedValue = select.value;

  // Get all input field containers inside .row > .col-md-4 (both hidden and shown)
  const inputDivs = document.querySelectorAll(".row > .col-md-4");

  inputDivs.forEach(div => {
    const input = div.querySelector("input");
    if (!input) return;

    // Check if this input should be shown
    const shouldShow =
      (selectedValue === "PAN" && input.placeholder.includes("PAN")) ||
      (selectedValue === "Name" && input.placeholder.includes("Name")) ||
      (selectedValue === "CONTACT" && input.placeholder.includes("Contact"));

    if (shouldShow) {
      div.classList.remove("d-none");
    } else {
      div.classList.add("d-none");
      input.value = ""; // Clear the value for hidden fields
    }
  });
}



const BASE_URL = "<?= base_url() ?>";

function selectedSuppliersData() {
  const pan = $('#pan_no').val().trim();
  const name = $('#name').val().trim();
  const contact = $('#contact').val().trim();
  const nameFilterType = $('#name_filter_type').val() || 'anywhere';
  const nameFilterTypePan = $('#name_filter_type_pan').val() || 'anywhere';
  const nameFilterTypeContact = $('#name_filter_type_contact').val() || 'anywhere';

  const BASE_URL = window.BASE_URL || '/';

  if (!pan && !name && !contact) {
    Swal.fire('Input Required', 'Please enter at least one filter to search.', 'warning');
    return;
  }

  // Show loading indicator
  Swal.fire({
    title: 'Searching...',
    allowOutsideClick: false,
    didOpen: () => Swal.showLoading()
  });

  $.ajax({
    url: BASE_URL + "suppliersSearchDetails",
    type: "POST",
    contentType: "application/json",
    data: JSON.stringify({
      pan: pan,
      name: name,
      contact: contact,
      name_filter_type: nameFilterType,
      name_filter_type_pan: nameFilterTypePan,
      name_filter_type_contact: nameFilterTypeContact,
    }),
    success: function (response) {
      Swal.close(); // Close loader

      const tbody = $('.list_suppliers');
      tbody.empty();

      if (response.success && response.data && response.data.length > 0) {
        const dataArray = Array.isArray(response.data) ? response.data : [response.data];

        dataArray.forEach((supplier) => {
          const row = `
            <tr>
              <td>${supplier.sm_firm_name || '-'}</td>
              <td>${supplier.sm_mail || '-'}</td>
              <td>${supplier.sm_mobile_no || '-'}</td>
              <td>${supplier.sm_pan || '-'}</td>
              <td>
                <a class="btn btn-sm btn-success" href="${BASE_URL}suppliersEditDetails2/${supplier.sm_id}">Edit</a>
              </td>
            </tr>
          `;
          tbody.append(row);
        });
      } else {
        tbody.html('<tr><td colspan="5" class="text-center">No suppliers found.</td></tr>');
      }
    },
    error: function (xhr, status, error) {
      Swal.close();
      console.error("Request failed:", xhr.responseText || error);

      Swal.fire({
        icon: 'error',
        title: 'Request Failed',
        text: 'Unable to fetch or save data. Please try again.',
      });
    }
  });
}



</script>



<?= $this->endSection() ?>