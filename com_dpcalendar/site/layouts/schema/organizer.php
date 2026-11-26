<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2020 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

\defined('_JEXEC') or die();

use DigitalPeak\Component\DPCalendar\Administrator\Helper\DPCalendarHelper;
use Joomla\CMS\Uri\Uri;

$authorName = $displayData['event']->created_by_alias ?: $displayData['event']->author;
$url        = DPCalendarHelper::getSafeUrl($displayData['event']->url) ?: Uri::getInstance()->toString();
?>
<div itemprop="organizer" itemscope itemtype="http://schema.org/Organization">
	<meta itemprop="name" content="<?php echo htmlspecialchars((string) ($authorName ?: ''), ENT_QUOTES, 'UTF-8'); ?>">
	<meta itemprop="url" content="<?php echo htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>">
</div>
