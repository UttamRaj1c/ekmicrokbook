<?= $this->extend('partials/main') ?>

<?= $this->section('content') ?>

 <div class="main_background_color">

      <div class="page-content">
       
          <div class="container-fluid">
            <!-- step-wise -->
            <div class="row col-lg-12">
              <div class="col-md-8 col-lg-6 col-xl-12">
                <div class="card">
                  <div class="card-body p-4">
                    <div class="p-2">
                      <div class="card-body p-4">
                        <div class="text-center">
                          <h5 class="text-primary">Add your details</h5>
                          
                        </div>
                        <div class="mt-4">
                          <form id="multiStepForm" class="todoForm">

                            <input type="hidden" id="tasks1" name="tasks1" id="taskData1">
                            <input type="hidden" id="tasks2" name="tasks2" id="taskData2">
                            <input type="hidden" id="tasks3" name="tasks3" id="taskData3">
                            <!-- step-2 -->
                            <div class="step">
                              <div class="row align-items-end">
                                <div class="table-responsive table-card mt-3 mb-1">
                                  <table class="table table-bordered align-middle table-nowrap mb-0" id="customerTable">
                                    <thead class="table-white">
                                      <tr>
                                        <div class="col-lg-12 col-md-12 mb-5">
                                          <button type="button" class="btn btn-primary float-end" data-bs-toggle="modal"
                                            data-bs-target="#composemodal"><i data-feather="plus-circle"
                                              class="icon-xs me-1 icon-dual-light"></i> Add</button>
                                          <h5 class="text-dark">Create Printing Zone Content
                                          </h5>

                                        </div>
                                      </tr><!-- Your dropdown for printing zones -->
                                      <select id="printZoneId" name="print_zone" class="form-control mb-5"><?php foreach ($printZones as $printZone): ?>
                                      <option value="<?= esc($printZone['wmdp_id']) ?>"><?= esc($printZone['wmdp_title']) ?></option>
                                      <?php endforeach; ?></select>
                                      <tr class="">
                                        <th data-sort="">Caption</th>
                                        <th data-sort="">Variable</th>
                                        <th data-sort="">Type</th>
                                        <!-- <th data-sort="">Suggestion</th> -->
                                      </tr>
                                    </thead>
                                    <tbody class="list form-check-all" id="taskList">
                                    
                                    </tbody>
                                  </table>
                                </div>
                              </div>
                            </div>
                            <button type="button" class="btn btn-success mt-5 float-end" onclick="saveZoneContent()">Save</button>
                          </form>
                        </div>
                      </div>
                      
                    </div>
                  </div>
                  <!-- end card body -->
                </div>
                <!-- end card -->
              </div>
            </div>
            <!-- ens-step-wise -->
            <!--end row-->
          </div>
      </div>
      <!-- End Page-content --> 
</div>
 
      <div class="modal fade" id="composemodal" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
          <div class="modal-content">
            <div class="modal-header p-3 bg-light">
              <h5 class="modal-title" id="composemodalTitle">Add Details</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div>
                <div class="mb-3 position-relative">
                  <label for="">Caption</label>
                  <input type="text" class="form-control" id="taskInput1" placeholder=" Enter Caption">
                </div>

                <div class="mb-3 position-relative">
                  <label for="">Variable</label>
                  <input type="text" class="form-control" id="taskInput2" placeholder="Enter Variable">
                </div>

                <div class="mb-3 position-relative">
                  <label for="">Type</label>
                  <select id="taskInput3" class="form-select" data-choices data-choices-sorting="true" >
                    <option value="">Choose...</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <div class="btn-group">
                <button type="button" class="btn btn-success" onclick="addTask()">Save</button>
                <button type="button" class="btn btn-ghost-danger" data-bs-dismiss="modal">Cancel</button>

              </div>
            </div>
          </div>
        </div>
      </div>

    <script>

  
function addTask() {
    let caption = document.getElementById("taskInput1").value.trim();
    let variable = document.getElementById("taskInput2").value.trim();
    let type = document.getElementById("taskInput3").value;

    if (caption === "" || variable === "" || type === "") {
        alert("Please enter valid details!");
        return;
    }

    let taskList = document.querySelector("#customerTable tbody");
    let tr = document.createElement("tr");

    tr.innerHTML = `
        <td><input type="hidden" name="caption[]" value="${caption}" />${caption}</td>
        <td><input type="hidden" name="variable[]" value="${variable}" />${variable}</td>
        <td><input type="hidden" name="type[]" value="${type}" />${type}</td>
    `;

    taskList.appendChild(tr);

    document.getElementById("taskInput1").value = "";
    document.getElementById("taskInput2").value = "";
    document.getElementById("taskInput3").value = "";

    const modalElement = document.getElementById("composemodal");
    let modalInstance = bootstrap.Modal.getInstance(modalElement);
    if (!modalInstance) {
        modalInstance = new bootstrap.Modal(modalElement);
    }
    modalInstance.hide();
}

$(document).ready(function () {
    $('#printZoneId').on('change', function () {
        const printZoneId = $(this).val(); // Get selected value

        if (printZoneId) {
            $.ajax({
                url: '<?= base_url('getPrintZoneData') ?>',
                type: 'POST',
                data: { print_zone: printZoneId },
                dataType: 'json',
                success: function (response) {
                    const tableBody = $('#taskList');
                    tableBody.empty();

                    if (response.error) {
                        alert(response.error);
                        return;
                    }

                    if (response.printZoneValues && response.printZoneValues.length > 0) {
                        $.each(response.printZoneValues, function (index, item) {
                            const row = `
                                <tr>
                                    <td>
                                        <input type="hidden" name="caption[]" value="${item.wmpzv_caption}" />
                                        ${item.wmpzv_caption}
                                    </td>
                                    <td>
                                        <input type="hidden" name="variable[]" value="${item.wmpzv_formula}" />
                                        ${item.wmpzv_formula}
                                    </td>
                                    <td>
                                        <input type="hidden" name="type[]" value="${item.wmpzv_value}" />
                                        ${item.wmpzv_value}
                                    </td>
                                </tr>`;
                            tableBody.append(row);
                        });
                    } else {
                        tableBody.append('<tr><td colspan="3" class="text-center">No data available.</td></tr>');
                    }
                },
                error: function () {
                    alert('Error retrieving zone data.');
                }
            });
        } else {
            $('#taskList').empty();
        }
    });

    // Optionally trigger change on load if needed
    $('#printZoneId').trigger('change');
});





function saveZoneContent() {
    const form = $('#multiStepForm'); 

    $.ajax({
        url: "<?= site_url('saveZoneContent') ?>", 
        type: "POST",
        data: form.serialize(), 
        dataType: "json",
        success: function (response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Saved!',
                    text: response.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload(); // Reload page to reflect changes
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: response.message
                });
            }
        },
        error: function () {
            Swal.fire({
                icon: 'error',
                title: 'Server Error',
                text: 'Failed to save zone content.'
            });
        }
    });
}


</script>




</script>


<?= $this->endSection() ?>
