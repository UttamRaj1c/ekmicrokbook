<?= $this->extend('partials/main') ?>

<?= $this->section('content') ?>

<div class="main_background_color extra_margin_main_content_show_all_client">

  <div class="page-content">
    <div class="container-fluid">

      <div class="row">
        <div class="col">

          <div class="h-100">

            <div class="col-md-12 d-flex bg-white mb-3 align-items-center px-4">

                            <div class="col-md-4">
                                <h6><a style="color: #303651;" href="<?= base_url("/clientMaster") ?>">Quick Client</a> / Director Add </h6>
                            </div>

                            <div class="col-md-2">
                            </div>

                            <div style="margin-left: 60px;" class="d-flex float-end col-md-6 align-items-cente justify-content-center pb-2">
                                <?= $this->include('partials/director_nav') ?>
                            </div>

                        </div>

                        <?= $this->include('partials/director_nav2') ?>


<!-- section-1 -->
<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">
        <div class="row">
          <!-- Date of Board Meeting -->
          <div class="col-md-6 mb-3">
            <div class="row align-items-center">
              <div class="col-md-4">
                <label for="dateOfBoardMeeting" class="form-label">Date of Board Meeting</label>
              </div>
              <div class="col-md-8">
                <input name="date_of_board_meeting" type="date" class="form-control input_color" 
                id="dateOfBoardMeeting">
              </div>
            </div>
          </div>
          <!--end col-->

          <!-- Date of Relevant EGM -->
          <div class="col-md-6 mb-3">
            <div class="row align-items-center">
              <div class="col-md-4">
                <label for="dateOfRelevantEGM" class="form-label">Date of Relevant EGM</label>
              </div>
              <div class="col-md-8">
                <input name="date_of_relevant_egm" type="date" class="form-control input_color" 
                id="dateOfRelevantEGM">
              </div>
            </div>
          </div>
          <!--end col-->

          <!-- Date of Relevant AGM -->
          <div class="col-md-6 mb-3">
            <div class="row align-items-center">
              <div class="col-md-4">
                <label for="dateOfRelevantAGM" class="form-label">Date of Relevant AGM</label>
              </div>
              <div class="col-md-8">
                <input name="date_of_relevant_agm" type="date" class="form-control input_color" 
                id="dateOfRelevantAGM">
              </div>
            </div>
          </div>
          <!--end col-->
        </div>

        <br>
        <div class="row">
          <div class="col-md-12">
            <label for="">Total No. of Reportings on this Event</label>
          </div>
        </div>
        
        <div class="row">
          <!-- Directors -->
          <div class="col-md-6 mb-3">
            <div class="row align-items-center">
              <div class="col-md-4">
                <label for="totalDirectors" class="form-label">Directors</label>
              </div>
              <div class="col-md-8">
                <input name="total_directors" type="number" class="form-control input_color" 
                placeholder="Directors" id="totalDirectors">
              </div>
            </div>
          </div>
          <!--end col-->

          <!-- KMPs -->
          <div class="col-md-6 mb-3">
            <div class="row align-items-center">
              <div class="col-md-4">
                <label for="totalKMPs" class="form-label">KMPs</label>
              </div>
              <div class="col-md-8">
                <input name="total_kmps" type="number" class="form-control input_color" 
                placeholder="KMPs" id="totalKMPs">
              </div>
            </div>
          </div>
          <!--end col-->
        </div>
      </div>
    </div><!-- end card -->
  </div>
</div>

