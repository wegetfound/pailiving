<?php
require_once __DIR__ . '/../src/lib/config.php';
require_once __DIR__ . '/../src/lib/i18n.php';
require_once __DIR__ . '/../src/lib/seo.php';
require_once __DIR__ . '/../src/components/layout.php';

$slug  = 'relocating-to-pai';
$title = 'Relocating to Pai, Thailand: Visas, Daily Life, and What to Expect';
$desc  = 'An honest guide to life in Pai after you move — long-term visas, healthcare, schools, internet, community, isolation arc, and the questions most people don\'t ask until they\'re already here.';
$date  = '2026-02-10';

$breadcrumbs = [
    ['name' => t('guide.breadcrumb_home'),  'url' => lang_abs_url('/')],
    ['name' => t('guide.breadcrumb_guide'), 'url' => lang_abs_url('/guide/buying-land-thailand')],
    ['name' => $title,                      'url' => lang_abs_url('/guide/' . $slug)],
];

$faqs = [
    [
        'q' => 'What visa do I need to live in Pai long-term?',
        'a' => 'Most long-term foreign residents use one of: Thailand Elite visa (5–20 year multiple-entry, ฿600,000–฿2,000,000), a retirement visa (Non-OA/OX, requires proof of ฿800,000 in a Thai bank or ฿65,000/month income, for those 50+), a business/investment visa (Non-B with work permit or Board of Investment), or a digital nomad/LTR visa (Long-Term Resident visa, requires income documentation). The Thailand Elite is simplest for most buyers. Tourist visas extended repeatedly are technically compliant but attract increasing scrutiny.',
    ],
    [
        'q' => 'Is there good internet in Pai?',
        'a' => 'In town and on properties within 3–5 km of Pai, 4G/LTE coverage from AIS or DTAC is usually reliable enough for video calls and remote work (20–50 Mbps typical). True broadband fibre exists in some in-town locations. Remote hillside properties may have weak 4G — always test signal at the property before committing. Starlink is available in Thailand (residential plan, ฿2,500–฿3,000/month) and is increasingly popular on remote plots with no ground-signal coverage.',
    ],
    [
        'q' => 'Is there a school in Pai for foreign children?',
        'a' => 'Pai has no international school. Thai state schools are available and some are good — with Thai language as medium of instruction. A small number of home-schooling families operate in the area. Most foreign families with school-age children either home-school, use online schooling programs, or accept that Pai is a lifestyle appropriate for young children or those past compulsory school age. Chiang Mai (3.5 hours) has numerous international schools.',
    ],
    [
        'q' => 'What is healthcare like in Pai?',
        'a' => 'Pai District Hospital provides basic government healthcare and is staffed by rotating doctors from the province. It handles emergencies adequately and common conditions well. For serious illness, surgery, specialist care, or anything complex — Chiang Mai (Maharaj Nakorn or Bangkok Hospital Chiang Mai) is 3.5 hours away. All serious expat residents carry health insurance and have a plan for Chiang Mai medical evacuation. Dental care in Pai is acceptable for routine work.',
    ],
    [
        'q' => 'What is the community like in Pai?',
        'a' => 'Pai has a permanent expat and long-term visitor community of several hundred people. The community skews toward artists, digital nomads, wellness practitioners, and people who have left urban careers deliberately. It is warm but small — everyone knows everyone quickly. Social life revolves around a handful of restaurants, weekly markets, and ad hoc gatherings. There is no expat club, no embassy representation, no corporate social structure. What you build socially is what you make happen.',
    ],
];

