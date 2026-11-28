<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Leverancier Details
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6 text-gray-900 dark:text-gray-100">

                <h1 class="text-2xl font-bold mb-6">
                    Leverancier Details
                </h1>

                <table class="w-full border-collapse">
                    @foreach ([
                        'Naam' => 'Naam',
                        'ContactPersoon' => 'Contactpersoon',
                        'LeverancierNummer' => 'Leveranciernummer',
                        'Mobiel' => 'Mobiel',
                        'Straat' => 'Straatnaam',
                        'Huisnummer' => 'Huisnummer',
                        'Postcode' => 'Postcode',
                        'Stad' => 'Stad'
                    ] as $veld => $label)
                        <tr>
                            <td class="border p-3">{{ $label }}</td>
                            <td class="border p-3">{{ $leverancier->$veld }}</td>
                        </tr>
                    @endforeach
                </table>

                <div class="mt-6 flex justify-between">
                    <a href="{{ route('leveranciers.wijzigen', $leverancier->Id) }}"
                        class="rounded-md bg-indigo-600 px-5 py-2 text-white">
                        Wijzig
                    </a>

                    <div class="flex gap-3">
                        <a href="{{ route('leveranciers.wijzigen.overzicht') }}"
                            class="rounded-md bg-gray-600 px-5 py-2 text-white">
                            Terug
                        </a>

                        <a href="{{ route('dashboard') }}"
                            class="rounded-md bg-gray-600 px-5 py-2 text-white">
                            Home
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>