<?php
require_once __DIR__ . '/../src/lib/config.php';
require_once __DIR__ . '/../src/lib/i18n.php';
require_once __DIR__ . '/../src/lib/seo.php';
require_once __DIR__ . '/../src/components/layout.php';

$slug = 'is-pai-safe-for-foreigners';
$is_th = is_th();

$faqs = $is_th ? [
    ['q' => 'ปาย ประเทศไทย ปลอดภัยสำหรับชาวต่างชาติในปี 2569 หรือไม่?',
     'a' => 'ปลอดภัย — ปายเป็นเมืองเล็กที่ปลอดภัยที่สุดแห่งหนึ่งของประเทศไทยสำหรับผู้พักอาศัยและนักท่องเที่ยวชาวต่างชาติ อาชญากรรมต่อชาวต่างชาติเกิดขึ้นไม่บ่อยและส่วนใหญ่เป็นการขโมยทรัพย์สินที่ไม่ระวัง อาชญากรรมรุนแรงน้อยมาก ตำรวจแห่งชาติไทยมีสถานีในเมืองพร้อมเจ้าหน้าที่พูดภาษาอังกฤษหมุนเวียน ข้อกังวลด้านความปลอดภัยที่สำคัญที่สุดคือความปลอดภัยบนทางหลวง 1095 อุบัติเหตุรถจักรยานยนต์ และน้ำท่วมตามฤดูในหุบเขาที่ต่ำ'],
    ['q' => 'ความเสี่ยงด้านความปลอดภัยหลักในปายสำหรับชาวต่างชาติคืออะไร?',
     'a' => 'ตามลำดับความถี่: (1) อุบัติเหตุรถจักรยานยนต์ โดยเฉพาะบนถนนไป/กลับเชียงใหม่ (2) การขโมยจากบ้านพักที่ไม่ล็อกหรือสกูตเตอร์ที่ไม่ดูแล (3) น้ำท่วมในหุบเขาที่ต่ำในช่วงฤดูฝน (มิถุนายน-ตุลาคม) (4) สัตว์ป่าโดยเฉพาะงูและแมลงกัดในที่ดินป่า (5) ความเสี่ยงแผ่นดินไหว (แม่ฮ่องสอนอยู่ในเขตที่มีรอยเลื่อนระดับต่ำ) (6) เหตุฉุกเฉินทางการแพทย์ที่ต้องอพยพไปเชียงใหม่ (3.5 ชั่วโมงโดยรถยนต์)'],
    ['q' => 'ถนนจากเชียงใหม่ไปปายอันตรายไหม?',
     'a' => 'ทางหลวง 1095 มีโค้ง 762 โค้งและเป็นข้อกังวลด้านความปลอดภัยที่ใหญ่ที่สุดสำหรับผู้มาใหม่ ขับในเวลากลางวัน ในสภาพอากาศดี ด้วยรถที่สบาย หลีกเลี่ยงการขับในเวลากลางคืนหรือบนรถจักรยานยนต์เว้นแต่คุณเป็นผู้ขับขี่ที่มีประสบการณ์ในการขับบนภูเขา คาดเข็มขัดนิรภัย ทานยาแก้เมารถถ้าคุณเป็น และจองรถส่วนตัวหรือรถตู้แทนการเช่าสกูตเตอร์ สนามบินปาย (PYY) ให้ทางเลือก 25 นาทีเมื่อเที่ยวบินทำการ'],
    ['q' => 'การดูแลทางการแพทย์ในปายเป็นอย่างไร? เกิดอะไรขึ้นในกรณีฉุกเฉิน?',
     'a' => 'โรงพยาบาลปายดูแลการรักษาทั่วไป การบาดเจ็บเล็กน้อย และการรักษาเสถียร สำหรับสิ่งที่ร้ายแรง — อุบัติเหตุใหญ่ การผ่าตัด ภาวะที่ซับซ้อน — ผู้ป่วยจะถูกส่งต่อไปเชียงใหม่ (โรงพยาบาลมหาราชนครเชียงใหม่ โรงพยาบาลกรุงเทพเชียงใหม่ หรือโรงพยาบาลเชียงใหม่ราม) วางแผนสำหรับสิ่งนี้: การโอนย้ายภาคพื้นดิน 3.5 ชั่วโมงเป็นความจริง ผู้พักอาศัยชาวต่างชาติควรมีประกันสุขภาพระหว่างประเทศที่ครอบคลุมประเทศไทยและรถพยาบาลทางอากาศ บริการรถพยาบาลทางอากาศที่ใกล้ที่สุดอยู่ในเชียงใหม่ (เที่ยวบิน ~45 นาทีไปสนามบินปายเมื่อสภาพอากาศเอื้ออำนวย)'],
    ['q' => 'ปายปลอดภัยสำหรับนักท่องเที่ยวและผู้พักอาศัยหญิงเดี่ยวหรือไม่?',
     'a' => 'ปายมีชื่อเสียงมายาวนานในฐานะหนึ่งในเมืองที่ปลอดภัยที่สุดในประเทศไทยสำหรับผู้หญิงเดี่ยว ผู้หญิงชาวต่างชาติจำนวนมากอาศัยอยู่ที่นั่นในระยะยาว มาตรการป้องกันมาตรฐาน: อย่าเดินตามถนนมืดที่ไม่มีไฟส่องเดี่ยวในเวลาดึก อย่าทิ้งเครื่องดื่มไว้ที่บาร์ใน Walking Street ล็อกบ้านพักแม้ในระหว่างการเดินทางสั้นๆ ชุมชนชาวต่างชาติเชื่อมโยงกันดี — การเข้าร่วมกลุ่ม Facebook ของชาวต่างชาติในปายก่อนคุณมาถึงเป็นวิธีที่เร็วที่สุดในการเชื่อมต่อกับเครือข่ายสนับสนุน'],
    ['q' => 'แล้วน้ำท่วมและภัยธรรมชาติในปายล่ะ?',
     'a' => 'ปายมีฝนตกหนักในช่วงเดือนมิถุนายน-ตุลาคม ที่ดินที่ต่ำใกล้แม่น้ำปายและสาขาอาจท่วม — น้ำท่วมปี 2548 และ 2554 สูงเกินคาดและทำให้ผู้พักอาศัยที่อยู่มานานประหลาดใจ ตรวจสอบประวัติน้ำท่วมก่อนซื้อที่ดินเสมอ และตรวจสอบที่ดินใดๆ ในช่วงปลายเดือนสิงหาคมในช่วงฝนตกสูงสุด แผ่นดินไหวเกิดขึ้นไม่บ่อยแต่เป็นไปได้ (แม่ฮ่องสอนอยู่ในเขตที่มีรอยเลื่อนระดับต่ำ — แผ่นดินไหวเชียงรายขนาด 6.3 ปี 2557 รู้สึกได้ในปาย) ไฟป่าเป็นข้อกังวลในเดือนมีนาคม-เมษายน คุณภาพอากาศ "ฤดูเผา" ลดลงเหลือ AQI 150-300 ในเดือนมีนาคม'],
    ['q' => 'คุณภาพอากาศในปายแย่ไหม? ฤดูเผาคืออะไร?',
     'a' => 'ปายมีคุณภาพอากาศไม่ดีตั้งแต่ปลายเดือนกุมภาพันธ์ถึงเดือนเมษายนเนื่องจาก "ฤดูเผา" — การเผาเศษพืชทางการเกษตรทั่วภาคเหนือของไทยและพม่า AQI มักถึง 150-300 (PM2.5 75-200 µg/m³) ผู้พักอาศัยระยะยาวจำนวนมากออกไปทะเลหรือต่างประเทศในช่วงนี้ ส่วนที่เหลือของปี (พฤษภาคม-มกราคม) คุณภาพอากาศยอดเยี่ยม ถ้าคุณมีโรคหอบหืด COPD หรือไวต่อฝุ่นละออง ให้คำนึงถึงสิ่งนี้ในการตัดสินใจของคุณ'],
    ['q' => 'มีงูหรือสัตว์ป่าอันตรายในปายไหม?',
     'a' => 'มี — งูพิษ (งูเห่า งูสามเหลี่ยม งูจงอาง) อาศัยอยู่ในพื้นที่ชนบทของปาย ส่วนใหญ่อาศัยในป่าและหญ้าและหลีกเลี่ยงมนุษย์ มาตรการป้องกันมาตรฐาน: สวมรองเท้าหุ้มเมื่อเดินกลางแจ้ง ใช้ไฟฉายในตอนกลางคืน เคลียร์พืชรอบบ้านของคุณ อย่าหยิบของในกองไม้หรือใต้ก้อนหินโดยไม่มอง ในการดำเนินงาน 10 ปีในปาย ทั้งพนักงานหรือผู้ซื้อของเราไม่มีใครถูกกัด โรงพยาบาลปายเก็บยาต้านพิษสำหรับงูที่พบบ่อย ข้อกังวลอื่นๆ: แมงป่อง (รุนแรงไม่บ่อย เจ็บ) ตะขาบ และยุงพาหะไข้เลือดออกในช่วงฤดูฝน'],
] : [
    ['q' => 'Is Pai, Thailand safe for foreigners in 2026?',
     'a' => 'Yes — Pai is one of the safest small towns in Thailand for foreign residents and visitors. Crime against foreigners is rare and almost always opportunistic theft of unattended belongings. Violent crime is very low. The Royal Thai Police maintain a station in town with English-speaking officers on rotation. The biggest practical safety considerations are road safety on Route 1095, motorbike accidents, and seasonal flooding in low-lying valleys.'],
    ['q' => 'What are the main safety risks in Pai for foreigners?',
     'a' => 'In rough order of frequency: (1) motorbike accidents, especially on the road to/from Chiang Mai, (2) opportunistic theft from unlocked bungalows or unattended scooters, (3) flooding in low-lying valleys during rainy season (June-October), (4) wildlife encounters in jungle plots — primarily snakes and biting insects, (5) earthquake risk (Mae Hong Son is in a low-magnitude active zone), (6) health emergencies requiring evacuation to Chiang Mai (3.5 hours by road).'],
    ['q' => 'Is the road from Chiang Mai to Pai dangerous?',
     'a' => 'Route 1095 has 762 curves and is the single biggest safety concern for newcomers. Drive it during daylight, in good weather, with a comfortable car. Avoid driving it after dark or on a motorbike unless you are an experienced rider familiar with mountain riding. Use seatbelts, take motion sickness medication if you\'re prone to it, and book a private car or van rather than a rental scooter for the journey. The Pai Airport (PYY) offers a 25-minute alternative when flights are running.'],
    ['q' => 'What is medical care like in Pai? What happens in an emergency?',
     'a' => 'Pai Hospital handles routine care, minor injuries, and stabilisation. For anything serious — major accidents, surgery, complex conditions — patients are transferred to Chiang Mai (Maharaj Nakorn Hospital, Bangkok Hospital Chiang Mai, or Chiang Mai Ram). Plan for this: a 3.5-hour ground transfer is the reality. Foreign residents should hold international health insurance covering Thailand and ideally air ambulance evacuation. The closest air ambulance service is in Chiang Mai (~45-minute flight to Pai airport when weather permits).'],
    ['q' => 'Is Pai safe for solo female travelers and residents?',
     'a' => 'Pai has a long-established reputation as one of the safer towns in Thailand for solo women. Many foreign women live there long-term. Standard precautions apply: don\'t walk down dark unlit lanes alone late at night, don\'t leave drinks unattended at the bars on Walking Street, lock your bungalow even during short trips. The expat community is well-connected — joining the Pai expat Facebook groups before you arrive is the fastest way to plug into a support network.'],
    ['q' => 'What about flooding and natural disasters in Pai?',
     'a' => 'Pai experiences significant rainfall June-October. Low-lying plots near the Pai River and tributaries can flood — the 2005 and 2011 floods reached unexpected elevations and surprised long-time residents. Always check flood history before buying land, and inspect any plot in late August during peak rainy season. Earthquakes are rare but possible (Mae Hong Son is in a low-magnitude active zone — the 2014 Chiang Rai 6.3 quake was felt in Pai). Forest fires are a concern in March-April; "burning season" smoke air quality drops to AQI 150-300 in March.'],
    ['q' => 'Is the air quality in Pai bad? What is burning season?',
     'a' => 'Pai has poor air quality from late February through April due to "burning season" — agricultural burning of crop residues across northern Thailand and Myanmar. AQI commonly reaches 150-300 (PM2.5 75-200 µg/m³). Many long-term residents leave for the coast or overseas during this period. The rest of the year (May-January) air quality is excellent. If you have asthma, COPD, or are sensitive to particulate matter, factor this into your decision.'],
    ['q' => 'Are there snakes or dangerous wildlife in Pai?',
     'a' => 'Yes — venomous snakes (cobras, kraits, vipers) inhabit Pai\'s rural areas. Most live in jungle and grass and avoid humans. Standard precautions: wear closed shoes when walking outdoors, use a torch at night, clear vegetation around your house, never reach into woodpiles or under stones blindly. In 10 years of operating in Pai, neither of our staff nor any of our buyers has been bitten. Pai Hospital stocks antivenom for the common species. Other concerns: scorpions (rarely fatal, painful), centipedes, and dengue-carrying mosquitoes during rainy season.'],
];

