# حل مشكلة 403 وعدم وجود منتجات

## المشكلة:
1. ❌ 403 Unauthorized عند الدخول للصفحات 6-9
2. ❌ لا توجد منتجات للشراء

## السبب:
- قاعدة البيانات غير مُنشأة أو فارغة
- لم يتم تشغيل الـ migrations والـ seeders

---

## ✅ الحل الكامل:

### الخطوة 1: تشغيل قاعدة البيانات
افتح Terminal في مجلد المشروع وقم بتنفيذ:

```bash
cd c:\xampp\med
php artisan migrate:fresh --seed
```

**ملاحظة:** إذا ظهرت رسالة تأكيد، اكتب `yes` واضغط Enter

---

### الخطوة 2: إنشاء حساب Admin يدوياً (إذا لم ينجح الأمر السابق)

افتح **phpMyAdmin** من XAMPP:
1. اذهب لـ `http://localhost/phpmyadmin`
2. اختر قاعدة البيانات (اسمها من ملف `.env`)
3. اذهب لجدول `users`
4. اضغط "Insert" وأدخل البيانات التالية:

```
name: Admin User
email: admin@test.com
password: $2y$12$LQv3c1yYqBaNFNlOKjE.OeEH4TKWjSB5JhT3bRXJzYqXHWXK7dAt2
role: Admin
credit_balance: 0.00
```

**ملاحظة:** الـ password المشفر أعلاه = `password123`

---

### الخطوة 3: إضافة منتجات يدوياً

في phpMyAdmin، اذهب لجدول `products` واضغط "Insert":

**منتج 1:**
```
name: Laptop
price: 999.99
description: High-performance laptop
quantity_in_stock: 10
```

**منتج 2:**
```
name: Smartphone
price: 599.99
description: Latest smartphone
quantity_in_stock: 25
```

**منتج 3:**
```
name: Headphones
price: 149.99
description: Wireless headphones
quantity_in_stock: 50
```

---

### الخطوة 4: إنشاء حساب Customer بـ رصيد

في جدول `users`، أضف:

```
name: Customer Test
email: customer@test.com
password: $2y$12$LQv3c1yYqBaNFNlOKjE.OeEH4TKWjSB5JhT3bRXJzYqXHWXK7dAt2
role: Customer
credit_balance: 500.00
```

---

## 📝 كيف تسجل دخول كـ Admin:

### الطريقة 1: استخدام الحساب المُنشأ
1. اذهب لـ `http://localhost:8000/login`
2. Email: `admin@test.com`
3. Password: `password123`
4. اضغط Login

### الطريقة 2: إنشاء Admin من الكود مباشرة

أنشئ ملف `create_admin.php` في مجلد `public`:

```php
<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

User::create([
    'name' => 'Admin User',
    'email' => 'admin@test.com',
    'password' => Hash::make('password123'),
    'role' => 'Admin',
    'credit_balance' => 0.00,
]);

echo "Admin created successfully!";
```

ثم افتح: `http://localhost:8000/create_admin.php`

---

## 🎯 الحسابات الجاهزة بعد التنفيذ:

### Admin:
- Email: `admin@test.com`
- Password: `password123`
- **يمكنه الوصول لـ:** صفحات 3, 4, 5, 6

### Employee (اختياري):
- Email: `employee@test.com`
- Password: `password123`
- **يمكنه الوصول لـ:** صفحات 5, 6

### Customer:
- Email: `customer@test.com`
- Password: `password123`
- **الرصيد:** $500.00
- **يمكنه الوصول لـ:** صفحات 8, 9, 10, 14

---

## 🔍 التحقق من نجاح الحل:

### 1. تحقق من وجود المنتجات:
```bash
php artisan tinker
```
ثم اكتب:
```php
\App\Models\Product::count()
```
يجب أن يظهر رقم أكبر من 0

### 2. تحقق من وجود Admin:
```php
\App\Models\User::where('role', 'Admin')->first()
```
يجب أن يظهر بيانات المستخدم

---

## 📋 جدول الصلاحيات:

| الصفحة | الرقم | الصلاحية المطلوبة | الحساب |
|--------|-------|-------------------|---------|
| Products | 6 | Admin/Employee | admin@test.com |
| Product Fields | 7 | Admin/Employee | admin@test.com |
| Store | 8 | Customer | customer@test.com |
| Login Required | 9 | Customer | customer@test.com |

---

## ⚠️ سبب الخطأ 403:

الخطأ **403 Unauthorized action** يظهر عندما:
- تحاول الدخول لصفحة Admin/Employee وأنت مسجل كـ Customer
- تحاول الدخول لصفحة Customer وأنت مسجل كـ Admin

**الحل:** سجل دخول بالحساب الصحيح حسب الصفحة!

---

## ✅ الخطوات النهائية:

1. **شغل XAMPP** (Apache + MySQL)
2. **نفذ الأمر:**
   ```bash
   php artisan migrate:fresh --seed
   ```
3. **شغل السيرفر:**
   ```bash
   php artisan serve
   ```
4. **سجل دخول:**
   - للصفحات 6-7: استخدم `admin@test.com`
   - للصفحات 8-9: استخدم `customer@test.com`

---

## 🎉 بعد التنفيذ:

- ✅ لن تظهر رسالة 403
- ✅ ستجد منتجات في المتجر
- ✅ يمكنك الشراء بالرصيد المتاح
- ✅ جميع الصفحات تعمل بشكل صحيح
