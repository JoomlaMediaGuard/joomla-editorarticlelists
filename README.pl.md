# Editor Article Lists (`pkg_editorarticlelists`) dla Joomla 5 i 6

Pakiet rozszerzeń redakcyjnych na front witryny dla **Joomla 5 i 6**, umożliwiający autorom oraz redaktorom przeglądanie własnych artykułów i nieopublikowanych szkiców z całego serwisu w przejrzystych tabelach, sprawdzanie pełnych metadanych redakcyjnych w dedykowanym podglądzie przed publikacją oraz wygodny powrót do przefiltrowanej listy.

---

## Zawartość pakietu

Pakiet instalacyjny (`pkg_editorarticlelists.zip`) instaluje i aktualizuje jednocześnie dwa rozszerzenia:

1. **Komponent (`com_editorarticlelists`)** — udostępnia dwa widoki pozycji menu na froncie oraz dedykowany widok podglądu redakcyjnego:
   * **Nieopublikowane** — wyświetla nieopublikowane, oczekujące na publikację oraz wygasłe artykuły z całej witryny (lub wybranych kategorii) dla redaktorów i wydawców.
   * **Twoje artykuły** — wyświetla wszystkie artykuły utworzone przez aktualnie zalogowanego użytkownika niezależnie od ich statusu publikacji.
   * **Podgląd redakcyjny artykułu (`preview`)** — wbudowany widok podglądu na froncie witryny, który wyświetla dowolny artykuł (w tym nieopublikowane, oczekujące, wygasłe lub nieprzypisane do pozycji menu szkice) wraz z pełnymi metadanymi redakcyjnymi, polami dodatkowymi, tagami, łączami, statusem edycji/blokady oraz przyciskiem powrotu.
2. **Wtyczka treści (`plg_content_editorarticlelists`)** — automatycznie dodaje przycisk **Powrót do listy** po przejściu z listy redakcyjnej do artykułu i zachowuje aktywne filtry, wyszukiwanie, sortowanie oraz paginację.

---

## Najważniejsze funkcje

* **4 ikony statusu publikacji z dokładnymi datami** — wyraźnie rozróżniają:
  * **Nieopublikowany** (`state = 0`)
  * **Oczekujący na publikację** (`state = 1` z przyszłą datą `publish_up` wyświetlaną w dymku)
  * **Opublikowany** (`state = 1` aktualnie widoczny)
  * **Wygasły** (`state = 1` z przeszłą datą `publish_down` wyświetlaną w dymku)
* **Wbudowany podgląd redakcyjny** — otwiera nieopublikowane, oczekujące, wygasłe lub osierocone artykuły bezpośrednio z listy bez konieczności tworzenia ukrytych pozycji menu i bez błędów 404/403 dla autorów z uprawnieniem `core.edit.own`.
* **Karta szczegółów redakcyjnych** — prezentuje kategorię (wraz z ostrzeżeniem, gdy kategoria jest nieopublikowana), poziom dostępu, etap obiegu pracy (workflow), autora, daty utworzenia, modyfikacji, rozpoczęcia i zakończenia publikacji, liczbę odsłon, status wyróżnienia, notatkę redakcyjną (`note`), pola dodatkowe (Custom Fields), tagi oraz łącza artykułu (`URL A/B/C`).
* **Inteligentny przycisk edycji i wskaźnik blokady** — wyświetla link **Dostosuj** (`JGLOBAL_EDIT`), gdy użytkownik może edytować artykuł, lub ikonę kłódki **Zablokowane** z dymkiem informującym, kto i kiedy otworzył artykuł do edycji.
* **Filtrowanie, sortowanie i paginacja** — filtrowanie po statusie, kategorii, autorze i frazie wyszukiwania, sortowanie po kolumnach oraz pełne zachowanie stanu listy po powrocie z podglądu lub edycji.
* **Natywna architektura Joomla 5 i 6** — nowoczesne MVC Joomli, przestrzenie nazw PHP 8.1+, Bootstrap 5 oraz WebAssetManager.
* **Pełne wsparcie językowe** — zawiera kompletne pliki językowe dla języka polskiego (`pl-PL`) oraz angielskiego (`en-GB`).

