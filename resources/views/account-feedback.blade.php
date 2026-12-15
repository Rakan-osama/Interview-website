@if($errors->any())
    <x-alert type="danger">
        @foreach($errors->all() as $message)<div>{{ $message }}</div>@endforeach
    </x-alert>
@endif
@if(session('status'))
    <div class="alert alert-success" role="status">{{ session('status') }}</div>
@endif
