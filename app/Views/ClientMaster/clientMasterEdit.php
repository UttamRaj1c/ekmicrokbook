<?= $this->extend('partials/main') ?>

<?= $this->section('content') ?>

   <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
  <div class="main_background_color">

      <div class="page-content">
       
          <div class="container-fluid">

            <!-- start page title -->
             <div class="row mb-3 pb-1">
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
                      <div class="mt-3 mt-lg-0">
                          <form action="javascript:void(0);">
                              <div class="mt-3 row g-3 mb-0 ">
                                  <div class="col-auto">
                                                       
                                                            <?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
            <button type="button" class="btn btn-soft-success Add-Client-backgroundcolor" 
            <?php if ($currentUrl === 'clientMasterList' || $currentUrl === 'clientMaster') echo 'style="background-color: orange;"'; ?>>
            <i class="ri-add-circle-line align-middle me-1"></i> 
            <a href="<?= base_url('/clientMasterList'); ?>" style="text-decoration: none; color: inherit;"> Particulars of Client</a>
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
                                      <button type="button"
                                          class="btn btn-soft-success Add-Client-backgroundcolor"><i
                                              class="ri-add-circle-line align-middle me-1"></i> <a
                                              href="">Shareholders

                                          </a></button>
                                  </div>
                                  <div class="col-auto ">
                                      <button type="button"
                                          class="btn btn-soft-success Add-Client-backgroundcolor"><i
                                              class="ri-add-circle-line align-middle me-1"></i> <a
                                              href="">Capital

                                          </a></button>
                                  </div>
                                  <div class="col-auto ">
                                      <button type="button"
                                          class="btn btn-soft-success Add-Client-backgroundcolor"><i
                                              class="ri-add-circle-line align-middle me-1"></i> <a
                                              href="">Auditors

                                          </a></button>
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

            <form method="post"  action="<?= base_url('/clientMasterUpdate/'.$data['cm_id']) ?>" id="clientMasterForm addressForm">            
            <div class="col-xxl-12">
              <!-- <h5 class="mb-3">Card Header Tabs</h5> -->
              <div class="card">
                <div class="card-header align-items-center d-flex">
                  <div class="flex-grow-1 oveflow-hidden">
                    <p class="text-muted text-truncates mb-0">Update Client</p>
                  </div>
                  <div class="flex-shrink-0 ms-2">
                    <ul class="nav justify-content-end nav-tabs-custom rounded card-header-tabs border-bottom-0"
                      role="tablist">
                      <li class="nav-item">
                        <a class="nav-link active " data-bs-toggle="tab" href="#particulars" role="tab">
                          <i class=" ri-chat-check-line stepsvalidation"></i>Particulars
                        </a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link " data-bs-toggle="tab" href="#party_Grouping" role="tab">
                          <i class=" ri-chat-check-line stepsvalidation2"></i> Party Grouping
                        </a>
                      </li>
                      <li class="nav-item ">
                        <a class="nav-link " data-bs-toggle="tab" href="#select" role="tab">
                          <i class=" ri-chat-check-line stepsvalidation"></i> Type of Client
                        </a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link " data-bs-toggle="tab" href="#Address" role="tab">
                          <i class=" ri-chat-check-line stepsvalidation2"></i> Address
                        </a>
                      </li>
                      <li class="nav-item ">
                        <a class="nav-link " data-bs-toggle="tab" href="#Compliance" role="tab">
                          <i class=" ri-chat-check-line stepsvalidation"></i> Compliance
                        </a>
                      </li>
                       <li class="nav-item ">
                        <a class="nav-link " data-bs-toggle="tab" href="#Bank_Details" role="tab">
                          <i class=" ri-chat-check-line stepsvalidation"></i> Bank Details
                        </a>
                      </li>
                    </ul>
                  </div>
                </div>
                <div class="card-body">
                  <!-- Tab panes -->
                  <div class="tab-content text-muted">
                    <div class="tab-pane active" id="particulars" role="tabpanel">
                      <div class="live-preview">
                          <div class="row">
                            <div class="col-md-6">
                              <div class="mb-3">
                                 <label for="name" class="form-label"><strong>Company Name*</strong></label>
                                <input type="text" class="form-control" placeholder="Enter Name" name="name" id="name" required value="<?= esc($data['cm_name']) ?>">
                                 
                                 <div class="error-message"></div>


                              </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6">
                              <div class="mb-3">
                                <label for="nick_name" class="form-label"><strong>Company Nick Name*</strong></label>
                                <input type="text" class="form-control" placeholder="Enter Nick Name" name="nick_name" id="nick_name" required value="<?= esc($data['cm_nick_name']) ?>">
                              <div class="error-message"></div>
                               <div id="message" style="color: red; font-weight: bold;"></div>
                                  <?php if (session()->getFlashdata('error')) : ?>
                                    <div class="alert">
                                        <?= session()->getFlashdata('error') ?>
                                           </div>
                                        <?php endif; ?>
                              </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6">
                              <div class="mb-3">
                                <label for="gstin" class="form-label"><strong>GSTIN</strong></label>
                                <input type="text" class="form-control" placeholder="Enter GSTIN" id="gstin" name="gstin" value="<?= esc($data['cm_gstin']) ?>">
                                <div class="error-message" style="color: red;"></div>

                              </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6">
                              <div class="mb-3">
                                <label for="pan" class="form-label"><strong>PAN</strong></label>
                                <input type="text" class="form-control" placeholder="Enter PAN" id="pan" name="pan" value="<?= esc($data['cm_pan']) ?>">
                                <div class="error-message" style="color: red;"></div>

                              </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6">
                              <div class="mb-3">
                                <label for="tan" class="form-label"><strong>TAN</strong></label>
                                <input type="text" class="form-control" placeholder="Enter TAN" id="tan" name="tan" value="<?= esc($data['cm_tan']) ?>">
                                <div class="error-message" style="color: red;"></div>

                              </div>
                            </div>
                            <!--end col-->
                             <div class="col-md-6">
                              <div class="mb-3">
                                <label for="cin" class="form-label"><strong>CIN</strong></label>
                                <input type="text" class="form-control" placeholder="Enter CIN" id="cin" name="cin" value="<?= esc($data['cm_cin']) ?>">
                                <div class="error-message" style="color: red;"></div>

                              </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6">
                              <div class="mb-3">
                                <label for="creditPeriods" class="form-label"><strong>Credit Period</strong></label>
                                <input type="text" class="form-control" placeholder="Enter Credit Period" id="creditPeriods" name="creditPeriods" value="<?= esc($data['cm_credit_period']) ?>">
                                <div class="error-message" style="color: red;"></div>

                              </div>
                            </div>
                            <!--end col-->
                            <!-- <div class="col-md-6">
                              <div class="mb-3">
                                <label for="bank" class="form-label"><strong>Bank Details</strong></label>
                                <textarea type="text" class="form-control" placeholder="Bank Details" id="bank" name="bank"></textarea>
                                <div class="error-message" style="color: red;"></div>

                              </div>
                            </div> -->
                            <!--end col-->
                            <div class="col-md-6">
                              <div class="mb-3">
                                <label for="mobile" class="form-label"><strong>Mobile No</strong></label>
                                <input type="number" class="form-control" placeholder="Enter Mobile No" id="mobile" name="mobile" value="<?= esc($data['cm_mobile_no']) ?>">
                                <div class="error-message" style="color: red;"></div>

                              </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6">
                              <div class="mb-3">
                                <label for="email" class="form-label"><strong>Mail Id</strong></label>
                                <input type="email" class="form-control" placeholder="Enter Mail Id" id="email" name="email" value="<?= esc($data['cm_email']) ?>">
                                <div class="error-message" style="color: red;"></div>

                              </div>
                            </div>
                             <!--end col-->
                            <div class="col-md-6">
                              <div class="mb-3">
                                <label for="contactName" class="form-label"><strong>Contact Name</strong></label>
                                <input type="text" class="form-control" placeholder="Enter Contact Name" id="contactName" name="contactName" value="<?= esc($data['cm_contact_name']) ?>">
                                <div class="error-message" style="color: red;"></div>

                              </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6">
                              <div class="mb-3">
                                <label for="designation" class="form-label"><strong>Designation</strong></label>
                                <input type="text" class="form-control" placeholder="Enter Designation" id="designation" name="designation" value="<?= esc($data['cm_designation']) ?>">
                                <div class="error-message" style="color: red;"></div>

                              </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6">
                              <div class="mb-3">
                                <label for="contactNo" class="form-label"><strong>Contact No</strong></label>
                                <input type="text" class="form-control" placeholder="Enter Contact No" id="contactNo" name="contactNo" value="<?= esc($data['cm_contact_no']) ?>">
                                <div class="error-message" style="color: red;"></div>

                              </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6">
                              <div class="mb-3">
                                <label for="contactEmail" class="form-label"><strong>Contact Email</strong></label>
                                <input type="email" class="form-control" placeholder="Enter Contact Name" id="contactEmail" name="contactEmail" value="<?= esc($data['cm_email_ids']) ?>">
                                <div class="error-message" style="color: red;"></div>

                              </div>
                            </div>
                          </div>
                          <!--end row-->
                      </div>
                    </div>





                    <div class="tab-pane" id="party_Grouping" role="tabpanel">
                      <div class="live-preview">
                        <div class="mb-3">
                          <label for="employeeName" class="form-label"><strong>Party Group</strong></label>
                          <select id="inputState" name="party_group" class="form-control">
                           <option selected disabled>Choose...</option>
                             <?php foreach ($partyGroupData as $data): ?>
                             <option value="<?= esc($data['gm_pt_gr_id']) ?>"><?= esc($data['gm_pt_gr_name']) ?></option>
                             <?php endforeach; ?>
                           </select>
                        </div>
                        
                      </div>
                    </div>





                    <div class="tab-pane" id="select" role="tabpanel">
                      <div class="live-preview">
                        <div class="mb-3">
                          <label for="inputState" class="form-label"><strong>Type of Client</strong></label>
                          <select id="inputState" name="client_type" class="form-control">
                            <option selected disabled>Choose...</option>
                            <?php foreach ($clientTypeData as $data): ?>
                            <option value="<?= esc($data['ty_ct_tp_id']) ?>"><?= esc($data['ty_ct_tp_name']) ?></option>
                            
                            <?php endforeach; ?>
                          </select>
                        </div>
                        <div class="mb-3">
                          <label for="inputState" class="form-label"><strong>Type of Seqment</strong></label>
                          <select id="inputState" name="seqment_type" class="form-control">
                            <option selected disabled>Choose...</option>
                           <?php foreach ($clientSeqmentData as $data): ?>
                            <option value="<?= esc($data['csm_id']) ?>"><?= esc($data['csm_name']) ?></option>
                            
                            <?php endforeach; ?>
                          </select>
                        </div>
                      </div>

                      
                    </div>






                    <div class="tab-pane" id="Address" role="tabpanel">
                      <div class="card-body">
                      <div class="table-responsive table-card mt-3 mb-1">
                       <button type="button" class="btn btn-primary float-end mx-4 my-3" data-bs-toggle="modal" data-bs-target="#composemodal">
                       <i data-feather="plus-circle" class="icon-xs me-1 icon-dual-light"></i>Add
                        </button>
                        <table class="table align-middle table-nowrap" id="customerTable">
                          <thead class="table-white">
                           <tr>
                            <th><strong>Address-1</strong></th>
                             <th><strong>Address-2</strong></th>
                             <th><strong>Address-3</strong></th>
                             <th><strong>State</strong></th>
                             <th><strong>Pin Code</strong></th>
                             <th><strong>Actions</strong></th>
                             </tr>
                            </thead>
                          <tbody id="listAddress">
   <?php if (!empty($clAddData)): ?>
      <?php foreach ($clAddData as $data): ?>
      <tr>
         <td><?= esc($data['cl_add_1']) ?></td>
         <td><?= esc($data['cl_add_2']) ?></td>
         <td><?= esc($data['cl_add_3']) ?></td>
         <td><?= esc($data['cl_state']) ?></td>
         <td><?= esc($data['cl_pin_code']) ?></td>
         <td>
            <!-- Edit button with data- attributes to pass the values to the modal -->
            <button type="button" class="btn btn-success btn-sm editBtn" 
                    data-bs-toggle="modal" data-bs-target="#editcomposemodal"
                    data-id="<?= esc($data['cl_add_id']) ?>"
                    data-add1="<?= esc($data['cl_add_1']) ?>"
                    data-add2="<?= esc($data['cl_add_2']) ?>"
                    data-add3="<?= esc($data['cl_add_3']) ?>"
                    data-state="<?= esc($data['cl_state']) ?>"
                    data-pin="<?= esc($data['cl_pin_code']) ?>">Edit</button>
            <a href="<?= base_url('clAddDelete/' . $data['cl_add_id']) ?>" onclick="return confirm('Are you sure ?')" class="btn btn-danger btn-sm">Delete</a>
         </td>
      </tr>
      <?php endforeach; ?>
   <?php else: ?>
      <tr>
         <td colspan="6" class="text-center">No data available</td>
      </tr>
   <?php endif; ?>
</tbody>

                        </table>
                        </div>
                     </div>
                    </div>






                    <div class="tab-pane" id="Compliance" role="tabpanel">
                      <div class="card-body">
                        <div class="table-responsive table-card mt-3 mb-1">
                          <tr>
                            <button type="button" class="btn btn-primary float-end mx-5 my-3" data-bs-toggle="modal"
                              data-bs-target="#ComplianceModal"><i data-feather="plus-circle"
                                class="icon-xs me-1 icon-dual-light"></i>Add</button>
                          </tr>
                          <table class="table table-bordered align-middle table-nowrap mb-0">
                            <thead>
                              <tr>
                                <th scope="col"><strong>Fields</strong></th>
                                <th scope="col"><strong>Action</strong></th>

                              </tr>
                            </thead>
                            <tbody class="list form-check-all" id="listCompliance">
                             <?php if (!empty($complainceData)): ?>
                             <?php foreach ($complainceData as $data): ?>
                             <tr>
                             <td><?= esc($data['cl_comp_m_id']) ?></td>
                             <td>
                             <button type="button" class="btn btn-success btn-sm editBtn" 
                            data-bs-toggle="modal" data-bs-target="#editComplianceModal"
                            data-id="<?= esc($data['cl_comp_m_id']) ?>"
                            data-comp="<?= esc($data['cl_comp_id']) ?>">Edit</button>
                            <a href="<?= base_url('complainceDelete/'.$data['cl_comp_m_id']) ?>" onclick="return confirm('Are you sure ?')" class="btn btn-danger btn-sm">Delete</a>
                           </td>
                           </tr>
                          <?php endforeach; ?>
                         <?php else: ?>
                         <tr>
                         <td colspan="2" class="text-center">No data available</td>
                         </tr>
                        <?php endif; ?>
                        </tbody>

                          </table>

                        </div>

                      </div>
                    </div>
                    <div class="tab-pane" id="Bank_Details" role="tabpanel">
                      <div class="card-body">
                      <div class="table-responsive table-card mt-3 mb-1">
                       <button type="button" class="btn btn-primary float-end mx-4 my-3" data-bs-toggle="modal" data-bs-target="#bankModal">
                       <i data-feather="plus-circle" class="icon-xs me-1 icon-dual-light"></i>Add
                        </button>
                        <table class="table align-middle table-nowrap" id="customerTable">
                          <thead class="table-white">
                           <tr>
                            <th><strong>Bank Holder Name</strong></th>
                             <th><strong>Bank Account No</strong></th>
                             <th><strong>Bank IFSC Code</strong></th>
                             <th><strong>Bank Name</strong></th>
                             <th><strong>Bank Address</strong></th>
                             <th><strong>Actions</strong></th>
                             </tr>
                            </thead>
                        <tbody id="bankList form-check-all">
   <?php if (!empty($clBankData)): ?>
      <?php foreach ($clBankData as $data): ?>
      <tr>
         <td><?= esc($data['clb_bnk_h_name']) ?></td>
         <td><?= esc($data['clb_bnk_account_no']) ?></td>
         <td><?= esc($data['clb_bnk_ifsc_code']) ?></td>
         <td><?= esc($data['clb_bnk_name']) ?></td>
         <td><?= esc($data['clb_bnk_branch']) ?></td>
         <td>
            <!-- Edit button with data- attributes to pass the values to the modal -->
            <button type="button" class="btn btn-success btn-sm editBtn" 
                    data-bs-toggle="modal" data-bs-target="#editbankModal"
                    data-id1="<?= esc($data['clb_bnk_id']) ?>"
                    data-bank1="<?= esc($data['clb_bnk_h_name']) ?>"
                    data-bank2="<?= esc($data['clb_bnk_account_no']) ?>"
                    data-bank3="<?= esc($data['clb_bnk_ifsc_code']) ?>"
                    data-bank4="<?= esc($data['clb_bnk_name']) ?>"
                    data-bank5="<?= esc($data['clb_bnk_branch']) ?>">Edit</button>
            <a href="<?= base_url('clBankDelete/'.$data['clb_bnk_id']) ?>" onclick="return confirm('Are you sure ?')" class="btn btn-danger btn-sm">Delete</a>
         </td>
      </tr>
      <?php endforeach; ?>
   <?php else: ?>
      <tr>
         <td colspan="6" class="text-center">No data available</td>
      </tr>
   <?php endif; ?>
