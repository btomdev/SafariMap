# AUDIT COMPLET - SafariMap Project

**Date:** 2026-02-10
**Agent:** auditor
**Mission:** Analyse complète du code existant et extraction des données du PDF TANZANIE.pdf

---

## 1. ÉTAT ACTUEL DU PROJET

### 1.1 Architecture Technique

**Stack confirmé:**
- PHP 8.4 avec Symfony 7.2
- Doctrine ORM 3 (PostgreSQL 16)
- AssetMapper avec Stimulus 3.2.2 et Turbo 7.3.0
- Twig pour les templates
- PHPUnit 12 pour les tests

**Dépendances principales installées:**
- doctrine/orm: ^3.3
- symfony/stimulus-bundle: ^2.25
- symfony/ux-turbo: ^2.25
- phpunit/phpunit: ^12.1

### 1.2 Code Existant

#### ✅ Ce qui existe:

1. **Entité SafariDay** (`src/Entity/SafariDay.php`)
   - Tous les champs nécessaires sont présents:
     - `id`, `day`, `title`, `description`
     - `latitude`, `longitude` (float)
     - `distance` (int), `duration` (string)
     - `accommodation` (string)
     - `activities` (array), `wildlife` (array), `highlights` (array)
     - `nextLatitude`, `nextLongitude` (nullable string)
   - Méthode `toArray()` pour sérialisation
   - Mapping Doctrine avec attributs PHP 8

2. **Repository** (`src/Repository/SafariDayRepository.php`)
   - Repository basique Doctrine
   - Pas de méthodes custom (uniquement le template généré)

3. **Templates** (`templates/`)
   - `base.html.twig` minimal (structure de base uniquement)
   - Pas de templates spécifiques pour la carte ou les jours

4. **Assets** (`assets/`)
   - Configuration de base Stimulus et Turbo
   - `app.css` avec background skyblue (placeholder)
   - Pas de contrôleurs Stimulus personnalisés
   - Pas d'intégration de carte interactive

5. **Configuration**
   - Doctrine configuré pour PostgreSQL
   - AssetMapper configuré avec importmap
   - Environnements (dev, test, prod) configurés

#### ❌ Ce qui manque:

1. **Backend:**
   - Aucun contrôleur (dossier `src/Controller/` vide)
   - Pas d'API REST pour exposer les données
   - Pas de fixtures pour charger les données du PDF
   - Pas de migration pour créer la table `safari_day`
   - Pas de services métier

2. **Frontend:**
   - Pas d'intégration de carte (Leaflet/OpenLayers)
   - Pas de templates pour afficher les jours
   - Pas de contrôleurs Stimulus personnalisés
   - Pas de CSS/design pour l'interface

3. **Tests:**
   - Dossier `tests/` vide (uniquement `bootstrap.php`)
   - Pas de tests unitaires
   - Pas de tests fonctionnels

4. **Data:**
   - Base de données vide
   - Pas de fixtures avec les données du PDF

---

## 2. PROBLÈMES IDENTIFIÉS DANS LE CODE

### 2.1 Entité SafariDay - Non conforme PHP 8.4 Best Practices

**Problème critique:** L'entité n'utilise PAS les features modernes de PHP 8.4.

**Violations des règles PHP 8.4:**

1. ❌ **Pas de Constructor Property Promotion**
   - Les propriétés sont déclarées séparément du constructeur
   - Devrait utiliser `public function __construct(private readonly int $id, ...)`

2. ❌ **Pas de `readonly` properties**
   - Toutes les propriétés sont mutables
   - Des champs comme `id`, `day` devraient être `readonly`

3. ❌ **Incohérence de types:**
   - `nextLatitude` et `nextLongitude` sont de type `?string` alors que `latitude` et `longitude` sont `float`
   - Devrait être `?float` pour cohérence

4. ❌ **Pas d'utilisation de Property Hooks PHP 8.4**
   - Pourrait utiliser des hooks pour validation/transformation

5. ❌ **Pas d'Asymmetric Visibility**
   - Toutes les propriétés ont des setters publics
   - Certaines devraient être `public private(set)`

**Code actuel (style ancien):**
```php
#[ORM\Column]
private ?int $day = null;

public function getDay(): ?int
{
    return $this->day;
}

public function setDay(int $day): static
{
    $this->day = $day;
    return $this;
}
```

**Devrait être (style PHP 8.4):**
```php
public function __construct(
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public readonly ?int $id = null,

    #[ORM\Column]
    public private(set) int $day,

    // ... autres propriétés
) {}
```

### 2.2 Repository Sans Méthodes Custom

Le repository est vide (pas de méthodes pour récupérer les jours triés, par numéro, etc.).

**Méthodes manquantes:**
- `findAllOrderedByDay(): array`
- `findByDay(int $day): ?SafariDay`
- `findDaysInRange(int $start, int $end): array`

### 2.3 Absence Totale de Couche Controller/API

Aucun moyen d'exposer les données:
- Pas de page d'accueil
- Pas d'API REST pour les jours
- Pas de routes définies

---

## 3. DONNÉES DU PDF STRUCTURÉES EN JSON

### 3.1 Vue d'ensemble du Safari

```json
{
  "safari_name": "Safari Parcs du Nord & Zanzibar",
  "duration": "11 jours / 10 nuits",
  "dates": "21 février au 3 mars 2026",
  "participants": 4,
  "type": "Entièrement privatisé",
  "highlights": [
    "Entièrement privatisé pour 4 personnes",
    "Les parcs du Nord",
    "Faune d'une grande diversité",
    "La grande migration",
    "Grande variété de paysages",
    "Séjour balnéaire à Zanzibar"
  ],
  "price": {
    "total": 12740,
    "adult": 4080,
    "child": 2290,
    "currency": "EUR"
  }
}
```

