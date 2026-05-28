<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Campeonatos</title>

    <!-- <script src="https://cdn.tailwindcss.com"></script> -->
     
</head>
<body class="bg-gray-100 p-10">

    <a href="{{ route('championship.create') }}"
    class="bg-green-500 text-white px-4 py-2 rounded inline-block mb-4">
         Nuevo campeonato
    </a>

    <h1 class="text-4xl font-bold mb-8">
        Buscar campeonato
    </h1>

    

<form method="GET" action="{{ route('championship.index') }}" class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-2">

        {{-- BUSCADOR TEXTO --}}
        <input type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Busca por nombre del campeonato o por Ciudad"
            style='width:500px;'>

        

       <select name="sports" class="p-2 border rounded">
            <option value="">Todos los deportes</option>
            @foreach(\App\Models\Championship::all() as $championship)
                <option value="{{ $championship->id }}"
                    {{ request('championship') == $championship->id ? 'selected' : '' }}>
                    {{ $championship->sport }}
                </option>
            @endforeach
        </select>

        

        {{-- BOTONES --}}
        <button type="submit"
                class="bg-blue-500 text-white px-4 py-2 rounded">
            Buscar
        </button>

        <a href="{{ route('championship.index') }}"
        class="bg-gray-500 text-white px-4 py-2 rounded text-center flex items-center justify-center">
            Limpiar
        </a>

    </form>

    

    <div class="grid grid-cols-2 gap-6">

        @foreach($championships as $championship)

            <div class="bg-white p-5 rounded shadow">

                <h2 class="text-2xl font-bold">
                    {{ $championship->name }}
                </h2>

                <p class="mt-2">
                    {{ $championship->sport }}
                </p>

                <p class="mt-2 text-blue-600">
                    ciudad:
                    {{ $championship->city }}
                </p>

                <p class="mt-2">
                    {{ $championship->start_date }}
                </p>

                <p class="mt-2">
                    {{ $championship->end_date }}
                </p>

                 <a href="{{ route('championships.show', $championship->id) }}"
                    class="inline-block mt-4 bg-blue-500 text-white px-4 py-2 rounded">
                    Ver equipos
                </a>

               
                <form method="POST" action="{{ route('championship.destroy', $championship->id) }}"
                    onsubmit="return confirm('¿Estás seguro de que quieres eliminar este campeonato?')">
                    @csrf
                    @method('DELETE')

                    <button class="bg-red-500 text-white px-3 py-1 rounded mt-2">
                        Eliminar
                    </button>

                </form>

               
                
            </div>

        @endforeach

    </div>

    <div class="mt-10">
        {{ $championships->links() }}
    </div>

</body>
</html>