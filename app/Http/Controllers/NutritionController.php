<?php

namespace App\Http\Controllers;

class NutritionController extends Controller
{
    public function index()
    {
        $targets = [
            [
                'label' => 'Protein',
                'value' => '100–120 g / day',
                'hint' => 'About 1.6–1.8 g per kg of your body weight. This builds muscle while you stay lean.',
            ],
            [
                'label' => 'Water',
                'value' => '8–10 glasses',
                'hint' => 'Around 2 liters a day. Skip soft drinks, 3-in-1 coffee, and milk tea.',
            ],
            [
                'label' => 'Calories',
                'value' => '~2,000–2,300 kcal',
                'hint' => 'You are at a healthy weight, so eat around maintenance — do not crash-diet.',
            ],
        ];

        $meals = [
            [
                'name' => 'Breakfast',
                'items' => ['2 boiled eggs', '1 cup rice (or 2 pandesal)', '1 saba banana'],
                'cost' => '~₱30–40',
            ],
            [
                'name' => 'Lunch',
                'items' => ['1 cup rice', 'Palm-size tilapia or chicken thigh', '1 cup kangkong or pechay'],
                'cost' => '~₱65–85',
            ],
            [
                'name' => 'Snack',
                'items' => ['1 boiled egg or a small handful of peanuts', '1 banana'],
                'cost' => '~₱15–20',
            ],
            [
                'name' => 'Dinner',
                'items' => ['1 cup rice', '1 cup monggo with tofu or a little pork', '1 cup sautéed vegetables'],
                'cost' => '~₱55–75',
            ],
        ];

        $foods = [
            'Protein' => [
                ['name' => 'Eggs', 'price' => '~₱8–10 each'],
                ['name' => 'Chicken thigh / leg quarter', 'price' => '~₱170–200 / kg'],
                ['name' => 'Tilapia', 'price' => '~₱140–180 / kg'],
                ['name' => 'Galunggong', 'price' => '~₱150–200 / kg'],
                ['name' => 'Canned sardines', 'price' => '~₱25–30 / can'],
                ['name' => 'Tofu (tokwa)', 'price' => '~₱15–20 / block'],
                ['name' => 'Monggo (mung beans)', 'price' => '~₱80–100 / kg dry'],
            ],
            'Carbs' => [
                ['name' => 'Rice', 'price' => '~₱45–55 / kg'],
                ['name' => 'Kamote (sweet potato)', 'price' => '~₱40–60 / kg'],
                ['name' => 'Saba banana', 'price' => '~₱40–60 / kg'],
                ['name' => 'Rolled oats', 'price' => '~₱120–160 / kg'],
                ['name' => 'Pandesal', 'price' => '~₱2–3 each'],
            ],
            'Vegetables' => [
                ['name' => 'Kangkong', 'price' => '~₱20–30 / bundle'],
                ['name' => 'Pechay', 'price' => '~₱25–35 / bundle'],
                ['name' => 'Malunggay', 'price' => 'cheap or free if homegrown'],
                ['name' => 'Talong (eggplant)', 'price' => '~₱40–60 / kg'],
                ['name' => 'Sitaw (string beans)', 'price' => '~₱50–70 / kg'],
                ['name' => 'Carrots', 'price' => '~₱80–120 / kg'],
            ],
            'Fats' => [
                ['name' => 'Peanut butter', 'price' => '~₱120–180 / jar'],
                ['name' => 'Egg yolks', 'price' => 'already counted with the eggs'],
                ['name' => 'Coconut milk', 'price' => '~₱25–40 / pack'],
                ['name' => 'A little cooking oil', 'price' => 'you already have this'],
            ],
        ];

        $tips = [
            'Plate rule: fill ¼ with protein, ¼ with rice or carbs, and ½ with vegetables.',
            'Do not cut rice completely — just keep it to about 1 cup per meal.',
            'The cheapest fat-loss habit is drinking water instead of soft drinks and sugary coffee.',
            'Eat protein at every meal — eggs, fish, chicken, monggo, or tofu.',
            'Weigh yourself once a week, in the morning before eating. If it creeps up for 2+ weeks, trim the rice a little; if you feel weak, add a bit more.',
            'Do not skip meals or crash diet — your goal is muscle and definition, not starvation.',
        ];

        return view('nutrition', compact('targets', 'meals', 'foods', 'tips'));
    }
}
