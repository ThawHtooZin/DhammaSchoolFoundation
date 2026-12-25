<?php

namespace App\Console\Commands;

use App\Services\CountryLookup;
use Illuminate\Console\Command;
use RuntimeException;
use Throwable;

class ImportCountryDatabase extends Command
{
    protected $signature = 'traffic:import-countries {path : Local DB-IP Lite country CSV or CSV.gz}';

    protected $description = 'Build the local country lookup index from a DB-IP Lite CSV';

    public function handle(): int
    {
        $source = $this->argument('path');
        $destination = config('traffic.country_index');

        if (! is_file($source) || ! is_readable($source)) {
            $this->error('The input must be a readable local file.');

            return self::FAILURE;
        }

        $directory = dirname($destination);
        if (! is_dir($directory) && ! mkdir($directory, 0700, true) && ! is_dir($directory)) {
            $this->error('Could not create the index directory.');

            return self::FAILURE;
        }

        $temporary = tempnam($directory, 'countries-');
        if ($temporary === false) {
            $this->error('Could not create a temporary index.');

            return self::FAILURE;
        }

        $input = null;
        $output = null;
        try {
            $input = gzopen($source, 'rb');
            $output = fopen($temporary, 'wb');
            if ($input === false || $output === false) {
                throw new RuntimeException('Could not open the input or temporary index.');
            }

            $previousEnd = null;
            $count = 0;
            while (! gzeof($input)) {
                $line = gzgets($input, 65536);
                if ($line === false) {
                    if (! gzeof($input)) {
                        throw new RuntimeException('Could not read the input.');
                    }
                    break;
                }
                if (trim($line) === '') {
                    continue;
                }

                $row = str_getcsv($line, escape: '');
                $start = CountryLookup::addressKey($row[0] ?? '');
                $end = CountryLookup::addressKey($row[1] ?? '');
                $code = strtoupper(trim($row[2] ?? ''));
                $name = config('countries.'.$code, 'Unknown');

                if (count($row) !== 3 || $start === null || $end === null ||
                    $start[0] !== $end[0] || strcmp($start, $end) > 0 ||
                    ! preg_match('/^[A-Z]{2}$/D', $code) || $name === '' ||
                    strlen($name) > 64 || ($previousEnd !== null && strcmp($previousEnd, $start) >= 0)) {
                    throw new RuntimeException('Invalid, overlapping or unsorted country range at record '.($count + 1).'.');
                }

                $record = $start.substr($end, 1).$code.str_pad($name, 64, "\0");
                if (fwrite($output, $record) !== CountryLookup::RECORD_BYTES) {
                    throw new RuntimeException('Could not write the index.');
                }
                $previousEnd = $end;
                $count++;
            }

            if ($count === 0) {
                throw new RuntimeException('The input contains no country ranges.');
            }

            gzclose($input);
            $input = null;
            fclose($output);
            $output = null;
            if (! rename($temporary, $destination)) {
                throw new RuntimeException('Could not replace the country index.');
            }
            $this->info("Imported {$count} country ranges.");

            return self::SUCCESS;
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        } finally {
            if (is_resource($input)) {
                gzclose($input);
            }
            if (is_resource($output)) {
                fclose($output);
            }
            if (is_file($temporary)) {
                unlink($temporary);
            }
        }
    }
}
