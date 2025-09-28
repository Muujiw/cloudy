<link rel="stylesheet" href="{{ asset('dashboard.css') }}">
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <button id="supprimer" class="button2 hidden z-40 fixed left-0 top-0 ">Supprimer</button>
    <form id="form-downloads" method="GET" action="/zip">
        @csrf
</form>

<button type="button" id="downloads" class="button3 hidden z-40 fixed left-0 top-16 ">Télécharger</button>
<button onclick="selectAllCheckboxes()" type="button" id="selectall" class="button4 hidden z-40 fixed left-0 top-32 ">Tout Sélectionner</button>

    <div class="py-12">
        <div class="max-w-7xl mr-4 ml-4 lg:mx-auto mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg items-center">
            <a href="{{ $subfolder->parent_id == null ? route('dashboard') : '/dashboard/' . $subfolder->parent_id }}" class="flex flex-row items-center justify-center">

            <p class="left-0 top-0 text-black text-sm text-center"><img src="{{ asset('back.svg') }}" class="w-6 h-6 inline-block"> Retourner en arrière</p>
            </a>
                <div class="flex flex-col items-center justify-center">
                  <p class="text-black text-2xl text-center">Dossier : {{ $subfolder->path }}</p>
                  <p class="text-blue-400 text-lg text-center">Espace de stockage : {{ auth()->user()->used_storage / 1000000 }} Mo / {{ auth()->user()->max_storage / 1000000 }} Mo</p>
                
                </div>
               
                
            
            
        
        <div class="flex flex-col items-center justify-center">
        <form class="pb-4" method="POST" action="{{ route('upload') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="key" id="key" value="">
                <input name="chiffrer" type="hidden" id="myInput" value="1">
                <div class="file-drop-area flex flex-col lg:flex-row">
  <span class="choose-file-button bg-slate-100">CHOISIR DES FICHIERS</span>
  <span class="file-message">ou glisser-déposer des fichiers...</span>
  <input name="files[]" type="file" class="file-input" multiple>
  
  
  

</div>
@if (session('error'))
    <div class="alert alert-danger text-red-500 text-center m-2">
        {{ session('error') }}
    </div>
@endif
<div class="flex flex-row items-center justify-center">
  <button class="text-center font-extralight p-2 rounded bg-sky-300" type="submit">Envoyer</button>
  <div class="flex items-center ml-4 flex-wrap">
    <input type="checkbox" id="myCheckbox">
    <div class="ml-2">Chiffrer</div>
    <input type="hidden" name="subfolder" value="{{$subfolder->id}}">

    
    
  </div>


