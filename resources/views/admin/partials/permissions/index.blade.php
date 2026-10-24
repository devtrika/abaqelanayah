{{--
    Permissions editor (roles and users).

    Stored exactly as before in the entity's `permissions` JSON through Permission::prepare():
    "1" = allowed, "-1" = denied, "0" = not set. Roles use simple checkboxes (not set / allowed);
    users get "from role / allow / deny" so they can still override their role.
--}}
@php
    $isRole = $entity instanceof \App\Models\Role;
    // keys contain dots (admin.products), so read the whole array instead of dot lookups
    $groupNames = trans('permissions.groups');
    $current = old('permissions') ?: [];
    $valueOf = function ($key) use ($entity, $current) {
        if (array_key_exists($key, $current)) {
            return (int) $current[$key];
        }

        return is_null($entity) ? 0 : permission_value($entity->permissions ?: [], $key);
    };
@endphp

<div class="ad-perms" data-perms>
    <div class="ad-perms__bar">
        <p class="ad-perms__hint">{{ $isRole ? trans('permissions.hint') : trans('permissions.user_hint') }}</p>
        @if ($isRole)
            <div class="ad-perms__bulk">
                <button type="button" class="btn btn-default btn-sm" data-perms-all="1"><i class="fa fa-check-square-o"></i> {{ trans('permissions.select_all') }}</button>
                <button type="button" class="btn btn-default btn-sm" data-perms-all="0"><i class="fa fa-square-o"></i> {{ trans('permissions.clear_all') }}</button>
            </div>
        @endif
    </div>

    <div class="ad-perms__grid">
        @foreach ($permissions as $module => $modulePermissions)
            @foreach ($modulePermissions as $group => $actions)
                @php
                    [$groupLabel, $groupIcon] = $groupNames[$group] ?? [$module, 'fa-folder-o'];
                @endphp

                <div class="ad-perm-card" data-perm-group>
                    <div class="ad-perm-card__head">
                        <span class="ad-perm-card__icon"><i class="fa {{ $groupIcon }}"></i></span>
                        <strong>{{ $groupLabel }}</strong>
                        @if ($isRole)
                            <label class="ad-switch" title="{{ trans('permissions.full_access') }}">
                                <input type="checkbox" data-perm-full>
                                <span></span>
                                <small>{{ trans('permissions.full_access') }}</small>
                            </label>
                        @endif
                    </div>

                    <div class="ad-perm-card__actions">
                        @foreach ($actions as $action => $label)
                            @php
                                $key = "{$group}.{$action}";
                                $value = $valueOf($key);
                                $actionLabel = trans("permissions.actions.{$action}") !== "permissions.actions.{$action}" ? trans("permissions.actions.{$action}") : trans($label);
                            @endphp

                            @if ($isRole)
                                <label class="ad-perm-chip" title="{{ trans($label) }}">
                                    <input type="hidden" name="permissions[{{ $key }}]" value="0">
                                    <input type="checkbox" name="permissions[{{ $key }}]" value="1" data-perm-action @checked($value === 1)>
                                    <span>{{ $actionLabel }}</span>
                                </label>
                            @else
                                <div class="ad-perm-row">
                                    <span title="{{ trans($label) }}">{{ $actionLabel }}</span>
                                    <div class="ad-seg">
                                        @foreach ([0 => 'inherit', 1 => 'allow', -1 => 'deny'] as $optionValue => $optionLabel)
                                            <label class="ad-seg__opt ad-seg__opt--{{ $optionLabel }}">
                                                <input type="radio" name="permissions[{{ $key }}]" value="{{ $optionValue }}" @checked($value === $optionValue)>
                                                <span>{{ trans("permissions.{$optionLabel}") }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endforeach
        @endforeach
    </div>
</div>

@push('scripts')
    <script>
        (function ($) {
            function syncFull($card) {
                var $boxes = $card.find('[data-perm-action]');
                $card.find('[data-perm-full]').prop('checked', $boxes.length && $boxes.filter(':checked').length === $boxes.length);
                $card.toggleClass('is-on', $boxes.filter(':checked').length > 0);
            }

            $('[data-perm-group]').each(function () { syncFull($(this)); });

            $(document)
                .on('change', '[data-perm-full]', function () {
                    var $card = $(this).closest('[data-perm-group]');
                    $card.find('[data-perm-action]').prop('checked', this.checked);
                    syncFull($card);
                })
                .on('change', '[data-perm-action]', function () {
                    syncFull($(this).closest('[data-perm-group]'));
                })
                .on('click', '[data-perms-all]', function () {
                    var on = $(this).data('perms-all') === 1;
                    $('[data-perms] [data-perm-action]').prop('checked', on);
                    $('[data-perm-group]').each(function () { syncFull($(this)); });
                });
        })(jQuery);
    </script>
@endpush
