<div id="pagination_total_and_search" class="clearfix">
    @if ($items->hasPages())
        <div id="pagination" class="pull-left">
            {{ $items->links('vendor.pagination.default', ['class' => 'pagination-no-margin']) }}
        </div>
        <div id="total_and_search" class="pull-right">
            <span class="text-muted" style="margin-right: 10px;">Total: {{ $itemsCount }}</span>
            <button type="submit" class="btn btn-primary" style="margin-right: 10px;">Search</button>
            <a href="{{ $route }}" class="btn btn-default">Clear</a>
        </div>
    @else
        <div id="total_and_search" class="pull-right">
            <span class="text-muted" style="margin-right: 10px;">Total: {{ $itemsCount }}</span>
            <button type="submit" class="btn btn-primary" style="margin-right: 10px;">Search</button>
            <a href="{{ $route }}" class="btn btn-default">Clear</a>
        </div>
    @endif
</div>
