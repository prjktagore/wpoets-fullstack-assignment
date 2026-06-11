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
               placeholder="Tab Name">
    </div>

    <div class="mb-3">
        <input type="text"
               class="form-control"
               name="title"
               placeholder="Title">
    </div>

    <div class="mb-3">
        <textarea class="form-control"
                  name="description"></textarea>
    </div>

    <div class="mb-3">
        <input type="text"
               class="form-control"
               name="image"
               placeholder="Image URL">
    </div>

    <button class="btn btn-primary">
        Save
    </button>

</form>

@endsection