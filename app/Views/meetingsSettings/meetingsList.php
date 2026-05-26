<?= $this->extend('partials/main') ?>
<?= $this->section('content') ?>

<div class="main_background_color extra_margin_main_content_show_all_client">
    <div class="page-content">

        <div class="container-fluid">


            <div class="row mt-2">
                <div class="col-12">
                    <div class="card" style="margin-top: -1.5rem; margin-bottom: -1.5rem;">
                        <div class="card-body">


                            <div class="row">
                                <div class="col-md-4">
                                    <label for="">Nick Name</label>
                                    <select class="form-control" data-choices name="clientNickOption" id="clientNickOption">
                                        <option value="">Select Nick Name</option>
                                        <?php foreach ($clientData as $clients) : ?>
                                            <option
                                                value="<?= $clients['cm_id']; ?>"
                                                data-name="<?= htmlspecialchars($clients['cm_name']); ?>"
                                                <?= (session()->get('selected_client_id') == $clients['cm_id']) ? 'selected' : ''; ?>>
                                                <?= htmlspecialchars($clients['cm_nick_name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-2 mb-3">
                                    <a href="<?= base_url('/clientMaster')  ?>" class="btn btn-primary user_role_save_button" id="addClient">Add New Client</a>

                                </div>


                                <div class="col-md-6">
                                    <label for="">Company Name</label>
                                    <div style="padding-top: 10px; font-weight: 600;">
                                        <?php if (session()->has('selected_company_name')): ?>
                                            <p id="companyNameDisplay"><?= session()->get('selected_company_name'); ?></p>
                                        <?php else: ?>
                                            <p id="companyNameDisplay">Company Name Will Display Here</p>
                                        <?php endif; ?>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>









            <div class="card" style="margin-top: 40px;">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">List of Meetings</h4>
                    <button class="btn btn-success" onclick="openCreateMeetingModal(0, 0, '')"><i class="mdi mdi-plus-circle"></i> Create a Meeting</button>
                </div>

                <div class="card-body">
                    <table id="sortable-zones" class="account-table table">
                        <thead>
                            <tr>
                                <th>##</th>
                                <th>Heading Of Meeting</th>
                                <th>Created By</th>
                                <th>Created At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($meetingData)) : ?>
                                <?php $i = 1;
                                foreach ($meetingData as $meet): ?>
                                    <tr>
                                        <td><?= $i++ ?></td> <!-- Serial number -->
                                        <td><?= strip_tags($meet['heading']) ?></td>
                                        <td><?= $meet['created_by_name'] ?></td>
                                        <td><?= $meet['created_at'] ?></td>
                                        <td>
                                            <a href="<?= base_url('meetingPrint/' . $meet['meeting_id']) ?>" target="_blank" class="btn btn-primary btn-sm">Print</a>
                                            <button
                                                class="btn btn-success btn-sm"
                                                onclick="openCreateMeetingModal(<?= $meet['meeting_id'] ?>, <?= $meet['heading_id'] ?>, '<?= htmlspecialchars(addslashes($meet['heading']), ENT_QUOTES) ?>')">
                                                Edit
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No meeting records found for the selected company.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>


                </div>

            </div>

        </div>
        <!-- container-fluid -->
    </div>
    <!-- End Page-content -->
</div>


<!-- Create Meeting Modal -->
<div id="createMeetingModal" class="modal fade" data-bs-keyboard="false" tabindex="-1" aria-labelledby="createMeetingModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-xl zoomIn">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createMeetingModalLabel">Create A Meeting</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> </button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="meeting_id" class="d-none" value="0">
                <div class="card">
                    <div class="card-body">
                        <ul class="nav nav-tabs nav-tabs-custom nav-success nav-justified mb-3" role="tablist">

                            <?php foreach ($zones as $zone): ?>


                                <li class="nav-item">
                                    <a class="nav-link <?php if ($zone['id'] == 1) echo 'active'; ?>" data-bs-toggle="tab" href="#tab<?= $zone['id'] ?>" role="tab">
                                        <?= $zone['short_name'] ?>
                                    </a>
                                </li>

                            <?php endforeach; ?>
                        </ul>

                        <!-- Tab panes -->
                        <div class="tab-content text-muted">
                            <div class="tab-pane active" id="tab1" role="tabpanel">
                                <div class="row">
                                    <div class="col-lg-12 my-2">
                                        <label class="form-label">Meeting Title</label>
                                        <select class="form-select" id="meeting_heading" onchange="setMeetingHeading(this.value)">
                                            <option selected>Select Meeting Title</option>
                                            <?php foreach ($zoneHeadingData as $content) : ?>
                                                <option value="<?= $content['zh_id'] ?>"><?= $content['zh_content'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-lg-12 my-2">
                                        <label class="form-label">Title</label>
                                        <input type="text" class="form-control" placeholder="Meeting Title" id="meeting_title" oninput="checkInputShortCode(this);">
                                    </div>
                                    <div class="col-lg-12 my-2">
                                        <div class="alert alert-danger d-none" id="tab1Error"></div>
                                    </div>
                                    <div class="col-lg-12 my-2">
                                        <button class="btn btn-info" onclick="saveMeetingHeading()" id="saveMeetingHeading">Save Meeting Heading</button>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane" id="tab2" role="tabpanel">
                                <h4>Meeting Details</h4>
                                <form action="" id="meetingDetails">
                                    <div class="row">
                                        <?php foreach ($zoneDetailsData as $content) :
                                            $inputType = 'text';
                                            if ($content['sc_field_type']) {
                                                $inputType = $content['sc_field_type'];
                                            }
                                        ?>
                                            <div class="col-lg-4 my-2">
                                                <label class="form-label"><?= $content['zd_variable'] ?></label>
                                                <input
                                                    type="<?= $inputType ?>"
                                                    class="form-control"
                                                    placeholder="<?= $content['zd_variable'] ?>"
                                                    id="input<?= $content['zd_id'] ?>"
                                                    name="input<?= $content['zd_id'] ?>" />

                                            </div>
                                        <?php endforeach; ?>
                                        <div class="col-lg-12 my-2">
                                            <div class="alert alert-danger d-none" id="tab2Error"></div>
                                        </div>

                                        <div class="col-lg-4 my-3">
                                            <button type="button" class="btn btn-primary" id="saveMeetingDetailsBtn">Save Meeting Details</button>
                                        </div>
                                    </div>
                                </form>
                            </div>



                            <div class="tab-pane" id="tab3" role="tabpanel">
                                <h4>Presense Details</h4>
                                <div class="row">

                                <div class="col-lg-12 my-2">
                                    <label class="form-label">Directors</label>
                                        <select class="form-select" multiple id="directorList">
                                            <option selected value="">Select Directors</option>
                                            <?php foreach ($directorListData as $content) : ?>
                                                <option value="<?= $content['dm_id'] ?>"
                                                    data-name="<?= htmlspecialchars($content['dm_name']) ?>">
                                                    <?= $content['dm_nick_name'] ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                </div>


                                <div class="col-lg-12 my-2">
                                    <label class="form-label">Auditors</label>
<select class="form-select" multiple id="auditorList">
    <?php foreach ($auditorListData as $content) : ?>
        <option value="<?= $content['am_id'] ?>" data-name="<?= htmlspecialchars($content['aud_name']) ?>">
            <?= $content['aud_name'] ?>
        </option>
    <?php endforeach; ?>
</select>
                                </div>
                                

                                    <div class="col-lg-12 my-2">
                                        <label class="form-label">Presense Template</label>
                                        <select class="form-select" id="presense_template" onchange="setMeetingPresense(this.value)">
                                            <option selected value="">Select Presense Template</option>
                                            <?php foreach ($zonePresenceData as $content) : ?>
                                                <option value="<?= $content['zp_id'] ?>"
                                                    data-content="<?= htmlspecialchars($content['zp_content']) ?>">
                                                    <?= $content['zp_title'] ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">Presense Content</label>
                                        <textarea class="form-control" id="meetingPresense" name="meetingPresense" placeholder="Content" rows="8"></textarea>
                                    </div>

                                    <div class="col-lg-4 my-3">
                                        <button class="btn btn-primary" onclick="saveMeetingPresense();">Save Meeting Presense</button>
                                    </div>

                                </div>

                            </div>

                            <div class="tab-pane" id="tab14" role="tabpanel">
                                <div class="d-flex">

                                </div>
                            </div>


                        </div>
                    </div><!-- end card-body -->
                </div><!-- end card -->

            </div><!--end modal-body-->
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
            </div>

        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->



<script>
    let editor, presenseEditor;
    let lastShortcodeData = {};

    document.addEventListener('DOMContentLoaded', function() {
        initEditors();
        setupMeetingDetailsForm();
        setupDateAutoFill();
        setupClientSelection();
        setupSaveMeetingBtn();
    });

    function initEditors() {
        const toolbarItems = [
            'heading', '|',
            'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|',
            'blockQuote', 'undo', 'redo'
        ];

        ClassicEditor
            .create(document.querySelector('#meeting_title'), {
                toolbar: {
                    items: toolbarItems
                }
            })
            .then(instance => {
                editor = instance;
                instance.model.document.on('change:data', () => checkInputShortCode(instance));
            });

        ClassicEditor
            .create(document.querySelector('#meetingPresense'))
            .then(instance  => {
                presenseEditor = instance;
        instance.model.document.on('change:data', () => checkInputShortCode(instance));
            })
            .catch(error => {
                console.error(error);
            });
    }


    let isUpdatingEditor = false;
    function checkInputShortCode(editorInstance) {

        if (isUpdatingEditor) return;
        
    const content = editorInstance.getData();
    const matches = content.match(/\[[^\]]+\]/g);
    if (!matches || matches.length === 0) return;

    const editorId = editorInstance.sourceElement.id;
    const serialized = matches.sort().join(',');

    if (lastShortcodeData[editorId] === serialized) return;
    lastShortcodeData[editorId] = serialized;

    let updated = content;
    const remainingShortcodes = [];

    matches.forEach(code => {
        const shortcode = code.replace(/\[|\]/g, '').toLowerCase();

        if (shortcode === 'director_list') {
            const selected = Array.from(document.querySelectorAll('#directorList option:checked'))
                .filter(opt => opt.value !== "")
                .map(opt => opt.dataset.name);

            const replacement = selected.length > 0 ? selected.join('<br>') : '[No Directors Selected]';
            updated = updated.replace(new RegExp(`\\[${shortcode}\\]`, 'gi'), replacement);

        } else if (shortcode === 'auditor_list') {
            const selected = Array.from(document.querySelectorAll('#auditorList option:checked'))
                .filter(opt => opt.value !== "")
                .map(opt => opt.dataset.name);

            const replacement = selected.length > 0 ? selected.join('<br>') : '[No Auditors Selected]';
            updated = updated.replace(new RegExp(`\\[${shortcode}\\]`, 'gi'), replacement);

        } else {
            remainingShortcodes.push(code);
        }
    });

    if (remainingShortcodes.length > 0) {
        fetch("<?= site_url('shortcode/resolve') ?>", {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: new URLSearchParams({
                shortcodes: JSON.stringify(remainingShortcodes)
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                let finalUpdate = updated;
                for (const shortcode in data.replacements) {
                    finalUpdate = finalUpdate.replace(
                        new RegExp(`\\[${shortcode}\\]`, 'gi'),
                        data.replacements[shortcode]
                    );
                }

                // Only update editor if content actually changed
                if (finalUpdate !== editorInstance.getData()) {
                    editorInstance.setData(finalUpdate);
                }
            }
        })
        .catch(err => console.error('Shortcode replacement failed:', err));
    } else {
        if (updated !== content) {
            editorInstance.setData(updated);
        }
    }
}


    function checkInputShortCodeOld(editorInstance) {
        const content = editorInstance.getData();
        const matches = content.match(/\[[^\]]+\]/g);
        if (!matches || matches.length === 0) return;

        const serialized = matches.sort().join(',');
        if (lastShortcodeData[editorInstance.id] === serialized) return;

        lastShortcodeData[editorInstance.id] = serialized;

        fetch("<?= site_url('shortcode/resolve') ?>", {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new URLSearchParams({
                    shortcodes: JSON.stringify(matches)
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    let updated = content;
                    for (const shortcode in data.replacements) {
                        updated = updated.replace(new RegExp(`\\[${shortcode}\\]`, 'g'), data.replacements[shortcode]);
                    }
                    editorInstance.setData(updated);
                }
            })
            .catch(err => console.error('Shortcode replacement failed:', err));
    }

    function setMeetingHeading(selectedValue) {
        const select = document.getElementById('meeting_heading');
        const text = select.options[select.selectedIndex].text;
        if (editor) {
            editor.setData(text);
            checkInputShortCode(editor);
        }
    }

    function saveMeetingHeading() {
        const formData = new FormData();
        formData.append("meeting_title", editor.getData());
        formData.append("meeting_heading", $('#meeting_heading').val());
        formData.append("cm_id", $('#clientNickOption').val());
        formData.append("meeting_id", $('#meeting_id').val());

        $.ajax({
            url: "<?= base_url('/saveMeetingHeading') ?>",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            dataType: "json",
            beforeSend: () => $('#tab1Error').addClass('d-none').html(""),
            success: handleResponse('#tab1Error', 'meeting_id')
        });
    }

    function saveMeetingPresense() {
        const formData = new FormData();
        formData.append("meeting_presense", presenseEditor.getData());
        formData.append("cm_id", $('#clientNickOption').val());
        formData.append("meeting_id", $('#meeting_id').val());
        formData.append("presense_template", $('#presense_template').val());

        $.ajax({
            url: "<?= base_url('/saveMeetingPresense') ?>",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            dataType: "json",
            beforeSend: () => $('#tab1Error').addClass('d-none').html(""),
            success: handleResponse('#tab1Error', 'meeting_id')
        });
    }

    function handleResponse(errorSelector, idField) {
        return function(response) {
            const $error = $(errorSelector);
            if (response.status === 'error') {
                $error.removeClass('d-none alert-success').addClass('alert-danger');
                const message = response.errors ? Object.values(response.errors)[0] : response.message;
                $error.html(message);
            } else if (response.status === 'success') {
                document.getElementById(idField).value = response.insert_id;
                $error.removeClass('d-none alert-danger').addClass('alert-success').html(response.message);
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: response.message,
                    confirmButtonText: 'OK'
                });
            }
        };
    }

    function openCreateMeetingModal(meetingId, heading_id, headingHtml) {
        document.getElementById("meeting_id").value = meetingId;
        $('#createMeetingModal').modal('show');

        const headingSelect = document.getElementById("meeting_heading");
        if (![...headingSelect.options].some(opt => opt.value == heading_id)) {
            headingSelect.appendChild(new Option(stripHtml(headingHtml), heading_id, true, true));
        } else {
            headingSelect.value = heading_id;
        }

        if (editor) editor.setData(headingHtml);

        document.getElementById("saveMeetingHeading").innerText =
            meetingId > 0 ? "Update Meeting Heading" : "Save Meeting Heading";

        if (meetingId > 0) setMeetingExistDetails(meetingId, 2);
        if (meetingId > 0) setMeetingExistPresense(meetingId, 3);
    }

    function stripHtml(html) {
        const temp = document.createElement("div");
        temp.innerHTML = html;
        return temp.textContent || temp.innerText || "";
    }

    function setMeetingExistDetails(meetingId, zoneId) {
    fetch(`/meetingsController/getMeetingZoneDetails/${meetingId}/${zoneId}`)
        .then(res => res.json())
        .then(result => {
            if (result.status === 'success') {
                result.data.forEach(item => {
                    const input = document.getElementById('input' + item.refference_id);
                    if (input) input.value = item.details;
                });
            }
        })
        .catch(err => console.error('Error fetching meeting details:', err));
}

