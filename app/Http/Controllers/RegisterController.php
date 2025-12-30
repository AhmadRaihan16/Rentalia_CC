<?php

namespace App\Http\Controllers;
use App\Models\User;
use Hash;
use Illuminate\Http\Request;


class RegisterController extends Controller
{

    public function index()
    {
        return view('register.index');
    }
    public function create()
    {
        //
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required',
        ],[
            'name.required' => 'Nama Tidak Boleh Kosong.',
            'email.required' => 'Email Tidak Boleh Kosong.',
            'email.email' => 'Format Email Harus Yang Benar',
            'password.required' => 'Password Tidak Boleh Kosong.'
        ]);

        User::create([
            'name'=> $request->name,
            'email'=> $request->email,
            'password'=>Hash::make($request->password),
            'role'=> 'customers'
        ]);
        session()->flash('success', 'Berhasil di daftarkan!');
        return redirect()->route('register');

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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
