<?php
include_once "app/models/ReportModel.php";
include_once "app/models/SurveyModel.php";
include_once "public/libraries/phplot/phplot.php";

use Dompdf\Dompdf;
use Dompdf\Options;

class ReportController{
    private $surveyModel;
    private $reportModel;
    private $session;
    private $pdf;

    public function __construct($connection){
        $this->reportModel = new ReportModel($connection);
        $this->surveyModel = new SurveyModel($connection);
        $this->pdf = new Options();
        $options = new Options();
        $options->set('defaultFont', 'Arial');
        $options->set('isRemoteEnabled', true); 
        $this->pdf = new Dompdf($options);
        $this->pdf->setPaper('A4', 'portrait');
        
        if(session_status() === PHP_SESSION_NONE){
            session_start();
        }
        $this->session = $_SESSION;
    }

    private function checkAuth(){
        $current_action = $_GET['action'] ?? null;
        if($current_action === 'login'){
            return;
        }

        if(!isset($_SESSION['login']) || $_SESSION['login'] !== true || !isset($_SESSION['role']) 
            || !in_array($_SESSION['role'], ['admin','teacher'])) {
            header("Location: index.php?action=login");
            exit;
        }
    }

    // Dashboard principal de reportes.
    public function showReportDashboard(){
        $this->checkAuth();
        $top_activities = $this->reportModel->getTopRatedActivities();
        $completion_stats = $this->reportModel->getActivityCompletionStats();
        $surveys = $this->surveyModel->findAll();
        $return_dashboard_action = ($_SESSION['role'] === 'admin') ? 'dashboardAdmin' : 'dashboard';

        include "app/views/content/reports/reports_dashboard.php";
    }

    // Renderizar pdf.
    private function renderPDF($html, $filename){
        $this->pdf->loadHtml($html);
        $this->pdf->render();
        $this->pdf->stream($filename, ["Attachment" => false]);
    }

