<?php
require_once __DIR__ . '/../src/lib/config.php';
require_once __DIR__ . '/../src/lib/i18n.php';
require_once __DIR__ . '/../src/lib/seo.php';
require_once __DIR__ . '/../src/components/layout.php';

$slug = 'cost-of-living-pai-thailand';

$faqs = [
    [
        'q' => 'How much does it cost to live in Pai, Thailand per month?',
        'a' => 'A single person can live comfortably in Pai for ฿15,000–25,000/month (approx. $420–700 USD) eating mostly local food and renting a basic bungalow. A couple with a slightly higher standard of living — better accommodation, occasional Western meals, motorbike — typically spends ฿35,000–55,000/month. These figures assume you are already settled; first-time setup costs (motorbike deposit, furniture) add roughly ฿30,000–60,000 once.',
    ],
    [
        'q' => 'Is Pai Thailand cheaper than Chiang Mai?',
        'a' => 'For day-to-day food and activities, Pai is slightly cheaper than Chiang Mai — local restaurants cost ฿40–80 per meal versus ฿60–120 in Chiang Mai\'s tourist areas. However, rent for comparable quality is similar or slightly higher in Pai due to limited supply. The biggest difference: there are almost no urban costs in Pai (no taxis, no malls, no impulsive spending). Most residents find their total monthly outgoings are 15–25% lower than in Chiang Mai.',
    ],
    [
        'q' => 'Can I survive in Pai on ฿20,000 per month?',
        'a' => 'Yes, comfortably — if you rent a local-style house or bungalow (฿4,000–7,000/month), cook some meals at home, and eat at local restaurants for the rest. Motorbike fuel costs ฿500–800/month for typical in-town use. The main wildcard is healthcare: maintain travel or expat health insurance (฿3,000–8,000/month depending on age and coverage) and ฿20,000 is achievable. Without insurance, a single hospital visit to Chiang Mai can cost ฿10,000–50,000+.',
    ],
    [
        'q' => 'How much is rent in Pai Thailand?',
        'a' => 'Rent ranges from ฿3,500/month for a simple fan room in a Thai-style wooden house, to ฿8,000–15,000/month for a furnished bungalow with air conditioning and a garden, to ฿18,000–35,000/month for a private pool villa or large modern house. Long-term leasehold land with a self-built home is the cheapest option per square metre over time — land leases in Pai currently start around ฿600,000–1,200,000 for a 30-year term on 1 rai (1,600 m²).',
    ],
    [
        'q' => 'Is Pai a good place to retire?',
        'a' => 'Pai is increasingly popular for retirement — especially among those who want nature, quiet, low cost, and a genuine community rather than a resort town. The climate is the best in Thailand (cool November–February, warm dry March–May, green and lush June–October). Healthcare requires planning: the local hospital handles basic care, but serious conditions require Chiang Mai (3 hours). Most retirees keep a Chiang Mai base or ensure excellent expat health insurance. The retirement visa (Non-OA) requires proof of ฿800,000 in a Thai bank account or a monthly income of ฿65,000+.',
    ],
    [
        'q' => 'What is the internet like in Pai?',
        'a' => 'Fibre internet (AIS, TRUE, 3BB) reaches most of Pai town and many suburban areas. Typical speeds are 100–500 Mbps for ฿500–900/month. More remote properties rely on 4G/5G mobile broadband — True Move H and DTAC/AIS have reasonable coverage in the valley, though signal drops in the hills. If you plan to work remotely from a rural land plot, test the mobile signal before committing — some areas have excellent coverage, others effectively none.',
    ],
    [
        'q' => 'Do I need a car in Pai or is a motorbike enough?',
        'a' => 'A motorbike is sufficient for most daily life in Pai town and surrounding areas within 15 km. The roads are winding mountain roads — a 125cc automatic is fine for flat valley terrain, but a 150cc+ or semi-automatic is better for hill roads. A car becomes useful for Chiang Mai trips (the 762 curves on Highway 1095 are safe but tiring by bike in rain), for families with children, and for transporting materials to a land plot. Motorbike rental: ฿150–250/day or ฿2,500–4,500/month. Second-hand Honda Click: ฿25,000–45,000.',
    ],
];

