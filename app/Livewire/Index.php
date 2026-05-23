<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;

class Index extends Component
{
    public $users;

    public function getUsers(){
        $this->users = User::all();
        //dd ou dump
    }


    public function render()
    {
        $this->getUsers();
        return view('livewire.index');
    }
}
