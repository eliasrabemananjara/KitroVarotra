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

    private static function buildRevenueChartData(
        array $orders,
        string $period,
        string $dateFrom,
        string $dateTo
    ): array {
        if ($orders === []) {
            return [];
        }

        $timezone = new DateTimeZone('UTC');
        $today = new DateTimeImmutable('today', $timezone);
        switch ($period) {
            case 'today':
                $start = $today;
                $end = $today;
                $granularity = 'day';
                break;
            case 'week':
                $start = $today->modify('monday this week');
                $end = $today;
                $granularity = 'day';
                break;
            case 'month':
                $start = $today->modify('first day of this month');
                $end = $today;
                $granularity = 'day';
                break;
            case 'year':
                $start = $today->setDate((int) $today->format('Y'), 1, 1);
                $end = $today;
                $granularity = 'month';
                break;
            case 'custom':
                $start = new DateTimeImmutable($dateFrom, $timezone);
                $end = new DateTimeImmutable($dateTo, $timezone);
                $days = (int) $start->diff($end)->days + 1;
                $granularity = $days <= 31 ? 'day' : ($days <= 183 ? 'week' : 'month');
                break;
            default:
                throw new InvalidArgumentException('La période du graphique est invalide.');
        }

        $buckets = [];
        if ($granularity === 'day') {
            for ($date = $start; $date <= $end; $date = $date->modify('+1 day')) {
                $buckets[$date->format('Y-m-d')] = [
                    'label' => $date->format('d/m'),
                    'value' => 0.0
                ];
            }
        } elseif ($granularity === 'week') {
            for (
                $weekStart = $start->modify('monday this week');
                $weekStart <= $end;
                $weekStart = $weekStart->modify('+1 week')
            ) {
                $bucketStart = $weekStart < $start ? $start : $weekStart;
                $weekEnd = $weekStart->modify('+6 days');
                $bucketEnd = $weekEnd > $end ? $end : $weekEnd;
                $buckets[$weekStart->format('Y-m-d')] = [
                    'label' => $bucketStart->format('d/m') . '–' . $bucketEnd->format('d/m'),
                    'value' => 0.0
                ];
            }
        } else {
            for (
                $monthStart = $start->modify('first day of this month');
                $monthStart <= $end;
                $monthStart = $monthStart->modify('+1 month')
            ) {
                $buckets[$monthStart->format('Y-m')] = [
                    'label' => $monthStart->format('m/Y'),
                    'value' => 0.0
                ];
            }
        }

        foreach ($orders as $order) {
            $orderDate = new DateTimeImmutable(
                substr((string) $order['dateCommande'], 0, 10),
                $timezone
            );
            if ($granularity === 'day') {
                $bucketKey = $orderDate->format('Y-m-d');
            } elseif ($granularity === 'week') {
                $bucketKey = $orderDate->modify('monday this week')->format('Y-m-d');
            } else {
                $bucketKey = $orderDate->format('Y-m');
            }

            if (isset($buckets[$bucketKey])) {
                $buckets[$bucketKey]['value'] += (float) $order['total'];
            }
        }

        return array_values($buckets);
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
        $chartData = $commandesValidees === null
            ? null
            : self::buildRevenueChartData(
                $commandesValidees,
                $period,
                $dateFrom,
                $dateTo
            );

        Flight::render('dashboard/dashboard', [
            'commandes' => $commandesDuJour,
            'nombreCommandesDuJour' => count($commandesDuJour),
            'montantCommandesDuJour' => $montantCommandesDuJour,
            'nombreCommandesValidees' => $nombreCommandesValidees,
            'chiffreAffaires' => $chiffreAffaires,
            'chartData' => $chartData,
            'period' => $period,
            'periodLabels' => $periodLabels,
            'dateFrom' => $dateFromInput,
            'dateTo' => $dateToInput,
            'error' => $error
        ]);
    }
}