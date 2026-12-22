<?php
$conn = new mysqli("localhost", "root", "sehil123dz", "bibliothèque");

$livres_res = $conn->query("SELECT Cote, Titre FROM livre");
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Cote = $_POST['Cote'];
    $user_input = $conn->real_escape_string($_POST['username']);
    $pass_input = $_POST['password'];
    $D_retour = $_POST['Date_retour'];

    
    $res = $conn->query("SELECT * FROM abonne WHERE username = '$user_input'");
    
    if ($res->num_rows > 0) {
        $user_data = $res->fetch_assoc();
    
        if (password_verify($pass_input, $user_data['password'])) {
            $Code_abonne = $user_data['Code'];
            $date_now = date('Y-m-d');
            
            $conn->query("INSERT INTO pret (Cote, Code_abonne, Date_pret, Date_retour) 
                          VALUES ('$Cote', '$Code_abonne', '$date_now', '$D_retour')");
            header("Location: pret.php");
            exit();
        } else {
            $error = "Mot de passe incorrect !";
        }
    } else {
        $error = "Utilisateur non trouvé. <a href='add_abonne.php'>Inscrivez-vous ici</a>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvel Emprunt</title>
    <style>
        body { background: #f4f7f6; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .box { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 450px; }
        h2 { color: #b8962d; text-align: center; }
        select, input { width: 100%; padding: 12px; margin: 10px 0; border-radius: 8px; border: 1px solid #ddd; box-sizing: border-box; }
        .err { color: #b91c1c; background: #fee2e2; padding: 10px; border-radius: 8px; margin-bottom: 10px; font-size: 0.9rem; }
        button { width: 100%; padding: 15px; background: #d4af37; color: white; border: none; border-radius: 8px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Emprunter un livre</h2>
        <?php if($error != "") echo "<div class='err'>$error</div>"; ?>
        <form method="POST">
            <select name="Cote" required>
                <option value="">-- Choisir le livre --</option>
                <?php while($l = $livres_res->fetch_assoc()) echo "<option value='".$l['Cote']."'>".$l['Titre']."</option>"; ?>
            </select>
            <input type="text" name="username" placeholder="Votre Username" required>
            <input type="password" name="password" placeholder="Votre Mot de passe" required>
            <label>Date de retour prévue :</label>
            <input type="date" name="Date_retour" required>
            <button type="submit">Valider l'emprunt</button>
        </form>
    </div>
</body>
</html>