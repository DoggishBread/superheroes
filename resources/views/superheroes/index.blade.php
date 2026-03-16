@extends('superheroes.layout')

@section('content')
    <div class="row mb-3">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Superheroes database</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-success" href="{{ route('superheroes.create') }}"> Create new superhero</a>
            </div>
        </div>
    </div>

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Superhero name</th>
            <th>Real name</th>
            <th width="280px">Action</th>
        </tr>
        @foreach ($superheroes as $superhero)
        <tr>
            <td>{{ $superhero->id }}</td>
            <td>{{ $superhero->superhero_name }}</td>
            <td>{{ $superhero->real_name }}</td>
            <td>
                <form action="{{ route('superheroes.destroy', $superhero->id) }}" method="POST">
                    <a class="btn btn-info" href="{{ route('superheroes.show', $superhero->id) }}">Show</a>
                    <a class="btn btn-primary" href="{{ route('superheroes.edit', $superhero->id) }}">Edit</a>
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
@endsection