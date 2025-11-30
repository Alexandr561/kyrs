@extends('layout.main')
@section('title', 'INDEX')

@section('contentSection')

<hr>
<div>
    <a href="{{route('workers.create')}}">создать</a>
</div>
<hr>

<div>
    <form action="{{route('workers.index')}}">
        <input type="text" name="name" placeholder="name" value="{{ request('name') }}">
        <input type="text" name="surname" placeholder="surname" value="{{ request('surname') }}">
        <input type="text" name="email" placeholder="email" value="{{ request('email') }}">
        <input type="number" name="from" placeholder="from" value="{{ request('from') }}">
        <input type="number" name="to" placeholder="to" value="{{ request('to') }}">
        <input type="checkbox" name="is_married" id="isMarried" value="1" {{ request('is_married') ? 'checked' : '' }}>
        <label for="isMarried">Is married</label>
        <input type="submit">
        <a href="{{ route('workers.index') }}" class="btn btn-secondary">Сбросить</a>
    </form>
</div>

<hr>

@foreach($workers as $worker)
    <div class="p-3 mb-2 bg-body-tertiary rounded hover-bg-light">
        <div> Id:{{$worker->id}}</div>
        <div>  name: {{$worker->name}}</div>
        <div>Surname: {{$worker->surname}}</div>
        <div>email: {{$worker->email}}</div>
        <div>age: {{$worker->age}}</div>
        <div>is married: {{$worker->is_married}}</div>
        <div><a href="{{route('workers.show', $worker->id)}}">Посмотреть</a></div>
    </div>
    <hr>
@endforeach
<div class="mt-5">
    {{$workers->withQueryString()->links()}}
</div>

@endsection
