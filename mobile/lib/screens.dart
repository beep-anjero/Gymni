import 'package:material_ui/material_ui.dart';
import 'package:flutter/services.dart';

import 'main.dart';
import 'models.dart';
import 'store.dart';
import 'workout_screen.dart';
import 'plan_screen.dart';

class GymniHome extends StatefulWidget {
  const GymniHome({super.key, required this.store});
  final GymniStore store;
  @override
  State<GymniHome> createState() => _GymniHomeState();
}

class _GymniHomeState extends State<GymniHome> {
  int tab = 0;
  GymniStore get store => widget.store;
  void openWorkout() => Navigator.push(
    context,
    MaterialPageRoute(builder: (_) => WorkoutScreen(store: store)),
  );
  @override
  Widget build(BuildContext context) => ListenableBuilder(
    listenable: store,
    builder: (context, _) => Scaffold(
      appBar: AppBar(
        title: Row(
          children: [
            Image.asset('assets/images/gymni-logo-header.png', width: 36, height: 36),
            const SizedBox(width: 10),
            const Text(
              'Gymni',
              style: TextStyle(fontWeight: FontWeight.w800, letterSpacing: -1),
            ),
          ],
        ),
        actions: [
          IconButton(
            tooltip: 'Nutrition and app information',
            icon: const Icon(Icons.more_horiz),
            onPressed: () => Navigator.push(
              context,
              MaterialPageRoute(builder: (_) => MoreScreen(store: store)),
            ),
          ),
        ],
      ),
      body: SafeArea(
        child: Align(
          alignment: Alignment.topCenter,
          child: ConstrainedBox(
            constraints: const BoxConstraints(maxWidth: 680),
            child: switch (tab) {
              0 => dashboard(),
              1 => PlanScreen(store: store, openWorkout: openWorkout),
              2 => history(),
              _ => progress(),
            },
          ),
        ),
      ),
      bottomNavigationBar: NavigationBar(
        selectedIndex: tab,
        onDestinationSelected: (value) => setState(() => tab = value),
        indicatorColor: mint,
        destinations: const [
          NavigationDestination(
            icon: Icon(Icons.home_outlined),
            selectedIcon: Icon(Icons.home),
            label: 'Today',
          ),
          NavigationDestination(
            icon: Icon(Icons.calendar_today_outlined),
            label: 'Plan',
          ),
          NavigationDestination(icon: Icon(Icons.history), label: 'History'),
          NavigationDestination(icon: Icon(Icons.insights), label: 'Progress'),
        ],
      ),
    ),
  );

  Widget dashboard() {
    final today = store.today;
    final active = store.active;
    final now = DateTime.now();
    final weekStart = DateTime(
      now.year,
      now.month,
      now.day,
    ).subtract(Duration(days: now.weekday - 1));
    final weekCount = store.history
        .where((s) => !s.finished!.isBefore(weekStart))
        .length;
    return ListView(
      padding: const EdgeInsets.all(20),
      children: [
        Text(
          '${today.name} · ${dateLabel(now)}',
          style: const TextStyle(color: Color(0xFF9AA1A0)),
        ),
        const SizedBox(height: 8),
        Text(
          'TODAY / ${today.title.toUpperCase()}',
          style: Theme.of(context).textTheme.headlineLarge?.copyWith(
            fontWeight: FontWeight.w900,
            height: 1.12,
            letterSpacing: -1,
          ),
        ),
        const SizedBox(height: 24),
        Card(
          color: const Color(0xFF1B2227),
          child: Padding(
            padding: const EdgeInsets.all(24),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  active == null ? 'TODAY’S WORKOUT' : 'WORKOUT IN PROGRESS',
                  style: const TextStyle(
                    color: forest,
                    letterSpacing: 1.5,
                    fontSize: 12,
                  ),
                ),
                const SizedBox(height: 12),
                Text(
                  active?.title ?? today.title,
                  style: const TextStyle(
                    color: forest,
                    fontSize: 32,
                    fontWeight: FontWeight.w700,
                  ),
                ),
                const SizedBox(height: 8),
                Text(
                  active == null
                      ? '${today.exercises.length} exercises · ${today.name}'
                      : '${active.completed} of ${active.sets.length} sets completed',
                  style: const TextStyle(color: Color(0xFFB8C1BE)),
                ),
                const SizedBox(height: 24),
                SizedBox(
                  width: double.infinity,
                  child: FilledButton.icon(
                    style: FilledButton.styleFrom(
                      backgroundColor: forest,
                      foregroundColor: const Color(0xFF101419),
                    ),
                    icon: Icon(
                      active == null
                          ? Icons.play_arrow_rounded
                          : Icons.arrow_forward,
                    ),
                    label: Text(
                      active != null
                          ? 'Resume workout'
                          : today.exercises.isEmpty
                          ? 'View weekly plan'
                          : 'Start workout',
                    ),
                    onPressed: store.saving
                        ? null
                        : () async {
                            if (active != null) {
                              openWorkout();
                              return;
                            }
                            if (today.exercises.isEmpty) {
                              setState(() => tab = 1);
                              return;
                            }
                            if (await saveAction(
                                  context,
                                  () => store.start(today),
                                ) &&
                                mounted) {
                              openWorkout();
                            }
                          },
                  ),
                ),
              ],
            ),
          ),
        ),
        Row(
          children: [
            Expanded(
              child: metric(
                '$weekCount',
                'Sessions this week',
                Icons.check_circle_outline,
              ),
            ),
            const SizedBox(width: 12),
            Expanded(
              child: metric(
                store.weights.isEmpty ? '—' : '${store.weights.last['kg']} kg',
                'Latest weight',
                Icons.monitor_weight_outlined,
              ),
            ),
          ],
        ),
        const SectionTitle('Your week'),
        for (final day in store.days)
          Card(
            child: ListTile(
              leading: Icon(
                day.type == 'rest'
                    ? Icons.spa_outlined
                    : day.type == 'recovery'
                    ? Icons.directions_walk
                    : Icons.fitness_center,
                color: forest,
              ),
              title: Text(day.title),
              subtitle: Text(day.name),
              trailing: day.name == today.name
                  ? const Chip(label: Text('Today'))
                  : const Icon(Icons.chevron_right),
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

  Widget metric(String value, String label, IconData icon) => Card(
    child: Padding(
      padding: const EdgeInsets.all(16),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Icon(icon, color: forest),
          const SizedBox(height: 14),
          Text(
            value,
            style: const TextStyle(fontSize: 23, fontWeight: FontWeight.w700),
          ),
          const SizedBox(height: 4),
          Text(
            label,
            style: const TextStyle(color: Color(0xFF9AA1A0), fontSize: 12),
          ),
        ],
      ),
    ),
  );

