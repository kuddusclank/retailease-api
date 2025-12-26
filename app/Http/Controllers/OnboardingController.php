<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreOnboardingRequest;
use App\Http\Requests\StoreKycRequest;
use App\Models\User;
use App\Models\KycVerification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class OnboardingController extends Controller
{
    public function register(StoreOnboardingRequest $request)
    {
        // Hash the password
        $password = Hash::make($request->password);

        // Generate a UUID for external_id
        $externalId = (string) Str::uuid();

        // Create the user
        $user = User::create([
            'external_id' => $externalId,
            'role' => $request->role,
            'phone' => $request->phone,
            'status' => 'pending', // Initial status
            // name, email, password are not directly stored here as per new schema
        ]);

        return response()->json([
            'user_id' => $user->id,
            'role' => $user->role,
            'status' => $user->status,
            'message' => 'User registered successfully. Proceed to KYC.',
        ], Response::HTTP_CREATED);
    }

    public function kyc(StoreKycRequest $request)
    {
        $user = User::where('id', $request->user_id)->first();

        if (!$user) {
            return response()->json(['message' => 'User not found.'], Response::HTTP_NOT_FOUND);
        }

        if ($user->status !== 'pending') {
            return response()->json(['message' => 'User is not in pending status for KYC submission.'], Response::HTTP_BAD_REQUEST);
        }

        // Store files
        $paths = [];
        $userId = $user->id; // Use the internal user ID for folder structure

        try {
            DB::beginTransaction();

            $kycPath = "kyc/{$userId}";
            Storage::makeDirectory($kycPath);

            $paths['id_front_path'] = $request->file('id_front')->store("{$kycPath}", 'local');
            $paths['selfie_path'] = $request->file('selfie')->store("{$kycPath}", 'local');
            $paths['profile_picture_path'] = $request->file('profile_picture')->store("{$kycPath}", 'local');

            if ($request->hasFile('id_back')) {
                $paths['id_back_path'] = $request->file('id_back')->store("{$kycPath}", 'local');
            }

            // Create KYC verification record
            KycVerification::create([
                'user_id' => $user->id,
                'id_type' => $request->id_type,
                'id_number' => $request->id_number,
                'id_front_path' => $paths['id_front_path'],
                'id_back_path' => $paths['id_back_path'] ?? null,
                'selfie_path' => $paths['selfie_path'],
                'status' => 'pending', // KYC verification starts as pending
            ]);

            // Update user's profile picture path and status
            $user->update([
                'profile_picture_path' => $paths['profile_picture_path'],
                'status' => 'pending_review',
            ]);

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            // Clean up uploaded files in case of an error
            foreach ($paths as $path) {
                Storage::delete($path);
            }
            return response()->json(['message' => 'File upload or KYC record creation failed.', 'error' => $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return response()->json([
            'kyc_id' => $user->kycVerification->id, // Assuming a one-to-one relationship
            'status' => $user->status,
            'message' => 'KYC documents submitted successfully and awaiting review.',
        ], Response::HTTP_CREATED);
    }

    public function status(string $userId)
    {
        $user = User::where('id', $userId)->first();

        if (!$user) {
            return response()->json(['message' => 'User not found.'], Response::HTTP_NOT_FOUND);
        }

        return response()->json([
            'user_id' => $user->id,
            'role' => $user->role,
            'status' => $user->status,
            'profile_picture_path' => $user->profile_picture_path ? Storage::url($user->profile_picture_path) : null,
        ]);
    }
}
