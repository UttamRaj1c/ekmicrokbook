<div class="row mb-4" style="display:none;">
  <div class="col-lg-12">
    <nav class="navbar3 text-center">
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
  </div>
</div>

<!-- Hide by Sj1910 -->
<div class="row d-none">
  <div class="col-lg-12">
    <div class="" style="margin-bottom: 10px !important;">
      <div class="">
        <div class="row ">

          <div class="col-md-12 d-flex align-items-center">
            <div class="col-md-2 align-items-center"><label for="">Company Name</label></div>
            <div class="col-md-2 align-items-cente mx-4">
              <select class="form-control selectpicker" name="clientNickOption" id="clientNickOption" data-live-search="true">
                <option value="" id="defaultOption" disabled <?= !session()->get('selected_client_id')  ? 'selected' : '' ?>></option>
                <?php foreach ($clientData as $clients) : ?>
                  <option value="<?= $clients['cm_id']; ?>" data-name="<?= htmlspecialchars($clients['cm_name']); ?>"
                    <?= (session()->get('selected_client_id')  == $clients['cm_id']) ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($clients['cm_name']); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-2 align-items-center">
              <a href="<?= base_url('/clientMaster')  ?>" class="btn btn-success " id="addClient">Add New Client</a>
            </div>

          </div>


          <div class="col-md-6" style="display:none;">
            <label for="">Company Name</label>
            <div style="padding-top: 10px; font-weight: 600;">
              <?php if (session()->has('selected_company_name')): ?>
                <p id="companyNameDisplay"><?= session()->get('selected_company_name'); ?></p>
              <?php else: ?>
                <p id="companyNameDisplay">Company Name Will Display Here</p>
              <?php endif; ?>
            </div>
          </div>


        </div>
      </div>
    </div>
  </div>
</div>





