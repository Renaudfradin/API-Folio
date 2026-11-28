<?php

namespace Database\Seeders;

use App\Models\Block;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlockSeeder extends Seeder
{
    public function run(): void
    {
        $blocks = [
            [
                'title' => 'Présentation',
                'slug' => 'presentation',
                'content' => $this->paragraphs([
                    'Développeur web passionné de 26 ans, je suis actuellement en CDI en tant que Full-Stack Developer.',
                    'Diplômé d\'un Mastère CTO &amp; Tech Lead à l\'école EEMI, j\'ai également obtenu un Bachelor Développeur Web à HETIC, un BTS SIO SLAM, ainsi qu\'un Titre professionnel Développeur Web &amp; Web Mobile à l\'AFPA.',
                    'J\'aime concevoir des solutions innovantes, apprendre en continu et relever de nouveaux défis techniques. Mon parcours m\'a permis d\'acquérir une solide expérience sur des projets variés, du back-end au front-end.',
                    'En dehors du développement, je me passionne pour le sport, l\'histoire, la photographie, les jeux vidéo et je m\'investis activement pour la cause animale.',
                    '<a href="/cv/cv_renaud_fradin.pdf">Voir mon CV</a>',
                ]),
            ],
            [
                'title' => 'Compétences & Parcours',
                'slug' => 'competences-parcours',
                'content' => $this->paragraphs([
                    'Développeur passionné, je me spécialise dans le back-end et l\'écosystème Laravel, tout en gardant un œil sur les dernières tendances du web.',
                    'J\'aime créer des solutions performantes et sur-mesure avec Laravel, React.js et Node.js, en alliant technique et créativité.',
                    'Curieux d\'en découvrir davantage ? Retrouvez mon parcours complet sur <a href="https://www.linkedin.com/in/Renaudfradin/" rel="noopener noreferrer" target="_blank">LinkedIn</a> ou explorez mes projets sur <a href="https://github.com/Renaudfradin" rel="noopener noreferrer" target="_blank">GitHub</a>.',
                ]),
            ],
            [
                'title' => 'Travaillons ensemble !',
                'slug' => 'travaillons-ensemble',
                'content' => $this->paragraphs([
                    'Passionné par la création, je suis ouvert à tous types de projets — grands ou petits, chaque défi est une opportunité d\'innover.',
                    'Disponible en freelance, je serais ravi de collaborer avec vous ou de répondre à vos questions. Contactez-moi par mail à <a href="mailto:renaudfradin@gmail.com">renaudfradin@gmail.com</a> ou retrouvez-moi sur <a href="https://www.linkedin.com/in/Renaudfradin/" rel="noopener noreferrer" target="_blank">LinkedIn</a>.',
                ]),
            ],
        ];

        foreach ($blocks as $block) {
            Block::query()->updateOrCreate(
                ['slug' => $block['slug']],
                [
                    'title' => $block['title'],
                    'content' => $block['content'],
                    'active' => true,
                ],
            );
        }
    }

    /**
     * @param  list<string>  $paragraphs
     * @return array<string, array<string, mixed>>
     */
    private function paragraphs(array $paragraphs): array
    {
        $content = [];

        foreach ($paragraphs as $paragraph) {
            $content[(string) Str::uuid()] = [
                'type' => 'paragraph',
                'data' => [
                    'content' => '<p>'.$paragraph.'</p>',
                ],
            ];
        }

        return $content;
    }
}
