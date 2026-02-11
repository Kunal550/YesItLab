<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([

            'name' => 'required|regex:/^[A-Za-z]+((\s)?([A-Za-z])+)*$/',
            'email' => 'required|string|email|max:255|unique:users',
            'mobile' => 'required|digits:10',
            'image' => 'nullable|mimes:jpeg,png,jpg,gif',
            'password' => 'required|min:6'

        ]);

        $imageName = '';
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . request()->image->extension();
            request()->image->move(public_path('uploads'), $imageName);
        }
        // dd($imageName);
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'profile_pic' => $imageName,
            'password' => Hash::make($request->password),
        ]);
        return redirect('users')->with('success', 'User added successfully');
    }

    public function edit(Request $request, $id)
    {
        $user = User::findOrFail($id);
        // dd($user);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|regex:/^[a-zA-Z ]+$/',
            'email' => 'required|email|regex:/^[^@]+@[^@]+\.[a-zA-Z]{2,}$/|unique:users,email,'.$id,
            'mobile' => 'required|digits:10',
            'image' => 'nullable|mimes:png,jpg,jpeg'
        ]);

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads'), $imageName);
            $user->profile_pic = $imageName;
        }

        $user->update($request->except('image'));

        return redirect('users')->with('success', 'User updated successfully');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect('users')->with('success', 'User deleted');
    }

    public function exportCsv()
    {
        $fileName = 'users.csv';
        $users = User::all();

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
        ];

        $callback = function () use ($users) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Name', 'Email', 'Mobile']);

            foreach ($users as $user) {
                fputcsv($file, [$user->name, $user->email, $user->mobile]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
