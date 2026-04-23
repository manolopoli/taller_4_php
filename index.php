<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Tareas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Lista de Tareas</h1>
        
        <form action="add_task.php" method="POST">
            <input type="text" name="task" placeholder="Nueva tarea..." required>
            <button type="submit">Agregar</button>
        </form>

        <ul>
            <?php
            $sql = "SELECT * FROM tasks ORDER BY id DESC";
            $result = mysqli_query($conn, $sql);

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<li>" 
                    . htmlspecialchars($row['task']) . 
                    " <a class='delete-btn' href='delete_task.php?id=" . $row['id'] . "'>Eliminar</a>
                </li>";
            }
            ?>
        </ul>
    </div>
</body>
</html>
