<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;
class KelolaUser extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $query = User::with('role');

    if ($request->filled('role') && $request->role != 'all') {

        $query->whereHas('role', function ($q) use ($request) {
            $q->where('name', $request->role);
        });

    }

    $users = $query->latest()->paginate(10);

    return view('admin.kelolauser', compact('users'));
}

    /**
     * Show the form for creating a new resource.
     */
  public function create()
{
    $roles = Role::all();

    return view('admin.tambahuser', compact('roles'));
}

    /**
     * Store a newly created resource in storage.
     */
  public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
        'role_id' => 'required|exists:roles,id',
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
        'role_id' => $request->role_id,
    ]);

    return redirect()
        ->route('kelolauser.index')
        ->with('success', 'User berhasil ditambahkan');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $user = User::findOrFail($id);

        return view('admin.detailuser', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
{
    $user = User::with('role')->findOrFail($id);
    $roles = Role::all();

    return view('admin.editUser', compact('user', 'roles'));
}

    /**
     * Update the specified resource in storage.
     */
  public function update(Request $request, string $id)
{
    $user = User::findOrFail($id);

    $request->validate([
        'role_id' => 'required|exists:roles,id',
    ]);

    $user->update([
        'role_id' => $request->role_id,
    ]);

    return redirect()
        ->route('kelolauser.index')
        ->with('success', 'Role berhasil diperbarui');
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return redirect()
            ->route('kelolauser.index')
            ->with('success', 'User berhasil dihapus');
    }
    
}
