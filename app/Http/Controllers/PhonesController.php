<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Phone;
use App\Models\User;
use Illuminate\Support\Facades\DB;




class PhonesController extends Controller
{
    public function create($id){
        $user=User::findOrFail($id);

        return view('user-phone', compact('user'));
    }
     public function store(Request $request,$id){
        try {
            
            $request->validate([
                'phone'=>'required|min:10|max:10',
            ]);
            
            DB::beginTransaction();
            Phone::create([
                'user_id' => $id,
                'phone' => $request->phone,

            ]);
            DB::commit();

            return redirect()->route('datatable.index')->with('success', 'Telefono creado correctamente.');
        } catch(\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Error al crear: ' . $e->getMessage());
        }
    }
    public function destroy($id){
        
        try {
            
             Phone::destroy($id);
             return redirect()->route('datatable.index')->with('success', 'Usuario eliminado.');

        } catch (\Throwable $th) {
             return redirect()->back()->with('error', 'Error al eliminar el usuario.');
        }
       
        
    }
}

