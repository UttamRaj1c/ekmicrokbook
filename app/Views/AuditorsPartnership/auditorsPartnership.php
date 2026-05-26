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

   .file-actions button,
   .file-actions a {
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

   <div class="page-content">
     <div class="container-fluid">


       <!-- start nav bar 2 -->


       <div class="row ">
         <div class="col">
           <div class="h-100">


             <div class="col-md-12 d-flex bg-white mb-3 align-items-center px-4">

               <div class="col-md-4">
                 <h6><a style="color: #303651;" href="<?= base_url("/clientMasterLLP") ?>">Quick Client</a> / Auditors </h6>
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
                     <h5>Add Auditors</h5>
                   </div>
                   <div class="card-body">

                     <div class="row align-items-center">
                       <div class="col-md-2">
                         <label for="" class="form-label"><strong>Nick Name of Auditor/CS</strong></label>
                       </div>
                       <div class="col-md-3">
                         <select class="extra_class_2" data-choices name="am_id" id="am_id">
                           <option value="">Select Nick Name</option>
                           <?php foreach ($auditorMasterData as $auditor) : ?>
                             <option value="<?= $auditor['am_id']; ?>"
                               data-name="<?= htmlspecialchars($auditor['aud_name']); ?>"
                               data-mail="<?= htmlspecialchars($auditor['aud_mail']); ?>"
                               data-fm="<?= htmlspecialchars($auditor['aud_fm']); ?>">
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
                         <label class="form-label mb-0"><strong>Date of Appointment</strong></label>
                       </div>
                       <div class="col-md-4">
                         <input type="date" class="input_color form-control" id="date_of_app"
                           placeholder="" name="date_of_app">
                       </div>
                     </div>

                     <div class="row align-items-center">
                       <div class="col-md-2">
                         <label for="" class="form-label"><strong>Copy of LLP Form & Challan</strong></label>
                       </div>
                       <div class="col-md-4">
                         <button type="button" class="btn btn-primary w-50" id="btnUploadDoc"><img width="20px" src="<?= base_url(); ?>assets/images/up.png" alt=""></button>
                       </div>
                       <div class="col-md-2">
                         <label class="form-label mb-0"><strong>Copy of Other Docs</strong></label>
                       </div>
                       <div class="col-md-4">
                         <input type="hidden" id="aud_doc_c_id" value=""> <!-- or set value dynamically -->

                         <button type="button" class="btn btn-primary w-50" id="btnUploadDoc"><img width="20px" src="<?= base_url(); ?>assets/images/up.png" alt=""></button>

                       </div>
                     </div>

                   </div>
                   <div class="card-footer">
                     <div class="text-center">
                       <button type="button" onclick="saveAuditor()" class="btn btn-primary">Save</button>
                       <!--  <button type="button" class="btn btn-ghost-danger" data-bs-dismiss="modal">Cancel</button> -->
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

             <div class="row">
               <div class="col-lg-12">
                 <div class="card p-3">
                   <div class="card-header">
                     <h5>List of Auditors</h5>
                   </div>
                   <div class="card-body">
                     <div class="table-responsive table-card">
                       <table class="table align-middle table-nowrap" id="customerTable">
                         <thead class="table-light">
                           <tr>
                             <th>Nick Name of Auditor/CS</th>
                             <th>Name of Firm</th>
                             <th>Name of Auditor</th>
                             <th>Date of Appointment</th>

                             <th>Action</th>
                           </tr>
                         </thead>
                         <tbody class="list form-check-all">
                           <?php foreach ($audData as $data): ?>
                             <tr class="whitw_row">
                               <td class="id" style="display:none;">
                                 <a href="javascript:void(0);" class="fw-medium link-primary"></a>
                               </td>
                               <td><?= esc($data['aud_name']) ?></td>
                               <td><?= esc($data['aud_fm']) ?></td>
                               <td><?= esc($data['aud_name']) ?></td>
                               <td><?= esc($data['llp_date_of_app']) ?></td>


                               <td>
                                 <div class="dropdown">
                                   <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown" aria-expanded="false">
                                     <img width="30px" src="assets/images/menu.png" alt="">
                                   </a>

                                   <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                     <li>
                                       <a class="dropdown-item" href="<?= base_url('editAuditor/' . $data['llp_aud_id']) ?>">Edit</a>
                                     </li>
                                     <li>
                                       <button type="button" onclick="deleteAuditor(<?= esc($data['llp_aud_id']) ?>)" class="dropdown-item">Delete</button>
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

 <script type="text/javascript">
   $(document).ready(function() {

     $('#am_id').change(function() {
       let selectedOption = $(this).find(':selected');

       let name = selectedOption.data('name') || '';

       let fm = selectedOption.data('fm') || '';

       $('#name_of_aud').val(name);

       $('#name_of_firm').val(fm);

     });
   })


   function saveAuditor() {
     const amId = $('#am_id').val();
     const dtOfApp = $('#date_of_app').val();
     const name = $('#name_of_aud').val();
     const firm = $('#name_of_firm').val();

     $.ajax({
       url: "<?= site_url('/saveAuditor') ?>",
       type: "POST",
       data: {
         name: name,
         firm: firm,
         amId: amId,
         dtOfApp: dtOfApp,

       },
       success: function(response) {
         if (response.success) {
           Swal.fire({
             icon: 'success',
             title: 'Saved!',
             text: response.message || 'Auditors LLP Saved successfully.',
             timer: 1500,
             showConfirmButton: false
           }).then(() => {
             location.reload();
           });
         } else {
           Swal.fire({
             icon: 'error',
             title: 'Error!',
             text: response.message || 'Failed to save Auditors.',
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


   function deleteAuditor(audId) {


     Swal.fire({
       title: 'Are you sure?',
       text: "This will Permanently Delete the Auditors LLP.",
       icon: 'warning',
       showCancelButton: true,
       confirmButtonColor: '#3085d6',
       cancelButtonColor: '#d33',
       confirmButtonText: 'Yes, delete it!'
     }).then((result) => {
       if (result.isConfirmed) {
         $.ajax({
           url: "<?php echo site_url('/deleteAuditor') ?>",
           type: "POST",
           data: {
             audId: audId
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
   document.getElementById("btnUploadDoc").addEventListener("click", function() {
     const audId = document.getElementById("aud_doc_c_id").value;

     if (!audId || audId.trim() === "") {
       Swal.fire("Please create record", "Create Auditors Entry After Uploading Documents.", "warning");
       return;
     }

     // Open modal manually
     const modalInstance = new bootstrap.Modal(document.getElementById("uploadModal"));
     modalInstance.show();
   });

   document.addEventListener("DOMContentLoaded", function() {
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
     document.addEventListener("paste", function(event) {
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

     window.previewFile = function(url) {
       window.open(url, '_blank');
     };

     window.removeFile = function(index, url) {
       allFiles.splice(index, 1);
       URL.revokeObjectURL(url);
       updateInputFiles();
       renderFileList();
     };

     // ✅ AJAX Upload Handler
     attachButton.addEventListener("click", function() {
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
       formData.append("doc_type", "aud_challan");

       fetch("upload-files-aud-challan", {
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