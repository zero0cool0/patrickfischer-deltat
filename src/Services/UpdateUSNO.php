<?php

namespace PatrickFischer\DeltaT\Services;

use Carbon\Carbon;
use Exception;
use Illuminate\Support\Collection;
use PatrickFischer\DeltaT\Time;
use Illuminate\Support\Str;

class UpdateUSNO
{
    public function run()
    {
        $input_data = [
            'measured' => [
                'url' => 'https://maia.usno.navy.mil/ser7/deltat.data',
                'line_processor' => 'line_processor_data',
                'name' => 'deltat.data',
                'skip' => 0,
                'suffix' => 'USNOMeasured',
            ],
            'predicted' => [
                'url' => 'https://maia.usno.navy.mil/ser7/deltat.preds',
                'line_processor' => 'line_processor_preds',
                'name' => 'deltat.preds',
                'skip' => 1,
                'suffix' => 'USNOPredicted',
            ],
            'historic' => [
                'url' => 'https://maia.usno.navy.mil/ser7/historic_deltat.data',
                'line_processor' => 'line_processor_historic',
                'name' => 'historic_deltat.data',
                'skip' => 2,
                'suffix' => 'USNOHistoric',
            ],
        ];

        foreach ($input_data as $key => $a) {
            $output_string = "";
            $first = true;

            $data = file_get_contents($a['url']);
            if (!$data) {
                throw new \Exception("GenerateDeltaT: Can't pull {$a['name']}");
            }
            $file_hash = "{$a['url']}: " . sha1($data) . "\n";
            $data = collect(preg_split("/\r\n|\n|\r/", $data))
                ->filter(function (string $line) {
                    return trim($line) != "";
                })
                ->skip($a['skip']);

            $first_line = $this->{$a['line_processor']}($data->first());
            $last_line = $this->{$a['line_processor']}($data->last());

            $data->sliding(2)->each(function ($group) use ($a, &$output_string, &$first) {
                $first_row = $this->{$a['line_processor']}($group->first());
                $second_row = $this->{$a['line_processor']}($group->last());

                if ($second_row[0] <= $first_row[0]) {
                    throw new Exception("Error in input data for rows " . implode('|', $first_row) . " & " . implode('|', $second_row));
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
                ->replace('__SUFFIX__', $a['suffix'])
                ->replace('return null; // __LOWER__',"return {$first_line[0]};")
                ->replace('return null; // __UPPER__',"return {$last_line[0]};")
                ->replace('return DeltaTLookupSource::USNOHistoric; // __SOURCE __', "return DeltaTLookupSource::{$a['suffix']};")
                ->replace('__FILE_HASH__', $file_hash)
                ;

            file_put_contents(__DIR__ . "/../DeltaT{$a['suffix']}.php", $s);
        }
    }

    private function line_processor_data(string $input): array
    {
        //  1973  2  1  43.4724
        $l1 = preg_split('/\s+/', trim($input));
        
        $mjd1 = Time::Mjd((int)$l1[0], (int)$l1[1], (int)$l1[2], 0, 0, 0);
        
        return [
            $mjd1,
            $l1[3],
            "{$l1[2]}.{$l1[1]}.{$l1[0]}"
        ];
    }

    private function line_processor_preds(string $input): array
    {
        // 59762.000	2022.50	69.29	-0.104	0.031
        $l1 = preg_split('/\s+/', trim($input));

        $mjd1 = (float)$l1[0];

        return [
            $mjd1,
            $l1[2],
            $l1[1]
        ];
    }


    private function line_processor_historic(string $input): array
    {
        // 1657.000     44       12        -4       41
        // 1657.500     43       15        -5       48
        $l1 = preg_split('/\s+/', trim($input));
        $year1 = (float)$l1[0];
        $year_int1 = (int)$year1;
        $fraction1 = $year1 - $year_int1;

        $mjd1 = Time::Mjd($year_int1, 1, 1, 0, 0, 0) + $fraction1 * 365;

        return [
            $mjd1,
            $l1[1],
            $year1
        ];
    }
}
