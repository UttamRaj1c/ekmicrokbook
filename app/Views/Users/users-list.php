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
                    
                  </div>
                  <!--end col-->
                </div>
                <!--end row-->
                 <div class="row mt-5">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <!-- <h4 class="card-title mb-0">List of Client</h4> -->
                                            <label for=""> List of Users</label>

                                            <div class="row g-3 mb-0 align-items-center float-end">
                                                <div class="col-sm-auto">
                                                    <div class="input-group">
                                                        <input type="text"
                                                            class="form-control input_color border-0 dash-filter-picker shadow"
                                                            placeholder="Users list">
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
                                                            href="<?= base_url('/sign-up') ?>">Add
                                                            Users</a></button>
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
                                                  <table style="overflow: scroll;" class="table align-middle account-table table-nowrap" id="customerTable">
                                                        <thead class="table-light">
                                                             <tr>
                                                                <th scope="col" style="width: 50px;">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="checkbox"
                                                                            id="checkAll" value="option">
                                                                    </div>
                                                                </th>
                                                                <th class="sort" data-sort="customer_name">Name</th>
                                                                <th class="sort" data-sort="email">User Name</th>
                                                                <th class="sort" data-sort="phone">Email</th>
                                                                <th class="sort" data-sort="date">Role Type</th>
                                                                <th class="sort" data-sort="status">Status</th>
                                                                <th class="sort" data-sort="action">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($usersData as $data): ?>
                                                            <tr>
                                                                <th scope="row">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="checkbox"
                                                                            name="chk_child" value="option1">
                                                                    </div>
                                                                </th>
                                                                
                                                                <td><?= esc($data['mr_contact_name']) ?></td>
                                                                 <td><?= esc($data['usr_name']) ?></td>
                                                                  <td><?= esc($data['usr_name']) ?></td>
                                                                   <td><?= esc($data['usr_type']) ?></td>
                                                                    <td>
                                                                   <?php 
                                                                   if ($data['usr_active'] == 0) {
                                                                    echo 'Unactive';
                                                                } else {
                                                                    echo 'Active';
                                                                }
                                                            ?>
                                                                
                                                            </td>

                                                                <td>
                                                                    <!-- <a class="btn btn-success btn-sm" href="<?= base_url('userEdit/' .$data['usr_li_id']) ?>">Edit</a>
                                                                    
                                                                    <a class=" btn btn-danger btn-sm" href="<?= base_url('userDelete/' .$data['usr_li_id']) ?>" onclick="return confirm('Are you sure ?')">Delete</a> -->
                                                                     <div class="dropdown">
                                                                        <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown" aria-expanded="false">
                                                                           
                                                                          <img width="30px" src="assets/images/menu.png" alt="">
                                                                
                                                                        </a>
                                      
                                                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                                                            
                                                                            <li><a class="dropdown-item" href="<?= base_url('userEdit/' .$data['usr_li_id']) ?>">Edit</a></li>
                                                                            <li><a class="dropdown-item" href="<?= base_url('userDelete/' .$data['usr_li_id']) ?>" onclick="return confirm('Are you sure ?')">Delete</a></li>
                                                                        </ul>
                                                                    </div> 
                                                                </td>
                                                            </tr>
                                                           <?php endforeach; ?>
                                                        </tbody>
                                                    </table>

                                                    
                                                </div>

                                               
                                            </div>
                                        </div><!-- end card -->
                                    </div>
                                    <!-- end col -->
                                </div>
                                <!-- end col -->
                            </div>

             
      
    </div>
    <!-- end main content-->
  </div>



<?= $this->endSection() ?>
