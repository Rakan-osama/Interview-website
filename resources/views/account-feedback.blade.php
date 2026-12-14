@if($errors->any())
    <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
@endif
@if(session('status'))
    <div class="alert alert-success" role="status">{{ session('status') }}</div>
@endif
