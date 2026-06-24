<section class="breadcrumb_area blog_banner_two">
	<div class="overlay bg-parallax" data-stellar-ratio="0.8" data-stellar-vertical-offset="0" data-background=""></div>
	<div class="container">
		<div class="page-cover text-center">
			<h2 class="page-cover-tittle f_48">Cancellation Master Report</h2>
			<ol class="breadcrumb">
				<li><a href="<?php echo base_url(); ?>">Home</a></li>
				<?php if ($this->session->userdata('role') == 'admin'): ?>
					<li>
						<a href="<?php echo base_url('Reservation/admin_dashboard'); ?>">
							<i class="fa fa-dashboard"></i> Admin Dashboard
						</a>
					</li>
				<?php elseif ($this->session->userdata('role') == 'manager'): ?>
					<li>
						<a href="<?php echo base_url('Reservation/manager_dashboard'); ?>">
							<i class="fa fa-tasks"></i> Manager Dashboard
						</a>
					</li>
				<?php endif; ?>
				<li class="active">Cancelled List</li>
			</ol>
		</div>
	</div>
</section>

<div class="container-fluid mt-4 mb-5">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <h5 class="m-0 font-weight-bold text-dark">Cancellation History</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="plainTable" width="100%">
                    <thead>
                        <tr>
                            <th>Ref No.</th>
                            <th>Guest</th>
                            <th>Cancel Date</th>
                            <th>Check-In</th>
                            <th>Check-Out</th>
                            <th class="text-right">Amount</th>
                            <th class="text-right">Refunded</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($refunds as $row): ?>
                            <tr>
                                <td class="font-weight-bold text-primary"><?php echo $row['booking_ref']; ?></td>
                                <td><?php echo $row['full_name']; ?></td>
                                <td><?php echo date('d-m-Y', strtotime($row['cancelled_at'])); ?></td>
                                <td><?php echo date('d-m-Y', strtotime($row['arrival'])); ?></td>
                                <td><?php echo date('d-m-Y', strtotime($row['departure'])); ?></td>
                                <td class="text-right">₹<?php echo number_format($row['original_amount'], 2); ?></td>
                                <td class="text-right font-weight-bold text-success">₹<?php echo number_format($row['refund_amount'], 2); ?></td>
                                <td class="text-center"><span class="badge-refunded">REFUNDED</span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    /* Prevent custom CSS from breaking the DataTables grid */
    .dataTables_wrapper {
        padding: 20px 0;
    }

    /* Professional Header: Colors only, no layout changes */
    #plainTable thead th {
        background-color: #f8f9fc !important;
        color: #4e73df !important;
        text-transform: uppercase !important;
        font-size: 11px !important;
        letter-spacing: 0.5px !important;
        border-bottom: 2px solid #e3e6f0 !important;
        padding: 12px !important;
    }

    /* Row Hover & Text */
    #plainTable tbody td {
        font-size: 13px !important;
        color: #5a5c69 !important;
        vertical-align: middle !important;
    }

    #plainTable tbody tr:hover {
        background-color: #f1f4f9 !important;
    }

    /* Soft Badge - doesn't affect layout */
    .badge-refunded {
        background-color: #d1f2e1 !important;
        color: #1c7430 !important;
        padding: 4px 8px !important;
        border-radius: 4px !important;
        font-weight: 700 !important;
        font-size: 10px !important;
    }

    /* Fix Button & Search alignment */
    .dt-buttons { margin-bottom: 15px !important; }
    .dataTables_filter { text-align: right !important; }
    .dataTables_filter input { border: 1px solid #d1d3e2 !important; border-radius: 4px !important; }
</style>

<script>
$(document).ready(function() {
    if ($.fn.DataTable.isDataTable('#plainTable')) {
        $('#plainTable').DataTable().destroy();
    }

    $('#plainTable').DataTable({
        "dom": "<'row'<'col-sm-12 col-md-6'B><'col-sm-12 col-md-6'f>>" +
               "<'row'<'col-sm-12'tr>>" +
               "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
        "buttons": [
            { extend: 'excelHtml5', className: 'btn btn-sm btn-success', text: '<i class="fas fa-file-excel"></i> Excel' },
            { extend: 'pdfHtml5', className: 'btn btn-sm btn-danger', text: '<i class="fas fa-file-pdf"></i> PDF' }
        ],
        "responsive": true,
        "pageLength": 10,
        "language": {
            "search": "_INPUT_",
            "searchPlaceholder": "Search report..."
        }
    });
});
</script>
