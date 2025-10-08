@extends('layout')

@section('content')
    <div class="d-flex p-3">
        Welcome, Mr. {{ $user ? $user->name : 'Username' }}
    </div>
@endsection