</tbody>

                        </table>
                        </div>
                     </div>
                    </div>
                  </div>
                </div><!-- end card-body -->
              </div><!-- end card -->
            </div>

            <!--end row-->
          </div>
          <!--end row-->
          <div class="row">
            <div class="col-12 px-5">
              <div class="page-title-box ">
                <div class="text-center p-2">
                  <button  type="submit" id="submitBtn" class="btn btn-primary">Save</button>
                  <button class="btn btn-primary">Cancel</button>
                </div>
                <?php if (session()->getFlashdata('error-show')) : ?>
                <div class="text-center text-danger alert-danger">
                <?= session()->getFlashdata('error-show'); ?>
                </div>
                <?php endif; ?>                 
              </div>
            </div>
          </div>
      </div>
      </form>
      <!-- End Page-content -->



      <!--Address popup -->
      <!-- Modal -->
<div class="modal fade" id="composemodal" tabindex="-1" role="dialog" aria-labelledby=" composemodalTitle" aria-hidden="true">
   <form method="post" action="<?= base_url('/clAdd') ?>">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header p-3 bg-light">
                <h5 class="modal-title" id="composemodalTitle">New Address</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div>
                    <div class="mb-3">
                        <label for="address1">Address-1</label>
                        <input type="hidden" name="cmId" value="<?= esc($data['cm_id']) ?>">
                        <input type="text" id="address1" name="add_1" class="form-control" placeholder="Enter Address-1">
                    </div>

                    <div class="mb-3">
                        <label for="address2">Address-2</label>
                        <input type="text" id="address2" name="add_2" class="form-control" placeholder="Enter Address-2">
                    </div>

                    <div class="mb-3">
                        <label for="address3">Address-3</label>
                        <input type="text" id="address3" name="add_3" class="form-control" placeholder="Enter Address-3">
                    </div>

                    <div class="mb-3">
                        <label for="state">State</label>
                        <input type="text" id="state" name="state1" class="form-control" placeholder="Enter State">
                    </div>

                    <div class="mb-3">
                        <label for="pin_code">Pin Code</label>
                        <input type="text" id="pin_code" name="pin_code1" class="form-control" placeholder="Enter Pin Code">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" id="saveAddress" class="btn btn-success">Save</button>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
  </form>
