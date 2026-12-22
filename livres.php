<?php

$conn = new mysqli("localhost", "root", "sehil123dz", "bibliothèque");
if($conn->connect_error){
    die("Erreur de connection");
}


$search = "";
if(isset($_GET['search'])){
    $search = $conn->real_escape_string($_GET['search']);
    $result = $conn->query("SELECT * FROM livre WHERE Titre LIKE '%$search%'");
} else {
    $result = $conn->query("SELECT * FROM livre");
}


if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM livre WHERE Id=$id");
    header("Location: livres.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bibliothèque - Afficher les livres</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="books.css"> 
</head>
<body>

    <h2 class="title">📚 Bibliothèque Numérique</h2>

    <form method="GET" class="search-bar">
        <input type="text" name="search" placeholder=" Rechercher le titre du livre..." value="<?php echo $search; ?>">
        <button type="submit"><i class="fas fa-search"></i></button>
    </form>

    <div class="books-grid">
        <?php
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                ?>
                <div class='book-card'>
                    <a href='livres.php?delete=<?php echo $row['Id']; ?>' class='delete-icon' onclick='return confirm("Es-tu sur ?")'>
                        <i class='fas fa-trash-alt'></i>
                    </a>
                    
                    <img src='images/<?php echo $row['image']; ?>' alt='Book Cover'>
                    
                    <div class='book-info'>
                        <h3><?php echo $row['Titre']; ?></h3>
                        <p><i class='fas fa-user'></i> <?php echo $row['Auteur']; ?></p>
                        <span><?php echo $row['Annee']; ?></span>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p style='text-align:center;'> Il n'y a actuellement aucun livre.</p>";
        }
        ?>
    </div>

    <a href="add.php" class="add-btn-fixed" title="Ajouter un nouveau livre">
        <i class="fas fa-plus"></i>
    </a>

</body>
</html>