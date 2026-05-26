<?= $this->extend('partials/main') ?>

<?= $this->section('content') ?>

<div class="main_background_color">

    <div class="page-content">
    
        <div class="container-fluid">
    
             <div class="row">
              <div class="col-12">
                <nav class="navbar3">
                      <ul>
          
                        <li class="nav-item">
                          <a class="nav-link menu-link" href="#" role="button">
                            <i class="ri-id-card-line"></i> <span>About Us</span>
                          </a>
                        </li>
          
                        <li class="nav-item">
                          <a class="nav-link menu-link" href="#" role="button">
                            <i class="ri-id-card-line"></i> <span>Our Team</span>
                          </a>
                        </li>
          
                        <li class="nav-item">
                          <a class="nav-link menu-link" href="#" role="button">
                            <i class="ri-id-card-line"></i> <span>Services</span>
                          </a>
                        </li>
          
                        <li class="nav-item">
                          <a class="nav-link menu-link" href="#" role="button">
                            <i class="ri-id-card-line"></i> <span>Knowledge</span>
                          </a>
                        </li>
          
                        <li class="nav-item">
                          <a class="nav-link menu-link" href="#" role="button">
                            <i class="ri-id-card-line"></i> <span>Check List</span>
                          </a>
                        </li>
          
                        <li class="nav-item">
                          <a class="nav-link menu-link" href="#" role="button">
                            <i class="ri-id-card-line"></i> <span>Updates</span>
                          </a>
                        </li>
          
                        <li class="nav-item">
                          <a class="nav-link menu-link" href="#" role="button">
                            <i class="ri-id-card-line"></i> <span>Procedures</span>
                          </a>
                        </li>
          
                        <li class="nav-item">
                          <a class="nav-link menu-link" href="#" role="button">
                            <i class="ri-id-card-line"></i> <span>Formats</span>
                          </a>
                        </li>
          
                        <li class="nav-item">
                          <a class="nav-link menu-link" href="#" role="button">
                            <i class="ri-id-card-line"></i> <span>Career</span>
                          </a>
                        </li>
          
                        <li class="nav-item">
                          <a class="nav-link menu-link" href="#" role="button">
                            <i class="ri-id-card-line"></i> <span>Contact Us</span>
                          </a>
                        </li>
          
                        <li class="nav-item">
                          <a class="nav-link menu-link" href="#" role="button">
                            <i class="ri-id-card-line"></i> <span>Open Query</span>
                          </a>
                        </li>
          
                      </ul>
                    </nav> 
                     <div class=" align-items-lg-center flex-lg-row flex-column">
                      <div class="flex-grow-1">
                          <!-- <h4 class="fs-16 mb-1">Good Morning, Anna!</h4> -->
                          <!-- <p class="text-muted mb-0">Here's what's happening with your store today.</p> -->
                      </div>
                      <div class="mt-5">
  <form action="javascript:void(0);">
    <div class="row g-3 ">
      
  <div class="col-auto ">
      <?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
      <button type="button" class="btn btn-soft-success Add-Client-backgroundcolor" 
      <?php if ($currentUrl === 'clientMaster' || $currentUrl === 'home') echo 'style="background-color: orange;"'; ?>>
      <i class="ri-add-circle-line align-middle me-1"></i> 
      <a href="<?= base_url('/clientMaster'); ?>" style="text-decoration: none; color: inherit;"> Particulars of Clients</a>
    </button>
  </div>

    <div class="col-auto ">
      <?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
      <button type="button" class="btn btn-soft-success Add-Client-backgroundcolor" 
      <?php if ($currentUrl === 'directorList' || $currentUrl === 'directorAdd') echo 'style="background-color: orange;"'; ?>>
      <i class="ri-add-circle-line align-middle me-1"></i> 
      <a href="<?= base_url('/directorList'); ?>" style="text-decoration: none; color: inherit;"> Directors</a>
    </button>
  </div>


  <div class="col-auto ">
    <?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
    <button type="button" class="btn btn-soft-success Add-Client-backgroundcolor" 
    <?php if ($currentUrl === 'shareholderList' || $currentUrl === 'shareholderAdd') echo 'style="background-color: orange;"'; ?>>
    <i class="ri-add-circle-line align-middle me-1"></i> 
    <a href="<?= base_url('/shareholderList'); ?>" style="text-decoration: none; color: inherit;"> Shareholders</a>
  </button>
</div>


<div class="col-auto ">
  <?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
  <button type="button" class="btn btn-soft-success Add-Client-backgroundcolor" 
  <?php if ($currentUrl === 'capitalList' || $currentUrl === 'capitalAdd') echo 'style="background-color: orange;"'; ?>>
  <i class="ri-add-circle-line align-middle me-1"></i> 
  <a href="<?= base_url('/capitalList'); ?>" style="text-decoration: none; color: inherit;"> Capital</a>