<div class="row pb-1">
  <div class="col-12">
    <div class=" align-items-lg-center flex-lg-row flex-column">
      <div class="mt-lg-0">
        <form action="javascript:void(0);">
          <div class="row g-3 mb-0 float-end ">

            <?php
            $session = session();

            $companyType = $session->get('selected_company');

            $companyId = $session->get('selected_company_id');

            $selectedId = session()->get('selected_client_id');

            $insertId = session()->get('insert_client_id');

            $clientId = $selectedId || $insertId;

            $clientSelectId = session()->get('selected_client');

            /* echo "company Type Id:" . $companyType;
           echo "<br>";
           echo "company Type Id:" . $companyId;*/

            if ($companyType == 1 || $companyId == 1 || $companyType == 2 || $companyId == 2) {

            ?>

              <div class="col-auto mb-2">

                <?php
                $clientId = '';
                $currentUrl = basename($_SERVER['REQUEST_URI']);

                if (session()->has('selected_client_id')) {
                  $clientId = session()->has('selected_client_id') ? session()->get('selected_client_id') : 'null';
                } else {
                  echo '';
                }
                ?>
                <button type="button" class="btn btn-soft-success-custome Add-Client-backgroundcolor"
                  onclick="setClientIdBeforeRedirect('<?= $clientId ?>', <?= $companyType ?>);"
                  <?php if ($currentUrl === 'clientMaster' || $currentUrl === 'home' || $currentUrl === 'clientMasterLLP' || $currentUrl === 'clientMastersPartnership' || $currentUrl === 'clientMastersProperitorship' || $currentUrl === 'clientMastersTrust') echo 'style="color:#80b758"'; ?>>
                  <i class="ri-add-circle-line align-middle me-1"></i>Particulars of Clients
                </button>
              </div>
              <div class="col-auto ">
                <?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
                <button type="button" class="btn btn-soft-success-custome Add-Client-backgroundcolor"
                  <?php if ($currentUrl === 'capitalList' || $currentUrl === 'capitalAdd') echo 'style="color:#80b758"'; ?>>
                  <i class="ri-add-circle-line align-middle me-1"></i>
                  <a href="<?= base_url('/capitalList'); ?>" class="client-tab-link" style="text-decoration: none; color: inherit;"> Capital</a>
                </button>
              </div>
              <div class="col-auto ">
                <?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
                <button type="button" class="btn btn-soft-success-custome Add-Client-backgroundcolor"
                  <?php if ($currentUrl === 'shareholderList' || $currentUrl === 'shareholderAdd') echo 'style="color:#80b758"'; ?>>
                  <i class="ri-add-circle-line align-middle me-1"></i>
                  <a href="<?= base_url('/shareholderList'); ?>" class="client-tab-link" style="text-decoration: none; color: inherit;"> Shareholding</a>
                </button>
              </div>

              <div class="col-auto ">
                <?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
                <button type="button" class="btn btn-soft-success-custome Add-Client-backgroundcolor"
                  <?php if ($currentUrl === 'directorList' || $currentUrl === 'directorAdd') echo 'style="color:#80b758"'; ?>>
                  <i class="ri-add-circle-line align-middle me-1"></i>
                  <a href="<?= base_url('/directorList'); ?>" class="client-tab-link" style="text-decoration: none; color: inherit;"> Directors</a>
                </button>
              </div>

              <div class="col-auto ">
                <?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
                <button type="button" class="btn btn-soft-success-custome Add-Client-backgroundcolor"
                  <?php if ($currentUrl === 'auditorList' || $currentUrl === 'auditorAdd') echo 'style="color:#80b758"'; ?>>
                  <i class="ri-add-circle-line align-middle me-1"></i>
                  <a href="<?= base_url('/auditorList'); ?>" class="client-tab-link" style="text-decoration: none; color: inherit;"> Auditors</a>
                </button>
              </div>

              <div class="col-auto ">
                <button type="button"
                  class="btn btn-soft-success-custome Add-Client-backgroundcolor"><i
                    class="ri-add-circle-line align-middle me-1"></i> <a
                    href="" class="client-tab-link" style="text-decoration: none; color: inherit;">Debentures
                  </a></button>
              </div>

              <div class="col-auto ">
                <?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
                <button type="button" class="btn btn-soft-success-custome Add-Client-backgroundcolor"
                  <?php if ($currentUrl === 'chargesList') echo 'style="color:#80b758"'; ?>>
                  <i class="ri-add-circle-line align-middle me-1"></i>
                  <a href="<?= base_url('/chargesList'); ?>" class="client-tab-link" style="text-decoration: none; color: inherit;"> Charges</a>
                </button>
              </div>
              <div class="col-auto d-none">
                <button type="button"
                  class="btn btn-soft-success-custome Add-Client-backgroundcolor"><i class="ri-add-circle- align-middle me-1"></i> <a href="" class="client-tab-link" style="text-decoration: none; color: inherit;">MoA/AoA</a></button>
              </div>

              <div class="col-auto d-none">
                <?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
                <button type="button" class="btn btn-soft-success-custome Add-Client-backgroundcolor"
                  <?php if ($currentUrl === 'DocumentList') echo 'style="color:#80b758"'; ?>>
                  <i class="ri-add-circle-line align-middle me-1"></i>
                  <a href="<?= base_url('/DocumentList'); ?>" class="client-tab-link" style="text-decoration: none; color: inherit;"> Documents</a>
                </button>
              </div>

              <!--end col-->
              <!-- <div class="col-auto">
              </div> -->
              <!--end col-->
            <?php

            }
            if ($companyType == 3 || $companyId == 3) {
            ?>
              <div class="col-auto mb-2">

                <?php
                $clientId = '';
                $currentUrl = basename($_SERVER['REQUEST_URI']);

                if (session()->has('selected_client_id')) {
                  $clientId = session()->has('selected_client_id') ? session()->get('selected_client_id') : 'null';
                } else {
                  echo '';
                }
                ?>
                <button type="button" class="btn btn-soft-success-custome Add-Client-backgroundcolor"
                  onclick="setClientIdBeforeRedirect('<?= $clientId ?>', <?= $companyType ?>);"
                  <?php if ($currentUrl === 'clientMaster' || $currentUrl === 'home' || $currentUrl === 'clientMasterLLP' || $currentUrl === 'clientMastersPartnership' || $currentUrl === 'clientMastersProperitorship' || $currentUrl === 'clientMastersTrust') echo ''; ?>>
                  <i class="ri-add-circle-line align-middle me-1"></i>Particulars of Clients
                </button>

              </div>
              <div class="col-auto ">
                <?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
                <button type="button" class="btn btn-soft-success-custome Add-Client-backgroundcolor"
                  <?php if ($currentUrl === 'capitalContribution') echo 'style="color:#80b758"'; ?>>
                  <i class="ri-add-circle-line align-middle me-1"></i>
                  <a href="<?= base_url('/capitalContribution'); ?>" class="client-tab-link" style="text-decoration: none; color: inherit;"> Capital Contribution</a>
                </button>
              </div>
              <div class="col-auto ">
                <?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
                <button type="button" class="btn btn-soft-success-custome Add-Client-backgroundcolor"
                  <?php if ($currentUrl === 'partners' || $currentUrl === 'partnersEdit') echo 'style="color:#80b758"'; ?>>
                  <i class="ri-add-circle-line align-middle me-1"></i>
                  <a href="<?= base_url('/partners'); ?>" class="client-tab-link" style="text-decoration: none; color: inherit;">Partners</a>
                </button>
              </div>


              <div class="col-auto ">
                <?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
                <button type="button" class="btn btn-soft-success-custome Add-Client-backgroundcolor"
                  <?php if ($currentUrl === 'auditorsLLP') echo 'style="color:#80b758"'; ?>>
                  <i class="ri-add-circle-line align-middle me-1"></i>
                  <a href="<?= base_url('/auditorsLLP'); ?>" class="client-tab-link" style="text-decoration: none; color: inherit;">Auditors</a>
                </button>
              </div>



              <div class="col-auto ">
                <?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
                <button type="button" class="btn btn-soft-success-custome Add-Client-backgroundcolor"
                  <?php if ($currentUrl === 'designatedPartners') echo 'style="color:#80b758"'; ?>>
                  <i class="ri-add-circle-line align-middle me-1"></i>
                  <a href="<?= base_url('/designatedPartners'); ?>" class="client-tab-link" style="text-decoration: none; color: inherit;">Designated Partners</a>
                </button>
              </div>



              <div class="col-auto ">
                <?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
                <button type="button" class="btn btn-soft-success-custome Add-Client-backgroundcolor"
                  <?php if ($currentUrl === 'chargesLLP') echo 'style="color:#80b758"'; ?>>
                  <i class="ri-add-circle-line align-middle me-1"></i>
                  <a href="<?= base_url('/chargesLLP'); ?>" class="client-tab-link" style="text-decoration: none; color: inherit;">Charges</a>
                </button>
              </div>
              <div class="col-auto d-none">
                <?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
                <button type="button" class="btn btn-soft-success-custome Add-Client-backgroundcolor"
                  <?php if ($currentUrl === 'documentsLLP') echo 'style="color:#80b758"'; ?>>
                  <i class="ri-add-circle-line align-middle me-1"></i>
                  <a href="<?= base_url('/documentsLLP'); ?>" class="client-tab-link" style="text-decoration: none; color: inherit;">Documents</a>
                </button>
              </div>



            <?php
              // code...
            }
            if ($companyType == 4 || $companyId == 4) {
            ?>


              <div class="col-auto mb-2">

                <?php
                $clientId = '';
                $currentUrl = basename($_SERVER['REQUEST_URI']);

                if (session()->has('selected_client_id')) {
                  $clientId = session()->has('selected_client_id') ? session()->get('selected_client_id') : 'null';
                } else {
                  echo '';
                }
                ?>
                <button type="button" class="btn btn-soft-success-custome Add-Client-backgroundcolor"
                  onclick="setClientIdBeforeRedirect('<?= $clientId ?>', <?= $companyType ?>);"
                  <?php if ($currentUrl === 'clientMaster' || $currentUrl === 'home' || $currentUrl === 'clientMasterLLP' || $currentUrl === 'clientMastersPartnership' || $currentUrl === 'clientMastersProperitorship' || $currentUrl === 'clientMastersTrust') echo 'style="color:#80b758"'; ?>>
                  <i class="ri-add-circle-line align-middle me-1"></i>Particulars of Clients
                </button>

              </div>

              <div class="col-auto ">
                <?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
                <button type="button" class="btn btn-soft-success-custome Add-Client-backgroundcolor"
                  <?php if ($currentUrl === 'partner' || $currentUrl === 'partnersEdit') echo 'style="color:#80b758"'; ?>>
                  <i class="ri-add-circle-line align-middle me-1"></i>
                  <a href="<?= base_url('/partner'); ?>" class="client-tab-link" style="text-decoration: none; color: inherit;">Partners</a>
                </button>
              </div>


              <div class="col-auto ">
                <?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
                <button type="button" class="btn btn-soft-success-custome Add-Client-backgroundcolor"
                  <?php if ($currentUrl === 'auditors') echo 'style="color:#80b758"'; ?>>
                  <i class="ri-add-circle-line align-middle me-1"></i>
                  <a href="<?= base_url('/auditors'); ?>" class="client-tab-link" style="text-decoration: none; color: inherit;">Auditors</a>
                </button>
              </div>

              <div class="col-auto d-none">
                <?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
                <button type="button" class="btn btn-soft-success-custome Add-Client-backgroundcolor"
                  <?php if ($currentUrl === 'documents') echo 'style="color:#80b758"'; ?>>
                  <i class="ri-add-circle-line align-middle me-1"></i>
                  <a href="<?= base_url('/documents'); ?>" class="client-tab-link" style="text-decoration: none; color: inherit;">Documents</a>
                </button>
              </div>
            <?php
            }
            if ($companyType == 5 || $companyId == 5) {
            ?>

              <div class="col-auto mb-2">

                <?php
                $clientId = '';
                $currentUrl = basename($_SERVER['REQUEST_URI']);

                if (session()->has('selected_client_id')) {
                  $clientId = session()->has('selected_client_id') ? session()->get('selected_client_id') : 'null';
                } else {
                  echo '';
                }
                ?>
                <button type="button" class="btn btn-soft-success-custome Add-Client-backgroundcolor"
                  onclick="setClientIdBeforeRedirect('<?= $clientId ?>', <?= $companyType ?>);"
                  <?php if ($currentUrl === 'clientMaster' || $currentUrl === 'home' || $currentUrl === 'clientMasterLLP' || $currentUrl === 'clientMastersPartnership' || $currentUrl === 'clientMastersProperitorship' || $currentUrl === 'clientMastersTrust') echo 'style="color:#80b758"'; ?>>
                  <i class="ri-add-circle-line align-middle me-1"></i>Particulars of Clients
                </button>

              </div>

              <div class="col-auto ">
                <?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
                <button type="button" class="btn btn-soft-success-custome Add-Client-backgroundcolor"
                  <?php if ($currentUrl === 'auditorsProperitorship') echo 'style="color:#80b758"'; ?>>
                  <i class="ri-add-circle-line align-middle me-1"></i>
                  <a href="<?= base_url('/auditorsProperitorship'); ?>" class="client-tab-link" style="text-decoration: none; color: inherit;">Auditors</a>
                </button>
              </div>

              <div class="col-auto d-none">
                <?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
                <button type="button" class="btn btn-soft-success-custome Add-Client-backgroundcolor"
                  <?php if ($currentUrl === 'documentsProperitorship') echo 'style="color:#80b758"'; ?>>
                  <i class="ri-add-circle-line align-middle me-1"></i>
                  <a href="<?= base_url('/documentsProperitorship'); ?>" class="client-tab-link" style="text-decoration: none; color: inherit;">Documents</a>
                </button>
              </div>


            <?php
            }
            if ($companyType == 6 || $companyId == 6) {
            ?>



              <div class="col-auto mb-2">

                <?php
                $clientId = '';
                $currentUrl = basename($_SERVER['REQUEST_URI']);

                if (session()->has('selected_client_id')) {
                  $clientId = session()->has('selected_client_id') ? session()->get('selected_client_id') : 'null';
                } else {
                  echo '';
                }
                ?>
                <button type="button" class="btn btn-soft-success-custome Add-Client-backgroundcolor"
                  onclick="setClientIdBeforeRedirect('<?= $clientId ?>', <?= $companyType ?>);"
                  <?php if ($currentUrl === 'clientMaster' || $currentUrl === 'home' || $currentUrl === 'clientMasterLLP' || $currentUrl === 'clientMastersPartnership' || $currentUrl === 'clientMastersProperitorship' || $currentUrl === 'clientMastersTrust') echo 'style="color:#80b758"'; ?>>
                  <i class="ri-add-circle-line align-middle me-1"></i>Particulars of Clients
                </button>

              </div>
              <div class="col-auto ">
                <button type="button"
                  class="btn btn-soft-success-custome Add-Client-backgroundcolor"><i
                    class="ri-add-circle-line align-middle me-1"></i> <a
                    href="" class="client-tab-link" style="text-decoration: none; color: inherit;">Trust Money
                  </a></button>
              </div>
              <div class="col-auto ">
                <button type="button"
                  class="btn btn-soft-success-custome Add-Client-backgroundcolor"><i
                    class="ri-add-circle-line align-middle me-1"></i> <a
                    href="" class="client-tab-link" style="text-decoration: none; color: inherit;">Trustees
                  </a></button>
              </div>
              <div class="col-auto ">
                <button type="button"
                  class="btn btn-soft-success-custome Add-Client-backgroundcolor"><i
                    class="ri-add-circle-line align-middle me-1"></i> <a
                    href="" class="client-tab-link" style="text-decoration: none; color: inherit;">Office Bearers
                  </a></button>
              </div>

              <div class="col-auto ">
                <button type="button"
                  class="btn btn-soft-success-custome Add-Client-backgroundcolor"><i
                    class="ri-add-circle-line align-middle me-1"></i> <a
                    href="" class="client-tab-link" style="text-decoration: none; color: inherit;">Auditors

                  </a></button>
              </div>

              <div class="col-auto ">
                <button type="button"
                  class="btn btn-soft-success-custome Add-Client-backgroundcolor"><i
                    class="ri-add-circle-line align-middle me-1"></i> <a
                    href="" class="client-tab-link" style="text-decoration: none; color: inherit;">Trust Deed

                  </a></button>
              </div>

              <div class="col-auto d-none">
                <button type="button"
                  class="btn btn-soft-success-custome Add-Client-backgroundcolor"><i
                    class="ri-add-circle-line align-middle me-1"></i> <a
                    href="" class="client-tab-link" style="text-decoration: none; color: inherit;">Documents
                  </a></button>
              </div>
            <?php
            }

            ?>
          </div>
          <!--end row-->
        </form>
      </div>
    </div><!-- end card header -->
  </div>
  <!--end col-->
