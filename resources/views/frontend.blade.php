@extends('layouts.app')

@section('content')

<div class="container py-5">

    @if($tabs->isEmpty())
        <div class="alert alert-info">
            No slides available.
        </div>
    @endif

    <!-- MOBILE VIEW -->

    <div class="d-block d-md-none">

        <div class="accordion" id="mobileAccordion">

            @foreach($tabs as $key => $tab)

            <div class="accordion-item">

                <h2 class="accordion-header">

                    <button
                        class="accordion-button {{ $key != 0 ? 'collapsed' : '' }}"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapse{{ $key }}">

                        {{ $tab->tab_name }}

                    </button>

                </h2>

                <div
                    id="collapse{{ $key }}"
                    class="accordion-collapse collapse {{ $key == 0 ? 'show' : '' }}"
                    data-bs-parent="#mobileAccordion">

                    <div class="accordion-body">

                        <div id="mobileCarousel{{ $key }}"
                             class="carousel slide">

                            <div class="carousel-inner">

                                @foreach($slides[$tab->tab_name] ?? collect() as $slideKey => $slide)

                                <div class="carousel-item {{ $slideKey == 0 ? 'active' : '' }}">

                                    <img
                                        src="{{ asset($slide->image) }}"
                                        alt="{{ $slide->title }}"
                                        class="img-fluid square-image mb-3">

                                    <h4>{{ $slide->title }}</h4>

                                    <p>{{ $slide->description }}</p>

                                </div>

                                @endforeach

                            </div>

                            @if(($slides[$tab->tab_name] ?? collect())->count() > 1)

                            <button
                                class="carousel-control-prev"
                                type="button"
                                data-bs-target="#mobileCarousel{{ $key }}"
                                data-bs-slide="prev"
                                aria-label="Previous slide">

                                <span class="carousel-control-prev-icon"></span>

                            </button>

                            <button
                                class="carousel-control-next"
                                type="button"
                                data-bs-target="#mobileCarousel{{ $key }}"
                                data-bs-slide="next"
                                aria-label="Next slide">

                                <span class="carousel-control-next-icon"></span>

                            </button>

                            @endif

                        </div>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

    </div>

    <!-- DESKTOP VIEW -->

    <div class="d-none d-md-block">

        <div class="row">

            <div class="col-md-3">

                <div class="nav flex-column nav-pills">

                    @foreach($tabs as $key => $tab)

                    <button
                        class="nav-link mb-3 {{ $key == 0 ? 'active' : '' }}"
                        data-bs-toggle="pill"
                        data-bs-target="#tab{{ $key }}"
                        type="button">

                        {{ $tab->tab_name }}

                    </button>

                    @endforeach

                </div>

            </div>

            <div class="col-md-9">

                <div class="tab-content">

                    @foreach($tabs as $key => $tab)

                    <div
                        class="tab-pane fade {{ $key == 0 ? 'show active' : '' }}"
                        id="tab{{ $key }}">

                        <div id="mainCarousel{{ $key }}"
                             class="carousel slide">

                            <div class="carousel-inner">

                                @foreach($slides[$tab->tab_name] ?? collect() as $slideKey => $slide)

                                <div class="carousel-item {{ $slideKey == 0 ? 'active' : '' }}">

                                    <div class="row align-items-center slider-row">

                                        <div class="col-md-6">

                                            <div class="content-box">

                                                <h2>{{ $slide->title }}</h2>

                                                <p>{{ $slide->description }}</p>

                                            </div>

                                        </div>

                                        <div class="col-md-6 text-center">

                                            <img
                                                src="{{ asset($slide->image) }}"
                                                alt="{{ $slide->title }}"
                                                class="img-fluid square-image">

                                        </div>

                                    </div>

                                </div>

                                @endforeach

                            </div>

                            @if(($slides[$tab->tab_name] ?? collect())->count() > 1)

                            <button
                                class="carousel-control-prev"
                                type="button"
                                data-bs-target="#mainCarousel{{ $key }}"
                                data-bs-slide="prev"
                                aria-label="Previous slide">

                                <span class="carousel-control-prev-icon"></span>

                            </button>

                            <button
                                class="carousel-control-next"
                                type="button"
                                data-bs-target="#mainCarousel{{ $key }}"
                                data-bs-slide="next"
                                aria-label="Next slide">

                                <span class="carousel-control-next-icon"></span>

                            </button>

                            @endif

                        </div>

                    </div>

                    @endforeach

                </div>

            </div>

        </div>

    </div>

</div>

@endsection