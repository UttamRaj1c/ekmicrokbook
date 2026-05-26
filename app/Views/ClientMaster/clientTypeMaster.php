<?= $this->extend('partials/main') ?>

<?= $this->section('content') ?>





<style>
    .company-option {
      cursor: pointer;
      transition: transform 0.2s, box-shadow 0.2s;
      position: relative;
    }

    .company-option:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
    }

    .company-option.selected {
      border: 2px solid #198754;
      background-color: #e9f7ef;
    }

    .check-icon {
      position: absolute;
      top: 10px;
      right: 10px;
      display: none;
    }

    .company-option.selected .check-icon {
      display: block !important;
    }
    .company_name_box{
      background-color: #e8e8e8;
    }
    .extra_div{
      width: 20px;
      height: 600px;
      margin-top: 20px;
      margin-right: 15px;
      margin-left: 10px;
    }
    h4{
      color: #050505;
       justify-content: center;
      display: flex;
    }
    .vl {
    border-left: 3px solid rgb(197, 196, 196);
    height: 290px;
    justify-content: center;
      display: flex;
    }


  </style>

 <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main_background_color extra_margin_main_content_show_all_client">

      <div class="page-content">
        <div class="container-fluid">

          <div class="row">
            <div class="col">

              <div class="h-100">
                <div class="row mb-3 pb-1">
                  <div class="col-12">
                  
                    <div class=" align-items-lg-center flex-lg-row flex-column">
                      <div class="flex-grow-1">
                      </div>

                     

                      <div class="container my-2">
                        
                        <div class="row">
                          <div class="col-6 pt-4">
                            <div class="card p-3" style="height: 600px;">
                            <div class="row g-6">
                              <div class="text-center mt-3 mb-3">
                                <h4 class="mb-3">Select Type of Company</h4>
                              </div>
                              <!-- Company Option Card: Limited -->
                              <?php foreach ($data as $key => $value): ?>
                              <div class="col-md-6" onclick="submitSelectedCompany()">
                              <div class="card text-center p-3 company-option" onclick="selectCompany(this)" data-id="<?= esc($value['ctm_id']) ?>">
                              <div class="card-body">
                            <i class="bx bx-buildings fs-1 mb-3"></i>
                              <h5 class="card-title"><?= esc($value['ctm_name']) ?></h5>
                             <div class="check-icon d-none">
                            <i class="bx bxs-badge-check text-success fs-3"></i>
                               </div>
                                </div>
                              </div>
                             </div>
                          <?php endforeach ?>
                             

                              

                             
                            </div>
                            </div>
                          </div>

                          <div class="extra_div">
                            <div class="vl"></div>
                              <h4>or</h4>
                            <div class="vl"></div>
                            
                          </div>

                          <div class="col-5 pt-4" >
                            <div class="card p-3" style="height: 600px;">
                              <div class="mt-3 mb-3">
                                <h4 class="mb-3">Select a Company to Work With</h4>
                               <select class="form-control selectpicker" name="clientName" id="clientName" data-live-search="true">
                               <option value="">Select Company Name</option>
                                <?php foreach ($clientData as $clients): ?>
                                 <option value="<?= $clients['cm_id']; ?>">
                                 <?= $clients['cm_name']; ?>
                                </option>
                                <?php endforeach; ?>
                                </select>



                                    <!-- <i class="bx bx-buildings  mb-3" style="font-size: 100px;"></i> -->
                                    <i class="bx bx-buildingss" style="font-size: 200px; color: #d9d8d8;"></i>
                              </div>
                            </div>
                            <input type="hidden" id="clientId" name="clientId">

                          </div>

                          
                        </div>


                        <div class="text-center mt-4">
                          <button type="button" onclick="submitSelectedCompany()" class="btn btn-success">Next</button>
                        </div>
                      </div>



                    </div><!-- end card header -->
                  </div>
                  <!--end col-->
                </div>
                <!--end row-->
              </div> <!-- end .h-100-->
            </div> <!-- end col -->
          </div>
        </div>
        <!-- container-fluid -->

        <footer class="footer">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <script>document.write(new Date().getFullYear())</script> © EKmicrobook.
              </div>
              <div class="col-sm-6">
                <div class="text-sm-end d-none d-sm-block">
                  Design & Develop by Bitloom
                </div>
              </div>
            </div>
          </div>
        </footer>
      </div>
      <!-- end main content-->
    </div>
    <!-- END layout-wrapper -->



