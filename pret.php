<?php
$conn = new mysqli("localhost", "root", "sehil123dz", "bibliothèque");


$sql = "SELECT pret.*, abonne.Nom, abonne.Prenom, livre.Titre 
        FROM pret 
        JOIN abonne ON pret.Code_abonne = abonne.Code
        JOIN livre ON pret.Cote = livre.Cote";
$result = $conn->query($sql);

if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM pret WHERE Code=$id");
    header("Location: pret.php");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Prêts</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f4f7f6; font-family: sans-serif; padding: 40px; }
        .table-container { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; background: #f8f9fa; color: #b8962d; border-bottom: 2px solid #eee; }
        td { padding: 15px; border-bottom: 1px solid #eee; }
        .add-btn { position: fixed; bottom: 30px; right: 30px; background: #d4af37; color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; justify-content: center; align-items: center; text-decoration: none; font-size: 24px; box-shadow: 0 5px 15px rgba(212,175,55,0.4); }
    </style>
</head>
<body>
    <h2 style="text-align: center; color: #333;">📖 Gestion des Prêts</h2>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Livre</th>
                    <th>Emprunteur (Nom & Prénom)</th>
                    <th>Date Sortie</th>
                    <th>Date Retour</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><strong><?php echo $row['Titre']; ?></strong></td>
                    <td><?php echo $row['Nom'] . " " . $row['Prenom']; ?></td>
                    <td><?php echo $row['Date_pret']; ?></td>
                    <td><?php echo $row['Date_retour']; ?></td>
                    <td>
                        <a href="prets.php?delete=<?php echo $row['Code']; ?>" style="color: #ff4d4d;" onclick="return confirm('Supprimer ?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <a href="add_pret.php" class="add-btn"><i class="fas fa-plus"></i></a>
</body>
</html>