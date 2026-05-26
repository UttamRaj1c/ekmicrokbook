<?= $this->extend('partials/main') ?>

<?= $this->section('content') ?>



 <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main_background_color">


        <div class="page-content">
            <div class="container-fluid">

                <div class="row">
                    <div class="col">
                        <div class="h-100">
                            <div class="row mb-3">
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
                   <?php if (session()->getFlashdata('error')) : ?>
                                           <div class="text-center text-danger alert-danger">
                                           <?= session()->getFlashdata('error'); ?>
                                          </div>
                                          <?php endif; ?>

                                         <?php if (session()->getFlashdata('success')) : ?>
                                            <div class="text-center text-success alert-success">
                                            <?= session()->getFlashdata('success'); ?>
                                              </div>
                                           <?php endif; ?>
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
              <!--end row-->

            


                            <!-- Edit Section by sj -->

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <!-- <h4 class="card-title mb-0">List of Client</h4> -->
                                            <label for=""> List of Client</label>

                                            <div class="row g-3 mb-0 align-items-center float-end">
                                                <div class="col-sm-auto">
                                                    <div class="input-group">
                                                        <input type="text"
                                                            class="form-control input_color border-0 dash-filter-picker shadow"
                                                            placeholder="Client list">
                                                        <div
                                                            class="input-group-text bg-primary border-primary text-white">
                                                            <!-- <i class="ri-calendar-2-line" aria-placeholder=""></i> -->
                                                            <button class="clint-list-go-button">Go</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-auto">
                                                    <button type="button"
                                                        class="btn btn-soft-success Add-Client-backgroundcolor"><i
                                                            class="ri-add-circle-line align-middle me-1"></i> <a
                                                            href="<?= base_url('/clientMaster'); ?>">Add
                                                            Client</a></button>
                                                </div>
                                                <!--end col-->
                                                <div class="col-auto">
                                                    <!-- <button type="button" class="btn btn-soft-info btn-icon waves-effect waves-light layout-rightside-btn"><i class="ri-pulse-line"></i></button> -->
                                                </div>
                                                <!--end col-->
                                            </div>

                                        </div><!-- end card header -->



                                        <div class="card-body">
                                            <div class="listjs-table" id="customerList">
                                                <div class="row g-4 mb-3">
                                                    <div class="col-sm">
                                                        <div class="d-flex justify-content-sm-end">
                                                            <div class="search-box ms-2">
                                                                <input type="text" class="form-control search"
                                                                    placeholder="Search...">
                                                                <i class="ri-search-line search-icon"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="table-responsive table-card mt-3 mb-1">
                                                  <table class="table align-middle account-table table-nowrap" id="customerTable">
                                                        <thead class="table-light">
                                                             <tr>
                                                                <th scope="col" style="width: 50px;">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="checkbox"
                                                                            id="checkAll" value="option">
                                                                    </div>
                                                                </th>
                                                                <th class="sort" data-sort="customer_name">Name</th>
                                                                <th class="sort" data-sort="email">Nick Name</th>
                                                                <th class="sort" data-sort="phone">GSTIN</th>
                                                                <th class="sort" data-sort="date">PAN</th>
                                                                <th class="sort" data-sort="status">TAN</th>
                                                                <th class="sort" data-sort="action">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($clientData as $data): ?>
                                                            <tr>
                                                                <th scope="row">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="checkbox"
                                                                            name="chk_child" value="option1">
                                                                    </div>
                                                                </th>
                                                                
                                                                <td><?= esc($data['cm_name']) ?></td>
                                                                 <td><?= esc($data['cm_nick_name']) ?></td>
                                                                  <td><?= esc($data['cm_gstin']) ?></td>
                                                                   <td><?= esc($data['cm_pan']) ?></td>
                                                                    <td><?= esc($data['cm_tan']) ?></td>

                                                                <td>
                                                                     <div class="dropdown">
                                                                        <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown" aria-expanded="false">
                                                                           
                                                                          <img width="30px" src="assets/images/menu.png" alt="">
                                                                
                                                                        </a>
                                      
                                                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1"><li><a class="dropdown-item" href="<?= base_url('clientMasterView/' .$data['cm_id']) ?>">Details</a></li>
                                                                            
                                                                            <li><a class="dropdown-item" href="<?= base_url('clientMasterEdit/'.$data['cm_id']) ?>">Edit</a></li>
                                                                            <li><a class="dropdown-item" href="<?= base_url('clientMasterDelete/' .$data['cm_id']) ?>" onclick="return confirm('Are you sure ?')">Delete</a></li>
                                                                        </ul>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                           <?php endforeach; ?>
                                                        </tbody>
                                                    </table>

                                                    <div class="noresult" style="display: none">
                                                        <div class="text-center">
                                                            <lord-icon src="https://cdn.lordicon.com/msoeawqm.json"
                                                                trigger="loop"
                                                                colors="primary:#121331,secondary:#08a88a"
                                                                style="width:75px;height:75px"></lord-icon>
                                                            <h5 class="mt-2">Sorry! No Result Found</h5>
                                                            <p class="text-muted mb-0">We've searched more than 150+
                                                                Orders We did not find any orders for you search.</p>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="d-flex justify-content-end">
                                                    <div class="pagination-wrap hstack gap-2">
                                                        <a class="page-item pagination-prev disabled"
                                                            href="javascript:void(0);">
                                                            Previous
                                                        </a>
                                                        <ul class="pagination listjs-pagination mb-0"></ul>
                                                        <a class="page-item pagination-next" href="javascript:void(0);">
                                                            Next
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div><!-- end card -->
                                    </div>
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

<?= $this->endSection() ?>
