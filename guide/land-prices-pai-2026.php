<?php
require_once __DIR__ . '/../src/lib/config.php';
require_once __DIR__ . '/../src/lib/i18n.php';
require_once __DIR__ . '/../src/lib/seo.php';
require_once __DIR__ . '/../src/components/layout.php';

$slug = 'land-prices-pai-2026';
$is_th = is_th();

$faqs = $is_th ? [
    ['q' => 'ที่ดินในปาย ประเทศไทย ราคาเท่าไหร่ในปี 2569?',
     'a' => 'ราคาที่ดินในปายอยู่ระหว่าง 800,000 ถึง 8,000,000 บาทต่อไร่สำหรับสัญญาเช่า 30 ปี ขึ้นอยู่กับทำเล ประเภทโฉนด การเข้าถึงด้วยถนน และระบบสาธารณูปโภค ที่ดินที่ถูกที่สุดอยู่ในแม่ฮี้ตอนบนและส่วนนอกระบบที่ห่างไกล ที่ดินที่แพงที่สุดคือริมแม่น้ำและที่ดินใกล้เมืองในเขตเวียงใต้และใจกลางปาย'],
    ['q' => 'ราคาเฉลี่ยต่อไร่ของที่ดินในปายเป็นเท่าไหร่?',
     'a' => 'ณ ปี 2569 ราคากลางของที่ดินโฉนด น.ส. 4 ที่มีถนนเข้าถึงได้ในปายอยู่ที่ประมาณ 2,500,000 บาทต่อไร่สำหรับสัญญาเช่า 30 ปี ที่ดินขอบเมืองเฉลี่ย 4-6 ล้านบาท/ไร่ ที่ดินในหุบเขารอบนอก 1.5-2.5 ล้านบาท/ไร่ ที่ดินนอกระบบที่ไม่มีถนนหรือสาธารณูปโภคอาจอยู่ที่ 800,000-1,200,000 บาท/ไร่'],
    ['q' => 'ทำไมราคาที่ดินบางแปลงในปายถึงถูกกว่ามาก?',
     'a' => 'ปัจจัยห้าประการที่กำหนดราคา: (1) ประเภทโฉนด — โฉนด น.ส. 4 มีราคาสูงกว่า น.ส. 3 ก. 30-50% (2) การเข้าถึงด้วยถนน — ถนนลาดยางทำให้ราคาเพิ่มขึ้นเป็นสองเท่าของที่ดินที่มีถนนดิน (3) สาธารณูปโภค — ไฟฟ้าหลวงในระยะ 100 เมตรเพิ่มราคา 20-40% (4) วิวและทิศทาง — ริมแม่น้ำ วิวภูเขา และทิศตะวันตกเฉียงใต้มีราคาสูงกว่า (5) ระยะห่างจากเมือง — ทุก 5 กิโลเมตรจาก Walking Street ลดราคาประมาณ 15-25%'],
    ['q' => 'ที่ดินในปายเป็นการลงทุนที่ดีสำหรับชาวต่างชาติหรือไม่?',
     'a' => 'ที่ดินในปายมีราคาเพิ่มขึ้นอย่างต่อเนื่องตั้งแต่ปี 2558 เฉลี่ย 6-9% ต่อปีสำหรับโฉนด น.ส. 4 ที่ตรวจสอบแล้วใกล้เมือง ในฐานะสัญญาเช่า (ซึ่งเป็นสิ่งที่ชาวต่างชาติสามารถถือครองได้ตามกฎหมาย) แนวคิดการลงทุนแตกต่างจากการเป็นเจ้าของกรรมสิทธิ์ — คุณกำลังซื้อสิทธิการใช้ 30 ปี ไม่ใช่การเก็งกำไรอย่างเดียว มูลค่าวิถีชีวิต (ภูมิอากาศ ชุมชน ค่าครองชีพ) มักมีน้ำหนักมากกว่าผลตอบแทนทางการเงินสำหรับผู้ซื้อชาวต่างชาติส่วนใหญ่'],
    ['q' => 'ราคาที่ดินปายเทียบกับเชียงใหม่อย่างไร?',
     'a' => 'ปายถูกกว่าเชียงใหม่ในเขตชนบทประมาณ 30-50% ต่อไร่ (เช่น แม่ริม หางดง สันกำแพง) ที่ดินโฉนด น.ส. 4 ราคา 4 ล้านบาทในปาย จะอยู่ที่ 6-8 ล้านบาทในเชียงใหม่ตอนนอก ข้อแลกเปลี่ยนคือการเดินทาง — ปายอยู่ห่างจากเชียงใหม่ 3.5 ชั่วโมงโดยรถยนต์ผ่านโค้ง 762 โค้งบนทางหลวง 1095'],
    ['q' => 'ค่าใช้จ่ายเพิ่มเติมที่ควรจัดงบประมาณนอกเหนือจากราคาที่ดินมีอะไรบ้าง?',
     'a' => 'ค่าใช้จ่ายในการปิดดีลโดยทั่วไปอยู่ที่ 3-5% ของมูลค่าสัญญาเช่า: ค่าจดทะเบียนสำนักงานที่ดิน 1.1% ค่าตรวจสอบทางกฎหมายและร่างสัญญา 10,000-30,000 บาท ค่าตรวจสอบโฉนดและการสำรวจ 5,000-15,000 บาท บวกอากรแสตมป์ สำหรับสัญญาเช่า 3 ล้านบาท ค่าใช้จ่ายในการปิดดีลรวมประมาณ 50,000-100,000 บาท ค่าใช้จ่ายต่อเนื่องรายปี: ภาษีที่ดินและสิ่งปลูกสร้าง (LATB) 0.01-0.3% ของมูลค่าประเมินบวกค่าสาธารณูปโภค'],
] : [
    ['q' => 'How much does land cost in Pai, Thailand in 2026?',
     'a' => 'Land prices in Pai range from ฿800,000 to ฿8,000,000 per rai for leasehold (30-year) depending on location, deed type, road access and utilities. The cheapest plots are in upper Mae Hi and remote off-grid sections; the most expensive are riverside and town-walking-distance plots in Wiang Tai and central Pai.'],
    ['q' => 'What is the average price per rai for land in Pai?',
     'a' => 'As of 2026, the median price for a Chanote-titled, road-accessed plot in Pai is approximately ฿2,500,000 per rai for 30-year leasehold. Town-edge plots average ฿4-6M/rai; outlying valley plots run ฿1.5-2.5M/rai. Pure off-grid plots without road or utilities can be ฿800K-1.2M/rai.'],
    ['q' => 'Why are some Pai plots so much cheaper than others?',
     'a' => 'Five factors drive price: (1) Title deed type — Chanote commands a 30-50% premium over Nor Sor 3 Gor. (2) Road access — paved access doubles the price of dirt-track plots. (3) Utilities — grid power within 100m adds 20-40%. (4) View and aspect — riverside, mountain view, and southwest aspect carry premiums. (5) Distance to town — every 5km from Walking Street typically reduces price by 15-25%.'],
    ['q' => 'Is land in Pai a good investment for foreigners?',
     'a' => 'Pai land has appreciated steadily since 2015, averaging 6-9% annually for verified Chanote plots near town. As leasehold (which is what foreigners can legally hold), the investment thesis is different from freehold — you are buying 30 years of use, not appreciation alone. The lifestyle value (climate, community, cost of living) often outweighs pure financial return for most foreign buyers.'],
    ['q' => 'How do Pai land prices compare to Chiang Mai?',
     'a' => 'Pai is roughly 30-50% cheaper per rai than equivalent rural land in Chiang Mai\'s Mae Rim, Hang Dong, or San Kamphaeng districts. A ฿4M Chanote plot in Pai is typically ฿6-8M in greater Chiang Mai. The trade-off is access — Pai is 3.5 hours from Chiang Mai by car via 762 curves on Route 1095.'],
    ['q' => 'What additional costs should I budget on top of the land price?',
     'a' => 'Closing costs typically run 3-5% of the lease value: 1.1% Land Office registration fee, ฿10,000-30,000 legal review and lease drafting, ฿5,000-15,000 title verification and survey check, plus stamp duty. For a ฿3M lease, total closing costs run ฿50,000-100,000. Annual ongoing costs: Land and Buildings Tax (LATB) of 0.01-0.3% of assessed value plus utilities.'],
];

