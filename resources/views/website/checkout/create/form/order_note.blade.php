<div class="row">
    <div class="col-md-18">
        <div class="form-group floating-input mt-3 order-notes">
            <textarea
                name="order_note"
                v-model="form.order_note"
                cols="30"
                rows="4"
                id="order-note"
                class="form-control"
                {{-- placeholder="{{ trans('storefront::checkout.special_note_for_delivery') }}" --}}
            ></textarea>

            <label for="order-note">
                {{ trans('checkout::attributes.order_note') }}
            </label>
        </div>
    </div>
</div>
