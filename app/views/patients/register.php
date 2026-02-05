<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h2><i class="fa fa-user-plus"></i> Add Patient Record</h2>
            </div>
            <div class="card-body">
                <p class="text-muted mb-4">Fill out this form to register a new patient (MRN Generation).</p>

                <form action="<?php echo URLROOT; ?>/h_882/register" method="post">

                    <div class="form-group">
                        <label for="mrn">Medical Record Number (MRN) <sup>*</sup></label>
                        <div class="input-with-icon">
                            <i class="fa fa-id-card"></i>
                            <input type="text" name="mrn" class="form-control" placeholder="Enter unique MRN..." required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="first_name">First Name <sup>*</sup></label>
                                <div class="input-with-icon">
                                    <i class="fa fa-user"></i>
                                    <input type="text" name="first_name" class="form-control" placeholder="Jane" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="last_name">Last Name <sup>*</sup></label>
                                <div class="input-with-icon">
                                    <i class="fa fa-user"></i>
                                    <input type="text" name="last_name" class="form-control" placeholder="Doe" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="dob">Date of Birth <sup>*</sup></label>
                        <div class="input-with-icon">
                            <i class="fa fa-calendar"></i>
                            <input type="date" name="dob" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="insurance_provider">Insurance Provider</label>
                        <div class="input-with-icon">
                            <i class="fa fa-shield-heart"></i>
                            <select name="insurance_provider" class="form-control">
                                <option value="Self-Pay">None (Self-Pay)</option>
                                <option value="PhilHealth">PhilHealth</option>
                                <option value="Maxicare">Maxicare Healthcare</option>
                                <option value="Intellicare">Intellicare</option>
                                <option value="Medicard">Medicard Philippines</option>
                                <option value="Etiqa">Etiqa (AsianLife)</option>
                                <option value="Caritas">Caritas Health Shield</option>
                                <option value="Pacific Cross">Pacific Cross</option>
                                <option value="ValuCare">ValuCare</option>
                                <option value="CocoLife">CocoLife Healthcare</option>
                                <option value="Insular">Insular Health Care</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-success btn-block" style="justify-content: center;">
                            <i class="fa fa-check"></i> Register Patient
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>