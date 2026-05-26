<?= $this->extend('partials/main') ?>

<?= $this->section('content') ?>

 <div class="main_background_color">

      <div class="page-content">
       
          <div class="container-fluid">

            <!-- start page title -->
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
                     <div class="row mb-3 pb-1">
  <div class="col-12">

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
                  </div><!-- end card header -->
              </div>
            </div>
            <!-- end page title -->

            <!-- step-wise -->
            <div class="row mt-4">
              <div class="col-md-8 col-lg-6 col-xl-12">
                <div class="card">
                  <div class="card-body p-4">
                    <div class="p-2">
                      <div class="card-body p-4">
                        <div class="text-center">
                          <h5 class="text-primary">Add your details</h5>
                          
                        </div>

                        

                        <div class="mt-4">
                          <form id="multiStepForm" class="todoForm" method="post" action="<?= base_url('printZoneData') ?>">

                             <input type="hidden" name="tasks" id="taskData">
                            <!-- step-1 -->
                            <div class="step" id="step-1">
                              <div class="row">
                                 <div class="col-md-2">
      
                                  <h5 class="text-dark">Template Name</h5>
                                </div>
                                <div class="col-md-5 float-left">
                                  <input type="text" class="form-control input_color" name="temp_name">
                                  </div> 
                              </div>
      
                              <hr>
      
                              <div class="row mt-3">
                                <div class="col-md-6">
      
                                  <h5 class="text-dark">Create Printing</h5>
                                </div>
                                <div class="col-md-6">
                                  <button type="button" class="btn btn-primary float-end" data-bs-toggle="modal" data-bs-target="#zoneModal"><i
                                      data-feather="plus-circle" class="icon-xs me-1 icon-dual-light"></i>
                                    Add</button>
                                  </div> 
                              </div>
                              <div class="row align-items-end">
                                <table  class="table table-bordered account-table align-middle table-nowrap mb-0 mt-3">
                                  <thead>
                                  </thead>
                                  <tbody class="tablemargen" id="zoneList">
                                   

                                  </tbody>
                                </table>
                              </div>
                            </div>
                            <button type="submit" class="btn btn-success  mt-5">Save</button>
                              <button class="btn btn-light mt-5">Cancel</button>
                          </form>
                        </div>
                      </div>
                      <?php if (session()->has('error')): ?>
                       <div class="alert alert-danger text-center">
                            <?= esc(session('error')) ?>
                       </div>
                       <?php endif; ?>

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



      <!--Create-printing-zone -->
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
                    <button type="button" class="btn btn-primary btn-sm edit-btn">Edit</button>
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



      
      //
    /* function addTask() {
            let taskInput = document.getElementById("taskInput");
            let taskText = taskInput.value.trim();

            if (taskText === "") {
                alert("Please enter a zone!");
                return;
            }

            let taskList = document.getElementById("taskList");

            let tr = document.createElement("tr");

        
            let tdTask = document.createElement("td");
            tdTask.textContent = taskText;

            
            let tdActions = document.createElement("td");

            let editBtn = document.createElement("button");
            editBtn.textContent = "Edit";
            editBtn.classList.add("btn", "btn-success", "btn-sm", "me-2");
            editBtn.onclick = function () {
                editTask(tdTask, editBtn);
            };

            
            let deleteBtn = document.createElement("button");
            deleteBtn.textContent = "Delete";
            deleteBtn.classList.add("btn", "btn-danger", "btn-sm");
            deleteBtn.onclick = function () {
                tr.remove();
                updateHiddenInput();
            };

            
            tdActions.appendChild(editBtn);
            tdActions.appendChild(deleteBtn);

            
            tr.appendChild(tdTask);
            tr.appendChild(tdActions);

         
            taskList.appendChild(tr);

         
            taskInput.value = "";

            
            let taskModal = bootstrap.Modal.getInstance(document.getElementById("taskModal"));
            taskModal.hide();

          
            updateHiddenInput();
        }

      
        function editTask(tdTask, editBtn) {
            if (editBtn.textContent === "Edit") {
                
                let input = document.createElement("input");
                input.type = "text";
                input.value = tdTask.textContent;
                input.classList.add("form-control", "form-control-sm");

                
                tdTask.textContent = "";
                tdTask.appendChild(input);

                
                editBtn.textContent = "Save";

                
                input.addEventListener("keypress", function (event) {
                    if (event.key === "Enter") {
                        saveTask(tdTask, input, editBtn);
                    }
                });

               
                editBtn.onclick = function () {
                    saveTask(tdTask, input, editBtn);
                };
            }
        }

     
        function saveTask(tdTask, input, editBtn) {
            let newText = input.value.trim();
            if (newText === "") {
                alert("Task cannot be empty!");
                return;
            }

         
            tdTask.textContent = newText;
            editBtn.textContent = "Edit";

            
            editBtn.onclick = function () {
                editTask(tdTask, editBtn);
            };

            
            updateHiddenInput();
        }

        
        function updateHiddenInput() {
            let taskData = document.getElementById("taskData");
            let taskList = document.querySelectorAll("#taskList tr td:first-child");

            let tasks = [];
            taskList.forEach(task => {
                tasks.push(task.textContent);
            });

           
            taskData.value = JSON.stringify(tasks);
        }*/
    </script>

<?= $this->endSection() ?>
