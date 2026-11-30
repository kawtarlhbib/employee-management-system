<?php


require_once "model/attendance.php";


class attendanceController {
   

    private $attendanceModel;

    public function __construct() {
        $this->attendanceModel = new attendance();
    }

    public function get($user_id) {
        $attendance = $this->attendanceModel->  getByuser($user_id);

        http_response_code(200);

        if (empty($attendance)) {
            echo json_encode(["status" => 200, "data" => "empty"]);
        } else {
            echo json_encode(["status" => 200, "data" => $attendance]);
        }
    }
    //check if user login or no 

    public function checkIn() {
    if (!isset($_SESSION['user'])) {
        return;
    }

    $user_id = $_SESSION['user']['id'];
    $date    = date("Y-m-d");
    $time    = date("H:i:s");

    // Vérifier AVANT d'insérer
    $exists = $this->attendanceModel->existsToday($user_id, $date);
    if ($exists) {
        return;
    }

    $status = ($time > "09:00:00") ? "late" : "present";

    $this->attendanceModel->create($user_id, $date, $status, $time);
}
public function loadAttendance($user_id){
      $result = $this->attendanceModel->  getByuser($user_id);
      echo json_encode($result);

}
}
?>