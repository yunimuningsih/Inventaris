<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AccountExport;

use function PHPSTORM_META\type;

class AccountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($type)
    {
        // Konversi text di URL jadi angka role (Admin=1, Operator=2)
        $roleValue = ($type == 'admin') ? 1 : 2;

        $accounts = Account::where('role', $roleValue)->get();

        return view('admin.account.index', compact('accounts', 'type'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.account.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
             'nama' => 'required',
             'email' => 'required|email|unique:accounts,email',
             'role' => 'required',
             'new_password' => 'nullable|min:5',
        ]);

        // LOGIKA PASSWORD: 4 karakter awal email + ID terakhir/urutan
        $prefix = substr($request->email, 0, 4);
        $count = Account::count() + 1;
        $passwordPlain = $prefix . $count;

        Account::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($passwordPlain),
        ]);

        // Kirim password asli lewat session agar muncul di alert browser
        return redirect()->route('admin.account.index', $request->role == 1 ? 'admin' : 'operator')->with('success', 'Akun berhasil dibuat!')->with('generated_password', $passwordPlain);
    }

    public function resetpassword($id)
    {
        $user = Account::findOrFail($id);

        // Ambil 4 karakter awal email (misal: "budi@gmail.com" jadi "budi")
        $emailPart = substr($user->email, 0, 4);

        // Gabungkan dengan ID atau nomor kolom (misal: "budi12")
        $newPassword = $emailPart . $user->id;

        // Update password di database (jangan lupa di-hash)
        $user->update([
            'password' => Hash::make($newPassword)
        ]);

        // Kirim password baru ke session agar bisa ditangkap SweetAlert atau Alert biasa
        return redirect()->back()->with('reset_success', "Password berhasil direset menjadi: " . $newPassword);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $account = Account::findOrFail($id);
        return view('admin.account.edit', compact('account'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $account = Account::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:accounts,email,' . $id,
            'role' => 'required',
            'new_password' => 'nullable|min:5',
        ]);

        $data = [
            'nama' => $request->nama,
            'email' => $request->email,
            'role' => $request->role
        ];

        // Jika new_password diisi, maka update passwordnya
        if ($request->filled('new_password')) {
            $data['password'] = Hash::make($request->new_password);
        }

        $account->update($data);

        $type = ($account->role == 1) ? 'admin' : 'operator';
        return redirect()->route('admin.account.index', $type)->with('success', 'Data berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $account = Account::findOrFail($id);
        $type = ($account->role == 1) ? 'admin' : 'operator';

        $account->delete();
        return redirect()->route('admin.account.index', $type)->with('success', 'Data berhasil dihapus!');
    }

    public function export()
    {
        return Excel::download(new AccountExport, 'accounts.xlsx');
    }
}
