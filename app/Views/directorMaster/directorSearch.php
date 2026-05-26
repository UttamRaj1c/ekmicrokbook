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
                          <div class="row align-items-center">
                            <div class="col-md-1"><label for="">Search by</label></div>
                            <div class="col-md-4">
                              <select class="form-control" name="selectInputFieldID"  id="selectInputFieldID"  onchange="selectInputField()" >
                                <option value="Name">Name</option>
                                <option value="DIN">DIN</option>
                                <option value="PAN">PAN</option>
                                <option value="DOB">DOB</option>

                              </select>
                            </div>
                            <div class="d-none col-md-4">
                             <div class="row">
                              <div class="col-md-6">
                                 <input type="text" class="form-control" placeholder="Enter DIN " id="din_no">
                              </div>
                                <div class="col-md-6">
                                 <select class="form-control" id="name_filter_type_din">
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
                            <input type="date" class="form-control" placeholder="Enter DOB " id="dob">
                            </div>
                            <div class="col-md-2 mt-2">
                            	<button class="btn btn-primary w-100" onclick="selectedDirectorData()">Search</button>
                              
                            </div>

                            <div class="row" style="margin-left: 90px;">
                               <h6 class="mt-2 "><a href="<?= base_url("/directorAdd") ?>" style="color: #0598df;">To Create New Director Click Here</a></h6>

                               <h6 data-bs-toggle="modal" data-bs-target="#importModal" class="mt-2 " style="color: #0598df; cursor: pointer;">Import Data From Shareholder Click Here</h6>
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
                          <div class="col-md-2" >
                          	<h5>Director List</h5>
                            
                          </div>
                        </div>
                          <div class="card-body p-4">
                            <div class="table-responsive table-card">
                                  
                                  <table class="table align-middle table-nowrap" id="customerTable">
                                    <thead class="table-light">

                                      <tr>
                                        <th>DIN</th>
                                        <th>Name</th>
                                        <th>Father's Name</th>
                                        <th>DOB</th>
                                        <th>PAN</th>
                                        <th>Action</th>
                                      </tr>


                                    </thead>
                                    <tbody class="list_for_director">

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

               <!-- popup -->
          <div class="modal fade mt-5 mb-5" id="importModal" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle"
            aria-hidden="true">
           

            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
              <div class="modal-content">
                <div class="modal-header p-3 bg-light">
                  <h5 class="modal-title" id="composemodalTitle">Import Data for Director for Shareholder</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div>
                       <div class="row align-items-lg-center">

                          <div class="col-md-1"><label for="">Search by</label></div>
                          <div class="col-md-4 ">
                              <!-- <label for="">Search by</label> -->
                              <select class="form-control" name="selectInputFieldDirector"  id="selectInputFieldDirector"  onchange="selectInputFieldDirector()" >
                                <option value="Name">Name</option>
                                <option value="PAN">PAN</option>
                                <option value="DOB">DOB</option>

                              </select>

                              
                            </div>
                           
                            <div class="d-none col-md-4">
                              <div class="row">
                                <div class="col-md-6">
                                  <input type="text" class="form-control" placeholder="Enter PAN " id="pan_no1">
                                </div>
                                <div class="col-md-6">
                                 <select class="form-control" id="name_filter_type_pan1">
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
                                  <input type="text" class="form-control" placeholder="Enter Name " id="name1">
                                </div>
                                 <div class="col-md-6">
                                 <select class="form-control" id="name_filter_type1">
                                  <option value="anywhere">Match in Anywhere</option>
                                  <option value="exact">Exact Match</option>
                                  <option value="start">Match in Starting</option>
                                  <option value="end">Match in Ending</option>
                                  
                                   </select>

                                  
                                </div>
                              </div>
                            
                            </div>
                            <div class="d-none col-md-4">
                            <input type="date" class="form-control" placeholder="Enter DOB " id="dob1">
                            </div>
                            
                            <div class="col-md-2 mt-2">
                              <button class="btn btn-primary w-100" onclick="selectedShareholderData()">Search</button>
                            </div>
                             <div class="col-lg-12 mt-3">
                               <table class="table align-middle table-nowrap" id="customerTable">
                                    <thead class="table-light">

                                      <tr>
                                        <th>Name</th>
                                        <th>Father's Name</th>
                                        <th>DOB</th>
                                        <th>Pan</th>
                                        <th>Action</th>
                                      </tr>


                                    </thead>
                                    <tbody class="list_for_shareholder">

                                    </tbody>
                                  </table>
                            </div>
                           
                          </div>
                        </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <div class="showList">
                  
                  </div>
                </div>
              </div>
            </div>
          </form>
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
      (selectedValue === "DIN" && input.placeholder.includes("DIN")) ||
      (selectedValue === "PAN" && input.placeholder.includes("PAN")) ||
      (selectedValue === "Name" && input.placeholder.includes("Name")) ||
      (selectedValue === "DOB" && input.placeholder.includes("DOB"));

    if (shouldShow) {
      div.classList.remove("d-none");
    } else {
      div.classList.add("d-none");
      input.value = ""; // Clear the value for hidden fields
    }
  });
}



const BASE_URL = "<?= base_url() ?>";

