@extends('layouts.main')
@section('title')
    {{ txt('title_menu') }}
@endsection
@section('description')
    {{ txt('seo_description_menu') }}
@endsection
@section('keywords')
    {{ txt('seo_keywords_menu') }}
@endsection
@section('canonical')
    {{ txt('seo_canonical_menu') }}
@endsection
@section('content')
    <div class="container-fluid" style="padding-left: 0; padding-right: 0;">
        {{-- main photo --}}
        <div class="container-fluid" style="padding-left: 0; padding-right: 0; margin-top: -1px;">
            <img class="scrollReveal2" src="{{ asset('images/banketi-cenas.jpg') }}" style="width:100%;">
        </div>
        {{-- content --}}
        <div class="container">
            <div class="row" style="margin-top: 5px;">
                <div class="col-xs-12">
                    <h1 class="title1 scrollReveal1" style="text-align: center;">{{ txt('tmodel_menu_page_heading1') }}
                    </h1>
                    <hr class="hr1 scrollReveal2">
                </div>
            </div>
            <div class="row make-columns">
                @php
                    $i = 1;
                @endphp
                @foreach ($menus as $menu)
                    <div class="col-sm-6">
                        <div class="menu">
                            <span class="title2 menuTitle" style="font-size: 20px;"
                                data-target="#menu{{ $i }}" data-toggle="collapse" onclick="">
                                <a><i class="menuIcon fa fa-plus"></i>
                                    @if (checkLanguage() == 'lv')
                                        {{ $menu->title }}
                                    @elseif (checkLanguage() == 'ru')
                                        {{ $menu->title_ru }}
                                    @elseif (checkLanguage() == 'en')
                                        {{ $menu->title_en }}
                                    @endif
                                </a>
                            </span>
                            <div class="row menu-contents collapse" id="menu{{ $i }}">
                                <div class="col-xs-10 col-xs-offset-1" style="font-size: 16px;">
                                    @foreach ($menu->menuItems as $menuItem)
                                        <b>
                                            @if ($menuItem->image)
                                                <a class="img_icon" href="{{ asset('images/menu-items/' . $menuItem->image . '') }}">
                                                    <i class="fa fa-file-image-o"></i>
                                                </a>
                                            @endif

                                            @if (checkLanguage() == 'lv')
                                                {{ $menuItem->title }}
                                            @elseif (checkLanguage() == 'ru')
                                                {{ $menuItem->title_ru }}
                                            @elseif (checkLanguage() == 'en')
                                                {{ $menuItem->title_en }}
                                            @endif
                                        </b>
                                        <p>
                                            @if (checkLanguage() == 'lv')
                                                {{ $menuItem->description }}
                                            @elseif (checkLanguage() == 'ru')
                                                {{ $menuItem->description_ru }}
                                            @elseif (checkLanguage() == 'en')
                                                {{ $menuItem->description_en }}
                                            @endif
                                        </p>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    @if ($i % 2 == 0)
                        <div class="clearfix"></div>
                    @endif
                    @php
                        $i++;
                    @endphp
                @endforeach

            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // $( '.bgHeaderH2', $( this ) ).
        // $(function() {
        //   $('.img_icon').on('click', function() {
        //     $('.enlargeImageModalSource').attr('src', $(this).attr('src'));
        //     $('#enlargeImageModal').modal('show');
        //   });
        // });
        $(document).on("click", ".img_icon", function(e) {
            e.preventDefault();
            $('.enlargeImageModalSource').attr('src', $(this).attr('href'));
            $('#enlargeImageModal').modal('show');
        });
        $(document).on("click", ".menuTitle", function(e) {
            if ($(this).find('i').hasClass('fa-plus')) {
                $(this).find('i').removeClass('fa-plus').addClass('fa-minus');
            } else {
                $(this).find("i").removeClass('fa-minus').addClass('fa-plus');
            }
        });
    </script>
@endsection
