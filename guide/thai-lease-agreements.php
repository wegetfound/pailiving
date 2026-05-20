<?php
require_once __DIR__ . '/../src/lib/config.php';
require_once __DIR__ . '/../src/lib/i18n.php';
require_once __DIR__ . '/../src/lib/seo.php';
require_once __DIR__ . '/../src/components/layout.php';

$slug = 'thai-lease-agreements';

$faqs = [
    [
        'q' => 'Is a 30-year lease in Thailand renewable?',
        'a' => 'A lease can include a contractual renewal clause — typically another 30 years — written into the agreement. Legally, only the first 30-year term is guaranteed; renewal depends on the landowner honouring the clause. In Pai, where most sellers are individuals (not developers), relationship quality matters. Courts increasingly recognise renewal clauses, but they are not automatically enforceable in the way freehold ownership is. Choosing a trustworthy landowner matters as much as the contract.',
    ],
    [
        'q' => 'Does a lease need to be registered at the Land Office?',
        'a' => 'Yes — leases over three years must be registered at the local Land Office to be enforceable against third parties (Civil and Commercial Code §538). An unregistered long-term lease defaults to a legally binding three-year maximum only. Registration is not optional for any serious long-term lease; it protects you if the land is sold, inherited, or seized.',
    ],
    [
        'q' => 'What does lease registration cost in Thailand?',
        'a' => 'Registration fee: 1% of the total lease value as assessed by the Land Office (the assessed value is usually lower than market value). You also pay a 0.1% stamp duty. Both are calculated on the Land Office\'s assessed lease value, not the price you actually paid. Typical registration cost for a ฿1M lease: ฿10,000–15,000.',
    ],
    [
        'q' => 'Can I build a permanent house on leased land in Thailand?',
        'a' => 'Yes. Once a lease is registered at the Land Office, you can build permanent structures. The building is legally yours under Civil and Commercial Code §1410 — ownership of the structure is separate from the land. Registering a superficies (สิทธิเหนือพื้นดิน) alongside the lease makes this explicit and gives you the right to mortgage or sell the building independently.',
    ],
    [
        'q' => 'What happens to my house at the end of the lease?',
        'a' => 'This depends on what the lease says. Without a clause addressing it, the building reverts to the landowner at the end of the lease term under §569 CCC. The solution: include a clause specifying what happens — either the land owner pays you the assessed value of the building, or the lease is renewed, or you have the right to remove structures. A well-drafted lease addresses this clearly.',
    ],
    [
        'q' => 'Can I sublet or transfer my lease to someone else?',
        'a' => 'By default under Thai law, a lease is personal and cannot be transferred without the landlord\'s consent (§544 CCC). If you want the right to sublet (e.g., rent out a bungalow on your land) or to transfer the lease if you sell your home, you must negotiate and include explicit clauses allowing this. Without them, subletting requires case-by-case landlord approval.',
    ],
];

$breadcrumbs = [
    ['name' => t('guide.breadcrumb_home'),  'url' => lang_abs_url('/')],
    ['name' => t('guide.breadcrumb_guide'), 'url' => lang_abs_url('/guide/buying-land-thailand')],
    ['name' => 'Thai Lease Agreements',     'url' => lang_abs_url('/guide/' . $slug)],
];

$meta_title = 'Thai Lease Agreements Explained — 30-Year Leasehold Guide 2025';
$meta_desc  = 'Everything foreigners need to know about Thai leasehold agreements. 30-year terms, renewal clauses, registration, what to check before signing — from local Pai experts.';

