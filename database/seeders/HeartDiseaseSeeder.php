<?php

namespace Database\Seeders;

use App\Models\Patient;
use Illuminate\Database\Seeder;

class HeartDiseaseSeeder extends Seeder
{
    public function run(): void
    {
        $csvFile = database_path('data/heart.csv');

        if (!file_exists($csvFile)) {
            $this->command->error('Arquivo heart.csv nao encontrado em database/data/');
            return;
        }

        $handle = fopen($csvFile, 'r');

        $rows = [];
        while (($row = fgetcsv($handle)) !== false) {
            // Pular linhas com valores faltantes (?)
            if (in_array('?', $row)) {
                continue;
            }
            $rows[] = [
                'age' => (int) $row[0],
                'sex' => (int) $row[1],
                'cp' => (int) $row[2],
                'trestbps' => (int) $row[3],
                'chol' => (int) $row[4],
                'fbs' => (int) $row[5],
                'restecg' => (int) $row[6],
                'thalach' => (int) $row[7],
                'exang' => (int) $row[8],
                'oldpeak' => (float) $row[9],
                'slope' => (int) $row[10],
                'ca' => (int) $row[11],
                'thal' => (int) $row[12],
                'target' => (int) $row[13],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        fclose($handle);

        Patient::insert($rows);

        $this->command->info('Importados ' . count($rows) . ' registros do dataset Heart Disease.');
    }
}
