<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Phone;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; 

class UserController extends Controller
{
    public function index(){
        $users = User::all();
        return view('datatable', compact('users'));
    }

    public function create(){
        return view('form-users');
    }

    public function store(Request $request){
        try {
            
            $request->validate([
                'name' => 'required|min:3|max:255|alpha',
                'lastName' => 'required|min:3|max:255|alpha',
                'email' => 'required|email|unique:users,email',
            ]);
            
            DB::beginTransaction();
            User::create([
                'name' => $request->name,
                'lastName' => $request->lastName,
                'email' => $request->email,
                'password' => Hash::make('12345678'), 
            ]);
            DB::commit();

            return redirect()->route('datatable.index')->with('success', 'Usuario creado correctamente.');
        } catch(\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Error al crear: ' . $e->getMessage());
        }
    }

public function update(Request $request, $id)
{
    try {

        $validated = $request->validate([
            'name' => 'required|min:3|max:255',
            'lastName' => 'required|min:3|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
        ]);

        DB::beginTransaction();

        $user = User::findOrFail($id);

        $user->update($validated);

        DB::commit();

        return redirect()
            ->route('datatable.index')
            ->with('success', 'Usuario actualizado correctamente.');

    } catch (\Exception $e) {

        DB::rollBack();

        dd($e->getMessage());
    }
}

    public function destroy($id){
        try {
            // Forma correcta con Eloquent
            User::destroy($id); 
            return redirect()->route('datatable.index')->with('success', 'Usuario eliminado.');
        } catch(\Exception $e) {
            return redirect()->back()->with('error', 'Error al eliminar el usuario.');
        }
    }

    public function show($id){
        $user = User::with('phones')->findOrFail($id); 
        return view('user-show', compact('user'));
    }
    public function edit($id){
        $user = User::findOrfail($id);
        return view('user-update', compact('user'));
    }
}
