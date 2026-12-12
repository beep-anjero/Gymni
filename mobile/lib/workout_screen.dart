import 'dart:async';

import 'package:material_ui/material_ui.dart';

import 'main.dart';
import 'models.dart';
import 'store.dart';
import 'plan_screen.dart';

class WorkoutScreen extends StatefulWidget {
  const WorkoutScreen({super.key, required this.store});
  final GymniStore store;
  @override
  State<WorkoutScreen> createState() => _WorkoutScreenState();
}

class _WorkoutScreenState extends State<WorkoutScreen> {
  Timer? ticker;
  GymniStore get store => widget.store;
  @override
  void initState() {
    super.initState();
    ticker = Timer.periodic(const Duration(seconds: 1), (_) {
      if (mounted) setState(() {});
    });
  }

  @override
  void dispose() {
    ticker?.cancel();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) => ListenableBuilder(
    listenable: store,
    builder: (context, _) {
      final session = store.active;
      if (session == null) {
        return Scaffold(
          appBar: AppBar(),
          body: const Center(child: Text('Workout saved.')),
        );
      }
      final remaining =
          store.restUntil?.difference(DateTime.now()).inSeconds ?? 0;
      return Scaffold(
        appBar: AppBar(
          title: Text(session.title),
          actions: [
            IconButton(
              tooltip: 'Discard workout',
              icon: const Icon(Icons.delete_outline),
              onPressed: store.saving
                  ? null
                  : () async {
                      if (!await confirmAction(
                        context,
                        'Discard workout?',
                        'This removes the current workout and its logged sets.',
                        'Discard',
                      )) {
                        return;
                      }
                      if (!context.mounted) return;
                      if (await saveAction(context, store.discard) &&
                          context.mounted) {
                        Navigator.pop(context);
                      }
                    },
            ),
          ],
        ),
        body: ListView(
          padding: const EdgeInsets.all(20),
          children: [
            Text(
              '${session.completed} of ${session.sets.length} sets completed',
            ),
            const SizedBox(height: 12),
            LinearProgressIndicator(
              value: session.sets.isEmpty
                  ? 0
                  : session.completed / session.sets.length,
              borderRadius: BorderRadius.circular(8),
              minHeight: 8,
            ),
            const SizedBox(height: 12),
            if (remaining > 0)
              Card(
                color: mint,
                child: ListTile(
                  leading: const Icon(Icons.timer_outlined),
                  title: Text(
                    'Rest · ${remaining ~/ 60}:${(remaining % 60).toString().padLeft(2, '0')}',
                  ),
                  trailing: TextButton(
                    onPressed: store.saving
                        ? null
                        : () => saveAction(context, store.skipRest),
                    child: const Text('Skip'),
                  ),
                ),
              ),
            for (var i = 0; i < session.sets.length; i++) ...[
              if (i == 0 ||
                  session.sets[i].warmup != session.sets[i - 1].warmup)
                SectionTitle(
                  session.sets[i].warmup ? 'Warm-up' : 'Working sets',
                ),
              if (session.sets[i].number == 1) ...[
                ExerciseTile(store: store, entry: session.sets[i].entry),
                if (store.lastWeight(session.sets[i].entry.name) != null)
                  Padding(
                    padding: const EdgeInsets.only(bottom: 8),
                    child: Text(
                      'Last used ${store.lastWeight(session.sets[i].entry.name)} kg',
                      style: const TextStyle(color: Color(0xFF9AA1A0)),
                    ),
                  ),
              ],
              Card(
                color: session.sets[i].done ? mint : const Color(0xFF222B2D),
                child: ListTile(
                  leading: CircleAvatar(
                    backgroundColor: const Color(0xFF222B2D),
                    foregroundColor: forest,
                    child: Text('${session.sets[i].number}'),
                  ),
                  title: Text(
                    session.sets[i].done
                        ? session.sets[i].result
                        : session.sets[i].entry.target,
                  ),
                  trailing: session.sets[i].done
                      ? IconButton(
                          tooltip: 'Undo set',
                          icon: const Icon(Icons.undo),
                          onPressed: store.saving
                              ? null
                              : () =>
                                    saveAction(context, () => store.undoSet(i)),
                        )
                      : TextButton(
                          onPressed: store.saving
                              ? null
                              : () => logSet(i, session.sets[i]),
                          child: const Text('Log set'),
                        ),
                ),
              ),
            ],
            const SectionTitle('Cool down'),
            Text(session.cooldown, style: const TextStyle(height: 1.6)),
            const SizedBox(height: 24),
            FilledButton.icon(
              icon: const Icon(Icons.check),
              label: const Text('Finish workout'),
              onPressed: store.saving || session.completed == 0
                  ? null
                  : () async {
                      if (session.completed < session.sets.length &&
                          !await confirmAction(
                            context,
                            'Finish workout?',
                            '${session.sets.length - session.completed} sets remain. Save the sets you completed?',
                            'Finish',
                          )) {
                        return;
                      }
                      if (!context.mounted) return;
                      if (await saveAction(context, store.finish) &&
                          context.mounted) {
                        Navigator.pop(context);
                      }
                    },
            ),
            const SizedBox(height: 24),
          ],
        ),
      );
    },
  );

