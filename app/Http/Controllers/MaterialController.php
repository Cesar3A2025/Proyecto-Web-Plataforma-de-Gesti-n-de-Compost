<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

use Psy\CodeCleaner\FunctionReturnInWriteContextPass;


class MaterialController extends Controller
{
    public function index(Request $request)
    {
        $materials = Material::query()
            ->when($request->search, fn($q) => $q->where('name', 'like', '%'.$request->search.'%'))
            ->paginate(12);

        return view('user.education.index', compact('materials'));
    }

    public function filtrar(Request $request)
{
    $material = Material::query();

    if ($request->filled('search')) {
        $material->where('name', 'like', '%' . $request->search . '%');
    }

    if ($request->filled('clasification')) {
        $material->where('clasification', $request->clasification);
    }

    if ($request->filled('aptitude')) {
        $material->where('aptitude', $request->aptitude);
    }

    if ($request->filled('type_category')) {
        $material->where('type_category', $request->type_category);
    }
    if (!$request->filled('search') && !$request->filled('clasification') && !$request->filled('aptitude') && !$request->filled('type_category'))
    {
        return redirect()->route('materiales.index');
    }

    $materials = $material->paginate(9);

    return view('user.education.index', compact('materials'));
}

}