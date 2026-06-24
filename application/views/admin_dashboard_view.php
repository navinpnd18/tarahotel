<!--================Breadcrumb Area =================-->
<section class="breadcrumb_area blog_banner_two">
	<div class="overlay bg-parallax" data-stellar-ratio="0.8" data-stellar-vertical-offset="0" data-background=""></div>
	<div class="container">
		<div class="page-cover text-center">
			<h2 class="page-cover-tittle f_48">Admin Dashboard</h2>
			<ol class="breadcrumb">
				<li><a href="<?php echo base_url(); ?>">Home</a></li>
				<li class="active">Dashboard</li>
			</ol>
		</div>
	</div>
</section>
<!--================Breadcrumb Area =================-->

<style>
	.admin-card {
		border: none;
		border-radius: 12px;
		box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
		transition: 0.3s;
	}

	.admin-card:hover {
		transform: translateY(-3px);
		box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
	}

	.stat-icon {
		width: 45px;
		height: 45px;
		border-radius: 10px;
		display: flex;
		align-items: center;
		justify-content: center;
		font-size: 20px;
	}

	.bg-soft-primary {
		background: #eef2ff;
		color: #4e73df;
	}

	.bg-soft-success {
		background: #e8faf0;
		color: #1cc88a;
	}

	.bg-soft-info {
		background: #e6f7fa;
		color: #36b9cc;
	}

	.bg-soft-warning {
		background: #fff9e6;
		color: #f6c23e;
	}

	.table thead th {
		background-color: #f8f9fc;
		text-transform: uppercase;
		font-size: 11px;
		letter-spacing: 1px;
		border: none;
	}
</style>

