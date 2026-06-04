# Mobile App

This folder contains the iOS and Android version of Cake Configurator.

The app is built with Capacitor, so the same mobile wizard is packaged for:

- iOS through Xcode.
- Android through Android Studio.

The mobile app sends orders to the PHP endpoint:

```text
https://reg-events.ru/tort/submit_order.php
```

Change this URL in:

```text
mobile/www/assets/app-config.js
```

## Requirements

- Node.js LTS.
- Xcode for iOS builds.
- Android Studio with a recent Android SDK.
- For Google Play, target Android 15 / API 35 or newer.

Capacitor v8 is used because it is the current Capacitor documentation version.

## First Setup

```bash
cd mobile
npm install
npm run add:android
npm run add:ios
npm run sync
```

The generated `android/` and `ios/` folders can then be opened in Android Studio and Xcode.

## Android

```bash
cd mobile
npm run sync
npm run open:android
```

In Android Studio:

1. Check that the project targets Android 15 / API 35 or newer.
2. Set the package name, signing config, version code, and version name.
3. Build an APK or Android App Bundle.

## iOS

```bash
cd mobile
npm run sync
npm run open:ios
```

In Xcode:

1. Select the Apple developer team.
2. Set bundle identifier, signing, version, and build number.
3. Build for simulator or archive for App Store Connect.

## What Is Included

- English-first mobile wizard.
- Language switcher for English, Spanish, and Russian.
- Guest count to recommended cake weight calculation.
- Filling cards with photos.
- Print upload.
- Cake board inscription.
- Delivery date and address.
- Price estimate.
- Order submission to the existing PHP/MySQL backend.

