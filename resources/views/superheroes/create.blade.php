@extends('superheroes.layout')

@section('content')
<div class="row mb-3">
    <div class="col-lg-12 margin-tb">
        <div class="pull-left">
            <h2>Add new superhero</h2>
        </div>
        <div class="pull-right">
            <a class="btn btn-primary" href="{{ route('superheroes.index') }}"> Back</a>
        </div>
    </div>
</div>

<form action="{{ route('superheroes.store') }}" method="POST">
    @csrf
     <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <label>Real name:</label>
                <input type="text" name="real_name" class="form-control" placeholder="Real Name" required>
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <label>Superhero name:</label>
                <input type="text" name="superhero_name" class="form-control" placeholder="Superhero Name" required>
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <label>Photo URL:</label>
                <input type="text" name="photo_url" class="form-control" placeholder="http://example.com/photo.jpg" required>
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <label>Additional info:</label>
                <textarea class="form-control" style="height:150px" name="additional_info" placeholder="Additional Info"></textarea>
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12 text-center mt-3">
                <button type="submit" class="btn btn-success">Submit</button>
        </div>
    </div>
</form>
@endsection