<?php

/**
 * Bootstrap 5 Wrapper: Polish strings
 */

$lang['close']    = 'Zamknij';
$lang['untitled'] = 'Bez tytułu';

/* "Insert element" dialog on the editor toolbar */
$lang['tb_toolbar']      = 'Wstaw element (panel, ramka, komunikat…)';
$lang['tb_title']        = 'Wstaw element';
$lang['tb_components']   = 'Element';
$lang['tb_content']      = 'Treść';
$lang['tb_content_hint'] = 'Zaznaczony w edytorze tekst trafia tu sam. Można używać składni wiki.';
$lang['tb_more']         = 'Więcej opcji';
$lang['tb_preview']      = 'Kod do wstawienia';
$lang['tb_insert']       = 'Wstaw';
$lang['tb_reset']        = 'Wyczyść';
$lang['tb_cancel']       = 'Anuluj';
$lang['tb_default']      = 'domyślnie: %s';
$lang['tb_none']         = 'brak';
$lang['tb_required']     = 'wymagane';

/* Elements: name, description, sample content */
$lang['tb_panel']            = 'Panel';
$lang['tb_panel_desc']       = 'Karta z nagłówkiem, treścią i stopką. W elemencie „Rozwijane panele” to jeden rozwijany element.';
$lang['tb_panel_sample']     = 'Treść panelu.';
$lang['tb_callout']          = 'Ramka z ikoną';
$lang['tb_callout_desc']     = 'Wyróżniony fragment z ikoną i tytułem, np. uwaga albo wskazówka.';
$lang['tb_callout_sample']   = 'Treść ramki.';
$lang['tb_alert']            = 'Komunikat';
$lang['tb_alert_desc']       = 'Kolorowy komunikat (alert), opcjonalnie z przyciskiem zamykania.';
$lang['tb_alert_sample']     = 'Treść komunikatu.';
$lang['tb_label']            = 'Etykieta';
$lang['tb_label_desc']       = 'Mała etykieta w tekście („pigułka”), np. wersja systemu.';
$lang['tb_label_sample']     = 'Etykieta';
$lang['tb_button']           = 'Przycisk';
$lang['tb_button_desc']      = 'Odnośnik wyglądający jak przycisk. W treści musi być odnośnik wiki [[…]].';
$lang['tb_button_sample']    = '[[start|Strona główna]]';
$lang['tb_text']             = 'Tekst w wierszu';
$lang['tb_text_desc']        = 'Kolor, tło, wielkość albo wielkie litery dla fragmentu zdania.';
$lang['tb_text_sample']      = 'wyróżniony tekst';
$lang['tb_textblock']        = 'Blok tekstu';
$lang['tb_textblock_desc']   = 'Akapit albo kilka akapitów z wyrównaniem, kolorem lub wielkością tekstu.';
$lang['tb_textblock_sample'] = 'Akapit tekstu.';
$lang['tb_copy']             = 'Tekst do skopiowania';
$lang['tb_copy_desc']        = 'Tekst z ikoną schowka po prawej: jedno kliknięcie kopiuje go do schowka (np. suma kontrolna, polecenie). Treść bez formatowania wiki.';
$lang['tb_copy_sample']      = '89cd64e884eaa7660e34180ec2d70bfbedac864c';
$lang['tb_copyblock']        = 'Blok do skopiowania';
$lang['tb_copyblock_desc']   = 'Kilka wierszy tekstu (np. skrypt, wpis rejestru) z przyciskiem kopiowania w rogu. Wiersze i wcięcia zostają.';
$lang['tb_copyblock_sample'] = "Get-FileHash .\\plik.iso -Algorithm SHA1";
$lang['tb_tooltip']          = 'Podpowiedź';
$lang['tb_tooltip_desc']     = 'Dymek z wyjaśnieniem po najechaniu albo dotknięciu fragmentu tekstu.';
$lang['tb_tooltip_sample']   = 'tekst z podpowiedzią';
$lang['tb_grid']             = 'Kolumny';
$lang['tb_grid_desc']        = 'Siatka kolumn. Szerokość kolumn ustawia element „Kolumna” (12 = cała szerokość).';
$lang['tb_grid_sample']      = "<col md=\"6\">\nPierwsza kolumna.\n</col>\n<col md=\"6\">\nDruga kolumna.\n</col>";
$lang['tb_col']              = 'Kolumna';
$lang['tb_col_desc']         = 'Jedna kolumna w elemencie „Kolumny”. Szerokość od 1 do 12 dla wybranych szerokości ekranu.';
$lang['tb_col_sample']       = 'Treść kolumny.';
$lang['tb_nav']              = 'Menu';
$lang['tb_nav_desc']         = 'Lista odnośników jako menu (pigułki albo zakładki).';
$lang['tb_nav_sample']       = "  * [[start|Strona główna]]\n  * [[wiki:syntax|Składnia]]";
$lang['tb_accordion']        = 'Rozwijane panele';
$lang['tb_accordion_desc']   = 'Panele, z których otwarty jest jeden naraz (accordion). Każdy panel to osobny element.';
$lang['tb_accordion_sample'] = "<panel title=\"Pierwszy element\">\nTreść pierwszego elementu.\n</panel>\n<panel title=\"Drugi element\">\nTreść drugiego elementu.\n</panel>";
$lang['tb_tabs']             = 'Zakładki';
$lang['tb_tabs_desc']        = 'Treść na przełączanych zakładkach, np. wersje 64- i 32-bitowe. Każda zakładka to element „Zakładka”.';
$lang['tb_tabs_sample']      = "<tab title=\"64 bity\">\nTreść pierwszej zakładki.\n</tab>\n<tab title=\"32 bity\">\nTreść drugiej zakładki.\n</tab>";
$lang['tb_tab']              = 'Zakładka';
$lang['tb_tab_desc']         = 'Jedna zakładka w elemencie „Zakładki”. Pierwsza jest otwarta.';
$lang['tb_tab_sample']       = 'Treść zakładki.';
$lang['tb_steps']            = 'Lista kroków';
$lang['tb_steps_desc']       = 'Numerowana lista wiki (pozycje „  - ”) jako kroki z numerami w kółkach, np. instalacja albo naprawa.';
$lang['tb_steps_sample']     = "  - Pierwszy krok.\n  - Drugi krok.\n  - Trzeci krok.";

