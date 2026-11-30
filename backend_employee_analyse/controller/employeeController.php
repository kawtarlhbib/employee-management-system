<?php

include "model/employee.php";

class employeeController {

    private $employeeModel;

    public function __construct() {
        $this->employeeModel = new employee();
    }

    public function getAllemployees() {
        $employee = $this->employeeModel->getALL();

        http_response_code(200);

        if (empty($employee)) {
            echo json_encode(["status" => 200, "data" => "empty"]);
        } else {
            echo json_encode(["status" => 200, "data" => $employee]);
        }
    }

    public function create_employees($data) {
        if (
            !$data ||
            !isset($data->user_id) ||
            !isset($data->position) ||
            !isset($data->salary) ||
            !isset($data->hire_date)
            
        ) {
            echo json_encode(["error" => "Missing fields"]);
            return;
        }

        

        $this->employeeModel->create(
            $data->user_id, 
            $data->position,           
            $data->salary,
            $data->hire_date
        );

        http_response_code(201);
        echo json_encode(["status" => 201, "message" => "employee created"]);
    }

    public function update_employees($id,$position, $salary ) {

        

        $this->employeeModel->update($id, $position, $salary );

        echo json_encode([
            "status" => 200,
            "message" => "employee updated"
        ]);
    }

    public function remove_employees($id) {
        $this->employeeModel->remove($id);

        echo json_encode([
            "status" => 200,
            "message" => "employee deleted"
        ]);
    }
}
?>