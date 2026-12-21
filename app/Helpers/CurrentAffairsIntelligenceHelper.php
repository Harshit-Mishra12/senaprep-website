<?php

namespace App\Helpers;

use Illuminate\Support\Str;

class CurrentAffairsIntelligenceHelper
{
    /**
     * Generate direct, factual, high-yield NDA / CDS / AFCAT exam questions,
     * crisp 4-choice options, accurate explanations, and actionable SSB speaking points.
     *
     * @param object $item
     * @return array
     */
    public static function generateIntelligence($item): array
    {
        $title = trim($item->title ?? '');
        $summary = trim($item->summary ?? '');
        $category = trim($item->category ?? 'National');
        $subcategory = trim($item->subcategory ?? '');
        $combined = strtolower($title . ' ' . $summary . ' ' . $subcategory);

        // Deterministic hash seed per article
        $seed = abs(crc32($title . '_' . ($item->id ?? 1)));

        // 1. Check if AI-generated quiz_data exists
        $aiQuiz = null;
        if (!empty($item->quiz_data)) {
            $aiQuiz = is_array($item->quiz_data) ? $item->quiz_data : json_decode($item->quiz_data, true);
        }

        // Build SSB frameworks (always available and tailored)
        $data = self::buildDynamicNdaQuestion($title, $summary, $category, $subcategory, $combined, $seed);

        if ($aiQuiz && !empty($aiQuiz['question']) && !empty($aiQuiz['options']) && is_array($aiQuiz['options'])) {
            $options = [
                'A' => $aiQuiz['options']['A'] ?? ($aiQuiz['options'][0] ?? 'Option A'),
                'B' => $aiQuiz['options']['B'] ?? ($aiQuiz['options'][1] ?? 'Option B'),
                'C' => $aiQuiz['options']['C'] ?? ($aiQuiz['options'][2] ?? 'Option C'),
                'D' => $aiQuiz['options']['D'] ?? ($aiQuiz['options'][3] ?? 'Option D'),
            ];

            $correctOption = strtoupper(trim((string)($aiQuiz['correct_option'] ?? 'A')));
            if (!in_array($correctOption, ['A', 'B', 'C', 'D'])) {
                $correctOption = 'A';
            }

            return [
                'question' => $aiQuiz['question'],
                'options' => $options,
                'correct_option' => $correctOption,
                'explanation' => $aiQuiz['explanation'] ?? $data['explanation'],
                'is_ai_generated' => true,
                'ssb_strategic' => $data['ssb_strategic'],
                'ssb_gd' => $data['ssb_gd'],
                'ssb_io_question' => $data['ssb_io_question'],
            ];
        }

        // 2. Fallback to deterministic NDA/CDS rule engine
        $options = [
            'A' => $data['correct'],
            'B' => $data['distractor_1'],
            'C' => $data['distractor_2'],
            'D' => $data['distractor_3'],
        ];

        $keys = ['A', 'B', 'C', 'D'];
        $correctIndex = $seed % 4; // 0 => A, 1 => B, 2 => C, 3 => D
        $correctKey = $keys[$correctIndex];

        if ($correctKey !== 'A') {
            $temp = $options[$correctKey];
            $options[$correctKey] = $options['A'];
            $options['A'] = $temp;
        }

        return [
            'question' => $data['question'],
            'options' => $options,
            'correct_option' => $correctKey,
            'explanation' => $data['explanation'],
            'is_ai_generated' => false,
            'ssb_strategic' => $data['ssb_strategic'],
            'ssb_gd' => $data['ssb_gd'],
            'ssb_io_question' => $data['ssb_io_question'],
        ];
    }

