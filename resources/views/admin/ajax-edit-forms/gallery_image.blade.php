<div class="modal-header text-center" style="background: #1a3d5c; color: white;">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
            aria-hidden="true">&times;</span></button>
    {{-- <h4 class="modal-title" id="EditGalleryImgModalLabel">Mainīt attēlu</h4> --}}
    <h4 class="modal-title" id="EditGalleryImgModalLabel">Mainīt secību</h4>
</div>
<div class="modal-body">
    <form action="{{ route('admin.gallery.update', [$gallery]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div id="EditGalleryImgModalContents">
            {{-- <b class="text-center">Attēlam būt ieteicama 4:3 (standarts lielākajai daļai ierīču) attiecība!</b> --}}
            <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                {{-- <b>Izvēlies failu:</b>
                <input type="file" name="file" class="form-control"> --}}
                <b>Izvēlies kārtas Nr.:</b>
                <input type="number" name="order" class="form-control" value="{{ old('order', $gallery->order) }}"
                    min="0">
                <button type="submit" class="form-control btn btn-warning" style="margin-top: 10px;">Saglabāt</button>
            </form>
        </div>
    </form>
</div>
<div class="modal-footer" style="background: #1a3d5c;"></div>
