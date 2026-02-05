<?php require APPROOT . '/views/inc/header.php'; ?>

<a href="<?php echo URLROOT; ?>/h_882/dashboard/<?php echo $data['patient']->public_id; ?>" class="btn btn-light mb-3">
    <i class="fa fa-arrow-left"></i> Back to Dashboard
</a>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h2><i class="fa fa-heart-pulse"></i> Update Vitals (Triage)</h2>
            </div>
            <div class="card-body">
                <p class="text-muted">Patient: <strong><?php echo $data['patient']->first_name . ' ' . $data['patient']->last_name; ?></strong></p>
                
                <form action="<?php echo URLROOT; ?>/trg_flow/create/<?php echo $data['patient']->id; ?>" method="post">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Blood Pressure</label>
                                <div class="input-with-icon">
                                    <i class="fa fa-stethoscope"></i>
                                    <input type="text" name="blood_pressure" class="form-control" placeholder="120/80">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Heart Rate (BPM)</label>
                                <div class="input-with-icon">
                                    <i class="fa fa-heartbeat"></i>
                                    <input type="text" name="heart_rate" class="form-control" placeholder="72">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Temperature (°C)</label>
                        <div class="input-with-icon">
                            <i class="fa fa-thermometer-half"></i>
                            <input type="text" name="temperature" class="form-control" placeholder="36.5">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dark btn-block">
                        <i class="fa fa-save"></i> Save Vitals
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>