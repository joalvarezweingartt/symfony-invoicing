<?php

namespace App\Tests\Service;

use App\Entity\Invoice;
use App\Entity\InvoiceLine;
use App\Service\PdfGenerator;
use PHPUnit\Framework\TestCase;

class PdfGeneratorTest extends TestCase
{
    public function testGenerateReturnsFilePath(): void
    {
        $generator = new PdfGenerator('/tmp/test_invoices');
        $invoice = $this->createTestInvoice();

        $path = $generator->generate($invoice);

        $this->assertStringContainsString('invoice_INV-001.pdf', $path);
        $this->assertFileExists($path);

        unlink($path);
        rmdir(dirname($path));
    }

    public function testOutputDirIsCreated(): void
    {
        $dir = '/tmp/test_invoices_new';
        $generator = new PdfGenerator($dir);

        $this->assertDirectoryExists($dir);

        rmdir($dir);
    }

    private function createTestInvoice(): Invoice
    {
        $invoice = new Invoice();
        $invoice->setNumber('INV-001');
        $invoice->setCustomerName('Acme Corp');
        $invoice->setStatus('draft');

        $line = new InvoiceLine();
        $line->setDescription('Consulting services');
        $line->setQuantity(10);
        $line->setUnitPrice(100);
        $invoice->addLine($line);

        return $invoice;
    }
}