/* Attributes: tb_attr_<element>_<attribute> before tb_attr_<attribute> */
$lang['tb_attr_type']         = 'Rodzaj';
$lang['tb_attr_title']        = 'Tytuł';
$lang['tb_attr_subtitle']     = 'Podtytuł';
$lang['tb_attr_footer']       = 'Stopka';
$lang['tb_attr_icon']         = 'Ikona';
$lang['tb_attr_no-body']      = 'Treść bez wewnętrznego odstępu';
$lang['tb_attr_dismiss']      = 'Przycisk zamykania';
$lang['tb_attr_color']        = 'Kolor';
$lang['tb_attr_size']         = 'Rozmiar';
$lang['tb_attr_block']        = 'Na całą szerokość';
$lang['tb_attr_disabled']     = 'Nieaktywny';
$lang['tb_attr_background']   = 'Tło';
$lang['tb_attr_align']        = 'Wyrównanie';
$lang['tb_attr_transform']    = 'Wielkość liter';
$lang['tb_attr_placement']    = 'Położenie dymka';
$lang['tb_attr_html']         = 'Składnia wiki w podpowiedzi';
$lang['tb_attr_tooltip_title'] = 'Tekst podpowiedzi';
$lang['tb_attr_stacked']      = 'Pionowo';
$lang['tb_attr_justified']    = 'Równa szerokość pozycji';
$lang['tb_attr_collapsed']    = 'Wszystkie zwinięte na start';
$lang['tb_attr_level']        = 'Poziom nagłówka tytułu';
$lang['tb_attr_tab_title']    = 'Tytuł zakładki';
$lang['tb_attr_steps_type']   = 'Kolor numerów';
$lang['tb_attr_xs']           = 'Szerokość: każdy ekran';
$lang['tb_attr_sm']           = 'Szerokość od 576 px';
$lang['tb_attr_md']           = 'Szerokość od 768 px';
$lang['tb_attr_lg']           = 'Szerokość od 992 px';
$lang['tb_attr_id']           = 'Identyfikator (id)';
$lang['tb_attr_class']        = 'Dodatkowe klasy CSS';
$lang['tb_attr_text_type']    = 'Kolor tekstu';
$lang['tb_attr_textblock_type'] = 'Kolor tekstu';

