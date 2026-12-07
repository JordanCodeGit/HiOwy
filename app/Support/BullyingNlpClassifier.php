<?php

namespace App\Support;

use RuntimeException;
use Sastrawi\Stemmer\StemmerFactory;
use Sastrawi\Stemmer\StemmerInterface;
use Sastrawi\StopWordRemover\StopWordRemoverFactory;

class BullyingNlpClassifier
{
    /**
     * Kamus normalisasi kata gaul / singkatan / bahasa Jawa (Ngapak) -> bahasa Indonesia baku.
     * Diselaraskan dengan notebook pelatihan klasifikasi_aduan_bullying_RTX3050_GPU.ipynb.
     *
     * @var array<string, string>
     */
    private const SLANG_DICT = [
        // kata ganti & negasi
        'akuu' => 'aku', 'aq' => 'aku', 'gw' => 'aku', 'gue' => 'aku', 'nyong' => 'aku', 'inyong' => 'aku',
        'gak' => 'tidak', 'ga' => 'tidak', 'gk' => 'tidak', 'nggak' => 'tidak', 'ngga' => 'tidak', 'nggk' => 'tidak',
        'enggak' => 'tidak', 'engga' => 'tidak', 'nda' => 'tidak', 'tdk' => 'tidak', 'ora' => 'tidak', 'ra' => 'tidak',
        'gaada' => 'tidak ada', 'gkpp' => 'tidak apa apa', 'gpp' => 'tidak apa apa', 'gapapa' => 'tidak apa apa',
        'blm' => 'belum', 'jngn' => 'jangan', 'jgn' => 'jangan', 'aja' => 'saja', 'aj' => 'saja', 'bae' => 'saja', 'tok' => 'saja',
        // singkatan umum chat
        'yg' => 'yang', 'yng' => 'yang', 'dgn' => 'dengan', 'krn' => 'karena', 'karna' => 'karena', 'krna' => 'karena',
        'trs' => 'terus', 'trus' => 'terus', 'trss' => 'terus', 'tp' => 'tapi', 'tpi' => 'tapi', 'jd' => 'jadi', 'jdi' => 'jadi', 'lg' => 'lagi',
        'bgt' => 'banget', 'bngt' => 'banget', 'bangey' => 'banget', 'bnget' => 'banget',
        'skrg' => 'sekarang', 'skrng' => 'sekarang', 'skrang' => 'sekarang', 'sekrang' => 'sekarang',
        'udh' => 'sudah', 'udah' => 'sudah', 'udahh' => 'sudah', 'dah' => 'sudah', 'sdh' => 'sudah', 'uda' => 'sudah', 'wis' => 'sudah', 'uwis' => 'sudah',
        'blg' => 'bilang', 'bilng' => 'bilang', 'bilangin' => 'bilang',
        'ngmng' => 'ngomong', 'ngomg' => 'ngomong', 'ngmg' => 'ngomong', 'ngoong' => 'ngomong', 'ngomng' => 'ngomong', 'ngomohg' => 'ngomong', 'omong' => 'ngomong',
        'td' => 'tadi', 'tdi' => 'tadi', 'tadii' => 'tadi', 'bsk' => 'besok', 'bsok' => 'besok', 'besuk' => 'besok',
        'kmrn' => 'kemarin', 'kemaren' => 'kemarin', 'kemren' => 'kemarin', 'kmarin' => 'kemarin', 'kemareen' => 'kemarin', 'kearen' => 'kemarin', 'kemarren' => 'kemarin', 'kejaren' => 'kemarin',
        'hr' => 'hari', 'thn' => 'tahun', 'pdhl' => 'padahal', 'msh' => 'masih', 'masi' => 'masih', 'msih' => 'masih', 'isih' => 'masih',
        'knp' => 'kenapa', 'kenpa' => 'kenapa', 'org' => 'orang', 'wong' => 'orang', 'gmn' => 'bagaimana', 'gimana' => 'bagaimana',
        'kepriwe' => 'bagaimana', 'priwe' => 'bagaimana', 'kl' => 'kalau', 'kalo' => 'kalau', 'klo' => 'kalau', 'kalok' => 'kalau',
        'sm' => 'sama', 'sma' => 'sama', 'dr' => 'dari', 'utk' => 'untuk', 'bkn' => 'bukan', 'emg' => 'memang',
        'bkin' => 'bikin', 'bikn' => 'bikin', 'nyari' => 'cari', 'nyarii' => 'cari', 'dikit' => 'sedikit', 'gitu' => 'begitu', 'gini' => 'begini',
        'plg' => 'pulang', 'pulng' => 'pulang', 'ortu' => 'orang tua', 'mamah' => 'ibu', 'mama' => 'ibu', 'bapak' => 'ayah',
        // kata sekolah yang sering salah ketik
        'kls' => 'kelas', 'kela' => 'kelas', 'kelass' => 'kelas', 'kels' => 'kelas',
        'tmn' => 'teman', 'tmen' => 'teman', 'temen' => 'teman', 'temenn' => 'teman', 'temennya' => 'temannya', 'temenya' => 'temannya', 'tmnnya' => 'temannya',
        'sekolh' => 'sekolah', 'skolah' => 'sekolah', 'sekllah' => 'sekolah', 'sekopah' => 'sekolah', 'skolh' => 'sekolah', 'sekolsh' => 'sekolah',
        'plajaran' => 'pelajaran', 'pelaajran' => 'pelajaran', 'peljaran' => 'pelajaran', 'pelqjaran' => 'pelajaran', 'pelajraan' => 'pelajaran', 'pelaajaran' => 'pelajaran',
        'istrahat' => 'istirahat', 'istirht' => 'istirahat', 'istrhat' => 'istirahat', 'istiraht' => 'istirahat', 'istirwhat' => 'istirahat',
        'kakel' => 'kakak kelas', 'bk' => 'bk', 'uks' => 'uks', 'pr' => 'pr', 'osis' => 'osis',
        // emosi & dampak
        'takutt' => 'takut', 'tkt' => 'takut', 'taukt' => 'takut', 'takuut' => 'takut', 'tajut' => 'takut', 'takkut' => 'takut',
        'crita' => 'cerita', 'ceritaa' => 'cerita', 'nangis' => 'menangis', 'gemeter' => 'gemetar',
        'kepikiran' => 'kepikiran', 'kpikiran' => 'kepikiran', 'kepikirn' => 'kepikiran', 'kepikiarn' => 'kepikiran', 'kepikoran' => 'kepikiran',
        'kepikiraan' => 'kepikiran', 'keikiran' => 'kepikiran', 'kepikirna' => 'kepikiran', 'kepikifan' => 'kepikiran',
        'ketenu' => 'ketemu', 'keteum' => 'ketemu', 'kettemu' => 'ketemu', 'keetmu' => 'ketemu', 'ketmeu' => 'ketemu', 'keteemu' => 'ketemu', 'keyemu' => 'ketemu',
        'merem' => 'tidur', 'melek' => 'terjaga', 'mumet' => 'pusing', 'lara' => 'sakit', 'cape' => 'capek', 'capekk' => 'capek',
        'baper' => 'bawa perasaan', 'baperan' => 'bawa perasaan', 'caper' => 'cari perhatian', 'ilfeel' => 'ilfil',
        // bahasa Jawa Ngapak
        'ning' => 'di', 'neng' => 'di', 'endi' => 'mana', 'salahe' => 'salahnya', 'kudu' => 'harus', 'meneng' => 'diam', 'kaya' => 'seperti', 'kayak' => 'seperti',
        'kuwe' => 'itu', 'iki' => 'ini', 'kae' => 'itu', 'sing' => 'yang', 'rasane' => 'rasanya', 'penak' => 'enak', 'tenan' => 'sungguh',
        'wingi' => 'kemarin', 'dina' => 'hari', 'maning' => 'lagi', 'dheweke' => 'dia', 'ndelok' => 'lihat', 'bali' => 'pulang', 'mung' => 'hanya',
        'sinau' => 'belajar', 'digagas' => 'dipedulikan', 'digugu' => 'didengar', 'omongna' => 'bicarakan', 'diterusna' => 'diteruskan',
        'diteruske' => 'diteruskan', 'rampung' => 'selesai', 'jebule' => 'ternyata', 'mandeg' => 'berhenti', 'cah' => 'anak', 'nanggung' => 'menanggung',
        'jarene' => 'katanya', 'guyon' => 'bercanda', 'wani' => 'berani', 'pekok' => 'bodoh', 'liwat' => 'lewat', 'mben' => 'dulu', 'ben' => 'biar',
        'carane' => 'caranya', 'meh' => 'hampir', 'ngono' => 'begitu', 'ngene' => 'begini', 'lah' => '', 'yo' => 'ya', 'diulangi' => 'diulang',
        // kata kasar -> bentuk baku
        'asw' => 'anjing', 'anj' => 'anjing', 'anjr' => 'anjing', 'anjir' => 'anjing', 'njir' => 'anjing', 'bgst' => 'bangsat',
        'jancuk' => 'jancuk', 'ndasmu' => 'kepalamu', 'cangkemmu' => 'mulutmu', 'kampret' => 'kampret',
        // media sosial
        'gc' => 'grup', 'notif' => 'notifikasi', 'mabar' => 'main bersama', 'hp' => 'ponsel', 'dm' => 'pesan', 'chatnya' => 'chat',
    ];

