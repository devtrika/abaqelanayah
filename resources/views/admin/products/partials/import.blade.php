{{-- Bulk create / update from an Excel sheet. See ProductImportController for the column map. --}}
@php($importResult = session('product_import'))

<div class="pi">
    <div class="pi__head" data-pi-toggle role="button" tabindex="0" aria-expanded="{{ $importResult || $errors->has('importproducts') ? 'true' : 'false' }}">
        <span class="pi__icon"><i class="fa fa-file-excel-o"></i></span>
        <div class="pi__title">
            <strong>{{ trans('product_import.title') }}</strong>
            <small>{{ trans('product_import.hint') }}</small>
        </div>
        <i class="fa fa-angle-down pi__chevron"></i>
    </div>

    <div class="pi__body" @unless ($importResult || $errors->has('importproducts')) hidden @endunless>
        @if ($importResult)
            <div class="pi-result">
                <strong class="pi-result__title">{{ trans('product_import.result_title') }}</strong>
                <div class="pi-result__stats">
                    <span class="pi-stat pi-stat--ok"><b>{{ $importResult['created'] }}</b> {{ trans('product_import.created') }}</span>
                    <span class="pi-stat pi-stat--info"><b>{{ $importResult['updated'] }}</b> {{ trans('product_import.updated') }}</span>
                    @if ($importResult['skipped'])
                        <span class="pi-stat"><b>{{ $importResult['skipped'] }}</b> {{ trans('product_import.skipped') }}</span>
                    @endif
                    @if (count($importResult['errors']))
                        <span class="pi-stat pi-stat--err"><b>{{ count($importResult['errors']) }}</b> {{ trans('product_import.failed') }}</span>
                    @endif
                </div>
                @if (count($importResult['errors']))
                    <ul class="pi-result__errors">
                        @foreach (array_slice($importResult['errors'], 0, 20) as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endif

        <div class="pi__grid">
            <form class="pi-form" action="{{ route('admin.products.import') }}" method="POST" enctype="multipart/form-data" data-pi-form>
                @csrf

                <label class="pi-drop" data-pi-drop>
                    <input type="file" name="importproducts" accept=".xlsx,.xls,.csv" required data-pi-input>
                    <i class="fa fa-cloud-upload"></i>
                    <strong data-pi-name>{{ trans('product_import.drop') }}</strong>
                    <small>{{ trans('product_import.types') }}</small>
                </label>

                @error('importproducts')
                    <p class="pi-error">{{ $message }}</p>
                @enderror

                <div class="pi-actions">
                    <button type="submit" class="btn btn-primary pi-submit" data-pi-submit disabled>
                        <i class="fa fa-upload"></i> {{ trans('product_import.submit') }}
                    </button>
                    <a href="{{ route('admin.products.import.template') }}" class="btn btn-default">
                        <i class="fa fa-download"></i> {{ trans('product_import.template') }}
                    </a>
                </div>

                <p class="pi-progress" data-pi-progress hidden><i class="fa fa-refresh fa-spin"></i> {{ trans('product_import.uploading') }}</p>
            </form>

            <div class="pi-guide">
                <strong>{{ trans('product_import.guide') }}</strong>
                <ol class="pi-columns">
                    @foreach (trans('product_import.columns') as $i => $column)
                        <li><code>{{ chr(65 + $i) }}</code> {{ $column }}</li>
                    @endforeach
                </ol>
                <ul class="pi-notes">
                    @foreach (trans('product_import.notes') as $note)
                        <li>{{ $note }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        (function ($) {
            var $box = $('.pi');
            var $input = $box.find('[data-pi-input]');
            var $drop = $box.find('[data-pi-drop]');
            var emptyLabel = $box.find('[data-pi-name]').text();

            $box.find('[data-pi-toggle]').on('click keydown', function (e) {
                if (e.type === 'keydown' && e.key !== 'Enter' && e.key !== ' ') return;
                e.preventDefault();
                var open = $box.find('.pi__body').prop('hidden');
                $box.find('.pi__body').prop('hidden', !open);
                $(this).attr('aria-expanded', open);
                $box.toggleClass('is-open', open);
            });

            $input.on('change', function () {
                var file = this.files[0];
                $box.find('[data-pi-name]').text(file ? file.name : emptyLabel);
                $drop.toggleClass('has-file', !!file);
                $box.find('[data-pi-submit]').prop('disabled', !file);
            });

            $drop.on('dragover dragenter', function (e) { e.preventDefault(); $drop.addClass('is-over'); })
                .on('dragleave drop', function () { $drop.removeClass('is-over'); })
                .on('drop', function (e) {
                    e.preventDefault();
                    var files = e.originalEvent.dataTransfer.files;
                    if (files.length) { $input[0].files = files; $input.trigger('change'); }
                });

            $box.find('[data-pi-form]').on('submit', function (e) {
                if (!confirm(@json(trans('product_import.confirm')))) {
                    e.preventDefault();
                    return;
                }
                $box.find('[data-pi-submit]').prop('disabled', true);
                $box.find('[data-pi-progress]').prop('hidden', false);
            });

            $box.toggleClass('is-open', !$box.find('.pi__body').prop('hidden'));
        })(jQuery);
    </script>
@endpush
