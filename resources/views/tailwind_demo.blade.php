<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informatie van de Rijksoverheid</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-white font-sans">
    <!-- Header with Logo -->
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto flex items-center justify-center h-28 px-4">
            <div class="flex items-center space-x-4 ml-8">
                <img class="h-[120px]" src="https://www.rijksoverheid.nl/binaries/content/gallery/rijksoverheid/channel-afbeeldingen/logos/beeldmerk-rijksoverheid-desktop.svg" alt="Logo Rijksoverheid" class="h-16">
                <span class="text-[#154273] text-lg font-normal">Rijksoverheid</span>
            </div>
        </div>
    </header>

    <!-- Navigation Bar -->
    <nav class="bg-[#154273]">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between h-14">
                <ul class="flex space-x-6">
                    <li><a href="#" class="text-white font-semibold bg-[#205493] px-3 py-2 rounded">Home</a></li>
                    <li><a href="#" class="text-white hover:bg-[#205493] px-3 py-2 rounded">Actueel</a></li>
                    <li><a href="#" class="text-white hover:bg-[#205493] px-3 py-2 rounded">Onderwerpen</a></li>
                    <li><a href="#" class="text-white hover:bg-[#205493] px-3 py-2 rounded">Ministeries</a></li>
                    <li><a href="#" class="text-white hover:bg-[#205493] px-3 py-2 rounded">Regering</a></li>
                    <li><a href="#" class="text-white hover:bg-[#205493] px-3 py-2 rounded">Documenten</a></li>
                </ul>
    
            </div>
        </div>
    </nav>

    <!-- Hero Section with Background Image -->
    <section class="relative min-h-[500px] flex items-center bg-cover bg-center bg-no-repeat" style="background-image: url('https://www.rijksoverheid.nl/binaries/large/content/gallery/rijksoverheid/attentie-afbeeldingen/home/2024/checklist-schijnzelfstandigheid-header.jpg');">
        <div class="relative z-10 max-w-7xl mx-auto px-4 py-12 w-full flex justify-between items-start">
            <!-- Veel bekeken box -->
            <div class="bg-white rounded-lg shadow-lg p-8 max-w-md">
                <h2 class="text-2xl font-semibold mb-6 text-black">Veel bekeken</h2>
                <ul class="space-y-4">
                    <li class="flex items-start space-x-2">
                        <span class="text-[#154273] mt-0">></span>
                        <a href="#" class="text-[#154273] hover:underline">Het juiste contract: zzp ja of nee?</a>
                    </li>
                    <li class="flex items-start space-x-2">
                        <span class="text-[#154273] mt-0">></span>
                        <a href="#" class="text-[#154273] hover:underline">Overzicht schoolvakanties 2025-2026</a>
                    </li>
                    <li class="flex items-start space-x-2">
                        <span class="text-[#154273] mt-0">></span>
                        <a href="#" class="text-[#154273] hover:underline">Wat is de WOZ-waarde van mijn huis?</a>
                    </li>
                    <li class="flex items-start space-x-2">
                        <span class="text-[#154273] mt-0">></span>
                        <a href="#" class="text-[#154273] hover:underline">Eisen aan de pasfoto voor paspoort of ID-kaart</a>
                    </li>
                    <li class="flex items-start space-x-2">
                        <span class="text-[#154273] mt-0">></span>
                        <a href="#" class="text-[#154273] hover:underline">Nieuwe vaccinatieronde corona</a>
                    </li>
                </ul>
            </div>
            
            <!-- Search form positioned separately -->
            <div class="flex-1 flex justify-end mt-8 mr-8">
                <form class="flex items-center bg-white rounded-lg shadow-lg border border-gray-300 w-full max-w-sm">
                    <input type="text" placeholder="Zoeken" class="px-4 py-3 w-full text-base focus:outline-none rounded-l-lg">
                    <button type="submit" class="px-4 py-3 text-[#154273] hover:text-[#205493] rounded-r-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </section>


    <!-- Footer -->
    <footer class="bg-gray-100 mt-12">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="font-semibold mb-4 text-[#154273]">Service</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-700 hover:text-[#154273]">Contact</a></li>
                        <li><a href="#" class="text-gray-700 hover:text-[#154273]">Abonneren</a></li>
                        <li><a href="#" class="text-gray-700 hover:text-[#154273]">RSS</a></li>
                        <li><a href="#" class="text-gray-700 hover:text-[#154273]">Vacatures</a></li>
                        <li><a href="#" class="text-gray-700 hover:text-[#154273]">Sitemap</a></li>
                        <li><a href="#" class="text-gray-700 hover:text-[#154273]">Help</a></li>
                        <li><a href="#" class="text-gray-700 hover:text-[#154273]">Archief</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-semibold mb-4 text-[#154273]">Over deze site</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-700 hover:text-[#154273]">Over Rijksoverheid.nl</a></li>
                        <li><a href="#" class="text-gray-700 hover:text-[#154273]">Wetten en regelingen</a></li>
                        <li><a href="#" class="text-gray-700 hover:text-[#154273]">Copyright</a></li>
                        <li><a href="#" class="text-gray-700 hover:text-[#154273]">Privacy</a></li>
                        <li><a href="#" class="text-gray-700 hover:text-[#154273]">Cookies</a></li>
                        <li><a href="#" class="text-gray-700 hover:text-[#154273]">Toegankelijkheid</a></li>
                        <li><a href="#" class="text-gray-700 hover:text-[#154273]">Open data</a></li>
                        <li><a href="#" class="text-gray-700 hover:text-[#154273]">Kwetsbaarheid melden</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-semibold mb-4 text-[#154273]">Andere talen</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-700 hover:text-[#154273]">English</a></li>
                        <li><a href="#" class="text-gray-700 hover:text-[#154273]">Papiamento</a></li>
                        <li><a href="#" class="text-gray-700 hover:text-[#154273]">Papiamentu</a></li>
                        <li><a href="#" class="text-gray-700 hover:text-[#154273]">Nederlandse Gebarentaal</a></li>
                    </ul>
                </div>
                <div>
                    <div class="text-center">
                        <p class="text-gray-600 font-semibold">De Rijksoverheid. Voor Nederland</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>