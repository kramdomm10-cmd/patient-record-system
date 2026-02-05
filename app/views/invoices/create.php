<?php require APPROOT . '/views/inc/header.php'; ?>

<a href="<?php echo URLROOT; ?>/h_882/dashboard/<?php echo $data['patient']->public_id; ?>" class="btn btn-light mb-3">
    <i class="fa fa-arrow-left"></i> Back to Dashboard
</a>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h2><i class="fa fa-file-invoice-dollar"></i> Generate Bill</h2>
            </div>
            <div class="card-body">
                <p class="text-muted">Billing for: <strong><?php echo $data['patient']->first_name . ' ' . $data['patient']->last_name; ?></strong></p>
                
                <form action="<?php echo URLROOT; ?>/fin_bill/create/<?php echo $data['patient']->id; ?>" method="post">
                    
                    <div class="form-group">
                        <label>Amount (PHP)</label>
                        <div class="input-with-icon">
                            <i class="fa fa-peso-sign"></i> <input type="number" name="amount" class="form-control" placeholder="0.00" step="0.01" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Description / Service</label>
                        <div class="input-with-icon">
                            <i class="fa fa-notes-medical"></i>
                            <input type="text" name="description" class="form-control" placeholder="e.g. Consultation Fee, Lab Tests" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fa fa-paper-plane"></i> Create Invoice
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>