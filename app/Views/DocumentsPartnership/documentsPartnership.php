 <?= $this->extend('partials/main') ?>

<?= $this->section('content') ?>
<style>
    .upload-section {
      border: 2px dashed #0d6efd;
      padding: 40px;
      border-radius: 10px;
      text-align: center;
      cursor: pointer;
      transition: background-color 0.3s, border-color 0.3s;
    }
    .upload-section.dragover {
      background-color: #e7f1ff;
      border-color: #0a58ca;
    }
    .file-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px;
      border: 1px solid #eee;
      border-radius: 5px;
      margin-bottom: 10px;
      background: #f9f9f9;
      position: relative;
    }
    .file-info {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .file-actions button, .file-actions a {
      margin-left: 5px;
    }
    .icon_size {
      font-size: 15px;
    }
  </style>

 <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main_background_color extra_margin_main_content_show_all_client">

      <div class="page-content">
        <div class="container-fluid">

          <div class="row ">
            <div class="col">
              <div class="h-100">

                 <div class="col-md-12 d-flex bg-white mb-3 align-items-center px-4">

                            <div class="col-md-4">
                                <h6><a style="color: #303651;" href="<?= base_url("/#") ?>">Quick Client</a> / Document Partnership </h6>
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
                      <div class="card-header">
                        <h5>Add Documents</h5>
                      </div>
                      <div class="card-body">

                        <div class="row align-items-center">
                          <div class="col-md-2">
                            <label for="date" class="form-label"><strong>Date</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="date" class="input_color form-control" id="date" name="date" placeholder="">
                          </div>
                          <div class="col-md-2">
                            <label class="form-label mb-0"><strong>Department</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="text" class="input_color form-control" id="department" name="department" placeholder="Enter Department">
                          </div>
                        </div>

                        <div class="row align-items-center">
                          <div class="col-md-2">
                            <label for="" class="form-label"><strong>Section</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="text" class="input_color form-control" id="section" name="section" placeholder="Enter Section">
                          </div>
                          <div class="col-md-2">
                            <label class="form-label mb-0"><strong>Name of Document</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="text" class="input_color form-control" id="name_of_doc" name="name_of_doc" 
                            placeholder="Enter Name of Document">
                          </div>
                        </div>

                        <div class="row align-items-center">
                          <div class="col-md-2">
                            <label for="" class="form-label"><strong>Comments</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="text" class="input_color form-control" id="comments" name="comments" 
                              placeholder="Enter Comments">
                          </div>
                          <div class="col-md-2">
                            <label class="form-label mb-0"><strong>Copy of Documents</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="hidden" id="llp_d_id" value=""> <!-- or set value dynamically -->

                            <!-- Button to open modal -->
                             <button type="button" class="btn btn-primary w-50" id="btnUploadDoc"><img width="20px" src="<?= base_url(); ?>assets/images/up.png" alt=""></button>

                        </div>

                      </div>
                      <div class="card-footer mt-3">
                        <div class="text-center">
                          <button type="button" onclick="saveDocuments()" class="btn btn-primary">Save</button>
                         <!--  <button type="button" class="btn btn-ghost-danger" data-bs-dismiss="modal">Cancel</button> -->
                        </div>
                      </div>
                    </div>
                  </div>
                </div>


                <div class="row">
                  <div class="col-lg-12">
                    <div class="card p-3">
                      <div class="card-header">
                        <h5>List of Documents</h5>
                      </div>
                      <div class="card-body">
                        <div class="table-responsive table-card">
                          <table class="table align-middle table-nowrap" id="customerTable">
                            <thead class="table-light">
                              <tr>
                                <th>Date</th>
                                <th>Department</th>
                                <th >Section</th>
                                <th >Name of Document</th>
                                <th >Comments</th>
                                <th >Action</th>
                              </tr>
                            </thead>
                            <tbody class="list form-check-all">
                              <?php foreach ($docData as $data): ?>
                              <tr class="whitw_row">
                                <td class="id" style="display:none;"><a href="javascript:void(0);"
                                    class="fw-medium link-primary">#VZ2101</a></td>
                                <td><?= esc($data['llp_doc_date']) ?></td>
                                <td ><?= esc($data['llp_doc_department']) ?></td>
                                <td ><?= esc($data['llp_doc_section']) ?></td>
                                <td ><?= esc($data['llp_doc_name_of_doc']) ?></td>
                                <td ><?= esc($data['llp_doc_comments']) ?></td>
                                
                              <td>
                                <div class="dropdown">
            <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown" aria-expanded="false">
                <img width="30px" src="assets/images/menu.png" alt="">
            </a>

            <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                <li>
                    <a class="dropdown-item" href="<?= base_url('editDocument/' . $data['llp_doc_id']) ?>">Edit</a>
                </li>
                <li>
                  <button type="button" onclick="deleteDocuments(<?= esc($data['llp_doc_id']) ?>)" class="dropdown-item">Delete</button>
                </li>
            </ul>
        </div>
                              </td>
                               
        
                              </tr>
                               <?php endforeach; ?>

                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                

<!-- Modal Structure -->
<div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title" id="uploadModalLabel">Upload Documents</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">

        <!-- First screen Upload -->
        <div id="upload-first-screen" class="text-center">
          <div class="upload-section w-50 mx-auto" id="first-upload-drop-area">
            <i class="bi bi-cloud-arrow-up" style="font-size: 40px; color: #0d6efd;"></i>
            <p class="mt-3 mb-2">Drag-drop / Paste Image from web (Ctrl+V)<br>or Attach from your computer</p>
            <input type="file" id="fileUploadFirst" multiple class="form-control d-none" />
            <button class="btn btn-primary upload-button" onclick="document.getElementById('fileUploadFirst').click()">Upload Files</button>
          </div>
        </div>

        <!-- Full Upload Area -->
        <div id="full-upload-section" class="row d-none">
          <!-- File List Section -->
          <div class="col-md-7" style="overflow-y: scroll; height: 300px;">
            <h5>Files</h5>
            <div id="fileList"></div>
          </div>

          <!-- Upload Box Section -->
          <div class="col-md-5 d-flex align-items-center">
            <div class="upload-section w-100" id="second-upload-drop-area">
              <i class="bi bi-cloud-arrow-up" style="font-size: 40px; color: #0d6efd;"></i>
              <p class="mt-3 mb-2">Drag-drop / Paste Image from web (Ctrl+V)<br>or Attach from your computer</p>
              <input type="file" id="fileUpload" multiple class="form-control d-none" />
              <button class="btn btn-primary upload-button" onclick="document.getElementById('fileUpload').click()">Upload Files</button>
            </div>
          </div>
        </div>
        
      </div>

      <div class="modal-footer">
        <button id="btnAttachFiles" class="btn btn-primary">Save</button>

        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>

    </div>
  </div>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('assets/libs/choices.js/public/assets/scripts/choices.min.js') ?>"></script>

<!-- Upload Logic -->



<script type="text/javascript">
 function saveDocuments() {
  const date = $('#date').val(); 
  const department = $('#department').val();
  const section = $('#section').val();
  const nameOfDoc = $('#name_of_doc').val();
  const comments = $('#comments').val();

  $.ajax({
    url: "<?= site_url('/saveDocument') ?>",
    type: "POST",
    data: {
      date: date,
      department: department,
     section: section,
      nameOfDoc: nameOfDoc,
      comments: comments
    },
    success: function(response) {
      if (response.success) {
        Swal.fire({
          icon: 'success',
          title: 'Saved!',
          text: response.message || 'Documents Saved Successfully.',
          timer: 1500,
          showConfirmButton: false
        }).then(() => {
          location.reload();
        });
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Error!',
          text: response.message || 'Failed to save document.',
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


function deleteDocuments(docId) {


    Swal.fire({
      title: 'Are you sure?',
      text: "This will Permanently Delete the Documents LLP.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: "<?php echo site_url('/deleteDocument') ?>",
          type: "POST",
          data: {
            docId: docId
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
<script>


document.getElementById("btnUploadDoc").addEventListener("click", function () {
    const llpId = document.getElementById("llp_d_id").value;

    if (!llpId || llpId.trim() === "") {
        Swal.fire("Please create record", "Create LLP entry before uploading documents.", "warning");
        return;
    }

    // Open modal manually
    const modalInstance = new bootstrap.Modal(document.getElementById("uploadModal"));
    modalInstance.show();
});

document.addEventListener("DOMContentLoaded", function () {
    const fileInputFirst = document.getElementById("fileUploadFirst");
    const fileInput = document.getElementById("fileUpload");
    const fileList = document.getElementById("fileList");
    const uploadFirstScreen = document.getElementById("upload-first-screen");
    const fullUploadSection = document.getElementById("full-upload-section");
    const uploadSections = document.querySelectorAll(".upload-section");
    const attachButton = document.getElementById("btnAttachFiles");

    let allFiles = [];

    // Drag and Drop
    uploadSections.forEach(section => {
        section.addEventListener("dragover", (e) => {
            e.preventDefault();
            section.classList.add("dragover");
        });

        section.addEventListener("dragleave", () => {
            section.classList.remove("dragover");
        });

        section.addEventListener("drop", (e) => {
            e.preventDefault();
            section.classList.remove("dragover");
            const droppedFiles = Array.from(e.dataTransfer.files);
            addFiles(droppedFiles);
        });
    });

    // File Input change
    fileInputFirst.addEventListener("change", () => {
        addFiles(Array.from(fileInputFirst.files));
        fileInputFirst.value = '';
    });

    fileInput.addEventListener("change", () => {
        addFiles(Array.from(fileInput.files));
        fileInput.value = '';
    });

    // Paste Event
    document.addEventListener("paste", function (event) {
        const items = (event.clipboardData || window.clipboardData).items;
        const pastedFiles = [];
        for (const item of items) {
            if (item.type.indexOf("image") !== -1) {
                const file = item.getAsFile();
                if (file) pastedFiles.push(file);
            }
        }
        if (pastedFiles.length > 0) {
            addFiles(pastedFiles);
        }
    });

    function addFiles(newFiles) {
        const existingNames = allFiles.map(f => f.name + f.lastModified);
        newFiles.forEach(file => {
            const uniqueId = file.name + file.lastModified;
            if (!existingNames.includes(uniqueId)) {
                allFiles.push(file);
            }
        });
        updateInputFiles();
        renderFileList();
        uploadFirstScreen.classList.add("d-none");
        fullUploadSection.classList.remove("d-none");
    }

    function updateInputFiles() {
        const dt = new DataTransfer();
        allFiles.forEach(file => dt.items.add(file));
        fileInput.files = dt.files;
    }

    function renderFileList() {
        fileList.innerHTML = "";
        allFiles.forEach((file, index) => {
            const fileSize = (file.size / 1024).toFixed(0) + " KB";
            const fileIcon = getFileIcon(file.name);
            const fileURL = URL.createObjectURL(file);

            const div = document.createElement("div");
            div.classList.add("file-item");
            div.innerHTML = `
                <div class="file-info">
                    <i class="${fileIcon}" style="font-size: 24px; color: #0d6efd;"></i>
                    <div>
                        <div>${file.name}</div>
                        <small class="text-muted">${fileSize}</small>
                    </div>
                </div>
                <div class="file-actions">
                    <button class="btn" onclick="previewFile('${fileURL}')"><i class="bx bx-show icon_size"></i></button>
                    <a href="${fileURL}" download="${file.name}" class="btn"><i class="bx bx-download icon_size"></i></a> 
                    <button class="btn" onclick="removeFile(${index}, '${fileURL}')"><i class="bx bx-trash-alt icon_size"></i></button>
                </div>
            `;
            fileList.appendChild(div);
        });
    }

    function getFileIcon(fileName) {
        const ext = fileName.split('.').pop().toLowerCase();
        if (ext === 'pdf') return 'bi bi-file-earmark-pdf-fill';
        if (ext === 'doc' || ext === 'docx') return 'bi bi-file-earmark-word-fill';
        if (ext === 'xls' || ext === 'xlsx') return 'bi bi-file-earmark-excel-fill';
        if (ext === 'ppt' || ext === 'pptx') return 'bi bi-file-earmark-ppt-fill';
        if (['jpg', 'jpeg', 'png', 'gif'].includes(ext)) return 'bi bi-file-earmark-image-fill';
        return 'bi bi-file-earmark-fill';
    }

    window.previewFile = function (url) {
        window.open(url, '_blank');
    };

    window.removeFile = function (index, url) {
        allFiles.splice(index, 1);
        URL.revokeObjectURL(url);
        updateInputFiles();
        renderFileList();
    };

    // ✅ AJAX Upload Handler
    attachButton.addEventListener("click", function () {
        if (allFiles.length === 0) {
            Swal.fire("No files", "Please select or drag-and-drop files first.", "warning");
            return;
        }

        const formData = new FormData();
        allFiles.forEach(file => {
            formData.append("files[]", file);
        });

        // Optional: Add metadata if needed
        // formData.append("client_id", "123");
         formData.append("doc_type", "doc_llp");

        fetch("upload-files-documents", {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === "success") {
                Swal.fire("Success", "Files uploaded successfully!", "success");
                allFiles = [];
                updateInputFiles();
                renderFileList();
                uploadFirstScreen.classList.remove("d-none");
                fullUploadSection.classList.add("d-none");
                location.reload();
            } else {
                Swal.fire("Error", data.message || "Upload failed", "error");
            }
        })
        .catch(err => {
            console.error("Upload Error", err);
            Swal.fire("Error", "Something went wrong during upload", "error");
        });
    });
});
</script>



 <?= $this->endSection() ?>