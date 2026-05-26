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

 <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main_background_color extra_margin_main_content_show_all_client">
<div id="two-column-menu">
        </div>
      <div class="page-content">
        <div class="container-fluid">
          <div class="row ">
            <div class="col">
              <div class="h-100">

               <div class="col-md-12 d-flex bg-white mb-3 align-items-center px-4">

               <div class="col-md-4">
                 <h6><a style="color: #303651;" href="<?= base_url("/clientMasterLLP") ?>">Quick Client</a> / Auditors</h6>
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
                        <h5>Update Auditors</h5>
                      </div>
                      <div class="card-body">

                        <div class="row align-items-center">
                          <div class="col-md-2">
                            <label for="" class="form-label"><strong>Nick Name of Auditor/CS</strong></label>
                          </div>
                          <div class="col-md-3">
                               <select class="form-control" data-choices name="am_id" id="am_id">
                    <option value="">Select Nick Name</option>
                    <?php foreach ($auditorMasterData as $auditor) : ?>
                        <option value="<?= $auditor['am_id']; ?>" 
                            data-name="<?= htmlspecialchars($auditor['aud_name']); ?>"
                            data-mail="<?= htmlspecialchars($auditor['aud_mail']); ?>"
                            data-fm="<?= htmlspecialchars($auditor['aud_fm']); ?>"
                             <?= (isset($audData['am_id']) && $audData['am_id'] == $auditor['am_id']) ? 'selected' : '' ?>
                            >
                            <?= htmlspecialchars($auditor['aud_name']); ?> - <?= htmlspecialchars($auditor['aud_mail']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                          </div>
                          <div class="col-md-1">
                <button class="btn btn-primary" style="width:100%">
                    <a href="<?= base_url('/auditorAdd'); ?>">Add</a>
                </button>
            </div>
                          <div class="col-md-2">
                            <label class="form-label mb-0"><strong>Name of Firm</strong></label>
                          </div>
                          <div class="col-md-4">
                             <input type="hidden" name="audId" id="audId" value="<?= htmlspecialchars($audData['llp_aud_id']) ?>">
                            <input type="text" class="input_color form-control" id="name_of_firm" placeholder="Enter Name of Firm" name="name_of_firm">
                          </div>
                        </div>

                        <div class="row align-items-center">
                          <div class="col-md-2">
                            <label for="" class="form-label"><strong>Name of Auditor</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="text" class="input_color form-control" id="name_of_aud"
                              placeholder="Enter Name of Auditor" name="name_of_aud">
                          </div>
                          <div class="col-md-2">
                            <label class="form-label"><strong>Date of Appointment</strong></label>
                          </div>
                          <div class="col-md-4">
                            <input type="date" class="input_color form-control" id="date_of_app"
                              placeholder="" value="<?= htmlspecialchars($audData['llp_date_of_app']) ?>" name="date_of_app">
                          </div>
                        </div>

                        <div class="row align-items-center">
                          <div class="col-md-2">
                            <label for="" class="form-label"><strong>Copy of LLP Form & Challan</strong></label>
                          </div>
                          <div class="col-md-4">
                           <button type="button" data-doc-type="aud__doc_challan" class="btn btn-primary w-50 btnUploadDoc"> <img width="20px" src="<?= base_url(); ?>assets/images/up.png" alt=""></button>
                          </div>
                          <div class="col-md-2">
                            <label class="form-label"><strong>Copy of Other Docs</strong></label>
                          </div>
                          <div class="col-md-4">
                            <button type="button" data-doc-type="aud__doc" class="btn btn-primary w-50 btnUploadDoc"><img width="20px" src="<?= base_url(); ?>assets/images/up.png" alt=""></button>
                          </div>
                        </div>

                      </div>
                      <div class="card-footer">
                        <div class="text-center">
                          <button type="button" onclick="updateAuditors()" class="btn btn-primary">Update</button>
                          <!-- <button type="button" class="btn btn-ghost-danger" data-bs-dismiss="modal">Cancel</button> -->
                        </div>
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
  </div>
  <!-- END layout-wrapper -->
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
             <div class="float-end mt-3">
              <button class="btn btn-danger btn-sm" id="btnDeleteSelected">Delete Selected</button>
              <button class="btn btn-primary btn-sm" id="btnDownloadSelected">Download Selected</button>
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
<script src="<?= base_url('assets/libs/choices.js/public/assets/scripts/choices.min.js') ?>"></script>
<script type="text/javascript">


     $(document).ready(function () {
    $('#am_id').change(function () {
        let selectedOption = $(this).find(':selected');

        let name = selectedOption.data('name') || '';
        let fm = selectedOption.data('fm') || '';
       
        $('#name_of_aud').val(name);
        $('#name_of_firm').val(fm);
    });

    // Trigger change on page load if a value is already selected (for edit mode)
    if ($('#am_id').val()) {
        $('#am_id').trigger('change');
    }
});


function updateAuditors() {
  const audId = $('#audId').val();
  const amId = $('#am_id').val();
  const dtOfApp = $('#date_of_app').val();
  const name =    $('#name_of_aud').val();
  const firm =    $('#name_of_firm').val();

  $.ajax({
    url: "<?= site_url('/updateAuditors') ?>", 
    type: "POST",
    data: {
      audId: audId,
     name: name,
      firm: firm,
      amId: amId,
      dtOfApp: dtOfApp,
    },
    success: function(response) {
      if (response.success) {
        Swal.fire({
          icon: 'success',
          title: 'Updated!',
          text: response.message || 'Auditors updated successfully.',
          timer: 1500,
          showConfirmButton: false
        });

        setTimeout(() => {
          window.location.href = "<?= base_url('/auditorsLLP') ?>";
        }, 1600);
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Error!',
          text: response.message || 'Failed to update Auditors.',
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
<!-- use version 0.20.3 -->
<script lang="javascript" src="https://cdn.sheetjs.com/xlsx-0.20.3/package/dist/xlsx.full.min.js"></script>

<script>



let currentDocType = "";
let uploadedFiles = [];
let allFiles = [];

document.addEventListener("DOMContentLoaded", function () {
    const fileInput = document.getElementById("fileUpload");
    const fileList = document.getElementById("fileList");
    const uploadSections = document.querySelectorAll(".upload-section");
    const attachButton = document.getElementById("btnAttachFiles");

    const modalElement = document.getElementById("uploadModal");
    const modalInstance = new bootstrap.Modal(modalElement);

    
    uploadSections.forEach(section => {
        section.addEventListener("dragover", e => {
            e.preventDefault();
            section.classList.add("dragover");
        });
        section.addEventListener("dragleave", () => section.classList.remove("dragover"));
        section.addEventListener("drop", e => {
            e.preventDefault();
            section.classList.remove("dragover");
            addFiles(Array.from(e.dataTransfer.files));
        });
        section.addEventListener("click", () => fileInput.click());
    });

    
    fileInput.addEventListener("change", () => {
        addFiles(Array.from(fileInput.files));
        fileInput.value = '';
    });

    
    document.addEventListener("paste", function (event) {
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

    
    attachButton.addEventListener("click", function () {
        if (allFiles.length === 0) {
            Swal.fire("No files", "Please select or drag-and-drop files first.", "warning");
            return;
        }

        const formData = new FormData();
        const llpId = document.getElementById("audId").value;
        allFiles.forEach(file => formData.append("files[]", file));
        formData.append("aud_id", llpId);
        formData.append("doc_type", currentDocType);

        fetch("<?= base_url('/upload-files-aud-challans') ?>", {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === "success") {
                Swal.fire("Success", "Files uploaded successfully!", "success").then(() => {
                    modalInstance.hide();
                });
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

   
    document.querySelectorAll(".btnUploadDoc").forEach(button => {
        button.addEventListener("click", function () {
            const llpId = document.getElementById("audId").value;

            if (!llpId || llpId.trim() === "") {
                Swal.fire("Please create record", "Create LLP entry before uploading documents.", "warning");
                return;
            }

            currentDocType = this.getAttribute("data-doc-type");

            fetchUploadedFiles(llpId);

            document.getElementById("upload-first-screen").classList.add("d-none");
            document.getElementById("full-upload-section").classList.remove("d-none");

            modalInstance.show();
        });
    });




function previewFile(fileUrl) {
    const fileExt = fileUrl.split('.').pop().toLowerCase();
    const supportedFormats = ['xlsx', 'xls', 'csv'];

    if (supportedFormats.includes(fileExt)) {
        const encodedUrl = encodeURIComponent(fileUrl);
        const viewerUrl = `https://view.officeapps.live.com/op/embed.aspx?src=${encodedUrl}`;

        console.log('Preview URL:', viewerUrl);

        const previewWindow = window.open('', '_blank');
        if (previewWindow) {
            previewWindow.document.write(`
                <!DOCTYPE html>
                <html lang="en">
                <head>
                    <meta charset="UTF-8" />
                    <title>Excel Preview</title>
                    <style>
                        html, body {
                            margin: 0; padding: 0; height: 100%; overflow: hidden;
                        }
                        iframe {
                            width: 100%; height: 100%; border: none;
                        }
                    </style>
                </head>
                <body>
                    <iframe src="${viewerUrl}" allowfullscreen></iframe>
                </body>
                </html>
            `);
            previewWindow.document.close();
        } else {
            alert('Pop-up blocked! Please allow pop-ups for this site.');
        }
    } else {
        window.open(fileUrl, '_blank');
    }
}

window.previewFile = previewFile;


window.removeFile = function (index, url) {
        allFiles.splice(index, 1);
        URL.revokeObjectURL(url);
        updateInputFiles();
        renderFileList();
    };

    window.deleteUploadedFile = function (id) {
        Swal.fire({
            title: "Are you sure?",
            text: "File will be permanently deleted.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it!"
        }).then(result => {
            if (result.isConfirmed) {
                fetch("<?= base_url('/delete-uploaded-aud') ?>", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ id: id })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === "success") {
                        const llpId = document.getElementById("audId").value;
                        fetchUploadedFiles(llpId);
                    } else {
                        Swal.fire("Error", data.message || "Could not delete file", "error");
                    }
                });
            }
        });
    };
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
    document.getElementById("upload-first-screen").classList.add("d-none");
    document.getElementById("full-upload-section").classList.remove("d-none");
}

function updateInputFiles() {
    const dt = new DataTransfer();
    allFiles.forEach(file => dt.items.add(file));
    document.getElementById("fileUpload").files = dt.files;
}

function fetchUploadedFiles(llpId) {
    fetch(`<?= base_url('/get-uploaded-files-aud') ?>?aud_id=${llpId}`)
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

function renderFileList() {
    const fileList = document.getElementById("fileList");
    fileList.innerHTML = "";

    uploadedFiles.forEach(file => {
    const fileIcon = getFileIcon(file.name);
    const div = document.createElement("div");
    div.classList.add("file-item");
    div.innerHTML = `
        <div class="file-info">
            <input type="checkbox" class="file-checkbox" data-id="${file.id}" data-url="${file.url}" data-name="${file.name}" data-type="uploaded" style="margin-right: 10px;">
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
        </div>
    `;
    fileList.appendChild(div);
});

   allFiles.forEach((file, index) => {
    const fileSize = (file.size / 1024).toFixed(0) + " KB";
    const fileIcon = getFileIcon(file.name);
    const fileURL = URL.createObjectURL(file);

    const div = document.createElement("div");
    div.classList.add("file-item");
    div.innerHTML = `
        <div class="file-info">
            <input type="checkbox" class="file-checkbox" data-index="${index}" data-url="${fileURL}" data-name="${file.name}" data-type="new" style="margin-right: 10px;">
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

document.getElementById("btnDeleteSelected").addEventListener("click", function () {
    const checkboxes = document.querySelectorAll(".file-checkbox:checked");
    if (checkboxes.length === 0) {
        Swal.fire("No selection", "Select files to delete.", "warning");
        return;
    }

    Swal.fire({
        title: "Are you sure?",
        text: `You are about to delete ${checkboxes.length} file(s).`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, delete"
    }).then(result => {
        if (!result.isConfirmed) return;

        checkboxes.forEach(cb => {
            const type = cb.getAttribute("data-type");
            if (type === "uploaded") {
                const id = cb.getAttribute("data-id");
                deleteUploadedFile(id);
            } else if (type === "new") {
                const index = parseInt(cb.getAttribute("data-index"));
                const url = cb.getAttribute("data-url");
                allFiles.splice(index, 1);
                URL.revokeObjectURL(url);
            }
        });

        updateInputFiles();
        renderFileList();
    });
});

document.getElementById("btnDownloadSelected").addEventListener("click", function () {
    const checkboxes = document.querySelectorAll(".file-checkbox:checked");
    if (checkboxes.length === 0) {
        Swal.fire("No selection", "Select files to download.", "warning");
        return;
    }

    checkboxes.forEach(cb => {
        const url = cb.getAttribute("data-url");
        const name = cb.getAttribute("data-name");
        const a = document.createElement("a");
        a.href = url;
        a.download = name;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
    });
});



</script>


<script src="<?= base_url('assets/js/app.js') ?>"></script>


  <?= $this->endSection() ?>