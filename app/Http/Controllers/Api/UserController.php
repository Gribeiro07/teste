<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(User::orderBy('name')->paginate(20));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,gerente,caixa,estoquista',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
        ]);
        $data['password'] = Hash::make($data['password']);
        return response()->json(User::create($data), 201);
    }

    public function update(Request $request, User $user): JsonResponse
    {
        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => "sometimes|email|unique:users,email,{$user->id}",
            'password' => 'nullable|string|min:8',
            'role' => 'sometimes|in:admin,gerente,caixa,estoquista',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'active' => 'nullable|boolean',
        ]);
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        $user->update($data);
        return response()->json($user->fresh());
    }

    public function commissions(Request $request): JsonResponse
    {
        $start = Carbon::parse($request->get('start', now()->startOfMonth()));
        $end = Carbon::parse($request->get('end', now()));

        $commissions = DB::table('sales')
            ->join('users', 'sales.user_id', '=', 'users.id')
            ->where('sales.status', 'concluida')
            ->where('users.commission_rate', '>', 0)
            ->whereBetween('sales.created_at', [$start->startOfDay(), $end->endOfDay()])
            ->groupBy('users.id', 'users.name', 'users.commission_rate')
            ->select(
                'users.id', 'users.name', 'users.commission_rate',
                DB::raw('SUM(sales.total) as total_vendas'),
                DB::raw('SUM(sales.total * users.commission_rate / 100) as total_comissao'),
                DB::raw('COUNT(sales.id) as qtd_vendas'),
            )->get();

        return response()->json($commissions);
    }
}
