@extends('layouts.app')

@section('title', 'Pré-Inscrição - FONTE DE SABER')

@section('content')
    <!-- Page Header -->
    <section class="relative bg-gradient-to-r from-primary to-primary-light pt-32 pb-16 md:pt-40 md:pb-20">
        <div class="absolute inset-0 bg-[url('assets/image/pattern.png')] opacity-10"></div>
        <div class="container mx-auto px-6 text-center relative z-10">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4">Pré-Inscrições Abertas 2026-2027</h1>
            <p class="text-white/90 text-lg max-w-2xl mx-auto">Garanta a vaga do seu educando no Fonte de Saber</p>
        </div>
    </section>

    <!-- Enrollment Section -->
    <section class="py-20 bg-neutral-50">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Formulário (lado esquerdo) -->
                <div class="flex-1">
                    <div class="bg-white rounded-2xl shadow-lg p-6 md:p-8" x-data="enrollmentWizard()" x-init="initWizard">
                        <h2 class="text-2xl font-bold text-primary text-center mb-6">Formulário de Pré-Inscrição</h2>

                        <div class="bg-secondary/10 text-secondary rounded-xl p-4 mb-6 flex items-start gap-3 text-sm">
                            <x-ui.icon name="info" class="w-5 h-5 shrink-0 mt-0.5" />
                            <span>Preencha o formulário abaixo. Entraremos em contacto em até 48 horas para confirmar a matrícula.</span>
                        </div>

                        <!-- Wizard Progress Bar -->
                        <div class="relative mb-10">
                            <div class="absolute top-1/2 left-0 w-full h-1 bg-neutral-200 rounded-full -translate-y-1/2"></div>
                            <div class="absolute top-1/2 left-0 h-1 bg-[#33A9E0] rounded-full transition-all duration-300 -translate-y-1/2" :style="{ width: ( (currentStep - 1) / 3 * 100 ) + '%' }"></div>
                            <div class="relative flex justify-between">
                                <template x-for="step in steps" :key="step.number">
                                    <div class="text-center" @click="goToStep(step.number)">
                                        <div class="w-10 h-10 rounded-full flex items-center justify-center mx-auto transition-all duration-200 cursor-pointer"
                                             :class="{
                                                'bg-[#33A9E0] text-white shadow-md': currentStep === step.number,
                                                'bg-[#5A2385] text-white': step.completed,
                                                'bg-neutral-200 text-neutral-500': currentStep !== step.number && !step.completed
                                             }">
                                            <span x-text="step.number"></span>
                                        </div>
                                        <div class="text-xs font-medium mt-2" :class="{ 'text-secondary': currentStep === step.number, 'text-neutral-400': currentStep !== step.number }" x-text="step.label"></div>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- Step 1: Dados do Aluno -->
                        <div x-show="currentStep === 1" x-cloak>
                            <h3 class="text-xl font-bold text-primary mb-5 flex items-center gap-2"><x-ui.icon name="academic" class="w-5 h-5" /> Dados do Aluno</h3>
                            <div class="grid md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-sm font-medium text-neutral-700 mb-1">Nome Completo *</label>
                                    <input type="text" x-model="form.nome" class="w-full px-4 py-2 rounded-xl border border-neutral-300 focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-neutral-700 mb-1">Data de Nascimento *</label>
                                    <input type="date" x-model="form.data_nascimento" @change="validateAge" class="w-full px-4 py-2 rounded-xl border border-neutral-300 focus:border-secondary focus:ring-2 focus:ring-secondary/20 transition" required>
                                    <p class="text-xs text-neutral-400 mt-1" x-show="idadeCalculada" x-text="idadeCalculada"></p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-neutral-700 mb-1">Nível de Ensino *</label>
                                    <select x-model="form.nivel" @change="updateClassesAndCourses" class="w-full px-4 py-2 rounded-xl border border-neutral-300 focus:border-secondary">
                                        <option value="">Selecionar...</option>
                                        <option value="infantil">Educação Infantil</option>
                                        <option value="fundamental">Ensino Fundamental (1º ao 6º)</option>
                                        <option value="primeiro_ciclo">1º Ciclo (7ª a 9ª)</option>
                                        <option value="segundo_ciclo">2º Ciclo (10ª a 12ª)</option>
                                        <option value="tecnico">Ensino Técnico</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-neutral-700 mb-1">Classe Pretendida *</label>
                                    <select x-model="form.classe" class="w-full px-4 py-2 rounded-xl border border-neutral-300 focus:border-secondary" :disabled="!form.nivel">
                                        <option value="">Selecione o nível primeiro</option>
                                        <template x-for="c in classesDisponiveis" :key="c.value">
                                            <option :value="c.value" x-text="c.label"></option>
                                        </template>
                                    </select>
                                </div>
                                <div x-show="form.nivel === 'tecnico' || form.nivel === 'segundo_ciclo'">
                                    <label class="block text-sm font-medium text-neutral-700 mb-1">Curso Pretendido *</label>
                                    <select x-model="form.curso" class="w-full px-4 py-2 rounded-xl border border-neutral-300 focus:border-secondary">
                                        <option value="">Selecionar curso</option>
                                        <template x-for="c in cursosDisponiveis" :key="c.value">
                                            <option :value="c.value" x-text="c.label"></option>
                                        </template>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-neutral-700 mb-1">Ano Lectivo *</label>
                                    <select x-model="form.ano_lectivo" class="w-full px-4 py-2 rounded-xl border border-neutral-300">
                                        <option value="2026-2027">2026-2027</option>
                                        <option value="2027-2028">2027-2028</option>
                                    </select>
                                </div>
                            </div>
                            <div class="flex justify-end mt-8">
                                <button type="button" @click="nextStep" class="bg-secondary text-white px-6 py-2 rounded-full hover:bg-secondary-dark transition">Seguinte →</button>
                            </div>
                        </div>

                        <!-- Step 2: Encarregado -->
                        <div x-show="currentStep === 2" x-cloak>
                            <h3 class="text-xl font-bold text-primary mb-5 flex items-center gap-2"><x-ui.icon name="users" class="w-5 h-5" /> Dados do Encarregado</h3>
                            <div class="grid md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-sm font-medium text-neutral-700 mb-1">Nome Completo *</label>
                                    <input type="text" x-model="form.encarregado_nome" class="w-full px-4 py-2 rounded-xl border border-neutral-300" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-neutral-700 mb-1">Grau de Parentesco *</label>
                                    <select x-model="form.parentesco" class="w-full px-4 py-2 rounded-xl border border-neutral-300">
                                        <option value="">Selecionar</option>
                                        <option>Pai</option><option>Mãe</option><option>Tio/Tia</option><option>Avô/Avó</option><option>Irmão/Irmã</option><option>Outro</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-neutral-700 mb-1">Telefone Principal *</label>
                                    <div class="flex gap-1">
                                        <span class="inline-flex items-center px-3 bg-neutral-100 border border-r-0 border-neutral-300 rounded-l-xl">+244</span>
                                        <input type="tel" x-model="form.telefone" class="flex-1 px-4 py-2 rounded-r-xl border border-neutral-300 focus:border-secondary" placeholder="923 456 789" required>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-neutral-700 mb-1">Telefone Secundário (opcional)</label>
                                    <div class="flex gap-1">
                                        <span class="inline-flex items-center px-3 bg-neutral-100 border border-r-0 border-neutral-300 rounded-l-xl">+244</span>
                                        <input type="tel" x-model="form.telefone2" class="flex-1 px-4 py-2 rounded-r-xl border border-neutral-300" placeholder="912 345 678">
                                    </div>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-neutral-700 mb-1">E-mail *</label>
                                    <input type="email" x-model="form.email" class="w-full px-4 py-2 rounded-xl border border-neutral-300" required>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-neutral-700 mb-1">Morada de Residência *</label>
                                    <input type="text" x-model="form.morada" class="w-full px-4 py-2 rounded-xl border border-neutral-300" placeholder="Ex: Cazenga, Avenida Ngalo-Kilungu" required>
                                </div>
                            </div>
                            <div class="flex justify-between mt-8">
                                <button type="button" @click="prevStep" class="border border-neutral-300 text-neutral-700 px-6 py-2 rounded-full hover:bg-neutral-100 transition">← Anterior</button>
                                <button type="button" @click="nextStep" class="bg-secondary text-white px-6 py-2 rounded-full hover:bg-secondary-dark transition">Seguinte →</button>
                            </div>
                        </div>

                        <!-- Step 3: Perfil & NEE -->
                        <div x-show="currentStep === 3" x-cloak>
                            <h3 class="text-xl font-bold text-primary mb-5 flex items-center gap-2"><x-ui.icon name="clipboard" class="w-5 h-5" /> Perfil Escolar & Necessidades Educativas</h3>
                            <div class="grid md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-sm font-medium text-neutral-700 mb-1">Escola de Origem</label>
                                    <input type="text" x-model="form.escola_origem" class="w-full px-4 py-2 rounded-xl border border-neutral-300">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-neutral-700 mb-1">Motivo da Transferência / Inscrição</label>
                                    <select x-model="form.motivo" class="w-full px-4 py-2 rounded-xl border border-neutral-300">
                                        <option value="">Selecionar</option>
                                        <option>Escolha Própria</option><option>Mudança de Residência</option><option>Expulsão</option><option>Familiar na escola</option><option>Outro</option>
                                    </select>
                                </div>
                            </div>
                            <div x-show="form.motivo === 'Outro'" class="mt-3">
                                <label class="block text-sm font-medium text-neutral-700 mb-1">Descreva o motivo</label>
                                <textarea x-model="form.motivo_outro" rows="2" class="w-full px-4 py-2 rounded-xl border border-neutral-300"></textarea>
                            </div>

                            <div class="mt-6 p-4 bg-neutral-50 rounded-xl border border-neutral-200">
                                <h4 class="font-bold text-primary mb-2">Necessidades Educativas Especiais (NEE)</h4>
                                <p class="text-sm text-neutral-500 mb-3">O Fonte de Saber é uma escola inclusiva. Selecione as necessidades do aluno, caso se aplique:</p>
                                <div class="flex flex-wrap gap-4">
                                    <label class="inline-flex items-center gap-2"><input type="checkbox" x-model="form.nee_autismo"> Autismo</label>
                                    <label class="inline-flex items-center gap-2"><input type="checkbox" x-model="form.nee_cognitivo"> Défice Cognitivo</label>
                                    <label class="inline-flex items-center gap-2"><input type="checkbox" x-model="form.nee_outro"> Outras NEE</label>
                                </div>
                                <div x-show="form.nee_autismo || form.nee_cognitivo || form.nee_outro" class="mt-3">
                                    <label class="block text-sm font-medium text-neutral-700 mb-1">Descrição das NEE</label>
                                    <textarea x-model="form.descricao_nee" rows="2" class="w-full px-4 py-2 rounded-xl border border-neutral-300" placeholder="Laudos, adaptações necessárias, acompanhamento terapêutico..."></textarea>
                                </div>
                            </div>
                            <div class="mt-5">
                                <label class="block text-sm font-medium text-neutral-700 mb-1">Observações Adicionais</label>
                                <textarea x-model="form.observacoes" rows="2" class="w-full px-4 py-2 rounded-xl border border-neutral-300" placeholder="Informações relevantes que deseja partilhar..."></textarea>
                            </div>
                            <div class="flex justify-between mt-8">
                                <button type="button" @click="prevStep" class="border border-neutral-300 text-neutral-700 px-6 py-2 rounded-full hover:bg-neutral-100 transition">← Anterior</button>
                                <button type="button" @click="nextStep" class="bg-secondary text-white px-6 py-2 rounded-full hover:bg-secondary-dark transition">Seguinte →</button>
                            </div>
                        </div>

                        <!-- Step 4: Documentos e Submissão -->
                        <div x-show="currentStep === 4" x-cloak>
                            <h3 class="text-xl font-bold text-primary mb-5 flex items-center gap-2"><x-ui.icon name="document" class="w-5 h-5" /> Anexar Documentos</h3>
                            <p class="text-sm text-neutral-500 mb-4">Se pretender, anexe os documentos de identificação. Apenas imagens (JPG, PNG) ou PDF até 5MB.</p>
                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-neutral-700 mb-2">BI / Cédula do Aluno (opcional)</label>
                                    <div class="relative border-2 border-dashed border-neutral-300 rounded-xl p-4 text-center hover:border-secondary transition">
                                        <input type="file" @change="handleFile($event, 'aluno')" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                        <x-ui.icon name="image" class="w-8 h-8 mx-auto text-neutral-400" />
                                        <p class="text-sm text-neutral-500 mt-1" x-text="files.aluno.nome || 'Escolher ficheiro'"></p>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-neutral-700 mb-2">BI do Encarregado (opcional)</label>
                                    <div class="relative border-2 border-dashed border-neutral-300 rounded-xl p-4 text-center hover:border-secondary transition">
                                        <input type="file" @change="handleFile($event, 'encarregado')" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                        <x-ui.icon name="image" class="w-8 h-8 mx-auto text-neutral-400" />
                                        <p class="text-sm text-neutral-500 mt-1" x-text="files.encarregado.nome || 'Escolher ficheiro'"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-6">
                                <label class="inline-flex items-center gap-2">
                                    <input type="checkbox" x-model="form.termos" required>
                                    <span class="text-sm text-neutral-600">Declaro que as informações acima são verdadeiras e estou ciente de que a pré-inscrição está sujeita a confirmação de vaga e análise de documentação. *</span>
                                </label>
                            </div>
                            <div class="flex justify-between mt-8">
                                <button type="button" @click="prevStep" class="border border-neutral-300 text-neutral-700 px-6 py-2 rounded-full hover:bg-neutral-100 transition">← Anterior</button>
                                <button type="button" @click="submitForm" class="bg-green-600 text-white px-8 py-2 rounded-full hover:bg-green-700 transition shadow-md">Submeter Pré-Inscrição</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar (direita) -->
                <div class="lg:w-80 space-y-6">
                    <div class="bg-white rounded-2xl p-6 shadow-md border border-neutral-200">
                        <h3 class="font-bold text-primary text-lg mb-4 flex items-center gap-2"><x-ui.icon name="clipboard" class="w-5 h-5" /> Documentos Necessários</h3>
                        <ul class="space-y-2 text-sm text-neutral-600">
                            <li class="flex items-center gap-2"><x-ui.icon name="check" class="w-4 h-4 text-green-500" /> Bilhete de Identidade do Educando</li>
                            <li class="flex items-center gap-2"><x-ui.icon name="check" class="w-4 h-4 text-green-500" /> Bilhete de Identidade do Encarregado</li>
                            <li class="flex items-center gap-2"><x-ui.icon name="check" class="w-4 h-4 text-green-500" /> Certificado de Habilitações</li>
                            <li class="flex items-center gap-2"><x-ui.icon name="check" class="w-4 h-4 text-green-500" /> 2 Fotografias tipo passe</li>
                            <li class="flex items-center gap-2"><x-ui.icon name="check" class="w-4 h-4 text-green-500" /> Atestado Médico</li>
                        </ul>
                    </div>
                    <div class="bg-white rounded-2xl p-6 shadow-md border border-neutral-200">
                        <h3 class="font-bold text-primary text-lg mb-4 flex items-center gap-2"><x-ui.icon name="calendar" class="w-5 h-5" /> Calendário</h3>
                        <ul class="space-y-2 text-sm text-neutral-600">
                            <li><span class="font-medium">Pré-Inscrições:</span> Até 30 de Junho</li>
                            <li><span class="font-medium">Matrículas:</span> Data a anunciar</li>
                            <li><span class="font-medium">Início das Aulas:</span> Data a anunciar</li>
                        </ul>
                    </div>
                    <div class="bg-gradient-to-br from-primary to-primary-light text-white rounded-2xl p-6 shadow-md">
                        <h3 class="font-bold text-lg mb-3 flex items-center gap-2"><x-ui.icon name="help" class="w-5 h-5" /> Precisa de Ajuda?</h3>
                        <p class="text-sm text-white/80 mb-3">Entre em contacto connosco:</p>
                        <p class="flex items-center gap-2 text-sm"><x-ui.icon name="phone" class="w-4 h-4" /> (+244) 945265885 | 99818767</p>
                        <p class="flex items-center gap-2 text-sm mt-2"><x-ui.icon name="email" class="w-4 h-4" /> fonte.saber@escola.ao</p>
                        <a href="{{ route('home') }}#contacto" class="mt-4 inline-block w-full text-center bg-secondary text-primary font-bold py-2 rounded-full hover:bg-secondary-dark transition">Contactar-nos</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    function enrollmentWizard() {
        return {
            currentStep: 1,
            steps: [
                { number: 1, label: 'Aluno', completed: false },
                { number: 2, label: 'Encarregado', completed: false },
                { number: 3, label: 'Perfil & NEE', completed: false },
                { number: 4, label: 'Documentos', completed: false }
            ],
            form: {
                nome: '', data_nascimento: '', nivel: '', classe: '', curso: '', ano_lectivo: '2026-2027',
                encarregado_nome: '', parentesco: '', telefone: '', telefone2: '', email: '', morada: '',
                escola_origem: '', motivo: '', motivo_outro: '',
                nee_autismo: false, nee_cognitivo: false, nee_outro: false, descricao_nee: '',
                observacoes: '', termos: false
            },
            files: { aluno: { file: null, nome: '' }, encarregado: { file: null, nome: '' } },
            idadeCalculada: '',
            classesDisponiveis: [],
            cursosDisponiveis: [],

            classesMap: {
                infantil: [
                    { value: 'bercario', label: 'Berçário (3-12 meses)' },
                    { value: 'sala_1_ano', label: 'Sala de 1 Ano' },
                    { value: 'sala_2_anos', label: 'Sala de 2 Anos' },
                    { value: 'iniciacao', label: 'Iniciação (3-5 anos)' }
                ],
                fundamental: [
                    { value: '1_classe', label: '1ª Classe' }, { value: '2_classe', label: '2ª Classe' },
                    { value: '3_classe', label: '3ª Classe' }, { value: '4_classe', label: '4ª Classe' },
                    { value: '5_classe', label: '5ª Classe' }, { value: '6_classe', label: '6ª Classe' }
                ],
                primeiro_ciclo: [
                    { value: '7_classe', label: '7ª Classe' }, { value: '8_classe', label: '8ª Classe' }, { value: '9_classe', label: '9ª Classe' }
                ],
                segundo_ciclo: [
                    { value: '10_classe', label: '10ª Classe' }, { value: '11_classe', label: '11ª Classe' }, { value: '12_classe', label: '12ª Classe' }
                ],
                tecnico: [
                    { value: '10_tecnico', label: '10ª Técnico' }, { value: '11_tecnico', label: '11ª Técnico' },
                    { value: '12_tecnico', label: '12ª Técnico' }, { value: '13_tecnico', label: '13ª Técnico' }
                ]
            },
            cursosMap: {
                segundo_ciclo: [
                    { value: 'ciencias_fisicas_biologicas', label: 'Ciências Físicas e Biológicas' },
                    { value: 'ciencias_juridicas_economicas', label: 'Ciências Jurídicas e Económicas' },
                    { value: 'ciencias_sociais_humanas', label: 'Ciências Sociais e Humanas' }
                ],
                tecnico: [
                    { value: 'informatica', label: 'Informática' }, { value: 'enfermagem', label: 'Enfermagem' },
                    { value: 'analises_clinicas', label: 'Análises Clínicas' }, { value: 'farmacia', label: 'Farmácia' },
                    { value: 'gestao', label: 'Gestão Empresarial' }, { value: 'electricidade', label: 'Electricidade' }
                ]
            },

            initWizard() {
                // inicializa (pode carregar dados salvos se necessário)
            },
            validateAge() {
                if (!this.form.data_nascimento) return;
                const birth = new Date(this.form.data_nascimento);
                const today = new Date();
                let months = (today.getFullYear() - birth.getFullYear()) * 12 + (today.getMonth() - birth.getMonth());
                if (today.getDate() < birth.getDate()) months--;
                if (months < 3) {
                    alert('O aluno deve ter pelo menos 3 meses de idade.');
                    this.form.data_nascimento = '';
                    this.idadeCalculada = '';
                    return;
                }
                const years = Math.floor(months / 12);
                const remMonths = months % 12;
                if (years > 0) this.idadeCalculada = `${years} ano${years>1?'s':''} ${remMonths>0?`e ${remMonths} mês${remMonths>1?'es':''}`:''}`;
                else this.idadeCalculada = `${months} mês${months>1?'es':''}`;
            },
            updateClassesAndCourses() {
                const nivel = this.form.nivel;
                this.classesDisponiveis = this.classesMap[nivel] || [];
                this.form.classe = '';
                if (nivel === 'tecnico' || nivel === 'segundo_ciclo') {
                    this.cursosDisponiveis = this.cursosMap[nivel] || [];
                    this.form.curso = '';
                } else {
                    this.cursosDisponiveis = [];
                    this.form.curso = '';
                }
            },
            nextStep() {
                if (!this.validateStep()) return;
                // marcar passo atual como completo
                this.steps[this.currentStep-1].completed = true;
                if (this.currentStep < 4) {
                    this.currentStep++;
                }
            },
            prevStep() {
                if (this.currentStep > 1) {
                    this.currentStep--;
                }
            },
            goToStep(step) {
                if (step < this.currentStep) {
                    this.currentStep = step;
                } else {
                    // só permite avançar se os anteriores estão completos (validação simples)
                    for (let i = this.currentStep; i < step; i++) {
                        if (!this.validateStep()) return;
                        this.steps[i-1].completed = true;
                    }
                    this.currentStep = step;
                }
            },
            validateStep() {
                // validação simplificada: poderia ser mais detalhada
                if (this.currentStep === 1) {
                    if (!this.form.nome || !this.form.data_nascimento || !this.form.nivel || !this.form.classe) {
                        alert('Preencha todos os campos obrigatórios do aluno.');
                        return false;
                    }
                    if (this.form.nivel === 'tecnico' && !this.form.curso) {
                        alert('Selecione o curso técnico pretendido.');
                        return false;
                    }
                }
                if (this.currentStep === 2) {
                    if (!this.form.encarregado_nome || !this.form.parentesco || !this.form.telefone || !this.form.email || !this.form.morada) {
                        alert('Preencha todos os campos obrigatórios do encarregado.');
                        return false;
                    }
                }
                if (this.currentStep === 3) {
                    // sem campos obrigatórios, mas se tiver NEE selecionada pede descrição
                    if ((this.form.nee_autismo || this.form.nee_cognitivo || this.form.nee_outro) && !this.form.descricao_nee) {
                        alert('Por favor, descreva as Necessidades Educativas Especiais do aluno.');
                        return false;
                    }
                }
                return true;
            },
            handleFile(event, type) {
                const file = event.target.files[0];
                if (!file) return;
                const maxSize = 5 * 1024 * 1024;
                const allowed = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg'];
                if (!allowed.includes(file.type)) {
                    alert('Formato inválido. Use PDF, JPG ou PNG.');
                    return;
                }
                if (file.size > maxSize) {
                    alert('Ficheiro demasiado grande (máx 5MB).');
                    return;
                }
                this.files[type] = { file: file, nome: file.name };
            },
            async submitForm() {
                if (!this.form.termos) {
                    alert('Aceite os termos para submeter a pré-inscrição.');
                    return;
                }
                if (!this.validateStep()) return;

                const formData = new FormData();
                for (let [key, val] of Object.entries(this.form)) {
                    formData.append(key, val);
                }
                if (this.files.aluno.file) formData.append('ficheiro_aluno', this.files.aluno.file);
                if (this.files.encarregado.file) formData.append('ficheiro_encarregado', this.files.encarregado.file);

                try {
                    // Simulação de envio – substituir pela rota real do backend
                    // const response = await fetch('{{ route("matriculas.submit") }}', { method: 'POST', body: formData });
                    // const data = await response.json();
                    // if (data.success) { alert('Pré-inscrição enviada com sucesso! Entraremos em contacto.'); location.reload(); }
                    // else alert(data.message || 'Erro ao enviar.');
                    alert('Pré-inscrição enviada com sucesso! Entraremos em contacto em breve.');
                    // reset form
                    window.location.reload();
                } catch(e) {
                    console.error(e);
                    alert('Erro de rede. Tente novamente.');
                }
            }
        }
    }
</script>
@endpush