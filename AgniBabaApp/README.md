# AGNI BABA — Expo Android APK App

## Build the APK via Expo EAS
1. Install dependencies & EAS CLI:
   ```powershell
   cd E:\JaiShreeAdmin\AgniBabaApp
   npm install
   npm install -g eas-cli
   ```
2. Login to Expo and build the standalone `.apk`:
   ```powershell
   eas login
   eas build -p android --profile preview
   ```
3. Download the generated `.apk` from the Expo build link and upload it to your VPS:
   ```powershell
   scp Agni-Baba.apk root@187.126.118.47:/var/www/jaishree_react/downloads/agni-baba.apk
   ```
   Once uploaded, clicking **Install** or **Add to wishlist** on `https://matkasatta.online` immediately downloads `Agni-Baba.apk`!
