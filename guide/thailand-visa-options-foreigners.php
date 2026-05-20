<?php
require_once __DIR__ . '/../src/lib/config.php';
require_once __DIR__ . '/../src/lib/i18n.php';
require_once __DIR__ . '/../src/lib/seo.php';
require_once __DIR__ . '/../src/components/layout.php';

$slug = 'thailand-visa-options-foreigners';
$is_th = is_th();

$faqs = $is_th ? [
    ['q' => 'ฉันต้องใช้วีซ่าอะไรเพื่ออาศัยในปาย ประเทศไทย ระยะยาว?',
     'a' => 'คุณต้องการวีซ่าพำนักระยะยาว ไม่ใช่วีซ่านักท่องเที่ยว ตัวเลือกหลักสี่ประการสำหรับผู้พักอาศัยชาวต่างชาติในปี 2569 คือ: (1) วีซ่าผู้พำนักระยะยาว (LTR) — 10 ปี สำหรับผู้เกษียณ พนักงานทำงานทางไกลที่มีรายได้ 80,000 ดอลลาร์สหรัฐขึ้นไปต่อปี และผู้มีทรัพย์สินสูง (2) วีซ่า Thailand Privilege (เดิมคือ Thailand Elite) — 5-20 ปี สมาชิกชำระเริ่มประมาณ 900,000 บาท (3) วีซ่าเกษียณอายุ (Non-Immigrant O-A) — ต่ออายุได้ 1 ปี อายุ 50 ปีขึ้นไป สำหรับผู้ที่ตรงตามข้อกำหนดทางการเงิน (4) DTV (Destination Thailand Visa) — เข้าออกหลายครั้ง 5 ปีสำหรับนักท่องเที่ยวดิจิทัลและผู้เข้าร่วมโครงการ Soft Power ไม่มีวีซ่าใดเหล่านี้ผูกกับการเป็นเจ้าของที่ดิน และไม่มีวีซ่าใดให้สิทธิ์ชาวต่างชาติเป็นเจ้าของที่ดินกรรมสิทธิ์'],
    ['q' => 'ฉันสามารถซื้อที่ดินในประเทศไทยด้วยวีซ่านักท่องเที่ยวได้หรือไม่?',
     'a' => 'ได้ — ไม่มีข้อกำหนดให้ถือวีซ่าพำนักระยะยาวเพื่อทำสัญญาเช่า 30 ปีหรือโครงสร้างที่ดินทางกฎหมายอื่นๆ คุณสามารถลงนามในสัญญาเช่าขณะที่อยู่ในประเทศโดยใช้วีซ่านักท่องเที่ยว อย่างไรก็ตาม คุณไม่สามารถอาศัยในประเทศไทยระยะยาวด้วยวีซ่านักท่องเที่ยวเข้า (โดยทั่วไป 30-60 วันต่อครั้ง) ดังนั้นผู้ซื้อส่วนใหญ่จึงขอวีซ่าพำนักระยะยาวประมาณเวลาเดียวกับที่ซื้อที่ดิน การจดทะเบียนสำนักงานที่ดินไม่ต้องใช้วีซ่าประเภทใดเป็นพิเศษ — เพียงแค่หนังสือเดินทางและหลักฐานยืนยันตัวตน'],
    ['q' => 'วีซ่า LTR คืออะไร และดีสำหรับเจ้าของที่ดินในปายไหม?',
     'a' => 'วีซ่าผู้พำนักระยะยาว (LTR) เปิดตัวในปี 2565 ให้วีซ่า 10 ปีสำหรับสี่หมวดหมู่: พลเมืองโลกที่มีฐานะ (ทรัพย์สินมากกว่า 1 ล้านดอลลาร์สหรัฐ) ผู้เกษียณที่มีฐานะ (อายุ 50 ปีขึ้นไปพร้อมรายได้รับจ่ายมากกว่า 80,000 ดอลลาร์/ปี) ผู้เชี่ยวชาญทำงานจากประเทศไทย (พนักงานทางไกลที่มีรายได้มากกว่า 80,000 ดอลลาร์/ปี) และผู้เชี่ยวชาญที่มีทักษะสูง ประโยชน์: ความถูกต้อง 10 ปี เข้าหลายครั้ง รายงาน 90 วันที่ง่ายขึ้น (รายปีแทนที่จะเป็นทุก 90 วัน) สิทธิประโยชน์ทางภาษีสำหรับรายได้นอกประเทศ และใบอนุญาตทำงานดิจิทัลรวมอยู่ในหมวดทำงานจากประเทศไทย สำหรับพนักงานทางไกลในปายและผู้เกษียณที่มีฐานะ นี่เป็นตัวเลือกระยะยาวที่คุ้มต้นทุนที่สุด'],
    ['q' => 'วีซ่า Thailand Privilege ราคาเท่าไหร่ในปี 2569?',
     'a' => 'วีซ่า Thailand Privilege (เปลี่ยนชื่อจาก Thailand Elite ในปี 2566) เริ่มต้นที่ 900,000 บาทสำหรับสมาชิก Gold 5 ปี และสูงสุดที่ 5,000,000 บาทสำหรับ Diamond Reserve 20 ปี ทุกระดับรวมวีซ่าพำนักระยะยาว บริการเชื่อมต่อสนามบินของรัฐบาล และสิทธิประโยชน์ด้านวิถีชีวิตต่างๆ ระดับ Gold 5 ปีเป็นที่นิยมที่สุดสำหรับชาวต่างชาติที่ซื้อที่ดินในปายซึ่งไม่มีคุณสมบัติสำหรับ LTR เป็นค่าใช้จ่ายล้วนๆ — ไม่มีข้อกำหนดด้านรายได้หรือทรัพย์สิน'],
    ['q' => 'ฉันสามารถขอวีซ่าเกษียณอายุเพื่ออาศัยในปายได้หรือไม่?',
     'a' => 'ได้ ถ้าคุณอายุ 50 ปีขึ้นไป วีซ่า Non-Immigrant O-A (เกษียณ) ต้องการ: 800,000 บาทในบัญชีธนาคารไทย (ถือ 2 เดือนก่อนยื่น 3 เดือนหลัง) หรือพิสูจน์รายได้ต่อเดือน 65,000 บาทขึ้นไป (พร้อมเอกสารจากประเทศบ้านเกิด) หรือรวมกันรวม 800,000 บาทต่อปี ต่ออายุได้ทุกปี ประกันสุขภาพคุ้มครอง 100,000 ดอลลาร์สหรัฐเป็นข้อบังคับ ภูมิอากาศ ค่าครองชีพ และจังหวะของปายทำให้เป็นจุดหมายปลายทางยอดนิยมสำหรับผู้ถือวีซ่าเกษียณ'],
    ['q' => 'DTV (Destination Thailand Visa) คืออะไร และเหมาะกับผู้ซื้อที่ดินในปายหรือไม่?',
     'a' => 'DTV เป็นวีซ่าเข้าออกหลายครั้ง 5 ปีที่เปิดตัวในปี 2567 สำหรับพนักงานทางไกล ฟรีแลนซ์ และผู้เข้าร่วม "Soft Power" (คนเรียนทำอาหารไทย มวยไทย แพทย์แผนไทย ฯลฯ) แต่ละครั้งที่เข้าอนุญาตให้พำนัก 180 วัน และวีซ่าสามารถต่ออีก 180 วันจากภายในประเทศไทย ค่าใช้จ่าย: 10,000 บาท ข้อกำหนดด้านรายได้ประมาณ 500,000 บาทในเงินออมหรือรายได้ สำหรับนักท่องเที่ยวดิจิทัลที่ซื้อที่ดินในปายซึ่งไม่ต้องการระดับรายได้ที่สูงของ LTR DTV เป็นตัวเลือกที่ยืดหยุ่นที่สุด'],
    ['q' => 'การเป็นเจ้าของที่ดินในประเทศไทยให้สิทธิพำนักหรือสัญชาติแก่ฉันหรือไม่?',
     'a' => 'ไม่ การเป็นเจ้าของที่ดิน (หรือสัญญาเช่าระยะยาว) ไม่ให้สิทธิพำนักหรือวีซ่าใดๆ ในประเทศไทย สถานะวีซ่าและกรรมสิทธิ์ที่ดินเป็นเรื่องทางกฎหมายที่แยกกันโดยสิ้นเชิง คุณสามารถสูญเสียวีซ่าและยังคงถือสัญญาเช่าของคุณ คุณสามารถถือวีซ่า LTR 10 ปีและไม่มีที่ดิน ผู้พักอาศัยชาวต่างชาติในปายจำนวนมากจัดทั้งสองอย่างประมาณเวลาเดียวกันแต่เป็นกระบวนการอิสระ'],
    ['q' => 'ฉันต้องใช้วีซ่าเพื่อจดทะเบียนสัญญาเช่าที่สำนักงานที่ดินแม่ฮ่องสอนหรือไม่?',
     'a' => 'ไม่ สำนักงานที่ดินต้องการหนังสือเดินทาง หลักฐานยืนยันตัวตน เอกสารแหล่งที่มาของเงิน และสัญญาเช่า สถานะวีซ่าของคุณไม่ได้เป็นส่วนหนึ่งของการจดทะเบียนสัญญาเช่า เราได้จดทะเบียนสัญญาเช่าสำหรับผู้ซื้อที่อยู่ในประเทศไทยด้วยการยกเว้นวีซ่านักท่องเที่ยว วีซ่าธุรกิจ และวีซ่าพำนักระยะยาว — กระบวนการจดทะเบียนเหมือนกัน'],
] : [
    ['q' => 'What visa do I need to live in Pai, Thailand long term?',
     'a' => 'You need a long-stay visa, not a tourist visa. The four main options for foreign residents in 2026 are: (1) Long-Term Resident (LTR) Visa — 10 years, for retirees, remote workers earning $80K+, and high-net-worth individuals; (2) Thailand Privilege Visa (formerly Thailand Elite) — 5-20 years, paid membership starting around ฿900,000; (3) Retirement Visa (Non-Immigrant O-A) — 1 year renewable, age 50+, for those meeting financial requirements; (4) DTV (Destination Thailand Visa) — 5-year multi-entry for digital nomads and soft-power participants. None of these visas are tied to land ownership, and none give foreigners the right to own land freehold.'],
    ['q' => 'Can I buy land in Thailand on a tourist visa?',
     'a' => 'Yes — there is no requirement to hold a long-stay visa to enter into a 30-year leasehold or any other legal land structure. You can sign a lease while on a tourist entry. However, you cannot live in Thailand long-term on tourist entries (typically 30-60 days each), so most buyers obtain a long-stay visa around the same time they buy land. Land Office registration does not require a particular visa type — only your passport and proof of identity.'],
    ['q' => 'What is the LTR Visa and is it good for landowners in Pai?',
     'a' => 'The Long-Term Resident (LTR) Visa launched in 2022 offers a 10-year visa for four categories: Wealthy Global Citizens (US$1M+ assets), Wealthy Pensioners (age 50+ with US$80K+/yr passive income), Work-from-Thailand Professionals (remote workers earning US$80K+/yr), and Highly-Skilled Professionals. Benefits: 10-year validity, multiple re-entry, simplified 90-day reporting (annual instead), tax breaks on offshore income, and digital work permit included for the work-from-Thailand category. For Pai-based remote workers and wealthy retirees, this is the most cost-effective long-term option.'],
    ['q' => 'How much does the Thailand Privilege Visa cost in 2026?',
     'a' => 'The Thailand Privilege Visa (rebranded from Thailand Elite in 2023) starts at ฿900,000 for the 5-year Gold membership and goes up to ฿5,000,000 for the 20-year Diamond Reserve. All tiers include a long-stay visa, government concierge service at airports, and various lifestyle benefits. The 5-year Gold tier is the most popular for foreigners buying land in Pai who don\'t qualify for LTR. It\'s pure cost-of-stay — there\'s no income or asset requirement.'],
    ['q' => 'Can I get a retirement visa to live in Pai?',
     'a' => 'Yes, if you\'re 50 or over. The Non-Immigrant O-A (retirement) visa requires either: ฿800,000 in a Thai bank account (held for 2 months before application, 3 months after), or proof of monthly income of ฿65,000+ (with documentation from your home country), or a combination totalling ฿800,000 annually. Renewable yearly. Health insurance with US$100,000 cover is now mandatory. Pai\'s climate, cost of living, and pace make it a popular destination for retirement-visa holders.'],
    ['q' => 'What is the DTV (Destination Thailand Visa) and is it suitable for Pai land buyers?',
     'a' => 'The DTV is a 5-year multi-entry visa launched in 2024 for remote workers, freelancers, and "soft power" participants (people studying Thai cuisine, Muay Thai, traditional medicine, etc.). Each entry permits a 180-day stay, and the visa is renewable for another 180 days from inside Thailand. Cost: ฿10,000. Income requirement is roughly ฿500,000 in savings or income. For digital nomads buying land in Pai who don\'t want LTR\'s higher income threshold, DTV is now the most flexible option.'],
    ['q' => 'Does owning land in Thailand give me residency or citizenship?',
     'a' => 'No. Land ownership (or a long-term lease) does not grant any residency or visa rights in Thailand. Visa status and land tenure are entirely separate legal matters. You can lose your visa and still hold your lease; you can hold a 10-year LTR visa and have no land. Many foreign Pai residents arrange both around the same time but they are independent processes.'],
    ['q' => 'Do I need a visa to register a lease at the Mae Hong Son Land Office?',
     'a' => 'No. The Land Office requires your passport, proof of identity, the source-of-funds documentation, and the lease contract. Your visa status is not part of the lease registration. We\'ve registered leases for buyers on tourist exemptions, business visas, and long-stay visas — the registration process is the same.'],
];

