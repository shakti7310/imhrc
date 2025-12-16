<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';

requireLogin();
$pageTitle = 'Site Settings - ' . APP_NAME;
?>
<?php require_once 'includes/head.php'; ?>

<body>
<?php require_once 'includes/app-header.php'; ?>
<?php require_once 'includes/sidebar.php'; ?>
<div class="mobile-menu-overlay"></div>

<div class="main-container">
    <div class="xs-pd-20-10 pd-ltr-20">
                <div class="page-header mb-4 mt-3">
                    <h1 class="page-title mb-0"><i class="fas fa-cog"></i> Site Settings</h1>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Website Configuration</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <?php
                                $settings = getRows("SELECT SettingKey, SettingValue FROM site_settings LIMIT 5");
                                foreach ($settings as $s):
                                ?>
                                <div class="form-group">
                                    <label><?php echo htmlspecialchars($s['SettingKey']); ?></label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($s['SettingValue']); ?>">
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="col-md-6">
                                <?php
                                $settings = getRows("SELECT SettingKey, SettingValue FROM site_settings LIMIT 5 OFFSET 5");
                                foreach ($settings as $s):
                                ?>
                                <div class="form-group">
                                    <label><?php echo htmlspecialchars($s['SettingKey']); ?></label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($s['SettingValue']); ?>">
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <button class="btn btn-primary">Save Settings</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
</body>
</html>
