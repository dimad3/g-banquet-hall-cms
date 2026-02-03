<div class="modal-header text-center" style="background: #1a3d5c; color: white;">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
            aria-hidden="true">&times;</span></button>
    <h4 class="modal-title" id="EditMenuModalLabel">Ēdienkartes rediģēšana!</h4>
</div>
<div class="modal-body">
    <form action="{{ route('admin.menus.update', [$menu]) }}" method="POST">
        @csrf
        @method('PUT')
        <b>Nosaukums LV:</b>
        <input type="text" name="title" class="form-control" value="{{ old('title', $menu->title) }}">
        <b>Nosaukums RU:</b>
        <input type="text" name="title_ru" class="form-control" value="{{ old('title_ru', $menu->title_ru) }}">
        <b>Nosaukums EN:</b>
        <input type="text" name="title_en" class="form-control" value="{{ old('title_en', $menu->title_en) }}">
        <b>Izvēlies kārtas Nr.:</b>
        <input type="number" name="order" class="form-control" value="{{ old('order', $menu->order) }}"
            min="0">
        <button type="submit" class="form-control btn btn-warning" style="margin-top: 10px;">Saglabāt</button>
    </form>
</div>
<div class="modal-footer" style="background: #1a3d5c;"></div>
