<?php

namespace App\Http\Controllers;

use App\Models\Fertilizer;
use App\Models\UserPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File; 
use Illuminate\Support\Facades\DB;
use App\Models\Location;

class FertilizerController extends Controller
{
    public function index()
    {
        $userV = Auth::User();
        $fertilizers = Fertilizer::with(['location', 'user'])
            ->where('state', 1)
            ->where('idUser', $userV->id)
            ->paginate(10); // Esto reemplaza LIMIT y OFFSET automáticamente

        return view('user.vistaProductos', compact('fertilizers', 'userV'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::User();
        return view('admin.create', ['userV' => $user]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'nullable|string',
            'type' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
            'address' => 'required|string',
            'link' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        $enlace = $request->link;
        $lat = $lng = null;

        if (
            preg_match('/[?&]q=(-?\d+\.\d+),(-?\d+\.\d+)/', $enlace, $matches) ||   // ?q=lat,lng
            preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $enlace, $matches) ||       // @lat,lng
            preg_match('/(-?\d+\.\d+),(-?\d+\.\d+)/', $enlace, $matches)           // cualquier lat,lng
        ) {
            $lat = number_format((float)$matches[1], 8, '.', '');
            $lng = number_format((float)$matches[2], 8, '.', '');
        } else {
            return back()->with('error', 'No se pudo extraer latitud y longitud del enlace.');
        }
        DB::beginTransaction();
        try {
            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('uploads/fertilizers', 'public');
            }

            $fertilizer = Fertilizer::create([
                'idUser' => Auth::User()->id,
                'title' => $request->title,
                'description' => $request->description,
                'type' => $request->type,
                'amount' => $request->amount,
                'stock' => $request->stock,
                'price' => $request->price,
                'image' => $imagePath
            ]);

            Location::create([
                'idFertilizer' => $fertilizer->id,
                'latitude' => $lat,
                'longitude' => $lng,
                'address' => $request->address,
                'link_google_maps' => $enlace
            ]);

            DB::commit();
            return redirect()->route('vista')->with('success', 'Producto creado correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('vista')->with('error', 'Error al guardar: ' . $e->getMessage());
        }

    }

   
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */

public function update(Request $request, $id)
{
    $fertilizer = Fertilizer::findOrFail($id);

    $request->validate([
        'title' => 'required|string|max:100',
        'description' => 'nullable|string',
        'type' => 'required|string',
        'amount' => 'required|numeric|min:0',
        'stock' => 'required|numeric|min:0',
        'price' => 'required|numeric|min:0',
        'image' => 'nullable|image|max:2048',
    ]);

    // Manejar imagen si se sube
    if ($request->hasFile('image')) {
        // Eliminar imagen anterior si existe
        if ($fertilizer->image && File::exists(public_path($fertilizer->image))) {
            unlink(public_path($fertilizer->image));
        }

        $file = $request->file('image');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/productos'), $filename);
        $fertilizer->image = 'uploads/productos/' . $filename;
    }

    if( $fertilizer->update([
        'title' => $request->title,
        'description' => $request->description,
        'type' => $request->type,
        'amount' => $request->amount,
        'stock' => $request->stock,
        'price' => $request->price,
        'updated_at' => Auth::id(),
        'image' => $fertilizer->image // Esto asegura que no se borre si no hay nueva imagen
    ])
    )
    {return redirect()->route('vista')->with('success', 'Producto actualizado correctamente.');
    }
    else{
        return redirect()->route('vista')->with('error', 'Error al actualizar.');
    }
    // Actualizar datos
   

    
}

public function destroy($id)
{
    $fertilizer = Fertilizer::findOrFail($id);

    // Eliminar imagen física si existe
    if ($fertilizer->image && File::exists(public_path($fertilizer->image))) {
        unlink(public_path($fertilizer->image));
    }

   $fertilizer->update([
    'state' => 0,
    'featured' => 0,
]);

    return redirect()->route('vista')->with('success', 'Producto eliminado exitosamente.');
}

public function starw($id)
{
    $user = Auth::user();
    $plan = UserPlan::where('idUser', $user->id)
                ->where('active', 1)
                ->firstOrFail();

    $post = match ($plan->idPlan) {
        1 => 1,
        2 => 3,
        3 => 6,
        default => 0,
    };

    $fertilizer = Fertilizer::findOrFail($id);

    $rest = Fertilizer::where('idUser', $user->id)
                      ->where('featured', 1)
                      ->count();

    if ($fertilizer->featured == 1) {
        // Si ya está destacado, desmarcarlo sin límite
        $fertilizer->featured = 0;
        $fertilizer->save();
        return redirect()->route('vista')->with('success', 'Producto desmarcado correctamente.');
    } else {
        // Si quiere marcarlo, verifica que no exceda límite
        if ($rest < $post) {
            $fertilizer->featured = 1;
            $fertilizer->save();
            return redirect()->route('vista')->with('success', 'Producto marcado como destacado correctamente.');
        } else {
            return redirect()->route('vista')->with('error', 'Adquiera un plan mejorado para poder marcar más productos destacados.');
        }
    }
}


}

    
