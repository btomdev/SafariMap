<?php

namespace App\DataFixtures;

use App\Entity\SafariDay;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class SafariDayFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $days = $this->getSafariDaysData();

        foreach ($days as $dayData) {
            $safariDay = new SafariDay(
                day: $dayData['day'],
                title: $dayData['title'],
                description: $dayData['description'],
                latitude: $dayData['latitude'],
                longitude: $dayData['longitude'],
                distance: $dayData['distance'],
                duration: $dayData['duration'],
                accommodation: $dayData['accommodation'],
                accommodationDescription: $dayData['accommodationDescription'] ?? null,
                activities: $dayData['activities'],
                wildlife: $dayData['wildlife'],
                highlights: $dayData['highlights'],
                parkName: $dayData['parkName'] ?? null,
                parkDescription: $dayData['parkDescription'] ?? null,
                nextLatitude: $dayData['nextLatitude'],
                nextLongitude: $dayData['nextLongitude'],
                images: $dayData['images'] ?? [],
            );

            $manager->persist($safariDay);
        }

        $manager->flush();
    }

    private function getSafariDaysData(): array
    {
        return [
            [
                'day' => 1,
                'title' => 'Arrivée Aéroport de Kilimandjaro - Arusha',
                'description' => 'Bienvenue en Tanzanie ! Selon vos vols, arrivée à l\'aéroport de Kilimandjaro dans l\'après-midi ou soirée. Accueil par notre équipe, court transfert pour rejoindre votre lodge. Pour débuter ou terminer votre safari, l\'Arumeru Lodge est idéalement situé entre la ville d\'Arusha et l\'aéroport de Kilimandjaro. Construit sur une ancienne plantation de caféiers, ce lodge avec une vue imprenable sur le Mt Meru et le Kilimandjaro, est un îlot de tranquillité dans de luxuriants jardins tropicaux. La grande piscine chauffée, permet de se relaxer au milieu de ces espaces verdoyants. Les 30 chambres de l\'Arumeru Lodge, sont spacieuses et décorées avec goût. Chaque chambre offre une terrasse donnant sur les jardins où vous pourrez apercevoir les petites antilopes Dik-dik et les pintades en liberté entre les chalets.',
                'latitude' => -3.3869,
                'longitude' => 36.6830,
                'distance' => 45,
                'duration' => '50 min',
                'accommodation' => 'Arumeru Lodge',
                'accommodationDescription' => '30 chambres spacieuses avec terrasse, vue sur Mt Meru et Kilimandjaro, piscine chauffée, jardins tropicaux',
                'activities' => [
                    'Accueil à l\'aéroport',
                    'Transfert au lodge',
                    'Relaxation dans les jardins',
                    'Piscine chauffée'
                ],
                'wildlife' => [
                    'Antilopes Dik-dik',
                    'Pintades'
                ],
                'highlights' => [
                    'Vue imprenable sur le Mt Meru et le Kilimandjaro',
                    'Ancienne plantation de caféiers',
                    'Jardins tropicaux luxuriants'
                ],
                'nextLatitude' => -4.0500,
                'nextLongitude' => 36.0000,
                'images' => [
                    ['src' => '/images/safari/day1-arumeru-pool.png', 'alt' => 'Arumeru Lodge - Piscine et jardins tropicaux'],
                    ['src' => '/images/safari/day1-arumeru-room.png', 'alt' => 'Arumeru Lodge - Chambre avec lit à baldaquin'],
                ],
            ],
            [
                'day' => 2,
                'title' => 'Tarangire',
                'description' => 'Départ après le petit-déjeuner pour une journée de safari dans le parc national du Tarangire. Déjeuner pique-nique au coeur du parc. En fin d\'après-midi court transfert pour rejoindre votre hébergement. Perché sur le sommet d\'un imposant massif granitique, ce camp a le privilège d\'être dans l\'enceinte même du parc national du Tarangire. Les 16 tentes sont toutes équipées de vrais lits, d\'un mobilier de terrasse ainsi que d\'une partie sanitaire attenante avec douche chaude, petit lavabo et WC. Depuis les terrasses, on domine le parc du Tarangire ainsi que les lacs Manyara et Burunge. Un petit bar construit autour des rochers est disponible. Une plateforme en bois domine le parc et forme une terrasse où vous pourrez appréciez de mémorables couchers de soleil à l\'heure de l\'apéritif. Après le diner vous pourrez vous installer autour du feu de camp, pour faire connaissance avec les Masais qui gardent le camp ou tout simplement apprécier le ciel étoilé.',
                'latitude' => -4.0500,
                'longitude' => 36.0000,
                'distance' => 120,
                'duration' => '2h',
                'accommodation' => 'Maweninga Camp',
                'accommodationDescription' => '16 tentes équipées, perché sur massif granitique dans le parc, bar, plateforme pour couchers de soleil, feu de camp avec Masais',
                'activities' => [
                    'Safari dans le parc national du Tarangire',
                    'Déjeuner pique-nique',
                    'Coucher de soleil sur plateforme',
                    'Feu de camp avec Masais',
                    'Observation du ciel étoilé'
                ],
                'wildlife' => [
                    'Éléphants (plusieurs centaines de têtes)',
                    'Antilopes Oryx',
                    'Gazelles à long cou (Gérénuk)',
                    'Petit Koudou',
                    'Prédateurs'
                ],
                'highlights' => [
                    'Parc établi en 1970, 2600 km²',
                    'Rivière Tarangire traverse le parc',
                    'Champs de baobabs',
                    'Plus grande concentration de faune après le Serengeti',
                    'Altitude 1100 mètres',
                    'Antilopes de zones désertiques',
                    'Vue sur les lacs Manyara et Burunge'
                ],
                'parkName' => 'Parc National du Tarangire',
                'parkDescription' => '2600 km², altitude 1100m, établi en 1970. Traversé par la rivière Tarangire du Sud au Nord. Célèbre pour ses champs de baobabs et sa concentration massive d\'éléphants. Deuxième plus grande concentration de faune après le Serengeti.',
                'nextLatitude' => -3.5333,
                'nextLongitude' => 35.8333,
                'images' => [
                    ['src' => '/images/safari/day2-maweninga-tent.png', 'alt' => 'Maweninga Camp - Tente avec vue panoramique'],
                    ['src' => '/images/safari/day2-elephant.png', 'alt' => 'Éléphant du Tarangire'],
                    ['src' => '/images/safari/day2-starling.png', 'alt' => 'Oiseau Superbe Étourneau - Tarangire'],
                ],
            ],
            [
                'day' => 3,
                'title' => 'Tarangire / Lac Manyara / Karatu',
                'description' => 'Dernier safari matinal dans le parc national du Tarangire ; puis poursuite de votre journée de safari dans le parc national du Lac Manyara. Déjeuner pique-nique dans le parc. En fin d\'après-midi, sortie du parc et transfert vers la région de Karatu. Idéalement situé (à seulement 8 km de l\'entrée du NCA), le Bashay Rift Lodge est construit au sommet d\'une colline en plein cœur d\'une plantation de caféiers et bénéficie d\'une vue imprenable (360°) sur la région qui s\'étend des contreforts du Ngorongoro jusqu\'aux bords de la Rift Valley (Lake Eyasi). Le lodge est composé de 37 chambres aménagées différemment, les meilleures possibilités vous seront proposées selon que vous soyez une famille, un groupe d\'amis ou un couple en voyage de noces. Le Bashay Rift Lodge propose un confort digne d\'un établissement 4 étoiles.',
                'latitude' => -3.5333,
                'longitude' => 35.8333,
                'distance' => 150,
                'duration' => '2h40',
                'accommodation' => 'Bashay Rift Lodge',
                'accommodationDescription' => '37 chambres 4 étoiles, sommet d\'une colline, plantation de caféiers, vue 360° Ngorongoro-Rift Valley, spa, activités VTT',
                'activities' => [
                    'Safari matinal Tarangire',
                    'Safari Lac Manyara',
                    'Déjeuner pique-nique',
                    'Massages au spa',
                    'Sortie en VTT (optionnel)',
                    'Visite plantations de caféiers (optionnel)',
                    'Visite de village (optionnel)',
                    'Excursion au lac Eyasi (optionnel)'
                ],
                'wildlife' => [
                    'Plus de 400 espèces d\'oiseaux',
                    'Gros mammifères'
                ],
                'highlights' => [
                    'Parc du Lac Manyara: 330 km² (230 de lac)',
                    'Falaises rouges et brunes de 600m (escarpement Rift Valley)',
                    'Premier contact de qualité avec la faune tanzanienne',
                    'Paradis pour ornithologues',
                    'Vue 360° sur Ngorongoro et Rift Valley',
                    'À 8 km de l\'entrée du NCA'
                ],
                'parkName' => 'Parc du Lac Manyara',
                'parkDescription' => '330 km² (dont 230 km² de lac). Falaises rouges et brunes de 600m formant l\'escarpement de la Rift Valley. Plus de 400 espèces d\'oiseaux recensées. Premier contact de qualité avec la faune tanzanienne.',
                'nextLatitude' => -3.3500,
                'nextLongitude' => 35.6667,
                'images' => [
                    ['src' => '/images/safari/day3-bashay-lodge.png', 'alt' => 'Bashay Rift Lodge - Chambre spacieuse'],
                    ['src' => '/images/safari/day3-bashay-pool.png', 'alt' => 'Bashay Rift Lodge - Piscine avec vue panoramique'],
                ],
            ],
            [
                'day' => 4,
                'title' => 'Karatu / Cratère du Ngorongoro / Olduvai',
                'description' => 'Départ en milieu de matinée pour un safari dans le Cratère du Ngorongoro. Déjeuner pique-nique dans le cratère. En milieu d\'après-midi, sortie du cratère et départ pour la région d\'Olduvai. Arrivée au camp et départ pour une petite marche escortée de Masais pour aller admirer du haut des kopjes le coucher du soleil sur les plaines du Serengeti. D\'une capacité de 17 tentes, harmonieusement disposées autour du kopjes central, le camp d\'Olduvai est le point de départ (à pied) de circuits de trek : du plus simple (admirer le coucher de soleil sur les plaines du Serengeti), jusqu\'à des treks de plusieurs jours. Le camp d\'Olduvai s\'est vu attribué en 2011 la distinction de meilleure Camp par la revue française Hôtel & Lodge. Olduvai camp reste une étape incontournable si vous souhaitez vivre une expérience inoubliable. Dans cette zone les safaris hors-pistes sont possibles et la rencontre avec les Masais reste ici naturelle et sincère.',
                'latitude' => -3.1700,
                'longitude' => 35.5900,
                'distance' => 70,
                'duration' => '1h10',
                'accommodation' => 'Olduvai Camp',
                'accommodationDescription' => '17 tentes autour de kopjes, excellent confort, douche chaude, distinction \'meilleur Camp 2011\', point de départ treks',
                'activities' => [
                    'Safari dans le cratère du Ngorongoro',
                    'Déjeuner pique-nique dans le cratère',
                    'Marche escortée de Masais',
                    'Coucher de soleil sur les plaines du Serengeti depuis les kopjes',
                    'Safaris hors-pistes',
                    'Circuits de trek',
                    'Rencontre avec les Masais'
                ],
                'wildlife' => [
                    'Rhinocéros noir (environ 20 individus)',
                    'Lions (plus forte densité de prédateurs mammifères d\'Afrique)',
                    'Vieux éléphants mâles (défenses impressionnantes)',
                    'Variété impressionnante d\'animaux'
                ],
                'highlights' => [
                    'Cratère du Ngorongoro: 19.2 km de diamètre (taille de Paris)',
                    '610 m de profondeur, 304 km²',
                    'Plus grande caldeira volcanique intacte au monde',
                    'Dernier bastion du Rhinocéros noir en Tanzanie du nord',
                    'Plus forte densité de prédateurs mammifères d\'Afrique',
                    'Population de lions la plus dense connue',
                    'Joyau sans égal des safaris en Tanzanie',
                    'Marécages avec éléphants aux défenses impressionnantes',
                    'Vue sur les plaines du Serengeti depuis les kopjes'
                ],
                'parkName' => 'Cratère du Ngorongoro',
                'parkDescription' => 'Plus grande caldeira volcanique intacte au monde. 19.2 km de diamètre (taille de Paris), 610m de profondeur, 304 km². Environ 20 rhinocéros noirs (dernier bastion en Tanzanie du nord). Population de lions la plus dense connue. Plus forte densité de prédateurs mammifères d\'Afrique.',
                'nextLatitude' => -2.9930,
                'nextLongitude' => 35.3505,
                'images' => [
                    ['src' => '/images/safari/day4-ngorongoro-panorama.png', 'alt' => 'Cratère du Ngorongoro - Vue panoramique'],
                    ['src' => '/images/safari/day4-leopard.png', 'alt' => 'Léopard dans le Ngorongoro'],
                    ['src' => '/images/safari/day4-olduvai-tent.png', 'alt' => 'Olduvai Camp - Tente de luxe'],
                    ['src' => '/images/safari/day4-olduvai-masai.png', 'alt' => 'Masai marchant dans les plaines'],
                ],
            ],
            [
                'day' => 5,
                'title' => 'Olduvai / Serengeti (Seronera)',
                'description' => 'Départ après le petit-déjeuner pour une journée de safari la région centrale du parc du Serengeti. Déjeuner pique-nique. En fin d\'après-midi, court transfert pour rejoindre votre camp. Ce camp semi permanent est installé au cœur du Serengeti pour la saison est le prolongement parfait d\'une journée de safari. Les 16 tentes offrent tout le confort nécessaire (sanitaire attenant, douche chaude, lavabo, électricité solaire). Ici l\'harmonie avec la nature et l\'expérience d\'une nuit en pleine brousse prévalent sur le confort… Ambiance conviviale avec un dîner servi sous une grande tente. Fin de soirée, au bar (très cosy) ou à la lumière des lampes à pétrole autour d\'un feu de camp. Ou bien au calme de l\'avancée de votre tente, regagnée sous la garde d\'un guerrier Massaï.',
                'latitude' => -2.4500,
                'longitude' => 34.8000,
                'distance' => 130,
                'duration' => '2h30',
                'accommodation' => 'Ronjo Camp',
                'accommodationDescription' => '16 tentes semi-permanent, confort nécessaire, sanitaire attenant, électricité solaire, bar cosy, feu de camp, garde Massaï',
                'activities' => [
                    'Safari dans la région centrale du Serengeti (Seronera)',
                    'Déjeuner pique-nique',
                    'Dîner sous grande tente',
                    'Soirée au bar ou autour du feu de camp',
                    'Nuit en pleine brousse'
                ],
                'wildlife' => [
                    'Six millions de sabots (migration annuelle)',
                    'Gnous',
                    'Zèbres',
                    'Gazelles',
                    'Immenses troupeaux de buffles',
                    'Groupes d\'éléphants',
                    'Girafes',
                    'Milliers de gazelles et d\'antilopes',
                    'Fauves (lions, léopards, guépards)',
                    'Plus de 100 espèces de bousiers',
                    'Plus de 500 espèces d\'oiseaux'
                ],
                'highlights' => [
                    'Le plus ancien et le plus célèbre des parcs tanzaniens',
                    'Superficie: 14.763 km² (presque 2 fois la Corse)',
                    'Migration annuelle célèbre',
                    'Spectacle de la lutte prédateurs/proies',
                    'Biotopes très différents',
                    'Spectacle permanent',
                    'Harmonie avec la nature',
                    'Expérience en pleine brousse'
                ],
                'parkName' => 'Parc National du Serengeti',
                'parkDescription' => 'Le plus ancien et le plus célèbre des parcs tanzaniens. 14.763 km² (presque 2 fois la Corse). Migration annuelle de 6 millions de sabots (gnous, zèbres, gazelles). Plus de 500 espèces d\'oiseaux. Spectacle permanent de la lutte prédateurs/proies.',
                'nextLatitude' => -2.4500,
                'nextLongitude' => 34.8000,
                'images' => [
                    ['src' => '/images/safari/day5-ronjo-tent.png', 'alt' => 'Ronjo Camp - Tente safari'],
                    ['src' => '/images/safari/day5-ronjo-night.png', 'alt' => 'Ronjo Camp - Ambiance nocturne avec lampes à pétrole'],
                    ['src' => '/images/safari/day5-sunset-acacia.png', 'alt' => 'Coucher de soleil sous un acacia - Serengeti'],
                ],
            ],
            [
                'day' => 6,
                'title' => 'Serengeti (Seronera)',
                'description' => 'Grande journée de safari dans le parc national du Serengeti. Pique-nique en brousse ou possibilité de revenir au camp pour le déjeuner.',
                'latitude' => -2.4500,
                'longitude' => 34.8000,
                'distance' => 0,
                'duration' => '0',
                'accommodation' => 'Ronjo Camp',
                'accommodationDescription' => '16 tentes semi-permanent, confort nécessaire, sanitaire attenant, électricité solaire, bar cosy, feu de camp, garde Massaï',
                'activities' => [
                    'Grande journée de safari',
                    'Pique-nique en brousse',
                    'Observation de la faune',
                    'Soirée au camp'
                ],
                'wildlife' => [
                    'Gnous',
                    'Zèbres',
                    'Gazelles',
                    'Buffles',
                    'Éléphants',
                    'Girafes',
                    'Antilopes',
                    'Lions',
                    'Léopards',
                    'Guépards'
                ],
                'highlights' => [
                    'Journée complète dans le Serengeti',
                    'Flexibilité pour déjeuner en brousse ou au camp',
                    'Observation intensive de la faune'
                ],
                'parkName' => 'Parc National du Serengeti',
                'parkDescription' => 'Le plus ancien et le plus célèbre des parcs tanzaniens. 14.763 km² (presque 2 fois la Corse). Migration annuelle de 6 millions de sabots (gnous, zèbres, gazelles). Plus de 500 espèces d\'oiseaux.',
                'nextLatitude' => -2.9667,
                'nextLongitude' => 34.8667,
                'images' => [
                    ['src' => '/images/safari/day6-lioness-drinking.png', 'alt' => 'Lionne buvant dans le Serengeti'],
                    ['src' => '/images/safari/day6-lion-grass.png', 'alt' => 'Lion dans les hautes herbes'],
                    ['src' => '/images/safari/day6-cheetah-cubs.png', 'alt' => 'Bébés guépards jouant'],
                    ['src' => '/images/safari/day6-serengeti-elephants.png', 'alt' => 'Éléphants dans le Serengeti'],
                ],
            ],
            [
                'day' => 7,
                'title' => 'Serengeti / Ndutu / Karatu',
                'description' => 'Dernier safari matinal dans le parc national du Serengeti, puis départ et continuation de votre journée de safari dans la région de Ndutu qui à cette période de l\'année la région devient le théâtre d\'un phénomène spectaculaire avec la grande migration des gnous qui s\'étale sur des kilomètres. Déjeuner pique-nique durant le safari. Dans l\'après-midi sortie de la NCA et départ pour Karatu, arrivée au lodge en fin d\'après-midi. La région de Ndutu fait partie de l\'aire de conservation du Ngorongoro. Elle se situe à l\'Ouest, non loin du parc national du Serengeti, dans le chemin de la grande migration. La région de Ndutu est couverte d\'acacias, d\'une steppe buissonnante et également de lacs sodés : les lacs Ndutu et Masek. La meilleure période pour des safaris dans cette zone se situe de janvier à mars : cette région devient le théâtre d\'un phénomène spectaculaire avec la grande migration des Gnous qui s\'étale sur des kilomètres. Elle est surtout célèbre pour sa population de guépard qui a été sujet à de nombreux documentaires.',
                'latitude' => -2.9667,
                'longitude' => 34.8667,
                'distance' => 0,
                'duration' => '0',
                'accommodation' => 'Bashay Rift Lodge',
                'accommodationDescription' => '37 chambres 4 étoiles, sommet d\'une colline, plantation de caféiers, vue 360° Ngorongoro-Rift Valley',
                'activities' => [
                    'Safari matinal Serengeti',
                    'Safari dans la région de Ndutu',
                    'Observation de la grande migration',
                    'Déjeuner pique-nique',
                    'Transfert vers Karatu'
                ],
                'wildlife' => [
                    'Grande migration des gnous (des kilomètres)',
                    'Guépards (population célèbre)',
                    'Faune du Serengeti'
                ],
                'highlights' => [
                    'Région de Ndutu dans l\'aire de conservation du Ngorongoro',
                    'Grande migration spectaculaire (janvier-mars)',
                    'Population célèbre de guépards',
                    'Couverte d\'acacias et steppe buissonnante',
                    'Lacs sodés: Ndutu et Masek',
                    'Chemin de la grande migration',
                    'Phénomène spectaculaire s\'étalant sur des kilomètres'
                ],
                'parkName' => 'Région de Ndutu',
                'parkDescription' => 'Aire de conservation du Ngorongoro (Ouest, près du Serengeti). Dans le chemin de la grande migration. Meilleure période: janvier à mars. Couverte d\'acacias et steppe buissonnante. Lacs sodés: Ndutu et Masek. Population célèbre de guépards (sujets de nombreux documentaires).',
                'nextLatitude' => -3.3500,
                'nextLongitude' => 35.6667,
                'images' => [
                    ['src' => '/images/safari/day7-giraffes.png', 'alt' => 'Girafes dans la région de Ndutu'],
                    ['src' => '/images/safari/day7-cheetahs.png', 'alt' => 'Guépards de Ndutu'],
                ],
            ],
            [
                'day' => 8,
                'title' => 'Karatu / Arusha / Zanzibar',
                'description' => 'Départ dans la matinée pour Arusha. Déjeuner au Blue Heron Restaurant. Dans l\'après-midi, transfert pour l\'aéroport d\'Arusha afin d\'embarquer sur un vol régulier à destination de l\'île de Zanzibar. Arrivée à Zanzibar, accueil et transfert pour rejoindre votre hôtel. Le Karafuu Beach Resort & Spa est situé sur la côte Est de Zanzibar, sur une plage de sable blanc bordée de palmiers. Ses 150 chambres sont spacieuses et climatisées avec une belle véranda meublée, toutes décorées dans un style traditionnel et présentent un bon niveau de confort : terrasse, lit à moustiquaire, téléphone, minibar, salle de bains avec sèche-cheveux, coffre-fort, connexion Wifi… L\'établissement comporte 3 restaurants servant des repas sous forme de buffets ou de menus à la carte. Cet hôtel propose un excellent rapport qualité/prix et toute la gamme de service d\'un 4 étoiles : centre de plongée, boutiques, courts de tennis, gymnase et spa, 3 piscines où des transats sont mis à votre disposition.',
                'latitude' => -6.1659,
                'longitude' => 39.1880,
                'distance' => 0,
                'duration' => '0',
                'accommodation' => 'Karafuu Beach Resort & Spa',
                'accommodationDescription' => '150 chambres 4 étoiles climatisées, plage de sable blanc, 3 restaurants, centre de plongée, spa, 3 piscines, tennis, gymnase',
                'activities' => [
                    'Transfert Karatu-Arusha',
                    'Déjeuner au Blue Heron Restaurant',
                    'Vol Arusha-Zanzibar',
                    'Accueil à Zanzibar',
                    'Installation à l\'hôtel',
                    'Plage de sable blanc'
                ],
                'wildlife' => [],
                'highlights' => [
                    'Transition safari vers balnéaire',
                    'Arrivée à Zanzibar, l\'île aux épices',
                    'Côte Est de Zanzibar',
                    'Plage de sable blanc bordée de palmiers',
                    'Hôtel 4 étoiles excellent rapport qualité/prix'
                ],
                'nextLatitude' => -6.1659,
                'nextLongitude' => 39.1880,
                'images' => [
                    ['src' => '/images/safari/day8-karafuu-cottage.png', 'alt' => 'Karafuu Beach Resort - Cottage sur la plage'],
                    ['src' => '/images/safari/day8-karafuu-pool.png', 'alt' => 'Karafuu Beach Resort - Piscine'],
                ],
            ],
            [
                'day' => 9,
                'title' => 'Zanzibar',
                'description' => 'Profitez de 2 jours entiers sur l\'île aux épices. Vous pourrez profiter des merveilleuses plages et des nombreuses activités proposées sur l\'île (avec supplément).',
                'latitude' => -6.1659,
                'longitude' => 39.1880,
                'distance' => 0,
                'duration' => '0',
                'accommodation' => 'Karafuu Beach Resort & Spa',
                'accommodationDescription' => 'Chambre Cottage en demi-pension',
                'activities' => [
                    'Plage',
                    'Plongée (optionnel)',
                    'Activités nautiques (optionnel)',
                    'Spa (optionnel)',
                    'Tennis (optionnel)',
                    'Piscine',
                    'Exploration de l\'île (optionnel)'
                ],
                'wildlife' => [],
                'highlights' => [
                    'Jour de repos complet',
                    'Île aux épices',
                    'Plages paradisiaques',
                    'Activités variées disponibles'
                ],
                'nextLatitude' => -6.1659,
                'nextLongitude' => 39.1880,
                'images' => [
                    ['src' => '/images/safari/day9-zanzibar-dhow.png', 'alt' => 'Zanzibar - Plage et dhow traditionnel'],
                    ['src' => '/images/safari/day9-stone-town.jpg', 'alt' => 'Stone Town - Ruelles et portes sculptées'],
                    ['src' => '/images/safari/day9-spice-market.jpg', 'alt' => 'Marché aux épices de Zanzibar'],
                ],
            ],
            [
                'day' => 10,
                'title' => 'Zanzibar',
                'description' => 'Profitez de 2 jours entiers sur l\'île aux épices. Vous pourrez profiter des merveilleuses plages et des nombreuses activités proposées sur l\'île (avec supplément).',
                'latitude' => -6.1659,
                'longitude' => 39.1880,
                'distance' => 0,
                'duration' => '0',
                'accommodation' => 'Karafuu Beach Resort & Spa',
                'accommodationDescription' => 'Chambre Cottage en demi-pension',
                'activities' => [
                    'Plage',
                    'Plongée (optionnel)',
                    'Activités nautiques (optionnel)',
                    'Spa (optionnel)',
                    'Tennis (optionnel)',
                    'Piscine',
                    'Exploration de l\'île (optionnel)'
                ],
                'wildlife' => [],
                'highlights' => [
                    'Deuxième jour de repos complet',
                    'Île aux épices',
                    'Plages paradisiaques',
                    'Activités variées disponibles'
                ],
                'nextLatitude' => null,
                'nextLongitude' => null,
                'images' => [
                    ['src' => '/images/safari/day10-nungwi-beach.jpg', 'alt' => 'Plage de Nungwi - Eau turquoise'],
                    ['src' => '/images/safari/day10-rock-restaurant.jpg', 'alt' => 'The Rock Restaurant - Lieu emblématique'],
                ],
            ],
            [
                'day' => 11,
                'title' => 'Zanzibar - Aéroport ZNZ',
                'description' => 'Selon vos horaires d\'avion, profitez encore des plages avant votre transfert sur l\'aéroport pour votre vol retour.',
                'latitude' => -6.1659,
                'longitude' => 39.1880,
                'distance' => 0,
                'duration' => '0',
                'accommodation' => null,
                'accommodationDescription' => null,
                'activities' => [
                    'Dernière matinée à la plage',
                    'Transfert à l\'aéroport',
                    'Vol retour'
                ],
                'wildlife' => [],
                'highlights' => [
                    'Fin du safari',
                    'Derniers moments à Zanzibar',
                    'Vol retour'
                ],
                'nextLatitude' => null,
                'nextLongitude' => null,
                'images' => [
                    ['src' => '/images/safari/day11-beach-sunset.jpg', 'alt' => 'Coucher de soleil sur la plage de Zanzibar'],
                    ['src' => '/images/safari/day11-zanzibar-aerial.jpg', 'alt' => 'Vue aérienne côte de Zanzibar'],
                ],
            ],
        ];
    }
}