### 3.2 Données des Jours (Format SafariDay Entity)

```json
{
  "days": [
    {
      "day": 1,
      "title": "Arrivée Aéroport de Kilimandjaro - Arusha",
      "description": "Bienvenue en Tanzanie ! Selon vos vols, arrivée à l'aéroport de Kilimandjaro dans l'après-midi ou soirée. Accueil par notre équipe, court transfert pour rejoindre votre lodge. Pour débuter ou terminer votre safari, l'Arumeru Lodge est idéalement situé entre la ville d'Arusha et l'aéroport de Kilimandjaro. Construit sur une ancienne plantation de caféiers, ce lodge avec une vue imprenable sur le Mt Meru et le Kilimandjaro, est un îlot de tranquillité dans de luxuriants jardins tropicaux. La grande piscine chauffée, permet de se relaxer au milieu de ces espaces verdoyants. Les 30 chambres de l'Arumeru Lodge, sont spacieuses et décorées avec goût. Chaque chambre offre une terrasse donnant sur les jardins où vous pourrez apercevoir les petites antilopes Dik-dik et les pintades en liberté entre les chalets.",
      "latitude": -3.3869,
      "longitude": 36.6830,
      "distance": 45,
      "duration": "50 min",
      "accommodation": "Arumeru Lodge - 30 chambres spacieuses avec terrasse, vue sur Mt Meru et Kilimandjaro, piscine chauffée, jardins tropicaux",
      "activities": [
        "Accueil à l'aéroport",
        "Transfert au lodge",
        "Relaxation dans les jardins",
        "Piscine chauffée"
      ],
      "wildlife": [
        "Antilopes Dik-dik",
        "Pintades"
      ],
      "highlights": [
        "Vue imprenable sur le Mt Meru et le Kilimandjaro",
        "Ancienne plantation de caféiers",
        "Jardins tropicaux luxuriants"
      ],
      "nextLatitude": -4.0500,
      "nextLongitude": 36.0000
    },
    {
      "day": 2,
      "title": "Tarangire",
      "description": "Départ après le petit-déjeuner pour une journée de safari dans le parc national du Tarangire. Déjeuner pique-nique au coeur du parc. En fin d'après-midi court transfert pour rejoindre votre hébergement. Perché sur le sommet d'un imposant massif granitique, ce camp a le privilège d'être dans l'enceinte même du parc national du Tarangire. Les 16 tentes sont toutes équipées de vrais lits, d'un mobilier de terrasse ainsi que d'une partie sanitaire attenante avec douche chaude, petit lavabo et WC. Depuis les terrasses, on domine le parc du Tarangire ainsi que les lacs Manyara et Burunge. Un petit bar construit autour des rochers est disponible. Une plateforme en bois domine le parc et forme une terrasse où vous pourrez appréciez de mémorables couchers de soleil à l'heure de l'apéritif. Après le diner vous pourrez vous installer autour du feu de camp, pour faire connaissance avec les Masais qui gardent le camp ou tout simplement apprécier le ciel étoilé.",
      "latitude": -4.0500,
      "longitude": 36.0000,
      "distance": 120,
      "duration": "2h",
      "accommodation": "Maweninga Camp - 16 tentes équipées, perché sur massif granitique dans le parc, bar, plateforme pour couchers de soleil, feu de camp avec Masais",
      "activities": [
        "Safari dans le parc national du Tarangire",
        "Déjeuner pique-nique",
        "Coucher de soleil sur plateforme",
        "Feu de camp avec Masais",
        "Observation du ciel étoilé"
      ],
      "wildlife": [
        "Éléphants (plusieurs centaines de têtes)",
        "Antilopes Oryx",
        "Gazelles à long cou (Gérénuk)",
        "Petit Koudou",
        "Prédateurs"
      ],
      "highlights": [
        "Parc établi en 1970, 2600 km²",
        "Rivière Tarangire traverse le parc",
        "Champs de baobabs",
        "Plus grande concentration de faune après le Serengeti",
        "Altitude 1100 mètres",
        "Antilopes de zones désertiques",
        "Vue sur les lacs Manyara et Burunge"
      ],
      "nextLatitude": -3.5333,
      "nextLongitude": 35.8333
    },
    {
      "day": 3,
      "title": "Tarangire / Lac Manyara / Karatu",
      "description": "Dernier safari matinal dans le parc national du Tarangire ; puis poursuite de votre journée de safari dans le parc national du Lac Manyara. Déjeuner pique-nique dans le parc. En fin d'après-midi, sortie du parc et transfert vers la région de Karatu. Idéalement situé (à seulement 8 km de l'entrée du NCA), le Bashay Rift Lodge est construit au sommet d'une colline en plein cœur d'une plantation de caféiers et bénéficie d'une vue imprenable (360°) sur la région qui s'étend des contreforts du Ngorongoro jusqu'aux bords de la Rift Valley (Lake Eyasi). Le lodge est composé de 37 chambres aménagées différemment, les meilleures possibilités vous seront proposées selon que vous soyez une famille, un groupe d'amis ou un couple en voyage de noces. Le Bashay Rift Lodge propose un confort digne d'un établissement 4 étoiles.",
      "latitude": -3.5333,
      "longitude": 35.8333,
      "distance": 150,
      "duration": "2h40",
      "accommodation": "Bashay Rift Lodge - 37 chambres 4 étoiles, sommet d'une colline, plantation de caféiers, vue 360° Ngorongoro-Rift Valley, spa, activités VTT",
      "activities": [
        "Safari matinal Tarangire",
        "Safari Lac Manyara",
        "Déjeuner pique-nique",
        "Massages au spa",
        "Sortie en VTT (optionnel)",
        "Visite plantations de caféiers (optionnel)",
        "Visite de village (optionnel)",
        "Excursion au lac Eyasi (optionnel)"
      ],
      "wildlife": [
        "Plus de 400 espèces d'oiseaux",
        "Gros mammifères"
      ],
      "highlights": [
        "Parc du Lac Manyara: 330 km² (230 de lac)",
        "Falaises rouges et brunes de 600m (escarpement Rift Valley)",
        "Premier contact de qualité avec la faune tanzanienne",
        "Paradis pour ornithologues",
        "Vue 360° sur Ngorongoro et Rift Valley",
        "À 8 km de l'entrée du NCA"
      ],
      "nextLatitude": -3.3500,
      "nextLongitude": 35.6667
    },
    {
      "day": 4,
      "title": "Karatu / Cratère du Ngorongoro / Olduvai",
      "description": "Départ en milieu de matinée pour un safari dans le Cratère du Ngorongoro. Déjeuner pique-nique dans le cratère. En milieu d'après-midi, sortie du cratère et départ pour la région d'Olduvai. Arrivée au camp et départ pour une petite marche escortée de Masais pour aller admirer du haut des kopjes le coucher du soleil sur les plaines du Serengeti. D'une capacité de 17 tentes, harmonieusement disposées autour du kopjes central, le camp d'Olduvai est le point de départ (à pied) de circuits de trek : du plus simple (admirer le coucher de soleil sur les plaines du Serengeti), jusqu'à des treks de plusieurs jours. Le camp d'Olduvai s'est vu attribué en 2011 la distinction de meilleure Camp par la revue française Hôtel & Lodge. Olduvai camp reste une étape incontournable si vous souhaitez vivre une expérience inoubliable. Dans cette zone les safaris hors-pistes sont possibles et la rencontre avec les Masais reste ici naturelle et sincère.",
      "latitude": -3.1700,
      "longitude": 35.5900,
      "distance": 70,
      "duration": "1h10",
      "accommodation": "Olduvai Camp - 17 tentes autour de kopjes, excellent confort, douche chaude, distinction 'meilleur Camp 2011', point de départ treks",
      "activities": [
        "Safari dans le cratère du Ngorongoro",
        "Déjeuner pique-nique dans le cratère",
        "Marche escortée de Masais",
        "Coucher de soleil sur les plaines du Serengeti depuis les kopjes",
        "Safaris hors-pistes",
        "Circuits de trek",
        "Rencontre avec les Masais"
      ],
      "wildlife": [
        "Rhinocéros noir (environ 20 individus)",
        "Lions (plus forte densité de prédateurs mammifères d'Afrique)",
        "Vieux éléphants mâles (défenses impressionnantes)",
        "Variété impressionnante d'animaux"
      ],
      "highlights": [
        "Cratère du Ngorongoro: 19.2 km de diamètre (taille de Paris)",
        "610 m de profondeur, 304 km²",
        "Plus grande caldeira volcanique intacte au monde",
        "Dernier bastion du Rhinocéros noir en Tanzanie du nord",
        "Plus forte densité de prédateurs mammifères d'Afrique",
        "Population de lions la plus dense connue",
        "Joyau sans égal des safaris en Tanzanie",
        "Marécages avec éléphants aux défenses impressionnantes",
        "Vue sur les plaines du Serengeti depuis les kopjes"
      ],
      "nextLatitude": -2.9930,
      "nextLongitude": 35.3505
    },
    {
      "day": 5,
      "title": "Olduvai / Serengeti (Seronera)",
      "description": "Départ après le petit-déjeuner pour une journée de safari la région centrale du parc du Serengeti. Déjeuner pique-nique. En fin d'après-midi, court transfert pour rejoindre votre camp. Ce camp semi permanent est installé au cœur du Serengeti pour la saison est le prolongement parfait d'une journée de safari. Les 16 tentes offrent tout le confort nécessaire (sanitaire attenant, douche chaude, lavabo, électricité solaire). Ici l'harmonie avec la nature et l'expérience d'une nuit en pleine brousse prévalent sur le confort… Ambiance conviviale avec un dîner servi sous une grande tente. Fin de soirée, au bar (très cosy) ou à la lumière des lampes à pétrole autour d'un feu de camp. Ou bien au calme de l'avancée de votre tente, regagnée sous la garde d'un guerrier Massaï.",
      "latitude": -2.4500,
      "longitude": 34.8000,
      "distance": 130,
      "duration": "2h30",
      "accommodation": "Ronjo Camp - 16 tentes semi-permanent, confort nécessaire, sanitaire attenant, électricité solaire, bar cosy, feu de camp, garde Massaï",
      "activities": [
        "Safari dans la région centrale du Serengeti (Seronera)",
        "Déjeuner pique-nique",
        "Dîner sous grande tente",
        "Soirée au bar ou autour du feu de camp",
        "Nuit en pleine brousse"
      ],
      "wildlife": [
        "Six millions de sabots (migration annuelle)",
        "Gnous",
        "Zèbres",
        "Gazelles",
        "Immenses troupeaux de buffles",
        "Groupes d'éléphants",
        "Girafes",
        "Milliers de gazelles et d'antilopes",
        "Fauves (lions, léopards, guépards)",
        "Plus de 100 espèces de bousiers",
        "Plus de 500 espèces d'oiseaux"
      ],
      "highlights": [
        "Le plus ancien et le plus célèbre des parcs tanzaniens",
        "Superficie: 14.763 km² (presque 2 fois la Corse)",
        "Migration annuelle célèbre",
        "Spectacle de la lutte prédateurs/proies",
        "Biotopes très différents",
        "Spectacle permanent",
        "Harmonie avec la nature",
        "Expérience en pleine brousse"
      ],
      "nextLatitude": -2.4500,
      "nextLongitude": 34.8000
    },
    {
      "day": 6,
      "title": "Serengeti (Seronera)",
      "description": "Grande journée de safari dans le parc national du Serengeti. Pique-nique en brousse ou possibilité de revenir au camp pour le déjeuner.",
      "latitude": -2.4500,
      "longitude": 34.8000,
      "distance": 0,
      "duration": "0",
      "accommodation": "Ronjo Camp - 16 tentes semi-permanent, confort nécessaire, sanitaire attenant, électricité solaire, bar cosy, feu de camp, garde Massaï",
      "activities": [
        "Grande journée de safari",
        "Pique-nique en brousse",
        "Observation de la faune",
        "Soirée au camp"
      ],
      "wildlife": [
        "Gnous",
        "Zèbres",
        "Gazelles",
        "Buffles",
        "Éléphants",
        "Girafes",
        "Antilopes",
        "Lions",
        "Léopards",
        "Guépards"
      ],
      "highlights": [
        "Journée complète dans le Serengeti",
        "Flexibilité pour déjeuner en brousse ou au camp",
        "Observation intensive de la faune"
      ],
      "nextLatitude": -2.9667,
      "nextLongitude": 34.8667
    },
    {
      "day": 7,
      "title": "Serengeti / Ndutu / Karatu",
      "description": "Dernier safari matinal dans le parc national du Serengeti, puis départ et continuation de votre journée de safari dans la région de Ndutu qui à cette période de l'année la région devient le théâtre d'un phénomène spectaculaire avec la grande migration des gnous qui s'étale sur des kilomètres. Déjeuner pique-nique durant le safari. Dans l'après-midi sortie de la NCA et départ pour Karatu, arrivée au lodge en fin d'après-midi. La région de Ndutu fait partie de l'aire de conservation du Ngorongoro. Elle se situe à l'Ouest, non loin du parc national du Serengeti, dans le chemin de la grande migration. La région de Ndutu est couverte d'acacias, d'une steppe buissonnante et également de lacs sodés : les lacs Ndutu et Masek. La meilleure période pour des safaris dans cette zone se situe de janvier à mars : cette région devient le théâtre d'un phénomène spectaculaire avec la grande migration des Gnous qui s'étale sur des kilomètres. Elle est surtout célèbre pour sa population de guépard qui a été sujet à de nombreux documentaires.",
      "latitude": -2.9667,
      "longitude": 34.8667,
      "distance": 0,
      "duration": "0",
      "accommodation": "Bashay Rift Lodge - 37 chambres 4 étoiles, sommet d'une colline, plantation de caféiers, vue 360° Ngorongoro-Rift Valley",
      "activities": [
        "Safari matinal Serengeti",
        "Safari dans la région de Ndutu",
        "Observation de la grande migration",
        "Déjeuner pique-nique",
        "Transfert vers Karatu"
      ],
      "wildlife": [
        "Grande migration des gnous (des kilomètres)",
        "Guépards (population célèbre, sujets de nombreux documentaires)",
        "Faune du Serengeti"
      ],
      "highlights": [
        "Région de Ndutu dans l'aire de conservation du Ngorongoro",
        "Grande migration spectaculaire (janvier-mars)",
        "Population célèbre de guépards",
        "Couverte d'acacias et steppe buissonnante",
        "Lacs sodés: Ndutu et Masek",
        "Chemin de la grande migration",
        "Phénomène spectaculaire s'étalant sur des kilomètres",
        "Sujets de nombreux documentaires"
      ],
      "nextLatitude": -3.3500,
      "nextLongitude": 35.6667
    },
    {
      "day": 8,
      "title": "Karatu / Arusha / Zanzibar",
      "description": "Départ dans la matinée pour Arusha. Déjeuner au Blue Heron Restaurant. Dans l'après-midi, transfert pour l'aéroport d'Arusha afin d'embarquer sur un vol régulier à destination de l'île de Zanzibar. Arrivée à Zanzibar, accueil et transfert pour rejoindre votre hôtel. Le Karafuu Beach Resort & Spa est situé sur la côte Est de Zanzibar, sur une plage de sable blanc bordée de palmiers. Ses 150 chambres sont spacieuses et climatisées avec une belle véranda meublée, toutes décorées dans un style traditionnel et présentent un bon niveau de confort : terrasse, lit à moustiquaire, téléphone, minibar, salle de bains avec sèche-cheveux, coffre-fort, connexion Wifi… L'établissement comporte 3 restaurants servant des repas sous forme de buffets ou de menus à la carte. Cet hôtel propose un excellent rapport qualité/prix et toute la gamme de service d'un 4 étoiles : centre de plongée, boutiques, courts de tennis, gymnase et spa, 3 piscines où des transats sont mis à votre disposition.",
      "latitude": -3.3869,
      "longitude": 36.6830,
      "distance": 0,
      "duration": "0",
      "accommodation": "Karafuu Beach Resort & Spa - 150 chambres 4 étoiles climatisées, plage de sable blanc, 3 restaurants, centre de plongée, spa, 3 piscines, tennis, gymnase",
      "activities": [
        "Transfert Karatu-Arusha",
        "Déjeuner au Blue Heron Restaurant",
        "Vol Arusha-Zanzibar",
        "Accueil à Zanzibar",
        "Installation à l'hôtel",
        "Plage de sable blanc"
      ],
      "wildlife": [],
      "highlights": [
        "Transition safari vers balnéaire",
        "Arrivée à Zanzibar, l'île aux épices",
        "Côte Est de Zanzibar",
        "Plage de sable blanc bordée de palmiers",
        "Hôtel 4 étoiles excellent rapport qualité/prix"
      ],
      "nextLatitude": -6.1659,
      "nextLongitude": 39.1880
    },
    {
      "day": 9,
      "title": "Zanzibar",
      "description": "Profitez de 2 jours entiers sur l'île aux épices. Vous pourrez profiter des merveilleuses plages et des nombreuses activités proposées sur l'île (avec supplément).",
      "latitude": -6.1659,
      "longitude": 39.1880,
      "distance": 0,
      "duration": "0",
      "accommodation": "Karafuu Beach Resort & Spa - Chambre Cottage en demi-pension",
      "activities": [
        "Plage",
        "Plongée (optionnel)",
        "Activités nautiques (optionnel)",
        "Spa (optionnel)",
        "Tennis (optionnel)",
        "Piscine",
        "Exploration de l'île (optionnel)"
      ],
      "wildlife": [],
      "highlights": [
        "Jour de repos complet",
        "Île aux épices",
        "Plages paradisiaques",
        "Activités variées disponibles"
      ],
      "nextLatitude": -6.1659,
      "nextLongitude": 39.1880
    },
    {
      "day": 10,
      "title": "Zanzibar",
      "description": "Profitez de 2 jours entiers sur l'île aux épices. Vous pourrez profiter des merveilleuses plages et des nombreuses activités proposées sur l'île (avec supplément).",
      "latitude": -6.1659,
      "longitude": 39.1880,
      "distance": 0,
      "duration": "0",
      "accommodation": "Karafuu Beach Resort & Spa - Chambre Cottage en demi-pension",
      "activities": [
        "Plage",
        "Plongée (optionnel)",
        "Activités nautiques (optionnel)",
        "Spa (optionnel)",
        "Tennis (optionnel)",
        "Piscine",
        "Exploration de l'île (optionnel)"
      ],
      "wildlife": [],
      "highlights": [
        "Deuxième jour de repos complet",
        "Île aux épices",
        "Plages paradisiaques",
        "Activités variées disponibles"
      ],
      "nextLatitude": null,
      "nextLongitude": null
    },
    {
      "day": 11,
      "title": "Zanzibar - Aéroport ZNZ",
      "description": "Selon vos horaires d'avion, profitez encore des plages avant votre transfert sur l'aéroport pour votre vol retour.",
      "latitude": -6.1659,
      "longitude": 39.1880,
      "distance": 0,
      "duration": "0",
      "accommodation": null,
      "activities": [
        "Dernière matinée à la plage",
        "Transfert à l'aéroport",
        "Vol retour"
      ],
      "wildlife": [],
      "highlights": [
        "Fin du safari",
        "Derniers moments à Zanzibar",
        "Vol retour"
      ],
      "nextLatitude": null,
      "nextLongitude": null
    }
  ]
}
```

