<?php

namespace App\Livewire;

use App\Models\Filme;
use Livewire\Attributes\On;
use Livewire\Component;

class EditFilme extends Component
{

    public $modal = false;
    public $titulo = "teste";
    public $descricao;
    public $filme;

    #[On('open-modal-edit')]
    public function openModal($id){
        $this->filme = Filme::find($id);
        $this->titulo = $this->filme->titulo;
        $this->descricao = $this->filme->descricao;
        $this->modal = true;
    }

    public function closeModal(){
        $this->modal = false;
        $this->titulo = null;
        $this->descricao = null;
    }

    public function update(){
        $this->filme->update(
            [
                "titulo" => $this->titulo,
                "descricao" => $this->descricao
            ]
        );

        $this->dispatch("filme-atualizado");
        $this->closeModal();
    }
    
    public function render()
    {
        return view('livewire.edit-filme');
    }
}
