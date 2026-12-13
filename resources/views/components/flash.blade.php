{{-- Session flash ("ok") + validation summary. Rendered once by each layout. --}}
@if(session('ok'))
    <div class="flash" role="status" dir="auto">{{ session('ok') }}</div>
@endif
@if($errors->any())
    <div class="flash flash--error" role="alert">
        @foreach($errors->all() as $error)<p dir="auto">{{ $error }}</p>@endforeach
    </div>
@endif
