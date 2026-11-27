# Editor Article Lists (`pkg_editorarticlelists`) dla Joomla 4, 5 i 6

Lekki, natywny pakiet redakcyjny front-endu dla systemów **Joomla 4, 5 oraz 6**, udostępniający autorom, redaktorom i wydawcom dedykowane widoki pozycji menu do wygodnego zarządzania **własnymi artykułami** oraz **wszystkimi nieopublikowanymi artykułami** w całej witrynie — wraz z automatycznym przyciskiem „Powrót do listy” w podglądzie artykułu, weryfikacją uprawnień ACL/wtyczek na żywo oraz pełną obsługą Obiegów pracy (Joomla Workflows).

---

## 📦 Zawartość pakietu

Instalacja paczki `pkg_editorarticlelists.zip` automatycznie instaluje i konfiguruje dwa ściśle współpracujące rozszerzenia:

1. **`com_editorarticlelists` (Komponent front-endu)** — dostarcza dwa dedykowane typy pozycji menu:
   * **Twoje artykuły (`userarticles`)**: Wyświetla listę wszystkich aktywnych artykułów utworzonych przez aktualnie zalogowanego użytkownika (opublikowanych oraz nieopublikowanych — artykuły zarchiwizowane i przeniesione do kosza są pomijane).
   * **Nieopublikowane (`unpublished`)**: Wyświetla listę wszystkich nieopublikowanych artykułów (`state = 0`) z całego serwisu, ułatwiając redaktorom i wydawcom szybki przegląd, podgląd i publikację oczekujących szkiców.
2. **`plg_content_editorarticlelists` (Wtyczka treści)** — włączana automatycznie podczas instalacji pakietu:
   * Wyświetla przycisk Bootstrap **„Powrót do: `<Tytuł pozycji menu>`”** nad i/lub pod treścią artykułu otwartego z widoku komponentu *Editor Article Lists*.
   * Zachowuje dokładny numer strony paginacji, limit wyświetlanych pozycji oraz wybrane sortowanie kolumn po powrocie na listę.

---

## ✨ Najważniejsze funkcje

