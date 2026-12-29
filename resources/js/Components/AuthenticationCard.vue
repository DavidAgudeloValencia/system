<template>
    <div class="min-h-screen w-full flex flex-col sm:justify-center items-center px-6 py-8 bg-[#E6E6E6] text-[#111111] font-sans">
        <div class="mb-6">
            <slot name="logo" />
        </div>

        <div class="w-full sm:max-w-md px-6 py-6 bg-[#DCDCDC] rounded-[6px] border border-[#111111]/10">
            <slot />
        </div>
    </div>
</template>
