<x-app-layout>
<div class="py-12">
        <div class="max-w-7xl mr-4 ml-4 lg:mx-auto mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="flex flex-col lg:flex-row justify-center mx-auto pb-12 pt-12 gap-12">


    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="p-5">
            <div class="flex flex-col">
                <div class="text-sky-400 text-center text-2xl font-bold">Cloudy+</div>
                <div class="flex justify-center">
                    <div class="text-6xl font-bold text-gray-900">2.50€</div>
                </div>
                <div class="flex justify-center">
                    <div class="text-gray-400 text-xl font-bold">/mois</div>
                </div>
                <p class="text-center text-gray-600 mt-4">- 125 Mo de stockage</p>
                <div class="flex justify-center">
                <form action="/changeplanaction" method="post">
                @csrf
                <input type="hidden" name="plan" value="price_1NZmxXGTNS6M5tkWlcxcZipD">
                    <button class="bg-sky-400 w-50 hover:animate-pulse text-white font-bold py-2 px-4 rounded mt-4">Changer pour Cloudy+</button>
                </form>
                </div>
            
            </div>
        </div>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="p-5">
            <div class="flex flex-col">
                <div class="text-sky-400 text-center text-2xl font-bold">Cloudy++</div>
                <div class="flex justify-center">
                    <div class="text-6xl font-bold text-gray-900">5€</div>
                </div>
                <div class="flex justify-center">
                    <div class="text-gray-400 text-xl font-bold">/mois</div>
                </div>
                <p class="text-center text-gray-600 mt-4">- 150 Mo de stockage</p>
                <div class="flex justify-center">
                <form action="/changeplanaction" method="post">
                @csrf
                <input type="hidden" name="plan" value="price_1NZmy5GTNS6M5tkWJ8hSwLCp">
                    <button class="bg-sky-400 w-50 hover:animate-pulse text-white font-bold py-2 px-4 rounded mt-4">Changer pour Cloudy++</button>
                </form>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="p-5">
            <div class="flex flex-col">
                <div class="text-sky-400 text-center text-2xl font-bold">Cloudy+++</div>
                <div class="flex justify-center">
                    <div class="text-6xl font-bold text-gray-900">7.50€</div>
                </div>
                <div class="flex justify-center">
                    <div class="text-gray-400 text-xl font-bold">/mois</div>
                </div>
                <p class="text-center text-gray-600 mt-4">- 175 Mo de stockage</p>
                <div class="flex justify-center">
                <form action="/changeplanaction" method="post">
                @csrf
                <input type="hidden" name="plan" value="price_1NZmykGTNS6M5tkWrUxcNB48">
                    <button class="bg-sky-400 w-50 hover:animate-pulse text-white font-bold py-2 px-4 rounded mt-4">Changer pour Cloudy+++</button>
                </form>
                </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout>