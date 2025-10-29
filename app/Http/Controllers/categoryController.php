<?php
namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class categoryController extends Controller
{
    public function indexCategory()
    {
        $category = Category::all();
        return view('admin.category.index', compact('category'));
    }

    public function createCategory(Request $req)
    {
        Category::create([
            'category' => $req->category,
            'slug'     => Str::slug($req->category),
        ]);
        return redirect()->back()->with('success', "data $req->category berhasil ditambahkan");
    }

    public function updateCategory(Request $req)
    {
        $category = Category::findOrFail($req->id);
        $category->update([
            'category' => $req->category,
            'slug'     => Str::slug($req->category),
        ]);
        return redirect()->back()->with('success', "data $req->category berhasil ditambahkan");
    }

    public function deleteCategory(Request $req) {
        $category = Category::findOrFail($req->id);
        $category->delete();
        return redirect()->back()->with('delete', "data $req->category berhasil dihapus");

    }
}