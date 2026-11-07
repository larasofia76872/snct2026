<?php
declare(strict_types=1);
require dirname(__DIR__) . '/config/bootstrap.php';
require dirname(__DIR__) . '/config/database.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

// Traços são categorias editoriais para o quiz, não avaliações psicológicas.
$traitNames = [
    'curiosidade', 'rigor e atenção', 'perseverança', 'criatividade',
    'coragem', 'colaboração', 'justiça social', 'liderança',
    'comunicação', 'cuidado e empatia', 'imaginação', 'espírito investigativo',
];

$people = [
    [
        'name' => 'Ada Lovelace', 'field' => 'Matemática e computação', 'birth' => '1815-12-10', 'death' => '1852-11-27',
        'biography' => 'Ada Lovelace foi uma matemática inglesa que estudou a Máquina Analítica projetada por Charles Babbage. Em suas notas publicadas em 1843, descreveu um método para calcular números de Bernoulli e refletiu sobre como uma máquina poderia manipular símbolos além de números.',
        'achievements' => 'Suas notas sobre a Máquina Analítica incluíram um algoritmo destinado à máquina e anteciparam possibilidades de uso mais amplas para a computação. Seu trabalho é estudado na história da computação.',
        'curiosities' => 'Ada era filha do poeta Lord Byron e recebeu uma educação incomum em matemática e ciências para uma mulher de sua época.',
        'references' => "Computer History Museum — Ada Lovelace\nhttps://www.computerhistory.org/babbage/adalovelace",
        'message' => 'A imaginação também pode abrir caminhos para novas ideias.',
        'traits' => ['curiosidade', 'rigor e atenção', 'criatividade', 'imaginação', 'espírito investigativo'],
        'image' => 'assets/images/profiles/ada-lovelace.svg',
    ],
    [
        'name' => 'Marie Curie', 'field' => 'Física e química', 'birth' => '1867-11-07', 'death' => '1934-07-04',
        'biography' => 'Marie Skłodowska Curie foi uma física e química nascida em Varsóvia. Em Paris, desenvolveu pesquisas sobre radioatividade com Pierre Curie. O trabalho do casal levou à identificação dos elementos polônio e rádio. Depois da morte de Pierre, Marie continuou suas pesquisas e tornou-se uma das cientistas mais reconhecidas de seu tempo.',
        'achievements' => 'Recebeu o Nobel de Física de 1903, compartilhado com Pierre Curie e Henri Becquerel, e o Nobel de Química de 1911 por suas pesquisas sobre rádio e polônio. Organizou unidades móveis de radiografia durante a Primeira Guerra Mundial.',
        'curiosities' => 'Foi a primeira pessoa a receber dois Prêmios Nobel em áreas científicas diferentes.',
        'references' => "Nobel Prize — Marie Curie: Facts\nhttps://www.nobelprize.org/prizes/physics/1903/marie-curie/facts/\nNobel Prize — Marie Curie: Biographical\nhttps://www.nobelprize.org/prizes/chemistry/1911/marie-curie/biographical/",
        'message' => 'A dedicação ao conhecimento pode transformar a compreensão do mundo.',
        'traits' => ['curiosidade', 'rigor e atenção', 'perseverança', 'coragem', 'espírito investigativo'],
        'image' => 'assets/images/profiles/marie-curie.svg',
    ],
    [
        'name' => 'Katherine Johnson', 'field' => 'Matemática e exploração espacial', 'birth' => '1918-08-26', 'death' => '2020-02-24',
        'biography' => 'Katherine Coleman Goble Johnson foi uma matemática estadunidense que trabalhou no NACA e na NASA. Seus cálculos de trajetórias contribuíram para missões espaciais tripuladas, incluindo o voo orbital de John Glenn e as missões Apollo. Ela trabalhou na NASA por 33 anos, enfrentando as barreiras de segregação racial e de gênero de sua época.',
        'achievements' => 'Calculou trajetórias de voos espaciais e coassinou relatórios técnicos. Em 2015 recebeu a Medalha Presidencial da Liberdade; em 2019 recebeu a Medalha de Ouro do Congresso dos Estados Unidos.',
        'curiosities' => 'John Glenn pediu que Katherine conferisse os cálculos do computador eletrônico antes de seu voo orbital em 1962.',
        'references' => "NASA — Katherine Johnson (1918–2020)\nhttps://science.nasa.gov/people/katherine-johnson/\nNASA — Katherine G. Johnson\nhttps://www.nasa.gov/people-of-nasa/katherine-g-johnson/",
        'message' => 'Precisão, persistência e confiança no próprio trabalho ajudam a abrir portas.',
        'traits' => ['curiosidade', 'rigor e atenção', 'perseverança', 'coragem', 'colaboração', 'espírito investigativo'],
        'image' => 'assets/images/profiles/katherine-johnson.svg',
    ],
    [
        'name' => 'Bertha Lutz', 'field' => 'Zoologia e direitos das mulheres', 'birth' => '1894-08-02', 'death' => '1976-09-16',
        'biography' => 'Bertha Maria Júlia Lutz foi uma zoóloga e ativista brasileira. Formou-se em ciências em Paris, trabalhou no Museu Nacional e tornou-se uma liderança na campanha pelo sufrágio feminino no Brasil. Também participou da delegação brasileira na conferência que criou a Organização das Nações Unidas.',
        'achievements' => 'Fundou a Liga para a Emancipação Intelectual da Mulher em 1919, participou da Federação Brasileira pelo Progresso Feminino e atuou na conquista do voto feminino no Brasil. Defendeu a inclusão da igualdade de direitos entre mulheres e homens na Carta das Nações Unidas.',
        'curiosities' => 'Além da atuação política, foi pesquisadora e chefe do setor de Botânica do Museu Nacional.',
        'references' => "Ministério das Relações Exteriores — Bertha Lutz\nhttps://www.gov.br/mre/pt-br/assuntos/paz-e-seguranca-internacionais/mulheres-paz-e-seguranca/bertha-lutz\nCNPq — Pioneiras da Ciência no Brasil\nhttps://www.gov.br/cnpq/pt-br/acesso-a-informacao/acoes-e-programas/programas/mulher-e-ciencia/pioneiras-da-ciencia-1/pioneiras-1a-edicao",
        'message' => 'A participação coletiva pode transformar direitos em realidade.',
        'traits' => ['perseverança', 'coragem', 'colaboração', 'justiça social', 'liderança', 'comunicação'],
        'image' => 'assets/images/profiles/bertha-lutz.svg',
    ],
    [
        'name' => 'Nise da Silveira', 'field' => 'Medicina e saúde mental', 'birth' => '1905-02-15', 'death' => '1999-10-30',
        'biography' => 'Nise Magalhães da Silveira foi uma médica psiquiatra brasileira nascida em Maceió. Trabalhou no Centro Psiquiátrico Nacional Pedro II, no Rio de Janeiro, onde questionou métodos agressivos e defendeu abordagens terapêuticas que valorizavam a expressão e a atividade dos pacientes.',
        'achievements' => 'Em 1946 organizou a Seção de Terapêutica Ocupacional. Em 1952 fundou o Museu de Imagens do Inconsciente para preservar e estudar obras produzidas pelos pacientes. Também criou a Casa das Palmeiras.',
        'curiosities' => 'Sua abordagem aproximou arte, cuidado e pesquisa e recebeu reconhecimento de profissionais dentro e fora do Brasil.',
        'references' => "Fundação Biblioteca Nacional — Coleções da Seção de Manuscritos: Nise da Silveira\nhttps://www.gov.br/bn/pt-br/atuacao/colecoes-e-servicos-aos-leitores/manuscritos/artigos-manuscritos/colecoes-da-secao-de-manuscritos-nise-da-silveira\nMinistério da Saúde — Mulheres da Saúde: Nise da Silveira\nhttps://bvsms.saude.gov.br/bvs/publicacoes/dona_ivone_lara_mulheres_saude.pdf",
        'message' => 'Escutar e respeitar diferentes formas de expressão também é uma forma de cuidar.',
        'traits' => ['curiosidade', 'criatividade', 'coragem', 'cuidado e empatia', 'imaginação', 'espírito investigativo'],
        'image' => 'assets/images/profiles/nise-silveira.svg',
    ],
];

