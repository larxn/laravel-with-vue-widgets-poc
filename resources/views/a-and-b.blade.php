@extends('layouts.app')

@section('title', 'Page A & B')

@section('content')
    <div
        data-component="AComponent"
        data-title="Component A"
        v-cloak
    ></div>

    <hr>

    <div
        data-component="BComponent"
        data-title="Component B"
        v-cloak
    ></div>
@endsection
