<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2021 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

namespace DigitalPeak\Component\DPCalendar\Api\View\Events;

\defined('_JEXEC') or die;

use DigitalPeak\Component\DPCalendar\Administrator\Model\EventModel;
use DigitalPeak\Component\DPCalendar\Api\Serializer\DPCalendar;
use Joomla\CMS\Event\Content\ContentPrepareEvent;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\CMS\Router\Exception\RouteNotFoundException;
use Joomla\Component\Fields\Administrator\Helper\FieldsHelper;

class JsonapiView extends BaseApiView
{
	protected $fieldsToRenderItem = [
		'id',
		'typeAlias',
		'title',
		'calid',
		'start_date',
		'end_date',
		'rrule',
		'exdates',
		'description',
		'capacity',
		'tags',
		'language',
		'state',
		'calendar',
		'images',
		'location_ids',
		'host_ids',
		'metakey',
		'metadesc',
		'metadata',
		'access',
		'featured',
		'alias',
		'note',
		'publish_up',
		'publish_down',
		'created',
		'created_by',
		'created_by_alias',
		'modified',
		'modified_by',
		'hits',
		'version',
		'featured_up',
		'featured_down'
	];

	protected $fieldsToRenderList = [
		'id',
		'typeAlias',
		'title',
		'calid',
		'start_date',
		'end_date',
		'rrule',
		'exdates',
		'description',
		'capacity',
		'tags',
		'language',
		'state',
		'calendar',
		'images',
		'location_ids',
		'host_ids',
		'metakey',
		'metadesc',
		'metadata',
		'access',
		'featured',
		'alias',
		'note',
		'publish_up',
		'publish_down',
		'created',
		'created_by',
		'created_by_alias',
		'modified',
		'modified_by',
		'hits',
		'version',
		'featured_up',
		'featured_down'
	];

	protected $relationship = [
		'calendar',
		'created_by',
		'tags',
	];

	public function __construct($config = [])
	{
		if (\array_key_exists('contentType', $config)) {
			$this->serializer = new DPCalendar($config['contentType']);
		}

		parent::__construct($config);
	}

	public function displayList(?array $items = null)
	{
		foreach (FieldsHelper::getFields('com_dpcalendar.event') as $field) {
			$this->fieldsToRenderList[] = $field->id;
		}

		return parent::displayList($items);
	}

	public function displayItem($item = null)
	{
		$this->relationship[] = 'modified_by';

		foreach (FieldsHelper::getFields('com_dpcalendar.event') as $field) {
			$this->fieldsToRenderItem[] = $field->name;
		}

		if ($item === null) {
			/** @var EventModel $model */
			$model = $this->getModel();
			$item  = $model->getItem();
			if (!$item instanceof \stdClass || !$this->canView($item)) {
				throw new RouteNotFoundException('Item does not exist');
			}

			$item = $this->prepareItem($this->redact($item));
		}

		return parent::displayItem($item);
	}

	/**
	 * Checks if the current user is allowed to see the given event, the same restrictions as on the list apply.
	 */
	private function canView(\stdClass $item): bool
	{
		$user = Factory::getApplication()->getIdentity();
		if (!$user || !\in_array((int)$item->access, $user->getAuthorisedViewLevels())) {
			return false;
		}

		// Editors and the author can see the event in any state
		if ($user->authorise('core.edit.state', 'com_dpcalendar') || $user->authorise('core.edit', 'com_dpcalendar')
			|| (!$user->guest && $item->created_by == $user->id)) {
			return true;
		}

		if (!\in_array((int)$item->state, [1, 3], true)) {
			return false;
		}

		$now = Factory::getDate()->toSql();
		if (!empty($item->publish_up) && $item->publish_up > $now) {
			return false;
		}

		return empty($item->publish_down) || $item->publish_down >= $now;
	}

	/**
	 * Hides the content of the event when the user has no access to it, the same as on the list.
	 */
	private function redact(\stdClass $item): \stdClass
	{
		$user = Factory::getApplication()->getIdentity();
		if (!$user || $user->authorise('core.admin', 'com_dpcalendar') || \in_array($item->access_content, $user->getAuthorisedViewLevels())
			// Special access content flag, where only the logged in user can see the content of his own event
			|| ($item->access_content == -1 && $item->created_by == $user->id)) {
			return $item;
		}

		$item->title               = Text::_('COM_DPCALENDAR_EVENT_BUSY');
		$item->location_ids        = null;
		$item->rooms               = [];
		$item->url                 = '';
		$item->description         = '';
		$item->images              = null;
		$item->schedule            = [];
		$item->prices              = null;
		$item->capacity            = 0;
		$item->capacity_used       = 0;
		$item->booking_information = '';
		$item->booking_options     = null;

		return $item;
	}

	/**
	 * @param \stdClass|false $item
	 */
	protected function prepareItem($item)
	{
		if ($item === false) {
			return parent::prepareItem(new \stdClass());
		}

		PluginHelper::importPlugin('content');
		PluginHelper::importPlugin('dpcalendar');

		$item->text = $item->description;
		$this->getDispatcher()->dispatch('onContentPrepare', new ContentPrepareEvent('onContentPrepare', ['context' => 'com_dpcalendar.event', 'subject' => $item, 'params' => $item->params, 'page' => 0]));
		$item->description = $item->text;

		foreach (FieldsHelper::getFields('com_dpcalendar.event', $item, true) as $field) {
			$item->{$field->name} = $field->apivalue ?? $field->rawvalue;
		}

		$item->tags ??= [];
		if (!empty($item->tags->tags)) {
			$tagsIds   = explode(',', (string)$item->tags->tags);
			$tagsNames = $item->tagsHelper->getTagNames($tagsIds);

			$item->tags = array_combine($tagsIds, $tagsNames);
		}

		$item->location_ids = empty($item->location_ids) ? [] : (\is_string($item->location_ids) ? explode(',', $item->location_ids) : $item->location_ids);

		return parent::prepareItem($item);
	}
}
