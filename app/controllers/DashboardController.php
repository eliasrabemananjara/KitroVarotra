<?php
class DashboardController
{

// commande du jour 
    public static function index(): void
    {
        if (!AuthController::requirePermission('dashboard.view')) {
            return;
        }

        $repository = new DashboardRepository(Flight::db());
        Flight::render('dashboard/dashboard', [
            'commandes' => $repository->findTodaysOrders()
        ]);
    }
}