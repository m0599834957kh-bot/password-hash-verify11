<?php
session_start();
function hash_password($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

$result = "";
$hash_result = "";

if (isset($_POST['hash'])) {
    $password = $_POST['password'];

    if (!empty($password)) {
        $hash_result = hash_password($password);
        $_SESSION['hash'] = $hash_result;
    } else {
        $result = "الرجاء إدخال كلمة مرور";
    }
}

if (isset($_POST['verify'])) {
    $password = $_POST['password'];

    if (!empty($password) && isset($_SESSION['hash'])) {
        if (verify_password($password, $_SESSION['hash'])) {
            $result = "✅ Match";
        } else {
            $result = "❌ No Match";
        }
    } else {
        $result = "لا يوجد Hash مخزن أو كلمة المرور فارغة";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Password Hash & Verify</title>
    <style>
        body { font-family: Arial; direction: rtl; margin: 40px; }
        input, button { padding: 10px; margin: 5px 0; width: 300px; }
    </style>
</head>
<body>

<h2>اختبار كلمة المرور</h2>

<form method="post">
    <input type="password" name="password" placeholder="أدخل كلمة المرور" required><br>

    <button type="submit" name="hash">تجزئة (Hashing)</button><br>
    <button type="submit" name="verify">تحقق (Verify)</button>
</form>

<?php if (!empty($hash_result)) { ?>
    <div class="box">
        <strong>Hash Result:</strong><br>
        <?php echo $hash_result; ?>
    </div>
<?php } ?>

<?php if (!empty($result)) { ?>
    <div class="box">
        <strong>Result:</strong><br>
        <?php echo $result; ?>
    </div>
<?php } ?>

</body>
</html>