</div>

               
            </form>
            <button id="showFormButton" class="bg-blue-500 text-white font-bold py-2 px-4 rounded">Créer un dossier</button>
            <div id="formContainer" class="fixed mx-auto top-0 left-0 w-full h-full bg-black bg-opacity-50 flex justify-center items-center hidden">
              <div id="formito" class="bg-white w-96 h-48 absolute">
                <p class="text-center pb-4 text-2xl font-bold">Créer un dossier</p>
                <form class="flex flex-col items-center justify-center" method="POST" action="{{ route('newsubfolder') }}">
                  @csrf
                  <input type="hidden" name="key" id="key" value="">
                  <input name="chiffrer" type="hidden" id="myInput" value="1">
                  <input class="border-2 border-gray-300 p-2 rounded-lg" type="text" name="name" placeholder="Nom du dossier">
                  <button class="bg-blue-500 text-white font-bold py-2 px-4 rounded mt-4" type="submit">Créer</button>
                  <input type="hidden" name="issubfolder" id="issubfolder" value="1">
                  <input type="hidden" name="parent_id" id="parent_id" value="{{$subfolder->id}}">
                </form>
                </div>
              </div>
              
              <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mt-4">
              
              @foreach ($subfolders->where('parent_id', $subfolder->id) as $subfolder)
              <div id="folder-{{$subfolder->id}}">
              <div class="menu-container hidden mb-96" id="showmore2-{{ $subfolder->id }}">
        {{ $subfolder->name }}
        <br>
        
        {{$subfolder->created_at->format('d/m/Y')}}
        <br>
        <form action="/delete-subfolder/{{$subfolder->id}}" method="post">
            
        <button onclick="deletefolder({{$subfolder->id}})" class="bg-red-500 hover:bg-black text-white font-bold py-2 px-4 rounded">Supprimer</button>
        @csrf
        </form>
        @if ($subfolder->shared_zip === null)
            <form id="shareform2-{{$subfolder->id}}" action="/share-subfolder/{{ $subfolder->id }}" method="POST">
                @csrf
                <button onclick="shareSubfolder({{$subfolder->id}})" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Partager</button>
            </form>
            <div id="url2-{{ $subfolder->id }}" class="hidden">
            <input type="text" value="" id="link2-{{ $subfolder->id }}" class="text-center text-xs text-blue-600 w-64"> </a>
            </div>
            <button id="copy2-{{$subfolder->id}}" onclick="copyLink2({{$subfolder->id}})" class="mt-2 hidden bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Copier le lien</button>
    @else 
    <form id="stopshareform2-{{$subfolder->id}}" action="/stop-share-subfolder/{{ $subfolder->id }}" method="POST">
        @csrf
        <button onclick="stopShareSubfolder({{$subfolder->id}})" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Arrêter le partage</button>
    </form>
    <div id="url2-{{ $subfolder->id }}">
            <input type="text" value="{{env('APP_URL') . $subfolder->shared_zip->share_link}}" id="link2-{{ $subfolder->id }}" class="text-center text-xs text-blue-600 w-64"> </a>
            </div>
            <button id="copy2-{{$subfolder->id}}" onclick="copyLink2({{$subfolder->id}})" class="mt-2 hidden bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Copier le lien</button>
    @endif
    <form method="POST" action="/download-subfolder/{{ $subfolder->id }}">
              @csrf
              <input type="hidden" name="key" id="keyfill-{{ $subfolder->id }}" value="">             
            <button type="submit" class="text-center p-2 mt-2 rounded bg-green-500 font-bold text-white">Télécharger</button>
            </form>
          </div>
              <button type="button" onclick="showMore2({{ $subfolder->id }})">
                <img src="{{ asset('dots-horizontal-svgrepo-com.svg')}}">
                         </button>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg w-52 h-52 lg:w-72 lg:h-52 md:w-64">
            @if ($subfolder->shared_zip !== null)
