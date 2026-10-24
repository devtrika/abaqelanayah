<template>
    <section class="banner-wrap one-column-banner">
        <div class="container">
            <a
                :href="banner.call_to_action_url"
                class="banner"
                :target="banner.open_in_new_window ? '_blank' : '_self'"
            >
                <img :src="banner.image.path" fetchpriority="high"     width="1200" 
     height="400" 
     style="width: 100%; height: auto;"">
            </a>
        </div>
    </section>
</template>

<script>
    export default {
        props: ['banner'],
    };
</script>
