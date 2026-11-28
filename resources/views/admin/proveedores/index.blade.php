<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Proveedores') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            @if (session('success'))
                <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-lg bg-amber-50 border border-amber-200 px-4 py-3 text-sm text-amber-800">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Barra superior: Buscador + Botón Crear Proveedor -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
                <form method="GET" action="{{ route('admin.proveedores.index') }}" class="relative flex-1 max-w-5xl">
                    <button type="submit" aria-label="Buscar"
                        class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 hover:text-slate-600 transition cursor-pointer">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </button>

                    <input type="search" name="buscar" value="{{ request('buscar') }}"
                        placeholder="Buscar por razón social o RUC..."
                        class="block w-full rounded-lg border border-slate-200 bg-white py-2 pl-10 pr-10 text-sm text-slate-700 placeholder-slate-400 shadow-2xs focus:border-[var(--color-primary)] focus:ring-1 focus:ring-[var(--color-primary)] focus:outline-none">
                </form>

                <div class="shrink-0">
                    <a href="{{ route('admin.proveedores.create') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white shadow-xs hover:opacity-90 transition cursor-pointer">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span>Crear Proveedor</span>
                    </a>
                </div>
            </div>

            <!-- Tabla -->
            <div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200/80 text-left text-sm">
                        <thead class="bg-white">
                            <tr>
                                <th class="py-3.5 pl-6 pr-3 text-[11px] font-semibold tracking-wider text-slate-500 whitespace-nowrap">N°</th>
                                <th class="px-3 py-3.5 text-[11px] font-semibold tracking-wider text-slate-500 whitespace-nowrap">RUC</th>
                                <th class="px-3 py-3.5 text-[11px] font-semibold tracking-wider text-slate-500 whitespace-nowrap">Razón social</th>
                                <th class="px-3 py-3.5 text-[11px] font-semibold tracking-wider text-slate-500 whitespace-nowrap">Contacto</th>
                                <th class="px-3 py-3.5 text-[11px] font-semibold tracking-wider text-slate-500 whitespace-nowrap">Teléfono</th>
                                <th class="px-3 py-3.5 text-[11px] font-semibold tracking-wider text-slate-500 whitespace-nowrap">Email</th>
                                <th class="px-3 py-3.5 text-[11px] font-semibold tracking-wider text-slate-500 whitespace-nowrap">Estado</th>
                                <th class="relative py-3.5 pl-3 pr-6 text-right"><span class="sr-only">Acciones</span></th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($proveedores as $item)
                                <tr class="odd:bg-slate-50/70 even:bg-white hover:bg-slate-100/70 transition-colors">
                                    <td class="whitespace-nowrap py-3.5 pl-6 pr-3 text-[13px] text-slate-700">
                                        {{ $proveedores->firstItem() + $loop->index }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-[13px] font-mono text-slate-700">{{ $item->ruc }}</td>
                                    <td class="px-3 py-3.5 text-[13px] font-medium text-slate-800">
                                        {{ $item->razon_social }}
                                        @if ($item->descripcion)
                                            <p class="text-xs font-normal text-slate-500 line-clamp-1">{{ $item->descripcion }}</p>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-[13px] text-slate-600">{{ $item->contacto ?? '—' }}</td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-[13px] text-slate-600">{{ $item->telefono ?? '—' }}</td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-[13px] text-slate-600">{{ $item->email ?? '—' }}</td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-[13px]">
                                        @if ($item->estado)
                                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700">Activo</span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600">Inactivo</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap py-3.5 pl-3 pr-6 text-right text-sm font-medium space-x-1 flex justify-end">
                                        <a href="{{ route('admin.proveedores.edit', $item) }}"
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-[var(--color-primary)] hover:bg-slate-200/70 transition cursor-pointer">
                                            Editar
                                        </a>

                                        <form action="{{ route('admin.proveedores.destroy', $item) }}" method="POST" class="inline"
                                            onsubmit="return confirm({{ Js::from(($item->estado ? '¿Desactivar' : '¿Activar') . ' al proveedor ' . $item->razon_social . '?') }})">
                                            @csrf
                                            @method('DELETE')
                                            @if ($item->estado)
                                                <button type="submit" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-medium text-red-600 hover:bg-red-50 transition cursor-pointer">
                                                    Desactivar
                                                </button>
                                            @else
                                                <button type="submit" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-medium text-emerald-600 hover:bg-emerald-50 transition cursor-pointer">
                                                    Activar
                                                </button>
                                            @endif
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-16 text-center text-sm text-slate-400">
                                        Aún no hay proveedores registrados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($proveedores->hasPages())
                    <div class="border-t border-slate-200/80 bg-slate-50/60 px-6 py-3.5 [&_nav]:m-0!">
                        {{ $proveedores->onEachSide(1)->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
