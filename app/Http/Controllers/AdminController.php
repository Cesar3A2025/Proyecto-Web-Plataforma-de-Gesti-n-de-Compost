<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     * 
     */
    public function index()
    {
        $user = User::all();
        
        return view('admin.gestionUser', compact('user'));
    }

    public function dashboardAdmin()
    {
        // Obtener el usuario autenticado
        $user = Auth::User();
        
        return view('admin.inicio', [
            'userV' => $user
        ]);
    }

    public function dashboardUser()
    {
        // Obtener el usuario autenticado
        $user = Auth::User();
        
        return view('user.inicio', [
            'userV' => $user
        ]);
    }
    public function dashboardAdminG()
    {
    $user = Auth::User();           // Usuario autenticado
    $user1 = User::where('state', 1)->get();          // Todos los usuarios

    return view('admin.gestionUser', [
        'userV' => $user,
        'user1' => $user1
    ]);


    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::User();
        return view('admin.create', ['userV' => $user]);
    }

     public function vistaEditar()
    {
        $user = User::all();
        return view('admin.edit', ['userV' => $user]);
    }

    /**
     * Store a newly created resource in storage.
     */
       public function store(Request $request)
        {
    $request->validate([
        'name' => 'required|string',
        'firstLastName' => 'required|string',
        'username' => 'required|string',
        'email' => 'required|email|unique:users',
        'role' => 'required|in:admin,user,client',
        'password' => 'required|min:6',
    ]);

    try {
        DB::beginTransaction();

        $user = User::create([
            'name' => $request->name,
            'firstLastName' => $request->firstLastName,
            'secondLastName' => $request->secondLastName ?? '',
            'username' => $request->username,
            'email' => $request->email,
            'role' => $request->role,
            'password' => bcrypt($request->password),
        ]);

        // 👉 Aquí pegas el dd para ver qué se ha creado
        
        if ($user->role === 'user') {
            UserPlan::create([
                'idUser' => $user->id,
                'idPlan' => 1,
                'started_at' => now(),
                'expires_at' => now()->addDays(90),
                'active' => 1
            ]);
        }

        DB::commit();
        return redirect()->route('gU')->with('success', 'Usuario creado correctamente.');

    } catch (\Exception $e) {
        DB::rollBack();
        return back()->withInput()->with('error', 'Error al crear el usuario: ' . $e->getMessage());
    }
}

    public function store1(Request $request)
    {
         $request->validate([
        'name' => 'required|string|max:255',
        'firstLastName' => 'required|string|max:255',
        'secondLastName' => 'required|string|max:255',
        'username' => 'required|string|max:255|unique:users',
        'email' => 'required|email|unique:users',
        'password' => 'required|string|min:6',
    ]);

    User::create([
        'name' => $request->name,
        'firstLastName' => $request->firstLastName,
        'secondLastName' => $request->secondLastName,
        'username' => $request->username,
        'email' => $request->email,
        'role' => 'client',
        'password' => Hash::make($request->password),
    ]);

    return redirect()->route('login')->with('success', 'Usuario creado.');
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        $userV = Auth::User();
        return view('admin.edit', compact('user', 'userV'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        /*
        $request->validate([
            'name' => 'required|string',
            'email' => "required|email|unique:users",
            'role' => 'required|in:admin,user',
            'password' => 'nullable|min:6',
        ]);*/

        $user->name = $request->name;
        //$user->firstLastName = $request->name;
        //$user->secondLastName = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        $user->save();

        return redirect()->route('gU')->with('success', 'Usuario actualizado.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->update(['estado' => 0]);
        return redirect()->route('gU')->with('success', 'Usuario eliminado.');
    }

    public function cambiarContrasenia(Request $request)
    {
        $userV = Auth::User();
        return view('admin.cambiarContrasenia', compact('userV'));
    }
    public function actualizarContrasenia(Request $request)
    {
        function validarContrasenia($contrasenia) {
        return (
            strlen($contrasenia) >= 8 &&
            preg_match('/[a-z]/', $contrasenia) &&       // minúscula
            preg_match('/[A-Z]/', $contrasenia) &&       // mayúscula
            preg_match('/\d/', $contrasenia) &&          // número
            preg_match('/[\W_]/', $contrasenia)          // carácter especial
        );
        }
        $usuario = Auth::user();
        $newC = $request->input('Ncontra');
        $confirm = $request->input('Ccontra');
        $oldC = $request->input('Acontra');
        $oldCH = bcrypt($oldC);
        $newCH = bcrypt($newC);

        if (Hash::check($oldC, $usuario->password) && $newC == $confirm){
            if(validarContrasenia($newC))
            {
                // Actualizar la contraseña en la base de datos
            DB::table('users')
                ->where('id', $usuario->id)
                ->update(['password' => $newCH]);

            return redirect()->back()->with('success', 'Contraseña actualizada con éxito');
            }
            else
            {
                return redirect()->back()->with('error', 'La nueva contraseña debe tener al menos 8 caracteres, una minuscula, mayuscula, numero y caracter especial');
            }
            
        } else {
            return redirect()->back()->with('error', 'La contraseña actual es incorrecta');
        }
    }

}
