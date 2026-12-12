# Gymni mobile

Flutter app for Android and iOS. It opens directly to the dashboard and works offline.

## Run

Use Flutter 3.50.3 or a compatible newer stable SDK.

```sh
cd mobile
flutter pub get
flutter run
```

For an Android installation package, run `flutter build apk --debug`.
The package is written to `build/app/outputs/flutter-apk/app-debug.apk`.
iOS builds run on a GitHub Actions hosted Mac using `.github/workflows/ios-unsigned.yml`.
The workflow creates an unsigned IPA that can be signed and installed on an iPhone from Windows with a free Apple ID using a sideloading tool.
Free signing expires after seven days, so the app must be refreshed or reinstalled periodically.

## Install on iPhone from Windows with a free Apple ID

1. Open the **Build unsigned Gymni iOS IPA** workflow under this repository's GitHub **Actions** tab. Run it on the `codex/ios-cloud-build` branch and download the `gymni-unsigned-ios` artifact after it succeeds.
2. Unzip the downloaded artifact to obtain `gymni-unsigned.ipa`.
3. On Windows, use a sideloading tool that signs the IPA with your free Apple ID and installs it on a connected iPhone. Follow that tool's current setup instructions for Apple device drivers, account authentication, Developer Mode, and trusting the app.
4. Refresh or reinstall the app before the free signing period expires. Keep the same bundle ID so the app's local workout data can remain on the device.

Never put Apple credentials or private keys in this repository.

## Current functionality

- PPL × UL plan with six exercises each Monday–Friday, Saturday active recovery, and Sunday full rest.
- Goal profile for a lean V-shaped physique at 65 kg and 177 cm.
- Exercise photos, setup, movement, breathing, and safety guidance.
- Warm-up and working sets, timed and weighted logging, undo, rest countdown, resume, finish, and discard.
- Workout history, body-weight entries, and best/latest strength values.
- Existing nutrition guide and image attribution.

Content comes from the repository's seed schedule and exercise library. The app starts with empty workout and weight history.
Routine revision 2 replaces earlier saved schedules once, retaining history, weight entries, and active session snapshots. Later edits to this routine persist across launches.
Thursday defaults to wide-grip lat pulldowns, with seated machine rows available through the exercise editor. Rest timers use 150 seconds for the first two lifts and 75 seconds for the remaining movements.
Logs and plan edits are stored in the application's documents directory as versioned JSON. Writes use a temporary file followed by replacement.
Rest countdowns use a saved deadline and are recalculated on screen refresh. Background notification alerts are pending.
A new weight entry replaces that day's previous entry. Dates use the device's local timezone.

Laravel synchronization, existing database import, custom exercise creation/photo uploads, profile editing, and account features are pending.
Uninstalling the app can remove its local records. Backup/export is pending.

## Check

```sh
flutter analyze
flutter test
```

The tests cover persistent workout state, undo, completion, plan snapshots, weight entries, and navigation/logging at phone width.

## Refresh bundled content

From the repository root, run `php mobile/tool/export_content.php`.
The export reads the checked-in PHP seed content and workout/nutrition definitions without opening the database.
Copy updated exercise images from `public/images/exercises/` into `mobile/assets/images/exercises/`.
The bundled image credits are available inside the app.

Local file storage follows Flutter's [file persistence guidance](https://docs.flutter.dev/cookbook/persistence/reading-writing-files).