<!-- section-2 -->
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <!-- Type -->
                    <div class="col-md-6 mb-3">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label for="typeOfPerson" class="form-label">Type</label>
                            </div>
                            <div class="col-md-8">
                                <select name="typeOfPerson" id="typeOfPerson" class="form-select input_color">
                                    <option value="" selected>Select Type</option>
                                    <option value="Director">Director</option>
                                    <option value="KMP">KMPs</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Name -->
                    <div class="col-md-6 mb-3">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label for="directorName" class="form-label">Name</label>
                            </div>
                            <div class="col-md-8">
                                <input name="director_name" type="text" class="form-control input_color" 
                                placeholder="Name" id="directorName">
                            </div>
                        </div>
                    </div>

                    <!-- Nick Name -->
                    <div class="col-md-6 mb-3">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label for="nickName" class="form-label">Nick Name</label>
                            </div>
                            <div class="col-md-8">
                                <input name="nick_name" type="text" class="form-control input_color" 
                                placeholder="Nick Name" id="nickName">
                            </div>
                        </div>
                    </div>

                    <!-- Father -->
                    <div class="col-md-6 mb-3">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label for="fatherName" class="form-label">Father</label>
                            </div>
                            <div class="col-md-8">
                                <input name="father_name" type="text" class="form-control input_color" 
                                placeholder="Father" id="fatherName">
                            </div>
                        </div>
                    </div>

                    <!-- DIN -->
                    <div class="col-md-6 mb-3">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label for="dinNumber" class="form-label">DIN</label>
                            </div>
                            <div class="col-md-8">
                                <input name="din_number" type="number" class="form-control input_color" 
                                placeholder="DIN" id="dinNumber" oninput="validateAllFormats()">
                                <p id="din-error" style="color: red; margin-top: 5px; margin-bottom: 0;"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6 mb-3">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label for="emailId" class="form-label">Email</label>
                            </div>
                            <div class="col-md-8">
                                <input name="email" type="email" class="form-control input_color" 
                                id="emailId" oninput="validateAllFormats()">
                                <p id="email-error" style="color: red; margin-top: 5px; margin-bottom: 0;"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Designation -->
                    <div class="col-md-6 mb-3">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label for="designation" class="form-label">Designation</label>
                            </div>
                            <div class="col-md-8">
                                <select name="designation" id="designation" class="form-select input_color">
                                    <option value="" selected disabled>Select Designation</option>
                                    <option value="Director">Director</option>
                                    <option value="Additional Director">Additional Director</option>
                                    <option value="Managing Director">Managing Director</option>
                                    <option value="Whole Time Director">Whole Time Director</option>
                                    <option value="Alternate">Alternate</option>
                                    <option value="Director appointed in casual Vacancy">Director appointed in casual Vacancy</option>
                                    <option value="Nominee Director">Nominee Director</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Category -->
                    <div class="col-md-6 mb-3">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label for="category" class="form-label">Category</label>
                            </div>
                            <div class="col-md-8">
                                <select name="category" id="category" class="form-select input_color">
                                    <option value="" selected disabled>Choose...</option>
                                    <option value="Promoter">Promoter</option>
                                    <option value="Professional">Professional</option>
                                    <option value="Independent">Independent</option>
                                    <option value="Small Shareholders Director">Small Shareholders Director</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Capacity -->
                    <div class="col-md-6 mb-3">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label for="capacity" class="form-label">Capacity</label>
                            </div>
                            <div class="col-md-8">
                                <select name="capacity" id="capacity" class="form-select input_color">
                                    <option value="" selected disabled>Choose...</option>
                                    <option value="Executive">Executive</option>
                                    <option value="Non-Executive">Non-Executive</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Whether Chairman -->
                    <div class="col-md-6 mb-3">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label for="isChairman" class="form-label">Whether Chairman</label>
                            </div>
                            <div class="col-md-8">
                                <select name="is_chairman" id="isChairman" class="form-select input_color">
                                    <option value="" selected disabled>Choose...</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Period -->
                    <div class="col-md-6 mb-3">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label for="period" class="form-label">Period</label>
                            </div>
                            <div class="col-md-8">
                                <input name="period" type="number" class="form-control input_color" 
                                placeholder="Period" id="period">
                            </div>
                        </div>
                    </div>

                    <!-- Type of Office -->
                    <div class="col-md-6 mb-3">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label for="typeOfOffice" class="form-label">Type of Office</label>
                            </div>
                            <div class="col-md-8">
                                <select name="type_of_office" id="typeOfOffice" class="form-select input_color">
                                    <option value="" selected disabled>Select one</option>
                                    <option value="Executive">Executive</option>
                                    <option value="Non-Executive">Non-Executive</option>  
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Type of Event -->
                    <div class="col-md-6 mb-3">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label for="typeOfEvent" class="form-label">Type of Event</label>
                            </div>
                            <div class="col-md-8">
                                <select name="type_of_event" id="typeOfEvent" class="form-select input_color">
                                    <option value="" selected disabled>Select one</option>
                                    <option value="Appointment">Appointment</option>
                                    <option value="Change of Designation">Change of Designation</option>
                                    <option value="Cessation">Cessation</option>
                                    <option value="Appointment due to disqualification">Appointment due to disqualification of all the existing directors</option>
                                    <option value="Appointment by liquidator">Appointment by liquidator / IRP/ RP</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Reason of Resignation/Ceasation -->
                    <div class="col-md-6 mb-3">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label for="reason" class="form-label">Reason of Resignation/Ceasation</label>
                            </div>
                            <div class="col-md-8">
                                <select name="reason" id="reason" class="form-select input_color">
                                    <option value="" selected disabled>Select one</option>
                                    <option value="Resignation u/s 168">Resignation u/s 168</option>
                                    <option value="Retirement">Retirement</option>
                                    <option value="Death">Death</option>
                                    <option value="Disqualification u/s 164">Disqualification u/s 164</option>
                                    <option value="Exceeding Max number of directorships u/s 165">Exceeding Max number of directorships u/s 165</option>
                                    <option value="Vacation of office u/s 161">Vacation of office u/s 161</option>
                                    <option value="Vacation of office u/s 167">Vacation of office u/s 167</option>
                                    <option value="Removal u/s 169">Removal u/s 169</option>
                                    <option value="Nominee withdrawan by appointing authoroty">Nominee withdrawan by appointing authoroty</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Date of Event -->
                    <div class="col-md-6 mb-3">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label for="dateOfEvent" class="form-label">Date of Event</label>
                            </div>
                            <div class="col-md-8">
                                <input name="date_of_event" type="date" class="form-control input_color" 
                                id="dateOfEvent">
                            </div>
                        </div>
                    </div>

                    <!-- Date Upto -->
                    <div class="col-md-6 mb-3">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label for="dateUpto" class="form-label">Date Upto</label>
                            </div>
                            <div class="col-md-8">
                                <select name="date_upto" id="dateUpto" class="form-select input_color">
                                    <option value="" selected disabled>Choose...</option>
                                    <option value="2024-2025">2024-2025</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Filing of Forms -->
                    <div class="col-md-12 mb-3">
                      <div class="col-md-6">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label for="filingForms" class="form-label">Filing of Forms</label>
                            </div>
                            <div class="col-md-8">
                                <button type="button" id="filingForms" class="btn btn-primary form-control" 
                                data-bs-toggle="modal" data-bs-target="#composemodal2">
                                <i data-feather="plus-circle" class="icon-xs me-1 icon-dual-light"></i>Add
                                </button>
                            </div>
                        </div>
                      </div>
                    </div>

                    <!-- Copy of Doc -->
                    <div class="col-md-6 mb-3">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <label for="documentUpload" class="form-label">Copy of Doc</label>
                            </div>
                            <div class="col-md-8">
                                <div class="dropzone" style="display: none;"></div>
                                <input name="documents[]" type="file" id="documentUpload" 
                                class="filepond filepond-input-multiple" multiple 
                                data-allow-reorder="true" data-max-file-size="3MB" data-max-files="1000">

                                <ul class="list-unstyled mb-0" id="dropzone-preview">
                                    <li class="mt-2" id="dropzone-preview-list">
                                        <div class="border rounded"></div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <button type="button" class="btn custome_btn_color">DIR-2</button>
                    <button type="button" class="btn custome_btn_color">Disclosure of Non-Disqualification</button>
                    <button type="button" class="btn custome_btn_color">DIR-8</button>
                    <button type="button" class="btn custome_btn_color">Letter of Appointment</button>
                    <button type="button" class="btn custome_btn_color">Particulars of Directors</button>
                    <button type="button" class="btn custome_btn_color">Board Resolution</button>
                    <button type="button" class="btn custome_btn_color">Member's Resolution</button>
                    <button type="button" class="btn custome_btn_color">Resignation Letter</button>
                    <button type="button" class="btn custome_btn_color">Acceptance of Resignation</button>
                    <button type="button" class="btn custome_btn_color">All Together</button>
                    
                    <div class="ms-auto">
                        <button type="button" id="submitForm" class="btn btn-success">Add</button>
                    </div>
                </div>

                <!-- Error Alert -->
                <div class="col-md-12 mt-3">
                    <div id="errorAlert" class="alert alert-danger d-none"></div>
                </div>
            </div>
        </div><!-- end card -->
    </div>
