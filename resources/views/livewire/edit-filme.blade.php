<div>
    <!-- Modal edit -->
    @if($modal == true)
    <div class=" bg-gray-300 h-[500px] w-[800px]">
        <div class="flex justify-end items-center">
            <button class="font-semibold hover:font-bold text-xl bg-gray-500 rounded-full px-2 mr-1" wire:click="closeModal">x</button>
            <label for="">Titulo</label>
            <input type="text" wire:model="titulo">


            <label>Descricao</label>
            <input type="text" wire:model="descricao">
        
            <button class="bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded-lg" wire:click="update">Atualizar</button>
        </div>
    </div>
    @endif
</div>
