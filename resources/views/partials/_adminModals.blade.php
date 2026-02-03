{{-- SliderModal --}}
<div class="modal fade" id="AddSliderModal" tabindex="-1" role="dialog" aria-labelledby="AddSliderModalLabel"
    style="z-index: 5000 !important">
    <div class="modal-dialog" role="document" style="max-width: 500px; width: 100%;">
        <div class="modal-content">
            <div class="modal-header text-center" style="background: #1a3d5c; color: white;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="AddSliderModalLabel">Pievienot slaidu</h4>
            </div>
            <div class="modal-body">
                <div id="AddSliderModalContents">
                    <b class="text-center">Attēla izmēram ieteicams būt 950x365 px</b>
                    <form action="{{ route('admin.slider.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <b>Izvēlies failu:</b>
                        <input type="file" name="file" class="form-control">
                        <b>Izvēlies kārtas Nr.:</b>
                        <input type="number" name="order" value="0" class="form-control" min="0">
                        <button type="submit" class="form-control btn btn-warning"
                            style="margin-top: 10px;">Pievienot</button>
                    </form>
                </div>
            </div>
            <div class="modal-footer" style="background: #1a3d5c;"></div>
        </div>
    </div>
</div>

{{-- AddMenuModal --}}
<div class="modal fade" id="AddMenuModal" tabindex="-1" role="dialog" aria-labelledby="AddMenuModalLabel"
    style="z-index: 5000 !important">
    <div class="modal-dialog" role="document" style="max-width: 500px; width: 100%;">
        <div class="modal-content">
            <div class="modal-header text-center" style="background: #1a3d5c; color: white;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="AddMenuModalLabel">Pievienot ēdienkarti!</h4>
            </div>
            <div class="modal-body">
                <div id="AddMenuModalContents">
                    <form action="{{ route('admin.menus.store') }}" method="POST">
                        @csrf
                        <b>Nosaukums LV:</b>
                        <input type="text" name="title" class="form-control">
                        <b>Nosaukums RU:</b>
                        <input type="text" name="title_ru" class="form-control">
                        <b>Nosaukums EN:</b>
                        <input type="text" name="title_en" class="form-control">
                        <b>Izvēlies kārtas Nr.:</b>
                        <input type="number" name="order" value="0" class="form-control" min="0">
                        <button type="submit" class="form-control btn btn-warning"
                            style="margin-top: 10px;">Saglabāt</button>
                    </form>
                </div>
            </div>
            <div class="modal-footer" style="background: #1a3d5c;"></div>
        </div>
    </div>
</div>

{{-- EditMenuModal --}}
<div class="modal fade" id="EditMenuModal" tabindex="-1" role="dialog" aria-labelledby="EditMenuModalLabel"
    style="z-index: 5000 !important">
    <div class="modal-dialog" role="document" style="max-width: 500px; width: 100%;">
        <div class="modal-content">
            <!-- Content will be loaded dynamically via AJAX -->
        </div>
    </div>
</div>

{{-- AddMenuItemModal --}}
<div class="modal fade" id="AddMenuItemModal" tabindex="-1" role="dialog" aria-labelledby="AddMenuItemModalLabel"
    style="z-index: 5000 !important">
    <div class="modal-dialog" role="document" style="max-width: 500px; width: 100%;">
        <div class="modal-content">
            <div class="modal-header text-center" style="background: #1a3d5c; color: white;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="AddMenuItemModalLabel">Pievienot ēdienu!</h4>
            </div>
            <div class="modal-body">
                <div id="AddMenuItemModalContents">
                    <form action="{{ route('admin.menu-items.store') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <b>Izvēlies Ēdienkarti:</b>
                        <select name="menu_id" class="form-control">
                            <option value=""></option>
                            @foreach (\App\Models\Menu::orderBy('order')->get() as $menu)
                                <option value="{{ $menu->id }}">{{ $menu->title }}</option>
                            @endforeach
                        </select>
                        <b>Ievadi ēdiena nosaukumu LV:</b>
                        <input type="text" name="title" class="form-control">
                        <b>Ievadi ēdiena nosaukumu RU:</b>
                        <input type="text" name="title_ru" class="form-control">
                        <b>Ievadi ēdiena nosaukumu EN:</b>
                        <input type="text" name="title_en" class="form-control">
                        <b>Izvēlies attēlu (450x450 px vai 1:1 attiecība):</b>
                        <input type="file" name="file" class="form-control">
                        <b>Apraksti ēdienu LV:</b>
                        <textarea name="description" class="form-control" style="max-width: 100%;"></textarea>
                        <b>Apraksti ēdienu RU:</b>
                        <textarea name="description_ru" class="form-control" style="max-width: 100%;"></textarea>
                        <b>Apraksti ēdienu EN:</b>
                        <textarea name="description_en" class="form-control" style="max-width: 100%;"></textarea>
                        <b>Izvēlies kārtas Nr.:</b>
                        <input type="number" name="order" value="0" class="form-control" min="0">
                        <button type="submit" class="form-control btn btn-warning"
                            style="margin-top: 10px;">Saglabāt</button>
                    </form>
                </div>
            </div>
            <div class="modal-footer" style="background: #1a3d5c;"></div>
        </div>
    </div>
</div>

{{-- EditMenuItemModal --}}
<div class="modal fade" id="EditMenuItemModal" tabindex="-1" role="dialog"
    aria-labelledby="EditMenuItemModalLabel" style="z-index: 5000 !important">
    <div class="modal-dialog" role="document" style="max-width: 500px; width: 100%;">
        <div class="modal-content">
            <!-- Content will be loaded dynamically via AJAX -->
        </div>
    </div>
</div>

{{-- AddGalleryImgModal --}}
<div class="modal fade" id="AddGalleryImgModal" tabindex="-1" role="dialog"
    aria-labelledby="AddGalleryImgModalLabel" style="z-index: 5000 !important">
    <div class="modal-dialog" role="document" style="max-width: 500px; width: 100%;">
        <div class="modal-content">
            <div class="modal-header text-center" style="background: #1a3d5c; color: white;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="AddGalleryImgModalLabel">Pievienot attēlu</h4>
            </div>
            <div class="modal-body">
                <div id="AddGalleryImgModalContents">
                    <b class="text-center">Attēlam būt ieteicama 4:3 (standarts lielākajai daļai ierīču) attiecība!</b>
                    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <b>Izvēlies failu:</b>
                        <input type="file" name="file" class="form-control">
                        <b>Izvēlies kārtas Nr.:</b>
                        <input type="number" name="order" value="0" class="form-control" min="0">
                        <button type="submit" class="form-control btn btn-warning"
                            style="margin-top: 10px;">Saglabāt</button>
                    </form>
                </div>
            </div>
            <div class="modal-footer" style="background: #1a3d5c;"></div>
        </div>
    </div>
</div>

{{-- EditGalleryImgModal --}}
<div class="modal fade" id="EditGalleryImgModal" tabindex="-1" role="dialog"
    aria-labelledby="EditGalleryImgModalLabel" style="z-index: 5000 !important">
    <div class="modal-dialog" role="document" style="max-width: 500px; width: 100%;">
        <div class="modal-content">
            <!-- Content will be loaded dynamically via AJAX -->
        </div>
    </div>
</div>
