# Mulheres que Inspiram

Plataforma de quiz de personalidade para aproximar participantes de mulheres importantes da história. A especificação inicial está em [`textoprojeto.docx`](textoprojeto.docx); orientações para futuras sessões estão em [`CODEX.md`](CODEX.md).

## Executar com Docker

Docker Desktop precisa estar instalado e iniciado.

1. Copie `.env.example` para `.env` e substitua as duas senhas por valores longos e diferentes.
2. Na pasta do projeto, execute `docker compose up --build -d`.
3. O contêiner carrega automaticamente os perfis e as perguntas iniciais na primeira execução. Crie o administrador no PowerShell sem colocar a senha no histórico do terminal:

   ```powershell
   $senhaSegura = Read-Host "Senha (mínimo 12 caracteres)" -AsSecureString
   $senhaTexto = [System.Net.NetworkCredential]::new("", $senhaSegura).Password
   $senhaTexto | docker compose exec -T app php admin/setup.php "Administradora do projeto" admin@exemplo.com.br
   Remove-Variable senhaTexto, senhaSegura
   ```

4. Abra `http://localhost:8081`; entre na administração em `http://localhost:8081/admin/login.php`.

O MariaDB carrega `database/schema.sql` na primeira inicialização do volume. O conteúdo seed cria cinco perfis históricos, características e sete perguntas; reexecutá-lo não substitui dados editados na administração.

## Executar sem Docker

Requer PHP 8.4+ com `mysqli` e MySQL/MariaDB. Ajuste `DB_HOST`, porta e credenciais no `.env`, importe `database/schema.sql`, crie um administrador com `php admin/setup.php "Nome" email senha` e carregue o conteúdo com `php database/seed.php`.

O `.env` é ignorado pelo Git. Nunca coloque credenciais reais no repositório.

## Situação atual

A aplicação contém página inicial, quiz com resultado calculado no servidor, painel administrativo para gerenciar personalidades, características, perguntas, alternativas e contas administrativas, além de relatórios por período, exportação CSV e compartilhamento de resultados por link.

O resultado usa a soma dos pesos das características selecionadas e compatíveis com cada personalidade publicada. Os resultados podem ser compartilhados por um link aleatório; o painel mostra quizzes concluídos e personalidades mais apresentadas, e permite exportar CSV por intervalo de datas.
