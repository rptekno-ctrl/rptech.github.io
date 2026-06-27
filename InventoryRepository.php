<?php

declare(strict_types=1);

final class InventoryRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function dashboard(): array
    {
        $today = date('Y-m-d');

        $productCount = (int) $this->pdo->query('SELECT COUNT(*) FROM barang')->fetchColumn();
        $lowStock = (int) $this->pdo->query('SELECT COUNT(*) FROM barang WHERE STOK <= MINSTOK AND MINSTOK > 0')->fetchColumn();

        $sales = $this->pdo->prepare('
            SELECT COUNT(*) AS trx_count, COALESCE(SUM(TOTAL), 0) AS total
            FROM notajualkassa
            WHERE TGL = :today
        ');
        $sales->execute(['today' => $today]);
        $salesToday = $sales->fetch() ?: ['trx_count' => 0, 'total' => 0];

        return [
            'date' => $today,
            'product_count' => $productCount,
            'low_stock' => $lowStock,
            'transaction_count' => (int) $salesToday['trx_count'],
            'sales_total' => (int) $salesToday['total'],
            'sales_total_label' => money_idr((int) $salesToday['total']),
        ];
    }

    public function searchProducts(string $keyword = '', int $limit = 40): array
    {
        $limit = max(1, min($limit, 100));
        $keyword = trim($keyword);

        if ($keyword === '') {
            $stmt = $this->pdo->prepare('
                SELECT KB, NB, B, U, U2, I, HJ1, HJ2, HJ3, HPB1, HPB2, HPB3, STOK, MINSTOK, KD, ND, KSUP, NSUP
                FROM barang
                ORDER BY NB
                LIMIT :limit
            ');
            $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
        } else {
            $stmt = $this->pdo->prepare('
                SELECT KB, NB, B, U, U2, I, HJ1, HJ2, HJ3, HPB1, HPB2, HPB3, STOK, MINSTOK, KD, ND, KSUP, NSUP
                FROM barang
                WHERE KB LIKE :keyword_kb OR NB LIKE :keyword_nb OR B LIKE :keyword_barcode
                ORDER BY
                    CASE WHEN KB = :exact_kb OR B = :exact_barcode THEN 0 ELSE 1 END,
                    NB
                LIMIT :limit
            ');
            $stmt->bindValue('keyword_kb', '%' . $keyword . '%');
            $stmt->bindValue('keyword_nb', '%' . $keyword . '%');
            $stmt->bindValue('keyword_barcode', '%' . $keyword . '%');
            $stmt->bindValue('exact_kb', $keyword);
            $stmt->bindValue('exact_barcode', $keyword);
            $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
        }

        return array_map([$this, 'formatProduct'], $stmt->fetchAll());
    }

    public function recentSales(int $limit = 25): array
    {
        $stmt = $this->pdo->prepare('
            SELECT NOTA, TGL, TOTAL, CASH, KREDIT
            FROM notajualkassa
            ORDER BY TGL DESC, NOTA DESC
            LIMIT :limit
        ');
        $stmt->bindValue('limit', max(1, min($limit, 100)), PDO::PARAM_INT);
        $stmt->execute();

        return array_map(static function (array $row): array {
            $row['TOTAL'] = (int) $row['TOTAL'];
            $row['CASH'] = (int) $row['CASH'];
            $row['KREDIT'] = (int) $row['KREDIT'];
            $row['TOTAL_LABEL'] = money_idr($row['TOTAL']);
            return $row;
        }, $stmt->fetchAll());
    }

    public function checkout(array $payload): array
    {
        $items = $payload['items'] ?? [];
        $cash = (int) ($payload['cash'] ?? 0);
        $kasir = trim((string) ($payload['cashier'] ?? 'KASIR'));
        $kassa = (int) ($payload['register'] ?? 1);
        $payment = strtoupper(trim((string) ($payload['payment'] ?? 'CASH')));

        if (!is_array($items) || count($items) === 0) {
            throw new RuntimeException('Keranjang masih kosong.');
        }

        $this->pdo->beginTransaction();

        try {
            $nota = $this->nextNota();
            $today = date('Y-m-d');
            $time = date('H:i:s');
            $total = 0;
            $savedItems = [];

            foreach ($items as $item) {
                $code = trim((string) ($item['KB'] ?? ''));
                $qty = (float) ($item['qty'] ?? 0);

                if ($code === '' || $qty <= 0) {
                    throw new RuntimeException('Item penjualan tidak valid.');
                }

                $product = $this->findProductForUpdate($code);
                if (!$product) {
                    throw new RuntimeException("Barang {$code} tidak ditemukan.");
                }

                $priceColumn = $this->productPriceColumn($product);
                $price = (int) ($product[$priceColumn] ?? 0);
                if ($price <= 0) {
                    throw new RuntimeException("Harga jual {$product['NB']} masih kosong.");
                }

                if (!app_config()['allow_negative_stock'] && (float) $product['STOK'] < $qty) {
                    throw new RuntimeException("Stok {$product['NB']} tidak cukup.");
                }

                $lineTotal = (int) round($price * $qty);
                $cost = $this->productCost($product, $priceColumn);
                $profit = (int) round(($price - $cost) * $qty);
                $total += $lineTotal;
                $q1 = $priceColumn === 'HJ1' ? $qty : 0;
                $q2 = $priceColumn === 'HJ1' ? 0 : $qty;

                $insert = $this->pdo->prepare('
                    INSERT INTO jualkassa
                        (KASSA, KASIR, TGL, JAM, NOTA, FLAG, KB, NB, KD, KSUP, NSUP, Q1, Q2,
                         HPJ1, HPJ2, HJ1, HJ2, HPT, HJT, DISC, PRFT, PPN, PTS, POST, POST1,
                         B, VIABAYAR, I)
                    VALUES
                        (:kassa, :kasir, :tgl, :jam, :nota, :flag, :kb, :nb, :kd, :ksup, :nsup, :q1, :q2,
                         :hpj1, :hpj2, :hj1, :hj2, :hpt, :hjt, 0, :profit, 0, 0, 1, 1,
                         :barcode, :payment, :isi)
                ');
                $insert->execute([
                    'kassa' => $kassa,
                    'kasir' => $kasir,
                    'tgl' => $today,
                    'jam' => $time,
                    'nota' => $nota,
                    'flag' => 'J',
                    'kb' => $product['KB'],
                    'nb' => $product['NB'],
                    'kd' => $product['KD'],
                    'ksup' => $product['KSUP'],
                    'nsup' => $product['NSUP'],
                    'q1' => $q1,
                    'q2' => $q2,
                    'hpj1' => $priceColumn === 'HJ1' ? $cost : 0,
                    'hpj2' => $priceColumn === 'HJ1' ? 0 : $cost,
                    'hj1' => $priceColumn === 'HJ1' ? $price : 0,
                    'hj2' => $priceColumn === 'HJ1' ? 0 : $price,
                    'hpt' => (int) round($cost * $qty),
                    'hjt' => $lineTotal,
                    'profit' => $profit,
                    'barcode' => $product['B'],
                    'payment' => $payment,
                    'isi' => (int) ($product['I'] ?: 1),
                ]);

                $stock = $this->pdo->prepare('UPDATE barang SET STOK = COALESCE(STOK, 0) - :qty WHERE KB = :kb');
                $stock->execute(['qty' => $qty, 'kb' => $product['KB']]);

                $savedItems[] = [
                    'KB' => $product['KB'],
                    'NB' => trim((string) $product['NB']),
                    'qty' => $qty,
                    'price' => $price,
                    'total' => $lineTotal,
                ];
            }

            $header = $this->pdo->prepare('
                INSERT INTO notajualkassa (NOTA, TGL, TOTAL, CASH, KREDIT)
                VALUES (:nota, :tgl, :total, :cash, :kredit)
            ');
            $header->execute([
                'nota' => $nota,
                'tgl' => $today,
                'total' => $total,
                'cash' => $payment === 'CASH' ? max($cash, $total) : 0,
                'kredit' => $payment === 'CASH' ? 0 : $total,
            ]);

            $this->pdo->commit();

            return [
                'nota' => $nota,
                'date' => $today,
                'time' => $time,
                'cashier' => $kasir,
                'payment' => $payment,
                'total' => $total,
                'cash' => $cash,
                'change' => max(0, $cash - $total),
                'total_label' => money_idr($total),
                'change_label' => money_idr(max(0, $cash - $total)),
                'items' => $savedItems,
            ];
        } catch (Throwable $error) {
            $this->pdo->rollBack();
            throw $error;
        }
    }

    private function nextNota(): string
    {
        $prefix = date('ymd');
        $stmt = $this->pdo->prepare('SELECT MAX(NOTA) FROM notajualkassa WHERE NOTA LIKE :prefix');
        $stmt->execute(['prefix' => $prefix . '%']);
        $last = (string) $stmt->fetchColumn();
        $sequence = 1;

        if (strncmp($last, $prefix, strlen($prefix)) === 0) {
            $sequence = ((int) substr($last, strlen($prefix))) + 1;
        }

        return $prefix . str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }

    private function findProductForUpdate(string $code): ?array
    {
        $stmt = $this->pdo->prepare('
            SELECT KB, NB, B, U, U2, I, HJ1, HJ2, HJ3, HPB1, HPB2, HPB3, STOK, KD, KSUP, NSUP
            FROM barang
            WHERE KB = :code_kb OR B = :code_barcode
            ORDER BY CASE WHEN KB = :code_order THEN 0 ELSE 1 END
            LIMIT 1
            FOR UPDATE
        ');
        $stmt->execute([
            'code_kb' => $code,
            'code_barcode' => $code,
            'code_order' => $code,
        ]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    private function formatProduct(array $row): array
    {
        $priceColumn = $this->productPriceColumn($row);
        $price = (int) ($row[$priceColumn] ?? 0);

        return [
            'KB' => trim((string) $row['KB']),
            'NB' => trim((string) $row['NB']),
            'B' => trim((string) ($row['B'] ?? '')),
            'U' => trim((string) ($row['U'] ?: $row['U2'] ?: 'PCS')),
            'I' => (int) ($row['I'] ?: 1),
            'HJ1' => (int) ($row['HJ1'] ?? 0),
            'HJ2' => (int) ($row['HJ2'] ?? 0),
            'HJ3' => (int) ($row['HJ3'] ?? 0),
            'price' => $price,
            'price_label' => money_idr($price),
            'STOK' => (float) ($row['STOK'] ?? 0),
            'MINSTOK' => (int) ($row['MINSTOK'] ?? 0),
            'KD' => trim((string) ($row['KD'] ?? '')),
            'ND' => trim((string) ($row['ND'] ?? '')),
        ];
    }

    private function priceColumn(): string
    {
        $column = strtoupper((string) (app_config()['default_price_column'] ?? 'HJ2'));
        return in_array($column, ['HJ1', 'HJ2', 'HJ3'], true) ? $column : 'HJ2';
    }

    private function productPrice(array $row): int
    {
        $column = $this->productPriceColumn($row);

        return (int) ($row[$column] ?? 0);
    }

    private function productPriceColumn(array $row): string
    {
        $fallbacks = array_values(array_unique([$this->priceColumn(), 'HJ2', 'HJ1', 'HJ3']));

        foreach ($fallbacks as $column) {
            $price = (int) ($row[$column] ?? 0);
            if ($price > 0) {
                return $column;
            }
        }

        return $this->priceColumn();
    }

    private function productCost(array $row, string $priceColumn): int
    {
        $costColumn = [
            'HJ1' => 'HPB1',
            'HJ2' => 'HPB2',
            'HJ3' => 'HPB3',
        ][$priceColumn] ?? 'HPB2';

        $fallbacks = array_values(array_unique([$costColumn, 'HPB2', 'HPB1', 'HPB3']));

        foreach ($fallbacks as $column) {
            $cost = (int) ($row[$column] ?? 0);
            if ($cost > 0) {
                return $cost;
            }
        }

        return 0;
    }
}
