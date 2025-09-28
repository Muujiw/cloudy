
<x-app-layout>
    <style>
        .container-fluid{
	background-color: #3ABC8A;
	margin: 2em auto;
	max-width: 600px;
}
.row{
	background-color: #fff;	
	margin: 1.5em .5em;
	box-shadow: 0px 0px 10px #656565;
}

.radio{
	max-width: 450px;
	display:flex;
	justify-content: space-between;
	padding: 5px 15px 5px 10px;
	margin: 20px auto;
	border: 1px solid #DFDFDF;
	border-radius: 3px;
	background: linear-gradient(to bottom, white, #F4F4F4);
}
.radio *{
	align-self: center;
	flex: 1;
}

.radio label,
.radio label span{
	text-align: right;
	display: block;
}
.radio input[type=radio]{
	margin:0px;
}

.radio img{
	max-width: 45px;
	position: relative;
	left: 25px;
}
</style>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>
    

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
            <p class="text-center text-gray-600 p-2">Vous avez actuellement {{$user->max_storage / 1000000}} Mo de stockage</p>
            <div class="flex flex-col justify-center items-center">
                
                @if ($user->subscribed('default') && $user->subscription('default')->stripe_status == 'active')
                <a href="/changeplan">
                <button class="bg-sky-400 w-40 hover:animate-pulse text-white font-bold py-2 px-4 rounded mt-4">Changer de plan</button>
                </a>
                <form action="/cancel" method="post">
                    @csrf
                    <button class="bg-red-400 w-64 hover:animate-pulse text-white font-bold py-2 px-4 rounded mt-4">Annuler l'abonnement</button>
                </form>
                    @elseif (!$user->subscribed('default') && $user->pm_last_four != null)
                <a href="/changeplan">
                <button class="bg-green-400 w-40 hover:animate-pulse text-white font-bold py-2 px-4 rounded mt-4">Choisir un plan</button>
                </a>
                @else
                <a href="/#plans">
                <button class="bg-green-400 w-40 hover:animate-pulse text-white font-bold py-2 px-4 rounded mt-4">Choisir un plan</button>
                </a>
                


                @endif
            </div>
            <div class="flex flex-col justify-center items-center">
            @if ($user->pm_last_four != null)
            <p class="text-center text-gray-600 p-2">Votre moyen de paiement actuel est <b>{{$user->pm_type}}</b></p>
            
            <label for="CC-0">**** **** **** {{$user->pm_last_four}}</label>
            @endif
            <a href="/changemethod">
                @if ($user->pm_last_four != null)
            <button class="bg-sky-400 w-64 hover:animate-pulse text-white font-bold py-2 px-4 rounded mt-4">Changer de moyen de paiement</button>
            @else
            <button class="bg-green-400 w-64 hover:animate-pulse text-white font-bold py-2 px-4 rounded mt-4">Ajouter un moyen de paiement</button>
            @endif
        </a>
            @if ($user->pm_last_four != null)
            <form action="/deletepm" method="POST">
            @csrf
            <button type="submit" class="bg-red-400 w-64 hover:animate-pulse text-white font-bold py-2 px-4 rounded mt-4">Supprimer le moyen de paiement</button>
            </form>
            
            @endif
            </div>
            

                
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
