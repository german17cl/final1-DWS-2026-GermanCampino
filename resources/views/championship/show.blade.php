<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    

    <!-- <script src="https://cdn.tailwindcss.com"></script> -->
</head>
<body class="bg-gray-100 p-10">

    <div class="bg-white p-8 rounded shadow max-w-2xl mx-auto">

        <h1 class="text-4xl font-bold">
            {{ $championship->name }} -- ({{ $championship->sport }})
        </h1>


         <div class="mt-4">

         

                <span class="bg-blue-100 px-3 py-1 rounded">
                    {{ $championship->name }}
                </span>

                <span class="bg-blue-100 px-3 py-1 rounded">
                    {{ $championship->city }}
                </span>

            

        </div>


        <a href="{{ route('championship.index') }}"
            class="inline-block mt-6 bg-gray-500 text-white px-4 py-2 rounded">
            Volver
        </a>

    </div>

</body>
</html>