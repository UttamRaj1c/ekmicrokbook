<?= $this->extend('partials/main') ?>

<?= $this->section('content') ?>

 
  <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main_background_color">

      <div class="page-content">
        <form action="">
          <div class="container-fluid">

            <!-- start page title -->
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
                                                       
                                                            <?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
            <button type="button" class="btn btn-soft-success Add-Client-backgroundcolor" 
            <?php if ($currentUrl === 'clientMasterList' || $currentUrl === 'clientMaster') echo 'style="background-color: orange;"'; ?>>
            <i class="ri-add-circle-line align-middle me-1"></i> 
            <a href="<?= base_url('/clientMasterList'); ?>" style="text-decoration: none; color: inherit;"> Particulars of Client</a>
        </button>
                                                    </div>

                                                    <div class="col-auto ">
                                                       <?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
            <button type="button" class="btn btn-soft-success Add-Client-backgroundcolor" 
            <?php if ($currentUrl === 'directorList' || $currentUrl === 'directorAdd') echo 'style="background-color: orange;"'; ?>>
            <i class="ri-add-circle-line align-middle me-1"></i> 
            <a href="<?= base_url('/directorList'); ?>" style="text-decoration: none; color: inherit;"> Directors</a>
        </button>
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
            <!-- end page title -->

            <div class="row mb-3 pb-1">
              <div class="col-12">
                <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                  <div class="flex-grow-1">
                    <!-- <h4 class="fs-16 mb-1">Good Morning, Anna!</h4> -->
                    <!-- <p class="text-muted mb-0">Here's what's happening with your store today.</p> -->
                  </div>
                  <div class="mt-3 mt-lg-0">
                    <form action="javascript:void(0);">
                      <div class="row g-3 mb-0 align-items-center">
                        <div class="col-sm-auto">
                          <div class="input-group">
                            <input type="text" class="form-control border-0 dash-filter-picker shadow"
                              placeholder="Select Client">
                            <div class="input-group-text bg-primary border-primary text-white">
                              <!-- <i class="ri-calendar-2-line" aria-placeholder=""></i> -->
                              <button class="clint-list-go-button">Go</button>
                            </div>
                          </div>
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
              <div class="card">
                <div class="card-body">
                  <table class="table align-middle table-nowrap " id="customerTable">
                    <h4><i class="ri-user-fill"></i> &nbsp; Details</h4>
                    <thead>
                    </thead>

                    <tbody class="list form-check-all">

                      <tr>
                        <th scope="col" style="width: 50px;">
                        </th>
                        <th class="" data-sort="customer_name">Company Name</th>
                        <td class=""><?= esc($data['cm_name']) ?></td>
                        <th class="" data-sort="phone">GSTIN</th>
                        <td class=""><?= esc($data['cm_gstin']) ?></td>
                      </tr>


                      <tr>
                        <th scope="row">
                        </th>
                        <td class="id" style="display:none;"><a href="javascript:void(0);"
                            class="fw-medium link-primary">#VZ2101</a></td>
                        <th class="" data-sort="date">PAN</th>
                        <td class=""><?= esc($data['cm_pan']) ?></td>
                        <th class="" data-sort="status">TAN</th>
                        <td class=""><?= esc($data['cm_tan']) ?></td>
                      </tr>

                    </tbody>
                  </table>
                </div>
              </div>
            </div>

            <div class="col-xxl-12">
              <!-- <h5 class="mb-3">Card Header Tabs</h5> -->
              <div class="card">
                <div class="card-header align-items-center d-flex">
                  <div class="flex-grow-1 oveflow-hidden">
                    <p class="text-muted text-truncates mb-0">Create New Client</p>
                  </div>
                  <div class="flex-shrink-0 ms-2">
                    <ul class="nav justify-content-end nav-tabs-custom rounded card-header-tabs border-bottom-0"
                      role="tablist">
                      <li class="nav-item">
                        <a class="nav-link active " data-bs-toggle="tab" href="#Director" role="tab">
                          <i class=" ri-chat-check-line stepsvalidation2"></i>Director
                        </a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link " data-bs-toggle="tab" href="#Shareholder" role="tab">
                          <i class=" ri-chat-delete-line stepsvalidation"></i> Shareholders
                        </a>
                      </li>
                      <li class="nav-item ">
                        <a class="nav-link " data-bs-toggle="tab" href="#Auditor" role="tab">
                          <i class=" ri-chat-check-line stepsvalidation2"></i> Auditor
                        </a>
                      </li>
                      <li class="nav-item ">
                        <a class="nav-link " data-bs-toggle="tab" href="#Capital" role="tab">
                          <i class=" ri-chat-check-line stepsvalidation"></i> Capital
                        </a>
                      </li>
                    </ul>
                  </div>
                </div>
                <div class="card-body">
                  <!-- Tab panes -->
                  <div class="tab-content text-muted">
                    <div class="tab-pane active" id="Director" role="tabpanel">
                      <div class="table-responsive table-card">
                        <tr>
                          <!-- <button type="button" class="btn btn-primary float-end mx-5 my-3" data-bs-toggle="modal" data-bs-target="#composemodal1"><i data-feather="plus-circle" class="icon-xs me-1 icon-dual-light"></i>Add</button> -->
                          <td>
                            <div class="dropdown float-end">
                              <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <!-- <i class="ri-1x  ri-menu-3-fill float-end px-5"></i> -->
                                <button type="button" class="btn btn-primary float-end mb-3 mt-3"><i
                                    data-feather="plus-circle" class="icon-xs me-1 icon-dual-light"></i>Action</button>
                              </a>
                              <ul class="dropdown-menu mt-3" aria-labelledby="dropdownMenuLink1">
                                <li><a class="dropdown-item" href="">Appoint Director</a></li>
                                <li><a class="dropdown-item" href="">Appoint KMP</a></li>
                                <li><a data-bs-toggle="modal" data-bs-target="#composemodal1" class="dropdown-item"
                                    href="#">Create New Director</a></li>
                                <li><a class="dropdown-item" href="">Appoint Managing
                                    Director</a></li>
                                <li><a class="dropdown-item" href="">Appoint Whole Time
                                    Director</a></li>
                                <li><a class="dropdown-item" href="">Appoint
                                    Independent Director</a></li>
                              </ul>
                            </div>
                          </td>
                        </tr>
                        <table class="table align-middle account-table table-nowrap" id="customerTable">
                          <thead class="table-light">
                            <tr>
                              <th scope="col" style="width: 50px;">
                                <div class="form-check">
                                  <input class="form-check-input" type="checkbox" id="checkAll" value="option">
                                </div>
                              </th>
                              <th>Name of Director</th>
                              <th >Father</th>
                              <th >DIN</th>
                              <th >Designation</th>
                              <th >Dt od Appt</th>
                              <th >Category</th>
                              <th >Office</th>
                              <th >Whether Chairman</th>
                              <th >Date upto</th>
                              <th >Copy of Doc</th>
                              <th >Action</th>
                            </tr>
                          </thead>
                          <tbody class="list form-check-all">
                            <tr>
                              <th scope="row">
                                <div class="form-check">
                                  <input class="form-check-input" type="checkbox" name="chk_child" value="option1">
                                </div>
                              </th>
                              <td class="id" style="display:none;"><a href="javascript:void(0);"
                                  class="fw-medium link-primary">#VZ2101</a></td>
                              <td class="Name">Mary Cousar</td>
                              <td class="Nick-name">MC</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td>
                                <div class="dropdown">
                                  <a href="#" role="button" id="" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <!-- <i class="ri-more-2-fill"></i> -->
                                    <img width="30px" src="<?= base_url('assets/images/menu.png') ?>" alt="">

                                  </a>

                                  <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                    <li><a class="dropdown-item" href="#">Obtain DIN</a></li>
                                    <li><a class="dropdown-item" href="#">Cease Director/KMP</a></li>
                                    <li><a class="dropdown-item" href="#">Update KYC</a></li>
                                    <li><a class="dropdown-item" href="#">Make Active/Inactive for Company</a></li>
                                  </ul>
                                </div>
                              </td>
                            </tr>

                          </tbody>
                        </table>

                      </div>
                    </div>
                    <div class="tab-pane" id="Shareholder" role="tabpanel">
                      <div class="table-responsive table-card  mb-1">
                        <tr>
                          <!-- <button type="button" class="btn btn-primary float-end mx-5 my-3" data-bs-toggle="modal" data-bs-target="#composemodal1"><i data-feather="plus-circle" class="icon-xs me-1 icon-dual-light"></i>Add</button> -->
                          <td>
                            <div class="dropdown float-end">
                              <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <!-- <i class="ri-1x  ri-menu-3-fill float-end px-5"></i> -->
                                <button type="button" class="btn btn-primary float-end mb-3 mt-3"><i
                                    data-feather="plus-circle" class="icon-xs me-1 icon-dual-light"></i>Action</button>
                              </a>
                              <ul class="dropdown-menu mt-3" aria-labelledby="dropdownMenuLink1">
                                <li><a class="dropdown-item" href="">Shareholder</a></li>
                              </ul>
                            </div>
                          </td>
                        </tr>
                        <table class="table align-middle table-nowrap" id="customerTable">
                          <thead class="table-light">
                            <tr>
                              <th scope="col" style="width: 50px;">
                                <div class="form-check">
                                  <input class="form-check-input" type="checkbox" id="checkAll" value="option">
                                </div>
                              </th>
                              <th class="sort" data-sort="customer_name">Date</th>
                              <th class="sort" data-sort="email">F.No.</th>
                              <th class="sort" data-sort="phone">Name of Shareholder</th>
                              <th class="sort" data-sort="date">Father/Spouse</th>
                              <th class="sort" data-sort="date">Type of Share</th>
                              <th class="sort" data-sort="date">No. of Shares</th>
                              <th class="sort" data-sort="date">Amount</th>
                              <th class="sort" data-sort="action">Action</th>
                            </tr>
                          </thead>
                          <tbody class="list form-check-all">
                            <tr>
                              <th scope="row">
                                <div class="form-check">
                                  <input class="form-check-input" type="checkbox" name="chk_child" value="option1">
                                </div>
                              </th>
                              <td class="id" style="display:none;"><a href="javascript:void(0);"
                                  class="fw-medium link-primary">#VZ2101</a></td>
                              <td class="Name">Mary Cousar</td>
                              <td class="Nick-name">MC</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td>
                                <div class="dropdown">
                                  <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <!-- <i class="ri-more-2-fill"></i> -->
                                    <img width="30px" src="assets/images/menu.png" alt="">

                                  </a>

                                  <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                    <li><a class="dropdown-item" href="#">Delete</a></li>
                                  </ul>
                                </div>
                              </td>
                            </tr>

                            <tr>
                              <th scope="row">
                                <div class="form-check">
                                  <input class="form-check-input" type="checkbox" name="chk_child" value="option1">
                                </div>
                              </th>
                              <td class="id" style="display:none;"><a href="javascript:void(0);"
                                  class="fw-medium link-primary">#VZ2101</a></td>
                              <td class="Name">SANJAY</td>
                              <td class="Nick-name">SJ</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td>
                                <div class="dropdown">
                                  <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <!-- <i class="ri-more-2-fill"></i> -->
                                    <img width="30px" src="assets/images/menu.png" alt="">

                                  </a>

                                  <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                    <li><a class="dropdown-item" href="#">Delete</a></li>
                                  </ul>
                                </div>
                              </td>
                            </tr>

                            <tr>
                              <th scope="row">
                                <div class="form-check">
                                  <input class="form-check-input" type="checkbox" name="chk_child" value="option1">
                                </div>
                              </th>
                              <td class="id" style="display:none;"><a href="javascript:void(0);"
                                  class="fw-medium link-primary">#VZ2101</a></td>
                              <td class="Name">Amint Kumar </td>
                              <td class="Nick-name">AK</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td>
                                <div class="dropdown">
                                  <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <!-- <i class="ri-more-2-fill"></i> -->
                                    <img width="30px" src="assets/images/menu.png" alt="">

                                  </a>

                                  <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                    <li><a class="dropdown-item" href="#">Delete</a></li>
                                  </ul>
                                </div>
                              </td>
                            </tr>

                            <tr>
                              <th scope="row">
                                <div class="form-check">
                                  <input class="form-check-input" type="checkbox" name="chk_child" value="option1">
                                </div>
                              </th>
                              <td class="id" style="display:none;"><a href="javascript:void(0);"
                                  class="fw-medium link-primary">#VZ2101</a></td>
                              <td class="Name">Uttam Singh</td>
                              <td class="Nick-name">US</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td>
                                <div class="dropdown">
                                  <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <!-- <i class="ri-more-2-fill"></i> -->
                                    <img width="30px" src="assets/images/menu.png" alt="">

                                  </a>

                                  <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                    <li><a class="dropdown-item" href="#">Delete</a></li>
                                  </ul>
                                </div>
                              </td>
                            </tr>

                            <tr>
                              <th scope="row">
                                <div class="form-check">
                                  <input class="form-check-input" type="checkbox" name="chk_child" value="option1">
                                </div>
                              </th>
                              <td class="id" style="display:none;"><a href="javascript:void(0);"
                                  class="fw-medium link-primary">#VZ2101</a></td>
                              <td class="Name">Jack Masho</td>
                              <td class="Nick-name">JM</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td>
                                <div class="dropdown">
                                  <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <!-- <i class="ri-more-2-fill"></i> -->
                                    <img width="30px" src="assets/images/menu.png" alt="">

                                  </a>

                                  <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                    <li><a class="dropdown-item" href="#">Delete</a></li>
                                  </ul>
                                </div>
                              </td>
                            </tr>
                          </tbody>
                        </table>

                      </div>
                    </div>
                    <div class="tab-pane" id="Auditor" role="tabpanel">
                      <div class="table-responsive table-card  mb-1">
                        <tr>
                          <!-- <button type="button" class="btn btn-primary float-end mx-5 my-3" data-bs-toggle="modal" data-bs-target="#composemodal1"><i data-feather="plus-circle" class="icon-xs me-1 icon-dual-light"></i>Add</button> -->
                          <td>
                            <div class="dropdown float-end">
                              <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <!-- <i class="ri-1x  ri-menu-3-fill float-end px-5"></i> -->
                                <button type="button" class="btn btn-primary float-end mb-3 mt-3"><i
                                    data-feather="plus-circle" class="icon-xs me-1 icon-dual-light"></i>Action</button>
                              </a>
                              <ul class="dropdown-menu mt-3" aria-labelledby="dropdownMenuLink1">
                                <li><a class="dropdown-item" href="">Appoint Auditors</a></li>
                                <li><a class="dropdown-item" href="">Auditors Cassation</a></li>
                              </ul>
                            </div>
                          </td>
                        </tr>
                        <table class="table align-middle table-nowrap" id="customerTable">
                          <thead class="table-light">
                            <tr>
                              <th scope="col" style="width: 50px;">
                                <div class="form-check">
                                  <input class="form-check-input" type="checkbox" id="checkAll" value="option">
                                </div>
                              </th>
                              <th class="sort" data-sort="customer_name">Auditor Company</th>
                              <th class="sort" data-sort="email">Auditor Name</th>
                              <th class="sort" data-sort="phone">FRN</th>
                              <th class="sort" data-sort="date">Mobine No.</th>
                              <th class="sort" data-sort="action">Action</th>
                            </tr>
                          </thead>
                          <tbody class="list form-check-all">
                            <tr>
                              <th scope="row">
                                <div class="form-check">
                                  <input class="form-check-input" type="checkbox" name="chk_child" value="option1">
                                </div>
                              </th>
                              <td class="id" style="display:none;"><a href="javascript:void(0);"
                                  class="fw-medium link-primary">#VZ2101</a></td>
                              <td class="Name">Mary Cousar</td>
                              <td class="Nick-name">MC</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td>
                                <div class="dropdown">
                                  <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <!-- <i class="ri-more-2-fill"></i> -->
                                    <img width="30px" src="assets/images/menu.png" alt="">

                                  </a>

                                  <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                    <li><a class="dropdown-item" href="#">Delete</a></li>
                                  </ul>
                                </div>
                              </td>
                            </tr>

                            <tr>
                              <th scope="row">
                                <div class="form-check">
                                  <input class="form-check-input" type="checkbox" name="chk_child" value="option1">
                                </div>
                              </th>
                              <td class="id" style="display:none;"><a href="javascript:void(0);"
                                  class="fw-medium link-primary">#VZ2101</a></td>
                              <td class="Name">SANJAY</td>
                              <td class="Nick-name">SJ</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td>
                                <div class="dropdown">
                                  <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <!-- <i class="ri-more-2-fill"></i> -->
                                    <img width="30px" src="assets/images/menu.png" alt="">

                                  </a>

                                  <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                    <li><a class="dropdown-item" href="#">Delete</a></li>
                                  </ul>
                                </div>
                              </td>
                            </tr>

                            <tr>
                              <th scope="row">
                                <div class="form-check">
                                  <input class="form-check-input" type="checkbox" name="chk_child" value="option1">
                                </div>
                              </th>
                              <td class="id" style="display:none;"><a href="javascript:void(0);"
                                  class="fw-medium link-primary">#VZ2101</a></td>
                              <td class="Name">Amint Kumar </td>
                              <td class="Nick-name">AK</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td>
                                <div class="dropdown">
                                  <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <!-- <i class="ri-more-2-fill"></i> -->
                                    <img width="30px" src="assets/images/menu.png" alt="">

                                  </a>

                                  <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                    <li><a class="dropdown-item" href="#">Delete</a></li>
                                  </ul>
                                </div>
                              </td>
                            </tr>

                            <tr>
                              <th scope="row">
                                <div class="form-check">
                                  <input class="form-check-input" type="checkbox" name="chk_child" value="option1">
                                </div>
                              </th>
                              <td class="id" style="display:none;"><a href="javascript:void(0);"
                                  class="fw-medium link-primary">#VZ2101</a></td>
                              <td class="Name">Uttam Singh</td>
                              <td class="Nick-name">US</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td>
                                <div class="dropdown">
                                  <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <!-- <i class="ri-more-2-fill"></i> -->
                                    <img width="30px" src="assets/images/menu.png" alt="">

                                  </a>

                                  <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                    <li><a class="dropdown-item" href="#">Delete</a></li>
                                  </ul>
                                </div>
                              </td>
                            </tr>

                            <tr>
                              <th scope="row">
                                <div class="form-check">
                                  <input class="form-check-input" type="checkbox" name="chk_child" value="option1">
                                </div>
                              </th>
                              <td class="id" style="display:none;"><a href="javascript:void(0);"
                                  class="fw-medium link-primary">#VZ2101</a></td>
                              <td class="Name">Jack Masho</td>
                              <td class="Nick-name">JM</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td>
                                <div class="dropdown">
                                  <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <!-- <i class="ri-more-2-fill"></i> -->
                                    <img width="30px" src="assets/images/menu.png" alt="">

                                  </a>

                                  <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                    <li><a class="dropdown-item" href="#">Delete</a></li>
                                  </ul>
                                </div>
                              </td>
                            </tr>
                          </tbody>
                        </table>

                      </div>
                    </div>
                    <div class="tab-pane" id="Capital" role="tabpanel">
                      <div class="table-responsive table-card  mb-1">
                        <tr>
                          <td>
                            <div class="dropdown float-end">
                              <a href="#" role="button" id="" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <!-- <i class="ri-1x  ri-menu-3-fill float-end px-5"></i> -->
                                <button type="button" class="btn btn-primary float-end mb-3 mt-3"><i
                                    data-feather="plus-circle" class="icon-xs me-1 icon-dual-light"></i>Action</button>
                              </a>
                              <ul class="dropdown-menu mt-3" aria-labelledby="dropdownMenuLink1">
                                <li><a class="dropdown-item" href="">Authorized Share Capital</a></li>
                                <li><a class="dropdown-item" href="">Issue of Share Capital</a></li>
                              </ul>
                            </div>
                          </td>
                        </tr>
                        <table class="table align-middle table-nowrap" id="customerTable">
                          <thead class="table-light">
                            <tr>
                              <th scope="col" style="width: 50px;">
                                <div class="form-check">
                                  <input class="form-check-input" type="checkbox" id="checkAll" value="option">
                                </div>
                              </th>
                              <th class="sort" data-sort="customer_name">Date</th>
                              <th class="sort" data-sort="email">Event</th>
                              <th class="sort" data-sort="phone">Capital Increased</th>
                              <th class="sort" data-sort="date">Capital Decreased</th>
                              <th class="sort" data-sort="date">Type of Issue</th>
                              <th class="sort" data-sort="date">Narration of Issue</th>
                              <th class="sort" data-sort="date">Issue Price</th>
                              <th class="sort" data-sort="date">Capital Issued</th>
                              <th class="sort" data-sort="action">Action</th>
                            </tr>
                          </thead>
                          <tbody class="list form-check-all">
                            <tr>
                              <th scope="row">
                                <div class="form-check">
                                  <input class="form-check-input" type="checkbox" name="chk_child" value="option1">
                                </div>
                              </th>
                              <td class="id" style="display:none;"><a href="javascript:void(0);"
                                  class="fw-medium link-primary">#VZ2101</a></td>
                              <td class="Name">Mary Cousar</td>
                              <td class="Nick-name">MC</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td>
                                <div class="dropdown">
                                  <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <!-- <i class="ri-more-2-fill"></i> -->
                                    <img width="30px" src="assets/images/menu.png" alt="">

                                  </a>

                                  <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                    <li><a class="dropdown-item" href="#">Delete</a></li>
                                  </ul>
                                </div>
                              </td>
                            </tr>

                            <tr>
                              <th scope="row">
                                <div class="form-check">
                                  <input class="form-check-input" type="checkbox" name="chk_child" value="option1">
                                </div>
                              </th>
                              <td class="id" style="display:none;"><a href="javascript:void(0);"
                                  class="fw-medium link-primary">#VZ2101</a></td>
                              <td class="Name">SANJAY</td>
                              <td class="Nick-name">SJ</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td>
                                <div class="dropdown">
                                  <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <!-- <i class="ri-more-2-fill"></i> -->
                                    <img width="30px" src="assets/images/menu.png" alt="">

                                  </a>

                                  <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                    <li><a class="dropdown-item" href="#">Delete</a></li>
                                  </ul>
                                </div>
                              </td>
                            </tr>

                            <tr>
                              <th scope="row">
                                <div class="form-check">
                                  <input class="form-check-input" type="checkbox" name="chk_child" value="option1">
                                </div>
                              </th>
                              <td class="id" style="display:none;"><a href="javascript:void(0);"
                                  class="fw-medium link-primary">#VZ2101</a></td>
                              <td class="Name">Amint Kumar </td>
                              <td class="Nick-name">AK</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td>
                                <div class="dropdown">
                                  <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <!-- <i class="ri-more-2-fill"></i> -->
                                    <img width="30px" src="assets/images/menu.png" alt="">

                                  </a>

                                  <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                    <li><a class="dropdown-item" href="#">Delete</a></li>
                                  </ul>
                                </div>
                              </td>
                            </tr>

                            <tr>
                              <th scope="row">
                                <div class="form-check">
                                  <input class="form-check-input" type="checkbox" name="chk_child" value="option1">
                                </div>
                              </th>
                              <td class="id" style="display:none;"><a href="javascript:void(0);"
                                  class="fw-medium link-primary">#VZ2101</a></td>
                              <td class="Name">Uttam Singh</td>
                              <td class="Nick-name">US</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td>
                                <div class="dropdown">
                                  <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <!-- <i class="ri-more-2-fill"></i> -->
                                    <img width="30px" src="assets/images/menu.png" alt="">

                                  </a>

                                  <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                    <li><a class="dropdown-item" href="#">Delete</a></li>
                                  </ul>
                                </div>
                              </td>
                            </tr>

                            <tr>
                              <th scope="row">
                                <div class="form-check">
                                  <input class="form-check-input" type="checkbox" name="chk_child" value="option1">
                                </div>
                              </th>
                              <td class="id" style="display:none;"><a href="javascript:void(0);"
                                  class="fw-medium link-primary">#VZ2101</a></td>
                              <td class="Name">Jack Masho</td>
                              <td class="Nick-name">JM</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="GSTIN">1234567890</td>
                              <td class="tan">1234567890</td>
                              <td>
                                <div class="dropdown">
                                  <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <!-- <i class="ri-more-2-fill"></i> -->
                                    <img width="30px" src="assets/images/menu.png" alt="">

                                  </a>

                                  <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                    <li><a class="dropdown-item" href="#">Delete</a></li>
                                  </ul>
                                </div>
                              </td>
                            </tr>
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
                  <button class="btn btn-primary">Save</button>
                  <button class="btn btn-primary">Cancel</button>
                </div>

              </div>
            </div>
          </div>
      </div>
      <!-- End Page-content -->





    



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


<?= $this->endSection() ?>
