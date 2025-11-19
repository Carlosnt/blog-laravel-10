<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use App\Http\Controllers\Controller;
use App\Models\Admin\Category;
use App\Http\Requests\CategoryRequest;
class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $categories = Category::where(function ($query) use ($search){
          if($search){
              $query->where('name', 'LIKE', "%{$search}%");
              $query->orWhere('description', 'LIKE', "%{$search}%");
          }
        })->orderBy('created_at','DESC')->paginate(12)->withQueryString();

        return view('admin/categories/index',[
            'categories'=> $categories,
            'search' => $search
        ]);
    }

    /**
     * Display the user's profile form.
     */
    public function create(): View
    {
        return view('admin/categories/create');
    }

    /**
     * Display the user's profile form.
     */
    public function store(CategoryRequest $request)
    {
        $category = Category::create($request->all());
        $category->slug = Str::slug($request->name);
        $category->save();
        if($category){
            return redirect()->route('admin.categories.index')->with('success', 'Categoria cadastrada com sucesso.');
        }else{
            return back()->with('fail', 'Erro ao cadastrar a categoria.');
        }
    }

    /**
     * Display the user's profile form.
     */
    public function edit($categoryId)
    {
        $category = Category::findOrFail($categoryId);

        if(!$category) {
            redirect()->back();
        }
        return view('admin/categories/update', [
            'category' => $category
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(CategoryRequest $request, $id): RedirectResponse
    {
        $category = Category::findOrFail($id);
        if($category->update($request->all())){
            $category->slug = Str::slug($request->get('name'));
            $category->save();
            return redirect()->route('admin.categories.index')->with('success', 'Categoria atualizada com sucesso.');
        }else{
            return back()->with('fail', 'Erro ao atualziar a categoria.');
        }
    }

    /**
     * Delete the user's account.
     */
    public function destroy($id): RedirectResponse
    {
        $category = Category::findOrFail($id);
        if(!$category){
            return redirect()->back();
        }

        if($category->delete()){
            return redirect()->route('admin.categories.index')->with('success', 'Categoria deletada com sucesso.');
        }else{
            return back()->with('fail', 'Erro ao deletar a categoria.');
        }
    }
}
