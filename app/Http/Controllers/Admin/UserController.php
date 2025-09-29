<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoleChange;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $r)
    {
        $q = User::query()->orderBy('name');
        if ($s = $r->get('s')) {
            $q->where(function($w) use($s){
                $w->where('name','like',"%$s%")
                  ->orWhere('email','like',"%$s%");
            });
        }
        $users = $q->paginate(20);
        $roles = DB::table('roles')->orderBy('name')->pluck('name')->all();
        return view('admin.users.index', compact('users','roles','s'));
    }

    public function store(Request $r)
    {
        $roles = DB::table('roles')->pluck('name')->all();

        $r->validate([
            'name' => ['required','string','max:150'],
            'email'=> ['required','email','max:150','unique:users,email'],
            'password' => ['required','min:6'],
            'role' => ['required', Rule::in($roles)],
        ]);

        User::create([
            'name'=>$r->name, 'email'=>$r->email,
            'password'=>Hash::make($r->password), 'role'=>$r->role
        ]);

        return back()->with('ok','User dibuat.');
    }

    public function update(Request $r, User $user)
    {
        $roles = DB::table('roles')->pluck('name')->all();

        $r->validate([
            'name'  => ['required','string','max:150'],
            'email' => ['required','email','max:150', Rule::unique('users','email')->ignore($user->id)],
            'role'  => ['required', Rule::in($roles)],
        ]);

        // audit role jika berubah
        if ($user->role !== $r->role) {
            RoleChange::create([
                'user_id' => $user->id,
                'old_role'=> $user->role,
                'new_role'=> $r->role,
                'changed_by' => $r->user()->id,
            ]);
        }

        $user->update(['name'=>$r->name,'email'=>$r->email,'role'=>$r->role]);

        return back()->with('ok','User diperbarui.');
    }

    public function resetPassword(Request $r, User $user)
    {
        $r->validate(['password'=>'required|min:6']);
        $user->update(['password'=>Hash::make($r->password)]);
        return back()->with('ok','Password direset.');
    }
}
