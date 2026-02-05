<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="split-layout-wrapper">
    <div class="split-layout-card">

        <div class="login-image-side">
            <img src="<?php echo URLROOT; ?>/img/logo.jpg" alt="Hospital Login Background">
            
            <div class="image-overlay">
                <h3>Welcome Back.</h3>
                <p>Secure, efficient patient data management.</p>
            </div>
        </div>

        <div class="login-form-side">
            
            <div class="login-header">
                <div class="icon-circle">
                    <i class="fa-solid fa-user-doctor"></i>
                </div>
                <h2>Staff Portal</h2>
                <p class="text-muted">Please sign in to continue.</p>
            </div>

            <form action="<?php echo URLROOT; ?>/auth_usr/login" method="post">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <div class="input-with-icon">
                        <i class="fa fa-envelope"></i>
                        <input type="email" name="email" class="form-control <?php echo (!empty($data['email_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['email']; ?>" placeholder="name@hospital.com">
                    </div>
                    <span class="invalid-feedback"><?php echo $data['email_err']; ?></span>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-with-icon">
                        <i class="fa fa-lock"></i>
                        <input type="password" name="password" class="form-control <?php echo (!empty($data['password_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['password']; ?>" placeholder="Enter password">
                    </div>
                    <span class="invalid-feedback"><?php echo $data['password_err']; ?></span>
                </div>

                <div class="form-actions mt-4">
                    <button type="submit" class="btn btn-primary btn-block" style="justify-content: center;">
                        Sign In <i class="fa fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </form>
             <div class="login-footer">
                <small>Restricted Access. HIPAA Compliant System.</small>
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>

