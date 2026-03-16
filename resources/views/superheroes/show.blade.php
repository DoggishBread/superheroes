@extends('superheroes.layout')

@section('content')
<div class="row mb-3">
    <div class="col-lg-12 margin-tb">
        <div class="pull-left">
            <h2> Show superhero</h2>
        </div>
        <div class="pull-right">
            <a class="btn btn-primary" href="{{ route('superheroes.index') }}"> Back</a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xs-12 col-sm-12 col-md-12 mb-3">
        <div class="form-group">
            <label>Real name:</label>
            {{ $superhero->real_name }}
        </div>
    </div>
    <div class="col-xs-12 col-sm-12 col-md-12 mb-3">
        <div class="form-group">
            <label>Superhero name:</label>
            {{ $superhero->superhero_name }}
        </div>
    </div>
    <div class="col-xs-12 col-sm-12 col-md-12 mb-3">
        <div class="form-group">
            <label>Additional info:</label>
            {{ $superhero->additional_info }}
        </div>
    </div>
    <div class="col-xs-12 col-sm-12 col-md-12 mb-3">
        <div class="form-group">
            <label>Photo:</label>
            <br>
            <img src="{{ $superhero->photo_url }}" alt="Superhero photo" style="max-width: 300px;">
        </div>
    </div>
</div>
@endsection