<style>
  .upload-section {
    border: 2px dashed #0d6efd;
    padding: 40px;
    border-radius: 10px;
    text-align: center;
    cursor: pointer;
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

  .try {
    width: 400px;
    height: 150px;
    padding-left: 10px;
    padding-right: 10px;
    /*    background-color: #eaeaea4e;*/
  }
</style>


<!-- Button to open modal -->


<!-- Modal Structure -->
<div class="modal fade mt-5" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
  <form>
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title" id="uploadModalLabel">Upload Doc For <?= session()->get('selected_company_name'); ?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <div id="showModal">

          </div>
          <div id="uploadFile">

            <!-- First screen Upload -->
            <div id="upload-first-screen" class="text-center">
              <div class="upload-section w-50 mx-auto row">
                <div class="col-md-12">
                  <i class="bi bi-cloud-arrow-up" style="font-size: 40px; color: #0d6efd;"></i>
                </div>
                <div class="col-md-12">
                  <p class="mt-3 mb-2">Drag-drop / Paste Image from web (Ctrl+V)<br>or Attach from your computer</p>
                </div>

                <input type="file" id="fileUploadFirst" multiple class="form-control d-none" />
                <div class="col-md-12">
                  <button type="button" id="fileFirst" class="btn btn-primary upload-button" onclick="document.getElementById('fileUploadFirst').click()">Upload More Files</button>
                </div>
              </div>

            </div>

            <!-- Full Upload Area -->
            <div id="full-upload-section" class="row">
              <!-- File List Section -->
              <div class="col-md-6 p-2">
                <p id="uploadedFile" class="text-muted">Already Uploaded File</p><br>
                <br>

                <div class="table-responsive table-card mb-2  try" id="fileListUpload">

                </div>
                <div id="showOldButton" class="d-flex float-end gap-2 d-none">
                  <button type="button" id="delete-selected-btn1" class="btn btn-danger" title="Delete">Delete Selected</button>
                  <button type="button" class="btn btn-success" onclick="downloadSelectedFiles()">Download Selected</button>


                </div><br><br>


                <p class="text-muted mt-4">Upload New File</p><br>

                <div class="table-responsive table-card  mb-2 try" id="fileList">

                </div>
                <div id="showNewButton" class="d-flex float-end gap-2 d-none">
                  <button type="button" id="delete-selected-btn" class="btn btn-danger" title="Delete">Delete Selected</button>
                  <button type="button" id="attachFile" class="btn btn-success" onclick="uploadDoc()">Upload Now</button>

                  <button type="button" class="btn btn-success d-none" onclick="downloadSelectedNewFiles()">Download Selected </button>

                </div>
              </div>
              <br>
              <div class="col-md-1 d-flex justify-content-center">
                <div style="width:1px; background-color:#dee2e6; height:100%;"></div>
              </div>
              <!-- Upload Box Section -->
              <div class="col-md-5 d-flex align-items-center">
                <div class="upload-section w-100 row">
                  <div class="col-md-12">
                    <i class="bi bi-cloud-arrow-up" style="font-size: 40px; color: #0d6efd;"></i>
                  </div><br>
                  <div class="col-md-12">
                    <p class="mt-3 mb-2">Drag-drop / Paste Image from web (Ctrl+V)<br>or Upload File / Files from your computer</p>
                    <input type="file" id="fileUpload" multiple class="form-control d-none" />
                  </div><br>
                  <div class="col-md-12">
                    <button type="button" id="fileSecond" class="btn btn-primary upload-button" onclick="document.getElementById('fileUpload').click()">Upload Files</button>
                  </div>

                  <div id="uploadLoader" class="mt-3" style="display: none;">
                    <div class="spinner-border text-primary" role="status"></div>
                  </div>
                </div>
              </div>

            </div>

          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>

      </div>
    </div>
  </form>
</div>
<script>
  $(document).ready(function() {
    $("#delete-selected-btn").on("click", deleteSelectedFiles);
    $("#delete-selected-btn1").on("click", deleteSelectedFiles1);

    // Hide showNewButton when modal opens
    $('#uploadModal').on('show.bs.modal', function (e) {
      $('#showNewButton').addClass('d-none');
    });
  });
</script>


<!-- Your JS -->