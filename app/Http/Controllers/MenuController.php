<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Admin\Concerns\HandlesMenuUploads;
use App\Http\Requests\Admin\StoreMenuRequest;
use App\Http\Requests\Admin\UpdateMenuRequest;
use App\Models\Menu;
use App\Models\MenuCategory;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    use HandlesMenuUploads;

    public function index(Request $request)
    {
        $search = $request->get('search');
        $category = $request->get('category');
        
        $query = Menu::with('category');
        
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }
        
        if ($category) {
            $query->where('menu_category_id', $category);
        }
        
        $menus = $query->orderBy('sort_order')->orderBy('name')->paginate(10);
        $categories = MenuCategory::active()->ordered()->get();
        
        return view('admin.menu.index', compact('menus', 'categories', 'search', 'category'));
    }

    public function create()
    {
        $categories = MenuCategory::active()->ordered()->get();
        return view('admin.menu.create', compact('categories'));
    }

    public function store(StoreMenuRequest $request)
    {
        try {
            \Log::info('Menu store request received', [
                'has_file' => $request->hasFile('image'),
                'file_name' => $request->file('image')->getClientOriginalName() ?? null,
                'all_input' => $request->except('image'),
            ]);
            
            $data = $this->handleMenuUpload($request);
            $menu = Menu::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Menu created successfully.',
                'data' => $menu,
            ]);
        } catch (Throwable $e) {
            \Log::error('Menu store failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to create menu: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show(Menu $menu)
    {
        $menu->load('category', 'options');
        return view('admin.menu.show', compact('menu'));
    }

    public function edit(Menu $menu)
    {
        $categories = MenuCategory::active()->ordered()->get();
        return view('admin.menu.edit', compact('menu', 'categories'));
    }

    public function update(UpdateMenuRequest $request, Menu $menu)
    {
        try {
            $data = $this->handleMenuUpload($request, $menu);
            $menu->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Menu updated successfully.',
                'data' => $menu,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update menu: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function quickUpdate(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'stock' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'is_available' => 'boolean',
            'price' => 'nullable|numeric|min:0',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['is_available'] = $request->has('is_available');

        $menu->update($validated);

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu updated successfully.');
    }

    public function destroy(Menu $menu)
    {
        $this->deleteMenuImage($menu);
        $menu->delete();

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu deleted successfully.');
    }
}