<div class="container-fluid py-4">
	<div class="mb-4">
		<h4 class="font-weight-bold text-dark mb-1">Administrator Dashboard</h4>
		<p class="text-muted small">Overview of your hotel's performance for today, this week, and this month.</p>
	</div>

	<div class="row mb-5">
		<div class="col-md-3">
			<div class="card admin-card p-3">
				<div class="d-flex align-items-center">
					<div class="stat-icon bg-soft-primary mr-3"><i class="fa fa-calendar-day"></i></div>
					<div>
						<small class="text-muted font-weight-bold d-block">TODAY</small>
						<span class="h4 font-weight-bold mb-0"><?php echo $stats['today']; ?></span>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-3">
			<div class="card admin-card p-3">
				<div class="d-flex align-items-center">
					<div class="stat-icon bg-soft-success mr-3"><i class="fa fa-chart-line"></i></div>
					<div>
						<small class="text-muted font-weight-bold d-block">THIS WEEK</small>
						<span class="h4 font-weight-bold mb-0"><?php echo $stats['week']; ?></span>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-3">
			<div class="card admin-card p-3">
				<div class="d-flex align-items-center">
					<div class="stat-icon bg-soft-info mr-3"><i class="fa fa-calendar-alt"></i></div>
					<div>
						<small class="text-muted font-weight-bold d-block">THIS MONTH</small>
						<span class="h4 font-weight-bold mb-0"><?php echo $stats['month']; ?></span>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-3">
			<div class="card admin-card p-3">
				<div class="d-flex align-items-center">
					<div class="stat-icon bg-soft-warning mr-3"><i class="fa fa-wallet"></i></div>
					<div>
						<small class="text-muted font-weight-bold d-block">REVENUE</small>
						<span class="h4 font-weight-bold mb-0">₹
							<?php echo number_format($stats['revenue'], 2); ?></span>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="row mb-5">
		<div class="col-md-3">
			<a href="<?php echo base_url('Reservation/export_today_users'); ?>" class="text-decoration-none">
				<div class="card admin-card p-3 shadow-sm border-0" style="transition: 0.3s; cursor: pointer;">
					<div class="d-flex align-items-center">
						<div class="stat-icon bg-soft-success mr-3 text-success">
							<i class="fa fa-file-download"></i>
						</div>
						<div>
							<small class="text-muted font-weight-bold d-block">TODAY'S REGISTERED</small>
							<span class="text-primary font-weight-bold" style="font-size: 13px;">
								Download CSV <i class="fa fa-arrow-right ml-1" style="font-size: 10px;"></i>
							</span>
						</div>
					</div>
				</div>
			</a>
		</div>

		<style>
			.admin-card:hover {
				transform: translateY(-3px);
				box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1) !important;
			}

			.bg-soft-success {
				background-color: rgba(40, 167, 69, 0.1);
				padding: 12px;
				border-radius: 10px;
			}
		</style>

		<div class="col-md-3">
			<a href="<?php echo base_url('Reservation/export_today_checkins'); ?>" class="text-decoration-none">
				<div class="card admin-card p-3 shadow-sm border-0 action-card">
					<div class="d-flex align-items-center">
						<div class="stat-icon bg-soft-success mr-3 text-success">
							<i class="fa fa-file-invoice"></i>
						</div>
						<div>
							<small class="text-muted font-weight-bold d-block">TODAY'S CHECK-INS</small>
							<span class="text-success font-weight-bold" style="font-size: 13px;">
								<i class="fa fa-download mr-1"></i> Get Report
							</span>
						</div>
					</div>
				</div>
			</a>
		</div>
		<div class="col-md-3">
			<a href="<?php echo base_url('Contact/user_messages'); ?>" class="text-decoration-none">
				<div class="card admin-card p-3 shadow-sm hover-card">
					<div class="d-flex align-items-center">
						<div class="stat-icon bg-soft-info mr-3">
							<i class="fa fa-envelope-open-text"></i>
						</div>
						<div>
							<small class="text-muted font-weight-bold d-block">Guest Complaints</small>
							<span></span></span>
						</div>
						<div class="ml-auto">
							<i class="fa fa-chevron-right text-light small"></i>
						</div>
					</div>
				</div>
			</a>
		</div>
		<div class="col-md-3">
			<a href="<?php echo base_url('Reservation/cancellation_history'); ?>" class="text-decoration-none">
				<div class="card admin-card p-3 shadow-sm hover-shadow transition-all">
					<div class="d-flex align-items-center">
						<div class="stat-icon bg-soft-danger mr-3">
							<i class="fa fa-backspace text-danger"></i>
						</div>
						<div>
							<small class="text-muted font-weight-bold d-block">Refunds Issued</small>
							<span class="h4 font-weight-bold mb-0">₹
								<?php echo number_format($stats['total_refunds'], 2); ?>
							</span>
							<small class="d-block text-danger mt-1" style="font-size: 11px;">
								<i class="fa fa-info-circle"></i> Click to view details
							</small>
						</div>
					</div>
				</div>
			</a>
		</div>
	</div>

	<div class="container-fluid mt-4 mb-5">
    	<div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-header bg-white py-3 border-bottom-0">
            <h5 class="m-0 font-weight-bold text-dark" style="letter-spacing: -0.5px;">Recent Bookings Master List</h5>
        </div>
        <div class="card-body pt-0">
            <div class="table-responsive">
                <table class="table" id="plainTable" width="100%">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Guest Details</th>
                            <th>Rooms</th>
                            <th>Stay Period</th>
                            <th>Total Amount</th>
                            <th>Source</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_data as $row): ?>
                            <tr>
                                <td class="font-weight-bold text-primary"><?php echo $row['booking_ref']; ?></td>
                                <td>
                                    <span class="d-block font-weight-bold"><?php echo $row['guest_name']; ?></span>
                                    <small class="text-muted"><i class="fa fa-phone"></i> <?php echo $row['guest_phone']; ?></small>
                                </td>
                                <td><span class="badge badge-light border"><?php echo $row['total_rooms']; ?> Room(s)</span></td>
                                <td>
                                    <div class="small font-weight-bold"><?php echo date('d M Y', strtotime($row['arrival'])); ?></div>
                                    <div class="small text-muted">to <?php echo date('d M Y', strtotime($row['departure'])); ?></div>
                                </td>
                                <td class="font-weight-bold">₹<?php echo number_format($row['total_amount'], 2); ?></td>
                                <td>
                                    <span class="text-uppercase small font-weight-bold text-muted">
                                        <?php echo $row['user_role']; ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?php 
                                        $status = strtolower($row['status']);
                                        $status_class = ($status == 'confirmed') ? 'status-confirmed' : 'status-pending';
                                    ?>
                                    <span class="status-badge <?php echo $status_class; ?>">
                                        <?php echo strtoupper($status); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<style>
    /* Table General Polish */
    #plainTable {
        border-collapse: separate !important;
        border-spacing: 0 8px !important; /* Adds subtle spacing between rows */
        margin-top: 15px !important;
    }

    #plainTable thead th {
        background-color: #f8f9fa;
        color: #8392ab;
        font-size: 0.75rem;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.05rem;
        border: none;
        padding: 12px 15px;
    }

    #plainTable tbody td {
        background-color: #ffffff;
        border-top: 1px solid #f0f2f5 !important;
        border-bottom: 1px solid #f0f2f5 !important;
        padding: 15px !important;
        vertical-align: middle;
        font-size: 0.85rem;
        color: #67748e;
    }

    /* Row Hover Effect */
    #plainTable tbody tr:hover td {
        background-color: #f8f9fc !important;
        color: #344767 !important;
    }

    /* Status Badges */
    .status-badge {
        padding: 5px 12px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        display: inline-block;
    }
    .status-confirmed {
        background-color: #cdf59b;
        color: #3a5511;
    }
    .status-pending {
        background-color: #ffeb3b4a;
        color: #856404;
    }

    /* DataTables Controls Styling */
    .dataTables_wrapper .dt-buttons .btn {
        border-radius: 8px !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        padding: 6px 16px !important;
        margin-right: 8px !important;
        border: none !important;
        box-shadow: 0 4px 6px rgba(50, 50, 93, .11), 0 1px 3px rgba(0, 0, 0, .08) !important;
    }

    .dataTables_filter input {
        border: 1px solid #d2d6da !important;
        border-radius: 8px !important;
        padding: 6px 12px !important;
        outline: none !important;
    }
</style>
