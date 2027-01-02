<?php

namespace PatrickFischer\DeltaT\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Carbon\Carbon;

class UpdateIERS
{

    public function run()
    {
        $url = 'https://maia.usno.navy.mil/ser7/ser7.dat';

        $output_string = "";
        $first = true;

        $data = file_get_contents($url);
        if (!$data) {
            throw new \Exception("GenerateDeltaT: Can't pull {$url}");
        }
        $file_hash = "{$url}: " . sha1($data) . "\n";
        $data = collect(preg_split("/\r\n|\n|\r/", $data))
            ->map(function (string $line) {
                return trim($line);
            })->filter(function (string $line) {
                return trim($line) != "";
            })->filter(function (string $line) {
                return preg_match('/\d{4}\s+\d{1,2}\s+\d{1,2}  \d{5}/', $line);
            });

        $first_line = $this->line_processor($data->first());
        $last_line = $this->line_processor($data->last());

        $data->sliding(2)->each(function (Collection $group) use (&$first, &$output_string) {
            $first_row = $this->line_processor($group->first());
            $second_row = $this->line_processor($group->last());

            if ($second_row[0] <= $first_row[0]) {
                throw new \Exception("Error in input data for rows " . implode('|', $first_row) . " & " . implode('|', $second_row));
            }
            $if = "else if";
            if ($first) {
                $if = "if";
                $first = false;
            }
            $output_string .=
                "        {$if} (\$mjd >= {$first_row[0]} && \$mjd < {$second_row[0]}) { // {$first_row[2]}\n"
                . "          return {$first_row[1]};\n"
                . "        }\n";
        });

        $s = Str::of(file_get_contents(__DIR__ . '/../../resources/DeltaTClassTemplate.php'))
            ->replace('        // __DATA__', $output_string)
            ->replace('__GENERATED_TIMESTAMP__', Carbon::now()->toIso8601String())
            ->replace('__SUFFIX__', 'IERSBulltainA')
            ->replace('return null; // __LOWER__', "return {$first_line[0]};")
            ->replace('return null; // __UPPER__', "return {$last_line[0]};")
            ->replace('return DeltaTLookupSource::USNOHistoric; // __SOURCE __', "return DeltaTLookupSource::IERSBulltainA;")
            ->replace('__FILE_HASH__', $file_hash)
            ;

        file_put_contents(__DIR__ . "/../DeltaTIERSBulltainA.php", $s);
    }

    private function line_processor(string $input): array
    {
        // 2027  1  1  61406       0.0698      0.3653     -0.12579
        $l = preg_split('/\s+/', trim($input));

        // Delta-T = (TT-TAI) + (TAI-UTC) - DUT1

        return [
            $l[3],
            37.0 + 32.184 - (float)$l[6],
            "{$l[2]}.{$l[1]}.{$l[0]}: $l[6]"
        ];
    }
}
