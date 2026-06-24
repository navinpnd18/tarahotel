<section class="breadcrumb_area blog_banner_two no-print">
	<div class="overlay bg-parallax" data-stellar-ratio="0.8" data-stellar-vertical-offset="0" data-background=""></div>
	<div class="container">
		<div class="page-cover text-center">
			<h2 class="page-cover-tittle f_48">Cancellation Slip</h2>
			<ol class="breadcrumb">
				<li><a href="<?php echo base_url(); ?>">Home</a></li>
				<li><a href="<?php echo base_url('Reservation/dashboard'); ?>">Dashboard</a></li>
				<li class="active">Cancellation Receipt</li>
			</ol>
		</div>
	</div>
</section>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');

    /* BASE STYLING */
    body {
        background-color: #f3f4f6;
        font-family: 'Inter', -apple-system, sans-serif;
        margin: 0;
        padding: 0;
    }

    .slip-box {
        max-width: 700px; /* Slightly narrower for better A4 fit */
        margin: 20px auto;
        background: #fff;
        padding: 35px; /* Reduced padding to save vertical space */
        border-radius: 8px;
        position: relative;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }

    .header-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 2px solid #f3f4f6;
        padding-bottom: 15px;
        margin-bottom: 20px;
    }

    .brand h2 { color: #111827; margin: 0; font-size: 20px; text-transform: uppercase; }
    .brand p { color: #6b7280; margin: 2px 0 0; font-size: 12px; }
    
    .status-badge {
        border: 1px solid #dc2626; color: #dc2626;
        padding: 4px 10px; border-radius: 4px;
        font-size: 10px; font-weight: 700; text-transform: uppercase;
    }

    /* COMPACT INFO GRID */
    .info-grid {
        display: grid; grid-template-columns: 1fr 1fr;
        gap: 15px; margin-bottom: 25px;
        background: #f9fafb; padding: 15px; border-radius: 6px;
    }

    .info-label {
        color: #9ca3af; text-transform: uppercase;
        font-size: 9px; font-weight: 700; display: block;
    }

    .info-value { font-size: 13px; color: #111827; font-weight: 600; }

    /* TABLE */
    .statement-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
    .statement-table th {
        text-align: left; border-bottom: 1px solid #111827;
        padding: 8px 10px; font-size: 11px; color: #111827; text-transform: uppercase;
    }
    .statement-table td { padding: 12px 10px; border-bottom: 1px solid #f3f4f6; font-size: 13px; }
    
    /* TOTAL SECTION */
    .total-section {
        background: #111827; color: #fff;
        padding: 15px 20px; border-radius: 6px;
        display: flex; justify-content: space-between; align-items: center;
    }

    .total-amount { font-size: 22px; font-weight: 700; }

    .footer-note {
        margin-top: 20px; padding-top: 15px;
        border-top: 1px dashed #e5e7eb;
        font-size: 11px; color: #6b7280; text-align: center;
    }

    .no-print { margin-top: 20px; display: flex; justify-content: center; gap: 10px; }
    .btn {
        padding: 8px 18px; border-radius: 4px; font-weight: 600; font-size: 13px;
        text-decoration: none; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;
    }
    .btn-dark { background: #111827; color: #fff; }
    .btn-light { background: #fff; color: #374151; border: 1px solid #d1d5db; }

    /* =========================================
       SINGLE PAGE PRINT LOGIC
       ========================================= */
    @media print {
        @page { size: auto; margin: 0; } /* Removes browser headers/footers */
        
        html, body { height: 100%; margin: 0 !important; padding: 0 !important; overflow: hidden; }

        header, footer, nav, .main-footer, .navbar, .sidebar, .no-print {
            display: none !important;
        }

        .slip-box {
            position: absolute;
            left: 0; top: 0;
            width: 100% !important;
            margin: 0 !important;
            padding: 40px !important;
            box-shadow: none !important;
            border: none !important;
        }

        .total-section { 
            background: #111827 !important; 
            color: #fff !important; 
            -webkit-print-color-adjust: exact; 
        }
    }
</style>

<div class="slip-box">
    <div class="header-top">
        <div class="brand">
            <h2>Hotel Tara</h2>
            <p>Itkhori, Chatra, Jharkhand</p>
        </div>
        <div class="status-badge">Booking Cancelled</div>
    </div>

    <div class="info-grid">
        <div>
            <span class="info-label">Guest Name</span>
            <span class="info-value"><?php echo $row['full_name'] ?? 'Guest'; ?></span>
        </div>
        <div style="text-align: right;">
            <span class="info-label">Booking Reference</span>
            <span class="info-value">#<?php echo $row['booking_ref']; ?></span>
        </div>
        <div>
            <span class="info-label">Cancellation Date</span>
            <span class="info-value"><?php echo date('d M Y', strtotime($cancelled_at)); ?></span>
        </div>
        <div style="text-align: right;">
            <span class="info-label">Original Payment</span>
            <span class="info-value">Razorpay Online</span>
        </div>
    </div>

    <table class="statement-table">
        <thead>
            <tr>
                <th>Description</th>
                <th style="text-align: right;">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Original Transaction</strong><br><small style="color:#9ca3af">Total booking amount paid</small></td>
                <td style="text-align: right;">₹ <?php echo number_format($row['total_amount'], 2); ?></td>
            </tr>
            <tr>
                <td><strong>Cancellation Fee</strong> (<?php echo $deduction_percent; ?>%)<br><small style="color:#9ca3af">Policy-based deduction</small></td>
                <td style="text-align: right; color: #dc2626;">- ₹ <?php echo number_format($deduction_amount, 2); ?></td>
            </tr>
        </tbody>
    </table>

    <div class="total-section">
        <span style="font-size: 13px; font-weight: 600; text-transform: uppercase;">Total Refund Amount</span>
        <span class="total-amount">₹ <?php echo number_format($refund_amount, 2); ?></span>
    </div>

    <div class="footer-note">
        <p>Refunds are usually processed within 5-7 business days to the original payment method.<br>
        <strong>Note:</strong> This is a digital receipt. No signature is required.</p>
    </div>

    <div class="no-print">
        <a href="<?php echo base_url('Reservation/dashboard'); ?>" class="btn btn-light">Dashboard</a>
        <button onclick="window.print()" class="btn btn-dark">Print Receipt</button>
    </div>
</div>
