<x-shop-layout>
    <x-slot:title>{{ __('Privacy policy') }}</x-slot:title>

    <div class="prose mx-auto max-w-3xl prose-headings:text-stone-800">
        @if (app()->getLocale() === 'sv')
            <h1>Integritetspolicy</h1>
            <p><em>Senast uppdaterad: {{ date('Y-m-d') }}. <strong>Obs:</strong> mall — ange personuppgiftsansvarig (företagsnamn, organisationsnummer, kontakt) innan lansering.</em></p>

            <h2>Vilka uppgifter vi behandlar</h2>
            <ul>
                <li><strong>Beställningar (även gästköp):</strong> namn, e-post, telefon och leveransadress/ombud — för att leverera din beställning. Rättslig grund: avtal.</li>
                <li><strong>Konton:</strong> namn, e-post, lösenord (krypterat) samt för marknadsplatsen telefon och adress. Rättslig grund: avtal.</li>
                <li><strong>Marknadsplatsaktivitet:</strong> annonser, bud, köp, meddelanden och förfrågningar. Rättslig grund: avtal och berättigat intresse.</li>
                <li><strong>AI-assistenten:</strong> dina frågor skickas till vår assistenttjänst för att kunna besvaras. Ställ inga känsliga personuppgifter i chatten.</li>
            </ul>

            <h2>Lagringstid</h2>
            <p>Orderuppgifter sparas så länge bokföringslagen kräver (7 år). Kontouppgifter raderas när du avslutar ditt konto. Meddelanden raderas när båda parters konton avslutats.</p>

            <h2>Delning</h2>
            <p>Leveransuppgifter delas med vald transportör (PostNord, DSV, Instabox). Vid marknadsplatsköp delas nödvändiga kontaktuppgifter mellan köpare och säljare. Vi säljer aldrig dina uppgifter.</p>

            <h2>Dina rättigheter</h2>
            <p>Du har rätt till tillgång, rättelse, radering, begränsning, dataportabilitet och att invända mot behandling. Kontakta oss för att utöva dina rättigheter. Du kan även klaga hos Integritetsskyddsmyndigheten (IMY).</p>

            <h2>Cookies</h2>
            <p>Vi använder endast nödvändiga cookies: sessionscookie (inloggning, varukorg, språkval) och CSRF-skydd. Inga spårnings- eller marknadsföringscookies används.</p>
        @else
            <h1>Privacy Policy</h1>
            <p><em>Last updated: {{ date('Y-m-d') }}. <strong>Note:</strong> template — add the data controller (company name, registration number, contact) before launch.</em></p>

            <h2>What data we process</h2>
            <ul>
                <li><strong>Orders (including guest checkout):</strong> name, email, phone and delivery address/pickup point — to deliver your order. Legal basis: contract.</li>
                <li><strong>Accounts:</strong> name, email, password (hashed), plus phone and address for marketplace use. Legal basis: contract.</li>
                <li><strong>Marketplace activity:</strong> listings, bids, purchases, messages and requests. Legal basis: contract and legitimate interest.</li>
                <li><strong>AI assistant:</strong> your questions are sent to our assistant service to be answered. Do not share sensitive personal data in the chat.</li>
            </ul>

            <h2>Retention</h2>
            <p>Order data is kept as long as the Swedish Bookkeeping Act requires (7 years). Account data is deleted when you close your account. Messages are deleted once both parties' accounts are closed.</p>

            <h2>Sharing</h2>
            <p>Delivery details are shared with your chosen carrier (PostNord, DSV, Instabox). For marketplace purchases, necessary contact details are shared between buyer and seller. We never sell your data.</p>

            <h2>Your rights</h2>
            <p>You have the right to access, rectification, erasure, restriction, data portability and to object to processing. Contact us to exercise your rights. You may also lodge a complaint with the Swedish Authority for Privacy Protection (IMY).</p>

            <h2>Cookies</h2>
            <p>We only use strictly necessary cookies: a session cookie (login, cart, language) and CSRF protection. No tracking or marketing cookies are used.</p>
        @endif
    </div>
</x-shop-layout>
