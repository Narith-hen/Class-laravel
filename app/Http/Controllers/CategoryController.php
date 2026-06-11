<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Faker\Guesser\Name;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index()
    {
        //raw sql
        // $categories = DB::select('SELECT * FROM categories');
        //Query Builder
        // $categories = DB::table('categories')->get();
        //Eloquent ORM
        $categories = Category::all();
        // dd($categoies);

        //dd$categoies
        return view('categories.list')->with('categories', $categories);
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store()
    {
        Category::create(
            [
                'name' => request()->name,
                'dec' => request()->dec
            ]
        );

        // return view('categories.list'); don't like this
        return redirect('/categories');
    }

    public function edit($id)
    {

        //    dd($categ);
        $category = Category::find($id);
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $category->update($request->only(['name', 'dec']));

        return redirect()->route('categories.index');
    }
}
