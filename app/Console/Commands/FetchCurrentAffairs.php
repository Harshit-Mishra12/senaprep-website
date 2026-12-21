<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FetchCurrentAffairs extends Command
{
    protected $signature = 'fetch:current-affairs';
    protected $description = 'Fetch daily factual UPSC NDA/CDS Current Affairs from PIB & top verified news outlets across all categories';

    protected $feeds = [
        'Defence' => 'https://news.google.com/rss/search?q=India+defence+OR+military+OR+navy+OR+army+OR+airforce+OR+DRDO+OR+exercise+OR+warship+OR+missile+when:7d&hl=en-IN&gl=IN&ceid=IN:en',
        'National' => 'https://news.google.com/rss/search?q=India+national+OR+scheme+OR+cabinet+OR+parliament+OR+bill+OR+infrastructure+OR+yojana+when:7d&hl=en-IN&gl=IN&ceid=IN:en',
        'Science & Tech' => 'https://news.google.com/rss/search?q=ISRO+OR+DRDO+OR+science+OR+technology+OR+space+OR+satellite+OR+cyber+OR+Gaganyaan+when:7d&hl=en-IN&gl=IN&ceid=IN:en',
        'Economy' => 'https://news.google.com/rss/search?q=RBI+OR+GDP+OR+economy+OR+budget+OR+trade+OR+finance+OR+GST+India+when:7d&hl=en-IN&gl=IN&ceid=IN:en',
        'Environment' => 'https://news.google.com/rss/search?q=India+environment+OR+ramsar+OR+climate+OR+wildlife+OR+forest+OR+biodiversity+when:7d&hl=en-IN&gl=IN&ceid=IN:en',
        'International' => 'https://news.google.com/rss/search?q=India+bilateral+OR+summit+OR+diplomacy+OR+G20+OR+BRICS+OR+SCO+OR+UN+when:7d&hl=en-IN&gl=IN&ceid=IN:en',
        'Sports' => 'https://news.google.com/rss/search?q=India+sports+OR+olympics+OR+asian+games+OR+medal+OR+championship+OR+trophy+OR+khel+when:7d&hl=en-IN&gl=IN&ceid=IN:en',
        'Awards & Persons' => 'https://news.google.com/rss/search?q=India+award+OR+gallantry+OR+padma+OR+kirti+chakra+OR+appointment+OR+honour+OR+book+when:7d&hl=en-IN&gl=IN&ceid=IN:en',
    ];

    public function handle()
    {
        $this->info('Starting Comprehensive UPSC Current Affairs Multi-Source Fetcher...');
        $countInserted = 0;

        foreach ($this->feeds as $category => $feedUrl) {
            $this->info("Fetching Category: {$category}...");

            $xmlContent = $this->fetchUrlWithUserAgent($feedUrl);

            if (!$xmlContent) {
                $this->warn("Could not fetch RSS for {$category}");
                continue;
            }

            try {
                $xml = @simplexml_load_string($xmlContent);
                if (!$xml || !isset($xml->channel->item)) {
                    continue;
                }

                foreach ($xml->channel->item as $item) {
                    $rawTitle = (string)$item->title;
                    $rawTitle = html_entity_decode(strip_tags($rawTitle), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $rawTitle = preg_replace('/\s*-\s*PIB.*$/i', '', trim($rawTitle));
                    $rawTitle = preg_replace('/\s+/', ' ', $rawTitle);
                    $rawTitle = Str::limit($rawTitle, 250, '');

                    $rawDescription = (string)$item->description;
                    $rawDescription = html_entity_decode(strip_tags($rawDescription), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $rawDescription = preg_replace('/&nbsp;|\xc2\xa0/', ' ', $rawDescription);
                    $rawDescription = preg_replace('/\s*-\s*PIB.*$/i', '', $rawDescription);
                    $rawDescription = trim(preg_replace('/\s+/', ' ', $rawDescription));

                    $rawLink = trim((string)$item->link);
                    $pubDateStr = trim((string)$item->pubDate);

                    if (empty($rawTitle) || strlen($rawTitle) < 5) {
                        continue;
                    }

                    $eventDate = !empty($pubDateStr) ? date('Y-m-d', strtotime($pubDateStr)) : date('Y-m-d');
                    $source = isset($item->source) ? (string)$item->source : 'PIB India';

                    if (empty($rawDescription) || strlen($rawDescription) < 30 || strtolower($rawDescription) === strtolower($rawTitle)) {
                        $cleanSummary = "High-yield factual update under {$category} sector. Important takeaway for UPSC NDA, CDS General Awareness & SSB Interview: Focuses on '{$rawTitle}', detailing strategic milestones, policy actions, and key national/international developments.";
                    } else {
                        $cleanSummary = Str::limit($rawDescription, 350);
                    }

                    $subcategory = static::classifySubcategory($category, $rawTitle, $cleanSummary);

                    $exists = DB::connection('senaprep_backend')
                        ->table('current_affairs')
                        ->where('title', $rawTitle)
                        ->first();

                    if (!$exists) {
                        DB::connection('senaprep_backend')
                            ->table('current_affairs')
                            ->insert([
                                'title' => $rawTitle,
                                'category' => $category,
                                'subcategory' => $subcategory,
                                'summary' => $cleanSummary,
                                'source' => $source,
                                'event_date' => $eventDate,
                                'url' => $rawLink,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        $countInserted++;
                    } else {
                        if (empty($exists->subcategory)) {
                            DB::connection('senaprep_backend')
                                ->table('current_affairs')
                                ->where('id', $exists->id)
                                ->update(['subcategory' => $subcategory]);
                        }
                    }
                }
            } catch (\Exception $e) {
                $this->error("Error processing {$category}: " . $e->getMessage());
            }
        }

        $this->info("Current affairs fetch complete! Newly added records: {$countInserted}");
        return 0;
    }

    public static function classifySubcategory($category, $title, $summary)
    {
        $text = strtolower($title . ' ' . $summary);

        if (in_array($category, ['Defence', 'Defence & Security'])) {
            if (preg_match('/\b(exercise|joint exercise|naval exercise|air exercise|drills|yudh abhyas|surya kiran|garuda|malabar|milan|dharma guardian|dustlik|nomadic elephant|vajra prahar|khan quest)\b/i', $text)) {
                return 'Defence Exercises';
            }
            if (preg_match('/\b(missile|drdo|rocket|warship|ins|submarine|torpedo|drone|uav|lca|tejas|akash|agni|pralay|pinaka|brahmos|radar|frigate|destroyer|aircraft|stealth)\b/i', $text)) {
                return 'Defence Technology & Weapons';
            }
            if (preg_match('/\b(procurement|deal|contract|mou|buy|export|import|hal|mazagon|garden reach|dassault|rafale|ak-203|boeing|bae)\b/i', $text)) {
                return 'Defence Procurement & Deals';
            }
            if (preg_match('/\b(gallantry|param vir|ashok chakra|kirti chakra|shaurya chakra|sena medal|cds|air chief|naval chief|army chief|service chief|marshal|honour|guard of honour)\b/i', $text)) {
                return 'Military & National Honours';
            }
            return 'General Defence';
        }

        if (in_array($category, ['National', 'National Affairs'])) {
            if (preg_match('/\b(polity|governance|bill|act|parliament|cabinet|commission|constitution|supreme court|court|law|amendment)\b/i', $text)) {
                return 'Polity & Governance';
            }
            if (preg_match('/\b(scheme|yojana|initiative|mission|pm-|viksit bharat|pranam|portal|welfare|campaign)\b/i', $text)) {
                return 'Government Schemes & Initiatives';
            }
            if (preg_match('/\b(railway|highway|bridge|tunnel|expressway|port|airport|vande bharat|nhai|infrastructure|transport|udan|gati shakti)\b/i', $text)) {
                return 'Infrastructure & Transport';
            }
            return 'General National Affairs';
        }

        if (in_array($category, ['International', 'International Affairs'])) {
            if (preg_match('/\b(un|unesco|who|imf|world bank|wto|nato|asean|saarc|sco|brics|g20|g7|interpol|iaea|quad)\b/i', $text)) {
                return 'International Organisations';
            }
            if (preg_match('/\b(summit|conference|forum|dialogue|conclave|cop28|cop29|meeting)\b/i', $text)) {
                return 'Summits & Conferences';
            }
            if (preg_match('/\b(bilateral|india-|visit|envoy|ambassador|treaty|mou|strategic partnership)\b/i', $text)) {
                return 'India–World Relations';
            }
            return 'Global Geopolitics';
        }

        if (in_array($category, ['Economy', 'Economy & Finance'])) {
            if (preg_match('/\b(rbi|bank|repo rate|monetary|inflation|upi|npci|sebi|gst|forex|banking)\b/i', $text)) {
                return 'Banking & Financial System';
            }
            if (preg_match('/\b(msp|farmer|agriculture|crop|fertilizer|irrigation|nabard|rural)\b/i', $text)) {
                return 'Agriculture & Rural Development';
            }
            return 'Economic Policy & Trade';
        }

        if (in_array($category, ['Science & Tech', 'Science & Technology'])) {
            if (preg_match('/\b(isro|nasa|satellite|gaganyaan|chandrayaan|aditya|pslv|gslv|sslv|rocket|orbit|space|telescope)\b/i', $text)) {
                return 'Space & Astronomy';
            }
            if (preg_match('/\b(health|vaccine|virus|disease|medical|icmr|who|pharma|biotech|aiims|epidemic)\b/i', $text)) {
                return 'Health & Medical Science';
            }
            if (preg_match('/\b(cyber|ai|digital|quantum|supercomputer|5g|6g|semiconductor|microchip|it|software|data)\b/i', $text)) {
                return 'Cyber Security & Digital India';
            }
            return 'General Science & Innovation';
        }

        if (in_array($category, ['Environment', 'Environment & Ecology'])) {
            if (preg_match('/\b(ramsar|national park|tiger|sanctuary|cheetah|forest|flora|fauna|wildlife|biodiversity|species)\b/i', $text)) {
                return 'Biodiversity & Wildlife';
            }
            if (preg_match('/\b(climate|cop|carbon|renewable|solar|pollution|ocean|ecology|green)\b/i', $text)) {
                return 'Climate Change & Energy';
            }
            return 'General Environment';
        }

        if (in_array($category, ['Sports'])) {
            if (preg_match('/\b(olympic|paralympic|asian games|khelo india)\b/i', $text)) {
                return 'Olympics & Asian Games';
            }
            if (preg_match('/\b(cricket|bcci|icc|ipl|test|odi|t20)\b/i', $text)) {
                return 'Cricket & Ball Sports';
            }
            if (preg_match('/\b(medal|championship|trophy|cup|gold|silver|bronze|winner|title)\b/i', $text)) {
                return 'Tournaments, Medals & Cups';
            }
            return 'General Sports';
        }

        if (in_array($category, ['Awards & Persons', 'Awards & Honours'])) {
            if (preg_match('/\b(appoint|assumed|charge|chief|governor|judge|commissioner|chairman|director|president|prime minister)\b/i', $text)) {
                return 'Appointments & Resignations';
            }
            if (preg_match('/\b(day|theme|observed|celebrated|anniversary)\b/i', $text)) {
                return 'Important Days & Events';
            }
            if (preg_match('/\b(book|authored|released book|written by|biography|novel|literature)\b/i', $text)) {
                return 'Books & Literature';
            }
            if (preg_match('/\b(index|ranking|report|survey|niti aayog|hdi|rank)\b/i', $text)) {
                return 'Reports, Indices & Rankings';
            }
            if (preg_match('/\b(gi tag|unesco|heritage|festival|dance|temple|monument|art|handicraft)\b/i', $text)) {
                return 'Culture, Heritage & GI Tags';
            }
            if (preg_match('/\b(passed away|demise|obituary|tribute|veteran|former)\b/i', $text)) {
                return 'Important Personalities & Obituaries';
            }
            return 'Awards & Honours';
        }

        return 'General';
    }

    protected function fetchUrlWithUserAgent($url)
    {
        $opts = [
            'http' => [
                'method' => 'GET',
                'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36\r\n",
                'timeout' => 8
            ],
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ]
        ];
        $context = stream_context_create($opts);
        return @file_get_contents($url, false, $context);
    }
}
