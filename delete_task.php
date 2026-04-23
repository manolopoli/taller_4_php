include 'db.php';
<?php
    include 'db.php';

    if (isset($_POST['task'])) {
        $task = mysqli_real_escape_string($conn, $_POST['task']);
    
    if (!empty($task)) {
        $sql = "INSERT INTO tasks (task) VALUES ('$task')";
        if (mysqli_query($conn, $sql)) {
            header("Location: index.php"); // Regresa al inicio
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>