</button>
</div>


<div class="col-auto ">
  <?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
  <button type="button" class="btn btn-soft-success Add-Client-backgroundcolor" 
  <?php if ($currentUrl === 'auditorList' || $currentUrl === 'auditorAdd') echo 'style="background-color: orange;"'; ?>>
  <i class="ri-add-circle-line align-middle me-1"></i> 
  <a href="<?= base_url('/auditorList'); ?>" style="text-decoration: none; color: inherit;"> Auditors</a>
</button>
</div>


<div class="col-auto ">
  <button type="button"
  class="btn btn-soft-success Add-Client-backgroundcolor"><i
  class="ri-add-circle-line align-middle me-1"></i> <a
  href="">Charges
</a></button>
</div>
<div class="col-auto ">
  <button type="button"
  class="btn btn-soft-success Add-Client-backgroundcolor"><i
  class="ri-add-circle-line align-middle me-1"></i> <a
  href="">Documents
</a></button>
</div>

<!--end col-->
<div class="col-auto">
</div>
<!--end col-->
</div>
<!--end row-->
</form>
</div>
</div><!-- end card header -->
</div>
<!--end col-->
</div>
    
            <!-- step-wise -->
            <div class="row col-lg-12 mt-5">
                <div class="col-md-8 col-lg-6 col-xl-12">
                    <div class="card">
                        <div class="card-body p-4">
                            <div class="p-2">
                                <div class="card-body p-4">
                                    <div class="text-center">
                                        <h5 class="text-primary">Update your details</h5>
                                    </div>
    
                                    <div class="mt-4">
                                        <form id="multiStepForm" class="todoForm" method="post" action="<?= base_url('/updateTempZone') ?>">

                                             <input type="hidden" id="tempId" name="workshop_id" value="<?= $workshopData['wmd_id'] ?>" />
    
                                            <input type="hidden" name="tasks" id="taskData">
    
                                            <!-- step-1 -->
                                            <div class="step" id="step-1">
                                                <div class="row">
                                                    <div class="col-md-2">
                                                        <h5 class="text-dark">Template Name</h5>
                                                    </div>
                                                    <div class="col-md-5 float-left">
                                                        <input type="text" class="form-control input_color" name="temp_name" value="<?= $workshopData['wnd_title'] ?>">
                                                    </div>
                                                </div>
    
                                                <hr>
    
                                                <div class="row mt-3">
                                                    <div class="col-md-6">
                                                        <h5 class="text-dark">Create Printing</h5>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <button type="button" class="btn btn-primary float-end" data-bs-toggle="modal" data-bs-target="#zoneModal">
                                                            <i data-feather="plus-circle" class="icon-xs me-1 icon-dual-light"></i> Add
                                                        </button>
                                                    </div> 
                                                </div>
                                                <div class="row align-items-end">
                                                    <table  class="table table-bordered account-table align-middle table-nowrap mb-0 mt-3">
                                                        <thead>
                                                            <tr>
                                                                <th>Printing Zones</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                       <tbody class="tablemargen" id="zoneList">
                                                       <?php foreach ($printZones as $zone): ?>
                                                  <tr>
                                              <td>
                <input type="hidden" class="form-control" name="zone_id" value="<?= esc($zone['wmdp_id']) ?>">
                <input type="hidden" class="form-control" name="zone_name[]" value="<?= esc($zone['wmdp_title']) ?>"><?= esc($zone['wmdp_title']) ?>
            </td>
            <td>
                <button type="button" class="btn btn-success btn-sm edit-btn" data-bs-toggle="modal" data-bs-target="#zoneEditModal" data-zone-id="<?= esc($zone['wmdp_id']) ?>" data-zone-name="<?= esc($zone['wmdp_title']) ?>">Edit</button>
               <button type="button" onclick="deleteZone(<?= esc($zone['wmdp_id']) ?>)" class="btn btn-danger btn-sm">Delete</button>

            </td>
        </tr>
    <?php endforeach; ?>
