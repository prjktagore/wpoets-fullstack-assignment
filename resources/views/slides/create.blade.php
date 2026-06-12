@extends('layouts.app')

@section('content')

@if ($errors->any())

<div class="alert alert-danger">

    <ul class="mb-0">

        @foreach ($errors->all() as $error)

            <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif

<h2>Add Slide</h2>

<form action="{{ route('slides.store') }}"
      method="POST">

    @csrf

    <div class="mb-3">

        <input type="text"
               class="form-control"
               name="tab_name"
               value="{{ old('tab_name') }}"
               placeholder="Tab Name">

        @error('tab_name')
            <div class="text-danger small mt-1">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="mb-3">

        <input type="text"
               class="form-control"
               name="title"
               value="{{ old('title') }}"
               placeholder="Title">

        @error('title')
            <div class="text-danger small mt-1">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="mb-3">

        <textarea class="form-control"
                  name="description"
                  rows="4">{{ old('description') }}</textarea>

        @error('description')
            <div class="text-danger small mt-1">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="mb-3">

        <input type="text"
               class="form-control"
               name="image"
               value="{{ old('image') }}"
               placeholder="Image URL">

        @error('image')
            <div class="text-danger small mt-1">
                {{ $message }}
            </div>
        @enderror

    </div>

    <button class="btn btn-primary">
        Save
    </button>

</form>

@endsection