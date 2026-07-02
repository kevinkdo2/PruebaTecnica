<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class ReportController extends Controller
{
    /**
     * Genera el reporte ejecutivo mensual de ventas usando tablas temporales y lo descarga como PDF.
     */
    public function generateMonthlyReport()
    {
        try {
            
            DB::statement("DROP TEMPORARY TABLE IF EXISTS tmp_sales_summary");

            // 1. Crear la tabla temporal en MySQL
            DB::statement("
                CREATE TEMPORARY TABLE tmp_sales_summary (
                    product_id INT,
                    product_name VARCHAR(255),
                    total_quantity INT,
                    total_revenue DECIMAL(12, 2)
                )
            ");

            
            DB::statement("
                INSERT INTO tmp_sales_summary (product_id, product_name, total_quantity, total_revenue)
                SELECT 
                    p.id,
                    p.name,
                    SUM(s.quantity) as total_quantity,
                    SUM(s.total_price) as total_revenue
                FROM sales s
                INNER JOIN products p ON s.product_id = p.id
                WHERE MONTH(s.sale_date) = MONTH(CURRENT_DATE())
                  AND YEAR(s.sale_date) = YEAR(CURRENT_DATE())
                GROUP BY p.id, p.name
            ");

            // 3. Consultar la información procesada de la tabla temporal
            $reportData = DB::select("SELECT * FROM tmp_sales_summary");

            // Calculamos los totales generales para el pie de página del reporte
            $grandTotalQuantity = 0;
            $grandTotalRevenue = 0;
            foreach ($reportData as $row) {
                $grandTotalQuantity += $row->total_quantity;
                $grandTotalRevenue += $row->total_revenue;
            }

            // 4. Renderizar y descargar el PDF con DomPDF
            $pdf = PDF::loadView('reports.monthly_pdf', [
                'reportData' => $reportData,
                'grandTotalQuantity' => $grandTotalQuantity,
                'grandTotalRevenue' => $grandTotalRevenue,
                'generationDate' => now()->format('d/m/Y H:i:s')
            ])->setPaper('a4', 'portrait');

            return $pdf->download('Reporte_Mensual_Ventas_' . now()->format('Y_m') . '.pdf');

        } catch (\Exception $e) {
           
            return response()->json([
                'error' => 'Ocurrió un error al procesar el reporte de base de datos: ' . $e->getMessage()
            ], 500);
        } finally {
           
            DB::statement("DROP TEMPORARY TABLE IF EXISTS tmp_sales_summary");
        }
    }
}