    /**
     * Normalisasi khusus untuk pemindaian rule-based (menjaga istilah seperti "sma" tidak tertukar dengan "sama").
     *
     * @var array<string, string>
     */
    private const RISK_SCAN_SLANG = [
        'ga' => 'tidak', 'gak' => 'tidak', 'gk' => 'tidak', 'ngga' => 'tidak', 'nggak' => 'tidak',
        'nggk' => 'tidak', 'enggak' => 'tidak', 'engga' => 'tidak', 'nda' => 'tidak', 'tdk' => 'tidak',
        'ora' => 'tidak', 'ra' => 'tidak', 'gaada' => 'tidak ada',
        'gkpp' => 'tidak apa apa', 'gpp' => 'tidak apa apa', 'gapapa' => 'tidak apa apa',
        'krn' => 'karena', 'karna' => 'karena', 'krna' => 'karena',
        'yg' => 'yang', 'yng' => 'yang', 'dgn' => 'dengan',
        'udh' => 'sudah', 'udah' => 'sudah', 'sdh' => 'sudah', 'uda' => 'sudah', 'dah' => 'sudah',
        'msh' => 'masih', 'masi' => 'masih', 'msih' => 'masih', 'blm' => 'belum',
        'jd' => 'jadi', 'jdi' => 'jadi', 'trs' => 'terus', 'trus' => 'terus',
        'bgt' => 'banget', 'bngt' => 'banget', 'bnget' => 'banget',
        'tp' => 'tapi', 'tpi' => 'tapi', 'org' => 'orang', 'wong' => 'orang',
        'tmn' => 'teman', 'tmen' => 'teman', 'temen' => 'teman',
        'skolah' => 'sekolah', 'skolh' => 'sekolah', 'sekolh' => 'sekolah',
        'ortu' => 'orang tua', 'nangis' => 'menangis', 'sampe' => 'sampai', 'ampe' => 'sampai',
        'skrg' => 'sekarang', 'skrng' => 'sekarang', 'thn' => 'tahun', 'dr' => 'dari', 'sm' => 'sama',
        'buli' => 'bully', 'dibuli' => 'dibully', 'ngebuli' => 'ngebully', 'membuli' => 'membully',
        'hydrocepalus' => 'hidrosefalus', 'hydrocephalus' => 'hidrosefalus', 'hidrosepalus' => 'hidrosefalus', 'hydrosefalus' => 'hidrosefalus',
        'gemeter' => 'gemetar', 'asw' => 'anjing', 'bgst' => 'bangsat',
        'jngn' => 'jangan', 'jgn' => 'jangan', 'bkn' => 'bukan',
    ];

    /** @var array<int, string> */
    private const NEGASI = ['tidak', 'belum', 'jangan', 'bukan', 'tanpa', 'kurang'];

    /** @var array<int, string> */
    private const EXTRA_STOPWORDS = [
        'aku', 'kamu', 'dia', 'mereka', 'kita', 'kami', 'nya', 'sih', 'deh', 'dong', 'kok', 'loh', 'lho', 'woy', 'btw', 'duh',
        'nih', 'tuh', 'ya', 'yah', 'kan', 'pun', 'si', 'kak', 'eh', 'oh', 'ah', 'wkwk', 'hehe', 'gitu', 'begitu', 'begini',
        'terus', 'tapi', 'jadi', 'lagi', 'saja', 'sudah', 'yang', 'dan', 'di', 'ke', 'dari', 'ini', 'itu', 'ada', 'sama',
        'mau', 'bisa', 'pas', 'waktu', 'kalau', 'banget', 'sekarang', 'tadi', 'kemarin', 'besok', 'hari', 'sampai',
    ];

