# Filament Neshan Map Plugin

پکیج Filament برای نقشه نشن با قابلیت‌های Geocoding، Reverse Geocoding، جستجو، پیدا کردن مترو/اتوبوس و محاسبه مسافت.

## نصب

```bash
composer require your-vendor/filament-neshan-map
```

## تنظیمات

در فایل `.env` کلید API نشن را اضافه کنید:

```
NESHAN_MAP_API_KEY=your-api-key-here
```

پیکربندی را publish کنید (اختیاری):

```bash
php artisan vendor:publish --tag="filament-neshan-map-config"
```

## استفاده

### استفاده به عنوان Widget

در فایل `AppServiceProvider` یا هر Service Provider دیگر:

```php
use Filament\Facades\Filament;
use YourVendor\FilamentNeshanMap\MapWidget;

public function boot(): void
{
    Filament::serving(function () {
        Filament::registerWidgets([
            MapWidget::class,
        ]);
    });
}
```

یا در صفحه Filament خود:

```php
use YourVendor\FilamentNeshanMap\MapWidget;

protected function getHeaderWidgets(): array
{
    return [
        MapWidget::class,
    ];
}
```

### استفاده به عنوان Livewire Component

```blade
<livewire:neshan-map-widget />
```

## قابلیت‌ها

- ✅ **Geocoding**: تبدیل آدرس به مختصات جغرافیایی
- ✅ **Reverse Geocoding**: تبدیل مختصات به آدرس
- ✅ **جستجوی Autocomplete**: جستجوی آدرس با پیشنهادات خودکار
- ✅ **پیدا کردن نزدیک‌ترین مترو**: یافتن نزدیک‌ترین ایستگاه مترو
- ✅ **پیدا کردن نزدیک‌ترین اتوبوس**: یافتن نزدیک‌ترین ایستگاه اتوبوس
- ✅ **محاسبه مسافت**: محاسبه فاصله تا مترو/اتوبوس
- ✅ **UI زیبا و ریسپانسیو**: رابط کاربری مدرن و سازگار با موبایل
- ✅ **قابلیت Drag & Drop**: امکان جابه‌جایی مارکر روی نقشه

## نیازمندی‌ها

- PHP >= 8.1
- Laravel >= 10.0
- Filament >= 3.0
- Livewire >= 3.0
- کلید API نشن

## دریافت کلید API

برای دریافت کلید API نشن به [وبسایت نشن](https://developer.neshan.org/) مراجعه کنید.

## پشتیبانی

برای گزارش باگ یا درخواست قابلیت جدید، لطفاً یک Issue در GitHub ایجاد کنید.