---

## Wymagania

* **Joomla:** 5.x lub 6.x
* **PHP:** 8.1.0 lub nowszy
* **Baza danych:** MySQL 8.0.13+ / MariaDB 10.4+ / PostgreSQL 12.0+

---

## 🚀 Instalacja

1. Pobierz najnowszą paczkę `pkg_editorarticlelists.zip` ze strony [GitHub Releases](https://github.com/JoomlaMediaGuard/joomla-editorarticlelists/releases/latest/download/pkg_editorarticlelists.zip).
2. W panelu administracyjnym Joomli przejdź do **System → Instalacje → Rozszerzenia**.
3. Wgraj i zainstaluj plik `pkg_editorarticlelists.zip`.
4. Komponent `com_editorarticlelists` oraz wtyczka `plg_content_editorarticlelists` zostaną zainstalowane automatycznie, a wtyczka przycisku powrotu zostanie od razu włączona.

---

## ⚙️ Konfiguracja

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

---

## 📸 Zrzuty ekranu

### Widok listy „Twoje artykuły”
![Widok listy Twoje artykuły](docs/images/your-articles-list.png)
*Umożliwia autorom sortowanie oraz przeglądanie wszystkich własnych artykułów w serwisie wraz z ikonami stanu: Opublikowany, Oczekujący, Nieopublikowany, Wygasły, Zablokowany przez innego użytkownika oraz Zablokowany przeze mnie.*

### Widok listy „Nieopublikowane”
![Widok listy Nieopublikowane](docs/images/unpublished-list.png)
*Umożliwia redaktorom i wydawcom sortowanie oraz przeglądanie wszystkich nieopublikowanych artykułów w serwisie. Zestawienie nie obejmuje artykułów już zaakceptowanych do publikacji (status „Opublikowane”), ale oczekujących na wyznaczoną datę publikacji lub już wygasłych.*

### Podgląd redakcyjny artykułu i karta szczegółów
![Podgląd redakcyjny artykułu](docs/images/article-preview.png)
*Przeglądanie nieopublikowanych lub zaplanowanych szkiców bezpośrednio na froncie witryny wraz z kartą szczegółów redakcyjnych, polami dodatkowymi, łączami artykułu, tagami oraz statusem edycji/blokady.*

### Interaktywne dymki statusów i blokad
![Interaktywne dymki statusów](docs/images/info-on-list.gif)

*Najechanie kursorem na ikony publikacji oraz blokady wyświetla dokładne daty rozpoczęcia/zakończenia publikacji oraz szczegóły blokady edycji.*

### Ustawienia wtyczki przycisku powrotu
![Ustawienia wtyczki](docs/images/administration.png)
*Konfiguracja miejsca wyświetlania automatycznego przycisku „Powrót do listy” (nad, pod lub nad i pod artykułem) z wbudowanymi opisami pomocy.*

---

## 📁 Struktura repozytorium

```text
joomla-editorarticlelists/
├── com_editorarticlelists/                 # Pliki źródłowe komponentu
│   ├── admin/
│   │   ├── language/                       # Pliki językowe zaplecza (en-GB, pl-PL)
│   │   └── services/
│   │       └── provider.php                # Dostawca usług DI
│   ├── site/
│   │   ├── language/                       # Pliki językowe frontu (en-GB, pl-PL)
│   │   ├── src/
│   │   │   ├── Controller/
│   │   │   │   └── DisplayController.php   # Główny kontroler widoków frontu
│   │   │   ├── Service/
│   │   │   │   └── Router.php              # Router przyjaznych adresów SEF
│   │   │   └── View/
│   │   │       ├── Preview/
│   │   │       │   └── HtmlView.php        # Widok podglądu redakcyjnego artykułu
│   │   │       ├── Unpublished/
│   │   │       │   └── HtmlView.php        # Widok nieopublikowanych artykułów
│   │   │       └── Yourarticles/
│   │   │           └── HtmlView.php        # Widok artykułów zalogowanego autora
│   │   └── tmpl/
│   │       ├── preview/
│   │       │   └── default.php             # Szablon podglądu redakcyjnego artykułu
│   │       ├── unpublished/
│   │       │   ├── default.php             # Szablon tabeli nieopublikowanych artykułów
│   │       │   └── default.xml             # Definicja pozycji menu
│   │       └── yourarticles/
│   │           ├── default.php             # Szablon tabeli artykułów zalogowanego autora
│   │           └── default.xml             # Definicja pozycji menu
│   └── editorarticlelists.xml              # Manifest komponentu
├── plg_content_editorarticlelists/         # Pliki źródłowe wtyczki przycisku powrotu
│   ├── language/                           # Pliki językowe wtyczki (en-GB, pl-PL)
│   ├── services/
│   │   └── provider.php                    # Dostawca usług DI
│   ├── src/
│   │   └── Extension/
│   │       └── Editorarticlelists.php      # Klasa zdarzeń wtyczki treści
│   └── editorarticlelists.xml              # Manifest wtyczki
├── language/                               # Pliki językowe pakietu (en-GB, pl-PL)
├── packages/                               # Archiwa ZIP podrozszerzeń pakietu
│   ├── com_editorarticlelists.zip
│   └── plg_content_editorarticlelists.zip
├── LICENSE                                 # Licencja GNU General Public License v2.0
├── pkg_editorarticlelists.xml                # Główny manifest pakietu
├── README.md                               # Dokumentacja w języku angielskim
├── README.pl.md                            # Dokumentacja w języku polskim
├── script.php                              # Skrypt instalatora pakietu (automatycznie włącza wtyczkę)
└── update.xml                              # Manifest serwera aktualizacji Joomla
```

---

## Historia zmian (Changelog)

### v1.0.1 (Grudzień 2026)
* **Nowość:** Dodano dedykowany widok **podglądu redakcyjnego artykułu** (`preview`), umożliwiający autorom i redaktorom podgląd nieopublikowanych, oczekujących, wygasłych oraz nieprzypisanych do menu artykułów bez konieczności tworzenia ukrytych pozycji menu.
* **Nowość:** Dodano kartę **Szczegóły redakcyjne** w widoku podglądu prezentującą status kategorii, poziom dostępu, etap workflow, autora, komplet dat publikacji, odsłony, wyróżnienie, notatkę redakcyjną (`note`), pola dodatkowe, tagi oraz łącza artykułu.
* **Nowość:** Dodano wskaźnik blokady **Zablokowane** z dymkiem zawierającym imię i nazwisko blokującego użytkownika oraz datę blokady, gdy artykuł jest otwarty do edycji przez innego redaktora.
* **Ulepszenie:** Rozszerzono ikony stanu publikacji do 4 wyraźnych stanów (**Nieopublikowany**, **Oczekujący** z datą `publish_up`, **Opublikowany** oraz **Wygasły** z datą `publish_down`).
* **Ulepszenie:** Wyrównano przycisk **Dostosuj** / **Zablokowane** w jednej linii z etykietami stanu pod tytułem artykułu.
* **Poprawka:** Usunięto we wtyczce (`plg_content_editorarticlelists`) przyczynę wyświetlania ostrzeżenia na liście rozszerzeń na zapleczu Joomli.

### v1.0.0
* Pierwsze wydanie pakietu `pkg_editorarticlelists` (`com_editorarticlelists` + `plg_content_editorarticlelists`).

---

## Licencja

Rozszerzenie udostępniane na licencji **GNU General Public License v2.0 lub nowszej** (`GPL-2.0-or-later`).
