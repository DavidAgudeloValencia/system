<script setup>
defineProps({
    value: String,
});
</script>

<template>
    <label class="block font-bold text-[10px] uppercase tracking-[0.12em] text-[#111111] mb-1">
        <span v-if="value">{{ value }}</span>
        <span v-else><slot /></span>
    </label>
</template>
