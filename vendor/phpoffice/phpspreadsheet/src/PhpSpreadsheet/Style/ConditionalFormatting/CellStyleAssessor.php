<?php

namespace WPFactory\WCSM\Vendor\PhpOffice\PhpSpreadsheet\Style\ConditionalFormatting;

use WPFactory\WCSM\Vendor\PhpOffice\PhpSpreadsheet\Cell\Cell;
use WPFactory\WCSM\Vendor\PhpOffice\PhpSpreadsheet\Style\Conditional;
use WPFactory\WCSM\Vendor\PhpOffice\PhpSpreadsheet\Style\Style;

class CellStyleAssessor
{
    protected CellMatcher $cellMatcher;

    protected StyleMerger $styleMerger;

    public function __construct(Cell $cell, string $conditionalRange)
    {
        $this->cellMatcher = new CellMatcher($cell, $conditionalRange);
        $this->styleMerger = new StyleMerger($cell->getStyle());
    }

    /**
     * @param Conditional[] $conditionalStyles
     */
    public function matchConditions(array $conditionalStyles = []): Style
    {
        foreach ($conditionalStyles as $conditional) {
            if ($this->cellMatcher->evaluateConditional($conditional) === true) {
                // Merging the conditional style into the base style goes in here
                $this->styleMerger->mergeStyle($conditional->getStyle());
                if ($conditional->getStopIfTrue() === true) {
                    break;
                }
            }
        }

        return $this->styleMerger->getStyle();
    }
}
