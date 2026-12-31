# Editor Article Lists (`com_editorarticlelists`) dla Joomla 5 i 6

**Język:** Polski | [English](README.md)
Samodzielny komponent redakcyjny na front witryny dla **Joomla 5 i 6**, który umożliwia autorom oraz redaktorom przeglądanie własnych tekstów i nieopublikowanych szkiców z całej witryny w przejrzystych tabelach, sprawdzanie pełnych metadanych redakcyjnych w dedykowanym widoku podglądu przed publikacją oraz wygodny powrót do przefiltrowanej listy.

> **Migracja z pakietu `v1.0.x`:** Począwszy od wersji `1.1.0`, rozszerzenie jest dystrybuowane jako samodzielny komponent (`com_editorarticlelists`). Od wydania **`v1.1.1`** aktualizacja lub instalacja nowej wersji automatycznie odłącza komponent od dawnego pakietu `pkg_editorarticlelists` oraz usuwa przestarzałą wtyczkę treści i pozostałe wpisy starego pakietu z bazy danych.

---

## Główne funkcje

- **Widok „Twoje artykuły” (`Your Articles`)** — wyświetla wszystkie artykuły utworzone przez aktualnie zalogowanego użytkownika niezależnie od stanu ich publikacji (opublikowane, oczekujące, nieopublikowane, wygasłe).
- **Widok „Nieopublikowane” (`Unpublished`)** — wyświetla nieopublikowane szkice z całej witryny (lub wybranych kategorii) dla redaktorów i wydawców.
- **4 wskaźniki stanu publikacji z dokładnymi datami** — wyraźnie rozróżnia:
  - **Nieopublikowany** (`state = 0`)
  - **Oczekujący / Zaplanowany** (`state = 1` z przyszłą datą `publish_up`, wyświetlający zaplanowaną datę publikacji)
  - **Opublikowany** (`state = 1`, aktualnie widoczny na stronie)
  - **Wygasły** (`state = 1` z minioną datą `publish_down`, wyświetlający datę wygaśnięcia)
- **Wbudowany widok podglądu redakcyjnego (`preview`)** — otwiera nieopublikowane, zaplanowane, wygasłe lub nieprzypisane do kategorii artykuły bezpośrednio z listy, bez konieczności tworzenia ukrytych pozycji menu oraz bez błędów `404`/`403` dla autorów posiadających uprawnienie `core.edit.own`.
- **Karta szczegółów redakcyjnych (`Editorial Details`)** — prezentuje kategorię (wraz z ostrzeżeniem o nieopublikowanej kategorii), poziom dostępu, etap przepływu pracy (Workflow), autora, daty utworzenia, modyfikacji, rozpoczęcia i zakończenia publikacji, liczbę odsłon, wyróżnienie, notatkę redakcyjną (`note`), pola dodatkowe (Custom Fields), tagi oraz powiązane łącza artykułu (`URL A/B/C`).
- **Inteligentny wskaźnik edycji i blokady (`Checked Out`)** — wyświetla bezpośredni link **Dostosuj**, gdy użytkownik ma uprawnienia do edycji artykułu, lub plakietkę blokady **Pobrany / Zablokowany** z dymkiem informującym, kto i kiedy pobrał artykuł do edycji.
- **Wbudowany przycisk powrotu do listy** — automatycznie przywraca aktywne filtry listy, wyszukiwaną frazę, sortowanie oraz numer strony po powrocie z podglądu lub edycji artykułu.
- **Filtrowanie, sortowanie i stronicowanie** — filtrowanie według stanu, kategorii, autora lub słowa kluczowego, sortowanie po kolumnach oraz pełne zachowanie stanu listy.
- **Natywna architektura Joomla 5 i 6** — zbudowany w oparciu o nowoczesne wzorce MVC Joomli, przestrzenie nazw PHP 8.1+, znaczniki Bootstrap 5 oraz `WebAssetManager`.
- **Dwujęzyczne wsparcie** — zawiera pełne pakiety językowe w języku angielskim (`en-GB`) oraz polskim (`pl-PL`).

---

## Wymagania

- **Joomla:** 5.x lub 6.x
- **PHP:** 8.1.0 lub nowsza
- **Baza danych:** MySQL 8.0.13+ / MariaDB 10.4+ / PostgreSQL 12.0+

---

## 🚀 Instalacja

