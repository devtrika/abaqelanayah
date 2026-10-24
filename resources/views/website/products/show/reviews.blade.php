<div class="sf-reviews">
    <div class="sf-reviews__list">
        @forelse ($reviews as $item)
            <article class="sf-review">
                <div class="sf-review__head">
                    <strong>{{ $item->reviewer_name }}</strong>
                    @include('website.partials.stars', ['value' => $item->rating])
                </div>
                <p>{{ $item->comment }}</p>
                <time>{{ $item->created_at_formatted }}</time>
            </article>
        @empty
            <div class="sf-empty py-4">
                <i class="fa-regular fa-comments"></i>
                <p>{{ trans('website.no_reviews') }}</p>
            </div>
        @endforelse
    </div>

    <form class="sf-reviews__form" data-review-form action="{{ route('products.reviews.store', $product->id) }}" novalidate>
        <h3>{{ trans('website.write_review') }}</h3>

        <div class="sf-field">
            <span class="sf-field__label">{{ trans('website.your_rating') }} <span class="text-danger">*</span></span>
            <div class="sf-rating-input">
                @for ($i = 5; $i >= 1; $i--)
                    <input type="radio" name="rating" id="sf-rate-{{ $i }}" value="{{ $i }}">
                    <label for="sf-rate-{{ $i }}" aria-label="{{ $i }}"><i class="fa-solid fa-star"></i></label>
                @endfor
            </div>
            <div class="sf-option__error" data-error-for="rating" hidden></div>
        </div>

        <label class="sf-field">
            <span class="sf-field__label">{{ trans('website.your_name') }} <span class="text-danger">*</span></span>
            <input type="text" name="reviewer_name" class="form-control" value="{{ auth()->check() ? auth()->user()->full_name : '' }}">
            <div class="sf-option__error" data-error-for="reviewer_name" hidden></div>
        </label>

        <label class="sf-field">
            <span class="sf-field__label">{{ trans('website.your_review') }} <span class="text-danger">*</span></span>
            <textarea name="comment" rows="4" class="form-control"></textarea>
            <div class="sf-option__error" data-error-for="comment" hidden></div>
        </label>

        <div class="sf-field sf-captcha">
            @captcha
            <input type="text" name="captcha" class="form-control" placeholder="{{ trans('storefront::layout.enter_captcha_code') }}" autocomplete="off">
            <div class="sf-option__error" data-error-for="captcha" hidden></div>
        </div>

        <button type="submit" class="sf-btn sf-btn--dark">{{ trans('website.submit_review') }}</button>
    </form>
</div>
