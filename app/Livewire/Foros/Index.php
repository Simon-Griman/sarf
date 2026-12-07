<?php

namespace App\Livewire\Foros;

use App\Models\Foro;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public function render()
    {
        $foros = Foro::with('user')->latest()->paginate(15);

        return view('livewire.foros.index', compact('foros'));
    }
}
