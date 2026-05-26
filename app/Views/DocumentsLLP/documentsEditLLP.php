 <?= $this->extend('partials/main') ?>

<?= $this->section('content') ?>
<style type="text/css">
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
                                <h6><a style="color: #303651;" href="<?= base_url("/#") ?>">Quick Client</a> / Documents Edit </h6>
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
                        <h5>Update Documents</h5>
                      </div>
                      <div class="card-body">

                        <div class="row align-items-center">
                          <div class="col-md-2">
                            <label for="date" class="form-label"><strong>Date</strong></label>
                          </div>
                          <div class="col-md-4">
                             <input type="hidden"  id="docId" name="docId" value="<?= esc($docData['llp_doc_id'] ?? '') ?>">
                            <input type="date" class="input_color form-control" id="date" name="date" placeholder="" value="<?= esc($docData['llp_doc_date'] ?? '') ?>">
                          </div>
                          <div class="col-md-2">
                            <label class="form-label mb-0"><strong>Department</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="text" class="input_color form-control" id="department" name="department" value="<?= esc($docData['llp_doc_department'] ?? '') ?>" placeholder="Enter Department">
                          </div>
                        </div>

                        <div class="row align-items-center">
                          <div class="col-md-2">
                            <label for="" class="form-label"><strong>Section</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="text" class="input_color form-control" id="section" name="section" value="<?= esc($docData['llp_doc_section'] ?? '') ?>" placeholder="Enter Section">
                          </div>
                          <div class="col-md-2">
                            <label class="form-label mb-0"><strong>Name of Document</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="text" class="input_color form-control" id="name_of_doc" name="name_of_doc" value="<?= esc($docData['llp_doc_name_of_doc'] ?? '') ?>"
                            placeholder="Enter Name of Document">
                          </div>
                        </div>

                        <div class="row align-items-center">
                          <div class="col-md-2">
                            <label for="" class="form-label"><strong>Comments</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="text" class="input_color form-control" id="comments" name="comments" value="<?= esc($docData['llp_doc_comments'] ?? '') ?>"
                              placeholder="Enter Comments">
                          </div>
                          <div class="col-md-2">
                            <label class="form-label mb-0"><strong>Copy of Documents</strong></label>
                          </div>
                          <div class="col-md-4">
                           <button type="button" class="btn btn-primary w-50" id="btnUploadDoc"><img width="20px" src="<?= base_url(); ?>assets/images/up.png" alt=""></button>
                          </div>
                        </div>

                      </div>
                      <div class="card-footer mt-3">
                        <div class="text-center">
                          <button type="button" onclick="updateDocuments()" class="btn btn-primary">Update</button>
                         <!--  <button type="button" class="btn btn-ghost-danger" data-bs-dismiss="modal">Cancel</button> -->
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div> <!-- end .h-100-->
            </div> <!-- end col -->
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
            <div class="mb-3 float-end">
            <button id="btnDeleteSelected" class="btn btn-danger btn-sm">Delete Selected</button>
             <button id="btnDownloadSelected" class="btn btn-success btn-sm">Download Selected</button>
            </div>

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
        </div>
        <!-- container-fluid -->
      </div>
      <!-- End Page-content -->
    </div>
    <!-- end main content-->
<script src="<?= base_url('assets/libs/choices.js/public/assets/scripts/choices.min.js') ?>"></script>

    <script type="text/javascript">


 

