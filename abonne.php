<?php
$conn = new mysqli("localhost", "root", "sehil123dz", "bibliothèque");


$search = "";
if(isset($_GET['search'])){
    $search = $conn->real_escape_string($_GET['search']);
    $result = $conn->query("SELECT * FROM abonne WHERE Nom LIKE '%$search%' OR Prenom LIKE '%$search%'");
} else {
    $result = $conn->query("SELECT * FROM abonne");
}


if(isset($_GET['delete']) && !empty($_GET['delete'])){
    $id = intval($_GET['delete']); 
    $sql = "DELETE FROM abonne WHERE Code=$id"; 
    if($conn->query($sql)){
        header("Location: abonne.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Abonnés</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="books.css"> <style>
        .table-container { max-width: 1000px; margin: auto; padding: 20px; background: white; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #f8f9fa; color: #b8962d; padding: 15px; text-align: left; border-bottom: 2px solid #eee; }
        td { padding: 15px; border-bottom: 1px solid #eee; color: #555; }
        tr:hover { background: #fcfcfc; }
        .action-btns a { margin: 0 5px; text-decoration: none; }
        .delete-btn { color: #ff4d4d; }
    </style>
</head>
<body>

    <h2 class="title">👥 Gestion des Abonnés</h2>

    <form method="GET" class="search-bar">
        <input type="text" name="search" placeholder="Rechercher un abonné..." value="<?php echo $search; ?>">
        <button type="submit"><i class="fas fa-search"></i></button>
    </form>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Adresse</th>
                    <th>Téléphone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>#<?php echo $row['Code']; ?></td>
                    <td><?php echo $row['Nom']; ?></td>
                    <td><?php echo $row['Prenom']; ?></td>
                    <td><?php echo $row['Adresse']; ?></td>
                    <td><?php echo $row['Tel']; ?></td>
                    <td class="action-btns">
                        <a href="abonne.php?delete=<?php echo $row['Code']; ?>" class="delete-btn" onclick="return confirm('Supprimer cet abonné ?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <a href="add_abonne.php" class="add-btn-fixed">
        <i class="fas fa-user-plus"></i>
    </a>

</body>
</html>