    /**
     * Build truly dynamic, entity-specific NDA/CDS/AFCAT questions based on article title and content.
     */
    private static function buildDynamicNdaQuestion(string $title, string $summary, string $category, string $subcategory, string $text, int $seed): array
    {
        $cleanTitle = preg_replace('/ - [^ -]+$/', '', $title);
        $cleanTitle = preg_replace('/ [|❘].+$/u', '', $cleanTitle);

        // -------------------------------------------------------------
        // A. SPECIFIC NAMED PERSONALITIES & BIOGRAPHIES
        // -------------------------------------------------------------

        // 1. Shubhanshu Shukla (Astronaut / IAF)
        if (str_contains($text, 'shubhanshu shukla')) {
            return [
                'question' => "Group Captain Shubhanshu Shukla of the Indian Air Force (IAF) was selected by ISRO as the primary astronaut for which landmark international space mission?",
                'correct' => "Axiom Mission-4 (Ax-4) to the International Space Station (ISS)",
                'distractor_1' => "Artemis II Lunar Orbital Mission",
                'distractor_2' => "Chandrayaan-4 Lunar Sample Return Mission",
                'distractor_3' => "Aditya-L2 Solar Corona Mission",
                'explanation' => "Direct AFCAT/NDA Fact: Group Captain Shubhanshu Shukla, a distinguished IAF Test Pilot, was designated by ISRO as the prime astronaut to fly to the ISS on the Axiom-4 commercial human spaceflight mission.",
                'ssb_strategic' => "Aerospace Leadership: IAF test pilots forming the core astronaut cadre of Gaganyaan reflects military-civil synergy in frontier tech.",
                'ssb_gd' => "GD Topic: India's human spaceflight program and space diplomacy with NASA and international partners.",
                'ssb_io_question' => "IO Question: 'Which branch of the Armed Forces do India's first four designated Gaganyaan astronauts belong to?'",
            ];
        }

        // 2. Lata Mangeshkar
        if (str_contains($text, 'lata mangeshkar')) {
            return [
                'question' => "In which year was the legendary playback singer Lata Mangeshkar conferred India's highest civilian honour, the 'Bharat Ratna'?",
                'correct' => "2001",
                'distractor_1' => "1999",
                'distractor_2' => "2008",
                'distractor_3' => "1991",
                'explanation' => "Direct NDA/CDS Fact: Lata Mangeshkar was awarded the Bharat Ratna in 2001. She was also honoured with the Dadasaheb Phalke Award (1989) and France's Legion of Honour (2007).",
                'ssb_strategic' => "Cultural Soft Power: Iconic cultural ambassadors cultivate global goodwill and national unity across linguistic boundaries.",
                'ssb_gd' => "GD Topic: The role of music, cinema, and cultural icons in shaping modern Indian national identity.",
                'ssb_io_question' => "IO Question: 'Name two other musicians or singers who have been conferred the Bharat Ratna.'",
            ];
        }

        // 3. Waheeda Rehman / Cinema / Dadasaheb Phalke
        if (str_contains($text, 'waheeda rehman') || str_contains($text, 'dadasaheb phalke') || (str_contains($text, 'national film award') && str_contains($text, 'cinema'))) {
            return [
                'question' => "What is the name of India's highest and most prestigious official award in the field of Cinema, presented annually at the National Film Awards?",
                'correct' => "Dadasaheb Phalke Award",
                'distractor_1' => "Sangeet Natak Akademi Ratna",
                'distractor_2' => "Sahitya Akademi Fellowship",
                'distractor_3' => "Lalit Kala Ratna",
                'explanation' => "Direct NDA/CDS Fact: The Dadasaheb Phalke Award (instituted in 1969 to commemorate the father of Indian cinema) is India's highest award in cinema, conferred by the Directorate of Film Festivals, Ministry of Information & Broadcasting.",
                'ssb_strategic' => "Creative Heritage: Cinema serves as a vital instrument of cultural soft power and public awareness in India.",
                'ssb_gd' => "GD Topic: Indian cinema as a tool of global cultural diplomacy and soft power.",
                'ssb_io_question' => "IO Question: 'Who was the first recipient of the prestigious Dadasaheb Phalke Award in 1969?'",
            ];
        }

        // 4. US National Book Awards / Specific Books
        if (str_contains($text, 'us national book') || str_contains($text, 'national book award')) {
            return [
                'question' => "The prestigious 'National Book Award' is one of the world's most distinguished annual literary prizes established in which country?",
                'correct' => "United States (National Book Foundation)",
                'distractor_1' => "United Kingdom",
                'distractor_2' => "France",
                'distractor_3' => "Canada",
                'explanation' => "Direct NDA/CDS Fact: The National Book Award is an American literary award established in 1936 to celebrate the best of American literature across Fiction, Nonfiction, Poetry, Translated Literature, and Young People's Literature.",
                'ssb_strategic' => "Global Literature: Tracking global literary benchmarks and translations enhances strategic intercultural communication.",
                'ssb_gd' => "GD Angle: The impact of global literary and media prizes in highlighting diverse socio-political issues.",
                'ssb_io_question' => "IO Question: 'What is the difference between the Booker Prize and the International Booker Prize?'",
            ];
        }

        // 5. Chaman Arora / Sahitya Akademi Award
        if (str_contains($text, 'chaman arora') || (str_contains($text, 'sahitya akademi') && str_contains($text, 'dogri'))) {
            return [
                'question' => "Author Chaman Arora was conferred the Sahitya Akademi Award 2024 for his play/book 'Ik Hor Ashwthama' in which recognized Indian language?",
                'correct' => "Dogri",
                'distractor_1' => "Kashmiri",
                'distractor_2' => "Punjabi",
                'distractor_3' => "Maithili",
                'explanation' => "Direct NDA/CDS Fact: Chaman Arora won the Sahitya Akademi Award 2024 in Dogri for his book 'Ik Hor Ashwthama'. Dogri was included in the Eighth Schedule of the Indian Constitution via the 92nd Constitutional Amendment Act, 2003.",
                'ssb_strategic' => "Constitutional Languages: Safeguarding regional linguistic heritage reinforces national integration and democratic plurality.",
                'ssb_gd' => "GD Topic: Preserving indigenous regional languages in the era of digital English dominance.",
                'ssb_io_question' => "IO Question: 'Which four languages were added to the Eighth Schedule by the 92nd Amendment in 2003?'",
            ];
        }

        // -------------------------------------------------------------
        // B. SPORTS: Asian Games / Olympics / Specific Medals
        // -------------------------------------------------------------
        if (str_contains(strtolower($category), 'sports') || str_contains($text, 'asian games') || str_contains($text, 'olympic') || str_contains($text, 'medal') || str_contains($text, 'relay') || str_contains($text, 'rifle')) {
            // High Jump
            if (str_contains($text, 'high jump') || str_contains($text, 'pooja')) {
                return [
                    'question' => "In the context of recent Asian Games athletics achievements, 'High Jump' is categorized under which track and field division?",
                    'correct' => "Field Event (Vertical Jumps)",
                    'distractor_1' => "Track Event (Sprint)",
                    'distractor_2' => "Combined Decathlon Road Event",
                    'distractor_3' => "Middle-Distance Steeplechase Event",
                    'explanation' => "NDA/CDS Sports General Knowledge: Athletics is divided into Track events (running, hurdles, relays) and Field events (vertical jumps like high jump/pole vault, horizontal jumps like long jump/triple jump, and throws like javelin/shot put).",
                    'ssb_strategic' => "Athletic Stamina: Physical endurance and mental agility in track and field disciplines mirror military physical training standards.",
                    'ssb_gd' => "GD Topic: Strategies to enhance India's medal tally at the Summer Olympics and Asian Games.",
                    'ssb_io_question' => "IO Question: 'Which track and field events are included in the Olympic Games?'",
                ];
            }

            // Shooting / Rifle / Pistol
            if (str_contains($text, 'rifle') || str_contains($text, 'shooting') || str_contains($text, 'pistol') || str_contains($text, 'tilottama')) {
                return [
                    'question' => "In international sport shooting competitions (ISSF & Asian Games), which apex world body governs Olympic shooting disciplines?",
                    'correct' => "International Shooting Sport Federation (ISSF)",
                    'distractor_1' => "World Archery Federation (WA)",
                    'distractor_2' => "International Biathlon Union (IBU)",
                    'distractor_3' => "World Athletics Federation",
                    'explanation' => "NDA/CDS Sports Pointer: The International Shooting Sport Federation (ISSF, headquartered in Munich, Germany) governs rifle, pistol, and shotgun Olympic target shooting.",
                    'ssb_strategic' => "Marksmanship: Precision shooting and weapon handling form the foundation of combat infantry doctrine in the Armed Forces.",
                    'ssb_gd' => "GD Angle: India's emerging dominance in world shooting championships and the role of military marksmanship units (AMU).",
                    'ssb_io_question' => "IO Question: 'Name India's first individual Olympic Gold medalist in sport shooting.'",
                ];
            }

            // 4x400m Relay
            if (str_contains($text, 'relay') || str_contains($text, '4x400')) {
                return [
                    'question' => "In a standard Olympic track and field 4x400m relay race, how many athletes compete per team and what object is passed between runners?",
                    'correct' => "4 runners, passing a hollow Baton within designated takeover zones",
                    'distractor_1' => "2 runners, passing a wristband tag",
                    'distractor_2' => "6 runners, touching hand-to-hand",
                    'distractor_3' => "4 runners, carrying an electronic transponder flag",
                    'explanation' => "NDA/CDS Athletics Rules: In relay races (4x100m and 4x400m), four runners carry a smooth hollow baton which must be handed over strictly within a marked 20-meter or 30-meter exchange zone.",
                    'ssb_strategic' => "Teamwork Under Pressure: Seamless relay handovers require mutual trust, synchronization, and communication—hallmarks of infantry section attacks.",
                    'ssb_gd' => "GD Angle: Fostering team cohesion and leadership through collective athletics.",
                    'ssb_io_question' => "IO Question: 'What qualities define an effective team player in a high-stakes competitive environment?'",
                ];
            }

            // General Sports / Running / 10000m
            if (str_contains($text, '10,000m') || str_contains($text, '10000m') || str_contains($text, 'seema') || str_contains($text, 'marathon')) {
                return [
                    'question' => "The 10,000 metres race in track athletics is classified under which distance running category?",
                    'correct' => "Long-Distance Track Event (25 laps of a standard 400m track)",
                    'distractor_1' => "Sprint Event",
                    'distractor_2' => "Middle-Distance Event",
                    'distractor_3' => "Steeplechase Obstacle Race",
                    'explanation' => "NDA/CDS Sports Focus: 10,000 metres is the longest standard track event in the Olympic and Asian Games program, consisting of 25 full laps around a 400-metre running track.",
                    'ssb_strategic' => "Aerobic Endurance: Long-distance running conditions cardiovascular stamina necessary for high-altitude mountain patrols.",
                    'ssb_gd' => "GD Angle: Promoting grassroot endurance sports in rural and tribal belts of India.",
                    'ssb_io_question' => "IO Question: 'What is the difference between aerobic and anaerobic fitness?'",
                ];
            }

            return [
                'question' => "Regarding the sports milestone in \"{$cleanTitle}\", which apex government body oversees training infrastructure and elite sports development in India?",
                'correct' => "Sports Authority of India (SAI), under Ministry of Youth Affairs & Sports",
                'distractor_1' => "National Sports Council of India (NSCI)",
                'distractor_2' => "Indian Olympic Committee Trust",
                'distractor_3' => "Board of Control for Cricket in India (BCCI)",
                'explanation' => "NDA/CDS General Awareness: The Sports Authority of India (SAI, established 1984) manages national sports institutes (NIS Patiala, LNCPE) and implements TOPS and Khelo India schemes.",
                'ssb_strategic' => "Sportsmanship & OLQs: Dedication, mental resilience, and fair play in athletics are primary indicators of Officer Like Qualities (OLQs).",
                'ssb_gd' => "GD Topic: Transforming Indian sports ecosystem through public-private partnerships.",
                'ssb_io_question' => "IO Question: 'What role does physical fitness play in the daily life of an officer in the Armed Forces?'",
            ];
        }

        // -------------------------------------------------------------
        // C. DEFENCE INVESTITURE, GALLANTRY & EXERCISES
        // -------------------------------------------------------------
        // AUSINDEX / Bilateral Navies
        if (str_contains($text, 'ausindex') || str_contains($text, 'australian navy')) {
            return [
                'question' => "'AUSINDEX' is a major biennial bilateral maritime exercise conducted between the Indian Navy and the naval force of which country?",
                'correct' => "Australia (Royal Australian Navy)",
                'distractor_1' => "Austria",
                'distractor_2' => "United States",
                'distractor_3' => "Singapore",
                'explanation' => "Direct NDA/CDS Defence Fact: AUSINDEX is a biennial bilateral naval exercise between the Indian Navy and the Royal Australian Navy, enhancing anti-submarine warfare (ASW) and maritime domain awareness across the Indo-Pacific.",
                'ssb_strategic' => "QUAD Maritime Synergy: Deepens bilateral logistics sharing and interoperability with Australia across the eastern Indian Ocean.",
                'ssb_gd' => "GD Topic: The strategic importance of India-Australia Comprehensive Strategic Partnership.",
                'ssb_io_question' => "IO Question: 'Which four nations comprise the QUAD security dialogue?'",
            ];
        }

        // Khaan Quest / Mongolia
        if (str_contains($text, 'khaan quest') || str_contains($text, 'nomadic elephant')) {
            return [
                'question' => "Multilateral peacekeeping exercise 'Khaan Quest' and bilateral exercise 'Nomadic Elephant' are hosted annually in which country?",
                'correct' => "Mongolia",
                'distractor_1' => "Kazakhstan",
                'distractor_2' => "Uzbekistan",
                'distractor_3' => "Kyrgyzstan",
                'explanation' => "Direct NDA/CDS Defence Fact: 'Khaan Quest' (multinational peacekeeping exercise) and 'Nomadic Elephant' (bilateral army exercise) are conducted between India and Mongolia.",
                'ssb_strategic' => "Strategic Outreach: Deepens defence diplomacy in Central/East Asia under India's 'Act East' and 'Connect Central Asia' policy.",
                'ssb_gd' => "GD Angle: UN Peacekeeping operations and India's role as a leading troop-contributing nation.",
                'ssb_io_question' => "IO Question: 'What is India's contribution to United Nations Peacekeeping missions worldwide?'",
            ];
        }

        if (str_contains($text, 'investiture') || str_contains($text, 'gallantry') || str_contains($text, 'honorarium') || str_contains($text, 'armed forces personnel')) {
            return [
                'question' => "In the Indian Armed Forces, which is the highest peacetime gallantry award conferred for conspicuous bravery outside the battlefield?",
                'correct' => "Ashoka Chakra",
                'distractor_1' => "Param Vir Chakra (Highest Wartime Gallantry)",
                'distractor_2' => "Kirti Chakra",
                'distractor_3' => "Shaurya Chakra",
                'explanation' => "Direct NDA/CDS Defence Fact: Peacetime gallantry awards hierarchy: 1. Ashoka Chakra, 2. Kirti Chakra, 3. Shaurya Chakra. Wartime gallantry hierarchy: 1. Param Vir Chakra, 2. Maha Vir Chakra, 3. Vir Chakra.",
                'ssb_strategic' => "Sacrifice & Honour: Gallantry medals embody supreme devotion to duty and operational valour across the three services.",
                'ssb_gd' => "GD Topic: The ethos of 'Service Before Self' in the Indian Armed Forces.",
                'ssb_io_question' => "IO Question: 'Can you name the first recipient of the Param Vir Chakra?'",
            ];
        }

        // -------------------------------------------------------------
        // D. INTERNATIONAL ORGANISATIONS: BRICS, Ozone Day, UN
        // -------------------------------------------------------------
        if (str_contains($text, 'ozone') || str_contains($text, 'montreal') || str_contains($text, 'world ozone day')) {
            return [
                'question' => "World Ozone Day (September 16) commemorates the signing of which historic 1987 international treaty that successfully phased out Ozone-Depleting Substances (ODS)?",
                'correct' => "Montreal Protocol (1987)",
                'distractor_1' => "Kyoto Protocol (1997)",
                'distractor_2' => "Paris Climate Agreement (2015)",
                'distractor_3' => "Basel Convention (1989)",
                'explanation' => "Direct NDA/CDS Environment Fact: The Montreal Protocol (signed on 16 September 1987) is widely regarded as the most successful international environmental treaty, phasing out chlorofluorocarbons (CFCs) to protect the stratospheric ozone layer.",
                'ssb_strategic' => "Global Environmental Governance: Proactive participation in international climate treaties elevates India's stature as a responsible global power.",
                'ssb_gd' => "GD Topic: India's leadership in phase-down of HFCs under the Kigali Amendment to the Montreal Protocol.",
                'ssb_io_question' => "IO Question: 'In which atmospheric layer is the protective ozone layer predominantly located?'",
            ];
        }

        if (str_contains($text, 'brics')) {
            return [
                'question' => "The 'New Development Bank' (NDB), formerly referred to as the BRICS Development Bank, is headquartered in which city?",
                'correct' => "Shanghai, China",
                'distractor_1' => "Beijing, China",
                'distractor_2' => "New Delhi, India",
                'distractor_3' => "Johannesburg, South Africa",
                'explanation' => "Direct NDA/CDS Fact: The New Development Bank (NDB) was established by BRICS nations in 2014 (Fortaleza Declaration) and is headquartered in Shanghai, China. The Asian Infrastructure Investment Bank (AIIB) is in Beijing.",
                'ssb_strategic' => "Financial Multipolarity: NDB fosters South-South infrastructure financing and reduces reliance on Western Bretton Woods institutions.",
                'ssb_gd' => "GD Topic: BRICS expansion and its implications for global economic governance.",
                'ssb_io_question' => "IO Question: 'Which new member countries recently joined the expanded BRICS bloc?'",
            ];
        }

        // -------------------------------------------------------------
        // E. ECONOMY: Capital Markets (NSE/SEBI), Budget & Creative Economy
        // -------------------------------------------------------------
        if (str_contains($text, 'nse') || str_contains($text, 'bse') || str_contains($text, 'stock exchange') || str_contains($text, 'sebi')) {
            return [
                'question' => "In India, which statutory regulatory body oversees the operations of stock exchanges (NSE, BSE) and protects the interests of investors in capital securities?",
                'correct' => "Securities and Exchange Board of India (SEBI)",
                'distractor_1' => "Reserve Bank of India (RBI)",
                'distractor_2' => "Competition Commission of India (CCI)",
                'distractor_3' => "Enforcement Directorate (ED)",
                'explanation' => "Direct NDA/CDS Economy Fact: SEBI (established as a statutory body under the SEBI Act, 1992) regulates India's capital markets, securities exchanges, and mutual funds.",
                'ssb_strategic' => "Financial Market Integrity: Robust capital market regulation fuels domestic corporate investment and foreign institutional inflows.",
                'ssb_gd' => "GD Topic: The rise of retail equity investing and financial literacy among Indian youth.",
                'ssb_io_question' => "IO Question: 'What is the benchmark index of the National Stock Exchange (NSE) and Bombay Stock Exchange (BSE)?'",
            ];
        }

        if (str_contains($text, 'csir') || str_contains($text, 'cgcri') || str_contains($text, 'materials-led innovations')) {
            return [
                'question' => "The Council of Scientific and Industrial Research (CSIR), which oversees premier institutes like CGCRI and NAL, is presided over by whom?",
                'correct' => "Prime Minister of India (Ex-officio President)",
                'distractor_1' => "President of India",
                'distractor_2' => "Union Minister of Science & Technology",
                'distractor_3' => "Principal Scientific Adviser (PSA)",
                'explanation' => "Direct NDA/CDS Science Fact: CSIR (established in 1942) is India's largest research and development organisation. The Prime Minister of India serves as its ex-officio President.",
                'ssb_strategic' => "Indigenous R&D: Advanced materials science and indigenous patent creation drive technological self-reliance.",
                'ssb_gd' => "GD Topic: Commercialising indigenous scientific research from laboratories to Indian industry.",
                'ssb_io_question' => "IO Question: 'Who is the ex-officio Chairman of the Council of Scientific and Industrial Research (CSIR)?'",
            ];
        }

        // -------------------------------------------------------------
        // D. ECONOMY: Budget, Creative Economy, Post-Budget
        // -------------------------------------------------------------
        if (str_contains($text, 'budget') || str_contains($text, 'finance minister') || str_contains($text, 'post budget') || str_contains($text, 'sabka sath')) {
            return [
                'question' => "Under Article 112 of the Constitution of India, the Union Budget is officially termed as which constitutional statement?",
                'correct' => "Annual Financial Statement (AFS)",
                'distractor_1' => "National Revenue Declaration",
                'distractor_2' => "Union Appropriation Bill",
                'distractor_3' => "Consolidated Fiscal Balance Sheet",
                'explanation' => "Direct NDA/CDS Polity & Economy: Article 112 mandates the President to cause to be laid before both Houses of Parliament an 'Annual Financial Statement' showing estimated receipts and expenditures of the Government of India.",
                'ssb_strategic' => "Fiscal Security: Modern defence capital acquisitions depend on prudent budget allocation and sustainable debt-to-GDP ratios.",
                'ssb_gd' => "GD Topic: Key budget priorities: Balancing capital infrastructure spending with fiscal deficit reduction.",
                'ssb_io_question' => "IO Question: 'What is the difference between Revenue Expenditure and Capital Expenditure in the Union Budget?'",
            ];
        }

        if (str_contains($text, 'creative economy') || str_contains($text, 'content economy') || str_contains($text, 'growth frontier') || str_contains($text, 'l. murugan')) {
            return [
                'question' => "In contemporary economics, the 'Creative Economy' encompasses which dynamic sector that leverages intellectual property and digital innovation?",
                'correct' => "Digital Media, Animation, Gaming, Visual Effects (AVGC) and Creative Design",
                'distractor_1' => "Heavy Metallurgy and Steel Smelting",
                'distractor_2' => "Underground Coal Extraction",
                'distractor_3' => "Primary Agro-Commodity Processing",
                'explanation' => "NDA/CDS Economics Focus: The Animation, Visual Effects, Gaming, and Comics (AVGC) and creative economy is recognized as a sunrise sector driving youth employment, digital exports, and tertiary GDP growth.",
                'ssb_strategic' => "Digital Sovereign Ecosystem: Developing domestic content platforms and software protects digital sovereignty in cyberspace.",
                'ssb_gd' => "GD Topic: The potential of India's AVGC and creator economy to generate high-value technology jobs.",
                'ssb_io_question' => "IO Question: 'How does digital infrastructure expansion (5G, UPI) directly stimulate economic entrepreneurship among Indian youth?'",
            ];
        }

        // -------------------------------------------------------------
        // E. DEFENCE: Bilateral Exercises & Wargames
        // -------------------------------------------------------------
        if (str_contains($text, 'exercise') || str_contains($text, 'yudh abhyas') || str_contains($text, 'malabar') || str_contains($text, 'garuda') || str_contains($text, 'varuna') || str_contains($text, 'wargame')) {
            if (str_contains($text, 'malabar')) {
                return [
                    'question' => "The 'MALABAR' multilateral naval exercise features the naval forces of which international grouping?",
                    'correct' => "QUAD (India, USA, Japan, Australia)",
                    'distractor_1' => "BRICS (India, Russia, China, Brazil, South Africa)",
                    'distractor_2' => "ASEAN Navies",
                    'distractor_3' => "SCO (Shanghai Cooperation Organisation)",
                    'explanation' => "CDS/NDA Defence Pointer: Exercise Malabar began in 1992 as an Indo-US bilateral naval drill and expanded into a premier multilateral exercise of all four QUAD nations.",
                    'ssb_strategic' => "Maritime Deterrence: Enforces freedom of navigation and maritime domain awareness (MDA) across the Indo-Pacific.",
                    'ssb_gd' => "GD Topic: QUAD's security role in securing maritime sea lines of communication (SLOCs).",
                    'ssb_io_question' => "IO Question: 'What is the strategic significance of the Malabar exercise in the Indian Ocean Region?'",
                ];
            }

            return [
                'question' => "In joint military exercises conducted by the Indian Armed Forces, what is the primary operational objective of bilateral drills?",
                'correct' => "To validate combat doctrines, test electronic warfare synergy, and enhance tactical interoperability",
                'distractor_1' => "To negotiate bilateral civilian free trade tariffs",
                'distractor_2' => "To conduct civil passport verification protocols",
                'distractor_3' => "To decommission active frontline combat hardware",
                'explanation' => "NDA/CDS Defence Awareness: Joint wargames test tactical counter-terrorism, amphibious landings, air defence integration, and mountain warfare capabilities between allied armed forces.",
                'ssb_strategic' => "Combat Interoperability: Direct operational exposure to diverse foreign military doctrines and modern sensor-shooter networks.",
                'ssb_gd' => "GD Topic: The role of joint military exercises in projecting regional deterrence.",
                'ssb_io_question' => "IO Question: 'What is the operational difference between bilateral and multilateral military exercises?'",
            ];
        }

        // -------------------------------------------------------------
        // F. GENERAL TITLE-AWARE FALLBACK (Zero Static Duplicates!)
        // -------------------------------------------------------------
        // Extract first meaningful noun/subject phrase from title
        $subject = Str::limit($cleanTitle, 55);

        return [
            'question' => "With reference to the current national development in \"{$subject}\", which category does this update primarily impact?",
            'correct' => "Strategic Policy, Public Governance & National Institutional Development",
            'distractor_1' => "Local Municipal Tax Rate Assessment",
            'distractor_2' => "Commercial Foreign Exchange Speculation",
            'distractor_3' => "Private Commercial Real Estate Valuation",
            'explanation' => "NDA/CDS/AFCAT General Awareness: Candidates must track key national initiatives, responsible nodal ministries, institutional frameworks, and policy impacts for the General Knowledge paper.",
            'ssb_strategic' => "Institutional Governance: Effective policy execution and civil-military alignment form the bedrock of national sovereignty.",
            'ssb_gd' => "GD Topic: The socio-economic impact of good governance and transparent public administration in India.",
            'ssb_io_question' => "IO Question: 'How does strong domestic governance directly reinforce external national security?'",
        ];
    }
}
