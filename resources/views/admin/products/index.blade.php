@extends('admin.layout')

@component('admin.components.page.header')
@slot('title', trans('product::products.products'))
<li class="active">{{ trans('product::products.products') }}</li>
@endcomponent

@component('admin.components.page.index_table')
@slot('before')
    @hasAccess('admin.products.edit')
        @include('admin.products.partials.import')
    @endHasAccess
@endslot

@slot('buttons', ['create'])
@slot('resource', 'products')
@slot('name', trans('product::products.product'))

@slot('thead')
@include('admin.products.partials.thead', ['name' => 'products-index'])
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
            {data: 'sku', searchable: true},
            {data: 'serialnumber', searchable: true},
            {data: 'status', name: 'is_active', searchable: false},
            {data: 'created', name: 'created_at'},
        ],
    });
</script>
@endpush
