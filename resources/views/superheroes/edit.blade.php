@extends('superheroes.layout')

@section('content')
<div class="row mb-3">
    <div class="col-lg-12 margin-tb">
        <div class="pull-left">
            <h2>Edit superhero</h2>
        </div>
        <div class="pull-right">
            <a class="btn btn-primary" href="{{ route('superheroes.index') }}"> Back</a>
        </div>
    </div>
</div>

<form action="{{ route('superheroes.update', $superhero->id) }}" method="POST">
    @csrf
    @method('PUT')
     <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <label>Real name:</label>
                <input type="text" name="real_name" value="{{ $superhero->real_name }}" class="form-control" required>
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <label>Superhero name:</label>
                <input type="text" name="superhero_name" value="{{ $superhero->superhero_name }}" class="form-control" required>
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <label>Photo URL:</label>
                <input type="text" name="photo_url" value="{{ $superhero->photo_url }}" class="form-control" required>
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <label>Additional info:</label>
                <textarea class="form-control" style="height:150px" name="additional_info">{{ $superhero->additional_info }}</textarea>
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12 text-center mt-3">
          <button type="submit" class="btn btn-success">Update</button>
        </div>
    </div>
</form>
@endsection