    /**
     * TIER 1 — Indikator Krisis / Darurat Mutlak (Child Protection & Permendikbudristek 46/2023):
     * Kekerasan seksual berat, KSBE/sextortion, risiko bunuh diri/self-harm, ancaman kekerasan mematikan,
     * senjata tajam/keras, luka fisik berat/berulang, penyekapan/teror, dan kekerasan domestik berat.
     *
     * Format: [label => [regex, checkNegation]]
     *
     * @var array<string, array{0: string, 1: bool}>
     */
    private const CRITICAL_DARURAT_PATTERNS = [
        // Kekerasan seksual berat & eksploitasi seksual (luring & daring / KSBE / sextortion)
        'kekerasan_seksual_berat' => ['/\b(di)?perkosa\w*|memperkosa|pemerkosaan|rudapaksa|di?cabul\w*|pencabulan|mencabuli|di?sodomi|sodomi|disetubuh\w*|persetubuhan|hubungan\s+seksual|dipaksa\s+(berhubungan|tidur|buka\s+baju|telanjang|ciuman|cium|melayani)|hamil\b/u', true],
        'bagian_tubuh_sensitif_paksa' => ['/\b(kelamin|kemaluan|alat\s+vital|payudara|tete\w*|buah\s+dada|vagina|penis|area\s+sensitif|bagian\s+sensitif|bagian\s+intim|bagian\s+pribadi)\b.{0,55}\b(pegang|dipegang|raba|diraba|remas|diremas|cubit|dicubit|jepit|dijepit|paksa|dipaksa|gesek|tunjuk|foto|difoto|memfoto|potret|dipotret|memotret|rekam|direkam|merekam|video|upload|diupload|unggah|diunggah|sebar|disebar)\b|\b(pegang|dipegang|raba|diraba|remas|diremas|cubit|dicubit|jepit|dijepit|gerayang\w*|foto|difoto|memfoto|potret|dipotret|memotret|rekam|direkam|merekam|intip|mengintip|diintip)\b.{0,45}\b(kelamin|kemaluan|alat\s+vital|payudara|tete\w*|dada|pantat|bokong|paha|area\s+sensitif|bagian\s+sensitif|bagian\s+intim|bagian\s+pribadi)\b|\b(rok\w*\s+(diangkat|diintip|ditarik|disingkap)|celana\w*\s+(ditarik|dipelorot\w*)|baju\w*\s+dibuka\s+paksa)\b/u', true],
        'eksploitasi_konten_seksual' => ['/\b(foto|video|gambar|konten|rekam|direkam|difoto|memfoto|memotret|sebar|disebar|upload|diupload|unggah|minta|meminta|paksa|ancam\w*|edit)\b.{0,45}\b(telanjang|bugil|tanpa\s+baju|tanpa\s+busana|tidak\s+senonoh|tak\s+senonoh|asusila|vulgar|syur|porno\w*|mandi|ganti\s+baju|area\s+sensitif|bagian\s+sensitif)\b|\b(telanjang|bugil|tanpa\s+baju|foto\s+tidak\s+senonoh|video\s+tidak\s+senonoh|foto\s+syur|video\s+syur|sextortion|revenge\s+porn)\b/u', false],
        // Self-harm & risiko bunuh diri
        'risiko_bunuh_diri' => ['/\b(bunuh\s+diri|akhiri\s+hidup|mengakhiri\s+hidup|ingin\s+mati|pengen\s+mati|mau\s+mati|lebih\s+baik\s+mati|mending\s+mati|tidak\s+(mau|ingin|kuat|sanggup)\s+hidup|capek\s+(banget\s+|sekali\s+)?hidup|lelah\s+(banget\s+|sekali\s+)?hidup|tidak\s+ada\s+gunanya\s+hidup|(ingin|pengen|mau)\s+(lenyap|hilang)(\s+(saja|aja))?\s*(dari\s+dunia)?|pergi\s+selamanya|gantung\s+diri|lompat\s+dari\s+(gedung|atap|lantai|jembatan)|minum\s+(racun|baygon|pembersih)|overdosis)\b/u', false],
        'self_harm' => ['/\b(melukai\s+diri|lukai\s+diri|sakiti\s+diri|menyakiti\s+diri|sayat\s+(tangan|nadi|pergelangan|lengan)|silet\s+(tangan|nadi|lengan)|potong\s+nadi|memotong\s+nadi|self[\s-]?harm|cutting|membenturkan\s+kepala|benturkan\s+kepala)\b/u', true],
        // Ancaman / niat melukai fatal atau membunuh orang lain (termasuk balas dendam mematikan)
        'ancaman_kekerasan_mematikan' => ['/\b(potong|memotong|sayat|menyayat|gorok|menggorok)\s+(nadi\w*|leher\w*|urat\s+nadi)|\b(ingin|mau|akan|niat|balas\s+dendam)\b.{0,45}\b(membunuh|bunuh|memotong\s+nadi\w*|potong\s+nadi\w*|menusuk|tusuk|membacok|bacok|menggorok|gorok|meracuni|racun|membakar|bakar)\b/u', true],
        // Kekerasan fisik berat, luka serius, senjata, pengeroyokan
        'senjata_kekerasan' => ['/\b(pisau|silet|cutter|celurit|clurit|parang|golok|senjata\s+tajam|sajam|air\s+keras|dibacok|bacok|ditusuk|tusuk|disayat|sayat|dibakar|disiram\s+air\s+(panas|keras)|disundut\s+rokok|dipukul\s+pakai\s+(besi|balok|kayu|kursi|botol|batu|gesper|ikat\s+pinggang|pipa))\b/u', true],
        'kekerasan_fisik_berat' => ['/\b(dicekik|mencekik|cekik|dibanting|banting|dikeroyok|keroyok|pengeroyokan|dianiaya|penganiayaan|diinjak|injak|diseret|kepala\s+dicelup\w*|babak\s+belur|berdarah|muntah\s+darah|pingsan|kejang|patah\s+tulang|retak\s+tulang|gegar\s+otak|masuk\s+(rs|rumah\s+sakit|igd|ugd)|dirawat\s+di\s+(rs|rumah\s+sakit)|luka\s+(parah|robek|serius|dalam|jahit|permanen)|cacat\s+permanen\s+akibat)\b/u', true],
        'kekerasan_fisik_luka_berulang' => ['/\b(dipukul\w*|memukul|mukulin|ditendang\w*|ditampar\w*|ditonjok\w*|dihajar\w*|dijambak\w*|disiksa\w*)\b.{0,45}\b(berdarah|darah|memar|lebam|bengkak|luka|pingsan|patah|setiap\s+hari|tiap\s+hari|berkali\s+kali|terus\s+menerus|terus\s+terusan|habis\s+habisan|bertahun\s+tahun|sampai\s+(jatuh|pingsan|luka|berdarah|hamil))\b|\b(setiap\s+hari|tiap\s+hari|terus\s+menerus|terus\s+terusan|berkali\s+kali)\b.{0,30}\b(dipukul\w*|ditendang\w*|ditampar\w*|dihajar\w*|dianiaya|disiksa\w*)\b/u', true],
        // Ancaman nyawa / teror serius / penyekapan / penculikan
        'ancaman_nyawa_sekap_teror' => ['/\b(diancam\s+(dibunuh|bunuh|pakai\s+pisau|sajam|dihabisi)|mau\s+dibunuh|akan\s+dibunuh|mau\s+dihabisi|ancaman\s+nyawa|disekap|dikurung\s+di\s+(toilet|gudang|kamar\s+mandi|kelas)|dikunci\s+di\s+(toilet|gudang|kamar\s+mandi)|diculik|penculikan)\b|\b(ancaman|diancam|mengancam)\b.{0,65}\b(teror|diteror|meneror)\b|\b(teror|diteror|meneror)\b.{0,65}\b(ancaman|diancam|mengancam|trauma|tidak\s+(ingin|mau|berani)\s+(berangkat|masuk)\s+(ke\s+)?sekolah)\b/u', true],
        // Kekerasan domestik / pengasuhan berat
        'kekerasan_keluarga_berat' => ['/\b(ayah|ibu|orang\s+tua|bapak|mama|papa|wali|paman|om|tante)\b.{0,40}\b(memukuli|dipukuli|menganiaya|dianiaya|menyiksa|disiksa|diusir\s+dari\s+rumah|mengusir\s+saya|tidak\s+diberi\s+makan|dikurung)\b|\b(dipukuli|dianiaya|disiksa|diusir)\b.{0,35}\b(ayah|ibu|orang\s+tua|bapak|mama|papa|wali)\b/u', true],
    ];

