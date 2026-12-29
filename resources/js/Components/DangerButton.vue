<script setup>
defineProps({
    type: {
        type: String,
        default: 'button',
    },
});
</script>

<template>
    <button :type="type" class="inline-flex items-center justify-center px-4 py-2 bg-[#FA4A28] border border-transparent rounded-[4px] font-bold text-[11px] text-[#111111] uppercase tracking-[0.12em] hover:bg-[#e03e1f] focus:outline-none focus:ring-2 focus:ring-[#111111] transition ease-in-out duration-150">
        <slot />
    </button>
</template>
