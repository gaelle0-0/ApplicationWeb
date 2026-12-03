<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function lire(Request $request, string $notification): RedirectResponse
    {
        // On cherche seulement dans MES messages : impossible de lire ceux des autres
        $message = $request->user()->notifications()->findOrFail($notification);
        $message->markAsRead();

        if (isset($message->data['rencontre_id'])) {
            return redirect()->route('activites.show', $message->data['rencontre_id']);
        }

        return back();
    }
}