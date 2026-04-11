<?php
declare(strict_types=1);

namespace AmazingPlugins\WCAF\Reports;

/**
 * PDF compliance report builder.
 *
 * In MVP this generates an HTML-based printable report.
 * A future version can integrate TCPDF or Dompdf for real PDF generation.
 */
class PDF_Builder
{
    public static function generate(array $results): string
    {
        return Report_Generator::generateHTMLReport($results);
    }
}
