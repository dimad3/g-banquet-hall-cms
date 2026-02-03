<!-- INCLUDE FLASH -->
<div class="container-fluid" id="messages">
    <div class="row">
        {{-- MESAGES --}}
        {{-- success --}}
        @if (Session::has('success'))
            <div class="col-md-12">
                <div class="alert alert-success" style="margin-top: 10px;">
                    <strong>Success:</strong>
                    <ul>
                        <li>{{ Session::get('success') }}</li>
                    </ul>
                </div>
            </div>
        @endif

        @if (session()->has('error') && ! session()->has('suppress_flash'))
            @if (session()->has('error'))
                <div class="col-md-12">
                    <div class="alert alert-danger" style="margin-top: 10px;">
                        <strong>Error:</strong>
                        <ul>
                            <li>{{ Session::get('error') }}</li>
                        </ul>
                    </div>
                </div>
            @endif

            @if (count($errors) > 0)
                <div class="col-md-12">
                    <div class="alert alert-danger" style="margin-top: 10px;">
                        <strong>Error:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        @endif
    </div>
</div>
