<?= $this->extend('partials/main') ?>

<?= $this->section('content') ?>

<div class="main_background_color extra_margin_main_content_show_all_client">

  <div class="page-content">
    <div class="container-fluid">

      <div class="row">
        <div class="col">

          <div class="h-100">

             <div class="col-md-12 d-flex bg-white mb-3 align-items-center px-4">

                            <div class="col-md-4">
                                <h6><a style="color: #303651;" href="<?= base_url("/#") ?>">Quick Client</a> / Client Committes </h6>
                            </div>

                            <div class="col-md-2">
                            </div>

                            <div style="margin-left: 60px;" class="d-flex float-end col-md-6 align-items-cente justify-content-center pb-2">
                                <?= $this->include('partials/director_nav') ?>
                            </div>

                        </div>

                        <?= $this->include('partials/director_nav2') ?>




<!-- section-1 -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body p-3">
        <div class="row g-3">
          <!-- Narration of Event -->
          <div class="col-md-6">
            <div class="row align-items-center">
              <div class="col-md-4">
                <label for="narration_event" class="form-label">Narration of Event</label>
              </div>
              <div class="col-md-8">
                <input name="narration_event" type="text" class="form-control input_color" 
                placeholder="Enter Narration of Event" id="narration_event">
              </div>
            </div>
          </div>

          <!-- Date of Board Meeting -->
          <div class="col-md-6">
            <div class="row align-items-center">
              <div class="col-md-4">
                <label for="board_meeting_date" class="form-label">Date of Board Meeting</label>
              </div>
              <div class="col-md-8">
                <input name="board_meeting_date" type="date" class="form-control input_color" 
                id="board_meeting_date">
              </div>
            </div>
          </div>

          <!-- Name of Committee -->
          <div class="col-md-6">
            <div class="row align-items-center">
              <div class="col-md-4">
                <label for="committee_name" class="form-label">Name of Committee</label>
              </div>
              <div class="col-md-8">
                <select name="committee_name" id="committee_name" class="form-select input_color">
                  <option selected disabled>Choose...</option>
                  <option value="Audit Committee">Audit Committee</option>
                  <option value="Stakeholders Relationship Committee">Stakeholders Relationship Committee</option>
                  <option value="Nomination and Remuneration Committee">Nomination and Remuneration Committee</option>
                  <option value="CSR Committee">CSR Committee</option>
                </select>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- section-2 -->
<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">




        <div class="row g-3">
          <!-- Date -->
          <div class="col-md-6">
            <div class="row align-items-center position-relative">
              <div class="col-md-4">
                <label for="nature_change" class="form-label">Nature of Change</label>
              </div>
              <div class="col-md-8">
                <select name="nature_change" id="nature_change" class="form-select input_color">
                  <option selected disabled>Choose...</option>
                  <option value="Appointment">Appointment</option>
                  <option value="Cessation">Cessation</option>
                </select>
              </div>
            </div>
          </div>

          <!-- Form No. -->
          <div class="col-md-6">
            <div class="row align-items-center position-relative">
              <div class="col-md-4">
                <label for="effective_date" class="form-label">Effective Date</label>
              </div>
              <div class="col-md-8">
                <input name="effective_date" type="date" class="form-control input_color" id="effective_date">
              </div>
            </div>
          </div>


          <div class="col-md-6">
            <div class="row align-items-center position-relative">
              <div class="col-md-4">
                <label for="" class="form-label">Name Of Director</label>
              </div>
              <div class="col-md-8">
                <select class="form-select input_color" data-choices name="choices-single-default" id="director_name" name="director_name">
                  <option value="">Select Director</option>
                  <?php foreach ($directorData as $director) : ?>
                    <option value="<?= $director['dm_id']; ?>" 
                      data-name="<?= htmlspecialchars($director['dm_name']); ?>"
                      data-nickname="<?= htmlspecialchars($director['dm_nick_name']); ?>"
                      data-father="<?= htmlspecialchars($director['dm_father_name']); ?>"
                      data-din="<?= htmlspecialchars($director['dm_din']); ?>">
                      <?= htmlspecialchars($director['dm_name']); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
          </div>


          <div class="col-md-6">
            <div class="row align-items-center position-relative">
              <div class="col-md-4">
                <label for="designation" class="form-label">Designation</label>
              </div>
              <div class="col-md-8">
                <select name="designation" id="designation" class="form-select input_color">
                  <option selected disabled>Choose...</option>
                  <option value="Chairperson of Committee">Chairperson of Committee</option>
                  <option value="Member of Committee">Member of Committee</option>
                </select>
              </div>
            </div>
          </div>


          <div class="col-md-6">
            <div class="row align-items-center position-relative">
              <div class="col-md-4">
                <label for="financially_literate" class="form-label">Whether Financially Literate</label>
              </div>
              <div class="col-md-8">
                <select name="financially_literate" id="financially_literate" class="form-select input_color">
                  <option selected disabled>Choose...</option>
                  <option value="Yes">Yes</option>
                  <option value="No">No</option>
                </select>
              </div>
            </div>
          </div>


          <div class="col-md-6">
            <div class="row align-items-center position-relative">
              <div class="col-md-4">
                <label for="ForminputState" class="form-label">Copy of Doc</label>
                <div class="dropzone" style="display: none;"></div>
              </div>
              <div class="col-md-8">
                <input name="documents[]" type="file" id="documentUpload" 
                class="filepond filepond-input-multiple" multiple 
                data-allow-reorder="true" data-max-file-size="3MB" data-max-files="1000">


                <ul class="list-unstyled mb-0" id="dropzone-preview">
                  <li class="mt-2" id="dropzone-preview-list">
                    <!-- This is used as the file preview template -->
                    <div class="border rounded">
                      <div class="d-flex p-2">
                        <div class="flex-shrink-0 me-3">
                          <div class="avatar-sm bg-light rounded">
                            <img data-dz-thumbnail class="img-fluid rounded d-block" src="assets/images/new-document.png" alt="Dropzone-Image" />
                          </div>
                        </div>
                        <div class="flex-grow-1">
                          <div class="pt-1">
                            <h5 class="fs-14 mb-1" data-dz-name>&nbsp;</h5>
                            <p class="fs-13 text-muted mb-0" data-dz-size></p>
                            <strong class="error text-danger" data-dz-errormessage></strong>
                          </div>
                        </div>
                        <div class="flex-shrink-0 ms-3">
                          <button data-dz-remove class="btn btn-sm btn-danger">Delete</button>
                        </div>
                      </div>
                    </div>
                  </li>
                </ul>
              </div>
            </div>
          </div>

        </div>
        <div class="row mt-2">
          <div class="text-center p-2">
            <button type="submit" class="btn btn-primary" id="saveBtn">Save</button>
            <button type="reset" class="btn btn-danger">Cancel</button>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>