1. Pobierz najnowsze archiwum `com_editorarticlelists.zip` z sekcji [GitHub Releases](https://github.com/JoomlaMediaGuard/joomla-editorarticlelists/releases/latest/download/com_editorarticlelists.zip).
2. W panelu administracyjnym Joomli przejdź do **System → Instalacja → Rozszerzenia**.
3. Prześlij i zainstaluj plik `com_editorarticlelists.zip`.

---

## ⚙️ Konfiguracja

### 1. Utwórz pozycje menu na froncie witryny

1. Przejdź do **Menu → [Twoje menu redakcyjne / użytkownika] → Utwórz nową pozycję menu**.
2. Kliknij **Wybierz** obok pola *Typ pozycji menu* i rozwiń sekcję **Editor Article Lists**.
3. Wybierz odpowiedni widok:
   - **Twoje artykuły** (`Your Articles`) — dla autorów zarządzających własnymi tekstami.
   - **Nieopublikowane** (`Unpublished`) — dla redaktorów i wydawców przeglądających oczekujące artykuły.
4. Ustaw **Dostęp** na **Rejestrowany** (lub własną grupę Autorów/Redaktorów) i zapisz pozycję menu.

### 2. Skonfiguruj położenie przycisku powrotu (opcjonalnie)

1. Otwórz utworzoną pozycję menu **Twoje artykuły** lub **Nieopublikowane** w **Menu → [Twoje menu]** i przejdź na zakładkę **Ustawienia podglądu** (`Preview Settings`).
2. W polu **Położenie przycisku powrotu** wybierz miejsce, w którym przycisk powrotu ma być wyświetlany w widoku podglądu artykułu:
   - **Nad i pod artykułem** *(domyślnie)*
   - **Nad artykułem**
   - **Pod artykułem**
3. Zapisz pozycję menu.

---

## 📸 Zrzuty ekranu

### Widok listy „Twoje artykuły”
![Widok listy Twoje artykuły](docs/images/your-articles-list.png)
*Pozwala autorom sortować i przeglądać wszystkie własne artykuły w witrynie wraz z ikonami stanu: Opublikowany, Oczekujący, Nieopublikowany, Wygasły, Pobrany przez innego użytkownika oraz Pobrany przeze mnie.*

### Widok listy „Nieopublikowane”
![Widok listy Nieopublikowane](docs/images/unpublished-list.png)
*Pozwala redaktorom i wydawcom sortować oraz przeglądać wszystkie nieopublikowane szkice w witrynie. Artykuły już zatwierdzone do publikacji (stan Opublikowany), które są zaplanowane na przyszłą datę lub wygasły, nie są wyświetlane na tej liście.*

### Podgląd redakcyjny artykułu i karta szczegółów
![Podgląd redakcyjny artykułu](docs/images/article-preview.png)
*Podgląd nieopublikowanych lub zaplanowanych szkiców bezpośrednio na froncie witryny z pełną kartą Szczegółów redakcyjnych, polami dodatkowymi, łączami artykułu, tagami oraz przyciskami Edycji/Blokady.*

### Interaktywne podpowiedzi stanu i blokady edycji
![Interaktywne podpowiedzi stanu](docs/images/info-on-list.gif)
*Najechanie kursorem na ikonę stanu publikacji lub blokady wyświetla dokładne daty rozpoczęcia/zakończenia publikacji oraz szczegóły zablokowania artykułu.*

### Wybór typu pozycji menu
![Wybór typu pozycji menu](docs/images/admin-articles-editorial-lists.png)
*Lista typów pozycji menu z widokami **Artykuły - listy redakcyjne** udostępnianymi przez komponent **Editor Article Lists**.*

### Karta „Szczegóły” konfiguracji pozycji menu
![Karta Szczegóły pozycji menu](docs/images/admin-menu-item-details-type.png)
*Karta **Szczegóły** podczas konfiguracji pozycji menu **Artykuły zalogowanego użytkownika - lista**.*

### Ustawienia położenia przycisku powrotu
![Ustawienia położenia przycisku powrotu](docs/images/admin-menu-item-preview-settings.png)
*Wybór położenia przycisku powrotu (**Nad i pod artykułem**, **Nad artykułem** lub **Pod artykułem**) na karcie **Ustawienia podglądu** w opcjach pozycji menu.*

---

## 📁 Struktura repozytorium

```text

joomla-editorarticlelists/
├── admin/ — Pliki zaplecza komponentu
│   ├── language/ — Pliki językowe zaplecza (en-GB, pl-PL)
│   │   ├── en-GB/com_editorarticlelists.sys.ini — Angielskie etykiety typów pozycji menu i ustawień podglądu
│   │   ├── pl-PL/com_editorarticlelists.sys.ini — Polskie etykiety typów pozycji menu i ustawień podglądu
│   └── services/provider.php — Dostawca usług wstrzykiwania zależności (DI)
├── site/ — Pliki frontowe komponentu
│   ├── language/
│   │   ├── en-GB/com_editorarticlelists.ini — Angielskie tłumaczenia interfejsu frontowego
│   │   ├── pl-PL/com_editorarticlelists.ini — Polskie tłumaczenia interfejsu frontowego
│   ├── src/
│   │   ├── Controller/DisplayController.php — Główny kontroler widoków frontowych
│   │   ├── Service/Router.php — Router przyjaznych adresów URL (SEF)
│   │   ├── View/ — Klasy trzech widoków komponentu 
│   │   │       ├── Preview/HtmlView.php — Widok podglądu redakcyjnego artykułu
│   │   │       ├── Unpublished/HtmlView.php — Widok listy nieopublikowanych artykułów z całej witryny
│   │   │       ├── Yourarticles/HtmlView.php — Widok listy własnych artykułów zalogowanego autora
│   ├── tmpl/ — Szablony komponentu
│   │   ├── preview/
│   │   │       ├── default.php — Szablon widoku podglądu redakcyjnego
│   │   ├── unpublished/
│   │   │       ├── default.php — Szablon tabeli nieopublikowanych artykułów
│   │   │       ├── default.xml — Definicja typu pozycji menu dla widoku nieopublikowanych
│   │   ├── yourarticles/
│   │   │       ├── default.php — Szablon tabeli własnych artykułów autora
│   │   │       ├── default.xml — Definicja typu pozycji menu dla widoku własnych artykułów
├── docs/images/ — Zrzuty ekranu i obrazy do dokumentacji
├── editorarticlelists.xml — Główny manifest komponentu
├── LICENSE — Licencja GNU General Public License v2.0
├── README.md — Dokumentacja w języku angielskim
├── README.pl.md — Dokumentacja w języku polskim
├── script.php — Skrypt instalacyjny automatycznie sprzątający dawny pakiet v1.0.x i wtyczkę
└── update.xml — Manifest serwera aktualizacji Joomli

```
---

## Historia zmian (Changelog)

### v1.1.1 (Grudzień 2026)

- **Nowość:** Dodano skrypt instalacyjny (`script.php`) automatycznie odłączający komponent od dawnego pakietu `pkg_editorarticlelists` (`package_id = 0`) podczas aktualizacji lub instalacji.
- **Ulepszono:** Zapewniono automatyczne odinstalowanie przestarzałego dodatku treści `plg_content_editorarticlelists` oraz usunięcie pustego wpisu starego pakietu z bazy danych i manifestów przy migracji z `v1.0.x`.

### v1.1.0 (Grudzień 2026)

- **Zmieniono:** Przekształcono rozszerzenie z wieloelementowego pakietu (`pkg_editorarticlelists`) w lekki, samodzielny komponent (`com_editorarticlelists`) z wbudowaną obsługą przycisku powrotu.
- **Zmieniono:** Przeniesiono ustawienie **Położenie przycisku powrotu** (*Nad i pod artykułem*, *Nad artykułem*, *Pod artykułem*) bezpośrednio na zakładkę **Ustawienia podglądu** w opcjach każdej pozycji menu.
- **Usunięto:** Usunięto towarzyszący dodatek treści `plg_content_editorarticlelists`.

### v1.0.1 (Grudzień 2026)

- **Nowość:** Dodano dedykowany widok podglądu redakcyjnego na froncie (`preview`), umożliwiający autorom i redaktorom podgląd nieopublikowanych, zaplanowanych, wygasłych oraz nieprzypisanych do kategorii artykułów bez konieczności tworzenia ukrytych pozycji menu.
- **Nowość:** Dodano kartę **Szczegóły redakcyjne** w trybie podglądu, prezentującą status kategorii, poziom dostępu, etap przepływu pracy, autora, wszystkie daty cyklu życia artykułu, odsłony, status wyróżnienia, notatkę redakcyjną (`note`), pola dodatkowe, tagi oraz powiązane łącza.
- **Nowość:** Dodano wskaźnik blokady **Pobrany / Zablokowany** z dymkiem pokazującym nazwę redaktora oraz datę i godzinę pobrania artykułu.
- **Ulepszono:** Rozbudowano ikony stanu publikacji do 4 wyraźnych stanów (**Nieopublikowany**, **Oczekujący** z datą `publish_up`, **Opublikowany** oraz **Wygasły** z datą `publish_down`).
- **Ulepszono:** Wyrównano przycisk **Dostosuj** / **Zablokowany** estetycznie obok plakietek stanu pod tytułem artykułu.
- **Poprawiono:** Rozwiązano ostrzeżenie menedżera rozszerzeń w manifeście/metadanych dodatku treści (`plg_content_editorarticlelists`).

### v1.0.0

- Pierwsze wydanie pakietu `pkg_editorarticlelists` (`com_editorarticlelists` + `plg_content_editorarticlelists`).

---

## Licencja

Rozszerzenie udostępniane na licencji **GNU General Public License v2.0 lub nowszej** (`GPL-2.0-or-later`).