</div>


     <!--db Address edit popup -->
      <!-- Modal -->
<div class="modal fade" id="editcomposemodal" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
    <form method="post" action="<?= base_url('/clAddUpdate') ?>">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header p-3 bg-light">
                    <h5 class="modal-title" id="composemodalTitle">Edit Address</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Hidden input for the address ID -->
                    <input type="hidden" id="clAddId11" name="clAddId">
                    
                    <div class="mb-3">
                        <label for="address1">Address-1</label>
                        <input type="text" id="addr1" class="form-control" placeholder="Enter Address-1" name="clAdd1">
                    </div>

                    <div class="mb-3">
                        <label for="address2">Address-2</label>
                        <input type="text" id="addr2" class="form-control" placeholder="Enter Address-2" name="clAdd2">
                    </div>

                    <div class="mb-3">
                        <label for="address3">Address-3</label>
                        <input type="text" id="addr3" class="form-control" placeholder="Enter Address-3" name="clAdd3">
                    </div>

                    <div class="mb-3">
                        <label for="state">State</label>
                        <input type="text" id="states1" class="form-control" placeholder="Enter State" name="clState">
                    </div>

                    <div class="mb-3">
                        <label for="pin_code">Pin Code</label>
                        <input type="text" id="pin_codes1" class="form-control" placeholder="Enter Pin Code" name="clPinCode">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" id="editAddress" class="btn btn-success">Save</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </form>
