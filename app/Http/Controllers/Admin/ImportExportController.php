<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ImportExportController extends Controller
{
    /**
     * Fix encoding for Serbian characters
     */
    private function fixEncoding($string)
    {
        error_log("fixEncoding called with: '$string'");
        
        if (empty($string)) {
            return $string;
        }
        
        // First try direct UTF-8 check
        if (mb_check_encoding($string, 'UTF-8')) {
            error_log("String is already UTF-8: '$string'");
            return $string;
        }
        
        // Try specific character replacements for common encoding issues
        $replacements = [
            // Windows-1252 to UTF-8 mappings (most common)
            'š' => 'š', 'Š' => 'Š',
            'ž' => 'ž', 'Ž' => 'Ž',
            'č' => 'č', 'Č' => 'Č',
            'ć' => 'ć', 'Ć' => 'Ć',
            'đ' => 'đ', 'Đ' => 'Đ',
            
            // ISO-8859-1 to UTF-8 mappings
            'š' => 'š', 'Š' => 'Š',
            'ž' => 'ž', 'Ž' => 'Ž',
            'č' => 'č', 'Č' => 'Č',
            'ć' => 'ć', 'Ć' => 'Ć',
            'đ' => 'đ', 'Đ' => 'Đ',
            
            // Windows-1250 to UTF-8 mappings
            'š' => 'š', 'Š' => 'Š',
            'ž' => 'ž', 'Ž' => 'Ž',
            'č' => 'č', 'Č' => 'Č',
            'ć' => 'ć', 'Ć' => 'Ć',
            'đ' => 'đ', 'Đ' => 'Đ',
            
            // HTML entities (just in case)
            '&scaron;' => 'š', '&Scaron;' => 'Š',
            '&zcaron;' => 'ž', '&Zcaron;' => 'Ž',
            '&ccaron;' => 'č', '&Ccaron;' => 'Č',
            '&cacute;' => 'ć', '&Cacute;' => 'Ć',
            '&dstrok;' => 'đ', '&Dstrok;' => 'Đ',
            
            // Common problematic characters from Excel CSV export
            'š' => 'š', 'Š' => 'Š',
            'ž' => 'ž', 'Ž' => 'Ž',
            'č' => 'č', 'Č' => 'Č',
            'ć' => 'ć', 'Ć' => 'Ć',
            'đ' => 'đ', 'Đ' => 'Đ',
            
            // Additional problematic mappings for č and ć
            'È' => 'Č', 'è' => 'č',
            'æ' => 'ć', 'Æ' => 'Ć',
            'Ë' => 'Č', 'ë' => 'č',
            'ç' => 'ć', 'Ç' => 'Ć',
        ];
        
        // Apply replacements
        $fixed = strtr($string, $replacements);
        
        if ($fixed !== $string) {
            error_log("Character replacement: '$string' -> '$fixed'");
            return $fixed;
        }
        
        // Debug: show exact bytes for problematic characters
        if (preg_match('/[šŠžŽčČćĆđĐÈèæÆËëç]/', $string)) {
            $bytes = [];
            for ($i = 0; $i < strlen($string); $i++) {
                $bytes[] = sprintf('%02X', ord($string[$i]));
            }
            error_log("Problematic string: '$string' - Bytes: " . implode(' ', $bytes));
            
            // Show all possible character mappings for debugging
            $testReplacements = [
                'È' => 'Č', 'è' => 'č',
                'æ' => 'ć', 'Æ' => 'Ć',
                'Ë' => 'Č', 'ë' => 'č',
                'ç' => 'ć', 'Ç' => 'Ć',
            ];
            
            foreach ($testReplacements as $from => $to) {
                if (strpos($string, $from) !== false) {
                    error_log("Found problematic char: '$from' should be '$to'");
                }
            }
        }
        
        // Try encoding detection and conversion
        $encodings = ['ISO-8859-2', 'ISO-8859-1', 'Windows-1252', 'Windows-1251'];
        
        foreach ($encodings as $encoding) {
            if (mb_check_encoding($string, $encoding)) {
                $converted = mb_convert_encoding($string, 'UTF-8', $encoding);
                error_log("Converted from $encoding: '$string' -> '$converted'");
                return $converted;
            }
        }
        
        // Fallback: try to convert from common problematic encodings
        $converted = mb_convert_encoding($string, 'UTF-8', 'UTF-8, ISO-8859-2, ISO-8859-1, Windows-1252, Windows-1251');
        error_log("Fallback conversion: '$string' -> '$converted'");
        return $converted;
    }
    public function importForm()
    {
        return view('admin.import-clients');
    }

    public function import(Request $request)
    {
        error_log("Import function called");
        
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:csv|max:10240', // 10MB max, only CSV
        ]);

        if ($validator->fails()) {
            header('Content-Type: application/json');
            http_response_code(422);
            echo json_encode([
                'success' => false,
                'message' => 'Validacija neuspešna',
                'errors' => $validator->errors()
            ]);
            exit;
        }

        try {
            $file = $request->file('file');
            
            // Get file extension
            $extension = $file->getClientOriginalExtension();
            
            if ($extension === 'csv') {
                error_log("Processing CSV file");
                
                // Import CSV
                $path = $file->getRealPath();
                
                // Read file content and try to fix encoding at file level
                $content = file_get_contents($path);
                error_log("File content length: " . strlen($content));
                error_log("File content preview: " . substr($content, 0, 200));
                
                // Try to detect file encoding
                $encodings = ['UTF-8', 'UTF-16', 'UTF-16LE', 'UTF-16BE', 'ISO-8859-2', 'ISO-8859-1', 'Windows-1252', 'Windows-1251'];
                $detected = mb_detect_encoding($content, $encodings, true);
                
                error_log("File encoding detected: " . ($detected ?: 'unknown'));
                
                // Convert to UTF-8 if needed
                if ($detected && $detected !== 'UTF-8') {
                    $content = mb_convert_encoding($content, 'UTF-8', $detected);
                    error_log("Converted file from $detected to UTF-8");
                    file_put_contents($path, $content);
                }
                
                $handle = fopen($path, 'r');
                
                $imported = 0;
                $skipped = 0;
                $errors = [];
                $rowNumber = 0;
                
                // Read first row to check if it's header or data
                $firstRow = fgetcsv($handle, 1000, ',');
                error_log("First row: " . json_encode($firstRow));
                
                // Check if first row looks like header (contains 'name', 'phone', etc.)
                $isHeader = false;
                if ($firstRow && count($firstRow) >= 2) {
                    $firstRowLower = array_map('strtolower', array_map('trim', $firstRow));
                    $isHeader = in_array('name', $firstRowLower) || in_array('phone', $firstRowLower);
                }
                
                if ($isHeader) {
                    error_log("Detected header, skipping first row");
                    // Header detected, continue with data
                } else {
                    error_log("No header detected, treating first row as data");
                    // No header, process first row as data
                    rewind($handle);
                }
                
                while (($row = fgetcsv($handle, 1000, ',')) !== FALSE) {
                    $rowNumber++;
                    try {
                        // Skip empty rows
                        if (empty(array_filter($row))) {
                            error_log("Skipping empty row: " . $rowNumber);
                            $skipped++;
                            continue;
                        }
                        
                        $data = [
                            'name' => trim($row[0] ?? ''),
                            'phone' => trim($row[1] ?? ''),
                            'email' => trim($row[2] ?? ''),
                            'country_code' => trim($row[3] ?? ''),
                            'active' => isset($row[4]) ? filter_var($row[4], FILTER_VALIDATE_BOOLEAN) : true,
                        ];
                        
                        // Fix encoding for Serbian characters
                        $data['name'] = $this->fixEncoding($data['name']);
                        $data['email'] = $this->fixEncoding($data['email']);
                        $data['country_code'] = $this->fixEncoding($data['country_code']);
                        
                        // Debug logging
                        error_log("Row $rowNumber - CSV: " . json_encode($row));
                        error_log("Row $rowNumber - Data: " . json_encode($data));
                        
                        // Validate required fields
                        if (empty($data['name']) || empty($data['phone'])) {
                            error_log("Row $rowNumber - Skipping: Empty name or phone");
                            $skipped++;
                            continue;
                        }
                        
                        // Check if client already exists
                        $existingClient = Client::where('phone', $data['phone'])->first();
                        if ($existingClient) {
                            error_log("Row $rowNumber - Skipping: Duplicate phone - " . $data['phone']);
                            $skipped++;
                            continue;
                        }
                        
                        // Create client
                        $client = Client::create($data);
                        error_log("Row $rowNumber - Successfully imported: " . json_encode($data) . " (ID: " . $client->id . ")");
                        $imported++;
                        
                    } catch (\Exception $e) {
                        $errorMsg = 'Row ' . $rowNumber . ': ' . $e->getMessage();
                        $errors[] = $errorMsg;
                        error_log("Row $rowNumber - Error: " . $e->getMessage());
                    }
                }
                
                fclose($handle);
                
                error_log("Import Summary - Total: " . ($imported + $skipped) . ", Imported: $imported, Skipped: $skipped, Errors: " . count($errors));
                
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'message' => "Uvezeno $imported klijenata",
                    'imported' => $imported,
                    'skipped' => $skipped,
                    'errors' => $errors
                ]);
                exit;
            }
            
        } catch (\Exception $e) {
            error_log("Import Error: " . $e->getMessage());
            header('Content-Type: application/json');
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Greška pri uvozu: ' . $e->getMessage()
            ]);
            exit;
        }
    }

    public function export()
    {
        try {
            // Simple CSV export with UTF-8 BOM
            $clients = Client::all();
            
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="klijenti_' . date('Y-m-d') . '.csv"');
            
            $output = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for proper encoding in Excel
            fwrite($output, "\xEF\xBB\xBF");
            
            // Header
            fputcsv($output, ['Name', 'Phone', 'Email', 'Country Code', 'Active', 'Created At']);
            
            // Data
            foreach ($clients as $client) {
                fputcsv($output, [
                    $client->name,
                    $client->phone,
                    $client->email,
                    $client->country_code,
                    $client->active ? 'Yes' : 'No',
                    $client->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            
            fclose($output);
            exit;
            
        } catch (\Exception $e) {
            header('Content-Type: application/json');
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Greška pri izvozu: ' . $e->getMessage()
            ]);
            exit;
        }
    }
}
