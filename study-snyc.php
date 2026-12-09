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
//...priority 
$questions = "null";
$x = "low"; 
$y = "medium";
$m = "high";
if ($questions <=5) {
    echo $x;     
}
    elseif ($questions >=5 && $questions <=10) {
    echo $y;
}
    elseif ($questions >=10 ) {
        echo $m;
    }
    //...dates section
$sql = "SELECT start_date FROM tasks";
$result = $conn->query($sql);
$input_type = array("text","date",);
function getStartDate($start_date) {
    return $start_date;
}
echo getStartDate($start_date);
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
$s= "not started";
$t= "in progress";
$u= "completed";
if ($status == 0) {
    echo $s;     
}
    elseif ($status == 1) {
    echo $t;
}
    elseif ($status == 2 ) {
        echo $u;
    }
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