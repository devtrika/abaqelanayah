<span data-toggle="tooltip" title="{{ is_null($date) ? '' : $date->translatedFormat('j M Y') }}">
    {!! is_null($date) ? '&mdash;' : $date->diffForHumans() !!}
</span>
