<?php

include "model/users.php";

class usersController {

    private $userModel;

    public function __construct() {
        $this->userModel = new users();
    }

    public function getAll() {
        $users = $this->userModel->getALLusers();

        http_response_code(200);

        if (empty($users)) {
            echo json_encode(["status" => 200, "data" => "empty"]);
        } else {
            echo json_encode(["status" => 200, "data" => $users]);
        }
    }

    public function create($data) {
        if (
            !$data ||
            !isset($data->name) ||
            !isset($data->email) ||
            !isset($data->password) ||
            !isset($data->role) 
           
        ) {
            echo json_encode(["error" => "Missing fields"]);
            return;
        }

      

        $this->userModel->creatuser(
            $data->name,
            $data->email,
           $data->password,
            $data->role
        
        );

        http_response_code(201);
        echo json_encode(["status" => 201, "message" => "user created"]);
    }

    public function update($id, $name, $email, $password, $role) {

        $password = password_hash($password, PASSWORD_DEFAULT);

        $this->userModel->updatuser($id, $name, $email, $password, $role);

        echo json_encode([
            "status" => 200,
            "message" => "user updated"
        ]);
    }

    public function remove($id) {
        $this->userModel->removuser($id);

        echo json_encode([
            "status" => 200,
            "message" => "user deleted"
        ]);
    }
// usersController.php

public function login($data){

    // validation
    if(
        !$data ||
        !isset($data->email) ||
        !isset($data->password)
    ){

        echo json_encode([
            "status"=>400,
            "error"=>"missing fields"
        ]);

        return;
    }

    $email = $data->email;
    $password = $data->password;

    // get user by email
    $result = $this->userModel->login($email);

    // user not found
    if(!$result){

        echo json_encode([
            "status"=>401,
            "error"=>"user not found"
        ]);

        return;
    }

    // verify password
   if (password_verify($password, $result['password'])) {

    $_SESSION['user'] = [
        "id"    => $result['id'],
        "name"  => $result['name'],
        "email" => $result['email'],
        "role"  => $result['role']
    ];

    // Attendance automatique au login
    
    $attCtrl = new attendanceController();
    $attCtrl->checkIn();

    echo json_encode([
        "status"  => 200,
        "message" => "login success",
        "user"    => $_SESSION['user']
    ]);


}
}
}
?>