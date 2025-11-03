<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\{Hash, Auth, Validator};


class AuthController extends Controller
{

    //index method
    public function index()
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json(['error' => 'User is not authenticated'], 401);
        }

        if ($user->role != 'admin') {
            return response()->json(['error' => 'Unauthorized: You are not an admin'], 403);
        }

        return response()->json(User::all());
    }


    //View user
    public function show($id)
    {

        if (auth()->user()->role != 'admin') {
            return response()->json(['error' => 'Unauthorized : You are not an admin'], 401);
        }

        $user = User::find($id);
        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        return response()->json($user);
    }

    //reset password

    public function resetPassword(Request $request)
    {
        if (auth()->user()->role != 'admin') {
            return response()->json(['error' => 'Unauthorized: You are not an admin'], 403);
        }

        $request->validate([
            'password' => 'required',
        ]);

        $user = User::find($request->id);

        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        $user->password = Hash::make($request->password ?? 12345678);
        $user->save();

        return response()->json([
            'message' => 'Password reset successfully',
            'user' => $user
        ]);
    }

    //create user
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'required|string|min:6',
            'role' => 'required|in:secretary,doctor,admin' // Use 'in' instead of 'enum'
        ]);

        $user = User::create([
            'name' => $validatedData['name'],
            'password' => Hash::make($validatedData['password']),
            'role' => $validatedData['role']
        ]);


        return response()->json([
            'message' => 'User created successfully',
            'user' => $user
        ]);
    }

    //login    
    public function login(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('name', $request->name)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'زانیاریەکان هەڵەیە'], 401);
        }

        // Issue the Sanctum token
        $token = $user->createToken('ClinicApp')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'user' => $user,
            'token' => $token
        ]);
    }

    //logout
    public function logout(Request $request)
    {
        // Invalidate the current Sanctum token
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }


    //update user
    public function update(Request $request, $id)
    {

        if (auth()->user()->role != 'admin') {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $user = User::find($id);
        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'string',
            'role' => 'in:secretary,doctor,admin' // Use 'in' instead of 'enum'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user->name = $request->input('name');
        $user->role = $request->input('role');
        $user->save();

        return response()->json(['message' => 'User updated successfully']);
    }


    //delete user
    public function destroy($id)
    {
        //if not admin cant do this
        if (auth()->user()->role != 'admin') {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // if that user is user who loged cant delete
        if (auth()->user()->id == $id) {
            return response()->json(['error' => 'You cannot delete yourself'], 403);
        }

        $user = User::find($id);
        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }
        $user->delete();
        return response()->json(['message' => 'User deleted successfully']);
    }
}
