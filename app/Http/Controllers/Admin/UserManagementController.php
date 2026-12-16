<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UserManagementController extends Controller
{
 

    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));
    
        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%")
                      ->orWhere('state', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();
    
        return view('admin.users.index', compact('users', 'search'));
    }

    public function create()
    {
        $this->authorizeSuperAdmin();

        $roles = Role::whereIn('name', ['admin','guest',])
            ->orderBy('name')->get();
       
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $this->authorizeSuperAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:100',
                'unique:users,email',
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role_id' => [
                'required',
                Rule::exists('roles', 'id')
                    ->whereIn('name', ['admin', 'guest']),
            ],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            $user->roles()->attach($validated['role_id']);
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }
    public function export(Request $request): StreamedResponse
    {
        $search = trim($request->input('search', ''));
    
        $fileName = 'users_' . now()->format('Y-m-d_H-i-s') . '.csv';
    
        return response()->streamDownload(function () use ($search) {
            $handle = fopen('php://output', 'w');
    
            // Excel UTF-8 support
            fwrite($handle, "\xEF\xBB\xBF");
    
            fputcsv($handle, [
                'ID',
                'Name',
                'Email',
                'Phone',
                'State',
                'Joining Date',
            ]);
    
            User::query()
                ->when($search !== '', function ($query) use ($search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%")
                          ->orWhere('phone', 'like', "%{$search}%")
                          ->orWhere('state', 'like', "%{$search}%");
                    });
                })
                ->orderBy('id')
                ->chunkById(500, function ($users) use ($handle) {
                    foreach ($users as $user) {
                        fputcsv($handle, [
                            $user->id,
                            $user->name,
                            $user->email,
                            $user->phone,
                            $user->state,
                            $user->created_at
                                ? $user->created_at->format('d-m-Y')
                                : '',
                        ]);
                    }
                });
    
            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
    
    public function enquiries()
    {
        $enquiries = DB::table('product_enquiries')
            ->orderByDesc('created_at')
            ->get();
    
        return view('admin.enquiries.index', compact('enquiries'));
    }
    public function contacts()
    {
        $contacts = DB::table('contact_enquiries')
            ->orderByDesc('created_at')
            ->orderByDesc('id') // tie-breaker so rows with the same timestamp keep a stable order across pages
            ->paginate(15)
            ->through(function ($row) {
                $row->status = $row->status ?? 'new';
                return $row;
            });
    
        // Counts across the whole table, not just the current page
        $counts = DB::table('contact_enquiries')
            ->selectRaw("COALESCE(status, 'new') as status, COUNT(*) as total")
            ->groupByRaw("COALESCE(status, 'new')")
            ->pluck('total', 'status');
    
        return view('admin.enquiries.contacts', compact('contacts', 'counts'));
    }
}