function setMeetingExistPresense(meetingId, zoneId) {
    fetch(`/meetingsController/getMeetingZoneDetails/${meetingId}/${zoneId}`)
        .then(res => res.json())
        .then(result => {
            if (result.status === 'success') {
                result.data.forEach(item => {
                    presenseEditor.setData(item.details);
                });
            }
        })
        .catch(err => console.error('Error fetching meeting details:', err));
}


    function setupMeetingDetailsForm() {
        const saveBtn = document.getElementById('saveMeetingDetailsBtn');
        saveBtn.addEventListener('click', () => {
            const form = document.getElementById('meetingDetails');
            const formData = new FormData(form);
            formData.append('meeting_id', document.getElementById('meeting_id').value);

            // Clear previous validation states
            document.querySelectorAll('#meetingDetails .form-control').forEach(input => {
                input.classList.remove('is-invalid');
                const feedback = input.parentElement.querySelector('.invalid-feedback');
                if (feedback) feedback.remove();
            });

            fetch("<?= site_url('saveMeetingDetails') ?>", {
                    method: 'POST',
                    body: formData,
                })
                .then(res => res.json())
                .then(result => {
                    const alertBox = $('#tab2Error');
                    if (result.status === 'success') {
                        alertBox.removeClass('d-none alert-danger').addClass('alert-success').html("Meeting Heading Saved Successfully");
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: result.message ?? 'Meeting details saved successfully.'
                        });
                    } else if (result.status === 'error') {
                        alertBox.removeClass('d-none alert-success').addClass('alert-danger').html('Please correct the errors.');
                        for (const fieldId in result.errors) {
                            const input = document.getElementById(fieldId);
                            if (input) {
                                input.classList.add('is-invalid');
                                const feedback = document.createElement('div');
                                feedback.className = 'invalid-feedback';
                                feedback.innerText = result.errors[fieldId];
                                if (!input.nextElementSibling?.classList.contains('invalid-feedback')) {
                                    input.parentNode.appendChild(feedback);
                                }
                            }
                        }
                    }
                })
                .catch(err => {
                    console.error('Error saving meeting details:', err);
                    alert("An error occurred while saving.");
                });
        });
    }

    function setupDateAutoFill() {
        const dateField = [...document.querySelectorAll('#meetingDetails input')].find(input =>
            input.placeholder?.trim().toLowerCase() === 'date of meeting'
        );

        if (!dateField) return;

        dateField.addEventListener('change', () => {
            const selectedDate = new Date(dateField.value);
            if (isNaN(selectedDate)) return;

            const dayOfWeek = selectedDate.toLocaleDateString('en-US', {
                weekday: 'long'
            });
            const fyStartYear = selectedDate.getMonth() < 3 ? selectedDate.getFullYear() - 1 : selectedDate.getFullYear();
            const fy = `${fyStartYear}-${fyStartYear + 1}`;

            const dayField = [...document.querySelectorAll('#meetingDetails input')].find(input =>
                input.placeholder?.trim().toLowerCase() === 'day of meeting'
            );
            if (dayField) dayField.value = dayOfWeek;

            const fyField = [...document.querySelectorAll('#meetingDetails input')].find(input =>
                input.placeholder?.trim().toLowerCase() === 'financial year'
            );
            if (fyField) fyField.value = fy;
        });
    }

    function setupClientSelection() {
        const clientNickOption = document.getElementById('clientNickOption');
        const companyNameDisplay = document.getElementById('companyNameDisplay');

        if (!clientNickOption || !companyNameDisplay) return;

        clientNickOption.addEventListener('change', () => {
            const selectedOption = clientNickOption.options[clientNickOption.selectedIndex];
            const companyName = selectedOption.getAttribute('data-name') || 'Company Name Will Display Here';
            companyNameDisplay.textContent = companyName;

            $.ajax({
                url: "<?= base_url('/saveClientSelectionSession') ?>",
                type: "POST",
                data: {
                    clientId: clientNickOption.value,
                    companyName
                },
                dataType: "json",
                success: response => {
                    if (response.success && response.data && response.data.clientDetails) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Company selected',
                            text: 'Company selected. Loading associated meetings...',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });;
                    }
                }
            });
        });
    }




    function setMeetingPresense(templateId) {
    if (!templateId) return;

    const selected = document.querySelector(`#presense_template option[value="${templateId}"]`);
    if (!selected) return;

    let content = selected.dataset.content || '';

    // Replace [Director_List]
    const directorSelected = Array.from(document.querySelectorAll('#directorList option:checked'))
        .filter(opt => opt.value !== "")
        .map(opt => opt.dataset.name);

    if (content.includes('[Director_List]')) {
        const replacement = directorSelected.length > 0 ? directorSelected.join('<br>') : '[No Directors Selected]';
        content = content.replace(/\[Director_List\]/gi, replacement);
    }

    // Replace [Auditor_List]
    const auditorSelected = Array.from(document.querySelectorAll('#auditorList option:checked'))
        .filter(opt => opt.value !== "")
        .map(opt => opt.dataset.name);

    if (content.includes('[Auditor_List]')) {
        const replacement = auditorSelected.length > 0 ? auditorSelected.join('<br>') : '[No Auditors Selected]';
        content = content.replace(/\[Auditor_List\]/gi, replacement);
    }

    presenseEditor.setData(content);
}


</script>

<?= $this->endSection() ?>