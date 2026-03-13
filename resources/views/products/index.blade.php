<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Laravel 12 + Alpine.js</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-100 p-4 md:p-8">

    <div class="max-w-5xl mx-auto" 
         x-data="{ 
            open: false, 
            editMode: false, 
            search: '', 
            filterCategory: '',
            action: '',
            product: { id: '', name: '', category_id: '', quantity: '', price: '' },
            
            setEdit(item) {
                this.editMode = true;
                this.product = { ...item };
                this.action = '/products/' + item.id;
                this.open = true;
            },
            setCreate() {
                this.editMode = false;
                this.product = { id: '', name: '', category_id: '', quantity: '', price: '' };
                this.action = '/products';
                this.open = true;
            }
         }">

        <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
            <h1 class="text-3xl font-extrabold text-gray-800">Inventario</h1>
            <div class="flex gap-2">
                <a href="{{ route('categories.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
                    Gestionar Categorías
                </a>
                <button @click="setCreate()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-md transition">
                    + Nuevo Producto
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div class="relative">
                <input type="text" x-model="search" placeholder="Buscar por nombre..." 
                       class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none transition">
                <span class="absolute left-3 top-2.5 text-gray-400">🔍</span>
            </div>
            <div>
                <select x-model="filterCategory" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none transition text-gray-600">
                    <option value="">Todas las categorías</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 shadow-sm" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow-xl rounded-xl overflow-hidden border border-gray-200">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="p-4 font-semibold text-gray-700">Producto</th>
                        <th class="p-4 font-semibold text-gray-700">Categoría</th>
                        <th class="p-4 font-semibold text-gray-700">Precio</th>
                        <th class="p-4 font-semibold text-gray-700 text-center">Stock</th>
                        <th class="p-4 font-semibold text-gray-700 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($products as $product)
                    <tr x-show="(search === '' || '{{ strtolower($product->name) }}'.includes(search.toLowerCase())) && (filterCategory === '' || '{{ $product->category_id }}' === filterCategory)"
                        x-transition:enter="transition ease-out duration-200"
                        class="hover:bg-gray-50 transition">
                        
                        <td class="p-4 font-medium text-gray-900">{{ $product->name }}</td>
                        <td class="p-4 text-gray-600">
                            <span class="bg-gray-200 text-gray-700 text-xs px-2 py-1 rounded-full">{{ $product->category->name }}</span>
                        </td>
                        <td class="p-4 font-semibold text-blue-600">${{ number_format($product->price, 2) }}</td>
                        <td class="p-4 text-center">
                            <span class="{{ $product->quantity < 5 ? 'text-red-500 font-bold' : 'text-gray-600' }}">
                                {{ $product->quantity }}
                            </span>
                        </td>
                        <td class="p-4 text-right">
                            <div class="flex justify-end gap-3">
                                <button @click="setEdit({{ $product->toJson() }})" class="text-indigo-600 hover:text-indigo-900 font-medium">Editar</button>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este producto?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 font-medium">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-500 italic">No hay productos registrados.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div x-show="open" 
             class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" 
             x-cloak 
             x-transition>
            
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md transform transition-all" @click.away="open = false">
                <div class="p-6 border-b border-gray-100">
                    <h2 class="text-2xl font-bold text-gray-800" x-text="editMode ? 'Editar Producto' : 'Nuevo Producto'"></h2>
                </div>

                <form :action="action" method="POST" class="p-6 space-y-4">
                    @csrf
                    <template x-if="editMode">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nombre del Producto</label>
                        <input type="text" name="name" x-model="product.name" required
                               class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Categoría</label>
                        <select name="category_id" x-model="product.category_id" required
                                class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="">Seleccione una categoría</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Cantidad</label>
                            <input type="number" name="quantity" x-model="product.quantity" required
                                   class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Precio</label>
                            <input type="number" step="0.01" name="price" x-model="product.price" required
                                   class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4">
                        <button type="button" @click="open = false" 
                                class="px-4 py-2 text-gray-600 hover:text-gray-800 font-medium">Cancelar</button>
                        <button type="submit" 
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-bold shadow-md transition"
                                x-text="editMode ? 'Actualizar Producto' : 'Guardar Producto'"></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>