### 3.3 Coordonnées GPS des Lieux Principaux

```json
{
  "locations": {
    "Arusha": {
      "name": "Arusha / Arumeru Lodge",
      "latitude": -3.3869,
      "longitude": 36.6830,
      "description": "Point de départ, entre Arusha et l'aéroport de Kilimandjaro"
    },
    "Tarangire": {
      "name": "Parc National du Tarangire",
      "latitude": -4.0500,
      "longitude": 36.0000,
      "description": "2600 km², altitude 1100m, champs de baobabs, concentration massive d'éléphants"
    },
    "Lac Manyara": {
      "name": "Parc du Lac Manyara",
      "latitude": -3.5333,
      "longitude": 35.8333,
      "description": "330 km² (230 de lac), falaises de 600m, plus de 400 espèces d'oiseaux"
    },
    "Karatu": {
      "name": "Karatu / Bashay Rift Lodge",
      "latitude": -3.3500,
      "longitude": 35.6667,
      "description": "À 8 km de l'entrée du NCA, vue 360° sur Ngorongoro et Rift Valley"
    },
    "Ngorongoro": {
      "name": "Cratère du Ngorongoro",
      "latitude": -3.1700,
      "longitude": 35.5900,
      "description": "19.2 km de diamètre, 610m de profondeur, 304 km², plus grande caldeira intacte au monde"
    },
    "Olduvai": {
      "name": "Olduvai / Olduvai Camp",
      "latitude": -2.9930,
      "longitude": 35.3505,
      "description": "Région de kopjes, point de départ treks, vue sur plaines du Serengeti"
    },
    "Serengeti Seronera": {
      "name": "Serengeti Central (Seronera)",
      "latitude": -2.4500,
      "longitude": 34.8000,
      "description": "14.763 km², région centrale, migration annuelle, plus ancien parc tanzanien"
    },
    "Ndutu": {
      "name": "Région de Ndutu",
      "latitude": -2.9667,
      "longitude": 34.8667,
      "description": "Aire de conservation NCA, chemin de la grande migration, population célèbre de guépards"
    },
    "Zanzibar": {
      "name": "Zanzibar / Karafuu Beach Resort",
      "latitude": -6.1659,
      "longitude": 39.1880,
      "description": "Île aux épices, côte Est, plage de sable blanc bordée de palmiers"
    }
  }
}
```

