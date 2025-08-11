<?php

    // On inclut le fichier qui contient la fonction
    require_once 'config/database.php';

    // On se connecte à la base
    $pdo = dbConnexion();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        // définir les variables, et récuperer les données entrées
        $titleTask = htmlspecialchars(trim($_POST["title-task"]?? ""));
        $descriptionTask = htmlspecialchars(trim($_POST["description-task"]?? ""));
        $status = htmlspecialchars(trim($_POST["status"]?? ""));
        $priority = htmlspecialchars(trim($_POST["priority"]?? ""));
        $dueDate = $_POST["due-date"] ?? null;

        if (!empty($titleTask)) {

            // inserer des donnees / CREATE
            $sql = "
            INSERT INTO tasks (title, description, `status`, priority, due_date, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, NOW(), NOW())
            "; // NOW() fonction qui renvoye la date de maintenant.

            $inserttask = $pdo->prepare($sql);

            if (!$inserttask -> execute([
                $titleTask,
                $descriptionTask,
                $status,
                $priority,
                $dueDate
            ])) {
                echo "✅ Insertion réussie";
            } else {
                $errorInfo = $inserttask->errorInfo();
                echo "❌ Erreur SQL : " . $errorInfo[2];
            }
        
        }

    }

    // On récuperes les données (tâches) dans la bdd pour les afficher

    $sql = "
    SELECT * 
    FROM tasks 
    ORDER BY created_at DESC";
    $stmt = $pdo->query($sql);
    $tasks = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="asset/style/style.css?v=1.0">
</head>
<body>
    <header><?php include "include/header.php" ?></header>
    <main class="main-site">

        <form action="" method="POST" class="enter-tasks">
            <input type="text" name="title-task" id="title-task" placeholder="Tâche" class="enter-intem">
            <input type="text" name="description-task" id="description-task" placeholder="déscription" class="enter-intem">
            <select name="status" id="status" class="enter-intem">
                <option value="à faire">à faire</option>
                <option value="en courss">en cours</option>
                <option value="terminée">terminée</option>
            </select>
            <select name="priority" id="priority" class="enter-intem">
                <option value="haute">haute</option>
                <option value="moyenne">moyenne</option>
                <option value="basse">basse</option>
            </select>
            <input type="date" name="due-date" id="due-date" class="enter-intem">
            <input type="submit" value="Ajouté" class="enter-intem">
        </form>


        <section class="section-tasks">
            <!-- Liste des tâches -->
            <h2 class="title-list">Mes tâches</h2>
            <ul class="task-list">
                <?php foreach ($tasks as $task): ?>
                    <li class="task-intem">
                        <h3 class="title-intem"><?= htmlspecialchars($task['title']) ?></h3>
                        <!-- <span class="description-intem"><?= htmlspecialchars($task['description']) ?></span>   -->
                        <span class="status-intem"><?= htmlspecialchars($task['status']) ?></span>
                        <span class="priority-intem"><?= htmlspecialchars($task['priority']) ?></span>
                        <span class="due_date-intem">Échéance : <?= htmlspecialchars($task['due_date']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

    </main>
    <footer class="footer-site"><?php include "include/footer.php" ?></footer>
</body>
</html>