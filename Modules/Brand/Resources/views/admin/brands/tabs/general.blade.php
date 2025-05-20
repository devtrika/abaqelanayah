<div class="row">
    <div class="col-md-8">
        {{ Form::text('name', trans('brand::attributes.name'), $errors, $brand, ['required' => true]) }}
        {{ Form::text('students_number', trans('user::auth.brandstudentnumber'), $errors, $brand, ['required' => true]) }}
        {{ Form::text('devices_number', trans('user::auth.devicesnumber'), $errors, $brand, ['required' => true]) }}
        {{ Form::text('email', trans('user::auth.brandemall'), $errors, $brand, ['required' => true]) }}
        <?php
        $cities = Modules\Page\Entities\City::join('city_translations', 'city_translations.city_id', '=', 'cities.id')->pluck('city_translations.name', 'cities.id')->toArray();
        ?>
        {{ Form::select('city', trans('checkout::attributes.billing.city'), $errors, $cities, $brand, ['class' => 'selectize prevent-creation']) }}
        {{ Form::text('more_details', trans('user::auth.othernotes') ,$errors, $brand, []) }}
        {{ Form::checkbox('is_active', trans('brand::attributes.is_active'), trans('brand::brands.form.enable_the_brand'), $errors, $brand) }}
    </div>
</div>