doc_head([
    'title'       => $title . ' | Pai Land Solutions',
    'description' => $desc,
    'url'         => lang_abs_url('/guide/' . $slug),
    'type'        => 'article',
    'extra_head'  => schema_breadcrumb($breadcrumbs)
                   . schema_article([
                         'title'       => $title,
                         'description' => $desc,
                         'image'       => SITE_URL . '/assets/og-default.jpg',
                         'url'         => lang_abs_url('/guide/' . $slug),
                         'date'        => $date,
                         'modified'    => $date,
                         'author'      => [
                             '@type'    => 'Person',
                             '@id'      => SITE_URL . '/about/#person-founder',
                             'name'     => 'Ying Goldsmith',
                             'jobTitle' => 'Thai Land Specialist',
                             'url'      => SITE_URL . '/about/',
                         ],
                     ])
                   . schema_faq($faqs)
                   . schema_speakable([lang_abs_url('/guide/' . $slug)]),
]);
nav('guide');
?>
<style>
.guide-hero { background: var(--forest-dark); color: var(--white); padding: 72px 0 56px; }
.guide-hero h1 { font-family: 'Cormorant Garamond', serif; font-size: clamp(1.8rem, 4vw, 3rem); font-weight: 300; line-height: 1.15; max-width: 760px; margin-bottom: 20px; }
.guide-hero-meta { display: flex; gap: 20px; flex-wrap: wrap; font-size: 0.75rem; color: rgba(255,255,255,0.55); margin-top: 20px; }
.guide-layout { display: grid; grid-template-columns: 1fr 280px; gap: 64px; align-items: start; padding: 64px 0 96px; }
@media (max-width: 900px) { .guide-layout { grid-template-columns: 1fr; } .guide-toc { display: none; } }
@media (max-width: 640px) { .guide-hero { padding: 40px 0 36px; } .guide-layout { padding: 36px 0 56px; } }
.guide-content h2 { font-family: 'Cormorant Garamond', serif; font-size: 1.75rem; font-weight: 400; margin: 48px 0 16px; padding-top: 16px; border-top: 1px solid var(--border); color: var(--text); }
.guide-content h2:first-child { margin-top: 0; border-top: none; padding-top: 0; }
.guide-content h3 { font-size: 1.0625rem; font-weight: 700; margin: 28px 0 10px; color: var(--text); }
.guide-content p { line-height: 1.85; font-size: 1rem; color: var(--text-mid); margin-bottom: 16px; }
.guide-content ul { list-style: none; margin: 0 0 20px; display: flex; flex-direction: column; gap: 8px; }
.guide-content ul li { padding-left: 24px; position: relative; line-height: 1.7; color: var(--text-mid); }
.guide-content ul li::before { content: '→'; position: absolute; left: 0; color: var(--forest); font-weight: 700; }
.guide-content ol { padding-left: 20px; margin: 0 0 20px; display: flex; flex-direction: column; gap: 8px; }
.guide-content ol li { line-height: 1.7; color: var(--text-mid); }
.guide-content strong { color: var(--text); font-weight: 700; }
.guide-content a { color: var(--forest); text-decoration: underline; text-underline-offset: 3px; }
.callout { background: var(--cream); border-left: 3px solid var(--gold); padding: 20px 24px; margin: 28px 0; border-radius: 0 4px 4px 0; }
.callout-title { font-size: 0.7rem; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; color: var(--earth); margin-bottom: 8px; }
.callout p { margin: 0; font-size: 0.9375rem; line-height: 1.75; color: var(--text-mid); }
.visa-table { width: 100%; border-collapse: collapse; margin: 24px 0; font-size: 0.9rem; }
.visa-table th { background: var(--forest-dark); color: var(--white); padding: 10px 14px; text-align: left; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; }
.visa-table td { padding: 10px 14px; border-bottom: 1px solid var(--border); color: var(--text-mid); vertical-align: top; }
.visa-table tr:last-child td { border-bottom: none; }
.guide-toc { position: sticky; top: 32px; background: var(--cream); border-radius: 8px; padding: 24px; }
.guide-toc-title { font-size: 0.7rem; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; color: var(--earth); margin-bottom: 16px; }
.guide-toc ol { padding-left: 18px; display: flex; flex-direction: column; gap: 10px; margin: 0; }
.guide-toc ol li { font-size: 0.875rem; line-height: 1.5; }
.guide-toc ol li a { color: var(--forest); text-decoration: none; font-weight: 500; }
.guide-toc ol li a:hover { text-decoration: underline; }
.guide-cta { background: var(--forest-dark); color: var(--white); border-radius: 8px; padding: 32px; margin-top: 48px; }
.guide-cta h3 { font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; font-weight: 300; margin: 0 0 12px; }
.guide-cta p { margin: 0 0 20px; font-size: 0.9375rem; line-height: 1.7; color: rgba(255,255,255,0.75); }
.faq-block { margin-top: 8px; }
.faq-item { border-bottom: 1px solid var(--border); padding: 20px 0; }
.faq-item:last-child { border-bottom: none; }
.faq-q { font-weight: 700; color: var(--text); margin-bottom: 8px; line-height: 1.5; }
.faq-a { color: var(--text-mid); line-height: 1.8; font-size: 0.9375rem; margin: 0; }
.related-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 16px; }
@media (max-width: 640px) { .related-grid { grid-template-columns: 1fr; } }
.related-link { background: var(--cream); border-radius: 6px; padding: 16px 18px; text-decoration: none; color: var(--text); font-size: 0.875rem; font-weight: 600; line-height: 1.4; }
.related-link:hover { background: var(--border); }
.related-link span { display: block; font-weight: 400; color: var(--text-mid); font-size: 0.8125rem; margin-top: 4px; }
.reality-block { background: var(--cream); border-radius: 8px; padding: 24px 28px; margin: 24px 0; }
.reality-block h4 { font-size: 0.875rem; font-weight: 700; color: var(--text); margin: 0 0 12px; }
.reality-block p { margin: 0; font-size: 0.9375rem; line-height: 1.75; color: var(--text-mid); }
</style>

