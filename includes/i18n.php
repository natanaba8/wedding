<?php
declare(strict_types=1);

/*
 * Translations. Each entry is [English, Amharic].
 * Amharic text should be reviewed by a native speaker before you send the invitation.
 */
const STRINGS = [
    'private_title'         => ['Private invitation', 'የግል ግብዣ'],
    'private_text'          => ['This invitation is shared only with selected guests. Please open the link you received from the couple.', 'ይህ ግብዣ የሚጋራው ለተመረጡ እንግዶች ብቻ ነው። እባክዎ ከጥንዶቹ የተቀበሉትን ሊንክ ይክፈቱ።'],
    'expired_title'         => ['This invitation link is no longer active', 'ይህ የግብዣ ሊንክ አሁን ገቢር አይደለም'],
    'expired_text'          => ['The guest limit has been reached or the link has expired. Please contact the couple.', 'የእንግዳ ገደቡ ተሞልቷል ወይም ሊንኩ ጊዜው አብቅቷል። እባክዎ ጥንዶቹን ያነጋግሩ።'],
    'verse_title'           => ['Allah says', 'አላህ እንዲህ ይላል'],
    'verse_ref'             => ['Surah Ar-Rum 30:21', 'ሱራ አር-ሩም 30:21'],
    'verse_meaning'         => ['"And among His signs is that He created for you from yourselves mates that you may find tranquillity in them; and He placed between you affection and mercy. Indeed in that are signs for a people who give thought."', '"ከተአምራቶቹም ከነፍሶቻችሁ ለእናንተ ባልና ሚስትን ፈጠረ ወደነሱ ትረጋጉ ዘንድ፤ በመካከላችሁም ፍቅርንና እዝነትን አደረገ። በዚህ ውስጥ ለሚያስተነትኑ ሰዎች ተአምራት አሉ።"'],
    'save_date'             => ['Save the date', 'ቀኑን ያስታውሱ'],
    'days'                  => ['Days', 'ቀናት'],
    'hours'                 => ['Hours', 'ሰዓታት'],
    'minutes'               => ['Minutes', 'ደቂቃዎች'],
    'seconds'               => ['Seconds', 'ሰከንዶች'],
    'countdown_done'        => ['Alhamdulillah, the day has arrived!', 'አልሐምዱሊላህ፣ ቀኑ ደርሷል!'],
    'view_location'         => ['View location', 'ቦታውን ይመልከቱ'],
    'add_calendar'          => ['Add to calendar', 'ወደ ቀን መቁጠሪያ ጨምር'],
    'dress_code'            => ['Dress code', 'የአለባበስ ሥርዓት'],
    'dua_title'             => ["Du'a for the newlyweds", 'ለአዲሶቹ ተጋቢዎች ዱዓ'],
    'dua_meaning'           => ['"May Allah bless you, shower His blessings upon you, and join you together in goodness."', '"አላህ ይባርካችሁ፣ በረከቱንም በላያችሁ ያውርድ፣ በበጎም ነገር ያገናኛችሁ።"'],
    'rsvp_title'            => ['Will you join us?', 'ከእኛ ጋር ትቀላቀላላችሁ?'],
    'rsvp_text'             => ['Confirm your attendance with your details. Your attendance is complete once you download your QR entry pass.', 'መገኘትዎን በዝርዝርዎ ያረጋግጡ። የQR መግቢያ ማለፊያዎን ካወረዱ በኋላ መገኘትዎ ይጠናቀቃል።'],
    'rsvp_button'           => ['I will attend', 'እገኛለሁ'],
    'rsvp_closed'           => ['Thank you. RSVP is now closed.', 'እናመሰግናለን። ምዝገባው ተዘግቷል።'],
    'questions'             => ['Questions? Call', 'ጥያቄ አለዎት? ይደውሉ'],
    'modal_title'           => ['Confirm your attendance', 'መገኘትዎን ያረጋግጡ'],
    'label_name'            => ['Full name', 'ሙሉ ስም'],
    'label_phone'           => ['Phone number', 'ስልክ ቁጥር'],
    'hint_phone'            => ['Include the country code.', 'የአገር ኮድ ያካትቱ።'],
    'label_address'         => ['Address', 'አድራሻ'],
    'label_companions'      => ['Names of others attending (optional)', 'አብረውዎት የሚገኙ ሌሎች ሰዎች ስም (ከተፈለገ)'],
    'hint_companions'       => ['One name per line. Everyone listed is shown on your entry pass.', 'በእያንዳንዱ መስመር አንድ ስም። ሁሉም በመግቢያ ማለፊያዎ ላይ ይታያሉ።'],
    'err_companion'         => ['Each name must be 2–80 characters, and you can add up to 10 names.', 'እያንዳንዱ ስም ከ2 እስከ 80 ፊደላት መሆን አለበት፤ እስከ 10 ስሞች ይፈቀዳሉ።'],
    'pass_attending'        => ['Attending', 'የሚገኙ'],
    // Printed on the downloaded pass: both languages are always shown.
    'pass_one_en'           => ['This entry is for one person only!', 'This entry is for one person only!'],
    'pass_one_am'           => ['ይሄ መግቢያ ለአንድ ሰው ብቻ ነው ሚያገለግለው !', 'ይሄ መግቢያ ለአንድ ሰው ብቻ ነው ሚያገለግለው !'],
    'close'                 => ['Close', 'ዝጋ'],
    'please_wait'           => ['Please wait...', 'እባክዎ ይጠብቁ...'],
    'err_name'              => ['Please enter your full name.', 'እባክዎ ሙሉ ስምዎን ያስገቡ።'],
    'err_phone'             => ['Please enter a valid phone number, with country code.', 'እባክዎ ትክክለኛ ስልክ ቁጥር በአገር ኮድ ያስገቡ።'],
    'err_address'           => ['Please enter your address (at least 5 characters).', 'እባክዎ አድራሻዎን ያስገቡ (ቢያንስ 5 ፊደላት)።'],
    'err_network'           => ['Network error. Please check your connection and try again.', 'የኔትወርክ ስህተት። እባክዎ ግንኙነትዎን ያረጋግጡ እና እንደገና ይሞክሩ።'],
    'err_generic'           => ['Something went wrong. Please try again.', 'የሆነ ችግር ተፈጥሯል። እባክዎ እንደገና ይሞክሩ።'],
    'err_session'           => ['Your session expired. Please refresh the page and try again.', 'ክፍለ ጊዜዎ አልቋል። እባክዎ ገጹን ያድሱ እና እንደገና ይሞክሩ።'],
    'err_closed'            => ['Sorry, RSVP is now closed.', 'ይቅርታ፣ ምዝገባው ተዘግቷል።'],
    'err_link_closed'       => ['This invitation link is no longer active.', 'ይህ የግብዣ ሊንክ አሁን ገቢር አይደለም።'],
    'err_open_link'         => ['Please open the invitation link you received.', 'እባክዎ የተቀበሉትን የግብዣ ሊንክ ይክፈቱ።'],
    'err_method'            => ['Method not allowed.', 'ዘዴው አይፈቀድም።'],
    'err_token'             => ['Invalid ticket.', 'ልክ ያልሆነ ማለፊያ።'],
    'ticket_title'          => ['Your entry pass', 'የመግቢያ ማለፊያዎ'],
    'wedding_of'            => ['Wedding of', 'የሰርግ ግብዣ'],
    'status_pending'        => ['Almost done: download your QR pass below to confirm your attendance.', 'ሊጠናቀቅ ነው፦ መገኘትዎን ለማረጋገጥ ከታች ያለውን የQR ማለፊያ ያውርዱ።'],
    'status_confirmed'      => ['Attendance confirmed. We look forward to seeing you!', 'መገኘትዎ ተረጋግጧል። እርስዎን ለማየት እንጓጓለን!'],
    'attending'             => ['Attending', 'እገኛለሁ'],
    'download_pass'         => ['Download my QR pass', 'የQR ማለፊያዬን አውርድ'],
    'download_again'        => ['Download again', 'በድጋሚ አውርድ'],
    'pass_note'             => ['Show this QR code at the entrance. Your attendance is confirmed once you download it.', 'ይህን QR ኮድ በመግቢያው ላይ ያሳዩ። ካወረዱት በኋላ መገኘትዎ ይረጋገጣል።'],
    'pass_section_title'    => ['Your entry QR code', 'የመግቢያ QR ኮድዎ'],
    'pass_canvas_title'     => ['ENTRY PASS', 'የመግቢያ ማለፊያ'],
    'pass_canvas_note'      => ['Scan at the entrance', 'በመግቢያው ላይ ይቃኙ'],
    'no_js'                 => ['Enable JavaScript to see your QR code.', 'QR ኮድዎን ለማየት JavaScript ያንቁ።'],
    'ticket_missing_title'  => ['This ticket does not exist', 'ይህ ማለፊያ የለም'],
    'ticket_missing_text'   => ['Please confirm your attendance again from the invitation link.', 'እባክዎ ከግብዣ ሊንኩ በድጋሚ መገኘትዎን ያረጋግጡ።'],
    'back_invite'           => ['Back to invitation', 'ወደ ግብዣው ተመለስ'],
    'pass_saved'            => ['Pass downloaded. Your attendance is confirmed.', 'ማለፊያው ወርዷል። መገኘትዎ ተረጋግጧል።'],
    'verified'              => ['Verified', 'ተረጋግጧል'],
    'not_verified'          => ['Not verified', 'አልተረጋገጠም'],
    'verify_invited'        => ['Invited guest · Attending', 'የተጋበዘ እንግዳ · የሚገኝ'],
    'verify_pending'        => ['Registered, but the QR pass has not been downloaded yet. Attendance is not confirmed.', 'ተመዝግቧል፣ ነገር ግን የQR ማለፊያው አልወረደም። መገኘት አልተረጋገጠም።'],
    'verify_welcome'        => ['Welcome! Alhamdulillah for your presence.', 'እንኳን ደህና መጡ! ስለተገኙ አልሐምዱሊላህ።'],
    'verify_invalid_title'  => ['Invalid or unknown QR code', 'ልክ ያልሆነ ወይም የማይታወቅ QR ኮድ'],
    'verify_invalid_text'   => ['This code does not match any registered guest. Please ask the reception team for help.', 'ይህ ኮድ ከማንኛውም የተመዘገበ እንግዳ ጋር አይዛመድም። እባክዎ የእንግዳ መቀበያ ቡድኑን ይጠይቁ።'],
    'bismillah_greeting'    => ['Assalamu alaikum wa rahmatullahi wa barakatuh', 'አላህ ሰላምና እዝነቱ በላያችሁ ይሁን'],
    'hijri_label'           => ['Hijri date', 'የሂጅሪ ቀን'],
];

