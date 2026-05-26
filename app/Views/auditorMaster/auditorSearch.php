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
                    <div class="card-header">
                      <h5> Search </h5>
                    </div>
                    <div class="card-body">
                      <div class="row align-items-center">
                        <div class="col-md-1"><label for="">Search by</label></div>
                        <div class="col-md-4">
                          <select class="form-control" name="selectInputFieldID" id="selectInputFieldID" onchange="selectInputField()">
                            <option value="Name">Name</option>
                            <option value="PAN">PAN</option>
                            <option value="CONTACT">CONTACT</option>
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
                          <button class="btn btn-primary w-100" onclick="selectedAuditorData()">Search</button>

                        </div>

                        <div class="row" style="margin-left: 90px;">
                          <h6 class="mt-2 "><a href="<?= base_url("/auditorAdd") ?>" style="color: #0598df;">To Create New Auditor Click Here</a></h6>
                        </div>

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
                      <div class="col-md-2">
                        <h5>Auditor List</h5>

                      </div>
                    </div>
                    <div class="card-body p-4">
                      <div class="table-responsive table-card">

                        <table class="table align-middle table-nowrap" id="customerTable">
                          <thead class="table-light">
                            <tr>
                              <th class="sticky-col">Action</th> <!-- Action first and sticky -->
                              <th>Name</th>
                              <th>Email</th>
                              <th>Contact</th>
                              <th>PAN</th>
                            </tr>
                          </thead>
                          <tbody class="list_for_auditor">
                            <!-- Dynamic rows will be appended here -->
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

  function selectedAuditorData() {
    const pan = $('#pan_no').val().trim();
    const name = $('#name').val().trim();
    const contact = $('#contact').val().trim();
    const nameFilterType = $('#name_filter_type').val() || 'anywhere';
    const nameFilterTypePan = $('#name_filter_type_pan').val() || 'anywhere';
    const nameFilterTypeContact = $('#name_filter_type_contact').val() || 'anywhere';

    const BASE_URL = window.BASE_URL || '/'; // fallback if BASE_URL is undefined

    // Optional: Warn if no input is provided
    if (!pan && !name && !contact) {
      Swal.fire('Input Required', 'Please enter at least one filter to search.', 'warning');
      return;
    }

    // Optional: Show loading indicator
    Swal.fire({
      title: 'Searching...',
      allowOutsideClick: false,
      didOpen: () => Swal.showLoading()
    });

    $.ajax({
      url: "/auditorSearchDetails",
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
      success: function(response) {
        Swal.close(); // close loader
        console.log('Fetch Data:', response);

        const tbody = $('.list_for_auditor');
        tbody.empty();

        if (response.success && response.data) {
          const dataArray = Array.isArray(response.data) ? response.data : [response.data];

          if (dataArray.length === 0) {
            tbody.html('<tr><td colspan="5" class="text-center">No Auditors found.</td></tr>');
            return;
          }

          dataArray.forEach((auditor) => {
            const row = `
           <tr>
  <td class="sticky-col">
    <a class="btn btn-sm btn-success" href="${BASE_URL}auditorEdit/${auditor.am_id}"  data-bs-toggle="tooltip"
data-bs-placement="top"
title="Edit Record"><i class="ri-edit-line table_action_icon"></i></a>
  </td>
  <td>${auditor.aud_name || '-'}</td>
  <td>${auditor.aud_mail || '-'}</td>
  <td>${auditor.aud_contact || '-'}</td>
  <td>${auditor.aud_pan || '-'}</td>
</tr>
          `;
            tbody.append(row);
          });
        } else {
          tbody.html('<tr><td colspan="5" class="text-center">No Auditors found.</td></tr>');
        }
      },
      error: function(xhr, status, error) {
        Swal.close(); // close loader
        console.error("Insert failed:", xhr.responseText || error);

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