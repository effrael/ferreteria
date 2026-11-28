<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">{{ $negocio->nombre }}</h2>
            <a href="{{ route('admin.negocios.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">← Volver a negocios</a>
        </div>
    </x-slot>

    @php
        $roles = ['administrador' => 'Administrador', 'vendedor' => 'Vendedor', 'almacenero' => 'Almacenero', 'cliente' => 'Cliente'];
    @endphp

    <div class="py-6">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            @if (session('success'))
                <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Datos del negocio --}}
            <div class="rounded-xl border border-slate-200/90 bg-white p-6 shadow-2xs">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="space-y-1 text-sm">
                        <p class="text-lg font-bold text-slate-900">{{ $negocio->nombre }}</p>
                        <p class="text-slate-600">RUC: <span class="font-mono">{{ $negocio->ruc ?? '—' }}</span></p>
                        <p class="text-slate-600">{{ $negocio->direccion ?? 'Sin dirección' }}</p>
                        <p class="text-slate-600">{{ $negocio->telefono ?? '—' }} · {{ $negocio->email ?? '—' }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        @if ($negocio->estado)
                            <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">Activo</span>
                        @else
                            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600">Inactivo</span>
                        @endif
                        <a href="{{ route('admin.negocios.edit', $negocio) }}"
                            class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">Editar</a>
                    </div>
                </div>
            </div>

            {{-- Suscripción --}}
            <div class="rounded-xl border border-slate-200/90 bg-white p-6 shadow-2xs">
                <div class="flex flex-wrap items-end justify-between gap-5">
                    <div class="flex flex-wrap gap-8 text-sm">
                        <div>
                            <p class="text-xs font-medium text-slate-500">Suscripción</p>
                            <p class="mt-1 text-lg font-bold text-slate-900">{{ \App\Models\Negocio::TIPOS_SUSCRIPCION[$negocio->tipo_suscripcion] ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-500">Inicia</p>
                            <p class="mt-1 text-lg font-bold text-slate-900">{{ $negocio->suscripcion_inicio?->format('d/m/Y') ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-500">Termina</p>
                            <p class="mt-1 text-lg font-bold text-slate-900">{{ $negocio->suscripcion_fin?->format('d/m/Y') ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-500">Estado</p>
                            <p class="mt-2">@include('admin.negocios._suscripcion')</p>
                        </div>
                    </div>

                    {{-- Registrar el pago de un periodo más --}}
                    <form method="POST" action="{{ route('admin.negocios.renovar', $negocio) }}" class="flex items-end gap-2"
                        onsubmit="return confirm('¿Registrar el pago y renovar la suscripción de este negocio?')">
                        @csrf
                        <div>
                            <label for="renovar_tipo" class="block text-xs font-medium text-slate-500 mb-1">Renovar por</label>
                            <select id="renovar_tipo" name="tipo_suscripcion"
                                class="rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700">
                                @foreach (\App\Models\Negocio::TIPOS_SUSCRIPCION as $valor => $texto)
                                    <option value="{{ $valor }}" @selected($negocio->tipo_suscripcion === $valor)>{{ $valor === 'anual' ? '1 año' : '1 mes' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit"
                            class="rounded-lg bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white hover:opacity-90 cursor-pointer">
                            Renovar
                        </button>
                    </form>
                </div>
            </div>

            {{-- Resumen --}}
            <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
                @foreach ([
                    ['Personal', $resumen['personal']],
                    ['Productos', $resumen['productos']],
                    ['Ventas registradas', $resumen['ventas']],
                    ['Total vendido', 'S/ ' . number_format($resumen['total'], 2)],
                    ['Ventas anuladas', $resumen['anuladas']],
                ] as [$titulo, $valor])
                    <div class="rounded-xl border border-slate-200/90 bg-white p-5 shadow-2xs">
                        <p class="text-xs font-medium text-slate-500">{{ $titulo }}</p>
                        <p class="mt-1 text-2xl font-bold text-slate-900">{{ $valor }}</p>
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                {{-- Usuarios del negocio --}}
                <div class="rounded-xl border border-slate-200/90 bg-white shadow-2xs overflow-hidden">
                    <h3 class="px-5 py-4 text-sm font-bold text-slate-800 border-b border-slate-100">Usuarios del negocio</h3>
                    <table class="min-w-full text-sm">
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($usuarios as $u)
                                <tr>
                                    <td class="px-5 py-3">
                                        <p class="font-medium text-slate-800">{{ $u->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $u->email ?? 'Sin correo' }}</p>
                                    </td>
                                    <td class="px-5 py-3 text-xs text-slate-600">{{ $roles[$u->role] ?? $u->role }}</td>
                                    <td class="px-5 py-3 text-right">
                                        @if ($u->estado)
                                            <span class="text-xs font-medium text-emerald-700">Activo</span>
                                        @else
                                            <span class="text-xs font-medium text-slate-500">Inactivo</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td class="px-5 py-8 text-center text-sm text-slate-400">Este negocio aún no tiene usuarios.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Últimas ventas --}}
                <div class="rounded-xl border border-slate-200/90 bg-white shadow-2xs overflow-hidden">
                    <h3 class="px-5 py-4 text-sm font-bold text-slate-800 border-b border-slate-100">Últimas ventas</h3>
                    <table class="min-w-full text-sm">
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($ultimasVentas as $v)
                                <tr>
                                    <td class="px-5 py-3">
                                        <p class="font-medium text-slate-800">{{ $v->numero }}</p>
                                        <p class="text-xs text-slate-500">{{ $v->created_at->timezone('America/Lima')->format('d/m/Y H:i') }} · {{ $v->vendedor?->name ?? '—' }}</p>
                                    </td>
                                    <td class="px-5 py-3 text-right font-semibold {{ $v->estado ? 'text-slate-900' : 'text-slate-400 line-through' }}">
                                        S/ {{ number_format((float) $v->total, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr><td class="px-5 py-8 text-center text-sm text-slate-400">Todavía no hay ventas.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
