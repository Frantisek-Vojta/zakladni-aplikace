@extends('layouts.app')

@section('title', 'Upravit akci')

@section('content')
    <h1>Upravit akci</h1>
    @if (session('status')) <p class="success">{{ session('status') }}</p> @endif
    <form class="stack" method="POST" action="{{ route('events.update', $event) }}">
        @csrf
        @method('PUT')
        @include('events.form-fields')
        <button type="submit">Uložit změny</button>
    </form>
    <form method="POST" action="{{ route('events.destroy', $event) }}">
        @csrf
        @method('DELETE')
        <button class="small danger" type="submit">Smazat akci</button>
    </form>
    <p><a href="{{ route('events.show', $event) }}">Zpět na detail</a></p>
@endsection
