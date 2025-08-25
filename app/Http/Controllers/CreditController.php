<?php

namespace App\Http\Controllers;

use App\Models\Credit;
use App\Models\Motor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class CreditController extends Controller
{
    /**
     * Create a new credit for a motor.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'motor_id' => 'required|exists:motors,id',
                'tenor_months' => 'required|integer|min:3|max:36',
                'down_payment' => 'nullable|numeric|min:0',
            ]);

            $down_payment = round($request->down_payment ?? 0); //

            // Cek apakah motor sudah dikredit dengan status active
            if (Credit::where('motor_id', $request->motor_id)->where('status', 'active')->exists()) {
                Log::warning('Attempt to credit already credited motor', [
                    'motor_id' => $request->motor_id,
                    'user_id' => auth()->id(),
                ]);
                return response()->json(['error' => 'This motor is already under an active credit'], 400);
            }

            $motor = Motor::findOrFail($request->motor_id);
            if ($down_payment > $motor->price) {
                return response()->json(['error' => 'Down payment cannot exceed motor price'], 400);
            }

            $loan_amount = round($motor->price - $down_payment); //
            if ($loan_amount <= 0) {
                return response()->json(['error' => 'Loan amount must be positive'], 400);
            }

            $monthly_installment = round($loan_amount / $request->tenor_months); //

            $credit = Credit::create([
                'user_id' => auth()->id(),
                'motor_id' => $request->motor_id,
                'tenor_months' => $request->tenor_months,
                'motor_price' => round($motor->price), //  
                'down_payment' => $down_payment,
                'loan_amount' => $loan_amount,
                'monthly_installment' => $monthly_installment,
                'paid_amount' => 0,
                'status' => 'active',
            ]);

            Log::info('Credit created successfully', [
                'credit_id' => $credit->id,
                'motor_id' => $request->motor_id,
                'user_id' => auth()->id(),
                'motor_price' => $credit->motor_price,
                'down_payment' => $down_payment,
            ]);

            return response()->json(['success' => 'Credit created successfully', 'credit' => $credit], 201);
        } catch (ValidationException $e) {
            Log::error('Credit creation validation failed', ['errors' => $e->errors()]);
            return response()->json(['error' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Credit creation failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Internal server error'], 500);
        }
    }

    /**
     * Display details of a specific credit with summary.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $credit = Credit::with(['motor', 'payments'])->findOrFail($id);
            if ($credit->user_id !== auth()->id()) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            $total_due = $credit->loan_amount;
            $paid = $credit->paid_amount;
            $remaining_amount = max(0, $total_due - $paid);
            $remaining_months = ($remaining_amount > 0) ? ceil($remaining_amount / $credit->monthly_installment) : 0;

            return response()->json([
                'credit' => $credit,
                'summary' => [
                    'motor_price' => (int) $credit->motor_price,
                    'total_due' => (int) $total_due,
                    'down_payment' => (int) $credit->down_payment,
                    'monthly_installment' => (int) $credit->monthly_installment,
                    'paid_amount' => (int) $paid,
                    'remaining_amount' => (int) $remaining_amount,
                    'remaining_months' => (int) $remaining_months,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Credit retrieval failed', [
                'credit_id' => $id,
                'message' => $e->getMessage(),
            ]);
            return response()->json(['error' => 'Internal server error'], 500);
        }
    }
}
