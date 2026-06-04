# Mobile App Guide

The repository includes a mobile app source project in:

```text
mobile/
```

It uses Capacitor so the same lightweight cake wizard can be packaged for iOS and Android.

## Why Capacitor

The cake configurator already has a web-first flow and a PHP/MySQL backend. Capacitor keeps that product logic close to the existing website while allowing native packaging for app stores.

The mobile app opens directly into the order wizard:

1. Guest count.
2. Recommended weight with extra weight buttons.
3. Filling selection with photos.
4. Print on cake and image upload.
5. Cake board inscription.
6. Delivery date.
7. Delivery address.
8. Price estimate and order submit.

## Backend Endpoint

The app submits orders to:

```text
https://reg-events.ru/tort/submit_order.php
```

To change the backend URL, edit:

```text
mobile/www/assets/app-config.js
```

## Server Support

`submit_order.php` supports mobile WebView requests through CORS. Allowed origins are configured with:

```php
const MOBILE_ALLOWED_ORIGINS = 'capacitor://localhost,ionic://localhost,http://localhost,https://localhost';
```

This value lives in `config.example.php` and can be copied into production `config.php`.

## Build iOS

Requirements:

- macOS.
- Node.js LTS.
- Xcode.
- Apple Developer account for distribution.

Commands:

```bash
cd mobile
npm install
npm run add:ios
npm run sync
npm run open:ios
```

In Xcode, set:

- Bundle identifier.
- Team and signing.
- Version and build number.
- App icons and launch screen.

Then archive the app for App Store Connect.

## Build Android

Requirements:

- Node.js LTS.
- Android Studio.
- Recent Android SDK.
- Google Play signing credentials for release.

Commands:

```bash
cd mobile
npm install
npm run add:android
npm run sync
npm run open:android
```

For Google Play, the app should target Android 15 / API 35 or newer.

In Android Studio, set:

- Application ID.
- Version code and version name.
- Signing config.
- Target SDK.

Then build an APK or Android App Bundle.

## Updating App Content

The mobile UI lives in:

```text
mobile/www/
```

Important files:

- `mobile/www/index.html` - app screen structure.
- `mobile/www/assets/mobile.css` - mobile UI styling.
- `mobile/www/assets/mobile.js` - wizard logic and translations.
- `mobile/www/assets/app-config.js` - backend URL and price settings.

After editing, run:

```bash
cd mobile
npm run sync
```

Then rebuild in Xcode or Android Studio.
