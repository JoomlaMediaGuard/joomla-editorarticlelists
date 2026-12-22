<?php
/**
 * Default layout for the Unpublished Articles view (unpublished)
 *
 * @package     Joomla.Site
 * @subpackage  com_editorarticlelists
 *
 * @copyright   Copyright (C) 2026 Marek Gajdziński. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Pagination\Pagination;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\Component\Content\Site\Helper\RouteHelper;
use Joomla\Registry\Registry;

// Initialize Joomla application and load core JS script (required for table sorting)
//// Inicjalizacja aplikacji Joomla i załadowanie rdzeniowego skryptu JS (wymaganego do sortowania tabeli)
$app = Factory::getApplication();
$app->getDocument()->getWebAssetManager()->useScript('core');

// Reset session state and capture active menu title for the "Back to list" button on article preview
//// Dane do linku powrotnego do listy (wyczyszczenie sesji i pobranie tytułu aktywnej pozycji menu dla wtyczki powrotu)
$app->setUserState('com_editorarticlelists.return_url', null);
$app->setUserState('com_editorarticlelists.return_article_id', 0);
$app->setUserState('com_editorarticlelists.return_menu_title', '');
$activeMenu      = $app->getMenu()->getActive();
$sourceMenuTitle = $activeMenu ? (string) $activeMenu->title : '';

// Get current user object and database driver
//// Pobranie obiektu zalogowanego użytkownika oraz sterownika bazy danych
$user = $app->getIdentity();
$db   = Factory::getContainer()->get('DatabaseDriver');

// Check if Joomla Workflows are enabled in com_content global configuration
//// Sprawdzenie, czy w konfiguracji com_content włączono Obiegi pracy (Workflow)
$workflowEnabled = (bool) ComponentHelper::getParams('com_content')->get('workflow_enabled', 0);

// Pre-escape frequently used language strings for safe HTML attribute output
//// Wstępne pobranie i zabezpieczenie (htmlspecialchars) stałych językowych używanych wielokrotnie w pętli
$langPublished   = htmlspecialchars(Text::_('JPUBLISHED'), ENT_QUOTES, 'UTF-8');
$langUnpublished = htmlspecialchars(Text::_('JUNPUBLISHED'), ENT_QUOTES, 'UTF-8');
$langEdit        = htmlspecialchars(Text::_('JGLOBAL_EDIT'), ENT_QUOTES, 'UTF-8');

// Initialize default list and pagination variables
//// Inicjalizacja domyślnych zmiennych listy oraz stronicowania
$myItems    = [];
$pagination = null;
$limitstart = 0;
$limit      = 10;

// Prepare link parameters for com_content article edit/preview according to priority:
// 1 - in its natural menu item (if assigned),
// 2 - in any published com_content menu item except Home (if the article has no dedicated menu item),
// 3 - clean link to the Home page (if the article has no menu item and no com_content items exist in any menu).
//// Przygotowanie linku do formularza edycji artykułu z com_content w/g priorytetu:
//// 1 - w jego naturalnej pozycji menu (jeśli ją posiada),
//// 2 - w dowolnej com_content z wyjątkiem Home (jeśli artykuł nie jest przypisany własnej pozycji menu),
//// 3 - czysty link na stronę główną (jeśli artykuł nie jest przypisany własnej pozycji menu i w żadnym menu nie ma ani jednej pozycji z com_content).
$returnLink        = base64_encode(Uri::getInstance()->toString());
$defaultMenu       = $app->getMenu()->getDefault();
$homeMenuItemid    = $defaultMenu ? (int) $defaultMenu->id : 0;
$catMenuMap        = [];
$fallbackContentId = 0;

// Current SQL date and null date for checking scheduled publish_up / publish_down windows
//// Bieżąca data SQL oraz data zerowa do sprawdzania zaplanowanych ram czasowych publikacji (publish_up / publish_down)
$currentSqlDate = Factory::getDate()->toSql();
$nullSqlDate    = $db->getNullDate();

foreach ($app->getMenu()->getItems('component', 'com_content') as $mItem) {
	// Skip the default Home menu item so articles do not open mixed with Home page modules
	//// Pomijamy domyślną pozycję strony głównej (Home), aby artykuły nie otwierały się wymieszane z modułami strony startowej
	if ((int) $mItem->home === 1) {
		continue;
	}

	$mId   = (int) $mItem->id;
	$mView = $mItem->query['view'] ?? '';
	$qId   = (int) ($mItem->query['id'] ?? 0);

	// Skip "Create Article" menu items (view=form) because their own redirect settings override the &return= parameter
	//// Pomijamy pozycje typu "Utwórz artykuł" (view=form), ponieważ ich własne ustawienia przekierowania nadpisują parametr &return=
	if ($mView === 'form') {
		continue;
	}

	// Map category-based menu items (category or categories) by category ID
	//// Mapujemy pozycje menu powiązane z kategorią (widok category lub categories) według ID kategorii
	if (($mView === 'category' || $mView === 'categories') && $qId > 0 && !isset($catMenuMap[$qId])) {
		$catMenuMap[$qId] = $mId;
	}

	// Store the first valid non-home com_content menu item as fallback for orphaned articles
	//// Zapamiętujemy pierwszą poprawną pozycję com_content (inną niż Home) jako wartość awaryjną dla artykułów osieroconych
	if ($fallbackContentId === 0) {
		$fallbackContentId = $mId;
	}
}

// Build clean current URI without pagination parameters (start/limitstart) for the form action attribute
//// Budowa czystego adresu bieżącej strony bez parametrów paginacji (start/limitstart) na potrzeby atrybutu action formularza
$currentUriObj = Uri::getInstance();
$currentUriObj->delVar('start');
$currentUriObj->delVar('limitstart');
$currentUri = $currentUriObj->toString();

// Load list data only for logged-in users
//// Pobierz dane listy wyłącznie dla zalogowanych użytkowników
if (!$user->guest) {
	// Read pagination offset (start) and items-per-page limit from request or user session state
	//// Odczytaj przesunięcie paginacji (start) oraz limit pozycji na stronę z żądania lub sesji użytkownika
	$limitstart = $app->getInput()->getInt('start', 0);
	$limit      = max(1, $app->getUserStateFromRequest('com_editorarticlelists.unpublished.limit', 'limit', 10, 'int'));

	// Sorting handling (with a whitelist of safe SQL columns)
	//// Obsługa sortowania (z białą listą bezpiecznych kolumn)
	$allowedOrders = ['a.title', 'u.name', 'cat.title', 'sort_date', 'a.state'];
	if ($workflowEnabled) {
		$allowedOrders[] = 's.title';
	}

	$listOrder = $app->getUserStateFromRequest('com_editorarticlelists.unpublished.filter_order', 'filter_order', 'sort_date', 'cmd');
	$listDirn  = strtoupper($app->getUserStateFromRequest('com_editorarticlelists.unpublished.filter_order_Dir', 'filter_order_Dir', 'DESC', 'word'));

	// Validate sort column and direction against allowed values
	//// Walidacja kolumny i kierunku sortowania pod kątem dozwolonych wartości
	if (!in_array($listOrder, $allowedOrders, true)) {
		$listOrder = 'sort_date';
	}
	if (!in_array($listDirn, ['ASC', 'DESC'], true)) {
		$listDirn = 'DESC';
	}

	// Count total number of unpublished articles (state = 0)
	//// Łączna liczba nieopublikowanych artykułów (state = 0)
	$countQuery = $db->getQuery(true)
		->select('COUNT(*)')
		->from($db->quoteName('#__content'))
		->where($db->quoteName('state') . ' = 0');
	$db->setQuery($countQuery);
	$totalItems = (int) $db->loadResult();

	// Reset pagination offset to page 1 if it exceeds the total item count
	//// Reset przesunięcia paginacji na pierwszą stronę, jeśli przekracza łączną liczbę artykułów
	if ($limitstart >= $totalItems) {
		$limitstart = 0;
	}

	// Main query fetching unpublished articles with author, checkout user, category, and effective sort date
	//// Zapytanie główne pobierające nieopublikowane artykuły wraz z danymi autora, osoby blokującej, kategorii i daty sortowania
	$query = $db->getQuery(true)
		->select('a.*, u.name AS author_name, c.name AS checked_out_name, cat.title AS category_title, cat.published AS category_published')
		->select("COALESCE(NULLIF(a.modified, '0000-00-00 00:00:00'), a.created) AS sort_date")
		->from($db->quoteName('#__content', 'a'))
		->join('LEFT', $db->quoteName('#__users', 'u'), $db->quoteName('a.created_by') . ' = ' . $db->quoteName('u.id'))
		->join('LEFT', $db->quoteName('#__categories', 'cat'), $db->quoteName('a.catid') . ' = ' . $db->quoteName('cat.id'))
		->join('LEFT', $db->quoteName('#__users', 'c'), $db->quoteName('a.checked_out') . ' = ' . $db->quoteName('c.id'))
		->where($db->quoteName('a.state') . ' = 0')
		->order($listOrder . ' ' . $listDirn . ', a.id DESC');

	// Join workflow tables to fetch current stage title and ID when Workflows are enabled
	//// Dołączenie tabel obiegu pracy (Workflow), aby pobrać nazwę i ID aktualnego etapu, gdy funkcja jest włączona
	if ($workflowEnabled) {
		$query->select('s.title AS stage_title, s.id AS stage_id')
			->join('LEFT', $db->quoteName('#__workflow_associations', 'wa'),
				$db->quoteName('wa.item_id') . ' = ' . $db->quoteName('a.id') . ' AND ' . $db->quoteName('wa.extension') . ' = ' . $db->quote('com_content.article'))
			->join('LEFT', $db->quoteName('#__workflow_stages', 's'), $db->quoteName('wa.stage_id') . ' = ' . $db->quoteName('s.id'));
	}

	// Execute paginated query and instantiate Joomla Pagination object
	//// Wykonanie zapytania ze stronicowaniem oraz utworzenie obiektu paginacji Joomli
	$db->setQuery($query, $limitstart, $limit);
	$myItems = $db->loadObjectList();

	$pagination = new Pagination($totalItems, $limitstart, $limit, '');
}
?>

<div class="com-editorarticlelists unpublished-list">
	<?php // Render page heading (H1) if enabled in menu item parameters ?>
	<?php //// Wyświetlenie nagłówka strony (H1), jeśli został włączony w parametrach pozycji menu ?>
	<?php if ($this->params->get('show_page_heading')) : ?>
		<div class="page-header mb-4">
			<h1><?php echo $this->escape($this->params->get('page_heading')); ?></h1>
		</div>
	<?php endif; ?>

	<?php // Check if user is logged in and whether any unpublished articles exist ?>
	<?php //// Sprawdzenie, czy użytkownik jest zalogowany oraz czy istnieją nieopublikowane artykuły ?>
	<?php if ($user->guest) : ?>
		<div class="alert alert-warning"><?php echo Text::_('JGLOBAL_YOU_MUST_LOGIN_FIRST'); ?></div>
	<?php elseif (empty($myItems)) : ?>
		<div class="alert alert-info"><?php echo Text::_('COM_EDITORARTICLELISTS_NO_UNPUBLISHED_ARTICLES'); ?></div>
	<?php else : ?>
		<form action="<?php echo htmlspecialchars($currentUri, ENT_QUOTES, 'UTF-8'); ?>" method="post" id="adminForm" name="adminForm">
			<div class="com-editorarticlelists__items">

				<?php // Top toolbar with items-per-page limit selector ?>
				<?php //// Górny pasek narzędziowy z polem wyboru liczby artykułów na stronę ?>
				<?php if ($pagination && $pagination->total > 0) : ?>
					<?php
						$totalPages  = ceil($pagination->total / $pagination->limit);
						$currentPage = floor($pagination->limitstart / $pagination->limit) + 1;
					?>
					<div class="filters-panel d-flex justify-content-end align-items-center gap-2 mb-3 small text-muted w-100">
						<label for="limit" class="m-0 text-nowrap"><?php echo Text::_('COM_EDITORARTICLELISTS_ITEMS_PER_PAGE'); ?></label>
						<div class="w-auto">
							<?php echo $pagination->getLimitBox(); ?>
						</div>
					</div>
				<?php endif; ?>

				<?php // Local styles for bold, clean sortable column header links ?>
				<?php //// Lokalne style CSS dla pogrubionych nagłówków kolumn sortowania ?>
				<style>
					.com-editorarticlelists__table thead th a {
						font-weight: 700;
						text-decoration: none;
						color: inherit;
					}
					.com-editorarticlelists__table thead th a:hover {
						text-decoration: underline;
					}
				</style>

				<?php // Articles table ?>
				<?php //// Tabela artykułów ?>
				<table class="table table-striped table-hover com-editorarticlelists__table">
					<thead class="border-bottom border-2">
						<tr class="fs-6">
							<th scope="col" class="list-title fw-bold border-top-0">
								<?php echo HTMLHelper::_('grid.sort', 'COM_EDITORARTICLELISTS_COL_TITLE', 'a.title', $listDirn, $listOrder); ?>
							</th>
							<th scope="col" class="list-author d-none d-sm-table-cell fw-bold border-top-0">
								<?php echo HTMLHelper::_('grid.sort', 'COM_EDITORARTICLELISTS_COL_AUTHOR', 'u.name', $listDirn, $listOrder); ?>
							</th>
							<th scope="col" class="list-category d-none d-md-table-cell fw-bold border-top-0">
								<?php echo HTMLHelper::_('grid.sort', 'COM_EDITORARTICLELISTS_COL_CATEGORY', 'cat.title', $listDirn, $listOrder); ?>
							</th>
							<th scope="col" class="list-date d-none d-lg-table-cell fw-bold border-top-0">
								<?php echo HTMLHelper::_('grid.sort', 'COM_EDITORARTICLELISTS_COL_MODIFIED', 'sort_date', $listDirn, $listOrder); ?>
							</th>
							<th scope="col" class="list-status text-end fw-bold border-top-0">
								<?php if ($workflowEnabled) : ?>
									<?php echo HTMLHelper::_('grid.sort', 'COM_EDITORARTICLELISTS_COL_STAGE', 's.title', $listDirn, $listOrder); ?> |
								<?php endif; ?>
								<?php echo HTMLHelper::_('grid.sort', 'COM_EDITORARTICLELISTS_COL_STATUS', 'a.state', $listDirn, $listOrder); ?>
							</th>
							<th scope="col" class="list-edit text-end fw-bold border-top-0" style="width: 5%;"><?php echo Text::_('COM_EDITORARTICLELISTS_COL_EDIT'); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($myItems as $item) : ?>
							<?php
							// Build article slug (id:alias) for Joomla router
							//// Linki — budowa identyfikatora slug (id:alias) dla routera Joomli
							$slug     = $item->id . ':' . $item->alias;

							// 1. "Edit" link to the frontend article edit form (resolve Itemid by priority)
							//// 1. Link "Edit" do formularza edycji artykułu (dobór Itemid według priorytetu)
							$articleItemid = $catMenuMap[(int) $item->catid] ?? 0;

							if ($articleItemid === 0) {
								$rawArticleRoute = RouteHelper::getArticleRoute($slug, $item->catid, $item->language);
								if (preg_match('/[?&]Itemid=(\d+)/', $rawArticleRoute, $matches)) {
									$detectedItemid = (int) end($matches);
									if ($detectedItemid > 0 && $detectedItemid !== $homeMenuItemid) {
										$articleItemid = $detectedItemid;
									}
								}
							}

							if ($articleItemid === 0 && $fallbackContentId > 0) {
								$articleItemid = $fallbackContentId;
							}

							$rawEditUrl = 'index.php?option=com_content&task=article.edit&a_id=' . (int) $item->id
								. ($articleItemid > 0 ? '&Itemid=' . $articleItemid : '')
								. '&return=' . $returnLink;
							$editLink   = Route::_($rawEditUrl);

							// 2. Article preview link (reuses the resolved $articleItemid; available if category is published and user has ACL rights)
							//// 2. Link do podglądu artykułu (wykorzystuje wyliczony $articleItemid; dostępny, gdy kategoria jest opublikowana i użytkownik ma uprawnienia ACL)
							$asset             = 'com_content.article.' . (int) $item->id;
							$isOwnArticle      = ((int) $item->created_by === (int) $user->id);
							$canEditGlobal     = $user->authorise('core.edit', $asset);
							$canEditState      = $user->authorise('core.edit.state', $asset);
							$canEditOwn        = $user->authorise('core.edit.own', $asset) && $isOwnArticle;
							$isCatPublished    = ((int) ($item->category_published ?? 1) === 1);
							$isNotPublishedYet = !empty($item->publish_up) && $item->publish_up !== $nullSqlDate && $item->publish_up > $currentSqlDate;
							$isExpired         = !empty($item->publish_down) && $item->publish_down !== $nullSqlDate && $item->publish_down < $currentSqlDate;
							$isLivePublished   = ((int) $item->state === 1) && !$isNotPublishedYet && !$isExpired;
							$canCorePreview    = $isLivePublished || $canEditGlobal || $canEditState;
							$canAuthorPreview  = !$canCorePreview && $canEditOwn;
							$isArticleViewable = $isCatPublished && ($canCorePreview || $canAuthorPreview);
							$noPreviewTooltip  = '';

							if (!$isCatPublished) {
								$noPreviewTooltip = Text::_('COM_EDITORARTICLELISTS_PREVIEW_UNPUBLISHED_CATEGORY');
							} elseif (!$canCorePreview && !$canAuthorPreview) {
								$noPreviewTooltip = Text::_('COM_EDITORARTICLELISTS_PREVIEW_NO_PERMISSION');
							}

							$link = '';

							if ($isArticleViewable) {
								// Unified editorial preview route under the active list menu item (/menu-alias/id-alias)
								//// Ujednolicony routing podglądu redakcyjnego pod aktywną pozycją menu listy (/alias-menu/id-alias)
								$currentMenuId = $activeMenu ? (int) $activeMenu->id : 0;
								$rawViewRoute  = 'index.php?option=com_editorarticlelists&view=preview&id=' . $slug
									. ($currentMenuId > 0 ? '&Itemid=' . $currentMenuId : '');

								$sefTargetUrl = Route::_($rawViewRoute, false);
								$link         = Uri::base(true) . '/index.php?option=com_editorarticlelists&task=display.preview'
									. '&id=' . (int) $item->id
									. '&target=' . rawurlencode(base64_encode($sefTargetUrl))
									. '&return=' . rawurlencode($returnLink)
									. '&menu_title=' . rawurlencode(base64_encode($sourceMenuTitle));
							}

							// Check Joomla ACL permissions and consult System - ArticleGuard plugin via onContentBeforeDisplay
							//// Uprawnienia ACL Joomli oraz konsultacja z wtyczką System - ArticleGuard przez zdarzenie onContentBeforeDisplay
							$baseCanEdit   = $canEditGlobal || $canEditOwn;

							// Select tooltip text for the red cross icon when editing is not permitted
							//// Wybór treści dymka przy czerwonej ikonie krzyżyka, gdy edycja jest zablokowana
							if (!$isOwnArticle && !$canEditGlobal && $user->authorise('core.edit.own', $asset)) {
								$noEditTooltip = Text::_('COM_EDITORARTICLELISTS_EDIT_OTHER_AUTHOR');
							} else {
								$noEditTooltip = Text::_('COM_EDITORARTICLELISTS_EDIT_LOCKED');
							}

							$item->slug   = $slug;
							$item->text   = '';
							$item->params = new Registry(['access-edit' => $baseCanEdit]);

							$app->triggerEvent('onContentBeforeDisplay', ['com_content.category', &$item, &$item->params, 0]);
							$canEdit = (bool) $item->params->get('access-edit', false);

							// Check if article is checked out (locked) by another user
							//// Sprawdzenie, czy artykuł jest zablokowany (pobrany do edycji) przez innego użytkownika
							$isCheckedOut = ($item->checked_out && $item->checked_out != $user->id);

							// Publication status icon and tooltip title with exact scheduled/expiration date
							//// Ikona stanu publikacji oraz tytuł dymka z dokładną datą rozpoczęcia lub wygaśnięcia publikacji
							if ((int) $item->state === 0) {
								$stateIcon  = '<span class="icon-unpublish text-secondary" aria-hidden="true"></span>';
								$stateTitle = $langUnpublished;
							} elseif ($isNotPublishedYet) {
								$publishUpFormatted = HTMLHelper::_('date', $item->publish_up, Text::_('DATE_FORMAT_LC5'));
								$stateIcon          = '<span class="icon-pending text-warning" aria-hidden="true"></span>';
								$stateTitle         = htmlspecialchars(Text::sprintf('COM_EDITORARTICLELISTS_STATUS_PENDING_UNTIL', $publishUpFormatted), ENT_QUOTES, 'UTF-8');
							} elseif ($isExpired) {
								$publishDownFormatted = HTMLHelper::_('date', $item->publish_down, Text::_('DATE_FORMAT_LC5'));
								$stateIcon            = '<span class="icon-expired text-secondary" aria-hidden="true"></span>';
								$stateTitle           = htmlspecialchars(Text::sprintf('COM_EDITORARTICLELISTS_STATUS_EXPIRED_ON', $publishDownFormatted), ENT_QUOTES, 'UTF-8');
							} else {
								$stateIcon  = '<span class="icon-publish text-success" aria-hidden="true"></span>';
								$stateTitle = $langPublished;
							}

							// Workflow stage name and Bootstrap badge color class
							//// Etykieta etapu Workflow oraz klasa koloru badge'a Bootstrap
							$stageName       = '';
							$stageBadgeClass = 'bg-secondary text-white';

							if ($workflowEnabled) {
								$stageName = !empty($item->stage_title) ? Text::_($item->stage_title) : Text::_('JNONE');
								$stageBadgeClass = match ((int) ($item->stage_id ?? 0)) {
									1       => 'bg-secondary text-white',
									2       => 'bg-info text-white',
									3       => 'bg-warning text-white',
									4       => 'bg-success text-white',
									default => 'bg-light text-dark border',
								};
							}
							?>

							<tr class="cat-list-row">
								<?php // Article title linked to preview (if category is published and user can preview), otherwise plain text with tooltip ?>
								<?php //// Tytuł artykułu podlinkowany do podglądu (jeśli kategoria jest opublikowana i użytkownik ma uprawnienia), inaczej zwykły tekst z dymkiem ?>
								<th scope="row" class="list-title">
									<?php if ($link !== '') : ?>
										<a href="<?php echo $link; ?>">
											<?php echo htmlspecialchars($item->title, ENT_QUOTES, 'UTF-8'); ?>
										</a>
									<?php else : ?>
										<span class="text-muted" title="<?php echo htmlspecialchars($noPreviewTooltip, ENT_QUOTES, 'UTF-8'); ?>" style="cursor: help;">
											<?php echo htmlspecialchars($item->title, ENT_QUOTES, 'UTF-8'); ?>
										</span>
									<?php endif; ?>
								</th>

								<?php // Author name (hidden on extra-small screens) ?>
								<?php //// Nazwa autora (ukryta na najmniejszych ekranach) ?>
								<td class="list-author d-none d-sm-table-cell align-middle small text-muted">
									<?php echo htmlspecialchars($item->author_name ?? '-', ENT_QUOTES, 'UTF-8'); ?>
								</td>

								<?php // Category badge (hidden on small screens) ?>
								<?php //// Etykieta kategorii (ukryta na małych ekranach) ?>
								<td class="list-category d-none d-md-table-cell align-middle">
									<span class="badge bg-light text-dark border">
										<?php echo htmlspecialchars($item->category_title ?? '-', ENT_QUOTES, 'UTF-8'); ?>
									</span>
								</td>

								<?php // Effective date: modified date if set, otherwise created date ?>
								<?php //// Data wyświetlania: modyfikacji jeśli istnieje, w przeciwnym razie utworzenia ?>
								<td class="list-date d-none d-lg-table-cell align-middle small text-muted text-nowrap">
									<?php
									$displayDate = (!empty($item->modified) && $item->modified !== '0000-00-00 00:00:00')
										? $item->modified
										: $item->created;
									echo HTMLHelper::_('date', $displayDate, Text::_('DATE_FORMAT_LC4'));
									?>
								</td>

								<?php // Workflow stage badge (if enabled) and publication status icon ?>
								<?php //// Etykieta etapu Workflow (jeśli włączony) oraz ikona stanu publikacji ?>
								<td class="list-status text-end align-middle">
									<?php if ($workflowEnabled && !empty($item->stage_title)) : ?>
										<span class="badge <?php echo $stageBadgeClass; ?> me-2" title="<?php echo htmlspecialchars(Text::_('COM_EDITORARTICLELISTS_WORKFLOW_STAGE_TITLE'), ENT_QUOTES, 'UTF-8'); ?>">
											<?php echo htmlspecialchars($stageName, ENT_QUOTES, 'UTF-8'); ?>
										</span>
									<?php endif; ?>

									<span title="<?php echo $stateTitle; ?>" style="cursor: help;">
										<?php echo $stateIcon; ?>
									</span>
								</td>

								<?php // Edit action column: handles edit permission, checked-out lock, and no-access indicator ?>
								<?php //// Kolumna akcji edycji: uprawnienia edycji, blokada checked_out oraz ikona braku dostępu ?>
								<td class="list-edit text-end align-middle text-nowrap">
									<?php if ($canEdit) : ?>
										<?php if ((int) $item->checked_out > 0) : ?>
											<?php
											// Checked-out user name, lock timestamp, and tooltip text
											//// Nazwa blokującego użytkownika, czas blokady oraz treść dymka
											$checkoutUser = $item->checked_out_name
												? htmlspecialchars($item->checked_out_name, ENT_QUOTES, 'UTF-8')
												: htmlspecialchars(Text::_('COM_EDITORARTICLELISTS_OTHER_USER'), ENT_QUOTES, 'UTF-8');
											$checkoutTime = HTMLHelper::_('date', $item->checked_out_time, Text::_('DATE_FORMAT_LC4'));
											$tooltip      = htmlspecialchars(Text::sprintf('COM_EDITORARTICLELISTS_CHECKED_OUT_BY', $checkoutUser, $checkoutTime), ENT_QUOTES, 'UTF-8');
											?>
											<?php if ((int) $item->checked_out === (int) $user->id) : ?>
												<?php // Checked out by current user: allow resuming edit with padlock icon ?>
												<?php //// Pobrane przez bieżącego użytkownika: pozwól dokończyć edycję z ikoną kłódki ?>
												<a href="<?php echo $editLink; ?>" title="<?php echo $langEdit; ?>" class="btn btn-sm btn-link text-decoration-none p-0">
													<span class="icon-lock me-1" title="<?php echo $tooltip; ?>" aria-hidden="true"></span><?php echo $langEdit; ?>
												</a>
											<?php else : ?>
												<?php // Checked out by another user: show red lock icon without edit link ?>
												<?php //// Zablokowane przez innego użytkownika: czerwona kłódka bez linku edycji ?>
												<span class="d-inline-block text-danger" title="<?php echo $tooltip; ?>" style="cursor: not-allowed;">
													<span class="icon-lock" aria-hidden="true"></span>
												</span>
											<?php endif; ?>
										<?php else : ?>
											<?php // Unlocked and editable: render standard Edit link ?>
											<?php //// Odblokowane i edytowalne: standardowy link Edytuj ?>
											<a href="<?php echo $editLink; ?>" title="<?php echo $langEdit; ?>" class="btn btn-sm btn-link text-decoration-none p-0">
												<?php echo $langEdit; ?>
											</a>
										<?php endif; ?>
									<?php else : ?>
										<?php // Editing forbidden by ACL or plugin (e.g., ArticleGuard): red cross icon with tooltip ?>
										<?php //// Edycja zabroniona przez ACL lub wtyczkę (np. ArticleGuard): czerwony krzyżyk z dymkiem ?>
										<span title="<?php echo htmlspecialchars($noEditTooltip, ENT_QUOTES, 'UTF-8'); ?>" style="cursor: not-allowed; color: #cc0000;" aria-hidden="true">
											<i class="fa-solid fa-circle-xmark"></i>
										</span>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>

				<?php // BOTTOM BAR: Pagination navigation and page counter ?>
				<?php //// DOLNY PASEK: Nawigacja stronicowania i licznik stron ?>
				<?php if ($pagination && $pagination->pagesTotal > 1) : ?>
					<div class="com-editorarticlelists__navigation w-100 mt-4">
						<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
							<div class="com-editorarticlelists__pagination">
								<nav aria-label="<?php echo htmlspecialchars(Text::_('JLIB_HTML_PAGINATION'), ENT_QUOTES, 'UTF-8'); ?>">
									<ul class="pagination pagination-sm m-0">
										<?php
										// Prepare clean base URL without existing offset parameters for pagination links
										//// Przygotuj bazowy adres URL bez dotychczasowych parametrów offsetu dla linków paginacji
										$basePagUrl = Uri::getInstance();
										$basePagUrl->delVar('start');
										$basePagUrl->delVar('limitstart');

										// First page (<<) and Previous page (<) buttons
										//// Przycisk: Pierwsza strona (<<) i Poprzednia strona (<)
										if ($currentPage > 1) {
											$basePagUrl->setVar('start', 0);
											echo '<li class="page-item"><a class="page-link" href="' . htmlspecialchars($basePagUrl->toString(), ENT_QUOTES, 'UTF-8') . '" aria-label="' . htmlspecialchars(Text::_('JLIB_HTML_START'), ENT_QUOTES, 'UTF-8') . '" title="' . htmlspecialchars(Text::_('JLIB_HTML_START'), ENT_QUOTES, 'UTF-8') . '">&laquo;</a></li>';

											$basePagUrl->setVar('start', ($currentPage - 2) * $limit);
											echo '<li class="page-item"><a class="page-link" href="' . htmlspecialchars($basePagUrl->toString(), ENT_QUOTES, 'UTF-8') . '" aria-label="' . htmlspecialchars(Text::_('JPREV'), ENT_QUOTES, 'UTF-8') . '" title="' . htmlspecialchars(Text::_('JPREV'), ENT_QUOTES, 'UTF-8') . '">&lsaquo;</a></li>';
										} else {
											echo '<li class="page-item disabled"><span class="page-link">&laquo;</span></li>';
											echo '<li class="page-item disabled"><span class="page-link">&lsaquo;</span></li>';
										}

										// Page numbers
										//// Numery stron
										for ($p = 1; $p <= $totalPages; $p++) {
											$basePagUrl->setVar('start', ($p - 1) * $limit);
											if ($p == $currentPage) {
												echo '<li class="page-item active"><span class="page-link">' . $p . '</span></li>';
											} else {
												echo '<li class="page-item"><a class="page-link" href="' . htmlspecialchars($basePagUrl->toString(), ENT_QUOTES, 'UTF-8') . '">' . $p . '</a></li>';
											}
										}

										// Next page (>) and Last page (>>) buttons
										//// Przycisk: Następna strona (>) i Ostatnia strona (>>)
										if ($currentPage < $totalPages) {
											$basePagUrl->setVar('start', $currentPage * $limit);
											echo '<li class="page-item"><a class="page-link" href="' . htmlspecialchars($basePagUrl->toString(), ENT_QUOTES, 'UTF-8') . '" aria-label="' . htmlspecialchars(Text::_('JNEXT'), ENT_QUOTES, 'UTF-8') . '" title="' . htmlspecialchars(Text::_('JNEXT'), ENT_QUOTES, 'UTF-8') . '">&rsaquo;</a></li>';

											$basePagUrl->setVar('start', ($totalPages - 1) * $limit);
											echo '<li class="page-item"><a class="page-link" href="' . htmlspecialchars($basePagUrl->toString(), ENT_QUOTES, 'UTF-8') . '" aria-label="' . htmlspecialchars(Text::_('JLIB_HTML_END'), ENT_QUOTES, 'UTF-8') . '" title="' . htmlspecialchars(Text::_('JLIB_HTML_END'), ENT_QUOTES, 'UTF-8') . '">&raquo;</a></li>';
										} else {
											echo '<li class="page-item disabled"><span class="page-link">&rsaquo;</span></li>';
											echo '<li class="page-item disabled"><span class="page-link">&raquo;</span></li>';
										}
										?>
									</ul>

								</nav>
							</div>
							<div class="com-editorarticlelists__counter small text-muted">
								<?php echo Text::sprintf('JLIB_HTML_PAGE_CURRENT_OF_TOTAL', $currentPage, $totalPages); ?>
							</div>
						</div>
					</div>
				<?php endif; ?>

				<?php // Hidden form fields required by Joomla table ordering and pagination reset ?>
				<?php //// Ukryte pola formularza wymagane przez skrypt sortowania tabeli oraz reset paginacji ?>
				<input type="hidden" name="filter_order" value="<?php echo $this->escape($listOrder); ?>" />
				<input type="hidden" name="filter_order_Dir" value="<?php echo $this->escape($listDirn); ?>" />
				<input type="hidden" name="limitstart" value="0" />
				<input type="hidden" name="start" value="0" />
				<?php echo HTMLHelper::_('form.token'); ?>
			</div>
		</form>
	<?php endif; ?>
</div>
