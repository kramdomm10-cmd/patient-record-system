<?php require APPROOT . '/views/inc/header.php'; ?>

<a href="<?php echo URLROOT; ?>/h_882/dashboard/<?php echo $data['patient']->public_id; ?>" class="btn btn-light mb-3">
    <i class="fa fa-arrow-left"></i> Back to Dashboard
</a>

<?php flash('rx_danger'); ?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h2><i class="fa fa-prescription-bottle-alt"></i> E-Prescribing Console</h2>
            </div>
            <div class="card-body">
                <p class="text-muted">Prescribe medication for: <strong><?php echo $data['patient']->first_name . ' ' . $data['patient']->last_name; ?></strong></p>
                
                <form action="<?php echo URLROOT; ?>/rx_doc/create/<?php echo $data['patient']->id; ?>" method="post">
                    
                    <div class="form-group">
                        <label>Medication Name</label>
                        <div class="input-with-icon">
                            <i class="fa fa-pills"></i>
                            <input type="text" name="medication_name" class="form-control form-control-lg" placeholder="e.g. Amoxicillin" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Dosage & Frequency</label>
                        <div class="input-with-icon">
                            <i class="fa fa-syringe"></i>
                            <input type="text" name="dosage" class="form-control form-control-lg" placeholder="e.g. 500mg, Twice a day" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Pharmacy Destination</label>
                        <div class="input-with-icon">
                            <i class="fa fa-store-alt"></i>
                            <select name="pharmacy_destination" class="form-control form-control-lg">
                                <option value="Internal Pharmacy">Internal Pharmacy (Hospital)</option>
                                <option value="Mercury Drug">Mercury Drug (External)</option>
                                <option value="Watsons">Watsons (External)</option>
                            </select>
                        </div>
                        <small class="form-text text-muted">
                            <i class="fa fa-lock"></i> Order will be sent securely via HL7/FHIR protocol.
                        </small>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg btn-block">
                        <i class="fa fa-paper-plane"></i> Send E-Prescription
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>