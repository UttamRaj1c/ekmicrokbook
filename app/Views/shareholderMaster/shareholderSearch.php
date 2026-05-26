<?= $this->extend('partials/main') ?>

<?= $this->section('content') ?>
<script>
$(document).ready(function () {
    $('#name').focus();
    $('#name1').focus();
});
</script>
<script>
    $(document).ready(function () {
        $('#name').keypress(function (e) {
            if (e.which === 13) { 
                e.preventDefault(); 
                selectedShareholderData(); 
            }
        });
        
    });

    function selectedShareholderData() {
        const name = $('#name').val();
        alert('Search triggered for: ' + name);
    }

   
</script>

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
                      <div class="row align-items-lg-center">

                        <div class="col-md-1"><label for="">Search by</label></div>
                        <div class="col-md-4 ">
                          <!-- <label for="">Search by</label> -->
                          <select class="form-control" name="selectInputFieldID" id="selectInputFieldID" onchange="selectInputField()">
                            <option value="Name">Name</option>
                            <option value="PAN">PAN</option>
                            <option value="DOB">DOB</option>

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
                          <input type="date" class="form-control" placeholder="Enter DOB " id="dob">
                        </div>

                        <div class="col-md-2 mt-2">
                          <button class="btn btn-primary w-100" onclick="selectedShareholderData()">Search</button>

                        </div>
                        <div class="row" style="margin-left: 90px;">
                          <div class="col-md-6">
                            <h6 class="mt-2 "><a href="<?= base_url("/shareholderAdd") ?>" style="color: #0598df;">To Create New Shareholder Click Here</a></h6>

                          <h6 data-bs-toggle="modal" data-bs-target="#importModal" class="mt-2 " style="color: #0598df; cursor: pointer;">Import Data From Director Click Here</h6>
                          </div>
                          <div class="col-md-6">
                            <h6 data-bs-toggle="modal" data-bs-target="#importAllModal" class="mt-4 " style="color: #0598df; cursor: pointer;">Import All Data From Director Click Here </h6>
                          </div>
                          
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
                        <h5>Shareholder List</h5>

                      </div>
                    </div>
                    <div class="card-body p-4">
                      <div class="table-responsive table-card">

                        <table class="table align-middle table-nowrap" id="customerTable">
                          <thead class="table-light">
                            <tr>
                              <th class="sticky-col">Action</th> 
                              <th>Name</th>
                              <th>Father's Name</th>
                              <th>DOB</th>
                              <th>PAN</th>
                            </tr>
                          </thead>
                          <tbody class="list_for_shareholder">
                            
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

<!-- popup -->
<div class="modal fade mt-5 mb-5" id="importModal" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle"
  aria-hidden="true">


  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header p-3 bg-light">
        <h5 class="modal-title" id="composemodalTitle">Import Data for Shareholder for Director</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div>
          <div class="row">
            <div class="col-md-2">
              <label for="" style="margin-top:20px">Search by</label>
            </div>
            <div class="col-md-4">
              <select class="form-control" name="selectInputDirector" id="selectInputDirector" onchange="selectInputDirector()">
                <option value="Name">Name</option>
                <option value="DIN">DIN</option>

              </select>
            </div>

            <div class="d-none col-md-4">
              <div class="row">
                <div class="col-md-6">
                  <input type="text" class="form-control" placeholder="Enter DIN " id="din_no">
                </div>
                <div class="col-md-6">
                  <select class="form-control" id="name_filter_type_din1">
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

            <div class="col-md-2 mt-2 d-flex gap-2">
              <button class="btn btn-primary" onclick="selectedDirectorData()">Search</button>
            </div>
           

            <div class="col-lg-12 mt-3">
              <table class="table align-middle table-nowrap" id="customerTable">
                <thead class="table-light">
                  <tr>
   
    <th class="sticky-col">Action</th>
    <th>DIN</th>
    <th>Name</th>
    <th>Father's Name</th>
</tr>

                </thead>
                <tbody class="list_for_director mt-2 mb-5">
                  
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







