<div class="p-12">
    <div class="bg-white h-screen p-4">
        <button wire:click="openModalCreate" class="px-2 mb-4 py-1 bg-blue-500 rounded-lg hover:bg-blue-600 text-white font-semibold">Criar Filmes</button>
        <div class="flex flex-wrap gap-2">     
            @foreach($filmes as $filme)
            <div class="rounded-md shadow-md border border-gray-300 hover:border-gray-400 w-[200px] h-[120px]">
                <div class="flex justify-around">
                    <span>{{$filme->titulo}}</span>
                    <span>{{$filme->descricao}}</span>
                </div>

                <button class="bg-blue-500" wire:click="openModalEdit({{$filme->id}})">Editar</button>
                <button class="bg-red-500" wire:click="deleteDispatch({{$filme->id}})">Deletar</button>
            </div>
            @endforeach
        </div>
        <!-- Card de filmes -->
    </div>


    <div class="flex justify-center items-center">
        <div class="fixed top-12 ">
            <livewire:create-filmes/>
            <livewire:edit-filme/>
            <livewire:delete-filme/>
        </div> 
    </div>
</div>