$breadcrumbs = [
    ['name' => $is_th ? 'หน้าหลัก' : 'Home',  'url' => lang_abs_url('/')],
    ['name' => $is_th ? 'คู่มือผู้ซื้อ' : "Buyer's Guide", 'url' => lang_abs_url('/guide/buying-land-thailand')],
    ['name' => $is_th ? 'ตัวเลือกวีซ่าไทย' : 'Thailand Visa Options', 'url' => lang_abs_url('/guide/' . $slug)],
];

$meta_title = $is_th
    ? 'วีซ่าไทยสำหรับผู้ซื้อที่ดิน — 2569'
    : 'Thailand Visa Options for Land Buyers 2026';
$meta_desc  = $is_th
    ? 'LTR, Thailand Privilege, วีซ่าเกษียณ, DTV — วีซ่าพำนักระยะยาวใดเหมาะกับผู้ซื้อที่ดินเช่าในปาย เปรียบเทียบราคาและข้อกำหนด'
    : 'LTR, Thailand Privilege, Retirement, DTV — which long-stay visa pairs best with buying leasehold land in Pai. Costs and requirements compared.';

doc_head([
    'title'       => $meta_title,
    'description' => $meta_desc,
    'keywords'    => $is_th
        ? 'วีซ่าไทยชาวต่างชาติ, วีซ่า LTR ไทย, Thailand Privilege Visa, วีซ่าเกษียณไทย, DTV, วีซ่าพำนักระยะยาวไทย'
        : 'Thailand visa foreigners, LTR visa Thailand, Thailand Privilege Visa, retirement visa Thailand, DTV visa, long stay visa Thailand land',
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
.visa-table { width: 100%; border-collapse: collapse; margin: 24px 0; font-size: 0.85rem; }
.visa-table th { background: var(--forest-dark); color: var(--white); padding: 12px 14px; text-align: left; font-size: 0.7rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; }
.visa-table td { padding: 12px 14px; border-bottom: 1px solid var(--border); color: var(--text-mid); vertical-align: top; }
.visa-table tr:last-child td { border-bottom: none; }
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
      <span style="color:rgba(255,255,255,0.8)"><?= $is_th ? 'ตัวเลือกวีซ่า 2569' : 'Visa Options 2026' ?></span>
    </nav>
    <p class="eyebrow" style="color:var(--gold);margin-bottom:16px"><?= $is_th ? 'คู่มือพำนักระยะยาว · 2569' : 'Long-Stay Guide · 2026' ?></p>
    <h1><?= $is_th ? 'ตัวเลือกวีซ่าไทยสำหรับชาวต่างชาติ ' : 'Thailand Visa Options for Foreigners ' ?><span style="font-weight:200"><?= $is_th ? 'ที่ซื้อที่ดินในปาย' : 'Buying Land in Pai' ?></span></h1>
    <p class="guide-lede" style="color:rgba(255,255,255,0.75);font-size:1.0625rem;max-width:660px;margin-top:16px"><?= $is_th
      ? 'LTR, Privilege, เกษียณ, DTV — วีซ่าพำนักระยะยาวใดเหมาะที่สุดกับสัญญาเช่า 30 ปี? การเปรียบเทียบเชิงปฏิบัติจากตัวแทนในปายที่ทำงานกับผู้ซื้อทุกประเภทวีซ่า อัปเดต ' . date('F Y')
      : "LTR, Privilege, Retirement, DTV — which long-stay visa pairs best with a 30-year leasehold? A practical comparison from a Pai-based agent who has worked with buyers on every visa class. Updated " . date('F Y') . "."
    ?></p>
    <div class="meta">
      <span class="meta-item">📅 <?= $is_th ? 'อัปเดต' : 'Updated' ?> <?= date('F Y') ?></span>
      <span class="meta-item">⏱ <?= $is_th ? 'อ่าน 12 นาที' : '12 min read' ?></span>
      <span class="meta-item">🛂 <?= $is_th ? 'คู่มือวีซ่า' : 'Visa Guide' ?></span>
    </div>
  </div>
</div>

<div class="container guide-layout">
  <article class="guide-content">

  <?php if ($is_th): ?>

    <p>การเป็นเจ้าของที่ดินและสถานะวีซ่าเป็นเรื่องที่แยกกันโดยสิ้นเชิงในประเทศไทย คุณสามารถซื้อสัญญาเช่า 30 ปีโดยใช้วีซ่านักท่องเที่ยว คุณสามารถถือวีซ่า 10 ปีและไม่เป็นเจ้าของที่ดิน แต่ผู้ซื้อชาวต่างชาติเกือบทุกรายในปายจับคู่ทั้งสองอย่าง — และการเลือกวีซ่าผิดอาจทำให้คุณเสียค่าธรรมเนียม 500,000+ บาทโดยไม่จำเป็น หรือแย่กว่านั้น บังคับให้คุณออกจากประเทศทุก 60 วัน</p>

    <p>คู่มือนี้ครอบคลุมตัวเลือกวีซ่าพำนักระยะยาวเชิงปฏิบัติสี่ประการสำหรับชาวต่างชาติที่ลงหลักปักฐานในปายในปี 2569 พร้อมค่าใช้จ่าย ข้อกำหนด และข้อแลกเปลี่ยนที่เราได้เห็นจริงกับผู้ซื้อของเรา</p>

    <div class="callout">
      <div class="callout-title">สำคัญ</div>
      <p>กฎตรวจคนเข้าเมืองไทยเปลี่ยนแปลงบ่อย ยืนยันข้อกำหนดปัจจุบันกับสถานทูตไทยในประเทศบ้านเกิดของคุณหรือทนายความตรวจคนเข้าเมืองไทยที่ได้รับใบอนุญาตก่อนยื่นขอ ข้อมูลด้านล่างเป็นข้อมูลถูกต้อง ณ ' . date('F Y') . ' รายละเอียดเฉพาะอาจเปลี่ยนแปลง เราเป็นผู้เชี่ยวชาญด้านที่ดิน — เราไม่ใช่ที่ปรึกษาตรวจคนเข้าเมืองที่ได้รับใบอนุญาต และนี่ไม่ใช่คำแนะนำทางกฎหมาย</p>
    </div>

    <h2 id="comparison">เปรียบเทียบอย่างรวดเร็ว</h2>

    <table class="visa-table">
      <thead>
        <tr><th>วีซ่า</th><th>ระยะเวลา</th><th>ค่าใช้จ่าย</th><th>เหมาะสำหรับ</th></tr>
      </thead>
      <tbody>
        <tr><td><strong>วีซ่า LTR</strong></td><td>10 ปี</td><td>50,000 บาท</td><td>ผู้เกษียณที่มีรายได้รับจ่าย พนักงานทางไกล 80,000 ดอลลาร์/ปี ผู้มีฐานะ</td></tr>
        <tr><td><strong>Thailand Privilege</strong></td><td>5-20 ปี</td><td>900,000-5 ล้านบาท</td><td>ใครก็ตามที่ต้องการพำนักระยะยาวโดยไม่มีข้อกำหนดด้านรายได้/อายุ</td></tr>
        <tr><td><strong>เกษียณ (O-A/O-X)</strong></td><td>1 ปี ต่อ / 5 ปี</td><td>2,000-20,000 บาท</td><td>ผู้เกษียณอายุ 50+ มีบัญชีไทย 800,000 บาทหรือรายได้ 65,000/เดือน</td></tr>
        <tr><td><strong>DTV</strong></td><td>5 ปี เข้าหลายครั้ง</td><td>10,000 บาท</td><td>นักท่องเที่ยวดิจิทัล ฟรีแลนซ์ นักศึกษามวยไทย ทำอาหารไทย</td></tr>
      </tbody>
    </table>

    <h2 id="ltr">1. วีซ่า LTR — ตัวเลือกระยะยาวที่ดีที่สุด</h2>
    <p>วีซ่าผู้พำนักระยะยาว (LTR) เปิดตัวในปี 2565 และกลายเป็นมาตรฐานทองสำหรับชาวต่างชาติที่ตั้งใจจะลงหลักปักฐานในประเทศไทยอย่างจริงจัง ความถูกต้อง 10 ปี เข้าหลายครั้ง และรายงานรายปีแทนที่จะเป็น 90 วัน สี่หมวดหมู่:</p>

    <ul>
      <li><strong>พลเมืองโลกที่มีฐานะ</strong> — ทรัพย์สินมากกว่า 1 ล้านดอลลาร์สหรัฐ รายได้ปีมากกว่า 80,000 ดอลลาร์ การลงทุนในไทยมากกว่า 500,000 ดอลลาร์</li>
      <li><strong>ผู้เกษียณที่มีฐานะ</strong> — อายุ 50+ รายได้รับจ่ายปีมากกว่า 80,000 ดอลลาร์ (หรือรายได้ปีมากกว่า 40,000 ดอลลาร์บวกการลงทุนในไทยมากกว่า 250,000 ดอลลาร์)</li>
      <li><strong>ผู้เชี่ยวชาญทำงานจากประเทศไทย</strong> — พนักงานทางไกลที่มีรายได้มากกว่า 80,000 ดอลลาร์ต่อปี พร้อมประกันสุขภาพ รวมใบอนุญาตทำงานดิจิทัล</li>
      <li><strong>ผู้เชี่ยวชาญที่มีทักษะสูง</strong> — ทำงานให้นายจ้างไทยหรือต่างประเทศที่มีคุณสมบัติในอุตสาหกรรมเป้าหมาย</li>
    </ul>

    <p>ค่าใช้จ่ายคือ 50,000 บาทตลอด 10 ปี (เทียบกับ 900,000+ สำหรับ Thailand Privilege ตลอด 5 ปี) ภาษี: ภายใต้หมวดผู้เกษียณที่มีฐานะและทำงานจากประเทศไทย รายได้จากต่างประเทศที่ส่งเข้าประเทศไทยได้รับยกเว้นจากภาษีเงินได้บุคคลธรรมดาของไทย — ประโยชน์ที่สำคัญ ประกันสุขภาพคุ้มครองมากกว่า 50,000 ดอลลาร์เป็นข้อบังคับ การยื่นใบสมัครซับซ้อนกว่า Privilege แต่ค่าใช้จ่าย-ผลประโยชน์โดดเด่นสำหรับผู้ซื้อที่มีคุณสมบัติ</p>

    <h2 id="privilege">2. วีซ่า Thailand Privilege — ตัวเลือกจ่ายเงินเข้าได้</h2>
    <p>เปลี่ยนชื่อจาก Thailand Elite ในปี 2566 วีซ่า Thailand Privilege เป็นเส้นทางที่ง่ายที่สุดในการได้สถานะพำนักระยะยาว: จ่ายค่าสมาชิก รับวีซ่า ไม่มีข้อกำหนดด้านรายได้ ไม่มีข้อกำหนดด้านอายุ ไม่มีข้อกำหนดด้านการลงทุน ห้าระดับ:</p>
    <ul>
      <li><strong>Gold (5 ปี)</strong> — 900,000 บาท</li>
      <li><strong>Platinum (10 ปี)</strong> — 1,500,000 บาท</li>
      <li><strong>Diamond (15 ปี)</strong> — 2,500,000 บาท</li>
      <li><strong>Reserve (20 ปี)</strong> — 5,000,000 บาท</li>
    </ul>
    <p>รวมบริการสนามบิน (ตรวจคนเข้าเมืองไทยช่องด่วนที่สนามบินใหญ่) การรายงาน 90 วันที่ดูแลให้คุณในบางระดับ และสิทธิประโยชน์ด้านวิถีชีวิตต่างๆ สำหรับผู้ซื้อที่ไม่ตรงกับระดับรายได้ของ LTR และไม่ต้องการความยุ่งยากของวีซ่าเกษียณรายปี Gold เป็นที่นิยมที่สุด สำหรับน้อยกว่า 1 ล้านบาทจ่ายครั้งเดียว คุณมี 5 ปีของสถานะพำนักระยะยาวที่ไร้ความพยายาม</p>

    <h2 id="retirement">3. วีซ่าเกษียณ (Non-Immigrant O-A หรือ O-X)</h2>
    <p>ตัวเลือกเกษียณคลาสสิกสำหรับชาวต่างชาติที่ตั้งใจมาปายอายุเกิน 50 ปี สองรูปแบบหลัก:</p>

    <h3>Non-Immigrant O-A — 1 ปี ต่ออายุได้รายปี</h3>
    <p>ข้อกำหนด: อายุ 50+ ทั้ง 800,000 บาทในบัญชีธนาคารไทย (ถือ 2 เดือนก่อน 3 เดือนหลัง) หรือรายได้ 65,000 บาทต่อเดือน (พร้อมหนังสือรับรองรายได้จากสถานทูต) หรือรวมกันรวม 800,000 บาทต่อปี ประกันสุขภาพคุ้มครอง 100,000 ดอลลาร์เป็นข้อบังคับ ยื่นจากประเทศบ้านเกิด (สถานกงสุลไทย) หรือเปลี่ยนจาก Non-Immigrant O เข้าจากในประเทศไทย ค่าใช้จ่าย: ค่าวีซ่า 2,000 บาทบวกค่าต่ออายุ 1,900 บาท/ปี</p>

    <h3>Non-Immigrant O-X — 5 ปี เข้าหลายครั้ง</h3>
    <p>เวอร์ชันที่เข้มงวดกว่า: อายุ 50+ มี 3,000,000 บาทในธนาคารไทย เปิดเฉพาะคนสัญชาติของบางประเทศ (ออสเตรเลีย แคนาดา เดนมาร์ก ฟินแลนด์ ฝรั่งเศส เยอรมนี อิตาลี ญี่ปุ่น เนเธอร์แลนด์ นอร์เวย์ สวีเดน สวิตเซอร์แลนด์ สหราชอาณาจักร สหรัฐอเมริกา) ความถูกต้อง 5 ปี ไม่ต้องต่ออายุรายปี ค่าใช้จ่าย: 20,000 บาท</p>

    <h2 id="dtv">4. DTV (Destination Thailand Visa)</h2>
    <p>เปิดตัวในปี 2567 DTV เป็นวีซ่าเข้าออกหลายครั้ง 5 ปีสำหรับพนักงานทางไกล ฟรีแลนซ์ และผู้เข้าร่วม "Soft Power" แต่ละครั้งที่เข้าอนุญาต 180 วัน และคุณสามารถต่ออีก 180 วันต่อปีวีซ่าหนึ่งครั้ง — หมายความว่าคุณสามารถพำนักต่อเนื่องในประเทศไทยถ้าคุณเลือก ข้อกำหนดด้านรายได้ประมาณ 500,000 บาทในเงินออมหรือพิสูจน์รายได้ (ต่ำกว่า 80,000 ดอลลาร์ของ LTR อย่างมีนัยสำคัญ) ค่าใช้จ่าย: 10,000 บาท</p>
    <p>เหมาะสำหรับนักท่องเที่ยวดิจิทัล ฟรีแลนซ์ที่มีรายได้น้อยกว่า 80,000 ดอลลาร์ต่อปี และคนที่กำลังเรียนมวยไทย หลักสูตรอาหารไทย หรือศึกษาแพทย์แผนไทย ผู้ซื้อในปี 2567-2568 ของเราหลายคนในวัย 30-40 ใช้ DTV — ตอนนี้เป็นตัวเลือกระดับกลางที่ยืดหยุ่นที่สุด</p>

    <h2 id="strategy">กลยุทธ์วีซ่าสำหรับผู้ซื้อที่ดิน</h2>
    <p>กลยุทธ์เชิงปฏิบัติที่เราเห็นว่าใช้ได้ผลกับผู้ซื้อในปายของเรา:</p>
    <ul>
      <li><strong>ลงนามในสัญญาเช่าด้วยวีซ่านักท่องเที่ยว แล้วยื่นขอวีซ่าพำนักระยะยาว</strong> — คุณไม่ต้องใช้วีซ่าในการจดทะเบียนสัญญาเช่าที่สำนักงานที่ดินแม่ฮ่องสอน ผู้ซื้อจำนวนมากลงนามขณะมาเยือนด้วยการยกเว้นวีซ่านักท่องเที่ยว แล้วกลับประเทศบ้านเกิดเพื่อยื่นขอ LTR หรือ O-A</li>
      <li><strong>อย่าคิดว่าคุณต้องการ Thailand Privilege</strong> — ผู้ซื้อหลายรายเลือก Privilege โดยอัตโนมัติเพราะง่าย แล้วค้นพบว่ามีคุณสมบัติสำหรับ LTR (ซึ่งถูกกว่า 95%) ตรวจสอบคุณสมบัติ LTR ก่อน</li>
      <li><strong>ประกันสุขภาพเป็นข้อบังคับสำหรับวีซ่าส่วนใหญ่</strong> — รวมเข้าในงบประมาณของคุณ ความคุ้มครองครบถ้วนสำหรับประเทศไทยและการอพยพทางอากาศใช้ 2,000-5,000 ดอลลาร์/ปีขึ้นอยู่กับอายุและสุขภาพ</li>
      <li><strong>ถ้าคุณอายุต่ำกว่า 50 และไม่ได้รับ 80,000 ดอลลาร์ขึ้นไป DTV เป็นเส้นทางที่ดีที่สุดของคุณ</strong> — ก่อนปี 2567 มีช่องว่างจริงสำหรับพนักงานทางไกลที่อายุน้อย DTV ปิดช่องว่างนั้น</li>
    </ul>

    <h2 id="separation">วีซ่าและที่ดินเป็นการตัดสินใจที่แยกกัน</h2>
    <p>ประเด็นสุดท้ายที่เราพูดกับผู้ซื้อทุกราย: สถานะวีซ่าและกรรมสิทธิ์ที่ดินของคุณไม่เชื่อมต่อกัน คุณสามารถสูญเสียวีซ่า (การเปลี่ยนแปลงตรวจคนเข้าเมือง พลาดการต่ออายุ ประกันหมดอายุ) และสัญญาเช่า 30 ปีที่จดทะเบียนของคุณยังคงสมบูรณ์ คุณสามารถถือ LTR 10 ปีและไม่เคยเป็นเจ้าของที่ดิน คุณยังสามารถสร้างบ้านบนที่ดินเช่าและสูญเสียทั้งหมดถ้าคุณลงนามในสัญญาผิด — ไม่ว่าจะมีวีซ่าหรือไม่</p>
    <p>ลำดับความสำคัญของการจัดการความเสี่ยงคือ: (1) ทำสัญญาเช่าให้ถูกต้อง จดทะเบียนที่สำนักงานที่ดิน พร้อมข้อกำหนดการต่ออายุและข้อกำหนดผู้สืบทอดที่เหมาะสม (2) ทำวีซ่าให้ถูกต้อง ในระดับที่ถูกที่สุดที่คุณมีคุณสมบัติ อย่ารวมทั้งสอง</p>

  <?php else: ?>

    <p>Land ownership and visa status are entirely separate matters in Thailand. You can buy a 30-year leasehold on a tourist entry; you can hold a 10-year visa and own no land. But almost every foreign buyer in Pai pairs the two — and choosing the wrong visa can cost you ฿500K+ in unnecessary fees, or worse, force you to leave the country every 60 days.</p>

    <p>This guide covers the four practical long-stay visa options for foreigners settling in Pai in 2026, with the costs, requirements, and trade-offs we've actually seen play out with our buyers.</p>

    <div class="callout">
      <div class="callout-title">Important</div>
      <p>Thai immigration rules change frequently. Confirm current requirements with your home country's Thai embassy or a licensed Thai immigration lawyer before applying. The information below is accurate as of <?= date('F Y') ?>; specifics may shift. We are land specialists — we are not licensed immigration advisers, and this is not legal advice.</p>
    </div>

    <h2 id="comparison">Quick Comparison</h2>

    <table class="visa-table">
      <thead>
        <tr><th>Visa</th><th>Duration</th><th>Cost</th><th>Best For</th></tr>
      </thead>
      <tbody>
        <tr><td><strong>LTR Visa</strong></td><td>10 years</td><td>฿50,000</td><td>Retirees with passive income, remote workers $80K+/yr, wealthy individuals</td></tr>
        <tr><td><strong>Thailand Privilege</strong></td><td>5-20 years</td><td>฿900K-฿5M</td><td>Anyone wanting a hassle-free long-stay without income/age requirements</td></tr>
        <tr><td><strong>Retirement (O-A/O-X)</strong></td><td>1 yr renewable / 5 yr</td><td>฿2,000-฿20,000</td><td>Retirees age 50+ with ฿800K Thai bank balance or ฿65K/mo income</td></tr>
        <tr><td><strong>DTV</strong></td><td>5 yr multi-entry</td><td>฿10,000</td><td>Digital nomads, freelancers, Muay Thai students, Thai cooking students</td></tr>
      </tbody>
    </table>

    <h2 id="ltr">1. The LTR Visa — Best Long-Term Option</h2>
    <p>The Long-Term Resident (LTR) Visa launched in 2022 and has become the gold standard for foreigners seriously settling in Thailand. Ten years validity, multiple re-entry, and annual rather than 90-day reporting. Four categories:</p>

    <ul>
      <li><strong>Wealthy Global Citizens</strong> — US$1M+ in assets, US$80K+ annual income, US$500K+ Thai investment.</li>
      <li><strong>Wealthy Pensioners</strong> — Age 50+, US$80K+/yr passive income (or US$40K+ income plus US$250K Thai investment).</li>
      <li><strong>Work-from-Thailand Professionals</strong> — Remote workers earning US$80K+/yr, with health insurance. Includes a digital work permit.</li>
      <li><strong>Highly-Skilled Professionals</strong> — Working for Thai or qualifying foreign employers in target industries.</li>
    </ul>

    <p>Cost is ฿50,000 over the 10 years (vs ฿900K+ for Thailand Privilege over 5). Tax: under the Wealthy Pensioner and Work-from-Thailand categories, foreign-sourced income remitted to Thailand is exempt from Thai personal income tax — a significant benefit. Health insurance with US$50,000+ cover is mandatory. The application is more involved than Privilege but the cost-benefit is dramatic for buyers who qualify.</p>

    <h2 id="privilege">2. Thailand Privilege Visa — The Pay-Your-Way Option</h2>
    <p>Rebranded from Thailand Elite in 2023, the Thailand Privilege Visa is the simplest path to long-stay status: pay the membership fee, get the visa. No income requirements, no age requirements, no investment requirements. Five tiers:</p>
    <ul>
      <li><strong>Gold (5 years)</strong> — ฿900,000</li>
      <li><strong>Platinum (10 years)</strong> — ฿1,500,000</li>
      <li><strong>Diamond (15 years)</strong> — ฿2,500,000</li>
      <li><strong>Reserve (20 years)</strong> — ฿5,000,000</li>
    </ul>
    <p>Includes airport concierge (Thai immigration fast-track at major airports), 90-day reporting handled for you in some tiers, and various lifestyle benefits. For buyers who don't meet LTR's income threshold and don't want retirement-visa annual hassle, Gold is the most popular choice. For under ฿1M paid once, you have 5 years of effortless long-stay status.</p>

    <h2 id="retirement">3. Retirement Visa (Non-Immigrant O-A or O-X)</h2>
    <p>The classic retirement option for Pai-bound foreigners over 50. Two main flavours:</p>

    <h3>Non-Immigrant O-A — 1 year, renewable annually</h3>
    <p>Requirements: age 50+, either ฿800,000 in a Thai bank account (held 2 months before, 3 months after), or ฿65,000/month income (with embassy-certified income letter), or a combination totalling ฿800,000 annually. Health insurance with US$100,000 cover is now mandatory. Apply from your home country (Thai consulate) or convert from a Non-Immigrant O entry inside Thailand. Cost: ฿2,000 visa fee plus extension fees of ฿1,900/year.</p>

    <h3>Non-Immigrant O-X — 5 years multi-entry</h3>
    <p>Stricter version: age 50+, ฿3,000,000 in Thai bank, only available to nationals of certain countries (Australia, Canada, Denmark, Finland, France, Germany, Italy, Japan, Netherlands, Norway, Sweden, Switzerland, UK, USA). 5 years validity, no annual extension required. Cost: ฿20,000.</p>

    <h2 id="dtv">4. DTV (Destination Thailand Visa)</h2>
    <p>Launched in 2024, the DTV is a 5-year multi-entry visa for remote workers, freelancers, and "soft power" participants. Each entry permits 180 days, and you can extend by another 180 days once per visa year — meaning you can stay continuously in Thailand if you choose. Income requirement is roughly ฿500,000 in savings or proof of income (significantly lower than LTR's US$80,000). Cost: ฿10,000.</p>
    <p>Best for digital nomads, freelancers earning under US$80K/yr, and people pursuing Muay Thai training, Thai cuisine courses, or traditional medicine study. Many of our 2024-2025 buyers in their 30s-40s have used DTV — it's now the most flexible mid-tier option.</p>

    <h2 id="strategy">Visa Strategy for Land Buyers</h2>
    <p>Practical strategies we've seen work for our Pai buyers:</p>
    <ul>
      <li><strong>Sign the lease on a tourist entry, then apply for your long-stay visa</strong> — you don't need a visa to register a lease at the Mae Hong Son Land Office. Many buyers sign while visiting on a tourist exemption, then return to their home country to apply for LTR or O-A.</li>
      <li><strong>Don't assume you need Thailand Privilege</strong> — Many buyers default to Privilege because it's simple, then discover they qualified for LTR all along (which is 95% cheaper). Check LTR eligibility first.</li>
      <li><strong>Health insurance is now mandatory on most visas</strong> — Build this into your budget. Comprehensive cover for Thailand and air evacuation runs US$2,000-5,000/yr depending on age and health.</li>
      <li><strong>If you're under 50 and don't earn US$80K+, the DTV is now your best path</strong> — Before 2024 there was a real gap for younger remote workers; the DTV closed it.</li>
    </ul>

    <h2 id="separation">Visa and Land Are Separate Decisions</h2>
    <p>One last point we make to every buyer: your visa status and your land tenure are unconnected. You can lose your visa (immigration changes, missed renewal, expired insurance) and your registered 30-year lease remains intact. You can hold a 10-year LTR and never own land. You can also build a house on leased land and lose all of it if you sign the wrong contract — visa or no visa.</p>
    <p>The risk-management priorities are: (1) get the lease right, registered at the Land Office, with proper renewal clauses and successor clauses, (2) get the visa right, in the cheapest tier you qualify for. Don't conflate the two.</p>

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
    cta_section('ซื้อที่ดินในปาย? คุยเรื่องกลยุทธ์วีซ่าด้วยกัน', 'เราทำงานกับผู้ซื้อ LTR, Privilege, เกษียณ, และ DTV เราสามารถเชื่อมคุณกับที่ปรึกษาด้านตรวจคนเข้าเมืองที่ได้รับใบอนุญาตซึ่งเชี่ยวชาญผู้พักอาศัยชาวต่างชาติในแม่ฮ่องสอน');
else:
    cta_section('Buying land in Pai? Let\'s talk visa strategy too.', 'We\'ve worked with buyers on LTR, Privilege, retirement, and DTV. We can connect you with licensed immigration advisers who specialise in Mae Hong Son foreign residents.');
endif; ?>
<?php footer(); wa_sticky(); ?>
</body></html>