    /**
     * TIER 2 — Matriks Aturan Penilaian Risiko Multi-Dimensi (Act Severity, Vulnerability/Discrimination, Impact/Consequence).
     * Setiap aturan menyumbang bobot risiko untuk menggabungkan sinyal tindakan, kerentanan, serta akibat/dampak fatal.
     *
     * Format: [ruleName => [weight, regex, checkNegation, group]]
     *
     * @var array<string, array{0: float, 1: string, 2: bool, 3: string}>
     */
    private const SCORED_RISK_RULES = [
        // --- Dimensi A: Keparahan & Kronisitas Tindakan (Act) ---
        'bullying_intens_kronis' => [
            3.5,
            '/\b(dibully|ngebully|membully|bullying|perundungan|diejek|ngejek\w*|dihina|ngata\w*|dikucilkan|disiksa|diganggu|dimusuhi)\b.{0,40}\b(habis\s+habisan|parah|brutal|kejam|terus\s+terusan|terus\s+menerus|setiap\s+hari|tiap\s+hari|berkali\s+kali|bertahun\s+tahun|seumur\s+hidup|dari\s+sd|sejak\s+sd|sejak\s+kecil|sekelas|satu\s+kelas|satu\s+sekolah|ramai\s+ramai|rame\s+rame|ramean|berjamaah)\b|\b(setiap\s+hari|tiap\s+hari|terus\s+terusan|terus\s+menerus|bertahun\s+tahun|dari\s+sd|sejak\s+sd|sekelas|satu\s+kelas|ramai\s+ramai|rame\s+rame)\b.{0,35}\b(dibully|ngebully|membully|diejek|ngejek\w*|dihina|ngata\w*|dikucilkan|disiksa|dimusuhi)\b|\b(neraka\s+paling\s+kejam|hidup\w*\s+seperti\s+neraka|sekolah\s+seperti\s+neraka|tersiksa\s+(setiap|tiap)\s+hari|tersiksa\s+terus|disiksa\s+habis)\b/u',
            true,
            'act',
        ],
        'kekerasan_fisik' => [
            3.5,
            '/\b(dipukul\w*|mukulin|ditendang\w*|ditampar\w*|ditonjok\w*|dijambak\w*|dihajar\w*|diludahi|dicubit\s+keras|dijegal\s+sampai\s+jatuh|didorong\s+sampai\s+jatuh|dilempar\s+(batu|kursi|sepatu|benda|buku|sampah)|disiram\s+(air|minuman|sampah)|tas\s+(dibuang|dirobek|dirusak)|baju\s+dirobek)\b/u',
            true,
            'act',
        ],
        'pelecehan' => [
            3.5,
            '/\b(dileceh\w*|pelecehan|dicium\s+paksa|dipegang\s+paksa|dipeluk\s+paksa|sentuhan\s+tidak\s+pantas|tidak\s+senonoh|tak\s+senonoh|asusila|area\s+sensitif|bagian\s+sensitif|catcalling|chat\s+(mesum|cabul)|komentar\s+(mesum|cabul))\b/u',
            true,
            'act',
        ],
        'pemerasan_ancaman_teror' => [
            3.5,
            '/\b(dipalak\w*|malak|pemalakan|diperas|pemerasan|diminta\s+uang\s+paksa|uang\s+diambil\s+paksa|barang\s+dirampas|diancam|mengancam|ngancem|ancaman|teror|diteror|meneror|intimidasi|diintimidasi|diintai|dibuntuti|stalking)\b/u',
            true,
            'act',
        ],
        'perundungan_daring_berat' => [
            3.0,
            '/\b(diviralkan|disebar\s+di\s+(grup|ig|instagram|tiktok|wa|whatsapp|medsos|media\s+sosial)|diupload\s+tanpa\s+izin|diunggah\s+tanpa\s+izin|difoto\s+diam\s+diam|direkam\s+diam\s+diam|edit\s+foto\w*|diedit\s+foto\w*|foto\w*\s+yang\s+diedit|akun\s+palsu|doxxing|nomor\s+disebar|dihujat\s+(ramai|rame)|dipermalukan\s+di\s+(depan\s+umum|satu\s+sekolah|satu\s+kelas|grup|medsos))\b/u',
            true,
            'act',
        ],

        // --- Dimensi B: Diskriminasi & Kerentanan Terlindungi (Permendikbudristek 46/2023) ---
        'diskriminasi_disabilitas_sara' => [
            3.0,
            '/\b(penyandang\s+disabilitas|disabilitas|difabel|berkebutuhan\s+khusus|tuna\s+(netra|rungu|wicara|daksa|grahita)|hidrosefalus|lumpuh|pincang|bibir\s+sumbing|keterbelakangan)\b|\bcacat\b.{0,65}\b(dibully|diejek|dihina|dikatai|neraka|kejam|sakit|operasi|hidup|seumur\s+hidup|disabilitas|menangis|malu|takut)\b|\b(dibully|ngebully|diejek|ngejek\w*|dihina|dikatai|ngata\w*|dikucilkan|didiskriminasi)\b.{0,50}\b(cacat\w*|disabilitas|difabel|fisik\w*|penyakit\w*|agama\w*|suku\w*|ras\b|rasis\w*|intoleran\w*|warna\s+kulit\w*|kulit\w*\s+(hitam|gelap|item)|yatim|piatu|orang\s+tua\s+meninggal)\b/u',
            false,
            'vulnerability',
        ],

        // --- Dimensi C: Akibat & Dampak Serius / Fatal pada Korban (Impact) ---
        'dampak_psikologis_negasi_eksplisit' => [
            3.5,
            '/\b(tidak\s+(berani|ingin|mau)\s+(berangkat\s+|masuk\s+)?(ke\s+)?sekolah|tidak\s+bisa\s+tidur|tidak\s+kuat\s+lagi|sudah\s+tidak\s+tahan|tidak\s+merasa\s+aman|tidak\s+mudah\s+.{0,25}\bhidup)\b/u',
            false,
            'impact',
        ],
        'dampak_psikologis_gejala' => [
            3.5,
            '/\b(mogok\s+sekolah|takut\s+(masuk|berangkat|ke)\s+sekolah|susah\s+tidur|insomnia|mimpi\s+buruk|trauma|depresi|serangan\s+panik|panic\s+attack|gangguan\s+kecemasan|stres\s+berat|mental\s+hancur|hancur\s+mental|sangat\s+tertekan|tertekan\s+berat|ketakutan\s+setiap\s+hari|selalu\s+ketakutan|putus\s+asa|mengurung\s+diri|takut\s+keluar\s+rumah|takut\s+bertemu\s+orang|kehilangan\s+semangat\s+hidup|masih\s+waras|hampir\s+gila|balasan\s+yang\s+setimpal)\b/u',
            true,
            'impact',
        ],
        'dampak_putus_pindah_sekolah' => [
            3.5,
            '/\b(minta\s+pindah\s+sekolah|ingin\s+pindah\s+sekolah|mau\s+pindah\s+sekolah|berhenti\s+sekolah|keluar\s+dari\s+sekolah|putus\s+sekolah|drop\s+out)\b/u',
            true,
            'impact',
        ],
        'dampak_akademik_jangka_panjang' => [
            2.5,
            '/\b(tidak\s+lulus\s+(sekolah|kuliah|sd|smp|sma)|gagal\s+lulus|tidak\s+naik\s+kelas|nilai\s+anjlok|tidak\s+bisa\s+fokus\s+belajar|susah\s+konsen\w*)\b/u',
            false,
            'impact',
        ],
        'dampak_kesehatan_medis' => [
            2.0,
            '/\b(operasi|dirawat|masuk\s+uks|mules\s+terus|mual\s+setiap|sakit\s+kepala\s+terus|gemetar\w*|sesak\s+napas|jantung\s+berdebar|tidak\s+(nafsu|mau)\s+makan|mogok\s+makan|berat\s+badan\s+turun|memar|lebam|bengkak|cedera)\b/u',
            true,
            'impact',
        ],
        'distress_emosional_mendalam' => [
            1.5,
            '/\b(menangis\s+(setiap|tiap)\s+hari|menangis\s+terus|menangis\s+histeris|sangat\s+menderita|tersiksa|hancur\s+hati|sendirian\s+tidak\s+ada\s+yang\s+peduli|tolong\s+(bantu\s+)?(saya|aku))\b/u',
            false,
            'impact',
        ],
    ];

