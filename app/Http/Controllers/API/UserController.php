<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        $data = [
            "msg" => 'return all data',
            "status" => "200",
            "total" => $users->count(),
            "data" => $users
        ];
        return response()->json($data);
    }
    public function show($id)
    {
        $user = User::find($id);
        if ($user) {

            $data = [
                "msg" => 'return all data',
                "status" => "200",
                "total" => $user->count(),
                "data" => $user
            ];
        } else {
            $data = [
                "msg" => 'No such id',
                "status" => "201",
                "total" => Null,
                "data" => Null
            ];
        }
        return response()->json($data);
    }
    public function delete(Request $request)
    {
        $id = $request->id;
        $user = User::find($id);

        if ($user) {
            $user->delete();

            $data = [
                "msg" => 'Product deleted successfully',
                "status" => 200,
                "total" => null,
                "data" => null
            ];
        } else {
            $data = [
                "msg" => 'No such product with this ID',
                "status" => 404,
                "total" => null,
                "data" => null
            ];
        }

        return response()->json($data);
    }
    public function store(Request $request)
    {
        $validatedData = Validator::make($request->all(), [
            'id' => 'required',
            'name' => 'required|min:3|max:255',
            'email' => 'required|min:3|max:255',
            'password' => 'required|min:3|max:20',
            'role' => 'required'

        ]);
        if ($validatedData->fails()) {
            $data =
                [
                    'msg' => 'not found',
                    'status' => 100,
                    'validator' => $validatedData->errors(),

                ];
            return response()->json($data);
        }
        $new = User::create([
            'id' => $request->id,
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
        ]);
        $data =
            [
                'msg' => 'get products',
                'status' => 100,
                'total' => 1,
                'data' =>  $new,
            ];
        return response()->json($data);
    }
    public function update(Request $request)
    {
        $edit = $request->old_id;
        $data = User::find($edit);
        if ($data) {
            $data->update([
                'id' => $request->id,
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password,
                'role' => $request->role,
            ]);
            $data =
                [
                    'msg' => 'updated sucssfully',
                    'status' => 100,
                    'validator' => $data,

                ];
            return response()->json($data);
        } else {
            $data =
                [
                    'msg' => 'not such',
                    'status' => 100,
                    'validator' => null,

                ];
            return response()->json($data);
        }
    }
}
