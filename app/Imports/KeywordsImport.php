<?php

namespace App\Imports;

use App\Models\Keyword;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class KeywordsImport implements ToCollection, WithHeadingRow
{
    public int $imported = 0;

    public function headingRow(): int
    {
        return 4; // judul kolom ada di baris 4
    }

    public function collection(Collection $rows)
    {
        $data = [];

        foreach ($rows as $row) {
            // Baris TOTAL dan Catatan tidak punya keyword, otomatis dilewati
            if (empty($row['keyword'])) {
                continue;
            }

            // Buang tanda kutip "..." dan kurung [...] dari match type
            $key = mb_strtolower(trim($row['keyword'], " \t\n\r\0\x0B\"[]"));

            if ($key === '') {
                continue;
            }

            if (!isset($data[$key])) {
                $data[$key] = ['impr' => 0, 'clicks' => 0, 'cost' => 0.0, 'match' => []];
            }

            $data[$key]['impr']   += (int) ($row['impr'] ?? 0);
            $data[$key]['clicks'] += (int) ($row['clicks'] ?? 0);
            $data[$key]['cost']   += (float) ($row['cost'] ?? 0);

            if (!empty($row['match_type'])) {
                $data[$key]['match'][$row['match_type']] = true;
            }
        }

        foreach ($data as $key => $d) {
            $model = Keyword::firstOrNew(['keyword' => $key]);

            $model->fill([
                'search_volume' => $d['impr'],
                'competition'   => mb_substr(implode(', ', array_keys($d['match'])), 0, 100) ?: null,
                'cpc'           => $d['clicks'] > 0 ? round($d['cost'] / $d['clicks'], 2) : 0,
            ]);

            if (!$model->exists) {
                $model->status = 'baru';
            }

            $model->save();
            $this->imported++;
        }
    }
}