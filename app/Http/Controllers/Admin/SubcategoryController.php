<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\SubcategoryRequest;
use App\Models\Admin\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use App\Http\Controllers\Controller;
use App\Models\Admin\Subcategory;
use App\Http\Requests\CategoryRequest;
class SubcategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $subcategories = Subcategory::where(function ($query) use ($search){
          if($search){
              $query->where('name', 'LIKE', "%{$search}%");
              $query->orWhere('description', 'LIKE', "%{$search}%");
          }
        })
            ->with(['category'])
            ->orderBy('created_at','DESC')->paginate(12)->withQueryString();

        return view('admin/subcategories/index',[
            'subcategories'=> $subcategories,
            'search' => $search
        ]);
    }

    /**
     * Display the user's profile form.
     */
    public function create(): View
    {
        $categories = Category::all();
        return view('admin/subcategories/create',[
            'categories' => $categories
        ]);
    }

    /**
     * Display the user's profile form.
     */
    public function store(SubcategoryRequest $request)
    {
        $subcategory = Subcategory::create($request->all());
        $subcategory->slug = Str::slug($request->name);
        $subcategory->save();
        if($subcategory){
            return redirect()->route('admin.subcategories.index')->with('success', 'Subategoria cadastrada com sucesso.');
        }else{
            return back()->with('fail', 'Erro ao cadastrar a subcategoria.');
        }
    }

    /**
     * Display the user's profile form.
     */
    public function edit($SubcategoryId)
    {
        $categories = Category::all();
        $subcategory = Subcategory::findOrFail($SubcategoryId);

        if(!$subcategory) {
            redirect()->back();
        }
        return view('admin/subcategories/update', [
            'subcategory' => $subcategory,
            'categories' => $categories
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(SubcategoryRequest $request, $id): RedirectResponse
    {
        $category = Subcategory::findOrFail($id);
        if($category->update($request->all())){
            $category->slug = Str::slug($request->get('name'));
            $category->save();
            return redirect()->route('admin.subcategories.index')->with('success', 'Subcategoria atualizada com sucesso.');
        }else{
            return back()->with('fail', 'Erro ao atualziar a subcategoria.');
        }
    }

    /**
     * Delete the user's account.
     */
    public function destroy($id): RedirectResponse
    {
        $subcategory = Subcategory::findOrFail($id);
        if(!$subcategory){
            return redirect()->back();
        }

        if($subcategory->delete()){
            return redirect()->route('admin.subcategories.index')->with('success', 'Subcategoria deletada com sucesso.');
        }else{
            return back()->with('fail', 'Erro ao deletar a subcategoria.');
        }
    }
}
