@extends('admin::layout')

@component('admin::components.page.header')
    @slot('title', trans('product::products.products'))
    <li class="active">{{ trans('product::products.products') }}</li>
@endcomponent


@component('admin::components.page.index_table')
<form method="POST" action="" class="form-horizontal" id="product-edit-form" novalidate>
    {{ csrf_field() }}
    {{ method_field('put') }}
<input type="file" name="file" class="form-control" required>
        <button type="submit" class="btn btn-warning">
            {{ __('تحديث جماعي') }}
        </button>
</form>

 <form method="POST" action="" class="form-horizontal" id="product-edit-form" novalidate>
    {{ csrf_field() }}
    {{ method_field('put') }}
<input type="file" name="file" class="form-control" required>
        <button type="submit" class="btn btn-warning">
            {{ __('تحديث جماعي') }}
        </button>
</form>
    @slot('buttons', ['create'])
    @slot('resource', 'products')
    @slot('name', trans('product::products.product'))

    @slot('thead')
        @include('product::admin.products.partials.thead', ['name' => 'products-index'])
    @endslot
@endcomponent

@push('scripts')
<script>
    new DataTable('#products-table .table', {
        columns: [
            {data: 'checkbox', orderable: false, searchable: false, width: '3%'},
            {data: 'thumbnail', orderable: false, searchable: false, width: '10%'},
            {data: 'name', name: 'translations.name', orderable: false, defaultContent: ''},
            {data: 'price', searchable: false},
            {data: 'model', searchable: false},
            {data: 'serialnumber', searchable: false},
            {data: 'status', name: 'is_active', searchable: false},
            {data: 'created', name: 'created_at'},
        ],
    });
</script>
@endpush