<div class="flex flex-col justify-center items-center">
                        <p class="text-xs pb-2 text-green-600 absolute text-center">Partagé</p>
                        </div>
                        @endif
            <a href="/dashboard/{{ $subfolder->id }}">
            <p class="text-center text-lg font-bold">{{ $subfolder->name }}</p>
              
              <img src="{{ asset('folder.svg') }}" class="w-32 h-32 lg:w-48 lg:h-48 md:w-56 md:h-56 mx-auto">
              </a>
            
            </div>
            
            
            </div>
           
            @endforeach
        </div>

           

      
        <div class="max-w-7xl sm:px-6 lg:px-8 mx-auto mr-4 ml-4">
            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 lg:gap-12 m-4 ">


            @foreach ($files->sortByDesc($order) as $file)
        <div id="file-{{$file->id}}">
        <div class="flex flex-col items-center justify-center">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg w-40 h-72 lg:w-72 lg:h-80 md:w-64">
              
              <div class="flex flex-row space-x-8 md:space-x-24 items-center justify-center">
                <button type="button" onclick="showMore({{ $file->id }})">
                <img src="{{ asset('dots-horizontal-svgrepo-com.svg')}}">
                         </button>
                         <input type="checkbox" class="file-checkbox" data-file-id="{{ $file->id }}">
                @if ($file->iv != '0')
                <img src="{{ asset('key.svg')}}">
                @endif

                         <div class="menu-container hidden m-12" id="showmore-{{ $file->id }}">
        {{ $file->name }}
        <br>
        {{ $file->size / 1000000 }} Mo
        <br>
        {{$file->created_at->format('d/m/Y')}}
        <br>
        {{$file->type}}

        
              <br>
                <button onclick="deleteFile({{$file->id}})" class="bg-red-500 hover:bg-black text-white font-bold py-2 px-4 rounded">Supprimer</button>
                @if ($file->iv != '0')
            
            <form method="POST" action="/download/{{ $file->id }}" id="downloadform-{{$file->id}}">
                @csrf
                <p class="">Entrer la clé de chiffrement manuellement</p>
                <input type="text" name="key" id="key_manual-{{ $file->id }}">
                <button onclick="isKeyValid2({{ $file->id }})" class="bg-black hover:bg-blue-700 text-white font-bold py-2 px-4 rounded m-2">Télécharger</button>
            </form>
            
            @endif
            @if ($file->shared()->exists() === false)
            <form id="shareform-{{$file->id}}" action="/share/{{ $file->id }}" method="POST">
                @csrf
                <input type="hidden" name="key" id="key_share-{{ $file->id }}">
                <button onclick="shareFile({{$file->id}})" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Partager</button>
            </form>
            <div id="url-{{ $file->id }}" class="hidden">
            <input type="text" value="" id="link-{{ $file->id }}" class="text-center text-xs text-blue-600 w-64"> </a>
            </div>
            <button id="copy-{{$file->id}}" onclick="copyLink({{$file->id}})" class="mt-2 hidden bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Copier le lien</button>

            @else
            
            <form id="unshareform-{{$file->id}}" action="/unshare/{{ $file->id }}" method="POST">
                @csrf
                <input type="hidden" name="key" id="key_unshare-{{ $file->id }}">
                <button onclick="stopSharing({{$file->id}})" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Ne plus partager</button>
            </form>
            <div id="url-{{ $file->id }}" class="">
                <input type="text" value="{{ env('APP_URL') . $file->shared->share_link }}" id="link-{{ $file->id }}" class="text-center text-xs text-blue-600 w-64"> </a>
            </div>
            <button onclick="copyLink({{$file->id}})" class="mt-2 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Copier le lien</button>
            @endif
        
    </div>
    

              </div>
              <div id="error_{{ $file->id }}" class="opacity-0">
    <p class='text-center text-xs text-red-600'>La clé de chiffrement est incorrecte.</p>
    <form method="POST" action="/clearkey" id="downloadform-{{$file->id}}">
        @csrf
        <input type="hidden" name="key" id="key_delete_{{ $file->id }}" value="">
    </form>
</div>          @if ($file->shared()->exists())
<div class="flex flex-col justify-center items-center">
                        <p class="text-xs pb-2 text-green-600 absolute text-center">Partagé</p>
                        </div>
                        @endif
                <div class=" text-sky-600 text-center">

                    <p class="text-center"> {{ (strlen($file->name) > 25) ? substr($file->name, 0, 25) . '...' : $file->name }} </p>
                    <p class="text-center"> {{ $file->size / 1000000 }} Mo </p>
                    <p class="text-center"> {{ (strlen($file->type) > 25) ? substr($file->type, 0, 25) . '...' : $file->type }} </p>
                    <p class="text-center">{{ $file->created_at->diffForHumans() }} </p>
                    <div class="flex flex-col items-center justify-center">
                    @if (str_contains($file->type, 'image'))
                    <div id="image-container"></div>
                    
                    <img id="image-display-{{ $file->id }}" src="" alt="image" class="lg:w-24 lg:h-24 pb-2 w-14 h-14 md:w-14 md:h-14">
                    
                    @elseif (
    str_contains($file->type, 'docx') ||
    str_contains($file->type, 'doc') ||
    str_contains($file->type, 'pdf') ||
    str_contains($file->type, 'txt') ||
    str_contains($file->type, 'odt') ||
    str_contains($file->type, 'rtf') ||
    str_contains($file->type, 'tex') ||
    str_contains($file->type, 'wks') ||
    str_contains($file->type, 'wps') ||
    str_contains($file->type, 'wpd') ||
    str_contains($file->type, 'xls') ||
    str_contains($file->type, 'xlsx') ||
    str_contains($file->type, 'ods') ||
    str_contains($file->type, 'ppt') ||
    str_contains($file->type, 'pptx') ||
    str_contains($file->type, 'xml') ||
    str_contains($file->type, 'word') 
)

                    <img src="{{ asset('pdf-svgrepo-com.svg')}}" alt="file" class="lg:w-24 lg:h-24 w-14 md:w-14">
                    @elseif (str_contains($file->type, 'audio'))
                    <img src="{{ asset('sound-2-svgrepo-com.svg')}}" alt="video" class="lg:w-24 lg:h-24 w-14 md:w-14">
                    @elseif (str_contains($file->type, 'video'))
                    <img src="{{ asset('video-svgrepo-com.svg')}}" alt="video" class="lg:w-24 lg:h-24 w-14 md:w-14">
                    @elseif (str_contains($file->type, 'zip') || str_contains($file->type, 'rar') || str_contains($file->type, 'tar') || str_contains($file->type, 'gz') || str_contains($file->type, '7z'))
                    <img src="{{ asset('zip-svgrepo-com.svg')}}" alt="archive" class="lg:w-24 lg:h-24 w-14 md:w-14">
                  @else 
                  <img src="{{ asset('eds.svg')}}" alt="file" class="lg:w-24 lg:h-24 w-14 md:w-14">
                  @endif
                  </div>
                  
                    <form method="POST" action="/download/{{ $file->id }}" id="downloadform-{{$file->id}}">
                        @csrf
                        <input type="hidden" name="key" id="key_{{ $file->id }}" value="">
                        
                        @if ($file->iv != '0')
                        <button onclick="isKeyValid({{ $file->id }})" class="bg-black hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Télécharger</button>
                        @else
                      
                        <button onclick="downloadnonencryptedfile()" class="bg-black hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Télécharger</button>
                        @endif
                    </form>
                    
                    
                </div>
            </div>
    </div>
    </div>
        @endforeach
        
        </div>
        <div class="flex justify-center items-center">
        </div>
        </div>
            </div>

    <script src="{{ asset('js/cloud.js') }}"></script>
        
    <script>

