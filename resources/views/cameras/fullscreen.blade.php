@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 d-flex justify-content-center align-items-center" style="height:100vh; background-color:#000;">
    <iframe 
        src="{{ $camera->embed_url }}" 
        allowfullscreen
        style="width:100%; max-width:1200px; height:80vh; border:0;">
    </iframe>
</div>
@endsection
