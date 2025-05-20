<div class="row">
    <div class="col-md-8">
        {{ Form::number('price', trans('product::attributes.price'), $errors, $product, ['min' => 0, 'required' => true,'onkeyup'=>'keyupfun()']) }}
        {{ Form::number('special_price', trans('product::attributes.special_price'), $errors, $product, ['min' => 0, 'required' => true,'onkeyup'=>'changebrandprices()']) }}
        <!--{{ Form::select('special_price_type', trans('product::attributes.special_price_type'), $errors, trans('product::products.form.price_types'), $product) }}-->
        <!--        {{ Form::text('special_price_start', trans('product::attributes.special_price_start'), $errors, $product, ['class' => 'datetime-picker']) }}
                {{ Form::text('special_price_end', trans('product::attributes.special_price_end'), $errors, $product, ['class' => 'datetime-picker']) }}-->
        <input type="hidden" id="oldspecialprice"  >
    </div></div>
<div class="row">
    <?php $srcs = \Modules\Brand\Entities\Brand::get(); ?>
    @foreach($srcs as $src)
    <?php $brandprdprice = \Modules\Brand\Entities\BrandPrice::where('prod_id', $product['id'])->where('brand_id', $src['id'])->first();
    ?>
    <div class="col-md-8">    
        <select name="productbrands[]" class="form-control">
            <!--<option value="">{{trans('brand::brands.brands')}}</option>-->
            <option value="{{$src['id']}}">{{$src['name']}}</option>
        </select> 
    </div>
    <div class="col-md-4">    
        <input type="number" min="0" name="productbrandsprices[]" required="true" class="form-control" placeholder="{{trans('product::attributes.price')}}"  value="{{$brandprdprice['price']}}">
    </div>

    @endforeach

</div>

@push('scripts')
<script>
    function changebrandprices() {
        var elms = document.getElementsByName('productbrandsprices[]');
        var special_price = document.getElementById('special_price').value;
        var oldspecial_price =document.getElementById('oldspecialprice').value
        for (var i = 0; i < elms.length; i++) {
            if (!elms[i].value || elms[i].value == oldspecial_price)
                elms[i].value = special_price;
        }
        document.getElementById('oldspecialprice').value =special_price;
    }

</script>
@endpush

