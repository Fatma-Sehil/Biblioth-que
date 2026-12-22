<?php
$conn = new mysqli("localhost", "root", "sehil123dz", "bibliothèque");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $conn->real_escape_string($_POST['Nom']);
    $prenom = $conn->real_escape_string($_POST['Prenom']);
    $adr = $conn->real_escape_string($_POST['Adresse']);
    $tel = $conn->real_escape_string($_POST['Tel']);
    $user = $conn->real_escape_string($_POST['username']);
    
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO abonne (Nom, Prenom, Adresse, Tel, username, password) 
            VALUES ('$nom', '$prenom', '$adr', '$tel', '$user', '$pass')";
    
    if($conn->query($sql)) {
        header("Location: abonne.php");
        exit();
    } else {
        echo "Erreur: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Abonné</title>
    <link rel="stylesheet" href="books.css">
    <style>
        body { background: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; font-family: sans-serif; }
        .form-container { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 400px; }
        h2 { color: #b8962d; text-align: center; }
        input { width: 100%; padding: 12px; margin: 8px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 15px; background: #d4af37; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Nouveau Membre</h2>
        <form method="POST">
            <input type="text" name="Nom" placeholder="Nom" required>
            <input type="text" name="Prenom" placeholder="Prénom" required>
            <input type="text" name="Adresse" placeholder="Adresse" required>
            <input type="text" name="Tel" placeholder="Téléphone" required>
            <hr>
            <input type="text" name="username" placeholder="Nom d'utilisateur (Username)" required>
            <input type="password" name="password" placeholder="Mot de passe" required>
            <button type="submit">S'inscrire</button>
        </form>
    </div>
</body>
</html>