<?php
// Name: Ayitey Japhet | Student ID: 22459107 | Question 4
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date)
    {
    }

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: $count\n" . $this->stamp($this->date) . "\n";
    }

    final public function export(array $rows): string
    {
        $output = $rows === [] ? '' : $this->formatHeader(array_keys($rows[0]));
        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }
        return $output . $this->formatFooter(count($rows));
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(',', $row) . "\n";
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $divider = array_fill(0, count($columns), '---');
        return "# {$this->title}\n\n" . $this->formatRow($columns) . $this->formatRow($divider);
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . " |\n";
    }

    protected function formatFooter(int $count): string
    {
        // blank lines keep the footer outside the table
        return "\nRecords: $count\n\n" . $this->stamp($this->date) . "\n";
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir('output')) {
        mkdir('output');
    }
    $path = "output/$basename." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}