$questions = [
    ['prompt' => 'Quando uma ideia nova desperta sua curiosidade, o que você faz primeiro?', 'options' => [
        ['label' => 'Investigo como funciona e procuro evidências.', 'traits' => ['curiosidade','rigor e atenção','espírito investigativo']],
        ['label' => 'Imagino outros usos e possibilidades.', 'traits' => ['criatividade','imaginação','curiosidade']],
        ['label' => 'Converso com outras pessoas e comparo perspectivas.', 'traits' => ['comunicação','colaboração','curiosidade']],
        ['label' => 'Penso em quem pode se beneficiar dessa ideia.', 'traits' => ['cuidado e empatia','justiça social','curiosidade']],
    ]],
    ['prompt' => 'Diante de um desafio que parece difícil, você tende a...', 'options' => [
        ['label' => 'Dividi-lo em etapas e analisar cada detalhe.', 'traits' => ['rigor e atenção','espírito investigativo','perseverança']],
        ['label' => 'Persistir e tentar uma abordagem diferente.', 'traits' => ['perseverança','criatividade','coragem']],
        ['label' => 'Reunir pessoas para pensar numa solução em conjunto.', 'traits' => ['colaboração','liderança','comunicação']],
        ['label' => 'Perguntar se as regras e condições são justas para todos.', 'traits' => ['justiça social','coragem','espírito investigativo']],
    ]],
    ['prompt' => 'Qual projeto mais gostaria de ajudar a realizar?', 'options' => [
        ['label' => 'Descobrir algo novo sobre o universo ou a natureza.', 'traits' => ['curiosidade','rigor e atenção','espírito investigativo']],
        ['label' => 'Criar uma ferramenta ou método que ainda não existe.', 'traits' => ['criatividade','imaginação','perseverança']],
        ['label' => 'Ampliar direitos e oportunidades para outras pessoas.', 'traits' => ['justiça social','liderança','coragem']],
        ['label' => 'Criar um espaço de aprendizagem, expressão e cuidado.', 'traits' => ['cuidado e empatia','criatividade','colaboração']],
    ]],
    ['prompt' => 'Em um grupo, qual contribuição costuma vir naturalmente para você?', 'options' => [
        ['label' => 'Organizar o plano e acompanhar os detalhes.', 'traits' => ['liderança','rigor e atenção','perseverança']],
        ['label' => 'Fazer perguntas e buscar informações confiáveis.', 'traits' => ['curiosidade','espírito investigativo','rigor e atenção']],
        ['label' => 'Ajudar as pessoas a se entenderem e compartilharem ideias.', 'traits' => ['comunicação','colaboração','cuidado e empatia']],
        ['label' => 'Propor uma solução inesperada.', 'traits' => ['criatividade','imaginação','coragem']],
    ]],
    ['prompt' => 'O que mais inspira você a continuar aprendendo?', 'options' => [
        ['label' => 'Encontrar respostas para perguntas complexas.', 'traits' => ['curiosidade','rigor e atenção','perseverança']],
        ['label' => 'Transformar uma ideia em algo concreto.', 'traits' => ['criatividade','imaginação','perseverança']],
        ['label' => 'Contribuir para uma sociedade mais justa.', 'traits' => ['justiça social','liderança','coragem']],
        ['label' => 'Compreender melhor as experiências de outras pessoas.', 'traits' => ['cuidado e empatia','comunicação','colaboração']],
    ]],
    ['prompt' => 'Se uma regra impede uma boa solução, o que você faria?', 'options' => [
        ['label' => 'Analisaria os fatos e apresentaria um argumento bem fundamentado.', 'traits' => ['rigor e atenção','comunicação','coragem']],
        ['label' => 'Procuraria um caminho alternativo e criativo.', 'traits' => ['criatividade','imaginação','perseverança']],
        ['label' => 'Organizaria pessoas para buscar uma mudança coletiva.', 'traits' => ['liderança','colaboração','justiça social']],
        ['label' => 'Escutaria quem é mais afetado antes de decidir.', 'traits' => ['cuidado e empatia','justiça social','colaboração']],
    ]],
    ['prompt' => 'Como você gosta de compartilhar suas ideias?', 'options' => [
        ['label' => 'Com dados, cálculos ou uma explicação passo a passo.', 'traits' => ['rigor e atenção','espírito investigativo','comunicação']],
        ['label' => 'Com imagens, histórias ou experimentos.', 'traits' => ['criatividade','imaginação','comunicação']],
        ['label' => 'Conversando e construindo uma proposta em conjunto.', 'traits' => ['colaboração','liderança','comunicação']],
        ['label' => 'Defendendo com clareza uma causa importante.', 'traits' => ['justiça social','coragem','comunicação']],
    ]],
];

