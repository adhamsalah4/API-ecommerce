<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function all()
    {
        $users = User::all();
        return view('users.all', ['aa' => $users]);
    }
    public function delete($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('user.all')->with('massege_users', 'deleted successfully');
    }
    public function create()
    {
        return view('users.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'name' => 'required|min:3|max:255',
            'email' => 'required|min:3|max:255',
            'password' => 'required|min:3|max:20',
            'role' => 'required'


        ]);
        User::create([
            'id' => $request->id,
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
        ]);
        return redirect()->route('user.all')->with('massege_users', 'created successfully');
    }
     public function edit($id){
        $user = User::findOrFail($id);
        return view('users.edit',['edit'=>$user]);
    }
    public function update(Request $request){

        $edit = $request->old_id;
        $data = User::findOrFail($edit);
          $request->validate([
             'id' => [
            'required',
            Rule::unique('users')->ignore($edit)
        ],
            'name' => 'required|min:3|max:255',
            'email'=>'required|min:3|max:255',
            'role'=>'required'


        ]);

        $data->update([
           'id'=>$request->id,
           'name'=>$request->name,
           'email'=>$request->email,
           'role'=>$request->role,
        ]);
        return redirect()->route('user.all')->with('massege_users','updated successfully');
    }

}
