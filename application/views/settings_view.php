<!--================Breadcrumb Area =================-->
<section class="breadcrumb_area blog_banner_two">
    <div class="overlay bg-parallax" data-stellar-ratio="0.8" data-stellar-vertical-offset="0" data-background=""></div>
    <div class="container">
        <div class="page-cover text-center">
            <h2 class="page-cover-tittle f_48">Settings</h2>
            <ol class="breadcrumb">
                <li><a href="<?php echo base_url(); ?>">Home</a></li>
                <li class="active">Settings</li>
            </ol>
        </div>
    </div>
</section>
<!--================Breadcrumb Area =================-->
<style>
.recovery-card {
    max-width: 400px;
    margin: auto;
    border: none;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
}

.form-control-sm-custom {
    border: 1px solid #e3e6f0;
    border-radius: 8px;
    padding: 10px 12px;
    font-size: 13px;
    transition: 0.3s;
}

.form-control-sm-custom:focus {
    border-color: #ffc107;
    box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.15);
}

.input-group-text {
    background: transparent;
    border: 1px solid #e3e6f0;
    border-right: none;
    color: #d1d3e2;
    border-radius: 8px 0 0 8px;
}

.form-control-sm-custom.is-invalid {
    border-color: #e74a3b;
}

.btn-reset {
    background: #ffc107;
    border: none;
    border-radius: 8px;
    padding: 10px;
    font-size: 14px;
    letter-spacing: 0.5px;
    transition: 0.3s;
}

.btn-reset:hover {
    background: #e5ac00;
    transform: translateY(-1px);
}
</style>

<div class="card recovery-card p-4">
    <div class="text-center mb-4">
        <h5 class="font-weight-bold text-dark mb-1">Reset Access</h5>
        <p class="text-muted small">Enter details to update password</p>
    </div>
    <?php if($this->session->flashdata('success')): ?>
    <div class="alert alert-success border-0 shadow-sm" style="font-size: 13px;">
        <strong>Success!</strong> <?php echo $this->session->flashdata('success'); ?>
    </div>
    <?php endif; ?>

    <?php if($this->session->flashdata('error')): ?>
    <div class="alert alert-danger border-0 shadow-sm" style="font-size: 13px;">
        <strong>Error:</strong> <?php echo $this->session->flashdata('error'); ?>
    </div>
    <?php endif; ?>
    <form action="<?= base_url('Settings/recover_password') ?>" method="POST">
        <div class="mb-3">
            <label class="small font-weight-bold text-muted mb-1 ml-1">Email Address</label>
            <div class="input-group input-group-sm">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fa fa-envelope" style="font-size: 12px;"></i></span>
                </div>
                <input type="email" name="email"
                    class="form-control form-control-sm-custom <?= form_error('email') ? 'is-invalid' : '' ?>"
                    value="<?= set_value('email') ?>" placeholder="your@email.com" style="border-radius: 0 8px 8px 0;">
            </div>
            <?= form_error('email', '<div class="text-danger mt-1" style="font-size: 11px;">', '</div>'); ?>
        </div>

        <div class="mb-4">
            <label class="small font-weight-bold text-muted mb-1 ml-1">New Password</label>
            <div class="input-group input-group-sm">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fa fa-lock" style="font-size: 12px;"></i></span>
                </div>
                <input type="password" name="new_password"
                    class="form-control form-control-sm-custom <?= form_error('new_password') ? 'is-invalid' : '' ?>"
                    placeholder="••••••" style="border-radius: 0 8px 8px 0;">
            </div>
            <?= form_error('new_password', '<div class="text-danger mt-1" style="font-size: 11px;">', '</div>'); ?>
        </div>

        <button type="submit" class="btn btn-warning btn-block btn-reset text-white font-weight-bold shadow-sm">
            Update Password
        </button>
    </form>
</div>
