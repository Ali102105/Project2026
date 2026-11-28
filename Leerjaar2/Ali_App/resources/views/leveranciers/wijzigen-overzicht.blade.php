<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Overzicht leveranciers
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100">

                <h1 class="text-2xl font-bold mb-6">
                    Overzicht leveranciers
                </h1>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="bg-gray-100 dark:bg-gray-700">
                            <tr>
                                <th class="px-4 py-3">Naam</th>
                                <th class="px-4 py-3">Contactpersoon</th>
                                <th class="px-4 py-3">Leveranciernummer</th>
                                <th class="px-4 py-3">Mobiel</th>
                                <th class="px-4 py-3">Leverancier Details</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($leveranciers as $leverancier)
                                <tr>
                                    <td class="px-4 py-3">
                                        {{ $leverancier->Naam }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $leverancier->ContactPersoon }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $leverancier->LeverancierNummer }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $leverancier->Mobiel }}
                                    </td>

                                    <td class="px-4 py-3 text-center">
                                        <a href="{{ route('leveranciers.details', $leverancier->Id) }}"
                                            class="rounded-md bg-indigo-600 px-3 py-2 text-white">
                                            ✏️
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center">
                                        Geen leveranciers gevonden.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $leveranciers->links() }}
                </div>

                <div class="mt-6 flex justify-end">
                    <a href="{{ route('dashboard') }}"
                        class="rounded-md bg-gray-600 px-5 py-2 text-white">
                        Home
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>