<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('is_admin', false)->with('orders');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $clients = $query->paginate(20);

        return view('admin.clients.index', compact('clients'));
    }

    public function export(Request $request)
    {
        $fileName = 'clientes-' . date('Y-m-d') . '.csv';
        $users = User::where('is_admin', false)->with(['orders' => function($q) {
            $q->latest();
        }]);

        if ($request->has('search')) {
            $search = $request->search;
            $users->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $callback = function() use($users) {
            $file = fopen('php://output', 'w');
            fputcsv($file, array('Nome', 'Email', 'Telefone', 'Data Cadastro', 'Total Pedidos'));

            $users->chunk(100, function($users) use($file) {
                foreach ($users as $user) {
                    $phone = $user->orders->first()->customer_phone ?? '';
                    fputcsv($file, array($user->name, $user->email, $phone, $user->created_at->format('d/m/Y'), $user->orders->count()));
                }
            });

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
