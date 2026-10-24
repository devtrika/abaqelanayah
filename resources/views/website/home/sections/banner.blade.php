@php
    // Name the link after the category it points to (the banner image has no text alternative).
    $bannerUrl = $banner->call_to_action_url ?: '#';
    $bannerLabel = null;

    if (preg_match('~/categories/([^/?#]+)~', $bannerUrl, $match)) {
        $bannerLabel = optional(\App\Models\Category::where('slug', urldecode($match[1]))->first())->name;
    }

    $bannerLabel = $bannerLabel ?: trans('website.banner');
    $bannerSize = image_size($banner->image);
@endphp
<a
    href="{{ $bannerUrl }}"
    class="sf-banner"
    aria-label="{{ $bannerLabel }}"
    @if ($banner->open_in_new_window) target="_blank" rel="noopener" @endif
>
    <img
        src="{{ $banner->image->path }}"
        alt="{{ $bannerLabel }}"
        @if ($bannerSize) width="{{ $bannerSize[0] }}" height="{{ $bannerSize[1] }}" @endif
        loading="lazy"
        decoding="async"
    >
</a>
