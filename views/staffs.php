
<?php
ob_start();
?>

<style>
/* page background */
body { background-color: #f6efd2; }

/* heading card */
.border-primary { border-color: #1c2a48 !important; }

/* font for both cards */
#staffFormCard,
#staffListCard { font-family: 'Poppins', sans-serif; }

#staffFormCard h5,
#staffListCard h5 { color: #1c2a48; font-weight: 600; }
#staffFormCard .bi-pencil-square,
#staffListCard .bi-table { color: #1c2a48 !important; }

/* form */
#staffFormCard .form-label { color: #1c2a48; font-weight: 500; }
#staffFormCard .form-control,
#staffFormCard .form-select {
    font-family: 'Poppins', sans-serif;
    border-color: #1c2a48;
}
#staffFormCard .form-control:focus,
#staffFormCard .form-select:focus {
    border-color: #1c2a48;
    box-shadow: 0 0 0 .2rem rgba(28, 42, 72, .25);
}
#staffFormCard .btn-primary,
#staffFormCard .badge.bg-primary {
    background-color: #1c2a48 !important;
    border-color: #1c2a48;
}
#staffFormCard .btn-primary:hover {
    background-color: #061536 !important;
    border-color: #061536;
}

/* list table */
#staffListCard .table-dark {
    --bs-table-bg: #1c2a48;
    --bs-table-border-color: #1c2a48;
}
#staffListCard .table td,
#staffListCard .table th { font-family: 'Poppins', sans-serif; }
</style>

<!-- Page Heading Card -->
<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Staffs</h2>
        <p class="text-muted mb-0">Manage and track all your staff members</p>
    </div>
</div>

<!-- Staff Form Card -->
<div class="card shadow-sm mb-4" id="staffFormCard">
    <div class="card-body">

        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    Staff Form
                </h5>
                <small class="text-muted">Fill in the details of a staff member</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>

        <hr>

        <form action="" method="post" class="needs-validation" novalidate>
            <div class="row g-3">

                <div class="col-md-4">
                    <label for="staff_id" class="form-label">
                        Staff ID <span class="text-danger">*</span>
                    </label> 
                    <input name="staff_num" id="staff_num"
                           type="text" class="form-control"
                           placeholder="Enter Staff ID" required>
                </div>

                <div class="col-md-4">
                    <label for="staff_name" class="form-label">
                        Name <span class="text-danger">*</span>
                    </label>
                    <input name="staff_name" id="staff_name"
                           type="text" class="form-control"
                           placeholder="Enter Staff Name" required>
                </div>

                <div class="col-md-4">
                    <label for="staff_phone" class="form-label">
                        Phone Number <span class="text-danger">*</span>
                    </label>
                    <input name="staff_phone" id="staff_phone"
                           type="text" class="form-control"
                           placeholder="Enter Phone Number" required>
                </div>

               <div class="col-md-4">
                    <label for="staff_email" class="form-label">
                        Email <span class="text-danger">*</span>
                    </label>
                    <input name="staff_email" id="staff_email"
                           type="email" class="form-control"
                           placeholder="Enter Email Address" required>

            </div>

            <hr class="mt-4 mb-3">

            <div>
                <button type="submit" name="create" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Create
                </button>

                <button type="reset" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Clear
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Customer List Card -->
<div class="card shadow-sm" id="staffListCard">
    <div class="card-body">

        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table text-primary me-2"></i>
                    Staff List
                </h5>
                <small class="text-muted">View and manage all staff members</small>
            </div>

            <div class="col-auto">
                <span class="badge bg-success">Total: <?= count($staffs ?? []) ?> items</span>
            </div>
        </div>

        <hr>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Staff ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>

               <tbody>
                <?php if (!empty($staffs)): ?>
                    <?php foreach ($staffs as $staff): ?>
                        <tr>
                            <td><?= htmlspecialchars($staff['fld_staff_num']) ?></td>
                            <td><?= htmlspecialchars($staff['fld_staff_name']) ?></td>
                            <td><?= htmlspecialchars($staff['fld_staff_phone']) ?></td>
                            <td><?= htmlspecialchars($staff['fld_staff_email']) ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>staffcontroller/edit/<?= htmlspecialchars($staff['fld_staff_num']) ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= BASE_URL ?>staffcontroller/delete/<?= htmlspecialchars($staff['fld_staff_num']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete?');">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">No staff found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
            </table>
        </div>

    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
