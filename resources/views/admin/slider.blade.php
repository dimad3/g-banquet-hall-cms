@extends('layouts.admin')
@section('title')
    Admin
@endsection
@section('content')
    <div class="container-fluid" style="padding-left: 0; padding-right: 0;">
        {{-- content --}}
        <div class="container" style="margin-top: 10px;">
            <div class="row">
                <div class="col-xs-12">
                    <button class="btn btn-primary" data-target="#AddSliderModal" data-toggle="modal">Pievienot Slaidu</button>
                </div>
            </div>

            <div class="row">
                @foreach ($images as $image)
                    <div class="col-sm-6" style="margin-top: 10px;">
                        <img src="{{ asset('images/slider') . '/' . $image->path }}" style="width: 100%;">
                        <b>Nr.: </b>{{ $image->order }} |

                        <!-- Form for Delete -->
                        <form action="{{ route('admin.slider.destroy', [$image]) }}" method="POST"
                            style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                style="color: red; background: none; border: none; padding: 0; cursor: pointer;"
                                onclick="return confirm('Are you sure you want to delete this item?');">
                                Dzēst
                            </button>
                        </form>
                    </div>
                @endforeach

            </div>
        </div>
    </div>
@endsection

@section('scripts')
@endsection
