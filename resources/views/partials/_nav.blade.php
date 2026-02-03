@php
    $currentRouteName = Route::currentRouteName(); // Get the current route name
@endphp

<div class="container-fluid" style="background: #2a2a2a; color: #ddd; font-size: 10pt; padding: 3px;">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                REZERVĀCIJA: +371 29613149
                <span class="social_sites pull-right">
                    <span class="language_snippet">
                        @foreach (LaravelLocalization::getLocalesOrder() as $localeCode => $properties)
                            <a rel="alternate" hreflang="{{ $localeCode }}"
                                style="text-transform: uppercase;  {{ getSetLanguage() == $localeCode ? 'font-weight: bold; color: #b0b519;' : '' }}"
                                href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">{{ $localeCode }}</a>
                            @if (!$loop->last)
                                /
                            @endif
                        @endforeach
                    </span>
                </span>
                <span class="pull-right">
                    {{-- <div class="fb-like" data-href="https://developers.facebook.com/docs/plugins/" data-layout="button" data-action="like" data-size="small" data-show-faces="false" data-share="true" style="margin-right: 10px;"></div>
          <div id="fb-root"></div> --}}
                </span>

            </div>
        </div>
    </div>
</div>

<nav class="customNavBar navbar navbar-inverse" {{-- data-spy="affix" data-offset-top="25" --}}>
    <div class="container">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                data-target="#navbarCollapseID" aria-expanded="false">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            {{-- <a class="navbar-brand" href="#"></a> logo, title, brand.... --}}
        </div>

        <div class="collapse navbar-collapse" id="navbarCollapseID">
            <ul class="nav navbar-nav navbar-right">
                <li class="{{ $currentRouteName == 'home' ? 'active' : '' }}"><a
                        href="{{ route('home') }}">{{ txt('nav_home_name') }}</a></li>
                <li class="{{ $currentRouteName == 'menus' ? 'active' : '' }}"><a
                        href="{{ route('menus') }}">{{ txt('nav_menu_name') }}</a></li>
                <li class="{{ $currentRouteName == 'gallery' ? 'active' : '' }}"><a
                        href="{{ route('gallery') }}">{{ txt('nav_gallery_name') }}</a></li>
                <li class="{{ $currentRouteName == 'contacts' ? 'active' : '' }}"><a
                        href="{{ route('contacts') }}">{{ txt('nav_contacts_name') }}</a></li>
            </ul>
        </div>
    </div>
</nav>
