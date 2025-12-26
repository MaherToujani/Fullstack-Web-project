<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'includes/db_connect.php';
$base_url = '/helphub';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pseudo = trim($_POST['pseudo'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';
    $error = '';

    // Validation des entrées
    if (empty($pseudo) || empty($password) || empty($role)) {
        $error = "Le pseudo, le mot de passe et le rôle sont requis.";
    } elseif ($role !== 'donateur' && $role !== 'association') {
        $error = "Rôle invalide sélectionné.";
    } else {
        try {
            $user_data = null;
            $user_id_col = '';
            $redirect_url = '';

            if ($role === 'donateur') {
                $sql = "SELECT id_donateur, pseudo, pwrd FROM donateur WHERE pseudo = :pseudo";
                $user_id_col = 'id_donateur';
                $redirect_url = $base_url . '/donor/dashboard.php';
            } else { 
                $sql = "SELECT id_reponsable, pseudo, pwrd FROM responsable_association WHERE pseudo = :pseudo";
                 $user_id_col = 'id_reponsable';
                 $redirect_url = $base_url . '/association/dashboard.php';
            }

            $stmt = $dbco->prepare($sql);
            $stmt->bindParam(':pseudo', $pseudo, PDO::PARAM_STR);
            $stmt->execute();
            $user_data = $stmt->fetch(PDO::FETCH_ASSOC);

            // Vérifier l'utilisateur et le mot de passe
            if ($user_data && password_verify($password, $user_data['pwrd'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user_data[$user_id_col];
                $_SESSION['pseudo'] = $user_data['pseudo'];
                $_SESSION['role'] = $role;
                header('Location: ' . $redirect_url);
                exit;
            } else {
                $error = "Pseudo ou mot de passe incorrect pour le rôle sélectionné.";
            }

        } catch (PDOException $e) {
            $error = "Une erreur technique est survenue lors de la connexion.";
        }
    }
    if ($error) {
        header('Location: ' . $base_url . '/login_page.php?error=' . urlencode($error));
        exit;
    }

} else {
    header('Location: ' . $base_url . '/index.php');
    exit;
}
?>
