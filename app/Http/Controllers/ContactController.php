<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
            'phone' => 'nullable',
            'message' => 'required|min:5',
        ]);

        // 1) Enregistrer en base
        ContactMessage::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'message' => $request->message,
        ]);

        // 2) Envoyer une notification email simple
        Mail::raw("Nouveau message reçu de : " . $request->name, function ($mail) {
            $mail->to('contact@allsolutiontech.com') // ← mets ton email ici
                ->subject('Nouveau message depuis le site AST');
        });

        return back()->with('success', '✅ Message envoyé avec succès !');
    }
}
