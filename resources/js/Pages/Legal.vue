<script setup>
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';

const props = defineProps({
    documentKey: { type: String, required: true },
    document: { type: Object, required: true },
    documents: { type: Array, required: true },
    common: { type: Object, required: true },
});

const page = usePage();
const t = computed(() => page.props.translations || {});
const locale = computed(() => page.props.locale || 'es');
const seoTitle = computed(() => page.props.seo?.title || `${props.document.label} — SystemForms`);

const routeNames = {
    terms: 'legal.terms',
    privacy: 'legal.privacy',
    cookies: 'legal.cookies',
    notice: 'legal.notice',
};

const routeFor = (key) => route(routeNames[key] || 'legal.terms');
const otherDocs = computed(() => props.documents.filter((doc) => doc.key !== props.documentKey));
const contactEmail = 'david.agudelo.valencia@gmail.com';

const pad = (n) => String(n).padStart(2, '0');
const slug = (index) => `seccion-${pad(index + 1)}`;
</script>

<template>
    <Head :title="seoTitle" />

    <div class="min-h-screen w-full bg-[#E6E6E6] text-[#111111] font-sans overflow-x-hidden selection:bg-[#FA4A28] selection:text-white">
        <!-- Header -->
        <header class="w-full px-6 md:px-12 lg:px-16 py-6 flex items-center justify-between gap-4 text-[11px] font-bold tracking-[0.14em] uppercase">
            <Link :href="route('home')" class="flex items-center gap-2 shrink-0">
                <span class="inline-block h-2.5 w-2.5 bg-[#FA4A28]"></span>
                <span>SYSTEMFORMS</span>
            </Link>

            <nav class="hidden md:flex items-center gap-5 lg:gap-7">
                <Link
                    v-for="doc in documents"
                    :key="doc.key"
                    :href="routeFor(doc.key)"
                    :class="doc.key === documentKey ? 'text-[#FA4A28]' : 'text-[#111111] hover:text-[#FA4A28] transition-colors'"
                >
                    {{ common.labels[doc.key] }}
                </Link>
            </nav>

            <div class="flex items-center gap-1.5 pl-3 border-l border-[#111111]/20 text-[10px] shrink-0">
                <Link :href="route('locale.switch', 'es')" :class="locale === 'es' ? 'text-[#FA4A28]' : 'text-[#4A4A4A] hover:text-[#111111]'">ES</Link>
                <span class="text-[#4A4A4A]">/</span>
                <Link :href="route('locale.switch', 'en')" :class="locale === 'en' ? 'text-[#FA4A28]' : 'text-[#4A4A4A] hover:text-[#111111]'">EN</Link>
            </div>
        </header>

        <!-- Hero -->
        <section class="w-full grid grid-cols-1 lg:grid-cols-12 items-stretch">
            <div class="lg:col-span-5 px-6 md:px-12 lg:px-16 pt-8 lg:pt-14 pb-10 flex flex-col justify-between gap-10">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#4A4A4A]">
                        {{ common.kicker }} / {{ document.number }}
                    </p>
                    <h1 class="mt-4 text-4xl sm:text-5xl xl:text-6xl font-semibold tracking-tight leading-[0.95] lowercase">
                        {{ document.title }}
                    </h1>
                    <div class="mt-8 flex flex-wrap gap-x-8 gap-y-2 text-[10px] font-bold uppercase tracking-[0.12em] text-[#4A4A4A]">
                        <div>
                            <span class="block text-[#111111]">{{ common.updated_label }}</span>
                            <span>{{ common.updated }}</span>
                        </div>
                        <div>
                            <span class="block text-[#111111]">SystemForms</span>
                            <span>{{ common.version }}</span>
                        </div>
                    </div>
                </div>

                <Link
                    :href="route('home')"
                    class="self-start inline-flex items-center gap-3 px-5 py-3 border-2 border-[#111111] text-[11px] font-bold uppercase tracking-[0.14em] hover:bg-[#111111] hover:text-[#FA4A28] transition-colors"
                >
                    {{ common.back_home }}
                </Link>
            </div>

            <div class="lg:col-span-7">
                <div class="w-full h-full min-h-[260px] bg-[#FA4A28] px-6 md:px-12 lg:pl-8 lg:pr-16 py-10 flex flex-col justify-between gap-8">
                    <p class="text-sm sm:text-base leading-relaxed text-[#111111] max-w-2xl font-medium">
                        {{ document.summary }}
                    </p>
                    <div class="flex items-end justify-between gap-4">
                        <div class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.14em] text-[#111111]/80">
                            <span>{{ common.labels[documentKey] }}</span>
                            <span>→</span>
                            <span>SystemForms</span>
                        </div>
                        <div class="text-5xl sm:text-6xl font-black tracking-tight leading-none text-[#111111]">
                            {{ document.number }}
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contenido -->
        <div class="w-full px-6 md:px-12 lg:px-16 py-12 lg:py-16 grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Índice -->
            <aside class="hidden lg:block lg:col-span-3">
                <div class="sticky top-6 border-t-2 border-[#111111] pt-4">
                    <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#4A4A4A] mb-3">
                        {{ common.index_title }}
                    </p>
                    <ol class="space-y-2">
                        <li v-for="(section, idx) in document.sections" :key="idx">
                            <a
                                :href="`#${slug(idx)}`"
                                class="flex items-baseline gap-2 text-[11px] leading-snug text-[#4A4A4A] hover:text-[#111111] transition-colors"
                            >
                                <span class="font-black text-[#FA4A28]">{{ pad(idx + 1) }}</span>
                                <span>{{ section.title }}</span>
                            </a>
                        </li>
                    </ol>
                </div>
            </aside>

            <!-- Secciones -->
            <main class="lg:col-span-9 min-w-0">
                <div class="space-y-10">
                    <article
                        v-for="(section, idx) in document.sections"
                        :id="slug(idx)"
                        :key="idx"
                        class="scroll-mt-6 border-t border-[#111111]/15 pt-6 grid grid-cols-1 sm:grid-cols-[56px_1fr] gap-2 sm:gap-6"
                    >
                        <div class="text-xs font-black tracking-widest text-[#FA4A28]">{{ pad(idx + 1) }}</div>
                        <div>
                            <h2 class="text-lg sm:text-xl font-bold tracking-tight">{{ section.title }}</h2>

                            <p
                                v-for="(paragraph, pIdx) in section.paragraphs || []"
                                :key="pIdx"
                                class="mt-3 text-sm leading-relaxed text-[#111111]/80"
                            >
                                {{ paragraph }}
                            </p>

                            <ul v-if="section.items && section.items.length" class="mt-4 space-y-2">
                                <li
                                    v-for="(item, iIdx) in section.items"
                                    :key="iIdx"
                                    class="flex items-start gap-3 text-sm leading-relaxed text-[#111111]/80"
                                >
                                    <span class="mt-2 inline-block h-1.5 w-3 shrink-0 bg-[#FA4A28]"></span>
                                    <span>{{ item }}</span>
                                </li>
                            </ul>
                        </div>
                    </article>
                </div>

                <!-- Contacto -->
                <div class="mt-12 bg-[#111111] text-[#E6E6E6] p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <p class="text-[11px] font-bold uppercase tracking-[0.12em] leading-relaxed">
                        {{ common.contact_fallback }}
                    </p>
                    <a
                        :href="`mailto:${contactEmail}`"
                        class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#FA4A28] hover:text-white transition-colors break-all"
                    >
                        {{ contactEmail }}
                    </a>
                </div>

                <!-- Otros documentos -->
                <div class="mt-12">
                    <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#4A4A4A] mb-4">
                        {{ common.other_docs }}
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <Link
                            v-for="doc in otherDocs"
                            :key="doc.key"
                            :href="routeFor(doc.key)"
                            class="group bg-[#DCDCDC] rounded-[6px] p-5 flex flex-col justify-between gap-6 min-h-[130px] hover:bg-[#111111] hover:text-[#E6E6E6] transition-colors"
                        >
                            <span class="text-xs font-black tracking-widest text-[#FA4A28]">{{ doc.number }}</span>
                            <span>
                                <span class="block text-[10px] font-bold uppercase tracking-[0.12em] text-[#4A4A4A] group-hover:text-[#FA4A28]">
                                    {{ common.labels[doc.key] }}
                                </span>
                                <span class="mt-1 block text-sm font-semibold lowercase">{{ doc.title }}</span>
                            </span>
                        </Link>
                    </div>
                </div>
            </main>
        </div>

        <!-- Footer -->
        <footer class="w-full px-6 md:px-12 lg:px-16 py-8 border-t border-[#111111]/15 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-[10px] font-bold uppercase tracking-[0.14em] text-[#4A4A4A]">
            <span>{{ common.operator }}</span>
            <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                <a :href="`mailto:${contactEmail}`" class="text-[#111111] hover:text-[#FA4A28] transition-colors normal-case tracking-normal">{{ contactEmail }}</a>
                <span>{{ t.footer_note }}</span>
            </div>
        </footer>
    </div>
</template>