$db = database();
$db->begin_transaction();
try {
    $traitIds = [];
    $traitFind = $db->prepare('SELECT id FROM traits WHERE name = ? LIMIT 1');
    $traitInsert = $db->prepare('INSERT INTO traits (name, description) VALUES (?, ?)');
    foreach ($traitNames as $traitName) {
        $traitFind->bind_param('s', $traitName);
        $traitFind->execute();
        $row = $traitFind->get_result()->fetch_assoc();
        if ($row) {
            $traitIds[$traitName] = (int) $row['id'];
        } else {
            $description = 'Característica usada para calcular afinidades no quiz.';
            $traitInsert->bind_param('ss', $traitName, $description);
            $traitInsert->execute();
            $traitIds[$traitName] = $db->insert_id;
        }
    }

    $personFind = $db->prepare('SELECT id FROM personalities WHERE name = ? LIMIT 1');
    $personInsert = $db->prepare('INSERT INTO personalities (name,image_path,field_of_work,birth_date,death_date,biography,achievements,curiosities,references_text,inspirational_message,published) VALUES (?,?,?,?,?,?,?,?,?,?,1)');
    $traitLink = $db->prepare('INSERT IGNORE INTO personality_traits (personality_id,trait_id,weight) VALUES (?,?,1)');
    foreach ($people as $person) {
        $personFind->bind_param('s', $person['name']);
        $personFind->execute();
        $row = $personFind->get_result()->fetch_assoc();
        if ($row) {
            $personId = (int) $row['id'];
        } else {
            $personInsert->bind_param('ssssssssss', $person['name'], $person['image'], $person['field'], $person['birth'], $person['death'], $person['biography'], $person['achievements'], $person['curiosities'], $person['references'], $person['message']);
            $personInsert->execute();
            $personId = $db->insert_id;
        }
        foreach ($person['traits'] as $traitName) {
            $traitId = $traitIds[$traitName];
            $traitLink->bind_param('ii', $personId, $traitId);
            $traitLink->execute();
        }
    }

    $questionFind = $db->prepare('SELECT id FROM questions WHERE prompt = ? LIMIT 1');
    $questionInsert = $db->prepare('INSERT INTO questions (prompt,display_order,published) VALUES (?,?,1)');
    $optionInsert = $db->prepare('INSERT INTO answer_options (question_id,label,display_order) VALUES (?,?,?)');
    $optionTraitLink = $db->prepare('INSERT INTO answer_option_traits (option_id,trait_id,weight) VALUES (?,?,1)');
    $optionClear = $db->prepare('DELETE FROM answer_options WHERE question_id=?');
    foreach ($questions as $index => $question) {
        $questionFind->bind_param('s', $question['prompt']);
        $questionFind->execute();
        $row = $questionFind->get_result()->fetch_assoc();
        if ($row) {
            // Never overwrite administrator edits or prior quiz responses on reseeding.
            continue;
        } else {
            $order = $index + 1;
            $questionInsert->bind_param('si', $question['prompt'], $order);
            $questionInsert->execute();
            $questionId = $db->insert_id;
        }
        foreach ($question['options'] as $optionIndex => $option) {
            $optionOrder = $optionIndex + 1;
            $optionInsert->bind_param('isi', $questionId, $option['label'], $optionOrder);
            $optionInsert->execute();
            $optionId = $db->insert_id;
            foreach ($option['traits'] as $traitName) {
                $traitId = $traitIds[$traitName];
                $optionTraitLink->bind_param('ii', $optionId, $traitId);
                $optionTraitLink->execute();
            }
        }
    }
    $db->commit();
    fwrite(STDOUT, count($people) . " personalidades, " . count($traitIds) . " características e " . count($questions) . " perguntas cadastradas/atualizadas.\n");
} catch (Throwable $exception) {
    $db->rollback();
    fwrite(STDERR, "Falha ao carregar conteúdo inicial: " . $exception->getMessage() . "\n");
    exit(1);
}
