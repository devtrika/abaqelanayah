<div class="row">
    <div class="col-md-8">
        {{ Form::checkbox('knet_enabled', trans('setting::attributes.knet'), trans('setting::settings.form.knet'), $errors, $settings) }}
        {{ Form::text('translatable[knet_user]', trans('setting::attributes.translatable.knet_user'), $errors, $settings, ['required' => true]) }}
        {{ Form::text('translatable[knet_pass]', trans('setting::attributes.translatable.knet_pass'), $errors, $settings, ['required' => true]) }}
    </div>
</div>
