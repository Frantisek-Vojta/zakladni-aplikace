@extends('layouts.app')

@section('title', 'Nová akce')

@section('content')
    <h1>Nová akce</h1>
    <form class="stack" method="POST" action="{{ route('events.store') }}">
        @csrf
        @include('events.form-fields')
        <button type="submit">Vytvořit akci</button>
    </form>
    <p><a href="{{ route('events.index') }}">Zpět na seznam</a></p>
@endsection
