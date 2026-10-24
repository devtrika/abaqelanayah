{{ Form::text('name', trans('product::attributes.name'), $errors, $product, ['labelCol' => 2, 'required' => true]) }}
{{ Form::wysiwyg('description', trans('product::attributes.description'), $errors, $product, ['labelCol' => 2, 'required' => true]) }}
{{ Form::text('model', trans('admin::dashboard.model'), $errors, $product, ['labelCol' => 2]) }}
{{ Form::text('serialnumber', trans('admin::dashboard.serialnumber'), $errors, $product, ['labelCol' => 2]) }}
<?php $lang = Config::get('app.locale'); ?>
<div class="row">
    <div class="col-md-8">
        <!--        {{ Form::checkbox('is_bundle', trans('admin::admin.table.is_bundle'), trans('attribute::admin.table.yes'), $errors, $product,[ 'onchange' => 'changebundle()']) }}
                <div id='div_inmain' style="display: none">
                    {{ Form::checkbox('inmain', trans('admin::admin.table.inmain'), trans('attribute::admin.table.yes'), $errors, $product) }}
                    {{ Form::number('orderlist', trans('product::attributes.orderlist'), $errors, $product, ['min' => 0]) }}
                </div>-->
        <!--        <div id='div_notinmain' >
                </div>-->
        <!--{{ Form::checkbox('compare', trans('storefront::product.compare'), trans('attribute::admin.table.yes'),$errors, $product) }}-->
        <!--{{ Form::checkbox('banner', trans('storefront::product.banner'), trans('attribute::admin.table.yes'),$errors, $product) }}-->
        {{ Form::select('brand_id', trans('product::attributes.brand_id'), $errors, $brands, $product) }}
        {{ Form::select('categories', trans('product::attributes.categories'), $errors, $categories, $product, ['class' => 'selectize prevent-creation', 'multiple' => true]) }}
        {{ Form::select('tax_class_id', trans('product::attributes.tax_class_id'), $errors, $taxClasses, $product) }}
        {{ Form::select('tags', trans('product::attributes.tags'), $errors, $tags, $product, ['class' => 'selectize prevent-creation', 'multiple' => true]) }}
        {{ Form::checkbox('is_active', trans('product::attributes.is_active'), trans('product::products.form.enable_the_product'), $errors, $product) }}
    </div>

</div>



@push('scripts')

@endpush

