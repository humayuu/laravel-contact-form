<?php

namespace App\Http\Controllers;

use App\Mail\ContactMe;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * For handle contact form
     */
    public function contactMe(Request $request)
    {
        $request->validate([
            'name' => 'required|max:50',
            'email' => 'required|email',
            'message' => 'required|min:20',
            'file' => 'nullable|file|max:5120',
        ]);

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

            return redirect()->back()->with('success', 'Email sent with attachment!');
        } catch (Exception $e) {
            Log::error('Mail Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to send email');
        }
    }
}