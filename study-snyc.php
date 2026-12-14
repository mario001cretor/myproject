<?php 
require 'test_db.php';
header('Content-Type: application/json');
//...users section
$sql = "SELECT id, name FROM users";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "id: " . $row["id"]. " - Name: " . $row["name"]."<br>";
        }
} else { 
    echo "error: 0 results";
}
//...password section
$sql = "SELECT password FROM users";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "password: " . $row["password"]."<br>";
        }
} else { 
    echo "error: 0 results";
}
//...task section
$sql = "SELECT * FROM tasks";
$result = $conn->query($sql);
$input_type = array("text","PDF","image","zip","docx");
function getTaskName($task_name) {
    return $task_name;
}  
echo getTaskName($task_name);
//...priority section
$sql = "SELECT priority FROM tasks";
$result = $conn->query($sql);
$input_type = array("text","low","medium","high");
function getTaskType($task_type) {
    return $task_type;
}
echo getTaskType($task_type);
//...dates section
$sql = "SELECT due_date FROM tasks";
$result = $conn->query($sql);
$input_type = array("text","date",);
function getDueDate($due_date) {
    return $due_date;
}
echo getDueDate($due_date);
//...status section
$sql = "SELECT status FROM tasks";
$result = $conn->query($sql);
$input_type = array("text","completed","incomplete",);
function getstatus($status) {
    return $status;
}
echo getstatus($status);
//...send them to javascript as json
echo json_encode([
    'users' => $result->fetch_all(MYSQLI_ASSOC),
    'passwords' => $result->fetch_all(MYSQLI_ASSOC),
    'tasks' => $result->fetch_all(MYSQLI_ASSOC),
    'start_dates' => $result->fetch_all(MYSQLI_ASSOC),
    'due_dates' => $result->fetch_all(MYSQLI_ASSOC),
    'statuses' => $result->fetch_all(MYSQLI_ASSOC)
]);
?> 