doc_head([
    'title'       => $meta_title,
    'description' => $meta_desc,
    'keywords'    => 'Thai lease agreement foreigners, 30 year lease Thailand, leasehold Thailand, register lease Thailand, Thai property lease, lease Pai Thailand',
    'url'         => lang_abs_url('/guide/' . $slug),
    'type'        => 'article',
    'extra_head'  => schema_article([
                        'title'       => $meta_title,
                        'description' => $meta_desc,
                        'url'         => lang_abs_url('/guide/' . $slug),
                        'date'        => '2025-01-01',
                        'modified'    => date('Y-m-d'),
                        'author'      => [
                            '@type'    => 'Person',
                            '@id'      => SITE_URL . '/about/#person-founder',
                            'name'     => 'Ying Goldsmith',
                            'jobTitle' => 'Thai Land Specialist',
                            'url'      => SITE_URL . '/about/',
                        ],
                     ])
                     . schema_faq($faqs)
                     . schema_breadcrumb($breadcrumbs)
                     . schema_speakable(['h1', '.guide-lede', '.faq-answer']),
]);
?>
<style>
.guide-hero { background: var(--forest-dark); color: var(--white); padding: 72px 0; }
.guide-hero h1 { font-family: 'Cormorant Garamond', serif; font-size: clamp(2rem, 4.5vw, 3.5rem); font-weight: 300; line-height: 1.1; margin-bottom: 16px; max-width: 720px; }
.guide-hero .meta { display: flex; gap: 20px; flex-wrap: wrap; margin-top: 24px; }
.guide-hero .meta-item { font-size: 0.75rem; color: rgba(255,255,255,0.6); display: flex; align-items: center; gap: 6px; }

.guide-layout { display: grid; grid-template-columns: 1fr 300px; gap: 64px; padding: 64px 0 96px; }
@media (max-width: 900px) { .guide-layout { grid-template-columns: 1fr; } }
@media (max-width: 640px) { .guide-hero { padding: 48px 0; } .guide-layout { padding: 40px 0 56px; gap: 40px; } }

.guide-content { max-width: 720px; }
.guide-content h2 { font-family: 'Cormorant Garamond', serif; font-size: 1.75rem; font-weight: 400; margin: 48px 0 16px; color: var(--text); padding-top: 16px; border-top: 1px solid var(--border); }
.guide-content h3 { font-size: 1.0625rem; font-weight: 700; margin: 28px 0 10px; color: var(--text); }
.guide-content p { line-height: 1.85; color: var(--text-mid); margin-bottom: 16px; font-size: 1rem; }
.guide-content ul, .guide-content ol { margin: 0 0 20px 0; display: flex; flex-direction: column; gap: 8px; }
.guide-content ul { list-style: none; }
.guide-content ul li { padding-left: 24px; position: relative; line-height: 1.7; color: var(--text-mid); }
.guide-content ul li::before { content: '→'; position: absolute; left: 0; color: var(--forest); font-weight: 700; }
.guide-content ol { padding-left: 20px; }
.guide-content ol li { line-height: 1.7; color: var(--text-mid); }
.guide-content strong { color: var(--text); font-weight: 700; }
.guide-content a { color: var(--forest); text-decoration: underline; text-underline-offset: 3px; }

.callout { background: var(--cream); border-left: 3px solid var(--gold); padding: 20px 24px; margin: 28px 0; border-radius: 0 4px 4px 0; }
.callout-title { font-size: 0.7rem; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; color: var(--earth); margin-bottom: 8px; }
.callout p { margin: 0; font-size: 0.9375rem; line-height: 1.75; }

.clause-table { width: 100%; border-collapse: collapse; margin: 24px 0; font-size: 0.9rem; }
.clause-table th { background: var(--forest-dark); color: var(--white); padding: 10px 14px; text-align: left; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; }
.clause-table td { padding: 10px 14px; border-bottom: 1px solid var(--border); color: var(--text-mid); vertical-align: top; }
.clause-table tr:last-child td { border-bottom: none; }

.guide-toc { background: var(--white); border: 1px solid var(--border); border-radius: 4px; padding: 24px; position: sticky; top: calc(var(--nav-h) + 24px); }
.guide-toc h4 { font-size: 0.7rem; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 16px; }
.guide-toc ol { list-style: none; counter-reset: toc; display: flex; flex-direction: column; gap: 8px; }
.guide-toc li { counter-increment: toc; font-size: 0.875rem; }
.guide-toc a { color: var(--text-mid); display: flex; gap: 10px; align-items: flex-start; transition: color 0.2s; text-decoration: none; }
.guide-toc a::before { content: counter(toc)'.'; color: var(--forest); font-weight: 700; flex-shrink: 0; }
.guide-toc a:hover { color: var(--forest); }
.guide-cta { background: var(--forest-dark); color: var(--white); border-radius: 4px; padding: 24px; margin-top: 24px; text-align: center; }
.guide-cta p { font-size: 0.875rem; color: rgba(255,255,255,0.75); margin-bottom: 16px; }