async function hashWithSalt() {
    const salt = "{{ auth()->user()->salt }}";
    const temporaryPass = localStorage.getItem('temporaryPass');

    if (temporaryPass) {
        const encoder = new TextEncoder();
        const passWithSaltArrayBuffer = encoder.encode(temporaryPass + salt);

        const digestBuffer = await window.crypto.subtle.digest('SHA-256', passWithSaltArrayBuffer);

        const hashArray = Array.from(new Uint8Array(digestBuffer));
        const hashHex = hashArray.map(b => b.toString(16).padStart(2, '0')).join('');

        localStorage.setItem('key', hashHex);

        localStorage.removeItem('temporaryPass');
        window.location.reload();
    }
}

hashWithSalt();
  

    @foreach ($files as $file)
        const keyInputElement_{{ $file->id }} = document.getElementById('key_{{ $file->id }}');
        keyInputElement_{{ $file->id }}.value = localStorage.getItem('key');
    @endforeach
    @foreach ($files as $file)
    @if ($file->shared() === true)
        const keyshare_{{ $file->id }} = document.getElementById('key_share-{{ $file->id }}');
        keyshare_{{ $file->id }}.value = localStorage.getItem('key');
    @endif
    @endforeach
    @foreach ($files as $file)
  @if (str_contains($file->type, 'image'))
  const keyimage_{{ $file->id }} = localStorage.getItem('key');

  const image_{{ $file->id }} = document.getElementById('image-display-{{ $file->id }}');

  const image_{{ $file->id }}_src = image_{{ $file->id }}.src;

  fetch('/display-decrypted-image/{{$file->id}}', {
  method: 'GET',
  headers: {
    'Content-Type': 'application/json',
    'key': keyimage_{{ $file->id }},
  },
})
  .then((response) => response.blob())
  .then((blobData) => {
    if (blobData.type.includes('image')) {
      const objectURL = URL.createObjectURL(blobData);
      image_{{ $file->id }}.src = objectURL;
    } else {
      console.log(blobData.message);
    }
  })
  .catch((error) => {
    console.error('Error:', error);
  });

  
  
  
  @endif
@endforeach

@foreach ($subfolders->where('parent_id', $subfolder->id) as $subfolder)

const keyfilldownload_{{ $subfolder->id }} = document.getElementById('keyfill-{{ $subfolder->id }}');
keyfilldownload_{{ $subfolder->id }}.value = localStorage.getItem('key');
@endforeach
</script>
</x-app-layout>
