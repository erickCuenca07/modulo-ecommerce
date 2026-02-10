<?php

namespace Modules\Ecommerce\Http\Controllers;

use Inertia\Inertia;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Http\Controllers\Controller;
use Illuminate\Pagination\Paginator;

class CategoryController extends Controller
{
    public function categoryPage($slug, Request $request)
    {
        $currentLocale = App::getLocale();

        $category = Category::where(function($query) use ($slug) {
            $query->where('slug', $slug)
                ->orWhereHas('translations', function($t) use ($slug) {
                    $t->where('slug', $slug);
                });
        })
        ->with([
            'children' => function($query) {
                $query->withAllTranslations();
            }
        ])
        ->withAllTranslations()
        ->select('id','name','slug','parent_id','image','show_in_home')
        ->first();

        $categoryIds = [$category->id];
        if ($category->children) {
            $categoryIds = array_merge($categoryIds, $category->children->pluck('id')->toArray());
        }

        $query = Product::whereIn('category_id', $categoryIds)
            ->where('is_active', 1)
            ->with(['category.translations', 'brand.translations', 'images', 'reviews', 'tags' => fn ($q) => $q->withAllTranslations()])
            ->withCount('reviews')
            ->withAvg('reviews', 'ranking')
            ->withAllTranslations()
            ->select('id', 'name', 'slug','price','image','is_active','category_id','brand_id','color_id');

        if ($request->filled('brand')) {
            $brands = is_array($request->brand) ? $request->brand : explode(',', $request->brand);
            $query->whereHas('brand', function ($q) use ($brands) {
                $q->whereIn('slug', $brands);
            });
        }

        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }

        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        if (!$request->header('X-Inertia') && $request->has('page')) {
            Paginator::currentPageResolver(function () {
                return 1;
            });

            if ($request->method() === 'GET') {
                $params = $request->except('page');
                $finalUrl = count($params) > 0
                    ? $request->url() . '?' . http_build_query($params)
                    : $request->url();

                return redirect()->to($finalUrl);
            }
        }
        $order = $query->orderBy('name', 'asc');
        $products = $order->paginate(5)->withQueryString();

        $brands = Brand::whereHas('products', function ($q) use ($categoryIds) {
            $q->whereIn('category_id', $categoryIds)->where('is_active',1);
        })
        ->withAllTranslations()
        ->get();

        return Inertia::render('Ecommerce::Category', [
            'category' => $category,
            'subcategories' => $category->children,
            'products' => $products,
            'brands' => $brands,
            'filters' => $request->only(['brand','price_min', 'price_max', 'order']),
            'currentLocale' => $currentLocale,
        ]);
    }
}
