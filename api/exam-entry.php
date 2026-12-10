<?php
// ==========================================
// 1. GOOGLE FORM CONFIGURATION
// ==========================================
$GOOGLE_FORM_URL = "https://docs.google.com/forms/d/e/1FAIpQLSewa8UkbYDeR4c4kNwwx6TIPLUz56kztglBuRyndr8KVkZ4vQ/viewform?usp=pp_url";

$ENTRY_NAME     = "entry.2013121945"; // Replace with Student Name entry ID
$ENTRY_DISTRICT = "entry.1109089036"; // Replace with District entry ID
$ENTRY_MANDAL   = "entry.1983408688"; // Replace with Mandal entry ID
$ENTRY_SCHOOL   = "entry.1704630527"; // Replace with School entry ID
$ENTRY_CLASS    = "entry.686942432"; // Replace with Class entry ID
$ENTRY_HALL_TICKET = "entry.1649556399";

$errorMsg = "";

// ==========================================
// 2. REDIRECT TO PRE-FILLED GOOGLE FORM
// ==========================================
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $studentName  = trim($_POST["student_name"] ?? "");
    $district     = trim($_POST["district"] ?? "");
    $mandal       = trim($_POST["mandal"] ?? "");
    $school       = trim($_POST["school"] ?? "");
    $studentClass = trim($_POST["student_class"] ?? "");
    $hallTicketNumber = trim($_POST["hall_ticket_number"] ?? "");

    if ($studentName === "" || $district === "" || $mandal === "" || $school === "" || $studentClass === "" || $hallTicketNumber === "") {
        $errorMsg = "Please fill in all required fields before proceeding to the exam.";
    } else {
        $redirectUrl = $GOOGLE_FORM_URL
            . "&" . $ENTRY_NAME     . "=" . rawurlencode($studentName)
            . "&" . $ENTRY_DISTRICT . "=" . rawurlencode($district)
            . "&" . $ENTRY_MANDAL   . "=" . rawurlencode($mandal)
            . "&" . $ENTRY_SCHOOL   . "=" . rawurlencode($school)
            . "&" . $ENTRY_CLASS    . "=" . rawurlencode($studentClass)
            . "&" . $ENTRY_HALL_TICKET . "=" . rawurlencode($hallTicketNumber);

        header("Location: " . $redirectUrl);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>EEMT 2027 Prelims - Student Registration</title>
  <style>
    * { box-sizing: border-box; }
    body {
      font-family: 'Segoe UI', Roboto, Arial, sans-serif;
      background: #f0ebf8;
      margin: 0;
      padding: 24px 12px;
      color: #202124;
    }
    .container { max-width: 560px; margin: 0 auto; }
    .card {
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 1px 4px rgba(0,0,0,0.12);
      padding: 26px 30px;
      margin-bottom: 16px;
    }
    .header-card { border-top: 10px solid #673ab7; }
    h1 { margin: 0 0 8px; font-size: 23px; font-weight: 500; }
    .sub { color: #5f6368; font-size: 14px; margin: 0; }
    .field { margin-bottom: 18px; }
    label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; }
    .req { color: #d93025; }
    input[type="text"], select {
      width: 100%;
      padding: 10px 12px;
      font-size: 15px;
      border: 1px solid #dadce0;
      border-radius: 4px;
      background: #fff;
    }
    input[type="text"]:focus, select:focus { outline: none; border: 2px solid #673ab7; }
    select:disabled { background: #f8f9fa; color: #80868b; cursor: not-allowed; }
    .err {
      background: #fce8e6;
      color: #c5221f;
      padding: 11px 14px;
      border-radius: 6px;
      margin-bottom: 16px;
      font-size: 14px;
      font-weight: 500;
    }
    .btn {
      background: #673ab7;
      color: #fff;
      border: none;
      padding: 12px 24px;
      font-size: 15px;
      font-weight: 500;
      border-radius: 4px;
      cursor: pointer;
      width: 100%;
    }
    .btn:hover { background: #5e35b1; }
  </style>
</head>
<body>
  <div class="container">
    <div class="card header-card">
      <h1>EEMT 2027 Prelims - Exam Portal</h1>
      <p class="sub">Enter your details below to open your exam paper in Google Forms.</p>
    </div>

    <div class="card">
      <?php if ($errorMsg): ?>
        <div class="err"><?= htmlspecialchars($errorMsg) ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="field">
          <label>Student Name <span class="req">*</span></label>
          <input type="text" name="student_name" required placeholder="Enter your full name" value="<?= htmlspecialchars($_POST['student_name'] ?? '') ?>">
        </div>

        <div class="field">
          <label>District <span class="req">*</span></label>
          <select name="district" id="distSelect" required>
            <option value="">-- Select District --</option>
          </select>
        </div>

        <div class="field">
          <label>Mandal <span class="req">*</span></label>
          <select name="mandal" id="mandalSelect" required disabled>
            <option value="">-- Select District First --</option>
          </select>
        </div>

        <div class="field">
          <label>School Name <span class="req">*</span></label>
          <input type="text" name="school" required placeholder="Enter your school name" value="<?= htmlspecialchars($_POST['school'] ?? '') ?>">
        </div>

        <div class="field">
          <label>Class <span class="req">*</span></label>
          <select name="student_class" required>
            <option value="">-- Select Class --</option>
            <option value="Class 5" <?= (($_POST['student_class'] ?? '') === 'Class 5') ? 'selected' : '' ?>>Class 5</option>
            <option value="Class 6" <?= (($_POST['student_class'] ?? '') === 'Class 6') ? 'selected' : '' ?>>Class 6</option>
            <option value="Class 7" <?= (($_POST['student_class'] ?? '') === 'Class 7') ? 'selected' : '' ?>>Class 7</option>
            <option value="Class 8" <?= (($_POST['student_class'] ?? '') === 'Class 8') ? 'selected' : '' ?>>Class 8</option>
            <option value="Class 9" <?= (($_POST['student_class'] ?? '') === 'Class 9') ? 'selected' : '' ?>>Class 9</option>
            <option value="Class 10" <?= (($_POST['student_class'] ?? '') === 'Class 10') ? 'selected' : '' ?>>Class 10</option>
          </select>
        </div>

        <div class="field">
          <label>Hall Ticket Number <span class="req">*</span></label>
          <input type="text" name="hall_ticket_number" required placeholder="Enter your hall ticket number" value="<?= htmlspecialchars($_POST['hall_ticket_number'] ?? '') ?>">
        </div>

        <button type="submit" class="btn">Proceed to Exam</button>
      </form>
    </div>
  </div>

  <script>
    const DISTRICT_MANDALS = {
      "ALLURI SITHARAMA RAJU": ["ANANTHAGIRI", "ARAKU VALLEY", "CHINTAPALLE", "DUMBRIGUDA", "G. MADUGULA", "GUDEM KOTHA VEEDHI", "HUKUMPETA", "KOYYURU", "MUNCHINGI PUTTU", "PADERU", "PEDA BAYALU"],
      "ANAKAPALLI": ["ANAKAPALLI", "ATCHUTAPURAM", "BUTCHAYYAPETA", "CHEEDIKADA", "CHODAVARAM", "DEVARAPALLI", "ELAMANCHILI", "GOLUGONDA", "K. KOTAPADU", "KASIMKOTA", "KOTAURATLA", "MADUGULA", "MAKAVARAPALEM", "MUNAGAPAKA", "NAKKAPALLE", "NARSIPATNAM", "NATHAVARAM", "PARAVADA", "PAYAKARAOPETA", "RAMBILLI", "RAVIKAMATHAM", "ROLUGUNTA", "SABBAVARAM", "SARVASIDDHI RAYAVARAM"],
      "ANANTHAPURAMU": ["ANANTAPUR RURAL", "ANANTAPUR URBAN", "ATMAKUR", "BELUGUPPA", "BOMMANAHAL", "BRAHMASAMUDRAM", "BUKKARAYA SAMUDRAM", "D. HIREHAL", "GARLADINNE", "GOOTY", "GUMMAGATTA", "GUNTAKAL", "KALYANDURG", "KAMBADUR", "KANEKAL", "KUDAIR", "KUNDURPI", "NARPALA", "PAMIDI", "PEDDAPAPPUR", "PEDDAVADUGUR", "PUTLUR", "RAPTADU", "RAYADURG", "SETTUR", "SINGANAMALA", "TADIPATRI", "URAVAKONDA", "VAJRAKARUR", "VIDAPANAKAL", "YADIKI", "YELLANUR"],
      "ANNAMAYYA": ["BEERANGI KOTHAKOTA", "CHINNAMANDYAM", "CHOWDEPALLE", "GALIVEEDU", "GURRAMKONDA", "KALAKADA", "KALIKIRI", "KAMBHAMVARIPALLE", "KURABALAKOTA", "LAKKIREDDIPALLI", "MADANAPALLE", "MULAKALACHERUVU", "NIMMANAPALLE", "PEDDA THIPPASAMUDRAM", "PEDDAMANDYAM", "PILERU", "PUNGANUR", "RAMAPURAM", "RAMASAMUDRAM", "RAYACHOTI", "SAMBEPALLI", "SODAM", "SOMALA", "THAMBALLAPALLE", "VALMIKIPURAM"],
      "BAPATLA": ["AMRUTHALUR", "BAPATLA", "BHATTIPROLU", "CHERUKUPALLE", "CHINAGANJAM", "CHIRALA", "INKOLLU", "KARAMCHEDU", "KARLAPALEM", "KOLLURU", "MARTUR", "NAGARAM", "NIZAMPATNAM", "PARCHUR", "PITTALAVANIPALEM", "REPALLE", "TSUNDURU", "VEMURU", "VETAPALEM", "YEDDANAPUDI"],
      "CHITTOOR": ["BAIREDDIPALLE", "BANGARUPALEM", "CHITTOOR RURAL", "CHITTOOR URBAN", "GANGADHARA NELLORE", "GANGAVARAM", "GUDIPALA", "GUDIPALLE", "IRALA", "KARVETINAGAR", "KUPPAM", "NAGARI", "NINDRA", "PALAMANER", "PALASAMUDRAM", "PEDDAPANJANI", "PENUMURU", "PULICHERLA", "PUTHALAPATTU", "RAMAKUPPAM", "ROMPICHERLA", "SANTHIPURAM", "SRI RANGARAJA PURAM", "THAVANAMPALLE", "VEDURUKUPPAM", "VENKATAGIRIKOTA", "VIJAYAPURAM", "YADAMARRI"],
      "DR. B. R. AMBEDKAR KONASEEMA": ["AINAVILLI", "ALAMURU", "ALLAVARAM", "AMALAPURAM", "AMBAJIPETA", "ATREYAPURAM", "I. POLAVARAM", "K. GANGAVARAM", "KATRENIKONA", "KOTHAPETA", "MALIKIPURAM", "MAMIDIKUDURU", "MUMMIDIVARAM", "P. GANNAVARAM", "RAMACHANDRAPURAM", "RAVULAPALEM", "RAZOLE", "SAKHINETIPALLE", "UPPALAGUPTAM"],
      "EAST GODAVARI": ["ANAPARTHI", "BICCAVOLU", "CHAGALLU", "DEVARAPALLE", "GOKAVARAM", "GOPALAPURAM", "KADIAM", "KAPILESWARAPURAM", "KORUKONDA", "KOVVUR", "MANDAPETA", "NALLAJERLA", "NIDADAVOLE", "PERAVALI", "RAJAMAHENDRAVARAM RURAL", "RAJAMAHENDRAVARAM URBAN", "RAJANAGARAM", "RANGAMPETA", "RAYAVARAM", "SEETHANAGARAM", "TALLAPUDI", "UNDRAJAVARAM"],
      "ELURU": ["AGIRIPALLI", "BHIMADOLE", "BUTTAYAGUDEM", "CHATRAI", "CHINTALAPUDI", "DENDULURU", "DWARAKA TIRUMALA", "ELURU RURAL", "ELURU URBAN", "JANGAREDDYGUDEM", "JEELUGU MILLI", "KAIKALUR", "KALIDINDI", "KAMAVARAPUKOTA", "KOYYALAGUDEM", "KUKUNOOR", "LINGAPALEM", "MANDAVALLI", "MUDINEPALLE", "MUSUNURU", "NIDAMARRU", "NUZVID", "PEDAPADU", "PEDAVEGI", "POLAVARAM", "T. NARASAPURAM", "UNGUTURU", "VELAIRPADU"],
      "GUNTUR": ["CHEBROLU", "DUGGIRALA", "GUNTUR EAST", "GUNTUR WEST", "KAKUMANU", "KOLLIPARA", "MANGALAGIRI", "MEDIKONDURU", "PEDAKAKANI", "PEDANANDIPADU", "PHIRANGIPURAM", "PONNUR", "PRATHIPADU", "TADEPALLI", "TADIKONDA", "TENALI", "THULLUR", "VATTICHERUKURU"],
      "KADAPA": ["ATLOOR", "B. KODUR", "B. MATTAM", "BADVEL", "C.K. DINNE", "CHAKRAYAPET", "CHAPAD", "CHENNUR", "DUVVUR", "GOPAVARAM", "JAMMALAMADUGU", "KADAPA", "KALASAPADU", "KAMALAPURAM", "KHAJIPET", "KONDAPURAM", "LINGALA", "MUDDANUR", "MYDUKUR", "MYLAVARAM", "NANDALUR", "PEDDAMUDIUM", "PENDLIMARRI", "PORUMAMILLA", "PRODDATUR", "PULIVENDULA", "RAJAMPET", "RAJUPALEM", "SIDHOUT", "SIMHADRIPURAM", "SRI AVADHUTHA KASINAYANA (SAKN)", "THONDUR", "TSUNDUPALLI", "VALLUR", "VEERABALLI", "VEERAPUNAYUNIPALLE (V.N. PALLI)", "VEMPALLI", "VEMULA", "VONTIMITTA", "YERRAGUNTLA"],
      "KAKINADA": ["GANDEPALLE", "GOLLAPROLU", "JAGGAMPETA", "KAJULURU", "KAKINADA RURAL", "KAKINADA URBAN", "KARAPA", "KIRLAMPUDI", "KOTANANDURU", "KOTHAPALLE", "PEDAPUDI", "PEDDAPURAM", "PITHAPURAM", "PRATHIPADU", "ROWTHULAPUDI", "SAMALKOTA", "SANKHAVARAM", "THALLAREVU", "THONDANGI", "TUNI", "YELESWARAM"],
      "KRISHNA": ["AVANIGADDA", "BANTUMILLI", "BAPULAPADU", "CHALLAPALLI", "GANNAVARAM", "GHANTASALA", "GUDIVADA", "GUDLAVALLERU", "GUDURU", "KANKIPADU", "KODURU", "KRUTHIVENNU", "MACHILIPATNAM NORTH", "MACHILIPATNAM SOUTH", "MOPIDEVI", "MOVVA", "NAGAYALANKA", "NANDIVADA", "PAMARRU", "PAMIDIMUKKALA", "PEDANA", "PEDAPARUPUDI", "PENAMALURU", "THOTLAVALLURU", "UNGUTURU", "VUYYURU"],
      "KURNOOL": ["ADONI RURAL", "ADONI URBAN", "ALUR", "ASPARI", "C. BELAGAL", "CHIPPAGIRI", "DEVANAKONDA", "GONEGANDLA", "GUDUR", "HALAHARVI", "HOLAGUNDA", "KALLUR", "KODUMUR", "KOSIGI", "KOWTHALAM", "KRISHNAGIRI", "KURNOOL RURAL", "KURNOOL URBAN", "MADDIKERA (EAST)", "MANTRALAYAM", "NANDAVARAM", "ORVAKAL", "PATTIKONDA", "PEDDA KADUBUR", "TUGGALI", "VELDURTHY", "YEMMIGANUR"],
      "MARKAPURAM": ["ARDHAVEEDU", "BESTAVARIPETA", "CHANDRASEKHARAPURAM", "CUMBUM", "DORNALA", "GIDDALUR", "HANUMANTHUNIPADU", "KANIGIRI", "KOMAROLU", "KONAKANAMITLA", "MARKAPURAM", "PAMUR", "PEDACHERLOPALLE", "PEDDAARAVEEDU", "PODILI", "PULLALACHERUVU", "RACHERLA", "TARLUPADU", "TRIPURANTHAKAM", "VELIGANDLA", "YERRAGONDAPALEM"],
      "NANDYAL": ["ALLAGADDA", "ATMAKUR", "BANAGANAPALLE", "BANDI ATMAKUR", "BETHAMCHERLA", "CHAGALAMARRI", "DHONE", "DORNIPADU", "GADIVEMULA", "GOSPADU", "JUPADU BUNGALOW", "KOILKUNTLA", "KOLIMIGUNDLA", "KOTHAPALLE", "MAHANANDI", "MIDTHUR", "NANDIKOTKUR", "NANDYAL", "OWK", "PAGIDYALA", "PAMULAPADU", "PANYAM", "PEAPALLY", "RUDRAVARAM", "SANJAMALA", "SIRVEL", "SRISAILAM", "UYYALAWADA", "VELGODE"],
      "NTR": ["ATLAPRAGADA KONDURU", "CHANDARLAPADU", "GADDAMANUGU KONDURU", "GAMPALAGUDEM", "IBRAHIMPATNAM", "JAGGAIAHPETA", "KANCHIKACHERLA", "MYLAVARAM", "NANDIGAMA", "PENUGANCHIPROLU", "REDDIGUDEM", "TIRUVURU", "VATSAVAI", "VEERULLAPADU", "VIJAYAWADA (RURAL)", "VIJAYAWADA CENTRAL", "VIJAYAWADA EAST", "VIJAYAWADA NORTH", "VIJAYAWADA WEST", "VISSANNAPETA"],
      "PALNADU": ["AMARAVATHI", "ATCHAMPET", "BELLAMKONDA", "BOLLAPALLI", "CHILAKALURIPET", "DACHEPALLI", "DURGI", "EDLAPADU", "GURAZALA", "IPUR", "KAREMPUDI", "KROSURU", "MACHAVARAM", "MACHERLA", "MUPPALLA", "NADENDLA", "NARASARAOPET", "NEKARIKALLU", "NUZENDLA", "PEDAKURAPADU", "PIDUGURALLA", "RAJUPALEM", "RENTACHINTALA", "ROMPICHERLA", "SATTENAPALLI", "SAVALYAPURAM", "VELDURTHI", "VINUKONDA"],
      "PARVATHIPURAM MANYAM": ["BALIJIPETA", "BHAMINI", "GARUGUBILLI", "GUMMALAKSHMIPURAM", "JIYYAMMAVALASA", "KOMARADA", "KURUPAM", "MAKKUVA", "PACHIPENTA", "PALAKONDA", "PARVATHIPURAM", "SALUR", "SEETHAMPETA", "SEETHANAGARAM", "VEERAGHATTAM"],
      "POLAVARAM": ["ADDATEEGALA", "CHINTURU", "DEVIPATNAM", "GANGAVARAM", "GURTHEDU", "KUNAVARAM", "MAREDUMILLI", "NELLIPAKA", "RAJAVOMMANGI", "RAMPACHODAVARAM", "VARA RAMACHANDRAPURAM", "Y. RAMAVARAM"],
      "PRAKASAM": ["ADDANKI", "BALLIKURAVA", "CHIMAKURTHI", "DARSI", "DONAKONDA", "GUDLURU", "JANAKAVARAMPANGULURU", "KANDUKURU", "KONDAPI", "KORISAPADU", "KOTHAPATNAM", "KURICHEDU", "LINGASAMUDRAM", "MADDIPADU", "MARRIPUDI", "MUNDLAMURU", "NAGULUPPALAPADU", "ONGOLE RURAL", "ONGOLE URBAN", "PONNALURU", "SANTHAMAGULURU", "SANTHANUTHALAPADU", "SINGARAYAKONDA", "TANGUTURU", "THALLUR", "ULAVAPADU", "VOLETIVARIPALEM", "ZARUGUMALLI"],
      "SRI POTTI SRIRAMULU NELLORE": ["ALLUR", "ANANTHASAGARAM", "ANUMASAMUDRAMPETA", "ATMAKUR", "BOGOLE", "BUCHIREDDYPALEM", "CHEJERLA", "CHILLAKUR", "DAGADARTHI", "DUTTALUR", "GUDUR", "INDUKURPET", "JALADANKI", "KALIGIRI", "KALUVOYA", "KAVALI", "KODAVALUR", "KONDAPURAM", "KOTA", "KOVUR", "MANUBOLU", "MARRIPADU", "MUTHUKUR", "NELLORE RURAL", "NELLORE URBAN", "PODALAKUR", "RAPUR", "SAIDAPURAM", "SANGAM", "SEETHARAMAPURAM", "SYDAPURAM", "THOTAPALLIGUDUR", "UDAYAGIRI", "VARIKUNTAPADU", "VENKATACHALAM", "VIDAVALUR", "VINJAMUR"],
      "SRI SATHYA SAI": ["AGALI", "AMADAGUR", "AMARAPURAM", "BATHALAPALLI", "BUKKAPATNAM", "CHENNEKOTHAPALLI", "CHILAMATHUR", "DHARMAVARAM", "GANDLAPENTA", "GORANTLA", "GUDIBANDA", "HINDUPUR", "KADIRI", "KANAGANIPALLI", "KOTHACHERUVU", "LEPAKSHI", "MADAKASIRA", "MUDIGUBBA", "NALLACHERUVU", "NALLAMADA", "NAMBULAPULAKUNTA", "OBULADEVARACHERUVU", "PARIGI", "PENUKONDA", "PUTTAPARTHI", "RAMAGIRI", "RODDAM", "ROLLA", "SOMANDEPALLI", "TADIMARRI", "TALUPULA", "TANAKAL"],
      "SRIKAKULAM": ["AMADALAVALASA", "BURJA", "ETCHERLA", "GANGUVARISIGADAM", "GARA", "HIRAMANDALAM", "ICHCHAPURAM", "JALUMURU", "KANCHILI", "KAVITI", "KOTABOMMALI", "KOTHURU", "LAKSHMINARSUPETA (L.N. PETA)", "LAVERU", "MANDASA", "MELIAPUTTI", "NANDIGAM", "NARASANNAPETA", "PALASA", "PATHAPATNAM", "POLAKI", "PONDURU", "RANASTALAM", "SANTHABOMMALI", "SARAVAKOTA", "SARUBUJJILI", "SOMPETA", "SRIKAKULAM", "TEKKALI", "VAJRAPUKOTHURU"],
      "TIRUPATI": ["BALAYAPALLI", "BUCHINAIDU KANDRIGA", "CHANDRAGIRI", "CHINNAGOTTIGALLU", "CHITTAMUR", "CHITVEL", "DAKKILI", "DORAVARISATRAM", "K.V.B. PURAM", "KODURU", "NAGALAPURAM", "NAIDUPETA", "NARAYANAVANAM", "OBULAVARIPALLE", "OZILI", "PAKALA", "PELLAKUR", "PENAGALUR", "PICHATUR", "PULLAMPETA", "PUTTUR", "RAMACHANDRAPURAM", "RENIGUNTA", "SATYAVEDU", "SRIKALAHASTI", "SULLURPETA", "TADA", "THOTTAMBEDU", "TIRUPATI RURAL", "TIRUPATI URBAN", "VADAMALAPETA", "VAKADU", "VARADAIAHPALEM", "VENKATAGIRI", "YERPEDU", "YERRAVARIPALEM"],
      "VISAKHAPATNAM": ["ANANDAPURAM", "BHEEMUNIPATNAM", "GAJUWAKA", "GOPALAPATNAM", "MAHARANIPETA", "MULAGADA", "PADMANABHAM", "PEDAGANTYADA", "PENDURTHI", "SEETHAMMADHARA", "VISAKHAPATNAM (RURAL)"],
      "VIZIANAGARAM": ["BADANGI", "BHOGAPURAM", "BOBBILI", "BONDAPALLI", "CHEEPURUPALLI", "DATTIRAJERU", "DENKADA", "GAJAPATHINAGARAM", "GANTYADA", "GARIVIDI", "GURLA", "JAMI", "KOTHAVALASA", "LAKKAVARAPUKOTA", "MENTADA", "MERAKAMUDIDAM", "NELLIMARLA", "PUSAPATIREGA", "RAJAM", "RAMABHADRAPURAM", "REGIDI AMADALAVALASA", "SANTHAKAVITI", "SRUNGAVARAPUKOTA", "THERLAM", "VANGARA", "VEPADA", "VIZIANAGARAM"],
      "WEST GODAVARI": ["ACHANTA", "AKIVIDU", "ATTILI", "BHIMAVARAM", "GANAPAVARAM", "IRAGAVARAM", "KALLA", "MOGALTHUR", "NARASAPURAM", "PALACODERU", "PALACOLE", "PENTAPADU", "PENUGONDA", "PENUMANTRA", "PODURU", "TADEPALLIGUDEM", "TANUKU", "UNDI", "VEERAVASARAM", "YELAMANCHILI"]
    };

    const distSelect = document.getElementById("distSelect");
    const mandalSelect = document.getElementById("mandalSelect");
    const prevDist = <?= json_encode($_POST['district'] ?? '') ?>;
    const prevMandal = <?= json_encode($_POST['mandal'] ?? '') ?>;

    Object.keys(DISTRICT_MANDALS).sort().forEach(d => {
      const opt = document.createElement("option");
      opt.value = d;
      opt.textContent = d;
      if (d === prevDist) opt.selected = true;
      distSelect.appendChild(opt);
    });

    function loadMandals(dist, selectedMandal = "") {
      mandalSelect.innerHTML = "";
      if (!dist || !DISTRICT_MANDALS[dist]) {
        mandalSelect.disabled = true;
        mandalSelect.innerHTML = '<option value="">-- Select District First --</option>';
        return;
      }
      mandalSelect.disabled = false;
      mandalSelect.innerHTML = '<option value="">-- Select Mandal --</option>';
      DISTRICT_MANDALS[dist].forEach(m => {
        const opt = document.createElement("option");
        opt.value = m;
        opt.textContent = m;
        if (m === selectedMandal) opt.selected = true;
        mandalSelect.appendChild(opt);
      });
    }

    distSelect.addEventListener("change", () => loadMandals(distSelect.value));
    if (prevDist) loadMandals(prevDist, prevMandal);
  </script>
</body>
</html>