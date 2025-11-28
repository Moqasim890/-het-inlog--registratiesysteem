<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Praktijkmanagement Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-4">Welkom Praktijkmanager {{ Auth::user()->name }}</h3>
                    <p>Je bent ingelogd als: <strong class="text-indigo-600">{{ Auth::user()->rolename }}</strong></p>
                    <p class="mt-2">Dit is het praktijkmanagement dashboard.</p>
                    
                    <div class="mt-6">
                        <h4 class="font-semibold text-lg mb-2">Jouw taken:</h4>
                        <ul class="list-disc list-inside text-gray-600 space-y-1">
                            <li>Beheer van praktijk</li>
                            <li>Overzicht van personeel</li>
                            <li>Financiële rapportages</li>
                            <li>Planning en roostering</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>