</div>






// Add Bank Details

<div class="modal fade" id="bankModal" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
  <form method="post" action="<?= base_url('/addBankDetails') ?>">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header p-3 bg-light">
                <h5 class="modal-title" id="composemodalTitle">Add Bank Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div>
                    <div class="mb-3">
                        <label for="bank1">Bank Account Holder Name</label>
                        <input type="hidden" name="cmId1" value="<?= esc($data['cm_id']) ?>">
                        <input type="text" id="bank_h_name" name="bank_h_name" class="form-control" placeholder="Enter Bank Account Holder Name">
                    </div>

                    <div class="mb-3">
                        <label for="bank2">Bank Account No</label>
                        <input type="text" id="bank_account_no" name="bank_account_no" class="form-control" placeholder="Enter Bank Account No">
                    </div>

                    <div class="mb-3">
                        <label for="bank3">Bank IFSC Code</label>
                        <input type="text" id="bank_ifsc_code" name="bank_ifsc_code" class="form-control" placeholder="Enter Bank IFSC Code">
                    </div>

                    <div class="mb-3">
                        <label for="bank4">Bank Name</label>
                        <input type="text" id="bank_name" name="bank_name" class="form-control" placeholder="Enter Bank Name">
                    </div>

                    <div class="mb-3">
                        <label for="bank5">Bank Address</label>
                        <input type="text" id="bank_address" name="bank_address" class="form-control" placeholder="Enter Bank Address">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" id="bankAddress" class="btn btn-success">Save</button>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
  </form>
