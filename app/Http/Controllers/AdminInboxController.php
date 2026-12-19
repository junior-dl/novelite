<?php

namespace App\Http\Controllers;

use App\Models\BookRequest;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Auth;

class AdminInboxController extends Controller
{
    /** Mark a contact message or book request as handled, or reopen it. */
    public function toggle(string $type, int $id)
    {
        abort_unless(Auth::user()?->is_admin, 403);

        $model = match ($type) {
            'messages' => ContactMessage::findOrFail($id),
            'requests' => BookRequest::findOrFail($id),
            default => abort(404),
        };

        $model->handled_at = $model->handled_at ? null : now();
        $model->save();

        return redirect()->route('accountPage', ['tab' => $type]);
    }
}
