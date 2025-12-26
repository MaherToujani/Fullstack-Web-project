<?php
require_once 'includes/header.php'; 
require_once 'includes/db_connect.php'; 

$errors = []; 
$success = ''; 
$nom = $prenom = $email = $cin = $pseudo = ''; 
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $cin = trim($_POST['cin'] ?? '');
    $pseudo = trim($_POST['pseudo'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    if (empty($nom)) $errors[] = "Le nom est requis.";
    if (empty($prenom)) $errors[] = "Le prénom est requis.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'adresse email n'est pas valide.";
    } else {
        $stmt = $dbco->prepare("SELECT id_donateur FROM donateur WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        if ($stmt->fetch()) {
            $errors[] = "Cette adresse email est déjà utilisée.";
        }
    }
    if (!preg_match('/^\d{8}$/', $cin)) {
        $errors[] = "Le CIN doit être composé de 8 chiffres exactement.";
    } else {
        $stmt = $dbco->prepare("SELECT id_donateur FROM donateur WHERE CIN = :cin");
        $stmt->bindParam(':cin', $cin);
        $stmt->execute();
        if ($stmt->fetch()) {
            $errors[] = "Ce numéro CIN est déjà utilisé.";
        }
    }
     if (!preg_match('/^[a-zA-Z]+$/', $pseudo)) {
        $errors[] = "Le pseudo ne doit contenir que des lettres.";
    } elseif (empty($pseudo)) {
        $errors[] = "Le pseudo est requis.";
    } else {
        $stmt = $dbco->prepare("SELECT id_donateur FROM donateur WHERE pseudo = :pseudo UNION SELECT id_reponsable FROM responsable_association WHERE pseudo = :pseudo");
        $stmt->bindParam(':pseudo', $pseudo);
        $stmt->execute();
        if ($stmt->fetch()) {
            $errors[] = "Ce pseudo est déjà utilisé.";
        }
    }
    if (strlen($password) < 8) {
        $errors[] = "Le mot de passe doit contenir au moins 8 caractères.";
    } elseif (!preg_match('/[$#]$/', $password)) {
        $errors[] = "Le mot de passe doit se terminer par \$ ou #.";
    } elseif ($password !== $password_confirm) {
        $errors[] = "Les mots de passe ne correspondent pas.";
    }

    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        try {
            $sql = "INSERT INTO donateur (nom, prenom, email, CIN, pseudo, pwrd) VALUES (:nom, :prenom, :email, :cin, :pseudo, :pwrd)";
            $stmt = $dbco->prepare($sql);
            $stmt->bindParam(':nom', $nom);
            $stmt->bindParam(':prenom', $prenom);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':cin', $cin);
            $stmt->bindParam(':pseudo', $pseudo);
            $stmt->bindParam(':pwrd', $hashed_password);
            $stmt->execute();
            $success = "Inscription réussie ! Vous pouvez maintenant vous <a href='index.php'>connecter</a>.";
        } catch (PDOException $e) {
            $errors[] = "Erreur lors de l'inscription : " . $e->getMessage();
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <h2 class="text-center mb-4">Inscription Donateur</h2>

        <?php
        if (!empty($errors)) {
            echo '<div class="alert alert-danger"><ul>';
            foreach ($errors as $error) {
                echo '<li>' . htmlspecialchars($error) . '</li>';
            }
            echo '</ul></div>';
        }
        if (!empty($success)) {
            echo '<div class="alert alert-success"><p>' . $success . '</p></div>';
        }
        if (empty($success)) :
        ?>
        <div class="card">
             <div class="card-body">
                <form action="register_donor.php" method="post" novalidate>
                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label for="nom" class="form-label">Nom :</label>
                            <input type="text" class="form-control" id="nom" name="nom" required value="<?php echo htmlspecialchars($nom); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="prenom" class="form-label">Prénom :</label>
                            <input type="text" class="form-control" id="prenom" name="prenom" required value="<?php echo htmlspecialchars($prenom); ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email :</label>
                        <input type="email" class="form-control" id="email" name="email" required value="<?php echo htmlspecialchars($email); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="cin" class="form-label">CIN (8 chiffres) :</label>
                        <input type="text" class="form-control" id="cin" name="cin" required pattern="\d{8}" title="Doit contenir 8 chiffres" value="<?php echo htmlspecialchars($cin); ?>">
                         <div class="form-text">Composé de 8 chiffres exactement.</div>
                    </div>
                    <div class="mb-3">
                        <label for="pseudo" class="form-label">Pseudo (lettres uniquement) :</label>
                        <input type="text" class="form-control" id="pseudo" name="pseudo" required pattern="[a-zA-Z]+" title="Doit contenir uniquement des lettres" value="<?php echo htmlspecialchars($pseudo); ?>">
                         <div class="form-text">Composé uniquement de lettres.</div>
                    </div>
                     <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Mot de passe :</label>
                            <input type="password" class="form-control" id="password" name="password" required aria-describedby="passwordHelp">
                             <div id="passwordHelp" class="form-text">Minimum 8 caractères, finissant par $ ou #.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password_confirm" class="form-label">Confirmer le mot de passe :</label>
                            <input type="password" class="form-control" id="password_confirm" name="password_confirm" required>
                        </div>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">S'inscrire</button>
                    </div>
                </form>
             </div>
        </div>
        <p class="text-center mt-3">Déjà inscrit ? <a href="index.php">Connectez-vous</a></p>
        <?php endif; ?>
    </div>
</div>

<?php
require_once 'includes/footer.php'; 
?>