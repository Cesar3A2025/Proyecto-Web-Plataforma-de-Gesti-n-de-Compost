<?php

namespace App\Http\Controllers;

use App\Models\UserReference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\User;



class UserReferenceController extends Controller
{
    // Controlador
    public function index()
    {
        $references = UserReference::with(['user'])->paginate(10); // 👈 Esto permite usar links()
        return view('admin.user_references.gestionUserReferences', compact('references'));
    }


    public function create()
    {
        $usuarios = User::all();
        return view('admin.user_references.create', compact('usuarios'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'idUser' => 'required|exists:users,id',
            'phone' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:100',
            'whatsapp_link' => 'nullable|url|max:255',
            'facebook_link' => 'nullable|url|max:255',
            'instagram_link' => 'nullable|url|max:255',
            'youtube_link' => 'nullable|url|max:255',
            'tiktok_link' => 'nullable|url|max:255',
            'qr_image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('qr_image')) {
            $validated['qr_image'] = $request->file('qr_image')->store('uploads/qr_images', 'public');
        }

        $validated['updated_by'] = Auth::id();

        UserReference::create($validated);

        return redirect()->route('user_references.create')->with('success', 'Referencia creada correctamente.');
    }

    public function edit(UserReference $user_reference)
    {
        $usuarios = User::all(); // Si necesitas mostrar algo del usuario
        return view('admin.user_references.edit', compact('user_reference', 'usuarios'));
    }


    public function update(Request $request, UserReference $user_reference)
    {
        $validated = $request->validate([
            'phone' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:100',
            'whatsapp_link' => 'nullable|url|max:255',
            'facebook_link' => 'nullable|url|max:255',
            'instagram_link' => 'nullable|url|max:255',
            'youtube_link' => 'nullable|url|max:255',
            'tiktok_link' => 'nullable|url|max:255',
            'qr_image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('qr_image')) {
            // Eliminar imagen anterior si existe
            if ($user_reference->qr_image) {
                Storage::disk('public')->delete($user_reference->qr_image);
            }

            $validated['qr_image'] = $request->file('qr_image')->store('uploads/qr_images', 'public');
        }

        $validated['updated_by'] = Auth::id();

        $user_reference->update($validated);

        return redirect()->route('user_references.edit', $user_reference->id)
            ->with('success', 'Referencia actualizada correctamente.');
    }
}