</div>


// Update Modal Bank Details


<div class="modal fade" id="editbankModal" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
  <form method="post" action="<?= base_url('/updateBankDetails') ?>">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header p-3 bg-light">
          <h5 class="modal-title" id="composemodalTitle">Update Bank Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <!-- Hidden field to hold the bank ID -->
            <input type="hidden" id="bankId11" name="bankId11">
            <label for="bank1">Bank Account Holder Name</label>
            <input type="text" id="bank_h_name1" name="bank_h_name1" class="form-control" placeholder="Enter Bank Account Holder Name">
          </div>

          <div class="mb-3">
            <label for="bank2">Bank Account No</label>
            <input type="text" id="bank_account_no1" name="bank_account_no1" class="form-control" placeholder="Enter Bank Account No">
          </div>

          <div class="mb-3">
            <label for="bank3">Bank IFSC Code</label>
            <input type="text" id="bank_ifsc_code1" name="bank_ifsc_code1" class="form-control" placeholder="Enter Bank IFSC Code">
          </div>

          <div class="mb-3">
            <label for="bank4">Bank Name</label>
            <input type="text" id="bank_name1" name="bank_name1" class="form-control" placeholder="Enter Bank Name">
          </div>

          <div class="mb-3">
            <label for="bank5">Bank Address</label>
            <input type="text" id="bank_address1" name="bank_address1" class="form-control" placeholder="Enter Bank Address">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" id="bankAddress1" class="btn btn-success">Save</button>
          <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </form>
