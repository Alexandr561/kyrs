@extends('layout.main')
@section('title', 'CREATE')

@section('contentSection')

    <form action="{{route('workers.store')}}" method="post">
        @csrf
        <div class="form-group mb-3">
            <label for="name">name</label>
            <input value="{{ old('name') }}"
                   type="text" name="name" class="form-control" id="name" placeholder="Enter name" required>
            @error('name')
            <p class="text-danger">{{$message}}</p>
            @enderror
        </div>
        <div class="form-group mb-3">
            <label for="surname">surname</label>
            <input value="{{ old('surname') }}"
                   type="text" name="surname" class="form-control" id="surname" placeholder="Enter surname" required>
            @error('surname')
            <p class="text-danger">{{$message}}</p>
            @enderror
        </div>
        <div class="form-group mb-3">
            <label for="email">email</label>
            <input value="{{ old('email') }}"
                   type="text" name="email" class="form-control" id="email" placeholder="Enter email" required>
            @error('email')
            <p class="text-danger">{{$message}}</p>
            @enderror
        </div>
        <div class="form-group mb-3">
            <label for="isMarried">isMarried</label>
            <input
                {{ old('is_married') ? 'checked' : '' }}
                value="1"
                   type="checkbox" name="is_married"  id="isMarried" >
            @error('is_married')
            <p class="text-danger">{{$message}}</p>
            @enderror
        </div>



        <div class="form-group">
            <button type="submit" class="btn btn-primary">Create Post</button>
        </div>

        <div class="mt-4">
            <a href="{{ route('workers.index') }}" class="btn btn-secondary">
                Back to All Posts
            </a>
        </div>

    </form>

@endsection
