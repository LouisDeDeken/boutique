<?php
session_start();

// Si l'utilisateur n'est pas connecté, on le renvoie vers la page de connexion
if (empty($_SESSION['discord_user'])) {
    header('Location: ../index.php'); // chemin vers ta page de base Discord OAuth
    exit;
}

$discordUser = $_SESSION['discord_user'];

// URL avatar Discord, avatar par défaut si absent
$avatarHash = $discordUser['avatar'] ?? null;
$avatarUrl = $avatarHash 
    ? "https://cdn.discordapp.com/avatars/{$discordUser['id']}/{$avatarHash}.png" 
    : "https://cdn.discordapp.com/embed/avatars/0.png"; // avatar par défaut
?>

<!DOCTYPE html>
<!-- FTj7iC4Z1S6BDF8SvumQE-->

<html lang="en" class="bg-neutral-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="preload" as="image" href="../../assets/img/perso1.png">
    <link rel="preload" as="image" href="../../assets/img/vscode.png">
    <link rel="preload" as="image" href="../../assets/img/blender.png">
    <link rel="preload" as="image" href="../../assets/img/substance.png">
    <link rel="preload" as="image" href="../../assets/img/openiv.png">
    <link rel="preload" as="image" href="../../assets/img/photoshop.png">
    <link rel="preload" as="image" href="../../assets/img/fivem.jpg">
    <link rel="preload" as="image" href="../../assets/img/1762613070215_Neo-Phone.png">

    <link rel="stylesheet" href="../../assets/css/style1.css" data-precedence="next">
    <link rel="preload" as="script" fetchpriority="low" href="../../assets/js/scriptpreload.js">

    <script src="../../assets/js/script1.js" async></script>
    <script src="../../assets/js/script2.js" async></script>
    <script src="../../assets/js/script3.js" async></script>
    <script src="../../assets/js/script4.js" async></script>
    <script src="../../assets/js/script5.js" async></script>
    <script src="../../assets/js/script6.js" async></script>
    <script src="../../assets/js/script7.js" async></script>
    <script src="../../assets/js/script8.js" async></script>

    <title>NLSHOP • Studio FiveM</title>

    <meta name="description" content="NLSHOP : Studio professionnel de développement FiveM. Scripts premium optimisés, interfaces NUI React/Next.js, systèmes RP immersifs, modélisation 3D et solutions web.">
    <meta name="author" content="NLSHOP">
    <meta name="keywords" content="NLSHOP,Studio FiveM,FiveM,Scripts FiveM,Scripts FiveM Premium,Développement FiveM,FiveM Dev,Développeur FiveM,Développeur FiveM Professionnel,Studio développement FiveM,Agence FiveM,Scripts RP FiveM,NUI FiveM,Interface FiveM,HUD FiveM,Inventaire FiveM,Menu FiveM,Dashboard FiveM,Lua FiveM,React FiveM,Next.js FiveM,TypeScript FiveM,Tailwind FiveM,Système RP,Économie RP,Game design FiveM,GTA RP,GTA V RP,Serveur FiveM,Serveur RP,Ressources FiveM,Scripts optimisés FiveM,Scripts sécurisés FiveM,API FiveM,Backend FiveM,Node.js FiveM,MySQL FiveM,Redis FiveM,WebSocket FiveM,Anti-cheat FiveM,Sécurité FiveM,Monitoring FiveM,Performance FiveM,Modélisation 3D FiveM,Modèles 3D FiveM,Mapping FiveM,MLO FiveM,Véhicules FiveM,Voitures FiveM,Props FiveM,Armes FiveM,Discord FiveM,Tebex FiveM,Boutique FiveM,Support FiveM,Maintenance FiveM,Support premium FiveM,Solutions Web,Dark Mode,Site web dark-mode,Dashboard administratif,Panel admin,CI/CD,Docker,DevOps,Branding,Identité visuelle,Logo FiveM,Teaser FiveM,Marketing FiveM">
    <meta name="creator" content="NLSHOP">
    <meta name="publisher" content="NLSHOP">
    <meta name="robots" content="index, follow">
    <meta name="googlebot" content="index, follow, max-video-preview:-1, max-imagpreview:large, max-snippet:-1">

    <meta property="og:title" content="NLSHOP • Studio Développement FiveM">
    <meta property="og:description" content="NLSHOP : Studio professionnel de développement FiveM. Scripts premium optimisés, interfaces NUI REact/Next.js, systèmes RP immersifs, modélisation 3D et solutions web.">
    <meta property="og:url" content="https://fs-dev.fr">
    <meta property="og:site_name" content="NLSHOP">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:image" content="https://fs-dev.fr/cover.png">
    <meta property="og:image:width" content="1864">
    <meta property="og:image:height" content="780">
    <meta property="og:image:alt" content="NLSHOP - Studio FiveM Premium">
    <meta property="og:type" content="website">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="NLSHOP • Studio FiveM">
    <meta name="twitter:description" content="NLSHOP : Studio professionnel de développement FiveM. Scripts premium optimisés, interfaces NUI React/Next.js, systèmes RP immersifs, modélisation 3D et solutions web.">
    <meta name="twitter:image" content="https://fs-dev.fr/cover.png">
    <meta name="twitter:image:width" content="1864">
    <meta name="twitter:image:height" content="780">
    <meta name="twitter:image:alt" content="NLSHOP - Studio FiveM Premium">

    <link rel="shortcut icon" href="../../assets/img/favicon.ico">
    <link rel="icon" href="../../assets/img/favicon.ico?0b3bf435.ico" sizes="256x256" type="image/x-icon">
    <link rel="icon" href="../../assets/img/favicon.ico">
    <link rel="apple-touch-icon" href="../../assets/img/apple-touch-icon.png">

    <script src="../../assets/js/script9.js" nomodule></script>
