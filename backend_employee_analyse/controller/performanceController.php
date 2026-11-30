<?php 

require_once "model/performance.php";
require_once "model/attendance.php";
require_once "model/task.php";

class PerformanceController {

    private $model;

    public function __construct() {
        $this->model = new PerformanceModel();
    }

    public function calculate() {
        $body = json_decode(file_get_contents('php://input'), true);
        $user_id = isset($body['user_id']) ? (int)$body['user_id'] : 0;
        $year    = isset($body['year'])    ? (int)$body['year']    : (int)date('Y');
        $month   = isset($body['month'])   ? (int)$body['month']   : (int)date('m');

        if (!$user_id) {
            echo json_encode(['status' => 400, 'message' => 'user_id required']);
            return;
        }

        $data = $this->model->calculateAndSave($user_id, $year, $month);
        echo json_encode(['status' => 200, 'data' => $data]);
    }

    public function history() {
        $user_id = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;
        $limit   = isset($_GET['limit'])   ? (int)$_GET['limit']   : 6;

        if (!$user_id) {
            echo json_encode(['status' => 400, 'message' => 'user_id required']);
            return;
        }

        $rows = $this->model->getHistory($user_id, $limit);
        if (empty($rows)) {
            echo json_encode(['status' => 200, 'data' => 'empty']);
            return;
        }
        echo json_encode(['status' => 200, 'data' => $rows]);
    }

    public function month() {
        $user_id = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;
        $year    = isset($_GET['year'])    ? (int)$_GET['year']    : (int)date('Y');
        $month   = isset($_GET['month'])   ? (int)$_GET['month']   : (int)date('m');

        if (!$user_id) {
            echo json_encode(['status' => 400, 'message' => 'user_id required']);
            return;
        }

        $isCurrentMonth = ((int)date('Y') === $year && (int)date('m') === $month);

        if ($isCurrentMonth) {
            // Always recompute the current month live so the score reflects
            // the latest attendance/task data instead of a stale cached row.
            $row = $this->model->calculateAndSave($user_id, $year, $month);
        } else {
            // Past months are closed/finalized, safe to read from cache.
            $row = $this->model->getMonth($user_id, $year, $month);
            if (!$row) {
                $row = $this->model->calculateAndSave($user_id, $year, $month);
            }
        }

        echo json_encode(['status' => 200, 'data' => $row]);
    }

    public function calculateAll() {
        $body  = json_decode(file_get_contents('php://input'), true);
        $year  = isset($body['year'])  ? (int)$body['year']  : (int)date('Y');
        $month = isset($body['month']) ? (int)$body['month'] : (int)date('m');

        $results = $this->model->calculateAllEmployees($year, $month);
        echo json_encode(['status' => 200, 'data' => $results, 'count' => count($results)]);
    }
}