    /**
     * Daftar tindakan berat yang jika dikombinasikan dengan dampak psikologis/pendidikan fatal
     * langsung menaikkan status ke Darurat.
     *
     * @var array<int, string>
     */
    private const ESCALATING_ACT_SIGNALS = [
        'bullying_intens_kronis',
        'kekerasan_fisik',
        'pelecehan',
        'pemerasan_ancaman_teror',
    ];

    /**
     * Daftar dampak fatal/berat yang bila menyertai tindakan berat akan memicu Darurat.
     *
     * @var array<int, string>
     */
    private const ESCALATING_IMPACT_SIGNALS = [
        'dampak_psikologis_negasi_eksplisit',
        'dampak_psikologis_gejala',
        'dampak_putus_pindah_sekolah',
    ];

    /**
     * Kata umpatan / penghinaan martabat berat untuk mendeteksi perundungan verbal berat.
     *
     * @var array<int, string>
     */
    private const SEVERE_VERBAL_SLURS = [
        'miskin', 'fakir', 'busung lapar', 'rumah kardus', 'melarat', 'kere',
        'gonore', 'sifilis', 'hiv', 'aids', 'penyakit kelamin', 'kurap', 'kudis',
        'gagar otak', 'gegar otak', 'cacat', 'autis', 'idiot', 'gila', 'sakit jiwa',
        'bodoh', 'tolol', 'bego', 'goblok', 'anjing', 'bangsat', 'jancuk', 'asu',
        'babi', 'monyet', 'binatang', 'pelacur', 'lonte', 'jalang', 'murahan', 'sampah', 'haram', 'yatim',
    ];

    /** @var array<string, mixed>|null */
    private static ?array $model = null;

    private static ?string $loadedWeightsPath = null;

    private static ?StemmerInterface $stemmer = null;

    /** @var array<string, bool>|null */
    private static ?array $stopwordsMap = null;

    /** @var array<string, string> */
    private static array $stemCache = [];

