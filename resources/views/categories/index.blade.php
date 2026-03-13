<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Categorías - CRUD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto" 
         x-data="{ 
            open: false, 
            editMode: false, 
            action: '',
            category: { id: '', name: '' },
            setEdit(item) {
                this.editMode = true;
                this.category = { ...item };
                this.action = '/categories/' + item.id;
                this.open = true;
            },
            setCreate() {
                this.editMode = false;
                this.category = { id: '', name: '' };
                this.action = '/categories';
                this.open = true;
            }
         }">

        <div class="flex justify-between mb-6">
            <h1 class="text-2xl font-bold">Categorías</h1>
            <div class="flex gap-2">
                <a href="/" class="bg-gray-500 text-white px-4 py-2 rounded">Ver Productos</a>
                <button @click="setCreate()" class="bg-green-600 text-white px-4 py-2 rounded">+ Nueva Categoría</button>
            </div>
        </div>

        @if(session('error')) <div class="bg-red-200 p-3 mb-4 rounded text-red-800">{{ session('error') }}</div> @endif
        @if(session('success')) <div class="bg-green-200 p-3 mb-4 rounded text-green-800">{{ session('success') }}</div> @endif

        <div class="bg-white shadow rounded-lg">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-4 text-left">Nombre</th>
                        <th class="p-4 text-center">Productos</th>
                        <th class="p-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $cat)
                    <tr class="border-t">
                        <td class="p-4 font-medium">{{ $cat->name }}</td>
                        <td class="p-4 text-center">{{ $cat->products_count }}</td>
                        <td class="p-4 flex justify-end gap-3">
                            <button @click="setEdit({{ $cat->toJson() }})" class="text-blue-600">Editar</button>
                            <form action="{{ route('categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('¿Eliminar categoría?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div x-show="open" class="fixed inset-0 bg-black/50 flex items-center justify-center" x-cloak>
            <div class="bg-white p-6 rounded-lg w-80" @click.away="open = false">
                <h2 class="text-lg font-bold mb-4" x-text="editMode ? 'Editar Categoría' : 'Nueva Categoría'"></h2>
                <form :action="action" method="POST">
                    @csrf
                    <template x-if="editMode"><input type="hidden" name="_method" value="PUT"></template>
                    
                    <input type="text" name="name" x-model="category.name" placeholder="Nombre de categoría" 
                           class="w-full border p-2 mb-4 rounded" required>

                    <div class="flex justify-end gap-2">
                        <button type="button" @click="open = false" class="text-gray-500">Cancelar</button>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded" x-text="editMode ? 'Actualizar' : 'Crear'"></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>