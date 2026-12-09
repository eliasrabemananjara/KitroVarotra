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
        $commandesValidees = null;

        $repository = new DashboardRepository(Flight::db());
        if ($period !== 'custom') {
            $commandesValidees = $repository->findValidatedOrdersForPeriod($period);
        } elseif ($dateFromInput === '' || $dateToInput === '') {
            $error = 'Veuillez renseigner une date de début et une date de fin.';
        } elseif ($dateFrom === '' || $dateTo === '') {
            $error = 'Veuillez saisir des dates valides.';
        } elseif ($dateFrom > $dateTo) {
            $error = 'La date de début doit être antérieure ou égale à la date de fin.';
        } else {
            $commandesValidees = $repository->findValidatedOrdersForPeriod(
                $period,
                $dateFrom,
                $dateTo
            );
        }

        $commandesDuJour = $repository->findTodaysOrders();
        $montantCommandesDuJour = array_sum(array_map(
            static function (array $commande): float {
                return (float) $commande['total'];
            },
            $commandesDuJour
        ));
        $nombreCommandesValidees = $commandesValidees === null
            ? null
            : count($commandesValidees);
        $chiffreAffaires = $commandesValidees === null
            ? null
            : array_sum(array_map(
                static function (array $commande): float {
                    return (float) $commande['total'];
                },
                $commandesValidees
            ));

        Flight::render('dashboard/dashboard', [
            'commandes' => $commandesDuJour,
            'nombreCommandesDuJour' => count($commandesDuJour),
            'montantCommandesDuJour' => $montantCommandesDuJour,
            'nombreCommandesValidees' => $nombreCommandesValidees,
            'chiffreAffaires' => $chiffreAffaires,
            'period' => $period,
            'periodLabels' => $periodLabels,
            'dateFrom' => $dateFromInput,
            'dateTo' => $dateToInput,
            'error' => $error
        ]);
    }
}