<a
    href="{{ $banner->call_to_action_url ?: '#' }}"
    class="sf-banner"
    @if ($banner->open_in_new_window) target="_blank" rel="noopener" @endif
>
    <img src="{{ $banner->image->path }}" alt="" loading="lazy">
</a>