</tbody>

                                                    </table>
                                                </div>
                                            </div>
    
                                            <button type="submit" class="btn btn-success mt-5">Update</button>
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
    
    <!--composemodaCreate-printing-zone popup -->
  <div class="modal fade" id="zoneModal" tabindex="-1" aria-labelledby="taskModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="taskModalLabel">Add Zone name</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <label>Printing Zone name</label>
                <input type="text" id="zoneInput" class="form-control" name="zone_name" placeholder="Enter Printing Zone name">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" id="saveZones">Save</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="zoneEditModal" tabindex="-1" aria-labelledby="zoneEditModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="zoneEditModalLabel">Edit Zone</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <label>Printing Zone name</label>
                
                <input type="hidden" id="editZoneId" class="form-control" name="zone_id">
                <input type="text" id="editZoneName" class="form-control" name="zone_name" placeholder="Enter Printing Zone name">
            </div>
            <div class="modal-footer">
                <button type="button" onclick="updateZone()" class="btn btn-success" id="saveZoneEdit">Save</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

    
    <script>
    
    document.addEventListener("DOMContentLoaded", function () {
    const saveButton = document.getElementById("saveZones");
    const listAddress = document.getElementById("zoneList");
    const modalElement = document.getElementById("zoneModal");
    let editingRow = null;

    saveButton.addEventListener("click", function () {
        const nameInput = document.getElementById("zoneInput");
        const name = nameInput.value.trim();

        if (!name) {
            alert("Please fill in fields.");
            return;
        }

        if (editingRow) {
            // Update the hidden input and visible text
            const hiddenInput = editingRow.querySelector("input[type='hidden']");
            editingRow.querySelector("td").lastChild.textContent = name;
            hiddenInput.value = name;

            editingRow = null;
        } else {
            const newRow = document.createElement("tr");

            newRow.innerHTML = `
                <td>
                    <input type="hidden" name="zone_name[]" value="${name}" class="form-control" />
                    ${name}
                </td>
                <td>
                    <button type="button" class="btn btn-success btn-sm edit-btn">Edit</button>
                    <button class="btn btn-danger btn-sm delete-btn">Delete</button>
                </td>
            `;

            listAddress.appendChild(newRow);

            // Delete functionality
            newRow.querySelector(".delete-btn").addEventListener("click", function () {
                newRow.remove();
            });

            // Edit functionality
            newRow.querySelector(".edit-btn").addEventListener("click", function () {
                const hiddenInput = newRow.querySelector("input[type='hidden']");
                nameInput.value = hiddenInput.value; // Use current value from hidden input
                editingRow = newRow;

                const modal = new bootstrap.Modal(modalElement);
                modal.show();
            });
        }

        // Clear input and hide modal
        document.getElementById("zoneInput").value = "";
        const modal = bootstrap.Modal.getInstance(modalElement);
        modal.hide();
    });
});

// Update Zone 

  document.addEventListener("DOMContentLoaded", function() {
    const saveZoneEditButton = document.getElementById("saveZoneEdit");
    const zoneEditModal = new bootstrap.Modal(document.getElementById("zoneEditModal"));

    document.querySelectorAll(".edit-btn").forEach(button => {
        button.addEventListener("click", function() {
            const zoneId = this.getAttribute("data-zone-id");
            const zoneName = this.getAttribute("data-zone-name");
            document.getElementById("editZoneId").value = zoneId;
            document.getElementById("editZoneName").value = zoneName;
        });
    });

    
    saveZoneEditButton.addEventListener("click", function() {
        const zoneId = document.getElementById("editZoneId").value;
        const zoneName = document.getElementById("editZoneName").value.trim();

        if (!zoneName) {
            alert("Please enter a zone name.");
            return;
        }

        
        const row = document.querySelector(`tr td input[name="zone_id"][value="${zoneId}"]`).closest('tr');
        const zoneInput = row.querySelector('input[name="zone_name[]"]');
        zoneInput.value = zoneName; 

        
        zoneEditModal.hide();
    });
});
       
function updateZone() {
    const zoneId = $('#editZoneId').val();
    const tempId = $('#tempId').val(); 
    const zoneName = $('#editZoneName').val().trim();

    if (!zoneName) {
        Swal.fire({
            icon: 'warning',
            title: 'Validation Error',
            text: 'Zone name cannot be empty.'
        });
        return;
    }

    $.ajax({
        url: "<?= site_url('/updateZone') ?>",
        type: "POST",
        data: {
            zoneId: zoneId,
            tempId: tempId,
            zoneName: zoneName
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                $('#zoneEditModal').modal('hide');

                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: response.message || 'Zone updated successfully.',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload(); // Reload page after alert closes
                });

            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: response.message || 'Failed to update zone compliance.',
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

function deleteZone(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: 'This will permanently delete the zone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?= site_url('deleteZone') ?>/' + id,
                type: 'POST',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload(); // Reloads the page to reflect the deletion
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: response.message || 'Failed to delete zone.'
                        });
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'An unexpected error occurred.'
                    });
                }
            });
        }
    });
}



        
    </script>

<?= $this->endSection() ?>
