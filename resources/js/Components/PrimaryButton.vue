<script setup>
defineProps({
    type: {
        type: String,
        default: 'submit',
    },
});
</script>

<template>
    <button :type="type" class="inline-flex items-center justify-center px-5 py-2.5 bg-[#111111] border border-transparent rounded-[4px] font-bold text-[11px] text-[#FA4A28] uppercase tracking-[0.14em] hover:bg-black focus:outline-none focus:ring-2 focus:ring-[#FA4A28] focus:ring-offset-2 disabled:opacity-50 transition ease-in-out duration-150">
        <slot />
    </button>
</template>
