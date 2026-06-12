<?php

namespace Database\Seeders;

use App\Enums\ListingFormat;
use App\Enums\ListingStatus;
use App\Enums\Role;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Listing;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Accounts (password for all demo accounts: "password") ---
        User::create([
            'name' => 'Admin',
            'email' => 'admin@primalwheat.se',
            'password' => Hash::make('password'),
            'role' => Role::Admin,
        ]);

        $farmer = User::create([
            'name' => 'Anna Andersson',
            'email' => 'farmer@primalwheat.se',
            'password' => Hash::make('password'),
            'role' => Role::Farmer,
            'farm_name' => 'Solbacka Gård',
            'farm_description' => 'Ekologisk odling av kulturspannmål på Öland sedan 1995.',
            'farmer_approved_at' => now(),
        ]);
        $farmer->profile()->create([
            'phone' => '070-1234567',
            'street' => 'Solbackavägen 12',
            'postal_code' => '38792',
            'city' => 'Borgholm',
        ]);

        $consumer = User::create([
            'name' => 'Kalle Karlsson',
            'email' => 'consumer@primalwheat.se',
            'password' => Hash::make('password'),
            'role' => Role::Consumer,
        ]);
        $consumer->profile()->create([
            'phone' => '070-7654321',
            'street' => 'Storgatan 1',
            'postal_code' => '11122',
            'city' => 'Stockholm',
        ]);

        // --- Webshop catalog ---
        $flour = Category::create(['slug' => 'flour', 'name_sv' => 'Mjöl', 'name_en' => 'Flour', 'section' => 'grains', 'sort' => 1]);
        $wholeGrain = Category::create(['slug' => 'whole-grains', 'name_sv' => 'Hela kärnor', 'name_en' => 'Whole grains', 'section' => 'grains', 'sort' => 2]);
        $mills = Category::create(['slug' => 'mills', 'name_sv' => 'Kvarnar & redskap', 'name_en' => 'Mills & tools', 'section' => 'tools', 'sort' => 3]);

        $products = [
            [$flour, 'olandsvete-flour', 'Ölandsvete stenmalet mjöl', 'Öland wheat stone-ground flour',
                'Stenmalet fullkornsmjöl av Ölandsvete. Nötig, rik smak — surdegsbagarens favorit.',
                'Stone-ground wholegrain flour from Öland wheat. Nutty, rich flavour — a sourdough baker\'s favourite.',
                6900, 'kg', 40, ['gluten_strength' => 'moderate', 'protein' => '12.5 g/100 g', 'fiber' => '9 g/100 g', 'best_uses' => 'sourdough bread, crispbread']],
            [$flour, 'spelt-flour', 'Dinkelmjöl (spelt)', 'Spelt flour',
                'Siktat dinkelmjöl med mild, söt och nötig smak. Lättbakat alternativ till modernt vete.',
                'Sifted spelt flour with a mild, sweet, nutty flavour. An easy-baking alternative to modern wheat.',
                5900, 'kg', 60, ['gluten_strength' => 'moderate', 'protein' => '14.5 g/100 g', 'fiber' => '8.8 g/100 g', 'best_uses' => 'bread, buns, pasta, pancakes']],
            [$wholeGrain, 'emmer-whole', 'Emmer hela kärnor', 'Emmer whole grain',
                'Hela emmerkärnor för hemmamalning, gröt eller matvete. Bronsåldersvete med djup, jordig smak.',
                'Whole emmer kernels for home milling, porridge or cooking. Bronze-age wheat with a deep, earthy flavour.',
                4900, 'kg', 80, ['gluten_strength' => 'weak', 'protein' => '13.8 g/100 g', 'fiber' => '10 g/100 g', 'best_uses' => 'flatbreads, porridge, blending']],
            [$wholeGrain, 'einkorn-whole', 'Enkorn hela kärnor', 'Einkorn whole grain',
                'Världens äldsta vete. Små gyllene kärnor, extremt näringstäta — högst proteinhalt av alla veteslag.',
                'The world\'s oldest wheat. Small golden kernels, extremely nutrient-dense — the highest protein of all wheats.',
                7900, 'kg', 35, ['gluten_strength' => 'very weak', 'protein' => '18 g/100 g', 'fiber' => '8.7 g/100 g', 'best_uses' => 'pancakes, cookies, porridge']],
            [$mills, 'electric-stone-mill', 'Elektrisk stenkvarn 360 W', 'Electric stone mill 360 W',
                'Kompakt elektrisk stenkvarn för hushåll. Mal upp till 100 g/min, justerbar malningsgrad.',
                'Compact electric stone mill for households. Mills up to 100 g/min with adjustable fineness.',
                449000, 'st', 8, null],
            [$mills, 'grain-flaker', 'Flingvals manuell', 'Manual grain flaker',
                'Manuell flingvals för färska flingor av dinkel, havre och naket korn.',
                'Manual flaker for fresh flakes from spelt, oats and naked barley.',
                129000, 'st', 12, null],
        ];

        foreach ($products as [$category, $slug, $nameSv, $nameEn, $descSv, $descEn, $price, $unit, $stock, $grainInfo]) {
            Product::create([
                'category_id' => $category->id,
                'slug' => $slug,
                'name_sv' => $nameSv,
                'name_en' => $nameEn,
                'description_sv' => $descSv,
                'description_en' => $descEn,
                'price_ore' => $price,
                'vat_rate' => $category->section === 'tools' ? 25 : 12,
                'unit' => $unit,
                'stock_quantity' => $stock,
                'grain_info' => $grainInfo,
                'active' => true,
            ]);
        }

        // --- Marketplace demo listings (one per format) ---
        Listing::create([
            'seller_id' => $farmer->id,
            'format' => ListingFormat::Fixed,
            'title' => 'Ölandsvete 2025 — hela kärnor, KRAV',
            'description' => "Årets skörd av Ölandsvete från Solbacka Gård. Hela kärnor, rensade och torkade.\nHämtas på gården eller skickas med PostNord.",
            'grain_type' => 'olandsvete',
            'harvest_year' => 2025,
            'quantity_total' => 200,
            'quantity_available' => 200,
            'unit' => 'kg',
            'price_ore' => 3500,
            'min_increment_ore' => 500,
            'status' => ListingStatus::Active,
        ]);

        Listing::create([
            'seller_id' => $farmer->id,
            'format' => ListingFormat::Auction,
            'title' => 'Emmer-parti 50 kg — auktion',
            'description' => "Helt parti emmer från årets skörd säljs till högstbjudande.\nUtropspris 800 kr för hela partiet.",
            'grain_type' => 'emmer',
            'harvest_year' => 2025,
            'quantity_total' => 50,
            'quantity_available' => 50,
            'unit' => 'kg',
            'price_ore' => 80000,
            'min_increment_ore' => 2500,
            'ends_at' => now()->addDays(5),
            'status' => ListingStatus::Active,
        ]);

        Listing::create([
            'seller_id' => $farmer->id,
            'format' => ListingFormat::Mixed,
            'title' => 'Enkorn 30 kg — auktion med köp nu',
            'description' => "Sällsynt parti enkorn. Buda från 600 kr eller köp hela partiet direkt för 1 500 kr.\nKöp nu-möjligheten försvinner vid första budet.",
            'grain_type' => 'einkorn',
            'harvest_year' => 2025,
            'quantity_total' => 30,
            'quantity_available' => 30,
            'unit' => 'kg',
            'price_ore' => 60000,
            'buy_now_price_ore' => 150000,
            'min_increment_ore' => 2500,
            'ends_at' => now()->addDays(7),
            'status' => ListingStatus::Active,
        ]);

        // --- FAQ ---
        $faqs = [
            ['Behöver jag ett konto för att handla?', "I webbutiken kan du handla som gäst — du anger bara kontaktuppgifter och leveranssätt i kassan.\nFör att köpa, sälja eller buda på marknadsplatsen krävs ett konto med fullständiga kontaktuppgifter och adress.",
                'Do I need an account to shop?', "In the webshop you can check out as a guest — just enter contact details and delivery method at checkout.\nBuying, selling or bidding on the marketplace requires an account with complete contact details and address."],
            ['Hur fungerar auktionerna?', "Som på Tradera: lägg ett bud som är minst aktuellt pris plus minsta höjning. När auktionen löper ut vinner högsta budet hela partiet.\nI formatet \"Auktion + Köp nu\" kan du köpa hela partiet direkt — men bara tills första budet har lagts.",
                'How do the auctions work?', "Like on Tradera: place a bid of at least the current price plus the minimum increment. When the auction ends, the highest bid wins the whole lot.\nIn the \"Auction + Buy now\" format you can buy the entire lot immediately — but only until the first bid is placed."],
            ['Vilken avgift tar PrimalWheat?', 'Vi tar en serviceavgift på 3 % av försäljningspriset från säljaren vid genomförd försäljning på marknadsplatsen. Att lägga upp annonser är gratis.',
                'What fee does PrimalWheat charge?', 'We charge the seller a 3% service fee on completed marketplace sales. Publishing listings is free.'],
            ['Hur levereras varorna?', 'Webbutikens varor skickas till valfritt ombud (PostNord, DSV eller Instabox) eller hem till dig. På marknadsplatsen kommer du och odlaren överens om leverans eller upphämtning.',
                'How are goods delivered?', 'Webshop goods ship to a pickup point of your choice (PostNord, DSV or Instabox) or to your home. On the marketplace, you and the farmer agree on delivery or pickup.'],
            ['Är kulturspannmål glutenfritt?', 'Nej! Alla våra veteslag (Ölandsvete, dinkel, emmer, enkorn) samt råg och korn innehåller gluten och är inte säkra vid celiaki. Vissa med mild vetekänslighet upplever att kulturspannmål eller långjästa surdegsbröd fungerar bättre — rådgör alltid med läkare.',
                'Are ancient grains gluten-free?', 'No! All our wheats (Öland wheat, spelt, emmer, einkorn) plus rye and barley contain gluten and are not safe for celiacs. Some people with mild wheat sensitivity find ancient grains or long-fermented sourdough easier to tolerate — always consult a doctor.'],
            ['Hur blir jag säljare?', 'Registrera ett konto som odlare/producent, fyll i dina kontaktuppgifter och vänta på godkännande från vårt team. Därefter kan du skapa annonser med fast pris, auktion eller auktion + köp nu.',
                'How do I become a seller?', 'Register as a farmer/producer, complete your contact details and wait for approval from our team. Then you can create fixed-price, auction, or auction + buy-now listings.'],
        ];

        foreach ($faqs as $i => [$qSv, $aSv, $qEn, $aEn]) {
            Faq::create([
                'question_sv' => $qSv,
                'answer_sv' => $aSv,
                'question_en' => $qEn,
                'answer_en' => $aEn,
                'sort' => $i,
                'published' => true,
            ]);
        }
    }
}