$breadcrumbs = [
    ['name' => $is_th ? 'หน้าหลัก' : 'Home',  'url' => lang_abs_url('/')],
    ['name' => $is_th ? 'คู่มือผู้ซื้อ' : "Buyer's Guide", 'url' => lang_abs_url('/guide/buying-land-thailand')],
    ['name' => $is_th ? 'ปายปลอดภัยสำหรับชาวต่างชาติไหม' : 'Is Pai Safe for Foreigners', 'url' => lang_abs_url('/guide/' . $slug)],
];

$meta_title = $is_th
    ? 'ปายปลอดภัยสำหรับชาวต่างชาติไหม? 2569'
    : 'Is Pai Safe for Foreigners? 2026';
$meta_desc  = $is_th
    ? 'คู่มือเขียนโดยคนท้องถิ่นเกี่ยวกับความปลอดภัยในปายสำหรับชาวต่างชาติ: อาชญากรรม ถนน สุขภาพ น้ำท่วม คุณภาพอากาศ สัตว์ป่า'
    : 'Locally-written guide to safety in Pai for foreigners. Crime, road safety, healthcare, flooding, air quality, wildlife — what to expect.';

doc_head([
    'title'       => $meta_title,
    'description' => $meta_desc,
    'keywords'    => $is_th
        ? 'ปายปลอดภัยไหม, ปายความปลอดภัยชาวต่างชาติ, ปายอาชญากรรม, ปายโรงพยาบาล, ปายคุณภาพอากาศ, ฤดูเผาปาย'
        : 'is Pai safe, Pai Thailand safety foreigners, Pai expat safety, Pai crime, Pai healthcare, Pai air quality, burning season Pai',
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
      <span style="color:rgba(255,255,255,0.8)"><?= $is_th ? 'ปายปลอดภัยไหม?' : 'Is Pai Safe?' ?></span>
    </nav>
    <p class="eyebrow" style="color:var(--gold);margin-bottom:16px"><?= $is_th ? 'คู่มือเชิงปฏิบัติ' : 'Practical Guide' ?></p>
    <h1><?= $is_th ? 'ปายปลอดภัยสำหรับชาวต่างชาติไหม? ' : 'Is Pai Safe for Foreigners? ' ?><span style="font-weight:200"><?= $is_th ? 'คำตอบจากคนท้องถิ่นที่ตรงไปตรงมา' : 'An Honest Local Answer.' ?></span></h1>
    <p class="guide-lede" style="color:rgba(255,255,255,0.75);font-size:1.0625rem;max-width:660px;margin-top:16px"><?= $is_th
      ? 'ปลอดภัย — แต่มีข้อแม้เฉพาะที่บล็อกท่องเที่ยวจากกรุงเทพฯ จะไม่บอกคุณ หลังจากใช้ชีวิตในปายเป็นเวลาทศวรรษ นี่คือมุมมองของคนท้องถิ่นที่ไม่ปกปิด: ความเสี่ยงจริง สิ่งที่เกินจริง และวิธีที่ผู้พักอาศัยระยะยาวจัดการ'
      : "Yes — but with specific caveats no Bangkok travel-blog will tell you. After a decade living in Pai, here's the unvarnished local view: the real risks, the overstated ones, and how long-term residents handle them."
    ?></p>
    <div class="meta">
      <span class="meta-item">📅 <?= $is_th ? 'อัปเดต' : 'Updated' ?> <?= date('F Y') ?></span>
      <span class="meta-item">⏱ <?= $is_th ? 'อ่าน 11 นาที' : '11 min read' ?></span>
      <span class="meta-item">🛡 <?= $is_th ? 'คู่มือความปลอดภัย' : 'Safety Guide' ?></span>
    </div>
  </div>
</div>

<div class="container guide-layout">
  <article class="guide-content">

  <?php if ($is_th): ?>

    <p>ปายเป็นเมืองเล็กที่ปลอดภัยที่สุดแห่งหนึ่งในประเทศไทย นั่นคือคำตอบสั้นๆ คำตอบยาวๆ — ซึ่งสำคัญหากคุณกำลังพิจารณาย้ายมาที่นี่ ซื้อที่ดิน หรือลงหลักปักฐานในระยะยาว — ครอบคลุมความเสี่ยงเฉพาะหกประการ: ความปลอดภัยบนถนน อุบัติเหตุรถจักรยานยนต์ การขโมย น้ำท่วม คุณภาพอากาศในช่วงฤดูเผา และคำถามเรื่องการอพยพทางการแพทย์ ส่วนใหญ่จัดการได้ด้วยสามัญสำนึกเดียวกับที่คุณจะใช้ที่ใดก็ตาม สิ่งหนึ่ง (ฤดูเผา) เป็นจุดตัดสินใจสำหรับบางคนอย่างแท้จริง</p>

    <div class="callout">
      <div class="callout-title">ข่าวพาดหัวที่ตรงไปตรงมา</div>
      <p>ในการดำเนินงานสิบปีในปาย เราไม่เคยเห็นอาชญากรรมรุนแรงต่อผู้ซื้อของเรา เราเห็นอุบัติเหตุรถจักรยานยนต์ เหตุฉุกเฉินทางการแพทย์ที่ร้ายแรงสามครั้ง (ทุกครั้งอพยพไปเชียงใหม่สำเร็จ) น้ำท่วมรุนแรงหนึ่งครั้ง (2554) และคุณภาพอากาศในเดือนมีนาคมที่ยากลำบากหลายปี รูปแบบตรงกับที่คนท้องถิ่นบอก: ปายปลอดภัยในแบบที่นักท่องเที่ยวตะวันตกส่วนใหญ่กังวล และเสี่ยงในแบบที่พวกเขาไม่</p>
    </div>

    <h2 id="crime">อาชญากรรม — โดยทั่วไปต่ำมาก</h2>
    <p>อาชญากรรมรุนแรงต่อชาวต่างชาติในปายเกิดขึ้นน้อยจนเป็นเสียงรบกวนทางสถิติ ตำรวจแห่งชาติไทยมีสถานีในเมืองพร้อมเจ้าหน้าที่พูดภาษาอังกฤษหมุนเวียน การจับกุมที่เกี่ยวข้องกับยาเสพติดเกิดขึ้นจริง — ชื่อเสียงของปายในฐานะเมืองสำหรับนักท่องเที่ยวแบ็คแพ็คมีแต่ดึงดูดทั้งผู้ใช้แบบไม่จริงจังและการดำเนินการสายลับ — และกฎหมายยาเสพติดของไทยเข้มงวด อยู่ห่างจากเรื่องนี้โดยสิ้นเชิงหากคุณตั้งใจจะอยู่ที่นี่ในระยะยาว</p>
    <p>การขโมยทรัพย์สินพบบ่อยกว่าแต่เกือบจะเป็นโอกาสเสมอ: บ้านพักที่ไม่ล็อก สกูตเตอร์ที่ทิ้งไว้ติดเครื่องนอกร้านกาแฟ โทรศัพท์ที่ทิ้งไว้บนโต๊ะบาร์ การแก้ไขเหมือนที่ใดก็ตาม — ล็อกของ อย่าทิ้งของมีค่าให้เห็นชัด อย่าทำตัวเป็นเป้าหมายง่าย</p>

    <h2 id="road">ความปลอดภัยบนถนน — ความเสี่ยงที่แท้จริง</h2>
    <p>โค้ง 762 โค้งบนทางหลวง 1095 ระหว่างเชียงใหม่และปายเป็นข้อกังวลด้านความปลอดภัยที่ใหญ่ที่สุดสำหรับผู้มาใหม่ ถนนปูดีและคนขับชาวไทยรู้จักดี แต่แคบ โค้งมาเร็ว และไม่มีราวกั้นในหลายช่วง <strong>ขับในเวลากลางวัน ในสภาพอากาศดี ในรถที่คุณไว้ใจ</strong> หลีกเลี่ยงในเวลากลางคืนหรือฝนตกหนักเว้นแต่คุณมีประสบการณ์ขับรถในท้องถิ่น</p>
    <p>อุบัติเหตุรถจักรยานยนต์ในเมืองเป็นข้อกังวลที่สอง ถ้าคุณไม่ใช่ผู้ขับขี่ที่มีประสบการณ์ อย่าเช่าสกูตเตอร์ ถนนนักท่องเที่ยวของปายมีหลุม โค้งบอด และนักท่องเที่ยวที่ไม่ควรอยู่บนรถจักรยานยนต์เช่นกัน สวมหมวกกันน็อก — กฎหมายไทยกำหนด ประกันนักท่องเที่ยวต่างชาติมักไม่จ่ายโดยไม่มีหมวก</p>

    <h2 id="medical">การดูแลทางการแพทย์และการอพยพ</h2>
    <p>โรงพยาบาลปาย (โรงพยาบาลอำเภอปาย) ดูแลการรักษาทั่วไป การบาดเจ็บเล็กน้อย วัคซีน และการรักษาเสถียร เป็นโรงพยาบาลอำเภอเล็กๆ สำหรับสิ่งที่ร้ายแรง — การผ่าตัดใหญ่ หัวใจซับซ้อน บาดเจ็บรุนแรง การรักษามะเร็งขั้นสูง — ผู้ป่วยจะถูกย้ายไปเชียงใหม่ ตัวเลือกที่เป็นจริง:</p>
    <ul>
      <li><strong>โรงพยาบาลมหาราชนครเชียงใหม่</strong> — โรงพยาบาลรัฐขนาดใหญ่ ดีสำหรับเคสซับซ้อน ค่าใช้จ่ายต่ำกว่า รอนานกว่า</li>
      <li><strong>โรงพยาบาลกรุงเทพเชียงใหม่</strong> — เอกชน คุณภาพสูง พูดภาษาอังกฤษ แพงโดยไม่มีประกัน</li>
      <li><strong>โรงพยาบาลเชียงใหม่ราม</strong> — เอกชน ระดับกลางที่ดี</li>
    </ul>
    <p>เวลาโอนย้าย 3.5 ชั่วโมงเป็นความจริงเชิงโครงสร้างของการใช้ชีวิตในปาย หากคุณมีโรคเรื้อรังที่อาจต้องการการแทรกแซงเร่งด่วน (หัวใจ ความเสี่ยงโรคหลอดเลือดสมอง โรคหอบหืดรุนแรง) คิดให้หนัก ผู้พักอาศัยในปายอายุ 60+ จำนวนมากเก็บอพาร์ทเมนต์ในเชียงใหม่ไว้ในช่วงฤดูเผาและสำหรับการเข้าถึงทางการแพทย์</p>
    <p>ประกันสุขภาพ: ทำประกันระหว่างประเทศที่ครอบคลุมประเทศไทยและรถพยาบาลทางอากาศ สนามบินปาย (PYY) รับเครื่องบินเล็กเมื่อสภาพอากาศเอื้ออำนวย การโอนย้ายแบบเครื่องบินไปเชียงใหม่ใช้เวลาประมาณ 45 นาทีเทียบกับ 3.5 ชั่วโมงโดยรถยนต์</p>

    <h2 id="flooding">น้ำท่วมและภัยธรรมชาติ</h2>
    <p>ฤดูฝนของปายอยู่ระหว่างเดือนมิถุนายนถึงตุลาคม แม่น้ำปายและสาขาอาจสูงขึ้นอย่างน่าตกใจ — น้ำท่วมปี 2548 และ 2554 สูงเกินคาด ถ้าคุณกำลังซื้อที่ดิน นี่เป็นความเสี่ยงที่ซื้อได้: หลีกเลี่ยงที่ดินใกล้แม่น้ำและพื้นหุบเขาที่ต่ำซึ่งระบายน้ำไม่ดี ตรวจสอบที่ดินในช่วงปลายเดือนสิงหาคมที่ฝนสูงสุดเสมอ สิ่งที่ดูเหมือนทุ่งหญ้าแห้งในเดือนกุมภาพันธ์อาจอิ่มน้ำในเดือนสิงหาคม</p>
    <p>แผ่นดินไหวเกิดขึ้นไม่บ่อยแต่จังหวัดแม่ฮ่องสอนอยู่ในเขตที่มีรอยเลื่อนระดับต่ำ แผ่นดินไหวเชียงรายขนาด 6.3 ปี 2557 รู้สึกได้ในปายแต่ไม่ก่อให้เกิดความเสียหายอย่างมีนัยสำคัญ สร้างตามมาตรฐานก่อสร้างของไทย (ซึ่งสมมติว่ามีโหลดแผ่นดินไหวในภูมิภาคนี้) แล้วคุณจะปลอดภัย</p>

    <h2 id="air">ฤดูเผา — จุดตัดสินใจที่แท้จริง</h2>
    <p>ตั้งแต่ปลายเดือนกุมภาพันธ์ถึงเดือนเมษายน คุณภาพอากาศทั่วภาคเหนือของไทยและพม่าใกล้เคียงลดลงอย่างน่าตกใจเนื่องจากการเผาทางการเกษตร ปายอยู่ในแอร์เชดนี้ ค่า AQI 150-300 (PM2.5 75-200 µg/m³) เป็นปกติในช่วงสัปดาห์สูงสุด บางวันถึง 400+ ผู้พักอาศัยระยะยาวมักจะออกไปในช่วง 6-8 สัปดาห์นี้ — ไปหัวหิน ภูเก็ต เกาะลันตา หรือต่างประเทศ</p>
    <p>หากคุณมีโรคหอบหืด COPD ภูมิแพ้รุนแรง หรือคุณเพียงแค่ให้คุณค่ากับอากาศสะอาด คำนึงถึงสิ่งนี้ในการตัดสินใจของคุณอย่างซื่อตรง ส่วนที่เหลือของปี — พฤษภาคมถึงมกราคม — คุณภาพอากาศในปายยอดเยี่ยม แต่คุณภาพในเดือนมีนาคมแย่พอที่ผู้ซื้อบางรายเปลี่ยนใจหลังจากประสบ</p>

    <h2 id="wildlife">สัตว์ป่า — ส่วนใหญ่หลีกเลี่ยงได้</h2>
    <p>พื้นที่ชนบทของปายมีงูพิษ (งูเห่า งูสามเหลี่ยม สายพันธุ์งูจงอางหลายชนิด) แต่การพบเจอพบไม่บ่อย กฎมาตรฐาน: สวมรองเท้าหุ้มกลางแจ้ง ใช้ไฟฉายในตอนกลางคืน เคลียร์พืชรอบบ้าน อย่าหยิบของในกองไม้หรือใต้หินโดยไม่มอง โรงพยาบาลปายเก็บยาต้านพิษสำหรับงูที่พบบ่อย ในรอบ 10 ปี เราไม่มีเหตุการณ์ผู้ซื้อถูกงูกัดเลย</p>
    <p>ข้อกังวลในชนบทอื่นๆ: แมงป่อง (เจ็บ ไม่ค่อยอันตราย) ตะขาบ (กัดน่ากลัว) และยุงพาหะไข้เลือดออกในช่วงฤดูฝน มุ้งกันยุง ตาข่ายหน้าต่าง และการจัดการน้ำขังรอบบ้านจัดการเรื่องส่วนใหญ่ได้</p>

    <h2 id="women">ผู้พักอาศัยหญิงเดี่ยว</h2>
    <p>ปายมีชุมชนผู้พักอาศัยหญิงเดี่ยวที่จัดตั้งดี — ทั้งชาวต่างชาติและไทย มาตรการป้องกันมาตรฐานใช้ได้: ล็อกบ้านพัก ดูแลเครื่องดื่มของคุณในบาร์ อย่าเดินตามถนนที่ไม่มีไฟส่องเดี่ยวในเวลาดึก กลุ่ม Facebook ของชาวต่างชาติสำหรับปายมีการใช้งานและช่วยเหลือ — เข้าร่วมก่อนคุณมาถึง ผู้ซื้อหญิงของเราหลายคนรายงานว่าปายรู้สึกปลอดภัยกว่าเมืองที่พวกเขามาจาก</p>

    <h2 id="bottom-line">สรุปสุดท้าย</h2>
    <p>หากคุณย้ายมาจากเมืองตะวันตก ปายปลอดภัยกว่าที่คุณคุ้นเคยในแง่มุมส่วนใหญ่ ข้อยกเว้นคือถนนเชียงใหม่ ความเสี่ยงรถจักรยานยนต์ และคุณภาพอากาศในฤดูเผา ไม่มีข้อใดในข้อเหล่านี้เป็นเหตุผลที่จะไม่ย้ายมาที่นี่ — เป็นเหตุผลที่จะวางแผนตามนั้น ผู้พักอาศัยระยะยาวส่วนใหญ่ลงตัวในจังหวะ: ขับอย่างระมัดระวัง สร้างเหนือเส้นน้ำท่วม ออกในเดือนมีนาคม ทำประกันที่ดี</p>

  <?php else: ?>

    <p>Pai is one of the safest small towns in Thailand. That's the short answer. The longer answer — which matters if you're considering moving here, buying land, or settling for the long term — covers six specific risks: road safety, motorbike accidents, theft, flooding, air quality during burning season, and the medical evacuation question. Most are manageable with the same common sense you'd apply anywhere; one (burning season) is genuinely a deal-breaker for some people.</p>

    <div class="callout">
      <div class="callout-title">The Honest Headline</div>
      <p>In ten years operating in Pai we've seen zero violent crime against our buyers. We've seen motorbike accidents, three serious medical emergencies (all evacuated to Chiang Mai successfully), one severe flood (2011), and many years of difficult March air quality. The pattern matches what locals tell you: Pai is safe in the ways most Western travellers worry about, and risky in the ways they don't.</p>
    </div>

    <h2 id="crime">Crime — Generally Very Low</h2>
    <p>Violent crime against foreigners in Pai is rare to the point of being statistical noise. The Royal Thai Police maintain a station in town with English-speaking officers on rotation. Drug-related arrests do happen — Pai's reputation as a backpacker town historically attracted both casual users and undercover operations — and Thai drug law is strict. Stay out of that scene entirely if you're settling here long-term.</p>
    <p>Property theft is more common but almost always opportunistic: an unlocked bungalow, a scooter left running outside a coffee shop, a phone left on a bar table. The fix is the same as anywhere — lock things, don't leave valuables in plain sight, don't make yourself the easy target.</p>

    <h2 id="road">Road Safety — The Real Risk</h2>
    <p>The 762 curves on Route 1095 between Chiang Mai and Pai are the single biggest safety concern for newcomers. The road is well-paved and Thai drivers know it intimately, but it's narrow, the curves come fast, and there are no guardrails on many stretches. <strong>Drive it in daylight, in good weather, in a car you trust.</strong> Avoid it after dark or in heavy rain unless you have local driving experience.</p>
    <p>Motorbike accidents in town are the second concern. If you're not an experienced rider, don't rent a scooter. Pai's tourist roads have potholes, blind corners, and tourists who shouldn't be on bikes either. Wear a helmet — Thai law requires it, foreign tourist insurance often won't pay out without one.</p>

    <h2 id="medical">Medical Care and Evacuation</h2>
    <p>Pai Hospital (Pai District Hospital) handles routine care, minor injuries, vaccinations, and stabilisation. It's a small district hospital. For anything serious — major surgery, complex cardiac, severe trauma, advanced cancer treatment — patients are transferred to Chiang Mai. Realistic options:</p>
    <ul>
      <li><strong>Maharaj Nakorn Chiang Mai Hospital</strong> — large public hospital, good for complex cases, lower cost, longer waits.</li>
      <li><strong>Bangkok Hospital Chiang Mai</strong> — private, high quality, English-speaking, expensive without insurance.</li>
      <li><strong>Chiang Mai Ram Hospital</strong> — private, good middle ground.</li>
    </ul>
    <p>The 3.5-hour transfer time is the structural reality of living in Pai. If you have a chronic condition that may need urgent intervention (heart, stroke risk, severe asthma), think hard about this. Many long-term Pai residents in their 60s+ keep an apartment in Chiang Mai for the burning season and for medical accessibility.</p>
    <p>Health insurance: get international cover that includes Thailand and ideally air ambulance evacuation. Pai Airport (PYY) takes light aircraft when weather allows; a fixed-wing transfer to Chiang Mai is roughly 45 minutes vs 3.5 hours by road.</p>

    <h2 id="flooding">Flooding and Natural Disasters</h2>
    <p>Pai's rainy season runs June through October. The Pai River and its tributaries can rise dramatically — the 2005 and 2011 floods reached elevations that surprised everyone. If you're buying land, this is a buyable risk: simply avoid plots near rivers and low-lying valley floors with poor drainage. Always inspect a plot in late August at peak rains; what looks like a dry meadow in February can be saturated in August.</p>
    <p>Earthquakes are rare but the Mae Hong Son province sits in a low-magnitude active fault zone. The 2014 Chiang Rai 6.3 magnitude quake was felt in Pai but caused no significant damage. Build to Thai building code (which assumes seismic loads in this region) and you'll be fine.</p>

    <h2 id="air">Burning Season — The Genuine Deal-Breaker</h2>
    <p>From late February through April, air quality across Northern Thailand and adjacent Myanmar drops dramatically due to agricultural burning. Pai is in this airshed. AQI readings of 150-300 (PM2.5 75-200 µg/m³) are normal during peak weeks; some days reach 400+. Long-term residents commonly leave for these 6-8 weeks — to Hua Hin, Phuket, Koh Lanta, or overseas.</p>
    <p>If you have asthma, COPD, severe allergies, or you simply value clean air, factor this into your decision honestly. The rest of the year — May through January — air quality in Pai is excellent. But the March quality is bad enough that some buyers reverse their decision after experiencing it.</p>

    <h2 id="wildlife">Wildlife — Mostly Avoidable</h2>
    <p>Pai's rural areas have venomous snakes (cobras, kraits, several viper species) but encounters are rare. Standard rules: wear closed shoes outside, use a torch at night, clear vegetation around your house, never reach into woodpiles or under rocks blindly. Pai Hospital stocks antivenom for the common species. In 10 years we've had zero buyer snake-bite incidents.</p>
    <p>Other rural concerns: scorpions (painful, rarely dangerous), centipedes (nasty bite), and dengue-carrying mosquitoes during rainy season. Mosquito nets, screens on windows, and standing-water management around the house handle most of this.</p>

    <h2 id="women">Solo Female Residents</h2>
    <p>Pai has a well-established community of solo female residents — both expat and Thai. The standard precautions apply: lock your bungalow, watch your drink in bars, don't walk unlit lanes alone late at night. The expat Facebook groups for Pai are active and helpful — join them before you arrive. Many of our female buyers report Pai feels safer than the city they came from.</p>

    <h2 id="bottom-line">The Bottom Line</h2>
    <p>If you're moving from a Western city, Pai is safer than what you're used to in most respects. The exceptions are the Chiang Mai road, motorbike risk, and burning season air. None of these are reasons not to move here — they're reasons to plan accordingly. Most long-term residents settle into a rhythm: drive carefully, build above flood lines, leave for March, get good insurance.</p>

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
    cta_section('คิดที่จะลงหลักปักฐานในปาย?', 'เราจะตอบคำถามเฉพาะเจาะจง — เกี่ยวกับที่ดิน เกี่ยวกับการขนส่ง เกี่ยวกับชีวิตประจำวันที่แท้จริง ไม่มีแรงกดดันการขาย แค่การสนทนาในท้องถิ่น');
else:
    cta_section('Thinking about settling in Pai?', 'We\'ll answer any specific question — about land, about logistics, about what daily life is actually like. No sales pressure, just a local conversation.');
endif; ?>
<?php footer(); wa_sticky(); ?>
</body></html>
