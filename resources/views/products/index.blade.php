<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard de Inventario - LogiCorp</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- CDN de Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- CDN de jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
    </style>
</head>
<body class="bg-[#f3f4f6] text-gray-800 min-h-screen">


    <div class="container mx-auto px-4 md:px-8 pb-12">
        
        <!-- ENCABEZADO DE SECCIÓN -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Gestión de Inventario</h1>
                <p class="text-slate-500 mt-1 text-sm">Control dinámico de stock y consolidación mensual de ventas.</p>
            </div>
            <div class="flex space-x-3 w-full md:w-auto">
                <a href="{{ route('products.pdf.all.otro') }}" target="_blank" class="flex items-center justify-center bg-rose-600 hover:bg-rose-700 text-white font-semibold py-2.5 px-5 rounded-lg shadow-md hover:shadow-lg transition duration-200 w-full md:w-auto text-sm">
                    <!-- PDF Icon -->
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Descargar Reporte del Mes
                </a>
                <button id="btnCreateProduct" class="flex items-center justify-center bg-emerald-500 hover:bg-emerald-600 text-white font-semibold py-2.5 px-5 rounded-lg shadow-md hover:shadow-lg transition duration-200 w-full md:w-auto text-sm">
                    <!-- Plus Icon -->
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Nuevo Producto
                </button>
            </div>
        </div>

        <!-- TARJETAS DE MÉTRICAS (KPIs) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Total Productos -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 flex items-center justify-between">
                <div>
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">Productos Registrados</p>
                    <h3 class="text-3xl font-extrabold text-slate-800 mt-1" id="kpiTotalProducts">{{ count($products) }}</h3>
                </div>
                <div class="p-3 bg-blue-50 text-blue-500 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
            </div>

            <!-- Categorías Activas -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 flex items-center justify-between">
                <div>
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">Categorías Activas</p>
                    <h3 class="text-3xl font-extrabold text-slate-800 mt-1">{{ count($categories) }}</h3>
                </div>
                <div class="p-3 bg-emerald-50 text-emerald-500 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                </div>
            </div>

            <!-- Alerta Stock Bajo -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 flex items-center justify-between">
                <div>
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">Alertas de Stock Bajo</p>
                    <h3 class="text-3xl font-extrabold text-slate-800 mt-1" id="kpiLowStock">
                        {{ $products->filter(fn($p) => $p->stock <= 10)->count() }}
                    </h3>
                </div>
                <div class="p-3 bg-amber-50 text-amber-500 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
            </div>
        </div>

        <!-- Alertas de Éxito dinámicas con jQuery -->
        <div id="alertSuccess" class="hidden bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 px-6 py-4 rounded-xl shadow-sm mb-6 flex items-center justify-between transition duration-300" role="alert">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span id="alertMessage" class="font-medium"></span>
            </div>
        </div>

        <!-- TABLA PRINCIPAL DE PRODUCTOS -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                <h3 class="font-bold text-slate-800 text-lg">Catálogo Consolidado</h3>
                <span class="text-xs text-slate-400 bg-white border border-slate-200 px-3 py-1.5 rounded-full font-semibold">Consola Activa</span>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-100">
                        <tr class="text-slate-500 text-left text-xs uppercase font-bold tracking-wider">
                            <th class="py-4 px-6">ID</th>
                            <th class="py-4 px-6">Nombre del Producto</th>
                            <th class="py-4 px-6">SKU</th>
                            <th class="py-4 px-6">Categoría</th>
                            <th class="py-4 px-6">Precio Unitario</th>
                            <th class="py-4 px-6">Disponibilidad</th>
                            <th class="py-4 px-6 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="productsTableBody" class="divide-y divide-slate-100 text-sm text-slate-700">
                        @forelse($products as $product)
                            <tr id="productRow-{{ $product->id }}" class="hover:bg-slate-50 transition duration-150">
                                <td class="py-4 px-6 font-mono text-slate-400">#{{ $product->id }}</td>
                                <td class="py-4 px-6 font-semibold text-slate-900 product-name">{{ $product->name }}</td>
                                <td class="py-4 px-6 product-sku font-mono text-slate-500">{{ $product->sku }}</td>
                                <td class="py-4 px-6">
                                    <span class="bg-slate-100 border border-slate-200 text-slate-600 px-2.5 py-1 rounded text-xs font-semibold product-category">
                                        {{ $product->category->name }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 font-bold text-slate-800 product-price">${{ number_format($product->price, 2) }}</td>
                                <td class="py-4 px-6 product-stock">
                                    @if($product->stock > 10)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            {{ $product->stock }} un. (En Stock)
                                        </span>
                                    @elseif($product->stock > 0)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">
                                            {{ $product->stock }} un. (Bajo Stock)
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-rose-50 text-rose-800 border border-rose-200">
                                            Agotado
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <div class="flex justify-center space-x-2">
                                        <button class="btnEdit bg-indigo-50 hover:bg-indigo-100 text-indigo-600 font-bold py-1.5 px-3 rounded-lg text-xs transition duration-150" data-id="{{ $product->id }}">
                                            Editar
                                        </button>
                                        <button class="btnDelete bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold py-1.5 px-3 rounded-lg text-xs transition duration-150" data-id="{{ $product->id }}">
                                            Eliminar
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr id="emptyRow">
                                <td colspan="7" class="py-12 text-center text-slate-400">
                                    <svg class="mx-auto h-12 w-12 text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                    No hay productos registrados en el inventario.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ====== VENTANA MODAL (CREAR / EDITAR) ====== -->
    <div id="productModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm overflow-y-auto h-full w-full hidden justify-center items-center z-50 transition duration-300">
        <div class="relative mx-auto p-6 border-0 w-full max-w-md shadow-2xl rounded-2xl bg-white">
            <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                <h3 id="modalTitle" class="text-xl font-bold text-slate-900">Crear Nuevo Producto</h3>
                <button id="btnCloseModal" class="text-slate-400 hover:text-slate-600 font-bold text-2xl transition duration-150">&times;</button>
            </div>
            
            <form id="productForm" class="mt-6 space-y-4">
                <input type="hidden" id="productId" name="id">
                
                <div>
                    <label class="block text-slate-700 text-xs font-bold uppercase tracking-wider mb-1.5">Nombre del Producto:</label>
                    <input type="text" id="name" name="name" class="w-full border border-slate-200 rounded-lg py-2.5 px-3.5 text-slate-700 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-150">
                    <span class="text-rose-500 text-xs mt-1.5 hidden error-msg" id="error-name"></span>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-slate-700 text-xs font-bold uppercase tracking-wider mb-1.5">SKU:</label>
                        <input type="text" id="sku" name="sku" class="w-full border border-slate-200 rounded-lg py-2.5 px-3.5 text-slate-700 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-150">
                        <span class="text-rose-500 text-xs mt-1.5 hidden error-msg" id="error-sku"></span>
                    </div>
                    <div>
                        <label class="block text-slate-700 text-xs font-bold uppercase tracking-wider mb-1.5">Categoría:</label>
                        <select id="category_id" name="category_id" class="w-full border border-slate-200 rounded-lg py-2.5 px-3.5 text-slate-700 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-150">
                            <option value="">Selecciona...</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <span class="text-rose-500 text-xs mt-1.5 hidden error-msg" id="error-category_id"></span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-slate-700 text-xs font-bold uppercase tracking-wider mb-1.5">Precio ($):</label>
                        <input type="number" id="price" name="price" step="0.01" class="w-full border border-slate-200 rounded-lg py-2.5 px-3.5 text-slate-700 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-150">
                        <span class="text-rose-500 text-xs mt-1.5 hidden error-msg" id="error-price"></span>
                    </div>
                    <div>
                        <label class="block text-slate-700 text-xs font-bold uppercase tracking-wider mb-1.5">Stock Inicial:</label>
                        <input type="number" id="stock" name="stock" class="w-full border border-slate-200 rounded-lg py-2.5 px-3.5 text-slate-700 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-150">
                        <span class="text-rose-500 text-xs mt-1.5 hidden error-msg" id="error-stock"></span>
                    </div>
                </div>

                <div class="flex justify-end pt-5 border-t border-slate-100 mt-6">
                    <button type="button" id="btnCancel" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-2.5 px-5 rounded-lg text-sm transition duration-150 mr-2">Cancelar</button>
                    <button type="submit" id="btnSave" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-5 rounded-lg text-sm shadow-md hover:shadow-lg transition duration-150">Guardar Producto</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ====== VENTANA MODAL (CONFIRMACIÓN DE ELIMINACIÓN) ====== -->
    <div id="deleteModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm overflow-y-auto h-full w-full hidden justify-center items-center z-50 transition duration-300">
        <div class="relative mx-auto p-6 border-0 w-full max-w-sm shadow-2xl rounded-2xl bg-white">
            <div class="flex flex-col items-center text-center">
                <!-- Warning Icon -->
                <div class="h-12 w-12 bg-rose-50 text-rose-600 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900">¿Eliminar Producto?</h3>
                <p class="text-sm text-slate-500 mt-2">Esta acción borrará de manera definitiva el producto seleccionado. No se podrá revertir esta acción.</p>
            </div>

            <div class="flex justify-between mt-6 pt-4 border-t border-slate-100">
                <button type="button" id="btnCancelDelete" class="w-1/2 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-2.5 px-4 rounded-lg text-sm transition duration-150 mr-2">Cancelar</button>
                <button type="button" id="btnConfirmDelete" class="w-1/2 bg-rose-600 hover:bg-rose-700 text-white font-bold py-2.5 px-4 rounded-lg text-sm transition duration-150">Sí, Eliminar</button>
            </div>
        </div>
    </div>

    <!-- Inclusión del archivo JS externo -->
    <script src="{{ asset('js/products.js') }}"></script>
</body>
</html>
