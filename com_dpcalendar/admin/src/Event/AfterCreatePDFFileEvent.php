<?php
/**
 * @package   DPCalendar
 * @copyright Copyright (C) 2026 Digital Peak GmbH. <https://www.digital-peak.com>
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL
 */

namespace DigitalPeak\Component\DPCalendar\Administrator\Event;

\defined('_JEXEC') or die();

use Dompdf\Dompdf;

/**
 * Fired after a PDF got written to a file.
 *
 * Event name: onDPCalendarAfterCreatePDFFile
 */
class AfterCreatePDFFileEvent extends DPCalendarEvent
{
	protected array $legacyArgumentsOrder = ['pdf', 'fileName', 'item'];

	protected function onSetPdf(Dompdf $value): Dompdf
	{
		return $value;
	}

	protected function onSetFileName(string $value): string
	{
		return $value;
	}

	protected function onSetItem(?\stdClass $value): ?\stdClass
	{
		return $value;
	}

	/**
	 * The PDF.
	 */
	public function getPdf(): Dompdf
	{
		return $this->arguments['pdf'];
	}

	/**
	 * The file name.
	 */
	public function getFileName(): string
	{
		return $this->arguments['fileName'];
	}

	/**
	 * The item the PDF belongs to.
	 */
	public function getItem(): ?\stdClass
	{
		return $this->arguments['item'];
	}
}