</div>

<!-- section-3 -->
<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">
        <div class="card-body">
          <!-- Tab panes -->
          <div class="tab-content text-muted">
            <div class="tab-pane active" id="Director" role="tabpanel">


              <div class="row" id="showResult"></div>




            </div>

          </div>
        </div><!-- end card-body -->
      </div>
    </div><!-- end card -->
    <!-- end col -->
  </div>
  <!-- end col -->
</div>

<div class="row mt-2">
  <div class="col-md-12 my-2 mt-3">
    <div id="errorAlert2" class="alert alert-danger d-none"></div>
  </div>

  <div class="col-12">
    <div class="page-title-box ">
      <div class="text-center p-2">
        <button class="btn btn-primary" id="saveMeetingBtn" onclick="saveDiectorMeeting();">Save</button>
        <button class="btn btn-primary">Cancel</button>
      </div>
      
    </div>
  </div>

</div>





</div>
</div>
</div>
</div>
</div>
</div>










<!--Filing of Forms popup -->
<div class="modal fade" id="composemodal2" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header p-3 bg-light">
        <h5 class="modal-title" id="composemodalTitle">New Message</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div>

          <div class="row g-3">
  <!-- Date -->
  <div class="col-md-6">
    <div class="row align-items-center position-relative">
      <div class="col-md-4">
        <label for="Date" class="form-label">Date</label>
      </div>
      <div class="col-md-8">
        <input id="Date" type="date" class="input_color form-control">
      </div>
    </div>
  </div>

  <!-- Form No. -->
  <div class="col-md-6">
    <div class="row align-items-center position-relative">
      <div class="col-md-4">
        <label for="Form_No" class="form-label">Form No.</label>
      </div>
      <div class="col-md-8">
        <input id="Form_No" type="number" class="input_color form-control">
      </div>
    </div>
  </div>

  <!-- SRN -->
  <div class="col-md-6">
    <div class="row align-items-center position-relative">
      <div class="col-md-4">
        <label for="SRN" class="form-label">SRN</label>
      </div>
      <div class="col-md-8">
        <input id="SRN" type="number" class="input_color form-control">
      </div>
    </div>
  </div>

  <!-- Narration of Event -->
  <div class="col-md-6">
    <div class="row align-items-center position-relative">
      <div class="col-md-4">
        <label for="Narration_of_Event" class="form-label">Narration of Event</label>
      </div>
      <div class="col-md-8">
        <input id="Narration_of_Event" type="text" class="input_color form-control">
      </div>
    </div>
  </div>

  <!-- By Us -->
  <div class="col-md-6">
    <div class="row align-items-center position-relative">
      <div class="col-md-4">
        <label for="By_Us" class="form-label">By Us</label>
      </div>
      <div class="col-md-8">
        <input id="By_Us" type="text" class="input_color form-control">
      </div>
    </div>
  </div>

  <!-- By Client -->
  <div class="col-md-6">
    <div class="row align-items-center position-relative">
      <div class="col-md-4">
        <label for="By_Client" class="form-label">By Client</label>
      </div>
      <div class="col-md-8">
        <input id="By_Client" type="text" class="input_color form-control">
      </div>
    </div>
  </div>

  <!-- Form & Challan -->
  <div class="col-md-6">
    <div class="row align-items-center position-relative">
      <div class="col-md-4">
        <label for="Form_Challan" class="form-label">Form & Challan</label>
      </div>
      <div class="col-md-8">
        <input id="Form_Challan" type="text" class="input_color form-control">
      </div>
    </div>
  </div>

  <!-- Copy of Doc -->
  <div class="col-md-6">
    <div class="row align-items-center">
      <div class="col-md-4">
        <label for="Copy_of_other_Docs" class="form-label">Copy of Doc</label>
      </div>
      <div class="col-md-8">
        <div class="file-upload-wrapper">
          <input id="Copy_of_other_Docs" type="file" 
                 class="filepond filepond-input-multiple" 
                 multiple name="filepond" 
                 data-allow-reorder="true" 
                 data-max-file-size="3MB" 
                 data-max-files="1000">
          <ul class="list-unstyled mb-0 mt-2" id="dropzone-preview">
            <li class="mt-1" id="dropzone-preview-list">
              <!-- File preview template will be inserted here -->
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div> 



        </div>
      </div>
      <div class="modal-footer">
        <div class="btn-group">
          <button type="button" class="btn btn-success" id="saveData">Add</button>
          <button type="button" class="btn btn-ghost-danger" data-bs-dismiss="modal">Cancel</button>

        </div>
      </div>

      <div class="container">
        <table class="table table-bordered" id="dataTable">
          <thead>
            <tr>
              <th>Date</th>
              <th>Form No.</th>
              <th>SRN</th>
              <th>Narration of Event</th>
              <th>By Us</th>
              <th>By Client</th>
              <th>Form & Challan</th>
              <th>Copy of other Docs</th>
            </tr>
          </thead>
          <tbody>
            <!-- New rows will be added here -->

          </tbody>
        </table>
        <button type="submit" class="btn btn-success float-end mb-2">Save</button>
      </div>

    </div>
  </div>
