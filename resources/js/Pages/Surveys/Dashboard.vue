<script setup>
import { ref, computed } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import axios from 'axios';

const props = defineProps({
    surveys: { type: Object, required: true },
    limits: { type: Object, required: true },
});

const QUESTION_TYPES = [
    { value: 'short_text', label: 'TEXTO CORTO' },
    { value: 'paragraph', label: 'PÁRRAFO' },
    { value: 'single_choice', label: 'OPCIÓN ÚNICA' },
    { value: 'checkboxes', label: 'CASILLAS' },
    { value: 'dropdown', label: 'LISTA' },
    { value: 'scale', label: 'ESCALA' },
    { value: 'date', label: 'FECHA' },
];

const STATUS_LABELS = {
    draft: 'BORRADOR',
    published: 'PUBLICADA',
    closed: 'CERRADA',
    expired: 'VENCIDA',
};

const activeCount = computed(() =>
    (props.surveys.data || []).filter((s) => s.status === 'published').length
);

const toast = ref('');
const errorMsg = ref('');

function notify(msg, isError = false) {
    if (isError) {
        errorMsg.value = msg;
        toast.value = '';
    } else {
        toast.value = msg;
        errorMsg.value = '';
    }
    setTimeout(() => {
        toast.value = '';
        errorMsg.value = '';
    }, 3500);
}

// Builder modal state
const showBuilder = ref(false);
const editingId = ref(null);
const saving = ref(false);
const form = ref({
    title: '',
    description: '',
    expires_at: '',
    questions: [],
});

function makeQuestion() {
    return {
        id: 'q_' + Math.random().toString(36).slice(2, 10),
        type: 'short_text',
        label: '',
        required: false,
        options: ['Opción 1', 'Opción 2'],
        scale_min: 1,
        scale_max: 5,
    };
}

function openCreate() {
    editingId.value = null;
    form.value = {
        title: '',
        description: '',
        expires_at: '',
        questions: [makeQuestion()],
    };
    showBuilder.value = true;
}

async function openEdit(survey) {
    try {
        const { data } = await axios.get(`/my-surveys/${survey.id}`);
        const s = data.survey;
        editingId.value = s.id;
        form.value = {
            title: s.title,
            description: s.description || '',
            expires_at: s.expires_at ? s.expires_at.slice(0, 10) : '',
            questions: (s.questions_json || []).map((q) => ({
                ...q,
                options: q.options ? [...q.options] : ['Opción 1'],
                scale_min: q.scale_min ?? 1,
                scale_max: q.scale_max ?? 5,
            })),
        };
        showBuilder.value = true;
    } catch {
        notify('No se pudo cargar la encuesta.', true);
    }
}

function addQuestion() {
    if (form.value.questions.length >= (props.limits.max_questions_per_survey || 30)) {
        notify(`Máximo ${props.limits.max_questions_per_survey} preguntas.`, true);
        return;
    }
    form.value.questions.push(makeQuestion());
}

function removeQuestion(idx) {
    form.value.questions.splice(idx, 1);
}

function addOption(q) {
    if (q.options.length >= (props.limits.max_options_per_question || 10)) return;
    q.options.push(`Opción ${q.options.length + 1}`);
}

function removeOption(q, idx) {
    q.options.splice(idx, 1);
}

async function saveSurvey() {
    saving.value = true;
    try {
        const payload = {
            title: form.value.title,
            description: form.value.description || null,
            expires_at: form.value.expires_at || null,
            questions: form.value.questions,
        };
        if (editingId.value) {
            await axios.patch(`/my-surveys/${editingId.value}`, payload);
            notify('Encuesta actualizada.');
        } else {
            await axios.post('/my-surveys', payload);
            notify('Encuesta creada como borrador.');
        }
        showBuilder.value = false;
        router.reload({ only: ['surveys'] });
    } catch (e) {
        const msg = e.response?.data?.message || 'Error al guardar la encuesta.';
        notify(msg, true);
    } finally {
        saving.value = false;
    }
}

async function actionPost(url, okMsg) {
    try {
        await axios.post(url);
        notify(okMsg);
        router.reload({ only: ['surveys'] });
    } catch (e) {
        notify(e.response?.data?.message || 'No se pudo completar la acción.', true);
    }
}

