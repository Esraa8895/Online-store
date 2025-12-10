# online store

نظام إدارة مخزون (Products • Stock • Reports • Alerts) مبني باستخدام Laravel 12 API ويوفّر إدارة كاملة للمنتجات، عمليات الإضافة والسحب، نظام التنبيهات، والتقارير.

## وصف المشروع
هذا المشروع يوفّر API متكامل لإدارة المخزون داخل نظام مخصّص للشركات والمتاجر.
يتيح:

- إدارة المنتجات
- إدارة عمليات المخزون (Stock In / Out)
- إنشاء تنبيهات عند انخفاض المخزون
- عرض وإغلاق التنبيهات
- تقارير كاملة
- تسجيل كل العمليات

##  المزايا الأساسية

###  المنتجات
- إضافة / تعديل / حذف
- min_stock
- stock_count

### عمليات المخزون
- Stock In
- Stock Out
- Log لكل عملية

###  التنبيهات
- تنبيه تلقائي عند انخفاض الكمية
- إغلاق التنبيه تلقائيًا أو يدويًا
- عرض كل التنبيهات المفتوحة

###  التقارير
- تقرير الكميات الحالية
- تقرير المنتجات المنخفضة
- سجل العمليات لمنتج معيّن

# طريقة التثبيت والتشغيل

### 1. نسخ المشروع
```
git clone <project-link>
cd project-folder
```

### 2. تنصيب البكجات
```
composer install
```

### 3. إنشاء ملف البيئة
```
cp .env.example .env
```

### 4. توليد المفتاح

php artisan key:generate


### 5. إعداد قاعدة البيانات داخل .env

DB_DATABASE=inventory_db
DB_USERNAME=root
DB_PASSWORD=


### 6. تشغيل migration

php artisan migrate


### 7. إضافة بيانات تجريبية (اختياري)

php artisan db:seed


### 8. تشغيل السيرفر

php artisan serve

# نقاط الـ API

## المنتجات

| GET | /products | عرض |
| POST | /products | إضافة |
| PUT | /products/{id} | تعديل |
| DELETE | /products/{id} | حذف |

## عمليات المخزون

| POST | /stock/in | إضافة كمية |
| POST | /stock/out | سحب كمية |
| GET | /stock/history/{product_id} | سجل العمليات |

## التقارير

| GET | /reports/stock-levels | تقرير الكميات |
| GET | /reports/low-stock | المنتجات المنخفضة |
| POST | /reports/history | تاريخ منتج |

## التنبيهات

| GET | /alerts | عرض التنبيهات |
| POST | /alerts/close/{id} | إغلاق |

#  المتطلبات
- PHP 8.1+
- Laravel 12
- MySQL
- Composer

 التقنيات المستخدمة

Laravel 12

PHP 8.2

MySQL

JWT Auth

Postman API Testing
