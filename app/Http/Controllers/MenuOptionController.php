<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\StoreMenuOptionRequest;
use App\Http\Requests\Admin\UpdateMenuOptionRequest;
use App\Models\MenuOption;

class MenuOptionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $query = MenuOption::with('menu');
        
        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }
        
        $menuOptions = $query->orderBy('sort_order')->orderBy('name')->paginate(10);
        
        return view('admin.menu-option.index', compact('menuOptions', 'search'));
    }

    public function create()
    {
        return view('admin.menu-option.create');
    }

    public function store(StoreMenuOptionRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active');
        $data['menu_id'] = null;
        $data['type'] = 'add_on';
        $data['is_required'] = false;

        MenuOption::create($data);

        return redirect()->route('admin.menu-option.index')
            ->with('success', 'Menu Option created successfully.');
    }

    public function show(MenuOption $menuOption)
    {
        $menuOption->load('menu');
        return view('admin.menu-option.show', compact('menuOption'));
    }

    public function edit(MenuOption $menuOption)
    {
        return view('admin.menu-option.edit', compact('menuOption'));
    }

    public function update(UpdateMenuOptionRequest $request, MenuOption $menuOption)
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active');

        $menuOption->update($data);

        return redirect()->route('admin.menu-option.index')
            ->with('success', 'Menu Option updated successfully.');
    }

    public function destroy(MenuOption $menuOption)
    {
        $menuOption->delete();

        return redirect()->route('admin.menu-option.index')
            ->with('success', 'Menu Option deleted successfully.');
    }
}