const SUPPORTED_LANGS = ['en', 'am'];

function lang(): string
{
    static $lang = null;
    if ($lang === null) {
        $requested = (string)($_COOKIE['lang'] ?? 'en');
        $lang = in_array($requested, SUPPORTED_LANGS, true) ? $requested : 'en';
    }
    return $lang;
}

/** Translated UI string for the current language. */
function t(string $key): string
{
    if (!isset(STRINGS[$key])) {
        return $key;
    }
    return lang() === 'am' ? STRINGS[$key][1] : STRINGS[$key][0];
}

/**
 * Couple/wedding content from settings. Uses the Amharic version
 * (e.g. groom_name_am) when the language is Amharic and it is filled in.
 */
function content(string $key): string
{
    if (lang() === 'am') {
        $am = setting($key . '_am');
        if ($am !== '') {
            return $am;
        }
    }
    return setting($key);
}

/** Link that switches between English and Amharic and keeps the current page and query. */
function lang_switch_url(): string
{
    $other = lang() === 'am' ? 'en' : 'am';
    $parts = parse_url($_SERVER['REQUEST_URI'] ?? '/') ?: [];
    parse_str($parts['query'] ?? '', $query);
    $query['lang'] = $other;
    return ($parts['path'] ?? '/') . '?' . http_build_query($query);
}

/** Date and time, e.g. "Friday, 12 June 2027 · 4:00 PM" (or the Amharic version). */
function fmt_datetime(DateTimeImmutable $d): string
{
    if (lang() !== 'am') {
        return $d->format('l, j F Y · g:i A');
    }
    $weekdays = ['እሁድ', 'ሰኞ', 'ማክሰኞ', 'ረቡዕ', 'ሐሙስ', 'አርብ', 'ቅዳሜ'];
    $months   = ['ጃንዋሪ', 'ፌብሩዋሪ', 'ማርች', 'ኤፕሪል', 'ሜይ', 'ጁን', 'ጁላይ', 'ኦገስት', 'ሴፕቴምበር', 'ኦክቶበር', 'ኖቬምበር', 'ዲሴምበር'];
    $period   = (int)$d->format('G') < 12 ? 'ጠዋት' : 'ከሰዓት';
    return $weekdays[(int)$d->format('w')] . '፣ ' . $d->format('j') . ' ' . $months[(int)$d->format('n') - 1]
        . ' ' . $d->format('Y') . ' · ' . $period . ' ' . $d->format('g:i');
}