function updateDocuments() 
 {
  const docId = $('#docId').val();
  const date = $('#date').val(); 
  const department = $('#department').val();
  const section = $('#section').val();
  const nameOfDoc = $('#name_of_doc').val();
  const comments = $('#comments').val();

  $.ajax({
    url: "<?= site_url('/updateDocuments') ?>", 
    type: "POST",
    data: {
       docId: docId,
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
          title: 'updated!',
          text: response.message || 'Documents updated successfully.',
          timer: 1500,
          showConfirmButton: false
        });
        setTimeout(() => {
          window.location.href = "<?= base_url('/documentsLLP') ?>";
        }, 1600);
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Error!',
          text: response.message || 'Failed to update Documents LLP.',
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

</script>
<script>

let uploadedFiles = [];
let allFiles = [];

document.addEventListener("DOMContentLoaded", function () {
    const fileInputFirst = document.getElementById("fileUploadFirst");
    const fileInput = document.getElementById("fileUpload");
    const attachButton = document.getElementById("btnAttachFiles");

    const uploadSections = document.querySelectorAll(".upload-section");
    const uploadFirstScreen = document.getElementById("upload-first-screen");
    const fullUploadSection = document.getElementById("full-upload-section");

    const modalElement = document.getElementById("uploadModal");
    const modalInstance = new bootstrap.Modal(modalElement);

    // Drag and Drop
    uploadSections.forEach(section => {
        section.addEventListener("dragover", (e) => {
            e.preventDefault();
            section.classList.add("dragover");
        });
        section.addEventListener("dragleave", () => section.classList.remove("dragover"));
        section.addEventListener("drop", (e) => {
            e.preventDefault();
            section.classList.remove("dragover");
            const droppedFiles = Array.from(e.dataTransfer.files);
            addFiles(droppedFiles);
        });
    });

    // File input change
    fileInputFirst.addEventListener("change", () => {
        addFiles(Array.from(fileInputFirst.files));
        fileInputFirst.value = '';
    });

    fileInput.addEventListener("change", () => {
        addFiles(Array.from(fileInput.files));
        fileInput.value = '';
    });

    // Paste support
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

    // Upload files
    attachButton.addEventListener("click", function () {
        if (allFiles.length === 0) {
            Swal.fire("No files", "Please select or drag-and-drop files first.", "warning");
            return;
        }

        const formData = new FormData();
        const llpId = document.getElementById("docId").value;
        allFiles.forEach(file => formData.append("files[]", file));
        formData.append("llp_doc_id", llpId);
        formData.append("doc_type", "doc_llp");

        fetch("<?= base_url('/upload-files-documents') ?>", {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === "success") {
                Swal.fire("Success", "Files uploaded successfully!", "success").then(() => modalInstance.hide());
                allFiles = [];
                updateInputFiles();
                fetchUploadedFiles(llpId);
            } else {
                Swal.fire("Error", data.message || "Upload failed", "error");
            }
        })
        .catch(err => {
            console.error("Upload Error", err);
            Swal.fire("Error", "Something went wrong during upload", "error");
        });
    });

    // Open modal
    document.getElementById("btnUploadDoc").addEventListener("click", function () {
        const llpId = document.getElementById("docId").value;
        if (!llpId || llpId.trim() === "") {
            Swal.fire("Please create record", "Create LLP entry before uploading documents.", "warning");
            return;
        }

        fetchUploadedFiles(llpId);
        modalInstance.show();
        uploadFirstScreen.classList.add("d-none");
        fullUploadSection.classList.remove("d-none");
    });

    // Delete Selected
    document.getElementById("btnDeleteSelected").addEventListener("click", function () {
        const checkboxes = document.querySelectorAll(".file-checkbox:checked");

        if (checkboxes.length === 0) {
            Swal.fire("Select Files", "Please select files to delete.", "info");
            return;
        }

        Swal.fire({
            title: "Are you sure?",
            text: "Selected files will be deleted.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete them!"
        }).then(result => {
            if (result.isConfirmed) {
                const newFilesToKeep = [];
                checkboxes.forEach(cb => {
                    if (cb.dataset.id) {
                        deleteUploadedFile(cb.dataset.id);
                    } else if (cb.dataset.index) {
                        const idx = parseInt(cb.dataset.index);
                        const file = allFiles[idx];
                        if (file) URL.revokeObjectURL(URL.createObjectURL(file));
                    }
                });

                allFiles = allFiles.filter((_, i) => ![...checkboxes].some(cb => parseInt(cb.dataset.index) === i));
                updateInputFiles();
                renderFileList();
            }
        });
    });

    // Download Selected
    document.getElementById("btnDownloadSelected").addEventListener("click", function () {
        const checkboxes = document.querySelectorAll(".file-checkbox:checked");

        if (checkboxes.length === 0) {
            Swal.fire("Select Files", "Please select files to download.", "info");
            return;
        }

        checkboxes.forEach(cb => {
            if (cb.dataset.id) {
                const file = uploadedFiles.find(f => f.id == cb.dataset.id);
                if (file) {
                    const a = document.createElement("a");
                    a.href = file.url;
                    a.download = file.name;
                    a.style.display = "none";
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                }
            } else if (cb.dataset.index) {
                const index = parseInt(cb.dataset.index);
                const file = allFiles[index];
                if (file) {
                    const url = URL.createObjectURL(file);
                    const a = document.createElement("a");
                    a.href = url;
                    a.download = file.name;
                    a.style.display = "none";
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    URL.revokeObjectURL(url);
                }
            }
        });
    });
});

function fetchUploadedFiles(llpId) {
    fetch(`<?= base_url('/get-uploaded-files-llp-documents') ?>?llp_doc_id=${llpId}`)
        .then(response => response.json())
        .then(data => {
            if (data.status === "success") {
                uploadedFiles = data.files || [];
                renderFileList();
            } else {
                console.error("Fetch failed", data.message);
            }
        })
        .catch(err => {
            console.error("Error fetching uploaded files", err);
        });
}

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
    document.getElementById("upload-first-screen").classList.add("d-none");
    document.getElementById("full-upload-section").classList.remove("d-none");
}

