<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __($titulo) }}
        </h2>
    </x-slot>

    <div class="py-6" x-data="{ crear: false, editar: false, itemEditado: null, verProductos: false, unidadSeleccionada: '', productosUnidad: [] }">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            @if (session('success'))
                <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div role="alert" class="flex items-start gap-3 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm font-medium text-red-700">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    <p class="font-semibold mb-1">Por favor corrige los siguientes errores:</p>
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
                <form method="GET" action="{{ route($rutaBase . '.index') }}" class="relative flex-1 max-w-5xl">
                    <button type="submit" aria-label="Buscar"
                        class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 hover:text-slate-600 transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </button>
                    <input type="search" name="buscar" value="{{ request('buscar') }}" placeholder="{{ $placeholder }}"
                        class="block w-full rounded-lg border border-slate-200 bg-white py-2 pl-10 pr-10 text-sm text-slate-700 placeholder-slate-400 focus:border-[var(--color-primary)] focus:ring-1 focus:ring-[var(--color-primary)] focus:outline-none">
                    @if (request('buscar'))
                        <a href="{{ route($rutaBase . '.index') }}" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </a>
                    @endif
                </form>

                <div class="flex flex-col sm:flex-row gap-2">
                    @if ($rutaBase === 'admin.unidades')
                        <form method="POST" action="{{ route('admin.unidades.catalogo-estandar') }}">
                            @csrf
                            <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-xs hover:bg-slate-50 transition">
                                Cargar catálogo estándar
                            </button>
                        </form>
                    @endif

                    <button type="button" @click="crear = true"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white shadow-xs hover:opacity-90 transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span>Crear {{ ucfirst($singular) }}</span>
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200/80 text-left text-sm">
                        <thead class="bg-white">
                            <tr>
                                <th class="py-3.5 pl-6 pr-3 text-[11px] font-semibold tracking-wider text-slate-500">Nombre</th>
                                <th class="relative py-3.5 pl-3 pr-6 text-right">
                                    <span class="sr-only">Acciones</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($items as $item)
                                <tr class="odd:bg-slate-50/70 even:bg-white hover:bg-slate-100/70 transition-colors">
                                    <td class="py-3.5 pl-6 pr-3 text-[13px] font-medium text-slate-800">{{ $item->nombre }}</td>
                                    <td class="py-3.5 pl-3 pr-6 text-right space-x-1">
                                        @if ($rutaBase === 'admin.unidades')
                                            <button type="button"
                                                @click="unidadSeleccionada = {{ Js::from($item->nombre) }}; productosUnidad = {{ Js::from($item->productos->map(fn ($producto) => ['nombre' => $producto->nombre, 'stock' => $producto->stock])->values()) }}; verProductos = true"
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-[var(--color-primary)] hover:bg-slate-200/70 transition">
                                                Ver productos ({{ $item->productos_count }})
                                            </button>
                                        @endif
                                        <button type="button"
                                            @click="itemEditado = {{ Js::from($item) }}; editar = true"
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-[var(--color-primary)] hover:bg-slate-200/70 transition">
                                            Editar
                                        </button>
                                        <form action="{{ route($rutaBase . '.destroy', $item) }}" method="POST" class="inline"
                                            onsubmit="return confirm({{ Js::from('¿Eliminar ' . $singular . ' «' . $item->nombre . '»?') }})">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-xs font-medium text-red-600 hover:bg-red-50 transition">
                                                Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="px-6 py-16 text-center text-sm text-slate-400">
                                        @if (request('buscar'))
                                            No se encontraron {{ $titulo }} para «{{ request('buscar') }}».
                                        @else
                                            Aún no hay {{ $titulo }} registradas.
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($items->total() > 0)
                    <div class="flex flex-col gap-3 border-t border-slate-200/80 bg-slate-50/60 px-6 py-3.5 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-xs text-slate-500">
                            Mostrando <span class="font-semibold text-slate-700">{{ $items->firstItem() }}</span>–<span class="font-semibold text-slate-700">{{ $items->lastItem() }}</span>
                            de <span class="font-semibold text-slate-700">{{ $items->total() }}</span> {{ $titulo }}
                        </p>
                        @if ($items->hasPages())
                            <div>{{ $items->onEachSide(1)->links() }}</div>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div x-cloak x-show="crear" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
            @keydown.escape.window="crear = false">
            <div @click.outside="crear = false" class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-semibold text-slate-800">Crear {{ ucfirst($singular) }}</h3>
                <form method="POST" action="{{ route($rutaBase . '.store') }}" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Nombre</label>
                        <input type="text" name="nombre" maxlength="100" required value="{{ old('nombre') }}"
                            class="mt-1 block w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[var(--color-primary)] focus:ring-1 focus:ring-[var(--color-primary)]">
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="crear = false" class="rounded-lg px-4 py-2 text-sm text-slate-600 hover:bg-slate-100">Cancelar</button>
                        <button type="submit" class="rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white">Guardar</button>
                    </div>
                </form>
            </div>
        </div>

        <div x-cloak x-show="editar" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
            @keydown.escape.window="editar = false">
            <div @click.outside="editar = false" class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-semibold text-slate-800">Editar {{ ucfirst($singular) }}</h3>
                <form method="POST" :action="`{{ url('admin/' . str_replace('admin.', '', $rutaBase)) }}/` + itemEditado.id" class="mt-5 space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Nombre</label>
                        <input type="text" name="nombre" maxlength="100" required x-model="itemEditado.nombre"
                            class="mt-1 block w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[var(--color-primary)] focus:ring-1 focus:ring-[var(--color-primary)]">
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="editar = false" class="rounded-lg px-4 py-2 text-sm text-slate-600 hover:bg-slate-100">Cancelar</button>
                        <button type="submit" class="rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>

        @if ($rutaBase === 'admin.unidades')
            <div x-cloak x-show="verProductos"
                class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
                @keydown.escape.window="verProductos = false">
                <div @click.outside="verProductos = false" class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
                    <h3 class="text-lg font-semibold text-slate-800">Productos asociados</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Unidad de medida: <span class="font-medium text-slate-700" x-text="unidadSeleccionada"></span>
                    </p>

                    <ul class="mt-5 divide-y divide-slate-100">
                        <template x-for="(producto, i) in productosUnidad" :key="i">
                            <li class="flex items-center justify-between gap-4 py-3 text-sm">
                                <span class="font-medium text-slate-800" x-text="producto.nombre"></span>
                                <span class="shrink-0 text-slate-500">Stock: <span x-text="producto.stock"></span></span>
                            </li>
                        </template>
                        <li x-show="productosUnidad.length === 0" class="py-6 text-center text-sm text-slate-400">
                            No hay productos asociados a esta unidad.
                        </li>
                    </ul>

                    <div class="mt-5 flex justify-end">
                        <button type="button" @click="verProductos = false"
                            class="rounded-lg px-4 py-2 text-sm text-slate-600 hover:bg-slate-100">
                            Cerrar
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
