<?php
require_once 'includes/header.php';
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'association') { header('Location: ' . $base_url . '/association/dashboard.php'); exit; }
    elseif ($_SESSION['role'] == 'donateur') { header('Location: ' . $base_url . '/donor/dashboard.php'); exit; }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <h2 class="text-center mb-4">Connexion</h2>

        <?php
        if (isset($_GET['error'])) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">' . htmlspecialchars($_GET['error']) . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
        }
        if (isset($_GET['message'])) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">' . htmlspecialchars($_GET['message']) . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
        }
        ?>

        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <form action="login.php" method="post" class="needs-validation" novalidate>
                    <div class="mb-3 login-role-selector">
                        <label class="form-label d-block mb-2">Je me connecte en tant que :</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="role" id="roleDonateur" value="donateur" required checked>
                            <label class="form-check-label" for="roleDonateur">
                                <svg xmlns="[http://www.w3.org/2000/svg](http://www.w3.org/2000/svg)" width="16" height="16" fill="currentColor" class="bi bi-heart-fill me-1" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314"/></svg>
                                Donateur
                            </label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="role" id="roleAssociation" value="association" required>
                            <label class="form-check-label" for="roleAssociation">
                                 <svg xmlns="[http://www.w3.org/2000/svg](http://www.w3.org/2000/svg)" width="16" height="16" fill="currentColor" class="bi bi-building me-1" viewBox="0 0 16 16"><path d="M4 2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zM4 5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zM7.5 5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zm2.5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zM4.5 8a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zm2.5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5z"/><path d="M2 1a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1zm11 0H3v14h3v-2.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 .5.5V15h3z"/></svg>
                                Association
                            </label>
                        </div>
                         <div class="invalid-feedback">Veuillez choisir votre rôle.</div>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <label for="pseudo" class="form-label">Pseudo :</label>
                        <input type="text" class="form-control" id="pseudo" name="pseudo" required>
                        <div class="invalid-feedback">Veuillez saisir votre pseudo.</div>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Mot de passe :</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                         <div class="invalid-feedback">Veuillez saisir votre mot de passe.</div>
                    </div>
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary">Se connecter</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
             <div class="card-body p-4 text-center">
                <h5 class="card-title mb-3">Pas encore de compte ?</h5>
                <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                    <a href="<?php echo $base_url; ?>/register_donor.php" class="btn btn-success">Créer un compte Donateur</a>
                    <a href="<?php echo $base_url; ?>/register_association.php" class="btn btn-info text-dark">Inscrire mon Association</a>
                </div>
             </div>
        </div>
         <p class="mt-3 text-center"><a href="<?php echo $base_url; ?>/index.php">Retour à l'accueil</a></p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
