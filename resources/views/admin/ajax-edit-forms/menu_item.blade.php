<div class="modal-header text-center" style="background: #1a3d5c; color: white;">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
            aria-hidden="true">&times;</span></button>
    <h4 class="modal-title" id="AddMenuItemModalLabel">Ēdiena rediģēšana!</h4>
</div>
<div class="modal-body">
    <div id="AddMenuItemModalContents">
        <form action="{{ route('admin.menu-items.update', [$menuItem]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') <!-- Use PUT method for updating -->
            <b>Izvēlies Ēdienkarti:</b>
            <select name="menu_id" class="form-control">
                <option value=""></option>
                @foreach (\App\Models\Menu::orderBy('order')->get() as $menu)
                    <option value="{{ $menu->id }}"
                        {{ old('menu_id', $menuItem->menu_id) == $menu->id ? 'selected' : '' }}>
                        {{ $menu->title }}
                    </option>
                @endforeach
            </select>
            <b>Ievadi ēdiena nosaukumu LV:</b>
            <input type="text" name="title" class="form-control" value="{{ old('title', $menuItem->title) }}">
            <b>Ievadi ēdiena nosaukumu RU:</b>
            <input type="text" name="title_ru" class="form-control"
                value="{{ old('title_ru', $menuItem->title_ru) }}">
            <b>Ievadi ēdiena nosaukumu EN:</b>
            <input type="text" name="title_en" class="form-control"
                value="{{ old('title_en', $menuItem->title_en) }}">
            <b>Izvēlies attēlu (450x450 px vai 1:1 attiecība):</b>
            <input type="file" name="file" class="form-control">
            <b>Apraksti ēdienu LV:</b>
            <textarea name="description" class="form-control" style="max-width: 100%;">{{ old('description', $menuItem->description) }}</textarea>
            <b>Apraksti ēdienu RU:</b>
            <textarea name="description_ru" class="form-control" style="max-width: 100%;">{{ old('description_ru', $menuItem->description_ru) }}</textarea>
            <b>Apraksti ēdienu EN:</b>
            <textarea name="description_en" class="form-control" style="max-width: 100%;">{{ old('description_en', $menuItem->description_en) }}</textarea>
            <b>Izvēlies kārtas Nr.:</b>
            <input type="number" name="order" value="{{ old('order', $menuItem->order) }}" class="form-control"
                min="0">
            <button type="submit" class="form-control btn btn-warning" style="margin-top: 10px;">Saglabāt</button>
        </form>
    </div>
</div>
<div class="modal-footer" style="background: #1a3d5c;"></div>
