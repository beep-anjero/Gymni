import 'package:material_ui/material_ui.dart';

import 'main.dart';
import 'models.dart';
import 'store.dart';

class PlanScreen extends StatelessWidget {
  const PlanScreen({super.key, required this.store, required this.openWorkout});
  final GymniStore store;
  final VoidCallback openWorkout;
  @override
  Widget build(BuildContext context) => ListView(
    padding: const EdgeInsets.all(20),
    children: [
      const SectionTitle('Your weekly plan'),
      const Text(
        'PPL × UL · Five lifting days, Monday–Friday.',
        style: TextStyle(color: Color(0xFF9AA1A0)),
      ),
      const SizedBox(height: 20),
      for (final day in store.days)
        Card(
          child: ListTile(
            contentPadding: const EdgeInsets.all(18),
            title: Text(
              day.title,
              style: const TextStyle(fontWeight: FontWeight.w700),
            ),
            subtitle: Text('${day.name} · ${day.exercises.length} exercises'),
            trailing: const Icon(Icons.chevron_right),
            onTap: () => Navigator.push(
              context,
              MaterialPageRoute(
                builder: (_) => PlanDayScreen(
                  store: store,
                  dayName: day.name,
                  openWorkout: openWorkout,
                ),
              ),
            ),
          ),
        ),
    ],
  );
}

class PlanDayScreen extends StatelessWidget {
  const PlanDayScreen({
    super.key,
    required this.store,
    required this.dayName,
    required this.openWorkout,
  });
  final GymniStore store;
  final String dayName;
  final VoidCallback openWorkout;
  @override
  Widget build(BuildContext context) => ListenableBuilder(
    listenable: store,
    builder: (context, _) {
      final day = store.days.firstWhere((d) => d.name == dayName);
      return Scaffold(
        appBar: AppBar(title: Text('$dayName · ${day.title}')),
        body: ListView(
          padding: const EdgeInsets.all(20),
          children: [
            Text(day.description, style: const TextStyle(height: 1.6)),
            const SizedBox(height: 20),
            if (day.exercises.isNotEmpty || store.active != null)
              FilledButton.icon(
                icon: const Icon(Icons.play_arrow),
                label: Text(
                  store.active == null
                      ? 'Start workout'
                      : 'Resume active workout',
                ),
                onPressed: store.saving
                    ? null
                    : () async {
                        if (store.active != null ||
                            await saveAction(context, () => store.start(day))) {
                          if (context.mounted) openWorkout();
                        }
                      },
              ),
            if (day.warmup.isNotEmpty) ...[
              const SectionTitle('Warm-up'),
              for (final entry in day.warmup)
                ExerciseTile(store: store, entry: entry),
            ],
            SectionTitle(
              'Exercises',
              action: IconButton(
                tooltip: 'Add exercise',
                icon: const Icon(Icons.add),
                onPressed: store.saving ? null : () => editEntry(context, day),
              ),
            ),
            for (var i = 0; i < day.exercises.length; i++)
              ExerciseTile(
                store: store,
                entry: day.exercises[i],
                trailing: PopupMenuButton<String>(
                  enabled: !store.saving,
                  onSelected: (value) async {
                    final entries = day.exercises;
                    if (value == 'edit') {
                      await editEntry(context, day, index: i);
                      return;
                    }
                    if (value == 'remove') {
                      if (!await confirmAction(
                        context,
                        'Remove exercise?',
                        'Remove ${entries[i].name} from $dayName?',
                        'Remove',
                      )) {
                        return;
                      }
                      entries.removeAt(i);
                    } else {
                      final target = value == 'up' ? i - 1 : i + 1;
                      final item = entries.removeAt(i);
                      entries.insert(target, item);
                    }
                    if (context.mounted) {
                      await saveAction(
                        context,
                        () => store.updatePlan(day, entries),
                      );
                    }
                  },
                  itemBuilder: (_) => [
                    const PopupMenuItem(
                      value: 'edit',
                      child: Text('Edit targets'),
                    ),
                    if (i > 0)
                      const PopupMenuItem(value: 'up', child: Text('Move up')),
                    if (i < day.exercises.length - 1)
                      const PopupMenuItem(
                        value: 'down',
                        child: Text('Move down'),
                      ),
                    const PopupMenuItem(value: 'remove', child: Text('Remove')),
                  ],
                ),
              ),
            if (day.cooldown.isNotEmpty) ...[
              const SectionTitle('Cool down'),
              Text(day.cooldown, style: const TextStyle(height: 1.6)),
            ],
          ],
        ),
      );
    },
  );

  Future<void> editEntry(
    BuildContext context,
    WorkoutDay day, {
    int? index,
  }) async {
    final entry = index == null ? null : day.exercises[index];
    final result = await showDialog<PlanEntry>(
      context: context,
      builder: (_) => PlanEditor(exercises: store.planExercises, entry: entry),
    );
    if (result == null || !context.mounted) return;
    final entries = day.exercises;
    if (index == null) {
      entries.add(result);
    } else {
      entries[index] = result;
    }
    await saveAction(context, () => store.updatePlan(day, entries));
  }
}

class PlanEditor extends StatefulWidget {
  const PlanEditor({super.key, required this.exercises, this.entry});
  final List<Exercise> exercises;
  final PlanEntry? entry;
  @override
  State<PlanEditor> createState() => _PlanEditorState();
}

