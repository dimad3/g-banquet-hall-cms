<!-- INCLUDE NAVIGATION -->
@php
    $currentRoute = Route::currentRouteName();
@endphp

<ul class="nav nav-tabs">
    <li class="{{ $currentRoute == 'home' ? 'active' : '' }}">
        <a href="{{ route('home') }}">Home</a>
    </li>
    <li class="{{ $currentRoute == 'admin.home' ? 'active' : '' }}">
        <a href="{{ route('admin.home') }}">Dashboard</a>
    </li>
    <li class="{{ $currentRoute == 'admin.slider.index' ? 'active' : '' }}">
        <a href="{{ route('admin.slider.index') }}">Slider</a>
    </li>
    <li class="{{ $currentRoute == 'admin.menus.index' ? 'active' : '' }}">
        <a href="{{ route('admin.menus.index') }}">Menus</a>
    </li>
    <li class="{{ $currentRoute == 'admin.gallery.index' ? 'active' : '' }}">
        <a href="{{ route('admin.gallery.index') }}">Gallery</a>
    </li>
    <li class="{{ $currentRoute == 'admin.translations.index' ? 'active' : '' }}">
        <a href="{{ route('admin.translations.index') }}">Translations</a>
    </li>
    <li class="{{ $currentRoute == 'admin.users.index' ? 'active' : '' }}">
        <a href="{{ route('admin.users.index') }}">Users</a>
    </li>
    <li>
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn btn-link">Log out</button>
        </form>
    </li>
</ul>
