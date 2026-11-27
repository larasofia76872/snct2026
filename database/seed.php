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
        'image' => 'assets/images/profiles/ada-ff48e782.jpg',
    ],
    [
        'name' => 'Adele Goldberg', 'field' => 'Matemática e computação', 'birth' => '1815-12-10', 'death' => '1852-11-27',
        'biography' => 'Adele Goldberg é uma cientista da computação norte-americana reconhecida por suas contribuições ao desenvolvimento de linguagens de programação e interfaces gráficas. Trabalhou no centro de pesquisas Xerox PARC, onde participou de projetos que influenciaram a maneira como as pessoas interagem com computadores. Suas pesquisas ajudaram a estabelecer conceitos utilizados nos computadores pessoais modernos.',
        'achievements' => 'Participou da criação da linguagem de programação Smalltalk-80, que introduziu conceitos importantes da programação orientada a objetos e influenciou o desenvolvimento das interfaces gráficas. Essas ideias contribuíram para recursos como janelas, ícones, menus e interação por meio do mouse.',
        'curiosities' => 'Adele era filha do poeta Lord Byron e recebeu uma educação incomum em matemática e ciências para uma mulher de sua época.',
        'references' => "Computer History Museum — Adele Goldberg\nhttps://www.computerhistory.org/babbage/adele-goldberg",
        'message' => 'A imaginação também pode abrir caminhos para novas ideias.',
        'traits' => ['curiosidade', 'rigor e atenção', 'criatividade', 'imaginação', 'espírito investigativo'],
        'image' => 'assets/images/profiles/adele-goldberg.jpeg',
    ],
    [
        'name' => 'Annie Jean Easley', 'field' => 'Física e química', 'birth' => '1867-11-07', 'death' => '1934-07-04',
        'biography' => 'Annie Jean Easley foi uma matemática e engenheira norte-americana que trabalhou no centro de pesquisas Xerox PARC. Ela contribuiu para o desenvolvimento de tecnologias de interface gráfica e foi pioneira em várias áreas da computação.',
        'achievements' => 'Desenvolveu tecnologias importantes para a interface gráfica e contribuiu para o desenvolvimento de sistemas operacionais. Sua trabalho foi fundamental para a evolução dos computadores pessoais.',
        'curiosities' => 'Annie era filha do poeta Lord Byron e recebeu uma educação incomum em matemática e ciências para uma mulher de sua época.',
        'references' => "Computer History Museum — Annie Jean Easley\nhttps://www.computerhistory.org/babbage/annie-jean-easley",
        'message' => 'A imaginação também pode abrir caminhos para novas ideias.',
        'traits' => ['curiosidade', 'rigor e atenção', 'perseverança', 'coragem', 'espírito investigativo'],
        'image' => 'assets/images/profiles/annie-jean-easley.jpeg',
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
        'image' => 'assets/images/profiles/lamarr_binary_213746-1',
    ],
    [
        'name' => 'Nise da Silveira', 'field' => 'Medicina e saúde mental', 'birth' => '1905-02-15', 'death' => '1999-10-30',
        'biography' => 'Nise Magalhães da Silveira foi uma médica psiquiatra brasileira nascida em Maceió. Trabalhou no Centro Psiquiátrico Nacional Pedro II, no Rio de Janeiro, onde questionou métodos agressivos e defendeu abordagens terapêuticas que valorizavam a expressão e a atividade dos pacientes.',
        'achievements' => 'Em 1946 organizou a Seção de Terapêutica Ocupacional. Em 1952 fundou o Museu de Imagens do Inconsciente para preservar e estudar obras produzidas pelos pacientes. Também criou a Casa das Palmeiras.',
        'curiosities' => 'Sua abordagem aproximou arte, cuidado e pesquisa e recebeu reconhecimento de profissionais dentro e fora do Brasil.',
        'references' => "Fundação Biblioteca Nacional — Coleções da Seção de Manuscritos: Nise da Silveira\nhttps://www.gov.br/bn/pt-br/atuacao/colecoes-e-servicos-aos-leitores/manuscritos/artigos-manuscritos/colecoes-da-secao-de-manuscritos-nise-da-silveira\nMinistério da Saúde — Mulheres da Saúde: Nise da Silveira\nhttps://bvsms.saude.gov.br/bvs/publicacoes/dona_ivone_lara_mulheres_saude.pdf",
        'message' => 'Escutar e respeitar diferentes formas de expressão também é uma forma de cuidar.',
        'traits' => ['curiosidade', 'criatividade', 'coragem', 'cuidado e empatia', 'imaginação', 'espírito investigativo'],
        'image' => 'assets/images/profiles/nise-silveira.jpeg',
    ],
    [
        'name' => 'Tatiana Lobo Coelho de Sampaio', 'field' => 'Biologia, Medicina Regenerativa e Neurociência.', 'birth' => '1905-02-15', 'death' => '1999-10-30',
        'biography' => 'Tatiana Lobo Coelho de Sampaio foi uma médica psiquiatra brasileira nascida em São Paulo. Trabalhou no Centro Psiquiátrico Nacional Pedro II, no Rio de Janeiro, onde questionou métodos agressivos e defendeu abordagens terapêuticas que valorizavam a expressão e a atividade dos pacientes.',
        'achievements' => 'Liderou uma pesquisa de aproximadamente 25 anos que resultou no desenvolvimento da polilaminina. Os estudos experimentais apresentaram resultados promissores na recuperação parcial ou total de movimentos em pacientes com lesões medulares. Em 2026, a pesquisa avançou para a primeira fase de estudos clínicos autorizados pela Anvisa..',
        'curiosities' => 'A pesquisa com a polilaminina começou em 1998, na UFRJ. A substância foi descoberta durante experimentos com a proteína laminina, encontrada naturalmente no organismo humano. Tatiana dedicou décadas ao desenvolvimento dessa pesquisa científica.',
        'references' => "Fundação Biblioteca Nacional — Coleções da Seção de Manuscritos: Tatiana Lobo Coelho de Sampaio\nhttps://www.gov.br/bn/pt-br/atuacao/colecoes-e-servicos-aos-leitores/manuscritos/artigos-manuscritos/colecoes-da-secao-de-manuscritos-tatiana-lobo-coelho-de-sampaio\nMinistério da Saúde — Mulheres da Saúde: Tatiana Lobo Coelho de Sampaio\nhttps://bvsms.saude.gov.br/bvs/publicacoes/dona_ivone_lara_mulheres_saude.pdf",
        'message' => 'A ciência transforma possibilidades em descobertas e a persistência é capaz de abrir caminhos para um futuro melhor.',
        'traits' => ['curiosidade', 'coragem', 'cuidado e empatia', 'imaginação', 'espírito investigativo'],
        'image' => 'assets/images/profiles/Tatiana.jpeg',
    ],
    [
        'name' => 'Nadia Mohammed Elmassalami Ayad', 'field' => 'Engenharia de Materiais, Bioengenharia e Sustentabilidade.', 'birth' => '1905-02-15', 'death' => '1999-10-30',
        'biography' => 'Nadia Mohammed Elmassalami Ayad foi uma médica psiquiatra brasileira nascida em São Paulo. Trabalhou no Centro Psiquiátrico Nacional Pedro II, no Rio de Janeiro, onde questionou métodos agressivos e defendeu abordagens terapêuticas que valorizavam a expressão e a atividade dos pacientes.',
        'achievements' => 'Em 2016, venceu o Global Graphene Challenge, competição internacional promovida pela empresa Sandvik. Seu projeto propôs utilizar o grafeno em dispositivos capazes de filtrar e dessalinizar água, buscando oferecer alternativas sustentáveis para o acesso à água potável.',
        'curiosities' => 'Seu projeto foi escolhido entre diversas propostas internacionais. Nadia também estudou na Universidade de Manchester, na Inglaterra, por meio do programa Ciência sem Fronteiras.',
        'references' => "Fundação Biblioteca Nacional — Coleções da Seção de Manuscritos: Nadia Mohammed Elmassalami Ayad\nhttps://www.gov.br/bn/pt-br/atuacao/colecoes-e-servicos-aos-leitores/manuscritos/artigos-manuscritos/colecoes-da-secao-de-manuscritos-nadia-mohammed-elmassalami-ayad\nMinistério da Saúde — Mulheres da Saúde: Nadia Mohammed Elmassalami Ayad\nhttps://bvsms.saude.gov.br/bvs/publicacoes/dona_ivone_lara_mulheres_saude.pdf",
        'message' => 'A inovação científica pode transformar desafios ambientais em oportunidades para construir um futuro mais sustentável.',
        'traits' => ['curiosidade', 'criatividade', 'coragem', 'cuidado e empatia', 'espírito investigativo'],
        'image' => 'assets/images/profiles/Nadia.jpeg',
    ],
    [
        'name' => 'Maryam Mirzakhani', 'field' => 'Matemática, Geometria e Sistemas Dinâmicos.', 'birth' => '1905-02-15', 'death' => '1999-10-30',
        'biography' => 'Maryam Mirzakhani foi uma matemática iraniana nascida em Teerã. Trabalhou na Universidade de Stanford e na Universidade de Harvard, onde questionou métodos agressivos e defendeu abordagens terapêuticas que valorizavam a expressão e a atividade dos pacientes.',
        'achievements' => 'Em 2014, tornou-se a primeira mulher a receber a Medalha Fields, uma das mais importantes premiações da matemática. Foi reconhecida por suas contribuições originais à geometria e aos estudos de superfícies matemáticas.',
        'curiosities' => 'Durante a adolescência, conquistou duas medalhas de ouro na Olimpíada Internacional de Matemática. Foi a primeira mulher e a primeira pessoa iraniana a receber a Medalha Fields.',
        'references' => "Fundação Biblioteca Nacional — Coleções da Seção de Manuscritos: Maryam Mirzakhani\nhttps://www.gov.br/bn/pt-br/atuacao/colecoes-e-servicos-aos-leitores/manuscritos/artigos-manuscritos/colecoes-da-secao-de-manuscritos-maryam-mirzakhani\nMinistério da Saúde — Mulheres da Saúde: Maryam Mirzakhani\nhttps://bvsms.saude.gov.br/bvs/publicacoes/dona_ivone_lara_mulheres_saude.pdf",
        'message' => 'A curiosidade e a persistência permitem explorar caminhos desconhecidos e transformar os limites do conhecimento.',
        'traits' => ['curiosidade', 'criatividade','colaboração', 'coragem', 'cuidado e empatia', 'espírito investigativo'],
        'image' => 'assets/images/profiles/Maryam.jpeg',
    ],
     [
        'name' => 'Mae Carol Jemison', 'field' => 'Medicina, engenharia e astronautica', 'birth' => '1905-02-15', 'death' => '1999-10-30',
        'biography' => 'Mae Carol Jemison foi uma astronoma e médica norte-americana. Trabalhou na NASA e foi a primeira mulher afro-americana a viajar ao espaço.',
        'achievements' => '* Foi a primeira mulher negra a viajar para o espaço.
* Participou da missão espacial STS-47.
* Trabalhou em projetos relacionados à medicina e à exploração espacial.',
        'curiosities' => 'Durante sua carreira na NASA, participou de missões espaciais importantes. Também é ativista pelos direitos humanos e pela educação.',
        'references' => "NASA – Mae Jemison⁠￼.",
        'message' => 'Não existem limites para quem busca conhecimento e acredita na capacidade de transformar o futuro.',
        'traits' => ['curiosidade', 'criatividade','colaboração', 'coragem', 'cuidado e empatia', 'espírito investigativo'],
        'image' => 'assets/images/profiles/mae.jpeg',
    ],
     [
        'name' => 'Tu Youyou', 'field' => 'Medicina, engenharia e astronautica', 'birth' => '1930-12-30', 'death' => '',
        'biography' => 'Tu Youyou foi uma médica e pesquisadora chinesa. Trabalhou na Universidade de Pequim e na Universidade de Harvard, onde questionou métodos agressivos e defendeu abordagens terapêuticas que valorizavam a expressão e a atividade dos pacientes.',
        'achievements' => 'Em 2015, tornou-se a primeira mulher a receber o Prêmio Nobel de Fisiologia ou Medicina, uma das mais importantes premiações da medicina. Foi reconhecida por suas contribuições à pesquisa em medicina tradicional chinesa.',
        'curiosities' => ' Inspirou-se em textos da medicina tradicional chinesa durante suas pesquisas.
* Foi a primeira mulher chinesa a receber um Prêmio Nobel científico.',
        'references' => "Nobel Prize – Tu Youyou⁠￼.",
        'message' => 'Uma descoberta feita com dedicação pode transformar a vida de milhões de pessoas.',
        'traits' => ['curiosidade', 'criatividade','colaboração', 'coragem', 'cuidado e empatia', 'espírito investigativo'],
        'image' => 'assets/images/profiles/tuyouyou.jpeg',
    ],
     [
        'name' => 'Patricia Bath', 'field' => 'Medicina e saúde mental', 'birth' => '1942-01-04', 'death' => '2009-05-30',
        'biography' => 'Patricia Bath foi uma médica e pesquisadora norte-americana. Trabalhou na Universidade de Pequim e na Universidade de Harvard, onde questionou métodos agressivos e defendeu abordagens terapêuticas que valorizavam a expressão e a atividade dos pacientes.',
        'achievements' => 'Inventou um dispositivo a laser utilizado em uma técnica para tratar catarata. Foi pioneira na área de oftalmologia.
          Criou a iniciativa Community Ophthalmology, voltada à prevenção da cegueira e à melhoria do acesso à saúde ocular. Tornou-se a primeira mulher a liderar um programa de residência em oftalmologia nos Estados Unidos.',
        'curiosities' => 'Foi a primeira mulher afro-americana a receber uma patente na área de oftalmologia. Defendia que a saúde ocular deveria ser acessível a todos. Sua invenção contribuiu para melhorar técnicas de tratamento da catarata.',
        'references' => "NATIONAL WOMEN'S HISTORY MUSEUM. Patricia Bath. Disponível em: https://www.womenshistory.org/education-resources/biographies/patricia-bath.",
        'message' => 'A ciência pode transformar vidas quando é guiada pela criatividade, pela persistência e pelo desejo de ajudar as pessoas',
        'traits' => ['coragem', 'criatividade', 'cuidado e empatia', 'justiça social'],
        'image' => 'assets/images/profiles/patricia-bath.jpeg',
    ],
     [
        'name' => 'Margaret Heafield Hamilton', 'field' => 'Matemática, ciência da computação e engenharia de software.', 'birth' => '1936-08-17', 'death' => '2026-09-30',
        'biography' => 'Margaret Hamilton foi uma cientista da computação norte-americana que teve papel fundamental no desenvolvimento dos programas de computador utilizados nas missões Apollo, da NASA. Sua atuação ajudou a tornar possível a chegada de astronautas à Lua. Ela também contribuiu para consolidar a engenharia de software como uma área importante da tecnologia.',
        'achievements' => 'Liderou parte da equipe responsável pelo software das missões Apollo. Desenvolveu sistemas que ajudavam a nave espacial a lidar com situações inesperadas. Contribuiu para o desenvolvimento e reconhecimento da engenharia de software. Recebeu a Medalha Presidencial da Liberdade, em 2016, uma das maiores honrarias civis dos Estados Unidos',
        'curiosities' => 'Uma fotografia famosa mostra Margaret ao lado de uma pilha de códigos de computador que ela ajudou a desenvolver. O trabalho de sua equipe foi essencial para o funcionamento dos sistemas de orientação das missões Apollo. Ela ajudou a popularizar o termo software engineering (engenharia de software).',
        'references' => "NATIONAL WOMEN'S HISTORY MUSEUM. Margaret Heafield Hamilton. Disponível em: https://www.womenshistory.org/education-resources/biographies/margaret-heafield-hamilton.",
        'message' => 'A inovação acontece quando temos coragem de acreditar que nossas ideias podem resolver problemas que parecem impossíveis.',
        'traits' => ['perseverança', 'rigor e atenção', 'liderança', 'espírito investigativo'],
        'image' => 'assets/images/profiles/margaret-hamilton.jpeg',
    ],
     [
        'name' => 'Rosalind Elsie Franklin', 'field' => 'Química, biofísica e cristalografia de raios X', 'birth' => '1920-07-25', 'death' => '1958-04-16',
        'biography' => 'Rosalind Franklin foi uma cientista britânica que contribuiu significativamente para a compreensão da estrutura do DNA. Por meio de técnicas de difração de raios X, produziu imagens e dados fundamentais para os estudos sobre a estrutura molecular do DNA. Também realizou pesquisas importantes sobre carvão, grafite e vírus.',
        'achievements' => 'Produziu imagens fundamentais para a compreensão da estrutura do DNA. A famosa Foto 51 foi uma importante evidência científica para o estudo da estrutura em dupla hélice do DNA. Contribuiu para pesquisas sobre carvão e grafite. Desenvolveu estudos importantes sobre vírus, contribuindo para a biologia molecular.',
        'curiosities' => 'A Foto 51 tornou-se uma das imagens mais famosas da história da ciência. Rosalind era conhecida pela precisão e rigor em seus experimentos. Durante muitos anos, suas contribuições para a pesquisa do DNA receberam reconhecimento limitado. Ela também realizou pesquisas sobre o vírus do mosaico do tabaco.',
        'references' => "NATIONAL WOMEN'S HISTORY MUSEUM. Rosalind Elsie Franklin. Disponível em: https://www.womenshistory.org/education-resources/biographies/rosalind-elsie-franklin.",
        'message' => 'A curiosidade, a dedicação e a busca por evidências são caminhos para descobrir aquilo que ainda não conhecemos.',
        'traits' => ['perseverança', 'rigor e atenção', 'curiosidade', 'espírito investigativo'],
        'image' => 'assets/images/profiles/rosalind-franklin.jpeg',
    ],
     [
        'name' => 'Chien-Shiung Wu.', 'field' => 'Física nuclear e física experimental.', 'birth' => '1912-05-31', 'death' => '1997-02-16',
        'biography' => 'Chien-Shiung Wu foi uma física chinesa-americana reconhecida por suas importantes pesquisas na física nuclear. Estudou Física na China e posteriormente nos Estados Unidos, onde realizou pesquisas que mudaram a compreensão de algumas leis fundamentais da física. Ficou conhecida como “A Primeira Dama da Física”.',
        'achievements' => 'Realizou o experimento de Wu, que demonstrou que a conservação da paridade não se aplica às interações fracas. Contribuiu para pesquisas de física nuclear durante a Segunda Guerra Mundial. Foi a primeira mulher a presidir a Sociedade Americana de Física. Recebeu a Medalha Nacional de Ciência dos Estados Unidos, em 1975, e o Prêmio Wolf de Física, em 1978.',
        'curiosities' => 'Era chamada de “Madame Wu” e “Primeira Dama da Física”. Seu experimento foi fundamental para confirmar uma teoria que levou dois outros cientistas a receberem o Nobel de Física de 1957. Defendia a igualdade de oportunidades para mulheres na ciência.',
        'references' => "NATIONAL WOMEN'S HISTORY MUSEUM. Chien-Shiung Wu. Disponível em: https://www.womenshistory.org/education-resources/biographies/chien-shiung-wu.",
        'message' => 'O conhecimento não tem gênero: a capacidade de descobrir, questionar e inovar pertence a todos.',
        'traits' => ['colaboração', 'rigor e atenção', 'justiça social', 'coragem'],
        'image' => 'assets/images/profiles/chien-wu.jpeg',
    ],
     [
        'name' => 'Sônia Guimarães.', 'field' => 'Física, ciência dos materiais e tecnologia de semicondutores.', 'birth' => '1956-06-20', 'death' => '0000-00-00',
        'biography' => 'Sônia Guimarães é uma física brasileira e professora que se destacou por sua atuação na pesquisa científica e na educação. Foi a primeira mulher negra brasileira a obter um doutorado em Física. Sua trajetória é marcada pela superação de barreiras sociais e raciais e pela defesa da inclusão de mulheres negras na ciência.',
        'achievements' => 'Foi a primeira mulher negra brasileira a obter doutorado em Física. Tornou-se professora do Instituto Tecnológico de Aeronáutica (ITA), em 1993. Desenvolveu pesquisas na área de materiais eletrônicos e semicondutores. Atua na valorização da diversidade e na ampliação da participação de mulheres negras na ciência e na tecnologia.',
        'curiosities' => 'Estudou em escolas públicas durante boa parte de sua formação. Concluiu seu doutorado na Inglaterra, em 1989.Sua área de pesquisa envolve materiais que podem ser utilizados em tecnologias eletrônicas. É uma importante referência para jovens negras que desejam seguir carreira científica.',
        'references' => "NATIONAL WOMEN'S HISTORY MUSEUM. Sônia Guimarães. Disponível em: https://www.womenshistory.org/education-resources/biographies/sonia-guimaraes.",
        'message' => 'O lugar da mulher negra também é na ciência, na tecnologia, nas universidades e em todos os espaços onde ela sonha estar.',
        'traits' => ['liderança', 'perseverança', 'justiça social', 'coragem'],
        'image' => 'assets/images/profiles/sonia-guimaraes.jpeg',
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
