@extends('admin::layout')

@component('admin::components.page.header')
    @slot('title', trans('product::products.products'))
    <li class="active">{{ trans('product::products.products') }}</li>
@endcomponent

@component('admin::components.page.index_table')
<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm border">
            <div class="card-body">
                <h5 class="card-title">{{ __('رفع منتجات جديدة (Bulk Create)') }}</h5>
                <form id="create-form" action="{{ url('importbulkproducts') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-2">
                        <input type="file" name="importproducts" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-warning w-100">
                        {{ __('رفع المنتجات') }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card shadow-sm border">
            <div class="card-body">
                <h5 class="card-title">{{ __('تحديث المنتجات (Bulk Update)') }}</h5>
                <form id="update-form" action="{{ url('updatesbulkproducts') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-2">
                        <input type="file" name="updateproducts" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-warning w-100">
                        {{ __('تحديث المنتجات') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@slot('buttons', ['create'])
@slot('resource', 'products')
@slot('name', trans('product::products.product'))

@slot('thead')
    @include('product::admin.products.partials.thead', ['name' => 'products-index'])
@endslot
@endcomponent

@push('scripts')
<script>
    // تأكيد قبل رفع المنتجات
    document.getElementById('create-form').addEventListener('submit', function (e) {
        if (!confirm('هل أنت متأكد أنك تريد رفع منتجات جديدة؟ سيتم إضافتها للنظام.')) {
            e.preventDefault();
        }
    });

    // تأكيد قبل تحديث المنتجات
    document.getElementById('update-form').addEventListener('submit', function (e) {
        if (!confirm('هل أنت متأكد أنك تريد تحديث المنتجات؟ قد يتم تعديل البيانات الموجودة.')) {
            e.preventDefault();
        }
    });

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
