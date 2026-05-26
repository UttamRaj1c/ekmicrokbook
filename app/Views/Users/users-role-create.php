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
                <!-- section-1 -->
                <form id="roleForm" method="post">
                   <div class="row">
                  <div class="col-lg-12">
                    <div class="card">
                      <div class="card-body">
                        <div class="row">

                          <div class="col-5">
                            <label for="">Name</label>
                            <input type="text" name="role_name" id="name" class="form-control" placeholder="Name">
                          </div>

                          <div class="col-5">
                            <label for="">Type</label>
                            <select class="form-control" data-choices id="roleType" name="role_type" required>
    <option value="">Choose One</option>
    <?php foreach ($roleMasterData as $data): ?>
        <option value="<?= esc($data['role_m_id']) ?>"><?= esc($data['role_m_name']) ?></option>
    <?php endforeach; ?>
</select>

                          </div>

                          <div class="col-2">
                            <button type="button" class="btn btn-success user_role_save_button form-control user_role_save_button" onclick="saveUserRole();">Save</button>
                          </div>

                        </div>

                      </div>
                    </div><!-- end card -->
                    <!-- end col -->
                  </div>
                  <!-- end col -->
                </div>
                <!-- section-2 -->
                <div class="row mb-3">
                  <div class="col-md-4">
                    <button class="btn btn-soft-success waves-effect waves-light shadow-none" type="button" onclick="selectAllCheckboxes(1)">Select All</button>
                    <button class="btn btn-soft-danger waves-effect waves-light shadow-none" type="button" onclick="selectAllCheckboxes(0)">Deselect All</button>
                  </div>
                </div>
                <div class="row">
                  <div class="col-lg-12">
                    <div class="card">
                       <div class="card-body">
                          <!-- Tab panes -->
                          <div class="tab-content text-muted">
                            <div class="tab-pane active" id="Director" role="tabpanel">
                              <div class="table-responsive table-card">
                                <table id="table1" class="table align-middle table-nowrap account-table">
                                  <thead class="table-light">
                                   
                                    <tr>
                                      <th class="" data-sort="customer_name">ID</th>
                                      <th class="" data-sort="email">R</th>
                                      <th class="" data-sort="phone">W</th>
                                      <th class="" data-sort="date">E</th>
                                      <th class="" data-sort="date">D</th>
                                      <th class="" data-sort="date">Name</th>
                                      <th class="" data-sort="date">All Permissions</th>
                                      <th class="" data-sort="date">Granted Permissbns</th>
                                      <!-- <th class="" data-sort="action">Action</th> -->
                                    </tr>


                                  </thead>
                                  <tbody class="list form-check-all">

                                    <?php foreach ($rolePathData as $data): ?>
                                    
                                   <?php echo '<tr><td style=text-align:left>';

                                  $formatted_id = sprintf('%04d', $data['rol_p_id']);

                                  echo $data['rol_p_id'];

                                  echo '</td><td>';

                                  echo '<input type="checkbox" id="R' . $data['rol_p_id'] . '" onclick="savePermission(' . $data['rol_p_id'] . ');" value="R" name="R'.$data['rol_p_id'].'" '. (strpos($data['rol_p_permission'], 'R') !== false ? '' : 'disabled') .'>';

                                 echo '</td><td>';

                                 echo '<input type="checkbox" id="W' . $data['rol_p_id'] . '"  onclick="savePermission(' . $data['rol_p_id'] . ');" value="W" name="W'.$data['rol_p_id'].'" '. (strpos($data['rol_p_permission'], 'W') !== false ? '' : 'disabled') .'>';

                                 echo '</td><td>';

                                 echo '<input type="checkbox" id="E' . $data['rol_p_id'] . '"  onclick="savePermission(' . $data['rol_p_id'] . ');" value="E" name="E'.$data['rol_p_id'].'" '. (strpos($data['rol_p_permission'], 'E') !== false ? '' : 'disabled') .'>';

                                 echo '</td><td>';

                                 echo '<input type="checkbox" id="D' . $data['rol_p_id'] . '" onclick="savePermission(' . $data['rol_p_id'] . ');" value="D" name="D'.$data['rol_p_id'].'" '. (strpos($data['rol_p_permission'], 'D') !== false ? '' : 'disabled') .'>';

                                echo '</td><td>';

                               echo  $data['rol_p_name'];

                               echo '</td><td>';

                              echo $data['rol_p_permission'];

                               echo '<td id="rwed_' . $data['rol_p_id'] . '">';

                              echo '</td></tr>';

                              ?>

                              <?php endforeach; ?>
                                  </tbody>
                                </table>

                              </div>
                            </div>

                          </div>
                        </div><!-- end card-body -->

                    </div><!-- end card -->
                    <!-- end col -->
                  </div>
                  <!-- end col -->
                </div>
                </form>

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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Add these before your closing </body> tag -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>


<script>

function showPopup(title, message, type, callback = null) {
    Swal.fire({
        title: title,         
        text: message,        
        icon: type,           
        confirmButtonText: 'OK'
    }).then((result) => {
        if (result.isConfirmed && typeof callback === "function") {
            callback();
        }
    });
}