    // Exporta PDF del Top 3 de actividades.
    public function exportTopActivitiesPDF(){
        $this->checkAuth();
        $data = $this->reportModel->getTopRatedActivities();

        // Datos para la gráfica
        $labels = [];
        $values = [];
        foreach($data as $row) {
            $labels[] = mb_strimwidth($row['activity_name'], 0, 20, "...");
            $values[] = $row['calificacion_promedio'];
        }

        // Configuración QuickChart (Barras horizontales)
        $chartConfig = [
            'type' => 'horizontalBar',
            'data' => [
                'labels' => $labels,
                'datasets' => [[
                    'label' => 'Calificación',
                    'data' => $values,
                    'backgroundColor' => '#6D5BBA',
                ]]
            ],
            'options' => [
                'legend' => ['display' => false],
                'scales' => [
                    'xAxes' => [['ticks' => ['beginAtZero' => true, 'max' => 5]]]
                ]
            ]
        ];
        $chartUrl = $this->generateChartUrl($chartConfig, 500, 250);

        $html = "
        <style>
            body { font-family: Helvetica, sans-serif; color: #333; }
            h1 { color: #6D5BBA; border-bottom: 1px solid #eee; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
            th { background-color: #f2f2f2; }
        </style>
        
        <h1>Top 3 actividades.</h1>
        <p>Actividades mejor calificadas por los estudiantes.</p>
        
        <div style='text-align: center; margin: 20px 0;'>
            <img src='$chartUrl' width='500' />
        </div>

        <table>
            <thead><tr><th>#</th><th>Actividad</th><th>Calificación</th></tr></thead>
            <tbody>";
        
        $i = 1;
        foreach($data as $row){
            $html .= "<tr>
                        <td>{$i}</td>
                        <td>" . htmlspecialchars($row['activity_name']) . "</td>
                        <td>" . number_format($row['calificacion_promedio'], 1) . " / 5</td>
                      </tr>";
            $i++;
        }
        $html .= "</tbody></table>";
        $this->renderPDF($html, "reporte_top_actividades.pdf");
    }
    
    // Exporta resultados de encuestas.
    public function exportSurveyResultsPDF() {
        $this->checkAuth();
        $survey_id = filter_input(INPUT_GET, 'survey_id', FILTER_VALIDATE_INT);
        
        if(!$survey_id){
            header("Location: index.php?action=reports");
            exit;
        }

        $survey = $this->surveyModel->findById($survey_id);
        $results = $this->reportModel->getSurveyResults($survey_id);
        
        // Agrupar resultados
        $grouped = [];
        foreach($results as $r){
            $id = $r['question_id'];
            if(!isset($grouped[$id])){
                $grouped[$id] = [
                    'text' => $r['question_text'],
                    'type' => strtolower($r['set_type']),
                    'answers' => []
                ];
            }
            $grouped[$id]['answers'][] = $r;
        }
        $html = "
        <style>
            body { font-family: Helvetica, sans-serif; color: #333; }
            h1 { color: #6D5BBA; border-bottom: 2px solid #eee; }
            h3 { background-color: #f9f9f9; padding: 10px; border-left: 5px solid #6D5BBA; margin-top: 30px;}
            table { width: 100%; border-collapse: collapse; }
            th, td { border: 1px solid #ccc; padding: 8px; }
            th { background: #f3f3f3; }
            .chart-box { text-align: center; margin: 15px 0; }
        </style>

        <h1>Resultados: " . htmlspecialchars($survey['title']) . "</h1>
        <p>" . htmlspecialchars($survey['description']) . "</p>
        <hr>";
        $n = 1;
        foreach($grouped as $q){
            $html .= "<h3>{$n}. " . htmlspecialchars($q['text']) . "</h3>";

            if($q['type'] == 'escala') {
                $avg = number_format($q['answers'][0]['average_rating'], 1);
                $count = $q['answers'][0]['response_count'];
                // Barra de progreso simple con HTML
                $width = ($avg / 5) * 100;
                $html .= "<p>Promedio: <strong>{$avg} / 5</strong> ({$count} respuestas)</p>
                          <div style='width: 100%; background: #eee; height: 20px;'>
                            <div style='width: {$width}%; background: #10B981; height: 100%;'></div>
                          </div>";
            }elseif($q['type'] == 'opcion'){
                // Gráfica de pastel para opciones
                $labels = [];
                $data = [];
                foreach($q['answers'] as $ans){
                    $labels[] = mb_strimwidth($ans['text_value'], 0, 15, "..");
                    $data[] = $ans['response_count'];
                }
                
                $chartConfig = [
                    'type' => 'pie',
                    'data' => [
                        'labels' => $labels,
                        'datasets' => [['data' => $data, 'backgroundColor' => ['#6D5BBA', '#10B981', '#F59E0B', '#3B82F6', '#EF4444']]]
                    ],
                    'options' => ['plugins' => ['legend' => ['position' => 'right']]]
                ];
                
                $chartUrl = $this->generateChartUrl($chartConfig, 400, 200);
                $html .= "<div class='chart-box'><img src='$chartUrl' /></div>";
                $html .= "<table><thead><tr><th>Opción</th><th>Votos</th></tr></thead><tbody>";
                
                foreach($q['answers'] as $ans){
                    $html .= "<tr><td>".htmlspecialchars($ans['text_value'])."</td><td>{$ans['response_count']}</td></tr>";
                }
                $html .= "</tbody></table>";
            }else{
                // Preguntas abiertas
                $html .= "<ul>";
                foreach($q['answers'] as $ans){
                    $html .= "<li>".htmlspecialchars($ans['text_value'])."</li>";
                }
                $html .= "</ul>";
            }
            $n++;
        }
        $this->renderPDF($html, "reporte_encuesta_{$survey_id}.pdf");
    }

    // Genera el PDF de estadísticas.
    public function exportCompletionStatsPDF(){
        $this->checkAuth();
        $stats = $this->reportModel->getActivityCompletionStats();
        $total = $stats['total_asignadas'] ?? 0;
        $completadas = $stats['total_completadas'] ?? 0;
        $pendientes = $total - $completadas;
        $porcentaje = number_format($stats['porcentaje_completadas'] ?? 0, 1);

        // Configuración de QuickChart (Gráfica de dona)
        $chartConfig = [
            'type' => 'doughnut',
            'data' => [
                'labels' => ['Completadas.', 'Pendientes.'],
                'datasets' => [[
                    'data' => [$completadas, $pendientes],
                    'backgroundColor' => ['#10B981', '#E5E7EB'],
                    'borderWidth' => 0
                ]]
            ],
            'options' => [
                'plugins' => [
                    'doughnutlabel' => [
                        'labels' => [
                            ['text' => $porcentaje . '%', 'font' => ['size' => 20, 'weight' => 'bold']],
                            ['text' => 'COMPLETADO', 'font' => ['size' => 10]]
                        ]
                    ],
                    'legend' => ['position' => 'bottom']
                ]
            ]
        ];
        $chartUrl = $this->generateChartUrl($chartConfig, 300, 300);
        $html = "
        <style>
            body { font-family: Helvetica, sans-serif; color: #333; text-align: center; }
            h1 { color: #6D5BBA; border-bottom: 2px solid #eee; }
            .stat-box { background: #f8f9fa; border: 1px solid #ddd; padding: 15px; margin: 20px auto; width: 80%; }
            .big-num { font-size: 3em; color: #6D5BBA; font-weight: bold; }
            table { width: 80%; margin: 20px auto; border-collapse: collapse; }
            td, th { border-bottom: 1px solid #eee; padding: 10px; text-align: left; }
        </style>
        
        <h1>Reporte de cumplimiento.</h1>
        <p>Progreso general de actividades asignadas: " . date('d/m/Y') . "</p>
        
        <div style='margin: 30px 0;'>
            <img src='$chartUrl' width='300' />
        </div>

        <div class='stat-box'>
            TASA DE FINALIZACIÓN.<br>
            <span class='big-num'>{$porcentaje}%</span>
        </div>

        <table>
            <tr><th>Total asignadas.</th><td>$total</td></tr>
            <tr><th>Completadas.</th><td style='color:green'>$completadas</td></tr>
            <tr><th>Pendientes.</th><td style='color:gray'>$pendientes</td></tr>
        </table>";
        $this->renderPDF($html, "reporte_cumplimiento.pdf");
    }

    // Helper para generar graficas.
    private function generateChartUrl($chartConfig, $width = 500, $height = 300) {
        $configStr = json_encode($chartConfig);
        
        return "https://quickchart.io/chart?c=" . urlencode($configStr) . "&w={$width}&h={$height}";
    }
}
