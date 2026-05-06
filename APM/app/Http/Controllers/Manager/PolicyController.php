<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Policy;
use App\Models\Client;
use Illuminate\Http\Request;

class PolicyController extends Controller
{
    public function index()
    {
        $policies = Policy::with('client')->latest()->paginate(15);
        $clients = Client::orderBy('last_name')->get();

        return view('manager.policies', compact('policies', 'clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'policy_number' => 'required|unique:policies',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'premium' => 'required|numeric|min:0',
        ]);

        Policy::create($request->all());

        return redirect()->route('manager.policies')->with('success', 'Поліс створено!');
    }

    public function update(Request $request, Policy $policy)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'policy_number' => 'required|unique:policies,policy_number,'.$policy->id,
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'premium' => 'required|numeric|min:0',
        ]);

        $policy->update($request->all());

        return redirect()->route('manager.policies')->with('success', 'Поліс оновлено!');
    }

    public function destroy(Policy $policy)
    {
        $policy->delete();
        return redirect()->route('manager.policies')->with('success', 'Поліс видалено!');
    }
}
