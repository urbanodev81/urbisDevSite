<script setup>
/**
 * Site › Avisos (293, ADR 0008 do Sócrates; aqui desde 01/01/2027, da WJ).
 *
 * O recado que abre numa janela para quem visita o site. Vários ao mesmo tempo,
 * num painel só ("1 de 3"). A casa escolhe o período e de quanto em quanto tempo
 * volta; o visitante fecha ou marca "Não mostrar mais" (só volta se o texto mudar).
 *
 * A prévia usa o componente Vue do pacote `urbanodev/aviso-no-site`; no site
 * (Blade) quem desenha é o `painel.js` do pacote, com o mesmo CSS.
 */
import { Head, router, useForm } from '@inertiajs/vue3';
import { computed, nextTick, ref } from 'vue';
import { Eye, Palette, Image as ImageIcon, Calendar, Repeat, Plus } from 'lucide-vue-next';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import EstadoVazio from '@/Components/EstadoVazio.vue';
import AbasDeArquivados from '@/Components/AbasDeArquivados.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TwoStepConfirm from '@/Components/TwoStepConfirm.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import TextInput from '@/Components/TextInput.vue';
import Checkbox from '@/Components/Checkbox.vue';
import Chip from '@/Components/Chip.vue';
import PainelDeAvisos from '../../../../../vendor/urbanodev/aviso-no-site/resources/js/PainelDeAvisos.vue';
import ArteDoKit from '../../../../../vendor/urbanodev/aviso-no-site/resources/js/ArteDoKit.vue';

const props = defineProps({
    avisos: { type: Array, default: () => [] },
    arquivados: { type: Boolean, default: false },
    totais: { type: Array, default: () => [0, 0] },
    kits: { type: Array, default: () => [] },
    frequencias: { type: Array, default: () => [] },
    limites: { type: Object, default: () => ({ titulo: 80, texto: 600, botao_rotulo: 40, imagem_alt: 200 }) },
    marca: { type: Object, default: () => ({}) },
});

const editando = ref(null);
const vazio = {
    titulo: '', texto: '', botao_rotulo: '', botao_link: '',
    kit: null, imagem: null, imagem_alt: '', remover_imagem: false,
    ativo: true, inicio: '', fim: '', frequencia: 'intervalo', intervalo_horas: 24, prioridade: 0,
};
const form = useForm({ ...vazio });

// "nenhuma" | "kit" | "propria": a imagem é uma OU outra.
const tipoDeImagem = ref('nenhuma');
const previaDoArquivo = ref(null);
const imagemAtual = computed(() => (editando.value && !form.remover_imagem ? editando.value.imagem : null));
const entrada = ref(null);

const escolherTipo = (tipo) => {
    tipoDeImagem.value = tipo;
    if (tipo !== 'kit') form.kit = null;
    if (tipo !== 'propria') {
        form.imagem = null;
        previaDoArquivo.value = null;
        form.remover_imagem = Boolean(editando.value?.imagem);
    } else {
        form.remover_imagem = false;
    }
};

const escolherKit = (kit) => {
    form.kit = kit.slug;
    // A sugestão só entra no que está em branco: não apaga o que já foi escrito.
    if (!form.titulo) form.titulo = kit.titulo;
    if (!form.texto) form.texto = kit.texto;
};

const aoEscolherArquivo = (e) => {
    const arquivo = e.target.files?.[0] ?? null;
    form.imagem = arquivo;
    form.remover_imagem = false;
    previaDoArquivo.value = arquivo ? URL.createObjectURL(arquivo) : null;
};

const limpar = () => {
    editando.value = null;
    tipoDeImagem.value = 'nenhuma';
    previaDoArquivo.value = null;
    form.defaults({ ...vazio });
    form.reset();
    form.clearErrors();
    if (entrada.value) entrada.value.value = '';
};

