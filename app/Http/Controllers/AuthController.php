<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    /**
     * Register a new customer.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function register(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:8|confirmed',
                'nik' => 'required|string|size:16|unique:customers,nik',
                'address' => 'required|string',
                'birth_date' => 'required|date|before:today',
                'phone_number' => 'required|string|max:15|unique:customers,phone_number',
                'occupation' => 'required|string|max:255',
            ]);

            // Gunakan transaksi untuk pastikan data user dan customer tersimpan
            return DB::transaction(function () use ($request) {
                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                ]);

                $customer = Customer::create([
                    'user_id' => $user->id,
                    'nik' => $request->nik,
                    'address' => $request->address,
                    'birth_date' => $request->birth_date,
                    'phone_number' => $request->phone_number,
                    'occupation' => $request->occupation,
                ]);

                $token = $user->createToken('api-token')->plainTextToken;

                Log::info('User registered successfully', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'customer_id' => $customer->id,
                ]);

                return response()->json([
                    'message' => 'Registration successful',
                    'token' => $token,
                    'user' => $user,
                    'customer' => $customer,
                ], 201);
            });
        } catch (ValidationException $e) {
            Log::error('Registration validation failed', ['errors' => $e->errors()]);
            return response()->json(['error' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Registration failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Internal server error'], 500);
        }
    }

    public function show ()
    {
        $user = auth()->id();
        return response()->json($user);
    }

    /**
     * Login a user and return a token.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json(['token' => $token]);
    }
}
