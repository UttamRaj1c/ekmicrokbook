<?= $this->extend('partials/main') ?>
<?= $this->section('content') ?>
<style>
    .reduceGap {
        margin-bottom: 9px !important;
        margin-top: 0;
    }
</style>
<div class="main_background_color extra_margin_main_content_show_all_client">

    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col">

                    <div class="h-100">

                        <div class="col-md-12 d-flex bg-white mb-3 align-items-center px-4">

                            <div class="col-md-4">
                                <h6><a style="color: #303651;" href="<?= base_url("/clientMaster") ?>">Quick Client</a> / Auditors </h6>
                            </div>

                            <div class="col-md-2">
                            </div>

                            <div style="margin-left: 60px;" class="d-flex float-end col-md-6 align-items-cente justify-content-center pb-2">
                                <?= $this->include('partials/director_nav') ?>
                            </div>

                        </div>

                        <?= $this->include('partials/director_nav2') ?>

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">

                                        <div class="row">
                                            <!-- Nick Name of Auditor/CS -->
                                            <div class="col-md-6 reduceGap">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <input type="hidden" name="aud_txn_id" id="aud_txn_id">
                                                        <label for="am_id" class="form-label">Nick Name of Auditor/CS</label>
                                                    </div>
                                                    <div class="col-md-5">
                                                        <select class="extra_class_2 selectpicker form-control" name="am_id" id="am_id">
                                                            <option value="">Select Nick Name</option>
                                                            <?php foreach ($auditorMasterData as $auditor) : ?>
                                                                <option value="<?= $auditor['am_id']; ?>"
                                                                    data-name="<?= htmlspecialchars($auditor['aud_name']); ?>"
                                                                    data-mail="<?= htmlspecialchars($auditor['aud_mail']); ?>">
                                                                    <?= htmlspecialchars($auditor['aud_name']); ?>
                                                                </option>
                                                            <?php endforeach; ?>

                                                        </select>
                                                    </div>
                                                    <div class="col-md-3 d-flex gap-2 ">
                                                        <a class="btn btn-primary" target="_blank" style="width:100% font-size: 0.8rem" href="<?= base_url('/auditorAdd'); ?>">Add</a>
                                                        <button type="button" class="btn btn-light btn-sm" onclick="location.reload();"><i class="ri-refresh-line"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--end col-->

                                            <!-- Name of Firm -->
                                            <div class="col-md-6 reduceGap">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <label for="eau_firm_name" class="form-label">Name of Firm</label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="text" class="form-control input_color" placeholder="Enter Name of Firm" id="eau_firm_name" name="eau_firm_name">
                                                    </div>
                                                </div>
                                            </div>
                                            <!--end col-->

                                            <!-- Name of Auditor -->
                                            <div class="col-md-6 reduceGap">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <label for="am_px_id" class="form-label">Name of Auditor</label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <select class="extra_class_2 selectpicker form-control" name="am_px_id" id="am_px_id">
                                                            <option value="">Select Name of Auditor</option>

                                                            <?php foreach ($selectData as $data) : ?>
                                                                <option value="<?= $data['am_px_id']; ?>"
                                                                    data-name="<?= htmlspecialchars($data['aud_own_name']); ?>"
                                                                    data-mail="<?= htmlspecialchars($data['aud_own_email']); ?>">
                                                                    <?= htmlspecialchars($data['aud_own_name']); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--end col-->

                                            <!-- Date of Appointment -->
                                            <div class="col-md-6 reduceGap">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <label for="adj_date_of_app" class="form-label">Date of Appointment</label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="date" oninput="checkRequiredFields()" class="form-control input_color" id="adj_date_of_app" name="adj_date_of_app">
                                                    </div>
                                                </div>
                                            </div>
                                            <!--end col-->

                                            <!-- Authority -->
                                            <div class="col-md-6 reduceGap">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <label for="eau_auth" class="form-label">Authority</label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <select class="extra_class_2 selectpicker form-control" name="eau_auth" id="eau_auth">
                                                            <option value="Board">Board</option>
                                                            <option value="AGM">AGM</option>
                                                            <option value="EGM">EGM</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--end col-->

                                            <!-- Type of Appt -->
                                            <div class="col-md-6 reduceGap">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <label for="eau_app_type" class="form-label">Type of Appt</label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <select class="form-select input_color" data-choices name="eau_app_type" id="eau_app_type">
                                                            <option selected disabled>Choose</option>
                                                            <option value="First Auditor">First Auditor</option>
                                                            <option value="Casual Vacancy">Casual Vacancy</option>
                                                            <option value="Regular">Regular</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--end col-->

                                            <!-- No. of F.Y for which appointed -->
                                            <div class="col-md-6 reduceGap">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <label for="eau_app_for" class="form-label">No. of F.Y for which appointed</label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <input type="number" class="form-control input_color" id="eau_app_for" name="eau_app_for">
                                                    </div>
                                                </div>
                                            </div>
                                            <!--end col-->

                                            <!-- Period F.Y From -->
                                            <div class="col-md-6 reduceGap">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <label for="eau_from" class="form-label">Period F.Y From</label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <select class="form-select input_color"  name="eau_from" id="eau_from">
                                                            <option>Select Year</option>
                                                            <?php foreach ($financialData as $financial) : ?>
                                                                <option value="<?= $financial['fy_serial_no']; ?>">
                                                                    <?= ($financial['fy_year']); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--end col-->

                                            <!-- Period F.Y To -->
                                            <div class="col-md-6 reduceGap">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <label for="eau_to" class="form-label">Period F.Y To</label>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <select class="form-select input_color"  name="eau_to" id="eau_to">
                                                             <option>Select Year</option>
                                                            <?php foreach ($financialData as $financial) : ?>
                                                                <option value="<?= $financial['fy_serial_no']; ?>">
                                                                    <?= ($financial['fy_year']); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--end col-->

                                            <!-- Copy of ADT-1/MGT-14/Challan -->
                                            <div class="col-md-6 reduceGap">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <label for="eau_challan_doc_path" class="form-label">Copy of ADT-1/MGT-14/Challan</label>
                                                    </div>
                                                    <div class="col-md-4">
                                                                     <button type="button" class="btn btn-primary w-100" onclick="handleUploadButtonClick('aud_challan')"><img width="20px" src="<?= base_url(); ?>assets/images/up.png" alt=""></button><?= $this->include('partials/upload_file_director') ?></div>
                                                </div>
                                            </div>
                                            <!--end col-->

                                            <!-- Copy of Other Docs -->
                                            <div class="col-md-6 reduceGap">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <label for="eau_doc_path" class="form-label">Copy of Other Docs</label>
                                                    </div>
                                                    <div class="col-md-4">
                                                                     <button type="button" class="btn btn-primary w-100" onclick="handleUploadButtonClick('aud_doc')"><img width="20px" src="<?= base_url(); ?>assets/images/up.png" alt=""></button><?= $this->include('partials/upload_file_director') ?></div>
                                                </div>
                                            </div>
                                            <!--end col-->

                                            <!-- Error Message -->
                                            <div id="errorAuditorAlert" class="alert alert-danger d-none mt-3"></div>
                                        </div>


                                        <div class="card-footer mb-3">
                                            <div class="text-center">
                                                <button type="button" class="btn btn-primary" id="saveAuditorAppointment">Save</button>

                                            </div>
                                        </div>
                                    </div>
                                </div><!-- end card -->
                            </div>
                        </div>




                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-header">
                                        <label for="">List of Auditors For :
                                            <?php if (session()->has('selected_company_name')): ?>
                                                <span id="companyNameDisplay"><?= session()->get('selected_company_name'); ?></span>
                                            <?php else: ?>
                                                <span id="companyNameDisplay"></span>
                                            <?php endif; ?>
                                        </label>
                                    </div>
                                    <div class="card-body">
                                        <!-- Tab panes -->
                                        <div class="tab-content text-muted">
                                            <div class="tab-pane active" id="auditorrr" role="tabpanel">
                                                <div class="table-responsive table-card">
                                                    <table class="table align-middle table-nowrap" id="customerTable">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <!-- ACTION COLUMN FIRST -->
                                                                <th class="sticky-col">Action</th>

                                                                <th data-sort="email">Name of Firm</th>
                                                                <th data-sort="phone">Name of Auditor</th>
                                                                <th data-sort="date">Date of Appointment</th>
                                                                <th data-sort="date">Authority</th>
                                                                <th data-sort="date">Type of Appt</th>
                                                                <th data-sort="date">No. of F.Y for which appointed</th>
                                                                <th data-sort="date">Period F.Y From</th>
                                                                <th data-sort="date">Period F.Y To</th>
                                                                <!-- <th data-sort="date">Copy of ADT-1/MGT-14/Challan</th>
                                                                <th data-sort="date">Copy of Other Docs</th> -->
                                                            </tr>
                                                        </thead>

                                                        <tbody class="list form-check-all">
                                                            <?php foreach ($auditorAppoinmentsData as $appointment): ?>
                                                                <tr class="white_row">
                                                                    <!-- ACTION COLUMN FIRST -->
                                                                    <td class="sticky-col">
                                                                        <button type="button" class="btn btn-sm btn-success editBtn editBtnRow"
                                    onclick="window.location.href='<?= base_url('/auditorTxnEdit/' . $appointment['ekm_auditor_qk_bm']) ?>'"
                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Record">
                                    <i class="ri-edit-line table_action_icon"></i>
                                  </button>
                                                                        
                                                                        <button type="button" class="btn btn-sm btn-danger deleteBtnRow deleteAuditorAppoinment"
                                                                            data-id="<?= $appointment['ekm_auditor_qk_bm'] ?>"
                                                                            data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Record">
                                                                            <i class="ri-delete-bin-3-line table_action_icon"></i>
                                                                        </button>
                                                                    </td>


                                                                    <!-- OTHER COLUMNS -->
                                                                    <td><?= esc($appointment['eau_firm_name']) ?></td>
                                                                    <td>
                                                                        <?php
                                                                        $auditor = array_filter($auditorMasterData, function ($item) use ($appointment) {
                                                                            return $item['am_id'] == $appointment['am_id'];
                                                                        });
                                                                        $auditor = reset($auditor);
                                                                        echo esc($auditor['aud_name'] ?? 'N/A');
                                                                        ?>
                                                                    </td>
                                                                    <td><?= date('d/m/Y', strtotime($appointment['adj_date_of_app'])) ?></td>
                                                                    <td><?= esc($appointment['eau_auth']) ?></td>
                                                                    <td><?= esc($appointment['eau_app_type']) ?></td>
                                                                    <td><?= esc($appointment['eau_app_for']) ?></td>
                                                                    <td><?= esc($appointment['from_fy_label']) ?></td>
                                                                    <td><?= esc($appointment['to_fy_label']) ?></td>
                                                                    
                                                                </tr>
                                                            <?php endforeach; ?>
                                                        </tbody>
                                                    </table>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- end card -->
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



    <script>
        $(document).ready(function() {
    $('#saveAuditorAppointment').click(function() {
    let formData = new FormData();

    formData.append('cm_id', $('#clientNickOption').val());
    formData.append('am_id', $('#am_id').val());
    formData.append('eau_firm_name', $('#eau_firm_name').val());
    formData.append('am_px_id', $('#am_px_id').val());
    formData.append('adj_date_of_app', $('#adj_date_of_app').val());
    formData.append('eau_auth', $('#eau_auth').val());
    formData.append('eau_app_type', $('#eau_app_type').val());
    formData.append('eau_app_for', $('#eau_app_for').val());
    formData.append('eau_from', $('#eau_from').val());
    formData.append('eau_to', $('#eau_to').val());
    
    $.ajax({
        url: "<?= base_url('/auditorAppointmentSave') ?>",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            console.log(response);
            if (response.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: response.message,
                    confirmButtonText: 'OK'
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.message || 'Unexpected error occurred.',
                    confirmButtonText: 'OK'
                });
            }
        },
        error: function(xhr) {
            let errorMsg = 'Something went wrong';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMsg = xhr.responseJSON.message;
            } else if (xhr.responseText) {
                errorMsg = xhr.responseText;
            }

            Swal.fire({
                icon: 'error',
                title: 'Server Error',
                text: errorMsg,
                confirmButtonText: 'OK'
            });
        }
    });
});


            $(document).on('click', '.delete-auditor', function(e) {
                e.preventDefault();
                const recordId = $(this).data('id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '<?= base_url('deleteAuditor') ?>',
                            type: 'POST',
                            data: {
                                id: recordId
                            },
                            dataType: 'json',
                            beforeSend: function() {
                                // Show loading indicator
                                $('.delete-auth-capital').html('<span class="spinner-border spinner-border-sm" role="status"></span>');
                            },
                            success: function(response) {
                                if (response.status === 'success') {
                                    Swal.fire(
                                        'Deleted!',
                                        response.message,
                                        'success'
                                    ).then(() => {
                                        // Refresh the table or remove the row
                                        location.reload(); // Simple reload
                                        // OR for better UX:
                                        // $('#authCapitalTable').DataTable().ajax.reload();
                                    });
                                } else {
                                    Swal.fire(
                                        'Error!',
                                        response.message || 'Failed to delete record',
                                        'error'
                                    );
                                }
                            },
                            error: function(xhr) {
                                Swal.fire(
                                    'Error!',
                                    'Something went wrong. Please try again.',
                                    'error'
                                );
                            }
                        });
                    }
                });
            });

        });


        function checkRequiredFields() {
            const firmName = $('#eau_firm_name').val().trim(); // <select>
            const ownerName = $('#am_px_id').val().trim(); // <input>
            const appointmentDate = $('#adj_date_of_app').val().trim(); // <input type="date">

            if (firmName !== '' && ownerName !== '' && appointmentDate !== '') {
                $('#errorAuditorAlert').addClass('d-none').html('');
            }
        }

        // ✅ Bind to both input and select elements
        $('#eau_firm_name, #am_px_id, #adj_date_of_app').on('input change', function() {
            checkRequiredFields();
        });


        function checkRequiredFields() {
            let allFilled = true;

            $('.required-field').each(function() {
                if ($(this).val().trim() === '') {
                    allFilled = false;
                    return false; // exit loop
                }
            });

            if (allFilled) {
                $('#errorAuditorAlert').addClass('d-none').html('');
            }
        }

        $('.required-field').on('input change', function() {
            checkRequiredFields();
        });


        $(document).on('click', '.deleteAuditorAppoinment', function(e) {
            e.preventDefault();
            const recordId = $(this).data('id');
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= base_url('deleteAuditorAppoinment') ?>',
                        type: 'POST',
                        data: {
                            id: recordId
                        },
                        dataType: 'json',
                        beforeSend: function() {
                            // Show loading indicator
                            $('.delete-auth-capital').html('<span class="spinner-border spinner-border-sm" role="status"></span>');
                        },
                        success: function(response) {
                            if (response.status === 'success') {
                                Swal.fire(
                                    'Deleted!',
                                    response.message,
                                    'success'
                                ).then(() => {
                                    // Refresh the table or remove the row
                                    location.reload(); // Simple reload
                                    // OR for better UX:
                                    // $('#authCapitalTable').DataTable().ajax.reload();
                                });
                            } else {
                                Swal.fire(
                                    'Error!',
                                    response.message || 'Failed to delete record',
                                    'error'
                                );
                            }
                        },
                        error: function(xhr) {
                            Swal.fire(
                                'Error!',
                                'Something went wrong. Please try again.',
                                'error'
                            );
                        }
                    });
                }
            });
        });

