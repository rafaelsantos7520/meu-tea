<?php

namespace Database\Seeders;

use App\Enums\ArticleTopic;
use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'slug' => 'desconto-compra-carro-zero-pais-atipicos',
                'topic' => ArticleTopic::DidYouKnow,
                'title' => 'Pais atípicos têm desconto na compra de carro zero',
                'summary' => 'Famílias de crianças com TEA têm direito à isenção de IPI e, em diversos estados, também de ICMS e IPVA na compra de veículo novo. Veja os documentos e o passo a passo.',
                'body' => 'Famílias de crianças diagnosticadas com Transtorno do Espectro Autista (TEA) podem solicitar a isenção de tributos na aquisição de veículo 0 km, mesmo quando a criança não é a condutora. O processo envolve a obtenção de laudo médico padrão do Detran/SUS e o protocolo digital na Receita Federal e na Secretaria da Fazenda estadual.',
                'key_points' => [
                    'Laudo médico detalhado com CID do TEA emitido por profissional habilitado.',
                    'Solicitação online de isenção de IPI junto à Receita Federal (SISEN).',
                    'Pedido de isenção de ICMS e IPVA na Secretaria da Fazenda do seu estado.',
                ],
                'read_time_minutes' => 3,
                'icon' => 'lightbulb',
                'is_featured' => true,
                'published_at' => now()->subDays(1),
            ],
            [
                'slug' => 'novos-medicamentos-e-protocolos-apoio-tea',
                'topic' => ArticleTopic::Treatments,
                'title' => 'Novos medicamentos e protocolos aprovados para apoio no TEA',
                'summary' => 'Atualizações recentes sobre terapias e medicações aprovadas para reduzir crises sensoriais, irritabilidade e distúrbios do sono em crianças no espectro.',
                'body' => 'O manejo clínico do TEA prioriza intervenções multidisciplinares precoces, aliadas ao acompanhamento médico quando há comorbidades como distúrbios do sono, ansiedade ou irritabilidade severa. Conversar com o especialista ajuda a avaliar indicações e acesso gratuito pela rede pública.',
                'key_points' => [
                    'Acompanhamento sempre individualizado com neuropediatra ou psiquiatra infantil.',
                    'Terapias comportamentais e fonoaudiologia continuam sendo a base do cuidado.',
                    'Confira se a medicação consta na lista gratuita do SUS ou farmácia de alto custo.',
                ],
                'read_time_minutes' => 5,
                'icon' => 'medication',
                'is_featured' => false,
                'published_at' => now()->subDays(2),
            ],
            [
                'slug' => 'isencao-imposto-de-renda-e-bpc-loas',
                'topic' => ArticleTopic::RightsAndLaws,
                'title' => 'Isenção de imposto de renda e BPC/LOAS: quem tem direito',
                'summary' => 'Crianças com TEA têm direitos tributários e assistenciais garantidos por lei, incluindo dedução integral de terapias no Imposto de Renda e acesso ao BPC.',
                'body' => 'Despesas médicas e terapêuticas com profissionais habilitados podem ser deduzidas integralmente no Imposto de Renda do responsável legal, sem limite de valor. Além disso, famílias que atendem aos critérios de renda per capita podem requerer o Benefício de Prestação Continuada (BPC/LOAS) junto ao INSS.',
                'key_points' => [
                    'Despesas com fonoaudiologia, psicologia e terapia ocupacional podem ser deduzidas no IR.',
                    'Famílias dentro do critério de renda podem solicitar o BPC/LOAS de 1 salário mínimo.',
                    'Guarde todos os recibos e notas fiscais das sessões ao longo do ano.',
                ],
                'read_time_minutes' => 4,
                'icon' => 'gavel',
                'is_featured' => false,
                'published_at' => now()->subDays(3),
            ],
            [
                'slug' => 'direito-meia-entrada-fila-prioritaria-ciptea',
                'topic' => ArticleTopic::DidYouKnow,
                'title' => 'Crianças autistas têm direito a meia-entrada e fila prioritária',
                'summary' => 'Com a CIPTEA (Carteira de Identificação da Pessoa com TEA), a família garante atendimento prioritário em serviços públicos, bancos, aeroportos e lazer.',
                'body' => 'A Lei Romeo Mion instituiu a CIPTEA em todo o território nacional para facilitar a identificação e assegurar prioridade de atendimento em estabelecimentos públicos e privados, além de auxiliar no acesso a benefícios locais como transporte e meia-entrada.',
                'key_points' => [
                    'A CIPTEA pode ser emitida gratuitamente no portal do seu estado ou prefeitura.',
                    'Garante prioridade em filas de supermercados, hospitais e embarques.',
                    'Em muitos municípios também dá acesso a transporte público gratuito.',
                ],
                'read_time_minutes' => 2,
                'icon' => 'badge',
                'is_featured' => false,
                'published_at' => now()->subDays(4),
            ],
            [
                'slug' => 'quadros-visuais-transicoes-de-horario',
                'topic' => ArticleTopic::DidYouKnow,
                'title' => 'Como usar quadros visuais para facilitar transições de horário',
                'summary' => 'A previsibilidade reduz a ansiedade antes de mudanças de atividade. Veja como montar um quadro simples com imagens para a rotina em casa.',
                'body' => 'Crianças no espectro costumam lidar melhor com mudanças quando conseguem visualizar o que vem em seguida. Quadros visuais com sequência clara de tarefas ajudam nas transições entre brincadeiras, refeições, medicações e hora de dormir.',
                'key_points' => [
                    'Comece com 3 a 5 blocos simples do dia (manhã, tarde e noite).',
                    'Use fotos reais ou pictogramas claros em um local visível da casa.',
                    'Avise com 5 a 10 minutos de antecedência antes de trocar de atividade.',
                ],
                'read_time_minutes' => 4,
                'icon' => 'auto_stories',
                'is_featured' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'slug' => 'plano-de-apoio-individualizado-pei-escola',
                'topic' => ArticleTopic::RightsAndLaws,
                'title' => 'O que observar no plano de apoio individualizado (PEI)',
                'summary' => 'Entenda os elementos essenciais do Plano Educacional Individualizado e como acompanhar as adaptações escolares do seu filho.',
                'body' => 'O PEI é o instrumento pedagógico que adapta metas, estratégias e recursos às necessidades específicas do estudante com TEA. A participação da família e a troca com a equipe terapêutica tornam o acompanhamento escolar muito mais efetivo.',
                'key_points' => [
                    'O PEI deve trazer metas claras, adaptações curriculares e estratégias sensoriais.',
                    'Peça revisões periódicas com a coordenação pedagógica e o AEE.',
                    'Compartilhe orientações dos terapeutas para alinhar casa e escola.',
                ],
                'read_time_minutes' => 6,
                'icon' => 'school',
                'is_featured' => true,
                'published_at' => now()->subDays(6),
            ],
        ];

        foreach ($articles as $article) {
            Article::query()->updateOrCreate(
                ['slug' => $article['slug']],
                $article
            );
        }
    }
}
