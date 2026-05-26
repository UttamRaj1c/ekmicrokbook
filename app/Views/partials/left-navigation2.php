


<!-- ========== Sidebar 18-06-2025 ========== -->


<style type="text/css">
  .check5 {
      display: none;
    }
     .check51 {
      display: none;
    }
     .check511 {
      display: none;
    }
    .check6 {
      display: none;
    }
     .check7 {
      display: none;
    }
</style>
  <div class="dashboard_sidebar" id="layout-wrapper">
    <!-- ========== App Menu ========== -->
    <div class="app-menu navbar-menu " style="overflow-y: scroll;">
      <!-- LOGO -->
      <div class="navbar-brand-box  sidepas_extra_padding">
        <!-- Dark Logo-->
        <!-- <a href="home.html" class="dashboard_sidebar">
          <span class="logo-lg">
            <img src="assets/images/logo-light.png" alt="" height="35">
          </span>
        </a> -->
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
          id="vertical-hover">
          <i class="ri-record-circle-line"></i>
        </button>
      </div>
      <!-- hidden section -->
      <div style="display:none;" id="scrollbar">
        <div class="container-fluid">
          <div id="two-column-menu">
          </div>
          <ul class="navbar-nav" id="navbar-nav">
          </ul>
        </div>
        <!-- Sidebar -->
      </div>
      <!-- hidden section -->

      <!-- side bar by raj1c -->
      <div  id="scrollbar">
        <div class="tab_heading flex-shrink-0 ms-2">
          <ul class="nav " role="tablist" id="sidebarDashboards">
            <li class="custom_nav_link tab_header">
              <a class=" active " data-bs-toggle="tab" href="#roc" role="tab">
                <i class=" ri-chat-check-line "></i>ROC
              </a>
            </li>
            <li class="custom_nav_link tab_header">
              <a class="" data-bs-toggle="tab" href="#billing" role="tab">
                <i class=" ri-chat-check-line "></i>Billing
              </a>
            </li>
            
            <li class="custom_nav_link tab_header">
              <a class="" data-bs-toggle="tab" href="#office" role="tab">
                <i class=" ri-chat-check-line "></i>Office
              </a>
            </li>
          </ul>
        </div>

        <div class="tab-content text-muted ">
          <div class="sidebar_font tab-pane fade show px-4 mt-4 active" id="roc" role="tabpanel">
           <ul>
            <li class="nav-item mt-3">
              <a href="<?= base_url('/clientTypeMaster'); ?>" class="sub_menu_text_class2"><i class=" bx bx-star icon_position_manually"></i>Quick Client Setup</a>
            </li>
             <li class="nav-item mt-3">
              <a id="check21" class="sub_menu_text_class2 parent_of_submenu" style="cursor: pointer;"><i class=" bx bx-star icon_position_manually"></i>Data Center</a>

              <ul class="check51" style="display: none;">
                
                  <li class="duble_sub_menu_text_class">
                  <a href="<?= base_url('/directorSearch'); ?>">
                  <i class=" bx bx-star icon_position_manually"></i>Director
                  </a>
                </li>
                
                
                  <li class="duble_sub_menu_text_class">
                    <a href="<?= base_url('/shoreholderSearch'); ?>">
                    <i class=" bx bx-star icon_position_manually"></i>Shareholder
                    </a>
                  </li>
                
                
                  <li class="duble_sub_menu_text_class">
                    <a href="<?= base_url('/auditorSearch'); ?>">
                    <i class=" bx bx-star icon_position_manually"></i>Auditor
                    </a>
                </li>
                
              </ul>

            </li>

             <li class="nav-item mt-3">
              <a id="check2" class="sub_menu_text_class2 parent_of_submenu" style="cursor: pointer;"><i class=" bx bx-star icon_position_manually"></i>Transactions</a>

              <ul class="check5" style="display: none;">
                
                  <li class="duble_sub_menu_text_class">
                  <a href="<?= base_url('/directorList'); ?>">
                  <i class=" bx bx-star icon_position_manually"></i>Director
                  </a>
                </li>
                
                
                  <li class="duble_sub_menu_text_class">
                    <a href="<?= base_url('/shareholderList'); ?>">
                    <i class=" bx bx-star icon_position_manually"></i>Shareholder
                    </a>
                  </li>
                
                
                  <li class="duble_sub_menu_text_class">
                    <a href="<?= base_url('/capitalList'); ?>">
                    <i class=" bx bx-star icon_position_manually"></i>Capital
                    </a>
                </li>
                
              </ul>

            </li>

            
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2"><i class=" bx bx-star icon_position_manually"></i>Compliance Tracker</a>
            </li>
            <li class="nav-item mt-3">
              <a href="<?= base_url('/leadsManagementList'); ?>" class="sub_menu_text_class2"><i class=" bx bx-star icon_position_manually"></i>Task Management</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2"><i class=" bx bx-star icon_position_manually"></i>Reports & Records</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2"><i class=" bx bx-star icon_position_manually"></i>Statutory Registers</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2"><i class=" bx bx-star icon_position_manually"></i>Documents</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2"><i class=" bx bx-star icon_position_manually"></i>Resolutions</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2"><i class=" bx bx-star icon_position_manually"></i>Minutes</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2"><i class=" bx bx-star icon_position_manually"></i>EkMicro Note Book</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2"><i class=" bx bx-star icon_position_manually"></i>Talk to Team</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2"><i class=" bx bx-star icon_position_manually"></i>White Board</a>
            </li>
             <li class="nav-item mt-3">
              <a id="check4" class="sub_menu_text_class2 parent_of_submenu" style="cursor: pointer;"><i class=" bx bx-star icon_position_manually"></i>My Settings</a>
              <ul class="check7" style="display: none;">
                
                  <li class="duble_sub_menu_text_class">
                    <a href="<?= base_url('/partyGroupAdd'); ?>">
                    Party Group Master
                  </a></li>
                
                 
                  <li class="duble_sub_menu_text_class">
                    <a href="<?= base_url('/partyGroupSubAdd'); ?>">
                    Party Group Sub Master
                  </a></li>
                
               
              </ul>
            </li>
            </ul>

          </div>

          <div class="sidebar_font tab-pane fade px-4 mt-4" id="billing" role="tabpanel">
             <ul>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2 "><i class=" bx bx-star icon_position_manually"></i> Bill</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2 "><i class=" bx bx-star icon_position_manually"></i>Receipts</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2 "><i class=" bx bx-star icon_position_manually"></i>Payments</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2 "><i class=" bx bx-star icon_position_manually"></i>Ledgers</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2 "><i class=" bx bx-star icon_position_manually"></i>Expenses</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2 "><i class=" bx bx-star icon_position_manually"></i>Purchases</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2 "><i class=" bx bx-star icon_position_manually"></i>Fixed Assets</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2 "><i class=" bx bx-star icon_position_manually"></i>Reports</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2 "><i class=" bx bx-star icon_position_manually"></i>Bulk Actions</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2 "><i class=" bx bx-star icon_position_manually"></i>EkMicro Note Book</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2 "><i class=" bx bx-star icon_position_manually"></i>White Board</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2 "><i class=" bx bx-star icon_position_manually"></i>My Settings</a>
            </li>
            
           </ul>
          </div>

          <div class="sidebar_font tab-pane fade px-4 mt-4" id="office" role="tabpanel">
             <ul>
            <li class="nav-item mt-3">
              <a href="<?= base_url('/clientTypeMaster'); ?>" class="sub_menu_text_class2 "><i class=" bx bx-star icon_position_manually"></i>Quick Client Setup</a>
            </li>
              <li class="nav-item mt-3">
              <a id="check211" class="sub_menu_text_class2 parent_of_submenu" style="cursor: pointer;"><i class=" bx bx-star icon_position_manually"></i>Data Center</a>

              <ul class="check511" style="display: none;">
                
                  <li class="duble_sub_menu_text_class">
                  <a href="<?= base_url('/directorSearch'); ?>">
                  <i class=" bx bx-star icon_position_manually"></i>Director
                  </a>
                </li>
                
                
                  <li class="duble_sub_menu_text_class">
                    <a href="<?= base_url('/shareholderSearch'); ?>">
                    <i class=" bx bx-star icon_position_manually"></i>Shareholder
                    </a>
                  </li>
                
                
                  <li class="duble_sub_menu_text_class">
                    <a href="<?= base_url('/auditorSearch'); ?>">
                    <i class=" bx bx-star icon_position_manually"></i>Auditor
                    </a>
                </li>
                
              </ul>

            </li>
             <li class="nav-item mt-3">
              <a id="check3" class="sub_menu_text_class2 parent_of_submenu" style="cursor: pointer;"><i class=" bx bx-star icon_position_manually"></i>Transactions</a>
              <ul class="check6" style="display: none;">
                <a href="<?= base_url('/directorList'); ?>">
                  <li class="duble_sub_menu_text_class"><i class=" bx bx-star icon_position_manually"></i>Director</li>
                </a>
                <a href="<?= base_url('/shareholderList'); ?>">
                  <li class="duble_sub_menu_text_class"><i class=" bx bx-star icon_position_manually"></i>Shareholder</li>
                </a>
                <a href="<?= base_url('/capitalList'); ?>">
                  <li class="duble_sub_menu_text_class"><i class=" bx bx-star icon_position_manually"></i>Capital</li>
                </a>
              </ul>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2 "><i class=" bx bx-star icon_position_manually"></i>Compliance Tracker</a>
            </li>
            <li class="nav-item mt-3">
              <a href="<?= base_url('/leadsManagementList'); ?>" class="sub_menu_text_class2 "><i class=" bx bx-star icon_position_manually"></i>Task Management</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2 "><i class=" bx bx-star icon_position_manually"></i>Reports & Records</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2 "><i class=" bx bx-star icon_position_manually"></i>Documents</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2 "><i class=" bx bx-star icon_position_manually"></i>Master Information</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2 "><i class=" bx bx-star icon_position_manually"></i>Office Registers</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2 "><i class=" bx bx-star icon_position_manually"></i>Lead Manager</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2 "><i class=" bx bx-star icon_position_manually"></i>EkMicro Note Book</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2 "><i class=" bx bx-star icon_position_manually"></i>Talk to Team</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2 "><i class=" bx bx-star icon_position_manually"></i>White Board</a>
            </li>
            <li class="nav-item mt-3">
              <a href="" class="sub_menu_text_class2 "><i class=" bx bx-star icon_position_manually"></i>My Settings</a>
            </li>
            </ul>

          </div>

          <div class="tab_heading flex-shrink-0 ms-2">
          <ul class="nav " role="tablist" id="sidebarDashboards">
            <li class="custom_nav_link tab_header">
              <a class=" active " data-bs-toggle="tab" href="#work" role="tab">
                <i class=" ri-chat-check-line "></i>Workshop
              </a>
            </li>
            
          </ul>
        </div>

          <div class="tab-content text-muted">
            <div class="sidebar_font tab-pane fade show px-4  active" id="work" role="tabpanel">
              <ul>
                <li class="nav-item">
                <a href="<?= base_url('/complianceCreation'); ?>" class="sub_menu_text_class2"><i class=" bx bx-star icon_position_manually"></i>Compliance Creation</a>
              </li>
               <li class="nav-item mt-3">
                <a href="<?= base_url('/complianceCalendar'); ?>" class="sub_menu_text_class2"><i class=" bx bx-star icon_position_manually"></i>Calendar View</a>
              </li>
               <li class="nav-item mt-3">
                <a href="<?= base_url('/complianceSetup'); ?>" class="sub_menu_text_class2"><i class=" bx bx-star icon_position_manually"></i>Compliance Master</a>
              </li>
              <li class="nav-item mt-3">
                <a href="<?= base_url('/minutesSettings'); ?>" class="sub_menu_text_class2"><i class=" bx bx-star icon_position_manually"></i>Minutes Settings</a>
              </li>
               <li class="nav-item mt-3">
                <a href="<?= base_url('/meetingList'); ?>" class="sub_menu_text_class2"><i class=" bx bx-star icon_position_manually"></i>Create Minutes</a>
              </li>
              </ul>
              
            </div>
          </div>
        </div>
      </div>
      <!-- Sidebar -->
    </div>
    <div class="sidebar-background"></div>
  </div>
  <script>
      $(document).ready(function () {
        $('#check3').on('click', function () {
          $('.check6').slideToggle();
        });
      });
       $(document).ready(function () {
        $('#check2').on('click', function () {
          $('.check5').slideToggle();
        });
      });
       $(document).ready(function () {
        $('#check4').on('click', function () {
          $('.check7').slideToggle();
        });
      });
        $(document).ready(function () {
        $('#check21').on('click', function () {
          $('.check51').slideToggle();
        });
      });
         $(document).ready(function () {
        $('#check211').on('click', function () {
          $('.check511').slideToggle();
        });
      });
    </script>
