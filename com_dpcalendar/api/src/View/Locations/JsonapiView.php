<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2021 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

namespace DigitalPeak\Component\DPCalendar\Api\View\Locations;

\defined('_JEXEC') or die;

use DigitalPeak\Component\DPCalendar\Administrator\Model\LocationModel;
use DigitalPeak\Component\DPCalendar\Api\Serializer\DPCalendar;
use Joomla\CMS\Event\Content\ContentPrepareEvent;
use Joomla\CMS\Factory;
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
		'description',
		'country',
		'province',
		'city',
		'zip',
		'street',
		'number',
		'rooms',
		'latitude',
		'longitude',
		'url',
		'color',
		'language',
		'state',
		'metakey',
		'metadesc',
		'metadata',
		'access',
		'alias',
		'publish_up',
		'publish_down',
		'created',
		'created_by',
		'created_by_alias',
		'modified',
		'modified_by'
	];

	protected $fieldsToRenderList = [
		'id',
		'typeAlias',
		'title',
		'description',
		'country',
		'province',
		'city',
		'zip',
		'street',
		'number',
		'rooms',
		'latitude',
		'longitude',
		'url',
		'color',
		'language',
		'state',
		'metakey',
		'metadesc',
		'metadata',
		'access',
		'alias',
		'publish_up',
		'publish_down',
		'created',
		'created_by',
		'created_by_alias',
		'modified',
		'modified_by'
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
		foreach (FieldsHelper::getFields('com_dpcalendar.location') as $field) {
			$this->fieldsToRenderList[] = $field->id;
		}

		return parent::displayList();
	}

	public function displayItem($item = null)
	{
		$this->relationship[] = 'modified_by';

		foreach (FieldsHelper::getFields('com_dpcalendar.location') as $field) {
			$this->fieldsToRenderItem[] = $field->name;
		}

		if ($item === null) {
			/** @var LocationModel $model */
			$model = $this->getModel();
			$item  = $model->getItem();
			if (!$item instanceof \stdClass || !$this->canView($item)) {
				throw new RouteNotFoundException('Item does not exist');
			}

			$item = $this->prepareItem($item);
		}

		return parent::displayItem($item);
	}

	/**
	 * Checks if the current user is allowed to see the given location, the same restrictions as on the list apply.
	 */
	private function canView(\stdClass $item): bool
	{
		$user = Factory::getApplication()->getIdentity();
		if (!$user) {
			return false;
		}

		// Editors and the author can see the location in any state
		if ($user->authorise('core.edit.state', 'com_dpcalendar') || $user->authorise('core.edit', 'com_dpcalendar')
			|| (!$user->guest && $item->created_by == $user->id)) {
			return true;
		}

		return (int)$item->state === 1;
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
		$this->getDispatcher()->dispatch('onContentPrepare', new ContentPrepareEvent('onContentPrepare', ['context' => 'com_dpcalendar.location', 'subject' => $item, 'params' => $item->params, 'page' => 0]));
		$item->description = $item->text;

		foreach (FieldsHelper::getFields('com_dpcalendar.location', $item, true) as $field) {
			$item->{$field->name} = $field->apivalue ?? $field->rawvalue;
		}

		return parent::prepareItem($item);
	}
}