</div>



  // Add Compliance Master

     <div class="modal fade" id="ComplianceModal" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
    <form method="post" action="<?= base_url('/addComplaince') ?>">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header p-3 bg-light">
                    <h5 class="modal-title" id="composemodalTitle">Add Compliance</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3 position-relative">
                        <label for="cpl_id">Compliance Name</label>
                        <!-- Hidden field to store the compliance ID -->
                        <input type="hidden" name="cmCompId11" id="cmCompId" value="<?= esc($data['cm_id']) ?>">

                        <!-- Select dropdown to choose compliance -->
                        <select id="cpl_id" name="cpl_id" class="form-control">
                            <option selected disabled>Choose...</option>
                            <?php foreach ($compMasterData as $data): ?>
                                <option value="<?= esc($data['cl_comp_m_id']) ?>"><?= esc($data['cl_comp_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="btn-group">
                        <button type="submit" id="saveCompliance" class="btn btn-success">Save</button>
                        <button type="button" class="btn btn-ghost-danger" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

// Update Complaince

<div class="modal fade" id="editComplianceModal" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
    <form method="post" action="<?= base_url('/updateComplaince') ?>">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header p-3 bg-light">
                    <h5 class="modal-title" id="composemodalTitle">Edit Compliance</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3 position-relative">
                        <label for="cpl_id">Compliance Name</label>
                        <!-- Hidden input to store the compliance ID -->
                        <input type="hidden" name="clCompId" id="clCompId">
                        <!-- Dropdown to select compliance name -->
                        <select id="cpl_id11" name="cpl_id11" class="form-control">
                        <option selected disabled>Choose...</option>
                        <?php foreach ($compMasterData as $data): ?>
                       <option value="<?= esc($data['cl_comp_m_id']) ?>"
            <?= isset($selectedCompId) && $selectedCompId == $data['cl_comp_m_id'] ? 'selected' : '' ?>>
            <?= esc($data['cl_comp_name']) ?>
        </option>
    <?php endforeach; ?>
</select>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="btn-group">
                        <button type="submit" id="saveCompliance" class="btn btn-success">Save</button>
                        <button type="button" class="btn btn-ghost-danger" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>


      <footer class="footer">
        <div class="container-fluid">
          <div class="row">
            <div class="col-sm-6">
              <script>document.write(new Date().getFullYear())</script> © EKmicrobook.
            </div>
            <div class="col-sm-6">
              <div class="text-sm-end d-none d-sm-block">
                Design & Develop by Bitloom
              </div>
            </div>
          </div>
        </div>
      </footer>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
// Ajax Call 
$(document).ready(function() {
    $("#nick_name").keyup(function() {
        var nickName = $('#nick_name').val();

        if (nickName.length > 3) {
            $.ajax({
                url: "<?= base_url('/check-name') ?>",
                type: "POST",
                data: { nick_name: nickName },
                dataType: "json",
                success: function(response) {
                    if (response.status === "success") {
                        $("#message").html('<span style="color: green;">' + response.message + '</span>');
                    } else {
                        $("#message").html('<span style="color: red;">' + response.message + '</span>');
                    }
                },
                error: function(xhr, status, error) {
                    console.log("AJAX Error: ", xhr.responseText);
                    $("#message").html('<span style="color: red;">Server error. Please try again.</span>');
                }
            });
        } else {
            $("#message").html("");
        }
    });
});


// Fill Input Fields After Hide Error

document.addEventListener("DOMContentLoaded", function () {
        const inputs = document.querySelectorAll("input");
        const errorMessage = document.querySelector(".error-message");
        const successMessage = document.querySelector(".success-message");

        inputs.forEach(input => {
            input.addEventListener("input", function () {
                if (errorMessage) errorMessage.style.display = "none";
                if (successMessage) successMessage.style.display = "none";
            });
        });
    });


/// Validate
$(document).ready(function () {
    $("#submitBtn").click(function (e) {
        var isValid = true;

        function validateField(input, message) {
            let value = input.val().trim();
            let errorDiv = input.next(".error-message");

            
            if (errorDiv.length === 0) {
                errorDiv = $("<div>").addClass("error-message text-danger mt-1");
                input.after(errorDiv);
            }

            if (value === "") {
                errorDiv.text(message);
                input.css({
                    "background-color": "#ffebeb", 
                    "border-color": "#dc3545"
                }).addClass("is-invalid");
                
                isValid = false;
            } else {
                errorDiv.text("");
                input.css({
                    "background-color": "",
                    "border-color": ""
                }).removeClass("is-invalid");
            }
        }

        
        validateField($("#name"), "Name is required.");
        validateField($("#nick_name"), "Nick Name is required.");

        if (!isValid) {
            e.preventDefault();
        }
    });

    
    $(".form-control").on("input", function () {
        let input = $(this);
        let value = input.val().trim();
        let errorDiv = input.next(".error-message");

        if (value !== "") {
            errorDiv.text(""); 
            input.css({
                "background-color": "",
                "border-color": ""
            }).removeClass("is-invalid");
        }
    });
});



    
    document.getElementById('clientMasterForm').addEventListener('submit', function(e) {
        var formIsValid = true;
        
        var errorMessages = document.querySelectorAll('.error-message');
        errorMessages.forEach(function(message) {
            message.textContent = '';
        });

    
        var fields = [
            {id: 'name', label: 'Name'},
            {id: 'nick_name', label: 'Nick Name'},
            {id: 'gstin', label: 'GSTIN'},
            {id: 'pan', label: 'PAN'},
            {id: 'tan', label: 'TAN'},
            {id: 'creditPeriods', label: 'Credit Period'},
            {id: 'bank', label: 'Bank Details'},
            {id: 'mobile', label: 'Mobile No'},
            {id: 'email', label: 'Mail Id'}
        ];

        fields.forEach(function(field) {
            var input = document.getElementById(field.id);
            if (!input.value.trim()) {
                formIsValid = false;
                var errorMessageDiv = input.nextElementSibling;
                errorMessageDiv.textContent = field.label + ' is required.';
            }
        });

        if (!formIsValid) {
            e.preventDefault(); 
        }
    });
</script>
<script>

    document.addEventListener('DOMContentLoaded', function () {
        const editButtons = document.querySelectorAll('.editBtn');
        
        editButtons.forEach(button => {
            button.addEventListener('click', function () {
               
                const clAddId = this.getAttribute('data-id');
                const add1 = this.getAttribute('data-add1');
                const add2 = this.getAttribute('data-add2');
                const add3 = this.getAttribute('data-add3');
                const state = this.getAttribute('data-state');
                const pinCode = this.getAttribute('data-pin');
                
                
                document.getElementById('clAddId11').value = clAddId;
                document.getElementById('addr1').value = add1;
                document.getElementById('addr2').value = add2;
                document.getElementById('addr3').value = add3;
                document.getElementById('states1').value = state;
                document.getElementById('pin_codes1').value = pinCode;
            });
        });
    });


// Bank Details

   document.addEventListener('DOMContentLoaded', function () {
  const editButtons = document.querySelectorAll('.editBtn');
  
  editButtons.forEach(button => {
    button.addEventListener('click', function () {
      
      const bankId = this.getAttribute('data-id1');
      const bank1 = this.getAttribute('data-bank1');
      const bank2 = this.getAttribute('data-bank2');
      const bank3 = this.getAttribute('data-bank3');
      const bank4 = this.getAttribute('data-bank4');
      const bank5 = this.getAttribute('data-bank5');
      
      
      document.getElementById('bankId11').value = bankId;
      document.getElementById('bank_h_name1').value = bank1;
      document.getElementById('bank_account_no1').value = bank2;
      document.getElementById('bank_ifsc_code1').value = bank3;
      document.getElementById('bank_name1').value = bank4;
      document.getElementById('bank_address1').value = bank5;
    });
  });
});

// Complaince Edit

  document.addEventListener('DOMContentLoaded', function () {
    const editButtons = document.querySelectorAll('.editBtn');
  
    editButtons.forEach(button => {
        button.addEventListener('click', function () {
            const compMasterId = this.getAttribute('data-id');
            const compId = this.getAttribute('data-comp');
            
            
            document.getElementById('cpl_id11').value = compMasterId;
            document.getElementById('clCompId').value = compId; 
        });
    });
});


 
</script>
    <!-- end main content-->



<?= $this->endSection() ?>