const editar = (a) => {
    limpar();
    editando.value = a;
    tipoDeImagem.value = a.kit ? 'kit' : (a.imagem ? 'propria' : 'nenhuma');
    Object.assign(form, {
        titulo: a.titulo,
        texto: a.texto,
        botao_rotulo: a.botao_rotulo || '',
        botao_link: a.botao_link || '',
        kit: a.kit,
        imagem: null,
        imagem_alt: a.imagem_alt || '',
        remover_imagem: false,
        ativo: a.ativo,
        inicio: a.inicio || '',
        fim: a.fim || '',
        frequencia: a.frequencia,
        intervalo_horas: a.intervalo_horas,
        prioridade: a.prioridade,
    });
    nextTick(() => document.getElementById('av-titulo')?.focus());
};

const salvar = () => {
    const opcoes = { preserveScroll: true, forceFormData: true, onSuccess: limpar };
    form.transform((d) => ({ ...d, ativo: d.ativo ? 1 : 0, remover_imagem: d.remover_imagem ? 1 : 0, kit: d.kit || '' }));
    form.post(editando.value ? route('painel.avisos-do-site.update', editando.value.uuid) : route('painel.avisos-do-site.store'), opcoes);
};

// Manda o estado que a pessoa pediu, e o formulário aberto acompanha: sem isso,
// salvar depois de desligar pela lista religava o aviso.
const alternar = (a) => {
    const ativo = !a.ativo;
    router.patch(route('painel.avisos-do-site.alternar', a.uuid), { ativo }, {
        preserveScroll: true,
        onSuccess: () => { if (editando.value?.uuid === a.uuid) form.ativo = ativo; },
    });
};
// Só limpa o formulário se o arquivado é o que está aberto nele.
const arquivar = (a) => router.delete(route('painel.avisos-do-site.destroy', a.uuid), {
    preserveScroll: true,
    onSuccess: () => { if (editando.value?.uuid === a.uuid) limpar(); },
});
const restaurar = (a) => router.post(route('painel.avisos-do-site.restore', a.uuid), {}, { preserveScroll: true });

// Prévia: o painel do visitante com o que está no formulário.
const kitEscolhido = computed(() => props.kits.find((k) => k.slug === form.kit) ?? null);
const previaAberta = ref(false);
const chaveDaPrevia = ref(0);
const avisoDaPrevia = computed(() => [{
    id: 'previa',
    versao: 1,
    titulo: form.titulo || 'Título do aviso',
    texto: form.texto || 'O texto do aviso aparece aqui.',
    botao: form.botao_rotulo && form.botao_link ? { rotulo: form.botao_rotulo, link: '#' } : null,
    imagem: tipoDeImagem.value === 'propria' && (previaDoArquivo.value || imagemAtual.value)
        ? { url: previaDoArquivo.value || imagemAtual.value.url, alt: form.imagem_alt }
        : null,
    kit: tipoDeImagem.value === 'kit' && kitEscolhido.value
        ? { slug: kitEscolhido.value.slug, arte: kitEscolhido.value.arte, alt: kitEscolhido.value.descricao_da_arte }
        : null,
    frequencia: form.frequencia,
    intervalo_horas: form.intervalo_horas,
    atualizado_em: new Date().toISOString(),
}]);
const verPrevia = () => {
    chaveDaPrevia.value++;
    previaAberta.value = true;
};

const SITUACAO = {
    no_ar: { rotulo: 'No ar', token: 'success', icone: 'radio' },
    agendado: { rotulo: 'Agendado', token: 'info', icone: 'calendar-clock' },
    encerrado: { rotulo: 'Encerrado', token: 'fg-subtle', icone: 'calendar-check' },
    desligado: { rotulo: 'Desligado', token: 'warning', icone: 'circle-pause' },
};