<div class="guide-hero">
  <div class="container">
    <nav aria-label="Breadcrumb" style="display:flex;gap:8px;font-size:0.75rem;color:rgba(255,255,255,0.5);margin-bottom:24px;flex-wrap:wrap">
      <a href="<?= lang_url('/') ?>" style="color:rgba(255,255,255,0.5)"><?= htmlspecialchars(t('guide.breadcrumb_home')) ?></a><span>/</span>
      <a href="<?= lang_url('/guide/buying-land-thailand') ?>" style="color:rgba(255,255,255,0.5)"><?= htmlspecialchars(t('guide.breadcrumb_guide')) ?></a><span>/</span>
      <span style="color:rgba(255,255,255,0.8)"><?= htmlspecialchars($title) ?></span>
    </nav>
    <p class="eyebrow" style="color:var(--gold);margin-bottom:16px">Relocation Guide</p>
    <h1><?= htmlspecialchars($title) ?></h1>
    <p style="font-size:1.0625rem;line-height:1.75;color:rgba(255,255,255,0.75);max-width:640px;margin:0"><?= htmlspecialchars($desc) ?></p>
    <div class="guide-hero-meta">
      <span>📅 Updated <?= htmlspecialchars(date('F Y', strtotime($date))) ?></span>
      <span>⏱ 13 min read</span>
      <span>📍 Pai, Mae Hong Son</span>
    </div>
  </div>
</div>

