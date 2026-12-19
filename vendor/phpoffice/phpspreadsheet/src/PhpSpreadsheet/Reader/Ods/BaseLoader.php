<?php

namespace WPFactory\WCSM\Vendor\PhpOffice\PhpSpreadsheet\Reader\Ods;

use DOMElement;
use WPFactory\WCSM\Vendor\PhpOffice\PhpSpreadsheet\Spreadsheet;

abstract class BaseLoader
{
    protected Spreadsheet $spreadsheet;

    protected string $tableNs;

    public function __construct(Spreadsheet $spreadsheet, string $tableNs)
    {
        $this->spreadsheet = $spreadsheet;
        $this->tableNs = $tableNs;
    }

    abstract public function read(DOMElement $workbookData): void;
}
