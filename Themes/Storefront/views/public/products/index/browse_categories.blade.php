<ul class="list-inline browse-categories">

    @foreach ($categories as $category)
    <li :class="{ active: queryParams.category === '{{ $category->slug }}' }">
        <a
            href="{{ route('categories.products.index', ['category' => $category->slug]) }}"
            @click.prevent="changeCategory({{ $category }})"
            >
            {{ $category->name }}
        </a>

        @if ($category->items->isNotEmpty())
        @include('public.products.index.browse_sub_categories', ['subCategories' => $category->items])
        @endif
    </li>
    @endforeach
    <?php
    $categories->with('translations')->get();

    $categoriesArray = $categories->map(function ($category) {
                return [
            'id' => $category->id,
            'slug' => $category->slug,
            'name' => optional($category->translate('ar'))->name, // ترجمة بالعربي
            'name_en' => optional($category->translate('en'))->name, // ترجمة بالإنجليزي
                ];
            })->toArray();
            dd($categoriesArray);
    ?>
</ul>
