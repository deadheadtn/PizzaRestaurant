<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/securimage/securimage.php';
include_once __DIR__ . '/config.php';
include_once __DIR__ . '/env.php';

$action = isset($_REQUEST['controller']) ? $_REQUEST['controller'] : '';

session_start();
$db = Db::getInstance();

if ($action === 'connection') {
    $email = isset($_REQUEST['email']) ? trim((string) $_REQUEST['email']) : '';
    $pwd = isset($_REQUEST['pwd']) ? (string) $_REQUEST['pwd'] : '';

    $stmt = $db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
    $stmt->execute(array(':email' => $email));
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || empty($user['email'])) {
        echo 'email';
    } elseif ($user['status'] === 'pending') {
        echo 'status';
    } elseif (
        password_verify($pwd, $user['password']) ||
        hash_equals((string) $user['password'], $pwd)
    ) {
        $_SESSION['loggeduser'] = $user['id_user'];
        if ((string) $user['privilege'] === '1') {
            $_SESSION['isAdmin'] = 1;
            echo 'admin';
        } else {
            echo 'pwd1';
        }
    } else {
        echo 'pwd';
    }
} elseif ($action === 'creer') {
    $nom = isset($_REQUEST['nom']) ? trim((string) $_REQUEST['nom']) : '';
    $prenom = isset($_REQUEST['prenom']) ? trim((string) $_REQUEST['prenom']) : '';
    $email = isset($_REQUEST['email']) ? trim((string) $_REQUEST['email']) : '';
    $mdp = isset($_REQUEST['mdp']) ? (string) $_REQUEST['mdp'] : '';
    $mdp2 = isset($_REQUEST['mdp2']) ? (string) $_REQUEST['mdp2'] : '';
    $date_naissance = isset($_REQUEST['date_naissance']) ? trim((string) $_REQUEST['date_naissance']) : '';
    $adresse = isset($_REQUEST['adresse']) ? trim((string) $_REQUEST['adresse']) : '';
    $CIN = isset($_REQUEST['CIN']) ? trim((string) $_REQUEST['CIN']) : '';
    $num_tel = isset($_REQUEST['num_tel']) ? trim((string) $_REQUEST['num_tel']) : '';
    $sexe = isset($_REQUEST['sexe']) ? trim((string) $_REQUEST['sexe']) : '';
    $captcha_code = isset($_REQUEST['captcha_code']) ? (string) $_REQUEST['captcha_code'] : '';

    $securimage = new Securimage();

    $stmt = $db->prepare('SELECT email FROM users WHERE email = :email OR CIN = :cin LIMIT 1');
    $stmt->execute(array(':email' => $email, ':cin' => $CIN));
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);

    if (strlen($nom) < 3) {
        echo 'nom';
    } elseif (strlen($prenom) < 3) {
        echo 'prenom';
    } elseif (strlen($mdp) < 8) {
        echo 'mdpm';
    } elseif ($existing && !empty($existing['email'])) {
        echo 'email';
    } elseif ($mdp !== $mdp2) {
        echo 'mdp';
    } elseif ($securimage->check($captcha_code) === false) {
        echo 'captcha_code';
        exit;
    } else {
        $hashedPassword = password_hash($mdp, PASSWORD_DEFAULT);
        $insert = $db->prepare(
            'INSERT INTO users (prenom, nom, email, username, password, date_naissance, adresse, CIN, num_tel, sexe) '
            . 'VALUES (:prenom, :nom, :email, :username, :password, :date_naissance, :adresse, :cin, :num_tel, :sexe)'
        );
        $insert->execute(array(
            ':prenom' => $prenom,
            ':nom' => $nom,
            ':email' => $email,
            ':username' => $email,
            ':password' => $hashedPassword,
            ':date_naissance' => $date_naissance,
            ':adresse' => $adresse,
            ':cin' => $CIN,
            ':num_tel' => $num_tel,
            ':sexe' => $sexe,
        ));
        $lastID = $db->lastInsertId();

        require_once __DIR__ . '/../phpmailer/class.phpmailer.php';
        $appUrl = rtrim(app_env('APP_URL', 'http://localhost'), '/');
        $activationLink = $appUrl . '/activate.php?id=' . urlencode(base64_encode((string) $lastID));
        $safeName = htmlspecialchars($nom . ' ' . $prenom, ENT_QUOTES, 'UTF-8');

        $message = '<html><head><title>Email Verification</title></head><body>';
        $message .= '<h1>Welcome to Ha Food ' . $safeName . '!</h1>';
        $message .= '<p>Thank you for signing up! Please click this link to activate your account:</p>';
        $message .= '<p><a href="' . htmlspecialchars($activationLink, ENT_QUOTES, 'UTF-8') . '">CLICK TO ACTIVATE YOUR ACCOUNT</a></p>';
        $message .= '</body></html>';

        $mail = new PHPMailer(true);
        $mail->SMTPDebug = 0;
        app_configure_mailer($mail);
        $mail->addAddress($email);
        $mail->Subject = 'Email Verification';
        $mail->msgHTML($message);

        try {
            $mail->send();
        } catch (Exception $ex) {
            error_log('Verification email failed: ' . $ex->getMessage());
        }

        echo 'ok';
    }
}
