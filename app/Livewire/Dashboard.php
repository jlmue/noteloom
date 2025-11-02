<?php

namespace App\Livewire;

use App\Models\Note;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Component;

class Dashboard extends Component
{
    public function logout(): Redirector|RedirectResponse
    {
        Auth::logout();

        session()->invalidate();
        session()->regenerateToken();

        return redirect('/');
    }

    public function render(): Factory|\Illuminate\Contracts\View\View|View
    {
        $notes = Note::query()
            ->where('user_id', Auth::id())
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('livewire.dashboard', [
            'totalNotes' => $notes->count(),
            'importantNotes' => $notes->where('is_important', true)->count(),
            'lastUpdated' => $notes->first()?->updated_at?->diffForHumans() ?? 'No notes yet',
        ]);
    }
}
