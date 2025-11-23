<?php

require_once __DIR__ . "/../models/Report.php";
require_once __DIR__ . "/AuthController.php";

class ReportController {

    public function index() {
        AuthController::requireLogin();
        
        $report = new Report();
        
        // Reportes por defecto (últimos 30 días)
        $endDate = date('Y-m-d');
        $startDate = date('Y-m-d', strtotime('-30 days'));
        
        $salesByDate = $report->getSalesByDate($startDate, $endDate);
        $topProducts = $report->getTopProducts(5);
        $monthlyRevenue = $report->getMonthlyRevenue();
        $profitAnalysis = $report->getProfitAnalysis();
        
        require __DIR__ . "/../views/reports.php";
    }

    public function custom() {
        AuthController::requireAdmin(); // Solo admins ven reportes personalizados
        
        $report = new Report();
        
        if ($_POST) {
            $startDate = $_POST['start_date'];
            $endDate = $_POST['end_date'];
            $salesByDate = $report->getSalesByDate($startDate, $endDate);
        } else {
            $salesByDate = [];
            $startDate = date('Y-m-d', strtotime('-7 days'));
            $endDate = date('Y-m-d');
        }
        
        require __DIR__ . "/../views/custom_report.php";
    }
}