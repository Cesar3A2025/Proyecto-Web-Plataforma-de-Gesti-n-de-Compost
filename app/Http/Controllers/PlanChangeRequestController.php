<?php

namespace App\Http\Controllers;

use App\Models\PlanChangeRequest;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Plan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class PlanChangeRequestController extends Controller
{
    public function index()
    {
        $change_plans = PlanChangeRequest::with(['user', 'plan'])
            ->where('state', '>', 0)
            ->paginate(10);

        return view('admin.change_plans.gestionChangePlans', compact('change_plans'));
    }

    public function edit($id)
    {
        $change_plan = PlanChangeRequest::findOrFail($id);
        $users = User::where('state', '>', 0)->get();
        $plans = Plan::where('state', '>', 0)->get();
        return view('admin.change_plans.edit', compact('change_plan', 'users', 'plans'));
    }

    public function update(Request $request, $id)
    {
        $change_plan = PlanChangeRequest::findOrFail($id);

        $request->validate([
            'observations' => 'nullable|string',
            'state' => 'required|in:0,1,2',
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($change_plan->image);
            $change_plan->image = $request->file('image')->store('uploads/vouchers', 'public');
        }
        $change_plan->observations = $request->observations;
        $change_plan->state = $request->state;
        $change_plan->updated_by = Auth::id();
        $change_plan->save();
        return redirect()->route('change_plans.edit', $change_plan->id)->with('success', '✅ Comprobante actualizado.');
    }


    public function delete()
    {
        $change_plans = PlanChangeRequest::with(['user', 'plan'])->where('state', 0)->paginate(10);
        return view('admin.change_plans.delete', compact('change_plans'));
    }

    public function activate($id)
    {
        $change_plan = PlanChangeRequest::findOrFail($id);
        $change_plan->state = 1;
        $change_plan->save();

        return redirect()->route('change_plans.delete')->with('success', '✅ Comprobante reactivado.');
    }
}