/* Hints below the fields: tb_hint_<element>_<attribute> before tb_hint_<attribute> */
$lang['tb_hint_icon']          = 'Klasy Bootstrap Icons, np. bi bi-info-circle.';
$lang['tb_hint_callout_icon']  = 'true: ikona według rodzaju. Inna ikona: klasy Bootstrap Icons, np. bi bi-lightbulb. Puste: bez ikony.';
$lang['tb_hint_callout_color'] = 'Kolor ramki zamiast koloru rodzaju, np. #0A6C8C.';
$lang['tb_hint_text_size']     = 'small albo wielkość CSS, np. 1.25rem, 120%.';
$lang['tb_hint_textblock_size'] = 'small albo wielkość CSS, np. 1.25rem, 120%.';
$lang['tb_hint_tooltip_html']  = 'Pogrubienie, odnośniki itp. w tekście podpowiedzi.';
$lang['tb_hint_no-body']       = 'Np. dla tabeli lub listy na całą szerokość panelu.';
$lang['tb_hint_class']         = 'Rozdzielone spacją.';
$lang['tb_hint_id']            = 'Litery, cyfry, - i _, na początku litera.';
$lang['tb_hint_level']         = 'Domyślnie 4. Pod sekcją „== … ==” (poziom 2) wybierz 3, żeby zachować kolejność nagłówków.';
$lang['tb_hint_tab_id']        = 'Odnośnik [[#identyfikator]] otworzy tę zakładkę.';

/* Names of values in select fields (the value in the code stays in English) */
$lang['tb_values'] = [
    'default'    => 'zwykły',
    'primary'    => 'główny',
    'success'    => 'sukces',
    'info'       => 'informacja',
    'warning'    => 'ostrzeżenie',
    'danger'     => 'błąd',
    'question'   => 'pytanie',
    'tip'        => 'wskazówka',
    'link'       => 'jak odnośnik',
    'muted'      => 'przygaszony',
    'lg'         => 'duży',
    'sm'         => 'mały',
    'left'       => 'lewo',
    'center'     => 'środek',
    'right'      => 'prawo',
    'justify'    => 'wyjustowany',
    'nowrap'     => 'bez zawijania',
    'lowercase'  => 'małe litery',
    'uppercase'  => 'wielkie litery',
    'capitalize' => 'Wielkie Pierwsze',
    'top'        => 'góra',
    'bottom'     => 'dół',
    'auto'       => 'automatycznie',
    'tabs'       => 'zakładki',
    'pills'      => 'pigułki',
];

/* Gallery {{gallery>…}} (syntax/gallery.php) and its preview window (script.js) */
$lang['gallery_empty']       = 'Brak obrazów w galerii.';
$lang['gallery_unsupported'] = 'Opcje pominięte (fork ich nie obsługuje): %s';
$lang['js']['lb_close']   = 'Zamknij';
$lang['js']['lb_prev']    = 'Poprzedni obraz';
$lang['js']['lb_next']    = 'Następny obraz';
$lang['js']['lb_counter'] = 'Obraz %1 z %2';
$lang['js']['lb_details'] = 'Szczegóły obrazu';

/* Copyable text <copy> and <COPY> (syntax/copy.php, script.js) */
$lang['copy']              = 'Kopiuj do schowka';
$lang['copied']            = 'Skopiowano';
$lang['js']['copy_failed'] = 'Nie udało się skopiować. Zaznacz tekst i skopiuj ręcznie.';