async function deleteSurvey(survey) {
    if (!confirm(`¿Eliminar "${survey.title}" y todas sus respuestas?`)) return;
    try {
        await axios.delete(`/my-surveys/${survey.id}`);
        notify('Encuesta eliminada.');
        router.reload({ only: ['surveys'] });
    } catch {
        notify('No se pudo eliminar la encuesta.', true);
    }
}

function copyLink(token) {
    const url = `${window.location.origin}/f/${token}`;
    navigator.clipboard?.writeText(url);
    notify('Enlace público copiado.');
}

// Results modal state
const showResults = ref(false);
const resultsTab = ref('summary');
const resultsData = ref(null);
const responsesPage = ref({ data: [], current_page: 1, last_page: 1 });

async function openResults(survey) {
    try {
        const [{ data: sumData }, { data: resData }] = await Promise.all([
            axios.get(`/my-surveys/${survey.id}/summary`),
            axios.get(`/my-surveys/${survey.id}/responses`),
        ]);
        resultsData.value = sumData.survey;
        responsesPage.value = resData.responses;
        resultsTab.value = 'summary';
        showResults.value = true;
    } catch {
        notify('No se pudieron cargar los resultados.', true);
    }
}

async function loadResponsesPage(page) {
    if (!resultsData.value) return;
    const { data } = await axios.get(`/my-surveys/${resultsData.value.id}/responses?page=${page}`);
    responsesPage.value = data.responses;
}

function logout() {
    router.post('/logout');
}

function formatDate(iso) {
    if (!iso) return '—';
    return new Date(iso).toLocaleDateString('es-ES', { year: 'numeric', month: 'short', day: '2-digit' });
}
</script>

