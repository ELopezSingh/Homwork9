@extends('layouts.admin')

@section('title', 'Photos')

@section('content_header')
    <h1>Our Photo Gallery</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <p>Explore our latest photos.</p>
            <div style="width: 200px; height: 150px; background-color: #cbd5e0; display: inline-block; border-radius: 5px;"></div>
            <div style="width: 200px; height: 150px; background-color: #a0aec0; display: inline-block; margin-left: 10px; border-radius: 5px;"></div>
        </div>
    </div>
@stop