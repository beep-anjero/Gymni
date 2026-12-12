<?php

// Export the app's checked-in seed content without connecting to its database.
$root = dirname(__DIR__, 2);
$exerciseSource = file_get_contents($root.'/database/seeders/ExerciseSeeder.php');
$start = strpos($exerciseSource, '$exercises = [');
$end = strpos($exerciseSource, 'foreach ($exercises as $data)');
eval(substr($exerciseSource, $start, $end - $start));
foreach ($exercises as &$exercise) {
    $exercise['image_path'] = isset($imagePaths[$exercise['name']]) ? 'assets/'.$imagePaths[$exercise['name']] : null;
}
unset($exercise);

$routine = require $root.'/config/workout.php';
$days = $routine['days'];
$routine_revision = $routine['revision'];
$profile = $routine['profile'];

$workoutSource = file_get_contents($root.'/app/Http/Controllers/WorkoutController.php');
preg_match_all('/\$routines = (\[.*?\n        \]);/s', $workoutSource, $matches);
$cooldowns = eval('return '.$matches[1][1].';');
foreach ($days as &$day) {
    $day['warmup'] = [];
    $day['cooldown'] = $cooldowns[$day['day_name']] ?? [];
}
unset($day);

$nutritionSource = file_get_contents($root.'/app/Http/Controllers/NutritionController.php');
$start = strpos($nutritionSource, '$targets = [');
$end = strpos($nutritionSource, 'return view(');
eval(substr($nutritionSource, $start, $end - $start));
$nutrition = compact('targets', 'meals', 'foods', 'tips');
file_put_contents(__DIR__.'/../assets/content.json', json_encode(
    compact('days', 'exercises', 'nutrition', 'routine_revision', 'profile'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
));
