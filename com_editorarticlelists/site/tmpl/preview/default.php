<?php
/**
 * Default preview layout for the Unpublished and User Article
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
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\Helper\TagsHelper;
use Joomla\Component\Content\Site\Helper\RouteHelper;
use Joomla\Component\Fields\Administrator\Helper\FieldsHelper;
use Joomla\Registry\Registry;

$app  = Factory::getApplication();
$user = $app->getIdentity();
$db   = Factory::getContainer()->get('DatabaseDriver');

// Read article ID from request and originating list state from user session
$articleId = $app->getInput()->getInt('id', 0);
$savedId   = (int) $app->getUserState('com_editorarticlelists.return_article_id', 0);
$returnUrl = (string) $app->getUserState('com_editorarticlelists.return_url', '');
$menuTitle = trim((string) $app->getUserState('com_editorarticlelists.return_menu_title', ''));

// Validate internal return URL (fall back to site root if missing)
if ($articleId <= 0 || $articleId !== $savedId || $returnUrl === '' || !Uri::isInternal($returnUrl)) {
	$returnUrl = Uri::root();
	$menuTitle = '';
}

// Require logged-in user and valid article ID
if ($user->guest || $articleId <= 0) {
	throw new \RuntimeException(Text::_('JERROR_ALERTNOAUTHOR'), 403);
}

// Fetch article with author, category, access level, and workflow stage details
$query = $db->getQuery(true)
	->select('a.*, u.name AS author_name, uc.name AS editor_name, cat.title AS category_title, cat.published AS category_published, vl.title AS access_title, ws.title AS stage_title')
	->from($db->quoteName('#__content', 'a'))
	->join('LEFT', $db->quoteName('#__users', 'u'), $db->quoteName('a.created_by') . ' = ' . $db->quoteName('u.id'))
	->join('LEFT', $db->quoteName('#__users', 'uc'), $db->quoteName('a.checked_out') . ' = ' . $db->quoteName('uc.id'))
	->join('LEFT', $db->quoteName('#__categories', 'cat'), $db->quoteName('a.catid') . ' = ' . $db->quoteName('cat.id'))
	->join('LEFT', $db->quoteName('#__viewlevels', 'vl'), $db->quoteName('a.access') . ' = ' . $db->quoteName('vl.id'))
	->join('LEFT', $db->quoteName('#__workflow_associations', 'wa'), $db->quoteName('wa.item_id') . ' = ' . $db->quoteName('a.id') . ' AND ' . $db->quoteName('wa.extension') . ' = ' . $db->quote('com_content.article'))
	->join('LEFT', $db->quoteName('#__workflow_stages', 'ws'), $db->quoteName('ws.id') . ' = ' . $db->quoteName('wa.stage_id'))
	->where($db->quoteName('a.id') . ' = ' . (int) $articleId);

$db->setQuery($query);
$item = $db->loadObject();

if (!$item || (int) ($item->category_published ?? 0) !== 1) {
	throw new \RuntimeException(Text::_('COM_CONTENT_ERROR_ARTICLE_NOT_FOUND'), 404);
}

// Check scheduled publication start and finish dates
$currentDate       = Factory::getDate()->toSql();
$nullDate          = $db->getNullDate();
$isNotPublishedYet = !empty($item->publish_up) && $item->publish_up !== $nullDate && $item->publish_up > $currentDate;
$isExpired         = !empty($item->publish_down) && $item->publish_down !== $nullDate && $item->publish_down < $currentDate;
$isLivePublished   = ((int) $item->state === 1) && !$isNotPublishedYet && !$isExpired;

// Verify ACL: allow preview if live-published (and access level permitted) or if user has edit/state rights
$asset         = 'com_content.article.' . (int) $item->id;
$isOwnArticle  = ((int) $item->created_by === (int) $user->id);
$canEditGlobal = $user->authorise('core.edit', $asset);
$canEditState  = $user->authorise('core.edit.state', $asset);
$canEditOwn    = $user->authorise('core.edit.own', $asset) && $isOwnArticle;
$hasViewAccess = in_array((int) $item->access, $user->getAuthorisedViewLevels(), true);

if ((!$isLivePublished || !$hasViewAccess) && !$canEditGlobal && !$canEditState && !$canEditOwn) {
	throw new \RuntimeException(Text::_('COM_CONTENT_ERROR_ARTICLE_NOT_FOUND'), 404);
}

// Prepare full article text and trigger content plugins (e.g. shortcodes, galleries)
$item->text = ($item->fulltext !== null && trim($item->fulltext) !== '')
	? $item->introtext . "\n" . $item->fulltext
	: $item->introtext;
$item->slug   = $item->id . ':' . $item->alias;
// Merge global com_content params with article-level attribs (so urls_position etc. match native behavior)
$item->params = clone ComponentHelper::getParams('com_content');
if (!empty($item->attribs)) {
	$item->params->merge(new Registry($item->attribs));
}

$this->item   = $item;
$this->params = $item->params;


PluginHelper::importPlugin('content');
$app->triggerEvent('onContentPrepare', ['com_content.article', &$item, &$item->params, 0]);

// Load article tags using Joomla's native TagsHelper
$item->tags = new TagsHelper();
$item->tags->getItemTags('com_content.article', (int) $item->id);

// Load custom fields (com_fields) assigned to this article
$customFields = FieldsHelper::getFields('com_content.article', $item, true);

// Read return button position from plg_content_editorarticlelists settings
$pluginRecord   = PluginHelper::getPlugin('content', 'editorarticlelists');
$pluginParams   = new Registry($pluginRecord ? $pluginRecord->params : '');
$buttonPosition = $pluginParams->get('button_position', 'both');

// Load companion plugin language strings for identical return button label
$app->getLanguage()->load('plg_content_editorarticlelists', JPATH_ADMINISTRATOR);

$safeReturnUrl = htmlspecialchars($returnUrl, ENT_QUOTES, 'UTF-8');
$backLabel     = $menuTitle !== ''
	? htmlspecialchars(Text::sprintf('PLG_CONTENT_EDITORARTICLELISTS_BACK_TOOLTIP', $menuTitle), ENT_QUOTES, 'UTF-8')
	: htmlspecialchars(Text::_('PLG_CONTENT_EDITORARTICLELISTS_BACK_TOOLTIP_DEFAULT'), ENT_QUOTES, 'UTF-8');

$backButtonHtml = '<div class="com-editorarticlelists-back my-3">'
	. '<a href="' . $safeReturnUrl . '" class="btn btn-secondary btn-sm">'
	. '<span class="icon-arrow-left me-1" aria-hidden="true"></span>' . $backLabel
	. '</a>'
	. '</div>';

// Check if article can be edited (including ArticleGuard check) and whether it is checked out by another user
$guardItem         = clone $item;
$guardItem->params = new Registry(['access-edit' => ($canEditGlobal || $canEditOwn)]);
$app->triggerEvent('onContentBeforeDisplay', ['com_content.category', &$guardItem, &$guardItem->params, 0]);
$canEditAcl          = (bool) $guardItem->params->get('access-edit', false);
$isCheckedOutByOther = ((int) $item->checked_out > 0 && (int) $item->checked_out !== (int) $user->id);
$canEdit             = $canEditAcl && !$isCheckedOutByOther;

// Resolve com_content menu Itemid for the frontend edit form (excluding Home and view=form)
$defaultMenu       = $app->getMenu()->getDefault();
$homeMenuItemid    = $defaultMenu ? (int) $defaultMenu->id : 0;
$articleItemid     = 0;
$fallbackContentId = 0;

foreach ($app->getMenu()->getItems('component', 'com_content') as $mItem) {
	if ((int) $mItem->home === 1) {
		continue;
	}

	$mId   = (int) $mItem->id;
	$mView = $mItem->query['view'] ?? '';
	$qId   = (int) ($mItem->query['id'] ?? 0);

	if ($mView === 'form') {
		continue;
	}

	if (($mView === 'category' || $mView === 'categories') && $qId === (int) $item->catid && $articleItemid === 0) {
		$articleItemid = $mId;
	}

	if ($fallbackContentId === 0) {
		$fallbackContentId = $mId;
	}
}

if ($articleItemid === 0) {
	$rawArticleRoute = RouteHelper::getArticleRoute($item->slug, $item->catid, $item->language);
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

$currentPreviewUrl = Uri::getInstance()->toString();
$editUrl           = Route::_(
	'index.php?option=com_content&task=article.edit&a_id=' . (int) $item->id
	. ($articleItemid > 0 ? '&Itemid=' . $articleItemid : '')
	. '&return=' . rawurlencode(base64_encode($currentPreviewUrl))
);

// Append the article title to Joomla's Breadcrumbs pathway (and set browser page title)
$pathway = $app->getPathway();
$pathway->addItem($item->title);
$app->getDocument()->setTitle($item->title);
?>

<div class="com-editorarticlelists item-page">
	<?php if ($buttonPosition === 'top' || $buttonPosition === 'both') : ?>
		<?php echo $backButtonHtml; ?>
	<?php endif; ?>

	<div class="page-header mb-3">
	<?php // Display title and unpublished, notpublishedyet, expired information ?>
		<h1><?php echo htmlspecialchars($item->title, ENT_QUOTES, 'UTF-8'); ?></h1>

		<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-2">
			<div>
				<?php if ((int) $item->state === 0) : ?>
					<span class="badge bg-warning text-light"><?php echo Text::_('JUNPUBLISHED'); ?></span>
				<?php endif; ?>
				<?php if ($isNotPublishedYet) : ?>
					<span class="badge bg-warning text-light"><?php echo Text::_('JNOTPUBLISHEDYET'); ?></span>
				<?php endif; ?>
				<?php if ($isExpired) : ?>
					<span class="badge bg-warning text-light"><?php echo Text::_('JEXPIRED'); ?></span>
				<?php endif; ?>
			</div>

			<?php
			// Display "Edit"/"Checked out" button
			if ($canEdit) : ?>
				<div class="icons">
					<a href="<?php echo $editUrl; ?>" class="btn btn-sm btn-link text-decoration-none p-0">
						<span class="icon-edit me-1" aria-hidden="true"></span><?php echo Text::_('JGLOBAL_EDIT'); ?>
					</a>
				</div>
			<?php elseif ($canEditAcl && $isCheckedOutByOther) : ?>
				<?php
				$checkedOutBy   = $item->editor_name ?? '-';
				$checkedOutDate = (!empty($item->checked_out_time) && $item->checked_out_time !== $nullDate)
					? HTMLHelper::_('date', $item->checked_out_time, Text::_('DATE_FORMAT_LC5'))
					: '-';
				$lockTooltip = Text::sprintf('COM_EDITORARTICLELISTS_CHECKED_OUT_BY', $checkedOutBy, $checkedOutDate);
				?>
				<div class="icons">
					<span class="text-muted small" title="<?php echo htmlspecialchars($lockTooltip, ENT_QUOTES, 'UTF-8'); ?>" style="cursor: help;">
						<span class="icon-lock me-1" aria-hidden="true"></span><?php echo Text::_('JLIB_HTML_CHECKED_OUT'); ?>
					</span>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<?php
	// Decode urls with options
	$urls   = json_decode($item->urls ?? '');
	$params = $this->params;
	?>

	<?php
	// Display article urls if urls_position == 0
	if (!empty($urls) && ((!empty($urls->urls_position) && ($urls->urls_position == '0')) || ($params->get('urls_position') == '0' && empty($urls->urls_position)))
		|| (empty($urls->urls_position) && (!$params->get('urls_position')))) : ?>
		<?php include JPATH_SITE . '/components/com_content/tmpl/article/default_links.php'; ?>
	<?php endif; ?>

	<?php
	// Display article full or intro image
	$images = json_decode($item->images ?? '', true);
	if (!empty($images['image_fulltext'])) :
		echo LayoutHelper::render('joomla.content.full_image', $item);
	elseif (!empty($images['image_intro'])) :
		echo LayoutHelper::render('joomla.content.intro_image', $item);
	endif;
	?>

	<?php // Display article text ?>
	<div class="com-content-article__body">
		<?php echo $item->text; ?>
	</div>

	<?php
	// Display article tags
	if (!empty($item->tags->itemTags)) : ?>
		<?php echo LayoutHelper::render('joomla.content.tags', $item->tags->itemTags); ?>
	<?php endif; ?>

	<?php
	// Display article urls if urls_position == 1
	if (!empty($urls) && ((!empty($urls->urls_position) && ($urls->urls_position == '1')) || ($params->get('urls_position') == '1'))) : ?>
		<?php include JPATH_SITE . '/components/com_content/tmpl/article/default_links.php'; ?>
	<?php endif; ?>

	<?php
	// Prepare human-readable status and workflow flag for editorial metadata box
	$workflowEnabled = (bool) ComponentHelper::getParams('com_content')->get('workflow_enabled', 0);

	if ((int) $item->state === 0) {
		$statusLabel = Text::_('JUNPUBLISHED');
	} elseif ($isNotPublishedYet) {
		$statusLabel = Text::_('JNOTPUBLISHEDYET');
	} elseif ($isExpired) {
		$statusLabel = Text::_('JEXPIRED');
	} else {
		$statusLabel = Text::_('JPUBLISHED');
	}

	$authorDisplay = htmlspecialchars($item->author_name ?? '-', ENT_QUOTES, 'UTF-8');
	if (!empty($item->created_by_alias)) {
		$authorDisplay .= ' (' . htmlspecialchars($item->created_by_alias, ENT_QUOTES, 'UTF-8') . ')';
	}
	?>

	<?php // Display editorial metadata box ?>
	<div class="card mt-4 mb-3 border-secondary-subtle">
		<div class="card-header bg-light py-2 small fw-semibold text-muted">
			<span class="icon-info-circle me-1" aria-hidden="true"></span><?php echo Text::_('COM_EDITORARTICLELISTS_PREVIEW_DETAILS_HEADING'); ?>
		</div>
		<div class="card-body py-2 px-3 small">
			<div class="row g-2">
				<div class="col-md-6">
					<dl class="row mb-0">
						<dt class="col-5 text-muted"><?php echo Text::_('JGLOBAL_FIELD_ID_LABEL'); ?>:</dt>
						<dd class="col-7 mb-1"><?php echo (int) $item->id; ?></dd>

						<dt class="col-5 text-muted"><?php echo Text::_('JFIELD_ALIAS_LABEL'); ?>:</dt>
						<dd class="col-7 mb-1"><code><?php echo htmlspecialchars($item->alias, ENT_QUOTES, 'UTF-8'); ?></code></dd>

						<dt class="col-5 text-muted"><?php echo Text::_('JAUTHOR'); ?>:</dt>
						<dd class="col-7 mb-1"><?php echo $authorDisplay; ?></dd>

						<dt class="col-5 text-muted"><?php echo Text::_('JCATEGORY'); ?>:</dt>
						<dd class="col-7 mb-1"><?php echo htmlspecialchars($item->category_title ?? '-', ENT_QUOTES, 'UTF-8'); ?></dd>

						<dt class="col-5 text-muted"><?php echo Text::_('JSTATUS'); ?>:</dt>
						<dd class="col-7 mb-1"><?php echo htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8'); ?></dd>

						<?php if ($workflowEnabled && !empty($item->stage_title)) : ?>
							<dt class="col-5 text-muted"><?php echo Text::_('COM_EDITORARTICLELISTS_WORKFLOW_STAGE_TITLE'); ?>:</dt>
							<dd class="col-7 mb-1"><?php echo htmlspecialchars(Text::_($item->stage_title), ENT_QUOTES, 'UTF-8'); ?></dd>
						<?php endif; ?>

						<dt class="col-5 text-muted"><?php echo Text::_('JFEATURED'); ?>:</dt>
						<dd class="col-7 mb-1"><?php echo (int) $item->featured === 1 ? Text::_('JYES') : Text::_('JNO'); ?></dd>
					</dl>
				</div>

				<div class="col-md-6">
					<dl class="row mb-0">
						<dt class="col-5 text-muted"><?php echo Text::_('JGLOBAL_FIELD_CREATED_LABEL'); ?>:</dt>
						<dd class="col-7 mb-1"><?php echo HTMLHelper::_('date', $item->created, Text::_('DATE_FORMAT_LC5')); ?></dd>

						<dt class="col-5 text-muted"><?php echo Text::_('JGLOBAL_FIELD_MODIFIED_LABEL'); ?>:</dt>
						<dd class="col-7 mb-1">
							<?php echo (!empty($item->modified) && $item->modified !== $nullDate)
								? HTMLHelper::_('date', $item->modified, Text::_('DATE_FORMAT_LC5'))
								: '-'; ?>
						</dd>

						<dt class="col-5 text-muted"><?php echo Text::_('JGLOBAL_FIELD_PUBLISH_UP_LABEL'); ?>:</dt>
						<dd class="col-7 mb-1">
							<?php echo (!empty($item->publish_up) && $item->publish_up !== $nullDate)
								? HTMLHelper::_('date', $item->publish_up, Text::_('DATE_FORMAT_LC5'))
								: '-'; ?>
						</dd>

						<dt class="col-5 text-muted"><?php echo Text::_('JGLOBAL_FIELD_PUBLISH_DOWN_LABEL'); ?>:</dt>
						<dd class="col-7 mb-1">
							<?php echo (!empty($item->publish_down) && $item->publish_down !== $nullDate)
								? HTMLHelper::_('date', $item->publish_down, Text::_('DATE_FORMAT_LC5'))
								: '-'; ?>
						</dd>

						<dt class="col-5 text-muted"><?php echo Text::_('JGRID_HEADING_ACCESS'); ?>:</dt>
						<dd class="col-7 mb-1"><?php echo htmlspecialchars($item->access_title ?? '-', ENT_QUOTES, 'UTF-8'); ?></dd>

						<dt class="col-5 text-muted"><?php echo Text::_('JGRID_HEADING_LANGUAGE'); ?>:</dt>
						<dd class="col-7 mb-1"><?php echo $item->language === '*' ? Text::_('JALL') : htmlspecialchars($item->language, ENT_QUOTES, 'UTF-8'); ?></dd>

						<dt class="col-5 text-muted"><?php echo Text::_('JGLOBAL_HITS'); ?>:</dt>
						<dd class="col-7 mb-1"><?php echo (int) $item->hits; ?></dd>
					</dl>
				</div>
			</div>

			<?php
			// Display article custom fields
			if (!empty($customFields)) : ?>
				<hr class="my-2">
				<dl class="row mb-0">
					<?php foreach ($customFields as $field) : ?>
						<?php
						$fieldValue = isset($field->value) ? trim((string) $field->value) : '';
						if ($fieldValue === '') {
							continue;
						}
						?>
						<dt class="col-sm-3 col-5 text-muted"><?php echo htmlspecialchars(Text::_($field->label), ENT_QUOTES, 'UTF-8'); ?>:</dt>
						<dd class="col-sm-9 col-7 mb-1"><?php echo $fieldValue; ?></dd>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>

			<?php
			// Display article note
			if (trim((string) ($item->note ?? '')) !== '') : ?>
				<hr class="my-2">
				<dl class="row mb-0">
					<dt class="col-sm-3 col-5 text-muted"><?php echo Text::_('COM_EDITORARTICLELISTS_FIELD_NOTE'); ?>:</dt>
					<dd class="col-sm-9 col-7 mb-0"><?php echo nl2br(htmlspecialchars((string) $item->note, ENT_QUOTES, 'UTF-8')); ?></dd>
				</dl>
			<?php endif; ?>
		</div>
	</div>

	<?php if ($buttonPosition === 'bottom' || $buttonPosition === 'both') : ?>
		<?php echo $backButtonHtml; ?>
	<?php endif; ?>
</div>
