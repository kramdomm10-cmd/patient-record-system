<?php require APPROOT . '/views/inc/header.php'; ?>

<a href="<?php echo URLROOT; ?>/h_882/dashboard/<?php echo $data['patient']->public_id; ?>" class="btn btn-light mb-3">
    <i class="fa fa-arrow-left"></i> Back to Dashboard
</a>

<div class="card card-body mb-3">
    <div class="row mb-3">
        <div class="col-md-8">
            <h1><i class="fa fa-microscope"></i> Lab Results & Imaging</h1>
            <p class="lead text-muted">Real-time integration with Laboratory Information Systems (LIS).</p>
        </div>
        <div class="col-md-4">
            <a href="<?php echo URLROOT; ?>/lab_res/add/<?php echo $data['patient']->id; ?>" class="btn btn-success float-right">
                <i class="fa fa-plus"></i> Upload New Result
            </a>
        </div>
    </div>
</div>

<div class="card card-body">
    <?php if (empty($data['results'])) : ?>
        <div class="alert alert-info text-center">
            <i class="fa fa-info-circle"></i> No lab results found for this patient.
        </div>
    <?php else : ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>Date</th>
                        <th>Test Type</th>
                        <th>Summary</th>
                        <th>Imaging/Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data['results'] as $result) : ?>
                        <tr>
                            <td><?php echo $result->test_date; ?></td>
                            <td><strong><?php echo $result->test_type; ?></strong></td>
                            <td><?php echo $result->result_summary; ?></td>
                            <td>
                                <?php if (!empty($result->image_path)) : ?>
                                    <a href="<?php echo URLROOT . '/' . $result->image_path; ?>" target="_blank" class="btn btn-sm btn-primary">
                                        <i class="fa fa-eye"></i> View Image
                                    </a>
                                <?php else : ?>
                                    <span class="text-muted"><i class="fa fa-ban"></i> No Image</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>