if (is_th()) {
    $faqs = [
        [
            'q' => 'ค่าครองชีพในปาย ประเทศไทย ต่อเดือนเท่าไหร่?',
            'a' => 'คนเดียวสามารถอยู่ในปายได้อย่างสบายด้วยเงิน ฿15,000–25,000/เดือน (ประมาณ $420–700 USD) ถ้ากินอาหารท้องถิ่นเป็นหลักและเช่าบังกะโลพื้นฐาน คู่รักที่ต้องการมาตรฐานสูงขึ้น — ที่พักดีกว่า กินอาหารตะวันตกบ้าง มีมอเตอร์ไซค์ — มักใช้จ่ายประมาณ ฿35,000–55,000/เดือน ตัวเลขเหล่านี้สำหรับคนที่ตั้งรกรากแล้ว ค่าใช้จ่ายแรกเข้า (มัดจำมอเตอร์ไซค์ เฟอร์นิเจอร์) บวกเพิ่มประมาณ ฿30,000–60,000 อีกครั้งเดียว',
        ],
        [
            'q' => 'ปายถูกกว่าเชียงใหม่ไหม?',
            'a' => 'อาหารและกิจกรรมประจำวันในปายถูกกว่าเชียงใหม่เล็กน้อย — ร้านอาหารท้องถิ่นราคา ฿40–80/จาน เทียบกับ ฿60–120 ในย่านท่องเที่ยวของเชียงใหม่ แต่ค่าเช่าบ้านที่คุณภาพเทียบเคียงกันนั้นใกล้เคียงหรือแพงกว่าในปายเล็กน้อย เนื่องจากอุปทานมีจำกัด ความต่างที่ใหญ่ที่สุดคือในปายแทบไม่มีค่าใช้จ่ายในเมือง (ไม่มีแท็กซี่ ไม่มีห้างสรรพสินค้า ไม่มีการใช้จ่ายแบบหุนหันพลันแล่น) ผู้อยู่อาศัยส่วนใหญ่พบว่ารายจ่ายรวมต่อเดือนต่ำกว่าเชียงใหม่ 15–25%',
        ],
        [
            'q' => 'อยู่ในปายด้วยเงิน ฿20,000 ต่อเดือนได้ไหม?',
            'a' => 'ได้สบาย — ถ้าเช่าบ้านหรือบังกะโลแบบท้องถิ่น (฿4,000–7,000/เดือน) ทำอาหารกินเองบ้าง และกินร้านอาหารท้องถิ่นสำหรับมื้อที่เหลือ ค่าน้ำมันมอเตอร์ไซค์ประมาณ ฿500–800/เดือนสำหรับการใช้งานในเมืองปกติ สิ่งที่ต้องระวังคือด้านสุขภาพ — ควรมีประกันสุขภาพสำหรับนักท่องเที่ยวหรือชาวต่างชาติ (฿3,000–8,000/เดือน ขึ้นอยู่กับอายุและความคุ้มครอง) ถ้าไม่มีประกัน การไปโรงพยาบาลที่เชียงใหม่เพียงครั้งเดียวอาจมีค่าใช้จ่าย ฿10,000–50,000+',
        ],
        [
            'q' => 'ค่าเช่าในปายเท่าไหร่?',
            'a' => 'ค่าเช่าอยู่ที่ ฿3,500/เดือน สำหรับห้องพักสไตล์ไทยแบบเรียบง่าย ไปจนถึง ฿8,000–15,000/เดือน สำหรับบังกะโลพร้อมเครื่องปรับอากาศและสวน และ ฿18,000–35,000/เดือน สำหรับวิลล่าที่มีสระว่ายน้ำส่วนตัวหรือบ้านขนาดใหญ่ การเช่าที่ดินระยะยาวพร้อมสร้างบ้านเองเป็นตัวเลือกที่คุ้มค่าที่สุดในระยะยาว — ราคาเช่าที่ดินในปายปัจจุบันเริ่มต้นประมาณ ฿600,000–1,200,000 สำหรับสัญญา 30 ปีบน 1 ไร่',
        ],
        [
            'q' => 'ปายเหมาะสำหรับการเกษียณอายุไหม?',
            'a' => 'ปายได้รับความนิยมเพิ่มขึ้นสำหรับการเกษียณ โดยเฉพาะผู้ที่ต้องการธรรมชาติ ความเงียบสงบ ค่าครองชีพต่ำ และชุมชนแท้จริง ภูมิอากาศดีที่สุดในไทย (เย็นสบายพฤศจิกายน–กุมภาพันธ์ อุ่นแห้งมีนาคม–พฤษภาคม เขียวชอุ่มมิถุนายน–ตุลาคม) ด้านการรักษาพยาบาลต้องวางแผนล่วงหน้า — โรงพยาบาลท้องถิ่นรองรับการดูแลพื้นฐาน แต่กรณีซับซ้อนต้องไปเชียงใหม่ (3 ชั่วโมง) วีซ่าเกษียณอายุ (Non-OA) ต้องมีเงินฝากธนาคารไทย ฿800,000 หรือรายได้ต่อเดือน ฿65,000+',
        ],
        [
            'q' => 'อินเทอร์เน็ตในปายเป็นอย่างไร?',
            'a' => 'อินเทอร์เน็ตใยแก้วนำแสง (AIS, TRUE, 3BB) ครอบคลุมส่วนใหญ่ของตัวเมืองปายและพื้นที่ชานเมืองหลายแห่ง ความเร็วทั่วไปอยู่ที่ 100–500 Mbps ราคา ฿500–900/เดือน พื้นที่ห่างไกลมากขึ้นใช้อินเทอร์เน็ตมือถือ 4G/5G — True Move H และ DTAC/AIS มีสัญญาณพอใช้ได้ในหุบเขา แต่สัญญาณอาจอ่อนในพื้นที่เนินเขา ถ้าวางแผนทำงานจากระยะไกลในพื้นที่ชนบท ควรทดสอบสัญญาณมือถือก่อนตัดสินใจ',
        ],
        [
            'q' => 'ต้องใช้รถยนต์ในปายหรือมอเตอร์ไซค์พอ?',
            'a' => 'มอเตอร์ไซค์เพียงพอสำหรับชีวิตประจำวันในตัวเมืองปายและพื้นที่รอบๆ ในรัศมี 15 กม. ถนนเป็นทางภูเขาคดเคี้ยว — ออโตเมติก 125cc เพียงพอสำหรับพื้นราบในหุบเขา แต่ 150cc+ หรือเกียร์กึ่งออโตเมติกดีกว่าสำหรับถนนเนินเขา รถยนต์มีประโยชน์สำหรับการเดินทางไปเชียงใหม่ ครอบครัวที่มีเด็ก และการขนวัสดุไปที่ดิน ค่าเช่ามอเตอร์ไซค์: ฿150–250/วัน หรือ ฿2,500–4,500/เดือน Honda Click มือสอง: ฿25,000–45,000',
        ],
    ];
}

