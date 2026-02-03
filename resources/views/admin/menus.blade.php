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
                    <button class="btn btn-primary" data-target="#AddMenuModal" data-toggle="modal">Pievienot
                        Ēdienkarti</button>
                    <button class="btn btn-primary" data-target="#AddMenuItemModal" data-toggle="modal">Pievienot
                        Ēdienu</button>
                </div>
            </div>

            <div class="row">
                @php
                    $counter = 1;
                @endphp
                @foreach ($menus as $menu)
                    <div class="col-sm-6">
                        <div class="menu"
                            style="border: 1px solid black; margin: 5px; border-radius: 5px; padding: 5px;">
                            <span>
                                <b>{{ $menu->title }}</b> Nr.:{{ $menu->order }} |
                                <a href="" class="editMenu" style="color:blue;" data-id="{{ $menu->id }}"
                                    data-toggle="modal" data-target="#EditMenuModal">
                                    Rediģēt
                                </a> |

                                <!-- Form for Delete -->
                                <form action="{{ route('admin.menus.destroy', [$menu]) }}" method="POST"
                                    style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        style="color: red; background: none; border: none; padding: 0; cursor: pointer;"
                                        onclick="return confirm('Are you sure you want to delete this item?');">
                                        Dzēst
                                    </button>
                                </form>
                            </span>

                            <div class="row menu-contents" id="menu{{ $counter }}">
                                <div class="col-xs-10 col-xs-offset-1">
                                    @foreach ($menu->menuItems as $menuItem)
                                        <b>{{ $menuItem->title }}</b> Nr.{{ $menuItem->order }} |
                                        <a href="" class="editMenuItem" style="color:blue;"
                                            data-id="{{ $menuItem->id }}" data-toggle="modal"
                                            data-target="#EditMenuItemModal">Rediģēt</a> |

                                        <!-- Form for Delete -->
                                        <form action="{{ route('admin.menu-items.destroy', [$menuItem]) }}" method="POST"
                                            style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                style="color: red; background: none; border: none; padding: 0; cursor: pointer;"
                                                onclick="return confirm('Are you sure you want to delete this item?');">
                                                Dzēst
                                            </button>
                                        </form>
                                        <p><?php echo nl2br($menuItem->description); ?></p>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    @php
                        $counter++;
                    @endphp
                @endforeach
            </div>

            <div class="row">
                <div class="col-xs-12">
                    <button class="btn btn-primary" data-target="#AddMenuModal" data-toggle="modal">Pievienot
                        Ēdienkarti</button>
                    <button class="btn btn-primary" data-target="#AddMenuItemModal" data-toggle="modal">Pievienot
                        Ēdienu</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).on('click', '.editMenu', function() {
            var menuId = $(this).data('id');
            $.ajax({
                url: '/admin/menus/' + menuId + '/edit', // Endpoint to fetch modal content
                method: 'GET',
                success: function(data) {
                    $('#EditMenuModal .modal-content').html(data); // Populate modal with response
                },
                error: function() {
                    alert('Failed to load data.');
                }
            });
        });

        $(document).on('click', '.editMenuItem', function() {
            var menuItemId = $(this).data('id');
            $.ajax({
                url: '/admin/menu-items/' + menuItemId + '/edit', // Endpoint to fetch modal content
                method: 'GET',
                success: function(data) {
                    $('#EditMenuItemModal .modal-content').html(data); // Populate modal with response
                },
                error: function() {
                    alert('Failed to load data.');
                }
            });
        });
    </script>
@endsection
