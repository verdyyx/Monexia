<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $type = $request->query('type', 'all');
        if (! in_array($type, ['all', 'income', 'expense'], true)) {
            $type = 'all';
        }

        $categories = Category::accessibleBy($user->id)
            ->when($type !== 'all', fn ($q) => $q->where('type', $type))
            ->orderByDesc('is_default')
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        $defaultCategories = $categories->where('is_default', true);
        $customCategories = $categories->where('is_default', false);

        return view('user.categories.index', compact('defaultCategories', 'customCategories', 'type'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::in(['income', 'expense'])],
            'color_hex' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'type.required' => 'Jenis kategori wajib dipilih.',
        ]);

        $exists = Category::accessibleBy($request->user()->id)
            ->where('type', $validated['type'])
            ->whereRaw('LOWER(name) = ?', [strtolower(trim($validated['name']))])
            ->exists();

        if ($exists) {
            return back()->with('error', 'Kategori dengan nama dan jenis tersebut sudah ada.')->withInput();
        }

        Category::create([
            'user_id' => $request->user()->id,
            'name' => trim($validated['name']),
            'type' => $validated['type'],
            'icon' => $validated['type'] === 'income' ? 'trending-up' : 'tag',
            'color_hex' => $validated['color_hex'],
            'is_default' => false,
        ]);

        return back()->with('success', "Kategori \"{$validated['name']}\" berhasil dibuat.");
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        abort_if($category->is_default || $category->user_id !== $request->user()->id, 403, 'Kategori bawaan tidak dapat diubah.');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::in(['income', 'expense'])],
            'color_hex' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
        ]);

        $exists = Category::accessibleBy($request->user()->id)
            ->where('id', '!=', $category->id)
            ->where('type', $validated['type'])
            ->whereRaw('LOWER(name) = ?', [strtolower(trim($validated['name']))])
            ->exists();

        if ($exists) {
            return back()->with('error', 'Kategori dengan nama dan jenis tersebut sudah ada.')->withInput();
        }

        $category->update([
            'name' => trim($validated['name']),
            'type' => $validated['type'],
            'color_hex' => $validated['color_hex'],
        ]);

        return back()->with('success', "Kategori \"{$validated['name']}\" berhasil diperbarui.");
    }

    public function destroy(Request $request, Category $category): RedirectResponse
    {
        abort_if($category->is_default || $category->user_id !== $request->user()->id, 403, 'Kategori bawaan tidak dapat dihapus.');

        if ($category->transactions()->exists() || $category->budgets()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih dipakai oleh transaksi atau anggaran.');
        }

        $name = $category->name;
        $category->delete();

        return back()->with('success', "Kategori \"{$name}\" berhasil dihapus.");
    }
}
