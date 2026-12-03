<?php

namespace App\Support;

/**
 * Versione D2: la D con blu e bianco invertiti, come una «dark mode».
 *
 * Regola del progetto: la D2 non si scrive a mano. Ogni pagina D2 è la pagina D, generata al volo
 * da questa classe (vedi il middleware ApplyD2Theme sulle rotte /d2). È il porting PHP di
 * restyling/build-d2.py dei prototipi statici: stesse tabelle, stesse eccezioni.
 * Le eccezioni allo scambio puro si correggono qui, mai nelle viste.
 */
class D2Theme
{
    /** token della D -> token della D2 (stessi nomi, così il CSS della D funziona invariato) */
    public const TOKENS = [
        '--navy-d:#191A46' => '--navy-d:#E6E7F1',   // hover del bottone pieno, schede «scure» -> schede chiare
        '--navy-l:#30337B' => '--navy-l:#E9EAF3',   // trama di frecce e segnaposto foto nelle fasce (ora bianche)
        '--ink:#1E1F38' => '--ink:#FFFFFF',
        '--text:#50526A' => '--text:#C3C5DC',
        '--line:#DCDEE8' => '--line:#3E4080',
        '--surface:#F3F4F8' => '--surface:#1C1E4C', // sezioni alternate: un blu più profondo
    ];

    /** valori fissi della D (fuori dai token) e il loro corrispettivo sul fondo blu */
    public const LITERALS = [
        '#D3D6E3' => '#45478A',   // linee sulle superfici
        '#B9BCCD' => '#6A6CA6',   // bordo campi al passaggio del mouse
        '#B9BCD0' => '#5B5D99',   // binario del cursore pallet
        '#8A8CA3' => '#9092B8',   // tacche del cursore
        '#7A7C93' => '#A5A7C8',   // note in piccolo
        '#B4101A' => '#FF8A8F',   // errori del modulo: il rosso scuro non si legge sul blu
        'rgba(25,26,70,.1)' => 'rgba(8,9,30,.45)',  // ombra della barra fissa
    ];

    /** immagini con una variante per il fondo blu */
    public const IMAGES = [
        '/img/logo.svg"' => '/img/logo-bianco.svg"',
        '/img/europa.svg"' => '/img/europa-d2.svg"',
    ];

    public const CSS = <<<'CSS'

/* ── D2 · eccezioni allo scambio blu/bianco (App\Support\D2Theme) ── */
html{color-scheme:dark}
/* foto a tutto schermo con velo blu: velo e titolo restano come nella D (titolo bianco sul velo blu) */
.ss__ph,.intl__ph,.go__ph,.mp{background:var(--navy)}
:is(.ss__t,.intl__t,.go__t,.mp__t) h2{color:#fff}
/* mappa della sede (Contatti): resta il negativo blu della D */
.mp::before{background:var(--navy)}
.mp__att{color:rgba(255,255,255,.8)}
.mp__att:hover{color:#fff}
/* Fuel Surcharge: il mese in corso resta rosso con il testo bianco, come nella D */
.fs>[data-fs="a"],.fs>[data-fs="a"] :is(h2,.fs__v){color:#fff}

CSS;

    public static function transform(string $html): string
    {
        $html = self::swap($html);
        $html = strtr($html, self::TOKENS + self::LITERALS);
        $html = strtr($html, self::IMAGES);

        // le eccezioni vanno in coda al primo <style> (quello della pagina)
        $pos = strpos($html, '</style>');

        return $pos === false ? $html : substr_replace($html, self::CSS.'</style>', $pos, strlen('</style>'));
    }

    /** blu (var(--navy), rgba(36,38,93,…)) <-> bianco (#fff, rgba(255,255,255,…)) */
    public static function swap(string $text): string
    {
        $fg = "\x00FG\x00";
        $bg = "\x00BG\x00";
        $fga = "\x00FGA\x00";
        $bga = "\x00BGA\x00";

        // 1. segnaposto, così lo scambio non si rimangia da solo
        $text = str_replace('var(--navy)', $fg, $text);
        $text = preg_replace('/#(?:fff|FFF|ffffff|FFFFFF)\b/', $bg, $text);
        $text = str_replace('rgba(36,38,93,', $fga, $text);
        $text = str_replace('rgba(255,255,255,', $bga, $text);

        // 2. scambio
        $text = str_replace([$fg, $bg], ['#fff', 'var(--navy)'], $text);
        $text = str_replace([$fga, $bga], ['rgba(255,255,255,', 'rgba(36,38,93,'], $text);

        // icone in data URI (freccia delle select)
        return str_replace('%2324265D', '%23FFFFFF', $text);
    }
}
