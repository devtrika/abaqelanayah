{{-- Star rating, $value from 0 to 5. --}}
<span class="sf-stars" aria-label="{{ $value }} / 5">
    @for ($i = 1; $i <= 5; $i++)
        @if ($value >= $i)
            <i class="fa-solid fa-star"></i>
        @elseif ($value >= $i - 0.5)
            <i class="fa-solid fa-star-half-stroke"></i>
        @else
            <i class="fa-regular fa-star"></i>
        @endif
    @endfor
</span>