</head>
<body class="bg-neutral-950">
    <div>
        <!--$-->
        <!--/$-->
    </div>
    <div class="min-h-screen bg-neutral-950 text-neutral-200 antialiased animate-fade-in">
        <nav class="sticky top-0 z-50 border-b border-neutral-800 bg-neutral-950/95 backdrop-blur-sm">
            <div class="mx-auto flex items-center justify-between px-4 py-5 sm:px-8 xl:max-w-[1400px] xl:px-10">
                <div class="flex items-center gap-4 sm:gap-8">
                    <a class="text-sm font-semibold leading-none tracking-[0.35em] text-neutral-100 hover:text-emerald-400 transition sm:text-base" href="../../">NLSHOP</a>
                    <div class="hidden sm:flex items-center gap-4 pt-1 uppercase leading-none tracking-[0.2em] text-[0.7rem] text-neutral-400 md:gap-6 md:text-xs">

                        <a class="transition hover:text-emerald-200" href="../">ACCUEIL</a>
                        <a class="transition hover:text-emerald-200 text-emerald-400" href="../pconnect/scripts.php">NOS SCRIPTS</a>
                        <a class="transition hover:text-emerald-200" href="../pconnect/mappings.php">NOS MAPPINGS</a>

                    </div>
                </div>
                <div class="hidden sm:flex items-center gap-3">
                    <button type="button" class="inline-flex h-9 items-center justify-center gap-1.5 rounded-full border border-neutral-700 bg-neutral-900/60 px-3 text-xs font-medium text-neutral-300 transition hover:border-emerald-400/40 hover:text-emerald-200 cursor-pointer" aria-label="Langue">

                        <span class="text-sm">🇫🇷</span>
                        <span>FR</span>

                    </button>
                    <a href="https://discord.gg/C3m6c3CgFE" target="_blank" rel="noopener noreferrer" class="inline-flex h-9 items-center justify-center gap-2 rounded-full border border-neutral-700 bg-neutral-900/60 px-4 text-xs font-medium text-neutral-300 transition hover:border-emerald-400/40 hover:text-emerald-200" aria-label="Discord">

                        <svg aria-hidden="true" viewBox="0 0 24 24" class="h-5 w-5 fill-current">

                            <path d="M20.38 4.5a17.36 17.36 0 0 0-4.36-1.35.06.06 0 0 0-.07.03 12.11 12.11 0 0 0-.54 1.12 16.29 16.29 0 0 0-4.82 0 11.4 11.4 0 0 0-.56-1.12.06.06 0 0 0-.07-.03A17.11 17.11 0 0 0 5.6 4.5a.05.05 0 0 0-.02 0A18.33 18.33 0 0 0 2 18.47a.06.06 0 0 0 .02.04 17.6 17.6 0 0 0 5.3 1.72.06.06 0 0 0 .06-.02 12.41 12.41 0 0 0 1.08-1.75.06.06 0 0 0-.03-.08 11.45 11.45 0 0 1-1.65-.8.06.06 0 0 1-.01-.1.09.09 0 0 1 .02 0 12.89 12.89 0 0 0 11.36 0 .06.06 0 0 1 .08.01.06.06 0 0 1 0 .07 10.39 10.39 0 0 1-1.66.8.06.06 0 0 0-.03.08 12.1 12.1 0 0 0 1.08 1.75.06.06 0 0 0 .06.02 17.51 17.51 0 0 0 5.3-1.72.06.06 0 0 0 .02-.04A18.21 18.21 0 0 0 20.4 4.5a.05.05 0 0 0-.02 0ZM8.55 15.12c-1.05 0-1.9-.96-1.9-2.14s.84-2.15 1.9-2.15 1.91 1 1.9 2.15-.85 2.14-1.9 2.14Zm6.9 0c-1.05 0-1.9-.96-1.9-2.14s.85-2.15 1.9-2.15 1.91 1 1.9 2.15-.84 2.14-1.9 2.14Z"></path>

                        </svg>
                        <span>Discord</span>

                    </a>
                    <div class="relative">
                        <button id="userButton" type="button" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-neutral-700 bg-neutral-900/80 text-neutral-200 shadow shadow-black/20 transition cursor-pointer" aria-label="Utilisateur Discord">
                            <?php if ($discordUser): ?>
                                <img src="<?= htmlspecialchars($avatarUrl) ?>" alt="<?= htmlspecialchars($discordUser['username']) ?>" class="h-6 w-6 rounded-full">
                            <?php else: ?>
                                <!-- bouton connexion Discord existant -->
                            <?php endif; ?>
                        </button>

                        <!-- Menu déroulant (initialement caché) -->
                        <div id="userDropdown" class="hidden absolute right-0 mt-2 w-32 rounded-lg border border-neutral-700 bg-neutral-900/90 shadow-lg shadow-black/20 py-2 text-sm">
                            <a href="../logout.php" class="block px-4 py-2 text-neutral-200 hover:bg-neutral-800 hover:text-emerald-400 transition">Déconnexion</a>
                        </div>
                    </div>
                    <a class="inline-flex h-9 items-center justify-center gap-2 rounded-full border border-neutral-700 bg-neutral-900/60 px-4 text-xs font-medium text-neutral-300 transition hover:border-emerald-400/40 hover:text-emerald-200" aria-label="Panier" href="../panier.php">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span>
                            Panier
                        </span>
                    </a>
                </div>
                <button class="sm:hidden inline-flex h-9 w-9 items-center justify-center rounded-full border border-neutral-700 bg-neutral-900/60 text-neutral-300 transition hover:border-emerald-400/40 hover:text-emerald-200" aria-label="Menu">

                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"></svg>

                </button>
            </div>
        </nav>

        <div class="relative flex-1">
            <div class="mx-auto px-4 py-8 sm:px-8 sm:py-12 xl:max-w-[1400px] xl:px-10">
                <div class="mb-4 sm:mb-6">
                    <a class="inline-flex w-full items-center justify-center gap-2 border border-neutral-700 bg-neutral-800/50 px-3 py-2 text-xs font-medium text-neutral-300 transition hover:border-emerald-500/50 hover:bg-neutral-800 hover:text-emerald-400 cursor-pointer sm:w-auto sm:px-4 sm:text-sm" href="../pconnect/scripts.php">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                        Retour à la catégorie
                    </a>
                </div>
                <div class="mb-6 grid gap-4 sm:mb-8 sm:gap-8 lg:grid-cols-3 lg:items-start">
                    <div class="lg:col-span-2 relative overflow-hidden border border-neutral-800 bg-neutral-900/50 flex items-center justify-center group w-full" style="aspect-ratio: 16 / 9;">
                        <img alt="Téléphone NEO" class="w-full h-full object-cover" src="../../assets/img/1762613070215_Neo-Phone.png">
                    </div>
                    <div class="flex flex-col gap-3 self-stretch sm:gap-4">
                        <div class="border border-neutral-800 bg-neutral-900/50 p-4 sm:p-5">
                            <h1 class="mb-2 text-xl font-bold text-white sm:mb-3 sm:text-2xl">Téléphone NEO</h1>
                            <p class="mb-3 text-sm text-neutral-400 line-clamp-3 sm:text-base">
                                Le système mobile opérationnel de nouvelle génération pour FiveM, inspiré du dispositif utilisé par la Police et la Gendarmerie Nationales.
                            </p>
                            <div class="flex flex-wrap gap-1.5 sm:gap-2">
                                <span class="rounded-full bg-emerald-500/10 px-2.5 py-0.5 text-xs font-medium text-emerald-400 ring-1 ring-emerald-500/20 sm:px-3 sm:py-1">ESX</span>
                                <span class="rounded-full bg-emerald-500/10 px-2.5 py-0.5 text-xs font-medium text-emerald-400 ring-1 ring-emerald-500/20 sm:px-3 sm:py-1">RESMON 0.00 MS</span>
                            </div>
                        </div>
                        <div class="relative overflow-hidden border border-neutral-800 bg-gradient-to-br from-neutral-900/80 to-neutral-900/50 p-4 sm:p-5">
                            <div class="absolute inset-0 bg-gradient-to-r from-emerald-500/5 to-transparent">
                                <div class="relative text-center">
                                    <div class="text-xs uppercase tracking-wide text-neutral-300 whitespace-nowrap sm:text-sm">
                                        <span class="font-bold text-emerald-400 text-base sm:text-lg">228</span>
                                        <span class="text-neutral-400">
                                            PERSONNES ONT CONSULTÉ
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="border border-neutral-800 bg-neutral-900/50 p-3 sm:p-4">
                            <div class="flex items-center gap-2">
                                <span class="text-xs uppercase tracking-wider text-neutral-500 sm:text-sm">Prix :</span>
                                <span class="text-xl font-bold text-emerald-400 sm:text-2xl">
                                    60.00
                                     €
                                </span>
                            </div>
                        </div>
                        <div class="flex flex-col gap-3 sm:gap-4">
                            <a href="https://www.youtube.com/watch?v=-yjFJWi0hgk" target="_blank" rel="noopener noferrer" class="flex items-center justify-center gap-2 border border-neutral-700 bg-red-500/10 px-4 py-2.5 text-sm font-semibold text-red-400 ring-1 ring-red-500/20 transition-all hover:bg-red-500/20 hover:shadow-lg hover:shadow-red-500/20 sm:px-6 sm:py-3">
                                <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M21.6 7.2a2.54 2.54 0 0 0-1.78-1.8C18.08 5 12 5 12 5s-6.08 0-7.82.4a2.54 2.54 0 0 0-1.78 1.8A26.52 26.52 0 0 0 2 11.94a26.52 26.52 0 0 0 .4 4.74 2.54 2.54 0 0 0 1.78 1.8C5.92 18.94 12 18.94 12 18.94s6.08 0 7.82-.4a2.54 2.54 0 0 0 1.78-1.8 26.52 26.52 0 0 0 .4-4.74 26.52 26.52 0 0 0-.4-4.8Z"></path>
                                    <path d="m10 14.78 5.2-2.84L10 9.1Z" fill="#fff"></path>
                                </svg>
                                Youtube Preview
                            </a>
                            <form action="../cart/add.php" method="POST">
                                <input type="hidden" name="product_id" value="1">

                                <button class="flex items-center justify-center gap-2 bg-gradient-to-br from-emerald-500/10 to-teal-500/10 px-4 py-2.5 text-sm font-semibold text-emerald-400 ring-1 ring-emerald-500/20 transition-all hover:from-emerald-500/20 hover:to-teal-500/20 hover:shadow-lg hover:shadow-emerald-500/20 cursor-pointer sm:px-6 sm:py-3">
                                    <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    Ajouter au panier
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="border border-neutral-800 bg-neutral-900/50 p-4 sm:p-6">
                    <h2 class="mb-3 text-xs font-semibold uppercase tracking-wider text-neutral-400 sm:mb-4 sm:text-sm">Description</h2>
                    <div class="description-content text-sm sm:text-base">
                        <p>
                            <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">Inclus avec le script, une modélistaion de props du téléphone personnelisée. </span>
                        </p>
                        <p>
                            <br>
                        </p>
                        <p>
                            <strong style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">
                                <u>Page de profil :</u>
                            </strong>
                        </p>
                        <ol>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">Mise à jour de numéro de téléphone.,</span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">Consultation des informations personnelles (Nom & Prénom).,</span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">Visualisation du service actif et du grade.,</span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">Possibilité de voir son identité (Nom & Prénom).,</span>
                            </li>
                        </ol>
                        <p>
                            <br>
                        </p>
                        <p>
                            <strong style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">
                                <u>Page Annuaire :</u>
                            </strong>
                        </p>
                        <ol>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">Accès à la lsite des numéros de téléphone des effectifs de son service.,</span>
                            </li>
                        </ol>
                        <p>
                            <br>
                        </p>
                        <p>
                            <strong style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">
                                <u>Messagerie en direct :</u>
                            </strong>
                        </p>
                        <ol>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">Système de chat en temps réel avec les effectifs du service.,</span>
                            </li>
                        </ol>
                        <p>
                            <br>
                        </p>
                        <p>
                            <strong style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">
                                <u>Page de recherche pour les personnes :</u>
                            </strong>
                        </p>
                        <ol>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">Recherche simplifiée via Nom, Prénom et Date de Naissance.,</span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">Fichiers SNPC : Consultation des licences détenues par une personne.,</span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">Fichier SNPC : Possibilité de révoquer des licences.,</span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">Fichiers FPR : Consultation des recherches en cours sur une personne.,</span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">Fichiers FPR : Ajout de nouvelles recherches avec motif.,</span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">Fichiers FPR : Suppression et consultation de l'historique des recherches.,</span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">Fichiers TAJ : Affichage des antécédents judiciaires.,</span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">Fichiers TAJ : Consultation de l'historique des infractions.,</span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">Fichiers TAJ : Suppression des antécédents avec justification.,</span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">PVE : Émission de proc§s-verbaux (amendes) directement depuis le téléphone.,</span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">
                                    PVE : Déduction automatique des montants depuis le compte bancaire, même en cas de solde négatif.,
                                </span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">PVE : Historique détaillé des PV émis.,</span>
                            </li>
                        </ol>
                        <p>
                            <br>
                        </p>
                        <p>
                            <strong style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">
                                <u>Page de recherche pour les véhicules :</u>
                            </strong>
                        </p>
                        <ol>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">Recherche par plaque d'immatriculation ou véhicule le plus proche.,</span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">Fichiers SIV : Affichage des informations sur le propriétaire du véhicule.,</span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">
                                    Fichiers FVA : Consultation de la validité de l'assurance et de la carte grise.,
                                </span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">Fichiers FOVES : Consultation et modification du statut de vol du véhicule.,</span>
                            </li>
                        </ol>
                        <p>
                            <br>
                        </p>
                        <p>
                            <strong style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">
                                <u>Gestion des patrouilles :</u>
                            </strong>
                        </p>
                        <ol>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">Création de patrouilles avec choix du nom et du véhicule.,</span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">
                                    Affichage des patrouilles actives, possibilité de Rejoindre / Quitter / Supprimer une patrouille existante.,
                                </span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">Liste des effectifs d'une patrouille avec informations détaillées.,</span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <strong style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">
                                    <u>Point de gestion d'assurance des véhicules :</u>
                                </strong>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">Configuration des prix selon la catégorie de véhicule.,</span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">Achat d'assurance directement via un point interactif.,</span>
                            </li>
                        </ol>
                        <p>
                            <br>
                        </p>
                        <p>
                            <strong style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">
                                <u>Configurations disponibles dans config.lua :</u>
                            </strong>
                        </p>
                        <ol>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">Téléphone : Définition des jobs aillant accès au téléphone<.,/span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">
                                    Téléphone : Configuration du grade minimum requis pour être considéré comme "boss".,
                                </span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">
                                    Licences : Configuration de vos licences pour l'affichage dans la recherche de personnes.,
                                </span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">Assurance : Configuration de la durée de validité (par défaut : 30 jours).,</span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">
                                    Assurance : Configuration des tarifications spécifique par catégorie (ex : Compacts, Sedans, Sports, etc.,)
                                </span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">
                                    Assurance : Affichage d'un blip sur la carte (icône de couleur et taille configurable).,
                                </span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">Optimisation BDD : Configuration pour les grans volumes de données.,</span>
                            </li>
                            <li data-list="bullet">
                                <span class="ql-ui" contenteditable="false"></span>
                                <span style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">
                                    Optimisation BDD : Ajustez des valeurs pour éviter les latences ou crash sur les serveurs avec de grandes bases de données.,
                                </span>
                            </li>
                        </ol>
                        <p>
                            <br>
                        </p>
                        <p>
                            <stan style="background-color: oklab(0.219499 0.00211129 -0.00744916); color: oklab(0.952331 0.000418991 -0.00125992);">
                                Pour assurer son véhicule, vous avez également un point, les prix sont configurables selon la catégorie du véhicule. (j'ai oublié de montrer dans la vidéo).
                            </stan>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <footer class="border-t border-neutral-900 bg-neutral-950">
            <div class="mx-auto flex flex-col gap-4 px-4 py-8 text-center sm:flex-row sm:items-center sm:justify-between sm:px-8 sm:py-12 sm:text-left xl:max-w-[1400px] xl:px-10">
                <span class="text-sm font-semibold leading-none tracking-[0.35em] text-neutral-100 sm:text-base">NLSHOP</span>

                <p class="text-xs text-neutral-500 sm:text-sm">

                    ©
                    <!--  -->
                     NLSHOP. Tous droits réservés.

                </p>
            </div>
        </footer>
    </div>

    <!--$-->
    <!--/$-->

    <script src="assets/js/footerscript.js" id="_R_" async></script>
    <script>(self.__next_f=self.__next_f||[]).push([0])</script>

    <script>
        self.__next_f.push([1,"1:\"$Sreact.fragment\"\n2:I[4012,[\"/_next/static/chunks/8a2a677cd092ab0a.js\"],\"default\"]\n3:I[39756,[\"/_next/static/chunks/ff1a16fafef87110.js\",\"/_next/static/chunks/247eb132b7f7b574.js\"],\"default\"]\n4:I[37457,[\"/_next/static/chunks/ff1a16fafef87110.js\",\"/_next/static/chunks/247eb132b7f7b574.js\"],\"default\"]\n5:I[47257,[\"/_next/static/chunks/ff1a16fafef87110.js\",\"/_next/static/chunks/247eb132b7f7b574.js\"],\"ClientPageRoot\"]\n6:I[31713,[\"/_next/static/chunks/8a2a677cd092ab0a.js\",\"/_next/static/chunks/6f7e97a965907bd6.js\"],\"default\"]\n9:I[97367,[\"/_next/static/chunks/ff1a16fafef87110.js\",\"/_next/static/chunks/247eb132b7f7b574.js\"],\"OutletBoundary\"]\na:\"$Sreact.suspense\"\nc:I[97367,[\"/_next/static/chunks/ff1a16fafef87110.js\",\"/_next/static/chunks/247eb132b7f7b574.js\"],\"ViewportBoundary\"]\ne:I[97367,[\"/_next/static/chunks/ff1a16fafef87110.js\",\"/_next/static/chunks/247eb132b7f7b574.js\"],\"MetadataBoundary\"]\n10:I[68027,[],\"default\"]\n:HL[\"/_next/static/chunks/c9f8f6a438065c86.css\",\"style\"]\n"])
    </script>
    <script>
        self.__next_f.push([1,"0:{\"P\":null,\"b\":\"FTj7iC4ZlS6BDF8SvumQE\",\"c\":[\"\",\"\"],\"q\":\"\",\"i\":false,\"f\":[[[\"\",{\"children\":[\"__PAGE__\",{}]},\"$undefined\",\"$undefined\",true],[[\"$\",\"$1\",\"c\",{\"children\":[[[\"$\",\"link\",\"0\",{\"rel\":\"stylesheet\",\"href\":\"/_next/static/chunks/c9f8f6a438065c86.css\",\"precedence\":\"next\",\"crossOrigin\":\"$undefined\",\"nonce\":\"$undefined\"}],[\"$\",\"script\",\"script-0\",{\"src\":\"/_next/static/chunks/8a2a677cd092ab0a.js\",\"async\":true,\"nonce\":\"$undefined\"}]],[\"$\",\"html\",null,{\"lang\":\"en\",\"className\":\"bg-neutral-950\",\"children\":[\"$\",\"body\",null,{\"className\":\"bg-neutral-950\",\"children\":[\"$\",\"$L2\",null,{\"children\":[\"$\",\"$L3\",null,{\"parallelRouterKey\":\"children\",\"error\":\"$undefined\",\"errorStyles\":\"$undefined\",\"errorScripts\":\"$undefined\",\"template\":[\"$\",\"$L4\",null,{}],\"templateStyles\":\"$undefined\",\"templateScripts\":\"$undefined\",\"notFound\":[[[\"$\",\"title\",null,{\"children\":\"404: This page could not be found.\"}],[\"$\",\"div\",null,{\"style\":{\"fontFamily\":\"system-ui,\\\"Segoe UI\\\",Roboto,Helvetica,Arial,sans-serif,\\\"Apple Color Emoji\\\",\\\"Segoe UI Emoji\\\"\",\"height\":\"100vh\",\"textAlign\":\"center\",\"display\":\"flex\",\"flexDirection\":\"column\",\"alignItems\":\"center\",\"justifyContent\":\"center\"},\"children\":[\"$\",\"div\",null,{\"children\":[[\"$\",\"style\",null,{\"dangerouslySetInnerHTML\":{\"__html\":\"body{color:#000;background:#fff;margin:0}.next-error-h1{border-right:1px solid rgba(0,0,0,.3)}@media (prefers-color-scheme:dark){body{color:#fff;background:#000}.next-error-h1{border-right:1px solid rgba(255,255,255,.3)}}\"}}],[\"$\",\"h1\",null,{\"className\":\"next-error-h1\",\"style\":{\"display\":\"inline-block\",\"margin\":\"0 20px 0 0\",\"padding\":\"0 23px 0 0\",\"fontSize\":24,\"fontWeight\":500,\"verticalAlign\":\"top\",\"lineHeight\":\"49px\"},\"children\":404}],[\"$\",\"div\",null,{\"style\":{\"display\":\"inline-block\"},\"children\":[\"$\",\"h2\",null,{\"style\":{\"fontSize\":14,\"fontWeight\":400,\"lineHeight\":\"49px\",\"margin\":0},\"children\":\"This page could not be found.\"}]}]]}]}]],[]],\"forbidden\":\"$undefined\",\"unauthorized\":\"$undefined\"}]}]}]}]]}],{\"children\":[[\"$\",\"$1\",\"c\",{\"children\":[[\"$\",\"$L5\",null,{\"Component\":\"$6\",\"serverProvidedParams\":{\"searchParams\":{},\"params\":{},\"promises\":[\"$@7\",\"$@8\"]}}],[[\"$\",\"script\",\"script-0\",{\"src\":\"/_next/static/chunks/6f7e97a965907bd6.js\",\"async\":true,\"nonce\":\"$undefined\"}]],[\"$\",\"$L9\",null,{\"children\":[\"$\",\"$a\",null,{\"name\":\"Next.MetadataOutlet\",\"children\":\"$@b\"}]}]]}],{},null,false,false]},null,false,false],[\"$\",\"$1\",\"h\",{\"children\":[null,[\"$\",\"$Lc\",null,{\"children\":\"$@d\"}],[\"$\",\"div\",null,{\"hidden\":true,\"children\":[\"$\",\"$Le\",null,{\"children\":[\"$\",\"$a\",null,{\"name\":\"Next.Metadata\",\"children\":\"$@f\"}]}]}],null]}],false]],\"m\":\"$undefined\",\"G\":[\"$10\",[]],\"S\":true}\n"])
    </script>
    <script>
        self.__next_f.push([1,"7:{}\n8:\"$0:f:0:1:1:children:0:props:children:0:props:serverProvidedParams:params\"\n"])
    </script>
    <script>
        self.__next_f.push([1,"d:[[\"$\",\"meta\",\"0\",{\"charSet\":\"utf-8\"}],[\"$\",\"meta\",\"1\",{\"name\":\"viewport\",\"content\":\"width=device-width, initial-scale=1\"}]]\n"])
    </script>
    <script>
        self.__next_f.push([1,"12:I[27201,[\"/_next/static/chunks/ff1a16fafef87110.js\",\"/_next/static/chunks/247eb132b7f7b574.js\"],\"IconMark\"]\n11:T44a,NLSHOP,FS DEVELOPMENT,FSDev,FS Dev,FSDevelopment,Fs-Developement,Studio FiveM,FiveM,Scripts FiveM,Scripts FiveM Premium,Développement FiveM,FiveM Dev,Développeur FiveM,Développeur FiveM Professionnel,Studio développement FiveM,Agence FiveM,Scripts RP FiveM,NUI FiveM,Interface FiveM,HUD FiveM,Inventaire FiveM,Menu FiveM,Dashboard FiveM,Lua FiveM,React FiveM,Next.js FiveM,TypeScript FiveM,Tailwind FiveM,Système RP,Économie RP,Game design FiveM,GTA RP,GTA V RP,Serveur FiveM,Serveur RP,Ressources FiveM,Scripts optimisés FiveM,Scripts sécurisés FiveM,API FiveM,Backend FiveM,Node.js FiveM,MySQL FiveM,Redis FiveM,WebSocket FiveM,Anti-cheat FiveM,Sécurité FiveM,Monitoring FiveM,Performance FiveM,Modélisation 3D FiveM,Modèles 3D FiveM,Mapping FiveM,MLO FiveM,Véhicules FiveM,Voitures FiveM,Props FiveM,Armes FiveM,Discord FiveM,Tebex FiveM,Boutique FiveM,Support FiveM,Maintenance FiveM,Support premium FiveM,Solutions Web,Dark Mode,Site web dark-mode,Dashboard administratif,Panel admin,CI/CD,Docker,DevOps,Branding,Identité visuelle,Logo FiveM,Teaser FiveM,Marketing FiveM"])
    </script>
    <script>
        self.__next_f.push([1,"f:[[\"$\",\"title\",\"0\",{\"children\":\"NLSHOP • Studio FiveM\"}],[\"$\",\"meta\",\"1\",{\"name\":\"description\",\"content\":\"NLSHOP : Studio professionnel de développement FiveM. Scripts premium optimisés, interfaces NUI React/Next.js, systèmes RP immersifs, modélisation 3D et solutions web.\"}],[\"$\",\"meta\",\"2\",{\"name\":\"author\",\"content\":\"NLSHOP\"}],[\"$\",\"meta\",\"3\",{\"name\":\"keywords\",\"content\":\"$11\"}],[\"$\",\"meta\",\"4\",{\"name\":\"creator\",\"content\":\"NLSHOP\"}],[\"$\",\"meta\",\"5\",{\"name\":\"publisher\",\"content\":\"NLSHOP\"}],[\"$\",\"meta\",\"6\",{\"name\":\"robots\",\"content\":\"index, follow\"}],[\"$\",\"meta\",\"7\",{\"name\":\"googlebot\",\"content\":\"index, follow, max-video-preview:-1, max-image-preview:large, max-snippet:-1\"}],[\"$\",\"meta\",\"8\",{\"property\":\"og:title\",\"content\":\"NLSHOP • Studio FiveM\"}],[\"$\",\"meta\",\"9\",{\"property\":\"og:description\",\"content\":\"NLSHOP : Studio professionnel de développement FiveM. Scripts premium optimisés, interfaces NUI React/Next.js, systèmes RP immersifs, modélisation 3D et solutions web.\"}],[\"$\",\"meta\",\"10\",{\"property\":\"og:url\",\"content\":\"https://fs-dev.fr\"}],[\"$\",\"meta\",\"11\",{\"property\":\"og:site_name\",\"content\":\"NLSHOP\"}],[\"$\",\"meta\",\"12\",{\"property\":\"og:locale\",\"content\":\"fr_FR\"}],[\"$\",\"meta\",\"13\",{\"property\":\"og:image\",\"content\":\"https://fs-dev.fr/cover.png\"}],[\"$\",\"meta\",\"14\",{\"property\":\"og:image:width\",\"content\":\"1864\"}],[\"$\",\"meta\",\"15\",{\"property\":\"og:image:height\",\"content\":\"780\"}],[\"$\",\"meta\",\"16\",{\"property\":\"og:image:alt\",\"content\":\"NLSHOP - Studio FiveM Premium\"}],[\"$\",\"meta\",\"17\",{\"property\":\"og:type\",\"content\":\"website\"}],[\"$\",\"meta\",\"18\",{\"name\":\"twitter:card\",\"content\":\"summary_large_image\"}],[\"$\",\"meta\",\"19\",{\"name\":\"twitter:title\",\"content\":\"NLSHOP • Studio FiveM\"}],[\"$\",\"meta\",\"20\",{\"name\":\"twitter:description\",\"content\":\"NLSHOP : Studio professionnel de développement FiveM. Scripts premium optimisés, interfaces NUI React/Next.js, systèmes RP immersifs, modélisation 3D et solutions web.\"}],[\"$\",\"meta\",\"21\",{\"name\":\"twitter:image\",\"content\":\"https://fs-dev.fr/cover.png\"}],[\"$\",\"meta\",\"22\",{\"name\":\"twitter:image:width\",\"content\":\"1864\"}],[\"$\",\"meta\",\"23\",{\"name\":\"twitter:image:height\",\"content\":\"780\"}],[\"$\",\"meta\",\"24\",{\"name\":\"twitter:image:alt\",\"content\":\"NLSHOP - Studio FiveM Premium\"}],[\"$\",\"link\",\"25\",{\"rel\":\"shortcut icon\",\"href\":\"/favicon.ico\"}],[\"$\",\"link\",\"26\",{\"rel\":\"icon\",\"href\":\"/favicon.ico?favicon.0b3bf435.ico\",\"sizes\":\"256x256\",\"type\":\"image/x-icon\"}],[\"$\",\"link\",\"27\",{\"rel\":\"icon\",\"href\":\"/favicon.ico\"}],[\"$\",\"link\",\"28\",{\"rel\":\"apple-touch-icon\",\"href\":\"/apple-touch-icon.png\"}],[\"$\",\"$L12\",\"29\",{}]]\n"])
    </script>
    <script>self.__next_f.push([1,"b:null\n"])</script>
    <script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon="{&quot;version&quot;:&quot;2024.11.0&quot;,&quot;token&quot;:&quot;f1bf9ef355444be09258ddc3620fed13&quot;,&quot;r&quot;:1,&quot;server_timing&quot;:{&quot;name&quot;:{&quot;cfCacheStatus&quot;:true,&quot;cfEdge&quot;:true,&quot;cfExtPri&quot;:true,&quot;cfL4&quot;:true,&quot;cfOrigin&quot;:true,&quot;cfSpeedBrain&quot;:true},&quot;location_startswith&quot;:null}}" crossorigin="anonymous"></script>
    <script>
        (function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'9acc9145fd33b720',t:'MTc2NTUzNTY0Nw=='};var a=document.createElement('script');a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();
    </script>




    <script>
        const userButton = document.getElementById('userButton');
        const userDropdown = document.getElementById('userDropdown');

        // Ouvre/ferme le menu au clic
        userButton.addEventListener('click', () => {
            userDropdown.classList.toggle('hidden');
        });

        // Ferme le menu si clic en dehors
        document.addEventListener('click', (e) => {
            if (!userButton.contains(e.target) && !userDropdown.contains(e.target)) {
                userDropdown.classList.add('hidden');
            }
        });
    </script>





    <iframe height="1" width="1" style="position: absolute; top: 0px; left: 0px; border: none; visibility: hidden;">
        #document (about:blank)
            <html>
                <head>
                    <script>
                        window.__CF$cv$params={r:'9acc9145fd33b720',t:'MTc2NTUzNTY0Nw=='};var a=document.createElement('script');a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);
                    </script>
                    <script src="assets/js/footerscript2.js"></script>
                </head>
                <body></body>
            </html>
    </iframe>
    <next-route-announcer style="position: absolute;">
        #shadow-root (open)
            <div aria-live="assertive" id="__next-route-announcer__" role="alert" style="position: absolute; border: 0px; height: 1px; margin: -1px; padding: 0px; width: 1px; clip: rect(0px, 0px, 0px, 0px); overflow: hidden; white-space: nowrap; overflow-wrap: normal;"></div>
    </next-route-announcer>
</body>
</html>