// === DIRECTOR DOCUMENT UPLOAD MODULE ===

 // Upload Document

    let allFiles = [];
    let currentUploadType = "";

    // --- On Page Load ---
    document.addEventListener("DOMContentLoaded", function() {
      const uploadModal = document.getElementById("uploadModal");
      const fileInput = document.getElementById("fileUpload");
      const fileList = document.getElementById("fileList");

      uploadModal.addEventListener("hidden.bs.modal", resetUploadModal);

      fileInput.addEventListener("change", () => {
        addFiles(Array.from(fileInput.files));
        fileInput.value = "";
      });

      document.addEventListener("paste", function(event) {
        const items = (event.clipboardData || window.clipboardData).items;
        const pastedFiles = [];
        for (const item of items) {
          if (item.type.indexOf("image") !== -1) {
            const file = item.getAsFile();
            if (file) pastedFiles.push(file);
          }
        }
        if (pastedFiles.length > 0) addFiles(pastedFiles);
      });
    });

    function addFiles(newFiles) {
      const existingFileNames = allFiles.map(f => f.name);
      newFiles.forEach(file => {
        if (!existingFileNames.includes(file.name)) allFiles.push(file);
      });
      renderFileList();
    }

    function renderFileList() {
      const fileList = document.querySelectorAll('#fileList'); // Use '.file-list' if multiple containers

      fileList.forEach(container => {
        container.innerHTML = "";

        if (allFiles.length > 0) {
          const selectAllHtml = `
        <div class="form-check mb-2">
          <input class="form-check-input select-all" type="checkbox" onchange="toggleSelectAllFiles(this)">
          <label class="form-check-label">Select All</label>
        </div>`;
          container.insertAdjacentHTML("beforeend", selectAllHtml);

          allFiles.forEach((file, index) => {
            const fileSize = (file.size / 1024).toFixed(0) + " KB";
            const fileIcon = getFilesIcon(file.name);
            const shortFileName = truncateFileName(file.name, 10);
            const fileURL = URL.createObjectURL(file);

            const fileHtml = `
          <div class="file-item mb-2 p-2 border rounded bg-light">
            <div class="d-flex align-items-center">
              <input type="checkbox" class="file-select-checkbox me-2"
                data-file-index="${index}"
                data-file-url="${fileURL}"
                data-file-name="${file.name}">
              <i class="${fileIcon}" style="font-size: 20px; margin-right: 10px;"></i>
              <a href="${fileURL}" target="_blank" style="color: gray;">${shortFileName}</a>
            </div>
            <div class="file-actions float-end gap-2">
              <button type="button" class="btn btn-light btn-sm" title="Preview" onclick="previewFile(${index})">
                <i class="bx bx-show icon_size"></i>
              </button>
              <a href="${fileURL}" download="${file.name}" class="btn btn-light btn-sm" title="Download">
                <i class="bx bx-download icon_size"></i>
              </a>
              <button type="button" class="btn btn-light btn-sm" title="Remove" onclick="removeNewFile(${index})">
                <i class="bx bx-trash-alt icon_size"></i>
              </button>
            </div>
          </div>`;
            container.insertAdjacentHTML("beforeend", fileHtml);
            $('#hide_button').css('display', 'block');
          });

        } else {
          container.insertAdjacentHTML("beforeend", `<div class="text-muted">No files selected.</div>`);
        }
      });

      // Toggle buttons based on files
      if (allFiles.length === 0) {
        $('#showNewButton').removeClass('d-block').addClass('d-none');
        $('#showNewButtonss').removeClass('d-block').addClass('d-none');

      } else {
        $('#showNewButton').removeClass('d-none').addClass('d-block');
        $('#showNewButtonss').removeClass('d-none').addClass('d-block');
      }
    }

    function deleteNewFileAll() {
      if (allFiles.length === 0) return;

      Swal.fire({
        title: 'Are you sure?',
        text: "This will remove all selected files.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete all',
        cancelButtonText: 'Cancel'
      }).then((result) => {
        if (result.isConfirmed) {
          allFiles.length = 0;
          renderFileList();
          Swal.fire('Deleted!', 'All files have been removed.', 'success');
        }
      });
    }



    function truncateFileName(name, maxLength) {
      if (name.length <= maxLength) return name;
      const ext = name.split('.').pop();
      const base = name.substring(0, name.length - ext.length - 1);
      return base.substring(0, maxLength) + '...' + ext;
    }

    function getFilesIcon(fileName) {
      const ext = fileName.split('.').pop().toLowerCase();
      if (["jpg", "jpeg", "png", "gif"].includes(ext)) return "bx bxs-file-image";
      if (["pdf"].includes(ext)) return "bx bxs-file-pdf";
      if (["doc", "docx"].includes(ext)) return "bx bxs-file-doc";
      return "bx bxs-file";
    }

    function previewFile(index) {
      const file = allFiles[index];
      if (file) window.open(URL.createObjectURL(file), '_blank');
    }

    function removeNewFile(index) {
      allFiles.splice(index, 1);
      renderFileList();
    }



    function handleUploadButtonClick(docType) {
      currentUploadType = docType;
      document.getElementById('docUploadName').innerText = {
        'aud_challan': 'Auditor Challan',
        'aud_doc': 'Copy of Doc',
      } [docType] || 'Document Upload';

      const aud = $('#aud_txn_id').val();

      $('#hide_button').css('display', 'none');

      loadFileList(aud, docType);
      const uploadModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('uploadModal'));
      uploadModal.show();
    }

    function uploadDoc() {
      const aud = $('#aud_txn_id').val();

      if (aud) {
        
        if (!aud || allFiles.length === 0) {
          Swal.fire('No files', 'Please select at least one file and ensure Auditor ID is filled.', 'warning');
          return;
        }

        $('#uploadLoader').show();
        const formData = new FormData();
        formData.append('uploadDocType', currentUploadType);
        formData.append('aud', aud);
        allFiles.forEach(file => formData.append('uploadDocFile[]', file));

        $.ajax({
          url: '/uploadDocFileUpdateAuditor',
          type: 'POST',
          data: formData,
          contentType: false,
          processData: false,
          success: function(response) {
            if (response.success) {
              Swal.fire('Uploaded', 'Files uploaded successfully.', 'success');
              resetUploadModal();
              $('#uploadLoader').hide();
              loadFileList($('#aud_txn_id').val(), currentUploadType);

              bootstrap.Modal.getInstance(document.getElementById('uploadModal')).hide();
            } else {
              Swal.fire('Error', response.message, 'error');
            }
          },
          error: function(xhr) {
            Swal.fire('Error', xhr.responseText || 'Upload failed.', 'error');
          }
        });
      } else {

        if (allFiles.length === 0) {
          Swal.fire('No files', 'Please select at least one file and ensure Auditor ID is filled.', 'warning');
          return;
        }
             $('#uploadLoader').show();
        const formData = new FormData();
        formData.append('uploadDocType', currentUploadType);
        formData.append('aud', aud);
        allFiles.forEach(file => formData.append('uploadDocFile[]', file));

        $.ajax({
          url: '/uploadDocFileNewAuditor',
          type: 'POST',
          data: formData,
          contentType: false,
          processData: false,
          success: function(response) {
            if (response.success) {
              Swal.fire('Uploaded', 'Files uploaded and session saved successfully.', 'success');
              resetUploadModal();
              $('#uploadLoader').hide();
              loadFileList($('#aud_txn_id').val(), currentUploadType);

              bootstrap.Modal.getInstance(document.getElementById('uploadModal')).hide();
            } else {
              Swal.fire('Error', response.message, 'error');
            }
          },
          error: function(xhr) {
            Swal.fire('Error', xhr.responseText || 'Upload failed.', 'error');
          }
        });
        }

   
      }

    

    function resetUploadModal() {
      document.getElementById("fileUpload").value = "";
      document.getElementById("fileList").innerHTML = "";
      allFiles = [];
      currentUploadType = "";
    }

    function loadFileList(aud, docType, callback) {
      const fileListContainer = document.getElementById('fileListUpload');
      const uploadBtn = document.getElementById('fileSecond');

      if (!fileListContainer || !uploadBtn) {
        console.warn('Required elements not found in DOM.');
        return;
      }

      fileListContainer.innerHTML = "";

      $.ajax({
        url: "/fetchUploadedFilesAuditor",
        type: "POST",
        dataType: "json",
        data: {
          aud: aud,
          docType: docType,
        },
        success: function(response) {
          const fileList = response?.files || [];
          const hasFiles = fileList.length > 0;

          uploadBtn.textContent = hasFiles ? 'Attach Now' : 'Attach Now';

          if (hasFiles) {
            const selectAllHtml = `
          <div class="form-check mb-2">
            <input class="form-check-input select-all" type="checkbox" onchange="toggleSelectAllFiles1(this)">
            <label class="form-check-label">Select All</label>
          </div>`;
            fileListContainer.insertAdjacentHTML("beforeend", selectAllHtml);

            fileList.forEach(file => {
              const fileName = file.name || 'Unnamed';
              const fileUrl = file.url || '#';
              const fileId = file.id || '';
              const fileIcon = getFilesIcon(fileName);
              const shortFileName = truncateFileName(fileName, 10);

              const fileHtml = `
            <div class="file-item mb-2 p-2 border rounded bg-light">
              <div class="d-flex align-items-center">
                <input type="checkbox" class="file-checkbox1 me-2"
                  data-file-id="${fileId}"
                  data-file-url="${fileUrl}"
                  data-file-name="${fileName}"
                  data-file-type="${docType}"
                  data-file-aud="${aud}">
                <i class="${fileIcon}" style="font-size: 20px; margin-right: 10px;"></i>
                <a href="${fileUrl}" target="_blank" style="color: gray;">${shortFileName}</a>
              </div>
              <div class="file-actions d-flex gap-2 mt-2">
                <button type="button" class="btn btn-light btn-sm" title="Preview" onclick="previewFileDirect('${fileUrl}')">
                  <i class="bx bx-show icon_size"></i>
                </button>
                <a href="${fileUrl}" download="${fileName}" class="btn btn-light btn-sm" title="Download">
                  <i class="bx bx-download icon_size"></i>
                </a>
                <button type="button" class="btn btn-light btn-sm" title="Delete" onclick="deleteUploadedFile('${fileId}', '${aud}', '${docType}')">
                  <i class="bx bx-trash-alt icon_size"></i>
                </button>
              </div>
            </div>`;

              fileListContainer.insertAdjacentHTML("beforeend", fileHtml);
            });

            document.getElementById('showOldButton').classList.remove('d-none');
            document.getElementById('showOldButton').classList.add('d-block');
          } else {
            fileListContainer.insertAdjacentHTML("beforeend", '<div class="text-muted">No files uploaded.</div>');
            document.getElementById('showOldButton').classList.remove('d-block');
            document.getElementById('showOldButton').classList.add('d-none');
          }

          if (typeof callback === 'function') {
            callback();
          }
        },
        error: function(xhr, status, error) {
          console.error("Failed to load files:", error, xhr.responseText);
          fileListContainer.innerHTML = '<div class="text-danger">Failed to load uploaded files.</div>';
          uploadBtn.textContent = 'Upload Files';
        }
      });
    }

    function toggleSelectAllFiles(source) {
      const container = source.closest('.file-list') || document;
      const checkboxes = container.querySelectorAll('.file-select-checkbox');
      checkboxes.forEach(cb => cb.checked = source.checked);
    }


    function toggleSelectAllFiles1(checkbox) {
      const checkboxes = document.querySelectorAll('.file-checkbox1');
      checkboxes.forEach(cb => cb.checked = checkbox.checked);
    }


    function deleteSelectedFiles1() {
      const checkboxes = document.querySelectorAll(".file-checkbox1:checked");
      if (checkboxes.length === 0) {
        Swal.fire("Please select at least one file to delete.");
        return;
      }

      const fileIds = [];
      let aud = null;
      let docType = null;

      checkboxes.forEach((checkbox) => {
        fileIds.push(checkbox.getAttribute("data-file-id"));
        if (!aud) aud = checkbox.getAttribute("data-file-aud");
        if (!docType) docType = checkbox.getAttribute("data-file-type");
      });

      deleteUploadedFile(fileIds, aud, docType);
    }


    function previewFileDirect(fileUrl) {
      if (fileUrl) {
        window.open(fileUrl, '_blank');
      } else {
        Swal.fire('Error', 'File URL is not available.', 'error');
      }
    }


    const deleteUploadedFileUrl = "<?= base_url('/deleteUploadedFilesAuditor') ?>";



    function deleteUploadedFile(fileIds, aud, docType) {
      if (!Array.isArray(fileIds)) {
        fileIds = [fileIds];
      }

      console.log("Sending fileIds:", fileIds);

      Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to recover this file!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
      }).then((result) => {
        if (result.isConfirmed) {
          $.ajax({
            url: deleteUploadedFileUrl,
            type: "POST",
            data: {
              fileIds: fileIds,
              aud: aud,
              docType: docType
            },
            traditional: true,
            dataType: 'json',
            success: function(response) {
              if (response.success) {
                Swal.fire('Deleted!', response.message || 'File(s) deleted.', 'success').then(() => {
                  location.reload();
                });
              } else {
                Swal.fire('Error!', response.message || 'Failed to delete file(s).', 'error');
              }
            },
            error: function(xhr) {
              Swal.fire({
                icon: 'error',
                title: 'Server Error',
                html: `<pre>${xhr.responseText}</pre>`,
                customClass: {
                  popup: 'text-start'
                }
              });
            }
          });
        }
      });
    }



    function deleteSelectedFiles() {
      const checkboxes = document.querySelectorAll(".file-checkbox1:checked");

      if (checkboxes.length === 0) {
        Swal.fire("Please select at least one file to delete.");
        return;
      }

      Swal.fire({
        title: "Are you sure?",
        text: "Selected files will be deleted permanently.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, delete!",
        cancelButtonText: "Cancel"
      }).then((result) => {
        if (!result.isConfirmed) return;

        const fileIds = [];
        let docType = "";
        let aud = "";

        checkboxes.forEach((checkbox, index) => {
          fileIds.push(checkbox.getAttribute("data-file-id"));
          if (index === 0) {
            docType = checkbox.getAttribute("data-file-type");
            aud = checkbox.getAttribute("data-file-aud");
          }
        });

        if (!fileIds.length || !docType || !aud) {
          Swal.fire("Error", "Missing file info. Please try again.", "error");
          return;
        }

        $.ajax({
          url: "/deleteUploadedFilesAuditor",
          type: "POST",
          data: {
            'fileIds[]': fileIds,
            aud: aud,
            docType: docType
          },
          traditional: true,
          success: function(response) {
            if (response.success) {
              checkboxes.forEach((checkbox) => {
                const fileItem = checkbox.closest(".file-item");
                if (fileItem) fileItem.remove();
              });
              Swal.fire("Deleted!", response.message, "success");
            } else {
              Swal.fire("Error", response.message, "error");
            }
          },
          error: function(xhr) {
            Swal.fire("Server Error", xhr.responseText || "An error occurred.", "error");
          }
        });
      });
    }




    function downloadSelectedFiles() {
      const selectedFiles = [];

      $('.file-checkbox1:checked').each(function() {
        selectedFiles.push({
          fileName: $(this).data('file-name'),
          filePath: $(this).data('file-url')
        });
      });

      if (selectedFiles.length === 0) {
        Swal.fire('No files selected!', 'Please select at least one file.', 'warning');
        return;
      }

      $.ajax({
        url: '/createZipFromFilesAuditor',
        method: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({
          files: selectedFiles
        }),
        success: function(response) {
          if (response.success && response.file) {
            const downloadUrl = `/serveZip/${encodeURIComponent(response.file)}`;
            window.location.href = downloadUrl;
          } else {
            Swal.fire('Error', response.message || 'Failed to create ZIP.', 'error');
          }
        },
        error: function(xhr) {
          Swal.fire('Error', xhr.responseText || 'Server error.', 'error');
        }
      });
    }

// === End of Module ===












    </script>

    <?= $this->endSection() ?>