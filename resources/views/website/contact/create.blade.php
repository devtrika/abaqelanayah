@extends('website.layout')

@section('modern', true)
@section('title', trans('website.contact_title'))

@section('content')
    <div class="sf-container pb-4">
        @include('website.partials.page-head', ['title' => trans('website.contact_title')])

        <div class="sf-contact">
            <aside class="sf-contact__info">
                <p>{{ trans('website.contact_lead') }}</p>
                @if (setting('store_phone'))
                    <a href="tel:{{ setting('store_phone') }}" class="sf-contact__item"><i class="fa-solid fa-phone"></i><span dir="ltr">{{ setting('store_phone') }}</span></a>
                    <a href="https://wa.me/966{{ ltrim(preg_replace('/\D/', '', setting('store_phone')), '0') }}" target="_blank" rel="noopener" class="sf-contact__item"><i class="fa-brands fa-whatsapp"></i><span>{{ trans('website.whatsapp') }}</span></a>
                @endif
                @if (setting('store_email'))
                    <a href="mailto:{{ setting('store_email') }}" class="sf-contact__item"><i class="fa-regular fa-envelope"></i><span>{{ setting('store_email') }}</span></a>
                @endif
                @if (setting('storefront_address'))
                    <div class="sf-contact__item"><i class="fa-solid fa-location-dot"></i><span>{{ setting('storefront_address') }}</span></div>
                @endif
                @if (social_links()->isNotEmpty())
                    <div class="sf-social sf-social--dark mt-3">
                        @foreach (social_links() as $icon => $link)
                            @php($brand = preg_replace('/^.*la-|^.*fa-/', '', $icon))
                            <a href="{{ $link }}" target="_blank" rel="noopener" aria-label="{{ $brand }}"><i class="fa-brands fa-{{ $brand }}"></i></a>
                        @endforeach
                    </div>
                @endif
            </aside>

            <form method="POST" action="{{ route('contact.store') }}" class="sf-card-box" novalidate>
                @csrf
                @if (session('success'))
                    <div class="sf-alert sf-alert--success mb-3">{{ session('success') }}</div>
                @endif

                <div class="row g-3">
                    <div class="col-md-6">@include('website.auth.partials.input', ['name' => 'email', 'label' => trans('website.email'), 'type' => 'email', 'icon' => 'fa-envelope', 'value' => optional(auth()->user())->email, 'attrs' => 'required autocomplete=email dir=ltr'])</div>
                    <div class="col-md-6">@include('website.auth.partials.input', ['name' => 'phone', 'label' => trans('website.phone'), 'type' => 'tel', 'icon' => 'fa-phone', 'value' => optional(auth()->user())->phone, 'attrs' => 'required autocomplete=tel inputmode=numeric dir=ltr'])</div>
                    <div class="col-md-6">
                        <label class="sf-field" for="contact-type">
                            <span class="sf-field__label">{{ trans('website.contact_type') }}</span>
                            <select id="contact-type" name="type" class="form-select sf-select-lg">
                                @foreach (['inquiry', 'suggestion', 'complain'] as $type)
                                    <option value="{{ $type }}" @selected(old('type') === $type)>{{ trans('website.contact_' . $type) }}</option>
                                @endforeach
                            </select>
                        </label>
                    </div>
                    <div class="col-md-6">@include('website.auth.partials.input', ['name' => 'subject', 'label' => trans('website.subject'), 'icon' => 'fa-heading', 'attrs' => 'required'])</div>
                    <div class="col-12">
                        <label class="sf-field" for="contact-message">
                            <span class="sf-field__label">{{ trans('website.message') }}</span>
                            <textarea id="contact-message" name="message" rows="5" class="form-control @error('message') is-invalid @enderror">{{ old('message') }}</textarea>
                            @error('message')<span class="sf-option__error d-block">{{ $message }}</span>@enderror
                        </label>
                    </div>
                    <div class="col-12">
                        <div class="sf-captcha">
                            @captcha
                            <input type="text" name="captcha" class="form-control" placeholder="{{ trans('website.captcha_placeholder') }}" autocomplete="off">
                        </div>
                        @error('captcha')<span class="sf-option__error d-block">{{ $message }}</span>@enderror
                    </div>
                </div>

                <button type="submit" class="sf-btn sf-btn--dark mt-3"><i class="fa-regular fa-paper-plane"></i> {{ trans('website.send') }}</button>
            </form>
        </div>
    </div>
@endsection