<template>
    <Head title="SystemForms — Panel" />

    <div class="min-h-screen bg-[#E6E6E6] text-[#111111] font-sans selection:bg-[#FA4A28] selection:text-white">
        <!-- Header minimalista estilo DESING.md -->
        <header class="w-full px-6 md:px-12 lg:px-16 py-5 flex items-center justify-between text-[11px] font-bold tracking-[0.12em] uppercase">
            <div class="flex items-center gap-4">
                <span class="text-[#111111]">+{{ activeCount }}</span>
                <span class="text-[#111111]">SYSTEMFORMS</span>
            </div>
            <nav class="flex items-center gap-6">
                <button @click="openCreate" class="hover:text-[#FA4A28] transition-colors">
                    NUEVA ▾
                </button>
                <button @click="logout" class="text-[#4A4A4A] hover:text-[#111111] transition-colors">
                    SALIR
                </button>
                <span class="tracking-[0.2em] text-[#4A4A4A]">•••</span>
            </nav>
        </header>

        <!-- Hero asimétrico brutalista -->
        <section class="w-full px-6 md:px-12 lg:px-16 pt-4 pb-10 grid grid-cols-1 md:grid-cols-12 gap-6 items-end">
            <div class="md:col-span-5">
                <h1 class="text-5xl md:text-6xl font-semibold tracking-tight leading-none lowercase">
                    systemforms.
                </h1>
                <p class="mt-3 text-[10px] uppercase tracking-[0.14em] text-[#4A4A4A]">
                    ENCUESTAS ANÓNIMAS / SQLITE WAL / BORRADO AUTOMÁTICO +{{ limits.grace_period_days }}D
                </p>
            </div>
            <div class="md:col-span-7 flex items-stretch justify-between bg-[#FA4A28] text-[#111111] rounded-[6px] p-6 relative">
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-[0.15em]">ACTIVAS</div>
                    <div class="text-5xl font-black leading-none mt-1">
                        {{ String(activeCount).padStart(2, '0') }}
                        <span class="text-lg font-bold">/ {{ limits.max_active_surveys_per_user }}</span>
                    </div>
                </div>
                <button
                    @click="openCreate"
                    class="self-end w-12 h-12 bg-[#111111] text-[#FA4A28] flex items-center justify-center text-xl font-bold hover:bg-black transition-colors"
                    title="Crear encuesta"
                >
                    →
                </button>
            </div>
        </section>

        <!-- Aviso informativo de publicación -->
        <div class="w-full px-6 md:px-12 lg:px-16 mb-5">
            <div class="flex items-center gap-3 px-4 py-3 bg-[#DCDCDC] border-l-4 border-[#FA4A28] rounded-[4px] text-[11px] font-bold uppercase tracking-[0.08em] text-[#111111]">
                <span class="w-5 h-5 shrink-0 inline-flex items-center justify-center rounded-full bg-[#111111] text-[#FA4A28] text-[10px] font-black">i</span>
                <span>Solo las encuestas con estado <span class="text-[#FA4A28]">PUBLICADA</span> pueden recibir respuestas por su enlace público.</span>
            </div>
        </div>

        <!-- Notificación flotante (visible sobre modales) -->
        <transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="opacity-0 -translate-y-2"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition ease-in duration-150"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 -translate-y-2"
        >
            <div
                v-if="toast || errorMsg"
                class="fixed top-5 right-5 z-[100] max-w-sm w-[calc(100%-2.5rem)] rounded-[6px] shadow-xl border-l-4 px-4 py-3.5 flex items-start justify-between gap-3"
                :class="errorMsg
                    ? 'bg-[#111111] border-[#FA4A28] text-white'
                    : 'bg-[#111111] border-[#22c55e] text-[#E6E6E6]'"
                role="alert"
            >
                <div class="flex items-start gap-2.5">
                    <span
                        class="text-[11px] font-black mt-0.5 shrink-0"
                        :class="errorMsg ? 'text-[#FA4A28]' : 'text-[#22c55e]'"
                    >
                        {{ errorMsg ? '!' : '✓' }}
                    </span>
                    <p class="text-[11px] font-bold uppercase tracking-[0.06em] leading-snug">
                        {{ errorMsg || toast }}
                    </p>
                </div>
                <button
                    @click="toast = ''; errorMsg = ''"
                    class="text-[11px] font-bold opacity-70 hover:opacity-100 shrink-0"
                    aria-label="Cerrar notificación"
                >
                    ✕
                </button>
            </div>
        </transition>

        <!-- Listado de encuestas -->
        <main class="w-full px-6 md:px-12 lg:px-16 pb-16">
            <div v-if="!surveys.data.length" class="border border-[#111111]/20 rounded-[6px] p-12 text-center">
                <p class="text-xs uppercase tracking-[0.14em] text-[#4A4A4A]">No tienes encuestas todavía.</p>
                <button
                    @click="openCreate"
                    class="mt-4 px-5 py-2.5 bg-[#111111] text-[#FA4A28] text-[11px] font-bold uppercase tracking-[0.12em]"
                >
                    CREAR PRIMERA →
                </button>
            </div>

            <div v-else class="space-y-3">
                <article
                    v-for="(s, idx) in surveys.data"
                    :key="s.id"
                    class="transition-colors rounded-[6px] p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-l-4"
                    :class="s.status === 'published'
                        ? 'bg-white border-[#FA4A28] shadow-sm'
                        : 'bg-[#DCDCDC] hover:bg-[#D4D4D4] border-transparent'"
                >
                    <div class="flex items-start gap-4">
                        <span class="text-xs font-black text-[#4A4A4A] tracking-widest mt-1">
                            {{ String(idx + 1).padStart(3, '0') }}
                        </span>
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <h2 class="text-base font-bold tracking-tight">{{ s.title }}</h2>
                                <span
                                    class="px-2 py-0.5 text-[9px] font-bold uppercase tracking-[0.12em]"
                                    :class="s.status === 'published' ? 'bg-[#FA4A28] text-[#111111]' : 'bg-[#111111] text-[#E6E6E6]'"
                                >
                                    {{ STATUS_LABELS[s.status] || s.status }}
                                </span>
                            </div>
                            <div class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-[10px] uppercase tracking-[0.1em] text-[#4A4A4A]">
                                <span>{{ s.responses_count }} / {{ limits.max_responses_per_survey }} RESP.</span>
                                <span>VENCE: {{ formatDate(s.expires_at) }}</span>
                                <span v-if="s.delete_at">SE BORRA: {{ formatDate(s.delete_at) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2 text-[10px] font-bold uppercase tracking-[0.1em]">
                        <button @click="copyLink(s.public_token)" class="px-3 py-1.5 border border-[#111111] hover:bg-[#111111] hover:text-[#E6E6E6]">
                            ENLACE
                        </button>
                        <button @click="openEdit(s)" class="px-3 py-1.5 border border-[#111111] hover:bg-[#111111] hover:text-[#E6E6E6]">
                            EDITAR
                        </button>
                        <button
                            v-if="s.status === 'draft' || s.status === 'closed'"
                            @click="actionPost(`/my-surveys/${s.id}/publish`, 'Encuesta publicada.')"
                            class="px-3 py-1.5 bg-[#FA4A28] text-[#111111]"
                        >
                            PUBLICAR
                        </button>
                        <button
                            v-if="s.status === 'published'"
                            @click="actionPost(`/my-surveys/${s.id}/close`, 'Encuesta cerrada.')"
                            class="px-3 py-1.5 bg-[#111111] text-[#E6E6E6]"
                        >
                            CERRAR
                        </button>
                        <button @click="actionPost(`/my-surveys/${s.id}/duplicate`, 'Encuesta duplicada.')" class="px-3 py-1.5 border border-[#111111] hover:bg-[#111111] hover:text-[#E6E6E6]">
                            DUPLICAR
                        </button>
                        <button @click="openResults(s)" class="px-3 py-1.5 border border-[#111111] hover:bg-[#111111] hover:text-[#E6E6E6]">
                            RESULTADOS
                        </button>
                        <a :href="`/my-surveys/${s.id}/export`" class="px-3 py-1.5 border border-[#111111] hover:bg-[#111111] hover:text-[#E6E6E6]">
                            CSV
                        </a>
                        <button @click="deleteSurvey(s)" class="px-3 py-1.5 text-[#FA4A28] hover:bg-[#111111]">
                            BORRAR
                        </button>
                    </div>
                </article>
            </div>

            <!-- Paginación -->
            <div v-if="surveys.last_page > 1" class="mt-6 flex items-center justify-end gap-3 text-[10px] font-bold uppercase tracking-[0.12em]">
                <button
                    :disabled="!surveys.prev_page_url"
                    @click="router.get(surveys.prev_page_url)"
                    class="px-3 py-1.5 border border-[#111111] disabled:opacity-30"
                >
                    ← ANT
                </button>
                <span>{{ surveys.current_page }} / {{ surveys.last_page }}</span>
                <button
                    :disabled="!surveys.next_page_url"
                    @click="router.get(surveys.next_page_url)"
                    class="px-3 py-1.5 border border-[#111111] disabled:opacity-30"
                >
                    SIG →
                </button>
            </div>
        </main>

        <!-- Modal Builder -->
        <div v-if="showBuilder" class="fixed inset-0 bg-[#111111]/70 z-50 flex items-start justify-center overflow-y-auto p-6">
            <div class="bg-[#E6E6E6] w-full max-w-3xl rounded-[6px] p-6 my-8">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold tracking-tight lowercase">
                        {{ editingId ? 'editar encuesta.' : 'nueva encuesta.' }}
                    </h2>
                    <button @click="showBuilder = false" class="text-xs font-bold uppercase tracking-[0.12em]">CERRAR ✕</button>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-[0.12em] mb-1">TÍTULO</label>
                        <input v-model="form.title" type="text" class="w-full bg-white border-0 rounded-[4px] px-3 py-2 text-sm focus:ring-2 focus:ring-[#FA4A28]" />
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-bold uppercase tracking-[0.12em] mb-1">DESCRIPCIÓN</label>
                            <input v-model="form.description" type="text" class="w-full bg-white border-0 rounded-[4px] px-3 py-2 text-sm focus:ring-2 focus:ring-[#FA4A28]" />
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-[0.12em] mb-1">VENCE (MÁX. {{ limits.max_duration_days }}D)</label>
                            <input v-model="form.expires_at" type="date" class="w-full bg-white border-0 rounded-[4px] px-3 py-2 text-sm focus:ring-2 focus:ring-[#FA4A28]" />
                        </div>
                    </div>

                    <div class="pt-4 border-t border-[#111111]/15 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-[0.14em]">
                                PREGUNTAS ({{ form.questions.length }} / {{ limits.max_questions_per_survey }})
                            </span>
                            <button @click="addQuestion" class="px-3 py-1.5 bg-[#111111] text-[#FA4A28] text-[10px] font-bold uppercase tracking-[0.12em]">
                                + PREGUNTA
                            </button>
                        </div>

                        <div v-for="(q, idx) in form.questions" :key="q.id" class="bg-[#DCDCDC] rounded-[4px] p-4 space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-[10px] font-black tracking-widest">{{ String(idx + 1).padStart(2, '0') }}</span>
                                <div class="flex flex-wrap items-center gap-3">
                                    <div class="flex flex-col">
                                        <span class="text-[9px] font-bold uppercase tracking-[0.1em] text-[#4A4A4A] mb-0.5">
                                            Tipo (clic para cambiar)
                                        </span>
                                        <select v-model="q.type" class="bg-white border-0 rounded-[4px] text-[11px] font-bold uppercase py-1.5 pl-3 pr-8 min-w-[180px] focus:ring-2 focus:ring-[#FA4A28]">
                                            <option v-for="t in QUESTION_TYPES" :key="t.value" :value="t.value">{{ t.label }}</option>
                                        </select>
                                    </div>
                                    <label class="flex items-center gap-1 text-[10px] font-bold uppercase mt-3">
                                        <input type="checkbox" v-model="q.required" class="rounded text-[#FA4A28]" />
                                        OBLIG.
                                    </label>
                                    <button v-if="form.questions.length > 1" @click="removeQuestion(idx)" class="text-[10px] font-bold text-[#FA4A28] mt-3">
                                        QUITAR
                                    </button>
                                </div>
                            </div>
                            <input v-model="q.label" type="text" placeholder="Texto de la pregunta" class="w-full bg-white border-0 rounded-[4px] px-3 py-2 text-sm" />

                            <div v-if="['single_choice', 'checkboxes', 'dropdown'].includes(q.type)" class="space-y-2">
                                <div v-for="(_, oIdx) in q.options" :key="oIdx" class="flex items-center gap-2">
                                    <input v-model="q.options[oIdx]" type="text" class="flex-1 bg-white border-0 rounded-[4px] px-3 py-1.5 text-xs" />
                                    <button v-if="q.options.length > 1" @click="removeOption(q, oIdx)" class="text-xs font-bold text-[#4A4A4A]">✕</button>
                                </div>
                                <button @click="addOption(q)" class="text-[10px] font-bold uppercase tracking-[0.1em] text-[#111111] hover:text-[#FA4A28]">
                                    + OPCIÓN
                                </button>
                            </div>

                            <div v-if="q.type === 'scale'" class="flex items-center gap-4 text-[10px] font-bold uppercase">
                                <label>MIN <input v-model.number="q.scale_min" type="number" min="1" max="9" class="w-16 ml-1 bg-white border-0 rounded-[4px] py-1 px-2" /></label>
                                <label>MAX <input v-model.number="q.scale_max" type="number" min="2" max="10" class="w-16 ml-1 bg-white border-0 rounded-[4px] py-1 px-2" /></label>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 flex justify-end gap-3">
                        <button @click="showBuilder = false" class="px-4 py-2 text-[11px] font-bold uppercase tracking-[0.12em]">
                            CANCELAR
                        </button>
                        <button
                            :disabled="saving"
                            @click="saveSurvey"
                            class="px-5 py-2 bg-[#111111] text-[#FA4A28] text-[11px] font-bold uppercase tracking-[0.12em] disabled:opacity-50"
                        >
                            {{ saving ? 'GUARDANDO...' : 'GUARDAR →' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Resultados -->
        <div v-if="showResults && resultsData" class="fixed inset-0 bg-[#111111]/70 z-50 flex items-start justify-center overflow-y-auto p-6">
            <div class="bg-[#E6E6E6] w-full max-w-3xl rounded-[6px] p-6 my-8">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-xl font-bold tracking-tight">{{ resultsData.title }}</h2>
                        <p class="text-[10px] uppercase tracking-[0.12em] text-[#4A4A4A]">
                            {{ resultsData.responses_count }} RESPUESTAS · SE BORRA: {{ formatDate(resultsData.delete_at) }}
                        </p>
                    </div>
                    <button @click="showResults = false" class="text-xs font-bold uppercase tracking-[0.12em]">CERRAR ✕</button>
                </div>

                <div class="flex items-center gap-3 mb-6 text-[10px] font-bold uppercase tracking-[0.12em]">
                    <button
                        @click="resultsTab = 'summary'"
                        class="px-3 py-1.5"
                        :class="resultsTab === 'summary' ? 'bg-[#111111] text-[#FA4A28]' : 'border border-[#111111]'"
                    >
                        RESUMEN
                    </button>
                    <button
                        @click="resultsTab = 'individual'"
                        class="px-3 py-1.5"
                        :class="resultsTab === 'individual' ? 'bg-[#111111] text-[#FA4A28]' : 'border border-[#111111]'"
                    >
                        INDIVIDUALES
                    </button>
                    <a :href="`/my-surveys/${resultsData.id}/export`" class="ml-auto px-3 py-1.5 bg-[#FA4A28] text-[#111111]">
                        EXPORTAR CSV →
                    </a>
                </div>

                <div v-if="resultsTab === 'summary'" class="space-y-4">
                    <div v-for="q in resultsData.questions" :key="q.id" class="bg-[#DCDCDC] rounded-[4px] p-4">
                        <div class="text-sm font-bold">{{ q.label }}</div>
                        <div class="text-[10px] uppercase tracking-[0.1em] text-[#4A4A4A] mb-2">
                            {{ resultsData.summary[q.id]?.count || 0 }} RESPUESTAS
                        </div>
                        <div v-if="resultsData.summary[q.id]?.options && Object.keys(resultsData.summary[q.id].options).length" class="space-y-1.5">
                            <div v-for="(cnt, opt) in resultsData.summary[q.id].options" :key="opt" class="flex items-center gap-2 text-xs">
                                <span class="w-32 truncate">{{ opt }}</span>
                                <div class="flex-1 bg-[#E6E6E6] h-3">
                                    <div
                                        class="bg-[#FA4A28] h-3"
                                        :style="{ width: Math.min(100, Math.round((cnt / Math.max(1, resultsData.responses_count)) * 100)) + '%' }"
                                    ></div>
                                </div>
                                <span class="w-8 text-right font-bold">{{ cnt }}</span>
                            </div>
                        </div>
                        <div v-if="q.type === 'scale' && resultsData.summary[q.id]?.count" class="mt-2 text-[10px] font-bold uppercase tracking-[0.1em]">
                            PROMEDIO: {{ (resultsData.summary[q.id].sum / resultsData.summary[q.id].count).toFixed(2) }}
                        </div>
                    </div>
                </div>

                <div v-else class="space-y-3">
                    <div v-for="r in responsesPage.data" :key="r.id" class="bg-[#DCDCDC] rounded-[4px] p-4 text-xs space-y-1">
                        <div class="text-[10px] font-bold uppercase tracking-[0.1em] text-[#4A4A4A] mb-2">
                            #{{ r.id }} · {{ formatDate(r.created_at) }}
                        </div>
                        <div v-for="q in resultsData.questions" :key="q.id">
                            <span class="font-bold">{{ q.label }}:</span>
                            <span class="ml-1">
                                {{ Array.isArray(r.answers_json[q.id]) ? r.answers_json[q.id].join(', ') : (r.answers_json[q.id] ?? '—') }}
                            </span>
                        </div>
                    </div>
                    <div v-if="responsesPage.last_page > 1" class="flex justify-end gap-3 text-[10px] font-bold uppercase">
                        <button :disabled="responsesPage.current_page <= 1" @click="loadResponsesPage(responsesPage.current_page - 1)" class="px-3 py-1 border border-[#111111] disabled:opacity-30">←</button>
                        <span>{{ responsesPage.current_page }} / {{ responsesPage.last_page }}</span>
                        <button :disabled="responsesPage.current_page >= responsesPage.last_page" @click="loadResponsesPage(responsesPage.current_page + 1)" class="px-3 py-1 border border-[#111111] disabled:opacity-30">→</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
