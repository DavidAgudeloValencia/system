<script setup>
import { computed } from 'vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';

defineProps({
    canResetPassword: Boolean,
    status: String,
});

const page = usePage();
const t = computed(() => page.props.translations || {});
const locale = computed(() => page.props.locale || 'es');

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.transform((data) => ({
        ...data,
        remember: form.remember ? 'on' : '',
    })).post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head :title="`SystemForms — ${t.nav_login || 'Iniciar sesión'}`" />

    <div class="min-h-screen bg-[#E6E6E6] text-[#111111] font-sans flex flex-col justify-between px-6 py-6 selection:bg-[#FA4A28] selection:text-white">
        <header class="max-w-md w-full mx-auto flex items-center justify-between text-[11px] font-bold uppercase tracking-[0.12em]">
            <Link :href="route('home')" class="hover:text-[#FA4A28] transition-colors">
                ← SYSTEMFORMS
            </Link>
            <div class="flex items-center gap-1.5 text-[10px]">
                <Link :href="route('locale.switch', 'es')" :class="locale === 'es' ? 'text-[#FA4A28]' : 'text-[#4A4A4A]'">ES</Link>
                <span class="text-[#4A4A4A]">/</span>
                <Link :href="route('locale.switch', 'en')" :class="locale === 'en' ? 'text-[#FA4A28]' : 'text-[#4A4A4A]'">EN</Link>
            </div>
        </header>

        <main class="max-w-md w-full mx-auto my-8">
            <div class="mb-6">
                <h1 class="text-4xl font-semibold tracking-tight lowercase">{{ t.login_title }}</h1>
                <p class="mt-1 text-[10px] uppercase tracking-[0.12em] text-[#4A4A4A]">{{ t.login_subtitle }}</p>
            </div>

            <div class="bg-[#DCDCDC] rounded-[6px] p-6">
                <div v-if="status" class="mb-4 px-3 py-2 bg-[#111111] text-[#FA4A28] text-[11px] font-bold uppercase tracking-[0.08em]">
                    {{ status }}
                </div>

                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label for="email" class="block text-[10px] font-bold uppercase tracking-[0.12em] mb-1">
                            {{ t.email }}
                        </label>
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            required
                            autofocus
                            autocomplete="username"
                            class="w-full bg-white border-0 rounded-[4px] px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#FA4A28]"
                        />
                        <InputError class="mt-1" :message="form.errors.email" />
                    </div>

                    <div>
                        <label for="password" class="block text-[10px] font-bold uppercase tracking-[0.12em] mb-1">
                            {{ t.password }}
                        </label>
                        <input
                            id="password"
                            v-model="form.password"
                            type="password"
                            required
                            autocomplete="current-password"
                            class="w-full bg-white border-0 rounded-[4px] px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#FA4A28]"
                        />
                        <InputError class="mt-1" :message="form.errors.password" />
                    </div>

                    <div class="flex items-center justify-between text-[11px]">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input v-model="form.remember" type="checkbox" class="rounded text-[#FA4A28] focus:ring-[#FA4A28]" />
                            <span class="uppercase tracking-[0.08em] text-[10px] font-bold text-[#4A4A4A]">{{ t.remember }}</span>
                        </label>

                        <Link v-if="canResetPassword" :href="route('password.request')" class="text-[10px] uppercase tracking-[0.08em] font-bold text-[#4A4A4A] hover:text-[#111111]">
                            {{ t.forgot_password }}
                        </Link>
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full py-3 bg-[#111111] text-[#FA4A28] text-[11px] font-bold uppercase tracking-[0.14em] hover:bg-black transition-colors disabled:opacity-50"
                    >
                        {{ t.login_button }}
                    </button>
                </form>

                <div class="mt-5 pt-4 border-t border-[#111111]/15 flex items-center justify-between text-[10px] font-bold uppercase tracking-[0.1em]">
                    <span class="text-[#4A4A4A]">{{ t.no_account }}</span>
                    <Link :href="route('register')" class="text-[#FA4A28] hover:text-[#111111] transition-colors">
                        {{ t.go_register }} →
                    </Link>
                </div>
            </div>
        </main>

        <footer class="max-w-md w-full mx-auto text-[10px] font-bold uppercase tracking-[0.14em] text-[#4A4A4A]">
            <div class="flex flex-wrap items-center gap-x-4 gap-y-2">
                <Link :href="route('legal.terms')" class="hover:text-[#111111] transition-colors">{{ t.legal_terms }}</Link>
                <Link :href="route('legal.privacy')" class="hover:text-[#111111] transition-colors">{{ t.legal_privacy }}</Link>
                <Link :href="route('legal.cookies')" class="hover:text-[#111111] transition-colors">{{ t.legal_cookies }}</Link>
                <Link :href="route('legal.notice')" class="hover:text-[#111111] transition-colors">{{ t.legal_notice }}</Link>
            </div>
            <p class="mt-2">{{ t.footer_note }}</p>
        </footer>
    </div>
</template>