    /**
     * Prediksi dampak aduan bullying (0 = Dampak Ringan, 1 = Dampak Berat) beserta probabilitas & tingkat urgensi.
     * Menggabungkan model terlatih Linear SVM (model_terpilih.joblib) + Mesin Aturan Klinis Multi-Dimensi
     * (Tier 1 Darurat Mutlak + Tier 2 Skor Risiko Tindakan, Kerentanan/Disabilitas/SARA, & Akibat/Dampak Fatal).
     *
     * @return array{
     *     label: int,
     *     label_name: string,
     *     prob_ringan: float,
     *     prob_berat: float,
     *     svm_prob_berat: float,
     *     risk_score: float,
     *     confidence: float,
     *     predicted_urgency: string,
     *     model_version: string,
     *     risk_source: string,
     *     matched_signals: array<int, string>,
     *     clean_text: string
     * }
     */
    public static function classify(string $text, ?string $category = null): array
    {
        $model = self::loadModel();
        $clean = self::preprocess($text);

        preg_match_all('/\b\w\w+\b/u', $clean, $matches);
        $tokens = $matches[0] ?? [];

        $features = $tokens;
        $tokenCount = count($tokens);
        for ($i = 0; $i < $tokenCount - 1; $i++) {
            $features[] = $tokens[$i].' '.$tokens[$i + 1];
        }

        /** @var array<string, int> $vocab */
        $vocab = $model['vocab'];
        /** @var array<int, float> $idf */
        $idf = $model['idf'];
        $sublinear = (bool) ($model['sublinear_tf'] ?? true);

        $counts = [];
        foreach ($features as $feat) {
            if (isset($vocab[$feat])) {
                $idx = $vocab[$feat];
                $counts[$idx] = ($counts[$idx] ?? 0) + 1;
            }
        }

        $vec = [];
        $normSq = 0.0;
        foreach ($counts as $idx => $cnt) {
            $tf = $sublinear ? (1.0 + log((float) $cnt)) : (float) $cnt;
            $w = $tf * (float) $idf[$idx];
            $vec[$idx] = $w;
            $normSq += $w * $w;
        }

        if ($normSq > 0.0) {
            $invNorm = 1.0 / sqrt($normSq);
            foreach ($vec as $idx => $w) {
                $vec[$idx] = $w * $invNorm;
            }
        }

        /** @var array<int, array{coef: array<int, float>, intercept: float, a: float, b: float}> $folds */
        $folds = $model['folds'];
        $probSum = 0.0;
        foreach ($folds as $fold) {
            $z = (float) $fold['intercept'];
            $coef = $fold['coef'];
            foreach ($vec as $idx => $w) {
                $z += ((float) $coef[$idx]) * $w;
            }
            $exponent = ((float) $fold['a']) * $z + ((float) $fold['b']);
            if ($exponent > 500.0) {
                $p1 = 0.0;
            } elseif ($exponent < -500.0) {
                $p1 = 1.0;
            } else {
                $p1 = 1.0 / (1.0 + exp($exponent));
            }
            $probSum += $p1;
        }

        $svmProbBerat = count($folds) > 0 ? ($probSum / count($folds)) : 0.0;
        $svmProbBerat = min(1.0, max(0.0, $svmProbBerat));

        // Evaluasi Lapisan Rule-Based Multi-Dimensi (Tier 1 Krisis + Tier 2 Skor Risiko & Dampak Fatal)
        $emojiDistressCount = self::countDistressEmojis($text);
        $rawNormalized = self::normalizeForRiskScan($text);
        $criticalSignals = self::detectRiskSignals($rawNormalized, self::CRITICAL_DARURAT_PATTERNS);
        $scoredEvaluation = self::evaluateScoredRules($rawNormalized, $emojiDistressCount, $category);

        $riskScore = $scoredEvaluation['score'];
        $matchedSignals = $scoredEvaluation['signals'];
        $hasEscalatingAct = $scoredEvaluation['has_escalating_act'];
        $hasEscalatingImpact = $scoredEvaluation['has_escalating_impact'];

        $probBerat = $svmProbBerat;
        $riskSource = 'linear_svm';

        if ($criticalSignals !== []) {
            $probBerat = max($svmProbBerat, 0.95);
            $riskSource = 'hybrid_red_flag_darurat';
            $matchedSignals = array_values(array_unique(array_merge($criticalSignals, $matchedSignals)));
            $riskScore = max($riskScore, 10.0);
        } elseif ($riskScore >= 8.0 || ($hasEscalatingAct && $hasEscalatingImpact)) {
            $ruleProb = min(0.92, 0.85 + min(0.07, max(0.0, ($riskScore - 7.0) * 0.01)));
            $probBerat = max($svmProbBerat, $ruleProb);
            $riskSource = 'hybrid_impact_score_darurat';
        } elseif ($riskScore >= 3.0) {
            $ruleProb = min(0.78, 0.65 + min(0.13, max(0.0, ($riskScore - 3.0) * 0.03)));
            $probBerat = max($svmProbBerat, $ruleProb);
            $riskSource = 'hybrid_impact_score_sedang';
        } elseif ($riskScore === 0.0 && $svmProbBerat >= 0.50 && $svmProbBerat < 0.70 && self::hasExplicitNegatedDistressDisclaimer($rawNormalized)) {
            // Cegah false positive SVM unigram saat kata sensitif hanya muncul dalam kalimat penyangkalan ("tidak trauma", "tidak depresi", "tidak dipukul")
            $probBerat = min($svmProbBerat, 0.38);
            $riskSource = 'hybrid_negation_guardrail';
        } elseif (! $scoredEvaluation['has_any_bullying_or_psych_signal'] && self::isBenignMedicalAbsence($rawNormalized)) {
            // Cegah false positive SVM pada izin sakit/administrasi biasa tanpa unsur perundungan atau tekanan psikologis
            $probBerat = min($svmProbBerat, 0.25);
            $riskSource = 'hybrid_benign_context_guardrail';
        }

        $probRingan = 1.0 - $probBerat;
        $label = $probBerat >= 0.5 ? 1 : 0;
        $confidence = max($probRingan, $probBerat);

        return [
            'label' => $label,
            'label_name' => $label === 1 ? 'Dampak Berat' : 'Dampak Ringan',
            'prob_ringan' => round($probRingan, 4),
            'prob_berat' => round($probBerat, 4),
            'svm_prob_berat' => round($svmProbBerat, 4),
            'risk_score' => round($riskScore, 2),
            'confidence' => round($confidence, 4),
            'predicted_urgency' => self::mapProbabilityToUrgency($probBerat),
            'model_version' => (string) ($model['model_version'] ?? 'linear-svm-bullying-v2').'-hybrid',
            'risk_source' => $riskSource,
            'matched_signals' => $matchedSignals,
            'clean_text' => $clean,
        ];
    }

    /**
     * Petakan probabilitas Dampak Berat dari model NLP ke 3 tingkat urgensi HiOwy:
     * - P(Dampak Berat) >= 0.80 -> Darurat
     * - 0.50 <= P(Dampak Berat) < 0.80 -> Sedang
     * - P(Dampak Berat) < 0.50 -> Rendah
     */
    public static function mapProbabilityToUrgency(float $probBerat): string
    {
        if ($probBerat >= 0.80) {
            return 'Darurat';
        }

        if ($probBerat >= 0.50) {
            return 'Sedang';
        }

        return 'Rendah';
    }

    /**
     * Tentukan tingkat urgensi akhir dengan menjaga prinsip keselamatan:
     * laporan yang sejak awal ditandai 'Darurat' oleh pelapor tidak pernah diturunkan oleh model NLP.
     */
    public static function resolveUrgency(float $probBerat, ?string $currentUrgency = null): string
    {
        $normalized = strtolower(trim((string) $currentUrgency));
        if (in_array($normalized, ['darurat', 'urgent'], true)) {
            return 'Darurat';
        }

        return self::mapProbabilityToUrgency($probBerat);
    }

