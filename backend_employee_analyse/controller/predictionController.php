<?php

include "model/prediction.php";

class predictionController {

    private $predictionModel;
    private $performanceModel;

    public function __construct() {
        $this->predictionModel  = new prediction();
        $this->performanceModel = new PerformanceModel();
    }

    public function get($user_id) {
        $prediction = $this->predictionModel->getByuser($user_id);

        http_response_code(200);

        if (empty($prediction)) {
            echo json_encode(["status" => 200, "data" => "empty"]);
        } else {
            echo json_encode(["status" => 200, "data" => $prediction]);
        }
    }

    public function expected_future($user_id) {
        $year  = (int)date('Y');
        $month = (int)date('m');

        $performance = $this->performanceModel->calculateAndSave($user_id, $year, $month);
        $score = $performance['score'];

        if ($score < 50) {
            $risk    = "high";
            $message = "risk of future absenteeism";
        } elseif ($score < 75) {
            $risk    = "medium";
            $message = "needs attention";
        } else {
            $risk    = "low";
            $message = "stable employee";
        }

        $this->predictionModel->create_prediction($user_id, $risk, $message);

        echo json_encode([
            "score"   => $score,
            "risk"    => $risk,
            "message" => $message
        ]);
    }
}
?>