class _PlanEditorState extends State<PlanEditor> {
  final form = GlobalKey<FormState>();
  late String name = widget.entry?.name ?? widget.exercises.first.name;
  late final sets = TextEditingController(text: '${widget.entry?.sets ?? 3}');
  late final target = TextEditingController(
    text: widget.entry?.target ?? '8-12 reps',
  );
  late final rest = TextEditingController(text: '${widget.entry?.rest ?? 90}');
  @override
  void dispose() {
    sets.dispose();
    target.dispose();
    rest.dispose();
    super.dispose();
  }

  String? integer(String? value, int min, int max) {
    final number = int.tryParse(value ?? '');
    return number == null || number < min || number > max
        ? 'Enter $min–$max'
        : null;
  }

  @override
  Widget build(BuildContext context) => AlertDialog(
    title: Text(widget.entry == null ? 'Add exercise' : 'Edit targets'),
    content: SizedBox(
      width: 360,
      child: Form(
        key: form,
        child: SingleChildScrollView(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              DropdownButtonFormField<String>(
                initialValue: name,
                isExpanded: true,
                decoration: const InputDecoration(labelText: 'Exercise'),
                items: widget.exercises
                    .map(
                      (e) => DropdownMenuItem(
                        value: e.name,
                        child: Text(e.name, overflow: TextOverflow.ellipsis),
                      ),
                    )
                    .toList(),
                onChanged: (value) => name = value!,
              ),
              const SizedBox(height: 16),
              TextFormField(
                controller: sets,
                keyboardType: TextInputType.number,
                decoration: const InputDecoration(labelText: 'Sets'),
                validator: (v) => integer(v, 1, 20),
              ),
              const SizedBox(height: 16),
              TextFormField(
                controller: target,
                decoration: const InputDecoration(
                  labelText: 'Target reps or duration',
                ),
                validator: (v) =>
                    v == null || v.trim().isEmpty ? 'Enter a target' : null,
              ),
              const SizedBox(height: 16),
              TextFormField(
                controller: rest,
                keyboardType: TextInputType.number,
                decoration: const InputDecoration(labelText: 'Rest (seconds)'),
                validator: (v) => integer(v, 0, 1800),
              ),
            ],
          ),
        ),
      ),
    ),
    actions: [
      TextButton(
        onPressed: () => Navigator.pop(context),
        child: const Text('Cancel'),
      ),
      FilledButton(
        onPressed: () {
          if (form.currentState!.validate()) {
            Navigator.pop(
              context,
              PlanEntry(
                name: name,
                sets: int.parse(sets.text),
                target: target.text.trim(),
                rest: int.parse(rest.text),
              ),
            );
          }
        },
        child: const Text('Save'),
      ),
    ],
  );
}

class ExerciseTile extends StatelessWidget {
  const ExerciseTile({
    super.key,
    required this.store,
    required this.entry,
    this.trailing,
  });
  final GymniStore store;
  final PlanEntry entry;
  final Widget? trailing;
  @override
  Widget build(BuildContext context) => Card(
    child: ListTile(
      contentPadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
      leading: ClipRRect(
        borderRadius: BorderRadius.circular(12),
        child: ExerciseImage(exercise: store.exercise(entry.name), size: 56),
      ),
      title: Text(
        entry.name,
        style: const TextStyle(fontWeight: FontWeight.w600),
      ),
      subtitle: Text('${entry.sets} sets · ${entry.target}'),
      trailing: trailing ?? const Icon(Icons.chevron_right),
      onTap: () => Navigator.push(
        context,
        MaterialPageRoute(
          builder: (_) => ExerciseDetail(exercise: store.exercise(entry.name)),
        ),
      ),
    ),
  );
}

class ExerciseImage extends StatelessWidget {
  const ExerciseImage({super.key, required this.exercise, required this.size});
  final Exercise exercise;
  final double size;
  @override
  Widget build(BuildContext context) => SizedBox(
    width: size,
    height: size,
    child: exercise.image == null
        ? Icon(Icons.fitness_center, size: size * 0.4, color: forest)
        : Image.asset(exercise.image!, fit: BoxFit.contain),
  );
}

class ExerciseDetail extends StatelessWidget {
  const ExerciseDetail({super.key, required this.exercise});
  final Exercise exercise;
  @override
  Widget build(BuildContext context) => Scaffold(
    appBar: AppBar(title: const Text('Exercise guide')),
    body: ListView(
      padding: const EdgeInsets.all(24),
      children: [
        ExerciseImage(exercise: exercise, size: 230),
        const SizedBox(height: 24),
        Text(
          exercise.name,
          style: Theme.of(context).textTheme.headlineSmall
              ?.copyWith(fontWeight: FontWeight.w700),
        ),
        const SizedBox(height: 8),
        Text('${exercise.muscle} · ${exercise.equipment}'),
        for (final section in {
          'Set up': 'setup_instructions',
          'Movement': 'instructions',
          'Breathing': 'breathing_technique',
          'Common mistakes': 'common_mistakes',
          'Safety': 'safety_notes',
        }.entries) ...[
          SectionTitle(section.key),
          Text(
            exercise.data[section.value],
            style: const TextStyle(height: 1.6),
          ),
        ],
      ],
    ),
  );
}