const dataHora = (v) => (v ? new Date(v).toLocaleString('pt-BR', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' }) : '');
const periodo = (a) => {
    if (!a.inicio && !a.fim) return 'Sem período: fica no ar enquanto estiver ligado';
    if (a.inicio && a.fim) return `De ${dataHora(a.inicio)} até ${dataHora(a.fim)}`;
    return a.inicio ? `A partir de ${dataHora(a.inicio)}` : `Até ${dataHora(a.fim)}`;
};
const frequenciaDe = (a) => {
    if (a.frequencia === 'intervalo') return `Fechou, volta depois de ${a.intervalo_horas} h`;
    return props.frequencias.find((f) => f.valor === a.frequencia)?.rotulo ?? a.frequencia;
};

const campoTexto = 'w-full rounded-md border-line-input bg-surface text-sm text-fg focus:border-line-strong focus:ring-2 focus:ring-accent-ring';
const ajuda = 'mt-1 text-xs text-fg-subtle';
const aba = (ativa) => [
    'inline-flex min-h-[44px] items-center gap-2 rounded-md border px-3 text-sm font-semibold',
    ativa ? 'border-accent bg-accent text-fg-on-accent' : 'border-line text-fg-muted hover:bg-surface-sunken',
];
</script>

<template>
    <Head title="Avisos do site" />

    <AuthenticatedLayout>
        <template #cabecalho><p class="font-label text-label uppercase text-fg-subtle">Site</p></template>

        <PageHeader
            titulo="Avisos do site"
            descricao="Um recado que abre para quem visita o site, como &quot;fechados de 24/12 a 02/01&quot;. Quem visita pode fechar ou marcar &quot;Não mostrar mais&quot;: aí ele só volta se você mudar o texto."
        />

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-5">
            <form v-if="!arquivados" class="h-fit rounded-lg border border-line bg-surface p-5 lg:col-span-2" @submit.prevent="salvar">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <h2 class="font-display text-xl font-bold uppercase text-fg">{{ editando ? 'Editar aviso' : 'Novo aviso' }}</h2>
                    <SecondaryButton v-if="editando" type="button" @click="limpar">Cancelar</SecondaryButton>
                </div>

                <p v-if="editando?.da_urbano" class="mb-4 rounded-md bg-info-subtle p-3 text-sm text-fg">
                    Este aviso foi criado pela Urbano Dev. Você pode editar ou desligar quando quiser.
                </p>

                <div class="space-y-4">
                    <div>
                        <InputLabel for="av-titulo" value="Título" obrigatorio />
                        <TextInput id="av-titulo" v-model="form.titulo" :maxlength="limites.titulo" placeholder="Recesso de fim de ano" required />
                        <InputError :message="form.errors.titulo" />
                    </div>

                    <div>
                        <InputLabel for="av-texto" value="Texto" obrigatorio />
                        <textarea id="av-texto" v-model="form.texto" rows="4" :maxlength="limites.texto" :class="campoTexto" required
                                  placeholder="Estamos em recesso de 24/12 a 02/01. Mensagens recebidas nesse período serão respondidas na volta." />
                        <p :class="[ajuda, 'tabular-nums']" aria-live="polite">{{ (form.texto || '').length }} / {{ limites.texto }}</p>
                        <InputError :message="form.errors.texto" />
                    </div>

                    <fieldset>
                        <legend class="mb-1 text-sm font-medium text-fg">Imagem (opcional)</legend>
                        <div class="flex flex-wrap gap-2" role="group">
                            <button type="button" :class="aba(tipoDeImagem === 'nenhuma')" :aria-pressed="tipoDeImagem === 'nenhuma'" @click="escolherTipo('nenhuma')">Sem imagem</button>
                            <button type="button" :class="aba(tipoDeImagem === 'kit')" :aria-pressed="tipoDeImagem === 'kit'" @click="escolherTipo('kit')">
                                <Palette class="h-4 w-4" aria-hidden="true" /> Arte de data
                            </button>
                            <button type="button" :class="aba(tipoDeImagem === 'propria')" :aria-pressed="tipoDeImagem === 'propria'" @click="escolherTipo('propria')">
                                <ImageIcon class="h-4 w-4" aria-hidden="true" /> Minha imagem
                            </button>
                        </div>

                        <div v-if="tipoDeImagem === 'kit'" class="mt-3 grid grid-cols-1 gap-3">
                            <button
                                v-for="k in kits"
                                :key="k.slug"
                                type="button"
                                :aria-pressed="form.kit === k.slug"
                                :class="['rounded-lg border-2 p-1.5 text-left', form.kit === k.slug ? 'border-accent' : 'border-transparent hover:border-line']"
                                @click="escolherKit(k)"
                            >
                                <ArteDoKit :arte="k.arte" :alt="k.descricao_da_arte" :nome="marca.nome" :cor="marca.cor" />
                                <span class="mt-1 block px-1 text-sm font-semibold text-fg">{{ k.nome }}</span>
                            </button>
                            <InputError :message="form.errors.kit" />
                        </div>

                        <div v-if="tipoDeImagem === 'propria'" class="mt-3 space-y-3">
                            <img v-if="previaDoArquivo || imagemAtual" :src="previaDoArquivo || imagemAtual.url" alt="" class="max-h-48 w-full rounded-md border border-line object-cover" />
                            <div>
                                <InputLabel for="av-imagem" :value="imagemAtual || previaDoArquivo ? 'Trocar imagem' : 'Enviar imagem'" />
                                <input id="av-imagem" ref="entrada" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm text-fg-muted file:mr-3 file:min-h-[44px] file:rounded-md file:border-0 file:bg-surface-sunken file:px-4 file:font-semibold file:text-fg" @change="aoEscolherArquivo" />
                                <p :class="ajuda">JPG, PNG ou WebP, até 8 MB. A imagem é reduzida e otimizada antes de ir ao site.</p>
                                <InputError :message="form.errors.imagem" />
                            </div>
                            <div>
                                <InputLabel for="av-alt" value="Descrição da imagem" obrigatorio />
                                <TextInput id="av-alt" v-model="form.imagem_alt" :maxlength="limites.imagem_alt" placeholder="Cidade à noite com fogos de artifício" />
                                <p :class="ajuda">Quem não enxerga ouve esta descrição.</p>
                                <InputError :message="form.errors.imagem_alt" />
                            </div>
                        </div>
                    </fieldset>

                    <details class="rounded-md border border-line p-3" :open="Boolean(form.botao_rotulo || form.errors.botao_link || form.errors.botao_rotulo)">
                        <summary class="min-h-[28px] cursor-pointer text-sm font-semibold text-fg">Botão (opcional)</summary>
                        <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <InputLabel for="av-botao" value="Texto do botão" />
                                <TextInput id="av-botao" v-model="form.botao_rotulo" :maxlength="limites.botao_rotulo" placeholder="Fale conosco" />
                                <InputError :message="form.errors.botao_rotulo" />
                            </div>
                            <div>
                                <InputLabel for="av-link" value="Leva para" />
                                <TextInput id="av-link" v-model="form.botao_link" maxlength="500" placeholder="https://… ou /#contato" />
                                <InputError :message="form.errors.botao_link" />
                            </div>
                        </div>
                    </details>

                    <fieldset class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <legend class="mb-1 text-sm font-medium text-fg sm:col-span-2">Período (opcional, horário de Brasília)</legend>
                        <div>
                            <InputLabel for="av-inicio" value="Começa em" />
                            <TextInput id="av-inicio" v-model="form.inicio" type="datetime-local" />
                            <InputError :message="form.errors.inicio" />
                        </div>
                        <div>
                            <InputLabel for="av-fim" value="Sai do ar em" />
                            <TextInput id="av-fim" v-model="form.fim" type="datetime-local" />
                            <InputError :message="form.errors.fim" />
                        </div>
                        <p :class="[ajuda, 'mt-0 sm:col-span-2']">Em branco, o aviso fica no ar enquanto estiver ligado.</p>
                    </fieldset>

                    <fieldset>
                        <legend class="mb-1 text-sm font-medium text-fg">Quando volta para quem já viu</legend>
                        <label v-for="f in frequencias" :key="f.valor" class="flex min-h-[44px] cursor-pointer items-center gap-2.5 text-sm text-fg">
                            <input v-model="form.frequencia" type="radio" name="av-frequencia" :value="f.valor" class="border-line-input text-accent focus:ring-accent-ring" />
                            <span>{{ f.rotulo }}</span>
                        </label>
                        <div v-if="form.frequencia === 'intervalo'" class="mt-1 flex items-center gap-2">
                            <label class="sr-only" for="av-horas">Horas até voltar</label>
                            <TextInput id="av-horas" v-model.number="form.intervalo_horas" type="number" min="1" max="720" class="!w-24 tabular-nums" />
                            <span class="text-sm text-fg-muted">horas depois de fechar</span>
                        </div>
                        <InputError :message="form.errors.frequencia || form.errors.intervalo_horas" />
                    </fieldset>

                    <div class="grid grid-cols-1 items-end gap-3 sm:grid-cols-2">
                        <div>
                            <InputLabel for="av-prioridade" value="Ordem no painel" />
                            <TextInput id="av-prioridade" v-model.number="form.prioridade" type="number" min="-100" max="100" class="tabular-nums" />
                            <p :class="ajuda">Maior aparece primeiro.</p>
                        </div>
                        <label class="flex min-h-[44px] cursor-pointer items-center gap-2.5 text-sm font-semibold text-fg">
                            <Checkbox v-model:checked="form.ativo" /> Ligado
                        </label>
                    </div>
                </div>

                <div class="mt-5 flex flex-col gap-2 sm:flex-row">
                    <SecondaryButton type="button" @click="verPrevia"><Eye class="h-4 w-4" aria-hidden="true" /> Ver como fica</SecondaryButton>
                    <PrimaryButton :disabled="form.processing" class="flex-1">
                        <Plus v-if="!editando" class="h-4 w-4" aria-hidden="true" />
                        {{ form.processing ? 'Salvando…' : (editando ? 'Salvar alterações' : 'Cadastrar aviso') }}
                    </PrimaryButton>
                </div>
            </form>

            <div :class="!arquivados ? 'lg:col-span-3' : 'lg:col-span-5'">
                <AbasDeArquivados rota="painel.avisos-do-site.index" :aberta="arquivados" :totais="totais" descricao="Avisos em uso ou arquivados" />

                <ul v-if="avisos.length" class="space-y-3">
                    <li v-for="a in avisos" :key="a.uuid" class="flex flex-wrap items-start gap-4 rounded-lg border border-line bg-surface p-4">
                        <div class="min-w-[12rem] flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="font-semibold text-fg">{{ a.titulo }}</p>
                                <Chip v-if="arquivados" rotulo="Arquivado" token="fg-subtle" />
                                <Chip v-else :rotulo="SITUACAO[a.situacao]?.rotulo" :token="SITUACAO[a.situacao]?.token" :icone="SITUACAO[a.situacao]?.icone" />
                                <Chip v-if="a.kit" rotulo="Arte de data" token="fg-subtle" icone="palette" />
                                <Chip v-if="a.da_urbano" rotulo="Criado pela Urbano Dev" token="info" />
                            </div>
                            <p class="mt-1 line-clamp-3 whitespace-pre-line text-sm text-fg-muted">{{ a.texto }}</p>
                            <p class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs tabular-nums text-fg-subtle">
                                <span class="inline-flex items-center gap-1"><Calendar class="h-3.5 w-3.5" aria-hidden="true" /> {{ periodo(a) }}</span>
                                <span class="inline-flex items-center gap-1"><Repeat class="h-3.5 w-3.5" aria-hidden="true" /> {{ frequenciaDe(a) }}</span>
                                <span v-if="a.versao > 1">texto atualizado em {{ dataHora(a.atualizado_em) }}</span>
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <SecondaryButton v-if="arquivados" type="button" @click="restaurar(a)">Restaurar</SecondaryButton>
                            <template v-else>
                                <SecondaryButton type="button" @click="alternar(a)">{{ a.ativo ? 'Desligar' : 'Ligar' }}</SecondaryButton>
                                <SecondaryButton type="button" @click="editar(a)">Editar</SecondaryButton>
                                <TwoStepConfirm rotulo="Arquivar" verbo="Arquivar" :nome="a.titulo" @confirmar="arquivar(a)" />
                            </template>
                        </div>
                    </li>
                </ul>

                <EstadoVazio
                    v-else
                    icone="megaphone"
                    :titulo="arquivados ? 'Nenhum aviso arquivado' : 'Nenhum aviso cadastrado'"
                    :descricao="arquivados ? null : 'Cadastre o primeiro, por exemplo o recesso de fim de ano.'"
                />
            </div>
        </div>

        <PainelDeAvisos
            v-if="previaAberta"
            :key="chaveDaPrevia"
            previa
            :avisos="avisoDaPrevia"
            :site="marca.site || 'previa'"
            :cor="marca.cor"
            :nome="marca.nome"
            @fechou="previaAberta = false"
        />
    </AuthenticatedLayout>
</template>