</div>


<script>
  loadSavedDirectorTrxData();

  function saveDiectorMeeting(argument) {
    var listCount = document.getElementById('listCount').innerHTML;
    var dirCount = document.getElementById('dirCount').innerHTML;
    var kmpCount = document.getElementById('kmpCount').innerHTML;

    let formData = new FormData();
    formData.append("client_nick_id", $('#clientNickOption').val());

    formData.append('date_of_board_meeting', $('#dateOfBoardMeeting').val());
    formData.append('date_of_relevant_egm', $('#dateOfRelevantEGM').val());
    formData.append('date_of_relevant_agm', $('#dateOfRelevantAGM').val());
    formData.append('total_directors', $('#totalDirectors').val());
    formData.append('total_kmps', $('#totalKMPs').val());
    formData.append('listCount', listCount);
    formData.append('dirCount', listCount);
    formData.append('kmpCount', listCount);

    $.ajax({
      url: '/saveDirectorMeetings',
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      dataType: 'json',
      success: function (response) {

        if (response.status === 'error') {
          let errorMessage = '<ul>';
          $.each(response.errors, function (key, value) {
            errorMessage += `<li>${value}</li>`;
          });
          errorMessage += '</ul>';
          $('#errorAlert2').removeClass('d-none').html(errorMessage);
        } else if (response.status === 'success') {
    $('#errorAlert2').addClass('d-none').empty(); // Clear old error message
    Swal.fire({
      icon: 'success',
      title: 'Success',
      text: response.message,
      confirmButtonText: 'OK'
    }).then(() => {
        location.reload(); // Reload the current page
      });
  }


},
error: function (xhr, status, error) {
  console.log("XHR:", xhr.responseText);
  Swal.fire('Server Error', 'Something went wrong. Please try again.', 'error');
}
});
  }

  $(document).ready(function () {
    $('#submitForm').on('click', function (e) {
      e.preventDefault();

      let formData = new FormData();

      formData.append("client_nick_id", $('#clientNickOption').val());

        // Get hidden values and append them
        formData.append('dirCount', $('#dirCount').text());
        formData.append('kmpCount', $('#kmpCount').text());

      formData.append('typeOfPerson', $('#typeOfPerson').val());
      formData.append('date_of_board_meeting', $('#dateOfBoardMeeting').val());
      formData.append('date_of_relevant_egm', $('#dateOfRelevantEGM').val());
      formData.append('date_of_relevant_agm', $('#dateOfRelevantAGM').val());
      formData.append('total_directors', $('#totalDirectors').val());
      formData.append('total_kmps', $('#totalKMPs').val());
      formData.append('director_name', $('#directorName').val());
      formData.append('nick_name', $('#nickName').val());
      formData.append('father_name', $('#fatherName').val());
      formData.append('din_number', $('#dinNumber').val());
      formData.append('email', $('#emailId').val());
      formData.append('designation', $('#designation').val());
      formData.append('category', $('#category').val());
      formData.append('capacity', $('#capacity').val());
      formData.append('is_chairman', $('#isChairman').val());
      formData.append('period', $('#period').val());
      formData.append('type_of_office', $('#typeOfOffice').val());
      formData.append('type_of_event', $('#typeOfEvent').val());
      formData.append('reason', $('#reason').val());
      formData.append('date_of_event', $('#dateOfEvent').val());
      formData.append('date_upto', $('#dateUpto').val());

      let pond = FilePond.find(document.querySelector('#documentUpload'));
      let files = pond.getFiles();

      if (files.length > 0) {
        files.forEach(fileItem => {
          formData.append('documents[]', fileItem.file);
        });
      }

      $.ajax({
        url: '/saveDirectorMoreTransactions',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function (response) {

          if (response.status === 'error') {
            let errorMessage = '<ul>';
            $.each(response.errors, function (key, value) {
              errorMessage += `<li>${value}</li>`;
            });
            errorMessage += '</ul>';
            $('#errorAlert').removeClass('d-none').html(errorMessage);
          } else if (response.status === 'success') {
            $('#errorAlert').addClass('d-none').html('');
            Swal.fire({
              icon: 'success',
              title: 'Success',
              text: response.message,
              confirmButtonText: 'OK'
            }).then(() => {
              loadSavedDirectorTrxData();
            });
          }

        },
        error: function (xhr, status, error) {
          console.log("XHR:", xhr.responseText);
          Swal.fire('Server Error', 'Something went wrong. Please try again.', 'error');
        }
      });
    });
  });



  function loadSavedDirectorTrxData(){
    $.ajax({
      url: "<?php echo site_url('/getDirectorMoreTransactions') ?>",
      type: "POST",
      success: function(data) {
        $('#showResult').html(data);
      },
      error: function(jXHR, textStatus, errorThrown) {
        console.log(jXHR.responseText);
      }
    });
  }


  function deleteRecord(id) {
    Swal.fire({
      title: 'Are you sure?',
      text: 'You are about to delete this record.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: "<?= site_url('deleteDirectorTransaction') ?>",
          type: "POST",
          data: { id: id },
          success: function (response) {
            if (response.status === 'success') {
              Swal.fire('Deleted!', response.message, 'success');
                        loadSavedDirectorTrxData(); // reload the table data
                      } else {
                        Swal.fire('Error!', response.message, 'error');
                      }
                    },
                    error: function () {
                      Swal.fire('Error!', 'Something went wrong.', 'error');
                    }
                  });
      }
    });
  }


function validateAllFormats() {
  const dinInput = document.getElementById('dinNumber');
  const dinError = document.getElementById('din-error');

  const emailInput = document.getElementById('emailId');
  const emailError = document.getElementById('email-error');

  const submitBtn = document.getElementById('submitForm');

  let isValid = true;

  // ================= DIN VALIDATION =================
  const din = dinInput.value.trim();
  dinError.textContent = "";

  if (din !== "") {
    const dinPattern = /^[0-9]{8}$/;
    if (!dinPattern.test(din)) {
      dinError.textContent = "Invalid DIN format. DIN must be exactly 8 digits.";
      isValid = false;
    }
  }

  // ================= EMAIL VALIDATION =================
  const email = emailInput.value.trim();
  emailError.textContent = "";

  if (email !== "") {
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
      emailError.textContent = "Invalid email format. Please enter a valid email.";
      isValid = false;
    }
  }

  // ================= SUBMIT BUTTON =================
  submitBtn.disabled = !isValid;
}

</script>


<?= $this->endSection() ?>



