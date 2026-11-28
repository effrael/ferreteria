<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">{{ __('Registrar nuevo negocio') }}</h2>
            <a href="{{ route('admin.negocios.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">← Volver a negocios</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs p-6 sm:p-8">
                <form action="{{ route('admin.negocios.store') }}" method="POST" novalidate class="space-y-5">
                    @csrf
                    @include('admin.negocios._form', ['textoBoton' => 'Guardar negocio', 'conAdministrador' => true])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