function saveUserRole() {

    
    var roleType = $("#roleType").val();
    var name = $("#name").val();

    if (!roleType || !name) {
        showPopup('Error', 'All fields are required!', 'error');
        return;
    }

    var dataObject = {
        roleType: roleType,
        name: name
    };

    $.ajax({
        url: "<?= base_url('/roleSave') ?>",
        type: "POST",
        data: dataObject,
        dataType: 'json',
        success: function (response) {
            if (response.status === 'success' && response.insertID) {
                
                showPopup('Success', response.message, 'success', function () {
                    save_role_permissions(response.insertID);
                });
            } else {
                showPopup('Error', response.message, 'error');
            }
        },
        error: function () {
            showPopup('Error', 'Something went wrong while saving the role!', 'error');
        }
    });
}


function save_role_permissions(roleId) {
    let svg = document.querySelector('svg');
    if (svg) svg.style.display = "block";

    const table = document.getElementById('table1');
    let ajaxCalls = [];
    let hasSuccess = false;  

    for (let r = 1; r < table.rows.length; r++) {
        let role_path_id = table.rows[r].cells[0].innerText.trim();

        let permissions = {
            R: !document.getElementById('R' + role_path_id).disabled && document.getElementById('R' + role_path_id).checked ? 'R' : '',
            W: !document.getElementById('W' + role_path_id).disabled && document.getElementById('W' + role_path_id).checked ? 'W' : '',
            E: !document.getElementById('E' + role_path_id).disabled && document.getElementById('E' + role_path_id).checked ? 'E' : '',
            D: !document.getElementById('D' + role_path_id).disabled && document.getElementById('D' + role_path_id).checked ? 'D' : ''
        };

        let permissionStr = permissions.R + permissions.W + permissions.E + permissions.D;
        console.log(permissionStr);

        if (permissionStr !== '') {
            Toastify({
                text: permissionStr + " : Permission granted for Path ID " + role_path_id,
                gravity: "top",
                position: "right",
                className: "success",
                duration: 3000
            }).showToast();

            let dataObject = {
                roleId: roleId,
                role_path_id: role_path_id,
                permissions: permissionStr
            };

            ajaxCalls.push(
                $.ajax({
                    url: "<?= base_url('/permissionSave') ?>",
                    type: "POST",
                    data: dataObject,
                    success: function (data) {
                        console.log("Permission saved for path ID: " + role_path_id);
                        hasSuccess = true; 
                    },
                    error: function (xhr) {
                        console.error("Error:", xhr.responseText);
                    }
                })
            );
        }
    }

    if (ajaxCalls.length === 0) {
        
        if (svg) svg.style.display = "none";
        Swal.fire({
            icon: 'warning',
            title: 'No Permissions Selected',
            text: 'Please select at least one permission before saving.'
        });
        return;
    }

   
    $.when.apply($, ajaxCalls).always(function () {
        if (svg) svg.style.display = "none";

        if (hasSuccess) {
            Swal.fire({
                icon: 'success',
                html: ' Permissions saved successfully!',
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed) {
                    location.reload();
                }
            });
        } else {
            Swal.fire({
                icon: 'error',
                html: 'Failed to save any permissions. Please try again.',
                confirmButtonText: 'OK'
            });
        }
    });
}


  
  function selectAllCheckboxes(mode) {

    // Get all checkboxes in the table

            var checkboxes = document.querySelectorAll('#table1 tbody input[type="checkbox"]');

            var table = document.getElementById('table1');



            if(mode==1){

                checkboxes.forEach(function(checkbox) {

                    checkbox.checked = true;

                });



                for (var r = 1, n = table.rows.length; r < n; r++) {

                    var defaultPerm = table.rows[r].cells[6].innerHTML;

                    table.rows[r].cells[7].innerHTML = defaultPerm;

                }



            }else{

                checkboxes.forEach(function(checkbox) {

                    checkbox.checked = false;

                });

                for (var r = 1, n = table.rows.length; r < n; r++) {

                    table.rows[r].cells[7].innerHTML = '';

                }

            }

        }

        function savePermission(usr_rol_path_id) {

            var permissions = '';



    // Check if 'R' checkbox is checked

            if ($('#R' + usr_rol_path_id).is(':checked')) {

                permissions += 'R';

            }



    // Check if 'W' checkbox is checked

            if ($('#W' + usr_rol_path_id).is(':checked')) {

                permissions += 'W';

            }



    // Check if 'E' checkbox is checked

            if ($('#E' + usr_rol_path_id).is(':checked')) {

                permissions += 'E';

            }



    // Check if 'D' checkbox is checked

            if ($('#D' + usr_rol_path_id).is(':checked')) {

                permissions += 'D';

            }



            if(permissions){

                var qty = 1;

            }else{

                var qty = 0;

            }



            var dataObject = {

                usr_rol_path_id: usr_rol_path_id,

                qty: qty,

                permissions: permissions

            };



            $('#rwed_' + usr_rol_path_id).text(permissions);

        }


    
</script>


<?= $this->endSection() ?>
