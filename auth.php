<?php
session_start();
$conn = new mysqli("localhost", "root", "", "qeta");
if ($conn->connect_error) {
  die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

$login_error = "";
$register_error = "";
$register_success = "";

$login_email = $_POST["login_email"] ?? "";
$register_name = $_POST["name"] ?? "";
$register_email = $_POST["email"] ?? "";
$register_phone = $_POST["phone"] ?? "";
$register_whatsapp = $_POST["whatsapp"] ?? "";

if (isset($_POST["login"])) {
  $email = trim($login_email);
  $password = $_POST["login_password"];

  $stmt = $conn->prepare("SELECT id, password, status, is_admin FROM shops WHERE email = ?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $stmt->store_result();

  if ($stmt->num_rows === 1) {
    $stmt->bind_result($shop_id, $hashed, $status, $is_admin);
    $stmt->fetch();

    if ($status !== "approved") {
      $login_error = "🛑 حسابك بانتظار موافقة الإدارة.";
    } elseif (password_verify($password, $hashed)) {
      $_SESSION["shop_id"] = $shop_id;
      $_SESSION["is_admin"] = $is_admin;
      header("Location: " . ($is_admin ? "admin-dashboard.php" : "dashboard.php"));
      exit();
    } else {
      $login_error = "❌ كلمة المرور غير صحيحة.";
    }
  } else {
    $login_error = "❌ لا يوجد حساب بهذا البريد.";
  }
  $stmt->close();
}

if (isset($_POST["register"])) {
  $name = trim($register_name);
  $email = trim($register_email);
  $password = $_POST["password"];
  $phone = trim($register_phone);
  $whatsapp = trim($register_whatsapp);


$valid_mobile = '/^05\d{8}$/';
$valid_whatsapp = '/^\+97[02]5[469]\d{7}$/';

if (
  $name === "" || $email === "" || strlen($password) < 6 ||
  $phone === "" || $whatsapp === "" ||
  !preg_match($valid_mobile, $phone) ||
  !preg_match($valid_whatsapp, $whatsapp)
) {
  $register_error = "❌ جميع الحقول مطلوبة. رقم الموبايل يجب أن يكون بصيغة محلية (059...)، ورقم الواتساب بصيغة دولية (+97059... أو +97259...).";
} else {
    $check = $conn->prepare("SELECT id FROM shops WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
      $register_error = "❌ هذا البريد مستخدم مسبقًا.";
    } else {
      $hashed = password_hash($password, PASSWORD_DEFAULT);
      $insert = $conn->prepare("INSERT INTO shops (name, email, password, phone, whatsapp, status, is_admin) VALUES (?, ?, ?, ?, ?, 'pending', 0)");
      $insert->bind_param("sssss", $name, $email, $hashed, $phone, $whatsapp);
      if ($insert->execute()) {
        $register_success = "✅ تم إرسال طلب التسجيل. سيتم مراجعته من قبل الإدارة.";
        $register_name = $register_email = $register_phone = $register_whatsapp = "";
      } else {
        $register_error = "❌ فشل في تسجيل المحل.";
      }
      $insert->close();
    }
    $check->close();
  }
}
?>


<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>الدخول أو تسجيل محل</title>
  <style>
    body { font-family: 'Segoe UI'; background-color: #f4f4f4; margin: 0; text-align: center; }
    nav {
      background: #b71c1c;
      padding: 10px 0;
      text-align: center;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      position: sticky;
      top: 0;
      z-index: 1000;
    }
    nav a {
      color: white;
      margin: 0 12px;
      text-decoration: none;
      font-weight: bold;
      padding: 8px 14px;
      border-radius: 4px;
      transition: background 0.3s;
    }
    nav a:hover {
      background: #a31515;
    }
    h1 { margin-top: 30px; color: #b71c1c; }
    .container {
      display: flex;
      justify-content: center;
      gap: 40px;
      margin: 40px auto;
      flex-wrap: wrap;
      width: 95%;
      max-width: 800px;
    }
    form {
      background: white;
      padding: 30px;
      width: 100%;
      max-width: 360px;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      text-align: right;
    }
    input {
      display: block;
      margin: 10px 0;
      padding: 10px;
      width: 100%;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-family: inherit;
    }
    button {
      padding: 10px 20px;
      background-color: #b71c1c;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: bold;
      margin-top: 10px;
    }
    h2, h3 { color: #b71c1c; }
    .msg {
      margin-top: 10px;
      font-weight: bold;
      padding: 8px;
      border-radius: 5px;
    }
    .success { background: #e8f5e9; color: green; }
    .error { background: #ffebee; color: #c62828; }
  </style>
  <script>
function validateForm(event) {
  const form = document.forms["registerForm"];
  const name = form["name"].value.trim();
  const email = form["email"].value.trim();
  const password = form["password"].value;
  const phone = form["phone"].value.trim();
  const whatsapp = form["whatsapp"].value.trim();

  let valid = true;
  document.querySelectorAll(".field-error").forEach(e => e.textContent = "");

  if (name === "") {
    document.getElementById("nameError").textContent = "❌ الاسم مطلوب.";
    valid = false;
  }

  if (!email.match(/^[^@]+@[^@]+\.[^@]+$/)) {
    document.getElementById("emailError").textContent = "❌ بريد إلكتروني غير صالح.";
    valid = false;
  }

  if (password.length < 6) {
    document.getElementById("passwordError").textContent = "❌ كلمة المرور يجب أن تكون 6 أحرف أو أكثر.";
    valid = false;
  }

  if (!phone.match(/^05\d{8}$/)) {
    document.getElementById("phoneError").textContent = "❌ رقم الموبايل يجب أن يكون بصيغة محلية (059...).";
    valid = false;
  }

  if (!whatsapp.match(/^\+97[02]5[469]\d{7}$/)) {
    document.getElementById("whatsappError").textContent = "❌ رقم الواتساب يجب أن يكون بصيغة دولية (+970 أو +972).";
    valid = false;
  }

  if (!valid) event.preventDefault();
}
</script>

</head>
<body>

<nav>
  <a href="index.php">الرئيسية</a>
  <a href="search.php">بحث عن قطعة</a>
  <a href="missing-request.php">طلب قطعة غير موجودة</a>
  <a href="contact.php">تواصل معنا</a>
  <a href="auth.php">تسجيل محل</a>
<a href="track-order.php">📦 تتبع الطلب</a>
</nav>

<h1>🚗 Qeta3.ps</h1>
<h2>تسجيل الدخول أو إرسال طلب تسجيل محل جديد</h2>

<div class="container">
  <!-- تسجيل الدخول -->
  <form method="POST">
    <h3>✏️ تسجيل الدخول</h3>
    <input type="email" name="login_email" placeholder="البريد الإلكتروني" value="<?= htmlspecialchars($login_email) ?>" required>
    <input type="password" name="login_password" placeholder="كلمة المرور" required>
    <button type="submit" name="login">دخول</button>
    <?php if ($login_error): ?><div class="msg error"><?= $login_error ?></div><?php endif; ?>
  </form>

  <!-- تسجيل محل جديد -->
  <form method="POST" name="registerForm" onsubmit="validateForm(event)">
  <h3>🏪 تسجيل محل جديد</h3>

  <input type="text" name="name" placeholder="اسم المحل" value="<?= htmlspecialchars($register_name) ?>" required>
  <div class="field-error" id="nameError" style="color:red; font-size:13px;"></div>

  <input type="email" name="email" placeholder="البريد الإلكتروني" value="<?= htmlspecialchars($register_email) ?>" required>
  <div class="field-error" id="emailError" style="color:red; font-size:13px;"></div>

  <input type="password" name="password" placeholder="كلمة المرور" required>
  <div class="field-error" id="passwordError" style="color:red; font-size:13px;"></div>

  <input type="text" name="phone" placeholder="رقم الموبايل" value="<?= htmlspecialchars($register_phone) ?>" required>
  <div class="field-error" id="phoneError" style="color:red; font-size:13px;"></div>

  <input type="text" name="whatsapp" placeholder="رقم واتساب" value="<?= htmlspecialchars($register_whatsapp) ?>" required>
  <div class="field-error" id="whatsappError" style="color:red; font-size:13px;"></div>

  <button type="submit" name="register">إرسال الطلب</button>
  <?php if ($register_success): ?><div class="msg success"><?= $register_success ?></div><?php endif; ?>
  <?php if ($register_error): ?><div class="msg error"><?= $register_error ?></div><?php endif; ?>
</form>

</body>
</html>
