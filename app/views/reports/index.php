<?php require APPROOT . '/views/inc/header.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 25px;
        margin-bottom: 3rem;
        padding-top: 40px;
        /* Space for the floating icons */
    }

    .info-card {
        position: relative;
        display: flex;
        flex-direction: column;
    }

    /* The Floating Icon */
    .info-icon {
        position: absolute;
        top: -40px;
        left: 25px;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        z-index: 2;
        border: 5px solid #cbd5e1;
    }

    /* The curved "Wire" going up from the header and turning right */
    .info-icon::before {
        content: '';
        position: absolute;
        top: -15px;
        /* Goes 15px above the icon */
        left: -15px;
        /* Aligns with the left edge of the card */
        width: 45px;
        /* Reaches the exact center of the icon */
        height: 55px;
        /* Reaches down to the header */
        border-left: 2px solid #cbd5e1;
        border-top: 2px solid #cbd5e1;
        border-top-left-radius: 15px;
        /* The smooth curve */
        z-index: -1;
    }

    /* The little wire dropping down into the top of the icon */
    .info-icon::after {
        content: '';
        position: absolute;
        top: -15px;
        left: 28px;
        /* Center of the 60px icon */
        width: 2px;
        height: 15px;
        /* Drops down to touch the icon */
        background-color: #cbd5e1;
        z-index: -1;
    }

    /* The Colored Header Banner */
    .info-header {
        padding: 15px 15px 15px 35px;
        color: white;
        font-weight: 700;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-top-right-radius: 30px;
        border-bottom-right-radius: 30px;
        margin-left: 10px;
        margin-top: 5px;
        z-index: 1;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    /* The Curved Body Section (Deep Circular Sweep) */
    .info-body {
        margin-left: 10px;
        /* INCREASED bottom padding (from 40px to 65px) to give the circle room to breathe */
        padding: 30px 20px 65px 35px; 
        border-left: 2px solid;
        border-bottom: 2px solid;
        /* CRITICAL FIX: Increased to 150px to create a massive, perfect quarter-circle */
        border-bottom-left-radius: 150px; 
        position: relative;
    }

    /* The Dot at the end of the curve */
    .info-dot {
        position: absolute;
        bottom: -6px;
        right: 0;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background-color: white;
        border: 2px solid;
    }

    /* CONTENT STYLING */
    .kpi-value {
        font-size: 2.5rem;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 5px;
        line-height: 1;
    }

    .kpi-list {
        font-size: 0.8rem;
        color: #64748b;
        padding-left: 15px;
        margin-bottom: 0;
    }

    /* THEME COLORS (Matching your image: Purple & Teal) */
    .theme-purple .info-icon,
    .theme-purple .info-header {
        background: linear-gradient(135deg, #a855f7, #8b5cf6);
    }

    .theme-purple .info-body {
        border-color: #8b5cf6;
    }

    .theme-purple .info-dot {
        border-color: #8b5cf6;
    }

    .theme-teal .info-icon,
    .theme-teal .info-header {
        background: linear-gradient(135deg, #2dd4bf, #0d9488);
    }

    .theme-teal .info-body {
        border-color: #0d9488;
    }

    .theme-teal .info-dot {
        border-color: #0d9488;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="font-weight-bold text-dark mb-1"><i class="fa fa-chart-line text-primary"></i> System Analytics</h1>
        <p class="text-muted small">Live overview of clinic operations and patient population.</p>
    </div>
    <span class="badge badge-light border text-muted p-2"><i class="fa fa-clock"></i> Live Data</span>
</div>
<br>
<div class="kpi-grid">

    <div class="info-card theme-purple">
        <div class="info-icon"><i class="fa fa-users"></i></div>
        <div class="info-header">Patient Management</div>
        <div class="info-body">
            <div class="kpi-value"><?php echo $data['total_patients']; ?></div>
            <ul class="kpi-list">
                <li>Total registered profiles</li>
                <li>Secure identity storage</li>
            </ul>
            <span class="info-dot"></span>
        </div>
    </div>

    <div class="info-card theme-teal">
        <div class="info-icon"><i class="fa fa-prescription-bottle-alt"></i></div>
        <div class="info-header">E-Prescribing</div>
        <div class="info-body">
            <div class="kpi-value"><?php echo $data['total_prescriptions']; ?></div>
            <ul class="kpi-list">
                <li>Total RX orders sent</li>
                <li>CDS alerts active</li>
            </ul>
            <span class="info-dot"></span>
        </div>
    </div>

    <div class="info-card theme-purple">
        <div class="info-icon"><i class="fa fa-microscope"></i></div>
        <div class="info-header">Lab & Imaging</div>
        <div class="info-body">
            <div class="kpi-value"><?php echo $data['total_labs']; ?></div>
            <ul class="kpi-list">
                <li>Results processed</li>
                <li>Secure digital scans</li>
            </ul>
            <span class="info-dot"></span>
        </div>
    </div>

    <div class="info-card theme-teal">
        <div class="info-icon"><i class="fa fa-coins"></i></div>
        <div class="info-header">Billing & Revenue</div>
        <div class="info-body">
            <?php
            // Calculate total revenue from your data array
            $totalRevenue = array_sum(array_column($data['revenue_data'], 'revenue'));
            ?>
            <div class="kpi-value" style="font-size: 2rem;">₱ <?php echo number_format($totalRevenue); ?></div>
            <ul class="kpi-list">
                <li>Total collected fees</li>
                <li>Automated workflows</li>
            </ul>
            <span class="info-dot"></span>
        </div>
    </div>

</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                <h5 class="font-weight-bold text-dark mb-0"><i class="fa fa-coins text-success mr-2"></i>Monthly Revenue</h5>
                <small class="text-muted">Invoiced amounts (PHP)</small>
            </div>
            <div class="card-body">
                <div style="position: relative; height: 300px; width: 100%;">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 mb-4">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                <h5 class="font-weight-bold text-dark mb-0"><i class="fa fa-chart-pie text-info mr-2"></i>Payer Breakdown</h5>
                <small class="text-muted">Insurance vs Self-Pay</small>
            </div>
            <div class="card-body d-flex justify-content-center align-items-center">
                <div style="position: relative; height: 300px; width: 100%;">
                    <canvas id="insuranceChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.color = '#64748b';

    const ctxRev = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctxRev, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode(array_column($data['revenue_data'], 'month')); ?>,
            datasets: [{
                label: 'Revenue (PHP)',
                data: <?php echo json_encode(array_column($data['revenue_data'], 'revenue')); ?>,
                backgroundColor: '#0d9488',
                borderRadius: 8,
                borderSkipped: false,
                barThickness: 40
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#f1f5f9',
                        drawBorder: false
                    }
                },
                x: {
                    grid: {
                        display: false,
                        drawBorder: false
                    }
                }
            }
        }
    });

    const ctxIns = document.getElementById('insuranceChart').getContext('2d');
    new Chart(ctxIns, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode(array_column($data['insurance_data'], 'insurance_provider')); ?>,
            datasets: [{
                data: <?php echo json_encode(array_column($data['insurance_data'], 'count')); ?>,
                backgroundColor: ['#8b5cf6', '#0d9488', '#f59e0b', '#ef4444', '#64748b'],
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 20
                    }
                }
            }
        }
    });
</script>

<?php require APPROOT . '/views/inc/footer.php'; ?>