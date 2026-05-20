<?php
require_once __DIR__ . '/../src/lib/config.php';
require_once __DIR__ . '/../src/lib/i18n.php';
require_once __DIR__ . '/../src/lib/seo.php';
require_once __DIR__ . '/../src/components/layout.php';

$slug  = 'off-grid-solar-thailand';
$title = 'Off-Grid Solar in Thailand: A Practical Guide for Pai';
$desc  = 'How to size, cost, and install a reliable off-grid solar system in northern Thailand. Real component specs, installed prices in baht, rainy-season planning, and how to find a trustworthy installer in Pai.';
$date  = '2026-01-15';

$breadcrumbs = [
    ['name' => t('guide.breadcrumb_home'),  'url' => lang_abs_url('/')],
    ['name' => t('guide.breadcrumb_guide'), 'url' => lang_abs_url('/guide/buying-land-thailand')],
    ['name' => $title,                      'url' => lang_abs_url('/guide/' . $slug)],
];

$faqs = [
    [
        'q' => 'Is off-grid solar worth it in northern Thailand?',
        'a' => 'Yes — for land outside the PEA grid (most rural plots in Pai), solar is typically the only realistic option. Even where the grid exists, off-grid or hybrid systems are increasingly cost-competitive given falling battery prices.',
    ],
    [
        'q' => 'How much does a complete off-grid solar system cost in Pai?',
        'a' => 'A 3 kW system with 5 kWh of LiFePO4 battery storage costs roughly ฿85,000–฿110,000 installed. A 5 kW / 10 kWh system runs ฿140,000–฿180,000. Larger 8–10 kW systems with 20 kWh storage are ฿260,000–฿360,000. Prices include panels, inverter/charger, battery bank, wiring, and installation labour.',
    ],
    [
        'q' => 'How many solar panels do I need for a typical house in Pai?',
        'a' => 'A modest 2-bedroom home using 8–10 kWh/day typically needs 8–12 x 400 W panels (3.2–4.8 kW array). Larger homes or those with air conditioning may need 16–24 panels. Oversizing the array by 30–40% accounts for rainy-season cloud cover.',
    ],
    [
        'q' => 'Do solar panels work during the rainy season in Pai?',
        'a' => 'Yes, but output drops 30–50% during heavy cloud cover from June–October. A properly sized battery bank (2–3 days autonomy) and an optional generator backup handle the weeks of persistent rain that occur each year.',
    ],
    [
        'q' => 'Can I get a grid-tied system instead of off-grid?',
        'a' => 'Grid-tied systems (feeding surplus power back to PEA) are legal in Thailand but involve paperwork and PEA approval. Most Pai properties are too remote for grid connection. Hybrid systems — which work off-grid but can connect a generator for backup — are the most popular choice.',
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
.cost-table { width: 100%; border-collapse: collapse; margin: 24px 0; font-size: 0.9rem; }
.cost-table th { background: var(--forest-dark); color: var(--white); padding: 10px 14px; text-align: left; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; }
.cost-table td { padding: 10px 14px; border-bottom: 1px solid var(--border); color: var(--text-mid); vertical-align: top; }
.cost-table tr:last-child td { border-bottom: none; }
.cost-table .price { font-weight: 700; color: var(--text); white-space: nowrap; }
.component-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin: 24px 0; }
@media (max-width: 640px) { .component-grid { grid-template-columns: 1fr; } }
.component-card { background: var(--cream); border-radius: 6px; padding: 18px 20px; }
.component-card h4 { font-size: 0.875rem; font-weight: 700; margin: 0 0 8px; color: var(--text); }
.component-card p { margin: 0; font-size: 0.875rem; line-height: 1.6; color: var(--text-mid); }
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
      <span>⏱ 15 min read</span>
      <span>📍 Pai, Mae Hong Son</span>
    </div>
  </div>
</div>

<div class="container">
  <div class="guide-layout">

    <div class="guide-content" id="guide-top">

      <h2 id="why-off-grid">Why Off-Grid Solar Makes Sense in Pai</h2>
      <p>Most land we list in Pai sits outside the Provincial Electricity Authority (PEA) grid. Some plots are 2–5 km from the nearest power line; others are on hillsides where grid extension would cost ฿80,000–฿200,000 per kilometre paid by the landowner. For these properties, solar isn't an alternative to the grid — it's the only option.</p>
      <p>Even where grid power is technically reachable, a well-designed off-grid or hybrid solar system increasingly competes on cost. PEA electricity in Thailand runs ฿4–฿5 per kWh for residential users, with a fixed monthly meter charge even at zero consumption. A solar system paid off over 10 years works out to roughly ฿1–฿2 per kWh lifetime cost.</p>
      <p>The practical reality: solar works in Pai. We run our own home on it. What follows is what we've learned from that experience, from talking to local installers, and from helping buyers evaluate off-grid plots on their land-purchase due diligence.</p>

      <div class="callout">
        <div class="callout-title">Northern Thailand Solar Resource</div>
        <p>Pai receives approximately 4.5–5.5 peak sun hours (PSH) per day annually. This is a good solar resource — comparable to parts of southern Europe. The challenge is the variability: clear-sky days in January deliver 6+ PSH while overcast monsoon days drop to 1–2 PSH. System sizing must account for the low end, not the average.</p>
      </div>

      <h2 id="system-components">System Components Explained</h2>
      <p>A complete off-grid solar system has four main parts. Understanding what each does helps you evaluate quotes from installers and spot where corners are being cut.</p>

      <div class="component-grid">
        <div class="component-card">
          <h4>Solar Panels</h4>
          <p>Monocrystalline panels at 400–550 W each are the current standard. Brand matters less than the warranty — look for 25-year performance guarantees. Tier-1 manufacturers (LONGi, JA Solar, Canadian Solar) are widely available in Chiang Mai and can be trucked to Pai.</p>
        </div>
        <div class="component-card">
          <h4>Inverter / Charge Controller</h4>
          <p>For off-grid use, a hybrid inverter-charger (also called an all-in-one) handles DC-to-AC conversion, MPPT solar charging, and battery management in one unit. Popular brands in Thailand: Growatt (budget), Deye (mid-range), Victron Energy (premium). Size this at 1.25× your peak load.</p>
        </div>
        <div class="component-card">
          <h4>Battery Bank</h4>
          <p>LiFePO4 (lithium iron phosphate) batteries have replaced lead-acid as the default choice. They last 3,000–6,000 cycles vs 300–800 for AGM, tolerate partial state-of-charge, and require no maintenance. Brands available in Thailand: Pylontech, BYD, CATL, Greenrich. Budget: ฿8,000–฿15,000 per kWh installed.</p>
        </div>
        <div class="component-card">
          <h4>Balance of System</h4>
          <p>Cabling, DC disconnect switches, AC distribution board, earthing/grounding, surge protection, and the mounting structure for panels. This typically adds 15–25% on top of the equipment cost and is where budget installers often under-specify — thin DC cable causes resistive losses and fire risk.</p>
        </div>
      </div>

      <h2 id="sizing">How to Size Your System</h2>
      <p>Correct sizing requires knowing three numbers: your daily energy consumption (kWh/day), your desired days of battery autonomy, and your local peak sun hours. Here's how to calculate each.</p>

      <h3>Step 1: Estimate Daily Energy Consumption</h3>
      <p>List every appliance and how long you run it. Multiply watts × hours = watt-hours. Add a 20% efficiency loss factor for inverter and cabling losses.</p>

      <table class="cost-table">
        <thead>
          <tr><th>Appliance</th><th>Watts</th><th>Hours/day</th><th>Wh/day</th></tr>
        </thead>
        <tbody>
          <tr><td>LED lighting (6 bulbs)</td><td>60 W</td><td>4 h</td><td>240 Wh</td></tr>
          <tr><td>Laptop / work setup</td><td>80 W</td><td>6 h</td><td>480 Wh</td></tr>
          <tr><td>Refrigerator (160 L)</td><td>90 W avg</td><td>24 h</td><td>2,160 Wh</td></tr>
          <tr><td>Ceiling fans (3×)</td><td>150 W</td><td>8 h</td><td>1,200 Wh</td></tr>
          <tr><td>Phone / device charging</td><td>50 W</td><td>3 h</td><td>150 Wh</td></tr>
          <tr><td>Water pump (intermittent)</td><td>500 W</td><td>0.5 h</td><td>250 Wh</td></tr>
          <tr><td>Air conditioner (9,000 BTU)</td><td>900 W</td><td>6 h</td><td>5,400 Wh</td></tr>
          <tr><td colspan="3" style="font-weight:700;color:var(--text)">Total (with AC) + 20% losses</td><td style="font-weight:700;color:var(--text)">~11,856 Wh ≈ 12 kWh</td></tr>
          <tr><td colspan="3" style="font-weight:700;color:var(--text)">Total (no AC) + 20% losses</td><td style="font-weight:700;color:var(--text)">~5,134 Wh ≈ 5.2 kWh</td></tr>
        </tbody>
      </table>

      <h3>Step 2: Size the Battery Bank</h3>
      <p>For off-grid in Pai, design for <strong>2–3 days of autonomy</strong> at your daily consumption. LiFePO4 batteries can safely discharge to 20% state of charge (80% usable capacity).</p>
      <p><strong>Formula:</strong> Battery bank (kWh) = Daily consumption × Days autonomy ÷ 0.8</p>
      <p>For the no-AC example above (5.2 kWh/day × 2.5 days ÷ 0.8): <strong>≈ 16 kWh battery bank.</strong></p>
      <p>For a modest lifestyle without AC, 10 kWh is usually sufficient. With one AC unit running at night, 20 kWh is more realistic.</p>

      <h3>Step 3: Size the Solar Array</h3>
      <p>Use the worst-case peak sun hours (PSH) — roughly 3.0 PSH during the worst monsoon weeks in Pai. Apply a 75% derating for temperature, soiling, and system losses.</p>
      <p><strong>Formula:</strong> Array (kW) = Daily consumption ÷ (PSH × 0.75)</p>
      <p>For 5.2 kWh/day: 5.2 ÷ (3.0 × 0.75) = <strong>2.3 kW minimum.</strong> In practice, round up to 3–4 kW to ensure the battery fills on partial-sun days.</p>

      <div class="callout">
        <div class="callout-title">Rule of Thumb</div>
        <p>For a comfortable off-grid lifestyle in Pai without AC: a 3–4 kW array with 10 kWh LiFePO4 storage handles most households. Add AC? Double the battery to 20 kWh and go to 5–6 kW of panels. These are starting points — actual sizing should be done per your load profile.</p>
      </div>

      <h2 id="costs">Installed Costs in Pai (2026)</h2>
      <p>The following prices are based on quotes we've seen from reputable installers serving the Pai–Mae Hong Son area in 2025–2026. They include equipment, labour, and a basic wiring kit. They exclude civil works (concrete mounting pads, cable conduit trenching).</p>

      <table class="cost-table">
        <thead>
          <tr><th>System Size</th><th>Battery</th><th>Suitable For</th><th>Installed Price</th></tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>3 kW array</strong><br>6–8 × 400 W panels</td>
            <td>5 kWh LiFePO4</td>
            <td>Small cabin, 1 bed, basic loads, no AC</td>
            <td class="price">฿85,000–฿110,000</td>
          </tr>
          <tr>
            <td><strong>5 kW array</strong><br>10–12 × 500 W panels</td>
            <td>10 kWh LiFePO4</td>
            <td>2-bedroom home, fans, fridge, office — no AC</td>
            <td class="price">฿140,000–฿180,000</td>
          </tr>
          <tr>
            <td><strong>6 kW array</strong><br>12–14 × 500 W panels</td>
            <td>15 kWh LiFePO4</td>
            <td>2-bed home + occasional single AC unit</td>
            <td class="price">฿185,000–฿240,000</td>
          </tr>
          <tr>
            <td><strong>8 kW array</strong><br>16–18 × 500 W panels</td>
            <td>20 kWh LiFePO4</td>
            <td>Family home, 1–2 AC units running evenings</td>
            <td class="price">฿240,000–฿300,000</td>
          </tr>
          <tr>
            <td><strong>10 kW array</strong><br>20–24 × 500 W panels</td>
            <td>20–30 kWh LiFePO4</td>
            <td>Large home, multiple AC units, workshop</td>
            <td class="price">฿300,000–฿400,000</td>
          </tr>
        </tbody>
      </table>

      <p>Lead-acid (AGM/gel) battery alternatives will reduce the upfront cost by 30–40% but typically need replacement within 3–5 years in Pai's heat, negating the saving. We recommend LiFePO4 as the default.</p>

      <h2 id="components">What to Buy and Where</h2>
      <p>Most solar equipment for Pai installations comes from Chiang Mai, where there are several established solar distributors. Installers typically source and supply equipment; this section helps you evaluate their proposals.</p>

      <h3>Inverter-Chargers</h3>
      <ul>
        <li><strong>Growatt SPF / MIN series</strong> — Lowest price point, widely available. Adequate for basic systems. Customer support is limited; firmware can be inconsistent. Fine for budget builds.</li>
        <li><strong>Deye SUN-xK-SG04LP3 series</strong> — Good mid-range choice. 3-phase and single-phase options, good LiFePO4 battery communication (CAN/RS485). Popular with Chiang Mai installers.</li>
        <li><strong>Victron MultiPlus / Quattro</strong> — Industry-standard premium option. Significantly more expensive but unmatched reliability, monitoring (Victron VRM), and 5-year warranty. Worthwhile for full-time residences.</li>
        <li><strong>SMA Sunny Island</strong> — German engineering, robust but expensive and less common in Thailand. Service support is sparse in Mae Hong Son province.</li>
      </ul>

      <h3>Battery Banks</h3>
      <ul>
        <li><strong>Pylontech US3000C / US5000</strong> — Most commonly specified by Thai installers. Reliable BMS, good warranty support, widely stocked in Chiang Mai. Rack-mounted, scalable.</li>
        <li><strong>BYD Battery-Box Premium LVS/LVL</strong> — Premium option with excellent cycle life. Compatible with most hybrid inverters. Higher price per kWh.</li>
        <li><strong>CATL / EVE cells (DIY battery packs)</strong> — Some local builders assemble battery packs from EV-grade cells. Cost is lower but warranty and BMS quality varies enormously. Only viable with a technically capable installer.</li>
        <li><strong>What to avoid:</strong> Generic "solar gel" or "deep cycle" lead-acid sold at Thai hardware stores. At Pai's ambient temperatures (35–40°C in summer), capacity degrades rapidly and lifespan is 2–3 years at best.</li>
      </ul>

      <h3>Solar Panels</h3>
      <ul>
        <li>Any Tier-1 manufacturer (LONGi, JA Solar, Canadian Solar, Risen) in the 400–550 W monocrystalline PERC or TOPCon range is fine.</li>
        <li>Verify that panels come with manufacturer warranties (10-year product, 25-year performance), not just installer warranties.</li>
        <li>Half-cut cell technology reduces shading losses — useful on hillside plots where shadows from trees may fall across part of the array.</li>
      </ul>

      <h2 id="rainy-season">Rainy Season Planning</h2>
      <p>June through October is the monsoon in Pai. This is the critical design constraint for off-grid systems here — not solar panel efficiency in the dry season (which is plentiful), but system resilience during multi-day cloud events.</p>

      <h3>What Actually Happens</h3>
      <p>In a typical Pai rainy season you'll see:</p>
      <ul>
        <li>30–50% reduction in average daily solar output compared to the dry season</li>
        <li>Occasional 3–5 day stretches of heavy cloud cover producing minimal solar generation</li>
        <li>Morning fog from June–September that reduces early-day panel output</li>
        <li>Afternoon thunderstorms that clear and allow 2–3 good harvest hours from 15:00–18:00</li>
      </ul>

      <h3>Design Responses</h3>
      <ul>
        <li><strong>Oversize the array by 30–40%</strong> beyond your calculated minimum. Extra panels are cheap relative to batteries; they harvest more energy on partial-cloud days.</li>
        <li><strong>2–3 days battery autonomy minimum.</strong> Single-day storage is insufficient for Pai's climate.</li>
        <li><strong>Generator backup input.</strong> Even if you never plan to use a generator, having a 240 V AC input on your inverter means you have options during extended cloud events. A small 2–3 kW generator costing ฿8,000–฿15,000 provides total resilience.</li>
        <li><strong>Load shedding habits.</strong> Running AC during peak sun hours (10:00–14:00) rather than at night is a simple way to stretch battery autonomy.</li>
      </ul>

      <div class="callout">
        <div class="callout-title">Our Experience</div>
        <p>Our home runs on a 5 kW array with 15 kWh LiFePO4 storage. During the worst weeks of the 2024 monsoon, we went four consecutive days at under 2 PSH. The batteries hit 35% state of charge before the clouds broke. No generator needed — but it was close. We subsequently added two more panels. Size for the worst case you can imagine, then add 20%.</p>
      </div>

      <h2 id="finding-installer">Finding a Reliable Installer</h2>
      <p>The quality of installation matters as much as equipment selection. A well-specified system badly installed — undersized cables, poor earthing, no surge protection, panels angled to suit the installer not the sun — will underperform and may be dangerous.</p>

      <h3>How to Find Installers in Pai</h3>
      <ul>
        <li>Ask in the Pai expat Facebook groups — personal referrals from people who have had systems running for 2+ years are the most reliable signal.</li>
        <li>Chiang Mai-based solar companies can serve Pai — factor in travel costs (usually ฿3,000–฿6,000 extra) for the installation team.</li>
        <li>Check that the company has installed LiFePO4 battery systems specifically, not just grid-tied or basic off-grid lead-acid systems.</li>
      </ul>

      <h3>Red Flags</h3>
      <ul>
        <li>Quote that doesn't specify cable gauge for DC runs — undersized cable is the most common cost-cutting measure</li>
        <li>No earthing / grounding included in the quote</li>
        <li>Pushing lead-acid batteries "because the price is lower"</li>
        <li>Unable to show you a monitoring app (Growatt ShinePhone, Victron VRM, etc.) on an existing customer's system</li>
        <li>No mention of surge protection devices (SPDs) — required in an area with significant lightning activity</li>
        <li>Refusing to itemise components with brand names and model numbers in the written quote</li>
      </ul>

      <h3>What a Good Quote Includes</h3>
      <ul>
        <li>Panel brand, model, wattage, and quantity</li>
        <li>Inverter-charger brand, model, and rated output</li>
        <li>Battery brand, model, capacity (kWh), and chemistry (must say LiFePO4)</li>
        <li>DC cable gauge and total run length</li>
        <li>Mounting structure type (roof mount / ground mount / elevated frame)</li>
        <li>Warranty terms per component (separate from installer warranty)</li>
        <li>Commissioning procedure and handover documentation</li>
      </ul>

      <h2 id="grid-vs-offgrid">Grid-Tied vs Off-Grid vs Hybrid</h2>

      <table class="cost-table">
        <thead>
          <tr><th>Configuration</th><th>How It Works</th><th>Best For</th><th>Drawback</th></tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>Grid-tied</strong></td>
            <td>Solar feeds loads directly; surplus exported to PEA grid (net metering)</td>
            <td>Properties with reliable PEA grid access in town</td>
            <td>Shuts down in a grid outage; PEA approval required; not available in remote areas</td>
          </tr>
          <tr>
            <td><strong>Off-grid</strong></td>
            <td>Solar + battery only; no grid connection</td>
            <td>Remote land far from grid; minimalist lifestyle</td>
            <td>Requires generator backup for extended cloud; no grid fallback</td>
          </tr>
          <tr>
            <td><strong>Hybrid</strong></td>
            <td>Solar + battery + optional generator input; can also connect to grid if available later</td>
            <td>Most Pai land buyers — maximum flexibility</td>
            <td>Higher upfront cost than pure off-grid; slightly more complex installation</td>
          </tr>
        </tbody>
      </table>

      <p>For most of the plots we list — rural chanote land 5–20 minutes from town — a hybrid system configured off-grid is the right answer. It gives you the resilience of battery storage with the option to add a generator or connect the grid later if PEA ever reaches the area.</p>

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
        <h3>Evaluating Off-Grid Land in Pai?</h3>
        <p>When we list a property, we document solar orientation, any existing solar infrastructure, shade obstructions, and generator access. Contact us and we can walk you through the off-grid feasibility of any plot you're considering.</p>
        <a href="<?= wa_link('Hi, I\'d like to ask about off-grid solar feasibility for a property in Pai.') ?>" class="btn btn-wa" target="_blank" rel="noopener" style="margin-right:12px">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" style="flex-shrink:0"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
          Ask About a Specific Plot
        </a>
        <a href="<?= lang_url('/land') ?>" class="btn btn-outline" style="border-color:rgba(255,255,255,0.3);color:var(--white)">View Available Land</a>
      </div>

      <div style="margin-top:48px;padding-top:40px;border-top:1px solid var(--border)">
        <p style="font-size:0.75rem;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:var(--earth);margin-bottom:16px">Related Guides</p>
        <div class="related-grid">
          <a href="<?= lang_url('/guide/water-systems-pai') ?>" class="related-link">Water Systems in Pai <span>Springs, wells, municipal — dry-season planning</span></a>
          <a href="<?= lang_url('/guide/jungle-home-construction') ?>" class="related-link">Jungle Home Construction <span>Building methods for humidity, termites, earthquakes</span></a>
          <a href="<?= lang_url('/guide/buying-land-thailand') ?>" class="related-link">Buying Land as a Foreigner <span>Lease structures, legal options, Land Office process</span></a>
          <a href="<?= lang_url('/guide/thai-lease-agreements') ?>" class="related-link">Thai Lease Agreements <span>30-year leases, renewal clauses, registration</span></a>
        </div>
      </div>

    </div>

    <aside class="guide-toc">
      <p class="guide-toc-title">Contents</p>
      <ol>
        <li><a href="#why-off-grid">Why Off-Grid in Pai?</a></li>
        <li><a href="#system-components">System Components</a></li>
        <li><a href="#sizing">Sizing Your System</a></li>
        <li><a href="#costs">Installed Costs 2026</a></li>
        <li><a href="#components">What to Buy</a></li>
        <li><a href="#rainy-season">Rainy Season Planning</a></li>
        <li><a href="#finding-installer">Finding an Installer</a></li>
        <li><a href="#grid-vs-offgrid">Grid vs Off-Grid vs Hybrid</a></li>
        <li><a href="#faq">FAQ</a></li>
      </ol>
    </aside>

  </div>
</div>

<?php cta_section(t('guide.cta_h'), t('guide.cta_sub')); ?>
<?php footer(); wa_sticky(); ?>
</body></html>
