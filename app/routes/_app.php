<?php

// ─── Autenticação (rotas públicas) ───────────────────────────────────────────
app()->get('/auth/login',                  'AuthController@showLogin');
app()->post('/auth/login',                 'AuthController@login');
app()->post('/auth/logout',                'AuthController@logout');
app()->get('/auth/logout',                 'AuthController@logout'); // fallback GET (ex: refresh pós-logout)
app()->get('/auth/register',               'AuthController@showRegister');
app()->post('/auth/register',              'AuthController@register');
app()->get('/auth/terms',                  'AuthController@showTerms');
app()->post('/auth/terms/accept',          'AuthController@acceptTerms');
app()->get('/auth/terms/view',             'AuthController@viewTerms');
app()->get('/auth/forgot-password',        'AuthController@showForgotPassword');
app()->post('/auth/forgot-password',       'AuthController@forgotPassword');
app()->get('/auth/reset-password',         'AuthController@showResetPassword');
app()->post('/auth/reset-password',        'AuthController@resetPassword');

// ─── Rotas protegidas ─────────────────────────────────────────────────────────
// A autenticação é garantida pelo método __middleware() no AppController,
// que o Leaf chama automaticamente antes de qualquer action.

// Geral
app()->get('/',           'AppController@index');
app()->get('/reports',    'AppController@reports');
app()->get('/indicators', 'AppController@indicators');

// Atendimento
app()->get('/pacientes',     'AppController@pacientes');
app()->get('/consultas',     'AppController@consultas');
app()->get('/profissionais', 'AppController@profissionais');

// Infraestrutura
app()->get('/establishments', 'AppController@establishments');
app()->get('/leitos',         'AppController@leitos');
app()->get('/equipaments',    'AppController@equipaments');

// Vigilância
app()->get('/doencas', 'AppController@doencas');
app()->get('/focos',   'AppController@focos');

// Especialidades
app()->get('/especialidades',              'AppController@especialidades');
app()->post('/especialidades/store',       'AppController@storeEspecialidade');
app()->post('/especialidades/{id}/update', 'AppController@updateEspecialidade');
app()->post('/especialidades/{id}/delete', 'AppController@deleteEspecialidade');

// Configurações
app()->post('/configuracoes/vacinacao', 'AppController@updateVacinacao');

// Conta
app()->get('/perfil',                     'AppController@perfil');
app()->post('/perfil/senha',             'AppController@updateSenha');
app()->post('/perfil/solicitar-exclusao', 'AppController@solicitarExclusao');
app()->post('/usuarios/{id}/anonimizar',  'AppController@anonimizarUsuario');

// Gerenciamento de usuários (gestor)
app()->get('/usuarios',              'AppController@usuarios');
app()->post('/usuarios/{id}/update', 'AppController@updateUsuario');
app()->post('/usuarios/{id}/delete', 'AppController@deleteUsuario');

// Detalhe de estabelecimento
app()->get('/establishments/{id}', 'AppController@showEstablishment');

// Detalhe de paciente
app()->get('/pacientes/{id}', 'AppController@showPaciente');

// Detalhe de profissional
app()->get('/profissionais/{id}', 'AppController@showProfissional');

// Agendamento de consulta
app()->get('/consultas/agendar',  'AppController@agendarConsultaForm');
app()->post('/consultas/agendar', 'AppController@agendarConsulta');

// Documentos clínicos — upload e download autenticado
app()->post('/documentos/store', 'AppController@storeDocumento');
app()->get('/documentos/{id}',   'AppController@serveDocumento');

// ─── CRUD Estabelecimentos ────────────────────────────────────────────────────
app()->post('/establishments/store',       'AppController@storeEstablishment');
app()->post('/establishments/{id}/update', 'AppController@updateEstablishment');
app()->post('/establishments/{id}/delete', 'AppController@deleteEstablishment');

// ─── CRUD Doenças ─────────────────────────────────────────────────────────────
app()->post('/doencas/store',       'AppController@storeDoenca');
app()->post('/doencas/{id}/update', 'AppController@updateDoenca');
app()->post('/doencas/{id}/delete', 'AppController@deleteDoenca');

// ─── CRUD Focos ───────────────────────────────────────────────────────────────
app()->post('/focos/store',       'AppController@storeFoco');
app()->post('/focos/{id}/update', 'AppController@updateFoco');
app()->post('/focos/{id}/delete', 'AppController@deleteFoco');

// ─── CRUD Leitos ──────────────────────────────────────────────────────────────
app()->post('/leitos/store',       'AppController@storeLeito');
app()->post('/leitos/{id}/update', 'AppController@updateLeito');
app()->post('/leitos/{id}/delete', 'AppController@deleteLeito');

// ─── CRUD Equipamentos ────────────────────────────────────────────────────────
app()->post('/equipaments/store',       'AppController@storeEquipament');
app()->post('/equipaments/{id}/update', 'AppController@updateEquipament');
app()->post('/equipaments/{id}/delete', 'AppController@deleteEquipament');

// ─── CRUD Profissionais ───────────────────────────────────────────────────────
app()->post('/profissionais/{id}/update', 'AppController@updateProfissional');
app()->post('/profissionais/{id}/delete', 'AppController@deleteProfissional');

// ─── CRUD Pacientes ───────────────────────────────────────────────────────────
app()->post('/pacientes/{id}/update',                'AppController@updatePaciente');
app()->post('/pacientes/{id}/clinico',               'AppController@updateDadosClinicos');
app()->post('/pacientes/{id}/verificar-identidade',  'AppController@verificarIdentidade');
app()->post('/pacientes/{id}/delete',                'AppController@deletePaciente');

// ─── CRUD Consultas ───────────────────────────────────────────────────────────
app()->post('/consultas/store',       'AppController@storeConsulta');
app()->post('/consultas/{id}/update', 'AppController@updateConsulta');
app()->post('/consultas/{id}/delete', 'AppController@deleteConsulta');

// ─── Registros Clínicos (alergias, medicamentos, observações) ────────────────
app()->post('/pacientes/{id}/registro-clinico',         'AppController@storeRegistroClinco');
app()->post('/registros-clinicos/{id}/update',          'AppController@updateRegistroClinco');
app()->post('/registros-clinicos/{id}/delete',          'AppController@deleteRegistroClinco');

// ─── Evoluções Clínicas ───────────────────────────────────────────────────────
app()->post('/pacientes/{id}/evolucao',  'AppController@storeEvolucaoClinica');
app()->post('/evolucoes/{id}/editar',    'AppController@editarEvolucaoClinica');