### 3.4 Parcs Nationaux - Descriptions Complètes

#### Parc National du Tarangire
- **Superficie:** 2600 km²
- **Altitude:** 1100 mètres
- **Établi en:** 1970 (ancienne zone de chasse)
- **Rivière:** Tarangire (traverse du Sud au Nord)
- **Végétation:** Champs de baobabs
- **Faune caractéristique:**
  - Groupes d'éléphants (plusieurs centaines de têtes)
  - Antilopes de zones désertiques: Oryx, Gérénuk, Petit Koudou
  - Deuxième plus grande concentration de faune après le Serengeti
  - Paradis pour les prédateurs

#### Parc du Lac Manyara
- **Superficie:** 330 km² (dont 230 km² de lac)
- **Relief:** Falaises rouges et brunes de 600m (escarpement Rift Valley)
- **Oiseaux:** Plus de 400 espèces recensées
- **Saisons:**
  - Saison sèche (juillet-octobre): gros mammifères
  - Saison humide (novembre-juin): oiseaux, canoë, chutes d'eau
- **Caractéristiques:** Premier contact de qualité avec la faune tanzanienne, paradis pour ornithologues

#### Cratère du Ngorongoro
- **Type:** Plus grande caldeira volcanique intacte au monde
- **Dimensions:**
  - Diamètre: 19.2 km (taille de Paris)
  - Profondeur: 610 mètres
  - Superficie: 304 km²
