import 'dart:convert';
import 'dart:io';

import 'package:flutter/foundation.dart';
import 'package:flutter/services.dart';

import 'models.dart';

class GymniStore extends ChangeNotifier {
  GymniStore(this.directory);
  final Directory directory;
  late Map<String, dynamic> content;
  Map<String, dynamic> _state = {'version': 1, 'history': [], 'weights': []};
  bool saving = false;
  File get _file => File('${directory.path}/gymni.json');

  Future<void> load() async {
    content = jsonDecode(await rootBundle.loadString('assets/content.json'));
    if (await _file.exists()) {
      final saved =
          jsonDecode(await _file.readAsString()) as Map<String, dynamic>;
      if (saved['version'] != 1) {
        throw const FormatException('Unsupported saved data version');
      }
      _state = saved;
    }
    if ((_state['routine_revision'] as int? ?? 0) <
        content['routine_revision']) {
      await _commit((state) {
        state['days'] = content['days'];
        state['routine_revision'] = content['routine_revision'];
      });
    }
    // Validate saved content before presenting editable screens.
    days;
    history;
    active;
    weights;
    notifyListeners();
  }

  List<WorkoutDay> get days => ((_state['days'] ?? content['days']) as List)
      .map((d) => WorkoutDay(Map<String, dynamic>.from(d)))
      .toList();
  List<Exercise> get exercises => (content['exercises'] as List)
      .map((e) => Exercise(Map<String, dynamic>.from(e)))
      .toList();
  List<Exercise> get planExercises {
    final names = (content['days'] as List)
        .expand((day) => day['exercises'] as List)
        .map((entry) => entry['name'])
        .toSet();
    return exercises
        .where((exercise) => names.contains(exercise.name))
        .toList();
  }

  Exercise exercise(String name) => exercises.firstWhere(
    (e) => e.name == (name == 'Plank' ? 'Planks' : name),
  );
  Map<String, dynamic> get profile => content['profile'];
  WorkoutDay get today => days[DateTime.now().weekday - 1];
  WorkoutSession? get active => _state['active'] == null
      ? null
      : WorkoutSession.fromJson(_state['active']);
  List<WorkoutSession> get history => (_state['history'] as List)
      .map((s) => WorkoutSession.fromJson(s))
      .toList()
      .reversed
      .toList();
  List<Map<String, dynamic>> get weights => (_state['weights'] as List)
      .map((w) => Map<String, dynamic>.from(w))
      .toList();
  DateTime? get restUntil =>
      _state['restUntil'] == null ? null : DateTime.parse(_state['restUntil']);
  Map<String, dynamic> get nutrition => content['nutrition'];

  Future<void> _commit(void Function(Map<String, dynamic>) change) async {
    if (saving) {
      throw StateError('A save is already in progress. Please try again.');
    }
    saving = true;
    notifyListeners();
    try {
      final next = jsonDecode(jsonEncode(_state)) as Map<String, dynamic>;
      change(next);
      await directory.create(recursive: true);
      final temporary = File('${_file.path}.tmp');
      await temporary.writeAsString(jsonEncode(next), flush: true);
      await temporary.rename(_file.path);
      _state = next;
    } finally {
      saving = false;
      notifyListeners();
    }
  }

  Future<void> start(WorkoutDay day) => _commit((state) {
    if (state['active'] != null) {
      throw StateError('Resume or discard your current workout first.');
    }
    if (day.exercises.isEmpty) throw StateError('This day has no exercises.');
    final sets = <SetLog>[];
    for (final entry in day.warmup) {
      for (var i = 1; i <= entry.sets; i++) {
        sets.add(SetLog(entry: entry, number: i, warmup: true));
      }
    }
    for (final entry in day.exercises) {
      for (var i = 1; i <= entry.sets; i++) {
        sets.add(SetLog(entry: entry, number: i));
      }
    }
    state['active'] = WorkoutSession(
      day: day.name,
      title: day.title,
      started: DateTime.now(),
      sets: sets,
      cooldown: day.cooldown,
    ).toJson();
    state['restUntil'] = null;
  });

  Future<void> logSet(int index, {double? weight, int? reps, int? seconds}) =>
      _commit((state) {
        final session = WorkoutSession.fromJson(state['active']);
        final set = session.sets[index];
        if (set.done) return;
        if (exercise(set.entry.name).timed) {
          if (seconds == null || seconds < 1 || seconds > 86400) {
            throw ArgumentError('Enter a valid duration.');
          }
          set.seconds = seconds;
        } else {
          if (weight == null ||
              !weight.isFinite ||
              weight < 0 ||
              weight > 999 ||
              reps == null ||
              reps < 1 ||
              reps > 999) {
            throw ArgumentError('Enter a weight from 0–999 kg and 1–999 reps.');
          }
          set.weight = weight;
          set.reps = reps;
        }
        set.done = true;
        state['active'] = session.toJson();
        state['restUntil'] = set.entry.rest == 0
            ? null
            : DateTime.now()
                  .add(Duration(seconds: set.entry.rest))
                  .toIso8601String();
      });

  Future<void> undoSet(int index) => _commit((state) {
    final session = WorkoutSession.fromJson(state['active']);
    session.sets[index].done = false;
    state['active'] = session.toJson();
    state['restUntil'] = null;
  });
  Future<void> skipRest() => _commit((state) => state['restUntil'] = null);
  Future<void> finish() => _commit((state) {
    final session = WorkoutSession.fromJson(state['active']);
    if (session.completed == 0) {
      throw StateError('Log at least one set before finishing.');
    }
    session.finished = DateTime.now();
    (state['history'] as List).add(session.toJson());
    state['active'] = null;
    state['restUntil'] = null;
  });
  Future<void> discard() => _commit((state) {
    state['active'] = null;
    state['restUntil'] = null;
  });
  Future<void> logWeight(double weight) => _commit((state) {
    if (!weight.isFinite || weight < 20 || weight > 500) {
      throw ArgumentError('Enter a weight from 20–500 kg.');
    }
    final date = DateTime.now().toIso8601String().substring(0, 10);
    final entries = state['weights'] as List;
    entries.removeWhere((entry) => entry['date'] == date);
    entries.add({'date': date, 'kg': weight});
  });
  Future<void> updatePlan(WorkoutDay day, List<PlanEntry> entries) => _commit((
    state,
  ) {
    final plans = days.map((d) => Map<String, dynamic>.from(d.data)).toList();
    plans.firstWhere((d) => d['day_name'] == day.name)['exercises'] = entries
        .map((e) => e.toJson())
        .toList();
    state['days'] = plans;
  });
  double? lastWeight(String name) {
    for (final session in history) {
      for (final set in session.sets.reversed) {
        if (set.entry.name == name &&
            set.done &&
            !set.warmup &&
            set.weight != null) {
          return set.weight;
        }
      }
    }
    return null;
  }
}
