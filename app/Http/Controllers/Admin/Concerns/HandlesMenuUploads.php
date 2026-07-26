<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HandlesMenuUploads
{
    protected function handleMenuUpload(Request $request, ?Menu $menu = null): array
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            \Log::info('Processing image upload', [
                'file_name' => $request->file('image')->getClientOriginalName(),
                'file_size' => $request->file('image')->getSize(),
                'file_mime' => $request->file('image')->getMimeType(),
                'file_error' => $request->file('image')->getError(),
                'is_valid' => $request->file('image')->isValid(),
            ]);
            
            if ($menu && $menu->image && Storage::disk('public')->exists($menu->image)) {
                Storage::disk('public')->delete($menu->image);
            }
            $validated['image'] = $request->file('image')->store('menu-images', 'public');
            \Log::info('Image stored', ['path' => $validated['image']]);
        }

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']) . '-' . time();
        }

        $validated['is_active'] = $request->has('is_active');
        $validated['is_available'] = $request->has('is_available');

        return $validated;
    }

    protected function deleteMenuImage(?Menu $menu): void
    {
        if ($menu && $menu->image && Storage::disk('public')->exists($menu->image)) {
            Storage::disk('public')->delete($menu->image);
        }
    }
}
