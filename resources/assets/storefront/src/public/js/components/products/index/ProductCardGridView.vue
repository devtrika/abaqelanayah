<template>
    <div class="col">
        <ProductCard :product="product" :is_bundle="is_bundle"/>
    </div>
</template>

<script>
    import ProductCard from './../../ProductCard.vue';

    export default {
        components: { ProductCard },

        props: ['product','is_bundle'],
    };
</script>