$breadcrumbs = [
    ['name' => is_th() ? 'หน้าแรก' : 'Home',           'url' => lang_abs_url('/')],
    ['name' => is_th() ? 'คู่มือ'   : 'Guides',         'url' => lang_abs_url('/guide/buying-land-thailand')],
    ['name' => is_th() ? 'ค่าครองชีพ' : 'Cost of Living', 'url' => lang_abs_url('/guide/' . $slug)],
];

$meta_title = is_th()
    ? 'ค่าครองชีพในปาย ประเทศไทย 2569 — งบประมาณรายเดือนฉบับสมบูรณ์'
    : 'Cost of Living in Pai Thailand 2026 — Complete Monthly Budget';
$meta_desc  = is_th()
    ? 'ค่าใช้จ่ายรายเดือนจริงสำหรับการอยู่อาศัยในปาย ประเทศไทย ค่าเช่า อาหาร การเดินทาง อินเทอร์เน็ต สุขภาพ — พร้อมตัวเลขบาทจริงสำหรับทุกระดับงบประมาณ'
    : 'Real monthly cost breakdowns for living in Pai, Thailand. Rent, food, transport, internet, healthcare — with actual baht figures for every budget level.';

doc_head([
    'title'       => $meta_title,
    'description' => $meta_desc,
    'keywords'    => 'cost of living Pai Thailand, Pai monthly budget, living in Pai Thailand, retire Pai Thailand, Pai expat costs, how much to live in Pai',
    'url'         => lang_abs_url('/guide/' . $slug),
    'type'        => 'article',
    'extra_head'  => schema_article([
                        'title'       => $meta_title,
                        'description' => $meta_desc,
                        'url'         => lang_abs_url('/guide/' . $slug),
                        'date'        => '2026-01-01',
                        'modified'    => date('Y-m-d'),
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

.budget-table { width: 100%; border-collapse: collapse; margin: 24px 0; font-size: 0.9rem; }
.budget-table th { background: var(--forest-dark); color: var(--white); padding: 10px 14px; text-align: left; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; }
.budget-table td { padding: 10px 14px; border-bottom: 1px solid var(--border); color: var(--text-mid); vertical-align: top; }
.budget-table tr:last-child td { border-bottom: none; font-weight: 700; color: var(--text); background: var(--cream); }
.budget-table tr:hover td { background: #f8f6f0; }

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
      <a href="<?= lang_url('/') ?>" style="color:rgba(255,255,255,0.5)"><?= is_th() ? 'หน้าแรก' : 'Home' ?></a><span>/</span>
      <a href="<?= lang_url('/guide/buying-land-thailand') ?>" style="color:rgba(255,255,255,0.5)"><?= is_th() ? 'คู่มือ' : 'Guides' ?></a><span>/</span>
      <span style="color:rgba(255,255,255,0.8)"><?= is_th() ? 'ค่าครองชีพ' : 'Cost of Living' ?></span>
    </nav>
    <p class="eyebrow" style="color:var(--gold);margin-bottom:16px"><?= is_th() ? 'การอยู่อาศัยในปาย' : 'Living in Pai' ?></p>
    <h1><?= is_th() ? 'ค่าครองชีพในปาย ประเทศไทย<br><span style="font-weight:200">คู่มือฉบับสมบูรณ์ 2569</span>' : 'Cost of Living in Pai, Thailand<br><span style="font-weight:200">2026 Complete Guide</span>' ?></h1>
    <p class="guide-lede" style="color:rgba(255,255,255,0.75);font-size:1.0625rem;max-width:620px;margin-top:16px"><?= is_th() ? 'งบประมาณรายเดือนจริง — ตั้งแต่ประหยัดสุดจนถึงสบายๆ — พร้อมตัวเลขบาทจริงสำหรับค่าเช่า อาหาร การเดินทาง สุขภาพ และค่าใช้จ่ายอื่นๆ' : 'Real monthly budgets — from shoestring to comfortable — with actual baht figures for rent, food, transport, healthcare, and everything else.' ?></p>
    <div class="meta">
      <span class="meta-item">📅 <?= is_th() ? 'อัปเดต ' . date('F Y') : 'Updated ' . date('F Y') ?></span>
      <span class="meta-item">⏱ <?= is_th() ? 'อ่าน 12 นาที' : '12 min read' ?></span>
      <span class="meta-item">📍 <?= is_th() ? 'ปาย แม่ฮ่องสอน' : 'Pai, Mae Hong Son' ?></span>
    </div>
  </div>
</div>

<div class="container">
  <div class="guide-layout">

    <article class="guide-content">

      <p>Pai sits in a mountain valley in Mae Hong Son province, 3 hours north-west of Chiang Mai. It has the best climate in Thailand, a small but genuinely international community, almost zero traffic, and a cost of living that makes Chiang Mai look expensive. This guide gives you real numbers — not aspirational minimums, not expat-inflated maximums — based on what residents actually spend.</p>

      <div class="callout">
        <div class="callout-title">Exchange Reference (2026)</div>
        <p>฿35 ≈ $1 USD &nbsp;·&nbsp; ฿38 ≈ €1 EUR &nbsp;·&nbsp; ฿44 ≈ £1 GBP &nbsp;·&nbsp; Verify before planning — rates fluctuate.</p>
      </div>

      <h2 id="budget-tiers">The Three Budget Tiers</h2>

      <p>Most residents fall into one of three brackets. The differences are driven almost entirely by accommodation quality and how often you eat Western food.</p>

      <table class="budget-table">
        <thead>
          <tr>
            <th>Category</th>
            <th>Frugal (฿/mo)</th>
            <th>Comfortable (฿/mo)</th>
            <th>Well-off (฿/mo)</th>
          </tr>
        </thead>
        <tbody>
          <tr><td>Rent / accommodation</td><td>3,500–6,000</td><td>8,000–15,000</td><td>18,000–40,000</td></tr>
          <tr><td>Food &amp; eating out</td><td>4,000–6,000</td><td>8,000–14,000</td><td>15,000–25,000</td></tr>
          <tr><td>Transport (motorbike)</td><td>800–1,500</td><td>2,000–4,000</td><td>4,000–8,000</td></tr>
          <tr><td>Utilities (electric, water)</td><td>600–1,200</td><td>1,200–2,500</td><td>2,500–5,000</td></tr>
          <tr><td>Internet</td><td>500–700</td><td>600–900</td><td>900–1,500</td></tr>
          <tr><td>Health insurance</td><td>2,000–4,000</td><td>3,500–7,000</td><td>7,000–20,000</td></tr>
          <tr><td>Social / entertainment</td><td>1,000–2,000</td><td>3,000–6,000</td><td>8,000–20,000</td></tr>
          <tr><td>Miscellaneous</td><td>1,000–2,000</td><td>2,000–4,000</td><td>4,000–10,000</td></tr>
          <tr><td><strong>Monthly total (single)</strong></td><td><strong>13,400–23,400</strong></td><td><strong>28,300–52,400</strong></td><td><strong>58,400–129,500</strong></td></tr>
        </tbody>
      </table>

      <p>A couple roughly multiply the above by 1.5–1.7 (shared rent and utilities make a big difference).</p>

      <h2 id="rent">Rent &amp; Accommodation</h2>

      <p>Accommodation is where the biggest variance lives. Pai has everything from basic wooden bungalows to modern pool villas — and not much in between, which means pricing can feel oddly non-linear.</p>

      <h3>What ฿3,500–7,000/month gets you</h3>
      <p>A Thai-style wooden room or bungalow, usually fan-only, shared or private bathroom, basic furniture. Often inside a small compound managed by a Thai family. Perfectly fine for living but light on storage and privacy. Mostly found in residential streets away from the Walking Street tourist strip.</p>

      <h3>What ฿8,000–15,000/month gets you</h3>
      <p>A furnished bungalow with air conditioning, hot water, a small kitchen or kitchenette, and usually a garden or patio. This is the sweet spot where most long-term Western residents land. Quality varies — inspect before committing. Good options appear on Facebook Marketplace ("Pai rentals") and word-of-mouth.</p>

      <h3>What ฿18,000–40,000/month gets you</h3>
      <p>A larger modern home, villa, or property with a private pool. Rare in Pai relative to Chiang Mai — there are fewer than 30 true pool villas available for long-term rental in the whole valley. Demand from remote workers and semi-retirees keeps this segment tight.</p>

      <h3>Owning your home — the long-term play</h3>
      <p>Many long-term Pai residents eventually lease land and build. A 30-year leasehold on 1 rai of land typically costs ฿600,000–1,500,000 upfront (location dependent), after which your "rent" is ฿0/month — you just pay utilities and maintenance. If you build modestly (฿1.5–3M for a solid off-grid home), the total is often less than 10 years of renting a comparable place. <a href="<?= lang_url('/land') ?>">Browse available plots →</a></p>

      <div class="callout">
        <div class="callout-title">Rental Tip</div>
        <p>Negotiate for 6-month or 12-month contracts — landlords typically discount 10–20% versus month-to-month. Pay upfront for a further discount. The tourist season (November–February) drives short-term demand up; sign long-term leases in March–May for best rates.</p>
      </div>

      <h2 id="food">Food</h2>

      <p>Pai's food scene is excellent for its size. The local Thai-market end is extremely cheap; the traveller-café end is only slightly more expensive than Chiang Mai.</p>

      <h3>Local Thai food</h3>
      <p>A full plate of khao man gai, pad see ew, or khao soi at a market stall or local shop costs <strong>฿50–80</strong>. Fresh fruit bags: ฿20–40. Fresh juice: ฿30–50. Eating exclusively local, you can feed yourself well for <strong>฿100–150/day</strong> (฿3,000–4,500/month). The morning market (7–9am) and evening market on Walking Street have the best variety and value.</p>

      <h3>Cafés and Western food</h3>
      <p>Pai has a disproportionate number of good cafés relative to its size — legacy of the backpacker era. Coffee (proper espresso): ฿60–90. A sandwich or Western-style breakfast: ฿120–200. Burger: ฿150–250. A full Western-style dinner with drinks: ฿400–700/person. Eating out mixed local/Western costs roughly <strong>฿250–400/day</strong> for one person.</p>

      <h3>Groceries and cooking at home</h3>
      <p>The Tesco Lotus in Pai town is well-stocked for basics. Imported goods (cheese, wine, good olive oil) require Chiang Mai trips or online delivery. A typical grocery run for one week: ฿500–1,200 for Thai-style cooking, ฿1,500–3,000 for Western-style cooking. A gas bottle for cooking: ฿120–180 and lasts 4–6 weeks.</p>

      <h2 id="transport">Transport</h2>

      <p>Pai is a motorbike town. Almost everyone rides one — it's the practical unit of transport. Car ownership is useful but not essential unless you have children or regularly haul materials to a land plot.</p>

      <h3>Motorbike costs</h3>
      <ul>
        <li>Rental: ฿2,500–4,500/month for a 125cc automatic</li>
        <li>Buying secondhand: ฿25,000–45,000 for a Honda Click or Wave</li>
        <li>Fuel: ฿800–1,500/month for typical daily use</li>
        <li>Servicing: ฿300–800 per service, needed every 3–4 months with local roads</li>
        <li>Insurance: ฿1,500–3,000/year (basic third-party)</li>
      </ul>

      <h3>Chiang Mai runs</h3>
      <p>Most residents go to Chiang Mai monthly or bi-monthly — for hospital visits, immigration, shopping, or sanity. Options: drive (3 hours each way, ฿200–350 fuel in a car), take the government bus (฿150–200 one-way, 4.5 hours), or book a minivan from Walking Street (฿150–200, 3.5 hours). Budget ฿600–1,500/month for Chiang Mai trips.</p>

      <h3>Flights</h3>
      <p>Pai Airport (PYY) has irregular small-plane service to Chiang Mai — weather-dependent and infrequent. Most people drive or take the minivan. Chiang Mai International (CNX) is the practical flight hub for the region.</p>

      <h2 id="utilities">Utilities</h2>

      <h3>Electricity</h3>
      <p>The biggest variable. Thai government electricity rates are ฿3.50–5.50/kWh depending on usage tier. Air conditioning is by far the largest consumer — running one AC unit 8 hours/day adds roughly ฿2,000–3,500/month to your bill in hot season (March–May). Pai's cool season (November–February) means many residents use fans only, cutting bills to ฿400–800/month. Annual average for a typical expat household: <strong>฿1,200–2,500/month</strong>.</p>

      <div class="callout">
        <div class="callout-title">Off-Grid Option</div>
        <p>Many land plots in Pai are well-suited to solar. A properly sized off-grid or grid-tied solar system (฿180,000–350,000 installed) eliminates or dramatically reduces electricity bills. On a long-term land lease, payback is typically 4–7 years. <a href="<?= lang_url('/guide/off-grid-solar-thailand') ?>" style="color:var(--forest);font-weight:600">Read the solar guide →</a></p>
      </div>

      <h3>Water</h3>
      <p>Municipal water in Pai town: ฿100–300/month. Rural properties often use spring or well water — effectively free once infrastructure is in place. <a href="<?= lang_url('/guide/water-systems-pai') ?>">Water systems guide →</a></p>

      <h3>Internet</h3>
      <p>Fibre internet from AIS, TRUE, or 3BB covers most of Pai town and many nearby areas. Speeds of 100–200 Mbps: ฿500–700/month. In more remote areas, a 5G/4G SIM with unlimited data (TRUE Move H or AIS) costs ฿500–900/month and works well where there's signal. Always test mobile signal at the specific property before committing to a rural land plot.</p>

      <h2 id="healthcare">Healthcare</h2>

      <p>This is the section most expats underestimate. Plan for it carefully.</p>

      <h3>Local healthcare</h3>
      <p>Pai Hospital (government) handles routine care, minor injuries, and emergencies. Quality is adequate for primary care; English is limited. Walk-in visits cost ฿200–800. Pai has several private clinics in town for ฿300–1,200 per consultation. For anything serious — surgery, complex diagnostics, specialist care — you go to Chiang Mai.</p>

      <h3>Chiang Mai hospitals</h3>
      <p>Chiang Mai Ram, Maharaj, and Bangkok Hospital Chiang Mai are all excellent. Expect ฿5,000–30,000 for a specialist consultation + basic tests, and ฿50,000–300,000+ for surgery. Without insurance, a single serious incident can exceed your entire year's living budget.</p>

      <h3>Health insurance</h3>
      <p>Non-negotiable for long-term residents. A comprehensive international health insurance policy for a healthy 35-year-old: ฿3,000–6,000/month. For 55+: ฿7,000–15,000/month. Thai domestic policies (e.g., AXA, Allianz) are cheaper but often exclude pre-existing conditions. Get quotes from a broker who specialises in expat Thailand coverage.</p>

      <h2 id="social">Social Life &amp; Entertainment</h2>

      <p>Pai's social scene is small and genuine. The backpacker infrastructure (bars, live music, reggae spots on Walking Street) exists but the long-term resident community largely self-organises around shared meals, yoga, music, hiking, and community events.</p>

      <ul>
        <li>Beer at a local bar: ฿70–120</li>
        <li>Cocktail at a nicer bar: ฿150–250</li>
        <li>Yoga class: ฿200–400</li>
        <li>Thai massage: ฿200–350/hour</li>
        <li>Day hike with a guide: ฿500–1,500</li>
        <li>Motorbike day trip (fuel + food): ฿400–800</li>
        <li>Sunday market haul (crafts, food, socialising): ฿200–500</li>
      </ul>

      <p>A sociable resident spending money on nights out, classes, and activities typically budgets <strong>฿4,000–8,000/month</strong> for this category.</p>

      <h2 id="setup">One-Time Setup Costs</h2>

      <p>If you're arriving in Pai to live (not just visit), budget for these one-time costs on top of your first month's expenses:</p>

      <table class="budget-table">
        <thead>
          <tr><th>Item</th><th>Cost (฿)</th><th>Notes</th></tr>
        </thead>
        <tbody>
          <tr><td>Motorbike (secondhand)</td><td>25,000–45,000</td><td>Or rent for ฿2,500–4,500/month</td></tr>
          <tr><td>Rental deposit (2 months)</td><td>8,000–30,000</td><td>Varies with rent level</td></tr>
          <tr><td>Basic furniture / household goods</td><td>5,000–20,000</td><td>Less if rental comes furnished</td></tr>
          <tr><td>SIM + initial top-up</td><td>500–1,000</td><td>TRUE Move H recommended</td></tr>
          <tr><td>First Chiang Mai immigration run</td><td>1,500–3,000</td><td>Transport + visa paperwork + photos</td></tr>
          <tr><td><strong>Total first-month setup</strong></td><td><strong>40,000–100,000</strong></td><td>On top of ongoing monthly costs</td></tr>
        </tbody>
      </table>

      <h2 id="compared">Pai vs Chiang Mai vs Koh Samui</h2>

      <p>If you're comparing destinations for long-term living:</p>

      <table class="budget-table">
        <thead>
          <tr><th>Category</th><th>Pai</th><th>Chiang Mai</th><th>Koh Samui</th></tr>
        </thead>
        <tbody>
          <tr><td>Decent 1BR apartment</td><td>฿8,000–15,000</td><td>฿7,000–18,000</td><td>฿12,000–30,000</td></tr>
          <tr><td>Local meal</td><td>฿50–80</td><td>฿60–120</td><td>฿80–150</td></tr>
          <tr><td>Coffee</td><td>฿60–90</td><td>฿70–100</td><td>฿80–130</td></tr>
          <tr><td>Transport cost</td><td>Low (motorbike only)</td><td>Medium (motorbike + Grab)</td><td>High (rental car often needed)</td></tr>
          <tr><td>Expat community size</td><td>Small, tight-knit</td><td>Large, diverse</td><td>Large, resort-focused</td></tr>
          <tr><td>Hospital quality nearby</td><td>Chiang Mai (3h)</td><td>Excellent (in-city)</td><td>Good (Bangkok Hospital Samui)</td></tr>
          <tr><td>Nature access</td><td>Excellent</td><td>Good (day trips)</td><td>Beach / sea (no mountains)</td></tr>
          <tr><td>Typical comfortable budget</td><td>฿28,000–45,000</td><td>฿35,000–60,000</td><td>฿45,000–80,000</td></tr>
        </tbody>
      </table>

      <h2 id="land-long-term">The Land Option: Lowest Long-Term Cost</h2>

      <p>For residents who plan to stay 5+ years, leasing land and building a home consistently works out cheaper than renting — and you get something renting never gives you: permanence, space, and the ability to build exactly what you want.</p>

      <p>A 1-rai plot on a 30-year lease costs ฿600,000–1,500,000 depending on location and title. A solid, well-built home of 80–150 m² costs ฿1.5–3.5 million to construct in Pai (materials and labour both cheaper than Chiang Mai). Total investment: ฿2.1–5M. Monthly cost after that: utilities only, roughly ฿2,000–5,000/month.</p>

      <p>Compare to renting a comparable home at ฿12,000–20,000/month — after 5 years that's ฿720,000–1,200,000 with nothing to show for it. After 10 years: ฿1.44–2.4M. The economics of building in Pai make sense from year 4–6 onward.</p>

      <a href="<?= lang_url('/land') ?>" class="btn btn-outline" style="display:inline-block;margin-top:8px">Browse available land in Pai →</a>

      <!-- FAQ -->
      <div class="faq-block">
        <p class="eyebrow" style="margin-bottom:12px">Common Questions</p>
        <h2 style="margin-top:0;padding-top:0;border-top:none">Pai Cost of Living FAQ</h2>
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
          <span class="related-link-title">Buying Land in Thailand as a Foreigner</span>
          <span class="related-link-arrow">→</span>
        </a>
        <a href="<?= lang_url('/guide/thai-lease-agreements') ?>" class="related-link">
          <span class="related-link-title">Thai Lease Agreements — What You Need to Know</span>
          <span class="related-link-arrow">→</span>
        </a>
        <a href="<?= lang_url('/guide/off-grid-solar-thailand') ?>" class="related-link">
          <span class="related-link-title">Off-Grid Solar in Thailand — Costs &amp; Systems</span>
          <span class="related-link-arrow">→</span>
        </a>
        <a href="<?= lang_url('/guide/jungle-home-construction') ?>" class="related-link">
          <span class="related-link-title">Building a Home in the Pai Jungle</span>
          <span class="related-link-arrow">→</span>
        </a>
        <a href="<?= lang_url('/land') ?>" class="related-link">
          <span class="related-link-title">Browse Land &amp; Properties Available Now</span>
          <span class="related-link-arrow">→</span>
        </a>
      </div>

    </article>

    <aside>
      <div class="guide-toc">
        <h4>Contents</h4>
        <ol>
          <li><a href="#budget-tiers">Budget overview</a></li>
          <li><a href="#rent">Rent &amp; accommodation</a></li>
          <li><a href="#food">Food</a></li>
          <li><a href="#transport">Transport</a></li>
          <li><a href="#utilities">Utilities &amp; internet</a></li>
          <li><a href="#healthcare">Healthcare</a></li>
          <li><a href="#social">Social life</a></li>
          <li><a href="#setup">One-time setup costs</a></li>
          <li><a href="#compared">Pai vs Chiang Mai vs Samui</a></li>
          <li><a href="#land-long-term">The land option</a></li>
        </ol>
      </div>
      <div class="guide-cta">
        <p>Thinking about living in Pai long-term? We know every corner of the valley.</p>
        <a href="<?= wa_link('Hi, I\'m interested in living in Pai long-term and have some questions about costs and land options.') ?>" class="btn btn-wa" target="_blank" rel="noopener" style="width:100%;justify-content:center">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
          Ask us anything
        </a>
      </div>
    </aside>

  </div>
</div>

<?php cta_section('Ready to make Pai home?', 'Browse available land and properties — or just reach out and ask us anything about life in Pai.'); ?>
<?php footer(); ?>
<?php wa_sticky(); ?>
</body></html>