  Future<void> logSet(int index, SetLog set) async {
    final result = await showDialog<SetValues>(
      context: context,
      builder: (_) => SetEditor(
        set: set,
        timed: store.exercise(set.entry.name).timed,
        previousWeight: store.lastWeight(set.entry.name),
      ),
    );
    if (result == null || !mounted) return;
    await saveAction(
      context,
      () => store.logSet(
        index,
        weight: result.weight,
        reps: result.reps,
        seconds: result.seconds,
      ),
    );
  }
}

class SetValues {
  SetValues({this.weight, this.reps, this.seconds});
  final double? weight;
  final int? reps;
  final int? seconds;
}

class SetEditor extends StatefulWidget {
  const SetEditor({
    super.key,
    required this.set,
    required this.timed,
    this.previousWeight,
  });
  final SetLog set;
  final bool timed;
  final double? previousWeight;
  @override
  State<SetEditor> createState() => _SetEditorState();
}

class _SetEditorState extends State<SetEditor> {
  final form = GlobalKey<FormState>();
  late final weight = TextEditingController(
    text: '${widget.set.weight ?? widget.previousWeight ?? 0}',
  );
  late final reps = TextEditingController(
    text: widget.set.reps?.toString() ?? '',
  );
  late final seconds = TextEditingController(
    text: widget.set.seconds?.toString() ?? '',
  );
  @override
  void dispose() {
    weight.dispose();
    reps.dispose();
    seconds.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) => AlertDialog(
    title: Text('Log set ${widget.set.number}'),
    content: Form(
      key: form,
      child: SingleChildScrollView(
        child: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(widget.set.entry.name),
            const SizedBox(height: 8),
            Text(widget.set.entry.target),
            const SizedBox(height: 20),
            if (widget.timed)
              TextFormField(
                controller: seconds,
                keyboardType: TextInputType.number,
                autofocus: true,
                decoration: const InputDecoration(
                  labelText: 'Duration (seconds)',
                  helperText: '60 seconds = 1 minute',
                ),
                validator: (value) {
                  final n = int.tryParse(value ?? '');
                  return n == null || n < 1 || n > 86400
                      ? 'Enter 1–86400 seconds'
                      : null;
                },
              ),
            if (!widget.timed) ...[
              TextFormField(
                controller: weight,
                keyboardType: const TextInputType.numberWithOptions(
                  decimal: true,
                ),
                decoration: const InputDecoration(
                  labelText: 'Weight (kg)',
                  helperText: 'Use 0 for bodyweight exercises',
                ),
                validator: (value) {
                  final n = double.tryParse(value ?? '');
                  return n == null || !n.isFinite || n < 0 || n > 999
                      ? 'Enter 0–999 kg'
                      : null;
                },
              ),
              const SizedBox(height: 16),
              TextFormField(
                controller: reps,
                keyboardType: TextInputType.number,
                autofocus: true,
                decoration: const InputDecoration(labelText: 'Reps'),
                validator: (value) {
                  final n = int.tryParse(value ?? '');
                  return n == null || n < 1 || n > 999
                      ? 'Enter 1–999 reps'
                      : null;
                },
              ),
            ],
          ],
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
          if (!form.currentState!.validate()) return;
          Navigator.pop(
            context,
            widget.timed
                ? SetValues(seconds: int.parse(seconds.text))
                : SetValues(
                    weight: double.parse(weight.text),
                    reps: int.parse(reps.text),
                  ),
          );
        },
        child: const Text('Save set'),
      ),
    ],
  );
}
