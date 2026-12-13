<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(): View
    {
        $employees = User::where('role', User::ROLE_LIVREUR)
            ->orderBy('name')
            ->get()
            ->map(function (User $employee) {
                $employee->deliveries_count = Delivery::where('assigned_employee_id', $employee->id)->count();
                $employee->delivered_count = Delivery::where('assigned_employee_id', $employee->id)
                    ->where('status', Delivery::STATUS_LIVREE)
                    ->count();

                return $employee;
            });

        return view('employees.index', compact('employees'));
    }

    public function show(User $employee): View
    {
        if ($employee->role !== User::ROLE_LIVREUR) {
            abort(404);
        }

        $deliveries = Delivery::with(['hotel', 'product'])
            ->where('assigned_employee_id', $employee->id)
            ->orderByDesc('planned_date')
            ->orderByDesc('id')
            ->paginate(15);

        return view('employees.show', compact('employee', 'deliveries'));
    }

    public function destroy(Request $request, User $employee): RedirectResponse
    {
        if ($employee->role !== User::ROLE_LIVREUR) {
            abort(404);
        }

        if ($employee->id === $request->user()->id) {
            return back()->withErrors(['delete' => 'Vous ne pouvez pas supprimer votre propre compte.']);
        }

        DB::table('sessions')->where('user_id', $employee->id)->delete();
        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Employé supprimé avec succès.');
    }
}
