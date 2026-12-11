<?php

declare(strict_types=1);

namespace App\Controller;

use DateInterval;
use DateTimeImmutable;
use flight\database\SimplePdo;
use flight\Engine;
use flight\util\Collection;

class DashboardController
{
    /** @var Engine */
    private $app;

    /** @var SimplePdo */
    private $db;

    public function __construct(Engine $app, SimplePdo $db)
    {
        $this->app = $app;
        $this->db = $db;
    }

    public function index(): void
    {
        $rawPeriod = $this->app->request()->query->periode ?? '7';
        $period = 7;
        $periodError = null;
        if (
            !is_scalar($rawPeriod)
            || !in_array((string) $rawPeriod, ['7', '30', '90'], true)
        ) {
            $periodError = 'Choisissez une période de 7, 30 ou 90 jours.';
        } else {
            $period = (int) $rawPeriod;
        }

        $today = new DateTimeImmutable('today');
        $start = $today->sub(new DateInterval('P' . ($period - 1) . 'D'));
        $endExclusive = $today->add(new DateInterval('P1D'));
        $startDate = $start->format('Y-m-d');
        $endDate = $endExclusive->format('Y-m-d');

        $ordersToday = $this->fetchInt(
            'SELECT COUNT(*) FROM commandes
             WHERE date_suppression IS NULL
               AND date(date_commande) = ?',
            [$today->format('Y-m-d')]
        );
        $revenue = $this->fetchFloat(
            'SELECT COALESCE(SUM(total), 0) FROM commandes
             WHERE date_suppression IS NULL
               AND statut IN (?, ?)
               AND date(date_commande) >= ?
               AND date(date_commande) < ?',
            ['validee', 'livree', $startDate, $endDate]
        );
        $pendingOrders = $this->fetchInt(
            'SELECT COUNT(*) FROM commandes
             WHERE date_suppression IS NULL
               AND statut = ?',
            ['validee']
        );

        $dailyRows = $this->db->fetchAll(
            'SELECT date(date_commande) AS jour, COALESCE(SUM(total), 0) AS chiffre_affaires
             FROM commandes
             WHERE date_suppression IS NULL
               AND statut IN (?, ?)
               AND date(date_commande) >= ?
               AND date(date_commande) < ?
             GROUP BY date(date_commande)
             ORDER BY jour ASC',
            ['validee', 'livree', $startDate, $endDate]
        );
        $dailyRevenue = [];
        foreach ($dailyRows as $row) {
            $day = $row instanceof Collection ? $row['jour'] : ($row['jour'] ?? null);
            $amount = $row instanceof Collection ? $row['chiffre_affaires'] : ($row['chiffre_affaires'] ?? null);
            if (is_string($day) && is_numeric($amount)) {
                $dailyRevenue[$day] = (float) $amount;
            }
        }

        $chartBars = $this->buildChartBars($start, $period, $dailyRevenue);

        $this->app->render('dashboard/index', [
            'period' => $period,
            'period_error' => $periodError,
            'period_options' => [
                7 => '7 jours',
                30 => '30 jours',
                90 => '90 jours',
            ],
            'period_start' => $start->format('d/m/Y'),
            'period_end' => $today->format('d/m/Y'),
            'orders_today' => $ordersToday,
            'revenue' => $revenue,
            'pending_orders' => $pendingOrders,
            'late_limit_date' => $today->sub(new DateInterval('P4D'))->format('Y-m-d'),
            'late_orders_count' => $this->fetchInt(
                'SELECT COUNT(*) FROM commandes
                 WHERE date_suppression IS NULL AND statut = ? AND date(date_commande) < ?',
                ['validee', $today->sub(new DateInterval('P3D'))->format('Y-m-d')]
            ),
            'low_stock_count' => $this->fetchInt(
                'SELECT COUNT(*) FROM produits WHERE date_suppression IS NULL AND stock <= ?',
                [5]
            ),
            'chart_bars' => $chartBars,
            'chart_max' => $chartBars === [] ? 0.0 : max(array_column($chartBars, 'amount')),
        ]);
    }

    /**
     * @param array<int, mixed> $params
     */
    private function fetchInt(string $sql, array $params): int
    {
        $values = $this->db->fetchColumn($sql, $params);
        return (int) ($values[0] ?? 0);
    }

    /**
     * @param array<int, mixed> $params
     */
    private function fetchFloat(string $sql, array $params): float
    {
        $values = $this->db->fetchColumn($sql, $params);
        return (float) ($values[0] ?? 0);
    }

    /**
     * @param array<string, float> $dailyRevenue
     * @return array<int, array{x: float, y: float, width: float, height: float, date: string, label: string, amount: float}>
     */
    private function buildChartBars(DateTimeImmutable $start, int $period, array $dailyRevenue): array
    {
        $days = [];
        $maxAmount = 0.0;
        for ($index = 0; $index < $period; $index++) {
            $day = $start->add(new DateInterval('P' . $index . 'D'));
            $date = $day->format('Y-m-d');
            $amount = $dailyRevenue[$date] ?? 0.0;
            $days[] = [
                'date' => $day->format('d/m'),
                'amount' => $amount,
            ];
            $maxAmount = max($maxAmount, $amount);
        }

        $plotX = 56.0;
        $plotWidth = 888.0;
        $baseline = 260.0;
        $plotHeight = 210.0;
        $step = $plotWidth / $period;
        $gap = min(3.0, $step * 0.2);
        $barWidth = $step - $gap;
        $labelEvery = max(1, (int) ceil($period / 7));
        $bars = [];

        foreach ($days as $index => $day) {
            $height = $maxAmount > 0.0
                ? ($day['amount'] / $maxAmount) * $plotHeight
                : 0.0;
            $showLabel = $index % $labelEvery === 0 || $index === $period - 1;
            $bars[] = [
                'x' => round($plotX + ($index * $step) + ($gap / 2), 2),
                'y' => round($baseline - $height, 2),
                'width' => round($barWidth, 2),
                'height' => round($height, 2),
                'date' => $day['date'],
                'label' => $showLabel ? $day['date'] : '',
                'amount' => $day['amount'],
            ];
        }

        return $bars;
    }
}
