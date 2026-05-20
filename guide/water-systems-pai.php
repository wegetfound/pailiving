<?php
require_once __DIR__ . '/../src/lib/config.php';
require_once __DIR__ . '/../src/lib/i18n.php';
require_once __DIR__ . '/../src/lib/seo.php';
require_once __DIR__ . '/../src/components/layout.php';

$slug  = 'water-systems-pai';
$title = 'Water Systems in Pai: Springs, Wells, and Dry-Season Planning';
$desc  = 'How to secure a reliable water supply on rural land in Pai, Thailand. Mountain springs, bore wells, rainwater collection, and municipal water — what works, what fails in the dry season, and due diligence questions to ask before you buy.';
$date  = '2026-01-20';

$breadcrumbs = [
    ['name' => t('guide.breadcrumb_home'),  'url' => lang_abs_url('/')],
    ['name' => t('guide.breadcrumb_guide'), 'url' => lang_abs_url('/guide/buying-land-thailand')],
    ['name' => $title,                      'url' => lang_abs_url('/guide/' . $slug)],
];

$faqs = [
    [
        'q' => 'Can I drill a bore well anywhere in Pai?',
        'a' => 'You can drill on privately owned or leased land without a permit in most rural Mae Hong Son locations, but success depends on local geology. Depths of 20–60 metres typically reach the water table in the Pai valley. Hill plots may require 80–120 metres. Always get a site assessment from a local driller before committing to a property.',
    ],
    [
        'q' => 'Do mountain springs in Pai run year-round?',
        'a' => 'Many do not. Springs fed by surface runoff dry up in March–May. Springs fed by deep aquifer recharge are more reliable but must be assessed across seasons. Always ask sellers about the driest month (April) performance, and ideally visit the property in March or April before purchase.',
    ],
    [
        'q' => 'How much does a bore well cost in Pai?',
        'a' => 'Drilling costs roughly ฿500–฿800 per metre in the Pai area. A 40-metre well costs ฿20,000–฿32,000 for drilling alone. Add a submersible pump (฿3,000–฿8,000), pressure tank, and installation: total system ฿30,000–฿50,000 for a shallow well, ฿60,000–฿120,000 for a deep well (80–120 m).',
    ],
    [
        'q' => 'Is municipal water available in rural Pai?',
        'a' => 'PAO (Provincial Administration Organisation) water pipes reach some villages within 5 km of Pai town. Coverage is expanding but remains unreliable in the dry season — pressure drops significantly from February–May as the distribution system is under-sized for peak demand. Rural plots beyond village boundaries typically have no municipal supply.',
    ],
    [
        'q' => 'How much water storage do I need off-grid in Pai?',
        'a' => 'A minimum of 5,000 litres storage (one or two IBC tanks) provides a comfortable buffer for a 2-person household during brief supply interruptions. For true dry-season resilience — especially for plots relying on springs — 10,000–20,000 litres of storage, fed by a reliable bore well or rainwater catchment, is a better target.',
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
.water-table { width: 100%; border-collapse: collapse; margin: 24px 0; font-size: 0.9rem; }
.water-table th { background: var(--forest-dark); color: var(--white); padding: 10px 14px; text-align: left; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; }
.water-table td { padding: 10px 14px; border-bottom: 1px solid var(--border); color: var(--text-mid); vertical-align: top; }
.water-table tr:last-child td { border-bottom: none; }
.water-table .good { color: #2e7d32; font-weight: 700; }
.water-table .warn { color: #e65100; font-weight: 700; }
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
.checklist { background: var(--cream); border-radius: 8px; padding: 24px 28px; margin: 24px 0; }
.checklist h4 { font-size: 0.7rem; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; color: var(--earth); margin: 0 0 16px; }
.checklist ul { margin: 0; }
.checklist ul li::before { content: '☐'; color: var(--forest); }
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
      <span>⏱ 12 min read</span>
      <span>📍 Pai, Mae Hong Son</span>
    </div>
  </div>
</div>

<div class="container">
  <div class="guide-layout">

    <div class="guide-content" id="guide-top">

      <h2 id="water-context">Water in Pai: The Seasonal Reality</h2>
      <p>Pai receives 1,200–1,600 mm of rainfall annually, almost all of it between June and October. From November through May the hills dry progressively, and by March–April the dry season is at its worst. Springs slow to trickles. Streams stop. Bore wells in shallow aquifers drop. Municipal water pressure in the outlying villages falls.</p>
      <p>For anyone buying land in Pai, water is the single most important due diligence item. A beautiful plot with no reliable dry-season water supply is not a habitable property. We've seen buyers lose significant money on land they couldn't actually live on because water assessment was skipped.</p>
      <p>This guide covers the four water source options available in Pai — mountain springs, bore wells, rainwater collection, and PAO municipal supply — with honest assessments of their reliability, cost, and suitability for different situations.</p>

      <h2 id="source-comparison">The Four Source Options Compared</h2>

      <table class="water-table">
        <thead>
          <tr><th>Source</th><th>Dry Season Reliability</th><th>Setup Cost</th><th>Best For</th></tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>Mountain spring</strong></td>
            <td class="warn">Variable — many fail Apr–May</td>
            <td>฿5,000–฿20,000 (pipe + tank)</td>
            <td>Properties where spring is confirmed year-round; always combine with storage</td>
          </tr>
          <tr>
            <td><strong>Bore well (deep)</strong></td>
            <td class="good">High — reaches stable aquifer</td>
            <td>฿60,000–฿120,000</td>
            <td>Primary source for serious off-grid living; most reliable option</td>
          </tr>
          <tr>
            <td><strong>Bore well (shallow)</strong></td>
            <td class="warn">Moderate — may drop in Apr–May</td>
            <td>฿30,000–฿50,000</td>
            <td>Supplement to other sources; not reliable as sole supply in dry season</td>
          </tr>
          <tr>
            <td><strong>Rainwater catchment</strong></td>
            <td class="warn">Zero in dry season</td>
            <td>฿15,000–฿40,000 (roof + tanks)</td>
            <td>Excellent supplement; reduces dry-season demand; not a standalone source</td>
          </tr>
          <tr>
            <td><strong>PAO municipal</strong></td>
            <td class="warn">Reduced pressure Feb–May</td>
            <td>฿2,000–฿5,000 connection fee</td>
            <td>Near-town plots only; always supplement with storage tanks</td>
          </tr>
        </tbody>
      </table>

      <h2 id="springs">Mountain Springs</h2>
      <p>Pai's hills channel groundwater into natural springs, many of which have been tapped by local villages and farmers for generations. A spring on or adjacent to a property can provide excellent water — gravity-fed, naturally filtered, free of electricity costs. But springs are not all equal.</p>

      <h3>Types of Springs in Pai</h3>
      <ul>
        <li><strong>Surface runoff springs</strong> — Fed by rainwater percolating through shallow soil. These flow well during and after the rainy season but commonly dry up by February–March. Most springs in Pai are this type.</li>
        <li><strong>Deep aquifer springs</strong> — Fed by water stored in fractured rock formations at depth. These sustain flow year-round and represent the only spring type suitable as a primary water supply. They are rarer and are typically found at specific geological contact zones in the hills above Pai valley.</li>
        <li><strong>Village gravity systems</strong> — Many communities pipe spring water to a communal tap system using PVC pipe runs of several hundred metres. Some properties can connect to these systems with village permission. Flow rights are informal and should be clarified before purchase.</li>
      </ul>

      <h3>How to Assess a Spring</h3>
      <ul>
        <li>Visit in April — the driest month — and measure flow rate. Less than 2 litres per minute is marginal for household use.</li>
        <li>Ask neighbours about the spring's history over 5+ years. Locals know which springs are reliable.</li>
        <li>Check for upstream land use — agriculture upstream means potential pesticide or fertiliser contamination. Test water before drinking.</li>
        <li>Inspect the pipe run for condition, leaks, and ownership clarity. A long pipe run crossing another owner's land needs a documented right of way.</li>
        <li>Always pair spring supply with a storage tank (minimum 5,000 L) so intermittent flow fills storage rather than directly serving the house.</li>
      </ul>

      <div class="callout">
        <div class="callout-title">Important</div>
        <p>Spring water rights in Thailand are not formally registered in the same way as land rights. A seller's claim that "the spring comes with the land" may mean the spring is on adjacent land, that it crosses a shared area, or that it's an informal arrangement with a neighbour. Clarify and document any water access right separately from the land lease.</p>
      </div>

      <h2 id="bore-wells">Bore Wells</h2>
      <p>A drilled bore well tapping a stable aquifer is the most reliable primary water source for off-grid land in Pai. Modern submersible pump technology makes it straightforward to pump from depths of 30–120 metres. The main variable is whether water exists at drillable depth on your specific parcel.</p>

      <h3>Geology of the Pai Valley</h3>
      <p>The Pai basin is a fault-bounded intermontane valley. The valley floor has relatively shallow alluvial aquifers (water table at 8–25 m depth) that are recharged annually by the Pai River and rainfall. These shallow wells are generally reliable but do show seasonal variation in level.</p>
      <p>Hill plots above the valley floor rely on fractured rock aquifers. These can be highly productive or completely dry depending on local fracture patterns. In hill geology, the difference between a productive well and a dry one can be as small as 20 metres laterally. Local drillers develop knowledge of where wells succeed in specific areas — this local knowledge is worth paying for.</p>

      <h3>Drilling Costs</h3>
      <ul>
        <li><strong>Mobilisation:</strong> ฿3,000–฿8,000 (getting the rig to site — higher for remote hill access)</li>
        <li><strong>Drilling:</strong> ฿500–฿800 per metre, depending on rock hardness</li>
        <li><strong>Casing:</strong> ฿200–฿400 per metre of steel casing in unstable ground sections</li>
        <li><strong>Submersible pump:</strong> ฿3,000–฿10,000 depending on depth and flow required</li>
        <li><strong>Pump installation + wiring:</strong> ฿3,000–฿6,000</li>
        <li><strong>Pressure tank and pipework:</strong> ฿3,000–฿8,000</li>
      </ul>
      <p><strong>Total for a 40-metre valley well:</strong> ฿35,000–฿55,000<br>
      <strong>Total for a 100-metre hill well:</strong> ฿80,000–฿130,000</p>

      <h3>Questions to Ask a Driller</h3>
      <ul>
        <li>What depth did the nearest successful well reach in this area?</li>
        <li>What is the likely yield? (You need at least 1,000 litres per hour for comfortable household use)</li>
        <li>Do you offer a "no water, no pay" or partial refund arrangement? Some drillers do for dry holes; most don't — clarify before signing.</li>
        <li>What happens if the first location is dry — will you move the rig for a second attempt at what cost?</li>
      </ul>

      <h2 id="rainwater">Rainwater Catchment</h2>
      <p>Pai's rainy season delivers enormous volumes of water — a 100 m² roof in a typical rainy season catches 120,000–160,000 litres. A well-designed rainwater system fills large storage tanks during the wet season to supply the household through the early dry months.</p>

      <h3>System Components</h3>
      <ul>
        <li><strong>Collection surface:</strong> Metal roof (galvanised or zinc-aluminium alloy) is ideal. Avoid painted asbestos or concrete tiles which can introduce contaminants.</li>
        <li><strong>First-flush diverter:</strong> Diverts the first 20–30 litres of rain (which washes bird droppings and dust off the roof) away from the tank. Essential for potable use.</li>
        <li><strong>Storage tanks:</strong> IBC (1,000 L intermediate bulk containers) at ฿1,500–฿2,500 each second-hand, ฿3,500–฿5,000 new. Polyethylene tanks at 2,000–10,000 L are also widely available in Chiang Mai.</li>
        <li><strong>Filtration:</strong> For drinking, a sediment pre-filter and UV steriliser or ceramic filter is necessary. Rainwater is not automatically safe to drink without treatment.</li>
      </ul>

      <h3>Realistic Capacity Planning</h3>
      <p>A 2-person household uses roughly 200–400 litres per day (cooking, washing, toilets — not including irrigation). At 300 L/day, you need 27,000 litres of storage to last 90 days (approximately November–January). Achieving this requires either large tank arrays or a supplemental bore well.</p>
      <p>Rainwater catchment works best as a high-quality drinking water source with smaller storage (5,000–10,000 L), while a bore well handles bulk supply for washing, toilets, and garden use.</p>

      <h2 id="municipal">PAO Municipal Supply</h2>
      <p>The Pai Municipality and the surrounding sub-districts (tambon) operate gravity-fed and pumped water distribution systems. Coverage has expanded significantly in the 2020s, reaching some villages that previously had no piped supply.</p>

      <h3>What to Know</h3>
      <ul>
        <li>Municipal supply is available in some villages within 5–10 km of Pai town: Mae Yen, Wiang Neua, some parts of Mae Hi.</li>
        <li>Connection requires applying to the tambon office (อบต.). There may be a connection fee and infrastructure contribution if your plot is on a new extension.</li>
        <li>Monthly tariff is metered and modest — roughly ฿5–฿8 per cubic metre for the first 10 m³.</li>
        <li>Dry season pressure is the major limitation: February–May, pressure in outlying branches can be insufficient to fill rooftop tanks without a booster pump.</li>
        <li>A storage tank of at least 2,000 L is essential — fill at night when pressure is higher, draw from storage during the day.</li>
      </ul>

      <div class="callout">
        <div class="callout-title">On Our Listings</div>
        <p>For every property we list, we document the current water source, dry-season reliability based on neighbour reports, and whether a bore well has been drilled or is recommended. If a plot's water situation is unclear or marginal, we say so plainly. Water reliability is non-negotiable.</p>
      </div>

      <h2 id="storage">Water Storage Strategy</h2>
      <p>Whatever your primary water source, storage is the buffer that prevents supply interruptions from becoming crises. We recommend designing for at least 7 days of storage at your daily consumption rate, ideally 14–30 days for dry-season resilience.</p>

      <h3>Storage Options in Pai</h3>
      <ul>
        <li><strong>IBC tanks (1,000 L)</strong> — Inexpensive, modular, easy to transport. Second-hand food-grade IBCs are widely available. Stack or interconnect multiple units.</li>
        <li><strong>Poly tanks (2,000–10,000 L)</strong> — One-piece rotationally moulded polyethylene. More aesthetically pleasing than IBCs, UV-stabilised, available from Chiang Mai suppliers. ฿4,000–฿18,000 depending on size.</li>
        <li><strong>Concrete underground cisterns</strong> — High capacity (20,000–100,000 L), permanent, keeps water cool. Custom built by local contractors. ฿30,000–฿80,000 for a 30,000 L cistern. Best for serious long-term homesteads.</li>
        <li><strong>Elevated header tanks</strong> — Small tank (500–1,000 L) elevated 3–5 metres above the house provides gravity pressure without a pump. Common in older Thai homes. Adequate for low-pressure uses (showers, toilets) but not for modern pressure fittings.</li>
      </ul>

      <h2 id="due-diligence">Water Due Diligence Before Buying</h2>
      <div class="checklist">
        <h4>Water Checklist for Land Purchase</h4>
        <ul>
          <li>Visit the property in March or April (dry season) and assess current water sources in person</li>
          <li>Ask the seller: what is the water source, and has it ever failed or reduced in the dry season?</li>
          <li>Ask immediate neighbours the same question — sellers may not volunteer problems</li>
          <li>If there is a spring: measure flow rate; trace the pipe run and identify any third-party land it crosses</li>
          <li>If there is an existing bore well: ask for drilling records (depth, casing depth, yield test at time of drilling)</li>
          <li>If no water infrastructure exists: get a preliminary assessment from a local driller before signing a lease agreement</li>
          <li>Check whether municipal supply is available from the tambon office — don't rely on seller claims alone</li>
          <li>Calculate whether the roof area is sufficient for meaningful rainwater catchment if that's part of the plan</li>
          <li>Confirm that any water access (spring pipe across neighbouring land, village gravity tap connection) is documented or at least verbally confirmed by the relevant parties</li>
        </ul>
      </div>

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
        <h3>Not Sure About the Water on a Plot?</h3>
        <p>We document water sources and dry-season reliability for every property we list. If you're evaluating a property through another channel, we're happy to share what we know about water availability in that specific area of Pai.</p>
        <a href="<?= wa_link('Hi, I\'d like to ask about water supply on a property in Pai I\'m considering.') ?>" class="btn btn-wa" target="_blank" rel="noopener" style="margin-right:12px">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" style="flex-shrink:0"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
          Ask About Water on a Plot
        </a>
        <a href="<?= lang_url('/land') ?>" class="btn btn-outline" style="border-color:rgba(255,255,255,0.3);color:var(--white)">View Available Land</a>
      </div>

      <div style="margin-top:48px;padding-top:40px;border-top:1px solid var(--border)">
        <p style="font-size:0.75rem;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:var(--earth);margin-bottom:16px">Related Guides</p>
        <div class="related-grid">
          <a href="<?= lang_url('/guide/off-grid-solar-thailand') ?>" class="related-link">Off-Grid Solar in Thailand <span>Sizing, costs, rainy-season planning</span></a>
          <a href="<?= lang_url('/guide/jungle-home-construction') ?>" class="related-link">Jungle Home Construction <span>Building for humidity, termites, earthquakes</span></a>
          <a href="<?= lang_url('/blog/water-wells-pai-guide') ?>" class="related-link">Bore Wells in Pai: Detailed Guide <span>Drilling costs, geology, what to ask drillers</span></a>
          <a href="<?= lang_url('/guide/buying-land-thailand') ?>" class="related-link">Buying Land as a Foreigner <span>Lease structures, legal options, Land Office</span></a>
        </div>
      </div>

    </div>

    <aside class="guide-toc">
      <p class="guide-toc-title">Contents</p>
      <ol>
        <li><a href="#water-context">Seasonal Reality</a></li>
        <li><a href="#source-comparison">Four Sources Compared</a></li>
        <li><a href="#springs">Mountain Springs</a></li>
        <li><a href="#bore-wells">Bore Wells</a></li>
        <li><a href="#rainwater">Rainwater Catchment</a></li>
        <li><a href="#municipal">Municipal Supply</a></li>
        <li><a href="#storage">Storage Strategy</a></li>
        <li><a href="#due-diligence">Due Diligence Checklist</a></li>
        <li><a href="#faq">FAQ</a></li>
      </ol>
    </aside>

  </div>
</div>

<?php cta_section(t('guide.cta_h'), t('guide.cta_sub')); ?>
<?php footer(); wa_sticky(); ?>
</body></html>
