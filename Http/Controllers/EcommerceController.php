<?php

namespace Modules\Ecommerce\Http\Controllers;

use Inertia\Inertia;
use App\Http\Controllers\Controller;
use App\Models\Slider;
use App\Models\Tag;
use App\Models\Category;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;

class EcommerceController extends Controller
{
    public function home()
    {
        $currentLocale = App::getLocale();

        $slider = Slider::with(['items' => function ($query) {
            $query->where('is_active', true);
            $query->orderBy('order', 'asc');
        }])
            ->find(1);

        $product_tag = Tag::with(['products' => function ($query) {
                $query->active()
                    ->with(['tags.translations', 'category.translations', 'brand.translations'])
                    ->withAllTranslations();
            }])
            ->active()
            ->withAllTranslations()
            ->orderBy('order', 'asc')
            ->get();
            
        $home_categories = Cache::remember("home_categories_{$currentLocale}", 3600, function () {
            return Category::where('show_in_home', true)
                ->withAllTranslations()
                ->orderBy('name', 'asc')
                ->get();
        });

        $home_sections = [];

        foreach ($product_tag as $index => $tag) {
            $home_sections[] = [
                'type' => 'tag',
                'data' => $tag,
            ];

            if ($index === 0 && $home_categories->isNotEmpty()) {
                $home_sections[] = [
                    'type' => 'categories',
                    'data' => $home_categories->toArray(),
                ];
            }
        }

        if ($product_tag->isEmpty() && $home_categories->isNotEmpty()) {
            $home_sections[] = [
                'type' => 'categories',
                'data' => $home_categories->toArray(),
            ];
        }

        return Inertia::render('Ecommerce::Home', [
            'sliders' => $slider,
            'home_sections' => $home_sections,
            'currentLocale' => $currentLocale,
        ]);
    }

    public function about()
    {
        return Inertia::render('Ecommerce::About');
    }

    public function getCategories()
    {
        $currentLocale = App::getLocale();

        $categories = Cache::remember("categories_{$currentLocale}", 3600, function () {

            return Category::with([
                'children' => function($query) {
                    $query->withAllTranslations();
                }
            ])
                ->select('id', 'name', 'slug', 'parent_id')
                ->whereNull('parent_id')
                ->orderBy('name', 'asc')
                ->withAllTranslations()
                ->get();
        });

        return response()->json($categories);
    }


}
