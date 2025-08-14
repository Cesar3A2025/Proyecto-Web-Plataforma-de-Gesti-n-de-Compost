<?php

namespace App\Http\Controllers;

use App\Models\PaymentVoucher;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserPlan;
use App\Models\Plan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class PaymentVoucherController extends Controller
{
    public function index()
    {
        $vouchers = PaymentVoucher::with(['user', 'plan'])
            ->where('state', '>', 0)
            ->paginate(10);

        return view('admin.vouchers.gestionVouchers', compact('vouchers'));
    }

    public function edit($id)
    {
        $voucher = PaymentVoucher::findOrFail($id);
        $users = User::where('state', '>', 0)->get();
        $plans = Plan::where('state', '>', 0)->get();
        return view('admin.vouchers.edit', compact('voucher', 'users', 'plans'));
    }

    public function update(Request $request, $id)
    {
        $voucher = PaymentVoucher::findOrFail($id);

        $request->validate([
            'observations' => 'nullable|string',
            'state' => 'required|in:0,1,2',
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($voucher->image);
            $voucher->image = $request->file('image')->store('uploads/vouchers', 'public');
        }
        
        $voucher->observations = $request->observations;
        $voucher->state = $request->state;
        $voucher->updated_by = Auth::id();
        $voucher->save();

        if ($request->state == 2)
        {
            
            UserPlan::where('idUser', $voucher->user->id)->update(['active' => 0]);
            UserPlan::create([
                'idUser' => $voucher->user->id,
                'idPlan' => $voucher->plan->id,
                'started_at' => now(),
                'expires_at' => now()->addDays(30),
                'active' => 1,
            ]);

        }
        return redirect()->route('vouchers.edit', $voucher->id)->with('success', '✅ Comprobante actualizado.');
    }


    public function delete()
    {
        $vouchers = PaymentVoucher::with(['user', 'plan'])->where('state', 0)->paginate(10);
        return view('admin.vouchers.delete', compact('vouchers'));
    }

    public function activate($id)
    {
        $voucher = PaymentVoucher::findOrFail($id);
        $voucher->state = 1;
        $voucher->save();

        return redirect()->route('vouchers.delete')->with('success', '✅ Comprobante reactivado.');
    }
}
