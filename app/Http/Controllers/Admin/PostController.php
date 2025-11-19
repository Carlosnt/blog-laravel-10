<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\PostRequest;
use App\Models\Admin\Subcategory;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use App\Http\Controllers\Controller;
use App\Models\Admin\Category;
use App\Models\Admin\Post;
use function Pest\Laravel\json;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $posts = Post::where(function ($query) use ($search){
            if($search){
                $query->where('title', 'LIKE', "%{$search}%");
                $query->orWhere('description', 'LIKE', "%{$search}%");
            }
        })->with(['category'])
            ->orderBy('created_at','DESC')
            ->paginate(12)
            ->withQueryString();

        return view('admin/posts/index',[
            'posts'=> $posts,
            'search' => $search
        ]);
    }

    /**
     * Display the user's profile form.
     */
    public function create(): View
    {
        $categories = Category::orderBy('created_at','DESC')->get();
        $subcategories = Subcategory::orderBy('created_at','DESC')->get();
        $users = User::where('is_admin', '=', 1)->get();
        return view('admin/posts/create',[
            'categories' => $categories,
            'subcategories' => $subcategories,
            'users' => $users
        ]);
    }

    /**
     * Display the user's profile form.
     */
    public function store(PostRequest $request)
    {
        $post = Post::create($request->all());
        $post->url = Str::slug($request->title);
        if(!empty($request->hasFile('image') && $request->image->isValid())){
            if ($request->image != null) {
                $post->image = $request->file('image')
                    ->storeAs("posts", str_replace('.', '', microtime(true)) .
                        '.' . $request->file('image')->extension());
            }
        }
        $post->save();
        if($post){
            return redirect()->route('admin.posts.index')->with('success', 'Post cadastrado com sucesso.');
        }else{
            return back()->with('fail', 'Erro ao cadastrar o post.');
        }
    }
    public function show($postId){

    }
    /**
     * Display the user's profile form.
     */
    public function edit($postId)
    {
        $post = Post::findOrFail($postId);
        if(!$post) {
            return redirect()->route('admin.posts.index');
        }

        $categories = Category::orderBy('created_at','DESC')->get();
        $subcategory = Subcategory::where('id', $post->subcategory_id)->first();
        $users = User::where('is_admin', '=', 1)->get();

        return view('admin/posts/update', [
            'categories' => $categories,
            'subcategory' => $subcategory,
            'users' => $users,
            'post' => $post,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(PostRequest $request, $id): RedirectResponse
    {
        $post = Post::findOrFail($id);

        if(!empty($request->hasFile('image') && $request->image->isValid())){
            if ($request->image != null) {
                if($post->image != null) {
                    Storage::delete($post->image);
                }
            }
        }
        //dd($request->all());
        if($post->update($request->all())){
            $post->url = Str::slug($request->get('title'));
            if(!empty($request->hasFile('image') && $request->image->isValid())){
                $post->image = $request->file('image')
                    ->storeAs("posts", str_replace('.', '', microtime(true)) .
                        '.' . $request->file('image')->extension());
            }
            $post->save();
            return redirect()->route('admin.posts.index')->with('success', 'Post atualizado com sucesso.');
        }else{
            return back()->with('fail', 'Erro ao atualziar o post.');
        }
    }

    /**
     * Delete the user's account.
     */
    public function destroy($id): RedirectResponse
    {
        $post = Post::findOrFail($id);
        if(!$post){
            return redirect()->back();
        }
        if($post->delete()){
            return redirect()->route('admin.posts.index')->with('success', 'Post deletado com sucesso.');
        }else{
            return back()->with('fail', 'Erro ao deletar o post.');
        }
    }

    public function getSubcategories(int $id)
    {
        $subcategories = Subcategory::where('category_id', $id)->get();
        return response()->json(['subcategories' => $subcategories]);
    }
}
