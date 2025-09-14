<?php
session_start();
/* 1) لو أول مرة نفتح الصفحة، نُنشئ مصفوفة المنتجات في السيشن */
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [
        [
            'id' => 1,
            'name' => 'USB-C Charger',
            'description' => 'شاحن USB-C 20 بقدرة W مناسب للهواتف.',
            'price' => 14.99,
            'category' => 'Electronics'
        ],
        [
            'id' => 2,
            'name' => 'دفتر A5',
            'description' => 'دفتر مغلف مقاس A5 عدد 160 صفحة.',
            'price' => 5.50,
            'category' => 'Stationery'
        ]
    ];
}

/* 2) قائمة الفئات (هنستخدمها في القائمة المنسدلة) */
$categories = ['Electronics', 'Books', 'Clothing', 'Home', 'Beauty', 'Stationery', 'Toys', 'Sports'];

/* متغيرات عامة للرسائل والأخطاء وبيانات النموذج المُدخل */
$errors = [];         // هنا سنضع أخطاء كل حقل
$successMsg = '';     // رسالة النجاح
$generalError = '';   // رسالة خطأ عامة أعلى الفورم
$submittedData = [    // قيم الحقول (نملأها عند الإرسال لحفظ المدخلات إذا حدث خطأ)
    'name' => '',
    'description' => '',
    'price' => '',
    'category' => ''
];

/* 3) عند إرسال النموذج (زر إضافة) */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // نجمع القيم من POST ونشيل المسافات الزائدة
    $submittedData['name'] = isset($_POST['name']) ? trim($_POST['name']) : '';
    $submittedData['description'] = isset($_POST['description']) ? trim($_POST['description']) : '';
    $submittedData['price'] = isset($_POST['price']) ? trim($_POST['price']) : '';
    $submittedData['category'] = isset($_POST['category']) ? trim($_POST['category']) : '';

    // 4) التحقق من صحة الحقول (Validation بسيط وواضح)
    // الاسم
    if ($submittedData['name'] === '') {
        $errors['name'] = 'الاسم مطلوب.';
    } elseif (mb_strlen($submittedData['name']) < 2) {
        $errors['name'] = 'الاسم يجب أن لا يقل عن حرفين.';
    }

    // الوصف
    if ($submittedData['description'] === '') {
        $errors['description'] = 'الوصف مطلوب.';
    } elseif (mb_strlen($submittedData['description']) < 10) {
        $errors['description'] = 'الوصف يجب أن لا يقل عن 10 أحرف.';
    }

    // السعر
    if ($submittedData['price'] === '') {
        $errors['price'] = 'السعر مطلوب.';
    } elseif (!is_numeric($submittedData['price'])) {
        $errors['price'] = 'السعر يجب أن يكون رقمًا.';
    } elseif (floatval($submittedData['price']) <= 0) {
        $errors['price'] = 'السعر يجب أن يكون أكبر من صفر.';
    }

    // الفئة
    if ($submittedData['category'] === '') {
        $errors['category'] = 'الفئة مطلوبة.';
    } elseif (!in_array($submittedData['category'], $categories, true)) {
        $errors['category'] = 'فئة غير صحيحة.';
    }

    // 5) إذا ما في أخطاء → نضيف المنتج
    if (empty($errors)) {
        // نحدد رقم المعرّف التالي
        $products = $_SESSION['products'];
        $nextId = 1;
        if (!empty($products)) {
            // نأخذ أكبر id ونزيد 1
            $max = 0;
            foreach ($products as $prod) {
                if ($prod['id'] > $max) {
                    $max = $prod['id'];
                }
            }
            $nextId = $max + 1;
        }

        // نضيف المنتج الجديد
        $_SESSION['products'][] = [
            'id' => $nextId,
            'name' => $submittedData['name'],
            'description' => $submittedData['description'],
            'price' => floatval($submittedData['price']),
            'category' => $submittedData['category']
        ];

        // رسالة نجاح ونفرّغ الحقول (عشان الفورم يرجع فاضي)
        $successMsg = 'تم إضافة المنتج بنجاح ';
        $submittedData = ['name' => '', 'description' => '', 'price' => '', 'category' => ''];
    } else {
        // لو في أخطاء، نعرض تنبيه عام فوق الفورم
        $generalError = 'الرجاء تصحيح الأخطاء أدناه.';
    }
}

