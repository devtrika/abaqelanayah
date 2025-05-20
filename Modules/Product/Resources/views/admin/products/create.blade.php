@extends('admin::layout')

@component('admin::components.page.header')
@slot('title', trans('admin::resource.create', ['resource' => trans('product::products.product')]))

<li><a href="{{ route('admin.products.index') }}">{{ trans('product::products.products') }}</a></li>
<li class="active">{{ trans('admin::resource.create', ['resource' => trans('product::products.product')]) }}</li>
@endcomponent

@section('content')
<form method="POST" action="{{ route('admin.products.store') }}" class="form-horizontal" id="product-create-form" novalidate>
    {{ csrf_field() }}

    {!! $tabs->render(compact('product')) !!}
</form>
@endsection

@include('product::admin.products.partials.shortcuts')

@push('scripts')
<script>
    $(document).ready(function () {
        document.getElementById("div_plus").style.display = 'none';
        document.getElementById("div_colors").style.display = 'none';
    });
    function keyupfun() {
        document.getElementById("special_price").value = document.getElementsByName('price')[0].value;
    }
    function changebundle() {
        document.getElementById("div_inmain").style.display = 'none';
        document.getElementById("div_notinmain").style.display = 'block';
        if (document.getElementById("is_bundle").checked) {
            document.getElementById("div_inmain").style.display = 'block';
            document.getElementById("div_notinmain").style.display = 'none';

        }
    }
</script>
@endpush

