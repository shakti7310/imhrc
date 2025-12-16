<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';

requireLogin();

$admin = getCurrentAdmin();
$adminRole = $_SESSION['admin_role'] ?? '';

$message = '';
$messageType = 'info';

$allowedTypes = ['certificate','diploma','undergraduate','postgraduate','online','other'];
$allowedStatus = ['active','inactive'];

// Handle create / update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_program'])) {
    $programId   = (int)($_POST['program_id'] ?? 0);
    $name        = trim($_POST['ProgramName'] ?? '');
    $type        = $_POST['ProgramType'] ?? 'other';
    $duration    = trim($_POST['Duration'] ?? '');
    $eligibility = trim($_POST['Eligibility'] ?? '');
    $fees        = trim($_POST['Fees'] ?? '');
    $status      = $_POST['Status'] ?? 'active';
    $description = trim($_POST['Description'] ?? '');

    if ($name === '') {
        $message = 'Program name is required.';
        $messageType = 'danger';
    } elseif (!in_array($type, $allowedTypes, true)) {
        $message = 'Invalid program type.';
        $messageType = 'danger';
    } elseif (!in_array($status, $allowedStatus, true)) {
        $message = 'Invalid status value.';
        $messageType = 'danger';
    } else {
        try {
            if ($programId > 0) {
                $stmt = db()->prepare("UPDATE academic_programs SET ProgramName=?, ProgramType=?, Duration=?, Eligibility=?, Fees=?, Status=?, Description=? WHERE ProgramId=?");
                if ($stmt) {
                    $stmt->bind_param('sssssssi', $name, $type, $duration, $eligibility, $fees, $status, $description, $programId);
                    $stmt->execute();
                    $stmt->close();
                    $message = 'Program updated successfully.';
                    $messageType = 'success';
                } else {
                    $message = 'Failed to prepare update statement.';
                    $messageType = 'danger';
                }
            } else {
                $stmt = db()->prepare("INSERT INTO academic_programs (ProgramName, ProgramType, Duration, Eligibility, Fees, Status, Description) VALUES (?,?,?,?,?,?,?)");
                if ($stmt) {
                    $stmt->bind_param('sssssss', $name, $type, $duration, $eligibility, $fees, $status, $description);
                    $stmt->execute();
                    $stmt->close();
                    $message = 'Program added successfully.';
                    $messageType = 'success';
                } else {
                    $message = 'Failed to prepare insert statement.';
                    $messageType = 'danger';
                }
            }
        } catch (Exception $e) {
            $message = 'Error saving program: ' . htmlspecialchars($e->getMessage());
            $messageType = 'danger';
        }
    }
}

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_program_id'])) {
    $deleteId = (int)$_POST['delete_program_id'];
    if ($deleteId > 0) {
        try {
            $stmt = db()->prepare("DELETE FROM academic_programs WHERE ProgramId=?");
            if ($stmt) {
                $stmt->bind_param('i', $deleteId);
                $stmt->execute();
                $stmt->close();
                $message = 'Program deleted successfully.';
                $messageType = 'success';
            } else {
                $message = 'Failed to prepare delete statement.';
                $messageType = 'danger';
            }
        } catch (Exception $e) {
            $message = 'Error deleting program: ' . htmlspecialchars($e->getMessage());
            $messageType = 'danger';
        }
    }
}

// Load record for editing
$editProgram = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    if ($editId > 0) {
        try {
            $editProgram = getRow("SELECT * FROM academic_programs WHERE ProgramId = {$editId}");
        } catch (Exception $e) {
            $editProgram = null;
        }
    }
}

// Fetch all programs
try {
    $programs = getRows("SELECT * FROM academic_programs ORDER BY CreatedAt DESC");
} catch (Exception $e) {
    $programs = [];
}

$pageTitle = 'Academic Programs - ' . APP_NAME;
?>
<?php require_once 'includes/head.php'; ?>
<body>
<?php require_once 'includes/app-header.php'; ?>
<?php require_once 'includes/sidebar.php'; ?>
<div class="mobile-menu-overlay"></div>

