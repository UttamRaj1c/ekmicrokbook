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
                <h6><a style="color: #303651;" href="<?= base_url("/clientMasterLLP") ?>">Quick Client</a> / Designated Partners</h6>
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
                <div class="card p-2">
                  <div class="card-header">
                    <h5>Create Designated Partners</h5>
                  </div>
                  <div class="card-body">
                    <div class="row align-items-center">
                      <div class="col-sm-2">
                        <label for="" class="form-label"> Name</label>
                      </div>
                      <div class="col-sm-3">
                        <select class="form-control" data-choices name="dm_id" id="dm_id">
                          <option value="">Select Nick Name</option>
                          <?php foreach ($directorData as $director) : ?>
                            <option value="<?= $director['dm_id']; ?>"
                              data-nick-name="<?= htmlspecialchars($director['dm_nick_name']); ?>"
                              data-father="<?= htmlspecialchars($director['dm_father_name']); ?>"
                              data-din="<?= htmlspecialchars($director['dm_din']); ?>">
                              <?= htmlspecialchars($director['dm_name']); ?>
                            </option>
                          <?php endforeach; ?>
                        </select>
                      </div>

                      <div class="col-sm-1">
                        <button class="btn btn-primary"><a href="<?= base_url('/directorAdd'); ?>">Add</a></button>
                      </div>

                      <div class="col-md-2">
                        <label class="form-label"><strong>Nick Name</strong></label>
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
                        <label for="" class="form-label"><strong>Date of Appointment</strong></label>
                      </div>
                      <div class="col-md-4">
                        <input type="date" class="input_color form-control" id="date_of_app" name="date_of_app" placeholder="">
                      </div>

                    </div>

                  </div>

                  <div class="card-footer mt-5">
                    <div class="text-center">
                      <button type="button" onclick="saveDesignated()" class="btn btn-primary">Save</button>

                    </div>
                  </div>
                </div>

              </div><!-- end card -->

              <!-- end col -->
            </div>
            <!-- end col -->
          </div>
          <!-- end col -->
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-header">
              <h5>List of Designated Partners</h5>
            </div>
            <div class="card-body">
              <table class="table align-middle table-nowrap" id="customerTable">
                <thead class="table-light">
                  <tr>
                    <th>Name</th>
                    <th>Nick Name</th>
                    <th>Father</th>
                    <th>Date Of Appointment</th>
                    <th>DIN</th>

                    <th>Action</th>
                  </tr>
                </thead>
                <tbody class="list form-check-all">
                  <?php foreach ($dpData as $data) : ?>
                    <tr class="whitw_row">
                      <td class="id" style="display:none;"><a href="javascript:void(0);"
                          class="fw-medium link-primary">#VZ2101</a></td>
                      <td><?= esc($data['dm_name']) ?></td>
                      <td><?= esc($data['dm_nick_name']) ?></td>
                      <td><?= esc($data['dm_father_name']) ?></td>
                      <td><?= esc($data['llp_date_of_app']) ?></td>
                      <td><?= esc($data['dm_din']) ?></td>

                      <td>
                        <div class="dropdown">
                          <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <img width="30px" src="assets/images/menu.png" alt="">
                          </a>

                          <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                            <li><a class="dropdown-item" href="<?= base_url('editDesignated/' . $data['llp_dp_id']) ?>">Edit</a></li>
                            <li><button type="button" class="dropdown-item" onclick="deleteDesignated(<?= esc($data['llp_dp_id']) ?>)">Delete</a></li>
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
        <!--end row-->
      </div> <!-- end .h-100-->
    </div> <!-- end col -->
  </div>

</div>
<!-- container-fluid -->
</div>
<!-- End Page-content -->
<script src="<?= base_url('assets/libs/choices.js/public/assets/scripts/choices.min.js') ?>"></script>

<script type="text/javascript">
  $(document).ready(function() {

    $('#dm_id').change(function() {
      let selectedOption = $(this).find(':selected');


      let name = selectedOption.data('name') || '';
      let father = selectedOption.data('father') || '';
      let nickName = selectedOption.data('nick-name') || '';
      let din = selectedOption.data('din') || '';


      $('#name').val(name);
      $('#father_name').val(father);
      $('#nick_name').val(nickName);
      $('#din').val(din);
    });
  })


  function saveDesignated() {
    const dmId = $('#dm_id').val();
    const dateOfApp = $('#date_of_app').val();


    $.ajax({
      url: "<?= site_url('/saveDesignated') ?>",
      type: "POST",
      data: {
        dmId: dmId,
        dateOfApp: dateOfApp,

      },
      success: function(response) {
        if (response.success) {
          Swal.fire({
            icon: 'success',
            title: 'Saved!',
            text: response.message || 'Designated Partner saved successfully.',
            timer: 1500,
            showConfirmButton: false
          }).then(() => {
            location.reload();
          });
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: response.message || 'Failed to save gesignated partner.',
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


  function deleteDesignated(designatedId) {


    Swal.fire({
      title: 'Are you sure?',
      text: "This will Permanently Delete the Designated Partners.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: "<?php echo site_url('/deleteDesignated') ?>",
          type: "POST",
          data: {
            designatedId: designatedId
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