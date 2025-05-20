{{ Form::text('name', trans('product::attributes.name'), $errors, $product, ['labelCol' => 2, 'required' => true]) }}
{{ Form::wysiwyg('description', trans('product::attributes.description'), $errors, $product, ['labelCol' => 2, 'required' => true]) }}
{{ Form::text('model', trans('admin::dashboard.model'), $errors, $product, ['labelCol' => 2]) }}
{{ Form::text('serialnumber', trans('admin::dashboard.serialnumber'), $errors, $product, ['labelCol' => 2]) }}
<?php $lang = Config::get('app.locale'); ?>
<div class="row">
    <div class="col-md-8">
        {{ Form::checkbox('is_bundle', trans('admin::admin.table.is_bundle'), trans('attribute::admin.table.yes'), $errors, $product,[ 'onchange' => 'changebundle()']) }}
        <div id='div_inmain' style="display: none">
            {{ Form::checkbox('inmain', trans('admin::admin.table.inmain'), trans('attribute::admin.table.yes'), $errors, $product) }}
            {{ Form::number('orderlist', trans('product::attributes.orderlist'), $errors, $product, ['min' => 0]) }}

        </div>
        <div id='div_notinmain' >
            {{ Form::checkbox('compare', trans('storefront::product.compare'), trans('attribute::admin.table.yes'),$errors, $product) }}
        </div>
        {{ Form::checkbox('banner', trans('storefront::product.banner'), trans('attribute::admin.table.yes'),$errors, $product) }}
        <!--{{ Form::select('brand_id', trans('product::attributes.brand_id'), $errors, $brands, $product) }}-->
        {{ Form::select('categories', trans('product::attributes.categories'), $errors, $categories, $product, ['class' => 'selectize prevent-creation', 'multiple' => true]) }}
        <!--{{ Form::select('tax_class_id', trans('product::attributes.tax_class_id'), $errors, $taxClasses, $product) }}-->
        {{ Form::select('tags', trans('product::attributes.tags'), $errors, $tags, $product, ['class' => 'selectize prevent-creation', 'multiple' => true]) }}
        {{ Form::checkbox('is_active', trans('product::attributes.is_active'), trans('product::products.form.enable_the_product'), $errors, $product) }}


    </div>
    <?php
    $arr = explode(' ', trim($product->name));
    $products = Modules\Product\Entities\Product::select([
                        'products.id As id',
                        'cs.name As name'
                    ])
                    ->join('product_translations AS cs', 'cs.product_id', '=', 'products.id')->
                    where('cs.locale', 'ar')->get();
    ?>
</div>
<div>
    <div  id="div_colors">
        <div class="row" >
            <?php $prdcolors = \Modules\Product\Entities\ProductColor::where('product_id', $product->id)->get(); ?>
            @foreach( $prdcolors as $prdc)
            <div class="col-md-8">
                <select name="products[]" class="form-control">
                    <option value="">{{trans('admin::dashboard.total_products').'_' . $arr[0]}}</option>
                    @foreach($products as $pr)
                    <option {{$pr["id"] == $prdc['other'] ?'selected' :''}} value="{{$pr['id']}}">{{$pr['name']}}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type='color' name='colors[]' class='colorpicker' value="{{$prdc['color']}}" />
            </div>
            @endforeach
            <div class="col-md-8">
                <select name="products[]" class="form-control">
                    <option value="">{{trans('admin::dashboard.total_products').'_' . $arr[0]}}</option>

                    @foreach($products as $pr)
                    <option  value="{{$pr['id']}}">{{$pr['name']}}</option>
                    @endforeach
                </select>        </div>
            <div class="col-md-2">
                <input type='color' name='colors[]' class='colorpicker' />
            </div>
        </div>
    </div>
</div>
<div class="row text-center" id="div_plus" >
    <div class="col-md-4"></div>

    <div class="col-md-1" style="cursor: pointer;"  onclick="adddiv()" style="font-size: 18px">+</div>

</div>
<div  id="div_hide" style="display: none;">
    <div class="row">
        <div class="col-md-8">
            <select name="products[]" class="form-control">
                <option value="">{{trans('admin::dashboard.total_products').'_' . $arr[0]}}</option>
                @foreach($products as $pr)
                <option  value="{{$pr['id']}}">{{$pr['name']}}</option>
                @endforeach
            </select>    </div>
        <div class="col-md-2">
            <input type='color' name='colors[]' class='colorpicker' />
        </div>
    </div>
</div>
@push('scripts')
<script>
    function adddiv() {
        document.getElementById("div_colors").insertAdjacentHTML('afterend', document.getElementById('div_hide').innerHTML);
    }

</script>
@endpush

