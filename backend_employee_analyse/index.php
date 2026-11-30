<?php
session_start();
// CORS headers
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

include "controller/attendanceController.php";
include "controller/employeeController.php";
include "controller/usersController.php";
include "controller/leaveController.php";
include "controller/performanceController.php";
include "controller/predictionController.php";
include "controller/taskController.php";
$url = $_GET['url']??'';
$url =explode('/',$url);
$resource = $url[0] ?? null;
$action  = $url[1] ?? null;
$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents("php://input"));

// ADD THIS TEMPORARILY
error_log(print_r($data, true));
file_put_contents("debug.txt", file_get_contents("php://input"));
// attendance 
if($resource == "attendance"){

$controller = new attendanceController();
if($action == "checkin"){
    $controller->checkIn();
}
elseif($action == "get"){
    $controller->get($_GET['user_id']);
}
}
elseif($resource == "users"){
    $controller = new usersController();

    if($method == "GET" && $action == "getAll"){
        $controller->getAll();
    }
    elseif($method == "POST" && $action == "create"){
        $controller->create($data);
    }
    elseif($method == "PUT" && $action == "update"){
        $controller->update($_GET['id'], $data->name, $data->email, $data->password, $data->role);
    }
    elseif($method == "DELETE" && $action == "delete"){
        $controller->remove($_GET['id']);
    }
    elseif($method == "POST" && $action == "login"){
        $controller->login($data);
    }

}
elseif($resource == "employee"){
    $controller = new employeeController();
    if($method == "GET" && $action == "getAll"){    
        $controller->getAllemployees();
    }
    elseif($method == "POST" && $action == "create"){
        $controller->create_employees($data);
    }
    elseif($method == "PUT" && $action == "update"){
        $controller->update_employees($_GET['id'],$data->position,$data->salary);
    }
    elseif($method == "DELETE" && $action == "delete"){
        $controller->remove_employees($_GET['id']);
    }


}
elseif($resource == "leave") {
    $controller = new leaveController();
    if ($method == "POST" && $action == "create") {
        $controller->create_leave_controller($data);
    } elseif ($method == "PUT" && $action == "update") {
        $controller->update_leave($_GET['id'], $data->status);
    } elseif ($action == "getByEmployee") {
        $controller-> getByemployee($_GET['user_id']);
    } elseif ($action == "getAll") {
        $controller->getAll();
    }elseif ($method == "GET" && $action == "pending") {
    $controller->getPendingLeaves();
}

}
    elseif($resource == "task"){
       $controller = new taskController();
    if($action == "get"){
        $controller->getTaskuser($_GET['user_id']);

    }
    elseif($action == "create"){
        $controller->create_task_controller($data);
    }
    elseif($action == "update"){
        $controller->update_task_controller($_GET['id'],$data->status,$data->title);
    }
   
    }
   elseif ($resource == "performance") {
    // PerformanceController se connecte lui-même à la DB
    $controller = new performanceController();
    if ($action == "calculate") {
        $controller->calculate();
    } elseif ($action == "month") {
        $controller->month();
    } elseif ($action == "history") {
        $controller->history();
    } elseif ($action == "calculateAll") {
        $controller->calculateAll();
    }
    
    }
      elseif($resource == "prediction"){
       $controller = new predictionController();
   
    if($action == "get"){
        $controller->get($_GET['user_id']);
    }
    elseif($action == "expect_future"){
        $controller->expected_future($_GET['id']);
    }
   
    
    }?>