<!--================Breadcrumb Area =================-->
<section class="breadcrumb_area blog_banner_two">
	<div class="overlay bg-parallax" data-stellar-ratio="0.8" data-stellar-vertical-offset="0" data-background=""></div>
	<div class="container">
		<div class="page-cover text-center">
			<h2 class="page-cover-tittle f_48">Complaints</h2>
			<ol class="breadcrumb">
				<li><a href="<?php echo base_url(); ?>">Home</a></li>
				<li><a href="<?php echo base_url('Reservation/admin_dashboard'); ?>">Dashboard</a></li>
				<li class="active">Complaint & message List</li>
			</ol>
		</div>
	</div>
</section>
<!--================Breadcrumb Area =================-->
<div class="main-content-container container-fluid px-4 mt-4">
	<div class="page-header row no-gutters py-4">
		<div class="col-12 col-sm-4 text-center text-sm-left mb-0">
			<span class="text-uppercase page-subtitle">Overview</span>
			<h3 class="page-title">Guest Messages & Complaints</h3>
		</div>
	</div>

	<div class="row">
		<div class="col">
			<div class="card shadow-sm border-0">
				<div class="card-header border-bottom bg-white">
					<h6 class="m-0 font-weight-bold">Inbox</h6>
				</div>
				<div class="card-body p-0">
					<div class="table-responsive">
						<table class="table table-hover mb-0">
							<thead class="bg-light">
								<tr>
									<th class="border-0">Date</th>
									<th class="border-0">Guest</th>
									<th class="border-0">Subject</th>
									<th class="border-0">Message</th>
									<th class="border-0 text-right">Actions</th>
								</tr>
							</thead>
							<tbody>
								<?php if (!empty($messages)): foreach ($messages as $msg): ?>
										<tr>
											<td><?php echo date('d M, Y', strtotime($msg->created_at)); ?></td>
											<td>
												<div class="text-dark font-weight-bold"><?php echo $msg->name; ?></div>
												<small class="text-muted"><?php echo $msg->email; ?></small>
											</td>
											<td><span
													class="badge badge-pill badge-outline-secondary"><?php echo $msg->subject; ?></span>
											</td>
											<td>
												<p class="mb-0 text-muted small"
													style="max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
													<?php echo $msg->message; ?>
												</p>
											</td>
											<td class="text-right">
												<button class="btn btn-sm btn-white text-info shadow-sm"
													onclick="showFullMessage('<?php echo addslashes($msg->message); ?>')">
													<i class="fa fa-eye"></i> View
												</button>
												<a href="mailto:<?php echo $msg->email; ?>"
													class="btn btn-sm btn-white text-success shadow-sm">
													<i class="fa fa-reply"></i> Reply
												</a>
											</td>
										</tr>
									<?php endforeach;
								else: ?>
									<tr>
										<td colspan="5" class="text-center py-5 text-muted">No messages found in the
											database.</td>
									</tr>
								<?php endif; ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
	function showFullMessage(text) {
		Swal.fire({
			title: 'Message Content',
			text: text,
			confirmButtonColor: '#333'
		});
	}
</script>