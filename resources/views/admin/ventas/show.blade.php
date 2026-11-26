<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Comprobante de venta</p>
                <h2 class="font-semibold text-xl leading-tight text-slate-800">{{ $ticket['numero'] }}</h2>
            </div>
            <a href="{{ route('admin.ventas.index') }}"
                class="ticket-no-print rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                Volver a ventas
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto flex max-w-2xl flex-col items-center gap-5 px-4 sm:px-6 lg:px-8"
            x-data="{ ticket: {{ Js::from($ticket) }} }">
            <div class="ticket-no-print flex w-full items-center justify-between rounded-xl border border-slate-200 bg-white p-4">
                <div>
                    <h1 class="text-sm font-bold text-slate-800">Comprobante guardado</h1>
                    <p class="mt-1 text-xs text-slate-500">Puedes volver a imprimirlo cuando lo necesites.</p>
                </div>
                <button type="button" @click="window.print()"
                    class="rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white hover:opacity-90">
                    Imprimir comprobante
                </button>
            </div>

            <x-ticket />
        </div>
    </div>
</x-app-layout>
