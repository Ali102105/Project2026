<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Wijzig Leveranciergegevens
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6 text-gray-900 dark:text-gray-100">

                <h1 class="text-2xl font-bold mb-6">
                    Wijzig Leveranciergegevens
                </h1>

                <form method="POST"
                    action="{{ route('leveranciers.wijzigen.opslaan', $leverancier->Id) }}">

                    @csrf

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

                        <div class="grid grid-cols-2 gap-4 mb-4 items-center">
                            <label for="{{ $veld }}">
                                {{ $label }}:
                            </label>

                            <div>
                                <input
                                    type="text"
                                    id="{{ $veld }}"
                                    name="{{ $veld }}"
                                    value="{{ old($veld, $leverancier->$veld) }}"
                                    class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white"
                                    required
                                >

                                @error($veld)
                                    <p class="text-red-500 text-sm">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                    @endforeach

                    <div class="mt-6 flex justify-between">
                        <button type="submit"
                            class="rounded-md bg-indigo-600 px-5 py-2 text-white">
                            Sla op
                        </button>

                        <div class="flex gap-3">
                            <a href="{{ route('leveranciers.details', $leverancier->Id) }}"
                                class="rounded-md bg-gray-600 px-5 py-2 text-white">
                                Terug
                            </a>

                            <a href="{{ route('dashboard') }}"
                                class="rounded-md bg-gray-600 px-5 py-2 text-white">
                                Home
                            </a>
                        </div>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>