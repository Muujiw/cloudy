<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
 

    <div class="py-12">
        <div class="max-w-7xl mr-4 ml-4 lg:mx-auto mx-auto sm:px-6 lg:px-8 bg-white">
            <p class="text-center border-b border-gray-200 text-gray-600 lg:mr-64 lg:ml-64 pt-8 pb-12">Votre clé de chiffrement est :</p>
            <div class="flex flex-col items-center justify-center">
            <button id="showthekey" onclick="showkey()" class="bg-sky-400 w-32  text-white font-bold py-2 px-4 rounded mt-4">Afficher</button>
            </div>
            <div id="keyshow" class="opacity-0">
            <p id="key" class="text-center  text-xs lg:text-lg  border-red-500 text-white-600 lg:mr-64 lg:ml-64 pt-8 pb-12"></p>
            </div>
            <p class="text-center border-b border-gray-200 text-gray-600 lg:mr-64 lg:ml-64 pt-8 pb-12">Si vous souhaitez changer votre clé de chiffrement, vous devrez réinitialiser votre mot de passe.</p>
            <p class="text-center border-b border-gray-200 text-gray-600 lg:mr-64 lg:ml-64 pt-8 pb-12">Vous seul avez accès à cette clé, nous ne pouvons pas la récupérer. Seulement un hash irréversible de cette clé est stocké dans notre base de données.</p>
            <p class="text-center  border-gray-200 text-gray-600 lg:mr-64 lg:ml-64 pt-8 pb-12">Ne partagez pas cette clé avec d'autres personnes. Nous avons fait cette page pour vous permettre de la stocker en lieu sûr si vous le souhaitez.</p>
<script>
    const key = localStorage.getItem('key');
    const keybutton = document.getElementById('showthekey');

    function showkey() {
        document.getElementById('key').innerHTML = key;
        document.getElementById('keyshow').classList.toggle('opacity-0');
        if (keybutton.innerHTML == 'Afficher') {
            keybutton.innerHTML = 'Cacher';
        } else {
            keybutton.innerHTML = 'Afficher';
    }
        

        keybutton.classList.toggle('bg-red-500');
    }
    
</script>
        </div>
    </div>
</x-app-layout>


