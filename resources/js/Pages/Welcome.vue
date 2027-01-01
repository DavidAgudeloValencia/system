<script setup>
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import AdSlot from '@/Components/AdSlot.vue';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    limits: { type: Object, default: () => ({}) },
});

const page = usePage();
const t = computed(() => page.props.translations || {});
const locale = computed(() => page.props.locale || 'es');
const isAuth = computed(() => Boolean(page.props.auth?.user));
const seoTitle = computed(() => page.props.seo?.title || 'SystemForms');

const creator = {
    name: 'DAVID AGUDELO VALENCIA',
    role: locale.value === 'es' ? 'DESARROLLADOR DE SOFTWARE & ARQUITECTURA' : 'SOFTWARE ENGINEER & ARCHITECT',
    linkedin: 'https://www.linkedin.com/in/david-agudelo-valencia/',
};
</script>

<template>
    <Head :title="seoTitle" />

    <div class="min-h-screen w-full bg-[#E6E6E6] text-[#111111] font-sans overflow-x-hidden selection:bg-[#FA4A28] selection:text-white">
        <!-- Header full-width según referencia -->
        <header class="w-full px-6 md:px-12 lg:px-16 py-6 flex items-center justify-between text-[11px] font-bold tracking-[0.14em] uppercase">
            <div class="flex items-center gap-6">
                <span class="text-[#111111]">+1</span>
                <span class="text-[#111111]">SYSTEMFORMS</span>
            </div>

            <nav class="flex items-center gap-4 md:gap-8">
                <a href="#features" class="hidden md:inline hover:text-[#FA4A28] transition-colors">
                    {{ t.nav_features }}
                </a>
                <a :href="creator.linkedin" target="_blank" rel="noopener noreferrer" class="hidden sm:inline hover:text-[#FA4A28] transition-colors">
                    LINKEDIN ↗
                </a>

                <template v-if="isAuth">
                    <Link :href="route('my-surveys.index')" class="text-[#FA4A28] hover:text-[#111111] transition-colors">
                        {{ t.nav_dashboard }}
                    </Link>
                </template>
                <template v-else>
                    <Link v-if="canLogin" :href="route('login')" class="hover:text-[#FA4A28] transition-colors">
                        {{ t.nav_login }}
                    </Link>
                    <Link v-if="canRegister" :href="route('register')" class="px-3.5 py-1.5 bg-[#111111] text-[#FA4A28] hover:bg-black transition-colors">
                        {{ t.nav_register }}
                    </Link>
                </template>

                <div class="flex items-center gap-1.5 pl-3 border-l border-[#111111]/20 text-[10px]">
                    <Link :href="route('locale.switch', 'es')" :class="locale === 'es' ? 'text-[#FA4A28]' : 'text-[#4A4A4A] hover:text-[#111111]'">
                        ES
                    </Link>
                    <span class="text-[#4A4A4A]">/</span>
                    <Link :href="route('locale.switch', 'en')" :class="locale === 'en' ? 'text-[#FA4A28]' : 'text-[#4A4A4A] hover:text-[#111111]'">
                        EN
                    </Link>
                </div>
            </nav>
        </header>

        <!-- Hero full-bleed asimétrico según imagen de referencia -->
        <section class="w-full min-h-[78vh] grid grid-cols-1 lg:grid-cols-12 items-stretch">
            <!-- Columna izquierda: display principal + 001 rotado -->
            <div class="lg:col-span-5 px-6 md:px-12 lg:px-16 py-10 flex flex-col justify-between">
                <div class="lg:pt-12">
                    <h1 class="text-5xl sm:text-7xl xl:text-8xl font-semibold tracking-tight leading-[0.9] lowercase">
                        {{ t.brand }}
                    </h1>
                    <p class="mt-5 text-[10px] uppercase tracking-[0.14em] text-[#4A4A4A] max-w-sm">
                        {{ t.tagline }}
                    </p>
                </div>

                <div class="pt-12 lg:pt-20 flex items-end justify-between">
                    <div class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#4A4A4A]">
                        <div class="text-[#111111]">{{ creator.name }}</div>
                        <div class="mt-0.5">{{ creator.role }}</div>
                        <a :href="creator.linkedin" target="_blank" rel="noopener noreferrer" class="inline-block mt-2 text-[#FA4A28] hover:text-[#111111] transition-colors">
                            LINKEDIN ↗
                        </a>
                    </div>
                </div>
            </div>

            <!-- Columna derecha: micro-copy arriba + bloque naranja #FA4A28 hasta el borde derecho -->
            <div class="lg:col-span-7 flex flex-col justify-between">
                <div class="px-6 md:px-12 lg:pl-8 lg:pr-16 pt-4 lg:pt-10 pb-8 flex flex-col sm:flex-row justify-between gap-8 items-start">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 max-w-xl text-[10px] leading-relaxed text-[#4A4A4A] uppercase tracking-[0.06em]">
                        <div>
                            <div class="font-bold text-[#111111] mb-1.5">{{ t.hero_meta_title }}</div>
                            <p>{{ t.hero_meta_text }}</p>
                        </div>
                        <div class="space-y-1.5 font-bold text-[#111111]">
                            <div>{{ limits.max_active || 10 }} {{ locale === 'es' ? 'ENCUESTAS ACTIVAS' : 'ACTIVE SURVEYS' }}</div>
                            <div>{{ limits.max_questions || 30 }} {{ locale === 'es' ? 'PREGUNTAS / ENCUESTA' : 'QUESTIONS / SURVEY' }}</div>
                            <div>{{ limits.max_responses || 500 }} {{ locale === 'es' ? 'RESPUESTAS MÁX.' : 'MAX RESPONSES' }}</div>
                            <div>{{ limits.max_days || 30 }}D + {{ limits.grace_days || 7 }}D {{ locale === 'es' ? 'GRACIA' : 'GRACE' }}</div>
                        </div>
                    </div>

                    <!-- Texto vertical derecho igual a la referencia -->
                    <div class="hidden xl:block text-[10px] font-bold uppercase tracking-[0.18em] leading-tight text-[#111111] [writing-mode:vertical-rl] rotate-180 shrink-0">
                        <div>{{ t.hero_vertical_1 }}</div>
                        <div>{{ t.hero_vertical_2 }}</div>
                        <div>{{ t.hero_vertical_3 }}</div>
                    </div>
                </div>

                <!-- Bloque naranja #FA4A28 que llega hasta el borde derecho de la pantalla -->
                <div class="w-full bg-[#FA4A28] px-6 md:px-12 py-10 sm:py-14 flex flex-col sm:flex-row sm:items-end justify-between gap-8 min-h-[280px] lg:min-h-[320px]">
                    <div class="flex flex-wrap items-center gap-3">
                        <Link
                            v-if="isAuth"
                            :href="route('my-surveys.index')"
                            class="inline-flex items-center gap-4 px-7 py-5 bg-[#111111] text-[#FA4A28] text-[11px] font-bold uppercase tracking-[0.14em] hover:bg-black transition-colors"
                        >
                            <span>{{ t.cta_dashboard }}</span>
                            <span class="text-base leading-none">→</span>
                        </Link>
                        <template v-else>
                            <Link
                                v-if="canRegister"
                                :href="route('register')"
                                class="inline-flex items-center gap-4 px-7 py-5 bg-[#111111] text-[#FA4A28] text-[11px] font-bold uppercase tracking-[0.14em] hover:bg-black transition-colors"
                            >
                                <span>{{ t.cta_start }}</span>
                                <span class="text-base leading-none">→</span>
                            </Link>
                            <Link
                                v-if="canLogin"
                                :href="route('login')"
                                class="inline-flex items-center px-6 py-5 border-2 border-[#111111] text-[#111111] text-[11px] font-bold uppercase tracking-[0.14em] hover:bg-[#111111] hover:text-[#FA4A28] transition-colors"
                            >
                                {{ t.cta_login }}
                            </Link>
                        </template>
                    </div>

                    <div class="text-right text-[#111111]">
                        <div class="text-[10px] font-bold uppercase tracking-[0.16em] opacity-80">
                            {{ t.hero_vertical_1 }} / {{ t.hero_vertical_2 }}
                        </div>
                        <div class="text-3xl sm:text-4xl font-black uppercase tracking-tight leading-none mt-1">
                            {{ t.hero_vertical_3 }}
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sección de capacidades full-width -->
        <section id="features" class="w-full px-6 md:px-12 lg:px-16 py-16 border-t border-[#111111]/15">
            <h2 class="text-3xl sm:text-4xl font-semibold tracking-tight lowercase mb-10">
                {{ t.features_title }}
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <article
                    v-for="item in t.features"
                    :key="item.num"
                    class="bg-[#DCDCDC] rounded-[6px] p-6 flex flex-col justify-between gap-6 min-h-[180px]"
                >
                    <span class="text-xs font-black tracking-widest text-[#FA4A28]">{{ item.num }}</span>
                    <div>
                        <h3 class="text-sm font-bold uppercase tracking-[0.1em] mb-2">{{ item.title }}</h3>
                        <p class="text-xs text-[#4A4A4A] leading-relaxed">{{ item.desc }}</p>
                    </div>
                </article>
            </div>
        </section>

        <!-- Publicidad discreta: en flujo, fuera del contenido principal y sin cubrir nada -->
        <AdSlot placement="home" class="w-full px-6 md:px-12 lg:px-16 pb-10" />

        <!-- Footer con datos del creador y LinkedIn -->
        <footer class="w-full px-6 md:px-12 lg:px-16 py-8 border-t border-[#111111]/15 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-[10px] font-bold uppercase tracking-[0.14em] text-[#4A4A4A]">
            <div>
                <span class="text-[#111111]">{{ creator.name }}</span>
                <span class="mx-2">·</span>
                <span>{{ creator.role }}</span>
            </div>
            <div class="flex flex-wrap items-center gap-x-6 gap-y-2">
                <Link :href="route('legal.terms')" class="hover:text-[#111111] transition-colors">{{ t.legal_terms }}</Link>
                <Link :href="route('legal.privacy')" class="hover:text-[#111111] transition-colors">{{ t.legal_privacy }}</Link>
                <Link :href="route('legal.cookies')" class="hover:text-[#111111] transition-colors">{{ t.legal_cookies }}</Link>
                <Link :href="route('legal.notice')" class="hover:text-[#111111] transition-colors">{{ t.legal_notice }}</Link>
                <a :href="creator.linkedin" target="_blank" rel="noopener noreferrer" class="text-[#111111] hover:text-[#FA4A28] transition-colors">
                    LINKEDIN ↗
                </a>
                <span class="hidden sm:inline">{{ t.footer_note }}</span>
            </div>
        </footer>
    </div>
</template>
