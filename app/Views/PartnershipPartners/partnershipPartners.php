<?= $this->extend('partials/main') ?>

<?= $this->section('content') ?>

<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<div class="main_background_color extra_margin_main_content_show_all_client">

  <div class="page-content">
    <div class="container-fluid">


      <!-- start nav bar 2 -->

      <div class="row ">
        <div class="col">
          <div class="h-100">


            <div class="col-md-12 d-flex bg-white mb-3 align-items-center px-4">

              <div class="col-md-4">
                <h6><a style="color: #303651;" href="<?= base_url("/clientMastersPartnership") ?>">Quick Client</a> / Partners </h6>
              </div>

              <div class="col-md-2">
              </div>

              <div style="margin-left: 60px;" class="d-flex float-end col-md-6 align-items-cente justify-content-center pb-2">
                <?= $this->include('partials/director_nav') ?>
              </div>

            </div>

            <?= $this->include('partials/director_nav2') ?>






            <!--end col-->

            <div class="row">
              <div class="col-lg-12">
                <div class="card">
                  <div class="card-header">
                    <h5>Create Partners</h5>
                  </div>
                  <div class="card-body">
                    <div class="row align-items-center">
                      <div class="col-sm-2">
                        <label for="" class="form-label"> Name</label>
                      </div>
                      <div class="col-sm-3">
                        <select class="form-control extra_class_2" data-choices name="shm_id" id="shm_id">
                          <option value="">Select Name</option>
                          <?php foreach ($shareholderData as $shareholder) : ?>
                            <option value="<?= $shareholder['shm_id']; ?>"
                              data-name="<?= htmlspecialchars($shareholder['shm_name']); ?>"
                              data-nickname="<?= htmlspecialchars($shareholder['shm_nick_name']); ?>"
                              data-father="<?= htmlspecialchars($shareholder['shm_father_name']); ?>"
                              data-pan="<?= htmlspecialchars($shareholder['shm_pan']); ?>">
                              <?= htmlspecialchars($shareholder['shm_name']); ?>
                            </option>
                          <?php endforeach; ?>
                        </select>
                      </div>
                      <div class="col-sm-1">
                        <button class="btn btn-primary"><a href="<?= base_url('/shareholderAdd'); ?>">Add</a></button>
                      </div>
                      <div class="col-md-2">
                        <label class="form-label mb-0"><strong>Nick Name</strong></label>
                      </div>
                      <div class="col-md-4">
                        <input type="text" class="input_color form-control" id="nick_name" name="nick_name" placeholder="Enter Nick Name">
                      </div>
                    </div>

                    <div class="row align-items-center">
                      <div class="col-md-2">
                        <label for="" class="form-label"><strong>Father</strong></label>
                      </div>
                      <div class="col-md-4">
                        <input type="text" class="input_color form-control" id="father_name" name="father_name" placeholder="Enter Father Name">
                      </div>
                      <div class="col-md-2">
                        <label class="form-label mb-0"><strong>Folio No.</strong></label>
                      </div>
                      <div class="col-md-4">
                        <input type="number" class="input_color form-control" id="folio_no" name="folio_no" placeholder="Enter Folio No.">
                      </div>
                    </div>

                    <div class="row align-items-center">
                      <div class="col-md-2">
                        <label for="" class="form-label"><strong>% of Contribution</strong></label>
                      </div>
                      <div class="col-md-4">
                        <input type="number" class="input_color form-control" id="contribution" name="contribution" placeholder="Enter % of Contribution">
                      </div>
                      <div class="col-md-2">
                        <label class="form-label mb-0"><strong>Amt of Contribution</strong></label>
                      </div>
                      <div class="col-md-4">
                        <input type="text" class="input_color form-control" id="amt_of_contribution" name="amt_of_contribution" placeholder="Enter Amt of Contribution">
                      </div>
                    </div>

                    <div class="row align-items-center">
                      <div class="col-md-2">
                        <label for="" class="form-label"><strong>% of Profit</strong></label>
                      </div>
                      <div class="col-md-4">
                        <input type="number" class="input_color form-control" id="profit" name="profit" placeholder="Enter % of Profit">
                      </div>
                      <div class="col-md-2">
                        <label class="form-label mb-0"><strong>Date Since</strong></label>
                      </div>
                      <div class="col-md-4">
                        <input type="date" class="input_color form-control" id="date_since" name="date_since" placeholder="Enter Date Since">
                      </div>
                    </div>
                  </div>
                  <div class="card-footer mt-5">
                    <div class="text-center">
                      <button type="button" onclick="savePartners()" class="btn btn-primary">Save</button>

                    </div>
                  </div>
                </div><!-- end card -->

                <!-- end col -->
              </div>
              <!-- end col -->
            </div>


            <div class="row">
              <div class="col-lg-12">
                <div class="card">
                  <div class="card-header">
                    <h5>List of Partners</h5>
                  </div>
                  <div class="card-body">
                    <table class="table align-middle table-nowrap" id="customerTable">
                      <thead class="table-light">
                        <tr>
                          <th>Name</th>
                          <th>Nick Name</th>
                          <th>Father</th>
                          <th>Folio No.</th>
                          <th>% of Contribution</th>
                          <th>Amt of Contribution</th>
                          <th>% of Profit</th>
                          <th>Date Since</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody class="list form-check-all">
                        <?php foreach ($partnerData as $data) : ?>
                          <tr class="whitw_row">
                            <td class="id" style="display:none;"><a href="javascript:void(0);"
                                class="fw-medium link-primary">#VZ2101</a></td>
                            <td><?= esc($data['shm_name']) ?></td>
                            <td><?= esc($data['shm_nick_name']) ?></td>
                            <td><?= esc($data['shm_father_name']) ?></td>
                            <td><?= esc($data['llp_folio_no']) ?></td>
                            <td><?= esc($data['llp_contribution']) ?></td>
                            <td><?= esc($data['llp_amt_of_contribution']) ?></td>
                            <td><?= esc($data['llp_profit']) ?></td>
                            <td><?= esc($data['llp_date_since']) ?></td>
                            <td>
                              <div class="dropdown">
                                <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown"
                                  aria-expanded="false">
                                  <img width="30px" src="assets/images/menu.png" alt="">
                                </a>

                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                  <li><a class="dropdown-item" href="<?= base_url('partnerEdit/' . $data['llp_p_id']) ?>">Edit</a></li>
                                  <li><button type="button" class="dropdown-item" onclick="deletePartner(<?= esc($data['llp_p_id']) ?>)">Delete</a></li>
                                </ul>
                              </div>
                            </td>
                          </tr>
                        <?php endforeach; ?>

                      </tbody>
                    </table>
                  </div>
                  <div class="card-footer">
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
                <!-- end col -->
              </div>
              <!-- end col -->
            </div>
          </div>
          <!--end row-->
        </div> <!-- end .h-100-->
      </div> <!-- end col -->
    </div>

  </div>
  <!-- container-fluid -->
