<?php require APPROOT . '/views/inc/header.php'; ?>

<a href="<?php echo URLROOT; ?>/lab_res/results/<?php echo $data['patient']->id; ?>" class="btn btn-light mb-3">
    <i class="fa fa-arrow-left"></i> Back to Results
</a>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h2><i class="fa fa-file-medical-alt"></i> Upload Lab Result</h2>
            </div>
            
            <div class="card-body">
                <p class="text-muted">Uploading for: <strong><?php echo $data['patient']->first_name . ' ' . $data['patient']->last_name; ?></strong></p>

                <form action="<?php echo URLROOT; ?>/lab_res/add/<?php echo $data['patient']->id; ?>" method="post" enctype="multipart/form-data">

                    <div class="form-group">
                        <label>Test Type</label>
                        <div class="input-with-icon">
                            <i class="fa fa-vial"></i>
                            <select name="test_type" class="form-control">
                                <option value="Blood Test (CBC)">Blood Test (CBC)</option>
                                <option value="X-Ray">X-Ray (Radiology)</option>
                                <option value="MRI Scan">MRI Scan</option>
                                <option value="CT Scan">CT Scan</option>
                                <option value="Urinalysis">Urinalysis</option>
                                <option value="COVID-19 PCR">COVID-19 PCR</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Date of Test</label>
                        <div class="input-with-icon">
                            <i class="fa fa-calendar-day"></i>
                            <input type="date" name="test_date" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Result Summary / Notes</label>
                        <textarea name="result_summary" class="form-control" rows="3" placeholder="e.g. Normal levels, fracture detected on left tibia..."></textarea>
                    </div>

                    <div class="form-group p-4 border rounded bg-light text-center">
                        <label class="d-block"><strong><i class="fa fa-cloud-upload-alt fa-2x mb-2 text-primary"></i><br>Attach Scan / Image</strong></label>
                        <input type="file" name="lab_image" class="form-control-file" style="margin: 0 auto; display: block; width: 80%;">
                        <small class="text-muted d-block mt-2">Supported Formats: JPG, PNG, PDF</small>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg btn-block mt-3">
                        <i class="fa fa-save"></i> Save & Upload Result
                    </button>
                    
                </form>
                </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>