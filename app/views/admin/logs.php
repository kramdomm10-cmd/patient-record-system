<?php require APPROOT . '/views/inc/header.php'; ?>

<style>
    .audit-table th {
        background-color: #f8fafc;
        color: #64748b;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        border-bottom: 2px solid #e2e8f0;
    }

    .audit-table td {
        vertical-align: middle;
        font-size: 0.9rem;
        color: #334155;
    }

    .log-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
    }

    .log-view {
        background: #e0f2fe;
        color: #0ea5e9;
    }

    .log-create {
        background: #d1fae5;
        color: #10b981;
    }

    .log-danger {
        background: #fee2e2;
        color: #ef4444;
    }

    .log-default {
        background: #f1f5f9;
        color: #64748b;
    }

    .flex {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="font-weight-bold text-dark mb-1"><i class="fa fa-shield-check text-primary"></i> Security Audit Logs</h1>
        <p class="text-muted small">HIPAA Compliance Monitor: Tracking access to Protected Health Information (PHI).</p>
    </div>
    <div>
        <a href="#" class="btn btn-outline-secondary btn-sm"><i class="fa fa-download"></i> Export to CSV</a>
    </div>
</div>

<div class="card shadow-sm border-0">

    <div class="card-header bg-white border-bottom-0 pt-4 pb-2 d-flex justify-content-between align-items-center">
        <span class="text-muted font-weight-bold">
            Showing Page <?php echo $data['current_page']; ?> of <?php echo $data['total_pages']; ?>
        </span>
        <div class="input-group" style="width: 250px;">
            <input type="text" class="form-control form-control-sm" placeholder="Search logs...">
            <div class="input-group-append">
                <button class="btn btn-outline-secondary btn-sm" type="button"><i class="fa fa-search"></i></button>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover audit-table mb-0">
            <thead>
                <tr>
                    <th style="width: 18%;">Timestamp</th>
                    <th style="width: 15%;">Actor</th>
                    <th style="width: 20%;">Action Type</th>
                    <th style="width: 32%;">Resource Details</th>
                    <th style="width: 15%;">IP Address</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data['logs'])) : ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No audit logs found.</td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($data['logs'] as $log) : ?>
                        <tr>
                            <td>
                                <div class="font-weight-bold"><?php echo date('M d, Y', strtotime($log->timestamp)); ?></div>
                                <div class="text-muted small"><?php echo date('h:i:s A', strtotime($log->timestamp)); ?></div>
                            </td>

                            <td>
                                <span class="badge badge-light border text-dark">
                                    <i class="fa fa-user-md text-muted mr-1"></i> User #<?php echo $log->user_id; ?>
                                </span>
                            </td>

                            <td>
                                <div class="d-flex align-items-center">
                                    <?php if ($log->action_type == 'VIEW_DASHBOARD'): ?>
                                        <div class="log-icon log-view mr-2"><i class="fa fa-eye"></i></div>
                                        <span class="font-weight-bold text-info">VIEW RECORD</span>
                                    <?php elseif ($log->action_type == 'CREATE_RX'): ?>
                                        <div class="log-icon log-create mr-2"><i class="fa fa-pills"></i></div>
                                        <span class="font-weight-bold text-success">PRESCRIBED</span>
                                    <?php elseif ($log->action_type == 'FAILED_LOGIN'): ?>
                                        <div class="log-icon log-danger mr-2"><i class="fa fa-lock"></i></div>
                                        <span class="font-weight-bold text-danger">FAILED LOGIN</span>
                                    <?php else: ?>
                                        <div class="log-icon log-default mr-2"><i class="fa fa-cog"></i></div>
                                        <span class="font-weight-bold text-secondary"><?php echo $log->action_type; ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>

                            <td class="text-truncate" style="max-width: 250px;" title="<?php echo $log->details; ?>">
                                <?php echo $log->details; ?>
                            </td>

                            <td><code class="text-muted bg-light px-2 py-1 rounded"><?php echo $_SERVER['REMOTE_ADDR']; ?></code></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="card-footer bg-white border-top-0 pt-3 pb-3">
        <nav aria-label="Audit Log Pagination">
            <ul class="pagination flex justify-content-center mb-0">

                <li class="page-item <?php echo ($data['current_page'] <= 1) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="<?php echo URLROOT; ?>/sys_log/index?page=<?php echo $data['current_page'] - 1; ?>">
                        <i class="fa fa-chevron-left"></i> Prev
                    </a>
                </li>

                <?php
                // Calculate the start and end of the visible page numbers
                $start = max(1, $data['current_page'] - 2);
                $end = min($data['total_pages'], $data['current_page'] + 2);

                // Show page 1 and '...' if we are far from the start
                if ($start > 1) {
                    echo '<li class="page-item"><a class="page-link" href="' . URLROOT . '/sys_log/index?page=1">1</a></li>';
                    if ($start > 2) echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                }

                // Loop through the visible window (e.g., 3, 4, 5, 6, 7)
                for ($i = $start; $i <= $end; $i++) :
                ?>
                    <li class="page-item <?php echo ($data['current_page'] == $i) ? 'active' : ''; ?>">
                        <a class="page-link" href="<?php echo URLROOT; ?>/sys_log/index?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>

                <?php
                if ($end < $data['total_pages']) {
                    if ($end < $data['total_pages'] - 1) echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    echo '<li class="page-item"><a class="page-link" href="' . URLROOT . '/sys_log/index?page=' . $data['total_pages'] . '">' . $data['total_pages'] . '</a></li>';
                }
                ?>

                <li class="page-item <?php echo ($data['current_page'] >= $data['total_pages']) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="<?php echo URLROOT; ?>/sys_log/index?page=<?php echo $data['current_page'] + 1; ?>">
                        Next <i class="fa fa-chevron-right"></i>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>