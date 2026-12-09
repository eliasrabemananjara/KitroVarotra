<?php
class DashboardController
{

// commande du jour 
    private static function queryString($query, string $key): string
    {
        $value = $query->$key ?? '';

        return is_scalar($value) ? trim((string) $value) : '';
    }

    private static function validDate(string $value): string
    {
        if (preg_match('/\A(\d{4})-(\d{2})-(\d{2})\z/', $value, $matches) !== 1) {
            return '';
        }

        return checkdate((int) $matches[2], (int) $matches[3], (int) $matches[1])
            ? $value
            : '';
    }

    public static function index(): void
    {
        if (!AuthController::requirePermission('dashboard.view')) {
            return;
        }

        $periodLabels = [
            'today' => 'Aujourd’hui',
            'week' => 'Cette semaine',
            'month' => 'Ce mois',
            'year' => 'Cette année',
            'custom' => 'Période personnalisée'
        ];
        $request = Flight::request();
        $periodInput = self::queryString($request->query, 'period');
        $period = array_key_exists($periodInput, $periodLabels) ? $periodInput : 'month';
        $dateFromInput = self::queryString($request->query, 'date_from');
        $dateToInput = self::queryString($request->query, 'date_to');
        $dateFrom = self::validDate($dateFromInput);
        $dateTo = self::validDate($dateToInput);
        $error = '';
        $chiffreAffaires = null;

        $repository = new DashboardRepository(Flight::db());
        if ($period !== 'custom') {
            $chiffreAffaires = $repository->findValidatedRevenue($period);
        } elseif ($dateFromInput === '' || $dateToInput === '') {
            $error = 'Veuillez renseigner une date de début et une date de fin.';
        } elseif ($dateFrom === '' || $dateTo === '') {
            $error = 'Veuillez saisir des dates valides.';
        } elseif ($dateFrom > $dateTo) {
            $error = 'La date de début doit être antérieure ou égale à la date de fin.';
        } else {
            $chiffreAffaires = $repository->findValidatedRevenue(
                $period,
                $dateFrom,
                $dateTo
            );
        }

        Flight::render('dashboard/dashboard', [
            'commandes' => $repository->findTodaysOrders(),
            'chiffreAffaires' => $chiffreAffaires,
            'period' => $period,
            'periodLabels' => $periodLabels,
            'dateFrom' => $dateFromInput,
            'dateTo' => $dateToInput,
            'error' => $error
        ]);
    }
}