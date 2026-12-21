<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Schema\Blueprint;

class AccountDeletionController extends Controller
{
    /**
     * Display the Account & Data Deletion Request page.
     */
    public function index()
    {
        return view('delete-account');
    }

    /**
     * Handle submission of account and data deletion request.
     */
    public function submit(Request $request)
    {
        $request->validate([
            'phone' => ['required', 'string', 'min:10', 'max:20', 'regex:/^[0-9+\s\-()]+$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'reason' => ['nullable', 'string', 'max:500'],
            'confirm_deletion' => ['required', 'accepted'],
        ], [
            'phone.required' => 'Please enter the mobile number registered with your SenaPrep account.',
            'phone.regex' => 'Please enter a valid mobile number containing only digits.',
            'phone.min' => 'Mobile number must be at least 10 digits.',
            'confirm_deletion.accepted' => 'You must check the confirmation box acknowledging permanent data deletion.',
        ]);

        $rawPhone = trim($request->input('phone'));
        
        // Normalize phone number (extract digits only)
        $cleanPhone = preg_replace('/[^0-9]/', '', $rawPhone);
        if (strlen($cleanPhone) === 12 && str_starts_with($cleanPhone, '91')) {
            $cleanPhone = substr($cleanPhone, 2);
        } elseif (strlen($cleanPhone) === 11 && str_starts_with($cleanPhone, '0')) {
            $cleanPhone = substr($cleanPhone, 1);
        }

        $email = trim($request->input('email', ''));
        $reason = trim($request->input('reason', ''));
        $requestId = 'DEL-' . strtoupper(substr(uniqid(), -6)) . rand(10, 99);

        // Attempt to find user in SenaPrep backend database
        $matchedUser = null;
        try {
            $matchedUser = DB::connection('senaprep_backend')
                ->table('users')
                ->where(function ($query) use ($cleanPhone, $rawPhone) {
                    $query->where('whatsapp_number', $cleanPhone)
                          ->orWhere('whatsapp_number', $rawPhone)
                          ->orWhere('telegram_number', $cleanPhone)
                          ->orWhere('telegram_number', $rawPhone);
                })
                ->select('id', 'name', 'email', 'whatsapp_number')
                ->first();
        } catch (\Exception $e) {
            Log::warning('AccountDeletionController: Backend connection error: ' . $e->getMessage());
        }

        $userId = $matchedUser ? $matchedUser->id : null;
        $finalEmail = (!empty($matchedUser->email)) ? $matchedUser->email : ($email ?: null);
        $userName = $matchedUser ? $matchedUser->name : null;

        // Ensure table exists on default DB (fallback if migration was not executed)
        try {
            if (!Schema::hasTable('account_deletion_requests')) {
                Schema::create('account_deletion_requests', function (Blueprint $table) {
                    $table->id();
                    $table->string('request_id')->unique();
                    $table->unsignedBigInteger('user_id')->nullable();
                    $table->string('phone');
                    $table->string('email')->nullable();
                    $table->text('reason')->nullable();
                    $table->string('status')->default('pending');
                    $table->string('ip_address')->nullable();
                    $table->text('user_agent')->nullable();
                    $table->timestamps();
                });
            }

            DB::table('account_deletion_requests')->insert([
                'request_id' => $requestId,
                'user_id' => $userId,
                'phone' => $cleanPhone ?: $rawPhone,
                'email' => $finalEmail,
                'reason' => $reason ?: null,
                'status' => 'pending',
                'ip_address' => $request->ip(),
                'user_agent' => substr($request->userAgent() ?? '', 0, 500),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error('AccountDeletionController: Could not save deletion request to database: ' . $e->getMessage());
        }

        // Write to system log for record-keeping and auditing
        Log::channel('single')->info("DATA_DELETION_REQUEST: RequestID={$requestId}, Phone={$cleanPhone}, UserID=" . ($userId ?: 'N/A') . ", Name=" . ($userName ?: 'Unknown') . ", Email=" . ($finalEmail ?: 'N/A') . ", IP=" . $request->ip());

        return redirect()->route('account.delete')->with([
            'deletion_success' => true,
            'request_id' => $requestId,
            'submitted_phone' => $cleanPhone ?: $rawPhone,
            'user_found' => (bool)$matchedUser,
            'user_name' => $userName,
        ]);
    }
}