.faq-block { margin-top: 48px; padding-top: 48px; border-top: 1px solid var(--border); }
.faq-item { margin-bottom: 32px; padding-bottom: 32px; border-bottom: 1px solid var(--border); }
.faq-item:last-child { border-bottom: none; margin-bottom: 0; }
.faq-q { font-size: 1.125rem; font-weight: 700; color: var(--text); margin-bottom: 10px; }
.faq-answer { line-height: 1.8; color: var(--text-mid); }

.related-grid { display: grid; gap: 12px; margin-top: 48px; }
.related-link { background: var(--white); padding: 16px 20px; border-radius: 4px; border: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; transition: border-color 0.2s; text-decoration: none; }
.related-link:hover { border-color: var(--forest); }
.related-link-title { font-weight: 600; font-size: 0.9375rem; color: var(--text); }
.related-link-arrow { color: var(--forest); font-size: 1.25rem; }
</style>

<?php nav('guide'); ?>

<div class="guide-hero">
  <div class="container">
    <nav aria-label="Breadcrumb" style="display:flex;gap:8px;font-size:0.75rem;color:rgba(255,255,255,0.5);margin-bottom:24px;flex-wrap:wrap">
      <a href="<?= lang_url('/') ?>" style="color:rgba(255,255,255,0.5)"><?= htmlspecialchars(t('guide.breadcrumb_home')) ?></a><span>/</span>
      <a href="<?= lang_url('/guide/buying-land-thailand') ?>" style="color:rgba(255,255,255,0.5)"><?= htmlspecialchars(t('guide.breadcrumb_guide')) ?></a><span>/</span>
      <span style="color:rgba(255,255,255,0.8)">Thai Lease Agreements</span>
    </nav>
    <p class="eyebrow" style="color:var(--gold);margin-bottom:16px">Legal Guide</p>
    <h1>Thai Lease Agreements<br><span style="font-weight:200">Everything You Need to Know</span></h1>
    <p class="guide-lede" style="color:rgba(255,255,255,0.75);font-size:1.0625rem;max-width:620px;margin-top:16px">The 30-year leasehold is how most foreigners legally hold land in Thailand. This guide explains what a good lease looks like, what clauses are essential, and what can go wrong when the drafting is sloppy.</p>
    <div class="meta">
      <span class="meta-item">📅 Updated <?= date('F Y') ?></span>
      <span class="meta-item">⏱ 14 min read</span>
      <span class="meta-item">⚖️ Legal Guide</span>
    </div>
  </div>
</div>

