<?php require APPROOT . '/views/inc/header.php'; ?>

<style>
    /* =========================================
       RADIAL WHEEL DESIGN
       ========================================= */
    .radial-patient-card {
        /* Deep Navy Blue */
        border-radius: 15px;
        padding: 20px;
        position: relative;
        color: #000;
        /* REMOVED overflow: hidden so text can breathe */
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 400px;
    }

    /* CRITICAL FIX: The Wrapper locks the size so the chart never breaks */
    .radial-wrapper {
        position: relative;
        width: 500px;
        height: 350px;
    }

    /* CENTERED ELEMENTS */
    .outer-ring,
    .inner-ring,
    .center-hub {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    .outer-ring {
        width: 260px;
        height: 260px;
        border: 1px solid #0ea5e9;
        border-radius: 50%;
        z-index: 1;
    }

    .inner-ring {
        width: 180px;
        height: 180px;
        background: #0c4a6e;
        border: 20px solid #1e40af;
        border-radius: 50%;
        z-index: 2;
    }

    .center-hub {
        width: 90px;
        height: 90px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 3;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
    }

    .center-hub i {
        font-size: 2.5rem;
        color: #0f766e;
    }

    /* SPOKES & DOTS (Now locked to the wrapper) */
    .spoke {
        position: absolute;
        height: 1px;
        background: #0ea5e9;
        width: 50px;
        z-index: 4;
    }

    .spoke-dot {
        position: absolute;
        width: 8px;
        height: 8px;
        background: #0ea5e9;
        border-radius: 50%;
        z-index: 5;
    }

    .info-node {
        position: absolute;
        z-index: 6;
        display: flex;
        align-items: center;
        width: 100px;
    }

    .node-text {
        font-size: 0.85rem;
        font-weight: 600;
        color: #204170;
        line-height: 1.2;
    }

    .node-text small {
        color: #204170;
        font-size: 0.65rem;
        text-transform: uppercase;
    }

    /* --- PRECISE POSITIONING (Calculated for 500px Wrapper) --- */

    /* TOP-LEFT (DOB) */
    .spoke-tl {
        top: 90px;
        left: 70px;
    }

    .dot-tl-inner {
        top: 86.5px;
        left: 116px;
    }

    .dot-tl-outer {
        top: 86.5px;
        left: 66px;
    }

    .node-tl {
        top: 80px;
        left: -35px;
        text-align: right;
        justify-content: flex-end;
    }

    /* BOTTOM-LEFT (MRN) */
    .spoke-bl {
        bottom: 90px;
        left: 70px;
    }

    .dot-bl-inner {
        bottom: 86.5px;
        left: 116px;
    }

    .dot-bl-outer {
        bottom: 86.5px;
        left: 66px;
    }

    .node-bl {
        bottom: 80px;
        left: -35px;
        text-align: right;
        justify-content: flex-end;
    }

    /* TOP-RIGHT (Insurance) */
    .spoke-tr {
        top: 90px;
        right: 70px;
    }

    .dot-tr-inner {
        top: 86.5px;
        right: 116px;
    }

    .dot-tr-outer {
        top: 86.5px;
        right: 66px;
    }

    .node-tr {
        top: 80px;
        right: -35px;
    }

    /* BOTTOM-RIGHT (Status) */
    .spoke-br {
        bottom: 90px;
        right: 70px;
    }

    .dot-br-inner {
        bottom: 86.5px;
        right: 116px;
    }

    .dot-br-outer {
        bottom: 86.5px;
        right: 66px;
    }

    .node-br {
        bottom: 80px;
        right: -35px;
    }


    /* =========================================
       CIRCUIT BOARD STYLES (Unchanged)
       ========================================= */
    .circuit-grid {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 50px 20px;
        position: relative;
    }

    .circuit-item {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        flex: 1;
        min-width: 150px;
    }

    .circuit-item::before {
        content: '';
        position: absolute;
        top: -12px;
        width: 140px;
        height: 30px;
        border: 1.5px solid #64748b;
        border-bottom: none;
        border-radius: 40px 40px 0 0;
        z-index: 1;
    }

    .circuit-item::after {
        content: '';
        position: absolute;
        bottom: -12px;
        width: 140px;
        height: 30px;
        border: 1.5px solid #64748b;
        border-top: none;
        border-radius: 0 0 40px 40px;
        z-index: 1;
    }

    .jumper-top,
    .jumper-bottom {
        position: absolute;
        left: calc(50% + 70px);
        width: calc(100% - 140px);
        height: 15px;
        z-index: 1;
    }

    .circuit-item:not(:last-child) .jumper-top {
        top: -27px;
        border-top: 1.5px solid #64748b;
        border-left: 1.5px solid #64748b;
        border-right: 1.5px solid #64748b;
        border-radius: 6px 6px 0 0;
    }

    .circuit-item:not(:last-child) .jumper-bottom {
        bottom: -27px;
        border-bottom: 1.5px solid #64748b;
        border-left: 1.5px solid #64748b;
        border-right: 1.5px solid #64748b;
        border-radius: 0 0 6px 6px;
    }

    .terminal-dot {
        position: absolute;
        width: 8px;
        height: 8px;
        background: white;
        border: 1.5px solid #64748b;
        border-radius: 50%;
        z-index: 2;
    }

    .dot-tl {
        top: -16px;
        left: calc(50% - 74px);
    }

    .dot-tr {
        top: -16px;
        right: calc(50% - 74px);
    }

    .dot-bl {
        bottom: -16px;
        left: calc(50% - 74px);
    }

    .dot-br {
        bottom: -16px;
        right: calc(50% - 74px);
    }

    .circuit-btn {
        width: 130px;
        height: 130px;
        background: white;
        border-radius: 50%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-decoration: none !important;
        color: #1e293b;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        border: 4px solid #fdf2f8;
        position: relative;
        z-index: 3;
        transition: all 0.3s ease;
    }

    .circuit-btn::after {
        content: '';
        position: absolute;
        top: 6px;
        left: 6px;
        right: 6px;
        bottom: 6px;
        border: 3px solid #0f766e;
        border-radius: 50%;
        pointer-events: none;
    }

    .circuit-btn i {
        font-size: 2.2rem;
        margin-bottom: 8px;
        background: linear-gradient(135deg, #0ea5e9, #0f766e);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .circuit-btn span {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #334155;
    }

    .circuit-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(15, 118, 110, 0.25);
    }
</style>

<?php flash('register_success'); ?>

<div class="dashboard-header mb-4">
    <h1>Clinical Dashboard</h1>
    <p class="lead">Overview for: <strong><?php echo $data['patient']->last_name . ', ' . $data['patient']->first_name; ?></strong> (MRN: <?php echo $data['patient']->mrn; ?>)</p>
</div>

<div class="row">
    <div class="col-xl-5 col-lg-5 mb-4">
        <div class="card shadow-sm radial-patient-card h-100">

            <div class="radial-wrapper">
                <div class="outer-ring"></div>
                <div class="inner-ring"></div>
                <div class="center-hub"><i class="fa fa-user-injured"></i></div>

                <div class="spoke spoke-tl"></div>
                <div class="spoke-dot dot-tl-inner"></div>
                <div class="spoke-dot dot-tl-outer"></div>
                <div class="info-node node-tl">
                    <div class="node-text"><small>Date of Birth</small><br><?php echo date('M d, Y', strtotime($data['patient']->dob)); ?></div>
                </div>

                <div class="spoke spoke-tr"></div>
                <div class="spoke-dot dot-tr-inner"></div>
                <div class="spoke-dot dot-tr-outer"></div>
                <div class="info-node node-tr">
                    <div class="node-text"><small>Insurance</small><br><?php echo $data['patient']->insurance_provider; ?></div>
                </div>

                <div class="spoke spoke-bl"></div>
                <div class="spoke-dot dot-bl-inner"></div>
                <div class="spoke-dot dot-bl-outer"></div>
                <div class="info-node node-bl">
                    <div class="node-text"><small>Patient MRN</small><br><?php echo $data['patient']->mrn; ?></div>
                </div>

                <div class="spoke spoke-br"></div>
                <div class="spoke-dot dot-br-inner"></div>
                <div class="spoke-dot dot-br-outer"></div>
                <div class="info-node node-br">
                    <div class="node-text"><small>Status</small><br><span style="color: #4ade80;">Active</span></div>
                </div>
            </div>

        </div>
    </div>

    <div class="col-xl-7 col-lg-7 mb-4">
        <div class="card shadow-sm border-0 bg-light h-100">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <h4 class="text-uppercase text-muted font-weight-bold">Clinical Action</h4>
            </div>
            <div class="card-body p-0 d-flex align-items-center overflow-auto">
                <div class="circuit-grid w-100">

                    <div class="circuit-item">
                        <div class="jumper-top"></div>
                        <div class="jumper-bottom"></div>
                        <span class="terminal-dot dot-tl"></span><span class="terminal-dot dot-tr"></span>
                        <span class="terminal-dot dot-bl"></span><span class="terminal-dot dot-br"></span>
                        <a href="<?php echo URLROOT; ?>/rx_doc/create/<?php echo $data['patient']->id; ?>" class="circuit-btn">
                            <i class="fa fa-pills"></i><span>E-Rx</span>
                        </a>
                    </div>

                    <div class="circuit-item">
                        <div class="jumper-top"></div>
                        <div class="jumper-bottom"></div>
                        <span class="terminal-dot dot-tl"></span><span class="terminal-dot dot-tr"></span>
                        <span class="terminal-dot dot-bl"></span><span class="terminal-dot dot-br"></span>
                        <a href="<?php echo URLROOT; ?>/lab_res/results/<?php echo $data['patient']->id; ?>" class="circuit-btn">
                            <i class="fa fa-microscope"></i><span>Labs</span>
                        </a>
                    </div>

                    <div class="circuit-item">
                        <div class="jumper-top"></div>
                        <div class="jumper-bottom"></div>
                        <span class="terminal-dot dot-tl"></span><span class="terminal-dot dot-tr"></span>
                        <span class="terminal-dot dot-bl"></span><span class="terminal-dot dot-br"></span>
                        <a href="<?php echo URLROOT; ?>/apt_sch/create/<?php echo $data['patient']->id; ?>" class="circuit-btn">
                            <i class="fa fa-calendar-alt"></i><span>Appt</span>
                        </a>
                    </div>

                    <div class="circuit-item">
                        <div class="jumper-top"></div>
                        <div class="jumper-bottom"></div>
                        <span class="terminal-dot dot-tl"></span><span class="terminal-dot dot-tr"></span>
                        <span class="terminal-dot dot-bl"></span><span class="terminal-dot dot-br"></span>
                        <a href="<?php echo URLROOT; ?>/fin_bill/create/<?php echo $data['patient']->id; ?>" class="circuit-btn">
                            <i class="fa fa-file-invoice-dollar"></i><span>Bill</span>
                        </a>
                    </div>

                    <div class="circuit-item">
                        <span class="terminal-dot dot-tl"></span><span class="terminal-dot dot-tr"></span>
                        <span class="terminal-dot dot-bl"></span><span class="terminal-dot dot-br"></span>
                        <a href="<?php echo URLROOT; ?>/trg_flow/create/<?php echo $data['patient']->id; ?>" class="circuit-btn">
                            <i class="fa fa-heart-pulse"></i><span>Vitals</span>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="col-md-12 mt-2">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <h5 class="font-weight-bold text-dark"><i class="fa fa-heartbeat text-danger mr-2"></i>Vitals History</h5>
            </div>
            <div class="card-body">
                <?php if (empty($data['visits'])) : ?>
                    <p class="text-muted text-center">No vitals recorded yet.</p>
                <?php else : ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead class="thead-light">
                                <tr>
                                    <th>Date Recorded</th>
                                    <th>Blood Pressure</th>
                                    <th>Heart Rate</th>
                                    <th>Temperature</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($data['visits'] as $visit) : ?>
                                    <tr>
                                        <td><?php echo date('M d, Y', strtotime($visit->visit_date)); ?></td>
                                        <td><span class="badge badge-info"><?php echo $visit->blood_pressure; ?> mmHg</span></td>
                                        <td><?php echo $visit->heart_rate; ?> bpm</td>
                                        <td><?php echo $visit->temperature; ?> °C</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>