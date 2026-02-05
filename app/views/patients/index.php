<?php require APPROOT . '/views/inc/header.php'; ?>

<style>
    /* Force Grid Layout */
    .row {
        display: flex;
        flex-wrap: wrap;
        margin-right: -15px;
        margin-left: -15px;
    }

    /* Force 4 Columns on Large Screens */
    .col-lg-3 {
        flex: 0 0 25%;
        max-width: 25%;
        padding-right: 15px;
        padding-left: 15px;
    }

    /* Force Card Constraints */
    .card {
        background: var(--surface-1);
        border: 1px solid var(--border-1);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        /* REMOVED: margin-bottom: 2rem; (This was pushing things too far apart) */
        overflow: hidden;

        /* CRITICAL FIX: Ensure card takes full width of its column wrapper */
        width: 100%;
        display: flex;
        flex-direction: column;
    }
</style>

<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h1 class="text-primary"><i class="fa fa-users-medical"></i> Patient Registry</h1>
        <p class="text-muted">Total Patients: <?php echo count($data['patients']); ?></p>
    </div>
    <div class="col-md-6">
        <a href="<?php echo URLROOT; ?>/h_882/register" class="btn btn-success float-right shadow-sm">
            <i class="fa fa-user-plus"></i> Register New Patient
        </a>
    </div>
</div>

<div class="row">
    <?php foreach ($data['patients'] as $patient) : ?>

        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">

            <div class="card h-100 shadow-sm border-0" style="transition: transform 0.2s;">
                <div class="card-body">

                    <h3 class="card-title font-weight-bold text-dark text-truncate">
                        <?php echo $patient->last_name . ', ' . $patient->first_name; ?>
                    </h3>

                    <span class="badge badge-light border mb-2">
                        <i class="fa fa-id-badge"></i> <?php echo $patient->mrn; ?>
                    </span>

                    <div class="mb-3">
                        <span class="badge badge-info p-2 w-100">
                            <?php echo $patient->insurance_provider; ?>
                        </span>
                    </div>

                    <p class="text-muted small mb-2">
                        <i class="fa fa-birthday-cake"></i> <?php echo $patient->dob; ?>
                    </p>

                    <div class="bg-light p-2 rounded mb-3">
                        <h6 class="small font-weight-bold text-muted mb-1">Latest Vitals</h6>
                        <?php if (!empty($patient->blood_pressure)) : ?>
                            <div class="d-flex justify-content-between">
                                <span class="small">BP:</span>
                                <span class="small font-weight-bold text-dark"><?php echo $patient->blood_pressure; ?></span>
                            </div>

                            <div class="d-flex justify-content-between">
                                <span class="small">HR:</span>
                                <span class="small font-weight-bold text-dark"><?php echo $patient->heart_rate; ?> bpm</span>
                            </div>

                            <div class="d-flex justify-content-between border-top pt-1 mt-1">
                                <span class="small text-muted">Date:</span>
                                <span class="small text-muted">
                                    <?php echo date('M d', strtotime($patient->last_vital_date)); ?>
                                </span>
                            </div>
                        <?php else : ?>
                            <small class="text-muted">No records.</small>
                        <?php endif; ?>
                    </div>

                    <a href="<?php echo URLROOT; ?>/h_882/dashboard/<?php echo $patient->public_id; ?>" class="btn btn-outline-primary btn-block btn-sm">
                        Select Patient  <i class="fa fa-arrow-right ml-1"></i>
                    </a>

                </div>
            </div>
        </div>

    <?php endforeach; ?>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>