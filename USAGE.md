# راهنمای استفاده از پکیج Filament Neshan Map

## نصب و راه‌اندازی

### 1. نصب پکیج

```bash
composer require your-vendor/filament-neshan-map
```

### 2. تنظیم کلید API

در فایل `.env` کلید API نشن را اضافه کنید:

```env
NESHAN_MAP_API_KEY=your-neshan-api-key-here
```

### 3. Publish کردن Assets (اختیاری)

```bash
php artisan vendor:publish --tag="filament-neshan-map-assets"
```

## استفاده

### استفاده در صفحه Filament

#### روش 1: استفاده به عنوان Widget در Dashboard

در فایل `app/Providers/Filament/AdminPanelProvider.php`:

```php
use YourVendor\FilamentNeshanMap\MapWidget;

public function widgets(): array
{
    return [
        MapWidget::class,
    ];
}
```

#### روش 2: استفاده در صفحه Resource

```php
use YourVendor\FilamentNeshanMap\MapWidget;

protected function getHeaderWidgets(): array
{
    return [
        MapWidget::class,
    ];
}
```

#### روش 3: استفاده به عنوان Livewire Component

در فایل Blade خود:

```blade
<livewire:neshan-map-widget />
```

## قابلیت‌های موجود

### 1. Geocoding (تبدیل آدرس به مختصات)

با تایپ کردن آدرس در فیلد جستجو، به صورت خودکار آدرس به مختصات تبدیل می‌شود.

### 2. Reverse Geocoding (تبدیل مختصات به آدرس)

با کلیک روی نقشه یا جابه‌جایی مارکر، آدرس آن نقطه نمایش داده می‌شود.

### 3. جستجوی Autocomplete

با تایپ حداقل 3 کاراکتر، پیشنهادات آدرس نمایش داده می‌شود.

### 4. پیدا کردن نزدیک‌ترین مترو و اتوبوس

پس از انتخاب یک موقعیت، نزدیک‌ترین ایستگاه مترو و اتوبوس به صورت خودکار پیدا می‌شود.

### 5. محاسبه مسافت

فاصله تا مترو/اتوبوس به صورت خودکار محاسبه و نمایش داده می‌شود.

## سفارشی‌سازی

### تغییر موقعیت اولیه نقشه

در کلاس `MapWidget`:

```php
public ?float $latitude = 35.699756; // عرض جغرافیایی
public ?float $longitude = 51.338076; // طول جغرافیایی
public ?int $zoom = 14; // سطح زوم
```

### تغییر استایل

فایل CSS در مسیر `resources/css/map.css` قابل ویرایش است.

## دریافت کلید API

برای دریافت کلید API نشن:

1. به [وبسایت نشن](https://developer.neshan.org/) مراجعه کنید
2. ثبت‌نام کنید
3. کلید API خود را دریافت کنید

## پشتیبانی

برای گزارش مشکل یا درخواست قابلیت جدید، لطفاً Issue ایجاد کنید.

