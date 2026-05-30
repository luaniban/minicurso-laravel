<?php

namespace App\Livewire;


use App\Models\Filme;
use Livewire\Attributes\On;
use Livewire\Component;

class CreateFilmes extends Component
{
    public $modal = false;
    public $titulo;
    public $descricao;


    #[On('open-modal-create')]
    public function openModal(){
        $this->modal = true;
    }

    public function closeModal(){
        $this->modal = false;
        $this->titulo = null;
        $this->descricao = null;
    }

    public function save(){

     
        Filme::create(
            [
                "titulo" => $this->titulo,
                "descricao" => $this->descricao,
            ]
        );

        $this->dispatch("filme-criado");
        $this->closeModal();
    }
  
    public function render()
    {
        return view('livewire.create-filmes');
    }
}
