<?php
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function nextJobNo($conn) {
    $year = date('Y');
    $prefix = "JO-$year-";
    $stmt = $conn->prepare("SELECT job_no FROM pending_works WHERE job_no LIKE CONCAT(?, '%') ORDER BY id DESC LIMIT 1");
    $stmt->bind_param('s', $prefix);
    $stmt->execute();
    $result = $stmt->get_result();
    $next = 1;
    if ($row = $result->fetch_assoc()) {
        $last = (int)substr($row['job_no'], -4);
        $next = $last + 1;
    }
    return $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);
}

function badgeClass($status) {
    return match($status) {
        'Pending' => 'badge pending',
        'In Progress' => 'badge progress',
        'Completed' => 'badge completed',
        'Cancelled' => 'badge cancelled',
        default => 'badge'
    };
}

function priorityClass($priority) {
    return match($priority) {
        'Low' => 'priority low',
        'Medium' => 'priority medium',
        'High' => 'priority high',
        'Urgent' => 'priority urgent',
        default => 'priority'
    };
}
?>
