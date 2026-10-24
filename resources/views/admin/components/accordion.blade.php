{{-- Edit/create layout: section nav (side card on desktop, scrollable chips on phones),
     the tab panes, and a sticky save bar. Class names used by admin.js are kept. --}}
<div class="fx {{ count($groups) > 1 ? 'fx--grouped' : '' }}">
    <aside class="fx-nav">
        <div class="accordion-box fx-nav__inner" id="{{ $name }}">
            @foreach ($groups as $group => $options)
                <div class="fx-nav__group {{ $tabs->group($group)->hasError() ? 'has-error' : '' }}">
                    @if (count($groups) > 1)
                        <span class="fx-nav__title">{{ $options['title'] }}</span>
                    @endif

                    <ul class="accordion-tab nav nav-tabs">
                        {{ $tabs->group($group)->navs() }}
                    </ul>
                </div>
            @endforeach
        </div>
    </aside>

    <div class="fx-main">
        <div class="accordion-box-content">
            <div class="tab-content clearfix">
                {{ $contents }}
            </div>
        </div>

        <div class="fx-save">
            <span class="fx-save__wrap">
                <button type="submit" class="btn btn-primary fx-save__btn" data-loading>
                <i class="fa fa-check"></i> {{ trans('admin::admin.buttons.save') }}
            </button>
            </span>
        </div>
    </div>
</div>