  Widget history() => ListView(
    padding: const EdgeInsets.all(20),
    children: [
      const SectionTitle('Workout history'),
      if (store.history.isEmpty)
        const EmptyState(
          icon: Icons.history,
          title: 'Your next workout starts here',
          message:
              'Finished workouts will appear here with every set you logged.',
        ),
      for (final session in store.history)
        Card(
          child: ListTile(
            leading: const Icon(Icons.task_alt, color: forest),
            title: Text(session.title),
            subtitle: Text(
              '${dateLabel(session.finished!)} · ${session.completed} sets',
            ),
            trailing: const Icon(Icons.chevron_right),
            onTap: () => Navigator.push(
              context,
              MaterialPageRoute(
                builder: (_) => HistoryDetail(session: session),
              ),
            ),
          ),
        ),
    ],
  );

  Widget progress() {
    final best = <String, double>{};
    for (final session in store.history) {
      for (final set in session.sets.where(
        (s) => s.done && !s.warmup && s.weight != null,
      )) {
        if ((best[set.entry.name] ?? -1) < set.weight!) {
          best[set.entry.name] = set.weight!;
        }
      }
    }
    return ListView(
      padding: const EdgeInsets.all(20),
      children: [
        SectionTitle(
          'Body weight',
          action: TextButton.icon(
            onPressed: store.saving ? null : logWeight,
            icon: const Icon(Icons.add),
            label: const Text('Log weight'),
          ),
        ),
        if (store.weights.isEmpty)
          const EmptyState(
            icon: Icons.monitor_weight_outlined,
            title: 'Start with today',
            message: 'Log your body weight to track changes over time.',
          ),
        for (final weight in store.weights.reversed)
          Card(
            child: ListTile(
              title: Text('${weight['kg']} kg'),
              subtitle: Text(weight['date']),
            ),
          ),
        const SectionTitle('Strength progress'),
        if (best.isEmpty)
          const Text(
            'Complete a weighted exercise to see your best and latest weights here.',
          ),
        for (final entry in best.entries)
          Card(
            child: ListTile(
              title: Text(entry.key),
              subtitle: Text('Latest ${store.lastWeight(entry.key)} kg'),
              trailing: Text(
                '${entry.value} kg\nbest',
                textAlign: TextAlign.right,
              ),
            ),
          ),
      ],
    );
  }

  Future<void> logWeight() async {
    var enteredWeight = '';
    final form = GlobalKey<FormState>();
    final result = await showDialog<double>(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('Log today’s weight'),
        content: Form(
          key: form,
          child: TextFormField(
            onChanged: (value) => enteredWeight = value,
            autofocus: true,
            keyboardType: const TextInputType.numberWithOptions(decimal: true),
            decoration: const InputDecoration(labelText: 'Weight (kg)'),
            validator: (value) {
              final kg = double.tryParse(value ?? '');
              return kg == null || !kg.isFinite || kg < 20 || kg > 500
                  ? 'Enter 20–500 kg'
                  : null;
            },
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
                Navigator.pop(context, double.parse(enteredWeight));
              }
            },
            child: const Text('Save'),
          ),
        ],
      ),
    );
    if (result != null && mounted) {
      await saveAction(context, () => store.logWeight(result));
    }
  }
}