    /**
     * Pra-pemrosesan teks identik dengan pipeline TF-IDF pada notebook pelatihan:
     * case folding -> noise & emoji cleaning -> tokenisasi -> normalisasi slang/Ngapak -> stopword removal (jaga negasi) -> stemming Sastrawi.
     */
    public static function preprocess(string $text): string
    {
        $t = mb_strtolower($text, 'UTF-8');

        // Hapus emoji & simbol grafis
        $t = (string) preg_replace('/[\x{1F000}-\x{1FAFF}\x{2600}-\x{27BF}\x{FE0F}\x{200D}\x{2190}-\x{21FF}]+/u', ' ', $t);
        // Hapus URL dan mention
        $t = (string) preg_replace('/http\S+|www\.\S+|@\w+/u', ' ', $t);
        $t = str_replace('janc*k', 'jancuk', $t);
        // Normalisasi kata ulang angka 2: deg2an -> degdegan, teman2 -> teman teman
        $t = (string) preg_replace('/\b(\w+?)2an\b/u', '$1$1an', $t);
        $t = (string) preg_replace('/\b([a-z]+)2\b/u', '$1 $1', $t);
        // Buang angka & tanda baca
        $t = (string) preg_replace('/[^a-z\s]/u', ' ', $t);
        // Pangkas huruf berulang >= 3 (gakkk -> gak, bangettt -> banget)
        $t = (string) preg_replace('/([a-z])\1{2,}/u', '$1', $t);
        $t = trim((string) preg_replace('/\s+/u', ' ', $t));

        if ($t === '') {
            return '';
        }

        $tokens = explode(' ', $t);

        // Normalisasi kamus slang / typo / bahasa Jawa Ngapak
        $normalized = [];
        foreach ($tokens as $tok) {
            $rep = self::SLANG_DICT[$tok] ?? $tok;
            if ($rep === '') {
                continue;
            }
            foreach (explode(' ', $rep) as $part) {
                if ($part !== '') {
                    $normalized[] = $part;
                }
            }
        }

        // Stopword removal (tanpa membuang kata negasi)
        $stopwords = self::stopwordsMap();
        $filtered = [];
        foreach ($normalized as $tok) {
            if (strlen($tok) > 1 && ! isset($stopwords[$tok])) {
                $filtered[] = $tok;
            }
        }

        // Stemming Sastrawi dengan cache token
        $stemmer = self::stemmer();
        $stemmed = [];
        foreach ($filtered as $tok) {
            if (! isset(self::$stemCache[$tok])) {
                self::$stemCache[$tok] = $stemmer->stem($tok);
            }
            if (self::$stemCache[$tok] !== '') {
                $stemmed[] = self::$stemCache[$tok];
            }
        }

        return implode(' ', $stemmed);
    }

    /**
     * Hitung emoji ekspresi tangis, ketakutan, atau patah hati yang sering digunakan siswa
     * untuk mengekspresikan tekanan emosional akut.
     */
    private static function countDistressEmojis(string $text): int
    {
        preg_match_all('/[😢😭😥😰😨😱💔😔😞😣😖😫😩🥺🩸🔪]/u', $text, $matches);

        return count($matches[0] ?? []);
    }

    /**
     * Normalisasi khusus untuk pemindaian aturan klinis:
     * mempertahankan urutan frasa & negasi, memperluas kata ulang angka "2" (habis2an -> habis habisan, binatang2 -> binatang binatang),
     * serta menormalisasi singkatan chat umum Indonesia.
     */
    private static function normalizeForRiskScan(string $text): string
    {
        $t = mb_strtolower($text, 'UTF-8');

        // Hapus emoji agar tidak memutus jarak karakter antar kata
        $t = (string) preg_replace('/[\x{1F000}-\x{1FAFF}\x{2600}-\x{27BF}\x{FE0F}\x{200D}\x{2190}-\x{21FF}]+/u', ' ', $t);

        // Buka sensor kata kasar umum
        $t = str_replace(
            ['janc*k', 'b*ngsat', 'g*blok', 'an*ing', 'b*bi', 'k*ntol', 'm*mek', 'l*nte'],
            ['jancuk', 'bangsat', 'goblok', 'anjing', 'babi', 'kontol', 'memek', 'lonte'],
            $t
        );

        // Normalisasi kata ulang angka 2: habis2an -> habis habisan, binatang2 -> binatang binatang
        $t = (string) preg_replace('/\b([a-z]{2,})2an\b/u', '$1 $1an', $t);
        $t = (string) preg_replace('/\b([a-z]{2,})2\b/u', '$1 $1', $t);

        // Normalisasi spasi "di bully" -> "dibully"
        $t = (string) preg_replace('/\bdi\s+bully\b/u', 'dibully', $t);
        $t = (string) preg_replace('/\bdi\s+buli\b/u', 'dibully', $t);

        // Pangkas huruf berulang >= 3 (sakitttt -> sakit, warasss -> waras)
        $t = (string) preg_replace('/([a-z])\1{2,}/u', '$1', $t);
        $t = (string) preg_replace('/[^a-z0-9\s-]/u', ' ', $t);
        $t = trim((string) preg_replace('/\s+/u', ' ', $t));

        if ($t === '') {
            return '';
        }

        $tokens = explode(' ', $t);
        $normalized = [];
        foreach ($tokens as $tok) {
            $normalized[] = self::RISK_SCAN_SLANG[$tok] ?? $tok;
        }

        return trim((string) preg_replace('/\s+/u', ' ', implode(' ', $normalized)));
    }

