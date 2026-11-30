<?php
require_once "connecte/connecte.php";

class task {

    public function create_task($user_id, $title, $deadline) {
        $icon = connectdatabase();
        $stmt = $icon->prepare("INSERT INTO tasks(user_id, title, deadline) VALUES(?, ?, ?)");
        return $stmt->execute([$user_id, $title, $deadline]);
    }

public function update_task($id, $status, $title = null)
{
    $icon = connectdatabase();

    if ($title !== null) {
        $stmt = $icon->prepare("UPDATE tasks SET status = ?, title = ? WHERE id = ?");
        return $stmt->execute([$status, $title, $id]);
    }

    $stmt = $icon->prepare("UPDATE tasks SET status = ? WHERE id = ?");
    return $stmt->execute([$status, $id]);
}

    public function getuser($user_id) {
        $icon = connectdatabase();
        $stmt = $icon->prepare("SELECT * FROM tasks WHERE user_id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public function countDelayedTasks($user_id) {
        $icon = connectdatabase();
        $stmt = $icon->prepare("SELECT COUNT(*) FROM tasks WHERE user_id = ? AND deadline < CURDATE() AND status != 'done'");
        $stmt->execute([$user_id]);
        return $stmt->fetchColumn();
    }
}
?>