<script setup>
import { computed } from 'vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';

const page = usePage();
const t = computed(() => page.props.translations || {});
const locale = computed(() => page.props.locale || 'es');

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    terms: false,
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <Head :title="`SystemForms — ${t.nav_register || 'Registrarse'}`" />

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
                <h1 class="text-4xl font-semibold tracking-tight lowercase">{{ t.register_title }}</h1>
                <p class="mt-1 text-[10px] uppercase tracking-[0.12em] text-[#4A4A4A]">{{ t.register_subtitle }}</p>
            </div>

            <div class="bg-[#DCDCDC] rounded-[6px] p-6">
                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label for="name" class="block text-[10px] font-bold uppercase tracking-[0.12em] mb-1">
                            {{ t.name }}
                        </label>
                        <input
                            id="name"
                            v-model="form.name"
                            type="text"
                            required
                            autofocus
                            autocomplete="name"
                            class="w-full bg-white border-0 rounded-[4px] px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#FA4A28]"
                        />
                        <InputError class="mt-1" :message="form.errors.name" />
                    </div>

                    <div>
                        <label for="email" class="block text-[10px] font-bold uppercase tracking-[0.12em] mb-1">
                            {{ t.email }}
                        </label>
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            required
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
                            autocomplete="new-password"
                            class="w-full bg-white border-0 rounded-[4px] px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#FA4A28]"
                        />
                        <InputError class="mt-1" :message="form.errors.password" />
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-[10px] font-bold uppercase tracking-[0.12em] mb-1">
                            {{ t.confirm_password }}
                        </label>
                        <input
                            id="password_confirmation"
                            v-model="form.password_confirmation"
                            type="password"
                            required
                            autocomplete="new-password"
                            class="w-full bg-white border-0 rounded-[4px] px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#FA4A28]"
                        />
                        <InputError class="mt-1" :message="form.errors.password_confirmation" />
                    </div>

                    <div>
                        <label for="terms" class="flex items-start gap-2.5 cursor-pointer text-[11px] leading-relaxed text-[#4A4A4A]">
                            <input
                                id="terms"
                                v-model="form.terms"
                                type="checkbox"
                                required
                                class="mt-0.5 rounded text-[#FA4A28] focus:ring-[#FA4A28]"
                            />
                            <span>
                                {{ t.terms_accept_a }}
                                <a :href="route('legal.terms')" target="_blank" rel="noopener" class="font-bold text-[#111111] underline decoration-[#FA4A28] underline-offset-2 hover:text-[#FA4A28] transition-colors">{{ t.terms_accept_terms }}</a>
                                {{ t.terms_accept_b }}
                                <a :href="route('legal.privacy')" target="_blank" rel="noopener" class="font-bold text-[#111111] underline decoration-[#FA4A28] underline-offset-2 hover:text-[#FA4A28] transition-colors">{{ t.terms_accept_privacy }}</a>{{ t.terms_accept_c }}
                            </span>
                        </label>
                        <InputError class="mt-1" :message="form.errors.terms" />
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full py-3 bg-[#111111] text-[#FA4A28] text-[11px] font-bold uppercase tracking-[0.14em] hover:bg-black transition-colors disabled:opacity-50"
                    >
                        {{ t.register_button }}
                    </button>
                </form>

                <div class="mt-5 pt-4 border-t border-[#111111]/15 flex items-center justify-between text-[10px] font-bold uppercase tracking-[0.1em]">
                    <span class="text-[#4A4A4A]">{{ t.already_account }}</span>
                    <Link :href="route('login')" class="text-[#FA4A28] hover:text-[#111111] transition-colors">
                        {{ t.go_login }} →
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
