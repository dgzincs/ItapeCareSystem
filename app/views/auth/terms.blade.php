@section('title', 'Termos de Privacidade — ItapeCare')
@extends('layouts.auth')
@section('content')

<div class="w-full max-w-2xl mx-auto py-10 px-4">

    {{-- Logo --}}
    <div class="flex items-center gap-3 mb-8">
        <svg width="36" height="36" viewBox="0 0 36 36" fill="none">
            <rect width="36" height="36" rx="10" fill="#1594df"/>
            <rect x="7" y="15" width="22" height="6" rx="2" fill="white"/>
            <rect x="15" y="7" width="6" height="22" rx="2" fill="white"/>
            <circle cx="18" cy="18" r="2.5" fill="#38aef2"/>
        </svg>
        <div>
            <p class="text-xl font-bold text-neutral-900 tracking-tight leading-none">ItapeCare</p>
            <p class="text-[10px] text-neutral-400 uppercase tracking-widest mt-0.5">Gestão de Saúde</p>
        </div>
    </div>

    {{-- Aviso --}}
    @if(isset($forcar) && $forcar)
    <div class="mb-6 px-4 py-3 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-sm">
        <strong>Atenção:</strong> Antes de continuar, é necessário ler e aceitar os Termos de Privacidade abaixo. Este aceite é exigido pela Lei Geral de Proteção de Dados (LGPD — Lei 13.709/2018).
    </div>
    @endif

    {{-- Documento --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8 space-y-6 text-sm text-slate-700 leading-relaxed">

        <div>
            <h1 class="text-xl font-bold text-neutral-900 mb-1">Política de Privacidade e Termos de Uso</h1>
            <p class="text-xs text-slate-400">ItapeCare · Secretaria Municipal de Saúde de Itapetininga · Versão 1.0 · Maio de 2026</p>
        </div>

        <section>
            <h2 class="text-sm font-semibold text-neutral-800 mb-2">1. Quem somos e o que é este documento</h2>
            <p>O <strong>ItapeCare</strong> é um sistema de gestão de saúde pública desenvolvido para a Secretaria Municipal de Saúde de Itapetininga/SP. Este documento descreve quais dados pessoais coletamos, com qual finalidade, quem tem acesso a eles e quais são os seus direitos como titular, em conformidade com a <strong>Lei Geral de Proteção de Dados Pessoais (LGPD — Lei nº 13.709/2018)</strong>.</p>
        </section>

        <section>
            <h2 class="text-sm font-semibold text-neutral-800 mb-2">2. Dados coletados e finalidade</h2>
            <p class="mb-2">Coletamos os seguintes dados, estritamente necessários para a prestação dos serviços de saúde:</p>
            <div class="overflow-x-auto">
                <table class="w-full text-xs border border-slate-100 rounded-lg overflow-hidden">
                    <thead class="bg-slate-50 text-slate-500 uppercase">
                        <tr>
                            <th class="px-3 py-2 text-left font-semibold">Dado</th>
                            <th class="px-3 py-2 text-left font-semibold">Finalidade</th>
                            <th class="px-3 py-2 text-left font-semibold">Base Legal (LGPD)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr><td class="px-3 py-2">Nome completo</td><td class="px-3 py-2">Identificação do paciente</td><td class="px-3 py-2">Art. 7º, II (execução de políticas públicas)</td></tr>
                        <tr><td class="px-3 py-2">CPF</td><td class="px-3 py-2">Identificação única, prevenção de duplicidade</td><td class="px-3 py-2">Art. 7º, II</td></tr>
                        <tr><td class="px-3 py-2">Cartão Nacional de Saúde (SUS)</td><td class="px-3 py-2">Vinculação ao prontuário nacional</td><td class="px-3 py-2">Art. 7º, II</td></tr>
                        <tr><td class="px-3 py-2">Data de nascimento / Sexo</td><td class="px-3 py-2">Triagem clínica e estatísticas de saúde</td><td class="px-3 py-2">Art. 11, II (saúde pública)</td></tr>
                        <tr><td class="px-3 py-2">Endereço e telefone</td><td class="px-3 py-2">Contato e geolocalização de atendimento</td><td class="px-3 py-2">Art. 7º, II</td></tr>
                        <tr><td class="px-3 py-2 font-medium text-red-600">Alergias, medicamentos, observações clínicas</td><td class="px-3 py-2">Segurança no atendimento médico</td><td class="px-3 py-2">Art. 11, II (proteção da vida)</td></tr>
                        <tr><td class="px-3 py-2">Histórico de consultas</td><td class="px-3 py-2">Continuidade do cuidado em saúde</td><td class="px-3 py-2">Art. 11, II</td></tr>
                        <tr><td class="px-3 py-2">E-mail e senha</td><td class="px-3 py-2">Autenticação no sistema</td><td class="px-3 py-2">Art. 7º, I (consentimento)</td></tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section>
            <h2 class="text-sm font-semibold text-neutral-800 mb-2">3. Dados sensíveis de saúde (Art. 11 da LGPD)</h2>
            <p>Dados referentes à saúde são classificados como <strong>dados pessoais sensíveis</strong> pela LGPD. O ItapeCare os trata com base no Art. 11, inciso II, alíneas "b" e "f", que autoriza o tratamento para execução de políticas públicas de saúde e proteção da vida do titular. Esses dados são acessados exclusivamente por profissionais de saúde vinculados ao seu atendimento e por gestores responsáveis pela administração do sistema.</p>
        </section>

        <section>
            <h2 class="text-sm font-semibold text-neutral-800 mb-2">4. Quem tem acesso aos seus dados</h2>
            <ul class="space-y-1.5 list-disc list-inside">
                <li><strong>Você mesmo</strong> — acesso completo ao seu próprio prontuário.</li>
                <li><strong>Profissionais de saúde</strong> — acesso restrito aos dados necessários para o seu atendimento.</li>
                <li><strong>Gestores do sistema</strong> — acesso administrativo para operação do serviço público de saúde.</li>
                <li><strong>Terceiros</strong> — seus dados <strong>não são compartilhados</strong> com empresas privadas, plataformas de publicidade ou qualquer entidade fora da Secretaria Municipal de Saúde.</li>
            </ul>
        </section>

        <section>
            <h2 class="text-sm font-semibold text-neutral-800 mb-2">5. Seus direitos como titular (Art. 18 da LGPD)</h2>
            <p class="mb-2">Você tem direito a:</p>
            <ul class="space-y-1 list-disc list-inside">
                <li>Confirmar a existência de tratamento dos seus dados</li>
                <li>Acessar seus dados a qualquer momento (via perfil no sistema)</li>
                <li>Corrigir dados incompletos, inexatos ou desatualizados</li>
                <li>Solicitar a eliminação dos dados desnecessários ou excessivos</li>
                <li>Revogar o consentimento a qualquer momento</li>
                <li>Solicitar a portabilidade dos seus dados</li>
                <li>Apresentar reclamação à ANPD (Autoridade Nacional de Proteção de Dados)</li>
            </ul>
            <p class="mt-2">Para exercer seus direitos, acesse as configurações do seu perfil ou entre em contato pelo e-mail <strong>privacidade@saude.itapetininga.sp.gov.br</strong>.</p>
        </section>

        <section>
            <h2 class="text-sm font-semibold text-neutral-800 mb-2">6. Retenção e exclusão de dados</h2>
            <p>Seus dados são retidos pelo período necessário ao cumprimento da finalidade para a qual foram coletados ou conforme obrigações legais aplicáveis à área da saúde. Você pode solicitar a exclusão dos seus dados a qualquer momento, respeitadas as hipóteses de guarda obrigatória previstas em lei (ex.: prontuário médico — Lei Federal nº 9.656/1998 e Resolução CFM nº 1.638/2002).</p>
        </section>

        <section>
            <h2 class="text-sm font-semibold text-neutral-800 mb-2">7. Menores de idade</h2>
            <p>O cadastro de menores de 18 anos requer o consentimento expresso do responsável legal, nos termos do Art. 14 da LGPD. Ao aceitar estes termos em nome de um menor, o responsável declara ter autoridade legal para fazê-lo.</p>
        </section>

        <section>
            <h2 class="text-sm font-semibold text-neutral-800 mb-2">8. Segurança dos dados</h2>
            <p>Adotamos medidas técnicas para proteger seus dados, incluindo criptografia de senhas, controle de acesso por perfil de usuário e autenticação obrigatória para todas as operações. Caso identifique qualquer incidente de segurança, informe imediatamente ao suporte.</p>
        </section>

        <section>
            <h2 class="text-sm font-semibold text-neutral-800 mb-2">9. Encarregado de Dados (DPO)</h2>
            <p>O encarregado pelo tratamento de dados pessoais no ItapeCare é a Secretaria Municipal de Saúde de Itapetininga. Contato: <strong>privacidade@saude.itapetininga.sp.gov.br</strong>.</p>
        </section>

        <section class="border-t border-slate-100 pt-4">
            <p class="text-xs text-slate-400">Esta política pode ser atualizada periodicamente. Em caso de alterações relevantes, você será notificado ao acessar o sistema e será solicitado um novo aceite.</p>
        </section>

    </div>

    {{-- Formulário de aceite --}}
    <div class="mt-6 bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <form method="POST" action="/auth/terms/accept">
            {!! csrf_field() !!}
            

            @if(isset($error))
            <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-100 text-red-600 text-sm">{{ $error }}</div>
            @endif

            <p class="text-sm font-medium text-slate-700 mb-3">Consentimentos granulares — LGPD Art. 8º</p>

            <div class="divide-y divide-slate-100 border border-slate-100 rounded-lg overflow-hidden mb-4">
                <label class="flex items-start gap-3 cursor-pointer px-4 py-3 hover:bg-slate-50 transition-colors">
                    <input type="checkbox" name="aceite_dados_basicos" value="1" required
                        class="mt-0.5 h-4 w-4 rounded border-slate-300 accent-[#1594df] shrink-0">
                    <span class="text-sm text-slate-700">
                        Concordo com o tratamento dos meus <strong>dados básicos de identificação</strong>
                        (nome, CPF, e-mail, endereço) para acesso ao sistema e prestação de serviços de saúde. *
                    </span>
                </label>
                <label class="flex items-start gap-3 cursor-pointer px-4 py-3 hover:bg-slate-50 transition-colors">
                    <input type="checkbox" name="aceite_dados_saude" value="1" required
                        class="mt-0.5 h-4 w-4 rounded border-slate-300 accent-[#1594df] shrink-0">
                    <span class="text-sm text-slate-700">
                        Concordo com o tratamento dos meus <strong>dados sensíveis de saúde</strong>
                        (alergias, medicamentos, histórico clínico), conforme Art. 11, II da LGPD. *
                    </span>
                </label>
                <label class="flex items-start gap-3 cursor-pointer px-4 py-3 hover:bg-slate-50 transition-colors">
                    <input type="checkbox" name="aceite_compartilhamento" value="1" required
                        class="mt-0.5 h-4 w-4 rounded border-slate-300 accent-[#1594df] shrink-0">
                    <span class="text-sm text-slate-700">
                        Autorizo o <strong>compartilhamento dos meus dados</strong> com profissionais de saúde
                        vinculados ao meu atendimento na Secretaria Municipal de Saúde de Itapetininga. *
                    </span>
                </label>
                @if(isset($forcar) && $forcar)
                <label class="flex items-start gap-3 cursor-pointer px-4 py-3 hover:bg-slate-50 transition-colors">
                    <input type="checkbox" name="maior_idade" value="1" required
                        class="mt-0.5 h-4 w-4 rounded border-slate-300 accent-[#1594df] shrink-0">
                    <span class="text-sm text-slate-700">
                        Declaro que tenho 18 anos ou mais, ou estou agindo como responsável legal pelo titular menor de idade. *
                    </span>
                </label>
                @endif
            </div>

            <div class="flex gap-3">
                <button type="submit"
                    class="flex-1 bg-[#1594df] hover:bg-[#1280c4] text-white font-semibold py-2.5 px-4 rounded-lg text-sm transition-colors">
                    Aceitar e continuar
                </button>
                <form method="POST" action="/auth/logout" class="contents">
            {!! csrf_field() !!}
                    <button type="submit"
                        class="px-5 py-2.5 border border-slate-200 text-slate-600 text-sm rounded-lg hover:bg-slate-50 transition-colors">
                        Sair
                    </button>
                </form>
            </div>

        </form>
    </div>

    <p class="text-center text-xs text-slate-400 mt-6">
        Itapetininga · Secretaria Municipal de Saúde
    </p>

</div>

@endsection
