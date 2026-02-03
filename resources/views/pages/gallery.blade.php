@extends('layouts.main')
@section('title'){{txt('title_gallery')}}@endsection
@section('description'){{txt('seo_description_gallery')}}@endsection
@section('keywords'){{txt('seo_keywords_gallery')}}@endsection
@section('canonical'){{txt('seo_canonical_gallery')}}@endsection
@section('content')
    <div class="container-fluid" style="padding-left: 0; padding-right: 0;">
        {{-- content --}}
        <div class="container">
        	<div class="row" style="margin-top: 40px;">
        		<div class="col-xs-12"><h2 class="title1 scrollReveal1 text-center">{{ txt('tmodel_gallery_page_heading1') }}</h2></div>
        	</div>
            <div class="row gallery">
              @foreach ($images as $image)
                <div class="col-sm-2 col-xs-4" style="margin-top: 10px;">
                  <img class="scrollReveal2 gallery_img" src="{{ asset('images/gallery/thumbnail_'.$image->path.'') }}" href="{{ asset('images/gallery/'.$image->path.'') }}" style="width: 100%;">
                </div>
              @endforeach
            </div>
        </div>
    </div>
@endsection

@section('scripts')
  <script>
    $(document).on("click", ".gallery_img", function(e) {
      e.preventDefault();
      var loadingGif = "{{ asset('images/loading.gif') }}";
      var imgHref = $(this).attr('href');
      $('.enlargeImageModalSource').attr('src', '');
      // $('.enlargeImageModalSource').attr('src', 'http://placehold.it/400x240?text=Loading...');
      $('.enlargeImageModalSource').attr('style', 'width: 100px; margin: 0 auto; display: block;');
      $('.enlargeImageModalSource').attr('src', loadingGif);
      $('.enlargeImageModalSource').attr('src', imgHref);
      $('.enlargeImageModalSource').attr('style', 'width: 100%; margin: 0 auto; display: block;');
      $('#enlargeImageModal').modal('show');
    });
  </script>
@endsection
