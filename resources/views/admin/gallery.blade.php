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
                    <button class="btn btn-primary" data-target="#AddGalleryImgModal" data-toggle="modal">Pievienot
                        attēlu</button>
                </div>
            </div>

            <div class="row">
                @foreach ($images as $image)
                    <div class="col-sm-2 col-xs-4" style="margin-top:10px;">
                        <img class="scrollReveal2" src="{{ asset('images/gallery/thumbnail_' . $image->path . '') }}"
                            style="width:100%;">

                        Nr.: <b>{{ $image->order }}</b> |
                        <a href="#" class="editGalleryImg" style="color:blue;" data-id="{{ $image->id }}"
                            data-toggle="modal" data-target="#EditGalleryImgModal">
                            Rediģēt
                        </a> |

                        <!-- Form for Delete -->
                        <form action="{{ route('admin.gallery.destroy', [$image]) }}" method="POST"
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
    <script>
        $(document).on('click', '.editGalleryImg', function() {
            var imageId = $(this).data('id');
            $.ajax({
                url: '/admin/gallery/' + imageId + '/edit', // Endpoint to fetch modal content
                method: 'GET',
                success: function(data) {
                    $('#EditGalleryImgModal .modal-content').html(data); // Populate modal with response
                },
                error: function() {
                    alert('Failed to load data.');
                }
            });
        });
    </script>
@endsection
