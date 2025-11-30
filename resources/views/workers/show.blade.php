@extends('layout.main')
@section('title', 'SHOW')

@section('contentSection')

<div class="p-3 mb-2 bg-body-tertiary rounded hover-bg-light">
    {{$worker->id}}. <strong>Name:</strong>
    <p>{{$worker->name}}</p>
</div>

<div class="mt-4">
    <a href="{{route('workers.edit', $worker->id)}} " class="btn btn-secondary">EDITE</a>
</div>

<form action="{{ route('workers.destroy', $worker->id) }}" method="POST">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger"> Delete</button>
</form>

<div><a href="{{route('workers.index', $worker->id)}}">назад</a></div>


@endsection
