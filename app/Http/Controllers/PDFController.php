<?php

namespace App\Http\Controllers;
;
use Shuchkin\SimpleXLSX;
use Illuminate\Http\Request;
use Smalot\PdfParser\Parser;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use SebastianBergmann\GlobalState\Exception;

class PDFController extends Controller
{
    public function index()
    {
        $files = File::files(public_path('data-file/may'));
        $file_name='/data-file/may';
        // $file_name='Certificate';
        $pdfs = array_filter($files, function ($file) {
            return $file->getExtension() === 'pdf';
        });

        return view('pdf-grid', ['pdfs' => $pdfs,'file_name'=>$file_name]);
    }
     // Export the names and dates of the PDFs as database CSV not match to a CSV file
     public function Export() {
         $parser = new Parser();
         $csvFilePath = public_path('pdf_names.csv');
         $csvFile = fopen($csvFilePath, 'w');
         $files = File::files(public_path('data-file/may'));
         $Excel_files = public_path('data-file/FILE_C.xlsx');
        //  dd($Excel_files);
         $pdfs = array_filter($files, function ($file) {
             return $file->getExtension() === 'pdf';
         });
          // Parse the Excel file
          $xlsx = SimpleXLSX::parse($Excel_files);
          if (!$xlsx) {
              throw new Exception(SimpleXLSX::parseError());
          }
          // Process the Excel file, e.g., read rows
          $rows = $xlsx->rows();
         foreach ($pdfs as $pdf) {
            foreach ($rows as $row) {
                if($pdf->getFilename() == $row[4]){
                    continue;
                }
                else{
                     $pdfText = $parser->parseFile($pdf->getPathname())->getText();
                     preg_match("/Bornbarch 2 · 22848 Norderstedt (.*)\n/", $pdfText, $nameMatches);
                     $name_a = $nameMatches[1] ?? 'Unknown';
                     $name= iconv('UTF-8', 'windows-1252', $name_a);
                     preg_match_all("/\d{1,2}\. [A-Za-zäöüß]+ \d{4}/", $pdfText, $dateMatches);
                     $date = end($dateMatches[0]) ?? 'Unknown Date';
                     $fileName = $pdf->getFilename();
                     $client_number  =$row[1];           // Write the name, date, and file name to the CSV
                     fputcsv($csvFile, [$name, $date, $fileName,$client_number]);
                   }
         }
        }
         fclose($csvFile);
         return Response::download($csvFilePath, '27-missing-file-pdf_names.csv')->deleteFileAfterSend(true);
     }
     // Export the names and dates of the PDFs as database CSV match to a CSV file
     public function ExportMatch() {
        $parser = new Parser();
        $csvFilePath = public_path('pdf_names.csv');
        $csvFile = fopen($csvFilePath, 'w');
        $files = File::files(public_path('data-file/may'));
        $Excel_files = public_path('data-file/FILE_C.xlsx');
       //  dd($Excel_files);
        $pdfs = array_filter($files, function ($file) {
            return $file->getExtension() === 'pdf';
        });
         // Parse the Excel file
         $xlsx = SimpleXLSX::parse($Excel_files);
         if (!$xlsx) {
             throw new Exception(SimpleXLSX::parseError());
         }
         // Process the Excel file, e.g., read rows
         $rows = $xlsx->rows();
        foreach ($pdfs as $pdf) {
           foreach ($rows as $row) {
               if($pdf->getFilename() == $row[4]){
                $pdfText = $parser->parseFile($pdf->getPathname())->getText();
                preg_match("/Bornbarch 2 · 22848 Norderstedt (.*)\n/", $pdfText, $nameMatches);
                $name_a = $nameMatches[1] ?? 'Unknown';
                $name= iconv('UTF-8', 'windows-1252', $name_a);
                preg_match_all("/\d{1,2}\. [A-Za-zäöüß]+ \d{4}/", $pdfText, $dateMatches);
                $date = end($dateMatches[0]) ?? 'Unknown Date';
                $fileName = $pdf->getFilename();
                $client_number  =$row[1];           // Write the name, date, and file name to the CSV
                fputcsv($csvFile, [$name, $date, $fileName,$client_number]);
               }
               else{
                    // $pdfText = $parser->parseFile($pdf->getPathname())->getText();
                    // preg_match("/Bornbarch 2 · 22848 Norderstedt (.*)\n/", $pdfText, $nameMatches);
                    // $name_a = $nameMatches[1] ?? 'Unknown';
                    // $name= iconv('UTF-8', 'windows-1252', $name_a);
                    // preg_match_all("/\d{1,2}\. [A-Za-zäöüß]+ \d{4}/", $pdfText, $dateMatches);
                    // $date = end($dateMatches[0]) ?? 'Unknown Date';
                    // $fileName = $pdf->getFilename();
                    // $client_number  =$row[1];           // Write the name, date, and file name to the CSV
                    // fputcsv($csvFile, [$name, $date, $fileName,$client_number]);
                  }
        }
       }
        fclose($csvFile);
        return Response::download($csvFilePath, 'a-MAY-MONTH-30-file-pdf_names.csv')->deleteFileAfterSend(true);
    }
// a-e
// b-c filename

}

