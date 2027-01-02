# Banco de dados

> Gerado por `docs/manual/gerar-referencia.py`. Não edite: mude o comentário no código e rode de novo.

38 tabelas, lidas do banco local depois das migrations. `?` = aceita vazio.

**Tabelas que seguram o resto** (quantas apontam para elas): [`users`](#users) (5), [`midias`](#midias) (2), [`permissions`](#permissions) (2), [`roles`](#roles) (2), [`compromissos`](#compromissos) (1)

Índice: [aparelhos_confiaveis](#aparelhos_confiaveis) · [auditorias](#auditorias) · [avisos_no_site](#avisos_no_site) · [blog_comentarios](#blog_comentarios) · [blog_imagens](#blog_imagens) · [blog_leituras](#blog_leituras) · [blog_votos](#blog_votos) · [cache](#cache) · [cache_locks](#cache_locks) · [compromisso_pagamentos](#compromisso_pagamentos) · [compromissos](#compromissos) · [configuracoes](#configuracoes) · [contatos](#contatos) · [failed_jobs](#failed_jobs) · [ips_de_acesso](#ips_de_acesso) · [job_batches](#job_batches) · [jobs](#jobs) · [lancamentos](#lancamentos) · [midia_usos](#midia_usos) · [midias](#midias) · [migrations](#migrations) · [model_has_permissions](#model_has_permissions) · [model_has_roles](#model_has_roles) · [password_reset_tokens](#password_reset_tokens) · [perguntas](#perguntas) · [permissions](#permissions) · [politicas_retencao](#politicas_retencao) · [role_has_permissions](#role_has_permissions) · [roles](#roles) · [servicos](#servicos) · [sessions](#sessions) · [socrates_outbox](#socrates_outbox) · [textos](#textos) · [users](#users) · [visitas_dias](#visitas_dias) · [visitas_marcas](#visitas_marcas) · [visitas_paginas](#visitas_paginas) · [visitas_sais](#visitas_sais)

## aparelhos_confiaveis

Model: `AparelhoConfiavel`  
Nasce em: `2026_10_10_120000_cria_aparelhos_confiaveis.php`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | bigint |  |  |  |
| `uuid` | uuid |  |  |  |
| `user_id` | bigint |  | `users` (apaga junto) |  |
| `token_hash` | varchar(64) |  |  |  |
| `apelido` | varchar(60) |  |  | O nome que a pessoa deu ao aparelho |
| `descricao` ? | varchar(120) |  |  | Navegador e sistema, lidos do User-Agent |
| `ip` ? | varchar(45) |  |  |  |
| `ultimo_uso_em` | timestamp |  |  |  |
| `expira_em` | timestamp |  |  |  |
| `created_at` ? | timestamp |  |  |  |
| `updated_at` ? | timestamp |  |  |  |

Não repete: `token_hash`, `uuid`

## auditorias

Model: `Auditoria`  
Nasce em: `2026_08_31_100110_create_auditoria_tables.php`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | bigint |  |  |  |
| `auditavel_type` | varchar(255) |  |  |  |
| `auditavel_id` | bigint |  |  |  |
| `evento` | varchar(255) |  |  | criado / alterado / removido / restaurado |
| `campo` ? | varchar(255) |  |  |  |
| `de` ? | text |  |  |  |
| `para` ? | text |  |  |  |
| `user_id` ? | bigint |  | `users` (vira vazio) |  |
| `user_nome` ? | varchar(255) |  |  | Preservado: a trilha sobrevive à anonimização do autor |
| `ip` ? | varchar(45) |  |  |  |
| `user_agent` ? | varchar(255) |  |  |  |
| `ocorreu_em` | timestamptz |  |  |  |
| `created_at` ? | timestamp |  |  |  |

## avisos_no_site

Nasce em: `pacote urbanodev/aviso-no-site`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | bigint |  |  |  |
| `uuid` | uuid |  |  |  |
| `escopo` ? | varchar(64) |  |  |  |
| `titulo` | varchar(120) |  |  |  |
| `texto` | text |  |  |  |
| `botao_rotulo` ? | varchar(60) |  |  |  |
| `botao_link` ? | varchar(500) |  |  |  |
| `imagem_midia_id` ? | bigint |  | `midias` (vira vazio) |  |
| `imagem_alt` ? | varchar(300) |  |  |  |
| `kit` ? | varchar(40) |  |  |  |
| `ativo` | boolean | `false` |  |  |
| `inicio` ? | timestamp |  |  |  |
| `fim` ? | timestamp |  |  |  |
| `frequencia` | varchar(20) | `'intervalo'` |  |  |
| `intervalo_horas` | smallint | `'24'` |  |  |
| `prioridade` | smallint | `'0'` |  |  |
| `versao` | integer | `1` |  |  |
| `atualizado_em` ? | timestamp |  |  |  |
| `origem` | varchar(20) | `'cliente'` |  |  |
| `autor_id` ? | varchar(36) |  |  |  |
| `created_at` ? | timestamp |  |  |  |
| `updated_at` ? | timestamp |  |  |  |
| `deleted_at` ? | timestamp |  |  |  |

Não repete: `uuid`

## blog_comentarios

Model: `BlogComentario`  
Nasce em: `2026_11_06_100000_cria_leitores_do_blog.php`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | bigint |  |  |  |
| `uuid` | uuid |  |  |  |
| `slug` | varchar(120) |  |  |  |
| `nome` | varchar(120) |  |  |  |
| `email` | varchar(255) |  |  | nunca aparece no site |
| `origem` | varchar(12) | `'formulario'` |  | formulario / linkedin |
| `linkedin_sub` ? | varchar(120) |  |  | id OIDC do LinkedIn, quando veio de lá |
| `corpo` | text |  |  |  |
| `consentimento_em` ? | timestamp |  |  | aceite LGPD no envio |
| `status` | varchar(10) | `'pendente'` |  | pendente / aprovado / recusado |
| `moderado_por` ? | bigint |  | `users` (vira vazio) |  |
| `moderado_em` ? | timestamp |  |  |  |
| `resposta` ? | text |  |  | da equipe, aparece como urbisDev |
| `respondido_por` ? | bigint |  | `users` (vira vazio) |  |
| `respondido_em` ? | timestamp |  |  |  |
| `email_enviado_em` ? | timestamp |  |  | aviso à equipe |
| `created_at` ? | timestamp |  |  |  |
| `updated_at` ? | timestamp |  |  |  |
| `deleted_at` ? | timestamp |  |  |  |

Não repete: `uuid`

## blog_imagens

Nasce em: `2026_11_05_100000_cria_textos_do_blog.php`, mudada em mais 1

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | bigint |  |  |  |
| `uuid` | uuid |  |  |  |
| `caminho` | varchar(255) |  |  | no disco public: blog/AAAA/MM/<uuid>.webp |
| `tipo` | varchar(10) | `'texto'` |  | texto / capa |
| `largura` | integer |  |  |  |
| `altura` | integer |  |  |  |
| `bytes` | integer |  |  |  |
| `nome_original` ? | varchar(255) |  |  |  |
| `user_id` ? | bigint |  | `users` (vira vazio) |  |
| `created_at` ? | timestamp |  |  |  |
| `updated_at` ? | timestamp |  |  |  |

Não repete: `caminho`, `uuid`

## blog_leituras

Nasce em: `2026_11_06_100000_cria_leitores_do_blog.php`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | bigint |  |  |  |
| `slug` | varchar(120) |  |  |  |
| `dia` | date |  |  |  |
| `total` | integer | `0` |  |  |

Não repete: `slug + dia`

## blog_votos

Model: `BlogVoto`  
Nasce em: `2026_11_06_100000_cria_leitores_do_blog.php`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | bigint |  |  |  |
| `slug` | varchar(120) |  |  |  |
| `util` | boolean |  |  |  |
| `faltou` ? | varchar(1000) |  |  |  |
| `created_at` | timestamp | `CURRENT_TIMESTAMP` |  |  |

## cache

Nasce em: `0001_01_01_000001_create_cache_table.php`, mudada em mais 1

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `key` | varchar(255) |  |  |  |
| `value` | text |  |  |  |
| `expiration` | integer |  |  |  |

## cache_locks

Nasce em: `0001_01_01_000001_create_cache_table.php`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `key` | varchar(255) |  |  |  |
| `owner` | varchar(255) |  |  |  |
| `expiration` | integer |  |  |  |

## compromisso_pagamentos

Model: `PagamentoDeCompromisso`  
Nasce em: `2026_11_26_100000_cria_financeiro.php`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | bigint |  |  |  |
| `compromisso_id` | bigint |  | `compromissos` (impede apagar) |  |
| `referente_a` | date |  |  |  |
| `valor_centavos` ? | bigint |  |  |  |
| `pago_em` | date |  |  |  |
| `forma` ? | varchar(20) |  |  |  |
| `observacao` ? | varchar(300) |  |  |  |
| `estornado_em` ? | timestamp |  |  |  |
| `created_at` ? | timestamp |  |  |  |
| `updated_at` ? | timestamp |  |  |  |

## compromissos

Model: `Compromisso`  
Nasce em: `2026_11_26_100000_cria_financeiro.php`  
Apontam para ela: `compromisso_pagamentos`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | bigint |  |  |  |
| `tipo` | varchar(20) |  |  |  |
| `sentido` | varchar(10) |  |  |  |
| `nome` | varchar(120) |  |  |  |
| `contraparte` ? | varchar(120) |  |  |  |
| `valor_centavos` ? | bigint |  |  |  |
| `periodicidade` | varchar(12) |  |  |  |
| `proximo_vencimento` | date |  |  |  |
| `avisar_dias_antes` | smallint | `'7'` |  |  |
| `observacao` ? | text |  |  |  |
| `arquivado_em` ? | timestamp |  |  |  |
| `aviso_enviado_para` ? | date |  |  |  |
| `aviso_atraso_em` ? | date |  |  |  |
| `created_at` ? | timestamp |  |  |  |
| `updated_at` ? | timestamp |  |  |  |

## configuracoes

Model: `Configuracao`  
Nasce em: `2026_08_31_100100_create_configuracoes_table.php`, mudada em mais 1

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | bigint |  |  |  |
| `chave` | varchar(255) |  |  |  |
| `valor` ? | text |  |  |  |
| `grupo` | varchar(30) | `'geral'` |  | contato / redes / contratacao / seo / geral |
| `created_at` ? | timestamp |  |  |  |
| `updated_at` ? | timestamp |  |  |  |

Não repete: `chave`

## contatos

Model: `Contato`  
Nasce em: `2026_11_04_100000_cria_contatos.php`, mudada em mais 1

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | bigint |  |  |  |
| `uuid` | uuid |  |  |  |
| `origem` | varchar(20) |  |  | contato / demonstracao |
| `demo` ? | varchar(40) |  |  |  |
| `texto` ? | varchar(120) |  |  |  |
| `nome` | varchar(255) |  |  |  |
| `email` ? | varchar(255) |  |  |  |
| `telefone` ? | varchar(20) |  |  |  |
| `mensagem` ? | text |  |  |  |
| `status` | varchar(20) | `'novo'` |  | novo / respondido / proposta / descartado |
| `nota` ? | text |  |  |  |
| `consentimento_em` ? | timestamp |  |  |  |
| `email_enviado_em` ? | timestamp |  |  |  |
| `email_erro` ? | varchar(500) |  |  |  |
| `created_at` ? | timestamp |  |  |  |
| `updated_at` ? | timestamp |  |  |  |
| `deleted_at` ? | timestamp |  |  |  |
| `ramo` ? | varchar(120) |  |  | o que a empresa atende, na ficha da central de chamados |

Não repete: `uuid`

## failed_jobs

Nasce em: `0001_01_01_000002_create_jobs_table.php`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | bigint |  |  |  |
| `uuid` | varchar(255) |  |  |  |
| `connection` | text |  |  |  |
| `queue` | text |  |  |  |
| `payload` | text |  |  |  |
| `exception` | text |  |  |  |
| `failed_at` | timestamp | `CURRENT_TIMESTAMP` |  |  |

Não repete: `uuid`

## ips_de_acesso

Nasce em: `2026_11_21_100000_cria_ips_de_acesso.php`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | bigint |  |  |  |
| `user_id` | bigint |  | `users` (apaga junto) |  |
| `ip_hash` | character(64) |  |  |  |
| `primeiro_em` | timestamp |  |  |  |
| `ultimo_em` | timestamp |  |  |  |

Não repete: `user_id + ip_hash`

## job_batches

Nasce em: `0001_01_01_000002_create_jobs_table.php`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | varchar(255) |  |  |  |
| `name` | varchar(255) |  |  |  |
| `total_jobs` | integer |  |  |  |
| `pending_jobs` | integer |  |  |  |
| `failed_jobs` | integer |  |  |  |
| `failed_job_ids` | text |  |  |  |
| `options` ? | text |  |  |  |
| `cancelled_at` ? | integer |  |  |  |
| `created_at` | integer |  |  |  |
| `finished_at` ? | integer |  |  |  |

## jobs

Nasce em: `0001_01_01_000002_create_jobs_table.php`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | bigint |  |  |  |
| `queue` | varchar(255) |  |  |  |
| `payload` | text |  |  |  |
| `attempts` | smallint |  |  |  |
| `reserved_at` ? | integer |  |  |  |
| `available_at` | integer |  |  |  |
| `created_at` | integer |  |  |  |

## lancamentos

Model: `Lancamento`  
Nasce em: `2026_11_06_210000_cria_lancamentos.php`, mudada em mais 1

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | bigint |  |  |  |
| `etiqueta` | varchar(60) |  |  |  |
| `titulo` | varchar(120) |  |  |  |
| `texto` | text |  |  |  |
| `url` | varchar(255) |  |  |  |
| `chamada` | varchar(40) |  |  |  |
| `secundario_url` ? | varchar(255) |  |  |  |
| `secundario` ? | varchar(40) |  |  |  |
| `nota` ? | varchar(120) |  |  |  |
| `imagem` | varchar(255) |  |  |  |
| `ordem` | smallint | `'0'` |  |  |
| `ativo` | boolean | `true` |  |  |
| `created_at` ? | timestamp |  |  |  |
| `updated_at` ? | timestamp |  |  |  |

## midia_usos

Nasce em: `2026_11_07_100000_registra_imagens_antigas_no_pacote.php`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | bigint |  |  |  |
| `midia_id` | bigint |  | `midias` (apaga junto) |  |
| `usuario_type` | varchar(255) |  |  |  |
| `usuario_id` | varchar(36) |  |  |  |
| `campo` | varchar(60) |  |  |  |
| `created_at` ? | timestamp |  |  |  |
| `updated_at` ? | timestamp |  |  |  |

Não repete: `midia_id + usuario_type + usuario_id + campo`

## midias

Nasce em: `2026_11_07_100000_registra_imagens_antigas_no_pacote.php`  
Apontam para ela: `avisos_no_site`, `midia_usos`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | bigint |  |  |  |
| `uuid` | uuid |  |  |  |
| `escopo` ? | varchar(64) |  |  |  |
| `perfil` | varchar(40) |  |  |  |
| `colecao` ? | varchar(60) |  |  |  |
| `disco` | varchar(40) |  |  |  |
| `caminho` | varchar(255) |  |  |  |
| `mime` | varchar(120) |  |  |  |
| `largura` ? | integer |  |  |  |
| `altura` ? | integer |  |  |  |
| `bytes` | integer |  |  |  |
| `sha256` | character(64) |  |  |  |
| `nome_original` ? | varchar(255) |  |  |  |
| `descricao` ? | varchar(300) |  |  |  |
| `user_id` ? | varchar(36) |  |  |  |
| `privado` | boolean | `false` |  |  |
| `quarentena_em` ? | timestamp |  |  |  |
| `expurgo_em` ? | timestamp |  |  |  |
| `created_at` ? | timestamp |  |  |  |
| `updated_at` ? | timestamp |  |  |  |

Não repete: `uuid`

## migrations

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | integer |  |  |  |
| `migration` | varchar(255) |  |  |  |
| `batch` | integer |  |  |  |

## model_has_permissions

Nasce em: `2026_08_08_174307_create_permission_tables.php`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `permission_id` | bigint |  | `permissions` (apaga junto) |  |
| `model_type` | varchar(255) |  |  |  |
| `model_id` | bigint |  |  |  |

## model_has_roles

Nasce em: `2026_08_08_174307_create_permission_tables.php`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `role_id` | bigint |  | `roles` (apaga junto) |  |
| `model_type` | varchar(255) |  |  |  |
| `model_id` | bigint |  |  |  |

## password_reset_tokens

Nasce em: `0001_01_01_000000_create_users_table.php`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `email` | varchar(255) |  |  |  |
| `token` | varchar(255) |  |  |  |
| `created_at` ? | timestamp |  |  |  |

## perguntas

Model: `Pergunta`  
Nasce em: `2026_11_08_120000_cria_perguntas.php`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | bigint |  |  |  |
| `pergunta` | varchar(200) |  |  |  |
| `explicacao` ? | varchar(300) |  |  |  |
| `ordem` | smallint | `'0'` |  |  |
| `ativo` | boolean | `true` |  |  |
| `created_at` ? | timestamp |  |  |  |
| `updated_at` ? | timestamp |  |  |  |

## permissions

Nasce em: `2026_08_08_174307_create_permission_tables.php`  
Apontam para ela: `model_has_permissions`, `role_has_permissions`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | bigint |  |  |  |
| `name` | varchar(255) |  |  |  |
| `guard_name` | varchar(255) |  |  |  |
| `created_at` ? | timestamp |  |  |  |
| `updated_at` ? | timestamp |  |  |  |

Não repete: `name + guard_name`

## politicas_retencao

Model: `PoliticaRetencao`  
Nasce em: `2026_08_31_100110_create_auditoria_tables.php`, mudada em mais 1

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | bigint |  |  |  |
| `recurso` | varchar(255) |  |  | auditoria (e, a partir do bloco 2 da 246, lead) |
| `meses` | smallint |  |  |  |
| `justificativa` ? | text |  |  |  |
| `nunca_expurgar` | boolean | `false` |  | Consentimento e prova de atendimento ao titular: a defesa da casa |
| `created_at` ? | timestamp |  |  |  |
| `updated_at` ? | timestamp |  |  |  |

Não repete: `recurso`

## role_has_permissions

Nasce em: `2026_08_08_174307_create_permission_tables.php`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `permission_id` | bigint |  | `permissions` (apaga junto) |  |
| `role_id` | bigint |  | `roles` (apaga junto) |  |

## roles

Nasce em: `2026_08_08_174307_create_permission_tables.php`  
Apontam para ela: `model_has_roles`, `role_has_permissions`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | bigint |  |  |  |
| `name` | varchar(255) |  |  |  |
| `guard_name` | varchar(255) |  |  |  |
| `created_at` ? | timestamp |  |  |  |
| `updated_at` ? | timestamp |  |  |  |

Não repete: `name + guard_name`

## servicos

Model: `Servico`  
Nasce em: `2026_11_06_200000_cria_servicos.php`, mudada em mais 2

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | bigint |  |  |  |
| `titulo` | varchar(80) |  |  |  |
| `frente` | varchar(40) |  |  |  |
| `texto` | text |  |  |  |
| `icone` | varchar(30) |  |  |  |
| `cor` | varchar(30) |  |  |  |
| `situacao` | varchar(20) | `'no_ar'` |  |  |
| `link_url` ? | varchar(255) |  |  |  |
| `link_rotulo` ? | varchar(40) |  |  |  |
| `nome_no_catalogo` ? | varchar(120) |  |  |  |
| `ordem` | smallint | `'0'` |  |  |
| `ativo` | boolean | `true` |  |  |
| `created_at` ? | timestamp |  |  |  |
| `updated_at` ? | timestamp |  |  |  |

## sessions

Nasce em: `0001_01_01_000000_create_users_table.php`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | varchar(255) |  |  |  |
| `user_id` ? | bigint |  |  |  |
| `ip_address` ? | varchar(45) |  |  |  |
| `user_agent` ? | text |  |  |  |
| `payload` | text |  |  |  |
| `last_activity` | integer |  |  |  |

## socrates_outbox

Model: `SocratesOutbox`  
Nasce em: `2026_11_04_100100_cria_outbox_do_socrates.php`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | uuid |  |  |  |
| `tipo` | varchar(60) |  |  |  |
| `payload` | json |  |  |  |
| `ocorreu_em` | timestamp |  |  |  |
| `tentativas` | smallint | `'0'` |  |  |
| `proxima_tentativa_em` | timestamp |  |  |  |
| `ultimo_erro` ? | text |  |  |  |
| `descartado_em` ? | timestamp |  |  |  |
| `created_at` ? | timestamp |  |  |  |
| `updated_at` ? | timestamp |  |  |  |

## textos

Model: `Texto`  
Nasce em: `2026_11_05_100000_cria_textos_do_blog.php`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | bigint |  |  |  |
| `uuid` | uuid |  |  |  |
| `slug` | varchar(120) |  |  |  |
| `titulo` | varchar(255) |  |  |  |
| `descricao` | varchar(300) |  |  |  |
| `corpo_html` | text |  |  |  |
| `data` | date |  |  | publica neste dia; futuro = agendado |
| `atualizado` ? | date |  |  |  |
| `rascunho` | boolean | `true` |  |  |
| `autor` ? | varchar(120) |  |  |  |
| `secao` ? | varchar(60) |  |  |  |
| `tags` ? | json |  |  |  |
| `imagem` ? | varchar(255) |  |  |  |
| `imagem_alt` ? | varchar(300) |  |  |  |
| `imagem_credito` ? | varchar(200) |  |  |  |
| `acao_texto` ? | varchar(80) |  |  |  |
| `acao_url` ? | varchar(255) |  |  |  |
| `parceiro` ? | varchar(120) |  |  |  |
| `parceiro_logo` ? | varchar(255) |  |  |  |
| `parceiro_url` ? | varchar(255) |  |  |  |
| `origem` | varchar(10) | `'painel'` |  | painel / arquivo (veio do blog:importar) |
| `created_at` ? | timestamp |  |  |  |
| `updated_at` ? | timestamp |  |  |  |
| `deleted_at` ? | timestamp |  |  |  |

Não repete: `slug`, `uuid`

## users

Model: `User`  
Nasce em: `0001_01_01_000000_create_users_table.php`, mudada em mais 6  
Apontam para ela: `aparelhos_confiaveis`, `auditorias`, `blog_comentarios`, `blog_imagens`, `ips_de_acesso`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | bigint |  |  |  |
| `name` | varchar(255) |  |  |  |
| `email` | varchar(255) |  |  |  |
| `email_verified_at` ? | timestamp |  |  |  |
| `password` | varchar(255) |  |  |  |
| `remember_token` ? | varchar(100) |  |  |  |
| `created_at` ? | timestamp |  |  |  |
| `updated_at` ? | timestamp |  |  |  |
| `uuid` ? | uuid |  |  |  |
| `telefone` ? | varchar(20) |  |  |  |
| `ativo` | boolean | `true` |  |  |
| `ultimo_acesso_em` ? | timestamp |  |  |  |
| `deleted_at` ? | timestamp |  |  |  |
| `dois_fatores_segredo` ? | text |  |  |  |
| `dois_fatores_codigos_recuperacao` ? | text |  |  |  |
| `dois_fatores_confirmado_em` ? | timestamp |  |  |  |

Não repete: `email`, `uuid`

## visitas_dias

Nasce em: `pacote urbanodev/visitas`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | bigint |  |  |  |
| `escopo` | varchar(64) | `''` |  |  |
| `data` | date |  |  |  |
| `visualizacoes` | integer | `0` |  |  |
| `visitantes` | integer | `0` |  |  |
| `robos` | integer | `0` |  |  |
| `created_at` ? | timestamp |  |  |  |
| `updated_at` ? | timestamp |  |  |  |

Não repete: `escopo + data`

## visitas_marcas

Nasce em: `pacote urbanodev/visitas`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `dia` | date |  |  |  |
| `marca` | character(64) |  |  |  |

## visitas_paginas

Nasce em: `pacote urbanodev/visitas`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `id` | bigint |  |  |  |
| `escopo` | varchar(64) | `''` |  |  |
| `data` | date |  |  |  |
| `caminho` | varchar(255) |  |  |  |
| `rota` ? | varchar(100) |  |  |  |
| `visualizacoes` | integer | `0` |  |  |
| `visitantes` | integer | `0` |  |  |
| `created_at` ? | timestamp |  |  |  |
| `updated_at` ? | timestamp |  |  |  |

Não repete: `escopo + data + caminho`

## visitas_sais

Nasce em: `pacote urbanodev/visitas`

| Coluna | Tipo | Padrão | Liga com | Nota |
|---|---|---|---|---|
| `dia` | date |  |  |  |
| `sal` | character(64) |  |  |  |
