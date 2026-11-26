<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2021 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

namespace DigitalPeak\Component\DPCalendar\Api\View\Bookings;

\defined('_JEXEC') or die;

use DigitalPeak\Component\DPCalendar\Api\Serializer\DPCalendar;
use Joomla\CMS\MVC\View\JsonApiView as BaseApiView;
use Joomla\Component\Fields\Administrator\Helper\FieldsHelper;

class JsonapiView extends BaseApiView
{
	protected $fieldsToRenderItem = [
		'id',
		'uid',
		'user_id',
		'email',
		'telephone',
		'country',
		'province',
		'city',
		'zip',
		'street',
		'number',
		'latitude',
		'longitude',
		'first_name',
		'name',
		'book_date',
		'options',
		'state',
		'transaction_id',
		'price',
		'currency',
		'invoice',
		'tax',
		'tax_rate',
		'coupon_id',
		'coupon_rate',
		'events_discount',
		'tickets_discount',
		'user_group_discount',
		'earlybird_discount',
		'payment_provider',
		'payment_provider_fee',
		'net_amount',
		'tax_amount',
		'gross_amount',
		'payment_fee',
		'tax_percent',
		'txn_type',
		'txn_currency',
		'payer_id',
		'payer_email',
		'tickets'
	];

	protected $fieldsToRenderList = [
		'id',
		'uid',
		'user_id',
		'email',
		'telephone',
		'country',
		'province',
		'city',
		'zip',
		'street',
		'number',
		'latitude',
		'longitude',
		'first_name',
		'name',
		'book_date',
		'options',
		'state',
		'transaction_id',
		'price',
		'currency',
		'invoice',
		'tax',
		'tax_rate',
		'coupon_id',
		'coupon_rate',
		'events_discount',
		'tickets_discount',
		'user_group_discount',
		'earlybird_discount',
		'payment_provider',
		'payment_provider_fee',
		'net_amount',
		'tax_amount',
		'gross_amount',
		'payment_fee',
		'tax_percent',
		'txn_type',
		'txn_currency',
		'payer_id',
		'payer_email'
	];

	protected $relationship = [
		'user',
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
		foreach (FieldsHelper::getFields('com_dpcalendar.booking') as $field) {
			$this->fieldsToRenderList[] = $field->id;
		}

		return parent::displayList($items);
	}

	public function displayItem($item = null)
	{
		foreach (FieldsHelper::getFields('com_dpcalendar.booking') as $field) {
			$this->fieldsToRenderItem[] = $field->name;
		}

		return parent::displayItem($item);
	}

	/**
	 * @param \stdClass|false $item
	 */
	protected function prepareItem($item)
	{
		if ($item === false) {
			return parent::prepareItem(new \stdClass());
		}

		foreach (FieldsHelper::getFields('com_dpcalendar.booking', $item, true) as $field) {
			$item->{$field->name} = $field->apivalue ?? $field->rawvalue;
		}

		return parent::prepareItem($item);
	}
}
