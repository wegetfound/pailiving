<?php
require_once __DIR__ . '/../src/lib/config.php';
require_once __DIR__ . '/../src/lib/i18n.php';
require_once __DIR__ . '/../src/lib/seo.php';
require_once __DIR__ . '/../src/components/layout.php';

$slug  = 'jungle-home-construction';
$title = 'Building in the Jungle: Construction Guide for Pai, Thailand';
$desc  = 'How to build a home on rural land in Pai that survives humidity, termites, and earthquakes. Construction methods, materials, costs, and the practical realities of building off-grid in Mae Hong Son province.';
$date  = '2026-02-01';

$breadcrumbs = [
    ['name' => t('guide.breadcrumb_home'),  'url' => lang_abs_url('/')],
    ['name' => t('guide.breadcrumb_guide'), 'url' => lang_abs_url('/guide/buying-land-thailand')],
    ['name' => $title,                      'url' => lang_abs_url('/guide/' . $slug)],
];

$faqs = [
    [
        'q' => 'Do I need a building permit to build on leased land in Pai?',
        'a' => 'Structures under 150 m² on rural agricultural land (outside municipality boundaries) generally do not require a formal building permit under the Building Control Act. Structures within Pai municipality or over 150 m² require approval from the local authority (อบต. or municipality). Always confirm with the local office before building.',
    ],
    [
        'q' => 'How long does it take to build a basic home in Pai?',
        'a' => 'A simple 60–80 m² timber home on piers takes 3–5 months with a local crew. Concrete construction of the same size takes 5–8 months. Add 2–4 months for access road preparation and land clearing if required. Build during the dry season (November–April) where possible — rainy season slows work significantly.',
    ],
    [
        'q' => 'Are there building contractors in Pai?',
        'a' => 'Yes — Pai has several local contractors experienced with both Thai-style timber construction and concrete builds. Quality varies significantly. For anything beyond a basic shelter, we recommend engaging a Chiang Mai-based contractor with rural build experience, or a local project manager who can oversee day labour.',
    ],
    [
        'q' => 'How much does it cost to build a home in Pai?',
        'a' => 'Basic timber construction starts at ฿8,000–฿12,000 per m². Mid-range timber or mixed construction runs ฿15,000–฿25,000 per m². High-quality concrete or contemporary design: ฿30,000–฿50,000+ per m². A liveable 60 m² home can be built for ฿500,000–฿900,000 at the mid-range. Off-grid infrastructure (solar, water, septic) adds ฿150,000–฿300,000.',
    ],
    [
        'q' => 'Is it safe to build on a hillside in Pai?',
        'a' => 'Yes, with proper engineering. Pai sits in a seismically active zone — the 2014 Mae Lao earthquake (magnitude 6.3, felt strongly in Pai) is a reminder. Hillside builds require adequate slope stability assessment, appropriate foundation design for the soil type, and structural detailing for seismic loads. Pier foundations set into bedrock or compacted fill perform well.',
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
.build-table { width: 100%; border-collapse: collapse; margin: 24px 0; font-size: 0.9rem; }
.build-table th { background: var(--forest-dark); color: var(--white); padding: 10px 14px; text-align: left; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; }
.build-table td { padding: 10px 14px; border-bottom: 1px solid var(--border); color: var(--text-mid); vertical-align: top; }
.build-table tr:last-child td { border-bottom: none; }
.build-table .good { color: #2e7d32; font-weight: 700; }
.build-table .warn { color: #e65100; font-weight: 700; }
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
.material-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin: 24px 0; }
@media (max-width: 640px) { .material-grid { grid-template-columns: 1fr; } }
.material-card { background: var(--cream); border-radius: 6px; padding: 18px 20px; }
.material-card h4 { font-size: 0.875rem; font-weight: 700; margin: 0 0 8px; color: var(--text); }
.material-card p { margin: 0; font-size: 0.875rem; line-height: 1.6; color: var(--text-mid); }
</style>

<div class="guide-hero">
  <div class="container">
    <nav aria-label="Breadcrumb" style="display:flex;gap:8px;font-size:0.75rem;color:rgba(255,255,255,0.5);margin-bottom:24px;flex-wrap:wrap">
      <a href="<?= lang_url('/') ?>" style="color:rgba(255,255,255,0.5)"><?= htmlspecialchars(t('guide.breadcrumb_home')) ?></a><span>/</span>
      <a href="<?= lang_url('/guide/buying-land-thailand') ?>" style="color:rgba(255,255,255,0.5)"><?= htmlspecialchars(t('guide.breadcrumb_guide')) ?></a><span>/</span>
      <span style="color:rgba(255,255,255,0.8)"><?= htmlspecialchars($title) ?></span>
    </nav>
    <p class="eyebrow" style="color:var(--gold);margin-bottom:16px">Off-Grid Living Guide</p>
    <h1><?= htmlspecialchars($title) ?></h1>
    <p style="font-size:1.0625rem;line-height:1.75;color:rgba(255,255,255,0.75);max-width:640px;margin:0"><?= htmlspecialchars($desc) ?></p>
    <div class="guide-hero-meta">
      <span>📅 Updated <?= htmlspecialchars(date('F Y', strtotime($date))) ?></span>
      <span>⏱ 14 min read</span>
      <span>📍 Pai, Mae Hong Son</span>
    </div>
  </div>
</div>

<div class="container">
  <div class="guide-layout">

    <div class="guide-content" id="guide-top">

      <h2 id="the-challenge">The Challenge of Building in Pai</h2>
      <p>Building in Pai's hills is not like building in Bangkok or Chiang Mai. The environment is actively hostile to cheap construction: 90%+ relative humidity for five months of the year, sub-tropical heat, 1,400 mm of annual rainfall, termites in every piece of untreated timber, and seismic activity in a geologically young mountain province. What survives has been designed to survive it. What hasn't been thought through carefully ends up being rebuilt in 10 years.</p>
      <p>The good news: people have been building durable homes in these mountains for a very long time, and local knowledge about what works — high floors, steep roofs, specific timber species, ventilation strategies — is genuinely available if you know who to ask. The bad news: the influx of foreign buyers has brought with it a wave of "Instagram aesthetic" builds that look beautiful in the first year and are mouldy, termite-eaten, or structurally compromised within five.</p>
      <p>This guide is about building correctly for the environment. It covers the main construction methods, materials to use and avoid, the specific threats to address, and how to engage local contractors.</p>

      <h2 id="climate-challenges">What the Climate Does to Buildings</h2>
      <p>Understanding Pai's climate-driven degradation patterns is the starting point for any sensible building design.</p>

      <h3>Humidity and Moisture</h3>
      <p>From June to October, outdoor relative humidity regularly hits 90–98%. Moisture penetrates into walls, floors, and roof structures. Untreated timber swells and warps. Condensation forms on cold surfaces. Mould establishes within 48 hours on damp organic materials. The critical design response is ventilation: buildings must breathe. Sealed concrete boxes without cross-ventilation become moulds incubators in the wet season.</p>

      <h3>Termites</h3>
      <p>Northern Thailand has multiple subterranean and dry-wood termite species. Subterranean termites build mud tubes from the soil into timber framing and can hollow out structural members while leaving a thin intact surface. Any timber in direct ground contact without chemical or physical protection will be colonised. There is no "termite-resistant" zone in Pai — every build must address this.</p>

      <h3>Seismic Activity</h3>
      <p>Mae Hong Son province sits near the Sagaing fault system. Historically, the region has experienced moderate earthquakes (magnitude 5–6.5) every decade or so. Construction in Pai does not need to meet the standards of Tokyo, but it does need diagonal bracing in timber frames, adequate connection between structural members, and foundations that won't sink or shift during a seismic event.</p>

      <h3>Rainy Season Water</h3>
      <p>Roof overhangs, drainage design, and foundation height are critical. A house with inadequate roof overhang on a hillside in Pai will have water penetration at every window and door. Flat roofs are universally problematic. Valley and mountain plots must design drainage to prevent water from pooling against foundations or undercutting slopes.</p>

      <h2 id="construction-methods">Construction Methods</h2>

      <table class="build-table">
        <thead>
          <tr><th>Method</th><th>Humidity Resilience</th><th>Termite Risk</th><th>Seismic Performance</th><th>Cost/m²</th></tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>Elevated timber on piers</strong></td>
            <td class="good">Excellent (ventilated)</td>
            <td class="warn">High unless treated</td>
            <td class="good">Good (flexible)</td>
            <td>฿10,000–฿20,000</td>
          </tr>
          <tr>
            <td><strong>Reinforced concrete</strong></td>
            <td class="warn">Moderate (seals moisture in)</td>
            <td class="good">Low</td>
            <td class="good">Good (if properly reinforced)</td>
            <td>฿20,000–฿35,000</td>
          </tr>
          <tr>
            <td><strong>Bamboo (treated)</strong></td>
            <td class="good">Good</td>
            <td class="warn">Moderate</td>
            <td class="good">Excellent (light, flexible)</td>
            <td>฿6,000–฿12,000</td>
          </tr>
          <tr>
            <td><strong>Interlocking brick (EPS)</strong></td>
            <td class="good">Good</td>
            <td class="good">Low</td>
            <td class="warn">Moderate</td>
            <td>฿15,000–฿25,000</td>
          </tr>
          <tr>
            <td><strong>Untreated tropical timber</strong></td>
            <td class="warn">Poor</td>
            <td class="warn">Very high</td>
            <td class="warn">Moderate</td>
            <td>฿8,000–฿15,000</td>
          </tr>
        </tbody>
      </table>

      <h3>Elevated Timber Construction</h3>
      <p>Traditional northern Thai construction elevates the building 1–2 metres above ground on concrete or treated timber piers. This solves multiple problems simultaneously: it keeps floor framing out of ground contact (no termite highway), provides ventilation under the floor, eliminates flood and water splash risk, and the flexibility of a timber frame performs well in minor seismic events.</p>
      <p>For foreign buyers building off-grid homes, this is the most commonly chosen method, and for good reason. A well-built elevated timber home on concrete piers, using pressure-treated structural timber and hardwood cladding, is durable, comfortable, and appropriate to the landscape.</p>
      <p><strong>Key requirements for success:</strong></p>
      <ul>
        <li>Concrete piers set 40–60 cm into stable ground or bedrock</li>
        <li>Steel base plates or termite caps at pier tops to prevent soil contact</li>
        <li>Structural timber pressure-treated with boron compound or CCA treatment</li>
        <li>Hardwood cladding from naturally durable species (teak, yang, or equivalent) — not pine or fast-grown plantation timber</li>
        <li>Large roof overhangs (60–90 cm minimum) to keep rain off walls</li>
      </ul>

      <h3>Reinforced Concrete</h3>
      <p>Concrete is attractive for its termite resistance and durability, but in Pai's climate it must be designed carefully. A concrete box without cross-ventilation is unliveable in the wet season — heat and humidity are trapped, surfaces sweat, mould grows on everything organic. Concrete walls also retain heat, making cooling more energy-intensive.</p>
      <p>Where concrete is used, ventilation must be actively designed in: louvred openings on the prevailing wind axis, vented eaves, ceiling fans in every room. Roof design matters more than wall material — a concrete structure under a badly detailed roof will have water ingress problems regardless of how thick the walls are.</p>

      <h3>Bamboo Construction</h3>
      <p>Properly processed and treated bamboo is an excellent material for Pai. It's locally available, rapidly renewable, naturally resistant to moisture compared to many timbers, and structurally strong relative to its weight. The critical step is treatment: raw bamboo must be cured and treated with borax solution (or similar) to resist insects and fungi. Untreated bamboo begins to degrade within 2–3 years in Pai's climate.</p>
      <p>Contemporary bamboo construction uses engineered bamboo (laminated bamboo board and structural bamboo poles) in a way that combines traditional material knowledge with modern jointing methods. Several skilled bamboo builders operate in the Pai region.</p>

      <h2 id="termites">Dealing with Termites</h2>
      <p>Termites are not a risk to be managed after the fact — prevention must be designed into the build from the start. Once subterranean termites establish a colony in timber framing, treatment is expensive, disruptive, and often only partially effective.</p>

      <h3>Prevention Strategies</h3>
      <ul>
        <li><strong>Physical barriers:</strong> Stainless steel mesh (Termi-Mesh type) installed in slab edges or under pier caps blocks termite ingress at the foundation level. Effective and permanent.</li>
        <li><strong>Chemical pre-treatment of soil:</strong> Applied before construction to the soil beneath and around foundations. Requires re-application every 5–7 years. Standard practice for concrete slab construction.</li>
        <li><strong>Treated timber:</strong> Structural timber vacuum-pressure impregnated with boron or copper azole compounds is resistant to termite attack for 25+ years. Specify this for all structural members; don't let contractors substitute untreated "cheaper" timber.</li>
        <li><strong>No wood-to-soil contact:</strong> Every piece of timber must be separated from the ground by metal or concrete. Even a temporary formwork offcut left against the foundation provides a termite bridge.</li>
        <li><strong>Regular inspection:</strong> Monthly inspection of pier caps and floor framing for mud tubes during the wet season. Termite activity is highest when soil moisture is high.</li>
      </ul>

      <div class="callout">
        <div class="callout-title">What to Specify</div>
        <p>When engaging a contractor, write "borate pressure-treated structural timber" and "physical termite barrier at all foundation penetrations" explicitly into the specification. Verbal agreements are forgotten. If a contractor says termite treatment isn't necessary, they are wrong — walk away.</p>
      </div>

      <h2 id="roofing">Roofing for Pai's Climate</h2>
      <p>The roof does more work than any other element of a building in northern Thailand. It sheds up to 1,600 mm of annual rain, protects against intense tropical sun, and in a well-designed home manages heat and ventilation.</p>

      <h3>What Works</h3>
      <ul>
        <li><strong>Corrugated zinc-aluminium alloy (Zincalume/Colorbond):</strong> Durable, widely available in Chiang Mai, handles thermal expansion well. Requires insulation underneath to prevent condensation drip and radiant heat transfer.</li>
        <li><strong>Corrugated clay tiles:</strong> Traditional in northern Thailand, excellent thermal mass, last generations. Heavier roof structure required. Not suitable on steep or complex hillside pitches without careful engineering.</li>
        <li><strong>Bituminous shingle (asphalt tile):</strong> Available but performs poorly in Pai's UV and heat. Lifespan is 10–15 years versus 30–50 for metal or tile. Not recommended.</li>
        <li><strong>Thatch (Lanna-style):</strong> Authentic, natural insulation, beautiful. Requires fire suppression planning, replacement every 3–5 years, and specialist installation. Viable for secondary structures; less practical as a primary roof.</li>
      </ul>

      <h3>Critical Details</h3>
      <ul>
        <li>Minimum roof pitch of 25–30 degrees for Pai's rainfall intensity</li>
        <li>Roof overhangs of at least 600 mm on all elevations — longer on the prevailing wind/rain elevation</li>
        <li>Insulation layer under metal roofing (foil-faced bubble wrap at minimum; rigid foam is better)</li>
        <li>Gutter design that handles heavy flow — Pai's downpours will overwhelm undersized gutters</li>
        <li>No roof valleys on complex forms if avoidable — valleys collect debris and leak</li>
      </ul>

      <h2 id="costs">Construction Cost Ranges</h2>
      <p>The following ranges apply to professional contractor-built homes in the Pai area in 2026. DIY or owner-builder approaches can reduce cost by 30–50% but add risk, time, and require the owner to be present throughout.</p>

      <table class="build-table">
        <thead>
          <tr><th>Build Type</th><th>Size</th><th>Total Cost Range</th><th>Notes</th></tr>
        </thead>
        <tbody>
          <tr>
            <td>Basic timber cabin, 1 bed</td>
            <td>40–50 m²</td>
            <td>฿400,000–฿650,000</td>
            <td>Simple finish; no AC; open-plan; local materials</td>
          </tr>
          <tr>
            <td>Mid-range timber home, 2 bed</td>
            <td>70–90 m²</td>
            <td>฿900,000–฿1,500,000</td>
            <td>Treated timber; quality finish; full kitchen and bathroom</td>
          </tr>
          <tr>
            <td>Concrete or mixed, 2–3 bed</td>
            <td>100–130 m²</td>
            <td>฿2,000,000–฿3,500,000</td>
            <td>Includes architectural design; fully fitted</td>
          </tr>
          <tr>
            <td>Add: off-grid infrastructure</td>
            <td>—</td>
            <td>฿150,000–฿350,000</td>
            <td>Solar, bore well, septic, water storage</td>
          </tr>
          <tr>
            <td>Add: access road (per 100 m)</td>
            <td>—</td>
            <td>฿30,000–฿80,000</td>
            <td>Gravel cut; higher for rock cutting or bridges</td>
          </tr>
          <tr>
            <td>Add: land clearing (per rai)</td>
            <td>—</td>
            <td>฿8,000–฿20,000</td>
            <td>Varies with vegetation density and slope</td>
          </tr>
        </tbody>
      </table>

      <h2 id="hiring-contractors">Working with Local Contractors</h2>
      <p>Finding a reliable contractor is the most important and most difficult part of building in Pai. The local construction economy operates on relationships and reputation — the best crews are booked by word-of-mouth and are busy during the dry season.</p>

      <h3>How to Find Good Contractors</h3>
      <ul>
        <li>Ask expats who completed builds 2–5 years ago — they can evaluate long-term performance and honest cost reporting</li>
        <li>Visit completed builds and ask for contractor references; look at detailing quality (corner joints, roof intersections, window reveals)</li>
        <li>Engage an independent site supervisor or project manager if you can't be on-site — a trusted intermediary who speaks Thai and understands construction standards is worth their fee several times over</li>
        <li>For larger builds, consider a Chiang Mai architect with Pai experience — design documentation prevents scope creep and contractor disputes</li>
      </ul>

      <h3>What to Specify in Writing</h3>
      <ul>
        <li>All timber grades and treatment specifications (borate or CCA pressure treatment)</li>
        <li>Foundation type and depth (concrete piers to specific dimensions, not "whatever is normal")</li>
        <li>Roof material, pitch, and overhang dimensions</li>
        <li>Termite treatment method and product</li>
        <li>Electrical and plumbing to PEA/PWA standards even for off-grid builds — insurance and resale require it</li>
        <li>Payment schedule tied to completion milestones, not calendar dates</li>
      </ul>

      <h2 id="permits">Permits and Legal Considerations</h2>
      <p>Rural construction in Thailand sits in a relatively permissive regulatory environment compared to most Western countries, but there are important boundaries.</p>
      <ul>
        <li>Structures under 150 m² on agricultural land outside municipal jurisdiction generally do not require a building permit (<strong>คำขอรับใบอนุญาตก่อสร้าง</strong>). Check with the local อบต. to confirm your parcel's status.</li>
        <li>Building within the <strong>Pai municipality</strong> area requires a permit regardless of size.</li>
        <li>Certain land categories (forest reserve, NP buffer zones) may prohibit permanent structures entirely — verify the land category of any parcel before purchasing a lease.</li>
        <li>Electrical installation connected to the PEA grid requires a licensed electrician. Off-grid systems can be self-installed but must not be connected to the grid without PEA authorisation.</li>
        <li>A building on leased land is generally owned by the lessee (builder) not the landowner, but this should be explicitly stated in the lease agreement to avoid future disputes.</li>
      </ul>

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
        <h3>Building on Land You're Buying?</h3>
        <p>We note construction history, existing structures, access road condition, and land clearing status on all listings. If you're evaluating a plot, we can introduce you to contractors we know and trust in the Pai area.</p>
        <a href="<?= wa_link('Hi, I have questions about building on land I\'m considering buying in Pai.') ?>" class="btn btn-wa" target="_blank" rel="noopener" style="margin-right:12px">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" style="flex-shrink:0"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
          Ask About Building in Pai
        </a>
        <a href="<?= lang_url('/land') ?>" class="btn btn-outline" style="border-color:rgba(255,255,255,0.3);color:var(--white)">View Available Land</a>
      </div>

      <div style="margin-top:48px;padding-top:40px;border-top:1px solid var(--border)">
        <p style="font-size:0.75rem;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:var(--earth);margin-bottom:16px">Related Guides</p>
        <div class="related-grid">
          <a href="<?= lang_url('/guide/off-grid-solar-thailand') ?>" class="related-link">Off-Grid Solar in Thailand <span>Sizing, costs, rainy-season planning</span></a>
          <a href="<?= lang_url('/guide/water-systems-pai') ?>" class="related-link">Water Systems in Pai <span>Springs, wells, dry-season planning</span></a>
          <a href="<?= lang_url('/guide/buying-land-thailand') ?>" class="related-link">Buying Land as a Foreigner <span>Lease structures, legal options, Land Office</span></a>
          <a href="<?= lang_url('/blog/true-cost-off-grid-pai-2025') ?>" class="related-link">True Cost of Going Off-Grid <span>Real installed costs for a 2-bedroom home</span></a>
        </div>
      </div>

    </div>

    <aside class="guide-toc">
      <p class="guide-toc-title">Contents</p>
      <ol>
        <li><a href="#the-challenge">The Challenge</a></li>
        <li><a href="#climate-challenges">Climate Threats</a></li>
        <li><a href="#construction-methods">Construction Methods</a></li>
        <li><a href="#termites">Termites</a></li>
        <li><a href="#roofing">Roofing</a></li>
        <li><a href="#costs">Cost Ranges</a></li>
        <li><a href="#hiring-contractors">Hiring Contractors</a></li>
        <li><a href="#permits">Permits &amp; Legal</a></li>
        <li><a href="#faq">FAQ</a></li>
      </ol>
    </aside>

  </div>
</div>

<?php cta_section(t('guide.cta_h'), t('guide.cta_sub')); ?>
<?php footer(); wa_sticky(); ?>
</body></html>
