class Exercise {
  Exercise(this.data);
  final Map<String, dynamic> data;
  String get name => data['name'] as String;
  String get muscle => data['muscle_group'] as String;
  String get equipment => data['equipment'] as String;
  String? get image => data['image_path'] as String?;
  bool get timed => data['is_timed'] as bool;
}

class PlanEntry {
  PlanEntry({
    required this.name,
    required this.sets,
    required this.target,
    required this.rest,
  });
  factory PlanEntry.fromJson(Map<String, dynamic> json) => PlanEntry(
    name: json['name'],
    sets: json['target_sets'],
    target: json['target_reps'],
    rest: json['rest_seconds'],
  );
  final String name;
  final int sets;
  final String target;
  final int rest;
  Map<String, dynamic> toJson() => {
    'name': name,
    'target_sets': sets,
    'target_reps': target,
    'rest_seconds': rest,
  };
}

class WorkoutDay {
  WorkoutDay(this.data);
  final Map<String, dynamic> data;
  String get name => data['day_name'];
  String get description => data['description'];
  String get type => data['day_type'];
  String get title => switch (name) {
    'Monday' => 'Push',
    'Tuesday' => 'Pull',
    'Wednesday' => 'Legs',
    'Thursday' => 'Upper',
    'Friday' => 'Lower',
    'Sunday' => 'Full rest',
    _ => 'Active recovery',
  };
  List<PlanEntry> get exercises => (data['exercises'] as List)
      .map((e) => PlanEntry.fromJson(Map<String, dynamic>.from(e)))
      .toList();
  List<PlanEntry> get warmup => (data['warmup'] as List)
      .map((e) => PlanEntry.fromJson(Map<String, dynamic>.from(e)))
      .toList();
  String get cooldown => (data['cooldown'] as List).join('\n');
}

class SetLog {
  SetLog({
    required this.entry,
    required this.number,
    this.warmup = false,
    this.done = false,
    this.weight,
    this.reps,
    this.seconds,
  });
  factory SetLog.fromJson(Map<String, dynamic> json) => SetLog(
    entry: PlanEntry.fromJson(json['entry']),
    number: json['number'],
    warmup: json['warmup'],
    done: json['done'],
    weight: (json['weight'] as num?)?.toDouble(),
    reps: json['reps'],
    seconds: json['seconds'],
  );
  final PlanEntry entry;
  final int number;
  final bool warmup;
  bool done;
  double? weight;
  int? reps;
  int? seconds;
  Map<String, dynamic> toJson() => {
    'entry': entry.toJson(),
    'number': number,
    'warmup': warmup,
    'done': done,
    'weight': weight,
    'reps': reps,
    'seconds': seconds,
  };
  String get result => seconds != null
      ? '${seconds! ~/ 60}m ${seconds! % 60}s'
      : '${weight ?? 0} kg × ${reps ?? 0} reps';
}

class WorkoutSession {
  WorkoutSession({
    required this.day,
    required this.title,
    required this.started,
    required this.sets,
    required this.cooldown,
    this.finished,
  });
  factory WorkoutSession.fromJson(Map<String, dynamic> json) => WorkoutSession(
    day: json['day'],
    title: json['title'],
    started: DateTime.parse(json['started']),
    finished: json['finished'] == null
        ? null
        : DateTime.parse(json['finished']),
    cooldown: json['cooldown'],
    sets: (json['sets'] as List).map((e) => SetLog.fromJson(e)).toList(),
  );
  final String day;
  final String title;
  final DateTime started;
  final List<SetLog> sets;
  final String cooldown;
  DateTime? finished;
  int get completed => sets.where((s) => s.done).length;
  Map<String, dynamic> toJson() => {
    'day': day,
    'title': title,
    'started': started.toIso8601String(),
    'finished': finished?.toIso8601String(),
    'cooldown': cooldown,
    'sets': sets.map((s) => s.toJson()).toList(),
  };
}