class EmptyState extends StatelessWidget {
  const EmptyState({
    super.key,
    required this.icon,
    required this.title,
    required this.message,
  });
  final IconData icon;
  final String title;
  final String message;
  @override
  Widget build(BuildContext context) => Padding(
    padding: const EdgeInsets.symmetric(vertical: 32, horizontal: 12),
    child: Column(
      children: [
        Icon(icon, size: 42, color: forest),
        const SizedBox(height: 16),
        Text(
          title,
          style: Theme.of(context).textTheme.titleMedium,
          textAlign: TextAlign.center,
        ),
        const SizedBox(height: 8),
        Text(
          message,
          textAlign: TextAlign.center,
          style: const TextStyle(color: Color(0xFF9AA1A0)),
        ),
      ],
    ),
  );
}

class HistoryDetail extends StatelessWidget {
  const HistoryDetail({super.key, required this.session});
  final WorkoutSession session;
  @override
  Widget build(BuildContext context) => Scaffold(
    appBar: AppBar(title: Text(session.title)),
    body: ListView(
      padding: const EdgeInsets.all(20),
      children: [
        Text(dateLabel(session.finished!)),
        Text(
          '${session.completed} completed sets · ${session.finished!.difference(session.started).inMinutes} minutes',
        ),
        const SectionTitle('Session details'),
        for (final set in session.sets)
          Card(
            child: ListTile(
              title: Text(set.entry.name),
              subtitle: Text(
                '${set.warmup ? 'Warm-up · ' : ''}Set ${set.number} · ${set.done ? set.result : 'Skipped'}',
              ),
              trailing: Icon(
                set.done ? Icons.check_circle : Icons.remove_circle_outline,
                color: set.done ? forest : Colors.grey,
              ),
            ),
          ),
      ],
    ),
  );
}

class MoreScreen extends StatelessWidget {
  const MoreScreen({super.key, required this.store});
  final GymniStore store;
  @override
  Widget build(BuildContext context) => Scaffold(
    appBar: AppBar(title: const Text('Nutrition & more')),
    body: ListView(
      padding: const EdgeInsets.all(20),
      children: [
        const SectionTitle('Your goal'),
        Card(
          child: ListTile(
            title: Text(store.profile['goal']),
            subtitle: Text(
              '${store.profile['weight_kg']} kg · ${store.profile['height_cm']} cm · PPL × UL',
            ),
          ),
        ),
        const SectionTitle('Your nutrition guide'),
        for (final target in store.nutrition['targets'])
          Card(
            child: ListTile(
              title: Text(target['label']),
              subtitle: Text(target['hint']),
              trailing: Text(target['value']),
            ),
          ),
        const SectionTitle('Meal ideas'),
        for (final meal in store.nutrition['meals'])
          Card(
            child: Padding(
              padding: const EdgeInsets.all(18),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    meal['name'],
                    style: Theme.of(context).textTheme.titleMedium,
                  ),
                  const SizedBox(height: 8),
                  Text((meal['items'] as List).join('\n')),
                  const SizedBox(height: 8),
                  Text(meal['cost']),
                ],
              ),
            ),
          ),
        const SectionTitle('Food guide'),
        for (final entry
            in (store.nutrition['foods'] as Map<String, dynamic>).entries)
          ExpansionTile(
            title: Text(entry.key),
            children: [
              for (final food in entry.value)
                ListTile(
                  title: Text(food['name']),
                  subtitle: Text(food['price']),
                ),
            ],
          ),
        const SectionTitle('Everyday habits'),
        for (final tip in store.nutrition['tips'])
          Padding(padding: const EdgeInsets.only(bottom: 12), child: Text(tip)),
        const SectionTitle('On this device'),
        const Text(
          'Workouts, plan changes, and weight entries are saved on this device. Your web app history will be available after a future data import or sync.',
        ),
        const SizedBox(height: 16),
        OutlinedButton(
          onPressed: () async {
            final text = await rootBundle.loadString(
              'assets/images/exercises/ATTRIBUTION.md',
            );
            if (context.mounted) {
              showDialog<void>(
                context: context,
                builder: (_) => AlertDialog(
                  title: const Text('Exercise image credits'),
                  content: SingleChildScrollView(child: SelectableText(text)),
                  actions: [
                    TextButton(
                      onPressed: () => Navigator.pop(context),
                      child: const Text('Close'),
                    ),
                  ],
                ),
              );
            }
          },
          child: const Text('Image credits'),
        ),
      ],
    ),
  );
}
