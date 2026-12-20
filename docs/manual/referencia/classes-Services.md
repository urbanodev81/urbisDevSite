# Classes: Services

> Gerado por `docs/manual/gerar-referencia.py`. Não edite: mude o comentário no código e rode de novo.

4 classes. Índice geral em [README.md](README.md).

Pastas: [app/Services/Auth](#appservicesauth) · [app/Services/Socrates](#appservicessocrates)

## app/Services/Auth

### AparelhosConfiaveis

`AparelhosConfiaveis.php:23`

"Confiar neste aparelho" (decisão do Ricardo, 10/10/2026). Molde do `DispositivosConfiaveis` do Sócrates, com o apelido que ele pediu; o mesmo arquivo do BHD.

- `reconhecer()`: Este aparelho é confiável PARA ESTA PESSOA?. O `user_id` na consulta é a peça de segurança: sem ele, o cookie válido de uma conta dispensaria o código de outra no mesmo navegador.
- `confiar()`: Passa a confiar neste aparelho e deixa o cookie na resposta. O segredo em claro só existe aqui e no navegador; o banco guarda o sha256.
- `atual()`: O aparelho de onde este pedido saiu, se for um dos confiáveis da pessoa.
- `remover()`: Escopo pelo dono dentro do serviço: uuid de aparelho alheio não remove nada.
- `removerTodos()`: Derruba todos. Chamado pela tela e, sem passar por tela nenhuma, por toda troca de senha e todo desligamento do segundo fator: quem trocou a senha por desconfiança não pode continuar com aparelho…
- `descrever()`: "Chrome no Windows", para a pessoa reconhecer a linha na lista e para sugerir o apelido. Lista fechada: User-Agent é texto de quem pede, e daqui só sai palavra que está escrita neste arquivo.
- Outros métodos: `listar()`
- Usada por: `AparelhosConfiaveisController`, `LoginRequest`, `ProfileController`, `ShowTwoFactorChallengeController`, `StoreTwoFactorChallengeController`, `User`
- Testes: `AparelhoConfiavelTest`

### TotpService

`TotpService.php:13`

TOTP (RFC 6238) puro PHP, sem dependência externa — o mesmo arquivo do Sócrates, do USI e do Synapse, que é o molde da casa. Compatível com Google Authenticator, Authy, 1Password etc.

- `getOtpAuthUrl()`: O issuer é o nome que aparece no aplicativo autenticador.
- `codeFor()`: Só existe pra teste conseguir produzir um código válido sem ReflectionMethod (o teste de 2FA do USI precisa de reflection pra chegar no generateCode privado -- sinal de que faltava este helper).
- Outros métodos: `generateSecretKey()`, `verify()`
- Usada por: `ConfirmTwoFactorController`, `EnableTwoFactorController`, `ProfileController`, `StoreTwoFactorChallengeController`
- Testes: `AparelhoConfiavelTest`, `AvisoAoOperadorTest`, `SegundoFatorNoPainelTest`, `TwoFactorTest`

## app/Services/Socrates

### ClienteDoSocrates

`ClienteDoSocrates.php:16`

O mínimo para entregar a outbox ao Sócrates (04/11/2026, bloco 2 da 246).

- Métodos: `configurado()`, `entregarComChave()`
- Usada por: `OutboxDoSocrates`
- Testes: `AvisoAoOperadorTest`, `FinanceiroTest`

### OutboxDoSocrates

`OutboxDoSocrates.php:23`

Guarda o que o site tem a contar ao Sócrates e entrega até ele confirmar.

- `limpar()`: Apaga o que foi descartado há mais de 30 dias. Devolve quantas linhas saíram.
- Outros métodos: `registrar()`, `entregarPendentes()`
- Usada por: `AvisoAoOperador`, `CaixaDeContatos`, `EntregarOutboxDoSocrates`, `EntregarOutboxDoSocratesJob`
- Testes: `AvisoAoOperadorTest`, `RetencaoEOutboxTest`
