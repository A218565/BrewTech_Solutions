<?php

class StaffController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("staffmodel");
    }

    // List all staff
    public function index() {
        $records = $this->model->readAll();
        $this->view("staffs", ["staffs" => $records]);
    }

    // Create a new staff member
    public function save() {
        $data = $_POST;
        $this->model->create($data);

        $this->index();
    }

    // Pre-fill the form for editing
    public function edit($id) {
        $astaff = $this->model->readById($id);

        if (!$astaff) {
            exit;
        }

        $this->view("staffs", [
            "astaff" => $astaff,
            "staffs" => $this->model->readAll()
        ]);
    }

    // Save the edits
    public function update() {
        $data = $_POST;
        $this->model->update($data);

        $this->index();
    }

    // Delete a staff member
    public function delete($id) {
        $astaff = $this->model->readById($id);
        if (!$astaff) {
            exit;
        }

        $this->model->delete($id);
        $this->index();
    }
}

?>