* **Przejrzyste tabele redakcyjne we front-endzie**: Responsywne tabele Bootstrap 5 z sortowaniem po kolumnach (Tytuł, Autor, Kategoria, Data modyfikacji/utworzenia, Etap Workflow, Stan publikacji) oraz stronicowaniem.
* **Inteligentna nawigacja powrotna (`DisplayController::preview`)**: Kliknięcie tytułu artykułu zapisuje dokładny adres URL źródłowej listy oraz tytuł pozycji menu w sesji użytkownika przed przekierowaniem na przyjazny adres SEF podglądu artykułu. Towarzysząca wtyczka treści wyświetla przycisk powrotu wyłącznie dla tego konkretnego artykułu i sesji.
* **Pełna integracja z ACL oraz wtyczką `ArticleGuard`**:
  * Respektuje natywne uprawnienia Joomli (`core.edit`, `core.edit.own`) oraz blokady pobrania do edycji (`checked_out`), wyświetlając dymki z nazwą redaktora i czasem zablokowania.
  * Wywołuje zdarzenie `onContentBeforeDisplay` (`com_content.category`), dzięki czemu dynamicznie współpracuje z zewnętrznymi wtyczkami ograniczającymi edycję, takimi jak **[System - ArticleGuard](https://extensions.joomla.org/extension/access-a-security/system-articleguard)— ukrywając link edycji i wyświetlając ikonę blokady, gdy edycja jest zabroniona.
* **Obsługa Obiegów pracy (Joomla Workflows)**: Automatycznie wykrywa, czy w komponentach artykułów włączono `workflow_enabled`, wyświetlając kolorowe etykiety etapów oraz sortowalną kolumnę *Etap*.
* **3-stopniowe wyznaczanie przyjaznych adresów SEF**: Automatycznie dobiera czyste adresy SEF zarówno dla podglądu, jak i formularza edycji we front-endzie (`task=article.edit`) w oparciu o pozycję menu kategorii artykułu, awaryjną pozycję `com_content` lub stronę główną.
* **Wielojęzyczność**: Pakiet zawiera kompletne pliki językowe dla języka **angielskiego (`en-GB`)** oraz **polskiego (`pl-PL`)**.

---

## 🚀 Instalacja

1. Pobierz najnowszą paczkę `pkg_editorarticlelists.zip` ze strony [GitHub Releases](https://github.com/JoomlaMediaGuard/joomla-editorarticlelists/releases/latest/download/pkg_editorarticlelists.zip).
2. W panelu administracyjnym Joomli przejdź do **System → Instalacje → Rozszerzenia**.
3. Wgraj i zainstaluj plik `pkg_editorarticlelists.zip`.
4. Komponent `com_editorarticlelists` oraz wtyczka `plg_content_editorarticlelists` zostaną zainstalowane automatycznie, a wtyczka przycisku powrotu zostanie od razu włączona.

---

## ⚙️ Konfiguracja i dobre praktyki

### 1. Utworzenie pozycji menu we front-endzie
1. Przejdź do **Menu → [Twoje menu redakcyjne / użytkownika] → Utwórz nową pozycję menu**.
2. Kliknij **Wybierz** przy polu *Typ pozycji menu* i rozwiń sekcję **Editor Article Lists**.
3. Wybierz odpowiedni widok:
   * **Twoje artykuły** — dla autorów zarządzających własnymi tekstami.
   * **Nieopublikowane** — dla redaktorów i wydawców sprawdzających oczekujące artykuły.
4. Ustaw **Dostęp** na **Rejestrowany** (lub własną grupę Autorów/Redaktorów) i zapisz.

### 2. Konfiguracja położenia przycisku powrotu (opcjonalnie)
1. Przejdź do **System → Zarządzanie → Dodatki** i otwórz dodatek **Artykuły - Przycisk powrotu Editor Article Lists** (`plg_content_editorarticlelists`).
2. W polu **Pozycja przycisku** wybierz miejsce wyświetlania przycisku w podglądzie artykułu:
   * **Nad i pod artykułem** *(domyślnie)*
   * **Nad artykułem**
   * **Pod artykułem**

### 3. Wskazówka: Konfiguracja ukrytej pozycji menu „Artykuły osierocone”
Gdy redaktor otwiera podgląd lub edycję artykułu, którego kategoria nie jest przypisana do żadnej pozycji menu (tzw. „artykuł osierocony”), Joomla potrzebuje kontekstu pozycji menu `com_content`, aby wygenerować czysty adres SEF zamiast otwierać artykuł wymieszany z modułami strony głównej.

* Komponent automatycznie przeszukuje opublikowane pozycje menu `com_content` według ustalonego priorytetu.
* Aby zapewnić czyste, przewidywalne adresy SEF oraz czytelny kontekst dla redaktora, utwórz dedykowaną ukrytą pozycję menu (np. **„Artykuły osierocone”**) w tym samym menu, w którym masz jedną lub dwie listy redakcyjne. Pozostaw wszystkie opcje pozycji jako domyślne z wyjątkiem poniższych:
  1. **Zakładka Szczegóły**:
     * **Typ pozycji menu**: *Artykuły → Lista artykułów w kategorii* (jedna kategoria)
     * **Wybierz kategorię**: Wybierz dowolną opublikowaną kategorię artykułów spośród istniejących albo utwórz nową, dedykowaną do tego celu.
  2. **Zakładka Opcje łącza**:
     * **Pokazuj w menu**: **Nie** *(ukrywa pozycję w menu na stronie frontowej, zachowując aktywny routing SEF)*.
  3. **Zakładka Opcje układu strony**:
     * **Nagłówek strony**: Wpisz np. `Artykuły osierocone`
     * **Pokaż nagłówek strony**: **Tak** *(opcjonalnie — wyświetla informacyjny nagłówek „Artykuły osierocone” nad podglądem artykułu)*.
  4. **Kolejność pozycji w menu**: 
     * Ustaw pozycję `Artykuły osierocone` jako kolejną - zaraz za listami redakcyjnymi
  5. **Moduł Ścieżka powrotu / Breadcrumbs (zalecane)**:
     * W konfiguracji modułu **Breadcrumbs** (*Treść → Moduły witryny → Ścieżka powrotu*) wyłącz przypisanie modułu do pozycji menu **„Artykuły osierocone”**, aby ścieżka nawigacji nie wyświetlała przypadkowej nazwy kategorii zastępczej i nie dezorientowała redaktora.

---

## 📁 Repository Structure

```text
joomla-editorarticlelists/
├── com_editorarticlelists/        # Frontend component source files
│   ├── admin/
│   ├── site/
│   └── editorarticlelists.xml
├── plg_content_editorarticlelists/ # Return button content plugin source files
│   ├── language/
│   ├── services/
│   ├── src/
│   └── editorarticlelists.xml
├── language/                      # Package language files (en-GB, pl-PL)
├── LICENSE                        # GNU General Public License v2.0
├── pkg_editorarticlelists.xml     # Main package manifest
├── README.md                      # English documentation
├── README.pl.md                   # Polish documentation
├── script.php                     # Package installer script (auto-enables plugin)
└── update.xml                     # Joomla Update System XML manifest
```

## 📋 Wymagania

* **Joomla**: 4.x, 5.x lub 6.x
* **PHP**: 8.1 lub nowszy
* **Baza danych**: MySQL 8.0+ / MariaDB 10.4+ / PostgreSQL 12+

---

## 📄 Licencja

Projekt jest udostępniany na licencji **GNU General Public License v2.0 lub późniejszej** — szczegóły znajdują się w pliku [LICENSE](https://github.com/JoomlaMediaGuard/joomla-editorarticlelists/blob/main/LICENSE).

Copyright (C) 2026 **Marek Gajdziński**. Wszelkie prawa zastrzeżone.
