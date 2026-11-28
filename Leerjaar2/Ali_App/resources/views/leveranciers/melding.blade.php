<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Wijzig Leveranciergegevens
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">

                @if ($succes)
                    <div class="bg-green-100 text-green-800 border border-green-400 p-4 rounded-md">
                        {{ $melding }}
                    </div>
                @else
                    <div class="bg-red-100 text-red-800 border border-red-400 p-4 rounded-md">
                        {{ $melding }}
                    </div>
                @endif

            </div>
        </div>
    </div>

    <script>
        setTimeout(function () {
            window.location.href = @json(route('leveranciers.details', $leverancierId));
        }, 3000);
    </script>
</x-app-layout>