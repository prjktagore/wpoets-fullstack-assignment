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

<h2>Edit Slide</h2>

<form method="POST"
      action="{{ route('slides.update', $slide->id) }}">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label>Tab Name</label>

        <input type="text"
               name="tab_name"
               value="{{ old('tab_name', $slide->tab_name) }}"
               class="form-control">

        @error('tab_name')
            <div class="text-danger small mt-1">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="mb-3">

        <label>Title</label>

        <input type="text"
               name="title"
               value="{{ old('title', $slide->title) }}"
               class="form-control">

        @error('title')
            <div class="text-danger small mt-1">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="mb-3">

        <label>Description</label>

        <textarea name="description"
                  class="form-control"
                  rows="4">{{ old('description', $slide->description) }}</textarea>

        @error('description')
            <div class="text-danger small mt-1">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="mb-3">

        <label>Image Path</label>

        <input type="text"
               name="image"
               value="{{ old('image', $slide->image) }}"
               class="form-control">

        @error('image')
            <div class="text-danger small mt-1">
                {{ $message }}
            </div>
        @enderror

    </div>

    <button type="submit"
            class="btn btn-primary">
        Update
    </button>

    <a href="{{ route('slides.index') }}"
       class="btn btn-secondary">
       Back
    </a>

</form>

@endsection