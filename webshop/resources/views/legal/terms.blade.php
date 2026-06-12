<x-shop-layout>
    <x-slot:title>{{ __('Terms & conditions') }}</x-slot:title>

    <div class="prose mx-auto max-w-3xl prose-headings:text-stone-800">
        @if (app()->getLocale() === 'sv')
            <h1>Köpvillkor</h1>
            <p><em>Senast uppdaterad: {{ date('Y-m-d') }}. <strong>Obs:</strong> mall — komplettera med företagsuppgifter (organisationsnummer, adress) innan lansering.</em></p>

            <h2>1. Allmänt</h2>
            <p>Dessa villkor gäller köp i PrimalWheats webbutik samt köp och försäljning på PrimalWheats marknadsplats. Webbutikens varor säljs av PrimalWheat. På marknadsplatsen säljs varorna av respektive odlare/producent — PrimalWheat förmedlar endast kontakten och tar en serviceavgift på {{ config('marketplace.commission_rate') * 100 }} % av säljaren vid genomförd försäljning.</p>

            <h2>2. Priser och betalning</h2>
            <p>Alla priser anges i svenska kronor (SEK) inklusive moms (12 % livsmedel, 25 % övriga varor). Fraktkostnad tillkommer och visas i kassan; fri frakt vid ordervärde över {{ \App\Support\Money::format(config('shipping.free_threshold_ore')) }}.</p>

            <h2>3. Leverans</h2>
            <p>Webbutikens varor levereras till valt ombud/paketskåp (PostNord, DSV eller Instabox) eller hem till angiven adress. På marknadsplatsen kommer köpare och säljare själva överens om leverans eller upphämtning.</p>

            <h2>4. Marknadsplatsens format</h2>
            <p>Annonser kan ha fast pris, auktionsformat eller auktion med köp nu. Vid auktion vinner högsta budet när auktionen avslutas; ett bud är bindande. Köp nu-alternativet i kombinationsformatet försvinner permanent när första budet lagts. Bud som läggs under auktionens sista {{ config('marketplace.sniping_window_minutes') }} minuter förlänger auktionen med {{ config('marketplace.sniping_extension_minutes') }} minuter.</p>

            <h2>5. Ångerrätt</h2>
            <p>Du har enligt distansavtalslagen 14 dagars ångerrätt från att du tagit emot varan. Ångerrätten gäller <strong>inte</strong> livsmedel med bruten försegling eller varor som snabbt kan försämras. Kontakta oss innan du returnerar en vara. Vid utövad ångerrätt återbetalas beloppet inom 14 dagar.</p>

            <h2>6. Reklamation</h2>
            <p>Du har tre års reklamationsrätt enligt konsumentköplagen. Vid fel på varan, kontakta säljaren (marknadsplatsen) eller PrimalWheat (webbutiken) så snart som möjligt. Vid tvist följer vi Allmänna reklamationsnämndens (ARN) rekommendationer.</p>

            <h2>7. Konton och säljare</h2>
            <p>Konto med fullständiga kontaktuppgifter krävs för att handla på marknadsplatsen. Säljare ska vara godkända av PrimalWheat och ansvarar för att deras varor och annonser är korrekta och följer livsmedelslagstiftningen.</p>
        @else
            <h1>Terms & Conditions</h1>
            <p><em>Last updated: {{ date('Y-m-d') }}. <strong>Note:</strong> template — add company details (registration number, address) before launch.</em></p>

            <h2>1. General</h2>
            <p>These terms govern purchases in the PrimalWheat webshop and trading on the PrimalWheat marketplace. Webshop goods are sold by PrimalWheat. Marketplace goods are sold by the respective farmer/producer — PrimalWheat only facilitates the contact and charges the seller a {{ config('marketplace.commission_rate') * 100 }}% service fee on completed sales.</p>

            <h2>2. Prices and payment</h2>
            <p>All prices are in Swedish kronor (SEK) including VAT (12% food, 25% other goods). Shipping is added at checkout; orders over {{ \App\Support\Money::format(config('shipping.free_threshold_ore')) }} ship free.</p>

            <h2>3. Delivery</h2>
            <p>Webshop goods are delivered to your chosen pickup point (PostNord, DSV or Instabox) or to your address. On the marketplace, buyer and seller agree on delivery or pickup directly.</p>

            <h2>4. Marketplace formats</h2>
            <p>Listings may use a fixed price, auction, or auction with buy now. In auctions, the highest bid wins when the auction ends; bids are binding. The buy-now option in the combined format disappears permanently once the first bid is placed. Bids placed in the final {{ config('marketplace.sniping_window_minutes') }} minutes extend the auction by {{ config('marketplace.sniping_extension_minutes') }} minutes.</p>

            <h2>5. Right of withdrawal</h2>
            <p>Under the Swedish Distance Contracts Act you have a 14-day right of withdrawal from receiving the goods. It does <strong>not</strong> apply to foodstuffs with broken seals or goods that deteriorate quickly. Contact us before returning anything. Refunds are issued within 14 days.</p>

            <h2>6. Complaints</h2>
            <p>You have a three-year right of complaint under the Swedish Consumer Sales Act. Contact the seller (marketplace) or PrimalWheat (webshop) as soon as possible. In disputes we follow the recommendations of the Swedish National Board for Consumer Disputes (ARN).</p>

            <h2>7. Accounts and sellers</h2>
            <p>An account with complete contact details is required for marketplace trading. Sellers must be approved by PrimalWheat and are responsible for the accuracy of their goods and listings and for complying with food legislation.</p>
        @endif
    </div>
</x-shop-layout>
