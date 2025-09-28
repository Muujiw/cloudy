<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
 

    <div class="py-12">
        <div class="max-w-7xl mr-4 ml-4 lg:mx-auto mx-auto sm:px-6 lg:px-8 bg-white">
            <p class="text-center border-b border-gray-200 text-gray-600 lg:mr-64 lg:ml-64 pt-8 pb-12">Vos fichiers partagés </p>
            @foreach (auth()->user()->shared_files->where('subfolder_id', null) as $file)
            <div id="sharefile-{{$file->files_id}}">

            <div class="flex flex-col items-center justify-center pb-2">
                @if (str_contains($file->type, 'image'))
                <img src="{{ env('APP_URL') . $file->share_link}}" class="w-32 h-32 object-cover">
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
<img src="{{ asset('pdf-svgrepo-com.svg')}}" class="w-32 h-32 object-cover">
@elseif (str_contains($file->type, 'audio'))
<img src="{{ asset('sound-2-svgrepo-com.svg')}}" class="w-32 h-32 object-cover">
@elseif (str_contains($file->type, 'video'))
<img src="{{ asset('video-svgrepo-com.svg')}}" class="w-32 h-32 object-cover">
@elseif (str_contains($file->type, 'zip') || str_contains($file->type, 'rar'))
<img src="{{ asset('zip-svgrepo-com.svg')}}" class="w-32 h-32 object-cover">
@else 
<img src="{{ asset('eds.svg')}}" class="w-32 h-32 object-cover">
@endif

                <p class="text-center  text-xs lg:text-lg  border-red-500 text-white-600 lg:mr-64 lg:ml-64 pt-2 pb-4">{{ $file->name }}</p>
            <a target="_blank" href="{{ env('APP_URL') . $file->share_link}}" class="bg-sky-400 w-32  text-white text-center font-bold py-2 px-4 rounded">Voir</a>
                <button  onclick="stopSharing({{$file->files_id}})" class="bg-sky-400 w-42  text-white font-bold py-2 px-4 rounded mt-4">Arrêter le partage</button>
            </div>
            </div>
            @endforeach
            <p class="text-center border-b border-gray-200 text-gray-600 lg:mr-64 lg:ml-64 pt-8 pb-12">Vos dossiers partagés </p>
            @foreach (auth()->user()->shared_files->where('subfolder_id', '!=', null) as $file)
            <div id="sharefolder-{{$file->subfolder_id}}">
            <div class="flex flex-col items-center justify-center pb-2">
                <img src="{{ asset('folder.svg')}}" class="w-32 h-32 object-cover">
                <p class="text-center  text-xs lg:text-lg  border-red-500 text-white-600 lg:mr-64 lg:ml-64 pt-2 pb-4">{{ $file->name }}</p>
            <a target="_blank" href="{{ env('APP_URL') . $file->share_link}}" class="bg-sky-400 w-32  text-white text-center font-bold py-2 px-4 rounded">Voir</a>
                <button  onclick="stopShareSubfolder({{$file->subfolder_id}})" class="bg-sky-400 w-42  text-white font-bold py-2 px-4 rounded mt-4">Arrêter le partage</button>
            </div>
            </div>
            @endforeach
<script>
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
function stopSharing(id) {
    event.preventDefault();

    
    fetch('/unshare/' + id, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrf,
      },
    })
      .then((response) => response.json())
      .then((data) => {
        console.log(data.message);
        if (data.message === 'success') {
            console.log(data.message);
            document.getElementById('sharefile-' + id).remove();
        }
      })
        .catch((error) => {
            console.error('Error:', error);
        });
    }

    function stopShareSubfolder(id) {
    event.preventDefault();
    fetch ('/stop-sharing-subfolder/' + id, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      }
    })
    .then(response => response.json())
      .then(data => {
        if (data.message === 'success') {
            console.log(data.message);
            document.getElementById('sharefolder-' + id).remove();
        }
      })
  }
</script>
        </div>
    </div>
</x-app-layout>