<script>
      

 let selectedCompanyElement = null;

    function selectCompany(element) {
        // Deselect all cards first
        document.querySelectorAll('.company-option').forEach(card => {
            card.classList.remove('selected');
            const icon = card.querySelector('.check-icon');
            if (icon) icon.classList.add('d-none');
        });

        // Mark clicked card as selected
        element.classList.add('selected');
        const selectedIcon = element.querySelector('.check-icon');
        if (selectedIcon) selectedIcon.classList.remove('d-none');

        selectedCompanyElement = element;
    }

    // "Next" button handler
   function submitSelectedCompany() {
    if (!selectedCompanyElement) {
        Swal.fire({
            icon: 'warning',
            title: 'Please select a company type first.',
            confirmButtonText: 'OK'
        });
        return;
    }

    const companyId = selectedCompanyElement.getAttribute('data-id');

    $.ajax({
        url: "<?= site_url('/setSelectedCompany') ?>",
        type: "POST",
        data: { companyId: companyId },
        success: function (response) {
            if (response.success && response.redirect) {
                window.location.href = response.redirect;
                
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Failed to set company type',
                    text: response.message || 'Unknown error.'
                });
            }
        },
        error: function (xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Request Error',
                text: xhr.responseText || 'Failed to store company in session.'
            });
        }
    });
}


 $(document).ready(function () {
    $('#clientName').on('change', function () {
      const clientId = $(this).val();
      const companyName = $(this).find('option:selected').text();
      const client = $('#clientId').val(clientId);

      const selectedClientId = "<?= session()->get('selected_client_id'); ?>";

      if (clientId) {
        editClient(clientId, companyName);
      }
    });
  });





const baseUrl = "<?= base_url() ?>";
function editClient(clientId,companyName) {
    const formData = { clientId: clientId, companyName: companyName };

    $.ajax({
        url: baseUrl + "/saveClientSelectionSession",
        type: "POST",
        data: formData,
        dataType: "json",
        success: function (response) {
            if (response.success && response.data && response.data.clientDetails) {
                const client = response.data.clientDetails;

                 const companyTypeId = client.cm_comp_type_id;
                switch (companyTypeId) {
                    case "1":
                    case "2":
                        window.location.href = `${baseUrl}clientMaster`;
                        break;
                    case "3":
                        window.location.href = `${baseUrl}clientMasterLLP`;
                        break;
                    case "4":
                        window.location.href = `${baseUrl}clientMastersPartnership`;
                        break;
                    case "5":
                        window.location.href = `${baseUrl}clientMastersProperitorship`;
                        break;
                    case "6":
                        window.location.href = `${baseUrl}clientMastersTrust`;
                        break;
                    default:
                        window.location.href = `${baseUrl}clientTypeMaster`;
                }

                document.getElementById('clientId').value = client.cm_id || '';
                document.getElementById('name').value = client.cm_name || '';
                document.getElementById('nick_name').value = client.cm_nick_name || '';
                document.getElementById('pan').value = client.cm_pan || '';
                document.getElementById('tan').value = client.cm_tan || '';
                document.getElementById('cin').value = client.cm_cin || '';
                document.getElementById('mobile').value = client.cm_mobile_no || '';
                document.getElementById('email').value = client.cm_email || '';
                document.getElementById('creditPeriods').value = client.cm_credit_period || '';
                document.getElementById('contactName').value = client.cm_contact_name || '';
                document.getElementById('contactNo').value = client.cm_contact_no || '';
                document.getElementById('contactEmail').value = client.cm_email_ids || '';
                document.getElementById('designation').value = client.cm_designation || '';
                document.getElementById('cate_1').value = client.cm_cate_1 || '';
                document.getElementById('cate_2').value = client.cm_cate_2 || '';
                document.getElementById('cate_3').value = client.cm_cate_3 || '';
                document.getElementById('clientRoc').value = client.cm_roc || '';
                document.getElementById('disposalRemarks').value = client.cm_disposal_remark || '';
                document.getElementById('dateOfIncorporation').value = client.cm_date_of_incorporation || '';

                showAddDetails(clientId);
                showBankDetails(clientId);
                showGstDetails(clientId);

                buttonChange('view');

              
               
            } else {
                // reset form
                const fieldsToReset = [
                    'clientId', 'name', 'nick_name', 'gstin', 'pan', 'tan', 'cin',
                    'mobile', 'email', 'creditPeriods',
                    'contactName', 'contactNo', 'contactEmail', 'designation'
                ];
                fieldsToReset.forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.value = '';
                });
            }
        },
        error: function (xhr) {
            let message = 'An unexpected error occurred.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            } else if (xhr.responseText) {
                message = xhr.responseText;
            }

            Swal.fire({
                icon: 'error',
                title: 'Error!',
                html: message,
                confirmButtonText: 'OK'
            });
        }
    });
}

let choicesInstanceClient = null;

function selectedClient(clientId){

  let selectClient = document.getElementById('clientName');

  // 🛡️ Destroy only if already initialized
  if (choicesInstanceClient instanceof Choices) {
    choicesInstanceClient.destroy();

    // Rebuild the select element to remove old Choices markup
    const parent = selectClient.parentNode;
    const newSelectClient = selectClient.cloneNode(true);
    parent.replaceChild(newSelectClient, selectClient);
    selectClient = newSelectClient;
  }

  // Reinitialize with new Choices
  choicesInstanceClient = new Choices(selectClient, {
    placeholder: true,
    shouldSort: false,
    searchEnabled: true,
  });

  // Set the value
  choicesInstanceClient.setChoiceByValue(ClientId);
 }




      
    </script>






<?= $this->endSection() ?>