<div class="container">
  <div class="guide-layout">

    <div class="guide-content" id="guide-top">

      <h2 id="why-pai">Who Moves to Pai and Why</h2>
      <p>Pai is not for everyone. It's a 3.5-hour mountain drive from Chiang Mai on a road with 762 curves. There is one hospital, no international school, variable internet in remote areas, and a town so small that within three months you will know most of the long-term expat population by face. The nearest international airport is three hours away. Serious medical treatment requires a journey.</p>
      <p>The people who move here and stay are a specific type: people who made a deliberate trade. They traded proximity to infrastructure for natural environment, quiet, and land they couldn't afford anywhere else. They traded urban career networks for a smaller, more intentional community. They traded urban convenience for the time and space to build something — a home, a practice, a creative life — that cities never gave them room for.</p>
      <p>We moved here for exactly these reasons, and we're still here. But we'd rather you understand the trade before you make it than discover it wasn't what you wanted after you've signed a lease and started building.</p>

      <div class="callout">
        <div class="callout-title">Also See</div>
        <p>For the step-by-step logistics of the move itself — visas to apply for, the move timeline, finding housing, banking — see our <a href="<?= lang_url('/guide/moving-to-pai-thailand') ?>" style="color:var(--forest)">Moving to Pai, Thailand guide</a>. This guide covers what life is actually like once you're here.</p>
      </div>

      <h2 id="visas">Long-Term Visas for Pai Residents</h2>
      <p>Staying in Thailand long-term requires a visa that permits extended residence. The most relevant options for people buying land and settling in Pai:</p>

      <table class="visa-table">
        <thead>
          <tr><th>Visa Type</th><th>Who It Suits</th><th>Key Requirement</th><th>Stay</th></tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>Thailand Elite</strong></td>
            <td>Any foreigner with upfront capital</td>
            <td>One-time fee ฿600k–฿2M (5–20 yr)</td>
            <td>Multiple-entry, 1-yr stays renewed annually</td>
          </tr>
          <tr>
            <td><strong>Retirement (Non-OA)</strong></td>
            <td>Age 50+</td>
            <td>฿800k in Thai bank or ฿65k/month income</td>
            <td>1-year renewable, multiple entry</td>
          </tr>
          <tr>
            <td><strong>LTR (Long-Term Resident)</strong></td>
            <td>High earners, retirees, digital nomads</td>
            <td>Income ฿80k+/month or ฿750k assets</td>
            <td>10-year, multiple entry</td>
          </tr>
          <tr>
            <td><strong>Non-B + Work Permit</strong></td>
            <td>Those running a Thai business</td>
            <td>BOI approval or Thai company with staff</td>
            <td>1-year renewable</td>
          </tr>
          <tr>
            <td><strong>Marriage/Family visa</strong></td>
            <td>Foreign national with Thai spouse</td>
            <td>Registered marriage, income proof</td>
            <td>1-year renewable</td>
          </tr>
        </tbody>
      </table>

      <p>Chiang Mai Immigration handles visa extensions and 90-day reporting for Pai residents. The office is in Chiang Mai (3.5 hr drive). For anything requiring frequent trips — annual Non-OA renewals with bank letter requirements — budget time and transport costs. Many residents use a visa agent in Chiang Mai (฿3,000–฿5,000/year) to handle documentation.</p>
      <p>For buying land: visa type does not affect your ability to sign a 30-year lease. Any legally present foreigner can hold a registered lease. Your lease is not tied to your visa status — the lease survives even if you leave Thailand temporarily.</p>

      <h2 id="daily-life">Daily Life in Pai</h2>
      <p>What does a day in Pai actually look like? The rhythm is slower than anywhere most expats have lived before.</p>

      <h3>Food and Markets</h3>
      <p>Pai has a permanent walking street market (Thursday–Sunday evening) and a daily morning market near the bus station. Fresh produce, local Thai food, and imported goods from Chiang Mai are all available. The daily market provides excellent local vegetables, herbs, and protein at Thai prices (a full bag of vegetables for ฿100–฿200). Speciality Western imports — cheese, decent wine, specific grains — require a Chiang Mai run or online order.</p>
      <p>Restaurants in Pai are diverse for a town its size: Thai, Mexican, Israeli, Japanese, and several excellent fusion places run by long-term foreign residents. Eating out is inexpensive by any standard — ฿60–฿120 for a local meal, ฿150–฿280 for foreign cuisine restaurants.</p>

      <h3>Transport</h3>
      <p>A motorbike or car is essential outside of walking distance from town. The road from Chiang Mai (Rte 1095) is scenic but demanding — 3–4 hour drive in a car, 4+ hours by the regular minibus service. There is no train. Small aircraft occasionally operate from the small Pai airstrip but scheduled service has been unreliable. Most people living rurally own a 4WD vehicle and a motorbike.</p>
      <p>Within Pai, motorbike or bicycle is the dominant transport. Many land plots are reachable on dirt roads requiring a high-clearance vehicle in the rainy season. This is not inconvenient for people who enjoy the terrain — it becomes relevant when considering what you're building and who can reach it.</p>

      <h3>Banking and Money</h3>
      <p>Pai has two ATMs (Bangkok Bank and Krung Thai). Foreign card fees apply. Opening a Thai bank account requires a Non-Tourist visa and address proof — most expats open their account in Chiang Mai, then use online banking. Wise transfers work well for moving money internationally. Cash economy remains dominant in Pai for local transactions.</p>

      <h2 id="healthcare">Healthcare</h2>
      <p>Pai District Hospital is the public facility: government-staffed, inexpensive, handles routine and emergency care. Rotating doctors from Chiang Mai bring new faces regularly. Care is competent for primary healthcare, fractures, infections, and minor emergency stabilisation. The hospital does not have ICU capacity, specialist surgery, or advanced diagnostics.</p>
      <p>There are two or three private clinics in town for faster access to general practitioners and minor procedures. These charge Thai private rates — inexpensive by international standards.</p>

      <h3>The Medical Reality</h3>
      <p>Anyone living in Pai long-term should have a clear plan for Chiang Mai medical care and carry travel/health insurance that covers medical evacuation. Bangkok Hospital Chiang Mai and Maharaj Nakorn Chiang Mai Hospital are the go-to facilities for anything serious — 3.5 hours away. This is fine for planned procedures; it requires advance thinking for emergencies.</p>
      <p>Dengue fever (seasonal), gastrointestinal infections, and motorbike injuries are the most common reasons expats need medical care in Pai. None of these are unique to Pai, but they're part of the rural tropical reality.</p>

      <h2 id="internet">Internet and Connectivity</h2>
      <p>Pai town has acceptable internet by Thai rural standards — AIS and DTAC 4G reaches most of the valley with 20–50 Mbps typical. True fibre broadband exists at a handful of locations. Remote hillside plots may be outside 4G coverage.</p>
      <p><strong>Starlink</strong> (residential plan: ฿2,500–฿3,000/month equipment lease + service) has changed the calculation for remote properties. A Starlink dish works reliably on any plot with clear sky view and provides 50–200 Mbps regardless of ground infrastructure. If you're buying a hillside plot, Starlink is worth including in your infrastructure budget as a baseline assumption.</p>

      <h2 id="community">Community and Social Life</h2>
      <p>The Pai expat community is close-knit by necessity. Estimates put permanent foreign residents at 300–600, with a larger population of long-stay visitors cycling through. The community has no formal structure — there is no expat club, no official meeting point. Connection happens at markets, restaurants, yoga studios, and through informal introductions.</p>
      <p>The community is remarkably skilled: you will meet experienced builders, doctors living simply by choice, professional musicians, farmers, developers, artists, and people who left impressive careers to try something quieter. This makes it easy to find good advice on almost anything practical — if you ask and engage.</p>
      <p>Social connection requires active effort. Pai is not a place where community happens to you. People who arrive expecting an automatic social life because there's a community of expats here often find it harder than expected. People who invest in relationships — sharing skills, joining things, being present at local events — find it rewarding within weeks.</p>

      <h2 id="isolation-arc">The Isolation Arc</h2>
      <p>Almost everyone who moves to Pai goes through a version of the same experience. It has a fairly predictable arc:</p>
      <ol>
        <li><strong>Honeymoon (months 1–3):</strong> Everything is beautiful, peaceful, and exactly right. The pace is perfect, the food is amazing, the community is warm.</li>
        <li><strong>Reality set (months 3–9):</strong> The distance from family and old friends becomes tangible. The limited medical and educational infrastructure is no longer theoretical. Some things you expected to do here — career path, creative project — require more structure or resources than Pai provides.</li>
        <li><strong>Equilibrium (year 1+):</strong> People who stay long-term have found their version of what Pai provides and accepted what it doesn't. They have built a routine that uses the environment's strengths: land, nature, time, community — and have made peace with its limits.</li>
      </ol>
      <p>We're not saying this to discourage you. We went through all of this, and we stayed. But if you arrive expecting paradise without friction, the friction will hit you hard. If you arrive knowing the trade, you'll be better prepared to navigate year one.</p>

      <div class="callout">
        <div class="callout-title">Our Observation</div>
        <p>The people who leave Pai within 12 months almost always cite one of three things: medical anxiety about being far from facilities, the isolation from family proving harder than expected, or the work situation not functioning (remote work limitations, or expecting to start a business that needed more infrastructure than Pai has). All three are addressable with planning. None are surprises if you've done honest preparation.</p>
      </div>

      <h2 id="the-land-question">The Land Question</h2>
      <p>Many people arrive in Pai renting, experience the place, and then face the land question: do I lease land and build here? This is not a small decision. A 30-year lease plus home construction is a ฿1.5–฿3M+ commitment in a remote location. It makes sense if:</p>
      <ul>
        <li>You've spent at least one full year in Pai across all seasons, including the dry season (which many people find harder than the romantic rainy season)</li>
        <li>Your income is stable and doesn't require proximity to urban infrastructure</li>
        <li>You have clarity on the medical, schooling, and visa situation for your household</li>
        <li>You understand that the lease is not equivalent to ownership — resale is possible but to a limited market</li>
        <li>You want to build here specifically, not just somewhere rural</li>
      </ul>
      <p>If all of those apply: Pai land is genuinely excellent value for what it provides — space, nature, community, and a quality of life that costs a fraction of what equivalent space would cost anywhere in the world with similar attributes.</p>

      <h2 id="faq">Frequently Asked Questions</h2>
      <div class="faq-block">
        <?php foreach ($faqs as $faq): ?>
        <div class="faq-item">
          <p class="faq-q"><?= htmlspecialchars($faq['q']) ?></p>
          <p class="faq-a"><?= htmlspecialchars($faq['a']) ?></p>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="guide-cta">
        <h3>Thinking About Relocating to Pai?</h3>
        <p>We've been here long enough to give you an honest answer to most questions about what relocation actually looks like — not the tourism brochure version. Message us and ask what you're actually wondering about.</p>
        <a href="<?= wa_link('Hi, I\'m considering relocating to Pai and have some questions about what life is like there.') ?>" class="btn btn-wa" target="_blank" rel="noopener" style="margin-right:12px">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" style="flex-shrink:0"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
          Ask Us About Life in Pai
        </a>
        <a href="<?= lang_url('/land') ?>" class="btn btn-outline" style="border-color:rgba(255,255,255,0.3);color:var(--white)">View Available Land</a>
      </div>

      <div style="margin-top:48px;padding-top:40px;border-top:1px solid var(--border)">
        <p style="font-size:0.75rem;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:var(--earth);margin-bottom:16px">Related Guides</p>
        <div class="related-grid">
          <a href="<?= lang_url('/guide/moving-to-pai-thailand') ?>" class="related-link">Moving to Pai: Step-by-Step <span>Visas, housing, utilities, banking</span></a>
          <a href="<?= lang_url('/guide/cost-of-living-pai-thailand') ?>" class="related-link">Cost of Living in Pai <span>Monthly budgets with real baht figures</span></a>
          <a href="<?= lang_url('/guide/buying-land-thailand') ?>" class="related-link">Buying Land as a Foreigner <span>Lease structures, legal options, Land Office</span></a>
          <a href="<?= lang_url('/blog/relocating-pai-2025') ?>" class="related-link">Relocating to Pai 2026 <span>What the internet gets wrong about Pai</span></a>
        </div>
      </div>

    </div>

    <aside class="guide-toc">
      <p class="guide-toc-title">Contents</p>
      <ol>
        <li><a href="#why-pai">Who Moves Here</a></li>
        <li><a href="#visas">Long-Term Visas</a></li>
        <li><a href="#daily-life">Daily Life</a></li>
        <li><a href="#healthcare">Healthcare</a></li>
        <li><a href="#internet">Internet</a></li>
        <li><a href="#community">Community</a></li>
        <li><a href="#isolation-arc">The Isolation Arc</a></li>
        <li><a href="#the-land-question">The Land Question</a></li>
        <li><a href="#faq">FAQ</a></li>
      </ol>
    </aside>

  </div>
</div>

<?php cta_section(t('guide.cta_h'), t('guide.cta_sub')); ?>
<?php footer(); wa_sticky(); ?>
</body></html>
