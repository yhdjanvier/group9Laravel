<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // GET /dashboard - registered users with PAGINATION (5 per page)
    public function index(Request $request)
    {
        $perPage = 5;
        $total = User::count();
        $pages = max((int) ceil($total / $perPage), 1);
        $page = min(max((int) $request->query('page', 1), 1), $pages);

        $users = User::orderBy('id')
            ->paginate($perPage, ['id', 'email', 'is_active', 'created_at'], 'page', $page);

        return view('dashboard', ['users' => $users]);
    }
}