<div class="modal fade mt-5 mb-5" id="importAllModal" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle"
  aria-hidden="true">


  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header p-3 bg-light">
        <h5 class="modal-title" id="composemodalTitle">Import Data for This Company All Director To Shareholder</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div>
          <div class="row">
            <div class="col-md-3">
              <label for="selectCompany">Company Name</label>
            </div>
            <div class="col-md-6">
              <select class="form-control selectpicker" data-live-search="true"  name="selectCompany" id="selectCompany" onchange="selectCompanyData()">
                <option disabled selected>Select Company</option>
                <?php foreach ($companyData as $data): ?>
                 <option value="<?= $data['cm_id'] ?>"><?= $data['cm_name'] ?></option>
                <?php endforeach; ?>              
              </select>
            </div>
            <div class="col-md-3">
              <button type="button" id="selectCompanyButton" onclick="selectCompanyDataImport()" class="btn btn-primary">Import All</button>
              <input type="hidden" name="allDirector[]" id="allDirector">
            </div>
           
            <div class="col-lg-12 mt-3">
              <table class="table align-middle table-nowrap" id="customerTable">
                <thead class="table-light">
                  <tr>
                    
                    <th>DIN</th>
                    <th>Name</th>
                    <th>Father's Name</th>
                  </tr>
                </thead>
                <tbody class="list_all_director mt-2 mb-5">
                  
                </tbody>
              </table>

            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      
    </div>
  </div>
</div>
</form>
</div>

<!-- END layout-wrapper -->

<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkAll = document.getElementById('checkAll');

    checkAll.addEventListener('change', function () {
        document.querySelectorAll('.row-checkbox').forEach(cb => cb.checked = checkAll.checked);
    });


    document.getElementById('submitSelected').addEventListener('click', function () {
        let selectedValues = [];
        document.querySelectorAll('.row-checkbox:checked').forEach(cb => {
            selectedValues.push(cb.value);
        });

        if (selectedValues.length === 0) {
            alert("Please select at least one director.");
            return;
        }

        // AJAX call
        fetch('<?= base_url("director/saveSelectedDirectors") ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ selected_ids: selectedValues })
        })
        .then(response => response.json())
        .then(result => {
            if (result.status === 'success') {
                alert('Directors saved successfully!');
                
            } else {
                alert('Error: ' + result.message);
            }
        })
        .catch(err => {
            console.error('AJAX error:', err);
            alert('AJAX failed. See console for details.');
        });
    });
});
</script>



