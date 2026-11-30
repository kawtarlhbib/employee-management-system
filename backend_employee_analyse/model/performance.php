<?php
require_once "connecte/connecte.php";

class PerformanceModel {

    public function calculateAndSave($user_id, $year, $month) {
        $icon = connectdatabase();

        // Attendance
        $stmt = $icon->prepare("
            SELECT status FROM attendance
            WHERE user_id = :uid AND YEAR(date) = :year AND MONTH(date) = :month
        ");
        $stmt->execute([':uid' => $user_id, ':year' => $year, ':month' => $month]);
        $attendance = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $total_days = count($attendance);
        $present_count = $late_count = $absent_count = 0;

        foreach ($attendance as $row) {
            $s = strtolower($row['status']);
            if ($s === 'present')                        $present_count++;
            elseif ($s === 'late')                       { $present_count++; $late_count++; }
            elseif ($s === 'absent') $absent_count++;
        }

        $attendance_rate = $total_days > 0
            ? round(($present_count / $total_days) * 100, 2) : 0;

        // 2. Tasks
        $stmt2 = $icon->prepare("
            SELECT status, deadline FROM tasks
            WHERE user_id = :uid AND YEAR(deadline) = :year AND MONTH(deadline) = :month
        ");
        $stmt2->execute([':uid' => $user_id, ':year' => $year, ':month' => $month]);
        $tasks = $stmt2->fetchAll(PDO::FETCH_ASSOC);

        $tasks_total = count($tasks);
        $tasks_done = $tasks_delayed = 0;
        $now = date('Y-m-d');

        foreach ($tasks as $t) {
            if ($t['status'] === 'done') $tasks_done++;
            elseif ($t['deadline'] < $now) $tasks_delayed++;
        }

        // 3. Score
        $score = max(0, min(100, 100 - ($absent_count * 10) - ($late_count * 5) - ($tasks_delayed * 3)));

        // 4. Risk
        if      ($score >= 75) $risk = 'low';
        elseif  ($score >= 50) $risk = 'medium';
        else                   $risk = 'high';

        // 5. Upsert dans table performance
        $upsert = $icon->prepare("
            INSERT INTO performance
                (user_id, year, month, attendance_rate, late_count, absent_count,
                 total_days, tasks_total, tasks_done, tasks_delayed, score, risk_level)
            VALUES
                (:uid, :year, :month, :att_rate, :late, :absent,
                 :total, :tt, :td, :tdel, :score, :risk)
            ON DUPLICATE KEY UPDATE
                attendance_rate = VALUES(attendance_rate),
                late_count      = VALUES(late_count),
                absent_count    = VALUES(absent_count),
                total_days      = VALUES(total_days),
                tasks_total     = VALUES(tasks_total),
                tasks_done      = VALUES(tasks_done),
                tasks_delayed   = VALUES(tasks_delayed),
                score           = VALUES(score),
                risk_level      = VALUES(risk_level),
                created_at      = CURRENT_TIMESTAMP
        ");

        $upsert->execute([
            ':uid'      => $user_id,
            ':year'     => $year,
            ':month'    => $month,
            ':att_rate' => $attendance_rate,
            ':late'     => $late_count,
            ':absent'   => $absent_count,
            ':total'    => $total_days,
            ':tt'       => $tasks_total,
            ':td'       => $tasks_done,
            ':tdel'     => $tasks_delayed,
            ':score'    => $score,
            ':risk'     => $risk,
        ]);

        return [
            'year'            => (int)$year,
            'month'           => (int)$month,
            'attendance_rate' => $attendance_rate,
            'late_count'      => $late_count,
            'absent_count'    => $absent_count,
            'total_days'      => $total_days,
            'tasks_total'     => $tasks_total,
            'tasks_done'      => $tasks_done,
            'tasks_delayed'   => $tasks_delayed,
            'score'           => $score,
            'risk_level'      => $risk,
        ];
    }

    public function getHistory($user_id, $limit = 6) {
        $icon = connectdatabase();
        $stmt = $icon->prepare("
            SELECT year, month, attendance_rate, late_count, absent_count,
                   total_days, tasks_total, tasks_done, tasks_delayed, score, risk_level, created_at
            FROM performance
            WHERE user_id = :uid
            ORDER BY year DESC, month DESC
            LIMIT :lim
        ");
        $stmt->bindValue(':uid', $user_id, PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limit,   PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMonth($user_id, $year, $month) {
        $icon = connectdatabase();
        $stmt = $icon->prepare("
            SELECT * FROM performance
            WHERE user_id = :uid AND year = :year AND month = :month
        ");
        $stmt->execute([':uid' => $user_id, ':year' => $year, ':month' => $month]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function calculateAllEmployees($year, $month) {
        $icon = connectdatabase();
        $stmt = $icon->prepare("SELECT id FROM users WHERE role = 'employee'");
        $stmt->execute();
        $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $results = [];
        foreach ($employees as $emp) {
            $results[$emp['id']] = $this->calculateAndSave($emp['id'], $year, $month);
        }
        return $results;
    }
}
?>