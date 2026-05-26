 <?= $this->extend('partials/main') ?>

 <?= $this->section('content') ?>

 <!-- ============================================================== -->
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
                 <h6><a style="color: #303651;" href="<?= base_url("/clientMasterLLP") ?>">Quick Client</a> / Charges</h6>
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
                     <h5>Add Charges</h5>
                   </div>
                   <div class="card-body">

                     <div class="row align-items-center">
                       <div class="col-md-2">
                         <label for="" class="form-label"><strong>Charge ID</strong></label>
                       </div>
                       <div class="col-md-4">
                         <input type="text" class="input_color form-control" id="charge_id" name="charge_id" placeholder="Enter Charge ID">
                       </div>
                       <div class="col-md-2">
                         <label class="form-label"><strong>Last Action</strong></label>
                       </div>
                       <div class="col-md-4">
                         <input type="text" class="input_color form-control" id="last_action" name="last_action" placeholder="Enter Last Action">
                       </div>
                     </div>

                     <div class="row align-items-center">
                       <div class="col-md-2">
                         <label class="form-label"><strong>Bank</strong></label>
                       </div>
                       <div class="col-md-4">
                         <select class="form-control input_color" data-choices name="bank_name" id="bank_name">
                           <option value="">Select Bank</option>
                           <option value="Allahabad Bank">Allahabad Bank</option>
                           <option value="Andhra Bank">Andhra Bank</option>
                           <option value="Axis Bank">Axis Bank</option>
                           <option value="Bandhan Bank">Bandhan Bank</option>
                           <option value="Bank of Baroda">Bank of Baroda</option>
                           <option value="Bank of India">Bank of India</option>
                           <option value="Bank of Maharashtra">Bank of Maharashtra</option>
                           <option value="Canara Bank">Canara Bank</option>
                           <option value="Central Bank of India">Central Bank of India</option>
                           <option value="City Union Bank">City Union Bank</option>
                           <option value="Corporation Bank">Corporation Bank</option>
                           <option value="DCB Bank">DCB Bank</option>
                           <option value="Dena Bank">Dena Bank</option>
                           <option value="Deutsche Bank">Deutsche Bank</option>
                           <option value="Dhanlaxmi Bank">Dhanlaxmi Bank</option>
                           <option value="Federal Bank">Federal Bank</option>
                           <option value="HDFC Bank">HDFC Bank</option>
                           <option value="HSBC">HSBC</option>
                           <option value="ICICI Bank">ICICI Bank</option>
                           <option value="IDBI Bank">IDBI Bank</option>
                           <option value="IDFC FIRST Bank">IDFC FIRST Bank</option>
                           <option value="Indian Bank">Indian Bank</option>
                           <option value="Indian Overseas Bank">Indian Overseas Bank</option>
                           <option value="IndusInd Bank">IndusInd Bank</option>
                           <option value="Jammu & Kashmir Bank">Jammu & Kashmir Bank</option>
                           <option value="Karnataka Bank">Karnataka Bank</option>
                           <option value="Karur Vysya Bank">Karur Vysya Bank</option>
                           <option value="Kotak Mahindra Bank">Kotak Mahindra Bank</option>
                           <option value="Lakshmi Vilas Bank">Lakshmi Vilas Bank</option>
                           <option value="Punjab & Sind Bank">Punjab & Sind Bank</option>
                           <option value="Punjab National Bank">Punjab National Bank</option>
                           <option value="RBL Bank">RBL Bank</option>
                           <option value="South Indian Bank">South Indian Bank</option>
                           <option value="State Bank of India">State Bank of India</option>
                           <option value="Syndicate Bank">Syndicate Bank</option>
                           <option value="Tamilnad Mercantile Bank">Tamilnad Mercantile Bank</option>
                           <option value="UCO Bank">UCO Bank</option>
                           <option value="Union Bank of India">Union Bank of India</option>
                           <option value="United Bank of India">United Bank of India</option>
                           <option value="Yes Bank">Yes Bank</option>
                         </select>
                       </div>
                       <div class="col-md-2">
                         <label for="" class="form-label"><strong>Amount</strong></label>
                       </div>
                       <div class="col-md-4">
                         <input type="number" class="input_color form-control" id="amount" name="amount" placeholder="Enter Amount">
                       </div>
                     </div>

                     <div class="row align-items-center">
                       <div class="col-md-2">
                         <label class="form-label mb-0"><strong>Dt of Creation</strong></label>
                       </div>
                       <div class="col-md-4">
                         <input type="date" class="input_color form-control" id="dt_of_creation" name="dt_of_creation" placeholder="">
                       </div>
                       <div class="col-md-2">
                         <label class="form-label mb-0"><strong>Dt of Satisfaction</strong></label>
                       </div>
                       <div class="col-md-4">
                         <input type="date" class="input_color form-control" id="dt_of_satisfaction" name="dt_of_satisfaction" placeholder="">
                       </div>
                     </div>

                     <div class="row align-items-center">
                       <div class="col-md-2">
                         <label class="form-label mb-0"><strong>Security</strong></label>
                       </div>
                       <div class="col-md-4">
                         <input type="text" class="input_color form-control" id="security" name="security" placeholder="Enter Security">
                       </div>
                       <div class="col-md-2">
                         <label class="form-label mb-0"><strong>Comments</strong></label>
                       </div>
                       <div class="col-md-4">
                         <input type="text" class="input_color form-control" id="comments" name="comments" placeholder="Enter Comments">
                       </div>
                     </div>





                   </div>
                   <div class="card-footer">
                     <div class="text-center">
                       <button type="button" onclick="saveCharges()" class="btn btn-primary">Save</button>
                       <!--  <button type="button" class="btn btn-ghost-danger" data-bs-dismiss="modal">Cancel</button> -->
                     </div>
                   </div>
                 </div>
               </div>
             </div>


             <div class="row">
               <div class="col-lg-12">
                 <div class="card p-2">
                   <div class="card-header">
                     <h5>List of Charges</h5>
                   </div>
                   <div class="card-body">
                     <div class="table-responsive table-card">
                       <table class="table align-middle table-nowrap" id="customerTable">
                         <thead class="table-light">
                           <tr>
                             <th>Charge ID</th>
                             <th>Last Action</th>
                             <th>Bank</th>
                             <th>Amount</th>
                             <th>Dt of Creation</th>
                             <th>Dt of Satisfaction</th>
                             <th>Security</th>
                             <th>Comments</th>
                             <th>Action</th>
                           </tr>
                         </thead>
                         <tbody class="list form-check-all">
                           <?php foreach ($chargesData as $data): ?>
                             <tr class="whitw_row">
                               <td class="id" style="display:none;"><a href="javascript:void(0);"
                                   class="fw-medium link-primary">#VZ2101</a></td>
                               <td><?= esc($data['llp_charge_id']) ?></td>
                               <td><?= esc($data['llp_last_action']) ?></td>
                               <td><?= esc($data['llp_bank_name']) ?></td>
                               <td><?= esc($data['llp_amount']) ?></td>
                               <td><?= esc($data['llp_dt_of_creation']) ?></td>
                               <td><?= esc($data['llp_dt_of_satisfaction']) ?></td>
                               <td><?= esc($data['llp_security']) ?></td>
                               <td><?= esc($data['llp_comments']) ?></td>
                               <td>
                                 <div class="dropdown">
                                   <a href="#" role="button" id="dropdownMenuLink1" data-bs-toggle="dropdown"
                                     aria-expanded="false">
                                     <img width="30px" src="assets/images/menu.png" alt="">
                                   </a>

                                   <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink1">
                                     <li><a class="dropdown-item" href="<?= base_url('editCharges/' . $data['llp_char_id']) ?>">Edit</a></li>
                                     <li><button type="button" onclick="deleteCharges(<?= esc($data['llp_char_id']) ?>)" class="dropdown-item">Delete</button></li>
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
   function saveCharges() {


     const chargesId = $('#charge_id').val();
     const lastAction = $('#last_action').val();
     const bankName = $('#bank_name').val();
     const amount = $('#amount').val();
     const dtOfCreation = $('#dt_of_creation').val();
     const dtOfSatisfation = $('#dt_of_satisfaction').val();
     const security = $('#security').val();
     const comments = $('#comments').val();


     $.ajax({
       url: "<?= site_url('/saveCharge') ?>",
       type: "POST",
       data: {
         chargesId: chargesId,
         lastAction: lastAction,
         bankName: bankName,
         amount: amount,
         dtOfCreation: dtOfCreation,
         dtOfSatisfation: dtOfSatisfation,
         security: security,
         comments: comments

       },
       success: function(response) {
         if (response.success) {
           Swal.fire({
             icon: 'success',
             title: 'Saved!',
             text: response.message || 'Charges Saved Successfully.',
             timer: 1500,
             showConfirmButton: false
           }).then(() => {
             location.reload();
           });
         } else {
           Swal.fire({
             icon: 'error',
             title: 'Error!',
             text: response.message || 'Failed to save charges.',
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


   function deleteCharges(charId) {


     Swal.fire({
       title: 'Are you sure?',
       text: "This will Permanently Delete the Charges LLP.",
       icon: 'warning',
       showCancelButton: true,
       confirmButtonColor: '#3085d6',
       cancelButtonColor: '#d33',
       confirmButtonText: 'Yes, delete it!'
     }).then((result) => {
       if (result.isConfirmed) {
         $.ajax({
           url: "<?php echo site_url('/deleteCharges') ?>",
           type: "POST",
           data: {
             charId: charId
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

 <?= $this->endSection() ?>