<script>
  function selectInputField() {
    const select = document.getElementById("selectInputFieldID");
    const selectedValue = select.value;

   
    const inputDivs = document.querySelectorAll(".row > .col-md-4");

    inputDivs.forEach(div => {
      const input = div.querySelector("input");
      if (!input) return;

      
      const shouldShow =
        (selectedValue === "PAN" && input.placeholder.includes("PAN")) ||
        (selectedValue === "Name" && input.placeholder.includes("Name")) ||
        (selectedValue === "DOB" && input.placeholder.includes("DOB"));

      if (shouldShow) {
        div.classList.remove("d-none");
      } else {
        div.classList.add("d-none");
        input.value = ""; 
      }
    });
  }



  const BASE_URL = "<?= base_url() ?>";

  function selectedShareholderData() {
    const pan = $('#pan_no').val().trim();
    const name = $('#name').val().trim();
    const dob = $('#dob').val();
    const nameFilterType = $('#name_filter_type').val() || 'anywhere';
    const nameFilterTypePan = $('#name_filter_type_pan').val() || 'anywhere';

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
      url: "/shareholderSearchDetails",
      type: "POST",
      contentType: "application/json",
      data: JSON.stringify({
        pan: pan,
        name: name,
        dob: dob,
        name_filter_type: nameFilterType,
        name_filter_type_pan: nameFilterTypePan,
      }),
      success: function(response) {
        Swal.close(); 
        console.log('Fetch Data:', response);

        const tbody = $('.list_for_shareholder');
        tbody.empty();

        if (response.success && response.data) {
          const dataArray = Array.isArray(response.data) ? response.data : [response.data];

          if (dataArray.length === 0) {
            tbody.html('<tr><td colspan="5" class="text-center">No shareholders found.</td></tr>');
            return;
          }

          dataArray.forEach((shareholder) => {
            const row = `
            <tr>
  <td class="sticky-col">
    <a class="btn btn-sm btn-success" href="${BASE_URL}shareholderEditDetails/${shareholder.shm_id}" data-bs-toggle="tooltip"
data-bs-placement="top"
title="Edit Record"><i class="ri-edit-line table_action_icon"></i></a>
  </td>
  <td>${shareholder.shm_name || '-'}</td>
  <td>${shareholder.shm_father_name || '-'}</td>
  <td>${shareholder.shm_dob && shareholder.shm_dob !== '0000-00-00' ? new Date(shareholder.shm_dob).toLocaleDateString('en-GB') : ''}</td>
  <td>${shareholder.shm_pan || '-'}</td>
</tr>
          `;
            tbody.append(row);
          });
        } else {
          tbody.html('<tr><td colspan="5" class="text-center">No shareholders found.</td></tr>');
        }
      },
      error: function(xhr, status, error) {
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





  // import button

  function selectInputDirector() {
    const select = document.getElementById("selectInputDirector");
    const selectedValue = select.value;

    
    const inputDivs = document.querySelectorAll(".row > .col-md-4");

    inputDivs.forEach(div => {
      const input = div.querySelector("input");
      if (!input) return;

      const placeholder = input.placeholder.toLowerCase();

      let shouldShow = false;
      if (selectedValue === "DIN" && placeholder.includes("din")) {
        shouldShow = true;
      } else if (selectedValue === "Name" && placeholder.includes("name")) {
        shouldShow = true;
      }

      if (shouldShow) {
        div.classList.remove("d-none");
      } else {
        div.classList.add("d-none");
        input.value = ""; 
        
        const selectBox = div.querySelector("select");
        if (selectBox) selectBox.selectedIndex = 0;
      }
    });
  }



  function selectedDirectorData() {
    const din = $('#din_no').val().trim();
    const name = $('#name1').val().trim();
    const nameFilterType = $('#name_filter_type1').val();
    const nameFilterTypeDin = $('#name_filter_type_din1').val(); // <-- Get selected filter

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
        name: name,
        name_filter_type: nameFilterType,
        name_filter_type_din: nameFilterTypeDin,
      }),
      success: function(response) {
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
               
  <td class="sticky-col">
    <a class="btn btn-sm btn-success" href="${BASE_URL}shareholderImportData/${director.dm_id}" data-bs-toggle="tooltip"
data-bs-placement="top"
title="Import Record"><i class="bx bx-import table_action_icon"></i></a>
 
  </td>
  <td>${director.dm_din || '-'}</td>
  <td>${director.dm_name || '-'}</td>
  <td>${director.dm_father_name || '-'}</td>
</tr>

          `;
            tbody.append(row);
          });
        } else {
          tbody.html('<tr><td colspan="4" class="text-center">No directors found.</td></tr>');
        }
      },
      error: function(xhr, status, error) {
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







function selectCompanyData() {
    const clientId = $('#selectCompany').val().trim();
    
    Swal.fire({
      title: 'Searching...',
      allowOutsideClick: false,
      didOpen: () => Swal.showLoading()
    });

    $.ajax({
      url: "/SearchClientToDirector",
      type: "POST",
      contentType: "application/json",
      data: JSON.stringify({
        clientId: clientId,
      }),
      success: function(response) {
        Swal.close();
        const tbody = $('.list_all_director');
        tbody.empty();

        if (response.success && response.data) {
          const dataArray = Array.isArray(response.data) ? response.data : [response.data];
          
          const allDINs = dataArray.map(item => item.dm_din).filter(Boolean).join(', ');
          $('#allDirector').val(allDINs);
          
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
</tr>

          `;
            tbody.append(row);
          });
        } else {
          tbody.html('<tr><td colspan="3" class="text-center">No directors found.</td></tr>');
        }
      },
      error: function(xhr, status, error) {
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



function selectCompanyDataImport() { 
    const directorData = $('#allDirector').val();

    Swal.fire({
      title: 'Importing Data...',
      allowOutsideClick: false,
      didOpen: () => Swal.showLoading()
    });

    $.ajax({
      url: "/directorToShareholder",
      type: "POST",
      contentType: "application/json",
      data: JSON.stringify({
        directorData: directorData,
      }),
      success: function(response) {
  Swal.close();

  if (response.status === 'success') {
    Swal.fire({
      icon: 'success',
      title: 'Import Complete',
      text: response.message,
    }).then(() => {
      
      $('#importAllModal').modal('hide');
      location.reload();
    });
  } else {
    Swal.fire({
      icon: 'error',
      title: 'Import Failed',
      text: response.message || 'Unknown error occurred.',
    });
  }
},
      error: function(xhr, status, error) {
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



</script>



<?= $this->endSection() ?>