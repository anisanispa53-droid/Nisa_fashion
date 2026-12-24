@if(session('success'))
    <div class="mb-6 flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl shadow-sm animate-fade-in" role="alert">
        <i class="fa-solid fa-circle-check text-emerald-500 text-lg"></i>
        <div class="text-sm font-medium flex-1">
            {{ session('success') }}
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
@endif

@if(session('error'))
    <div class="mb-6 flex items-center gap-3 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl shadow-sm animate-fade-in" role="alert">
        <i class="fa-solid fa-circle-exclamation text-rose-500 text-lg"></i>
        <div class="text-sm font-medium flex-1">
            {{ session('error') }}
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
@endif

@if($errors->any())
    <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl shadow-sm animate-fade-in" role="alert">
        <div class="flex items-center gap-2 mb-1">
            <i class="fa-solid fa-triangle-exclamation text-rose-500"></i>
            <span class="text-sm font-semibold">Terdapat beberapa kesalahan:</span>
        </div>
        <ul class="list-disc list-inside text-xs space-y-1 text-rose-700 ml-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

