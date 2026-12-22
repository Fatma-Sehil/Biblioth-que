<?php

$conn = new mysqli("localhost", "root", "sehil123dz", "bibliothèque");


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Titre = $conn->real_escape_string($_POST['Titre']);
    $Auteur = $conn->real_escape_string($_POST['Auteur']);
    $Annee = $_POST['Annee'];
    $image = $conn->real_escape_string($_POST['image']);
    $Cote = $conn ->real_escape_string($_POST['Cote']);
    
    if(!empty($Titre) && !empty($Annee)) {
        $conn->query("INSERT INTO livre (Titre, Auteur, Annee, image,Cote ) 
                      VALUES ('$Titre','$Auteur','$Annee','$image','$Cote')");
        
        header("Location: livres.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Livre - Bibliothèque</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f4f7f6; 
            color: #333; 
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .form-container {
            background: #ffffff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            border: 1px solid #e0e0e0;
            width: 400px;
            text-align: center;
        }
        h2 { margin-bottom: 30px; letter-spacing: 1px; }
        .input-group { margin-bottom: 20px; text-align: left; }
        label { display: block; margin-bottom: 5px; color: #666; font-size: 0.9rem; }
        input {
            width: 100%;
            padding: 12px;
            background: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 8px;
            color: #333;
            box-sizing: border-box;
            transition: 0.3s;
        }
        input:focus { border-color: #d4af37; outline: none; box-shadow: 0 0 8px rgba(212, 175, 55, 0.2); }
        button {
            width: 100%;
            padding: 15px;
            background: #d4af37;
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: bold;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }
        button:hover { background: #b8962d; transform: translateY(-2px); }
        .back-link { display: block; margin-top: 20px; color: #999; text-decoration: none; transition: 0.3s; }
        .back-link:hover { color: #b8962d; }
    </style>
</head>
<body>

<div class="form-container">
    <h2><i class="fas fa-plus-circle"></i> Ajouter au Catalogue</h2>
    
    <form action="add.php" method="POST">
        <div class="input-group">
            <label>Titre du livre</label>
            <input type="text" name="Titre" placeholder="Ex: Clean Code" required>
        </div>
        <div class="input-group">
            <label>Nom de l'auteur</label>
            <input type="text" name="Auteur" placeholder="Ex: Robert C. Martin" required>
        </div>
        <div class="input-group">
            <label>Année de publication</label>
            <input type="number" name="Annee" placeholder="Ex: 2008" required>
        </div>
        <div class="input-group">
            <label>Nom de l'image</label>
            <input type="text" name="image" placeholder="Ex: book1.jpg" required>
        </div>
        <div class="input-group">
            <label>Cote du livre</label>
            <input type="text" name="Cote" placeholder="Ex: L001" required>
        </div>
        
        <button type="submit">Ajouter à la bibliothèque</button>
    </form>
    
    <a href="livres.php" class="back-link"><i class="fas fa-arrow-left"></i> Annuler et retourner</a>
</div>

</body>
</html>