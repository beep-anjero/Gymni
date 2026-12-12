import 'dart:io';
import 'dart:convert';
import 'dart:ui' as ui;

import 'package:flutter/rendering.dart';
import 'package:flutter/services.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:material_ui/material_ui.dart';
import 'package:gymni/main.dart';
import 'package:gymni/store.dart';

void main() {
  TestWidgetsFlutterBinding.ensureInitialized();
  late Directory directory;
  late GymniStore store;

  setUpAll(() async {
    final config = jsonDecode(
      await File('.dart_tool/package_config.json').readAsString(),
    );
    final flutter = (config['packages'] as List).firstWhere(
      (p) => p['name'] == 'flutter',
    );
    final fonts = Uri.parse('${flutter['rootUri']}/')
        .resolve('../../bin/cache/artifacts/material_fonts/');
    await (FontLoader('Roboto')..addFont(
          File.fromUri(fonts.resolve('roboto-regular.ttf'))
              .readAsBytes()
              .then(ByteData.sublistView),
        ))
        .load();
    await (FontLoader(
      'MaterialIcons',
    )..addFont(rootBundle.load('fonts/MaterialIcons-Regular.otf'))).load();
  });

  Future<void> settleSaves(WidgetTester tester) async {
    for (var attempt = 0; attempt < 200 && store.saving; attempt++) {
      await tester.runAsync(
        () => Future<void>.delayed(const Duration(milliseconds: 10)),
      );
      await tester.pump();
    }
    expect(store.saving, isFalse);
    await tester.pumpAndSettle();
  }

  setUp(() async {
    directory = await Directory.systemTemp.createTemp('gymni_test_');
    store = GymniStore(directory);
    await store.load();
  });
  tearDown(() async {
    store.dispose();
    await directory.delete(recursive: true);
  });

  test('workout, undo, timer, history, and weight survive reopening', () async {
    await store.start(store.days[2]);
    final timed = store.active!.sets.indexWhere(
      (set) => set.entry.name == 'Planks',
    );
    await store.logSet(timed, seconds: 45);
    final weighted = store.active!.sets.indexWhere((set) => !set.warmup);
    await store.logSet(weighted, weight: 20, reps: 10);
    final timer = store.restUntil;

    final reopened = GymniStore(directory);
    await reopened.load();
    expect(reopened.active!.completed, 2);
    expect(reopened.active!.sets[timed].seconds, 45);
    expect(reopened.restUntil, timer);
    await reopened.undoSet(weighted);
    expect(reopened.active!.completed, 1);
    expect(reopened.restUntil, isNull);
    await reopened.logSet(weighted, weight: 22.5, reps: 12);
    await reopened.finish();
    await reopened.logWeight(70);
    await reopened.logWeight(69.5);
    await store.load();
    expect(store.active, isNull);
    expect(store.history.single.completed, 2);
    expect(
      store.lastWeight(store.history.single.sets[weighted].entry.name),
      22.5,
    );
    expect(store.weights.single['kg'], 69.5);
    reopened.dispose();
  });

  test('plan editing preserves the active workout snapshot and prevents replacement', () async {
    final day = store.days.first;
    await store.start(day);
    final count = store.active!.sets.length;
    await store.updatePlan(day, day.exercises.reversed.toList());
    expect(store.active!.sets.length, count);
    expect(store.active!.sets.last.entry.name, day.exercises.last.name);
    expect(store.days.first.exercises.first.name, day.exercises.last.name);
    await expectLater(store.start(store.days[1]), throwsStateError);
    await expectLater(store.logSet(0, seconds: -1), throwsArgumentError);
    await store.discard();
    await store.load();
    expect(store.active, isNull);
    expect(store.history, isEmpty);
  });

  testWidgets('placeholder images render for the newly added exercises', (
    tester,
  ) async {
    await tester.pumpWidget(GymniApp(store: store));
    await tester.pumpAndSettle();
    await tester.tap(find.text('Plan').last);
    await tester.pumpAndSettle();
    await tester.tap(find.text('Pull'));
    await tester.pumpAndSettle();
    await tester.scrollUntilVisible(find.text('Cable Face Pulls'), 250);
    await tester.tap(find.text('Cable Face Pulls'));
    await tester.pumpAndSettle();
    expect(find.text('Exercise guide'), findsOneWidget);
    expect(tester.takeException(), isNull);
    await tester.pumpWidget(const SizedBox());
  });

  test(
    'existing saved plans upgrade once while history and active logs survive',
    () async {
      await store.start(store.days.first);
      await store.logSet(0, weight: 20, reps: 10);
      await store.finish();
      await store.start(store.days[1]);
      final savedFile = File('${directory.path}/gymni.json');
      final legacy =
          jsonDecode(await savedFile.readAsString()) as Map<String, dynamic>;
      legacy.remove('routine_revision');
      (legacy['days'] as List)[0]['exercises'] = [];
      await savedFile.writeAsString(jsonEncode(legacy));
      await store.load();
      expect(store.days.map((day) => day.exercises.length).toList(), [
        6,
        6,
        6,
        6,
        6,
        2,
        0,
      ]);
      expect(store.days[3].exercises[3].sets, 4);
      expect(store.days[2].exercises.last.name, 'Planks');
      expect(store.exercise('Planks').timed, isTrue);
      expect(store.profile['height_cm'], 177);
      expect(store.profile['weight_kg'], 65);
      expect(store.history.single.sets.first.weight, 20);
      expect(store.active!.title, 'Pull');
      final names = store.planExercises
          .map((exercise) => exercise.name)
          .toSet();
      expect(
        names,
        containsAll([
          'Cable Face Pulls',
          'Preacher Curl',
          'Seated Machine Row',
        ]),
      );
      expect(names.contains('Dumbbell Stiff Leg Deadlift'), isFalse);
      await store.updatePlan(
        store.days.first,
        store.days.first.exercises.reversed.toList(),
      );
      final first = store.days.first.exercises.first.name;
      await store.load();
      expect(store.days.first.exercises.first.name, first);
    },
  );

  testWidgets(
    'dashboard, plan, logging, history and progress work at phone width',
    (tester) async {
      tester.view.physicalSize = const Size(390, 844);
      tester.view.devicePixelRatio = 1;
      addTearDown(tester.view.resetPhysicalSize);
      addTearDown(tester.view.resetDevicePixelRatio);
      final capture = GlobalKey();
      await tester.pumpWidget(
        RepaintBoundary(
          key: capture,
          child: GymniApp(store: store),
        ),
      );
      await tester.pumpAndSettle();
      expect(find.textContaining('TODAY /'), findsOneWidget);
      final boundary =
          capture.currentContext!.findRenderObject()! as RenderRepaintBoundary;
      await tester.runAsync(() async {
        final image = await boundary.toImage(pixelRatio: 1);
        final bytes = await image.toByteData(format: ui.ImageByteFormat.png);
        await Directory('build').create();
        await File('build/dashboard.png')
            .writeAsBytes(bytes!.buffer.asUint8List());
        image.dispose();
      });

      await tester.tap(find.text('Plan').last);
      await tester.pumpAndSettle();
      await tester.tap(find.text('Push'));
      await tester.pumpAndSettle();
      await tester.tap(find.text('Start workout'));
      await settleSaves(tester);
      expect(find.textContaining('sets completed'), findsOneWidget);
      await tester.tap(find.text('Log set').first);
      await tester.pumpAndSettle();
      await tester.enterText(find.byType(TextFormField).first, '20');
      await tester.enterText(find.byType(TextFormField).last, '10');
      await tester.tap(find.text('Save set'));
      await tester.pumpAndSettle();
      await settleSaves(tester);
      expect(find.text('20.0 kg × 10 reps'), findsOneWidget);
      expect(tester.takeException(), isNull);

      // Return to the dashboard while keeping the active session saved.
      await tester.pageBack();
      await tester.pumpAndSettle();
      await tester.pageBack();
      await tester.pumpAndSettle();
      await tester.tap(find.text('History').last);
      await tester.pumpAndSettle();
      expect(find.text('Workout history'), findsOneWidget);
      await tester.tap(find.text('Progress').last);
      await tester.pumpAndSettle();
      await tester.tap(find.text('Log weight'));
      await tester.pumpAndSettle();
      await tester.enterText(find.byType(TextFormField), '68.5');
      await tester.tap(find.text('Save'));
      await tester.pumpAndSettle();
      await settleSaves(tester);
      expect(find.text('68.5 kg'), findsOneWidget);
      expect(tester.takeException(), isNull);
      await tester.pumpWidget(const SizedBox());
    },
  );
}
