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

                        <div class="row mb-3 pb-1">
                        </div>
                        
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title"><?= isset($directorData) ? 'Edit Director' : 'Add New Director' ?></h4>
                            </div>
                            <div class="card-body">
                                <form id="directorForm" method="post" enctype="multipart/form-data">
                                    <?= csrf_field() ?>
                                    
                                    <?php if (isset($directorData)): ?>
                                        <input type="hidden" name="directorId" value="<?= $directorData['dm_id'] ?>">
                                    <?php endif; ?>
                                    
                                    <div class="row">
                                        <!-- Personal Information -->
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="name" class="form-label">Name*</label>
                                                <input type="text" name="name" class="form-control input_color <?= session('errors.name') ? 'is-invalid' : '' ?>" 
                                                       placeholder="Enter Name" id="name" value="<?= old('name', $directorData['dm_name'] ?? '') ?>">
                                                <div class="invalid-feedback"><?= session('errors.name') ?></div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="nickName" class="form-label">Nick Name</label>
                                                <input type="text" name="nickName" class="form-control input_color <?= session('errors.nickName') ? 'is-invalid' : '' ?>" 
                                                       placeholder="Enter Nick Name" id="nickName" value="<?= old('nickName', $directorData['dm_nick_name'] ?? '') ?>">
                                                <div class="invalid-feedback"><?= session('errors.nickName') ?></div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="din" class="form-label">DIN</label>
                                                <input type="text" name="din" class="form-control input_color <?= session('errors.din') ? 'is-invalid' : '' ?>" 
                                                       placeholder="Enter DIN" id="din" value="<?= old('din', $directorData['dm_din'] ?? '') ?>">
                                                <div class="invalid-feedback"><?= session('errors.din') ?></div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="dob" class="form-label">Date of Birth</label>
                                                <input type="date" name="dob" class="form-control input_color <?= session('errors.dob') ? 'is-invalid' : '' ?>" 
                                                       id="dob" value="<?= old('dob', $directorData['dm_dob'] ?? '') ?>">
                                                <div class="invalid-feedback"><?= session('errors.dob') ?></div>
                                            </div>
                                        </div>
                                        
                                        <!-- Continue with all other fields following the same pattern -->
                                        
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="pan" class="form-label">PAN</label>
                                                <input type="text" name="pan" class="form-control input_color <?= session('errors.pan') ? 'is-invalid' : '' ?>" 
                                                       placeholder="Enter PAN" id="pan" value="<?= old('pan', $directorData['dm_pan'] ?? '') ?>">
                                                <div class="invalid-feedback"><?= session('errors.pan') ?></div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="mobile" class="form-label">Mobile</label>
                                                <input type="text" name="mobile" class="form-control input_color <?= session('errors.mobile') ? 'is-invalid' : '' ?>" 
                                                       placeholder="Enter Mobile" id="mobile" value="<?= old('mobile', $directorData['dm_contact_no'] ?? '') ?>">
                                                <div class="invalid-feedback"><?= session('errors.mobile') ?></div>
                                            </div>
                                        </div>
                                        
                                        <!-- Photo Upload -->
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="photo" class="form-label">Photo</label>
                                                <input type="file" name="photo" class="form-control input_color <?= session('errors.photo') ? 'is-invalid' : '' ?>" 
                                                       id="photo">
                                                <div class="invalid-feedback"><?= session('errors.photo') ?></div>
                                                <?php if (isset($directorData) && $directorData['dm_photo_path']): ?>
                                                    <div class="mt-2">
                                                        <img src="<?= base_url($directorData['dm_photo_path']) ?>" alt="Director Photo" style="max-width: 100px;">
                                                        <input type="hidden" name="existing_photo" value="<?= $directorData['dm_photo_path'] ?>">
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        
                                        <!-- Submit Buttons -->
                                        <div class="col-lg-12">
                                            <div class="text-end">
                                                <button type="submit" class="btn btn-primary">Submit</button>
                                                <button type="button" class="btn btn-danger" onclick="window.location.href='<?= base_url('/directorList') ?>'">Cancel</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('directorForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Show loading state
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...';
    
    const formData = new FormData(this);
    
    fetch('<?= isset($directorData) ? base_url('/updateDirector') : base_url('/directorSave') ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.status === 'success') {
            // Show success message
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: data.message || 'Operation completed successfully',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = '<?= base_url('/directorList') ?>';
            });
        } else if (data.status === 'error') {
            // Clear previous errors
            document.querySelectorAll('.is-invalid').forEach(el => {
                el.classList.remove('is-invalid');
            });
            document.querySelectorAll('.invalid-feedback').forEach(el => {
                el.textContent = '';
            });
            
            // Display new errors
            if (data.errors) {
                for (const [field, message] of Object.entries(data.errors)) {
                    const input = document.querySelector(`[name="${field}"]`);
                    const errorDiv = document.querySelector(`#${field}-error`) || 
                                    input.nextElementSibling;
                    
                    if (input) {
                        input.classList.add('is-invalid');
                        if (errorDiv) errorDiv.textContent = message;
                    }
                }
            }
            
            // Show error message
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message || 'Please correct the errors in the form',
                confirmButtonText: 'OK'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'An unexpected error occurred. Please try again.',
            confirmButtonText: 'OK'
        });
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = 'Submit';
    });
});
</script>

<?= $this->endSection() ?>