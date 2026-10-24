{{-- Breadcrumb + page title. $title, optional $parent [label, url]. --}}
<nav class="sf-breadcrumb" aria-label="breadcrumb">
    <ul>
        <li><a href="{{ route('home') }}">{{ trans('website.home') }}</a></li>
        @isset($parent)<li><a href="{{ $parent[1] }}">{{ $parent[0] }}</a></li>@endisset
        <li>{{ $title }}</li>
    </ul>
</nav>
<h1 class="sf-page-title">{{ $title }}</h1>
