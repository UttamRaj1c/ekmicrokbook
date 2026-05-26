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
                           
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-header">
                                          
                                            <h4 class="card-title mb-0">List of Lead</h4> 

                                            <div class="row g-3 mb-0 align-items-center float-end">
                                                <div class="col-auto">
                                                    <button id="show_filter" type="button" class="btn btn-soft-success Add-Client-backgroundcolor"><i
                                                            class="ri-add-circle-line align-middle me-1"></i>Open Lead Filters</a></button>
                                                </div>
                                                <!--end col-->
                                                <div class="col-auto">
                                                    <button type="button"
                                                        class="btn btn-soft-success Add-Client-backgroundcolor"><i
                                                            class="ri-add-circle-line align-middle me-1"></i> <a
                                                            href="<?= base_url('/leadsManagementAdd'); ?>">Add
                                                            Lead</a></button>
                                                </div>
                                                <!--end col-->
                                                <div class="col-auto">
                                                    <!-- <button type="button" class="btn btn-soft-info btn-icon waves-effect waves-light layout-rightside-btn"><i class="ri-pulse-line"></i></button> -->
                                                </div>
                                                <!--end col-->
                                            </div>

                                        </div><!-- end card header -->
                                        <div class="card-body filter_div"> 
                                            <form id="filter_form">
                                            <div class="row">
                                                <div class="col-3">
                                                    <label class="form-label" for="">Date From</label>
                                                    <input class="input_color form-control" type="date" id="filterSdate" >

                                                </div>
                                                <div class="col-3">
                                                    <label class="form-label" for="">Date To</label>
                                                    <input class="input_color form-control" type="date" id="filterEdate" >

                                                </div>
                                                <div class="col-3">
                                                    <label class="form-label" for="">Contact Name</label>
                                                    <input class="input_color form-control" type="text" id="filterContactName" placeholder="Contact Name">

                                                </div>
                                                <div class="col-3">
                                                    <label class="form-label" for="">Company Name</label>
                                                    <input class="input_color form-control" type="text" id="filterCompanyName" placeholder="Company Name">

                                                </div>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-3">
                                                    <label class="form-label" for="">Contact Number</label>
                                                    <input class="input_color form-control" type="number" id="filterContactNo" placeholder="Contact Number">

                                                </div>
                                                <div class="col-3">
                                                    <label class="form-label" for="">Email</label>
                                                    <input class="input_color form-control" type="text" id="filterEmail" placeholder="Email">

                                                </div>
                                                <div class="col-3">
                                                    <label class="form-label" for="">Status</label>
                                                    <select name="lead_status" id="filterLeadStatus" class="form-select input_color" data-choices>
                                                     <option selected disabled>Choose...</option>
                                                     <?php foreach ($data as $item): ?>
                                                      <option value="<?= esc($item['st_id']) ?>"><?= esc($item['st_name']) ?></option>
                            
                                                      <?php endforeach; ?>
                                                      </select>

                                                </div>
                                                <div class="col-3">
                                                    <label class="form-label" for="">Filter</label>
                                                    <br>
                                                    <button type="button" class="btn btn-secondary " onclick="filterLeads()">Search</button>
                                                    

                                                </div>
                                            </div>
                                        </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card">
               
                                        <div class="card-body">
                                            <div class="listjs-table" id="customerList">

                                                <div class="table-responsive table-card mt-3 mb-1">
                                                    <table class="table account-table align-middle table-nowrap" id="customerTable" style="overflow: scroll;">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th scope="col" style="width: 50px;">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="checkbox"
                                                                            id="checkAll" value="option">
                                                                    </div>
                                                                </th>
                                                                <th class="sort" data-sort="customer_name">Contact Name</th>
                                                                <th class="sort" data-sort="email">Company Name</th>
                                                                <th class="sort" data-sort="phone">Contact Number</th>
                                                                <th class="sort" data-sort="date">Email</th>
                                                                <th class="sort" data-sort="date">Status</th>
                                                                <th class="sort" data-sort="action">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="leads_list" id="listLeads">
                                                            <?php foreach ($leadData as $data): ?>
                                                              <tr>
                                                                <th scope="row">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="checkbox"
                                                                            name="chk_child" value="option1">
                                                                    </div>
                                                                </th>
                                                                <td class=""><?= esc($data['led_contact_name']) ?></td>
                                                                <td class=""><?= esc($data['led_company_name']) ?></td>
                                                                <td class=""><?= esc($data['led_contact_no']) ?></td>
                                                                <td class=""><?= esc($data['led_email']) ?></td>
                                                                <td>
                                                                 <span style="background: <?= esc($data['color_name']) ?>; padding: 5px 10px; color: #fff; border-radius: 4px;">
                                                                      <?= esc($data['lead_status_name']) ?>
                                                                    </span>
                                                                </td>

                                                                <td>
                                                                    <div class="dropdown">
                                                                        <a href="#" role="button" id="dropdownMenuLink1"
                                                                            data-bs-toggle="dropdown"
                                                                            aria-expanded="false">
                                                                            <!-- <i class="text-secondary ri-more-2-fill"></i> -->
                                                                            <img width="30px"
                                                                                src="assets/images/menu.png" alt="">

                                                                        </a>

                                                                        <ul class="dropdown-menu"
                                                                            aria-labelledby="dropdownMenuLink1">
                                                                            <li><a class="dropdown-item"
                                                                                    href="">Feedback</a>
                                                                            </li>
                                                                            <li><a class="dropdown-item"
                                                         href="<?= base_url('leadsEdit/' . $data['led_m_id']) ?>">Edit</a></li>
                                                        <li><a class="dropdown-item"
                                                        href="<?= base_url('leadsDelete/' . $data['led_m_id']) ?>" onclick="return confirm('Are you sure ?')">Delete</a></li>
                                                                        </ul>
                                                                    </div>
                                                                </td>
                                                            </tr>

                                                                <?php endforeach; ?>
                                                        </tbody>
                                                    </table>

                                                   
                                                   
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
    </div>
    <!-- end main content-->
    </div>
    <!-- END layout-wrapper -->

    <script>
        $('#show_filter').on('click', function() {
        if ($('.filter_div').is(':visible')) {
           $('.filter_div').slideUp();
           } 
        else {
           $('.filter_div').slideDown();
           }
        });

  function filterLeads() {
    const filterEdate = $('#filterEdate').val();
    const filterSdate = $('#filterSdate').val();
    const filterContactName = $('#filterContactName').val();
    const filterCompanyName = $('#filterCompanyName').val();
    const filterContactNo = $('#filterContactNo').val();
    const filterEmail = $('#filterEmail').val();
    const filterLeadStatus = $('#filterLeadStatus').val();

    const baseUrl = "<?= base_url(); ?>";

    $.ajax({
        url: "<?php echo site_url('/filterLeads'); ?>",
        type: "POST",
        data: {
            filterEdate: filterEdate,
            filterSdate: filterSdate,
            filterContactName: filterContactName,
            filterCompanyName: filterCompanyName,
            filterContactNo: filterContactNo,
            filterEmail: filterEmail,
            filterLeadStatus: filterLeadStatus,
        },
        dataType: "json",
        success: function (response) {
            let tbody = $('#listLeads');
            tbody.html('');

            if (response.success && response.leadData.length > 0) {
                response.leadData.forEach(data => {
                    let row = `
                        <tr>
                            <td></td>
                            <td>${data.led_contact_name || ''}</td>
                            <td>${data.led_company_name || ''}</td>
                            <td>${data.led_contact_no || ''}</td>
                            <td>${data.led_email || ''}</td>
                            <td>
                                <span style="background:${data.color_name}; padding: 2px 5px; color: #fff;">
                                    ${data.lead_status_name || ''}
                                </span>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <a href="#" role="button" id="dropdownMenuLink1"
                                       data-bs-toggle="dropdown" aria-expanded="false">
                                       <img width="30px" src="assets/images/menu.png" alt="">
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                        <li><a class="dropdown-item" href="#">Feedback</a></li>
                                        <li><a class="dropdown-item" href="${baseUrl}leadsEdit/${data.led_m_id}">Edit</a></li>
                                        <li><a class="dropdown-item" href="${baseUrl}leadsDelete/${data.led_m_id}" onclick="return confirm('Are you sure ?')">Delete</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    `;
                    tbody.append(row);
                });
            } else {
                tbody.html('<tr><td colspan="7" class="text-center">No leads found.</td></tr>');
            }
        },
        error: function (xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                html: xhr.responseText || 'Something went wrong.',
                confirmButtonText: 'OK'
            });
        }
    });
}


    </script>



<?= $this->endSection() ?>
