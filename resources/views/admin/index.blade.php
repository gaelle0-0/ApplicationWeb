@extends('layouts.app')

@section('title', 'Administration')

@section('content')
    <h1>Administration : comptes</h1>

    <table>
        <thead>
            <tr><th>Nom</th><th>Courriel</th><th>Rôle</th><th>Animaux</th></tr>
        </thead>
        <tbody>
            @foreach ($users as $u)
                <tr>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->role }}</td>
                    <td>{{ $u->animaux_count }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection