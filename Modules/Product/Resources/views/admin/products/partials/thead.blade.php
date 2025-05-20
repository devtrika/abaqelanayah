<tr>
    @include('admin::partials.table.select_all')

    <th>{{ trans('product::products.table.thumbnail') }}</th>
    <th>{{ trans('product::products.table.name') }}</th>
    <th>{{ trans('product::products.table.price') }}</th>
    <th>{{ trans('admin::admin.table.is_bundle') }}</th>
    <th>{{ trans('admin::dashboard.model') }}</th>
    <th>{{ trans('admin::dashboard.serialnumber') }}</th>
    <th>{{ trans('admin::admin.table.inmain') }}</th>
    <th>{{ trans('admin::admin.table.status') }}</th>
    <th data-sort>{{ trans('admin::admin.table.created') }}</th>
</tr>
