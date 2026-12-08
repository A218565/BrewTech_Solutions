
<?php
ob_start();
?>

<style>
/* page background */
body { background-color: #f6efd2; }

/* heading card */
.border-primary { border-color: #1c2a48 !important; }

/* font for both cards */
#customerFormCard,
#customerListCard { font-family: 'Poppins', sans-serif; }

#customerFormCard h5,
#customerListCard h5 { color: #1c2a48; font-weight: 600; }
#customerFormCard .bi-pencil-square,
#customerListCard .bi-table { color: #1c2a48 !important; }

/* form */
#customerFormCard .form-label { color: #1c2a48; font-weight: 500; }
#customerFormCard .form-control,
#customerFormCard .form-select {
    font-family: 'Poppins', sans-serif;
    border-color: #1c2a48;
}
#customerFormCard .form-control:focus,
#customerFormCard .form-select:focus {
    border-color: #1c2a48;
    box-shadow: 0 0 0 .2rem rgba(28, 42, 72, .25);
}
#customerFormCard .btn-primary,
#customerFormCard .badge.bg-primary {
    background-color: #1c2a48 !important;
    border-color: #1c2a48;
}
#customerFormCard .btn-primary:hover {
    background-color: #061536 !important;
    border-color: #061536;
}

/* list table */
#customerListCard .table-dark {
    --bs-table-bg: #1c2a48;
    --bs-table-border-color: #1c2a48;
}
#customerListCard .table td,
#customerListCard .table th { font-family: 'Poppins', sans-serif; }
</style>

<!-- Page Heading Card -->
<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Customers</h2>
        <p class="text-muted mb-0">Manage and track all your customers</p>
    </div>
</div>

<!-- Customer Form Card -->
<div class="card shadow-sm mb-4" id="customerFormCard">
    <div class="card-body">

        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    Customer Form
                </h5>
                <small class="text-muted">Fill in the details of a customer</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>

        <hr>

        <form action="" method="post" class="needs-validation" novalidate>
            <div class="row g-3">

                <div class="col-md-4">
                    <label for="customer_id" class="form-label">
                        Customer ID <span class="text-danger">*</span>
                    </label>
                    <input name="customer_num" id="customer_num"
                           type="text" class="form-control"
                           placeholder="Enter Customer ID" required>
                </div>

                <div class="col-md-4">
                    <label for="customer_name" class="form-label">
                        Name <span class="text-danger">*</span>
                    </label>
                    <input name="customer_name" id="customer_name"
                           type="text" class="form-control"
                           placeholder="Enter Customer Name" required>
                </div>

                <div class="col-md-4">
                    <label for="customer_gender" class="form-label">
                        Gender <span class="text-danger">*</span>
                    </label>
                    <select name="customer_gender" id="customer_gender" class="form-select" required>
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="customer_phone" class="form-label">
                        Phone Number
                    </label>
                    <input name="customer_phone" id="customer_phone"
                           type="text" class="form-control"
                           placeholder="Enter Phone Number" required>
                </div>

                <div class="col-md-8">
                    <label for="register_date" class="form-label">
                        Register Date <span class="text-danger">*</span>
                    </label>
                    <input name="register_date" id="register_date"
                           type="date" class="form-control"
                           placeholder="Select Register Date" required>
                </div>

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
<div class="card shadow-sm" id="customerListCard">
    <div class="card-body">

        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table text-primary me-2"></i>
                    Customer List
                </h5>
                <small class="text-muted">View and manage all customers</small>
            </div>

            <div class="col-auto">
                <span class="badge bg-success">Total: <?= count($customers ?? []) ?> items</span>
            </div>
        </div>

        <hr>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Customer ID</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>Register Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (!empty($customers)): ?>
                    <?php foreach ($customers as $customer): ?>
                        <tr>
                            <td><?= htmlspecialchars($customer['fld_customer_num']) ?></td>
                            <td><?= htmlspecialchars($customer['fld_customer_name']) ?></td>
                            <td><?= htmlspecialchars($customer['fld_customer_gender']) ?></td>
                            <td><?= htmlspecialchars($customer['fld_customer_phone']) ?></td>
                            <td><?= htmlspecialchars($customer['fld_customer_register_date']) ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>customercontroller/edit/<?= htmlspecialchars($customer['fld_customer_num']) ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= BASE_URL ?>customercontroller/delete/<?= htmlspecialchars($customer['fld_customer_num']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete?');">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">No customers found</td>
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
