<div class="p-24">
    <div class="bg-white shadow-xl rounded-lg border border-gray-100 w-full h-screen">
        <h1 class="text-4xl font-bold text-gray-900 p-12">Lista de Usuários</h1>
        <div class="flex flex-wrap gap-3 justify-center">

            @foreach($users as $user)
                <div class="w-80 h-40 shadow-lg border border-gray-300 p-2">
                    <div class="flex justify-between ">
                        <span class="text-sm font-semibold">{{$user->name}}</span>
                        <span class="text-sm font-semibold">{{$user->email}}</span>
                    </div>
                </div>
            @endforeach
            
        </div>

        
        <hr>
    </div>
</div>
