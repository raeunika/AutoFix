<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Stichoza\GoogleTranslate\GoogleTranslate;

class TranslateLang extends Command
{
    protected $signature = 'translate:lang';
    protected $description = 'Auto-generate lang/en dari lang/id';

    public function handle()
    {
        $translator = new GoogleTranslate('en');
        $translator->setSource('id');

        $files = glob(lang_path('id/*.php'));

        $this->info('Jumlah file id ditemukan: ' . count($files));

        foreach ($files as $file) {
            $filename = basename($file);
            $this->info("Menerjemahkan {$filename}...");

            $isi = require $file;
            $hasil = [];

            foreach ($isi as $key => $teks) {
                try {
                    $hasil[$key] = $translator->translate($teks);
                    $this->line("  {$key} -> OK");
                } catch (\Exception $e) {
                    $hasil[$key] = $teks;
                    $this->error("  {$key} -> GAGAL, dipakai teks asli.");
                }

                usleep(300000);
            }

            $export = var_export($hasil, true);
            file_put_contents(
                lang_path("en/{$filename}"),
                "<?php\n\nreturn {$export};\n"
            );
        }

        $this->info('Selesai! Cek folder lang/en');
    }
}