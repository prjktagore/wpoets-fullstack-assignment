@extends('layouts.app')

@section('content')

@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif
<div class="container">


<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>Slides Management</h2>

    <a href="{{ route('slides.create') }}"
       class="btn btn-success">
       Add Slide
    </a>

</div>

<table class="table table-bordered table-striped">

    <thead class="table-dark">

        <tr>
            <th>ID</th>
            <th>Tab</th>
            <th>Title</th>
            <th width="220">Action</th>
        </tr>

    </thead>

    <tbody>

    @forelse($slides as $slide)

        <tr>

            <td>{{ $slide->id }}</td>

            <td>{{ $slide->tab_name }}</td>

            <td>{{ $slide->title }}</td>

            <td>

                <a href="{{ route('slides.edit', $slide->id) }}"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('slides.destroy', $slide->id) }}"
                      method="POST"
                      style="display:inline-block;">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Are you sure you want to delete this slide?')">

                        Delete

                    </button>

                </form>

            </td>

        </tr>

    @empty

        <tr>
            <td colspan="4" class="text-center">
                No slides found.
            </td>
        </tr>

    @endforelse

    </tbody>

</table>


</div>

@endsection