</div>


<script>
  document.querySelectorAll('.client-tab-link').forEach(link => {
    link.addEventListener('click', function(e) {

      const selectedClientId = "<?= session()->get('selected_client_id'); ?>";

      const clientId = $('#clientId').val();


      if (!clientId && !selectedClientId) {
        e.preventDefault();
        Swal.fire({
          icon: 'warning',
          title: 'Please Save Client First',
          text: 'You must select or save a client before accessing this section.',
        });
      }


    });
  });









  function setClientIdBeforeRedirect(clientId, companyType) {


    const companyId = "<?= session()->get('selected_company_id'); ?>";

    let redirectUrl = '';

    switch (parseInt(companyType || companyId)) {
      case 1:
        // Company
        redirectUrl = '/clientMaster';
        break;
      case 3:
        // LLP
        redirectUrl = '/clientMasterLLP';
        break;
      case 4:
        // Partnership
        redirectUrl = '/clientMastersPartnership';
        break;
      case 5:
        // Proprietorship
        redirectUrl = '/clientMastersProperitorship';
        break;
      case 6:
        // Trust
        redirectUrl = '/clientMastersTrust';
        break;
      default:
        Swal.fire({
          icon: 'warning',
          title: 'Unknown Company Type',
          text: 'Cannot determine the correct redirection page.',
          confirmButtonText: 'OK'
        });
        return;
    }

    window.location.href = redirectUrl;
  }





  document.addEventListener('DOMContentLoaded', function() {
    const clientId = "<?= session()->get('selected_client_id'); ?>";

    console.log('Dropdown will initialize with Client ID:', clientId);

    if (clientId && typeof loadClientData === "function") {
      loadClientData(clientId);
    }
  });




  document.addEventListener("DOMContentLoaded", function() {
    const clientNickOption = document.getElementById('clientNickOption');
    const companyNameDisplay = document.getElementById('companyNameDisplay');

    if (clientNickOption && companyNameDisplay) {
      clientNickOption.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const clientId = this.value;
        const companyName = selectedOption.getAttribute('data-name') || 'Company Name Will Display Here';

        companyNameDisplay.textContent = companyName;

        const formData = {
          clientId: clientId,
          companyName: companyName
        };

        $.ajax({
          url: "<?= base_url('/saveClientSelectionSession') ?>",
          type: "POST",
          data: formData,
          dataType: "json",
          success: function(response) {
            if (response.success && response.data && response.data.clientDetails) {
              const client = response.data.clientDetails;

              const baseUrl = "<?= rtrim(base_url(), '/'); ?>";

              const companyTypeId = client.cm_comp_type_id;

              switch (companyTypeId) {
                case "1":
                case "2":
                  window.location.href = `${baseUrl}/clientMaster`;
                  break;
                case "3":
                  window.location.href = `${baseUrl}/clientMasterLLP`;
                  break;
                case "4":
                  window.location.href = `${baseUrl}/clientMastersPartnership`;
                  break;
                case "5":
                  window.location.href = `${baseUrl}/clientMastersProperitorship`;
                  break;
                case "6":
                  window.location.href = `${baseUrl}/clientMastersTrust`;
                  break;
                default:
                  window.location.href = `${baseUrl}/clientTypeMaster`;
              }

              const updatedClientTypeId = client.ty_ct_tp_id;
              
              const updatedClassOfCompanyId = client.coc_id;
              const updatedCateOfCompanyId = client.cc_id;
              const updatedSubCateOfCompanyId = client.scc_id;
              const updatedTypeOfIndustryId = client.toi_id;

               const segmentId = client.cm_csm_id;

              $('#seqmentId2').select2(); 
            selectedSegmentDropdown(segmentId);

              function updateSelectValue(selectId, value) {
                if (value) {
                  $(`#${selectId}`).val(value);
                } else {
                  $(`#${selectId}`).val('').prop('selectedIndex', 0);
                }
              }

              updateSelectValue('clientTypeId', updatedClientTypeId);
              
              updateSelectValue('classofCompany', updatedClassOfCompanyId);
              updateSelectValue('cateofCompany', updatedCateOfCompanyId);
              updateSelectValue('subCategory', updatedSubCateOfCompanyId);
              updateSelectValue('typeofIndustry', updatedTypeOfIndustryId);

              if ($('#havingShare option[value="' + client.cm_having_share + '"]').length === 0 && client.cm_having_share) {
                $('#havingShare').append(new Option(client.cm_having_share, client.cm_having_share));
              }
              $('#havingShare').val(client.cm_having_share || '');

              if ($('#gstin').val().trim() !== "") $('#gstin-error').html('');
              if ($('#tan').val().trim() !== "") $('#tanFeedback').html('');
              if ($('#pan').val().trim() !== "") $('#panFeedback').html('');
              if ($('#nick_name').val().trim() !== "") $('#message').html('');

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

                document.getElementById('std_code').value = client.cm_std_code || '';
               document.getElementById('country_code').value = client.cm_country_code || '91';

              showAddDetails(clientId);
              showBankDetails(clientId);
              showGstDetails(clientId);
              enableClientTabs(clientId);

              buttonChange('view');




            } else {
              const fieldsToReset = [
                'clientId', 'name', 'nick_name', 'gstin', 'pan', 'tan', 'cin',
                'mobile', 'email', 'creditPeriods',
                'contactName', 'contactNo', 'contactEmail', 'designation'
              ];

              fieldsToReset.forEach(id => {
                const el = document.getElementById(id);
                if (el) el.value = '';
              });

              $('#clientTypeId').val('').prop('selectedIndex', 0);
              $('#seqmentId').val('').prop('selectedIndex', 0);
              companyNameDisplay.textContent = 'Company Name Will Display Here';
            }
          },
          error: function(xhr) {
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
      });
    }
  });


  document.addEventListener("DOMContentLoaded", function() {
    const addClientBtn = document.getElementById("addClient");
    const clientNickOption = document.getElementById("clientNickOption");
    const companyNameDisplay = document.getElementById("companyNameDisplay");

    if (addClientBtn) {
      addClientBtn.addEventListener("click", function(e) {
        e.preventDefault();

        fetch('/client/clear-selected')
          .then(res => res.json())
          .then(data => {
            if (data.status === 'success') {

              if (clientNickOption) {
                clientNickOption.value = "";


                if (clientNickOption._choices) {
                  clientNickOption._choices.setChoiceByValue('');
                }
              }


              if (companyNameDisplay) {
                companyNameDisplay.textContent = "Company Name Will Display Here";
              }


              window.location.href = "/clientTypeMaster";
            } else {
              console.error("Failed to clear session.");
            }
          })
          .catch(err => {
            console.error("Error clearing session:", err);
          });
      });
    }
  });



  /*document.addEventListener("DOMContentLoaded", function () {
    const selectedClientId = "<?= session()->get('selected_client_id') ?>";

    setInterval(() => {
      refreshClientDropdown(selectedClientId);
    }, 3000);
  });

*/



  function refreshClientDropdown(clientId) {
    console.log('Client ID', clientId);

    $.ajax({
      url: "<?= base_url('/clientsDropdown') ?>",
      type: "POST",
      data: {
        clientId: clientId
      },
      success: function(response) {
        if (response.status === 'success' && Array.isArray(response.clientData)) {

          const $select = $('#clientNickOption');

          $select.find('option').hide();

          $select.find('#defaultOption').hide();

          response.clientData.forEach(client => {
            let $existingOption = $select.find(`option[value="${client.cm_id}"]`);

            if ($existingOption.length) {
              $existingOption.show();
            } else {
              const isSelected = client.cm_id == clientId ? 'selected' : '';
              $select.append(`<option value="${client.cm_id}" ${isSelected}>${client.cm_name}</option>`);
            }
          });

          $select.selectpicker('refresh');
        } else {
          console.error('Unexpected response format or failure:', response);
        }
      },
      error: function(xhr) {
        let message = 'An unexpected error occurred.';
        if (xhr.responseJSON?.message) {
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


  $('#clientNickOption').on('change', function() {
    const selectedOption = $(this).find(':selected');
    const selectedName = selectedOption.data('name') || 'Company Name Will Display Here';
    $('#companyNameDisplay').text(selectedName);
  });
</script>