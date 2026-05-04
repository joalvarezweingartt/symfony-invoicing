<?php

namespace App\Service;

use App\Entity\Invoice;

class PdfGenerator
{
    private string $outputDir;

    public function __construct(string $outputDir = '/tmp/invoices')
    {
        $this->outputDir = $outputDir;
        if (!is_dir($this->outputDir)) {
            mkdir($this->outputDir, 0755, true);
        }
    }

    public function generate(Invoice $invoice): string
    {
        $html = $this->buildHtml($invoice);
        $filename = sprintf('%s/invoice_%s.pdf', $this->outputDir, $invoice->getNumber());

        // Simple PDF generation using a basic approach
        // In production, use Dompdf or TCPDF
        $pdf = $this->simplePdf($html);
        file_put_contents($filename, $pdf);

        return $filename;
    }

    private function buildHtml(Invoice $invoice): string
    {
        $lines = '';
        foreach ($invoice->getLines() as $line) {
            $lines .= sprintf(
                '<tr><td>%s</td><td>%d</td><td>$%.2f</td><td>$%.2f</td></tr>',
                htmlspecialchars($line->getDescription()),
                $line->getQuantity(),
                $line->getUnitPrice(),
                $line->getTotal()
            );
        }

        return sprintf(
            '<html><body>
                <h1>Invoice %s</h1>
                <p><strong>Customer:</strong> %s</p>
                <p><strong>Date:</strong> %s</p>
                <p><strong>Status:</strong> %s</p>
                <table border="1" cellpadding="5" cellspacing="0" width="100%%">
                    <thead>
                        <tr><th>Description</th><th>Qty</th><th>Unit Price</th><th>Total</th></tr>
                    </thead>
                    <tbody>%s</tbody>
                </table>
                <h3>Total: $%.2f</h3>
            </body></html>',
            htmlspecialchars($invoice->getNumber()),
            htmlspecialchars($invoice->getCustomerName()),
            $invoice->getCreatedAt()->format('Y-m-d'),
            htmlspecialchars($invoice->getStatus()),
            $lines,
            $invoice->getTotal()
        );
    }

    private function simplePdf(string $html): string
    {
        // Basic PDF wrapper (for demonstration)
        // In production, use a proper library like Dompdf
        return sprintf(
            "%%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj\n3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 612 792]/Contents 4 0 R/Resources<</Font<</F1 5 0 R>>>>>>endobj\n4 0 obj<</Length 44>>stream\nBT /F1 12 Tf 50 750 Td (Invoice PDF) Tj ET\nendstream\nendobj\n5 0 obj<</Type/Font/Subtype/Type1/BaseFont/Helvetica>>endobj\nxref\n0 6\n0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \n0000000266 00000 n \n0000000360 00000 n \ntrailer<</Size 6/Root 1 0 R>>\nstartxref\n420\n%%%%EOF",
            $html
        );
    }
}