</div>
<!-- End Page-content -->

<script type="text/javascript">
  $(document).ready(function() {
    $('#shm_id').change(function() {
      let selectedOption = $(this).find(':selected');

      // Get values from the selected option
      let name = selectedOption.data('name') || '';
      let father = selectedOption.data('father') || '';
      let nickName = selectedOption.data('nickname') || '';

      // Set values to the respective input fields
      $('#nick_name').val(nickName);
      $('#father_name').val(father);
    });
  });


  function savePartners() {
    const shmId = $('#shm_id').val();
    const folioNo = $('#folio_no').val();
    const contribution = $('#contribution').val();
    const amtOfContribution = $('#amt_of_contribution').val();
    const profit = $('#profit').val();
    const dateSince = $('#date_since').val();

    $.ajax({
      url: "<?= base_url('/savePartner') ?>",
      type: "POST",
      data: {
        shmId: shmId,
        folio_no: folioNo,
        contribution: contribution,
        amtOfContribution: amtOfContribution,
        profit: profit,
        dateSince: dateSince
      },
      success: function(response) {
        if (response.success) {
          Swal.fire({
            icon: 'success',
            title: 'Saved!',
            text: response.message || 'Partner saved successfully.',
            timer: 1500,
            showConfirmButton: false
          }).then(() => {
            location.reload();
          });
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: response.message || 'Failed to save partner.',
          });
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
  }


  function deletePartner(paId) {


    Swal.fire({
      title: 'Are you sure?',
      text: "This will Permanently Delete the Partner.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: "<?php echo site_url('/deletePartner') ?>",
          type: "POST",
          data: {
            paId: paId
          },
          success: function(response) {
            if (response.success) {
              Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: response.message || 'Deleted successfully.',
                timer: 1500,
                showConfirmButton: false
              });
              location.reload();
            } else {
              Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: response.message || 'Failed to Delete.',
              });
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
      }
    });
  }
</script>


<?= $this->endSection() ?>