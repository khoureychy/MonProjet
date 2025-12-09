


@extends('layouts.app')

@section('title', 'Voir le contact')

@section('content')
<div class="container">
    <h1>{{ $contact->name }}</h1>
    <p>Adresse: {{ $contact->address }}</p>
    <p>Email: {{ $contact->email }}</p>
    <p>Téléphone: {{ $contact->telephone }}</p>
    <a href="{{ url('contacts') }}" class="btn btn-secondary">Retour</a>
</div>
@endsection

