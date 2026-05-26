  <!-- Begin page -->
  <div class="dashboard_sidebar" id="layout-wrapper">

    <!-- ========== App Menu ========== -->
    <div class="app-menu navbar-menu ">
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

      <!-- side bar by sj1910 -->

      <div id="scrollbar">
        <div class="container-fluid">
          <div id="two-column-menu">
          </div>
          <ul class="navbar-nav" id="navbar-nav">

            <li class="menu-title"><span data-key="t-menu">Menu</span></li>

            <li class="nav-item">
              <a class="nav-link menu-link" href="#sidebarLayouts" role="button" aria-expanded="false"
                aria-controls="sidebarLayouts">
                <i class="ri-settings-line"></i> <span data-key="t-layouts">My Office & Clients</span>
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link menu-link" href="#sidebarAuth" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarAuth">
                  <i class="ri-account-circle-line"></i> <span data-key="t-authentication">Company Law</span>
              </a>
              <div class="collapse menu-dropdown" id="sidebarAuth">
                  <ul class="nav nav-sm flex-column">

                    <li class="nav-item">
                      <a class="nav-link menu-link" href="#sidebarDashboards" data-bs-toggle="collapse"
                          role="button" aria-expanded="false" aria-controls="sidebarDashboards">
                          <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Setup My
                              Clients</span>
                      </a>
                      <div class="collapse menu-dropdown" id="sidebarDashboards">
                          <ul class="nav nav-sm flex-column">
        
        
                              <li class="nav-item">
                                  <a href="<?= base_url('/clientMaster'); ?>" class="nav-link" data-key="t-chat"> My Client
                                  </a>
                              </li>
        
                          </ul>
                      </div>
                  </li>

                    <li class="nav-item">
                      <a class="nav-link menu-link" href="#masterDashboards" data-bs-toggle="collapse"
                          role="button" aria-expanded="false" aria-controls="masterDashboards">
                          <i class="ri-terminal-window-fill"></i> <span data-key="t-dashboards">Master</span>
                      </a>
                      <div class="collapse menu-dropdown" id="masterDashboards">
                          <ul class="nav nav-sm flex-column">
          
                              <li class="nav-item">
                                  <a href="<?= base_url('/directorList'); ?>" class="nav-link" data-key="t-chat"> Directors
                                  </a>
                              </li>

                              <li class="nav-item">
                                  <a href="<?= base_url('/directorTransactions'); ?>" class="nav-link" data-key="t-chat"> Directors Trx
                                  </a>
                              </li>

                              <li class="nav-item">
                                  <a href="<?= base_url('/committeeTransactions'); ?>" class="nav-link" data-key="t-chat"> Committee Trx
                                  </a>
                              </li>

                              <li class="nav-item">
                                  <a href="<?= base_url('/clientDocuments'); ?>" class="nav-link" data-key="t-chat"> Client Documents
                                  </a>
                              </li>

                              <li class="nav-item">
                                  <a href="<?= base_url('/clientCharges'); ?>" class="nav-link" data-key="t-chat"> Client Charges
                                  </a>
                              </li>
          
                              <li class="nav-item">
                                  <a href="" class="nav-link" data-key="t-chat">
                                      Shareholders </a>
                              </li>
          
                              <li class="nav-item">
                                  <a href="" class="nav-link" data-key="t-chat"> Auditor </a>
                              </li>
          
          
                          </ul>
                      </div>
                  </li>

                  </ul>
              </div>
          </li>

            


            <li class="nav-item">
              <a class="nav-link menu-link" href="#sidebarLayouts" role="button" aria-expanded="false"
                aria-controls="sidebarLayouts">
                <i class="ri-settings-line"></i> <span data-key="t-layouts">Billing
                </span>
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link menu-link" href="#sidebarLayouts" role="button" aria-expanded="false"
                aria-controls="sidebarLayouts">
                <i class="ri-settings-line"></i> <span data-key="t-layouts">GST
                </span>
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link menu-link" href="#sidebarLayouts" role="button" aria-expanded="false"
                aria-controls="sidebarLayouts">
                <i class="ri-settings-line"></i> <span data-key="t-layouts">Accounting
                </span>
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link menu-link" href="#sidebarLayouts" role="button" aria-expanded="false"
                aria-controls="sidebarLayouts">
                <i class="ri-settings-line"></i> <span data-key="t-layouts">My Documents
                </span>
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link menu-link" href="#sidebarLayouts" role="button" aria-expanded="false"
                aria-controls="sidebarLayouts">
                <i class="ri-settings-line"></i> <span data-key="t-layouts">Task Management
                </span>
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link menu-link" href="#sidebarLayouts" role="button" aria-expanded="false"
                aria-controls="sidebarLayouts">
                <i class="ri-settings-line"></i> <span data-key="t-layouts">EkMicro Note Book
                </span>
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link menu-link" href="#sidebarLayouts" role="button" aria-expanded="false"
                aria-controls="sidebarLayouts">
                <i class="ri-settings-line"></i> <span data-key="t-layouts">Compliance Tracker
                </span>
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link menu-link" href="#sidebarLayouts" role="button" aria-expanded="false"
                aria-controls="sidebarLayouts">
                <i class="ri-settings-line"></i> <span data-key="t-layouts">My Beautiful Reports
                </span>
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link menu-link" href="#AdminWorkshop" data-bs-toggle="collapse" role="button"
                  aria-expanded="false" aria-controls="AdminWorkshop">
                  <i class="ri-admin-line"></i> <span data-key="t-dashboards">Admin Workshop</span>
              </a>
              <div class="collapse menu-dropdown" id="AdminWorkshop">
                  <ul class="nav nav-sm flex-column">
                      <li class="nav-item">
                          <a href="<?= base_url('/meetingTempList'); ?>" class="nav-link" data-key="t-chat">
                              MeetingTemplates 
                          </a>
                      </li>
                  </ul>
              </div>
          </li>

          </ul>
        </div>
        <!-- Sidebar -->
      </div>


      <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
  </div>
  <!-- Left Sidebar End -->
  <!-- Vertical Overlay-->