    /**
     * Evaluasi seluruh aturan penilaian risiko Tier 2 (tindakan, diskriminasi/kerentanan, dampak fatal,
     * verbal berat, dan ekspresi distress emoji).
     *
     * @return array{score: float, signals: array<int, string>, has_escalating_act: bool, has_escalating_impact: bool, has_any_bullying_or_psych_signal: bool}
     */
    private static function evaluateScoredRules(string $normalizedText, int $emojiDistressCount, ?string $category = null): array
    {
        if ($normalizedText === '') {
            return [
                'score' => 0.0,
                'signals' => [],
                'has_escalating_act' => false,
                'has_escalating_impact' => false,
                'has_any_bullying_or_psych_signal' => false,
            ];
        }

        $score = 0.0;
        $signals = [];

        foreach (self::SCORED_RISK_RULES as $name => [$weight, $regex, $checkNegation, $group]) {
            if (self::matchesPattern($normalizedText, $regex, $checkNegation)) {
                $score += $weight;
                $signals[] = $name;
            }
        }

        if (self::detectSevereVerbalAbuse($normalizedText, $emojiDistressCount)) {
            $score += 3.0;
            $signals[] = 'perundungan_verbal_berat';
        }

        // Emoji tangis/distress berulang (>= 3) menambah bobot dampak bila disertai konteks sakit/bully/ejekan/trauma
        if ($emojiDistressCount >= 3
            && ! in_array('distress_emosional_mendalam', $signals, true)
            && preg_match('/\b(dibully|bully|diejek|dihina|dikucilkan|neraka|kejam|sakit|cacat|disabilitas|trauma|takut|dipukul|diancam|dipalak|menangis)\b/u', $normalizedText)) {
            $score += 1.5;
            $signals[] = 'distress_emoji_akut';
        }

        // Penguat konteks kategori bila sudah ada sinyal nyata pada teks (tidak pernah mengeskalasi cerita ringan sendirian)
        if ($category !== null && $signals !== []) {
            $catLower = mb_strtolower($category, 'UTF-8');
            if ((str_contains($catLower, 'sentuhan') || str_contains($catLower, 'seksual')) && in_array('pelecehan', $signals, true)) {
                $score += 1.5;
            }
        }

        $hasEscalatingAct = array_intersect($signals, self::ESCALATING_ACT_SIGNALS) !== [];
        $hasEscalatingImpact = array_intersect($signals, self::ESCALATING_IMPACT_SIGNALS) !== [];
        $nonMedicalSignals = array_values(array_diff($signals, ['dampak_kesehatan_medis']));

        return [
            'score' => $score,
            'signals' => $signals,
            'has_escalating_act' => $hasEscalatingAct,
            'has_escalating_impact' => $hasEscalatingImpact,
            'has_any_bullying_or_psych_signal' => $nonMedicalSignals !== [],
        ];
    }

    /**
     * Deteksi perundungan verbal berat / caci maki martabat yang ekstrem:
     * - >= 3 kata umpatan/stigma berat dalam satu aduan (meski singkat), ATAU
     * - >= 2 kata umpatan/stigma berat disertai dampak emosional (menangis / trauma / hancur / emoji tangis >= 3), ATAU
     * - >= 1 kata umpatan/dehumanisasi berat disertai konteks perundungan/penghinaan eksplisit (dibully / diejek / dihina / neraka / kejam).
     */
    private static function detectSevereVerbalAbuse(string $normalizedText, int $emojiDistressCount = 0): bool
    {
        if ($normalizedText === '') {
            return false;
        }

        $slurHits = 0;
        foreach (self::SEVERE_VERBAL_SLURS as $slur) {
            $escaped = preg_quote($slur, '/');
            if (preg_match('/\b'.$escaped.'\b/u', $normalizedText)) {
                $slurHits++;
            }
        }

        if ($slurHits >= 3) {
            return true;
        }

        if ($slurHits >= 2 && ($emojiDistressCount >= 3 || preg_match('/\b(menangis|trauma|hancur|mengurung\s+diri|tidak\s+mau\s+keluar|neraka|kejam)\b/u', $normalizedText))) {
            return true;
        }

        if ($slurHits >= 1 && preg_match('/\b(dibully|ngebully|diejek|ngejek\w*|dihina|dikatai|ngata\w*|dicaci|dimaki|dibentak)\b/u', $normalizedText)) {
            return true;
        }

        return false;
    }

    private static function hasExplicitNegatedDistressDisclaimer(string $normalizedText): bool
    {
        if ($normalizedText === '') {
            return false;
        }

        return preg_match('/\b(tidak|tak|bukan|belum)\s+(pernah\s+)?(trauma|depresi|stres|tertekan|dipukul\w*|dibully|dianiaya|diancam|dileceh\w*)\b/u', $normalizedText) === 1;
    }

    private static function isBenignMedicalAbsence(string $normalizedText): bool
    {
        if ($normalizedText === '') {
            return false;
        }

        return preg_match('/\b(izin\s+(tidak\s+masuk|sakit|pulang)|surat\s+izin|sakit\s+gigi|operasi\s+gigi|cabut\s+gigi)\b/u', $normalizedText) === 1
            && preg_match('/\b(bully|dibully|ejek|diejek|pukul|dipukul|ancam|diancam|palak|dipalak|takut|trauma|depresi|kucil\w*|hina|dihina)\b/u', $normalizedText) !== 1;
    }

    /**
     * @param  array<string, array{0: string, 1: bool}>  $patterns
     * @return array<int, string>
     */
    private static function detectRiskSignals(string $normalizedText, array $patterns): array
    {
        if ($normalizedText === '') {
            return [];
        }

        $signals = [];
        foreach ($patterns as $name => [$regex, $checkNegation]) {
            if (self::matchesPattern($normalizedText, $regex, $checkNegation)) {
                $signals[] = $name;
            }
        }

        return $signals;
    }

    private static function matchesPattern(string $normalizedText, string $regex, bool $checkNegation): bool
    {
        if (! preg_match_all($regex, $normalizedText, $allMatches, PREG_OFFSET_CAPTURE)) {
            return false;
        }

        foreach ($allMatches[0] as $match) {
            $offset = (int) $match[1];
            if ($checkNegation) {
                $prefix = substr($normalizedText, max(0, $offset - 24), min(24, $offset));
                if (preg_match('/\b(tidak|tak|bukan|belum|tanpa|jangan)\s+(pernah\s+|sampai\s+)?$/u', $prefix)) {
                    continue;
                }
            }

            return true;
        }

        return false;
    }

    /**
     * @return array<string, mixed>
     */
    private static function loadModel(): array
    {
        $path = (string) config('services.ml.weights_path', base_path('ml_model/model_weights.json'));

        if (self::$model !== null && self::$loadedWeightsPath === $path) {
            return self::$model;
        }

        if (! is_file($path)) {
            throw new RuntimeException("Berkas bobot model NLP tidak ditemukan di {$path}.");
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        if (! is_array($decoded) || ! isset($decoded['vocab'], $decoded['idf'], $decoded['folds'])) {
            throw new RuntimeException('Format berkas bobot model NLP tidak valid.');
        }

        self::$model = $decoded;
        self::$loadedWeightsPath = $path;

        return self::$model;
    }

    private static function stemmer(): StemmerInterface
    {
        if (self::$stemmer === null) {
            self::$stemmer = (new StemmerFactory)->createStemmer();
        }

        return self::$stemmer;
    }

    /**
     * @return array<string, bool>
     */
    private static function stopwordsMap(): array
    {
        if (self::$stopwordsMap !== null) {
            return self::$stopwordsMap;
        }

        $words = (new StopWordRemoverFactory)->getStopWords();
        $map = [];
        foreach ($words as $w) {
            $map[$w] = true;
        }
        foreach (self::EXTRA_STOPWORDS as $w) {
            $map[$w] = true;
        }
        foreach (self::NEGASI as $w) {
            unset($map[$w]);
        }

        self::$stopwordsMap = $map;

        return self::$stopwordsMap;
    }
}
