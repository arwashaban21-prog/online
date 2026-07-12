<?php
session_start();
include 'config.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // 1. التحقق من صحة المدخلات
    if (empty($email) || empty($password)) {
        $error = "الرجاء تعبئة جميع الحقول";
    } else {
        // 2. البحث عن المستخدم بالإيميل
        $stmt = $con->prepare("SELECT id, username, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();

            // 3. التحقق من تطابق كلمة السر مع النسخة المشفرة
            if (password_verify($password, $user['password'])) {
                // 4. تخزين بيانات المستخدم بالـ Session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                // 4.5 لو حط علامة "تذكرني"، نحفظله Cookie لمدة 7 أيام
                if (isset($_POST['remember'])) {
                    setcookie('remember_email', $email, time() + (7 * 24 * 60 * 60), "/");
                }

                // 5. التوجيه حسب الدور (صلاحيات)
                if ($user['role'] == 'admin') {
                    header("Location: admin.php");
                } else {
                    header("Location: shop.php");
                }
                exit();
            } else {
                $error = "كلمة المرور غير صحيحة";
            }
        } else {
            $error = "هذا البريد الإلكتروني غير مسجل";
        }
    }
}

// رسالة نجاح لو جاي توا من صفحة التسجيل
$successMsg = "";
if (isset($_GET['success'])) {
    $successMsg = "تم إنشاء حسابك بنجاح، سجل دخولك الآن";
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow p-4">
                    <h3 class="text-center mb-4">تسجيل الدخول</h3>

                    <?php if ($successMsg): ?>
                        <div class="alert alert-success"><?php echo $successMsg; ?></div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">البريد الإلكتروني</label>
                            <input type="email" name="email" class="form-control" value="<?php echo isset($_COOKIE['remember_email']) ? $_COOKIE['remember_email'] : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">كلمة المرور</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" name="remember" class="form-check-input" id="rememberCheck">
                            <label class="form-check-label" for="rememberCheck">تذكرني</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">دخول</button>
                    </form>

                    <p class="text-center mt-3">
                        ليس لديك حساب؟ <a href="register.php">إنشاء حساب جديد</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>