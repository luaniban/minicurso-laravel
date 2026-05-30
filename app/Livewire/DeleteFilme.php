<?php

namespace App\Livewire;

use App\Models\Filme;
use Livewire\Attributes\On;
use Livewire\Component;

class DeleteFilme extends Component
{   

    #[On('delete-filme')]
    public function deletar($id){
        Filme::findOrFail($id)->delete();
        $this->dispatch("filme-deletado");
    }

    public function render()
    {
        return view('livewire.delete-filme');
    }
}
