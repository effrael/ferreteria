<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">{{ __('Negocios') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            @if (session('success'))
                <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Resumen general --}}
            <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
                @foreach ([
                    ['Negocios registrados', $resumen['negocios']],
                    ['Negocios activos', $resumen['activos']],
                    ['Usuarios en negocios', $resumen['usuarios']],
                    ['Suscripciones por vencer', $resumen['por_vencer']],
                    ['Suscripciones vencidas', $resumen['vencidas']],
                ] as [$titulo, $valor])
                    <div class="rounded-xl border border-slate-200/90 bg-white p-5 shadow-2xs">
                        <p class="text-xs font-medium text-slate-500">{{ $titulo }}</p>
                        <p class="mt-1 text-2xl font-bold text-slate-900">{{ $valor }}</p>
                    </div>
                @endforeach
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
                <form method="GET" action="{{ route('admin.negocios.index') }}" class="relative flex-1 max-w-5xl">
                    <button type="submit" aria-label="Buscar"
                        class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 hover:text-slate-600 transition cursor-pointer">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </button>
                    <input type="search" name="buscar" value="{{ $buscar }}"
                        placeholder="Buscar por nombre o RUC..."
                        class="block w-full rounded-lg border border-slate-200 bg-white py-2 pl-10 pr-10 text-sm text-slate-700 placeholder-slate-400 shadow-2xs focus:border-[var(--color-primary)] focus:ring-1 focus:ring-[var(--color-primary)] focus:outline-none">
                </form>

                <div class="shrink-0">
                    <a href="{{ route('admin.negocios.create') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white shadow-xs hover:opacity-90 transition cursor-pointer">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span>Crear negocio</span>
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200/80 text-left text-sm">
                        <thead class="bg-white">
                            <tr>
                                @foreach (['N°', 'Negocio', 'RUC', 'Administrador', 'Suscripción', 'Inicia – Termina', 'Usuarios', 'Estado'] as $titulo)
                                    <th class="{{ $loop->first ? 'py-3.5 pl-6 pr-3' : 'px-3 py-3.5' }} text-[11px] font-semibold tracking-wider text-slate-500 whitespace-nowrap">{{ $titulo }}</th>
                                @endforeach
                                <th class="relative py-3.5 pl-3 pr-6 text-right"><span class="sr-only">Acciones</span></th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($negocios as $item)
                                <tr class="odd:bg-slate-50/70 even:bg-white hover:bg-slate-100/70 transition-colors">
                                    <td class="whitespace-nowrap py-3.5 pl-6 pr-3 text-[13px] text-slate-700">{{ $negocios->firstItem() + $loop->index }}</td>
                                    <td class="px-3 py-3.5 text-[13px] font-medium text-slate-800">
                                        {{ $item->nombre }}
                                        @if ($item->direccion)
                                            <p class="text-xs font-normal text-slate-500 line-clamp-1">{{ $item->direccion }}</p>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-[13px] font-mono text-slate-700">{{ $item->ruc ?? '—' }}</td>
                                    <td class="px-3 py-3.5 text-[13px] text-slate-600">
                                        @forelse ($item->administradores as $admin)
                                            <span class="block">{{ $admin->name }} <span class="text-xs text-slate-400">· {{ $admin->email }}</span></span>
                                        @empty
                                            —
                                        @endforelse
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-[13px]">
                                        <span class="font-medium text-slate-700">{{ \App\Models\Negocio::TIPOS_SUSCRIPCION[$item->tipo_suscripcion] ?? '—' }}</span>
                                        <div class="mt-0.5">@include('admin.negocios._suscripcion', ['negocio' => $item])</div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-[13px] text-slate-600">
                                        {{ $item->suscripcion_inicio?->format('d/m/Y') ?? '—' }} – {{ $item->suscripcion_fin?->format('d/m/Y') ?? '—' }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-[13px] text-slate-600">{{ $item->usuarios_count }}</td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-[13px]">
                                        @if ($item->estado)
                                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700">Activo</span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600">Inactivo</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap py-3.5 pl-3 pr-6 text-right text-sm font-medium space-x-1 flex justify-end">
                                        <a href="{{ route('admin.negocios.show', $item) }}"
                                            class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-[var(--color-primary)] hover:bg-slate-200/70 transition">Ver</a>
                                        <a href="{{ route('admin.negocios.edit', $item) }}"
                                            class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-[var(--color-primary)] hover:bg-slate-200/70 transition">Editar</a>
                                        <form action="{{ route('admin.negocios.destroy', $item) }}" method="POST" class="inline"
                                            onsubmit="return confirm({{ Js::from(($item->estado ? '¿Desactivar' : '¿Activar') . ' el negocio ' . $item->nombre . '?') }})">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-xs font-medium transition cursor-pointer {{ $item->estado ? 'text-red-600 hover:bg-red-50' : 'text-emerald-600 hover:bg-emerald-50' }}">
                                                {{ $item->estado ? 'Desactivar' : 'Activar' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-6 py-16 text-center text-sm text-slate-400">Aún no hay negocios registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($negocios->hasPages())
                    <div class="border-t border-slate-200/80 bg-slate-50/60 px-6 py-3.5 [&_nav]:m-0!">
                        {{ $negocios->onEachSide(1)->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
