<?php

namespace App\Http\Controllers;

use App\Models\Credit;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    /**
     * Record a payment for a credit.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'credit_id' => 'required|exists:credits,id',
                'amount' => 'required|numeric|min:0',
            ]);

            $amount = round($request->amount); // Bulatkan amount

            $credit = Credit::findOrFail($request->credit_id);

            // Cek otorisasi
            if ($credit->user_id !== auth()->id()) {
                Log::warning('Unauthorized payment attempt', [
                    'user_id' => auth()->id(),
                    'credit_id' => $request->credit_id,
                ]);
                return response()->json(['error' => 'Unauthorized: You do not own this credit'], 403);
            }

            // Cek status kredit
            if ($credit->status === 'paid') {
                return response()->json(['error' => 'Credit already paid off'], 400);
            }

            // Cek overpayment
            $remaining = $credit->loan_amount - $credit->paid_amount;
            if ($amount > $remaining) {
                return response()->json(['error' => 'Payment amount exceeds remaining balance'], 400);
            }

            $payment = Payment::create([
                'credit_id' => $request->credit_id,
                'amount' => $amount,
                'payment_date' => now(),
            ]);

            $credit->paid_amount += $amount;
            if ($credit->paid_amount >= $credit->loan_amount) {
                $credit->status = 'paid';
            }
            $credit->save();

            Log::info('Payment recorded successfully', [
                'payment_id' => $payment->id,
                'credit_id' => $credit->id,
                'amount' => $amount,
            ]);

            return response()->json([
                'message' => 'Payment recorded successfully',
                'payment' => $payment,
            ], 201);
        } catch (ValidationException $e) {
            Log::error('Payment validation failed', ['errors' => $e->errors()]);
            return response()->json(['error' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Payment processing failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Internal server error'], 500);
        }
    }
}
