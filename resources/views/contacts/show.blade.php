@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Détails du contact</h1>
    <p><strong>ID:</strong> {{ $contact->id }}</p>
    <p><strong>Nom:</strong> {{ $contact->name }}</p>
    <p><strong>Email:</strong> {{ $contact->email }}</p>
    <p><strong>Téléphone:</strong> {{ $contact->phone }}</p>
    <a href="{{ route('contacts.index') }}" class="btn btn-secondary">Retour</a>
</div>
@endsection