function updateInputFiles() {
    const dt = new DataTransfer();
    allFiles.forEach(file => dt.items.add(file));
    document.getElementById("fileUpload").files = dt.files;
}

function renderFileList() {
    const fileList = document.getElementById("fileList");
    fileList.innerHTML = "";

    // Render uploaded files
    uploadedFiles.forEach(file => {
        const fileIcon = getFileIcon(file.name);
        const div = document.createElement("div");
        div.classList.add("file-item");
        div.innerHTML = `
            <div class="file-info">
                <input type="checkbox" class="file-checkbox" data-id="${file.id}" />
                <i class="${fileIcon}" style="font-size: 24px; color: green;"></i>
                <div>
                    <div>${file.name}</div>
                    <small class="text-muted">Uploaded</small>
                </div>
            </div>
            <div class="file-actions">
                <button class="btn" onclick="previewFile('${file.url}')"><i class="bx bx-show icon_size"></i></button>
                <a href="${file.url}" download="${file.name}" class="btn"><i class="bx bx-download icon_size"></i></a>
                <button class="btn" onclick="deleteUploadedFile(${file.id})"><i class="bx bx-trash-alt icon_size"></i></button>
            </div>`;
        fileList.appendChild(div);
    });

    // Render new files
    allFiles.forEach((file, index) => {
        const fileSize = (file.size / 1024).toFixed(0) + " KB";
        const fileIcon = getFileIcon(file.name);
        const fileURL = URL.createObjectURL(file);

        const div = document.createElement("div");
        div.classList.add("file-item");
        div.innerHTML = `
            <div class="file-info">
                <input type="checkbox" class="file-checkbox" data-index="${index}" />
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
            </div>`;
        fileList.appendChild(div);
    });
}

function removeFile(index, url) {
    allFiles.splice(index, 1);
    URL.revokeObjectURL(url);
    updateInputFiles();
    renderFileList();
}

function deleteUploadedFile(id) {
    fetch("<?= base_url('/delete-uploaded-llp-document') ?>", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ id })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === "success") {
            const llpId = document.getElementById("docId").value;
            fetchUploadedFiles(llpId);
        } else {
            Swal.fire("Error", data.message || "Could not delete file", "error");
        }
    });
}

function previewFile(url) {
    window.open(url, "_blank");
}

function getFileIcon(fileName) {
    const ext = fileName.split('.').pop().toLowerCase();
    if (ext === 'pdf') return 'bi bi-file-earmark-pdf-fill';
    if (['doc', 'docx'].includes(ext)) return 'bi bi-file-earmark-word-fill';
    if (['xls', 'xlsx'].includes(ext)) return 'bi bi-file-earmark-excel-fill';
    if (['ppt', 'pptx'].includes(ext)) return 'bi bi-file-earmark-ppt-fill';
    if (['jpg', 'jpeg', 'png', 'gif'].includes(ext)) return 'bi bi-file-earmark-image-fill';
    return 'bi bi-file-earmark-fill';
}


</script>



 <?= $this->endSection() ?>