- **Faune exceptionnelle:**
  - Environ 20 rhinocéros noirs (dernier bastion en Tanzanie du nord)
  - Population de lions la plus dense connue
  - Plus forte densité de prédateurs mammifères d'Afrique
  - Vieux éléphants mâles aux défenses impressionnantes
- **Statut:** Joyau sans égal des safaris en Tanzanie

#### Parc National du Serengeti
- **Superficie:** 14.763 km² (presque 2 fois la Corse)
- **Statut:** Le plus ancien et le plus célèbre des parcs tanzaniens
- **Migration annuelle:** 6 millions de sabots (gnous, zèbres, gazelles)
- **Faune:**
  - Immenses troupeaux de buffles
  - Groupes d'éléphants et girafes
  - Milliers de gazelles et d'antilopes
  - Plus de 100 espèces de bousiers
  - Plus de 500 espèces d'oiseaux
  - Fauves régnant en seigneurs
- **Caractéristiques:** Spectacle permanent, biotopes très différents, lutte incessante prédateurs/proies

#### Région de Ndutu
- **Localisation:** Aire de conservation du Ngorongoro (Ouest, près du Serengeti)
- **Rôle:** Dans le chemin de la grande migration
- **Meilleure période:** Janvier à mars (grande migration des gnous)
- **Végétation:** Acacias, steppe buissonnante
- **Lacs sodés:** Ndutu et Masek
- **Faune célèbre:** Population de guépards (sujets de nombreux documentaires)
- **Caractéristique:** Phénomène spectaculaire de la migration s'étalant sur des kilomètres

