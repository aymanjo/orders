<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>Qeta3.ps - منصة قطع الغيار</title>
  <style>
    body { font-family: 'Segoe UI'; background-color: #f4f4f4; margin: 0; text-align: center; }
    header { background-color: #b71c1c; color: white; padding: 30px 0; }
    header h1 { margin: 0; font-size: 32px; }
    .section { margin: 40px auto; width: 90%; max-width: 600px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    .actions a { display: inline-block; margin: 10px; padding: 12px 24px; background-color: #b71c1c; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; }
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
  </style>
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
<header>
  <h1>🚗 Qeta3.ps</h1>
  <p>منصة فلسطينية لعرض وطلب قطع الغيار</p>
</header>

<div class="section">
  <p>مرحبًا بك في Qeta3.ps — أول منصة فلسطينية مخصصة لعرض وطلب قطع غيار السيارات من المحلات المحلية.</p>
  <p>يمكنك البحث عن القطع حسب الماركة، الموديل، السنة، والمدينة، والتواصل مباشرة مع العارض.</p>
</div>
<div class="section">
  <h2>كيف تعمل المنصة؟</h2>
  <ul style="list-style:none; padding:0; text-align:right;">
    <li style="margin-bottom:15px;">
      🔍 <strong>ابحث عن القطعة:</strong> اختر ماركة، موديل، سنة، ومدينة لعرض القطع المتوفرة.
    </li>
    <li style="margin-bottom:15px;">
      📞 <strong>تواصل مع المحل:</strong> كل قطعة فيها رقم المحل وزر واتساب للتواصل المباشر.
    </li>
    <li style="margin-bottom:15px;">
      🛠️ <strong>اطلب قطعة غير موجودة:</strong> إذا ما لقيت القطعة، عبّي نموذج الطلب وسنحاول توفيرها.
    </li>
  </ul>
</div>

<div class="actions">
  <a href="search.php">🔍 ابدأ البحث</a>
  <a href="auth.php">تسجيل الدخول أو تسجيل محل</a>
</div>

</body>
</html>
