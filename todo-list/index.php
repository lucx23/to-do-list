<?php
    require_once 'database/conn.php';

    $tasks = [];

    $sql = $pdo ->query("SELECT * FROM task ORDER by id ASC");

    if($sql -> rowCount() > 0){
        $tasks = $sql -> fetchAll(PDO::FETCH_ASSOC);
    }
?><!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To Do List</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css">
    <link rel="stylesheet" href="./src/styles/style.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body>
    <div id="to_do">
        <h1>Things To Do</h1>

        <form class="to-do-form" action="actions/create.php" method="POST">
            <input type="text" name="description" placeholder="Write your task here" required>
            <button type="submit" class="form-button"><i class="fa-solid fa-plus"></i></button>
        </form>
        <div id="tasks">
            <?php foreach ($tasks as $task): ?>
                <div class="task">
                    <input 
                        type="checkbox" 
                        name="progress" 
                        class="progress <?= $task['completed'] ? 'done' : '' ?>" 
                        data-task-id="<?= $task['id'] ?>"
                        <?= $task['completed'] ? 'checked' : '' ?>
                    >

                    <p class="task-description">
                        <?= $task['description'] ?>
                    </p>


                    <div class="task-actions">
                        <a class="action-button edit-button"><i class="fa-regular fa-pen-to-square"></i></a>
                        <a href="actions/delete.php?id=<?= $task['id'] ?>" class="action-button delete-button"><i class="fa-regular fa-trash-can"></i></a>
                    </div>

                    <form class="to-do-form edit-task hidden" action="actions/update.php" method="POST">
                        <input type="text" class="hidden" name="id" value="<?= $task['id'] ?>">
                        <input type="text" name="description" placeholder="Edit your task here" value="<?= $task['description'] ?>" required>
                        <button type="submit" class="form-button confirm-button"><i class="fa-solid fa-check"></i></button>
                    </form>
                </div>

                <?php endforeach; ?>
        </div>
    </div> 

    <script src="src/javascript/script.js"></script>
</body>
</html>