---

## 4. RECOMMANDATIONS PAR TEAMMATE

### 4.1 Pour le Backend Developer (Task #2)

**Priorités:**

1. **Moderniser l'entité SafariDay** selon les règles PHP 8.4:
   - Implémenter Constructor Property Promotion
   - Ajouter `readonly` pour `id` et `day`
   - Utiliser Asymmetric Visibility (`public private(set)`)
   - Corriger le type de `nextLatitude`/`nextLongitude` (float au lieu de string)
   - Considérer Property Hooks pour validation

2. **Créer la migration Doctrine:**
   ```bash
   php bin/console doctrine:migrations:diff
   php bin/console doctrine:migrations:migrate
   ```

3. **Créer les Fixtures avec les données du JSON ci-dessus:**
   - Créer `src/DataFixtures/SafariDayFixtures.php`
   - Charger les 11 jours avec toutes les données
   - Commande: `php bin/console doctrine:fixtures:load`

4. **Enrichir le Repository avec méthodes custom:**
   - `findAllOrderedByDay(): array`
   - `findByDay(int $day): ?SafariDay`
   - `findDaysInRange(int $start, int $end): array`
   - `findSafariDays(): array` (excluant les jours Zanzibar)

5. **Créer l'API REST:**
   - `GET /api/safari/days` - Liste tous les jours triés
   - `GET /api/safari/days/{day}` - Détails d'un jour
   - `GET /api/safari/map` - Données pour la carte (coords + métadonnées)
   - Format JSON, utiliser `toArray()` de l'entité

6. **Créer un Service métier:**
   - `SafariService` pour logique business
   - Calculs de distances entre points
   - Regroupement par région
   - Statistiques (total distance, durée, etc.)

**Fichiers à créer/modifier:**
- `src/Entity/SafariDay.php` (MODIFIER)
- `src/Repository/SafariDayRepository.php` (MODIFIER)
- `src/DataFixtures/SafariDayFixtures.php` (CRÉER)
- `src/Controller/Api/SafariController.php` (CRÉER)
- `src/Service/SafariService.php` (CRÉER)
- `migrations/VersionXXX.php` (GÉNÉRER)

**Tests à écrire:**
- `tests/Entity/SafariDayTest.php` - Tests unitaires entité
- `tests/Repository/SafariDayRepositoryTest.php` - Tests repository
- `tests/Controller/Api/SafariControllerTest.php` - Tests API

### 4.2 Pour le Frontend Developer (Task #3)

**Priorités:**

1. **Choisir et intégrer une bibliothèque de carte:**
   - **Recommandation:** Leaflet.js (léger, bien documenté)
   - Alternative: OpenLayers (plus complexe mais plus puissant)
   - Installation via importmap: `php bin/console importmap:require leaflet`

2. **Créer le contrôleur Stimulus pour la carte:**
   - `assets/controllers/map_controller.js`
   - Initialiser la carte avec Leaflet
   - Charger les données depuis `/api/safari/map`
   - Afficher les markers pour chaque jour
   - Tracer les routes entre les jours (polylines)
   - Popups avec infos au clic sur marker

3. **Créer les templates Twig:**
   - `templates/safari/index.html.twig` - Page principale avec carte
   - `templates/safari/day.html.twig` - Détails d'un jour
   - `templates/components/_day_card.html.twig` - Card réutilisable

