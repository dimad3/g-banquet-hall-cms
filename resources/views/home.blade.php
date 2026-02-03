@extends('layouts.main')
@section('title'){{txt('title_home')}}@endsection
@section('description'){{txt('seo_description_home')}}@endsection
@section('keywords'){{txt('seo_keywords_home')}}@endsection
@section('canonical'){{txt('seo_canonical_home')}}@endsection
@section('content')
    <div class="container-fluid" style="padding-left: 0; padding-right: 0;">

        <div id="myCarousel" class="carousel slide scrollReveal1" data-ride="carousel" style="margin-top: -1px;">
            <!-- Indicators -->
            <ol class="carousel-indicators">
              @php
                $counter = 0;
              @endphp
              @foreach ($images as $image)
                @if ($counter == 0)
                  <li data-target="#myCarousel" data-slide-to="{{ $counter }}" class="active"></li>
                @else
                  <li data-target="#myCarousel" data-slide-to="{{ $counter }}"></li>
                @endif
                @php
                  $counter++;
                @endphp
              @endforeach
            </ol>

            <!-- Wrapper for slides -->
            <div class="carousel-inner">
              @php
                $counter = 0;
              @endphp
              @foreach ($images as $image)
                @if ($counter == 0)
                  <div class="item active">
                    <img src="{{ asset('images/slider/'.$image->path.'') }}" style="width:100%;">
                  </div>
                @else
                  <div class="item">
                    <img src="{{ asset('images/slider/'.$image->path.'') }}" style="width:100%;">
                  </div>
                @endif
                @php
                  $counter++;
                @endphp
              @endforeach

            </div>

            <!-- Left and right controls -->
            <a class="left carousel-control" href="#myCarousel" data-slide="prev">
              <span class="glyphicon glyphicon-chevron-left"></span>
              <span class="sr-only">Previous</span>
            </a>
            <a class="right carousel-control" href="#myCarousel" data-slide="next">
              <span class="glyphicon glyphicon-chevron-right"></span>
              <span class="sr-only">Next</span>
            </a>
        </div>

        {{-- content --}}
        <div class="container">
            <div class="row" style="margin-top: 20px;">
                <div class="col-sm-12">
                    <h1 class="title1 scrollReveal1">{{ txt('tmodel_main_page_heading1') }}</h1>
                    <h2 class="title2 scrollReveal2" style="font-size: 20px;">
                        {{ txt('tmodel_main_page_heading2') }}</h2>
                    <hr class="hr1 scrollReveal2">
                    <p class="scrollReveal1" style="font-size: 16px; color: #777;">
                        @php
                            echo nl2br(txt('tmodel_main_page_content_textarea'));
                        @endphp
                    </p>
                    <h3 class="scrollReveal1" style="color: #777;">{{ txt('tmodel_main_page_heading3') }}</h3>
                </div>

                {{-- 2 images - was requested to remove these --}}
                {{-- <div class="col-sm-5">
                    <img class="scrollReveal1" src="http://placehold.it/400x180" style="width:100%;">
                    <img class="scrollReveal1" src="http://placehold.it/400x180" style="width:100%; margin-top: 20px;">
                </div> --}}
            </div>
        </div>
    </div>
@endsection

@section('scripts')

@endsection
