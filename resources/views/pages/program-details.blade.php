@extends('layouts.app')

@section('title', $program->title . ' | FITCOACH')

@section('content')

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            FIT<span>COACH</span>
        </a>

        <a href="{{ url('/') }}#programs" class="btn btn-outline-light">
            Back to Programs
        </a>
    </div>
</nav>

<section class="program-details-section">
    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <div class="program-details-image">
                    @if($program->image)
                        <img
                            src="{{ asset('storage/' . $program->image) }}"
                            alt="{{ $program->title }}"
                        >
                    @else
                        <img
                            src="https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?w=1000"
                            alt="{{ $program->title }}"
                        >
                    @endif
                </div>
            </div>

            <div class="col-lg-6">

                <p class="section-subtitle">FITNESS PROGRAM</p>

                <h1 class="section-title">
                    {{ $program->title }}
                </h1>

                <p class="program-details-description">
                    {{ $program->description }}
                </p>

                <h2 class="program-details-price">
                    {{ $program->price !== null ? '$' . number_format($program->price, 2) : 'Free' }}
                </h2>

                <a
                    href="https://wa.me/201208593923"
                    target="_blank"
                    class="btn btn-orange mt-3"
                >
                    Contact Me About This Program
                </a>

            </div>

        </div>

    </div>
</section>

@endsection