4. **Créer le CSS:**
   - `assets/styles/map.css` - Styles pour la carte
   - `assets/styles/safari.css` - Styles pour les cards et layout
   - Design responsive (mobile-first)
   - Thème safari (couleurs terres, verts, sable)

5. **Créer un contrôleur Symfony pour les pages:**
   - `src/Controller/SafariController.php`
   - Route `/` - Page d'accueil avec carte
   - Route `/day/{day}` - Page de détail d'un jour

6. **Interactions avancées:**
   - Filtres (par région, par faune, par activité)
   - Timeline interactive
   - Zoom sur région au clic
   - Animation du parcours

**Fichiers à créer:**
- `assets/controllers/map_controller.js` (CRÉER)
- `assets/styles/map.css` (CRÉER)
- `assets/styles/safari.css` (CRÉER)
- `templates/safari/index.html.twig` (CRÉER)
- `templates/safari/day.html.twig` (CRÉER)
- `src/Controller/SafariController.php` (CRÉER)

**Dépendances à ajouter:**
```bash
php bin/console importmap:require leaflet
```

### 4.3 Pour l'Enrichment Agent (Task #4)

**Priorités:**

1. **Rechercher des images pour chaque lieu:**
   - Photos des lodges/camps
   - Photos des parcs nationaux
   - Photos de la faune mentionnée
   - Stocker dans `assets/images/safari/`

2. **Enrichir les données de faune:**
   - Pour chaque animal mentionné, ajouter:
     - Nom scientifique
     - Description courte
     - Statut de conservation IUCN
     - Photo représentative

3. **Créer des icônes custom pour la carte:**
   - Icônes différentes par type de lieu (lodge, parc, aéroport)
   - Icônes pour types d'activités
   - Format SVG de préférence

4. **Générer des descriptions enrichies:**
   - Utiliser les descriptions du PDF comme base
   - Ajouter contexte historique/culturel
   - Ajouter informations pratiques

5. **Créer un fichier de métadonnées enrichies:**
   - `docs/ENRICHED_DATA.json`
   - Compléter les données du PDF avec recherches web
   - Informations sur la faune, flore, culture Masai

**Fichiers à créer:**
- `assets/images/safari/*.jpg` (AJOUTER)
- `assets/images/icons/*.svg` (CRÉER)
- `docs/ENRICHED_DATA.json` (CRÉER)

**Sources recommandées:**
- Wikipedia pour faune/flore
- Sites officiels des parcs nationaux tanzaniens
- IUCN Red List pour statuts de conservation
- Unsplash/Pexels pour photos libres de droits

### 4.4 Pour le Quality Agent (Task #5)

**Priorités:**

1. **Configurer PHPUnit:**
   - Vérifier `phpunit.xml.dist`
   - Configurer bootstrap pour tests
   - S'assurer que la base de test est correcte

2. **Écrire les tests selon TDD:**
   - Tests unitaires pour SafariDay entity
   - Tests pour SafariDayRepository
   - Tests fonctionnels pour API REST
   - Tests d'intégration pour SafariService

3. **Tests de l'entité SafariDay:**
   - Test de création avec constructor property promotion
   - Test des readonly properties
   - Test de la méthode toArray()
   - Test de validation des coordonnées GPS

4. **Tests du Repository:**
   - Test findAllOrderedByDay()
   - Test findByDay()
   - Test findDaysInRange()

5. **Tests API REST:**
   - Test GET /api/safari/days (status 200, structure JSON)
   - Test GET /api/safari/days/1 (status 200, données correctes)
   - Test GET /api/safari/days/999 (status 404)

6. **Rapport qualité:**
   - Créer `docs/QUALITY_REPORT.md`
   - Coverage de tests (objectif: >80%)
   - Problèmes identifiés
   - Recommandations d'amélioration

7. **Lancer tous les tests:**
   ```bash
   php bin/phpunit
   ```

**Fichiers à créer:**
- `tests/Entity/SafariDayTest.php` (CRÉER)
- `tests/Repository/SafariDayRepositoryTest.php` (CRÉER)
- `tests/Controller/Api/SafariControllerTest.php` (CRÉER)
- `tests/Service/SafariServiceTest.php` (CRÉER)
- `docs/QUALITY_REPORT.md` (CRÉER)

**Commandes importantes:**
```bash
# Lancer tous les tests
php bin/phpunit

# Lancer un fichier de test spécifique
php bin/phpunit tests/Entity/SafariDayTest.php

# Lancer une méthode de test spécifique
php bin/phpunit --filter testToArray

# Générer un rapport de couverture (nécessite Xdebug)
php bin/phpunit --coverage-html var/coverage
```

---

## 5. ARCHITECTURE PROPOSÉE

### 5.1 Structure des fichiers

```
SafariMap/
├── src/
│   ├── Controller/
│   │   ├── SafariController.php          # Pages web
│   │   └── Api/
│   │       └── SafariController.php       # API REST
│   ├── Entity/
│   │   └── SafariDay.php                  # À moderniser (PHP 8.4)
│   ├── Repository/
│   │   └── SafariDayRepository.php        # À enrichir
│   ├── Service/
│   │   └── SafariService.php              # Logique métier
│   └── DataFixtures/
│       └── SafariDayFixtures.php          # Données du PDF
├── templates/
│   ├── base.html.twig
│   └── safari/
│       ├── index.html.twig                # Carte interactive
│       ├── day.html.twig                  # Détail d'un jour
│       └── components/
│           └── _day_card.html.twig        # Card réutilisable
├── assets/
│   ├── controllers/
│   │   └── map_controller.js              # Contrôleur Stimulus pour carte
│   ├── styles/
│   │   ├── app.css
│   │   ├── map.css
│   │   └── safari.css
│   └── images/
│       ├── safari/                        # Photos des lieux
│       └── icons/                         # Icônes custom
├── tests/
│   ├── Entity/
│   │   └── SafariDayTest.php
│   ├── Repository/
│   │   └── SafariDayRepositoryTest.php
│   ├── Controller/
│   │   └── Api/
│   │       └── SafariControllerTest.php
│   └── Service/
│       └── SafariServiceTest.php
└── docs/
    ├── AUDIT.md                           # Ce fichier
    ├── ENRICHED_DATA.json                 # Données enrichies
    └── QUALITY_REPORT.md                  # Rapport qualité
```