$breadcrumbs = [
    ['name' => $is_th ? 'หน้าหลัก' : 'Home',  'url' => lang_abs_url('/')],
    ['name' => $is_th ? 'คู่มือผู้ซื้อ' : "Buyer's Guide", 'url' => lang_abs_url('/guide/buying-land-thailand')],
    ['name' => $is_th ? 'ราคาที่ดินปาย 2569' : 'Land Prices in Pai 2026', 'url' => lang_abs_url('/guide/' . $slug)],
];

$meta_title = $is_th
    ? 'ราคาที่ดินในปาย 2569 — แยกตามพื้นที่'
    : 'Land Prices in Pai 2026 — Area-by-Area';
$meta_desc  = $is_th
    ? 'ราคาที่ดินปัจจุบันในปายแยกตามพื้นที่: แม่ฮี้ สันติชล เวียงเหนือ แม่เย็น ใจกลางเมือง ราคาบาท/ไร่ ปัจจัยที่กำหนดราคา และค่าใช้จ่ายเพิ่มเติม'
    : 'Current land prices in Pai by area: Mae Hi, Santichon, Wiang Nuea, Mae Yen, town centre. ฿/rai ranges, what drives the price, and what to budget on top.';

doc_head([
    'title'       => $meta_title,
    'description' => $meta_desc,
    'keywords'    => $is_th
        ? 'ราคาที่ดินปาย 2569, ราคาที่ดินปายต่อไร่, ที่ดินปายราคา, โฉนดปายราคา, ที่ดินแม่ฮ่องสอนราคา'
        : 'land prices Pai Thailand 2026, cost of land Pai, ราคาที่ดินปาย, price per rai Pai, Pai property prices, Chanote price Thailand',
    'url'         => lang_abs_url('/guide/' . $slug),
    'type'        => 'article',
    'extra_head'  => schema_article([
                        'title'       => $meta_title,
                        'description' => $meta_desc,
                        'url'         => lang_abs_url('/guide/' . $slug),
                        'date'        => '2026-05-08',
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
.guide-hero h1 { font-family: 'Cormorant Garamond', serif; font-size: clamp(2rem, 4.5vw, 3.5rem); font-weight: 300; line-height: 1.1; margin-bottom: 16px; max-width: 760px; }
.guide-hero .meta { display: flex; gap: 20px; flex-wrap: wrap; margin-top: 24px; }
.guide-hero .meta-item { font-size: 0.75rem; color: rgba(255,255,255,0.6); display: flex; align-items: center; gap: 6px; }
.guide-layout { padding: 64px 0 96px; }
.guide-content { max-width: 760px; margin: 0 auto; }
.guide-content h2 { font-family: 'Cormorant Garamond', serif; font-size: 1.75rem; font-weight: 400; margin: 48px 0 16px; color: var(--text); padding-top: 16px; border-top: 1px solid var(--border); }
.guide-content h3 { font-size: 1.0625rem; font-weight: 700; margin: 28px 0 10px; color: var(--text); }
.guide-content p { line-height: 1.85; color: var(--text-mid); margin-bottom: 16px; font-size: 1rem; }
.guide-content ul { list-style: none; margin: 0 0 20px; display: flex; flex-direction: column; gap: 8px; }
.guide-content ul li { padding-left: 24px; position: relative; line-height: 1.7; color: var(--text-mid); }
.guide-content ul li::before { content: '→'; position: absolute; left: 0; color: var(--forest); font-weight: 700; }
.guide-content strong { color: var(--text); font-weight: 700; }
.callout { background: var(--cream); border-left: 3px solid var(--gold); padding: 20px 24px; margin: 28px 0; border-radius: 0 4px 4px 0; }
.callout-title { font-size: 0.7rem; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; color: var(--earth); margin-bottom: 8px; }
.callout p { margin: 0; font-size: 0.9375rem; line-height: 1.75; }
.price-table { width: 100%; border-collapse: collapse; margin: 24px 0; font-size: 0.9rem; }
.price-table th { background: var(--forest-dark); color: var(--white); padding: 12px 14px; text-align: left; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; }
.price-table td { padding: 12px 14px; border-bottom: 1px solid var(--border); color: var(--text-mid); vertical-align: top; }
.price-table tr:last-child td { border-bottom: none; }
.faq-block { margin-top: 48px; padding-top: 48px; border-top: 1px solid var(--border); }
.faq-item { margin-bottom: 32px; padding-bottom: 32px; border-bottom: 1px solid var(--border); }
.faq-item:last-child { border-bottom: none; margin-bottom: 0; }
.faq-q { font-size: 1.125rem; font-weight: 700; color: var(--text); margin-bottom: 10px; }
.faq-answer { line-height: 1.8; color: var(--text-mid); }
@media (max-width: 640px) { .guide-hero { padding: 48px 0; } .guide-layout { padding: 40px 0 56px; } }
</style>

<?php nav('guide'); ?>

<div class="guide-hero">
  <div class="container">
    <nav aria-label="Breadcrumb" style="display:flex;gap:8px;font-size:0.75rem;color:rgba(255,255,255,0.5);margin-bottom:24px;flex-wrap:wrap">
      <a href="<?= lang_url('/') ?>" style="color:rgba(255,255,255,0.5)"><?= $is_th ? 'หน้าหลัก' : 'Home' ?></a><span>/</span>
      <a href="<?= lang_url('/guide/buying-land-thailand') ?>" style="color:rgba(255,255,255,0.5)"><?= $is_th ? 'คู่มือผู้ซื้อ' : "Buyer's Guide" ?></a><span>/</span>
      <span style="color:rgba(255,255,255,0.8)"><?= $is_th ? 'ราคาที่ดิน 2569' : 'Land Prices 2026' ?></span>
    </nav>
    <p class="eyebrow" style="color:var(--gold);margin-bottom:16px"><?= $is_th ? 'ข้อมูลตลาด · 2569' : 'Market Data · 2026' ?></p>
    <h1><?= $is_th ? 'ราคาที่ดินในปาย ประเทศไทย ' : 'Land Prices in Pai, Thailand ' ?><span style="font-weight:200"><?= $is_th ? '— คู่มือแยกตามพื้นที่' : '— Area-by-Area Guide' ?></span></h1>
    <p class="guide-lede" style="color:rgba(255,255,255,0.75);font-size:1.0625rem;max-width:660px;margin-top:16px"><?= $is_th
      ? 'ราคาเช่า 30 ปีปัจจุบันสำหรับที่ดินโฉนด น.ส. 4 และ น.ส. 3 ก. ทั่วหุบเขาหลักของปาย อัปเดต ' . date('F Y') . ' รวบรวมจากการทำธุรกรรมในช่วงปี 2567-2569 และข้อมูลเปรียบเทียบที่สำนักงานที่ดินแม่ฮ่องสอน'
      : "Current 30-year leasehold prices for Chanote and Nor Sor 3 Gor land across Pai's main valleys. Updated " . date('F Y') . ". Drawn from our own 2024-2026 transactions and verified market comparables at the Mae Hong Son Land Office."
    ?></p>
    <div class="meta">
      <span class="meta-item">📅 <?= $is_th ? 'อัปเดต' : 'Updated' ?> <?= date('F Y') ?></span>
      <span class="meta-item">⏱ <?= $is_th ? 'อ่าน 9 นาที' : '9 min read' ?></span>
      <span class="meta-item">📊 <?= $is_th ? 'ข้อมูลตลาด' : 'Market Data' ?></span>
    </div>
  </div>
</div>

<div class="container guide-layout">
  <article class="guide-content">

  <?php if ($is_th): ?>

    <p>หากคุณกำลังหาข้อมูลเรื่องที่ดินในปาย คำถามแรกที่คุณจะถามคือ: <strong>ควรมีราคาเท่าไหร่?</strong> คำตอบที่ตรงไปตรงมาคือ ขึ้นอยู่กับหลายปัจจัย — แต่อยู่ในช่วงที่คาดเดาได้เมื่อคุณเข้าใจปัจจัยห้าประการ (ทำเล ประเภทโฉนด ถนน สาธารณูปโภค วิว) คู่มือนี้จะอธิบายราคาปัจจุบันแยกตามพื้นที่ ที่มาของตัวเลข และวิธีสังเกตเมื่อที่ดินมีราคาสูงเกินไปหรือถูกอย่างแท้จริง</p>

    <div class="callout">
      <div class="callout-title">วิธีคำนวณราคาเหล่านี้</div>
      <p>ราคาทั้งหมดด้านล่างเป็นราคาเช่า 30 ปี (โครงสร้างทางกฎหมายที่ชาวต่างชาติใช้) สำหรับที่ดินที่มีโฉนด น.ส. 4 ที่ตรวจสอบแล้วเว้นแต่จะระบุไว้เป็นอย่างอื่น ราคาสะท้อนการทำธุรกรรมที่ปิดในช่วงปี 2567-2569 และรายการปัจจุบันที่เราตรวจสอบด้วยตนเองที่สำนักงานที่ดินแม่ฮ่องสอน ราคากรรมสิทธิ์สำหรับผู้ซื้อชาวไทยจะสูงกว่าราคาเช่าประมาณ 30-40%</p>
    </div>

    <h2 id="overview">ภาพรวมราคาที่ดินปาย — 2569</h2>
    <p>ทั่วหุบเขาหลักของปาย ราคาเช่า 30 ปีปัจจุบันสำหรับที่ดินโฉนด น.ส. 4 อยู่ระหว่าง <strong>800,000 ถึง 8,000,000 บาทต่อไร่</strong> ราคากลาง — โฉนด น.ส. 4 มีถนนเข้าถึง ใกล้หมู่บ้าน — อยู่ที่ประมาณ 2.5 ล้านบาท/ไร่ ต่ำกว่านั้น คุณจะอยู่ในเขตหุบเขาตอนบนนอกระบบ สูงกว่า 4 ล้านบาท/ไร่ คุณจะอยู่ในที่ดินขอบเมืองหรือที่ดินริมแม่น้ำพรีเมียม</p>

    <table class="price-table">
      <thead>
        <tr><th>พื้นที่</th><th>ระยะถึงเมือง</th><th>ราคาทั่วไป (บาท/ไร่ เช่า)</th><th>สิ่งที่คุณได้</th></tr>
      </thead>
      <tbody>
        <tr><td><strong>เวียงใต้ / ใจกลางเมือง</strong></td><td>0-2 กม.</td><td>4,500,000-8,000,000</td><td>เดินถึง ถนนลาดยาง สาธารณูปโภคครบ ชุมชนเข้มแข็ง</td></tr>
        <tr><td><strong>หุบเขาแม่เย็น</strong></td><td>2-5 กม.</td><td>3,000,000-6,000,000</td><td>วิวนาข้าว ติดแม่น้ำ พื้นที่ชาวต่างชาติเก่าแก่</td></tr>
        <tr><td><strong>เวียงเหนือ</strong></td><td>3-7 กม.</td><td>2,000,000-4,000,000</td><td>เนินเขาลาด หันหน้าทิศเหนือ สงบ</td></tr>
        <tr><td><strong>สันติชล (หมู่บ้านยูนนาน)</strong></td><td>5-9 กม.</td><td>1,800,000-3,500,000</td><td>สวนชา วิวพาโนรามาตะวันตก วัฒนธรรมชาวเขา</td></tr>
        <tr><td><strong>หุบเขาแม่ฮี้</strong></td><td>8-15 กม.</td><td>1,200,000-2,800,000</td><td>พื้นที่ราบ น้ำบาดาล พร้อมก่อสร้าง</td></tr>
        <tr><td><strong>แม่ฮี้ตอนบน / สบป่อง</strong></td><td>15-25 กม.</td><td>800,000-1,800,000</td><td>นอกระบบ ถนนดิน น.ส. 3 ก. ทั่วไป ห่างไกล</td></tr>
      </tbody>
    </table>

    <h2 id="drivers">ห้าปัจจัยที่กำหนดราคาที่ดินในปาย</h2>

    <h3>1. ประเภทโฉนด</h3>
    <p><strong>โฉนด น.ส. 4 (NS-4J)</strong> มีราคาสูงกว่า <strong>น.ส. 3 ก. (NS-3G)</strong> 30-50% ที่ดินโฉนด น.ส. 4 ราคา 2.5 ล้านบาทในแม่ฮี้จะอยู่ที่ประมาณ 1.7 ล้านบาทเป็น น.ส. 3 ก. ในพื้นที่เดียวกัน ราคาที่สูงกว่าสะท้อน: เขตที่สำรวจด้วย GPS โอนได้เต็มรูปแบบ จำนองได้ ศาลรับรองโดยไม่ต้องมีหลักฐานเพิ่มเติม น.ส. 3 ก. ส่วนใหญ่สามารถยกระดับเป็นโฉนด น.ส. 4 ได้ (6-18 เดือน ค่าธรรมเนียม 15-50,000 บาท) ซึ่งทำให้เป็นการลงทุนที่คุ้มค่าหากคุณยินดีรอ</p>

    <h3>2. การเข้าถึงด้วยถนน</h3>
    <p>ถนนลาดยางทำให้ราคาเพิ่มขึ้นประมาณสองเท่าของที่ดินที่มีถนนดินเทียบเท่า ที่ดิน 1.5 ล้านบาทบนถนนดินจะกลายเป็น 3 ล้านบาทเมื่อมีถนนลาดยาง แม้แต่ถนนคอนกรีตห่างจากเขตของคุณ 200 เมตรก็เพิ่มได้ 500,000-1 ล้านบาท ในช่วงฤดูฝน (มิถุนายน-ตุลาคม) ถนนดินในปายกลายเป็นโคลน — นี่ไม่ใช่ข้อพิจารณาเล็กน้อย ตรวจสอบถนนในช่วงปลายเดือนสิงหาคมเสมอ</p>

    <h3>3. สาธารณูปโภค</h3>
    <p>ไฟฟ้าหลวงในระยะ 100 เมตรเพิ่มมูลค่าที่ดิน 20-40% การลากไฟฟ้าไปยังที่ดินห่างไกลมีค่าใช้จ่าย 80,000-150,000 บาทต่อเสาที่ระยะ 50 เมตร ดังนั้นที่ดินที่ห่างจากสายไฟที่มีอยู่จึงมีราคาต่ำกว่าเพื่อสะท้อนสิ่งนี้ น้ำบาดาล (80,000-150,000 บาทในการเจาะ) มักไม่รวมในราคา ที่ดินส่วนใหญ่สมมติว่าผู้ซื้อจะเจาะเอง น้ำประปาหลวงมีเฉพาะในเวียงใต้และบางส่วนของแม่เย็น</p>

    <h3>4. วิวและทิศทาง</h3>
    <p>วิวพรีเมียมมีราคาสูงกว่า 15-30% ที่มีค่ามากที่สุด: หันหน้าทิศตะวันตกเฉียงใต้พร้อมวิวภูเขา (พระอาทิตย์ตก ความอบอุ่นในฤดูแล้ง แสงตลอดทั้งปี) ที่ดินริมแม่น้ำปายมีราคาสูงกว่า 25-50% แต่ตรวจสอบประวัติน้ำท่วม — น้ำท่วมปี 2548 และ 2554 สูงกว่าที่คาดไว้ ที่ดินหันหน้าทิศเหนือถูกที่สุดเพราะเย็นและมืดในฤดูหนาว</p>

    <h3>5. ระยะห่างจากเมือง</h3>
    <p>ทุก 5 กิโลเมตรจาก Walking Street ลดราคาประมาณ 15-25% ขีดจำกัดสำคัญ: ต่ำกว่า 3 กม. คือ "เมือง" 3-7 กม. คือ "หุบเขา" 7-15 กม. คือ "ชนบท" มากกว่า 15 กม. คือ "ห่างไกล" ผู้ซื้อชาวต่างชาติส่วนใหญ่ลงตัวที่ระยะ 5-10 กม. ที่ความสงบและการเข้าถึงสมดุลกัน ที่ใดก็ตามที่ห่างเกิน 15 กม. มีตลาดขายต่อที่เล็กกว่ามาก</p>

    <h2 id="closing-costs">งบประมาณเพิ่มเติมจากราคาที่ดิน</h2>

    <p>ราคาที่ประกาศเป็นประมาณ 95% ของสิ่งที่คุณจะใช้จ่าย ค่าใช้จ่ายในการปิดดีลและค่าใช้จ่ายปีแรกเพิ่ม 3-5% ของมูลค่าสัญญาเช่า:</p>

    <ul>
      <li><strong>ค่าจดทะเบียนสำนักงานที่ดิน:</strong> 1.1% ของมูลค่าประเมิน (ประเมินโดยสำนักงานที่ดิน มักเป็น 70-90% ของราคาในสัญญา)</li>
      <li><strong>ค่าตรวจสอบทางกฎหมายและร่างสัญญา:</strong> 10,000-30,000 บาท (ใช้ทนายที่ทำงานกับสำนักงานที่ดินแม่ฮ่องสอนเป็นประจำ)</li>
      <li><strong>ค่าตรวจสอบโฉนดและการสำรวจ:</strong> 5,000-15,000 บาท (จำเป็น — ห้ามข้าม)</li>
      <li><strong>อากรแสตมป์และค่าธรรมเนียมเล็กน้อย:</strong> 2,500-5,000 บาทในวันนั้น</li>
      <li><strong>ภาษีที่ดินและสิ่งปลูกสร้าง (LATB) — รายปี:</strong> 0.01-0.3% ของมูลค่าประเมินขึ้นอยู่กับการใช้งาน (ที่อยู่อาศัยอยู่ในระดับต่ำ)</li>
    </ul>

    <p>สำหรับสัญญาเช่า 3,000,000 บาท ค่าใช้จ่ายปีแรกรวมโดยทั่วไปอยู่ที่ 3,055,000-3,100,000 บาท วางแผนเงินทุนหมุนเวียน 100,000 บาทเพิ่มเติมจากราคาที่ประกาศ</p>

    <h2 id="overpriced">วิธีสังเกตที่ดินที่มีราคาสูงเกินไป</h2>

    <p>สามสัญญาณว่าราคาผิดพลาด:</p>

    <ul>
      <li><strong>ผู้ขายเป็นชาวต่างชาติที่ขายต่อสัญญาเช่า</strong> — มักตั้งราคาสูงกว่าตลาด 30-50% เพราะต้องการคืนทุนเดิมบวกค่าก่อสร้าง เดินจากไปเว้นแต่คุณต้องการอาคารจริงๆ</li>
      <li><strong>ที่ดินถูกประกาศมานานกว่า 12 เดือน</strong> — ในตลาดที่ที่ดินดีขายภายใน 4-12 สัปดาห์ ที่ดินที่ประกาศมาทั้งปีมักมีปัญหาที่ซ่อนอยู่ (การซ้อนทับเขตป่าสงวน ข้อพิพาทเพื่อนบ้าน ปัญหาการเข้าถึง)</li>
      <li><strong>ราคาใช้การเปรียบเทียบที่ไม่ใช่ปาย</strong> — ผู้ขายบางครั้งอ้างว่า "ที่ดินเดียวกันในเชียงใหม่จะอยู่ที่ 8 ล้านบาท" เพื่อพิสูจน์ราคาปายที่สูง การตั้งราคาในปายเป็นตลาดของตัวเอง</li>
    </ul>

    <h2 id="underpriced">วิธีสังเกตที่ดินที่ราคาต่ำกว่าตลาด</h2>

    <p>ในทางกลับกัน สามสัญญาณว่าที่ดินมีราคาต่ำกว่าจริง:</p>

    <ul>
      <li><strong>มรดกครอบครัวที่มีทายาทหลายคน</strong> — มักขายเร็วในราคาต่ำกว่าตลาด 10-20% เพราะครอบครัวต้องการจัดการมรดก</li>
      <li><strong>ที่ดิน น.ส. 3 ก. ที่มีเส้นทางยกระดับชัดเจน</strong> — เพื่อนบ้านที่ติดกันได้ยกระดับแล้ว ไม่มีการซ้อนทับเขตป่าสงวน ไม่มีข้อพิพาทเขตแดน ซื้อในราคา น.ส. 3 ก. ยกระดับด้วย 30,000 บาท นั่งบนสินทรัพย์ที่มีราคา น.ส. 4</li>
      <li><strong>ทิศทางที่ไม่นิยม</strong> — ที่ดินหันหน้าทิศเหนือที่เย็นและร่มในฤดูหนาวสามารถเป็นการซื้อขายที่ดีเยี่ยมสำหรับผู้ซื้อที่จะสร้างด้วยฉนวนที่เหมาะสม ผู้ซื้อชาวไทยส่วนใหญ่ไม่ต้องการที่ดินหันหน้าทิศเหนือ</li>
    </ul>

    <div class="callout">
      <div class="callout-title">ข้อสังเกตตลาดปี 2569</div>
      <p>ราคาในพื้นที่ที่เราติดตามมากที่สุด (แม่เย็นและสันติชล) เพิ่มขึ้น 8-12% จากตัวเลขปี 2567 ราคาแม่ฮี้คงที่ ความต้องการกระจุกตัวในที่ดิน 1-3 ไร่ — ที่ดินขนาดเล็ก (ต่ำกว่า 1 ไร่) ซื้อขายในราคาสูงกว่าต่อไร่ 15-25% เพราะเหมาะกับผู้ซื้อชาวต่างชาติที่สร้างบ้านหลังเดียว ที่ดินใหญ่ (5+ ไร่) ซื้อขายในราคาส่วนลดต่อไร่เพราะตลาดท้องถิ่นมีขนาดเล็ก</p>
    </div>

  <?php else: ?>

    <p>If you're researching land in Pai, the first question you'll ask is: <strong>how much should it cost?</strong> The honest answer is: it depends — but within ranges that are predictable once you understand the five drivers (location, title deed, road, utilities, view). This guide walks through current prices area-by-area, what's behind the numbers, and how to spot when a plot is overpriced or genuinely underpriced.</p>

    <div class="callout">
      <div class="callout-title">How These Prices Are Calculated</div>
      <p>All prices below are 30-year leasehold (the legal structure foreigners use) for plots with a verified Chanote (NS-4J) title deed unless noted. Prices reflect 2024-2026 closed transactions and current listings we've personally verified at the Mae Hong Son Land Office. Freehold prices for Thai buyers run roughly 30-40% higher than leasehold.</p>
    </div>

    <h2 id="overview">Pai Land Price Overview — 2026</h2>
    <p>Across Pai's main valleys, current 30-year leasehold prices for Chanote land range from <strong>฿800,000 to ฿8,000,000 per rai</strong>. The median plot — Chanote, road-accessed, near a village — sits at roughly ฿2.5M/rai. Below that range, you're in upper-valley off-grid territory; above ฿4M/rai you're in town-edge or premium riverside land.</p>

    <table class="price-table">
      <thead>
        <tr><th>Area</th><th>Distance to Town</th><th>Typical Price (฿/rai, leasehold)</th><th>What You Get</th></tr>
      </thead>
      <tbody>
        <tr><td><strong>Wiang Tai / Town Centre</strong></td><td>0-2 km</td><td>฿4,500,000-฿8,000,000</td><td>Walking distance, paved roads, all utilities, mature</td></tr>
        <tr><td><strong>Mae Yen Valley</strong></td><td>2-5 km</td><td>฿3,000,000-฿6,000,000</td><td>Rice paddy views, river access, established expat area</td></tr>
        <tr><td><strong>Wiang Nuea</strong></td><td>3-7 km</td><td>฿2,000,000-฿4,000,000</td><td>Rolling foothills, north-facing, peaceful</td></tr>
        <tr><td><strong>Santichon (Yunnan Village)</strong></td><td>5-9 km</td><td>฿1,800,000-฿3,500,000</td><td>Tea gardens, panoramic west views, hilltribe culture</td></tr>
        <tr><td><strong>Mae Hi Valley</strong></td><td>8-15 km</td><td>฿1,200,000-฿2,800,000</td><td>Flat valley floor, bore-well water, building-ready</td></tr>
        <tr><td><strong>Upper Mae Hi / Sopong</strong></td><td>15-25 km</td><td>฿800,000-฿1,800,000</td><td>Off-grid, dirt access, NS-3G common, remote</td></tr>
      </tbody>
    </table>

    <h2 id="drivers">The Five Things That Drive Pai Land Prices</h2>

    <h3>1. Title Deed Type</h3>
    <p><strong>Chanote (NS-4J)</strong> commands a 30-50% premium over <strong>Nor Sor 3 Gor (NS-3G)</strong>. A ฿2.5M Chanote plot in Mae Hi will be roughly ฿1.7M as NS-3G in the same area. The premium reflects: GPS-surveyed boundaries, full transferability, mortgageable, court-recognised without further evidence. Most NS-3G plots can be upgraded to Chanote (6-18 months, ฿15-50K in fees) which makes them a value play if you're willing to wait.</p>

    <h3>2. Road Access</h3>
    <p>Paved road access roughly doubles the price of an equivalent dirt-track plot. A ฿1.5M plot on a dirt track becomes ฿3M with paved access. Even concrete paving 200m away from your boundary can add ฿500K-1M. During rainy season (June-October), dirt access in Pai becomes mud — this is not a small consideration. Always inspect roads in late August.</p>

    <h3>3. Utilities</h3>
    <p>Grid electricity within 100m typically adds 20-40% to a plot's value. Bringing power to a remote plot costs ฿80,000-150,000 per pole spanning 50m, so plots far from existing lines are priced lower to reflect this. Bore-well water (฿80,000-150,000 to drill) is rarely included in the price; most plots assume the buyer drills their own. Mains water exists only in Wiang Tai and parts of Mae Yen.</p>

    <h3>4. View and Aspect</h3>
    <p>Premium views command 15-30% premiums. The most valuable: southwest-facing with mountain vista (sunset, dry-season warmth, year-round light). Riverside frontage on the Pai River adds 25-50% but check flood history — the 2005 and 2011 floods reached unexpected elevations. North-facing plots are cheapest because they're cool and dark in winter.</p>

    <h3>5. Distance to Town</h3>
    <p>Every 5km from Walking Street typically reduces price by 15-25%. The threshold matters: under 3km is "town", 3-7km is "valley", 7-15km is "rural", 15+ km is "remote". Most foreign buyers settle in the 5-10km band where peace and accessibility balance. Anything beyond 15km has a much smaller resale market.</p>

    <h2 id="closing-costs">What to Budget on Top of the Land Price</h2>

    <p>The headline price is roughly 95% of what you'll spend. Closing costs and first-year expenses add 3-5% of the lease value:</p>

    <ul>
      <li><strong>Land Office registration fee:</strong> 1.1% of assessed lease value (assessed by Land Office, usually 70-90% of contract price)</li>
      <li><strong>Legal review and lease drafting:</strong> ฿10,000-30,000 (use a lawyer who works with Mae Hong Son Land Office regularly)</li>
      <li><strong>Title verification and survey check:</strong> ฿5,000-15,000 (essential — never skip)</li>
      <li><strong>Stamp duty and minor fees:</strong> ฿2,500-5,000 on the day</li>
      <li><strong>Land and Buildings Tax (LATB) — annual:</strong> 0.01-0.3% of assessed value depending on use (residential is at the low end)</li>
    </ul>

    <p>For a ฿3,000,000 lease, total first-year costs typically come to ฿3,055,000-฿3,100,000. Plan for ฿100K of working capital beyond the headline price.</p>

    <h2 id="overpriced">How to Spot an Overpriced Plot</h2>

    <p>Three red flags that the price is wrong:</p>

    <ul>
      <li><strong>The seller is a foreigner reselling a leasehold</strong> — they often price 30-50% above market because they need to recover their original purchase plus their building costs. Walk away unless you genuinely want the building.</li>
      <li><strong>The plot has been listed for over 12 months</strong> — in a market where good plots sell in 4-12 weeks, a year-old listing usually has a hidden problem (forest reserve overlap, neighbour dispute, access issue).</li>
      <li><strong>The price uses a non-Pai comparable</strong> — sellers sometimes quote "the same plot in Chiang Mai would be ฿8M" to justify a high Pai price. Pai pricing is its own market.</li>
    </ul>

    <h2 id="underpriced">How to Spot a Genuine Bargain</h2>

    <p>Conversely, three signals that a plot is actually under-priced:</p>

    <ul>
      <li><strong>Family inheritance with multiple heirs</strong> — these often sell quickly at 10-20% below market because the family wants to settle the estate.</li>
      <li><strong>NS-3G plot with clean upgrade path</strong> — adjacent neighbours have already upgraded, no forest reserve overlap, no border disputes. Buy at NS-3G price, upgrade for ฿30K, sit on a Chanote-priced asset.</li>
      <li><strong>Unfashionable orientation</strong> — north-facing plots that are cool and shady in winter can be excellent bargains for buyers who'll build with proper insulation. Most Thai buyers don't want north-facing land.</li>
    </ul>

    <div class="callout">
      <div class="callout-title">2026 Market Note</div>
      <p>Prices in our most-tracked areas (Mae Yen and Santichon) are up 8-12% on 2024 numbers. Mae Hi prices are flat. Demand is concentrated in 1-3 rai plots — small plots (under 1 rai) trade at a 15-25% premium per rai because they suit foreign buyers building one home. Large plots (5+ rai) trade at a discount per rai because the local market for them is small.</p>
    </div>

  <?php endif; ?>

    <div class="faq-block">
      <h2 style="border-top:none;padding-top:0"><?= $is_th ? 'คำถามที่พบบ่อย' : 'Frequently Asked Questions' ?></h2>
      <?php foreach ($faqs as $f): ?>
        <div class="faq-item">
          <div class="faq-q"><?= htmlspecialchars($f['q']) ?></div>
          <div class="faq-answer"><?= htmlspecialchars($f['a']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>

  </article>
</div>

<?php if ($is_th):
    cta_section('ต้องการประเมินราคาที่ดินแปลงใดแปลงหนึ่ง?', 'ส่งข้อมูลที่ตั้ง ประเภทโฉนด และราคาที่ขอมาให้เรา เราจะบอกคุณอย่างซื่อตรงว่าราคาสูง ต่ำ หรือตามตลาด — โดยอ้างอิงจากการเปรียบเทียบจริงที่สำนักงานที่ดินแม่ฮ่องสอน');
else:
    cta_section('Want a price assessment for a specific plot?', 'Send us the location, deed type, and asking price. We\'ll tell you honestly whether it\'s above, below, or at market — based on real Mae Hong Son Land Office comparables.');
endif; ?>
<?php footer(); wa_sticky(); ?>
</body></html>