/* 6) سنعرض المنتجات من السيشن في الجدول */
$allProducts = $_SESSION['products'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة المنتجات </title>

    <!-- Bootstrap 5 CDN (تنسيق جاهز وسهل) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body class="bg-light">
    <div class="container py-4">
        <h1 class="h3 mb-3">قائمة المنتجات</h1>
        <p class="text-muted">أضف منتجًا جديدًا وتحقق من صحة المدخلات مع عرض رسائل واضحة.</p>

        <!-- رسائل النجاح -->
        <?php if ($successMsg !== ''): ?>
            <div class="alert alert-success"><?= htmlspecialchars($successMsg, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <!-- الجدول: عرض المنتجات الحالية -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <strong>المنتجات الحالية</strong>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width:80px;">#</th>
                                <th>الاسم</th>
                                <th>الوصف</th>
                                <th class="text-end">السعر</th>
                                <th>الفئة</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($allProducts)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">لا يوجد منتجات بعد.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($allProducts as $p): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($p['id'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($p['description'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td class="text-end"><?= number_format((float) $p['price'], 2) ?> $</td>
                                        <td><?= htmlspecialchars($p['category'], ENT_QUOTES, 'UTF-8') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer small text-muted">
                المجموع: <?= count($allProducts) ?> منتج/منتجات
            </div>
        </div>

        <!-- رسالة خطأ عامة للفورم لو في أخطاء -->
        <?php if ($generalError !== ''): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($generalError, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <!-- نموذج إضافة منتج -->
        <div class="card">
            <div class="card-header bg-white">
                <strong>إضافة منتج جديد</strong>
            </div>
            <div class="card-body">
                <form method="post" novalidate>
                    <!-- الاسم -->
                    <div class="mb-3">
                        <label class="form-label">الاسم *</label>
                        <input type="text" name="name"
                            class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>"
                            placeholder="مثال: Wireless Mouse" value="<?=
                                htmlspecialchars($submittedData['name'], ENT_QUOTES, 'UTF-8')
                                ?>">
                        <?php if (isset($errors['name'])): ?>
                            <div class="invalid-feedback">
                                <?= htmlspecialchars($errors['name'], ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- الوصف -->
                    <div class="mb-3">
                        <label class="form-label">الوصف *</label>
                        <textarea name="description" rows="3"
                            class="form-control <?php echo isset($errors['description']) ? 'is-invalid' : ''; ?>"
                            placeholder="اكتب وصفًا مختصرًا للمنتج..."><?= htmlspecialchars($submittedData['description'], ENT_QUOTES, 'UTF-8') ?></textarea>
                        <?php if (isset($errors['description'])): ?>
                            <div class="invalid-feedback">
                                <?= htmlspecialchars($errors['description'], ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- السعر -->
                    <div class="mb-3">
                        <label class="form-label">السعر (بالدولار) *</label>
                        <input type="text" name="price"
                            class="form-control <?php echo isset($errors['price']) ? 'is-invalid' : ''; ?>"
                            placeholder="مثال: 19.99" value="<?=
                                htmlspecialchars($submittedData['price'], ENT_QUOTES, 'UTF-8')
                                ?>">
                        <?php if (isset($errors['price'])): ?>
                            <div class="invalid-feedback">
                                <?= htmlspecialchars($errors['price'], ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- الفئة -->
                    <div class="mb-3">
                        <label class="form-label">الفئة *</label>
                        <select name="category"
                            class="form-select <?php echo isset($errors['category']) ? 'is-invalid' : ''; ?>">
                            <option value="">— اختر الفئة —</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>"
                                    <?= ($submittedData['category'] === $cat) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['category'])): ?>
                            <div class="invalid-feedback">
                                <?= htmlspecialchars($errors['category'], ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- زر الإرسال -->
                    <div class="d-grid">
                        <button class="btn btn-primary" type="submit">إضافة</button>
                    </div>
                </form>
            </div>
            <div class="card-footer small text-muted">
                <!-- * الحقول المعلّمة مطلوبة. سيتم الاحتفاظ بمدخلاتك إذا وُجدت أخطاء. -->
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>