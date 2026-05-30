<?php

namespace App\Livewire;

use App\Models\Filme;
use Livewire\Attributes\On;
use Livewire\Component;

class IndexFilmes extends Component
{
    public $filmes;


    public function openModalCreate(){
        $this->dispatch('open-modal-create');
    }

     public function openModalEdit($id){
      
        $this->dispatch('open-modal-edit', $id);
    }

    public function deleteDispatch($id){

        $this->dispatch('delete-filme', $id);
    }


    #[On('filme-deletado')]
    #[On('filme-atualizado')]
    #[On("filme-criado")]
    public function mount(){
        $this->filmes = Filme::all();
    }
    
    public function render()
    {
        return view('livewire.index-filmes');
    }
}
