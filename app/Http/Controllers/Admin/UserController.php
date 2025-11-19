<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use App\Http\Controllers\Controller;


class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $users = User::where(function ($query) use ($search){
          if($search){
              $query->where('name', 'LIKE', "%{$search}%");
              $query->orWhere('email', 'LIKE', "%{$search}%");
          }
        })->orderBy('created_at','DESC')->paginate(12)->withQueryString();

        return view('admin/users/index',[
            'users'=> $users,
            'search' => $search
        ]);
    }

    /**
     * Display the user's profile form.
     */
    public function create(): View
    {
        return view('admin/users/create');
    }

    /**
     * Display the user's profile form.
     */
    public function store(UserRequest $request)
    {
        $user = User::create($request->all());
        $user->password =Hash::make($request->password);

        if(!empty($request->hasFile('image') && $request->image->isValid())){
            if ($request->image != null) {
                $user->image = $request->file('image')
                    ->storeAs("users", str_replace('.', '', microtime(true)) .
                        '.' . $request->file('image')->extension());
            }
        }

        $user->save();
        if($user){
            return redirect()->route('admin.users.index')->with('success', 'Usuário cadastrado com sucesso.');
        }else{
            return back()->with('fail', 'Erro ao cadastrar o usuário.');
        }
    }

    /**
     * Display the user's edit form.
     */
    public function edit($userId)
    {
        $user = User::findOrFail($userId);

        if(!$user) {
            redirect()->back();
        }

        return view('admin/users/update', [
            'user' => $user
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(UserRequest $request, $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        if(!empty($request->hasFile('image') && $request->image->isValid())){
            if ($request->image != null) {
                if($user->image != null) {
                    Storage::delete($user->image);
                }
            }
        }
        if($request->password != null ){
            $user->password =Hash::make($request->password);
        }else{
            unset($request['password']);
        }

        if($user->update($request->all())){
            if(!empty($request->hasFile('image') && $request->image->isValid())){
                $user->image = $request->file('image')
                    ->storeAs("users", str_replace('.', '', microtime(true)) .
                        '.' . $request->file('image')->extension());
            }
            $user->save();
            return redirect()->route('admin.users.index')->with('success', 'Usuário atualizado com sucesso.');
        }else{
            return back()->with('fail', 'Erro ao atualziar o usuário.');
        }
    }

    /**
     * Delete the user's account.
     */
    public function destroy($id): RedirectResponse
    {
        $user = User::findOrFail($id);
        if(!$user){
            return redirect()->back();
        }

        if ($user->image != null) {
            Storage::delete($user->image);
        }

        if($user->delete()){
            return redirect()->route('admin.users.index')->with('success', 'Usuário deletada com sucesso.');
        }else{
            return back()->with('fail', 'Erro ao deletar o usuário.');
        }
    }
}
