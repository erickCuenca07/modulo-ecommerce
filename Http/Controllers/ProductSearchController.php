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
use Illuminate\Support\Facades\Auth;

class ProductSearchController extends Controller
{
    private const ALLOWED_LOCALES = ['es', 'en', 'de'];

    public function searchProducts(Request $request)
    {
        $locale = $request->get('locale', App::getLocale());
        if (! in_array($locale, self::ALLOWED_LOCALES, true)) {
            $locale = 'es';
        }

        $query = trim((string) $request->get('q', ''));
        if ($query === '') {
            return response()->json([]);
        }

        $products = Product::active()
            ->globalSearch($query, $locale)
            ->withTranslation($locale)
            ->select('id', 'name', 'slug', 'price', 'image')
            ->limit(10)
            ->get();

        return response()->json($products);
    }

    public function productPage($slug, Request $request)
    {
        $product = Product::active()
            ->where(function($query) use ($slug) {
                $query->where('slug', $slug)
                      ->orWhereHas('translations', function($t) use ($slug) {
                          $t->where('slug', $slug);
                      });
            })
            ->with([
                'category.translations',
                'brand.translations',
                'images',
                'tags' => fn ($q) => $q->withAllTranslations(),
                'translations'
            ])
            ->withCount('reviews')
            ->withAvg('reviews', 'ranking')
            ->first();

        if (!$product) {
            abort(404);
        }

        $relatedProducts = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->active()
            ->with([
                'images',
                'translations'
            ])
            ->limit(4)
            ->get();

        return Inertia::render('Ecommerce::Product', [
            'product' => $product,
            'authUser' => Auth::user(),
            'relatedProducts' => $relatedProducts,
        ]);
    }

    public function searchResultsPage(Request $request)
    {
        $currentLocale = App::getLocale();
        $query = trim((string) $request->get('q', ''));

        if ($query === '') {
            return redirect()->route('ecommerce.home');
        }

        $productsQuery = Product::active()
            ->with(['category.translations', 'brand.translations', 'images'])
            ->withAllTranslations();

        if ($query) {
            $productsQuery->where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('description', 'LIKE', "%{$query}%");
            });
        }

        if ($request->filled('brand')) {
            $brands = is_array($request->brand) ? $request->brand : explode(',', $request->brand);
            $productsQuery->whereHas('brand', function ($q) use ($brands) {
                $q->whereIn('slug', $brands);
            });
        }

        if ($request->filled('categories')) {
            $categories = explode(',', $request->categories);
            $productsQuery->whereIn('category_id', $categories);
        }

        if ($request->filled('price_min')) {
            $productsQuery->where('price', '>=', $request->price_min);
        }

        if ($request->filled('price_max')) {
            $productsQuery->where('price', '<=', $request->price_max);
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

        $products = $productsQuery->orderBy('name', 'asc')->paginate(5)->withQueryString();

        $brands = Brand::whereHas('products', function ($q) use ($query) {
            $q->active();
            if ($query) {
                $q->where(function ($subQ) use ($query) {
                    $subQ->where('name', 'LIKE', "%{$query}%")
                        ->orWhere('description', 'LIKE', "%{$query}%");
                });
            }
        })->withAllTranslations()->get();

        $categories = Category::whereHas('products', function ($q) use ($query) {
            $q->active();
            if ($query) {
                $q->where(function ($subQ) use ($query) {
                    $subQ->where('name', 'LIKE', "%{$query}%")
                        ->orWhere('description', 'LIKE', "%{$query}%");
                });
            }
        })->withAllTranslations()->get();

        return Inertia::render('Ecommerce::SearchResults', [
            'products' => $products,
            'brands' => $brands,
            'categories' => $categories,
            'searchQuery' => $query,
            'filters' => $request->only(['brand', 'price_min', 'price_max', 'order']),
            'currentLocale' => $currentLocale,
        ]);
    }
}
