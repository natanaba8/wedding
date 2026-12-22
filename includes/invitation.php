<?php
declare(strict_types=1);

/** Opening header: Bismillah, greeting, families, names. */
function invitation_hero(): void
{
    $groom = content('groom_name');
    $bride = content('bride_name');
    $hijri = setting('hijri_date');
    ?>
    <header class="hero">
        <p class="arabic bismillah">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</p>
        <p class="arabic greeting">السَّلَامُ عَلَيْكُمْ وَرَحْمَةُ اللَّهِ وَبَرَكَاتُهُ</p>
        <p class="hosts"><?= e(content('hosts_line')) ?></p>
        <h1 class="names">
            <span class="name-part"><?= e($groom) ?></span>
            <span class="amp">&amp;</span>
            <span class="name-part"><?= e($bride) ?></span>
        </h1>
        <?php if ($hijri !== ''): ?>
            <p class="hijri"><?= e($hijri) ?></p>
        <?php endif; ?>
        <?= ornament() ?>
    </header>
    <?php
}

/** Full invitation text: message, Quran verse, date and venue, du'a. */
function invitation_sections(): void
{
    $when = wedding_datetime();
    $calendar = invitation_calendar_link($when);
    $map = invitation_map_link();
    ?>
    <section class="section">
        <p class="lead"><?= e(content('invitation_message')) ?></p>
    </section>

    <section class="section">
        <h2><?= e(t('verse_title')) ?></h2>
        <p class="arabic verse">
            وَمِنْ آيَاتِهِ أَنْ خَلَقَ لَكُم مِّنْ أَنفُسِكُمْ أَزْوَاجًا لِّتَسْكُنُوا إِلَيْهَا وَجَعَلَ بَيْنَكُم مَّوَدَّةً وَرَحْمَةً ۚ إِنَّ فِي ذَٰلِكَ لَآيَاتٍ لِّقَوْمٍ يَتَفَكَّرُونَ
        </p>
        <p class="verse-ref"><?= e(t('verse_ref')) ?></p>
        <p class="note"><?= e(t('verse_meaning')) ?></p>
    </section>

    <section class="section">
        <h2><?= e(t('save_date')) ?></h2>
        <p class="event-date"><?= e($when ? fmt_datetime($when) : '—') ?></p>

        <?php if ($when): ?>
            <div class="countdown" data-countdown="<?= e($when->format('c')) ?>" aria-label="<?= e(t('save_date')) ?>">
                <div><strong data-d>--</strong><span><?= e(t('days')) ?></span></div>
                <div><strong data-h>--</strong><span><?= e(t('hours')) ?></span></div>
                <div><strong data-m>--</strong><span><?= e(t('minutes')) ?></span></div>
                <div><strong data-s>--</strong><span><?= e(t('seconds')) ?></span></div>
            </div>
        <?php endif; ?>

        <p class="venue-name"><?= e(content('venue_name')) ?></p>
        <p class="venue-address"><?= e(content('venue_address')) ?></p>
        <?php if (content('reception_note') !== ''): ?>
            <p class="note"><?= e(content('reception_note')) ?></p>
        <?php endif; ?>

        <div class="btn-row">
            <a class="btn btn-outline" href="<?= e($map) ?>" target="_blank" rel="noopener"><?= e(t('view_location')) ?></a>
            <?php if ($calendar !== ''): ?>
                <a class="btn btn-outline" href="<?= e($calendar) ?>" target="_blank" rel="noopener"><?= e(t('add_calendar')) ?></a>
            <?php endif; ?>
        </div>
        <?php if (content('dress_code') !== ''): ?>
            <p class="meta"><?= e(t('dress_code')) ?>: <?= e(content('dress_code')) ?></p>
        <?php endif; ?>
    </section>

    <section class="section dua">
        <h2><?= e(t('dua_title')) ?></h2>
        <p class="arabic verse dua-text">بَارَكَ اللَّهُ لَكُمَا، وَبَارَكَ عَلَيْكُمَا، وَجَمَعَ بَيْنَكُمَا فِي خَيْرٍ</p>
        <p class="note"><?= e(t('dua_meaning')) ?></p>
    </section>
    <?php
}

function invitation_map_link(): string
{
    return setting('map_url') !== ''
        ? setting('map_url')
        : 'https://www.google.com/maps/search/?api=1&query=' . urlencode(setting('venue_address'));
}

/** Google Calendar link (times converted to UTC). Empty if no date is set. */
function invitation_calendar_link(?DateTimeImmutable $when): string
{
    if (!$when) {
        return '';
    }
    $start = $when->setTimezone(new DateTimeZone('UTC'));
    $end   = $start->modify('+5 hours');
    return 'https://calendar.google.com/calendar/render?action=TEMPLATE'
        . '&text=' . urlencode(setting('groom_name') . ' & ' . setting('bride_name') . ' - Wedding')
        . '&dates=' . $start->format('Ymd\THis\Z') . '/' . $end->format('Ymd\THis\Z')
        . '&location=' . urlencode(setting('venue_name') . ', ' . setting('venue_address'))
        . '&details=' . urlencode('Wedding of ' . setting('groom_name') . ' & ' . setting('bride_name'));
}
