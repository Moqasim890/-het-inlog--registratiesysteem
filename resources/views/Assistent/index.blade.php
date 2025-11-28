<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Assistent Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-4">Welkom Assistent {{ Auth::user()->name }}</h3>
                    <p>Je bent ingelogd als: <strong class="text-orange-600">{{ Auth::user()->rolename }}</strong></p>
                    <p class="mt-2">Dit is het assistent dashboard.</p>
                    
                    <div class="mt-6">
                        <h4 class="font-semibold text-lg mb-2">Jouw taken:</h4>
                        <p class="text-gray-600">Hier komen je administratieve taken en afspraken te staan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>