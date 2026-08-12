<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('quotes',function(Blueprint $table){
             $table->id();
             $table->string('author')->nullable();
             $table->text('content');
             $table->timestamps();
        });



       
        DB::table('quotes')->insert([
          
    [
        'content' => "Le secret du changement consiste à concentrer toute votre énergie non pas à lutter contre le passé, mais à construire l'avenir.",
        'author' => "Socrate",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Ce que l'on obtient en atteignant ses objectifs n'est pas aussi important que ce que l'on devient en les atteignant.",
        'author' => "Zig Ziglar",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Ils peuvent le faire parce qu'ils le croient.",
        'author' => "Virgile",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Le meilleur moment pour planter un arbre était il y a 20 ans. Le deuxième moment idéal est maintenant.",
        'author' => "Proverbe chinois",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "La connaissance ne suffit pas, il faut appliquer. La volonté ne suffit pas, il faut faire.",
        'author' => "Johann Wolfgang von Goethe",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Vis comme si tu devais mourir demain. Apprends comme si tu devais vivre toujours.",
        'author' => "Mahatma Gandhi",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Le savoir-faire réside dans la maîtrise du geste et la clarté de l'esprit.",
        'author' => "Sagesse Populaire",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "On ne mesure pas ce qu'un homme sait, mais ce qu'il fait de ce qu'il sait.",
        'author' => "Abu Bakr",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "L'action est la clé fondamentale de tout succès.",
        'author' => "Pablo Picasso",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Celui qui déplace une montagne commence par déplacer de petites pierres.",
        'author' => "Confucius",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "L'excellence n'est pas un acte, c'est une habitude.",
        'author' => "Aristote",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Faites que le rêve dévore votre vie afin que la vie ne dévore pas votre rêve.",
        'author' => "Antoine de Saint-Exupéry",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Le pessimiste voit la difficulté dans chaque opportunité, l'optimiste voit l'opportunité dans chaque difficulté.",
        'author' => "Winston Churchill",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Apprendre sans réfléchir est vain, réfléchir sans apprendre est dangereux.",
        'author' => "Confucius",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Il n'y a point de génie sans un grain de folie.",
        'author' => "Aristote",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "La persévérance, c'est ce qui rend impossible possible, le possible probable, et le probable réalisé.",
        'author' => "Proverbe arabe",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Le savoir s'acquiert par l'expérience, tout le reste n'est que de l'information.",
        'author' => "Albert Einstein",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Deviens ce que tu es en faisant ce que tu fais.",
        'author' => "Pindare",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "La compétence se cultive dans le silence de l'effort quotidien.",
        'author' => "Sagesse Anonyme",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "On ne réussit pas du premier coup, mais on apprend à chaque essai.",
        'author' => "Proverbe de Sagesse",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "L'économie, c'est l'art de tirer le meilleur parti de la vie.",
        'author' => "John Stuart Mill",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Investir en soi-même, c'est le meilleur placement qui soit.",
        'author' => "Benjamin Franklin",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Le savoir-être est la fondation invisible sur laquelle repose tout le succès visible.",
        'author' => "Sagesse Contemporaine",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Un sou épargné est un sou gagné.",
        'author' => "Proverbe populaire",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "La simplicité est la sophistication suprême.",
        'author' => "Léonard de Vinci",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Ce qui ne me tue pas me rend plus fort.",
        'author' => "Friedrich Nietzsche",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Le véritable voyage de découverte ne consiste pas à chercher de nouveaux paysages, mais à avoir de nouveaux yeux.",
        'author' => "Marcel Proust",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Le savoir est la seule matière qui s'accroît quand on la partage.",
        'author' => "Socrates",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Rien n'est permanent, sauf le changement.",
        'author' => "Héraclite",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "La richesse ne consiste pas à avoir de grandes possessions, mais à avoir peu de besoins.",
        'author' => "Épictète",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Agis de telle sorte que tu traites l'humanité toujours comme une fin et jamais comme un moyen.",
        'author' => "Emmanuel Kant",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Il faut manger pour vivre et non vivre pour manger.",
        'author' => "Molière",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "La patience est amère, but son fruit est doux.",
        'author' => "Jean-Jacques Rousseau",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "La folie, c'est de faire toujours la même chose et de s'attendre à un résultat différent.",
        'author' => "Albert Einstein",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Le plus grand risque est de ne prendre aucun risque.",
        'author' => "Mark Zuckerberg",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Chaque homme est une création de ses pensées : ce qu'il pense, il le devient.",
        'author' => "Mahatma Gandhi",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "La fortune sourit aux audaudacieux.",
        'author' => "Virgile",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Savoir écouter, c'est posséder, outre le sien, le cerveau des autres.",
        'author' => "Leonardo da Vinci",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Celui qui contrôle sa paresse maîtrise son destin.",
        'author' => "Proverbe Africain",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "La liberté financière est à la portée de ceux qui savent planifier.",
        'author' => "Adam Smith",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Le savoir-être guide le savoir-faire vers la sagesse.",
        'author' => "Sagesse Orientale",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Un bon plan aujourd'hui vaut mieux qu'un parfait plan demain.",
        'author' => "George S. Patton",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "La discipline est le pont entre les objectifs et l'accomplissement.",
        'author' => "Jim Rohn",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "La valeur d'un homme se mesure par ce qu'il donne et non par ce qu'il est capable de recevoir.",
        'author' => "Albert Einstein",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "La gratitude transforme ce que nous avons en suffisance.",
        'author' => "Melody Beattie",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Ne comptez pas les jours, faites que les jours comptent.",
        'author' => "Muhammad Ali",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Le succès n'est pas final, l'échec n'est pas fatal : c'est le courage de continuer qui compte.",
        'author' => "Winston Churchill",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Connais-toi toi-même et tu connaîtras l'univers et les dieux.",
        'author' => "Inscription du temple de Delphes",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Le futur dépend de ce que vous faites aujourd'hui.",
        'author' => "Mahatma Gandhi",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Le vrai savoir, c'est de savoir que l'on sait rien.",
        'author' => "Socrate",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "L'éducation est l'arme la plus puissante qu'on puisse utiliser pour changer le monde.",
        'author' => "Nelson Mandela",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "On ne voit bien qu'avec le cœur. L'essentiel est invisible pour les yeux.",
        'author' => "Antoine de Saint-Exupéry",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "L'art de la réussite consiste à savoir s'entourer des meilleurs.",
        'author' => "John Fitzgerald Kennedy",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Il n'y a pas de vent favorable pour celui qui ne sait où il va.",
        'author' => "Sénèque",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Rien ne se perd, rien ne se crée, tout se transforme.",
        'author' => "Antoine Lavoisier",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Le talent sans travail n'est qu'une habitude de la paresse.",
        'author' => "Jacques Brel",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "La vie est un mystère qu'il faut vivre, et non un problème à résoudre.",
        'author' => "Gandhi",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "La simplicité est la sophistication suprême.",
        'author' => "Léonard de Vinci",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "La monnaie est le nerf de la guerre et des affaires.",
        'author' => "Cicéron",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Travailler dur pour quelque chose que nous n'aimons pas s'appelle du stress; travailler dur pour quelque chose que nous aimons s'appelle de la passion.",
        'author' => "Simon Sinek",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "La plus grande gloire n'est pas de ne jamais tomber, mais de se relever à chaque chute.",
        'author' => "Confucius",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Savoir c'est pouvoir.",
        'author' => "Francis Bacon",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Mieux vaut allumer une bougie que maudire les ténèbres.",
        'author' => "Proverbe Chinois",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "L'optimisme est la foi qui mène au succès.",
        'author' => "Helen Keller",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Celui qui déplace une montagne commence par déplacer de petites pierres.",
        'author' => "Confucius",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Le secret de l'avance, c'est de commencer.",
        'author' => "Mark Twain",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "L'esprit s'enrichit de ce qu'il reçoit, le cœur de ce qu'il donne.",
        'author' => "Victor Hugo",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Un voyage de mille lieues commence toujours par un premier pas.",
        'author' => "Lao-Tseu",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Vivre, c'est naître à chaque instant.",
        'author' => "Erich Fromm",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Le temps c'est de l'argent.",
        'author' => "Benjamin Franklin",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Il n'y a point de chemins de fleurs qui conduisent à la gloire.",
        'author' => "La Fontaine",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "L'éducation est notre passeport pour l'avenir, car demain appartient à ceux qui le préparent aujourd'hui.",
        'author' => "Malcolm X",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Changer ses pensées, c'est changer son monde.",
        'author' => "Norman Vincent Peale",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "La gentillesse en mots crée la confiance. La gentillesse en pensée crée la profondeur. La gentillesse en don crée l'amour.",
        'author' => "Lao-Tseu",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "La sagesse suprême est d'avoir des rêves assez grands pour ne pas les perdre de vue pendant qu'on les poursuit.",
        'author' => "Oscar Wilde",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Le monde est un livre dont chaque page lue nous rapproche de la sagesse.",
        'author' => "Saint Augustin",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "La critique est aisée, et l'art est difficile.",
        'author' => "Philippe Néricault Destouches",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "On ne peut pas donner ce que l'on n'a pas.",
        'author' => "Proverbe",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Le bonheur n'est pas quelque chose de prêt à l'emploi. Il vient de vos propres actions.",
        'author' => "Dalaï Lama",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Celui qui ne progresse pas chaque jour recule chaque jour.",
        'author' => "Confucius",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Le succès consiste à aller d'échec en échec sans perdre son enthousiasme.",
        'author' => "Winston Churchill",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "La qualité n'est jamais un accident ; elle est toujours le résultat d'un effort intelligent.",
        'author' => "John Ruskin",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Investir dans la connaissance paie toujours le meilleur intérêt.",
        'author' => "Benjamin Franklin",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "La force ne vient pas de la capacité physique. Elle vient d'une volonté indomptable.",
        'author' => "Mahatma Gandhi",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "La rigueur est la compagne du savoir-faire.",
        'author' => "Proverbe d'Artisan",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Un homme qui n'a pas d'objectifs ne risque pas de les atteindre.",
        'author' => "Sun Tzu",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "L'homme sage ne dit pas ce qu'il sait, l'homme intelligent ne sait pas tout ce qu'il dit.",
        'author' => "Proverbe Oriental",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Le plus grand secret pour le bonheur, c'est d'être bien avec soi-même.",
        'author' => "Fontenelle",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Il n'y a point de maître sans apprentissage.",
        'author' => "Proverbe Français",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "L'économie des forces mène à la maîtrise de l'art.",
        'author' => "Proverbe",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "La discipline est l'âme d'une armée, elle rend les petits groupes redoutables.",
        'author' => "George Washington",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "La simplicité est la clé de la vraie élégance et du savoir-vivre.",
        'author' => "Coco Chanel",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "La vie exige de la persévérance et beaucoup de passion.",
        'author' => "Amelia Earhart",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Apprendre, c'est grandir sans fin.",
        'author' => "Proverbe Moderne",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Le grand art de la vie est de savoir s'adapter à toutes les circonstances.",
        'author' => "Sénèque",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "La richesse d'un pays réside dans la valeur de son capital humain.",
        'author' => "Adam Smith",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Qui veut faire quelque chose trouve un moyen, qui ne veut rien faire trouve une excuse.",
        'author' => "Proverbe Arabe",
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'content' => "Le savoir-être se voit dans le regard que l'on porte sur les autres.",
        'author' => "Sagesse Humaine",
        'created_at' => now(),
        'updated_at' => now(),
    ]


        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