function selectedDirectorData() {
  const din = $('#din_no').val().trim();
  const pan = $('#pan_no').val().trim();
  const name = $('#name').val().trim();
  const dob = $('#dob').val();
  const nameFilterType = $('#name_filter_type').val();
  const nameFilterTypeDin = $('#name_filter_type_din').val(); // <-- Get selected filter
  const nameFilterTypePan = $('#name_filter_type_pan').val();

  

  Swal.fire({
    title: 'Searching...',
    allowOutsideClick: false,
    didOpen: () => Swal.showLoading()
  });

  $.ajax({
    url: "/directorSearchDetails",
    type: "POST",
    contentType: "application/json",
    data: JSON.stringify({
      din: din,
      pan: pan,
      name: name,
      dob: dob,
      name_filter_type: nameFilterType,
      name_filter_type_din: nameFilterTypeDin ,
      name_filter_type_pan: nameFilterTypePan  
    }),
    success: function (response) {
      Swal.close();
      const tbody = $('.list_for_director');
      tbody.empty();

      if (response.success && response.data) {
        const dataArray = Array.isArray(response.data) ? response.data : [response.data];

        if (dataArray.length === 0) {
          tbody.html('<tr><td colspan="6" class="text-center">No directors found.</td></tr>');
          return;
        }

        dataArray.forEach((director) => {
          const row = `
            <tr>
              <td>${director.dm_din || '-'}</td>
              <td>${director.dm_name || '-'}</td>
              <td>${director.dm_father_name || '-'}</td>
              <td>${director.dm_dob || '-'}</td>
              <td>${director.dm_pan || '-'}</td>
              <td>
                <a class="btn btn-sm btn-success" href="${BASE_URL}editDirector/${director.dm_id}">Edit</a>
              </td>
            </tr>
          `;
          tbody.append(row);
        });
      } else {
        tbody.html('<tr><td colspan="6" class="text-center">No directors found.</td></tr>');
      }
    },
    error: function (xhr, status, error) {
      Swal.close();
      console.error("Insert failed:", xhr.responseText || error);
      Swal.fire({
        icon: 'error',
        title: 'Request Failed',
        text: 'Unable to fetch or save data. Please try again.',
      });
    }
  });
}



function selectInputFieldDirector() {
  const select = document.getElementById("selectInputFieldDirector");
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
      (selectedValue === "DOB" && input.placeholder.includes("DOB"));

    if (shouldShow) {
      div.classList.remove("d-none");
    } else {
      div.classList.add("d-none");
      input.value = ""; // Clear the value for hidden fields
    }
  });
}





function selectedShareholderData() {
  const pan = $('#pan_no1').val().trim();
  const name = $('#name1').val().trim();
  const dob = $('#dob1').val();
  const nameFilterType = $('#name_filter_type1').val() || 'anywhere';
  const nameFilterTypePan = $('#name_filter_type_pan1').val() || 'anywhere';
  const BASE_URL = window.BASE_URL || '/';

  if (!pan && !name && !dob) {
    Swal.fire('Input Required', 'Please enter at least one filter to search.', 'warning');
    return;
  }

  Swal.fire({
    title: 'Searching...',
    allowOutsideClick: false,
    didOpen: () => Swal.showLoading()
  });

  $.ajax({
    url: "/shareholderSearchDetailsDirector",
    type: "POST",
    contentType: "application/json",
    data: JSON.stringify({
      pan: pan,
      name: name,
      dob: dob,
      name_filter_type: nameFilterType,
      name_filter_type_pan: nameFilterTypePan,
    }),
    success: function (response) {
      Swal.close();
      const tbody = $('.list_for_shareholder');
      tbody.empty();

      // ❌ Director exists condition (handle inside table only)
      if (
        response.status === 'director_exists_pan' ||
        response.status === 'director_exists_pan_name' ||
        response.status === 'director_exists_dob' ||
        response.status === 'director_exists_dob_name'
      ) {
        tbody.html(`
          <tr>
            <td colspan="5" class="text-center text-danger fw-bold bg-light">
              🚫 ${response.message}
            </td>
          </tr>
        `);
        return;
      }

      // ✅ Show shareholder data
      if (response.success && response.data) {
        const dataArray = Array.isArray(response.data) ? response.data : [response.data];

        if (dataArray.length === 0) {
          tbody.html('<tr><td colspan="5" class="text-center">No shareholders found.</td></tr>');
          return;
        }

        dataArray.forEach((shareholder) => {
          const isPanAvailable = shareholder.shm_pan && shareholder.shm_pan.trim() !== '';
          const isNameAvailable = shareholder.shm_name && shareholder.shm_name.trim() !== '';

          const importButton = (isPanAvailable || !isNameAvailable)
            ? `<a class="btn btn-sm btn-success" href="${BASE_URL}directorImportData/${shareholder.shm_id}">Import</a>`
            : `<span class="text-muted">Not Allowed</span>`;

          const row = `
            <tr>
              <td>${shareholder.shm_name || '-'}</td>
              <td>${shareholder.shm_father_name || '-'}</td>
              <td>${shareholder.shm_dob || '-'}</td>
              <td>${shareholder.shm_pan || '-'}</td>
              <td>${importButton}</td>
            </tr>
          `;
          tbody.append(row);
        });
      } else {
        tbody.html('<tr><td colspan="5" class="text-center">No shareholders found.</td></tr>');
      }
    },
    error: function (xhr, status, error) {
      Swal.close();
      console.error("Fetch failed:", xhr.responseText || error);
      $('.list_for_shareholder').html(`
        <tr>
          <td colspan="5" class="text-center text-danger bg-light">
            ❌ Server error: ${xhr.responseText || 'Please try again later.'}
          </td>
        </tr>
      `);
    }
  });
}











</script>



<?= $this->endSection() ?>