<?php

namespace App\Features\Catalog\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuCategory;
use App\Models\MenuOption;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Menu::with('category')->active()->available();

        if ($request->filled('category_id')) {
            $query->where('menu_category_id', $request->input('category_id'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $query->ordered()->get();

        return response()->json($products);
    }

    public function menuOptions()
    {
        return response()->json(MenuOption::active()->ordered()->get());
    }
}
