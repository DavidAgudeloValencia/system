<script setup>
import { computed, ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import axios from 'axios';
import AdSlot from '@/Components/AdSlot.vue';

const props = defineProps({
    survey: { type: Object, required: true },
    formToken: { type: String, required: true },
    submissionToken: { type: String, required: true },
});

const answers = ref({});
for (const q of props.survey.questions || []) {
    answers.value[q.id] = q.type === 'checkboxes' ? [] : '';
}

const website = ref(''); // honeypot
const seoTitle = computed(() => props.survey?.title ? `${props.survey.title} — SystemForms` : 'SystemForms');
const submitting = ref(false);
const submitted = ref(false);
const message = ref('');
const errors = ref({});

function scaleValues(q) {
    const min = Number(q.scale_min ?? 1);
    const max = Number(q.scale_max ?? 5);
    const arr = [];
    for (let i = min; i <= max; i++) arr.push(i);
    return arr;
}

async function submit() {
    submitting.value = true;
    errors.value = {};
    message.value = '';
    try {
        const { data } = await axios.post(`/f/${props.survey.public_token}`, {
            form_token: props.formToken,
            submission_token: props.submissionToken,
            website: website.value,
            answers: answers.value,
        });
        submitted.value = true;
        message.value = data.message || 'Respuesta registrada.';
    } catch (e) {
        if (e.response?.data?.errors) {
            errors.value = e.response.data.errors;
        }
        message.value = e.response?.data?.message || 'No se pudo enviar la respuesta.';
    } finally {
        submitting.value = false;
    }
}
</script>

<template>
    <Head :title="seoTitle" />

    <div class="min-h-screen bg-[#E6E6E6] text-[#111111] font-sans py-10 px-6 selection:bg-[#FA4A28] selection:text-white">
        <div class="max-w-2xl mx-auto">
            <header class="flex items-center justify-between text-[10px] font-bold uppercase tracking-[0.14em] text-[#4A4A4A] mb-6">
                <span>SYSTEMFORMS / ANÓNIMA</span>
                <span>•••</span>
            </header>

            <div class="bg-[#FA4A28] text-[#111111] rounded-[6px] p-6 mb-6">
                <h1 class="text-3xl font-bold tracking-tight leading-tight">{{ survey.title }}</h1>
                <p v-if="survey.description" class="mt-2 text-xs uppercase tracking-[0.06em] opacity-90">
                    {{ survey.description }}
                </p>
            </div>

            <div v-if="!survey.accepting" class="bg-[#111111] text-[#E6E6E6] rounded-[6px] p-8 text-center">
                <p class="text-xs font-bold uppercase tracking-[0.14em]">
                    Esta encuesta no está aceptando respuestas.
                </p>
            </div>

            <div v-else-if="submitted" class="bg-[#111111] text-[#E6E6E6] rounded-[6px] p-10 text-center">
                <div class="text-4xl text-[#FA4A28] mb-3">→</div>
                <p class="text-sm font-bold uppercase tracking-[0.12em]">{{ message }}</p>
            </div>

            <form v-else @submit.prevent="submit" class="space-y-4">
                <!-- Honeypot oculto para bots -->
                <div class="hidden" aria-hidden="true">
                    <input v-model="website" type="text" name="website" tabindex="-1" autocomplete="off" />
                </div>

                <div v-for="(q, idx) in survey.questions" :key="q.id" class="bg-[#DCDCDC] rounded-[6px] p-5">
                    <div class="flex items-baseline gap-3 mb-3">
                        <span class="text-xs font-black tracking-widest text-[#4A4A4A]">
                            {{ String(idx + 1).padStart(3, '0') }}
                        </span>
                        <label class="text-sm font-bold">
                            {{ q.label }}
                            <span v-if="q.required" class="text-[#FA4A28]">*</span>
                        </label>
                    </div>

                    <input
                        v-if="q.type === 'short_text'"
                        v-model="answers[q.id]"
                        type="text"
                        class="w-full bg-white border-0 rounded-[4px] px-3 py-2 text-sm focus:ring-2 focus:ring-[#FA4A28]"
                    />

                    <textarea
                        v-else-if="q.type === 'paragraph'"
                        v-model="answers[q.id]"
                        rows="4"
                        class="w-full bg-white border-0 rounded-[4px] px-3 py-2 text-sm focus:ring-2 focus:ring-[#FA4A28]"
                    ></textarea>

                    <div v-else-if="q.type === 'single_choice'" class="space-y-2">
                        <label v-for="opt in q.options" :key="opt" class="flex items-center gap-2 text-sm cursor-pointer">
                            <input type="radio" :name="q.id" :value="opt" v-model="answers[q.id]" class="text-[#FA4A28] focus:ring-[#FA4A28]" />
                            <span>{{ opt }}</span>
                        </label>
                    </div>

                    <div v-else-if="q.type === 'checkboxes'" class="space-y-2">
                        <label v-for="opt in q.options" :key="opt" class="flex items-center gap-2 text-sm cursor-pointer">
                            <input type="checkbox" :value="opt" v-model="answers[q.id]" class="rounded text-[#FA4A28] focus:ring-[#FA4A28]" />
                            <span>{{ opt }}</span>
                        </label>
                    </div>

                    <select
                        v-else-if="q.type === 'dropdown'"
                        v-model="answers[q.id]"
                        class="w-full bg-white border-0 rounded-[4px] px-3 py-2 text-sm focus:ring-2 focus:ring-[#FA4A28]"
                    >
                        <option value="">Selecciona una opción</option>
                        <option v-for="opt in q.options" :key="opt" :value="opt">{{ opt }}</option>
                    </select>

                    <div v-else-if="q.type === 'scale'" class="flex flex-wrap gap-2">
                        <button
                            v-for="n in scaleValues(q)"
                            :key="n"
                            type="button"
                            @click="answers[q.id] = n"
                            class="w-10 h-10 text-xs font-black transition-colors"
                            :class="answers[q.id] === n ? 'bg-[#111111] text-[#FA4A28]' : 'bg-white text-[#111111] hover:bg-[#FA4A28]'"
                        >
                            {{ n }}
                        </button>
                    </div>

                    <input
                        v-else-if="q.type === 'date'"
                        v-model="answers[q.id]"
                        type="date"
                        class="bg-white border-0 rounded-[4px] px-3 py-2 text-sm focus:ring-2 focus:ring-[#FA4A28]"
                    />

                    <p v-if="errors[`answers.${q.id}`]" class="mt-2 text-[10px] font-bold uppercase tracking-[0.08em] text-[#FA4A28]">
                        {{ errors[`answers.${q.id}`][0] }}
                    </p>
                </div>

                <p v-if="message && !submitted" class="text-[11px] font-bold uppercase tracking-[0.1em] text-[#FA4A28]">
                    {{ message }}
                </p>

                <button
                    :disabled="submitting"
                    type="submit"
                    class="w-full md:w-auto px-8 py-3 bg-[#111111] text-[#FA4A28] text-xs font-bold uppercase tracking-[0.14em] disabled:opacity-50"
                >
                    {{ submitting ? 'ENVIANDO...' : 'ENVIAR RESPUESTA →' }}
                </button>
            </form>

            <!-- Publicidad discreta debajo del formulario: no interrumpe preguntas ni envío -->
            <AdSlot placement="survey" class="mt-8" />

            <footer class="mt-8 pt-4 border-t border-[#111111]/15 flex flex-wrap items-center justify-between gap-3 text-[10px] font-bold uppercase tracking-[0.14em] text-[#4A4A4A]">
                <span>SYSTEMFORMS · RESPUESTA ANÓNIMA</span>
                <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                    <Link :href="route('legal.terms')" class="hover:text-[#111111] transition-colors">{{ $page.props.translations?.legal_terms || 'TÉRMINOS' }}</Link>
                    <Link :href="route('legal.privacy')" class="hover:text-[#111111] transition-colors">{{ $page.props.translations?.legal_privacy || 'PRIVACIDAD' }}</Link>
                    <Link :href="route('legal.cookies')" class="hover:text-[#111111] transition-colors">{{ $page.props.translations?.legal_cookies || 'COOKIES' }}</Link>
                    <Link :href="route('legal.notice')" class="hover:text-[#111111] transition-colors">{{ $page.props.translations?.legal_notice || 'AVISO LEGAL' }}</Link>
                </div>
            </footer>
        </div>
    </div>
</template>
