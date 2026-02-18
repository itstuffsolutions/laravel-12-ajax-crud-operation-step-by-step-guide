<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\LazyCollection;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       
        DB::disableQueryLog(); // Important for large imports
        DB::table('posts')->truncate();       
         
        LazyCollection::make(function () {

           $filePath  = public_path("uploads/posts.csv");

            if (!file_exists($filePath)) {
                $this->command->error("CSV file not found at: {$filePath}");
                return;
            }
             $handle = fopen($filePath, 'r');

            if ($handle === false) {
                $this->command->error("Unable to open CSV file.");
                return;
            }
        
        while (($line = fgetcsv($handle, 4096)) !== false) {
            $dataString = implode(", ", $line);
            $row = explode(',', $dataString);
            yield $row;
        }

        fclose($handle);
  
        })
        ->skip(1)
        ->chunk(100)
        ->each(function (LazyCollection $chunk) {
  
            $records = $chunk->map(function ($row) {
                          return [
                            'title'        => $row[1] ?? null,
                            'description'  => $row[2] ?? null,
                            'author'       => $row[3] ?? null,
                            'slug'         => $row[4] ?? null,
                            'status'       => $row[5] ?? 'draft',
                            'published_at' => $row[6] ?? null,
                            'created_at'   => now(),
                            'updated_at'   => now(),
                          ];
                      })->toArray();
            
            DB::table('posts')->insert($records);
  
        });
    }
}
