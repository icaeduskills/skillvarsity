<ul  @if(!empty($is_sub)) class="sub-menu" @endif>
    @foreach($items as $item)
        <li class="{{ trim(($item->children->count() ? 'menu-item-has-children ' : '') . ($item->custom_class ?? '')) }}" id="{{ $item->custom_id }}">
            <a href="{{ $item->url ? url($item->url) : 'javascript:void(0)' }}" target="{{ $item->target }}">
                @if($item->icon_class)
                    <i class="{{ $item->icon_class }}"></i>
                @endif
                {{ $item->title }}
            </a>
            @if($item->children->count())
                @include('components.menu', ['items' => $item->children, 'is_sub' => true])
            @endif
        </li>
    @endforeach
</ul>