### 5.2 Routes proposées

```yaml
# Web Pages
safari_home:
    path: /
    controller: App\Controller\SafariController::index
    methods: [GET]

safari_day:
    path: /day/{day}
    controller: App\Controller\SafariController::day
    methods: [GET]
    requirements:
        day: '\d+'

# API REST
api_safari_days:
    path: /api/safari/days
    controller: App\Controller\Api\SafariController::days
    methods: [GET]

api_safari_day:
    path: /api/safari/days/{day}
    controller: App\Controller\Api\SafariController::day
    methods: [GET]
    requirements:
        day: '\d+'

api_safari_map:
    path: /api/safari/map
    controller: App\Controller\Api\SafariController::map
    methods: [GET]
```

### 5.3 Format API Response Exemple

```json
GET /api/safari/days

{
  "success": true,
  "data": [
    {
      "day": 1,
      "title": "Arrivée Aéroport de Kilimandjaro - Arusha",
      "description": "...",
      "location": {
        "latitude": -3.3869,
        "longitude": 36.6830
      },
      "travel": {
        "distance": 45,
        "duration": "50 min"
      },
      "accommodation": "Arumeru Lodge - ...",
      "activities": ["Accueil à l'aéroport", "..."],
      "wildlife": ["Antilopes Dik-dik", "Pintades"],
      "highlights": ["Vue imprenable sur le Mt Meru", "..."],
      "next": {
        "latitude": -4.0500,
        "longitude": 36.0000
      }
    },
    // ... autres jours
  ],
  "meta": {
    "total_days": 11,
    "safari_days": 7,
    "beach_days": 3,
    "total_distance": 485
  }
}
```

---

## 6. NOTES IMPORTANTES

### 6.1 Données GPS

Les coordonnées GPS fournies sont **approximatives** et basées sur les centres des régions. Pour une précision maximale, le frontend developer devrait:
- Vérifier les coordonnées exactes des lodges/camps
- Ajuster les routes entre les points
- Utiliser une API de routing (optionnel) pour tracer les routes réelles

### 6.2 Conformité PHP 8.4

**CRITIQUE:** L'entité SafariDay DOIT être modernisée selon les règles PHP 8.4 AVANT toute autre modification. C'est une priorité absolue pour le backend developer.

### 6.3 Tests TDD

Selon les règles TDD de Kent Beck:
1. Écrire un test qui échoue
2. Écrire le code minimum pour le faire passer
3. Refactorer
4. Répéter

Le quality agent doit s'assurer que cette méthodologie est suivie.

### 6.4 Ordre d'exécution recommandé

1. **Backend developer** (Task #2) - Créer la base de données et l'API
2. **Frontend developer** (Task #3) - Consommer l'API et créer l'interface
3. **Enrichment agent** (Task #4) - En parallèle avec #3, enrichir les données
4. **Quality agent** (Task #5) - Tests tout au long du processus (TDD)

---

## 7. CHECKLIST FINALE

### Backend (Task #2)
- [ ] Entité SafariDay modernisée (PHP 8.4)
- [ ] Migration Doctrine créée et exécutée
- [ ] Fixtures créées avec les 11 jours
- [ ] Repository enrichi avec méthodes custom
- [ ] API REST créée et testée
- [ ] Service SafariService créé

### Frontend (Task #3)
- [ ] Leaflet intégré via importmap
- [ ] Contrôleur Stimulus map_controller créé
- [ ] Templates Twig créés (index, day, card)
- [ ] CSS créé (map, safari)
- [ ] SafariController créé
- [ ] Routes configurées
- [ ] Carte fonctionnelle avec markers et routes

### Enrichment (Task #4)
- [ ] Images collectées (lodges, parcs, faune)
- [ ] Icônes custom créées (SVG)
- [ ] Métadonnées enrichies (ENRICHED_DATA.json)
- [ ] Descriptions complétées

### Quality (Task #5)
- [ ] Tests unitaires SafariDay
- [ ] Tests repository
- [ ] Tests API REST
- [ ] Tests service
- [ ] Rapport qualité créé
- [ ] Coverage > 80%
- [ ] Tous les tests passent

---

## 8. CONCLUSION

Le projet SafariMap dispose d'une **base solide** avec Symfony 7.2, Doctrine ORM, et une entité SafariDay complète. Cependant, il manque:

1. **Modernisation PHP 8.4** de l'entité (URGENT)
2. **API REST** pour exposer les données
3. **Fixtures** pour charger les données du PDF
4. **Interface frontend** avec carte interactive
5. **Tests** selon méthodologie TDD

Toutes les **données du PDF ont été extraites et structurées** en JSON, prêtes à être utilisées par les teammates.

Les **recommandations détaillées** pour chaque teammate sont fournies ci-dessus, avec les fichiers à créer/modifier, les commandes à exécuter, et les tests à écrire.

Le projet peut être complété en **suivant l'ordre d'exécution recommandé** et en respectant la **méthodologie TDD**.

---

**Audit complété par:** Agent auditor
**Date:** 2026-02-10
**Statut de la tâche #1:** ✅ COMPLETED
