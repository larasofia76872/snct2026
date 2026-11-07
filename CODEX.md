# CODEX.md — orientação do projeto SNCT

## Propósito
Desenvolver uma aplicação web interativa de quiz de personalidade. Ao responder perguntas sobre gostos, interesses, valores e modo de pensar, a pessoa participante recebe como resultado uma mulher importante da história com características em comum. O projeto une entretenimento, autoconhecimento e divulgação da contribuição feminina em diferentes áreas.

## Fonte de requisitos
O documento `textoprojeto.docx` é a especificação inicial do projeto. Consulte-o quando houver dúvida sobre escopo. Este arquivo resume suas orientações para apoiar as próximas sessões; atualize-o quando decisões de implementação forem confirmadas.

## Estado conhecido
O projeto tem página inicial, quiz com cálculo de resultado no servidor, painel administrativo, relatórios com exportação CSV e compartilhamento por link. O esquema inicial está em `database/schema.sql`. O ambiente local usa PHP 8.4 + Apache e MariaDB 11.4 pelo Docker Compose. As páginas usam Bootstrap 5.3.3 e fontes externas por CDN. Não trate requisitos propostos no documento como funcionalidades já implementadas.

## Estrutura inicial e decisões registradas
- `index.php`: página pública inicial em português.
- `config/bootstrap.php`: leitura simples de `.env`, sessão e escape HTML `e()`.
- `config/database.php`: conexão `mysqli` com `utf8mb4`, aberta sob demanda.
- `config/app.php`: nome institucional, URL e fuso horário.
- `database/schema.sql`: tabelas normalizadas para administradores, personalidades, características, perguntas, alternativas, sessões, respostas e resultados.
- `quiz.php` e `resultado.php`: questionário anônimo; todas as respostas são validadas no servidor e o resultado é calculado a partir dos pesos de características.
- `admin/`: login, painel de conteúdo e comando de terminal para criar a primeira conta. A gestão de contas permite criar, editar, trocar senha e desativar administradores.
- `admin/relatorios.php`: consultas por período, totais por personalidade e exportação CSV.
- `database/seed.php`: conteúdo histórico inicial e sete perguntas, carregado no início do contêiner e sem sobrescrever registros existentes.
- `docker-compose.yml`: serviço PHP 8.4 + Apache e MariaDB 11.4 isolados, publicados apenas em `localhost:8081` e `localhost:3307`.
- `resultado.php`: token aleatório compartilhável no link; a rota valida o token antes de mostrar dados.
- `.env.example`: nomes das variáveis de configuração; copiar para `.env` no ambiente local.
- `assets/css/app.css`: paleta por variáveis CSS e estilos responsivos.
- O resultado soma as características selecionadas ponderadas pelas características das personalidades publicadas; não é uma avaliação psicológica.
- Crie a primeira conta apenas pelo terminal; o script não aceita chamadas pelo navegador e exige senha de pelo menos 12 caracteres.

## Funcionalidades previstas
- Página inicial explicando o projeto, com chamada para iniciar o quiz, descrição do funcionamento, exemplos de personalidades e valorização das contribuições das mulheres.
- Quiz acessível sem cadastro obrigatório, com perguntas e alternativas publicadas e ordenadas.
- Cálculo de compatibilidade no servidor e página de resultado com nome, imagem, área de atuação, biografia, realizações, características em comum e mensagem inspiradora. Possibilidade de refazer ou compartilhar o resultado.
- Área administrativa autenticada para cadastrar, visualizar, editar, excluir, ordenar, publicar ou ocultar perguntas, alternativas e personalidades.
- Gerenciamento de contas administrativas e controle de acesso.
- Estatísticas e relatórios de participação, quizzes concluídos e resultados apresentados.

## Dados previstos
Personalidades: nome, imagem, área de atuação, datas de nascimento/falecimento quando aplicável, biografia, realizações, características, curiosidades e referências históricas.

Perguntas: enunciado, tipo, alternativas, ordem e estado de publicação. As alternativas devem ser associadas a características usadas no cálculo de compatibilidade.

Banco de dados: usuários administrativos, personalidades, perguntas, alternativas, características, associações entre respostas/características e características/personalidades, sessões ou participantes, respostas e resultados. Aplicar normalização, chaves primárias e estrangeiras, restrições, índices e datas de criação/atualização; registrar o administrador responsável por alterações quando aplicável.

## Diretrizes técnicas solicitadas
- Front-end: HTML, CSS e JavaScript tradicional; Bootstrap; layout responsivo e acessível; CSS compartilhado, variáveis CSS para a paleta e arquivos organizados por finalidade.
- Formulários devem enviar dados via POST. JavaScript pode melhorar a interação, mas não substitui validações no servidor.
- Back-end: PHP 8.4 ou superior, organizado em poucas bibliotecas reutilizáveis, com comentários úteis em blocos e funções importantes.
- Banco: MySQL ou MariaDB, usando `utf8mb4`.
- Usar `mysqli` e prepared statements em operações SQL.
- Manter credenciais, tokens e outros segredos em `.env`; não versionar segredos. Configurações institucionais reutilizáveis devem ficar em configuração própria.
- Validar e tratar toda entrada no back-end; prevenir SQL injection, XSS e CSRF.
- Usar autenticação e autorização na área administrativa; armazenar senhas com hash seguro.
- Calcular e validar o resultado do quiz no servidor.

## Orientação para alterações futuras
1. Antes de implementar, inspecione os arquivos existentes e preserve o trabalho já presente.
2. Confira este arquivo e `textoprojeto.docx` para manter a solução alinhada aos requisitos.
3. Não invente conteúdo biográfico ou fontes históricas; use referências verificáveis quando o conteúdo for criado.
4. Não exponha credenciais em código, logs, documentação ou commits.
5. Mantenha interface e mensagens em português, salvo orientação diferente.
6. Quando uma decisão de arquitetura ou escopo for tomada, registre-a aqui para evitar inconsistências entre sessões.
