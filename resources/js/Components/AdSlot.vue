<script setup>
import { computed, nextTick, onMounted } from 'vue';
import { usePage } from '@inertiajs/vue3';

const props = defineProps({
    placement: {
        type: String,
        required: true,
        validator: (value) => ['home', 'survey'].includes(value),
    },
});

const page = usePage();

const client = computed(() => page.props.adsense?.client || 'ca-pub-7366381665411002');
const slot = computed(() => {
    const ads = page.props.adsense || {};
    return props.placement === 'survey' ? (ads.slot_survey || '') : (ads.slot_home || '');
});
const label = computed(() => page.props.translations?.ads_label || 'PUBLICIDAD');
const hasAd = computed(() => Boolean(client.value && slot.value));

onMounted(async () => {
    if (!hasAd.value) return;

    await nextTick();

    try {
        window.adsbygoogle = window.adsbygoogle || [];
        window.adsbygoogle.push({});
    } catch {
        // Script bloqueado o cargando: el espacio simplemente no muestra anuncio.
    }
});
</script>

<template>
    <aside v-if="hasAd" class="w-full" :aria-label="label">
        <div class="mx-auto w-full max-w-3xl border-t border-[#111111]/15 pt-4">
            <p class="text-center text-[9px] font-bold uppercase tracking-[0.18em] text-[#4A4A4A]/70">
                {{ label }}
            </p>
            <div class="mt-2 min-h-[90px] overflow-hidden rounded-[4px] bg-[#DCDCDC]/30">
                <ins
                    class="adsbygoogle block w-full"
                    style="display: block"
                    :data-ad-client="client"
                    :data-ad-slot="slot"
                    data-ad-format="horizontal"
                    data-full-width-responsive="false"
                ></ins>
            </div>
        </div>
    </aside>
</template>
