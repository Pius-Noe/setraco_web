<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;

class ContactMessageController extends Controller
{
    public function index()
    {
        $pageTitle = 'Messages Contact';
        $messages = ContactMessage::orderByDesc('id')->paginate(getPaginate());
        return view('admin.contact_messages.index', compact('pageTitle', 'messages'));
    }

    public function show($id)
    {
        $pageTitle = 'Message Contact';
        $message = ContactMessage::findOrFail($id);
        return view('admin.contact_messages.show', compact('pageTitle', 'message'));
    }

    public function destroy($id)
    {
        ContactMessage::findOrFail($id)->delete();
        $notify[] = ['success', 'Message supprimé'];
        return back()->withNotify($notify);
    }
}
