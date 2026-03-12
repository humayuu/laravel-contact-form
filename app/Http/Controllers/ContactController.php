<?php

namespace App\Http\Controllers;

use App\Mail\ContactMe;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    /**
     * For handle contact form
     */
    public function contactMe(Request $request)
    {
        $mailValidate = Validator::make($request->all(), [
            'name' => 'required|max:50',
            'email' => 'required|email',
            'message' => 'required|min:20',
            'file' => 'nullable|file|max:5120',
        ]);

        if ($mailValidate->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $mailValidate->errors()->all(),
            ], 422);
        }

        try {
            $filePath = null;

            if ($request->hasFile('file')) {
                $filePath = $request->file('file')->store('attachments');
            }

            $user = [
                'name' => $request->name,
                'email' => $request->email,
                'message' => $request->message,
                'file' => $filePath,
            ];

            Mail::to('humayun11998@gmail.com')->send(new ContactMe($user));

            return response()->json([
                'status' => true,
                'message' => 'Successfully Send email'
            ], 200);
        } catch (Exception $e) {
            Log::error('Mail Error: ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Failed to send email'
            ], 500);
        }
    }
}