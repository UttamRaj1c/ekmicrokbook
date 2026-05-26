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
	</div>
</div>






<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-body">


				<div class="row">
					<div class="col-md-6">
						<label for="">Nick Name</label>
						<select class="extra_class_2" data-choices name="choices-single-default" id="clientNickOption">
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




				<div class="col-md-6">
					<label for="">Company Name</label>
					<div style="padding-top: 10px; font-weight: 600;">
						<?php if(session()->has('selected_company_name')): ?>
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


















<div class="row mb-3 pb-1">
	<div class="col-12">

		<div class=" align-items-lg-center flex-lg-row flex-column">
			<div class="flex-grow-1">
<!-- <h4 class="fs-16 mb-1">Good Morning, Anna!</h4> -->
<!-- <p class="text-muted mb-0">Here's what's happening with your store today.</p> -->
</div>
<div class="mt-lg-0">
	<form action="javascript:void(0);">
		<div class="row g-3 mb-0 ">
			
		<div class="col-auto ">
			<?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
			<button type="button" class="btn btn-soft-success Add-Client-backgroundcolor" 
			<?php if ($currentUrl === 'directorTransactions' || $currentUrl === 'directorTransactions') echo 'style="background-color: orange;"'; ?>>
			<i class="ri-add-circle-line align-middle me-1"></i> 
			<a href="<?= base_url('/directorTransactions'); ?>" style="text-decoration: none; color: inherit;"> Directors</a>
		</button>
	</div>


	<div class="col-auto ">
			<?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
			<button type="button" class="btn btn-soft-success Add-Client-backgroundcolor" 
			<?php if ($currentUrl === 'committeeTransactions' || $currentUrl === 'committeeTransactions') echo 'style="background-color: orange;"'; ?>>
			<i class="ri-add-circle-line align-middle me-1"></i> 
			<a href="<?= base_url('/committeeTransactions'); ?>" style="text-decoration: none; color: inherit;"> Committee</a>
		</button>
	</div>


	<div class="col-auto ">
		<?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
		<button type="button" class="btn btn-soft-success Add-Client-backgroundcolor" 
		<?php if ($currentUrl === 'shareholderTransactions' || $currentUrl === 'shareholderAdd') echo 'style="background-color: orange;"'; ?>>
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
	<?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
	<button type="button" class="btn btn-soft-success Add-Client-backgroundcolor" 
	<?php if ($currentUrl === 'clientCharges' || $currentUrl === 'clientCharges') echo 'style="background-color: orange;"'; ?>>
	<i class="ri-add-circle-line align-middle me-1"></i> 
	<a href="<?= base_url('/clientCharges'); ?>" style="text-decoration: none; color: inherit;"> Charges</a>
</button>
</div>


<div class="col-auto ">
	<?php $currentUrl = basename($_SERVER['REQUEST_URI']); ?>
	<button type="button" class="btn btn-soft-success Add-Client-backgroundcolor" 
	<?php if ($currentUrl === 'clientDocuments' || $currentUrl === 'clientDocuments') echo 'style="background-color: orange;"'; ?>>
	<i class="ri-add-circle-line align-middle me-1"></i> 
	<a href="<?= base_url('/clientDocuments'); ?>" style="text-decoration: none; color: inherit;"> Documents</a>
</button>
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



<script>
	document.getElementById('clientNickOption').addEventListener('change', function () {
		const selectedOption = this.options[this.selectedIndex];
		const clientId = this.value;
		const companyName = selectedOption.getAttribute('data-name') || 'Company Name Will Display Here';

// Update the company name display
		document.getElementById('companyNameDisplay').textContent = companyName;

// Create the form data object - fixed the syntax error in the object creation
		let formData = {
			clientId: clientId,
			companyName: companyName
		};

// Send the AJAX request
		$.ajax({
    url: "<?= base_url('/saveClientSelectionSession') ?>",
    type: "POST",
    data: formData,
    dataType: "json",
    success: function (response) {
        location.reload();
    },
    error: function (xhr) {
        let message = 'An unexpected error occurred.';

        if (xhr.responseJSON && xhr.responseJSON.message) {
            message = xhr.responseJSON.message;
        } else if (xhr.responseText) {
            message = xhr.responseText;
        }

        console.log(message);

        Swal.fire({
            icon: 'error',
            title: 'Error!',
            html: message, // use html to render JSON or text properly
            confirmButtonText: 'OK'
        });
    }
});

	});
</script>
