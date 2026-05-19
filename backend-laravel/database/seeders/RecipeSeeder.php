<?php

namespace Database\Seeders;

use App\Models\Recipe;
use App\Models\Review;
use Illuminate\Database\Seeder;

class RecipeSeeder extends Seeder
{
    public function run(): void
    {
        $recipes = [
            [
                'title' => 'Mediterranean Chickpea Bowl',
                'slug' => 'mediterranean-chickpea-bowl',
                'description' => 'Fresh and protein-rich bowl with cucumber, tomato and lemon dressing.',
                'ingredients' => ['1 can chickpeas', '1 cucumber', '2 tomatoes', 'Olive oil', 'Lemon', 'Salt'],
                'instructions' => ['Rinse chickpeas.', 'Chop vegetables.', 'Mix olive oil, lemon and salt.', 'Combine and serve.'],
                'image_url' => 'https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=1200&q=80',
                'category' => 'Healthy',
                'cook_time_minutes' => 15,
                'servings' => 2,
            ],
            [
                'title' => 'Creamy Mushroom Pasta',
                'slug' => 'creamy-mushroom-pasta',
                'description' => 'Comfort pasta with garlic mushrooms and light cream sauce.',
                'ingredients' => ['250g pasta', '250g mushrooms', '2 garlic cloves', '200ml cream', 'Parmesan'],
                'instructions' => ['Cook pasta.', 'Sauté mushrooms with garlic.', 'Add cream.', 'Mix with pasta and top with parmesan.'],
                'image_url' => 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?w=1200&q=80',
                'category' => 'Pasta',
                'cook_time_minutes' => 25,
                'servings' => 3,
            ],
            [
                'title' => 'Quick Chicken Wraps',
                'slug' => 'quick-chicken-wraps',
                'description' => 'Easy wraps with grilled chicken, lettuce and yogurt sauce.',
                'ingredients' => ['4 wraps', '300g chicken breast', 'Lettuce', 'Yogurt', 'Paprika'],
                'instructions' => ['Season and cook chicken.', 'Slice lettuce.', 'Mix yogurt sauce.', 'Fill wraps and roll.'],
                'image_url' => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=1200&q=80',
                'category' => 'Lunch',
                'cook_time_minutes' => 20,
                'servings' => 4,
            ],
            [
                'title' => 'Dutch Vegetable Soup',
                'slug' => 'dutch-vegetable-soup',
                'description' => 'Warm soup packed with seasonal vegetables and herbs.',
                'ingredients' => ['1 onion', '2 carrots', 'Leek', 'Vegetable stock', 'Parsley'],
                'instructions' => ['Chop vegetables.', 'Cook onion first.', 'Add stock and simmer.', 'Finish with parsley.'],
                'image_url' => 'https://images.unsplash.com/photo-1547592180-85f173990554?w=1200&q=80',
                'category' => 'Soup',
                'cook_time_minutes' => 35,
                'servings' => 4,
            ],
            [
                'title' => 'Banana Oat Pancakes',
                'slug' => 'banana-oat-pancakes',
                'description' => 'Soft pancakes with oats and banana for a healthy breakfast.',
                'ingredients' => ['2 bananas', '2 eggs', '80g oats', '1 tsp baking powder', 'Cinnamon'],
                'instructions' => ['Blend ingredients.', 'Heat pan.', 'Cook small pancakes on both sides.'],
                'image_url' => 'https://images.unsplash.com/photo-1528207776546-365bb710ee93?w=1200&q=80',
                'category' => 'Breakfast',
                'cook_time_minutes' => 18,
                'servings' => 2,
            ],
        ];

        foreach ($recipes as $recipeData) {
            $recipe = Recipe::create($recipeData);

            Review::create([
                'recipe_id' => $recipe->id,
                'author_name' => 'Student Tester',
                'rating' => 4,
                'comment' => 'Easy to follow and tasty result.',
            ]);
        }
    }
}
