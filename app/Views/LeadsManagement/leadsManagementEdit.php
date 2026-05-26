<?= $this->extend('partials/main') ?>

<?= $this->section('content') ?>

 
  
    <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main_background_color extra_margin_main_content_show_all_client">

      <div class="page-content">
        <form action="">
          <div class="container-fluid">

            <div class="col-xxl-12">
              <!-- <h5 class="mb-3">Card Header Tabs</h5> -->
              <form id="leadsForm">
              <div class="card">
                <div class="card-header align-items-center d-flex">
                  <div class="flex-grow-1 oveflow-hidden">
                    <h5>Update Leads</h5>
                  </div>
                  <div class="flex-shrink-0 ms-2">
                    <ul class="nav justify-content-end nav-tabs-custom rounded card-header-tabs border-bottom-0"
                      role="tablist">
                      <li class="nav-item">
                        <a class="nav-link active " data-bs-toggle="tab" href="#particulars" role="tab">
                          <i class=" ri-chat-check-line stepsvalidation"></i>Particulars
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
                        <form action="">
                          <div class="row">
                            <div class="col-md-6">
                              <div class="mb-3">
                              	<input type="hidden" value="<?= esc($leadData['led_m_id']) ?>" name="leadId" id="leadId">
                                <label for="" class="form-label"><strong>Contact Name</strong></label>
                                <input type="text" value="<?= esc($leadData['led_contact_name']) ?>" name="contact_name" id="contact_name" class="input_color form-control" placeholder="Enter Contact Name">
                              </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6">
                              <div class="mb-3">
                                <label for="" class="form-label"><strong>Company Name</strong></label>
                                <input type="text" value="<?= esc($leadData['led_company_name']) ?>" name="company_name" id="company_name" class="input_color form-control" placeholder="Enter Company Name"
                                 >
                              </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6">
                              <div class="mb-3">
                                <label for="" class="form-label"><strong>Contact Number</strong></label>
                                
                                 <input type="text" class="form-control input_color" placeholder="Enter Contact No" id="contact_no"  maxlength="10" name="contact_no" value="<?= esc($leadData['led_contact_no']) ?>" pattern="\d{10}" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);">
                              </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6">
                              <div class="mb-3">
                                <label for="" class="form-label"><strong>Email</strong></label>
                                <input type="email" value="<?= esc($leadData['led_email']) ?>" name="email" id="email" class="input_color form-control" placeholder="Enter Email" id="">
                                <div id="email_msg"></div>
                              </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6">
                              <div class="mb-3">
                                <label for="address1ControlTextarea" class="form-label">Status</label>
                                <select name="lead_status" id="lead_status" class="form-select input_color" data-choices>
                                  <option selected disabled>Choose...</option>
                                 <?php foreach ($data as $item): ?>
                                 <option value="<?= esc($item['st_id']) ?>" <?= ($item['st_id'] == $leadData['led_st_id']) ? 'selected' : '' ?>><?= esc($item['st_name']) ?></option>
                            
                                 <?php endforeach; ?>
                                </select>
                              </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6">
                              <div class="mb-3">
                                <label for="" class="form-label"><strong>Next Follow Up</strong></label>
                                <input type="date" value="<?= esc($leadData['led_next_follow_up']) ?>" name="follow_up" class="input_color form-control" id="follow_up">
                              </div>
                            </div>
                            <!--end col-->
                            <div class="col-md-6">
                              <div class="mb-3">
                                <label for="" class="form-label"><strong>FeedBack</strong></label>
                                <!-- <input type="text"  placeholder="Enter Email" id=""> -->
                                <textarea name="feedback"   class="input_color form-control" id="feedback"><?= esc($leadData['led_feedback']) ?></textarea>
                              </div>
                            </div>
                            <!--end col-->
                          </div>
                          <!--end row-->
                      </div>
                    </div>
                  </div>
                </div><!-- end card-body -->
                <div class="card-footer">
                	<div class="text-center p-2">
                      <button type="button" class="btn btn-primary" onclick="leadsUpdate()">Update</button>
                       <a href="<?= base_url('/leadsManagementList'); ?>" class="btn btn-light">Cancel</a>
                     </div>
                </div>
              </div><!-- end card -->
          </form>
            </div>

            <!--end row-->
          </div>
          <!--end row-->
         
      </div>
      <!-- End Page-content -->
    </div>
    <!-- end main content-->

    <script type="text/javascript">


       $(document).ready(function() {
    $("#email").on("keyup", function() {
        var email = $(this).val();
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (email.length === 0) {
            $("#email_msg").html(""); 
        } else if (!emailRegex.test(email)) {
            $("#email_msg").html('<span style="color: red;">Invalid email format</span>');
        } else {
            $("#email_msg").html('<span style="color: green;"></span>'); 
        }
    });
});
    	 
    	function leadsUpdate() {
    const leadId = $('#leadId').val();
    const contact_name = $('#contact_name').val();
    const company_name = $('#company_name').val();
    const contact_no = $('#contact_no').val();
    const email = $('#email').val();
    const lead_status = $('#lead_status').val(); 
    const follow_up = $('#follow_up').val();
    const feedback = $('#feedback').val();

    $.ajax({
        url: "<?php echo site_url('/leadsUpdate'); ?>",
        type: "POST",
        data: {
        	leadId: leadId,
            contact_name: contact_name,
            company_name: company_name,
            contact_no: contact_no,
            email: email,
            lead_status: lead_status,
            follow_up: follow_up,
            feedback: feedback
        },
        dataType: "json",
        success: function (response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message || 'Lead saved successfully!',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    // Redirect to the lead list page
                    window.location.href = "<?= base_url('/leadsManagementList') ?>";
                });

                $('#leadsForm')[0].reset();
                
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops!',
                    text: response.message || 'Something went wrong.'
                });
            }
        },
        error: function (xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                html: xhr.responseText || 'Something went wrong.',
                confirmButtonText: 'OK'
            });
        }
    });
}



    </script>

<?= $this->endSection() ?>
