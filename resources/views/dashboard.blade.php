<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Welcome Card --}}
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800">
                    Welcome 👋
                </h3>
                <p class="text-gray-600 mt-1">
                    You are successfully logged in.
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