<div class="container">
  <div class="guide-layout">

    <article class="guide-content">

      <p>A registered 30-year leasehold is the most common and legally straightforward path for a foreigner to legally hold land in Thailand. Done correctly — with a well-drafted Thai-language lease, registered at the Land Office, with the right clauses — it is secure, clear, and recognised by Thai courts. Done badly, it is fragile. This guide explains the difference.</p>

      <div class="callout">
        <div class="callout-title">Legal Note</div>
        <p>This guide is for information purposes only. We are land specialists, not lawyers. For complex situations — multiple parties, large sums, company structures — use a qualified Thai property lawyer. We can refer you to solicitors who regularly handle Mae Hong Son leasehold work.</p>
      </div>

      <h2 id="legal-basis">The Legal Basis for Leasehold in Thailand</h2>

      <p>Thailand's Civil and Commercial Code (CCC) governs leasehold rights. The key provisions are:</p>
      <ul>
        <li><strong>§537 CCC</strong>: Defines a lease as a contract to use property for a specified purpose and period in exchange for rent.</li>
        <li><strong>§538 CCC</strong>: Leases over three years must be in writing and registered at the Land Office to be enforceable against third parties. Without registration, only a three-year term is recognised.</li>
        <li><strong>§540 CCC</strong>: Maximum lease term is 30 years. Any term set longer than 30 years is automatically reduced to 30 years by operation of law.</li>
        <li><strong>§544 CCC</strong>: A lessee cannot transfer or sublet the leasehold without the lessor's consent unless the lease explicitly permits it.</li>
        <li><strong>§569 CCC</strong>: At the end of the lease term, the lessee must surrender the property in the same condition as received.</li>
      </ul>

      <p>The 30-year maximum is a hard legal ceiling — you cannot write a 50-year lease and have it enforced. What you <em>can</em> do is include a renewal clause for subsequent 30-year terms.</p>

      <h2 id="renewal">Renewal Clauses — The Critical Issue</h2>

      <p>The most important and most misunderstood aspect of Thai leasehold. Here is the reality:</p>

      <p>A renewal clause in a Thai lease — "the lessor agrees to renew this lease for one further term of 30 years on the same terms" — is a contractual obligation. If the landowner refuses to honour it, you have grounds for a civil claim. Thai courts have increasingly enforced renewal clauses, especially where the language is explicit and the lessee has made significant improvements to the land.</p>

      <p>However: a renewal clause is not freehold ownership. It is a promise by an individual or company. If the landowner dies, sells, or goes bankrupt, the successor may or may not honour it. This is why:</p>
      <ul>
        <li>The quality of your lessor matters as much as the quality of your lease</li>
        <li>The lease should be registered against the title deed at the Land Office — this gives notice to any future owner</li>
        <li>You should know who inherits the land and whether they understand the lease commitment</li>
      </ul>

      <div class="callout">
        <div class="callout-title">Best Practice</div>
        <p>Where possible, include the landowner's heir(s) as co-signatories or acknowledgment parties to the lease. This is not standard in Pai — most leases are between two parties — but it dramatically strengthens the renewal position if the original lessor dies during the lease term.</p>
      </div>

      <h2 id="essential-clauses">Essential Clauses in a Pai Leasehold</h2>

      <p>A well-drafted lease for a foreign buyer in Pai should include all of the following:</p>

      <table class="clause-table">
        <thead>
          <tr><th>Clause</th><th>Why It Matters</th></tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>Renewal clause (ต่ออายุ)</strong></td>
            <td>Grants the right to renew for a further 30-year term. Specify the conditions — same terms, or renegotiation of rent (if any). Without this, the lease simply ends at year 30.</td>
          </tr>
          <tr>
            <td><strong>Right to build (สิทธิปลูกสร้าง)</strong></td>
            <td>Explicitly grants the right to construct permanent buildings. Without this clause, any construction you do is at legal risk.</td>
          </tr>
          <tr>
            <td><strong>Superficies (สิทธิเหนือพื้นดิน)</strong></td>
            <td>Optional but valuable: registers your ownership of buildings on the land separately from the land lease. Allows you to mortgage or sell the structure independently.</td>
          </tr>
          <tr>
            <td><strong>Subletting / transfer clause</strong></td>
            <td>If you want to rent out accommodation on the land, or sell your home (and transfer the lease) in the future, this must be explicitly permitted. Without it, any subletting requires the landowner's case-by-case consent.</td>
          </tr>
          <tr>
            <td><strong>End-of-lease building disposition</strong></td>
            <td>What happens to your buildings if the lease ends without renewal? Either the lessor buys them at assessed value, or you have the right to remove them, or another resolution. Without a clause, buildings default to the landowner under §569 CCC.</td>
          </tr>
          <tr>
            <td><strong>Heirs clause</strong></td>
            <td>The leasehold rights can pass to your heirs (children, spouse) upon your death. Include this explicitly, specifying that the lease is heritable without requiring a new agreement.</td>
          </tr>
          <tr>
            <td><strong>Remedy for default</strong></td>
            <td>What happens if the landowner breaches the lease (e.g., attempts to re-enter the property)? Specify liquidated damages and the lessee's right to continue occupation.</td>
          </tr>
        </tbody>
      </table>

      <h2 id="registration">The Registration Process</h2>

      <p>Registration at the Mae Hong Son Land Office is what makes the lease real. Without it, your lease is only a private contract, enforceable between the two parties but not against third-party buyers, creditors, or heirs of the landowner.</p>

      <h3>What registration involves</h3>
      <ol>
        <li>Both the lessor and lessee attend the Land Office in person (or a legally appointed representative with a power of attorney)</li>
        <li>The Thai-language lease agreement is presented to the Land Officer</li>
        <li>The Officer annotates the title deed (โฉนด) with the lease details — term, parties, conditions</li>
        <li>You receive a copy of the annotated title deed. This is your primary legal document — keep the original safe.</li>
        <li>Fees paid at this step: 1% registration fee + 0.1% stamp duty, calculated on the assessed lease value</li>
      </ol>

      <h3>How long does it take?</h3>
      <p>The Land Office appointment itself takes 2–4 hours. Booking typically requires 1–2 weeks advance notice. The total process from first viewing to completed registration is usually <strong>4–8 weeks</strong>: due diligence + lease drafting (2–3 weeks), signing and Land Office appointment (1–2 weeks).</p>

      <div class="callout">
        <div class="callout-title">Bring the Right Documents</div>
        <p>Lessee: passport (original + copy), photo, TM30 receipt (if you have one). Lessor: Thai ID card, blue house book (ทะเบียนบ้าน), original title deed. The Land Officer will request both sets — confirm with your agent or lawyer before the appointment date.</p>
      </div>

      <h2 id="lease-vs-company">Lease vs Thai Company Structure — Which Is Right for You?</h2>

      <p>Two main paths for foreigners in Pai. Here is an honest comparison:</p>

      <table class="clause-table">
        <thead>
          <tr><th></th><th>30-Year Leasehold</th><th>Thai Company (49% foreign)</th></tr>
        </thead>
        <tbody>
          <tr><td><strong>Legal security</strong></td><td>Strong when registered</td><td>Strong when properly structured with genuine Thai shareholders</td></tr>
          <tr><td><strong>Freehold ownership?</strong></td><td>No — lease only</td><td>Yes — company owns freehold</td></tr>
          <tr><td><strong>Annual cost</strong></td><td>None (or minimal rent)</td><td>Accounting, auditing, annual fees — typically ฿25,000–50,000/year</td></tr>
          <tr><td><strong>Complexity</strong></td><td>Simple, one document</td><td>Complex — company structure, shareholders, BOD</td></tr>
          <tr><td><strong>Risk</strong></td><td>Renewal risk after 30 years</td><td>Legal scrutiny if Thai shareholders are nominees</td></tr>
          <tr><td><strong>Best for</strong></td><td>Residential use, long-term living</td><td>Commercial land, large investments, businesses on the land</td></tr>
        </tbody>
      </table>

      <p>For most foreigners buying residential land in Pai to build a home, a <strong>registered 30-year leasehold is the simpler, cleaner, and lower-maintenance option</strong>. The Thai company route is more commonly used for commercial properties or large-scale investments where freehold ownership materially changes the economics.</p>

      <h2 id="what-to-check">Before You Sign — The Checklist</h2>

      <ul>
        <li>The lease is in Thai (required for Land Office registration). Get a full English translation reviewed before signing.</li>
        <li>The title deed has been independently verified at the Land Office — no encumbrances, correct owner, correct area</li>
        <li>The renewal clause is present, explicit, and specifies the conditions</li>
        <li>The right-to-build clause is present</li>
        <li>The subletting/transfer clause reflects what you actually want</li>
        <li>The end-of-lease building disposition is agreed</li>
        <li>The heirs clause is included if relevant</li>
        <li>You have met the landowner in person — relationship matters</li>
        <li>A Thai-qualified lawyer has reviewed the document (not optional for significant sums)</li>
        <li>You have a notarised copy of the registered lease and annotated title deed</li>
      </ul>

      <h2 id="common-mistakes">Common Mistakes That Create Problems Later</h2>

      <h3>Signing before registration</h3>
      <p>We have seen buyers pay the full lease price, sign the contract, and then discover the landowner delays the Land Office registration. Never hand over the full purchase price before both parties are at the Land Office and the registration is completed. Use a staged payment: deposit at signing, balance at Land Office registration.</p>

      <h3>English-only lease documents</h3>
      <p>A lease written only in English is not registerable at the Thai Land Office. Any English document must have an official Thai version that the Land Office will actually annotate. If your "lawyer" gives you an English-only document, they either don't understand Thai property law or are cutting corners. Insist on a full Thai-language lease with an accompanying English translation for your own reference.</p>

      <h3>No right-to-build clause</h3>
      <p>Under Thai law, a lease gives you the right to use and enjoy the land — but does not automatically grant the right to construct permanent structures. Without an explicit clause in the lease, any building you put on the land could be claimed by the landowner at the end of the term with no compensation. This is one of the most common omissions in hastily drafted leases in tourist areas.</p>

      <h3>Generic renewal language</h3>
      <p>"The parties may agree to extend the lease" is not a renewal clause. It is meaningless — it just says two people can agree to agree. A real renewal clause says: "The lessor irrevocably agrees to renew this lease for one further term of 30 years on the same terms, upon written request from the lessee no later than 90 days before expiry." Specific, unilateral, and unconditional.</p>

      <!-- FAQ -->
      <div class="faq-block">
        <p class="eyebrow" style="margin-bottom:12px">Common Questions</p>
        <h2 style="margin-top:0;padding-top:0;border-top:none">Thai Lease Agreement FAQ</h2>
        <?php foreach ($faqs as $faq): ?>
        <div class="faq-item">
          <div class="faq-q"><?= htmlspecialchars($faq['q']) ?></div>
          <div class="faq-answer"><?= htmlspecialchars($faq['a']) ?></div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Related guides -->
      <div class="related-grid">
        <p class="eyebrow" style="margin-bottom:0">Keep reading</p>
        <a href="<?= lang_url('/guide/buying-land-thailand') ?>" class="related-link">
          <span class="related-link-title">Buying Land in Thailand as a Foreigner — Complete Guide</span>
          <span class="related-link-arrow">→</span>
        </a>
        <a href="<?= lang_url('/blog/chanote-vs-nor-sor-3-gor') ?>" class="related-link">
          <span class="related-link-title">Chanote vs Nor Sor 3 Gor — Which Title Deed to Buy</span>
          <span class="related-link-arrow">→</span>
        </a>
        <a href="<?= lang_url('/blog/how-foreigners-buy-land-pai') ?>" class="related-link">
          <span class="related-link-title">How Foreigners Buy Land in Pai — Step-by-Step</span>
          <span class="related-link-arrow">→</span>
        </a>
        <a href="<?= lang_url('/land') ?>" class="related-link">
          <span class="related-link-title">Browse Current Land Listings in Pai</span>
          <span class="related-link-arrow">→</span>
        </a>
      </div>

    </article>

    <aside>
      <div class="guide-toc">
        <h4>Contents</h4>
        <ol>
          <li><a href="#legal-basis">Legal basis</a></li>
          <li><a href="#renewal">Renewal clauses</a></li>
          <li><a href="#essential-clauses">Essential clauses</a></li>
          <li><a href="#registration">Registration process</a></li>
          <li><a href="#lease-vs-company">Lease vs Thai company</a></li>
          <li><a href="#what-to-check">Before you sign</a></li>
          <li><a href="#common-mistakes">Common mistakes</a></li>
        </ol>
      </div>
      <div class="guide-cta">
        <p>Have questions about your specific lease situation?</p>
        <a href="<?= wa_link('Hi, I\'ve read your lease guide and have some specific questions about a Thai lease agreement.') ?>" class="btn btn-wa" target="_blank" rel="noopener" style="width:100%;justify-content:center">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
          Ask on WhatsApp
        </a>
      </div>
    </aside>

  </div>
</div>

<?php cta_section(t('guide.cta_h'), t('guide.cta_sub')); ?>
<?php footer(); wa_sticky(); ?>
</body></html>
