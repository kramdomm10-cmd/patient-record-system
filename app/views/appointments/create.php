<?php require APPROOT . '/views/inc/header.php'; ?>

<a href="<?php echo URLROOT; ?>/h_882/dashboard/<?php echo $data['patient']->public_id; ?>" class="btn btn-light mb-3">
    <i class="fa fa-arrow-left"></i> Back to Dashboard
</a>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h2><i class="fa fa-calendar-check"></i> Schedule Appointment</h2>
            </div>
            <div class="card-body">
                <p class="text-muted">Booking for: <strong><?php echo $data['patient']->first_name . ' ' . $data['patient']->last_name; ?></strong></p>
                
                <form action="<?php echo URLROOT; ?>/apt_sch/create/<?php echo $data['patient']->id; ?>" method="post">
                    
                    <div class="form-group">
                        <label>Select Doctor</label>
                        <div class="input-with-icon">
                            <i class="fa fa-user-md"></i>
                            <select name="doctor_name" class="form-control">
                                <option value="Dr. Smith (General)">Dr. Smith (General)</option>
                                <option value="Dr. Jones (Cardiology)">Dr. Jones (Cardiology)</option>
                                <option value="Dr. Strange (Neurology)">Dr. Strange (Neurology)</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Date & Time</label>
                        <div class="input-with-icon">
                            <i class="fa fa-clock"></i>
                            <input type="datetime-local" name="appointment_date" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Reason for Visit</label>
                        <textarea name="reason" class="form-control" rows="3" placeholder="e.g. Annual Checkup, Chest Pain..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-success btn-block">
                        <i class="fa fa-check-circle"></i> Confirm Booking
                    </button>

                </form>
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>