<div class="main-container">
    <div class="xs-pd-20-10 pd-ltr-20">
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-8 col-sm-12">
                    <div class="title">
                        <h4>Academic Programs</h4>
                        <p class="text-muted mb-0">Add, update, and manage program offerings.</p>
                    </div>
                </div>
            </div>
        </div>

        <?php if (!empty($message)): ?>
        <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
            <?php echo $message; ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-5 col-md-6 mb-20">
                <div class="card-box pd-20">
                    <div class="d-flex justify-content-between align-items-center mb-15">
                        <h5 class="mb-0"><?php echo $editProgram ? 'Edit Program' : 'Add Program'; ?></h5>
                        <?php if ($editProgram): ?>
                        <a href="academic-programs.php" class="btn btn-sm btn-outline-secondary">Clear</a>
                        <?php endif; ?>
                    </div>
                    <form method="post">
                        <input type="hidden" name="save_program" value="1" />
                        <input type="hidden" name="program_id" value="<?php echo $editProgram['ProgramId'] ?? 0; ?>" />
                        <div class="form-group">
                            <label>Program Name<span class="text-danger">*</span></label>
                            <input type="text" name="ProgramName" class="form-control" required value="<?php echo htmlspecialchars($editProgram['ProgramName'] ?? ''); ?>" />
                        </div>
                        <div class="form-group">
                            <label>Program Type</label>
                            <select name="ProgramType" class="form-control">
                                <?php foreach ($allowedTypes as $t): ?>
                                    <option value="<?php echo $t; ?>" <?php echo (($editProgram['ProgramType'] ?? 'other') === $t) ? 'selected' : ''; ?>><?php echo ucfirst($t); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Duration</label>
                            <input type="text" name="Duration" class="form-control" value="<?php echo htmlspecialchars($editProgram['Duration'] ?? ''); ?>" />
                        </div>
                        <div class="form-group">
                            <label>Eligibility</label>
                            <textarea name="Eligibility" class="form-control" rows="2"><?php echo htmlspecialchars($editProgram['Eligibility'] ?? ''); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Fees</label>
                            <input type="text" name="Fees" class="form-control" value="<?php echo htmlspecialchars($editProgram['Fees'] ?? ''); ?>" />
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="Description" class="form-control" rows="3"><?php echo htmlspecialchars($editProgram['Description'] ?? ''); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="Status" class="form-control">
                                <?php foreach ($allowedStatus as $s): ?>
                                    <option value="<?php echo $s; ?>" <?php echo (($editProgram['Status'] ?? 'active') === $s) ? 'selected' : ''; ?>><?php echo ucfirst($s); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-7 col-md-6 mb-20">
                <div class="card-box pd-20">
                    <div class="d-flex justify-content-between align-items-center mb-15">
                        <h5 class="mb-0">Programs List</h5>
                    </div>

                    <?php if (!empty($programs)): ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Type</th>
                                    <th>Duration</th>
                                    <th>Status</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($programs as $program): ?>
                                <tr>
                                    <td class="weight-500"><?php echo htmlspecialchars($program['ProgramName']); ?></td>
                                    <td><?php echo ucfirst($program['ProgramType']); ?></td>
                                    <td><?php echo htmlspecialchars($program['Duration']); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $program['Status'] === 'active' ? 'success' : 'secondary'; ?>"><?php echo ucfirst($program['Status']); ?></span>
                                    </td>
                                    <td class="text-right">
                                        <a href="academic-programs.php?edit=<?php echo (int)$program['ProgramId']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <form method="post" class="d-inline" onsubmit="return confirm('Delete this program?');">
                                            <input type="hidden" name="delete_program_id" value="<?php echo (int)$program['ProgramId']; ?>" />
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center text-muted py-4">
                        <i class="icon-copy bi bi-inbox" style="font-size: 48px;"></i>
                        <p class="mt-2 mb-0">No programs found. Add your first program using the form.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
</body>
</html>