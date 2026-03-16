<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SunoService
{
    private string $apiKey;
    private string $apiUrl;

    // Маппинг жанров (как в suno_service.py - GENRE_MAP)
    private array $genreMap = [
        'Рэп/Хип-хоп' => 'Hip-hop, Rap, rapping',
        'Поп' => 'Pop',
        'Рок' => 'Rock',
        'R&B/Соул' => 'R&B, Soul',
        'Электронная' => 'Electronic, EDM',
        'Джаз' => 'Jazz',
        'Классическая' => 'Classical',
        'Кантри' => 'Country',
        'Регги' => 'Reggae',
        'Латино' => 'Latin',
        'Фолк' => 'Folk',
        'Метал' => 'Metal',
        'Блюз' => 'Blues',
        'Диско' => 'Disco',
        'Инди' => 'Indie',
    ];

    // Маппинг артистов на стиль (как в suno_service.py - ARTIST_STYLE_MAP) - ПОЛНЫЙ СПИСОК
    private array $artistStyleMap = [
        // ============ РУССКИЕ АРТИСТЫ ============
        // Поп
        'zivert' => 'modern russian pop, electronic pop, catchy female vocals, dance-pop',
        'зиверт' => 'modern russian pop, electronic pop, catchy female vocals, dance-pop',
        'егор крид' => 'russian pop, romantic ballads, smooth male vocals, dance-pop, catchy hooks',
        'egor kreed' => 'russian pop, romantic ballads, smooth male vocals, dance-pop, catchy hooks',
        'ёлка' => 'russian pop, positive vibes, catchy melodies, warm female vocals',
        'elka' => 'russian pop, positive vibes, catchy melodies, warm female vocals',
        'клава кока' => 'russian pop, energetic, fun female vocals, dance, youthful',
        'klava koka' => 'russian pop, energetic, fun female vocals, dance, youthful',
        'ханна' => 'russian pop, dance music, catchy, female vocals, club',
        'hanna' => 'russian pop, dance music, catchy, female vocals, club',
        'полина гагарина' => 'russian pop ballads, powerful female vocals, emotional, dramatic',
        'дима билан' => 'russian pop, eurovision style, dramatic, romantic male vocals',
        'сергей лазарев' => 'russian pop, dance-pop, powerful male vocals, dramatic',

        // Рэп / Хип-хоп
        'баста' => 'russian hip-hop, emotional rap, melodic flow, deep lyrics, storytelling',
        'basta' => 'russian hip-hop, emotional rap, melodic flow, deep lyrics, storytelling',
        'oxxxymiron' => 'lyrical russian rap, complex rhymes, storytelling, battle rap, intellectual',
        'оксимирон' => 'lyrical russian rap, complex rhymes, storytelling, battle rap, intellectual',
        'скриптонит' => 'dark russian rap, atmospheric hip-hop, deep bass, moody, minimalist',
        'scriptonite' => 'dark russian rap, atmospheric hip-hop, deep bass, moody, minimalist',
        'miyagi' => 'reggae rap, chill vibes, melodic hip-hop, positive energy, smooth flow',
        'мияги' => 'reggae rap, chill vibes, melodic hip-hop, positive energy, smooth flow',
        'моргенштерн' => 'russian trap, aggressive rap, autotune, hard bass, party music, provocative',
        'morgenshtern' => 'russian trap, aggressive rap, autotune, hard bass, party music, provocative',
        'хаски' => 'aggressive russian rap, raw energy, street poetry, intense, emotional',
        'husky' => 'aggressive russian rap, raw energy, street poetry, intense, emotional',
        'feduk' => 'russian pop-rap, catchy melodies, fun vibes, summer music, light',
        'федук' => 'russian pop-rap, catchy melodies, fun vibes, summer music, light',
        'элджей' => 'russian trap, catchy hooks, party vibes, club music, autotune',
        'eldzhey' => 'russian trap, catchy hooks, party vibes, club music, autotune',
        'big baby tape' => 'russian trap, energetic, party rap, hard bass, aggressive flow',
        'kizaru' => 'russian trap, aggressive flow, hard beats, street rap, dark',
        'кизару' => 'russian trap, aggressive flow, hard beats, street rap, dark',
        'pharaoh' => 'russian cloud rap, atmospheric, autotune, experimental, artistic',
        'фараон' => 'russian cloud rap, atmospheric, autotune, experimental, artistic',
        'face' => 'russian emo rap, aggressive delivery, trap beats, dark themes, raw',
        'фейс' => 'russian emo rap, aggressive delivery, trap beats, dark themes, raw',
        'noize mc' => 'russian alternative rap, rock influences, political lyrics, energetic, smart',
        'нойз мс' => 'russian alternative rap, rock influences, political lyrics, energetic, smart',
        'lsp' => 'alternative hip-hop, experimental, emotional, artistic, unique',
        'лсп' => 'alternative hip-hop, experimental, emotional, artistic, unique',
        'gone.fludd' => 'experimental russian rap, cloud rap, unique style, artistic, weird',
        'thrill pill' => 'russian emo rap, melodic, sad vibes, autotune, emotional',

        // R&B / Соул
        'jony' => 'romantic pop, emotional male vocals, love ballads, soulful, heartfelt',
        'джони' => 'romantic pop, emotional male vocals, love ballads, soulful, heartfelt',
        'rauf faik' => 'emotional pop duet, romantic, sad ballads, heartfelt, tender',
        'rauf & faik' => 'emotional pop duet, romantic, sad ballads, heartfelt, tender',
        'рауф фаик' => 'emotional pop duet, romantic, sad ballads, heartfelt, tender',
        'hammali' => 'romantic r&b, emotional duets, love songs, soulful, smooth',
        'хаммали' => 'romantic r&b, emotional duets, love songs, soulful, smooth',
        'hammali & navai' => 'romantic r&b, emotional duets, love songs, soulful, smooth',
        'navai' => 'romantic pop, smooth vocals, love ballads, emotional, tender',
        'наваи' => 'romantic pop, smooth vocals, love ballads, emotional, tender',
        'мот' => 'russian r&b pop, smooth male vocals, romantic, modern, catchy',
        'mot' => 'russian r&b pop, smooth male vocals, romantic, modern, catchy',
        'тима белорусских' => 'russian pop, romantic, catchy hooks, emotional, youthful',
        'jah khalib' => 'romantic r&b, smooth vocals, pop-rap, love songs, atmospheric',
        'джах халиб' => 'romantic r&b, smooth vocals, pop-rap, love songs, atmospheric',

        // Инди / Альтернатива
        'монеточка' => 'indie pop, quirky lyrics, lo-fi vibes, ironic, unique female vocals',
        'monetochka' => 'indie pop, quirky lyrics, lo-fi vibes, ironic, unique female vocals',
        'макс корж' => 'russian indie pop, emotional vocals, atmospheric synths, melancholic, youth',
        'max korzh' => 'russian indie pop, emotional vocals, atmospheric synths, melancholic, youth',
        'мукка' => 'sad russian pop, emotional, melancholic, youth culture, tender',
        'mukka' => 'sad russian pop, emotional, melancholic, youth culture, tender',
        'три дня дождя' => 'russian sad rap, emotional, melancholic, atmospheric, depressive',
        'matrang' => 'alternative russian rap, experimental, unique flow, atmospheric',
        'матранг' => 'alternative russian rap, experimental, unique flow, atmospheric',
        'земфира' => 'russian rock, emotional female vocals, alternative, poetic, deep',
        'zemfira' => 'russian rock, emotional female vocals, alternative, poetic, deep',
        'звонкий' => 'russian pop, catchy, romantic, summer vibes, light',
        'нервы' => 'russian pop-rock, emotional, youth anthems, energetic, catchy',
        'slava marlow' => 'russian hyperpop, catchy, viral, energetic, fun, modern',
        'слава марлоу' => 'russian hyperpop, catchy, viral, energetic, fun, modern',

        // Рок
        'кино' => 'russian post-punk, melancholic, poetic, iconic, atmospheric',
        'kino' => 'russian post-punk, melancholic, poetic, iconic, atmospheric',
        'ддт' => 'russian rock, poetic lyrics, philosophical, emotional',
        'ddt' => 'russian rock, poetic lyrics, philosophical, emotional',
        'сплин' => 'russian alternative rock, melancholic, poetic, atmospheric',
        'би-2' => 'russian rock, melodic, emotional, anthemic, catchy',
        'bi-2' => 'russian rock, melodic, emotional, anthemic, catchy',
        'мумий тролль' => 'russian rock, playful, ironic, catchy, unique style',

        // Шансон
        'михаил круг' => 'russian chanson, prison songs, emotional, storytelling, classic',
        'григорий лепс' => 'russian rock ballads, powerful male vocals, emotional, dramatic, raspy',
        'трофим' => 'russian chanson, storytelling, life wisdom, emotional, acoustic',
        'любэ' => 'russian patriotic rock, folk elements, powerful, anthemic',
        'ирина аллегрова' => 'russian pop chanson, powerful female vocals, dramatic, emotional',
        'стас михайлов' => 'russian pop chanson, romantic, smooth male vocals, sentimental',
        'ваенга' => 'russian chanson pop, emotional female vocals, dramatic, soulful',

        // Электронная / Dance
        'little big' => 'rave,rave,rave, crazy russian rave, humorous, energetic, wild, party',
        'руки вверх' => 'russian eurodance, 90s vibes, catchy, nostalgic, party',
        'imanbek' => 'house music, dance, electronic, modern, club, energetic',
        'filatov & karas' => 'russian house, dance, electronic, modern, club',

        // Метал
        'ария' => 'russian heavy metal, powerful vocals, epic, classic metal',
        'кипелов' => 'russian power metal, powerful male vocals, epic, emotional, soaring',
        'эпидемия' => 'russian power metal, symphonic, epic, fantasy themes',
        'король и шут' => 'russian punk rock, horror punk, theatrical, storytelling, dark humor',

        // Регги
        "5'nizza" => 'acoustic reggae, chill, positive, duo, laid-back, summer vibes',
        '5nizza' => 'acoustic reggae, chill, positive, duo, laid-back, summer vibes',
        'пятница' => 'acoustic reggae, chill, positive, duo, laid-back, summer vibes',

        // Детская
        'барбарики' => 'kids music, fun, cheerful, simple lyrics, playful',
        'фиксики' => 'kids music, educational, fun, animated, catchy',
        'смешарики' => 'kids music, fun, cheerful, animated, memorable',

        // Вечеринка
        'инстасамка' => 'russian female rap, provocative, party music, bold, club',
        'instasamka' => 'russian female rap, provocative, party music, bold, club',
        'тимати' => 'russian pop-rap, club music, catchy hooks, r&b influences, party',
        'timati' => 'russian pop-rap, club music, catchy hooks, r&b influences, party',
        'artik & asti' => 'russian pop duo, dance, romantic, catchy, modern',
        'artik asti' => 'russian pop duo, dance, romantic, catchy, modern',

        // ============ ЗАРУБЕЖНЫЕ АРТИСТЫ ============
        // Поп
        'taylor swift' => 'pop country crossover, storytelling, emotional, catchy, personal lyrics',
        'тейлор свифт' => 'pop country crossover, storytelling, emotional, catchy, personal lyrics',
        'dua lipa' => 'disco pop, dance, retro vibes, catchy hooks, modern',
        'дуа липа' => 'disco pop, dance, retro vibes, catchy hooks, modern',
        'ariana grande' => 'pop r&b, high vocals, danceable, catchy, emotional',
        'ариана гранде' => 'pop r&b, high vocals, danceable, catchy, emotional',
        'justin bieber' => 'pop r&b, smooth vocals, danceable, romantic, modern',
        'джастин бибер' => 'pop r&b, smooth vocals, danceable, romantic, modern',
        'ed sheeran' => 'acoustic pop, heartfelt lyrics, romantic, folk influences, storytelling',
        'эд ширан' => 'acoustic pop, heartfelt lyrics, romantic, folk influences, storytelling',
        'billie eilish' => 'dark pop, whispery vocals, moody, minimalist, atmospheric, unique',
        'билли айлиш' => 'dark pop, whispery vocals, moody, minimalist, atmospheric, unique',
        'the weeknd' => 'synth-pop r&b, 80s vibes, dark romantic, falsetto, atmospheric',
        'уикенд' => 'synth-pop r&b, 80s vibes, dark romantic, falsetto, atmospheric',
        'harry styles' => 'pop rock, 70s vibes, romantic, artistic, retro',
        'гарри стайлс' => 'pop rock, 70s vibes, romantic, artistic, retro',
        'lady gaga' => 'theatrical pop, dance, dramatic, artistic, powerful vocals, bold',
        'леди гага' => 'theatrical pop, dance, dramatic, artistic, powerful vocals, bold',
        'bruno mars' => 'funk pop, retro soul, catchy, danceable, romantic, groovy',
        'бруно марс' => 'funk pop, retro soul, catchy, danceable, romantic, groovy',
        'adele' => 'soul pop, powerful ballads, emotional, dramatic vocals, heartbreak',
        'адель' => 'soul pop, powerful ballads, emotional, dramatic vocals, heartbreak',
        'sia' => 'powerful pop, emotional vocals, dramatic, anthemic, unique',
        'сиа' => 'powerful pop, emotional vocals, dramatic, anthemic, unique',
        'lana del rey' => 'dream pop, melancholic, cinematic, vintage, atmospheric, sad',
        'лана дель рей' => 'dream pop, melancholic, cinematic, vintage, atmospheric, sad',
        'sam smith' => 'soul pop, emotional ballads, powerful vocals, heartfelt, romantic',
        'lewis capaldi' => 'emotional pop ballads, raw vocals, heartbreak, powerful, scottish',
        'john legend' => 'soul r&b, romantic piano ballads, smooth vocals, classy',

        // Рэп / Хип-хоп
        'eminem' => 'fast rap, lyrical, aggressive flow, storytelling, complex rhymes, raw',
        'эминем' => 'fast rap, lyrical, aggressive flow, storytelling, complex rhymes, raw',
        'drake' => 'melodic rap, r&b influences, smooth flow, emotional hip-hop, catchy',
        'дрейк' => 'melodic rap, r&b influences, smooth flow, emotional hip-hop, catchy',
        'kendrick lamar' => 'conscious rap, jazz influences, lyrical, storytelling, poetic',
        'кендрик ламар' => 'conscious rap, jazz influences, lyrical, storytelling, poetic',
        'travis scott' => 'psychedelic trap, atmospheric, autotune, dark vibes, experimental',
        'трэвис скотт' => 'psychedelic trap, atmospheric, autotune, dark vibes, experimental',
        'kanye west' => 'experimental hip-hop, soulful samples, innovative, artistic, bold',
        'kanye' => 'experimental hip-hop, soulful samples, innovative, artistic, bold',
        'канье' => 'experimental hip-hop, soulful samples, innovative, artistic, bold',
        'post malone' => 'melodic rap, rock influences, emotional, laid-back, catchy hooks',
        'пост малон' => 'melodic rap, rock influences, emotional, laid-back, catchy hooks',
        '50 cent' => 'gangsta rap, g-funk, aggressive, street, catchy hooks, club',
        'juice wrld' => 'emo rap, melodic, emotional, freestyle, heartfelt, sad',
        'xxxtentacion' => 'emo rap, raw emotion, aggressive, vulnerable, genre-blending',
        'jay-z' => 'east coast rap, smooth flow, lyrical, luxurious, iconic, storytelling',
        'jay z' => 'east coast rap, smooth flow, lyrical, luxurious, iconic, storytelling',
        'snoop dogg' => 'g-funk, laid-back flow, west coast rap, smooth, chill',
        'снуп дог' => 'g-funk, laid-back flow, west coast rap, smooth, chill',
        'tupac' => 'west coast rap, emotional, poetic, street poetry, powerful, thug life',
        '2pac' => 'west coast rap, emotional, poetic, street poetry, powerful, thug life',
        'nas' => 'lyrical rap, storytelling, poetic, east coast, conscious, classic',
        'future' => 'trap, autotune, melodic, dark vibes, atmospheric, mumble',

        // Рок
        'linkin park' => 'nu metal, rock rap, emotional, powerful, aggressive, hybrid',
        'линкин парк' => 'nu metal, rock rap, emotional, powerful, aggressive, hybrid',
        'queen' => 'classic rock, theatrical, operatic, anthemic, epic',
        'квин' => 'classic rock, theatrical, operatic, anthemic, epic',
        'nirvana' => 'grunge, raw, emotional, distorted guitars, angsty',
        'нирвана' => 'grunge, raw, emotional, distorted guitars, angsty',
        'imagine dragons' => 'arena rock, anthemic, powerful, energetic, modern rock',
        'coldplay' => 'alternative rock, atmospheric, emotional, anthemic, beautiful',
        'колдплей' => 'alternative rock, atmospheric, emotional, anthemic, beautiful',
        'green day' => 'punk rock, energetic, rebellious, catchy, political',
        'the beatles' => 'classic rock, melodic, innovative, timeless, british invasion',
        'битлз' => 'classic rock, melodic, innovative, timeless, british invasion',
        'ac/dc' => 'hard rock, powerful riffs, energetic, classic, headbanging',
        'arctic monkeys' => 'indie rock, british, clever lyrics, catchy, cool',
        'the 1975' => 'indie pop rock, synth, emotional, modern, atmospheric',

        // Метал
        'metallica' => 'heavy metal, thrash, powerful riffs, aggressive, iconic',
        'металлика' => 'heavy metal, thrash, powerful riffs, aggressive, iconic',
        'rammstein' => 'industrial metal, german, heavy, theatrical, aggressive, dark',
        'раммштайн' => 'industrial metal, german, heavy, theatrical, aggressive, dark',
        'slipknot' => 'nu metal, aggressive, heavy, masked, intense, angry',
        'system of a down' => 'alternative metal, political, unique, armenian, progressive',
        'iron maiden' => 'heavy metal, epic, galloping, british, classic metal',
        'black sabbath' => 'heavy metal, doom, dark, pioneering, Ozzy, heavy riffs',
        'nightwish' => 'symphonic metal, operatic female vocals, epic, orchestral',
        'stone sour' => 'alternative metal, hard rock, post-grunge, powerful male vocals',
        'стоун саур' => 'alternative metal, hard rock, post-grunge, powerful male vocals',

        // R&B / Соул
        'beyonce' => 'r&b pop, powerful female vocals, danceable, empowering, diva',
        'бейонсе' => 'r&b pop, powerful female vocals, danceable, empowering, diva',
        'rihanna' => 'r&b pop, danceable, edgy, caribbean influences, bold',
        'рианна' => 'r&b pop, danceable, edgy, caribbean influences, bold',
        'usher' => 'r&b, smooth male vocals, danceable, romantic, classic',
        'chris brown' => 'r&b pop, danceable, smooth, romantic, modern',
        'frank ocean' => 'alternative r&b, emotional, artistic, unique, introspective',
        'sza' => 'alternative r&b, emotional female vocals, modern, vulnerable',
        'alicia keys' => 'r&b soul, piano, powerful female vocals, emotional, classy',
        'amy winehouse' => 'soul jazz, retro, powerful female vocals, emotional, unique',

        // Электронная / Dance
        'david guetta' => 'edm, house, dance, club, energetic, mainstream',
        'calvin harris' => 'edm, house, pop crossover, catchy, summer, club',
        'marshmello' => 'future bass, edm, melodic, happy, masked dj',
        'tiesto' => 'trance, edm, progressive house, energetic, legendary dj',
        'martin garrix' => 'big room house, edm, festival, energetic, young',
        'kygo' => 'tropical house, chill, summer vibes, melodic, relaxing',
        'avicii' => 'progressive house, melodic edm, emotional, anthemic, legendary',
        'skrillex' => 'dubstep, bass music, aggressive, electronic, heavy drops',
        'daft punk' => 'french house, electronic, robotic, disco, iconic, innovative',

        // Джаз / Блюз
        'frank sinatra' => 'classic jazz, crooner, swing, elegant, timeless, smooth',
        'фрэнк синатра' => 'classic jazz, crooner, swing, elegant, timeless, smooth',
        'ella fitzgerald' => 'jazz vocals, scat singing, elegant, classic, smooth',
        'louis armstrong' => 'jazz, trumpet, gravelly vocals, swing, classic, joyful',
        'norah jones' => 'jazz pop, mellow, smooth female vocals, acoustic, relaxing',
        'diana krall' => 'jazz vocals, piano, sophisticated, smooth, elegant',
        'michael buble' => 'jazz pop, crooner, smooth male vocals, romantic, classic',
        'nina simone' => 'jazz soul, powerful, emotional, activist, unique voice',
        'nat king cole' => 'jazz, smooth male vocals, elegant, classic, romantic',

        // Фолк / Акустика
        'mumford & sons' => 'folk rock, banjo, energetic, british, anthemic',
        'of monsters and men' => 'indie folk, icelandic, atmospheric, male-female vocals',
        'the lumineers' => 'folk rock, americana, storytelling, acoustic, heartfelt',
        'hozier' => 'indie folk rock, soulful male vocals, poetic, irish, emotional',
        'bon iver' => 'indie folk, falsetto, atmospheric, experimental, emotional',
        'iron & wine' => 'indie folk, gentle, acoustic, intimate, whispery vocals',

        // Регги
        'bob marley' => 'reggae, roots, positive, jamaican, iconic, rastafari, peaceful',
        'боб марли' => 'reggae, roots, positive, jamaican, iconic, rastafari, peaceful',
        'ub40' => 'reggae pop, british, smooth, accessible, romantic',
        'shaggy' => 'dancehall reggae, fun, party, caribbean, catchy',
        'sean paul' => 'dancehall, reggae, party, caribbean, energetic, club',
        'damian marley' => 'reggae hip-hop, roots, conscious, jamaican royalty',

        // Латино / Вечеринка
        'pitbull' => 'latin pop, party, club, energetic, fun, Mr Worldwide',
        'jason derulo' => 'pop r&b, danceable, catchy, party, club',
        'flo rida' => 'hip-hop pop, party, club, fun, catchy hooks',
        'lmfao' => 'party rock, electronic, fun, silly, club anthems',
        'black eyed peas' => 'hip-hop pop, dance, party, energetic, fun',
        'shakira' => 'latin pop, danceable, energetic, world music, hips',
        'шакира' => 'latin pop, danceable, energetic, world music, hips',
        'bad bunny' => 'reggaeton, latin trap, danceable, caribbean, modern',

        // Классика / Кино
        'hans zimmer' => 'cinematic orchestral, epic, dramatic, film scores, powerful',
        'ханс циммер' => 'cinematic orchestral, epic, dramatic, film scores, powerful',
        'ludovico einaudi' => 'neoclassical piano, minimalist, emotional, beautiful, calm',
        'yiruma' => 'neoclassical piano, romantic, gentle, emotional, korean',
        'max richter' => 'neoclassical, ambient, emotional, cinematic, modern classical',
        'ennio morricone' => 'film scores, spaghetti western, epic, dramatic, iconic',
        'эннио морриконе' => 'film scores, spaghetti western, epic, dramatic, iconic',
    ];

    // "Безопасные" термины - не артисты (как в suno_service.py - safe_terms)
    private array $safeTerms = [
        'pop', 'rock', 'rap', 'hip', 'hop', 'r&b', 'rnb', 'jazz', 'blues', 'soul',
        'funk', 'disco', 'house', 'techno', 'edm', 'electronic', 'acoustic',
        'indie', 'alternative', 'metal', 'punk', 'reggae', 'country', 'folk',
        'classical', 'latin', 'trap', 'drill', 'phonk', 'lo-fi', 'lofi',
        'male', 'female', 'solo', 'vocalist', 'vocals', 'singing', 'voice',
        'energetic', 'emotional', 'aggressive', 'chill', 'romantic', 'sad',
        'happy', 'dark', 'light', 'fast', 'slow', 'catchy', 'melodic',
        'instrumental', 'russian', 'english', 'songs', 'song', 'music',
        'поп', 'рок', 'рэп', 'хип', 'хоп', 'джаз', 'блюз', 'соул', 'диско',
        'инди', 'метал', 'панк', 'регги', 'кантри', 'фолк', 'классика',
        'шансон', 'электро', 'транс', 'хаус', 'техно', 'инструментал',
        'мужской', 'женский', 'вокал', 'голос', 'грустный', 'веселый',
        'песня', 'трек', 'музыка', 'в', 'на', 'с', 'стиле', 'жанре', 'типа',
        'как', 'группа', 'группы', 'и', 'или',
    ];

    public function __construct()
    {
        $this->apiKey = config('services.suno.api_key');
        $this->apiUrl = config('services.suno.api_url');
    }

    /**
     * Запуск генерации музыки (как в suno_service.py - generate_music)
     */
    public function generateMusic(array $params): array
    {
        $lyrics = $params['lyrics'];
        $title = $params['title'] ?? 'My Song';
        $genre = $params['genre'] ?? 'Pop';
        $vocalGender = $params['vocal_gender'] ?? null;
        $isPromo = $params['is_promo'] ?? false;
        $instrumental = $params['instrumental'] ?? false;

        // Формируем стиль из жанра (убираем эмодзи как в Python)
        $style = $genre;
        $emojis = ['🎶', '🎤', '🕺', '🎸', '🎻', '🎹', '⚡', '🌿', '🎵', '✨'];
        foreach ($emojis as $emoji) {
            $style = str_replace($emoji, '', $style);
        }
        $style = trim($style);

        // Маппинг на английский
        $styleEn = $this->genreMap[$style] ?? $style;

        // Определяем рэп ли это
        $isRap = $this->isRapGenre($style);

        // Добавляем теги голоса (как в suno_service.py)
        $genderTags = '';
        if ($vocalGender === 'f') {
            if ($isRap) {
                $genderTags = ', rap goddess, female vocals, solo female rapper, woman rapping, female rap vocals only, no male voice';
            } else {
                $genderTags = ', solo female vocalist, woman singing, female vocals only, no male voice';
            }
        } elseif ($vocalGender === 'm') {
            if ($isRap) {
                $genderTags = ', solo male rapper, man rapping, male rap vocals only, no female voice';
            } else {
                $genderTags = ', solo male vocalist, man singing, male vocals only, no female voice';
            }
        }

        $stylePrompt = $styleEn . $genderTags;

        // Заменяем имена артистов на описание стиля
        $originalStyle = $stylePrompt;
        
        // Сначала пробуем локальный словарь (быстро)
        $stylePrompt = $this->replaceArtistsInStyle($stylePrompt);
        
        // Если стиль не изменился, но может содержать артиста — спрашиваем AI
        if ($stylePrompt === $originalStyle && $this->mightContainArtist($originalStyle)) {
            Log::info("Potential artist detected, asking AI: '{$originalStyle}'");
            $stylePrompt = $this->replaceArtistWithAI($originalStyle);
        }

        if ($originalStyle !== $stylePrompt) {
            Log::info("Artist replacement: '{$originalStyle}' -> '{$stylePrompt}'");
        }

        // Формируем payload
        $payload = [
            'customMode' => true,
            'instrumental' => $instrumental,
            'model' => 'V5',
            'title' => mb_substr($title, 0, 80),
            'style' => mb_substr($stylePrompt, 0, 200),
            'callBackUrl' => 'https://example.com/callback',
        ];

        // Добавляем vocalGender если указан
        if ($vocalGender && in_array($vocalGender, ['m', 'f'])) {
            $payload['vocalGender'] = $vocalGender;
        }

        // Добавляем текст если не инструментал
        if (!$instrumental) {
            $finalLyrics = $lyrics;

            // Добавляем voice tag в начало
            if ($vocalGender === 'f') {
                $voiceTag = "[Solo Female Vocalist] [Woman Singing Alone] [No Male Voice]\n\n";
            } elseif ($vocalGender === 'm') {
                $voiceTag = "[Solo Male Vocalist] [Man Singing Alone] [No Female Voice]\n\n";
            } else {
                $voiceTag = '';
            }

            $finalLyrics = $voiceTag . $finalLyrics;

            // Водяные знаки для промо
            if ($isPromo) {
                $finalLyrics = $this->injectWatermarks($finalLyrics);
                Log::info('PROMO MODE: Lyrics modified with watermarks');
            }

            $payload['prompt'] = mb_substr($finalLyrics, 0, 3000);
        }

        Log::info("Suno API request: title={$title}, style={$stylePrompt}, instrumental=" . ($instrumental ? 'true' : 'false'));

        // Retry логика (как в suno_service.py)
        $maxRetries = 3;
        $lastError = null;

        for ($attempt = 1; $attempt <= $maxRetries; $attempt++) {
            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                ])->timeout(60)->post("{$this->apiUrl}/generate", $payload);

                $status = $response->status();
                Log::info("Suno API attempt {$attempt}: status={$status}");

                // Временные ошибки сервера
                if (in_array($status, [502, 503, 504])) {
                    $lastError = "Сервер генерации недоступен (HTTP {$status})";
                    Log::warning("Suno API {$status}, retry {$attempt}/{$maxRetries}");

                    if ($attempt < $maxRetries) {
                        sleep(5 * $attempt); // 5, 10, 15 секунд
                        continue;
                    }

                    return [
                        'success' => false,
                        'error' => $lastError,
                        'retry_possible' => true,
                    ];
                }

                if ($response->successful()) {
                    $data = $response->json();

                    if (($data['code'] ?? 0) == 200) {
                        $taskId = $data['data']['taskId'] ?? null;
                        if ($taskId) {
                            return [
                                'success' => true,
                                'task_id' => $taskId,
                            ];
                        }
                        return [
                            'success' => false,
                            'error' => 'Не получен ID задачи',
                        ];
                    }

                    return [
                        'success' => false,
                        'error' => $this->cleanErrorMessage($data['msg'] ?? 'Unknown error'),
                    ];
                }

                return [
                    'success' => false,
                    'error' => $this->cleanErrorMessage("HTTP {$status}: " . mb_substr($response->body(), 0, 100)),
                ];
            } catch (\Illuminate\Http\Client\ConnectionException $e) {
                $lastError = "Ошибка подключения: " . $e->getMessage();
                Log::warning("Suno API connection error: {$e->getMessage()}, attempt {$attempt}/{$maxRetries}");

                if ($attempt < $maxRetries) {
                    sleep(5 * $attempt);
                    continue;
                }
            } catch (\Exception $e) {
                Log::error('Suno API exception: ' . $e->getMessage());
                return [
                    'success' => false,
                    'error' => $this->cleanErrorMessage($e->getMessage()),
                ];
            }
        }

        return [
            'success' => false,
            'error' => $lastError ?? 'Не удалось подключиться к серверу генерации',
            'retry_possible' => true,
        ];
    }

    /**
     * Проверка статуса генерации (как в suno_service.py - check_music_status)
     */
    public function checkStatus(string $taskId): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(30)->get("{$this->apiUrl}/generate/record-info", [
                'taskId' => $taskId,
            ]);

            $data = $response->json();

            if (!$response->successful() || ($data['code'] ?? 0) != 200) {
                return [
                    'status' => 'error',
                    'error' => $data['msg'] ?? 'API error',
                ];
            }

            $taskData = $data['data'] ?? [];
            $status = $taskData['status'] ?? 'PENDING';

            Log::info("Task {$taskId} status: {$status}");

            if ($status === 'SUCCESS') {
                $responseData = $taskData['response'] ?? [];
                $sunoData = $responseData['sunoData'] ?? [];
                $songs = [];

                foreach ($sunoData as $clip) {
                    $audioUrl = $clip['audioUrl'] ?? '';
                    if ($audioUrl) {
                        $songs[] = [
                            'id' => $clip['id'] ?? '',
                            'audio_url' => $audioUrl,
                            'title' => $clip['title'] ?? '',
                            'duration' => $clip['duration'] ?? 0,
                            'image_url' => $clip['imageUrl'] ?? '',
                        ];
                    }
                }

                Log::info('Parsed songs: ' . json_encode($songs));

                return [
                    'status' => 'completed',
                    'songs' => $songs,
                ];
            } elseif (in_array($status, ['FAILED', 'ERROR'])) {
                return [
                    'status' => 'failed',
                    'error' => $taskData['errorMessage'] ?? 'Generation failed',
                ];
            }

            // PENDING, PROCESSING, TEXT_SUCCESS, FIRST_SUCCESS
            return ['status' => 'processing'];
        } catch (\Exception $e) {
            Log::error('Suno check status error: ' . $e->getMessage());
            return [
                'status' => 'error',
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Замена артистов на стиль (как в suno_service.py - replace_artists_in_style)
     */
    private function replaceArtistsInStyle(string $style): string
    {
        $result = $style;

        // Сортируем по длине (сначала длинные)
        $artists = array_keys($this->artistStyleMap);
        usort($artists, fn($a, $b) => mb_strlen($b) - mb_strlen($a));

        foreach ($artists as $artist) {
            $pattern = '/\b' . preg_quote($artist, '/') . '\b/iu';
            if (preg_match($pattern, $result)) {
                $result = preg_replace($pattern, $this->artistStyleMap[$artist], $result);
            }
        }

        // Убираем двойные запятые и лишние пробелы
        $result = preg_replace('/,\s*,/', ',', $result);
        $result = preg_replace('/\s+/', ' ', $result);
        $result = trim($result, ' ,');

        return $result;
    }

    /**
     * Проверка, является ли жанр рэпом
     */
    private function isRapGenre(string $style): bool
    {
        $lower = mb_strtolower($style);
        return str_contains($lower, 'рэп') ||
               str_contains($lower, 'хип-хоп') ||
               str_contains($lower, 'rap') ||
               str_contains($lower, 'hip-hop') ||
               str_contains($lower, 'hip hop');
    }

    /**
     * Водяные знаки для промо (как в suno_service.py - inject_watermarks)
     */
    private function injectWatermarks(string $lyrics): string
    {
        $watermarkText = config('services.suno.watermark_text', '[Spoken Word] Песня создана в боте На Репите');
        $watermarkTag = "\n{$watermarkText}\n";

        // В начало
        $modified = $watermarkTag . $lyrics;

        // После каждого припева
        $pattern = '/(\[(?:Chorus|Припев|Drop|Hook).*?\])/i';
        $modified = preg_replace($pattern, '$1' . $watermarkTag, $modified);

        // В конец
        $modified .= $watermarkTag;

        return $modified;
    }

    /**
     * Проверка, может ли текст содержать имя артиста (как в suno_service.py - might_contain_artist)
     */
    private function mightContainArtist(string $text): bool
    {
        $textLower = mb_strtolower($text);

        // 1. Проверяем жесткий список
        foreach (array_keys($this->artistStyleMap) as $artist) {
            if (str_contains($textLower, $artist)) {
                return true;
            }
        }

        // 2. Паттерны-триггеры
        $artistPatterns = [
            '/в стиле\s+/u',
            '/как у\s+/u',
            '/типа\s+/u',
            '/похоже на\s+/u',
            '/\s+style/i',
            '/like\s+/i',
            '/групп[аы]\s+/u',
            '/band\s+/i',
            '/artist\s+/i',
            '/артист\s+/u',
        ];

        foreach ($artistPatterns as $pattern) {
            if (preg_match($pattern, $textLower)) {
                return true;
            }
        }

        // 3. Эвристика для коротких текстов
        $words = explode(' ', $text);
        $wordCount = count($words);

        if ($wordCount < 7) {
            $cleanWords = array_map(function ($w) {
                return mb_strtolower(preg_replace('/[^\w]/u', '', $w));
            }, $words);

            $unknownWords = array_filter($cleanWords, function ($w) {
                return $w && !in_array($w, $this->safeTerms) && !is_numeric($w);
            });

            if (!empty($unknownWords)) {
                return true;
            }
        }

        // 4. Заглавные буквы (для длинных текстов)
        preg_match_all('/\b[A-ZА-ЯЁ][a-zа-яё]+\b/u', $text, $matches);
        foreach ($matches[0] as $word) {
            if (!in_array(mb_strtolower($word), $this->safeTerms)) {
                return true;
            }
        }

        return false;
    }

    /**
     * AI-замена артиста на стиль (как в suno_service.py - replace_artist_with_ai)
     */
    private function replaceArtistWithAI(string $style): string
    {
        $systemPrompt = "Ты — эксперт по музыкальным стилям. Твоя задача — заменить имена артистов на описание их музыкального стиля.

ПРАВИЛА:
1. Если в тексте есть имя артиста/группы — замени его на описание стиля (жанр, настроение, особенности звучания)
2. Если имён артистов нет — верни текст без изменений
3. Отвечай ТОЛЬКО результатом, без пояснений
4. Сохраняй остальные слова (solo male vocalist и т.д.)
5. Описание стиля пиши на английском

ПРИМЕРЫ:
Вход: \"Zivert, solo female vocalist\"
Выход: \"modern russian pop, electronic pop, catchy vocals, dance-pop, solo female vocalist\"

Вход: \"Eminem style, aggressive\"
Выход: \"fast rap, lyrical, complex rhymes, aggressive flow, aggressive\"

Вход: \"Pop, energetic, solo male vocalist\"
Выход: \"Pop, energetic, solo male vocalist\"

Вход: \"как у Монеточки\"
Выход: \"indie pop, quirky lyrics, lo-fi vibes, ironic female vocals\"

Вход: \"в стиле Miyagi и Эндшпиль\"
Выход: \"reggae rap, chill vibes, melodic hip-hop, positive energy, duo\"";

        $userPrompt = "Замени артистов на стиль:\n{$style}";

        try {
            $provider = config('services.ai_provider', 'gemini');

            if ($provider === 'openai') {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . config('services.openai.api_key'),
                    'Content-Type' => 'application/json',
                ])->timeout(30)->post('https://api.openai.com/v1/chat/completions', [
                    'model' => config('services.openai.model', 'gpt-4o-mini'),
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $userPrompt],
                    ],
                    'temperature' => 0.3,
                    'max_tokens' => 500,
                ]);

                $result = $response->json('choices.0.message.content', '');
            } else {
                $apiKey = config('services.gemini.api_key');
                $model = config('services.gemini.model', 'gemini-2.0-flash');

                $response = Http::withHeaders([
                    'Content-Type' => 'application/json',
                ])->timeout(30)->post(
                    "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}",
                    [
                        'contents' => [
                            ['parts' => [['text' => $systemPrompt . "\n\n" . $userPrompt]]]
                        ],
                        'generationConfig' => [
                            'temperature' => 0.3,
                            'maxOutputTokens' => 500,
                        ],
                    ]
                );

                $result = $response->json('candidates.0.content.parts.0.text', '');
            }

            // Очищаем результат
            $result = trim(str_replace("\n", ' ', $result));

            // Проверяем адекватность
            if ($result && mb_strlen($result) < 500) {
                Log::info("AI artist replacement: '{$style}' -> '{$result}'");
                return $result;
            }

            return $style;
        } catch (\Exception $e) {
            Log::error('AI artist replacement failed: ' . $e->getMessage());
            return $style;
        }
    }

    /**
     * Очистка сообщения об ошибке (как в suno_service.py - clean_error_message)
     */
    private function cleanErrorMessage(string $error): string
    {
        if (empty($error)) {
            return 'Неизвестная ошибка';
        }

        // Если HTML страница
        if (str_contains($error, '<!DOCTYPE') || str_contains(strtolower($error), '<html')) {
            if (str_contains($error, '502')) {
                return 'Сервер генерации временно недоступен (502)';
            } elseif (str_contains($error, '503')) {
                return 'Сервер генерации перегружен (503)';
            } elseif (str_contains($error, '504')) {
                return 'Таймаут сервера генерации (504)';
            }
            return 'Сервер генерации недоступен';
        }

        // Убираем HTML теги
        $error = strip_tags($error);

        // Сокращаем
        if (mb_strlen($error) > 200) {
            $error = mb_substr($error, 0, 200) . '...';
        }

        return $error;
    }


    /**
     * Запуск разделения вокала и музыки — как в suno_service.py separate_vocals
     */
    public function separateVocals(string $originalTaskId, string $audioId): array
    {
        $headers = [
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type' => 'application/json',
        ];
 
        $payload = [
            'taskId' => $originalTaskId,
            'audioId' => $audioId,
            'type' => 'separate_vocal',
            'callBackUrl' => 'https://example.com/callback',
        ];
 
        Log::info("Vocal separation request: task={$originalTaskId}, audio={$audioId}");
 
        try {
            $response = Http::withHeaders($headers)
                ->timeout(30)
                ->post("{$this->apiUrl}/vocal-removal/generate", $payload);
 
            $responseText = $response->body();
            Log::info("Vocal separation response: " . mb_substr($responseText, 0, 500));
 
            if ($response->successful()) {
                $data = $response->json();
 
                if (($data['code'] ?? 0) == 200) {
                    $newTaskId = $data['data']['taskId'] ?? null;
                    if ($newTaskId) {
                        return ['success' => true, 'task_id' => $newTaskId];
                    }
                }
 
                return ['success' => false, 'error' => $data['msg'] ?? 'Unknown error'];
            }
 
            return ['success' => false, 'error' => "HTTP {$response->status()}: {$responseText}"];
 
        } catch (\Exception $e) {
            Log::error("Vocal separation error: " . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
 
    /**
     * Проверка статуса разделения — как в suno_service.py check_vocal_separation_status
     */
    public function checkVocalSeparationStatus(string $taskId): array
    {
        $headers = [
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type' => 'application/json',
        ];
 
        try {
            $response = Http::withHeaders($headers)
                ->timeout(30)
                ->get("{$this->apiUrl}/vocal-removal/record-info", [
                    'taskId' => $taskId,
                ]);
 
            if ($response->status() !== 200) {
                return ['status' => 'processing'];
            }
 
            $data = $response->json();
 
            if (!$data || ($data['code'] ?? 0) !== 200) {
                return ['status' => 'processing'];
            }
 
            $taskData = $data['data'] ?? null;
            if (!$taskData) {
                return ['status' => 'processing'];
            }
 
            $successFlag = $taskData['successFlag'] ?? null;
            $respObj = $taskData['response'] ?? [];
 
            $instUrl = $respObj['instrumentalUrl'] ?? null;
            $vocalUrl = $respObj['vocalUrl'] ?? null;
 
            // Fallback: old format
            if (!$instUrl) {
                $oldInfo = $taskData['vocal_removal_info'] ?? [];
                $instUrl = $oldInfo['instrumental_url'] ?? $oldInfo['instrumentalUrl'] ?? null;
                $vocalUrl = $oldInfo['vocal_url'] ?? $oldInfo['vocalUrl'] ?? null;
            }
 
            if ($successFlag === 'SUCCESS' || $instUrl) {
                return [
                    'status' => 'completed',
                    'instrumental_url' => $instUrl ?? '',
                    'vocal_url' => $vocalUrl ?? '',
                ];
            }
 
            if (in_array($successFlag, ['FAILED', 'ERROR'])) {
                $errorMsg = $taskData['errorMessage'] ?? $taskData['error'] ?? 'Unknown error';
                return ['status' => 'failed', 'error' => $errorMsg];
            }
 
            return ['status' => 'processing'];
 
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::warning("Vocal separation status network error: " . $e->getMessage());
            return ['status' => 'processing'];
        } catch (\Exception $e) {
            Log::error("Vocal separation status error: " . $e->getMessage());
            return ['status' => 'failed', 'error' => $e->getMessage()];
        }
    }
 
    /**
     * Ожидание результата разделения — как в suno_service.py wait_for_vocal_separation
     */
    public function waitForVocalSeparation(string $taskId, int $timeout = 600, int $interval = 15): array
    {
        // Начальная задержка 30 сек (как в боте)
        sleep(30);
 
        $elapsed = 30;
        $errorCount = 0;
        $maxErrors = 5;
 
        while ($elapsed < $timeout) {
            try {
                $result = $this->checkVocalSeparationStatus($taskId);
 
                if ($result['status'] === 'completed') {
                    return $result;
                }
                if ($result['status'] === 'failed') {
                    return $result;
                }
 
                $errorCount = 0;
 
            } catch (\Exception $e) {
                Log::error("Vocal separation loop error: " . $e->getMessage());
                $errorCount++;
                if ($errorCount >= $maxErrors) {
                    return ['status' => 'failed', 'error' => "Too many errors: {$e->getMessage()}"];
                }
            }
 
            sleep($interval);
            $elapsed += $interval;
        }
 
        return ['status' => 'failed', 'error' => 'Timeout (время ожидания истекло)'];
    }
}