<!-- section-3 -->
<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">
        <div class="card-body">
          <!-- Tab panes -->
          <div class="tab-content text-muted">
            <div class="tab-pane active" id="Director" role="tabpanel">
              <div class="table-responsive table-card">
                <label for="">Quick View</label>


                <table class="table align-middle table-nowrap" id="customerTable">
                  <thead class="table-light">
                    <tr>
                      <th>Committee</th>
                      <th>Name of Director</th>
                      <th>Nick Name</th>
                      <th>DIN/PAN</th>
                      <th>Narration of Event</th>
                      <th>Date of Board Meeting</th>
                      <th>Nature of Change</th>
                      <th>Mail</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody class="list form-check-all">
                    <?php if (!empty($committeeData)): ?>
                      <?php foreach ($committeeData as $row): ?>
                        <tr>
                          <td><?= esc($row['committee_name']) ?></td>
                          <td><?= esc($row['dm_name']) ?></td>
                          <td><?= esc($row['dm_nick_name']) ?></td>
                          <td><?= esc($row['dm_din'] ?? '-') ?><?= esc($row['dm_pan'] ?? '-') ?></td>
                          <td><?= esc($row['narration_event']) ?></td>
                          <td><?= esc($row['board_meeting_date']) ?></td>
                          <td><?= esc($row['nature_change'] ?? '-') ?></td>
                          <td><?= esc($row['dm_email'] ?? '-') ?></td>
                          <td>
                            <div class="dropdown">
                              <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown" aria-expanded="false">
                                <img width="30px" src="<?= base_url('assets/images/menu.png') ?>" alt="">
                              </a>
                              <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                <li><a class="dropdown-item" href="#">Edit</a></li>
                                <li><a class="dropdown-item" href="#">Delete</a></li>
                              </ul>
                            </div>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <tr>
                        <td colspan="9" class="text-center">No committee transactions found.</td>
                      </tr>
                    <?php endif; ?>
                  </tbody>
                </table>


              </div>
            </div>

          </div>
        </div><!-- end card-body -->
      </div>

    </div><!-- end card -->
    <!-- end col -->
  </div>
  <!-- end col -->
</div>





</div>
</div>
</div>
</div>
</div>
</div>


<script>
  $('#saveBtn').click(function (event) {
    event.preventDefault();

    let formData = new FormData();

    formData.append("narration_event", $('#narration_event').val());
    formData.append("board_meeting_date", $('#board_meeting_date').val());
    formData.append("committee_name", $('#committee_name').val());
    formData.append("nature_change", $('#nature_change').val());
    formData.append("effective_date", $('#effective_date').val());
    formData.append("director_name", $('#director_name').val());
    formData.append("designation", $('#designation').val());
    formData.append("financially_literate", $('#financially_literate').val());

    let pond = FilePond.find(document.querySelector('#documentUpload'));
    let files = pond.getFiles();

    if (files.length > 0) {
      files.forEach(fileItem => {
        formData.append('documents[]', fileItem.file);
      });
    }

    $.ajax({
      url: "<?= base_url('/saveCommitteeTransactions') ?>",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      dataType: "json",
      beforeSend: function () {
        $('#saveBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
      },
      success: function (response) {
        $('#saveBtn').prop('disabled', false).html('Save');

        if (response.status === 'error') {
          let errorMessage = '<ul>';
          $.each(response.errors, function (key, value) {
            errorMessage += `<li>${value}</li>`;
          });
          errorMessage += '</ul>';
          Swal.fire('Validation Error', errorMessage, 'warning');
        } else {
          Swal.fire({
            icon: 'success',
            title: 'Saved',
            text: response.message,
            confirmButtonText: 'OK'
          }).then(() => {
            location.reload();
          });
        }
      },
      error: function (xhr) {
        $('#saveBtn').prop('disabled', false).html('Save');
        Swal.fire('Error', xhr.responseJSON?.message || 'Something went wrong', 'error');
      }
    });
  });

</script>


<?= $this->endSection() ?>



