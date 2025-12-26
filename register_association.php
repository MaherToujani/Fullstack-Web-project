<?php
require_once 'includes/header.php';
require_once 'includes/db_connect.php';

$errors = [];
$success = '';
$upload_dir = 'uploads/';
$nom_resp = $prenom_resp = $cin_resp = $email = $nom_assoc = $adresse_assoc = $matricule = $pseudo = '';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom_resp = trim($_POST['nom_resp'] ?? '');
    $prenom_resp = trim($_POST['prenom_resp'] ?? '');
    $cin_resp = trim($_POST['cin_resp'] ?? '');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $nom_assoc = trim($_POST['nom_assoc'] ?? '');
    $adresse_assoc = trim($_POST['adresse_assoc'] ?? '');
    $matricule = trim($_POST['matricule_fiscal'] ?? '');
    $pseudo = trim($_POST['pseudo'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $logo_path = null;
    if (empty($nom_resp)) $errors[] = "Le nom du responsable est requis.";
    if (empty($prenom_resp)) $errors[] = "Le prénom du responsable est requis.";
    if (empty($nom_assoc)) $errors[] = "Le nom de l'association est requis.";
    if (empty($adresse_assoc)) $errors[] = "L'adresse de l'association est requise.";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'adresse email n'est pas valide.";
    } else {
        $stmt = $dbco->prepare("SELECT id_reponsable FROM responsable_association WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        if ($stmt->fetch()) {
            $errors[] = "Cette adresse email est déjà utilisée.";
        }
    }

    if (!preg_match('/^\d{8}$/', $cin_resp)) {
        $errors[] = "Le CIN du responsable doit être composé de 8 chiffres exactement.";
    } else {
        $stmt = $dbco->prepare("SELECT id_reponsable FROM responsable_association WHERE CIN = :cin");
        $stmt->bindParam(':cin', $cin_resp);
        $stmt->execute();
        if ($stmt->fetch()) {
            $errors[] = "Ce numéro CIN est déjà utilisé.";
        }
    }

    if (!preg_match('/^\$[A-Z]{3}\d{2}$/', $matricule)) {
        $errors[] = "Le matricule fiscal doit être au format \$AAA11 (Ex: \$ABC12).";
    } else {
        $stmt = $dbco->prepare("SELECT id_reponsable FROM responsable_association WHERE matricule_fiscal = :matricule");
        $stmt->bindParam(':matricule', $matricule);
        $stmt->execute();
        if ($stmt->fetch()) {
            $errors[] = "Ce matricule fiscal est déjà utilisé.";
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
     if (isset($_FILES['logo']) && $_FILES['logo']['error'] == UPLOAD_ERR_OK) {
        $file_tmp_path = $_FILES['logo']['tmp_name'];
        $file_name = basename($_FILES['logo']['name']);
        $file_size = $_FILES['logo']['size'];
        $file_type = $_FILES['logo']['type'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        $max_size = 2 * 1024 * 1024; 

        if (!in_array($file_ext, $allowed_ext)) {
            $errors[] = "Type de fichier non autorisé pour le logo (jpg, jpeg, png, gif).";
        } elseif ($file_size > $max_size) {
            $errors[] = "Le fichier logo est trop volumineux (max 2MB).";
        } else {
            $new_file_name = uniqid('logo_', true) . '.' . $file_ext;
            $dest_path = $upload_dir . $new_file_name;
            if (!move_uploaded_file($file_tmp_path, $dest_path)) {
                $errors[] = "Erreur lors du téléchargement du logo.";
            } else {
                $logo_path = $dest_path;
            }
        }
    } elseif (isset($_FILES['logo']) && $_FILES['logo']['error'] != UPLOAD_ERR_NO_FILE) {
        $errors[] = "Erreur lors du téléchargement du logo (code: " . $_FILES['logo']['error'] . ").";
    }


    //insertion si pas d'erreurs
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        try {
            $sql = "INSERT INTO responsable_association
                        (nom, prenom, CIN, email, nom_association, adresse_association, matricule_fiscal, logo, pseudo, pwrd)
                    VALUES
                        (:nom_resp, :prenom_resp, :cin_resp, :email, :nom_assoc, :adresse_assoc, :matricule, :logo, :pseudo, :pwrd)";
            $stmt = $dbco->prepare($sql);

            $stmt->bindParam(':nom_resp', $nom_resp);
            $stmt->bindParam(':prenom_resp', $prenom_resp);
            $stmt->bindParam(':cin_resp', $cin_resp);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':nom_assoc', $nom_assoc);
            $stmt->bindParam(':adresse_assoc', $adresse_assoc);
            $stmt->bindParam(':matricule', $matricule);
            $stmt->bindParam(':logo', $logo_path);
            $stmt->bindParam(':pseudo', $pseudo);
            $stmt->bindParam(':pwrd', $hashed_password);

            $stmt->execute();

            $success = "Inscription de l'association réussie ! Vous pouvez maintenant vous <a href='index.php'>connecter</a>.";
             // Clear form fields on success
             $nom_resp = $prenom_resp = $cin_resp = $email = $nom_assoc = $adresse_assoc = $matricule = $pseudo = '';


        } catch (PDOException $e) {
            $errors[] = "Erreur lors de l'inscription : " . $e->getMessage();
            if ($logo_path && file_exists($logo_path)) {
                unlink($logo_path);
            }
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-7">
        <h2 class="text-center mb-4">Inscription Association Caritative</h2>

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
                <form action="register_association.php" method="post" enctype="multipart/form-data" novalidate>
                    <fieldset class="mb-4">
                        <legend class="h5">Informations Responsable</legend>
                        <div class="row g-3">
                             <div class="col-md-6 mb-3">
                                <label for="nom_resp" class="form-label">Nom :</label>
                                <input type="text" class="form-control" id="nom_resp" name="nom_resp" required value="<?php echo htmlspecialchars($nom_resp); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="prenom_resp" class="form-label">Prénom :</label>
                                <input type="text" class="form-control" id="prenom_resp" name="prenom_resp" required value="<?php echo htmlspecialchars($prenom_resp); ?>">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="cin_resp" class="form-label">CIN (8 chiffres) :</label>
                            <input type="text" class="form-control" id="cin_resp" name="cin_resp" required pattern="\d{8}" title="Doit contenir 8 chiffres" value="<?php echo htmlspecialchars($cin_resp); ?>">
                            <div class="form-text">Composé de 8 chiffres exactement.</div>
                        </div>
                         <div class="mb-3">
                            <label for="email" class="form-label">Email :</label>
                            <input type="email" class="form-control" id="email" name="email" required value="<?php echo htmlspecialchars($email); ?>">
                        </div>
                    </fieldset>

                    <fieldset class="mb-4">
                        <legend class="h5">Informations Association</legend>
                        <div class="mb-3">
                            <label for="nom_assoc" class="form-label">Nom Association :</label>
                            <input type="text" class="form-control" id="nom_assoc" name="nom_assoc" required value="<?php echo htmlspecialchars($nom_assoc); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="adresse_assoc" class="form-label">Adresse Association :</label>
                            <textarea class="form-control" id="adresse_assoc" name="adresse_assoc" required rows="3"><?php echo htmlspecialchars($adresse_assoc); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="matricule_fiscal" class="form-label">Matricule Fiscal ($AAA11) :</label>
                            <input type="text" class="form-control" id="matricule_fiscal" name="matricule_fiscal" required pattern="^\$[A-Z]{3}\d{2}$" title="Format : $AAA11" value="<?php echo htmlspecialchars($matricule); ?>">
                             <div class="form-text">Format: $ suivi de 3 lettres majuscules et 2 chiffres (Ex: $ABC12).</div>
                        </div>
                         <div class="mb-3">
                            <label for="logo" class="form-label">Logo (jpg, png, gif - max 2MB) :</label>
                            <input class="form-control" type="file" id="logo" name="logo" accept=".jpg, .jpeg, .png, .gif">
                        </div>
                    </fieldset>

                     <fieldset class="mb-4">
                        <legend class="h5">Identifiants de Connexion</legend>
                        <div class="mb-3">
                            <label for="pseudo" class="form-label">Pseudo (lettres uniquement) :</label>
                            <input type="text" class="form-control" id="pseudo" name="pseudo" required pattern="[a-zA-Z]+" title="Doit contenir uniquement des lettres" value="<?php echo htmlspecialchars($pseudo); ?>">
                             <div class="form-text">Composé uniquement de lettres.</div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">Mot de passe :</label>
                                <input type="password" class="form-control" id="password" name="password" required aria-describedby="passwordHelpAssoc">
                                 <div id="passwordHelpAssoc" class="form-text">Minimum 8 caractères, finissant par $ ou #.</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="password_confirm" class="form-label">Confirmer :</label>
                                <input type="password" class="form-control" id="password_confirm" name="password_confirm" required>
                            </div>
                        </div>
                    </fieldset>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Inscrire l'Association</button>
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