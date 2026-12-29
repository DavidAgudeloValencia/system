<script setup>
defineProps({
    type: {
        type: String,
        default: 'button',
    },
});
</script>

<template>
    <button :type="type" class="inline-flex items-center justify-center px-4 py-2 bg-transparent border border-[#111111] rounded-[4px] font-bold text-[11px] text-[#111111] uppercase tracking-[0.12em] hover:bg-[#111111] hover:text-[#E6E6E6] focus:outline-none focus:ring-2 focus:ring-[#FA4A28] disabled:opacity-25 transition ease-in-out duration-150">
        <slot />
    </button>
</template>
